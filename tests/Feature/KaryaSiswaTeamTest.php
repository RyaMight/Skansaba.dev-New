<?php

use App\Livewire\Components\SidebarMenu;
use App\Livewire\KaryaSiswaDetail;
use App\Livewire\KaryaSiswaManager;
use App\Livewire\KaryaSiswaPublic;
use App\Livewire\KaryaSiswaVerifikasi;
use App\Livewire\ProfilPublik;
use App\Livewire\Siswa\ProfilDashboard;
use App\Models\KaryaLog;
use App\Models\KaryaSiswa;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

function createTeamKaryaFixture(User $lead, array $membersWithRoles = [], array $overrides = []): KaryaSiswa
{
    $karya = KaryaSiswa::create(array_merge([
        'user_id' => $lead->id,
        'nama_siswa' => $lead->name,
        'kelas' => $lead->kelas ?: 'XII RPL 2',
        'tahun' => 2026,
        'judul' => 'Skansaba Pay',
        'deskripsi_singkat' => 'Pembayaran kantin sekolah digital berbasis QRIS.',
        'deskripsi' => 'Aplikasi pembayaran non-tunai kantin sekolah menggunakan QRIS dinamis dan saldo siswa.',
        'kategori' => 'web',
        'tipe_karya' => KaryaSiswa::TIPE_TEAM,
        'nama_tim' => 'Tim Skansaba Labs',
        'peran_pembuat' => 'Project Lead & Backend',
        'teknologi' => ['Laravel', 'Livewire', 'Tailwind CSS'],
        'status' => 'published',
        'published_at' => now(),
    ], $overrides));

    $sync = [];
    foreach (array_values($membersWithRoles) as $index => $entry) {
        $sync[$entry['user']->id] = [
            'peran' => $entry['peran'] ?? null,
            'urutan' => $index + 1,
        ];
    }

    if ($sync !== []) {
        $karya->members()->sync($sync);
    }

    return $karya->fresh(['user', 'members']);
}

test('siswa can create karya team with teammates and roles and switch back to personal', function () {
    Storage::fake('public');

    $lead = User::factory()->create([
        'role' => 'siswa',
        'status' => 'active',
        'name' => 'Ahmad Faiz',
        'kelas' => 'XII RPL 2',
    ]);

    $member1 = User::factory()->create([
        'role' => 'siswa',
        'status' => 'active',
        'name' => 'Kalis Lintang',
        'kelas' => 'XII RPL 2',
    ]);

    $member2 = User::factory()->create([
        'role' => 'siswa',
        'status' => 'active',
        'name' => 'Dina Nurul',
        'kelas' => 'XII RPL 1',
    ]);

    $cover = UploadedFile::fake()->image('cover.png', 800, 600);
    $shot = UploadedFile::fake()->image('shot.png', 800, 600);
    $bukti = UploadedFile::fake()->create('bukti.pdf', 100, 'application/pdf');

    $component = Livewire::actingAs($lead)
        ->test(KaryaSiswaManager::class)
        ->call('openCreateModal')
        ->set('judul', 'Skansaba Pay Digital')
        ->set('tipe_karya', KaryaSiswa::TIPE_TEAM)
        ->set('nama_tim', 'Tim Skansaba Labs')
        ->set('peran_pembuat', 'Project Lead & Backend')
        ->call('addTeamMember', $member1->id)
        ->call('addTeamMember', $member2->id)
        ->set('team_members.0.peran', 'Frontend & UI/UX')
        ->set('team_members.1.peran', 'Database & QA')
        ->set('kategori', 'web')
        ->set('teknologi', 'Laravel, Livewire, Tailwind CSS')
        ->set('deskripsi_singkat', 'Sistem pembayaran kantin sekolah berbasis QRIS.')
        ->set('deskripsi', 'Aplikasi pembayaran kantin sekolah non-tunai menggunakan QRIS dinamis dan saldo siswa.')
        ->set('cover_image', $cover)
        ->set('screenshots', [$shot])
        ->set('bukti_files', [$bukti])
        ->call('save', 'draft')
        ->assertHasNoErrors()
        ->assertSet('showCreateModal', false);

    $karya = KaryaSiswa::with('members')->where('judul', 'Skansaba Pay Digital')->firstOrFail();

    expect($karya->tipe_karya)->toBe(KaryaSiswa::TIPE_TEAM)
        ->and($karya->isTeam())->toBeTrue()
        ->and($karya->nama_tim)->toBe('Tim Skansaba Labs')
        ->and($karya->peran_pembuat)->toBe('Project Lead & Backend')
        ->and($karya->status)->toBe('draft')
        ->and($karya->members)->toHaveCount(2)
        ->and($karya->members[0]->id)->toBe($member1->id)
        ->and($karya->members[0]->pivot->peran)->toBe('Frontend & UI/UX')
        ->and($karya->members[1]->id)->toBe($member2->id)
        ->and($karya->members[1]->pivot->peran)->toBe('Database & QA');

    // Switch back to Personal during edit -> detaches members and clears team metadata
    $component->call('openEditModal', $karya->id)
        ->assertSet('tipe_karya', KaryaSiswa::TIPE_TEAM)
        ->assertCount('team_members', 2)
        ->set('tipe_karya', KaryaSiswa::TIPE_PERSONAL)
        ->call('save', 'draft')
        ->assertHasNoErrors();

    $karya->refresh();
    expect($karya->tipe_karya)->toBe(KaryaSiswa::TIPE_PERSONAL)
        ->and($karya->isTeam())->toBeFalse()
        ->and($karya->nama_tim)->toBeNull()
        ->and($karya->peran_pembuat)->toBeNull()
        ->and($karya->members()->count())->toBe(0);
});

