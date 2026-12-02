<?php

use App\Livewire\KaryaSiswaDetail;
use App\Livewire\KaryaSiswaManager;
use App\Livewire\KaryaSiswaVerifikasi;
use App\Models\KaryaSiswa;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

test('siswa can upload up to 7 screenshots with visual gallery slots', function () {
    Storage::fake('public');

    $siswa = User::factory()->create([
        'role' => 'siswa',
        'name' => 'Kalis Lintang Pradipta',
    ]);

    $shot1 = UploadedFile::fake()->image('ss1.png', 800, 600);
    $shot2 = UploadedFile::fake()->image('ss2.png', 800, 600);

    $test = Livewire::actingAs($siswa)
        ->test(KaryaSiswaManager::class)
        ->call('openCreateModal')
        ->set('new_screenshots', [$shot1, $shot2])
        ->assertSee('Foto 1')
        ->assertSee('Foto 2')
        ->assertSee('2 / 7 Foto Terisi')
        ->assertSee('Tambah Foto');

    // Add 5 more screenshots up to 7
    $moreShots = [];
    for ($i = 3; $i <= 7; $i++) {
        $moreShots[] = UploadedFile::fake()->image("ss{$i}.png", 800, 600);
    }

    $test->set('new_screenshots', $moreShots)
        ->assertSee('7 / 7 Foto Terisi')
        ->assertSee('Semua 7 slot foto telah terisi lengkap')
        ->assertDontSeeHtml('+ Tambah Foto');
});

test('siswa can see buat karya button in karya saya and open create modal', function () {
    $siswa = User::factory()->create([
        'role' => 'siswa',
        'name' => 'Ahmad Faiz',
        'kelas' => 'XII RPL 2',
    ]);

    Livewire::actingAs($siswa)
        ->test(KaryaSiswaManager::class)
        ->assertSee('Karya Saya')
        ->assertSeeHtml('Buat Karya')
        ->call('openCreateModal')
        ->assertSet('showCreateModal', true)
        ->call('closeCreateModal')
        ->assertSet('showCreateModal', false);
});

test('siswa can create and submit new karya for verification', function () {
    Storage::fake('public');

    $siswa = User::factory()->create([
        'role' => 'siswa',
        'name' => 'Ahmad Faiz',
        'kelas' => 'XII RPL 2',
    ]);

    $cover = UploadedFile::fake()->image('cover-proyek.png', 800, 600);
    $screenshot = UploadedFile::fake()->image('ss1.png', 800, 600);
    $bukti = UploadedFile::fake()->create('bukti-orisinalitas.pdf', 100, 'application/pdf');

    Livewire::actingAs($siswa)
        ->test(KaryaSiswaManager::class)
        ->assertSee('Panduan Halaman Karya Saya')
        ->call('openCreateModal')
        ->set('judul', 'Sistem Otomasi IoT Pertanian')
        ->set('kategori', 'iot')
        ->set('deskripsi_singkat', 'Proyek kendali irigasi otomatis berbasis Arduino dan ESP32.')
        ->set('deskripsi', 'Penjelasan lengkap arsitektur sensor suhu, kelembaban, dan pompa air otomatis.')
        ->set('teknologi', 'C++, ESP32, MQTT, Laravel')
        ->set('cover_image', $cover)
        ->set('screenshots', [$screenshot])
        ->set('bukti_files', [$bukti])
        ->set('url_repo', 'https://github.com/ahmadfaiz/iot-pertanian')
        ->call('save', 'review')
        ->assertHasNoErrors()
        ->assertSet('showCreateModal', false);

    $karya = KaryaSiswa::where('judul', 'Sistem Otomasi IoT Pertanian')->first();
    expect($karya)->not->toBeNull()
        ->and($karya->user_id)->toBe($siswa->id)
        ->and($karya->nama_siswa)->toBe('Ahmad Faiz')
        ->and($karya->kelas)->toBe('RPL')
        ->and($karya->status)->toBe('review')
        ->and($karya->kategori)->toBe('iot')
        ->and($karya->teknologi)->toContain('ESP32');
});

