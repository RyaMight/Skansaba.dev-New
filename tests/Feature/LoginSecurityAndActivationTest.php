<?php

use App\Livewire\Admin\SiswaRplManager;
use App\Livewire\Auth\Login;
use App\Livewire\KaryaSiswaPublic;
use App\Models\LoginAudit;
use App\Models\ModerationLog;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\Livewire;

beforeEach(function () {
    RateLimiter::clear('login:ip:127.0.0.1');
});

test('inactive student cannot login even with correct password and sees activation notice without leaking profile info', function () {
    $siswa = User::factory()->create([
        'name' => 'Budi Rahasia',
        'nisn' => '18999',
        'kelas' => 'X RPL 1',
        'email' => null,
        'role' => 'siswa',
        'status' => 'inactive',
        'password' => Hash::make('PasswordDefault123'),
        'must_change_password' => true,
    ]);

    Livewire::test(Login::class)
        ->set('email', '18999')
        ->set('password', 'PasswordDefault123')
        ->call('login')
        ->assertSet('showActivationNotice', true)
        ->assertSet('password', '')
        ->assertSee('Akun Belum Aktif')
        ->assertSee('Buka Help (Aktivasi Akun)')
        ->assertDontSee('Budi Rahasia')
        ->assertDontSee('X RPL 1')
        ->assertDontSee('Email hanya');

    $this->assertGuest();
    expect(LoginAudit::failed()->where('email', '18999')->where('failure_reason', 'Account pending activation')->exists())->toBeTrue();
});

test('siswa can only login with NIS and cannot login via email or username', function () {
    $siswa = User::factory()->create([
        'name' => 'Siti Aktif',
        'nisn' => '18998',
        'username' => 'siti-aktif',
        'email' => 'siti.pribadi@example.com',
        'role' => 'siswa',
        'status' => 'active',
        'password' => Hash::make('RahasiaSiswa99'),
    ]);

    // Email milik siswa ditolak
    Livewire::test(Login::class)
        ->set('email', 'siti.pribadi@example.com')
        ->set('password', 'RahasiaSiswa99')
        ->call('login')
        ->assertHasErrors(['email']);
    $this->assertGuest();

    // Username / nama siswa ditolak
    Livewire::test(Login::class)
        ->set('email', 'siti-aktif')
        ->set('password', 'RahasiaSiswa99')
        ->call('login')
        ->assertHasErrors(['email']);
    $this->assertGuest();

    // NIS dengan password benar berhasil login
    Livewire::test(Login::class)
        ->set('email', '18998')
        ->set('password', 'RahasiaSiswa99')
        ->call('login')
        ->assertHasNoErrors()
        ->assertRedirect('/dashboard');

    $this->assertAuthenticatedAs($siswa);
});

test('admin and guru can still login using email', function () {
    $admin = User::factory()->create([
        'email' => 'admin.khusus@skansaba.sch.id',
        'role' => 'admin',
        'status' => 'active',
        'password' => Hash::make('AdminSuperAman99'),
    ]);

    Livewire::test(Login::class)
        ->set('email', 'admin.khusus@skansaba.sch.id')
        ->set('password', 'AdminSuperAman99')
        ->call('login')
        ->assertHasNoErrors()
        ->assertRedirect('/dashboard');

    $this->assertAuthenticatedAs($admin);
});

test('login help modal displays activation steps, contact service, forgot password, and all 4 admin contacts without internal explanations', function () {
    Livewire::test(Login::class)
        ->assertDontSee('Email hanya')
        ->assertDontSee('Demi keamanan')
        ->call('openHelp', 'activation')
        ->assertSet('showHelpModal', true)
        ->assertSet('helpTab', 'activation')
        ->assertSee('Tata Cara Aktivasi Akun')
        ->assertSee('Kartu Pelajar SMKN 1 Bantul')
        ->assertDontSee('Demi keamanan')
        ->assertSee('Kalis')
        ->assertSee('+62 895-3254-44602')
        ->assertSee('Azka')
        ->assertSee('+62 831-0915-0538')
        ->assertSee('Arya')
        ->assertSee('+62 856-4797-1700')
        ->assertSee('Rishafy')
        ->assertSee('+62 857-8634-3991')
        ->call('openHelp', 'support', 'forgot_password')
        ->assertSet('helpTab', 'support')
        ->assertSet('supportMode', 'forgot_password')
        ->assertSee('Pemulihan / Ganti Password')
        ->assertDontSee('Untuk mencegah penyalahgunaan')
        ->call('setSupportMode', 'general')
        ->assertSee('Contact Service');
});

