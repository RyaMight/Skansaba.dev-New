<?php

namespace App\Livewire\Auth;

use App\Models\LoginAudit;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('components.layouts.guest')]
#[Title('Masuk — Skansaba.dev')]
class Login extends Component
{
    private const DUMMY_BCRYPT_HASH = '$2y$12$usesomesillystringfore7hnbRJHxXVLeakoG8K30oukPsA.ztMG';

    public const CLIENT_COOKIE_NAME = 'skansaba_login_client';

    private const CLIENT_SESSION_KEY = 'login_client_token';

    private const MAX_CLIENT_ATTEMPTS = 5;

    private const CLIENT_LOCK_SECONDS = 900;

    private const MAX_IP_ATTEMPTS = 8;

    private const IP_LOCK_SECONDS = 300;

    public string $email = '';

    public string $password = '';

    public bool $showPassword = false;

    public bool $isLoading = false;

    public bool $showActivationNotice = false;

    public bool $showHelpModal = false;

    public string $helpTab = 'activation';

    public string $supportMode = 'general';

    protected array $rules = [
        'email' => ['required', 'string', 'max:100'],
        'password' => ['required', 'string', 'min:6', 'max:128'],
    ];

    protected array $messages = [
        'email.required' => 'NIS wajib diisi.',
        'email.max' => 'NIS terlalu panjang.',
        'password.required' => 'Password wajib diisi.',
        'password.min' => 'Password minimal :min karakter.',
        'password.max' => 'Password terlalu panjang.',
    ];

    public function mount(): void
    {
        $this->resolveClientToken();
    }

    /**
     * Toggle password visibility.
     */
    public function togglePassword(): void
    {
        $this->showPassword = ! $this->showPassword;
    }

    /**
     * Buka modal Pusat Bantuan (Help) pada tab tertentu.
     */
    public function openHelp(string $tab = 'activation', string $supportMode = 'general'): void
    {
        $this->helpTab = in_array($tab, ['activation', 'support'], true) ? $tab : 'activation';
        $this->supportMode = in_array($supportMode, ['general', 'forgot_password'], true) ? $supportMode : 'general';
        $this->showHelpModal = true;
    }

    public function closeHelp(): void
    {
        $this->showHelpModal = false;
    }

    public function setHelpTab(string $tab): void
    {
        if (in_array($tab, ['activation', 'support'], true)) {
            $this->helpTab = $tab;
        }
    }

    public function setSupportMode(string $mode): void
    {
        if (in_array($mode, ['general', 'forgot_password'], true)) {
            $this->supportMode = $mode;
        }
    }