test('karya team validation requires at least one active student member and blocks self or non-siswa', function () {
    Storage::fake('public');

    $lead = User::factory()->create(['role' => 'siswa', 'status' => 'active']);
    $guru = User::factory()->create(['role' => 'guru', 'status' => 'active']);

    $cover = UploadedFile::fake()->image('cover.png', 800, 600);
    $shot = UploadedFile::fake()->image('shot.png', 800, 600);
    $bukti = UploadedFile::fake()->create('bukti.pdf', 100, 'application/pdf');

    // 1. No members added when tipe_karya = team
    Livewire::actingAs($lead)
        ->test(KaryaSiswaManager::class)
        ->call('openCreateModal')
        ->set('judul', 'Tim Kosong')
        ->set('tipe_karya', KaryaSiswa::TIPE_TEAM)
        ->set('kategori', 'web')
        ->set('teknologi', 'Laravel')
        ->set('deskripsi_singkat', 'Deskripsi singkat proyek tim kosong.')
        ->set('deskripsi', 'Deskripsi lengkap proyek tim kosong untuk pengujian validasi.')
        ->set('cover_image', $cover)
        ->set('screenshots', [$shot])
        ->set('bukti_files', [$bukti])
        ->call('save', 'draft')
        ->assertHasErrors(['team_members']);

    // 2. Directly injecting self or non-siswa user_id is rejected
    Livewire::actingAs($lead)
        ->test(KaryaSiswaManager::class)
        ->call('openCreateModal')
        ->set('judul', 'Tim Tidak Valid')
        ->set('tipe_karya', KaryaSiswa::TIPE_TEAM)
        ->set('team_members', [
            ['user_id' => $lead->id, 'name' => $lead->name, 'kelas' => 'XII', 'username' => null, 'photo_url' => null, 'initials' => 'A', 'peran' => 'Lead'],
            ['user_id' => $guru->id, 'name' => $guru->name, 'kelas' => null, 'username' => null, 'photo_url' => null, 'initials' => 'G', 'peran' => 'Mentor'],
        ])
        ->set('kategori', 'web')
        ->set('teknologi', 'Laravel')
        ->set('deskripsi_singkat', 'Deskripsi singkat proyek tim tidak valid.')
        ->set('deskripsi', 'Deskripsi lengkap proyek tim tidak valid untuk pengujian validasi.')
        ->set('cover_image', UploadedFile::fake()->image('cover2.png', 800, 600))
        ->set('screenshots', [UploadedFile::fake()->image('shot2.png', 800, 600)])
        ->set('bukti_files', [UploadedFile::fake()->create('bukti2.pdf', 100, 'application/pdf')])
        ->call('save', 'draft')
        ->assertHasErrors(['team_members.0.user_id', 'team_members.1.user_id']);
});

