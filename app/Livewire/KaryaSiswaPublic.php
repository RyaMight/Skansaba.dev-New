<?php

namespace App\Livewire;

use App\Models\KaryaSiswa;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;

class KaryaSiswaPublic extends Component
{
    use WithPagination;

    public string $search = '';

    public string $filterKategori = '';

    public string $filterTipe = '';

    public string $filterProfil = '';

    public string $filterJurusan = '';

    public string $activeTab = 'karya';

    public string $sort = 'terpopuler';

    protected $queryString = [
        'search' => ['except' => ''],
        'filterKategori' => ['except' => ''],
        'filterTipe' => ['except' => ''],
        'filterProfil' => ['except' => ''],
        'filterJurusan' => ['except' => ''],
        'activeTab' => ['except' => 'karya', 'as' => 'tab'],
        'sort' => ['except' => 'terpopuler'],
    ];

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingFilterKategori(): void
    {
        $this->resetPage();
    }

    public function updatingFilterTipe(): void
    {
        $this->resetPage();
    }

    public function updatingFilterProfil(): void
    {
        $this->resetPage();
    }

    public function updatingFilterJurusan(): void
    {
        $this->resetPage();
    }

    public function updatingSort(): void
    {
        $this->resetPage();
    }

    public function mount(): void
    {
        if (! in_array($this->activeTab, ['karya', 'profil'], true)) {
            $this->activeTab = 'karya';
        }
    }

    public function resetFilters(): void
    {
        $this->search = '';
        $this->filterKategori = '';
        $this->filterTipe = '';
        $this->filterProfil = '';
        $this->filterJurusan = '';
        $this->resetPage();
    }