    /**
     * Handle login attempt with strict NIS-only policy for students,
     * activation gate, and per-session/cookie brute-force protection
     * (without locking out the legitimate account owner).
     */
    public function login()
    {
        $this->showActivationNotice = false;
        $this->resetErrorBag();

        $clientToken = $this->resolveClientToken();
        $clientRateKey = 'login:client:'.$clientToken;
        $sessionId = session()->getId();
        $sessionRateKey = $sessionId !== '' ? 'login:session:'.$sessionId : null;
        $ipRateKey = 'login:ip:'.request()->ip();

        // 1. Blokir berbasis cookie & sesi pelaku (5 gagal dalam 15 menit) —
        //    tidak mengunci akun target sehingga pemilik asli tetap bisa masuk dari perangkatnya.
        $clientLockSeconds = $this->clientLockRemainingSeconds($clientRateKey, $sessionRateKey);
        if ($clientLockSeconds > 0) {
            $remainingMinutes = max(1, (int) ceil($clientLockSeconds / 60));
            $this->addError('email', "Terlalu banyak percobaan login gagal dari perangkat/browser ini. Silakan coba lagi dalam {$remainingMinutes} menit.");
            $this->auditFailedLogin('Client session blocked');
            $this->password = '';

            return;
        }

        // 2. Fallback rate limit per IP (mencegah bot yang terus menghapus cookie & sesi)
        if (RateLimiter::tooManyAttempts($ipRateKey, self::MAX_IP_ATTEMPTS)) {
            $seconds = RateLimiter::availableIn($ipRateKey);
            $this->addError('email', "Terlalu banyak percobaan login dari jaringan ini. Silakan coba lagi dalam {$seconds} detik.");
            $this->auditFailedLogin('Rate limit exceeded');
            $this->password = '';

            return;
        }

        // Trim input agar copy-paste NIS/Email dengan spasi tidak gagal
        $this->email = trim($this->email);

        // 3. Validasi input dasar
        $this->validate();

        $this->isLoading = true;

        $identifier = $this->email;
        $isEmail = filter_var($identifier, FILTER_VALIDATE_EMAIL) !== false;
        $isNis = preg_match('/^\d{4,20}$/', $identifier) === 1;

        // 4. Tolak format selain NIS (angka) atau email (admin/guru) tanpa membocorkan aturan internal
        if (! $isEmail && ! $isNis) {
            $this->recordFailedAttempt($clientRateKey, $sessionRateKey, $ipRateKey);
            $this->isLoading = false;
            $this->auditFailedLogin('Invalid identifier format');
            $this->addError('email', 'NIS atau password yang Anda masukkan salah.');
            $this->password = '';

            return;
        }

        // 5. Cari akun sesuai aturan ketat:
        //    - Email: HANYA untuk akun khusus (admin / guru). Siswa DILARANG login via email.
        //    - NIS: HANYA untuk akun siswa.
        $normalizedIdentifier = $isEmail ? mb_strtolower($identifier) : $identifier;
        $existingUser = $isEmail
            ? User::where('email', $normalizedIdentifier)->whereIn('role', ['admin', 'guru'])->first()
            : User::where('nisn', $normalizedIdentifier)->where('role', 'siswa')->first();

        // 6. Gerbang aktivasi: akun nonaktif/belum aktif TIDAK BOLEH masuk dan
        //    password TIDAK diverifikasi (mencegah password oracle pada akun nonaktif).
        if ($existingUser && ! $existingUser->isActive()) {
            $this->recordFailedAttempt($clientRateKey, $sessionRateKey, $ipRateKey);
            $this->isLoading = false;
            $this->password = '';

            if ($existingUser->isSiswa()) {
                $this->showActivationNotice = true;
                $this->auditFailedLogin('Account pending activation', $normalizedIdentifier);

                return;
            }

            $this->addError('email', 'Akun Anda berstatus nonaktif. Silakan hubungi administrator.');
            $this->auditFailedLogin('Account inactive', $normalizedIdentifier);

            return;
        }

        // 7. Autentikasi atomik dengan syarat role & status = active
        $authenticated = false;
        if ($existingUser) {
            $credentials = $isEmail
                ? [
                    'email' => $normalizedIdentifier,
                    'password' => $this->password,
                    'role' => $existingUser->role,
                    'status' => 'active',
                ]
                : [
                    'nisn' => $normalizedIdentifier,
                    'password' => $this->password,
                    'role' => 'siswa',
                    'status' => 'active',
                ];

            $authenticated = Auth::attempt($credentials, false);
        } else {
            // Samakan waktu komputasi bcrypt untuk mencegah timing oracle
            Hash::check($this->password, self::DUMMY_BCRYPT_HASH);
        }

        if ($authenticated) {
            $this->clearRateLimiters($clientRateKey, $sessionRateKey, $ipRateKey);

            // Regenerasi session & token CSRF (cegah session fixation)
            if (request()->hasSession()) {
                request()->session()->regenerate();
                request()->session()->put('last_activity_at', now()->timestamp);
            } else {
                session()->regenerate();
                session()->put('last_activity_at', now()->timestamp);
            }

            $user = Auth::user();
            if ($user) {
                $user->updateQuietly(['last_login_at' => now()]);

                if ($user->isSiswa()) {
                    $isDefault = (bool) $user->must_change_password;
                    session([
                        'using_default_password_'.$user->id => $isDefault,
                        'default_password_modal_dismissed_'.$user->id => false,
                    ]);
                }
            }

            $this->auditSuccessfulLogin($normalizedIdentifier);

            return $this->redirect('/dashboard', navigate: true);
        }

        // 8. Login gagal — pesan generik tanpa membocorkan eksistensi akun aktif
        $this->recordFailedAttempt($clientRateKey, $sessionRateKey, $ipRateKey);
        $this->isLoading = false;
        $this->auditFailedLogin('Invalid credentials', $normalizedIdentifier);
        $this->addError('email', 'NIS atau password yang Anda masukkan salah.');
        $this->password = '';
    }

    /**
     * Ambil atau buat token unik per-browser yang disimpan di cookie HttpOnly terenkripsi & sesi.
     */
    protected function resolveClientToken(): string
    {
        $cookieToken = request()->cookie(self::CLIENT_COOKIE_NAME);
        if (is_string($cookieToken) && preg_match('/^[A-Za-z0-9]{32,64}$/', $cookieToken) === 1) {
            session()->put(self::CLIENT_SESSION_KEY, $cookieToken);

            return $cookieToken;
        }

        $sessionToken = session()->get(self::CLIENT_SESSION_KEY);
        if (is_string($sessionToken) && preg_match('/^[A-Za-z0-9]{32,64}$/', $sessionToken) === 1) {
            $this->queueClientCookie($sessionToken);

            return $sessionToken;
        }

        $token = Str::random(40);
        session()->put(self::CLIENT_SESSION_KEY, $token);
        $this->queueClientCookie($token);

        return $token;
    }