test('siswa can create karya with cover, max 3 screenshots, and proof of work, save as draft, then submit draft', function () {
    Storage::fake('public');

    $siswa = User::factory()->create([
        'role' => 'siswa',
        'name' => 'Kalis Lintang Pradipta',
        'kelas' => 'XI RPL 1',
    ]);

    $cover = UploadedFile::fake()->image('cover-proyek.png', 800, 600);
    $screenshot1 = UploadedFile::fake()->image('ss1.png', 800, 600);
    $screenshot2 = UploadedFile::fake()->image('ss2.png', 800, 600);
    $screenshot3 = UploadedFile::fake()->image('ss3.png', 800, 600);
    $buktiDoc = UploadedFile::fake()->create('bukti-orisinalitas.pdf', 100, 'application/pdf');

    // 1. Siswa creates karya as draft
    $component = Livewire::actingAs($siswa)
        ->test(KaryaSiswaManager::class)
        ->call('openCreateModal')
        ->set('judul', 'Aplikasi Manajemen Kas Digital')
        ->set('kategori', 'web')
        ->set('deskripsi_singkat', 'Aplikasi pembukuan kas kelas berbasis web.')
        ->set('deskripsi', 'Sistem ini memfasilitasi bendahara kelas mencatat pemasukan dan pengeluaran secara transparan.')
        ->set('teknologi', 'Laravel, Livewire, Tailwind CSS')
        ->set('cover_image', $cover)
        ->set('screenshots', [$screenshot1, $screenshot2, $screenshot3])
        ->set('bukti_files', [$buktiDoc])
        ->call('save', 'draft')
        ->assertHasNoErrors()
        ->assertSet('showCreateModal', false);

    $karya = KaryaSiswa::where('judul', 'Aplikasi Manajemen Kas Digital')->first();
    expect($karya)->not->toBeNull()
        ->and($karya->status)->toBe('draft')
        ->and($karya->user_id)->toBe($siswa->id)
        ->and($karya->gambar)->not->toBeNull()
        ->and(count($karya->screenshots))->toBe(3)
        ->and(count($karya->bukti))->toBe(1);

    // 2. Card shows "Draft Siswa" and "Ajukan Verifikasi" button
    $component->assertSee('Aplikasi Manajemen Kas Digital')
        ->assertSee('Draft Siswa')
        ->assertSee('Ajukan Verifikasi');

    // 3. Siswa submits the draft using submitDraft
    $component->call('submitDraft', $karya->id)
        ->assertSee('berhasil diajukan untuk verifikasi');

    $karya->refresh();
    expect($karya->status)->toBe('review');
});

test('screenshots limit is enforced at max 7 files', function () {
    Storage::fake('public');

    $siswa = User::factory()->create([
        'role' => 'siswa',
        'name' => 'Kalis Lintang Pradipta',
    ]);

    $shots = [];
    for ($i = 1; $i <= 8; $i++) {
        $shots[] = UploadedFile::fake()->image("s{$i}.png");
    }

    Livewire::actingAs($siswa)
        ->test(KaryaSiswaManager::class)
        ->assertSee('Panduan Halaman Karya Saya')
        ->call('openCreateModal')
        ->set('judul', 'Proyek Melebihi Batas Screenshot')
        ->set('kategori', 'web')
        ->set('deskripsi', 'Deskripsi pengujian batas screenshot aplikasi karya siswa.')
        ->set('screenshots', $shots)
        ->call('save', 'review')
        ->assertHasErrors(['screenshots']);
});

test('siswa can edit existing karya, remove screenshot/cover, and save updates', function () {
    Storage::fake('public');

    $siswa = User::factory()->create([
        'role' => 'siswa',
        'name' => 'Kalis Lintang Pradipta',
    ]);

    $karya = KaryaSiswa::create([
        'user_id' => $siswa->id,
        'nama_siswa' => $siswa->name,
        'kelas' => 'XI RPL 1',
        'tahun' => 2026,
        'judul' => 'Judul Awal Karya',
        'kategori' => 'web',
        'deskripsi_singkat' => 'Ringkasan singkat karya awal untuk pengujian edit.',
        'deskripsi' => 'Deskripsi awal yang cukup panjang untuk memenuhi batas minimal karakter validasi.',
        'teknologi' => ['PHP', 'MySQL'],
        'gambar' => 'karya-siswa/dummy-cover.webp',
        'screenshots' => ['karya-screenshots/s1.webp', 'karya-screenshots/s2.webp'],
        'bukti' => ['karya-bukti/doc.pdf'],
        'status' => 'draft',
    ]);

    Livewire::actingAs($siswa)
        ->test(KaryaSiswaManager::class)
        ->call('openEditModal', $karya->id)
        ->assertSet('showCreateModal', true)
        ->assertSet('editingKaryaId', $karya->id)
        ->assertSet('judul', 'Judul Awal Karya')
        ->assertSet('existing_cover', 'karya-siswa/dummy-cover.webp')
        ->assertCount('existing_screenshots', 2)
        ->assertCount('existing_bukti', 1)
        ->call('removeExistingScreenshot', 0)
        ->assertCount('existing_screenshots', 1)
        ->set('judul', 'Judul Karya Yang Telah Diperbarui')
        ->call('save', 'draft')
        ->assertHasNoErrors()
        ->assertSet('showCreateModal', false);

    $karya->refresh();
    expect($karya->judul)->toBe('Judul Karya Yang Telah Diperbarui')
        ->and(count($karya->screenshots))->toBe(1);
});

