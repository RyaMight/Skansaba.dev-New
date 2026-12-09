<?php

use App\Livewire\Components\SidebarMenu;
use App\Livewire\Settings;
use App\Models\User;
use Database\Seeders\SiswaRplSeeder;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;

test('siswa with must_change_password sees warning popup and sidebar alert badge without exposing password', function () {
    $initialPassword = 'TempTestPassword123!';
    $siswa = User::factory()->create([
        'name' => 'Siswa Default Password',
        'nisn' => '0089991111',
        'email' => 'siswa.default@rpl.sch.id',
        'role' => 'siswa',
        'status' => 'active',
        'password' => Hash::make($initialPassword),
        'must_change_password' => true,
    ]);

    expect($siswa->isUsingDefaultPassword())->toBeTrue();

    // Check dashboard renders popup warning without exposing the plaintext password
    $this->actingAs($siswa)
        ->get(route('siswa.profil'))
        ->assertOk()
        ->assertSee('Segera Ganti Password Anda')
        ->assertDontSee($initialPassword);

    // Check sidebar menu has alert badge on Pengaturan
    Livewire::actingAs($siswa)
        ->test(SidebarMenu::class)
        ->assertSee('Pengaturan')
        ->assertViewHas('menuItems', function (array $items) {
            $settingsItem = collect($items)->firstWhere('key', 'settings');

            return ! empty($settingsItem['has_badge']) && $settingsItem['badge_count'] === '!';
        });
});

test('siswa cannot change password to current password and can change to a new valid password', function () {
    $initialPassword = 'TempTestPassword123!';
    $siswa = User::factory()->create([
        'name' => 'Siswa Ganti Password',
        'nisn' => '0089992222',
        'email' => 'siswa.ganti@rpl.sch.id',
        'role' => 'siswa',
        'status' => 'active',
        'password' => Hash::make($initialPassword),
        'must_change_password' => true,
    ]);

    // 1. Rejects changing to the same current password
    Livewire::actingAs($siswa)
        ->test(Settings::class)
        ->assertSee('Password Anda Masih Default')
        ->set('current_password', $initialPassword)
        ->set('password', $initialPassword)
        ->set('password_confirmation', $initialPassword)
        ->call('updateUserPassword')
        ->assertHasErrors(['password']);

    // 2. Accepts valid new password and clears default password warning
    Livewire::actingAs($siswa)
        ->test(Settings::class)
        ->set('current_password', $initialPassword)
        ->set('password', 'PasswordAman2026!')
        ->set('password_confirmation', 'PasswordAman2026!')
        ->call('updateUserPassword')
        ->assertHasNoErrors()
        ->assertSee('Password berhasil diperbarui!')
        ->assertDontSee('Password Anda Masih Default');

    $siswa->refresh();
    expect(Hash::check('PasswordAman2026!', $siswa->password))->toBeTrue();
    expect($siswa->must_change_password)->toBeFalse();
    expect($siswa->isUsingDefaultPassword())->toBeFalse();
});

test('SiswaRplSeeder seeds all 211 siswa accounts idempotently as inactive defaults using env config and removes dummy siswa', function () {
    config([
        'auth.seed.admin_email' => 'admin@rpl.sch.id',
        'auth.seed.admin_password' => 'test-admin-secret-123',
        'auth.seed.guru_email' => 'guru@rpl.sch.id',
        'auth.seed.guru_password' => 'test-guru-secret-123',
        'auth.seed.siswa_password' => 'test-siswa-secret-123',
    ]);

    // Buat akun dummy lama terlebih dahulu untuk memastikan terhapus oleh seeder
    User::create([
        'name' => 'Siswa RPL (Uji Coba)',
        'nisn' => '0061234567',
        'email' => 'siswa@rpl.sch.id',
        'password' => Hash::make('old-dummy-password'),
        'role' => 'siswa',
        'status' => 'active',
    ]);

    $admin = User::create([
        'name' => 'Administrator',
        'email' => 'admin@rpl.sch.id',
        'password' => Hash::make('oldpassword'),
        'role' => 'admin',
        'status' => 'active',
    ]);

    $guru = User::create([
        'name' => 'Guru RPL',
        'email' => 'guru@rpl.sch.id',
        'password' => Hash::make('oldpassword'),
        'role' => 'guru',
        'status' => 'active',
    ]);

    $this->seed(SiswaRplSeeder::class);

    // Pastikan akun dummy 0061234567 sudah terhapus
    expect(User::withTrashed()->where('nisn', '0061234567')->exists())->toBeFalse();
    expect(User::withTrashed()->where('email', 'siswa@rpl.sch.id')->exists())->toBeFalse();

    // Pastikan password Admin & Guru telah diperbarui dari config/env
    expect(Hash::check('test-admin-secret-123', $admin->fresh()->password))->toBeTrue();
    expect(Hash::check('test-guru-secret-123', $guru->fresh()->password))->toBeTrue();

    expect(User::where('role', 'siswa')->whereIn('nisn', array_column(SiswaRplSeeder::SISWA_LIST, 'nisn'))->count())->toBe(211);

    $alief = User::where('nisn', '18332')->first();
    expect($alief)->not->toBeNull();
    expect($alief->name)->toBe('Alief Saktiawan Prananda');
    expect($alief->kelas)->toBe('XI RPL 1');
    expect($alief->email)->toBeNull();
    expect($alief->status)->toBe('inactive');
    expect(Hash::check('test-siswa-secret-123', $alief->password))->toBeTrue();
    expect($alief->must_change_password)->toBeTrue();
    expect($alief->isUsingDefaultPassword())->toBeTrue();

    // Jika admin sudah mengaktifkan akun, re-running seeder tidak menonaktifkan ulang atau menduplikasi
    $alief->update(['status' => 'active']);
    $this->seed(SiswaRplSeeder::class);
    expect(User::where('role', 'siswa')->whereIn('nisn', array_column(SiswaRplSeeder::SISWA_LIST, 'nisn'))->count())->toBe(211);
    expect($alief->fresh()->status)->toBe('active');
});

test('inactive user is immediately logged out by role middleware', function () {
    $siswa = User::factory()->create([
        'role' => 'siswa',
        'status' => 'inactive',
    ]);

    $this->actingAs($siswa)
        ->get(route('siswa.profil'))
        ->assertRedirect(route('login'));

    $this->assertGuest();
});
