<?php

use App\Livewire\Admin\SiswaRplManager;
use App\Livewire\KaryaSiswaPublic;
use App\Livewire\KaryaSiswaVerifikasi;
use App\Models\KaryaSiswa;
use App\Models\User;
use Database\Seeders\GlobalSettingSeeder;
use Database\Seeders\SiswaRplSeeder;
use Livewire\Livewire;

test('verifikasi karya allows preview modal and gives verified tag to student without wiping existing tags or tech stack', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $siswa = User::factory()->create([
        'role' => 'siswa',
        'name' => 'Fajar Pratama',
        'keahlian' => 'Laravel, Tailwind CSS',
        'verified_tags' => 'UI/UX Design', // Siswa already has 1 verified tag
    ]);

    $karya = KaryaSiswa::create([
        'user_id' => $siswa->id,
        'nama_siswa' => $siswa->name,
        'judul' => 'Sistem Presensi RFID',
        'kategori' => 'IoT',
        'kelas' => 'XII RPL 2',
        'tahun' => 2026,
        'status' => 'review',
        'deskripsi' => 'Aplikasi IoT presensi berbasis kartu RFID.',
    ]);

    // Admin opens verification page
    Livewire::actingAs($admin)
        ->test(KaryaSiswaVerifikasi::class)
        ->assertDontSeeHtml('Pratinjau ↗')
        ->assertSeeHtml('Lihat Preview Lengkap')
        ->call('openPreviewModal', $karya->id)
        ->assertSet('previewId', $karya->id)
        ->assertSeeHtml('Preview Portofolio')
        ->call('closePreviewModal')
        ->assertSet('previewId', null)
        ->call('selectTag', $karya->id, 'IoT & Embedded')
        ->assertSet('selectedTag.'.$karya->id, 'IoT & Embedded')
        ->call('openApproveModal', $karya->id)
        ->assertSet('approvingId', $karya->id)
        ->assertSeeHtml('Konfirmasi Publikasi Karya')
        ->call('confirmApprove')
        ->assertSet('approvingId', null);

    // Assert database updated: student now has BOTH verified tags and tech stack intact!
    $karya->refresh();
    $siswa->refresh();

    expect($karya->status)->toBe('published');
    expect($karya->tags)->toBe(['IoT & Embedded']);
    expect($siswa->hasTag('UI/UX Design'))->toBeTrue();
    expect($siswa->hasTag('IoT & Embedded'))->toBeTrue();
    expect($siswa->verified_tags_list)->toContain('UI/UX Design', 'IoT & Embedded');
    expect($siswa->keahlian_list)->toBe(['Laravel', 'Tailwind CSS']);
});

test('siswa rpl manager displays students and allows admin to give and revoke verified tags', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $siswa = User::factory()->create([
        'role' => 'siswa',
        'name' => 'Budi Santoso',
        'kelas' => 'XII RPL 1',
        'verified_tags' => 'Web Development',
        'keahlian' => 'PHP, MySQL',
    ]);

    // Admin gives an additional verified tag
    Livewire::actingAs($admin)
        ->test(SiswaRplManager::class)
        ->assertSee('Budi Santoso')
        ->call('giveTag', $siswa->id, 'Mobile Development');

    $siswa->refresh();
    expect($siswa->hasTag('Web Development'))->toBeTrue();
    expect($siswa->hasTag('Mobile Development'))->toBeTrue();
    expect(count($siswa->verified_tags_list))->toBe(2);
    expect($siswa->keahlian_list)->toBe(['PHP', 'MySQL']);

    // Admin revokes the first tag
    Livewire::actingAs($admin)
        ->test(SiswaRplManager::class)
        ->call('revokeTag', $siswa->id, 'Web Development');

    $siswa->refresh();
    expect($siswa->hasTag('Web Development'))->toBeFalse();
    expect($siswa->hasTag('Mobile Development'))->toBeTrue();
    expect($siswa->verified_tags_list)->toBe(['Mobile Development']);
});

test('admin can create new student with strictly role siswa in siswa rpl manager', function () {
    $admin = User::factory()->create(['role' => 'admin']);

    // Admin creates new student (role automatically strictly 'siswa')
    Livewire::actingAs($admin)
        ->test(SiswaRplManager::class)
        ->call('openCreateModal')
        ->set('name', 'Rina Wulandari')
        ->set('nisn', '0089876543')
        ->set('kelas', 'XI RPL 2')
        ->set('email', 'rina.wulandari@skansaba.sch.id')
        ->set('password', 'password123')
        ->set('status', 'active')
        ->set('verified_tag', 'UI/UX Design')
        ->call('createStudent')
        ->assertHasNoErrors();

    $newStudent = User::where('email', 'rina.wulandari@skansaba.sch.id')->first();
    expect($newStudent)->not->toBeNull();
    expect($newStudent->name)->toBe('Rina Wulandari');
    expect($newStudent->role)->toBe('siswa');
    expect($newStudent->verified_tags)->toBe('UI/UX Design');
});

test('non admin or guru cannot access siswa rpl manager', function () {
    $siswa = User::factory()->create(['role' => 'siswa']);

    Livewire::actingAs($siswa)
        ->test(SiswaRplManager::class)
        ->assertForbidden();
});

test('public karya siswa page displays real 35 siswa profiles and strictly real published karya from database', function () {
    $this->seed(GlobalSettingSeeder::class);
    $this->seed(SiswaRplSeeder::class);

    $kalis = User::where('nisn', '18346')->firstOrFail();

    // Publish a new karya by a student and ensure it appears on the public page
    $newKarya = KaryaSiswa::create([
        'user_id' => $kalis->id,
        'nama_siswa' => $kalis->name,
        'judul' => 'Skansaba DevOps Monitor',
        'kategori' => 'Web Development',
        'teknologi' => ['Laravel', 'Docker'],
        'kelas' => 'XI RPL 1',
        'tahun' => 2026,
        'status' => 'published',
        'published_at' => now()->addMinute(),
        'deskripsi' => 'Aplikasi pemantauan container server sekolah.',
    ]);

    Livewire::test(KaryaSiswaPublic::class)
        ->set('activeTab', 'profil')
        // Real seeded students appear in paginated Profil Siswa (Kalis sorted #1 because of published karya)
        ->assertSee('Kalis Lintang Pradipta')
        ->assertSee($kalis->profil_url)
        // NISN should not be displayed in karya / profil siswa public view
        ->assertDontSee($kalis->nisn)
        // Searching finds students on later pages cleanly
        ->set('search', 'Zakian Akbar Maulana')
        ->assertSee('Zakian Akbar Maulana')
        ->set('search', '')
        ->set('activeTab', 'karya')
        // Real published karya appear in Karya Siswa
        ->assertSee('Skansaba DevOps Monitor')
        ->assertSee(route('karya.detail', $newKarya->id))
        // No hardcoded dummy data should appear
        ->assertDontSee('Sistem Informasi Perpustakaan');
});

test('public karya siswa search does not enumerate students by nisn', function () {
    $this->seed(GlobalSettingSeeder::class);
    $this->seed(SiswaRplSeeder::class);

    $kalis = User::where('nisn', '18346')->firstOrFail();

    Livewire::test(KaryaSiswaPublic::class)
        ->set('activeTab', 'profil')
        ->set('search', $kalis->nisn)
        ->assertDontSee($kalis->name);
});