test('teammate can view team karya in karya saya and detail modal but cannot edit submit or delete', function () {
    $lead = User::factory()->create(['role' => 'siswa', 'status' => 'active', 'name' => 'Ahmad Faiz']);
    $member = User::factory()->create(['role' => 'siswa', 'status' => 'active', 'name' => 'Kalis Lintang']);

    $karya = createTeamKaryaFixture($lead, [
        ['user' => $member, 'peran' => 'Frontend & UI/UX'],
    ], [
        'status' => 'draft',
        'published_at' => null,
    ]);

    $component = Livewire::actingAs($member)
        ->test(KaryaSiswaManager::class)
        ->assertSee('Skansaba Pay')
        ->assertSee('Anggota Tim')
        ->assertDontSee('Ajukan Verifikasi');

    $component->call('openDetailModal', $karya->id)
        ->assertSet('showDetailModal', true)
        ->assertSee('Kontributor Tim')
        ->assertSee('Ahmad Faiz')
        ->assertSee('Kalis Lintang')
        ->assertSee('Frontend & UI/UX');

    // Cannot edit, submit, or delete
    $component->call('openEditModal', $karya->id)
        ->assertSet('showCreateModal', false)
        ->assertSee('tidak memiliki hak akses');

    $component->call('confirmSubmitDraft', $karya->id)
        ->assertSet('confirmingSubmitId', null);

    $component->call('submitDraft', $karya->id)
        ->assertSee('tidak memiliki hak akses');

    $component->call('confirmDelete', $karya->id)
        ->assertSet('confirmingDeleteId', null);

    expect($karya->fresh()->status)->toBe('draft');
});

test('public karya page filters personal vs team, shows team badge only for team, and searches by member name', function () {
    $lead = User::factory()->create(['role' => 'siswa', 'status' => 'active', 'name' => 'Ahmad Faiz']);
    $member = User::factory()->create(['role' => 'siswa', 'status' => 'active', 'name' => 'Dina Nurul']);

    createTeamKaryaFixture($lead, [
        ['user' => $member, 'peran' => 'UI/UX Designer'],
    ], [
        'judul' => 'Proyek Tim Hebat',
    ]);

    KaryaSiswa::create([
        'user_id' => $lead->id,
        'nama_siswa' => $lead->name,
        'kelas' => 'XII RPL 2',
        'tahun' => 2026,
        'judul' => 'Proyek Personal Mandiri',
        'deskripsi_singkat' => 'Aplikasi catatan pribadi.',
        'deskripsi' => 'Aplikasi catatan pribadi berbasis web untuk siswa.',
        'kategori' => 'web',
        'tipe_karya' => KaryaSiswa::TIPE_PERSONAL,
        'status' => 'published',
        'published_at' => now(),
    ]);

    // Default (Semua): both appear
    Livewire::test(KaryaSiswaPublic::class)
        ->assertSee('Proyek Tim Hebat')
        ->assertSee('Proyek Personal Mandiri')
        ->assertSee('2 kontributor')
        // Filter Personal: only personal appears, no kontributor badge
        ->set('filterTipe', KaryaSiswa::TIPE_PERSONAL)
        ->assertSee('Proyek Personal Mandiri')
        ->assertDontSee('Proyek Tim Hebat')
        ->assertDontSee('kontributor')
        // Filter Team: only team appears
        ->set('filterTipe', KaryaSiswa::TIPE_TEAM)
        ->assertSee('Proyek Tim Hebat')
        ->assertDontSee('Proyek Personal Mandiri')
        // Reset and search by teammate name
        ->call('resetFilters')
        ->set('search', 'Dina Nurul')
        ->assertSee('Proyek Tim Hebat')
        ->assertDontSee('Proyek Personal Mandiri');
});

