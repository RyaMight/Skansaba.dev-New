<?php

namespace App\Livewire;

use App\Models\KaryaLog;
use App\Models\KaryaSiswa;
use App\Models\User;
use App\Services\ImageService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

#[Layout('components.layouts.app')]
#[Title('Koleksi Karya Siswa RPL')]
class KaryaSiswaManager extends Component
{
    use WithFileUploads, WithPagination;

    public string $search = '';

    public string $activeMenu = ''; // draft, review, published, keterangan

    public string $filterStatus = '';

    public string $filterKategori = '';

    public string $filterTahun = '';

    public string $filterTipe = '';

    public string $sortField = 'created_at';

    public string $sortDirection = 'desc';

    // Detail Modal State
    public bool $showDetailModal = false;

    public ?KaryaSiswa $detailKarya = null;

    // Delete Modal State
    public ?int $confirmingDeleteId = null;

    // Submit Verification Confirmation Modal State
    public ?int $confirmingSubmitId = null;

    // Create/Edit Modal State & Form Fields
    public bool $showCreateModal = false;

    public ?int $editingKaryaId = null;

    public ?string $editingCatatanAdmin = null;

    public bool $showTemplatePicker = false;

    public string $judul = '';

    public string $deskripsi_singkat = '';

    public string $deskripsi = '';

    public string $kategori = 'web';

    public string $kategori_lainnya = '';

    public string $tipe_karya = KaryaSiswa::TIPE_PERSONAL;

    public string $nama_tim = '';

    public string $peran_pembuat = '';

    /** @var array<int, array{user_id: int, name: string, kelas: ?string, username: ?string, photo_url: ?string, initials: string, peran: string}> */
    public array $team_members = [];

    public string $memberSearch = '';

    public ?int $replacingMemberIndex = null;

    public bool $browseTeamStudents = false;

    public string $teknologi = '';

    public string $url_demo = '';

    public string $url_repo = '';

    // Upload Video Demo (opsional)
    public $video_file = null;

    public ?string $existing_video = null;

    // 1. Upload Cover / Thumbnail
    public $cover_image = null;

    public ?string $existing_cover = null;

    // 2. Upload Screenshots Aplikasi (Maksimal 7)
    public array $screenshots = [];

    public $new_screenshots = [];

    public array $existing_screenshots = [];

    // 3. Upload Bukti Karya / Orisinalitas (Buktikan karya milik siswa)
    public array $bukti_files = [];

    public $new_bukti_files = [];

    public array $existing_bukti = [];

    // Temporary storage for files to delete upon saving
    public array $filesToDelete = [];