test('siswa cannot submit or edit karya belonging to another student', function () {
    $siswa1 = User::factory()->create(['role' => 'siswa', 'name' => 'Siswa Pertama']);
    $siswa2 = User::factory()->create(['role' => 'siswa', 'name' => 'Siswa Kedua']);

    $karya = KaryaSiswa::create([
        'user_id' => $siswa1->id,
        'nama_siswa' => $siswa1->name,
        'kelas' => 'XI RPL 1',
        'tahun' => 2026,
        'judul' => 'Karya Milik Siswa Pertama',
        'kategori' => 'web',
        'deskripsi' => 'Deskripsi karya siswa pertama yang tidak boleh diubah siswa lain.',
        'status' => 'draft',
    ]);

    // Siswa 2 tries to submit Siswa 1's draft
    Livewire::actingAs($siswa2)
        ->test(KaryaSiswaManager::class)
        ->call('submitDraft', $karya->id)
        ->assertSee('tidak memiliki hak akses');

    $karya->refresh();
    expect($karya->status)->toBe('draft');

    // Siswa 2 tries to open edit modal for Siswa 1's karya
    Livewire::actingAs($siswa2)
        ->test(KaryaSiswaManager::class)
        ->call('openEditModal', $karya->id)
        ->assertSee('tidak memiliki hak akses')
        ->assertSet('showCreateModal', false);
});

test('siswa cannot edit or delete karya when status is review', function () {
    $siswa = User::factory()->create([
        'role' => 'siswa',
        'name' => 'Kalis Lintang Pradipta',
    ]);

    $karya = KaryaSiswa::create([
        'user_id' => $siswa->id,
        'nama_siswa' => $siswa->name,
        'kelas' => 'XI RPL 1',
        'tahun' => 2026,
        'judul' => 'Sistem Reservasi Lab RPL',
        'kategori' => 'web',
        'deskripsi' => 'Aplikasi web reservasi lab komputer untuk pembelajaran praktik.',
        'status' => 'review',
    ]);

    $test = Livewire::actingAs($siswa)
        ->test(KaryaSiswaManager::class)
        // Verify card UI shows locked status and does not render Edit / Hapus buttons
        ->assertSee('Sistem Reservasi Lab RPL')
        ->assertSee('Terkunci (Sedang Ditinjau)')
        ->assertDontSeeHtml('title="Edit draf karya"')
        ->assertDontSeeHtml('title="Hapus karya ini"');

    // Attempting to open edit modal directly is blocked
    $test->call('openEditModal', $karya->id)
        ->assertSee('tidak dapat diedit karena sudah diajukan')
        ->assertSet('showCreateModal', false);

    // Attempting to confirm delete directly is blocked
    $test->call('confirmDelete', $karya->id)
        ->assertSee('tidak dapat dihapus karena sudah diajukan')
        ->assertSet('confirmingDeleteId', null);

    // Karya must still exist in DB
    expect(KaryaSiswa::find($karya->id))->not->toBeNull();

    // Opening detail modal does not display Edit or Delete buttons for student
    $test->call('openDetailModal', $karya->id)
        ->assertSet('showDetailModal', true)
        ->assertSee('Terkunci dari perubahan selama proses verifikasi')
        ->assertDontSeeHtml('Edit Karya')
        ->assertDontSeeHtml('Hapus Karya Ini');
});

