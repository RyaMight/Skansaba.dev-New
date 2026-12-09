<?php

namespace App\Livewire;

use App\Models\UnitProduksiPaket;
use Livewire\Component;

class UnitProduksi extends Component
{
    public function render()
    {
        $pakets = UnitProduksiPaket::active()->ordered()->get();

        if ($pakets->isEmpty()) {
            $pakets = collect(UnitProduksiPaket::defaults())
                ->values()
                ->map(fn (array $paket, int $index) => (object) [
                    ...$paket,
                    'id' => null,
                    'order' => $index + 1,
                    'is_active' => true,
                ]);
        }

        return view('livewire.unit-produksi', [
            'pakets' => $pakets,
        ])->layout('components.layouts.guest');
    }
}