test('deactivating student kills active sessions, blocks settings and edits, but keeps public profile visible', function () {
    $admin = User::factory()->create(['role' => 'admin', 'status' => 'active']);
    $siswa = User::factory()->create([
        'name' => 'Siswa Publik Terkunci',
        'nisn' => '18997',
        'kelas' => 'XI TKJ 1',
        'username' => 'siswa-publik-terkunci',
        'role' => 'siswa',
        'status' => 'active',
        'password' => Hash::make('PasswordAman123'),
    ]);

    // Simulasikan sesi database aktif
    if (config('session.driver') === 'database') {
        DB::table(config('session.table', 'sessions'))->insert([
            'id' => 'test-session-token-123',
            'user_id' => $siswa->id,
            'ip_address' => '127.0.0.1',
            'user_agent' => 'Pest',
            'payload' => 'a:0:{}',
            'last_activity' => now()->timestamp,
        ]);
    }

    // Admin menonaktifkan akun
    Livewire::actingAs($admin)
        ->test(SiswaRplManager::class)
        ->call('toggleStatus', $siswa->id)
        ->assertHasNoErrors();

    $siswa->refresh();
    expect($siswa->status)->toBe('inactive');
    expect(ModerationLog::where('action', 'account.deactivated')->where('target_user_id', $siswa->id)->exists())->toBeTrue();

    if (config('session.driver') === 'database') {
        expect(DB::table(config('session.table', 'sessions'))->where('user_id', $siswa->id)->exists())->toBeFalse();
    }

    // Siswa yang sudah nonaktif langsung dikeluarkan bahkan di halaman /settings
    $this->actingAs($siswa)
        ->get(route('settings'))
        ->assertRedirect(route('login'));
    $this->assertGuest();

    // Profil publik tetap bisa dibuka secara read-only & tampil di daftar Profil Siswa
    // Keterangan kelas (XI TKJ 1) TIDAK boleh tampil di publik — hanya jurusan (TKJ)
    $this->get(route('profil.public', $siswa->username))
        ->assertOk()
        ->assertSee('Siswa Publik Terkunci')
        ->assertSee('TKJ')
        ->assertDontSee('XI TKJ 1')
        ->assertDontSee('Edit Profil');

    Livewire::test(KaryaSiswaPublic::class)
        ->set('activeTab', 'profil')
        ->assertSee('Siswa Publik Terkunci')
        ->assertSee('Teknik Komputer dan Jaringan')
        ->assertDontSee('XI TKJ 1');
});

test('admin can create student from any SMKN 1 Bantul jurusan without email defaulting to inactive', function () {
    $admin = User::factory()->create(['role' => 'admin', 'status' => 'active']);

    Livewire::actingAs($admin)
        ->test(SiswaRplManager::class)
        ->call('openCreateModal')
        ->assertSet('status', 'inactive')
        ->set('name', 'Dewi Anggraeni')
        ->set('nisn', '19101')
        ->set('tingkat', 'X')
        ->set('jurusan', 'DKV')
        ->set('rombel', '2')
        ->set('password', 'PasswordAwal2026')
        ->call('createStudent')
        ->assertHasNoErrors();

    $student = User::where('nisn', '19101')->first();
    expect($student)->not->toBeNull();
    expect($student->kelas)->toBe('X DKV 2');
    expect($student->jurusan)->toBe('DKV');
    expect($student->email)->toBeNull();
    expect($student->role)->toBe('siswa');
    expect($student->status)->toBe('inactive');
    expect($student->must_change_password)->toBeTrue();
    expect($student->jurusan_name)->toBe('Desain Komunikasi Visual');
});