test('create and edit modal renders simpan perubahan button', function () {
    $siswa = User::factory()->create([
        'role' => 'siswa',
        'name' => 'Kalis Lintang Pradipta',
    ]);

    $karya = KaryaSiswa::create([
        'user_id' => $siswa->id,
        'nama_siswa' => $siswa->name,
        'kelas' => 'XI RPL 1',
        'tahun' => 2026,
        'judul' => 'Karya Draf Awal',
        'kategori' => 'web',
        'deskripsi' => 'Deskripsi untuk pengujian tombol simpan perubahan.',
        'status' => 'draft',
    ]);

    // 1. Create mode modal shows only "Simpan Draft"
    Livewire::actingAs($siswa)
        ->test(KaryaSiswaManager::class)
        ->assertSee('Panduan Halaman Karya Saya')
        ->call('openCreateModal')
        ->assertSet('showCreateModal', true)
        ->assertDontSee('Simpan Perubahan')
        ->assertDontSee('Simpan Sebagai Draft')
        ->assertSee('Simpan Draft');

    // 2. Edit mode modal also shows only "Simpan Draft"
    Livewire::actingAs($siswa)
        ->test(KaryaSiswaManager::class)
        ->call('openEditModal', $karya->id)
        ->assertSet('showCreateModal', true)
        ->assertSet('editingKaryaId', $karya->id)
        ->assertDontSee('Simpan Perubahan')
        ->assertDontSee('Simpan Sebagai Draft')
        ->assertSee('Simpan Draft');
});

test('siswa saves karya to draft by default and must confirm before submitting for verification', function () {
    Storage::fake('public');

    $siswa = User::factory()->create([
        'role' => 'siswa',
        'name' => 'Kalis Lintang Pradipta',
    ]);

    $cover = UploadedFile::fake()->image('cover.png', 800, 600);
    $screenshot = UploadedFile::fake()->image('ss1.png', 800, 600);
    $bukti = UploadedFile::fake()->create('bukti.pdf', 100, 'application/pdf');

    $component = Livewire::actingAs($siswa)
        ->test(KaryaSiswaManager::class)
        ->call('openCreateModal')
        ->set('judul', 'Aplikasi Konfirmasi Draft')
        ->set('kategori', 'web')
        ->set('teknologi', 'Laravel, Livewire')
        ->set('deskripsi_singkat', 'Aplikasi konfirmasi draft karya siswa.')
        ->set('deskripsi', 'Deskripsi lengkap aplikasi untuk menguji alur simpan ke draft lalu konfirmasi ajukan verifikasi.')
        ->set('cover_image', $cover)
        ->set('screenshots', [$screenshot])
        ->set('bukti_files', [$bukti])
        ->call('save')
        ->assertHasNoErrors()
        ->assertSet('showCreateModal', false);

    $karya = KaryaSiswa::where('judul', 'Aplikasi Konfirmasi Draft')->firstOrFail();
    expect($karya->status)->toBe('draft');

    // Klik Ajukan Verifikasi membuka modal konfirmasi terlebih dahulu
    $component->call('confirmSubmitDraft', $karya->id)
        ->assertSet('confirmingSubmitId', $karya->id)
        ->assertSee('Yakin mau kirim karya ini?')
        ->assertSee('Setelah diajukan, karya akan dikunci dan tidak dapat diedit')
        ->call('cancelSubmitDraft')
        ->assertSet('confirmingSubmitId', null);

    expect($karya->fresh()->status)->toBe('draft');

    // Konfirmasi Ya, Ajukan Verifikasi mengirim karya ke review
    $component->call('confirmSubmitDraft', $karya->id)
        ->assertSet('confirmingSubmitId', $karya->id)
        ->call('submitDraft')
        ->assertSet('confirmingSubmitId', null);

    expect($karya->fresh()->status)->toBe('review');
});