    public function render()
    {
        $searchTerm = trim($this->search);

        // 1. Karya Siswa Published (hanya dimuat penuh jika tab karya aktif)
        $karyas = collect();
        $publishedTipeCounts = ['all' => 0, 'personal' => 0, 'team' => 0];
        $categories = collect();

        if ($this->activeTab !== 'profil') {
            $karyas = KaryaSiswa::query()
                ->with([
                    'user' => fn ($q) => $q->select('id', 'name', 'username', 'jurusan', 'photo', 'photo_frame', 'keahlian', 'verified_tags', 'role', 'is_moderator', 'status'),
                    'members' => fn ($q) => $q->select('users.id', 'users.name', 'users.username', 'users.jurusan', 'users.photo', 'users.photo_frame', 'users.role', 'users.is_moderator'),
                ])
                ->withCount(['likes', 'members'])
                ->where('status', 'published')
                ->when($searchTerm !== '', function ($query) use ($searchTerm) {
                    $like = '%'.$searchTerm.'%';
                    $query->where(function ($q) use ($like) {
                        $q->where('judul', 'like', $like)
                            ->orWhere('nama_siswa', 'like', $like)
                            ->orWhere('nama_tim', 'like', $like)
                            ->orWhere('deskripsi', 'like', $like)
                            ->orWhere('deskripsi_singkat', 'like', $like)
                            ->orWhere('kategori', 'like', $like)
                            ->orWhere('teknologi', 'like', $like)
                            ->orWhereHas('user', fn ($u) => $u->where('name', 'like', $like)->orWhere('username', 'like', $like))
                            ->orWhereHas('members', fn ($m) => $m->where('users.name', 'like', $like)->orWhere('users.username', 'like', $like));
                    });
                })
                ->when(in_array($this->filterTipe, [KaryaSiswa::TIPE_PERSONAL, KaryaSiswa::TIPE_TEAM], true), fn ($q) => $q->where('tipe_karya', $this->filterTipe))
                ->when($this->filterKategori !== '', fn ($q) => $q->where('kategori', $this->filterKategori))
                ->when(
                    $this->sort === 'terbaru',
                    fn ($q) => $q->orderByDesc('published_at')->orderByDesc('id'),
                    fn ($q) => $q->orderByDesc('likes_count')->orderByDesc('published_at')->orderByDesc('id')
                )
                ->get();

            $publishedTipeCounts = [
                'all' => KaryaSiswa::where('status', 'published')->count(),
                'personal' => KaryaSiswa::where('status', 'published')->where('tipe_karya', KaryaSiswa::TIPE_PERSONAL)->count(),
                'team' => KaryaSiswa::where('status', 'published')->where('tipe_karya', KaryaSiswa::TIPE_TEAM)->count(),
            ];

            $categories = KaryaSiswa::where('status', 'published')
                ->whereNotNull('kategori')
                ->where('kategori', '!=', '')
                ->distinct()
                ->pluck('kategori')
                ->sort()
                ->values();
        }

        // 2. Profil Siswa — pagination server-side agar tetap ringan hingga 1.500+ siswa
        $totalSiswasCount = 0;
        $siswaWithKaryaCount = 0;
        $availableSkills = collect();
        $availableJurusans = collect();
        $siswas = null;

        if ($this->activeTab === 'profil') {
            $totalSiswasCount = User::where('role', 'siswa')->count();

            $siswaWithKaryaCount = User::where('role', 'siswa')
                ->where(function ($q): void {
                    $q->whereHas('karyaSiswas', fn ($k) => $k->where('status', 'published'))
                        ->orWhereHas('teamKaryaSiswas', fn ($k) => $k->where('status', 'published'));
                })
                ->count();

            $availableSkills = User::where('role', 'siswa')
                ->whereNotNull('verified_tags')
                ->where('verified_tags', '!=', '')
                ->pluck('verified_tags')
                ->flatMap(fn (?string $raw) => User::parseCommaList($raw))
                ->unique()
                ->sort()
                ->values();

            $availableJurusans = User::where('role', 'siswa')
                ->whereNotNull('jurusan')
                ->where('jurusan', '!=', '')
                ->distinct()
                ->orderBy('jurusan')
                ->pluck('jurusan');

            $publishedCountSql = '(SELECT COUNT(*) FROM karya_siswas WHERE karya_siswas.user_id = users.id AND karya_siswas.status = \'published\' AND karya_siswas.deleted_at IS NULL)'
                .' + (SELECT COUNT(*) FROM karya_siswa_members INNER JOIN karya_siswas ON karya_siswas.id = karya_siswa_members.karya_siswa_id WHERE karya_siswa_members.user_id = users.id AND karya_siswas.status = \'published\' AND karya_siswas.deleted_at IS NULL)';

            $siswas = User::query()
                ->where('role', 'siswa')
                ->select([
                    'users.id',
                    'users.name',
                    'users.username',
                    'users.jurusan',
                    'users.photo',
                    'users.photo_frame',
                    'users.keahlian',
                    'users.verified_tags',
                    'users.role',
                    'users.is_moderator',
                    'users.status',
                    DB::raw("({$publishedCountSql}) as published_karya_count"),
                ])
                ->with([
                    'karyaSiswas' => fn ($q) => $q->where('status', 'published')
                        ->select('id', 'user_id', 'judul', 'kategori', 'teknologi', 'published_at')
                        ->latest('published_at'),
                    'teamKaryaSiswas' => fn ($q) => $q->where('status', 'published')
                        ->select('karya_siswas.id', 'karya_siswas.user_id', 'karya_siswas.judul', 'karya_siswas.kategori', 'karya_siswas.teknologi', 'karya_siswas.published_at')
                        ->latest('published_at'),
                ])
                ->when($searchTerm !== '', function ($query) use ($searchTerm) {
                    $like = '%'.$searchTerm.'%';
                    $query->where(function ($q) use ($like) {
                        $q->where('name', 'like', $like)
                            ->orWhere('username', 'like', $like)
                            ->orWhere('keahlian', 'like', $like)
                            ->orWhere('verified_tags', 'like', $like)
                            ->orWhere('bio', 'like', $like)
                            ->orWhere('jurusan', 'like', $like)
                            ->orWhereHas('karyaSiswas', fn ($k) => $k->where('status', 'published')->where('judul', 'like', $like))
                            ->orWhereHas('teamKaryaSiswas', fn ($k) => $k->where('status', 'published')->where('judul', 'like', $like));
                    });
                })
                ->when($this->filterJurusan !== '', fn ($query) => $query->where('jurusan', $this->filterJurusan))
                ->when($this->filterProfil !== '', function ($query) {
                    if ($this->filterProfil === 'with_karya') {
                        $query->where(function ($q): void {
                            $q->whereHas('karyaSiswas', fn ($k) => $k->where('status', 'published'))
                                ->orWhereHas('teamKaryaSiswas', fn ($k) => $k->where('status', 'published'));
                        });
                    } else {
                        $query->where(function ($q) {
                            $q->where('verified_tags', 'like', '%'.$this->filterProfil.'%')
                                ->orWhere('keahlian', 'like', '%'.$this->filterProfil.'%');
                        });
                    }
                })
                ->orderByDesc('published_karya_count')
                ->orderBy('name')
                ->paginate(12);

            $siswas->getCollection()->transform(function (User $u): User {
                $u->published_karya_count = (int) $u->published_karya_count;
                $u->setRelation(
                    'karyaSiswas',
                    $u->karyaSiswas->concat($u->teamKaryaSiswas)->unique('id')->sortByDesc('published_at')->values()
                );

                return $u;
            });
        }

        return view('livewire.karya-siswa-public', [
            'title' => ($this->activeTab === 'profil' ? 'Profil Siswa' : 'Karya Siswa').' - SMKN 1 Bantul',
            'metaDescription' => $this->activeTab === 'profil'
                ? 'Jelajahi profil dan portofolio siswa SMKN 1 Bantul di Skansaba.dev.'
                : 'Kumpulan karya, aplikasi, dan proyek teknologi siswa SMKN 1 Bantul di Skansaba.dev.',
            'karyas' => $karyas,
            'totalKaryaCount' => $karyas->count(),
            'publishedTipeCounts' => $publishedTipeCounts,
            'categories' => $categories,
            'siswas' => $siswas,
            'totalSiswasCount' => $totalSiswasCount,
            'siswaWithKaryaCount' => $siswaWithKaryaCount,
            'availableSkills' => $availableSkills,
            'availableJurusans' => $availableJurusans,
        ])->layout('components.layouts.guest');
    }
}
