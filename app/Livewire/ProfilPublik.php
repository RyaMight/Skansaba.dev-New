<?php

namespace App\Livewire;

use App\Models\KaryaSiswa;
use App\Models\Prestasi;
use App\Models\SertifikatSiswa;
use App\Models\User;
use App\Services\MarkdownService;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.guest')]
class ProfilPublik extends Component
{
    public User $profileUser;

    public $karya;

    public $prestasi;

    public $sertifikat;

    public int $karyaTotal = 0;

    public int $prestasiTotal = 0;

    public int $sertifikatTotal = 0;

    public function mount(string $slug)
    {
        $user = User::resolveProfile($slug);

        // Tidak ditemukan / bukan akun siswa -> 404 (siswa nonaktif tetap tampil publik secara read-only)
        if (! $user || ! $user->isSiswa()) {
            abort(404);
        }

        $this->profileUser = $user;

        $this->karya = KaryaSiswa::forContributor($user->id)
            ->with(['user', 'members'])
            ->withCount('members')
            ->published()
            ->latest('published_at')
            ->take(6)
            ->get();

        $this->prestasi = Prestasi::where('user_id', $user->id)
            ->published()
            ->latest('tanggal_prestasi')
            ->take(6)
            ->get();

        $this->sertifikat = SertifikatSiswa::where('user_id', $user->id)
            ->published()
            ->latest('tanggal_terbit')
            ->latest('id')
            ->get();

        // Hitungan penuh untuk statistik kartu profil (daftar di atas dibatasi 6).
        $this->karyaTotal = KaryaSiswa::forContributor($user->id)->published()->count();
        $this->prestasiTotal = Prestasi::where('user_id', $user->id)->published()->count();
        $this->sertifikatTotal = $this->sertifikat->count();
    }

    public function render()
    {
        $saluran = $this->profileUser->saluran_kontak ?? [];

        $pageTitle = ($this->profileUser->name ?? 'Profil').' - Profil Siswa SMKN 1 Bantul';
        $metaDescription = $this->profileUser->bio
            ? Str::limit(strip_tags($this->profileUser->bio), 155)
            : 'Profil dan portofolio karya '.$this->profileUser->name.' ('.($this->profileUser->jurusan_code ?: 'RPL').') di Skansaba.dev.';
        $ogImage = $this->profileUser->photo_url ? url($this->profileUser->photo_url) : null;

        return view('livewire.profil-publik', [
            'title' => $pageTitle,
            'readmeHtml' => app(MarkdownService::class)->parseReadme($this->profileUser->profil_readme),
            'saluran' => $saluran,
            'showEmail' => ! empty($saluran['email']['active']) && ! empty($this->profileUser->email),
        ])->layout('components.layouts.guest', [
            'title' => $pageTitle,
            'metaDescription' => $metaDescription,
            'ogImage' => $ogImage,
            'ogType' => 'profile',
        ]);
    }
}
