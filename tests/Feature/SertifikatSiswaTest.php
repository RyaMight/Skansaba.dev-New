<?php

use App\Livewire\Components\SidebarMenu;
use App\Livewire\SertifikatVerifikasi;
use App\Livewire\Siswa\SertifikatSaya;
use App\Models\ModerationLog;
use App\Models\SertifikatSiswa;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

it('allows siswa to upload image and pdf certificates for review without showing publicly yet', function () {
    Storage::fake('public');

    $siswa = User::factory()->create([
        'role' => 'siswa',
        'status' => 'active',
        'username' => 'siswa-cert',
    ]);

    $image = UploadedFile::fake()->image('dicoding.png', 800, 600);

    Livewire::actingAs($siswa)
        ->test(SertifikatSaya::class)
        ->call('openCreateModal')
        ->set('judul', 'Belajar Dasar Pemrograman Web')
        ->set('penerbit', 'Dicoding Indonesia')
        ->set('tanggal_terbit', '2026-01-15')
        ->set('nomor_kredensial', 'DCD-001')
        ->set('url_kredensial', 'dicoding.com/certificates/DCD-001')
        ->set('deskripsi', 'Menyelesaikan kelas HTML, CSS, dan JavaScript dasar.')
        ->set('file', $image)
        ->call('save', true)
        ->assertHasNoErrors();

    $imgCert = SertifikatSiswa::where('judul', 'Belajar Dasar Pemrograman Web')->firstOrFail();
    expect($imgCert->status)->toBe(SertifikatSiswa::STATUS_REVIEW)
        ->and($imgCert->file_type)->toBe(SertifikatSiswa::FILE_TYPE_IMAGE)
        ->and($imgCert->url_kredensial)->toBe('https://dicoding.com/certificates/DCD-001');
    Storage::disk('public')->assertExists($imgCert->file_path);

    $pdf = UploadedFile::fake()->create('bnsp.pdf', 120, 'application/pdf');

    Livewire::actingAs($siswa)
        ->test(SertifikatSaya::class)
        ->call('openCreateModal')
        ->set('judul', 'Sertifikasi Kompetensi RPL')
        ->set('penerbit', 'BNSP')
        ->set('tanggal_terbit', '2026-02-01')
        ->set('file', $pdf)
        ->call('save', false)
        ->assertHasNoErrors();

    $pdfCert = SertifikatSiswa::where('judul', 'Sertifikasi Kompetensi RPL')->firstOrFail();
    expect($pdfCert->status)->toBe(SertifikatSiswa::STATUS_DRAFT)
        ->and($pdfCert->file_type)->toBe(SertifikatSiswa::FILE_TYPE_PDF);
    Storage::disk('public')->assertExists($pdfCert->file_path);

    // Belum terverifikasi -> tidak boleh muncul di profil publik
    $this->get('/profil/siswa-cert')
        ->assertOk()
        ->assertDontSee('Belajar Dasar Pemrograman Web')
        ->assertDontSee('Sertifikasi Kompetensi RPL');
});

it('validates dangerous credential urls and disallowed file types', function () {
    Storage::fake('public');

    $siswa = User::factory()->create(['role' => 'siswa', 'status' => 'active']);
    $image = UploadedFile::fake()->image('cert.jpg', 400, 300);

    Livewire::actingAs($siswa)
        ->test(SertifikatSaya::class)
        ->call('openCreateModal')
        ->set('judul', 'Sertifikat XSS')
        ->set('penerbit', 'Test')
        ->set('tanggal_terbit', '2026-01-10')
        ->set('url_kredensial', 'javascript:alert(1)')
        ->set('file', $image)
        ->call('save', true)
        ->assertHasErrors(['url_kredensial']);

    $badFile = UploadedFile::fake()->create('shell.php', 10, 'application/x-php');

    Livewire::actingAs($siswa)
        ->test(SertifikatSaya::class)
        ->call('openCreateModal')
        ->set('judul', 'Sertifikat Bad File')
        ->set('penerbit', 'Test')
        ->set('tanggal_terbit', '2026-01-10')
        ->set('file', $badFile)
        ->call('save', true)
        ->assertHasErrors(['file']);
});