test('karya detail renders github style contributors and allows teammate unpublished preview', function () {
    $lead = User::factory()->create(['role' => 'siswa', 'status' => 'active', 'name' => 'Ahmad Faiz', 'username' => 'ahmadfaiz']);
    $member = User::factory()->create(['role' => 'siswa', 'status' => 'active', 'name' => 'Kalis Lintang', 'username' => 'kalislintang']);
    $outsider = User::factory()->create(['role' => 'siswa', 'status' => 'active', 'name' => 'Siswa Lain']);

    $draftTeam = createTeamKaryaFixture($lead, [
        ['user' => $member, 'peran' => 'Frontend & UI/UX'],
    ], [
        'judul' => 'Draft Tim Preview',
        'status' => 'draft',
        'published_at' => null,
    ]);

    // Teammate can preview unpublished team draft
    Livewire::actingAs($member)
        ->test(KaryaSiswaDetail::class, ['id' => $draftTeam->id])
        ->assertSee('Draft Tim Preview')
        ->assertSee('Kontributor Proyek')
        ->assertSee('Ahmad Faiz')
        ->assertSee('Project Lead & Backend')
        ->assertSee('Kalis Lintang')
        ->assertSee('Frontend & UI/UX')
        ->assertSeeHtml($lead->profil_url)
        ->assertSeeHtml($member->profil_url);

    // Outsider student gets 404 on unpublished draft
    $this->actingAs($outsider)
        ->get(route('karya.detail', $draftTeam->id))
        ->assertNotFound();
});

test('team karya appears on teammate public profile, profil tab, and dashboard stats', function () {
    $lead = User::factory()->create(['role' => 'siswa', 'status' => 'active', 'name' => 'Ahmad Faiz', 'username' => 'ahmadfaiz']);
    $member = User::factory()->create(['role' => 'siswa', 'status' => 'active', 'name' => 'Kalis Lintang', 'username' => 'kalislintang']);

    createTeamKaryaFixture($lead, [
        ['user' => $member, 'peran' => 'Frontend & UI/UX'],
    ], [
        'judul' => 'Aplikasi Kantin Tim',
    ]);

    // Profil publik anggota tim menampilkan karya tim + badge Team dan jumlah kontributor
    Livewire::test(ProfilPublik::class, ['slug' => 'kalislintang'])
        ->assertSee('Aplikasi Kantin Tim')
        ->assertSee('Team')
        ->assertSee('2 kontributor');

    // Tab Profil Siswa di /karya?tab=profil menghitung karya tim anggota & dapat dicari via judul karya tim
    Livewire::test(KaryaSiswaPublic::class, ['activeTab' => 'profil'])
        ->set('filterProfil', 'with_karya')
        ->assertSee('Memiliki Karya (2)')
        ->assertSee('Kalis Lintang')
        ->set('search', 'Aplikasi Kantin Tim')
        ->assertSee('Kalis Lintang');

    // Dashboard siswa anggota ikut menghitung karya tim
    Livewire::actingAs($member)
        ->test(ProfilDashboard::class)
        ->assertViewHas('karyaCount', 1);
});