test('siswa with multiple karya renders each card independently in grid without nesting collision', function () {
    $siswa = User::factory()->create([
        'role' => 'siswa',
        'name' => 'Kalis Lintang Pradipta',
    ]);

    $karya1 = KaryaSiswa::create([
        'user_id' => $siswa->id,
        'nama_siswa' => $siswa->name,
        'kelas' => 'XI RPL 1',
        'tahun' => 2026,
        'judul' => 'Proyek Pertama Siswa',
        'kategori' => 'web',
        'deskripsi' => 'Deskripsi proyek pertama siswa RPL untuk pengujian layout kartu ganda.',
        'status' => 'draft',
    ]);

    $karya2 = KaryaSiswa::create([
        'user_id' => $siswa->id,
        'nama_siswa' => $siswa->name,
        'kelas' => 'XI RPL 1',
        'tahun' => 2026,
        'judul' => 'Proyek Kedua Siswa',
        'kategori' => 'mobile',
        'deskripsi' => 'Deskripsi proyek kedua siswa RPL untuk memastikan tidak ada tabrakan markup kartu.',
        'status' => 'review',
    ]);

    $karya3 = KaryaSiswa::create([
        'user_id' => $siswa->id,
        'nama_siswa' => $siswa->name,
        'kelas' => 'XI RPL 1',
        'tahun' => 2026,
        'judul' => 'Proyek Ketiga Siswa',
        'kategori' => 'game',
        'deskripsi' => 'Deskripsi proyek ketiga siswa RPL untuk memastikan grid bersih dan rapi.',
        'status' => 'published',
    ]);

    $test = Livewire::actingAs($siswa)->test(KaryaSiswaManager::class);

    $test->assertSee('Proyek Pertama Siswa')
        ->assertSee('Proyek Kedua Siswa')
        ->assertSee('Proyek Ketiga Siswa');

    // Inspect rendered HTML: Ensure each card is properly closed and not nested inside another
    $html = $test->html();

    // Verify grid exists
    expect($html)->toContain('grid grid-cols-1 md:grid-cols-2 gap-6');

    // Count card root occurrences and verify they are sibling elements, not nested
    $cardClass = 'shadow-2xs overflow-hidden flex flex-col justify-between hover:border-slate-300';
    $cardMatches = substr_count($html, $cardClass);
    expect($cardMatches)->toBe(3);
});

test('siswa can upload up to 7 screenshots and save successfully', function () {
    Storage::fake('public');

    $siswa = User::factory()->create([
        'role' => 'siswa',
        'name' => 'Kalis Lintang Pradipta',
    ]);

    $cover = UploadedFile::fake()->image('cover.png', 800, 600);
    $bukti = UploadedFile::fake()->create('bukti.pdf', 100, 'application/pdf');
    $shots = [];
    for ($i = 1; $i <= 7; $i++) {
        $shots[] = UploadedFile::fake()->image("ss{$i}.png", 800, 600);
    }

    Livewire::actingAs($siswa)
        ->test(KaryaSiswaManager::class)
        ->assertSee('Panduan Halaman Karya Saya')
        ->call('openCreateModal')
        ->set('judul', 'Proyek Lengkap Tujuh Screenshot')
        ->set('kategori', 'web')
        ->set('teknologi', 'Laravel, Tailwind CSS')
        ->set('deskripsi_singkat', 'Proyek showcase dengan tujuh tangkapan layar.')
        ->set('deskripsi', 'Pengujian fitur unggah 7 tangkapan layar antarmuka proyek siswa.')
        ->set('cover_image', $cover)
        ->set('screenshots', $shots)
        ->set('bukti_files', [$bukti])
        ->call('save', 'draft')
        ->assertHasNoErrors()
        ->assertSet('showCreateModal', false);

    $karya = KaryaSiswa::where('judul', 'Proyek Lengkap Tujuh Screenshot')->first();
    expect($karya)->not->toBeNull()
        ->and(count($karya->screenshots))->toBe(7);
});