    protected function queueClientCookie(string $token): void
    {
        Cookie::queue(Cookie::make(
            self::CLIENT_COOKIE_NAME,
            $token,
            60 * 24,
            '/',
            config('session.domain'),
            (bool) config('session.secure', false),
            true,
            false,
            'lax'
        ));
    }

    protected function clientLockRemainingSeconds(string $clientRateKey, ?string $sessionRateKey): int
    {
        $seconds = 0;

        if (RateLimiter::tooManyAttempts($clientRateKey, self::MAX_CLIENT_ATTEMPTS)) {
            $seconds = max($seconds, RateLimiter::availableIn($clientRateKey));
        }

        if ($sessionRateKey !== null && RateLimiter::tooManyAttempts($sessionRateKey, self::MAX_CLIENT_ATTEMPTS)) {
            $seconds = max($seconds, RateLimiter::availableIn($sessionRateKey));
        }

        return $seconds;
    }

    protected function recordFailedAttempt(string $clientRateKey, ?string $sessionRateKey, string $ipRateKey): void
    {
        RateLimiter::hit($clientRateKey, self::CLIENT_LOCK_SECONDS);

        if ($sessionRateKey !== null) {
            RateLimiter::hit($sessionRateKey, self::CLIENT_LOCK_SECONDS);
        }

        RateLimiter::hit($ipRateKey, self::IP_LOCK_SECONDS);
    }

    protected function clearRateLimiters(string $clientRateKey, ?string $sessionRateKey, string $ipRateKey): void
    {
        RateLimiter::clear($clientRateKey);

        if ($sessionRateKey !== null) {
            RateLimiter::clear($sessionRateKey);
        }

        RateLimiter::clear($ipRateKey);
    }

    /**
     * Audit successful login.
     */
    protected function auditSuccessfulLogin(?string $identifier = null): void
    {
        LoginAudit::create([
            'email' => $identifier ?? $this->email,
            'user_id' => Auth::id(),
            'status' => 'success',
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'attempted_at' => now(),
        ]);
    }

    /**
     * Audit failed login.
     */
    protected function auditFailedLogin(string $reason, ?string $identifier = null): void
    {
        LoginAudit::create([
            'email' => $identifier ?? $this->email,
            'user_id' => null,
            'status' => 'failed',
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'failure_reason' => $reason,
            'attempted_at' => now(),
        ]);
    }

    /**
     * Susun tautan WhatsApp Admin dengan template pesan sesuai kebutuhan.
     *
     * @return list<array{name: string, display_phone: string, wa_number: string, wa_url: string}>
     */
    protected function buildSupportAdmins(string $intent): array
    {
        $admins = config('support.admins', []);
        $prefilledNis = preg_match('/^\d{4,20}$/', trim($this->email)) ? trim($this->email) : '';

        return array_map(function (array $admin) use ($intent, $prefilledNis): array {
            $nisLine = $prefilledNis !== '' ? "NIS: {$prefilledNis}" : 'NIS: ';

            $text = match ($intent) {
                'activation' => "Halo Admin {$admin['name']}, saya ingin mengajukan aktivasi akun Skansaba.dev.\n"
                    ."Nama: \n"
                    ."Kelas/Jurusan: \n"
                    ."{$nisLine}\n\n"
                    .'Berikut saya lampirkan foto Kartu Pelajar SMKN 1 Bantul saya.',
                'forgot_password' => "Halo Admin {$admin['name']}, saya lupa password akun Skansaba.dev dan ingin mengajukan pemulihan/ganti password.\n"
                    ."Nama: \n"
                    ."Kelas/Jurusan: \n"
                    ."{$nisLine}\n\n"
                    .'Berikut saya lampirkan foto Kartu Pelajar SMKN 1 Bantul saya untuk verifikasi.',
                default => "Halo Admin {$admin['name']}, saya membutuhkan bantuan terkait layanan Skansaba.dev.\n"
                    ."Nama: \n"
                    ."Kelas/Jurusan: \n"
                    ."{$nisLine}\n"
                    .'Kendala: ',
            };

            return [
                'name' => $admin['name'],
                'display_phone' => $admin['display_phone'],
                'wa_number' => $admin['wa_number'],
                'wa_url' => 'https://wa.me/'.$admin['wa_number'].'?text='.rawurlencode($text),
            ];
        }, $admins);
    }

    public function render()
    {
        $waIntent = $this->helpTab === 'activation'
            ? 'activation'
            : ($this->supportMode === 'forgot_password' ? 'forgot_password' : 'general');

        return view('livewire.auth.login', [
            'supportAdmins' => $this->buildSupportAdmins($waIntent),
        ]);
    }
}
