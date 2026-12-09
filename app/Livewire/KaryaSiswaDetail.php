<?php

namespace App\Livewire;

use App\Models\KaryaSiswa;
use Illuminate\Support\Str;
use Livewire\Component;

class KaryaSiswaDetail extends Component
{
    public $karya;

    public $relatedKaryas;

    public function mount($id)
    {
        $query = KaryaSiswa::with(['user', 'members']);
        $user = auth()->user();

        $query->where(function ($q) use ($user): void {
            $q->where('status', 'published');

            if ($user) {
                // Pembuat utama dan anggota tim selalu dapat mempratinjau karya miliknya
                $q->orWhere('user_id', $user->id)
                    ->orWhereHas('members', fn ($m) => $m->where('users.id', $user->id));

                // Verifikator (admin, guru, dan moderator siswa) dapat melihat preview karya yang sedang diajukan
                if ($user->canVerifyKarya()) {
                    $q->orWhere('status', 'review');
                }
            }
        });

        $this->karya = $query->findOrFail($id);

        // Get related karya by kategori or tahun
        $this->relatedKaryas = KaryaSiswa::withCount('members')
            ->where('status', 'published')
            ->where('id', '!=', $this->karya->id)
            ->where(function ($query) {
                $query->where('kategori', $this->karya->kategori)
                    ->orWhere('tahun', $this->karya->tahun);
            })
            ->latest()
            ->limit(3)
            ->get();
    }

    public function render()
    {
        $title = $this->karya->judul.' - Karya Siswa Skansaba.dev';
        $description = Str::limit(
            strip_tags((string) ($this->karya->deskripsi_singkat ?: $this->karya->deskripsi)),
            155
        );
        $ogImage = $this->karya->image_url ? url($this->karya->image_url) : null;

        return view('livewire.karya-siswa-detail')
            ->layout('components.layouts.guest', [
                'title' => $title,
                'metaDescription' => $description,
                'ogImage' => $ogImage,
                'ogType' => 'article',
            ]);
    }
}
