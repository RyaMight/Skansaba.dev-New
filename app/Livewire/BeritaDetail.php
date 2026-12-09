<?php

namespace App\Livewire;

use App\Models\Berita;
use Illuminate\Support\Str;
use Livewire\Component;

class BeritaDetail extends Component
{
    public $berita;

    public function mount($slug)
    {
        $this->berita = Berita::where('status', 'published')
            ->where('slug', $slug)
            ->firstOrFail();

        // Increment views
        $this->berita->increment('views');
    }

    public function render()
    {
        $relatedBeritas = Berita::where('status', 'published')
            ->where('id', '!=', $this->berita->id)
            ->latest('published_at')
            ->take(3)
            ->get();

        $title = $this->berita->title.' - Berita Skansaba.dev';
        $description = Str::limit(
            strip_tags((string) ($this->berita->excerpt ?: $this->berita->content_md)),
            155
        );
        $ogImage = $this->berita->thumbnail_url ? url($this->berita->thumbnail_url) : null;

        return view('livewire.berita-detail', [
            'relatedBeritas' => $relatedBeritas,
        ])->layout('components.layouts.guest', [
            'title' => $title,
            'metaDescription' => $description,
            'ogImage' => $ogImage,
            'ogType' => 'article',
        ]);
    }
}