    public function mount(): void
    {
        $this->activeMenu = '';
        $this->filterStatus = '';

        if (request()->query('menu')) {
            $this->setActiveMenu((string) request()->query('menu'));
        }

        if (request()->query('create')) {
            $this->openCreateModal();
        }
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingFilterStatus()
    {
        $this->resetPage();
    }

    public function updatingFilterKategori()
    {
        $this->resetPage();
    }

    public function updatingFilterTahun()
    {
        $this->resetPage();
    }

    public function updatingFilterTipe(): void
    {
        $this->resetPage();
    }

    public function updatedTipeKarya(string $value): void
    {
        $this->replacingMemberIndex = null;
        $this->browseTeamStudents = false;
        $this->resetErrorBag(['tipe_karya', 'nama_tim', 'peran_pembuat', 'team_members', 'team_members.*']);
    }

    public function toggleBrowseTeamStudents(): void
    {
        $this->browseTeamStudents = ! $this->browseTeamStudents;
        if (! $this->browseTeamStudents && trim($this->memberSearch) === '') {
            $this->replacingMemberIndex = null;
        }
    }

    public function startReplaceMember(int $index): void
    {
        if (! isset($this->team_members[$index])) {
            return;
        }

        $this->replacingMemberIndex = $index;
        $this->browseTeamStudents = true;
        $this->memberSearch = '';
        $this->resetErrorBag(['team_members', 'team_members.*']);
    }

    public function cancelReplaceMember(): void
    {
        $this->replacingMemberIndex = null;
        $this->browseTeamStudents = false;
    }

    public function addTeamMember(int $userId): void
    {
        $creatorId = $this->resolveCreatorId();

        if ($userId === $creatorId) {
            return;
        }

        if (collect($this->team_members)->contains('user_id', $userId)) {
            return;
        }

        $isReplacing = $this->replacingMemberIndex !== null && isset($this->team_members[$this->replacingMemberIndex]);

        if (! $isReplacing && count($this->team_members) >= 10) {
            $this->addError('team_members', 'Maksimal 10 anggota tim tambahan per karya.');

            return;
        }

        $member = User::query()
            ->where('id', $userId)
            ->where('role', 'siswa')
            ->where('status', 'active')
            ->first();

        if (! $member) {
            return;
        }

        $memberData = [
            'user_id' => $member->id,
            'name' => $member->name,
            'kelas' => $member->kelas,
            'username' => $member->username,
            'photo_url' => $member->photo_url,
            'initials' => $member->initials(),
            'peran' => $isReplacing ? (string) ($this->team_members[$this->replacingMemberIndex]['peran'] ?? '') : '',
        ];

        if ($isReplacing) {
            $this->team_members[$this->replacingMemberIndex] = $memberData;
            $this->replacingMemberIndex = null;
        } else {
            $this->team_members[] = $memberData;
        }

        $this->memberSearch = '';
        $this->browseTeamStudents = false;
        $this->resetErrorBag(['team_members', 'team_members.*']);
    }

    public function removeTeamMember(int $index): void
    {
        if (isset($this->team_members[$index])) {
            unset($this->team_members[$index]);
            $this->team_members = array_values($this->team_members);
        }

        if ($this->replacingMemberIndex === $index) {
            $this->replacingMemberIndex = null;
        } elseif ($this->replacingMemberIndex !== null && $this->replacingMemberIndex > $index) {
            $this->replacingMemberIndex--;
        }
    }

    protected function resolveCreatorId(): int
    {
        if ($this->editingKaryaId) {
            return KaryaSiswa::query()->whereKey($this->editingKaryaId)->value('user_id') ?? (int) Auth::id();
        }

        return (int) Auth::id();
    }

    public function sortBy(string $field)
    {
        if ($this->sortField === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortField = $field;
            $this->sortDirection = 'asc';
        }
        $this->resetPage();
    }

    public function setActiveMenu(string $menu): void
    {
        if ($this->activeMenu === $menu) {
            $this->activeMenu = '';
            $this->filterStatus = '';
        } else {
            $this->activeMenu = $menu;

            if ($menu === 'draft') {
                $this->filterStatus = 'draft';
            } elseif ($menu === 'review') {
                $this->filterStatus = 'review';
            } elseif ($menu === 'published') {
                $this->filterStatus = 'published';
            } else {
                // keterangan atau menu lain
                $this->filterStatus = '';
            }
        }

        $this->resetPage();
    }

    public function setStatusFilter(string $status): void
    {
        $this->setActiveMenu($status);
    }

    // --- Create & Edit Modal Actions ---
    public function openCreateModal(): void
    {
        $this->resetForm();
        $this->editingKaryaId = null;
        $this->showCreateModal = true;
    }

    public function openEditModal(int $id): void
    {
        $karya = KaryaSiswa::with('members')->findOrFail($id);

        if (Auth::user()->role === 'siswa' && $karya->user_id !== Auth::id()) {
            session()->flash('error', 'Anda tidak memiliki hak akses untuk mengedit karya ini.');

            return;
        }

        if (Auth::user()->role === 'siswa' && $karya->status === 'review') {
            session()->flash('error', 'Karya yang sedang dalam peninjauan tidak dapat diedit karena sudah diajukan.');

            return;
        }

        if (Auth::user()->role === 'siswa' && $karya->status === 'published') {
            session()->flash('error', 'Karya yang sudah terpublikasi tidak dapat diedit.');

            return;
        }

        $this->resetForm();
        $this->editingKaryaId = $karya->id;
        $this->editingCatatanAdmin = $karya->status === 'draft' ? $karya->catatan_admin : null;
        $this->judul = $karya->judul ?? '';
        $this->deskripsi_singkat = $karya->deskripsi_singkat ?? '';
        $this->deskripsi = $karya->deskripsi ?? '';
        $this->tipe_karya = $karya->isTeam() ? KaryaSiswa::TIPE_TEAM : KaryaSiswa::TIPE_PERSONAL;
        $this->nama_tim = $karya->nama_tim ?? '';
        $this->peran_pembuat = $karya->peran_pembuat ?? '';
        $this->team_members = $karya->members->map(fn (User $member): array => [
            'user_id' => $member->id,
            'name' => $member->name,
            'kelas' => $member->kelas,
            'username' => $member->username,
            'photo_url' => $member->photo_url,
            'initials' => $member->initials(),
            'peran' => (string) ($member->pivot?->peran ?? ''),
        ])->values()->all();

        $standardCategories = ['web', 'mobile', 'desktop', 'game', 'iot', 'ui-ux', 'data', 'jaringan', 'robotika', 'ai'];
        if (in_array(strtolower($karya->kategori ?? ''), $standardCategories, true)) {
            $this->kategori = strtolower($karya->kategori);
            $this->kategori_lainnya = '';
        } else {
            $this->kategori = 'lainnya';
            $this->kategori_lainnya = $karya->kategori ?? '';
        }

        $this->teknologi = is_array($karya->teknologi) ? implode(', ', $karya->teknologi) : '';
        $this->url_demo = $karya->url_demo ?? '';
        $this->url_repo = $karya->url_repo ?? '';
        $this->existing_video = $karya->video_path;

        $this->existing_cover = $karya->gambar;
        $this->existing_screenshots = is_array($karya->screenshots) ? array_values($karya->screenshots) : [];
        $this->existing_bukti = is_array($karya->bukti) ? array_values($karya->bukti) : [];

        if ($this->showDetailModal) {
            $this->closeDetailModal();
        }

        $this->showCreateModal = true;
    }

    public function closeCreateModal(): void
    {
        $this->showCreateModal = false;
        $this->resetForm();
    }

    public function toggleTemplatePicker(): void
    {
        $this->showTemplatePicker = ! $this->showTemplatePicker;
    }

    /**
     * Daftar template kerangka pengisian karya yang ramah siswa.
     *
     * @return array<string, array{label: string, badge: string, subtitle: string, judul: string, kategori: string, teknologi: string, deskripsi_singkat: string, deskripsi: string}>
     */
    public static function karyaTemplates(): array
    {
        return [
            'portofolio' => [
                'label' => 'Website Portofolio Pribadi',
                'badge' => 'Web',
                'subtitle' => 'Profil diri, daftar proyek pilihan, keahlian, dan kontak untuk PKL/industri.',
                'judul' => 'Portofolio Web — [Nama Kamu]',
                'kategori' => 'web',
                'teknologi' => 'Laravel, Tailwind CSS, Alpine.js',
                'deskripsi_singkat' => 'Website portofolio pribadi untuk menampilkan profil, pengalaman, keahlian, dan daftar karya terbaik secara responsif.',
                'deskripsi' => "## Latar Belakang\nPortofolio online memudahkan perekrut, guru pembimbing, dan pihak industri melihat profil serta hasil karya saya di satu tempat.\n\n## Fitur Utama\n- Halaman profil ringkas beserta daftar keahlian\n- Katalog karya lengkap dengan tautan demo dan repositori\n- Bagian kontak dan tautan media sosial aktif\n- Tampilan responsif untuk desktop dan ponsel\n\n## Peran & Proses Pembuatan\nMerancang tata letak antarmuka, menyusun struktur konten portofolio, serta mengoptimalkan kecepatan muat halaman.",
            ],
            'web-app' => [
                'label' => 'Aplikasi Web & Sistem Informasi',
                'badge' => 'Web App',
                'subtitle' => 'Sistem manajemen, kasir, antrean, atau portal layanan berbasis web.',
                'judul' => '[Nama Aplikasi] — Sistem [Fungsi Utama]',
                'kategori' => 'web',
                'teknologi' => 'Laravel, Livewire, Tailwind CSS, MySQL',
                'deskripsi_singkat' => 'Aplikasi web untuk mempermudah [proses utama, misal: pencatatan transaksi dan rekap laporan harian] secara cepat dan terstruktur.',
                'deskripsi' => "## Latar Belakang Masalah\nSebelumnya proses [jelaskan masalah sebelumnya, misal: pencatatan masih dilakukan manual] sehingga rawan selisih data dan memakan waktu.\n\n## Fitur Utama\n- Autentikasi pengguna dan pembagian hak akses\n- Pengelolaan data [sebutkan data utama] secara real-time\n- Pencarian, filter data, dan ekspor laporan otomatis\n\n## Alur Kerja Singkat\nPengguna masuk ke dashboard, menginput data transaksi/kegiatan, lalu sistem menyimpan ke database dan menyajikan ringkasan laporan.",
            ],
            'mobile-app' => [
                'label' => 'Aplikasi Mobile (Android / Flutter)',
                'badge' => 'Mobile',
                'subtitle' => 'Aplikasi smartphone dengan navigasi layar dan integrasi API.',
                'judul' => '[Nama Aplikasi] — Aplikasi Mobile [Fungsi Utama]',
                'kategori' => 'mobile',
                'teknologi' => 'Flutter, Dart, REST API, Firebase',
                'deskripsi_singkat' => 'Aplikasi mobile Android untuk membantu pengguna [tujuan utama aplikasi] langsung dari smartphone dengan antarmuka ringan.',
                'deskripsi' => "## Latar Belakang\nPengguna membutuhkan akses cepat dari ponsel untuk [jelaskan kebutuhan pengguna] kapan saja.\n\n## Fitur Utama\n- Halaman beranda interaktif dan navigasi multi-layar\n- Sinkronisasi data real-time melalui API/Firebase\n- Notifikasi pengingat dan mode offline/cache lokal\n\n## Teknologi & Pengembangan\nDibangun menggunakan Flutter/Kotlin dengan state management yang rapi serta uji coba langsung pada perangkat Android.",
            ],
            'ui-ux' => [
                'label' => 'Desain UI/UX & Studi Kasus',
                'badge' => 'UI/UX',
                'subtitle' => 'Riset pengguna, wireframe, design system, dan prototype interaktif.',
                'judul' => 'Redesign UI/UX [Nama Produk / Aplikasi]',
                'kategori' => 'ui-ux',
                'teknologi' => 'Figma, Wireframing, Design System, Prototyping',
                'deskripsi_singkat' => 'Studi kasus perancangan antarmuka dan pengalaman pengguna untuk meningkatkan kenyamanan navigasi pada aplikasi [nama objek].',
                'deskripsi' => "## Latar Belakang & Masalah UX\nPengguna kerap kesulitan pada alur [sebutkan alur yang diperbaiki] karena hierarki informasi kurang jelas.\n\n## Proses Perancangan\n- Observasi masalah dan pemetaan alur pengguna (user flow)\n- Pembuatan wireframe low-fidelity hingga high-fidelity\n- Penyusunan komponen UI, tipografi, dan palet warna yang konsisten\n\n## Hasil Prototype\nMenghasilkan purwarupa interaktif di Figma yang siap diuji coba dan diimplementasikan ke tahap pengembangan kode.",
            ],
            'iot' => [
                'label' => 'Proyek IoT & Otomasi Hardware',
                'badge' => 'IoT',
                'subtitle' => 'Sistem mikrokontroler, sensor, aktuator, dan dashboard monitoring.',
                'judul' => '[Nama Alat] — Sistem Monitoring & Kontrol IoT',
                'kategori' => 'iot',
                'teknologi' => 'ESP32, C++, MQTT, Laravel',
                'deskripsi_singkat' => 'Purwarupa perangkat IoT berbasis sensor [jenis sensor] yang terhubung ke dashboard web untuk pemantauan otomatis.',
                'deskripsi' => "## Latar Belakang\nPemantauan kondisi [suhu / kelembaban / keamanan] secara manual kurang efisien ketika lokasi tidak selalu diawasi.\n\n## Komponen & Cara Kerja\n- Mikrokontroler membaca data dari sensor secara berkala\n- Data dikirim ke server/dashboard melalui koneksi Wi-Fi (HTTP/MQTT)\n- Aktuator bekerja otomatis saat melewati ambang batas tertentu\n\n## Fitur Dashboard\nMenampilkan grafik pembacaan sensor terkini, riwayat log perangkat, dan tombol kendali jarak jauh.",
            ],
            'game' => [
                'label' => 'Game & Media Interaktif',
                'badge' => 'Game',
                'subtitle' => 'Game 2D/3D, game edukasi, atau simulasi interaktif.',
                'judul' => '[Judul Game] — Game [Genre / Edukasi]',
                'kategori' => 'game',
                'teknologi' => 'Unity, C#, Aseprite',
                'deskripsi_singkat' => 'Game [2D/3D] bertema [tema game] yang mengajak pemain menyelesaikan tantangan dengan kontrol responsif.',
                'deskripsi' => "## Konsep Permainan\n[Judul Game] merupakan game bertipe [platformer / puzzle / edukasi] di mana pemain berperan sebagai [karakter utama].\n\n## Mekanik & Fitur Utama\n- Sistem level bertahap dengan tingkat kesulitan meningkat\n- Kontrol karakter responsif dan efek suara latar\n- Sistem skor, nyawa, dan penyimpanan progres pemain\n\n## Proses Pembuatan\nMerancang level, membuat aset visual serta animasi karakter, hingga menulis skrip mekanik permainan dan pengujian playtest.",
            ],
        ];
    }

    public function applyTemplate(string $templateKey): void
    {
        $templates = self::karyaTemplates();

        if (! isset($templates[$templateKey])) {
            return;
        }

        $tpl = $templates[$templateKey];

        $this->judul = $tpl['judul'];
        $this->kategori = $tpl['kategori'];
        $this->kategori_lainnya = '';
        $this->teknologi = $tpl['teknologi'];
        $this->deskripsi_singkat = $tpl['deskripsi_singkat'];
        $this->deskripsi = $tpl['deskripsi'];
        $this->showTemplatePicker = false;

        $this->resetErrorBag(['judul', 'kategori', 'kategori_lainnya', 'teknologi', 'deskripsi_singkat', 'deskripsi']);
        session()->flash('karya_template_message', "Template \"{$tpl['label']}\" berhasil diterapkan. Silakan ubah teks bertanda kurung siku [...] sesuai proyekmu.");
    }

    public function resetForm(): void
    {
        $this->reset([
            'editingKaryaId',
            'editingCatatanAdmin',
            'showTemplatePicker',
            'judul',
            'deskripsi_singkat',
            'deskripsi',
            'kategori',
            'kategori_lainnya',
            'tipe_karya',
            'nama_tim',
            'peran_pembuat',
            'team_members',
            'memberSearch',
            'replacingMemberIndex',
            'browseTeamStudents',
            'teknologi',
            'cover_image',
            'existing_cover',
            'screenshots',
            'new_screenshots',
            'existing_screenshots',
            'bukti_files',
            'new_bukti_files',
            'existing_bukti',
            'url_demo',
            'url_repo',
            'video_file',
            'existing_video',
            'filesToDelete',
        ]);
        $this->kategori = 'web';
        $this->tipe_karya = KaryaSiswa::TIPE_PERSONAL;
        $this->resetValidation();
    }

    public function updatedCoverImage(): void
    {
        try {
            $this->validateOnly('cover_image', [
                'cover_image' => 'nullable|image|max:3072|mimes:jpg,jpeg,png,webp',
            ], [
                'cover_image.image' => 'Cover / thumbnail harus berupa berkas gambar.',
                'cover_image.max' => 'Ukuran gambar cover maksimal 3 MB.',
                'cover_image.mimes' => 'Format gambar cover harus JPG, PNG, atau WebP.',
            ]);
        } catch (ValidationException $e) {
            $this->cover_image = null;
            throw $e;
        }
    }

    public function updatedVideoFile(): void
    {
        try {
            $this->validateOnly('video_file', [
                'video_file' => 'nullable|file|max:102400|mimes:mp4,webm,ogg,mov',
            ], [
                'video_file.max' => 'Ukuran video demo maksimal 100 MB.',
                'video_file.mimes' => 'Format video harus MP4, WebM, OGG, atau MOV.',
            ]);
        } catch (ValidationException $e) {
            $this->video_file = null;
            throw $e;
        }
    }

    public function updatedNewScreenshots(): void
    {
        try {
            $this->validate([
                'new_screenshots.*' => 'image|max:3072|mimes:jpg,jpeg,png,webp',
            ], [
                'new_screenshots.*.image' => 'Tangkapan layar harus berupa berkas gambar.',
                'new_screenshots.*.max' => 'Ukuran setiap screenshot maksimal 3 MB.',
                'new_screenshots.*.mimes' => 'Format screenshot harus JPG, PNG, atau WebP.',
            ]);
        } catch (ValidationException $e) {
            $this->new_screenshots = [];
            throw $e;
        }

        $newFiles = is_array($this->new_screenshots) ? $this->new_screenshots : [$this->new_screenshots];
        $added = 0;
        $ignored = 0;

        foreach ($newFiles as $file) {
            if ($file) {
                if (count($this->existing_screenshots) + count($this->screenshots) < 7) {
                    $this->screenshots[] = $file;
                    $added++;
                } else {
                    $ignored++;
                }
            }
        }
        $this->new_screenshots = [];

        if ($ignored > 0) {
            session()->flash('warning', "Maksimal 7 foto. {$ignored} foto tidak ditambahkan karena kuota penuh.");
        }

        $totalScreenshots = count($this->existing_screenshots) + count($this->screenshots);
        if ($totalScreenshots > 7) {
            $this->addError('screenshots', 'Maksimal 7 tangkapan layar (screenshot) aplikasi yang diizinkan.');
        } else {
            $this->resetErrorBag(['screenshots', 'screenshots.*', 'new_screenshots.*']);
        }
    }

    public function updatedScreenshots(): void
    {
        $totalScreenshots = count($this->existing_screenshots) + count($this->screenshots);
        if ($totalScreenshots > 7) {
            $this->addError('screenshots', 'Maksimal 7 tangkapan layar (screenshot) aplikasi yang diizinkan.');
        } else {
            $this->resetErrorBag(['screenshots', 'screenshots.*']);
        }
    }

    public function updatedNewBuktiFiles(): void
    {
        try {
            $this->validate([
                'new_bukti_files.*' => 'file|max:5120|mimes:jpg,jpeg,png,webp,pdf,zip',
            ], [
                'new_bukti_files.*.max' => 'Ukuran setiap berkas bukti maksimal 5 MB.',
                'new_bukti_files.*.mimes' => 'Format berkas bukti harus berupa gambar (JPG, PNG, WebP) atau dokumen (PDF, ZIP).',
            ]);
        } catch (ValidationException $e) {
            $this->new_bukti_files = [];
            throw $e;
        }

        $newFiles = is_array($this->new_bukti_files) ? $this->new_bukti_files : [$this->new_bukti_files];
        $ignored = 0;
        foreach ($newFiles as $file) {
            if ($file) {
                if (count($this->existing_bukti) + count($this->bukti_files) < 5) {
                    $this->bukti_files[] = $file;
                } else {
                    $ignored++;
                }
            }
        }
        $this->new_bukti_files = [];

        if ($ignored > 0) {
            session()->flash('warning', "Maksimal 5 berkas bukti. {$ignored} berkas tidak ditambahkan karena kuota penuh.");
        }

        $totalBukti = count($this->existing_bukti) + count($this->bukti_files);
        if ($totalBukti > 5) {
            $this->addError('bukti_files', 'Maksimal 5 berkas bukti karya yang diizinkan.');
        } else {
            $this->resetErrorBag(['bukti_files', 'bukti_files.*', 'new_bukti_files.*']);
        }
    }

    public function updatedBuktiFiles(): void
    {
        $totalBukti = count($this->existing_bukti) + count($this->bukti_files);
        if ($totalBukti > 5) {
            $this->addError('bukti_files', 'Maksimal 5 berkas bukti karya yang diizinkan.');
        } else {
            $this->resetErrorBag(['bukti_files', 'bukti_files.*']);
        }
    }

    public function getPreviewUrl($file): ?string
    {
        if (! $file) {
            return null;
        }

        if (is_string($file)) {
            return Storage::url($file);
        }

        if (is_object($file) && method_exists($file, 'temporaryUrl')) {
            try {
                $url = $file->temporaryUrl();
                if (request()->hasHeader('host')) {
                    $host = request()->header('host');
                    $parsed = parse_url($url);
                    if (isset($parsed['path'])) {
                        $query = isset($parsed['query']) ? '?'.$parsed['query'] : '';

                        return request()->getScheme().'://'.$host.$parsed['path'].$query;
                    }
                }

                return $url;
            } catch (\Throwable $e) {
                return null;
            }
        }

        return null;
    }

    public function getBuktiFileName($file): string
    {
        if (is_object($file) && method_exists($file, 'getClientOriginalName')) {
            return $file->getClientOriginalName();
        }
        if (is_string($file)) {
            return basename($file);
        }

        return 'Berkas Bukti';
    }

    public function getBuktiFileSize($file): string
    {
        if (is_object($file) && method_exists($file, 'getSize')) {
            $bytes = $file->getSize();

            return number_format($bytes / 1024, 0).' KB';
        }

        return '';
    }

    public function removeCover(): void
    {
        if ($this->existing_cover) {
            $this->filesToDelete[] = $this->existing_cover;
            $this->existing_cover = null;
        }
        $this->cover_image = null;
        $this->resetErrorBag('cover_image');
    }

    public function removeScreenshot(int $index): void
    {
        if (isset($this->screenshots[$index])) {
            unset($this->screenshots[$index]);
            $this->screenshots = array_values($this->screenshots);
        }
        $this->resetErrorBag(['screenshots', 'screenshots.*', 'new_screenshots.*']);
    }

    public function removeExistingScreenshot(int $index): void
    {
        if (isset($this->existing_screenshots[$index])) {
            $this->filesToDelete[] = $this->existing_screenshots[$index];
            unset($this->existing_screenshots[$index]);
            $this->existing_screenshots = array_values($this->existing_screenshots);
        }
        $this->resetErrorBag(['screenshots', 'screenshots.*', 'new_screenshots.*']);
    }

    public function removeBukti(int $index): void
    {
        if (isset($this->bukti_files[$index])) {
            unset($this->bukti_files[$index]);
            $this->bukti_files = array_values($this->bukti_files);
        }
        $this->resetErrorBag(['bukti_files', 'bukti_files.*', 'new_bukti_files.*']);
    }

    public function removeExistingBukti(int $index): void
    {
        if (isset($this->existing_bukti[$index])) {
            $this->filesToDelete[] = $this->existing_bukti[$index];
            unset($this->existing_bukti[$index]);
            $this->existing_bukti = array_values($this->existing_bukti);
        }
        $this->resetErrorBag(['bukti_files', 'bukti_files.*', 'new_bukti_files.*']);
    }

    public function removeVideoFile(): void
    {
        $this->video_file = null;
        $this->resetErrorBag('video_file');
    }

    public function removeExistingVideo(): void
    {
        if ($this->existing_video) {
            $this->filesToDelete[] = $this->existing_video;
            $this->existing_video = null;
        }
        $this->resetErrorBag('video_file');
    }

    /**
     * Buka modal konfirmasi sebelum mengajukan draft karya untuk verifikasi
     */
    public function confirmSubmitDraft(int $id): void
    {
        $karya = KaryaSiswa::findOrFail($id);

        if (Auth::user()->role === 'siswa' && $karya->user_id !== Auth::id()) {
            session()->flash('error', 'Anda tidak memiliki hak akses untuk mengajukan karya ini.');

            return;
        }

        if ($karya->status !== 'draft') {
            session()->flash('error', 'Hanya karya berstatus draft yang dapat diajukan untuk verifikasi.');

            return;
        }

        if ($karya->isTeam() && $karya->members()->count() < 1) {
            session()->flash('error', 'Karya Team wajib memiliki minimal 1 anggota tim. Silakan Edit draft terlebih dahulu.');

            return;
        }

        $this->confirmingSubmitId = $id;
    }

    public function cancelSubmitDraft(): void
    {
        $this->confirmingSubmitId = null;
    }

    /**
     * Langsung kirim / ajukan karya yang berstatus draft untuk diverifikasi
     */
    public function submitDraft(?int $id = null): void
    {
        $targetId = $id ?? $this->confirmingSubmitId;

        if (! $targetId) {
            return;
        }

        $karya = KaryaSiswa::findOrFail($targetId);

        if (Auth::user()->role === 'siswa' && $karya->user_id !== Auth::id()) {
            session()->flash('error', 'Anda tidak memiliki hak akses untuk mengajukan karya ini.');
            $this->confirmingSubmitId = null;

            return;
        }

        if ($karya->status !== 'draft') {
            session()->flash('error', 'Hanya karya berstatus draft yang dapat diajukan untuk verifikasi.');
            $this->confirmingSubmitId = null;

            return;
        }

        if ($karya->isTeam() && $karya->members()->count() < 1) {
            session()->flash('error', 'Karya Team wajib memiliki minimal 1 anggota tim. Silakan Edit draft terlebih dahulu.');
            $this->confirmingSubmitId = null;

            return;
        }

        $karya->update([
            'status' => 'review',
            'catatan_admin' => null,
            'updated_at' => now(),
        ]);

        // Catat ke log keterangan karya (maks 5 log, tertua terhapus otomatis)
        KaryaLog::record(
            userId: $karya->user_id,
            judulKarya: $karya->judul,
            status: 'review',
            action: 'submitted',
            catatan: 'Karya diajukan untuk ditinjau dan diverifikasi oleh guru/admin.',
            karyaId: $karya->id,
            adminId: null
        );

        if ($this->detailKarya && $this->detailKarya->id === $karya->id) {
            $this->detailKarya = $karya->fresh(['user', 'members']);
        }

        $this->confirmingSubmitId = null;
        session()->flash('message', "Karya \"{$karya->judul}\" berhasil diajukan untuk verifikasi guru/admin.");
        $this->dispatch('karya-updated');
    }

    public function save(string $targetStatus = 'draft'): void
    {
        $isSiswa = Auth::user()->role === 'siswa';
        $creatorId = $this->resolveCreatorId();

        $this->validate([
            'judul' => 'required|string|max:255',
            'tipe_karya' => ['required', Rule::in([KaryaSiswa::TIPE_PERSONAL, KaryaSiswa::TIPE_TEAM])],
            'nama_tim' => 'nullable|string|max:100',
            'peran_pembuat' => 'nullable|string|max:80',
            'team_members' => 'required_if:tipe_karya,team|array|max:10',
            'team_members.*.user_id' => [
                'required',
                'integer',
                'distinct',
                Rule::exists('users', 'id')->where('role', 'siswa')->where('status', 'active'),
                Rule::notIn([$creatorId]),
            ],
            'team_members.*.peran' => 'nullable|string|max:80',
            'kategori' => 'required|string|max:50',
            'kategori_lainnya' => 'required_if:kategori,lainnya|nullable|string|max:100',
            'teknologi' => [
                'required',
                'string',
                'max:255',
                function (string $attribute, mixed $value, \Closure $fail): void {
                    $items = array_values(array_filter(array_map('trim', explode(',', (string) $value))));
                    if (empty($items)) {
                        $fail('Teknologi / tech stack wajib diisi.');
                    }
                },
            ],
            'deskripsi_singkat' => 'required|string|max:255',
            'deskripsi' => 'required|string|min:15',
            'cover_image' => [
                Rule::requiredIf(fn (): bool => empty($this->existing_cover)),
                'nullable',
                'image',
                'max:3072',
                'mimes:jpg,jpeg,png,webp',
            ],
            'screenshots' => [
                'array',
                'max:7',
                function (string $attribute, mixed $value, \Closure $fail): void {
                    $totalScreenshots = count($this->existing_screenshots) + count($this->screenshots);
                    if ($totalScreenshots < 1) {
                        $fail('Minimal 1 tangkapan layar (screenshot) aplikasi wajib diunggah.');
                    } elseif ($totalScreenshots > 7) {
                        $fail('Maksimal 7 tangkapan layar (screenshot) aplikasi yang diizinkan.');
                    }
                },
            ],
            'screenshots.*' => 'nullable|image|max:3072|mimes:jpg,jpeg,png,webp',
            'bukti_files' => [
                'array',
                'max:5',
                function (string $attribute, mixed $value, \Closure $fail): void {
                    $totalBukti = count($this->existing_bukti) + count($this->bukti_files);
                    if ($totalBukti < 1) {
                        $fail('Minimal 1 berkas bukti kepemilikan karya wajib diunggah.');
                    } elseif ($totalBukti > 5) {
                        $fail('Maksimal 5 berkas bukti karya yang diizinkan.');
                    }
                },
            ],
            'bukti_files.*' => 'nullable|file|max:5120|mimes:jpg,jpeg,png,webp,pdf,zip',
            'url_demo' => 'nullable|url|max:255',
            'url_repo' => 'nullable|url|max:255',
            'video_file' => 'nullable|file|max:102400|mimes:mp4,webm,ogg,mov',
        ], [
            'judul.required' => 'Judul karya wajib diisi.',
            'tipe_karya.in' => 'Pilih tipe karya Personal atau Team.',
            'nama_tim.max' => 'Nama tim maksimal 100 karakter.',
            'peran_pembuat.max' => 'Peran pembuat maksimal 80 karakter.',
            'team_members.required_if' => 'Karya Team wajib memiliki minimal 1 anggota tim selain pembuat utama.',
            'team_members.max' => 'Maksimal 10 anggota tim tambahan per karya.',
            'team_members.*.user_id.exists' => 'Anggota tim harus merupakan akun siswa RPL yang aktif.',
            'team_members.*.user_id.distinct' => 'Anggota tim tidak boleh dipilih lebih dari sekali.',
            'team_members.*.user_id.not_in' => 'Pembuat utama sudah otomatis tergabung di tim.',
            'team_members.*.peran.max' => 'Peran anggota tim maksimal 80 karakter.',
            'kategori.required' => 'Pilih kategori karya.',
            'kategori_lainnya.required_if' => 'Tuliskan kategori karya Anda.',
            'teknologi.required' => 'Teknologi / tech stack wajib diisi.',
            'teknologi.max' => 'Teknologi / tech stack maksimal 255 karakter.',
            'deskripsi_singkat.required' => 'Deskripsi singkat karya wajib diisi.',
            'deskripsi_singkat.max' => 'Deskripsi singkat maksimal 255 karakter.',
            'deskripsi.required' => 'Deskripsi karya wajib diisi.',
            'deskripsi.min' => 'Deskripsi minimal 15 karakter.',
            'cover_image.required' => 'Cover / thumbnail utama proyek wajib diunggah.',
            'cover_image.image' => 'Cover / thumbnail harus berupa berkas gambar.',
            'cover_image.max' => 'Ukuran gambar cover maksimal 3 MB.',
            'cover_image.mimes' => 'Format gambar cover harus JPG, PNG, atau WebP.',
            'screenshots.max' => 'Maksimal 7 tangkapan layar (screenshot) aplikasi yang diizinkan.',
            'screenshots.*.image' => 'Tangkapan layar harus berupa berkas gambar.',
            'screenshots.*.max' => 'Ukuran setiap screenshot maksimal 3 MB.',
            'bukti_files.max' => 'Maksimal 5 berkas bukti karya yang diizinkan.',
            'bukti_files.*.max' => 'Ukuran setiap berkas bukti maksimal 5 MB.',
            'bukti_files.*.mimes' => 'Format berkas bukti harus berupa gambar (JPG, PNG, WebP) atau dokumen (PDF, ZIP).',
            'url_demo.url' => 'Format URL Demo tidak valid (gunakan http:// atau https://).',
            'url_repo.url' => 'Format URL Repositori tidak valid (gunakan http:// atau https://).',
            'video_file.max' => 'Ukuran video demo maksimal 100 MB.',
            'video_file.mimes' => 'Format video harus MP4, WebM, OGG, atau MOV.',
        ]);

        try {
            $user = Auth::user();
            $kat = ($this->kategori === 'lainnya' && $this->kategori_lainnya)
                ? strtolower(trim($this->kategori_lainnya))
                : $this->kategori;

            // 1. Simpan Cover Gambar Utama
            $gambarPath = $this->existing_cover;
            if ($this->cover_image) {
                if ($this->existing_cover) {
                    $this->filesToDelete[] = $this->existing_cover;
                }
                $gambarPath = app(ImageService::class)->processAndStore(
                    $this->cover_image,
                    'karya-siswa'
                );
            }

            // 2. Simpan Screenshots Aplikasi (Maksimal 7)
            $screenshotsPaths = $this->existing_screenshots;
            if (! empty($this->screenshots)) {
                foreach ($this->screenshots as $shot) {
                    if ($shot) {
                        $processedShot = app(ImageService::class)->processAndStore(
                            $shot,
                            'karya-screenshots'
                        );
                        if ($processedShot) {
                            $screenshotsPaths[] = $processedShot;
                        }
                    }
                }
            }
            $screenshotsPaths = array_values(array_slice($screenshotsPaths, 0, 7));

            // 3. Simpan Berkas Bukti Kepemilikan Karya
            $buktiPaths = $this->existing_bukti;
            if (! empty($this->bukti_files)) {
                foreach ($this->bukti_files as $file) {
                    if ($file) {
                        $storedPath = $file->store('karya-bukti', 'public');
                        if ($storedPath) {
                            $buktiPaths[] = $storedPath;
                        }
                    }
                }
            }
            $buktiPaths = array_values($buktiPaths);

            // 4. Simpan Video Demo (opsional)
            $videoPath = $this->existing_video;
            if ($this->video_file) {
                if ($this->existing_video) {
                    $this->filesToDelete[] = $this->existing_video;
                }
                $videoPath = $this->video_file->store('karya-video', 'public');
            }

            // Parse teknologi to array
            $teknologiArray = [];
            if ($this->teknologi) {
                $teknologiArray = array_values(array_filter(array_map('trim', explode(',', $this->teknologi))));
            }

            // Status: draft tetap draft jika disimpan draft, atau review untuk siswa, published untuk admin/guru
            $status = ($targetStatus === 'draft') ? 'draft' : ($isSiswa ? 'review' : 'published');
            $isTeam = $this->tipe_karya === KaryaSiswa::TIPE_TEAM;

            $dataPayload = [
                'judul' => $this->judul,
                'deskripsi_singkat' => $this->deskripsi_singkat ?: Str::limit(strip_tags($this->deskripsi), 120),
                'deskripsi' => $this->deskripsi,
                'kategori' => $kat,
                'tipe_karya' => $this->tipe_karya,
                'nama_tim' => $isTeam && trim($this->nama_tim) !== '' ? trim($this->nama_tim) : null,
                'peran_pembuat' => $isTeam ? (trim($this->peran_pembuat) !== '' ? trim($this->peran_pembuat) : 'Uploader') : null,
                'teknologi' => $teknologiArray,
                'gambar' => $gambarPath,
                'screenshots' => $screenshotsPaths,
                'bukti' => $buktiPaths,
                'url_demo' => $this->url_demo ?: null,
                'url_repo' => $this->url_repo ?: null,
                'video_path' => $videoPath,
                'status' => $status,
                'catatan_admin' => ($status === 'review') ? null : ($this->editingKaryaId ? $this->editingCatatanAdmin : null),
                'published_at' => ($status === 'published') ? now() : null,
            ];

            $karya = null;
            $actionText = 'dibuat';

            if ($this->editingKaryaId) {
                $existingKarya = KaryaSiswa::findOrFail($this->editingKaryaId);

                // Authorization check
                if ($isSiswa && $existingKarya->user_id !== $user->id) {
                    session()->flash('error', 'Anda tidak memiliki hak akses untuk mengedit karya ini.');

                    return;
                }

                if ($isSiswa && $existingKarya->status === 'review') {
                    session()->flash('error', 'Karya yang sedang dalam peninjauan tidak dapat diedit karena sudah diajukan.');

                    return;
                }

                if ($isSiswa && $existingKarya->status === 'published') {
                    session()->flash('error', 'Karya yang sudah terpublikasi tidak dapat diedit.');

                    return;
                }

                DB::transaction(function () use ($existingKarya, $dataPayload, $isTeam): void {
                    $existingKarya->update($dataPayload);
                    $this->syncTeamMembers($existingKarya, $isTeam);
                });

                $karya = $existingKarya;
                $actionText = 'diperbarui';
            } else {
                $dataPayload['user_id'] = $user->id;
                $dataPayload['nama_siswa'] = $user->name;
                $dataPayload['kelas'] = 'RPL';
                $dataPayload['tahun'] = (int) date('Y');

                $karya = DB::transaction(function () use ($dataPayload, $isTeam): KaryaSiswa {
                    $created = KaryaSiswa::create($dataPayload);
                    $this->syncTeamMembers($created, $isTeam);

                    return $created;
                });
                $actionText = 'dibuat';
            }

            // Clean up any files queued for deletion
            if (! empty($this->filesToDelete)) {
                foreach ($this->filesToDelete as $fileToDelete) {
                    if ($fileToDelete) {
                        app(ImageService::class)->delete($fileToDelete);
                    }
                }
                $this->filesToDelete = [];
            }

            // Catat riwayat log karya siswa
            if ($status === 'review') {
                KaryaLog::record(
                    userId: $user->id,
                    judulKarya: $karya->judul,
                    status: 'review',
                    action: 'submitted',
                    catatan: $this->editingKaryaId
                        ? 'Karya telah diperbarui dan diajukan kembali untuk ditinjau guru/admin.'
                        : 'Karya berhasil diajukan dan sedang menunggu verifikasi guru/admin.',
                    karyaId: $karya->id,
                    adminId: null
                );
            } elseif ($status === 'draft' && ! $this->editingKaryaId) {
                KaryaLog::record(
                    userId: $user->id,
                    judulKarya: $karya->judul,
                    status: 'draft',
                    action: 'draft_created',
                    catatan: 'Karya baru disimpan sebagai draft.',
                    karyaId: $karya->id,
                    adminId: null
                );
            }

            $message = ($status === 'review')
                ? ($this->editingKaryaId
                    ? "Karya \"{$karya->judul}\" berhasil diperbarui dan diajukan untuk verifikasi."
                    : "Karya \"{$karya->judul}\" berhasil diajukan dan sedang menunggu verifikasi guru/admin.")
                : (($status === 'draft')
                    ? "Karya \"{$karya->judul}\" berhasil disimpan sebagai draft."
                    : "Karya \"{$karya->judul}\" berhasil {$actionText} dan terpublikasi.");

            session()->flash('message', $message);
            $this->closeCreateModal();
            $this->dispatch('karya-updated');
        } catch (\Exception $e) {
            session()->flash('error', 'Terjadi kesalahan saat menyimpan karya: '.$e->getMessage());
        }
    }

    protected function syncTeamMembers(KaryaSiswa $karya, bool $isTeam): void
    {
        if (! $isTeam) {
            $karya->members()->detach();

            return;
        }

        $syncData = [];
        foreach (array_values($this->team_members) as $index => $member) {
            $peran = trim((string) ($member['peran'] ?? ''));
            $syncData[(int) $member['user_id']] = [
                'peran' => $peran !== '' ? $peran : null,
                'urutan' => $index + 1,
            ];
        }

        $karya->members()->sync($syncData);
    }

    // --- Detail Modal ---
    public function openDetailModal(int $id): void
    {
        $karya = KaryaSiswa::with(['user', 'members'])->findOrFail($id);

        if (Auth::user()->role === 'siswa' && ! $karya->hasContributor(Auth::id())) {
            session()->flash('error', 'Anda tidak memiliki hak akses untuk melihat detail karya ini.');

            return;
        }

        $this->detailKarya = $karya;
        $this->showDetailModal = true;
    }

    public function closeDetailModal(): void
    {
        $this->showDetailModal = false;
        $this->detailKarya = null;
    }

    // --- Delete Confirmation Modal ---
    public function confirmDelete(int $id): void
    {
        $karya = KaryaSiswa::findOrFail($id);

        if (Auth::user()->role === 'siswa' && $karya->user_id !== Auth::id()) {
            session()->flash('error', 'Anda tidak memiliki hak akses untuk menghapus karya ini.');

            return;
        }

        if (Auth::user()->role === 'siswa' && $karya->status === 'review') {
            session()->flash('error', 'Karya yang sedang dalam peninjauan tidak dapat dihapus karena sudah diajukan.');

            return;
        }

        $this->confirmingDeleteId = $id;
    }

    public function cancelDelete(): void
    {
        $this->confirmingDeleteId = null;
    }

    public function delete(): void
    {
        if (! $this->confirmingDeleteId) {
            return;
        }

        try {
            $karya = KaryaSiswa::findOrFail($this->confirmingDeleteId);

            // Authorization check
            if (Auth::user()->role === 'siswa' && $karya->user_id !== Auth::id()) {
                session()->flash('error', 'Anda tidak memiliki hak akses untuk menghapus karya ini.');
                $this->cancelDelete();

                return;
            }

            if (Auth::user()->role === 'siswa' && $karya->status === 'review') {
                session()->flash('error', 'Karya yang sedang dalam peninjauan tidak dapat dihapus karena sudah diajukan.');
                $this->cancelDelete();

                return;
            }

            $judul = $karya->judul;

            // Delete thumbnail image if present
            if ($karya->gambar) {
                app(ImageService::class)->delete($karya->gambar);
            }

            // Delete screenshots if present
            foreach ((array) ($karya->screenshots ?? []) as $shotPath) {
                if ($shotPath) {
                    app(ImageService::class)->delete($shotPath);
                }
            }

            // Delete bukti files if present
            foreach ((array) ($karya->bukti ?? []) as $buktiPath) {
                if ($buktiPath) {
                    app(ImageService::class)->delete($buktiPath);
                }
            }

            // Delete demo video if present
            if ($karya->video_path) {
                app(ImageService::class)->delete($karya->video_path);
            }

            $karya->members()->detach();
            $karya->delete();

            session()->flash('message', "Karya \"{$judul}\" berhasil dihapus.");
            $this->cancelDelete();

            if ($this->showDetailModal && $this->detailKarya?->id === $karya->id) {
                $this->closeDetailModal();
            }

            $this->dispatch('karya-updated');
        } catch (\Exception $e) {
            session()->flash('error', 'Terjadi kesalahan saat menghapus: '.$e->getMessage());
            $this->cancelDelete();
        }
    }

    public function render()
    {
        $user = Auth::user();

        $baseQuery = KaryaSiswa::query()
            ->when($user->role === 'siswa', fn ($q) => $q->forContributor($user->id));

        $logQuery = KaryaLog::query()
            ->when($user->role === 'siswa', function ($q) use ($user): void {
                $q->where(function ($sub) use ($user): void {
                    $sub->where('user_id', $user->id)
                        ->orWhereHas('karyaSiswa', fn ($k) => $k->forContributor($user->id));
                });
            });

        $stats = [
            'total' => (clone $baseQuery)->count(),
            'published' => (clone $baseQuery)->where('status', 'published')->count(),
            'review' => (clone $baseQuery)->where('status', 'review')->count(),
            'draft' => (clone $baseQuery)->where('status', 'draft')->count(),
            'keterangan' => (clone $logQuery)->count(),
        ];

        $karyaSiswas = (clone $baseQuery)
            ->with(['user', 'members'])
            ->when($this->search, function ($q) {
                $like = '%'.$this->search.'%';
                $q->where(function ($sub) use ($like) {
                    $sub->where('judul', 'like', $like)
                        ->orWhere('nama_siswa', 'like', $like)
                        ->orWhere('nama_tim', 'like', $like)
                        ->orWhereHas('members', fn ($m) => $m->where('name', 'like', $like)->orWhere('username', 'like', $like));
                });
            })
            ->when($this->filterStatus, fn ($q) => $q->where('status', $this->filterStatus))
            ->when($this->filterKategori, fn ($q) => $q->where('kategori', 'like', '%'.$this->filterKategori.'%'))
            ->when(in_array($this->filterTipe, [KaryaSiswa::TIPE_PERSONAL, KaryaSiswa::TIPE_TEAM], true), fn ($q) => $q->where('tipe_karya', $this->filterTipe))
            ->when($this->filterTahun, fn ($q) => $q->where('tahun', $this->filterTahun))
            ->orderBy($this->sortField, $this->sortDirection)
            ->paginate(12);

        $logs = (clone $logQuery)
            ->with(['admin', 'karyaSiswa'])
            ->latest('id')
            ->take(5)
            ->get();

        $years = KaryaSiswa::query()
            ->whereNotNull('tahun')
            ->distinct()
            ->orderByDesc('tahun')
            ->pluck('tahun');

        $availableTeamStudents = collect();
        $memberTerm = trim($this->memberSearch);
        $cleanMemberTerm = ltrim($memberTerm, '@');
        $shouldQueryStudents = $this->showCreateModal
            && $this->tipe_karya === KaryaSiswa::TIPE_TEAM
            && ($cleanMemberTerm !== '' || $this->browseTeamStudents || $this->replacingMemberIndex !== null);

        if ($shouldQueryStudents) {
            $creatorId = $this->resolveCreatorId();
            $selectedIds = collect($this->team_members)->pluck('user_id')->push($creatorId)->unique()->values()->all();
            $isUsernameSearch = str_starts_with($memberTerm, '@');

            $availableTeamStudents = User::query()
                ->where('role', 'siswa')
                ->where('status', 'active')
                ->whereNotIn('id', $selectedIds)
                ->when($cleanMemberTerm !== '', function ($q) use ($cleanMemberTerm, $isUsernameSearch): void {
                    $like = '%'.$cleanMemberTerm.'%';
                    $q->where(function ($sub) use ($like, $isUsernameSearch): void {
                        if ($isUsernameSearch) {
                            $sub->where('username', 'like', $like);
                        } else {
                            $sub->where('name', 'like', $like)
                                ->orWhere('username', 'like', $like);
                        }
                    });
                })
                ->orderBy('name')
                ->take($cleanMemberTerm !== '' ? 12 : 10)
                ->get(['id', 'name', 'username', 'kelas', 'photo']);
        }

        return view('livewire.karya-siswa-manager', [
            'karyaSiswas' => $karyaSiswas,
            'stats' => $stats,
            'logs' => $logs,
            'years' => $years,
            'availableTeamStudents' => $availableTeamStudents,
            'teamCreator' => $this->editingKaryaId ? KaryaSiswa::with('user')->find($this->editingKaryaId)?->user : $user,
            'karyaTemplates' => self::karyaTemplates(),
        ]);
    }
}