test('moderator who is a team member cannot see or moderate own team karya', function () {
    $lead = User::factory()->create(['role' => 'siswa', 'status' => 'active', 'name' => 'Ahmad Faiz']);
    $moderatorMember = User::factory()->create(['role' => 'siswa', 'status' => 'active', 'is_moderator' => true, 'name' => 'Mod Anggota']);
    $otherModerator = User::factory()->create(['role' => 'siswa', 'status' => 'active', 'is_moderator' => true, 'name' => 'Mod Lain']);

    $reviewTeam = createTeamKaryaFixture($lead, [
        ['user' => $moderatorMember, 'peran' => 'Backend'],
    ], [
        'judul' => 'Review Tim Moderator',
        'status' => 'review',
        'published_at' => null,
    ]);

    // Sidebar badge excludes team karya for moderatorMember, includes for otherModerator
    Livewire::actingAs($moderatorMember)
        ->test(SidebarMenu::class)
        ->assertDontSee('karya siswa lain perlu verifikasi');

    Livewire::actingAs($otherModerator)
        ->test(SidebarMenu::class)
        ->assertSeeHtml('1 karya siswa lain perlu verifikasi');

    // KaryaSiswaVerifikasi hides and blocks moderation for moderatorMember
    Livewire::actingAs($moderatorMember)
        ->test(KaryaSiswaVerifikasi::class)
        ->assertDontSee('Review Tim Moderator')
        ->call('openApproveModal', $reviewTeam->id)
        ->assertSet('approvingId', null)
        ->assertSee('tidak dapat memverifikasi karya miliknya sendiri');

    // Another moderator CAN see and approve it
    Livewire::actingAs($otherModerator)
        ->test(KaryaSiswaVerifikasi::class)
        ->assertSee('Review Tim Moderator')
        ->assertSee('Mod Anggota')
        ->call('openApproveModal', $reviewTeam->id)
        ->assertSet('approvingId', $reviewTeam->id)
        ->call('confirmApprove');

    expect($reviewTeam->fresh()->status)->toBe('published');
});

test('team member search displays matching student cards only when searching including @username', function () {
    $lead = User::factory()->create([
        'role' => 'siswa',
        'status' => 'active',
        'name' => 'Ahmad Faiz',
        'kelas' => 'XII RPL 2',
    ]);

    $candidate = User::factory()->create([
        'role' => 'siswa',
        'status' => 'active',
        'name' => 'Alief Saktiawan Prananda',
        'username' => 'alief-saktiawan-prananda',
        'kelas' => 'XI RPL 1',
    ]);

    User::factory()->create([
        'role' => 'siswa',
        'status' => 'active',
        'name' => 'Arya Saputra Nugraha',
        'username' => 'arya-saputra',
        'kelas' => 'XI RPL 1',
    ]);

    Livewire::actingAs($lead)
        ->test(KaryaSiswaManager::class)
        ->call('openCreateModal')
        ->set('tipe_karya', KaryaSiswa::TIPE_TEAM)
        ->assertSee('Ketik nama atau @username untuk mencari anggota tim.')
        ->assertDontSee('Arya Saputra Nugraha')
        ->assertDontSee('Alief Saktiawan Prananda')
        ->set('memberSearch', '@alief-saktiawan')
        ->assertSee('Alief Saktiawan Prananda')
        ->assertSee('@alief-saktiawan-prananda')
        ->assertSee('RPL')
        ->assertSee('Tambah')
        ->assertDontSee('Arya Saputra Nugraha')
        ->call('addTeamMember', $candidate->id)
        ->assertSet('memberSearch', '')
        ->assertCount('team_members', 1);
});