it('prevents siswa from editing or deleting another student certificate', function () {
    $owner = User::factory()->create(['role' => 'siswa', 'status' => 'active']);
    $other = User::factory()->create(['role' => 'siswa', 'status' => 'active']);

    $cert = SertifikatSiswa::create([
        'user_id' => $owner->id,
        'judul' => 'Sertifikat Milik Owner',
        'penerbit' => 'Kominfo',
        'tanggal_terbit' => '2026-01-01',
        'file_path' => 'sertifikat-siswa/dummy.webp',
        'file_type' => 'image',
        'status' => 'draft',
    ]);

    Livewire::actingAs($other)
        ->test(SertifikatSaya::class)
        ->call('openEditModal', $cert->id)
        ->assertForbidden();

    Livewire::actingAs($other)
        ->test(SertifikatSaya::class)
        ->call('openDeleteModal', $cert->id)
        ->assertForbidden();
});

it('enforces role middleware on student and verification routes', function () {
    $admin = User::factory()->create(['role' => 'admin', 'status' => 'active']);
    $siswa = User::factory()->create(['role' => 'siswa', 'status' => 'active', 'is_moderator' => false]);

    $this->actingAs($admin)->get(route('siswa.sertifikat'))->assertForbidden();
    $this->actingAs($siswa)->get(route('sertifikat.verifikasi'))->assertForbidden();
    $this->actingAs($siswa)->get(route('moderator.verifikasi-sertifikat'))->assertForbidden();
    $this->actingAs($siswa)->get(route('siswa.sertifikat'))->assertOk();
});

it('allows admin to approve certificate and displays it on public profile', function () {
    $admin = User::factory()->create(['role' => 'admin', 'status' => 'active']);
    $siswa = User::factory()->create([
        'role' => 'siswa',
        'status' => 'active',
        'username' => 'andi-rpl',
    ]);

    $cert = SertifikatSiswa::create([
        'user_id' => $siswa->id,
        'judul' => 'Junior Web Developer',
        'penerbit' => 'BNSP',
        'tanggal_terbit' => '2026-03-10',
        'nomor_kredensial' => 'BNSP-9988',
        'url_kredensial' => 'https://bnsp.go.id/verify/9988',
        'file_path' => 'sertifikat-siswa/jwd.webp',
        'file_type' => 'image',
        'status' => SertifikatSiswa::STATUS_REVIEW,
    ]);

    Livewire::actingAs($admin)
        ->test(SertifikatVerifikasi::class)
        ->assertSee('Junior Web Developer')
        ->call('openApproveModal', $cert->id)
        ->call('confirmApprove')
        ->assertDispatched('sertifikat-updated');

    $cert->refresh();
    expect($cert->status)->toBe(SertifikatSiswa::STATUS_PUBLISHED)
        ->and($cert->verified_by)->toBe($admin->id)
        ->and($cert->published_at)->not->toBeNull();

    $this->get('/profil/andi-rpl')
        ->assertOk()
        ->assertSee('Sertifikat & Lisensi')
        ->assertSee('Junior Web Developer')
        ->assertSee('BNSP-9988')
        ->assertSee('https://bnsp.go.id/verify/9988');
});

it('allows guru to reject certificate with reason and returns it to draft', function () {
    $guru = User::factory()->create(['role' => 'guru', 'status' => 'active']);
    $siswa = User::factory()->create(['role' => 'siswa', 'status' => 'active']);

    $cert = SertifikatSiswa::create([
        'user_id' => $siswa->id,
        'judul' => 'Sertifikat Buram',
        'penerbit' => 'Lembaga X',
        'tanggal_terbit' => '2026-02-15',
        'file_path' => 'sertifikat-siswa/buram.webp',
        'file_type' => 'image',
        'status' => SertifikatSiswa::STATUS_REVIEW,
    ]);

    Livewire::actingAs($guru)
        ->test(SertifikatVerifikasi::class)
        ->call('openRejectModal', $cert->id)
        ->set("rejectNotes.{$cert->id}", 'Pendek')
        ->call('confirmReject')
        ->assertHasErrors(["rejectNotes.{$cert->id}"])
        ->set("rejectNotes.{$cert->id}", 'Gambar sertifikat terlalu buram, mohon unggah ulang yang lebih jelas.')
        ->call('confirmReject')
        ->assertHasNoErrors();

    $cert->refresh();
    expect($cert->status)->toBe(SertifikatSiswa::STATUS_DRAFT)
        ->and($cert->catatan_admin)->toContain('Gambar sertifikat terlalu buram');

    // Siswa melihat catatan penolakan dan bisa mengajukan ulang
    Livewire::actingAs($siswa)
        ->test(SertifikatSaya::class)
        ->assertSee('Gambar sertifikat terlalu buram')
        ->call('submitForReview', $cert->id);

    expect($cert->fresh()->status)->toBe(SertifikatSiswa::STATUS_REVIEW)
        ->and($cert->fresh()->catatan_admin)->toBeNull();
});