test('admin can reset student password and clear failed login lockouts', function () {
    $admin = User::factory()->create(['role' => 'admin', 'status' => 'active']);
    $siswa = User::factory()->create([
        'nisn' => '19102',
        'role' => 'siswa',
        'status' => 'active',
        'password' => Hash::make('OldPassword99'),
        'must_change_password' => false,
    ]);

    foreach (range(1, 5) as $i) {
        LoginAudit::create([
            'email' => '19102',
            'status' => 'failed',
            'ip_address' => '127.0.0.1',
            'failure_reason' => 'Invalid credentials',
            'attempted_at' => now()->subMinutes($i),
        ]);
    }

    Livewire::actingAs($admin)
        ->test(SiswaRplManager::class)
        ->call('openResetPasswordModal', $siswa->id)
        ->set('resetPassword', 'BaruReset2026')
        ->call('resetStudentPassword')
        ->assertHasNoErrors();

    $siswa->refresh();
    expect(Hash::check('BaruReset2026', $siswa->password))->toBeTrue();
    expect($siswa->must_change_password)->toBeTrue();
    expect(LoginAudit::failed()->where('email', '19102')->count())->toBe(0);
    expect(ModerationLog::where('action', 'password.reset')->where('target_user_id', $siswa->id)->exists())->toBeTrue();
});

test('login page sends baseline security headers and throttles repeated inactive NIS probing', function () {
    $this->get(route('login'))
        ->assertOk()
        ->assertHeader('X-Content-Type-Options', 'nosniff')
        ->assertHeader('X-Frame-Options', 'SAMEORIGIN')
        ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');

    User::factory()->create([
        'nisn' => '19200',
        'role' => 'siswa',
        'status' => 'inactive',
        'password' => Hash::make('SomePass123'),
    ]);

    // 8 percobaan beruntun dari IP sama akan memicu rate limit pada percobaan ke-9
    for ($i = 0; $i < 8; $i++) {
        Livewire::test(Login::class)
            ->set('email', '19200')
            ->set('password', 'WrongPass123')
            ->call('login');
    }

    Livewire::test(Login::class)
        ->set('email', '19200')
        ->set('password', 'WrongPass123')
        ->call('login')
        ->assertHasErrors(['email'])
        ->assertSet('showActivationNotice', false);
});

test('spamming wrong password blocks only the attacker session/cookie without locking the real account owner', function () {
    $victim = User::factory()->create([
        'nisn' => '19300',
        'role' => 'siswa',
        'status' => 'active',
        'password' => Hash::make('PasswordAsli2026'),
    ]);

    // Pelaku melakukan 5 percobaan password salah terhadap NIS korban dari sesi/cookie miliknya
    for ($i = 0; $i < 5; $i++) {
        Livewire::test(Login::class)
            ->set('email', '19300')
            ->set('password', 'PasswordSalah999')
            ->call('login')
            ->assertHasErrors(['email']);
    }

    $attackerToken = session()->get('login_client_token');
    expect($attackerToken)->toBeString()->not->toBeEmpty();

    // Percobaan ke-6 pelaku diblokir pada perangkat/browser pelaku bahkan jika memasukkan password benar
    Livewire::test(Login::class)
        ->set('email', '19300')
        ->set('password', 'PasswordAsli2026')
        ->call('login')
        ->assertHasErrors(['email'])
        ->assertSee('perangkat/browser ini');
    $this->assertGuest();

    // Pelaku tetap terblokir meski membuat sesi baru selama cookie skansaba_login_client masih sama
    session()->invalidate();

    Livewire::withCookie(Login::CLIENT_COOKIE_NAME, $attackerToken)
        ->test(Login::class)
        ->set('email', '19300')
        ->set('password', 'PasswordAsli2026')
        ->call('login')
        ->assertHasErrors(['email'])
        ->assertSee('perangkat/browser ini');
    $this->assertGuest();

    // Pemilik asli dari browser/sesi berbeda (cookie berbeda) langsung bisa login tanpa terkunci
    session()->invalidate();

    Livewire::withCookie(Login::CLIENT_COOKIE_NAME, str_repeat('b', 40))
        ->test(Login::class)
        ->set('email', '19300')
        ->set('password', 'PasswordAsli2026')
        ->call('login')
        ->assertHasNoErrors()
        ->assertRedirect('/dashboard');

    $this->assertAuthenticatedAs($victim);
});