test('editing team karya handles member removal reindexing, revision notes, published lock, and teammate guards', function () {
    Storage::fake('public');

    $lead = User::factory()->create(['role' => 'siswa', 'status' => 'active', 'name' => 'Ahmad Faiz']);
    $member1 = User::factory()->create(['role' => 'siswa', 'status' => 'active', 'name' => 'Kalis Lintang']);
    $member2 = User::factory()->create(['role' => 'siswa', 'status' => 'active', 'name' => 'Dina Nurul']);
    $member3 = User::factory()->create(['role' => 'siswa', 'status' => 'active', 'name' => 'Budi Santoso']);

    $draftTeam = createTeamKaryaFixture($lead, [
        ['user' => $member1, 'peran' => 'Frontend'],
        ['user' => $member2, 'peran' => 'UI/UX'],
    ], [
        'judul' => 'Proyek Tim Edit UX',
        'status' => 'draft',
        'catatan_admin' => 'Mohon perjelas deskripsi fitur checkout.',
        'gambar' => 'karya-siswa/cover-old.webp',
        'screenshots' => ['karya-screenshots/shot-old.webp'],
        'bukti' => ['karya-bukti/bukti-old.pdf'],
        'published_at' => null,
    ]);

    Storage::disk('public')->put('karya-siswa/cover-old.webp', 'cover');
    Storage::disk('public')->put('karya-screenshots/shot-old.webp', 'shot');
    Storage::disk('public')->put('karya-bukti/bukti-old.pdf', 'pdf');

    KaryaLog::record(
        userId: $lead->id,
        judulKarya: $draftTeam->judul,
        status: 'rejected',
        action: 'rejected',
        catatan: 'Mohon perjelas deskripsi fitur checkout.',
        karyaId: $draftTeam->id,
        adminId: null,
    );

    // Non-creator teammate does NOT see Edit in Keterangan tab or Delete in Detail modal
    Livewire::actingAs($member1)
        ->test(KaryaSiswaManager::class)
        ->call('openDetailModal', $draftTeam->id)
        ->assertDontSeeHtml('Hapus Karya Ini')
        ->call('closeDetailModal')
        ->call('setActiveMenu', 'keterangan')
        ->assertDontSeeHtml('Perbaiki &amp; Edit Karya');

    // Lead opens Edit modal: sees revision note, removes first member, adds third member, edits remaining role, saves draft
    Livewire::actingAs($lead)
        ->test(KaryaSiswaManager::class)
        ->assertSee('Butuh Perbaikan (Draft)')
        ->call('openEditModal', $draftTeam->id)
        ->assertSee('Catatan Perbaikan dari Peninjau')
        ->assertSee('Mohon perjelas deskripsi fitur checkout.')
        ->assertCount('team_members', 2)
        ->call('removeTeamMember', 0)
        ->assertCount('team_members', 1)
        ->set('team_members.0.peran', 'Lead UI/UX')
        ->call('addTeamMember', $member3->id)
        ->set('team_members.1.peran', 'QA Engineer')
        ->set('nama_tim', 'Tim Skansaba Revamp')
        ->call('save', 'draft')
        ->assertHasNoErrors()
        ->assertSet('showCreateModal', false);

    $draftTeam->refresh()->load('members');
    expect($draftTeam->nama_tim)->toBe('Tim Skansaba Revamp')
        ->and($draftTeam->members)->toHaveCount(2)
        ->and($draftTeam->members[0]->id)->toBe($member2->id)
        ->and($draftTeam->members[0]->pivot->peran)->toBe('Lead UI/UX')
        ->and($draftTeam->members[1]->id)->toBe($member3->id)
        ->and($draftTeam->members[1]->pivot->peran)->toBe('QA Engineer');

    // Deleting karya also removes screenshots, bukti, and cover from storage
    Livewire::actingAs($lead)
        ->test(KaryaSiswaManager::class)
        ->call('confirmDelete', $draftTeam->id)
        ->call('delete');

    expect(Storage::disk('public')->exists('karya-siswa/cover-old.webp'))->toBeFalse()
        ->and(Storage::disk('public')->exists('karya-screenshots/shot-old.webp'))->toBeFalse()
        ->and(Storage::disk('public')->exists('karya-bukti/bukti-old.pdf'))->toBeFalse();

    // Published karya cannot be edited by siswa even via direct call
    $publishedTeam = createTeamKaryaFixture($lead, [
        ['user' => $member1, 'peran' => 'Frontend'],
    ], ['status' => 'published']);

    Livewire::actingAs($lead)
        ->test(KaryaSiswaManager::class)
        ->call('openEditModal', $publishedTeam->id)
        ->assertSet('showCreateModal', false);
});

