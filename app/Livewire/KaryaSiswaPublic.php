<?php

namespace App\Livewire;

use App\Models\KaryaSiswa;
use App\Models\User;
use Livewire\Component;
use Livewire\WithPagination;

class KaryaSiswaPublic extends Component
{
    use WithPagination;

    public string $search = '';

    public string $filterKategori = '';

    public string $filterTipe = '';

    public string $filterProfil = '';

    public string $activeTab = 'karya';

    public string $sort = 'terpopuler';

    protected $queryString = [
        'search' => ['except' => ''],
        'filterKategori' => ['except' => ''],
        'filterTipe' => ['except' => ''],
        'filterProfil' => ['except' => ''],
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
        $this->resetPage();
    }

    public function render()
    {
        $searchTerm = trim($this->search);

        // 1. Karya Siswa Asli (Published di Database — karya terbaru yang di-publish muncul paling atas)
        $karyas = KaryaSiswa::query()
            ->with([
                'user' => fn ($q) => $q->select('id', 'name', 'username', 'nisn', 'kelas', 'photo', 'photo_frame', 'keahlian', 'verified_tags', 'role', 'is_moderator', 'status'),
                'members' => fn ($q) => $q->select('users.id', 'users.name', 'users.username', 'users.kelas', 'users.photo', 'users.photo_frame', 'users.role', 'users.is_moderator'),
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

        // Kategori karya siswa yang tersedia di database untuk filter
        $categories = KaryaSiswa::where('status', 'published')
            ->whereNotNull('kategori')
            ->where('kategori', '!=', '')
            ->distinct()
            ->pluck('kategori')
            ->sort()
            ->values();

        // 2. Data Asli 35 Akun Siswa RPL (untuk Tab "Profil Siswa" & relasi nama_siswa)
        $allActiveSiswas = User::query()
            ->where('role', 'siswa')
            ->where('status', 'active')
            ->withCount([
                'karyaSiswas as published_owner_count' => fn ($q) => $q->where('status', 'published'),
                'teamKaryaSiswas as published_team_count' => fn ($q) => $q->where('status', 'published'),
            ])
            ->get(['id', 'name', 'username', 'nisn', 'kelas', 'photo', 'keahlian', 'verified_tags', 'role', 'is_moderator', 'status'])
            ->each(function (User $u): void {
                $u->published_karya_count = (int) $u->published_owner_count + (int) $u->published_team_count;
            });

        $totalSiswasCount = $allActiveSiswas->count();
        $siswaWithKaryaCount = $allActiveSiswas->where('published_karya_count', '>', 0)->count();

        $availableSkills = $allActiveSiswas
            ->flatMap(fn (User $u) => $u->verified_tags_list)
            ->unique()
            ->sort()
            ->values();

        $siswas = User::query()
            ->where('role', 'siswa')
            ->where('status', 'active')
            ->withCount([
                'karyaSiswas as published_owner_count' => fn ($q) => $q->where('status', 'published'),
                'teamKaryaSiswas as published_team_count' => fn ($q) => $q->where('status', 'published'),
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
                        ->orWhere('nisn', 'like', $like)
                        ->orWhere('keahlian', 'like', $like)
                        ->orWhere('verified_tags', 'like', $like)
                        ->orWhere('bio', 'like', $like)
                        ->orWhere('kelas', 'like', $like)
                        ->orWhereHas('karyaSiswas', fn ($k) => $k->where('status', 'published')->where('judul', 'like', $like))
                        ->orWhereHas('teamKaryaSiswas', fn ($k) => $k->where('status', 'published')->where('judul', 'like', $like));
                });
            })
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
            ->get()
            ->each(function (User $u): void {
                $u->published_karya_count = (int) $u->published_owner_count + (int) $u->published_team_count;
                $u->setRelation(
                    'karyaSiswas',
                    $u->karyaSiswas->concat($u->teamKaryaSiswas)->unique('id')->sortByDesc('published_at')->values()
                );
            })
            ->sortBy([
                ['published_karya_count', 'desc'],
                ['name', 'asc'],
            ])
            ->values();

        return view('livewire.karya-siswa-public', [
            'title' => ($this->activeTab === 'profil' ? 'Profil Siswa' : 'Karya Siswa').' - SMKN 1 Bantul',
            'karyas' => $karyas,
            'totalKaryaCount' => $karyas->count(),
            'publishedTipeCounts' => $publishedTipeCounts,
            'categories' => $categories,
            'siswas' => $siswas,
            'totalSiswasCount' => $totalSiswasCount,
            'siswaWithKaryaCount' => $siswaWithKaryaCount,
            'availableSkills' => $availableSkills,
        ])->layout('components.layouts.guest');
    }
}