it('allows moderator to verify other students certificates but blocks own certificates', function () {
    $moderator = User::factory()->create([
        'role' => 'siswa',
        'status' => 'active',
        'is_moderator' => true,
    ]);
    $otherSiswa = User::factory()->create(['role' => 'siswa', 'status' => 'active']);

    $ownCert = SertifikatSiswa::create([
        'user_id' => $moderator->id,
        'judul' => 'Sertifikat Pribadi Moderator',
        'penerbit' => 'Dicoding',
        'tanggal_terbit' => '2026-01-10',
        'file_path' => 'sertifikat-siswa/own.webp',
        'file_type' => 'image',
        'status' => SertifikatSiswa::STATUS_REVIEW,
    ]);

    $otherCert = SertifikatSiswa::create([
        'user_id' => $otherSiswa->id,
        'judul' => 'Sertifikat Siswa Lain',
        'penerbit' => 'Cisco',
        'tanggal_terbit' => '2026-01-12',
        'file_path' => 'sertifikat-siswa/other.webp',
        'file_type' => 'image',
        'status' => SertifikatSiswa::STATUS_REVIEW,
    ]);

    Livewire::actingAs($moderator)
        ->test(SertifikatVerifikasi::class)
        ->assertDontSee('Sertifikat Pribadi Moderator')
        ->assertSee('Sertifikat Siswa Lain')
        ->call('openApproveModal', $ownCert->id)
        ->assertSet('approvingId', null)
        ->call('openApproveModal', $otherCert->id)
        ->call('confirmApprove');

    expect($ownCert->fresh()->status)->toBe(SertifikatSiswa::STATUS_REVIEW)
        ->and($otherCert->fresh()->status)->toBe(SertifikatSiswa::STATUS_PUBLISHED)
        ->and(ModerationLog::where('action', 'sertifikat.approved')->where('actor_id', $moderator->id)->exists())->toBeTrue();
});

it('resets published certificate to review when edited and cleans up file on delete', function () {
    Storage::fake('public');
    Storage::disk('public')->put('sertifikat-siswa/existing.webp', 'fake-content');

    $siswa = User::factory()->create([
        'role' => 'siswa',
        'status' => 'active',
        'username' => 'budi-cert',
    ]);

    $cert = SertifikatSiswa::create([
        'user_id' => $siswa->id,
        'judul' => 'Sertifikat Awal',
        'penerbit' => 'Dicoding',
        'tanggal_terbit' => '2026-01-05',
        'file_path' => 'sertifikat-siswa/existing.webp',
        'file_type' => 'image',
        'status' => SertifikatSiswa::STATUS_PUBLISHED,
        'published_at' => now(),
    ]);

    Livewire::actingAs($siswa)
        ->test(SertifikatSaya::class)
        ->call('openEditModal', $cert->id)
        ->set('judul', 'Sertifikat Diubah')
        ->call('save', true)
        ->assertHasNoErrors();

    $cert->refresh();
    expect($cert->status)->toBe(SertifikatSiswa::STATUS_REVIEW)
        ->and($cert->published_at)->toBeNull();

    $this->get('/profil/budi-cert')
        ->assertOk()
        ->assertDontSee('Sertifikat Diubah');

    Livewire::actingAs($siswa)
        ->test(SertifikatSaya::class)
        ->call('openDeleteModal', $cert->id)
        ->call('confirmDelete');

    expect(SertifikatSiswa::find($cert->id))->toBeNull();
    Storage::disk('public')->assertMissing('sertifikat-siswa/existing.webp');
});

it('displays pending certificate badge in sidebar for admin and moderator', function () {
    $admin = User::factory()->create(['role' => 'admin', 'status' => 'active']);
    $moderator = User::factory()->create(['role' => 'siswa', 'status' => 'active', 'is_moderator' => true]);
    $siswa = User::factory()->create(['role' => 'siswa', 'status' => 'active']);

    SertifikatSiswa::create([
        'user_id' => $siswa->id,
        'judul' => 'Sertifikat Antre',
        'penerbit' => 'Google',
        'tanggal_terbit' => '2026-02-01',
        'file_path' => 'sertifikat-siswa/antre.pdf',
        'file_type' => 'pdf',
        'status' => SertifikatSiswa::STATUS_REVIEW,
    ]);

    Livewire::actingAs($admin)
        ->test(SidebarMenu::class)
        ->assertSee('Verifikasi Sertifikat')
        ->assertSeeHtml('1 sertifikat perlu verifikasi');

    Livewire::actingAs($moderator)
        ->test(SidebarMenu::class)
        ->assertSee('Verifikasi Sertifikat')
        ->assertSeeHtml('1 sertifikat siswa lain perlu verifikasi');
});