test('upload fields validate invalid files immediately and modal shows validation summary near footer', function () {
    Storage::fake('public');

    $siswa = User::factory()->create(['role' => 'siswa', 'status' => 'active']);
    $invalidFile = UploadedFile::fake()->create('malware.exe', 100, 'application/octet-stream');

    // Immediate validation resets bad cover_image & new_screenshots
    Livewire::actingAs($siswa)
        ->test(KaryaSiswaManager::class)
        ->call('openCreateModal')
        ->set('cover_image', $invalidFile)
        ->assertHasErrors(['cover_image'])
        ->assertSet('cover_image', null)
        ->set('new_screenshots', [$invalidFile])
        ->assertHasErrors(['new_screenshots.*'])
        ->assertCount('screenshots', 0)
        ->call('save', 'draft')
        ->assertHasErrors(['judul'])
        ->assertSee('Belum bisa disimpan:');
});

test('user can browse student list, replace contributor while keeping role, edit peran, and block empty team submit', function () {
    $lead = User::factory()->create(['role' => 'siswa', 'status' => 'active', 'name' => 'Ahmad Faiz']);
    $member1 = User::factory()->create(['role' => 'siswa', 'status' => 'active', 'name' => 'Kalis Lintang']);
    $replacement = User::factory()->create(['role' => 'siswa', 'status' => 'active', 'name' => 'Zidan Pratama']);

    $draftTeam = createTeamKaryaFixture($lead, [
        ['user' => $member1, 'peran' => 'Backend Laravel'],
    ], [
        'judul' => 'Proyek Ganti Kontributor',
        'status' => 'draft',
        'peran_pembuat' => 'Lead Awal',
        'gambar' => 'karya-siswa/cover.webp',
        'screenshots' => ['karya-screenshots/s1.webp'],
        'bukti' => ['karya-bukti/doc.pdf'],
        'published_at' => null,
    ]);

    Livewire::actingAs($lead)
        ->test(KaryaSiswaManager::class)
        ->call('openEditModal', $draftTeam->id)
        ->assertSee('Daftar Kontributor & Peran')
        ->assertSee('Lihat Daftar Siswa')
        ->assertSee('Ganti')
        ->call('toggleBrowseTeamStudents')
        ->assertSee('Zidan Pratama')
        ->call('startReplaceMember', 0)
        ->assertSee('Pilih siswa pengganti untuk')
        ->assertSee('Pilih Pengganti')
        ->call('addTeamMember', $replacement->id)
        ->assertSet('replacingMemberIndex', null)
        ->assertSet('team_members.0.user_id', $replacement->id)
        ->assertSet('team_members.0.peran', 'Backend Laravel')
        ->set('peran_pembuat', 'Project Manager')
        ->set('team_members.0.peran', 'Backend & DevOps')
        ->call('save', 'draft')
        ->assertHasNoErrors();

    $draftTeam->refresh()->load('members');
    expect($draftTeam->peran_pembuat)->toBe('Project Manager')
        ->and($draftTeam->members)->toHaveCount(1)
        ->and($draftTeam->members[0]->id)->toBe($replacement->id)
        ->and($draftTeam->members[0]->pivot->peran)->toBe('Backend & DevOps');

    // Empty team draft cannot be submitted for verification
    $emptyTeam = createTeamKaryaFixture($lead, [], ['status' => 'draft', 'published_at' => null]);

    Livewire::actingAs($lead)
        ->test(KaryaSiswaManager::class)
        ->call('confirmSubmitDraft', $emptyTeam->id)
        ->assertSet('confirmingSubmitId', null)
        ->assertSee('Karya Team wajib memiliki minimal 1 anggota tim.');

    // Blank peran_pembuat defaults to Uploader and modal shows Uploader tag instead of Pembuat Utama
    Livewire::actingAs($lead)
        ->test(KaryaSiswaManager::class)
        ->call('openEditModal', $draftTeam->id)
        ->assertSee('Uploader')
        ->assertDontSeeHtml('>Pembuat Utama<')
        ->set('peran_pembuat', '')
        ->call('save', 'draft')
        ->assertHasNoErrors();

    expect($draftTeam->fresh()->peran_pembuat)->toBe('Uploader');
});
