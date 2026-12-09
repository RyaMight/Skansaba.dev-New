<?php

namespace App\Livewire\Auth;

use App\Models\LoginAudit;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('components.layouts.guest')]
#[Title('Masuk — Skansaba.dev')]
class Login extends Component
{
    private const DUMMY_BCRYPT_HASH = '$2y$12$usesomesillystringfore7hnbRJHxXVLeakoG8K30oukPsA.ztMG';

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
        'email.required' => 'NIS wajib diisi (atau email khusus untuk Admin/Guru).',
        'email.max' => 'Identitas login terlalu panjang.',
        'password.required' => 'Password wajib diisi.',
        'password.min' => 'Password minimal :min karakter.',
        'password.max' => 'Password terlalu panjang.',
    ];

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
     * activation gate, rate limiting, and brute-force protection.
     */
    public function login()
    {
        $this->showActivationNotice = false;
        $this->resetErrorBag();

        // 1. IP-based rate limiting (melindungi dari brute force & scanning NIS)
        $ipRateKey = 'login:ip:'.request()->ip();

        if (RateLimiter::tooManyAttempts($ipRateKey, 8)) {
            $seconds = RateLimiter::availableIn($ipRateKey);
            $this->addError('email', "Terlalu banyak percobaan login dari perangkat ini. Silakan coba lagi dalam {$seconds} detik.");
            $this->auditFailedLogin('Rate limit exceeded');
            $this->password = '';

            return;
        }

        // Trim input agar copy-paste NIS/Email dengan spasi tidak gagal
        $this->email = trim($this->email);

        // 2. Validasi input dasar
        $this->validate();

        $this->isLoading = true;

        $identifier = $this->email;
        $isEmail = filter_var($identifier, FILTER_VALIDATE_EMAIL) !== false;
        $isNis = preg_match('/^\d{4,20}$/', $identifier) === 1;

        // 3. Tolak format selain NIS (angka) atau email (admin/guru)
        if (! $isEmail && ! $isNis) {
            RateLimiter::hit($ipRateKey, 300);
            $this->isLoading = false;
            $this->auditFailedLogin('Invalid identifier format');
            $this->addError('email', 'Login siswa hanya menggunakan NIS (angka). Email hanya berlaku untuk akun Admin/Guru.');
            $this->password = '';

            return;
        }

        // 4. Cari akun sesuai aturan ketat:
        //    - Email: HANYA untuk akun khusus (admin / guru). Siswa DILARANG login via email.
        //    - NIS: HANYA untuk akun siswa.
        $normalizedIdentifier = $isEmail ? mb_strtolower($identifier) : $identifier;
        $existingUser = $isEmail
            ? User::where('email', $normalizedIdentifier)->whereIn('role', ['admin', 'guru'])->first()
            : User::where('nisn', $normalizedIdentifier)->where('role', 'siswa')->first();

        // 5. Identifier-based lockout (5 percobaan gagal dalam 15 menit)
        $identifiers = array_values(array_unique(array_filter([
            $normalizedIdentifier,
            $existingUser?->nisn,
            $existingUser && ! $existingUser->isSiswa() ? $existingUser->email : null,
        ])));

        $failedAttempts = 0;
        foreach ($identifiers as $auditId) {
            $failedAttempts = max($failedAttempts, LoginAudit::countRecentFailedAttempts($auditId, 15));
        }

        if ($failedAttempts >= 5) {
            $this->isLoading = false;
            $oldestFailed = LoginAudit::failed()
                ->whereIn('email', $identifiers)
                ->where('attempted_at', '>=', now()->subMinutes(15))
                ->orderBy('attempted_at', 'asc')
                ->first();

            $remainingMinutes = 15;
            if ($oldestFailed && $oldestFailed->attempted_at) {
                $secondsLeft = max(0, 15 * 60 - now()->diffInSeconds($oldestFailed->attempted_at));
                $remainingMinutes = max(1, (int) ceil($secondsLeft / 60));
            }

            $this->addError('email', "Akun ini diblokir sementara karena terlalu banyak percobaan gagal. Coba lagi dalam {$remainingMinutes} menit atau hubungi Admin melalui menu Bantuan.");
            $this->auditFailedLogin('Account temporarily blocked', $normalizedIdentifier);
            $this->password = '';

            return;
        }

        // 6. Gerbang aktivasi: akun nonaktif/belum aktif TIDAK BOLEH masuk dan
        //    password TIDAK diverifikasi (mencegah password oracle pada akun nonaktif).
        if ($existingUser && ! $existingUser->isActive()) {
            RateLimiter::hit($ipRateKey, 300);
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
            RateLimiter::clear($ipRateKey);
            LoginAudit::whereIn('email', $identifiers)->where('status', 'failed')->delete();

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
        RateLimiter::hit($ipRateKey, 300);
        $this->isLoading = false;
        $this->auditFailedLogin('Invalid credentials', $normalizedIdentifier);
        $this->addError('email', 'NIS atau password yang Anda masukkan salah.');
        $this->password = '';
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
