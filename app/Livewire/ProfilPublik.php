<?php

namespace App\Livewire;

use App\Models\KaryaSiswa;
use App\Models\Prestasi;
use App\Models\User;
use App\Services\MarkdownService;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.guest')]
class ProfilPublik extends Component
{
    public User $profileUser;

    public $karya;

    public $prestasi;

    public int $karyaTotal = 0;

    public int $prestasiTotal = 0;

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

        // Hitungan penuh untuk statistik kartu profil (daftar di atas dibatasi 6).
        $this->karyaTotal = KaryaSiswa::forContributor($user->id)->published()->count();
        $this->prestasiTotal = Prestasi::where('user_id', $user->id)->published()->count();
    }

    public function render()
    {
        $saluran = $this->profileUser->saluran_kontak ?? [];

        return view('livewire.profil-publik', [
            'title' => ($this->profileUser->name ?? 'Profil').' - Profil Siswa SMKN 1 Bantul',
            'readmeHtml' => app(MarkdownService::class)->parseReadme($this->profileUser->profil_readme),
            'saluran' => $saluran,
            'showEmail' => ! empty($saluran['email']['active']) && ! empty($this->profileUser->email),
        ]);
    }
}