test('form and detail do not render removed tautan karya field and keep tautan demo and repo', function () {
    $siswa = User::factory()->create([
        'role' => 'siswa',
        'name' => 'Ahmad Faiz',
        'kelas' => 'XII RPL 2',
    ]);

    $component = Livewire::actingAs($siswa)
        ->test(KaryaSiswaManager::class)
        ->call('openCreateModal')
        ->assertDontSee('Tautan Karya / Website Proyek (Opsional)')
        ->assertDontSee('https://karya-kamu.com')
        ->assertSee('Tautan Demo / Live Website (Opsional)')
        ->assertSee('Tautan Repositori GitHub / GitLab (Opsional)');

    $html = $component->html();
    $posDeskripsi = strpos($html, 'Deskripsi Lengkap Proyek');
    $posDemo = strpos($html, 'Tautan Demo / Live Website (Opsional)');
    $posRepo = strpos($html, 'Tautan Repositori GitHub / GitLab (Opsional)');
    $posBerkas = strpos($html, 'Berkas &amp; Lampiran Karya');

    expect($posDeskripsi)->not->toBeFalse()
        ->and($posDemo)->toBeGreaterThan($posDeskripsi)
        ->and($posRepo)->toBeGreaterThan($posDemo)
        ->and($posBerkas)->toBeGreaterThan($posRepo);

    Storage::fake('public');

    $cover = UploadedFile::fake()->image('cover.png', 800, 600);
    $screenshot = UploadedFile::fake()->image('ss1.png', 800, 600);
    $bukti = UploadedFile::fake()->create('bukti.pdf', 100, 'application/pdf');

    $component
        ->set('judul', 'Portal Showcase RPL')
        ->set('kategori', 'web')
        ->set('teknologi', 'Laravel, Livewire')
        ->set('deskripsi_singkat', 'Portal showcase proyek siswa dengan demo dan repo.')
        ->set('deskripsi', 'Aplikasi portal showcase proyek siswa dengan demo langsung dan repositori kode.')
        ->set('cover_image', $cover)
        ->set('screenshots', [$screenshot])
        ->set('bukti_files', [$bukti])
        ->set('url_demo', 'https://portal-rpl.vercel.app')
        ->set('url_repo', 'https://github.com/ahmadfaiz/portal-rpl')
        ->call('save', 'published')
        ->assertHasNoErrors();

    $karya = KaryaSiswa::where('judul', 'Portal Showcase RPL')->firstOrFail();

    expect(Schema::hasColumn('karya_siswas', 'url_karya'))->toBeFalse()
        ->and($karya->url_demo)->toBe('https://portal-rpl.vercel.app')
        ->and($karya->url_repo)->toBe('https://github.com/ahmadfaiz/portal-rpl');

    Livewire::actingAs($siswa)
        ->test(KaryaSiswaManager::class)
        ->call('openDetailModal', $karya->id)
        ->assertDontSee('Tautan Karya')
        ->assertSee('Buka Live Demo')
        ->assertSee('Repositori Kode');

    $karya->update(['status' => 'published', 'published_at' => now()]);

    Livewire::test(KaryaSiswaDetail::class, ['id' => $karya->id])
        ->assertDontSee('Kunjungi Karya')
        ->assertSee('Lihat Demo')
        ->assertSee('Source Code');
});

test('deskripsi singkat, tech stack, thumbnail, screenshot, and bukti kepemilikan are required when saving karya', function () {
    $siswa = User::factory()->create([
        'role' => 'siswa',
        'name' => 'Ahmad Faiz',
    ]);

    Livewire::actingAs($siswa)
        ->test(KaryaSiswaManager::class)
        ->assertSee('Panduan Halaman Karya Saya')
        ->call('openCreateModal')
        ->set('judul', 'Proyek Tanpa Kelengkapan')
        ->set('kategori', 'web')
        ->set('deskripsi', 'Deskripsi lengkap proyek minimal lima belas karakter untuk pengujian validasi.')
        ->call('save', 'draft')
        ->assertHasErrors([
            'deskripsi_singkat',
            'teknologi',
            'cover_image',
            'screenshots',
            'bukti_files',
        ]);
});

test('tech stack field remains visible when kategori lainnya is selected', function () {
    $siswa = User::factory()->create([
        'role' => 'siswa',
        'name' => 'Ahmad Faiz',
    ]);

    Livewire::actingAs($siswa)
        ->test(KaryaSiswaManager::class)
        ->assertSee('Panduan Halaman Karya Saya')
        ->call('openCreateModal')
        ->set('kategori', 'lainnya')
        ->assertSee('Nama Kategori Lainnya')
        ->assertSee('Teknologi / Tech Stack');
});

test('editing karya requires cover, screenshot, and bukti if existing ones are removed', function () {
    $siswa = User::factory()->create([
        'role' => 'siswa',
        'name' => 'Ahmad Faiz',
    ]);

    $karya = KaryaSiswa::create([
        'user_id' => $siswa->id,
        'nama_siswa' => $siswa->name,
        'kelas' => 'XII RPL 2',
        'tahun' => 2026,
        'judul' => 'Karya Edit Wajib',
        'kategori' => 'web',
        'deskripsi_singkat' => 'Ringkasan singkat karya untuk pengujian edit.',
        'deskripsi' => 'Deskripsi lengkap karya untuk pengujian penghapusan lampiran wajib.',
        'teknologi' => ['Laravel'],
        'gambar' => 'karya-siswa/cover.webp',
        'screenshots' => ['karya-screenshots/s1.webp'],
        'bukti' => ['karya-bukti/doc.pdf'],
        'status' => 'draft',
    ]);

    Livewire::actingAs($siswa)
        ->test(KaryaSiswaManager::class)
        ->call('openEditModal', $karya->id)
        ->call('removeCover')
        ->call('removeExistingScreenshot', 0)
        ->call('removeExistingBukti', 0)
        ->call('save', 'draft')
        ->assertHasErrors([
            'cover_image',
            'screenshots',
            'bukti_files',
        ]);
});

test('create karya modal displays field guidance popovers', function () {
    $siswa = User::factory()->create([
        'role' => 'siswa',
        'name' => 'Ahmad Faiz',
    ]);

    Livewire::actingAs($siswa)
        ->test(KaryaSiswaManager::class)
        ->assertSee('Panduan Halaman Karya Saya')
        ->call('openCreateModal')
        ->assertSee('Panduan Judul Karya')
        ->assertSee('Panduan Karya Personal & Team')
        ->assertSee('Panduan Pemilihan Kategori')
        ->assertSee('Panduan Teknologi / Tech Stack')
        ->assertSee('Panduan Deskripsi Singkat')
        ->assertSee('Panduan Deskripsi Lengkap Proyek')
        ->assertSee('Panduan Tautan Demo')
        ->assertSee('Panduan Tautan Repositori')
        ->assertSee('Panduan Cover Utama Proyek')
        ->assertSee('Panduan Screenshots Aplikasi')
        ->assertSee('Panduan Bukti Kepemilikan Karya')
        ->assertSee('Panduan Video Demo Karya');
});

test('draft and review detail button opens authentic preview privately for owner and team only', function () {
    $owner = User::factory()->create(['role' => 'siswa', 'status' => 'active', 'name' => 'Pembuat Draft']);
    $member = User::factory()->create(['role' => 'siswa', 'status' => 'active', 'name' => 'Anggota Draft']);
    $outsider = User::factory()->create(['role' => 'siswa', 'status' => 'active', 'name' => 'Siswa Lain']);
    $admin = User::factory()->create(['role' => 'admin', 'status' => 'active']);
    $moderator = User::factory()->create(['role' => 'siswa', 'status' => 'active', 'is_moderator' => true]);

    $draft = KaryaSiswa::create([
        'user_id' => $owner->id,
        'nama_siswa' => $owner->name,
        'kelas' => 'RPL',
        'tahun' => 2026,
        'judul' => 'Karya Draft Preview Privat',
        'deskripsi_singkat' => 'Ringkasan draft.',
        'deskripsi' => 'Deskripsi lengkap draft untuk preview asli.',
        'kategori' => 'web',
        'tipe_karya' => KaryaSiswa::TIPE_TEAM,
        'teknologi' => ['Laravel'],
        'status' => 'draft',
    ]);
    $draft->members()->sync([$member->id => ['peran' => 'UI/UX', 'urutan' => 1]]);

    // Detail button on owner & teammate draft cards points directly to route('karya.detail') in same tab
    $previewUrl = route('karya.detail', $draft->id);
    $ownerComponent = Livewire::actingAs($owner)
        ->test(KaryaSiswaManager::class)
        ->assertSeeHtml('href="'.$previewUrl.'"');
    expect($ownerComponent->html())->not->toMatch('/href="'.preg_quote($previewUrl, '/').'"[^>]*target="_blank"/');

    $memberComponent = Livewire::actingAs($member)
        ->test(KaryaSiswaManager::class)
        ->assertSeeHtml('href="'.$previewUrl.'"');
    expect($memberComponent->html())->not->toMatch('/href="'.preg_quote($previewUrl, '/').'"[^>]*target="_blank"/');

    // Owner and teammate can view authentic preview with simple Mode Preview indicator
    $this->actingAs($owner)
        ->get($previewUrl)
        ->assertOk()
        ->assertSee('Mode Preview')
        ->assertSee('Karya Draft Preview Privat');

    $this->actingAs($member)
        ->get($previewUrl)
        ->assertOk()
        ->assertSee('Mode Preview');

    // Guest, unrelated student, moderator, and admin cannot view someone else's private draft
    Auth::logout();
    $this->get($previewUrl)->assertNotFound();
    $this->actingAs($outsider)->get($previewUrl)->assertNotFound();
    $this->actingAs($moderator)->get($previewUrl)->assertNotFound();
    $this->actingAs($admin)->get($previewUrl)->assertNotFound();
});

test('verifiers including moderator can view authentic preview for karya in review', function () {
    $owner = User::factory()->create(['role' => 'siswa', 'status' => 'active', 'name' => 'Pembuat Review']);
    $outsider = User::factory()->create(['role' => 'siswa', 'status' => 'active', 'name' => 'Siswa Biasa']);
    $moderator = User::factory()->create(['role' => 'siswa', 'status' => 'active', 'is_moderator' => true]);
    $guru = User::factory()->create(['role' => 'guru', 'status' => 'active']);

    $reviewKarya = KaryaSiswa::create([
        'user_id' => $owner->id,
        'nama_siswa' => $owner->name,
        'kelas' => 'RPL',
        'tahun' => 2026,
        'judul' => 'Karya Review Untuk Preview',
        'deskripsi_singkat' => 'Ringkasan review.',
        'deskripsi' => 'Deskripsi lengkap karya dalam status review.',
        'kategori' => 'web',
        'teknologi' => ['Laravel'],
        'status' => 'review',
    ]);

    $previewUrl = route('karya.detail', $reviewKarya->id);

    // Owner card Detail links to preview during review in same tab
    $ownerReviewComponent = Livewire::actingAs($owner)
        ->test(KaryaSiswaManager::class)
        ->assertSeeHtml('href="'.$previewUrl.'"');
    expect($ownerReviewComponent->html())->not->toMatch('/href="'.preg_quote($previewUrl, '/').'"[^>]*target="_blank"/');

    // Verifikasi page shows direct authentic preview link in same tab
    $verifikasiComponent = Livewire::actingAs($moderator)
        ->test(KaryaSiswaVerifikasi::class)
        ->assertSee('Preview Tampilan Publik')
        ->assertSeeHtml('href="'.$previewUrl.'"');
    expect($verifikasiComponent->html())->not->toMatch('/href="'.preg_quote($previewUrl, '/').'"[^>]*target="_blank"/');

    // Owner, moderator, and guru can access the authentic preview while in review
    $this->actingAs($owner)
        ->get($previewUrl)
        ->assertOk()
        ->assertSee('Mode Preview')
        ->assertSee('Karya Review Untuk Preview');

    $this->actingAs($moderator)
        ->get($previewUrl)
        ->assertOk()
        ->assertSee('Mode Preview');

    $this->actingAs($guru)
        ->get($previewUrl)
        ->assertOk()
        ->assertSee('Mode Preview');

    // Guest and unrelated student still cannot view review karya
    Auth::logout();
    $this->get($previewUrl)->assertNotFound();
    $this->actingAs($outsider)->get($previewUrl)->assertNotFound();
});

test('siswa can open karya template picker and apply template without clearing files or team', function () {
    Storage::fake('public');

    $owner = User::factory()->create([
        'role' => 'siswa',
        'name' => 'Pemilik Karya',
    ]);

    $teammate = User::factory()->create([
        'role' => 'siswa',
        'name' => 'Rekan Satu Tim',
    ]);

    $cover = UploadedFile::fake()->image('cover-template-test.png', 1200, 800);

    $component = Livewire::actingAs($owner)
        ->test(KaryaSiswaManager::class)
        ->call('openCreateModal')
        ->assertSee('Gunakan Template')
        ->set('tipe_karya', 'team')
        ->call('addTeamMember', $teammate->id)
        ->set('cover_image', $cover)
        ->set('kategori_lainnya', 'Kategori Lama')
        ->call('toggleTemplatePicker')
        ->assertSet('showTemplatePicker', true)
        ->assertSee('Website Portofolio Pribadi')
        ->assertSee('Aplikasi Web & Sistem Informasi')
        ->assertSee('Aplikasi Mobile (Android / Flutter)')
        ->assertSee('Desain UI/UX & Studi Kasus')
        ->assertSee('Proyek IoT & Otomasi Hardware')
        ->assertSee('Game & Media Interaktif')
        ->call('applyTemplate', 'portofolio')
        ->assertSet('showTemplatePicker', false)
        ->assertSet('judul', 'Portofolio Web — [Nama Kamu]')
        ->assertSet('kategori', 'web')
        ->assertSet('kategori_lainnya', '')
        ->assertSet('teknologi', 'Laravel, Tailwind CSS, Alpine.js')
        ->assertSet('tipe_karya', 'team')
        ->assertSee('Template "Website Portofolio Pribadi" berhasil diterapkan.');

    expect($component->get('deskripsi_singkat'))->not->toBeEmpty();
    expect($component->get('deskripsi'))->not->toBeEmpty();
    expect($component->get('cover_image'))->not->toBeNull();
    expect(collect($component->get('team_members'))->pluck('user_id')->all())
        ->toContain($teammate->id);
});
