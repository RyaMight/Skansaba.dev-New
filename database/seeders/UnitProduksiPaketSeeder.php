<?php

namespace Database\Seeders;

use App\Models\UnitProduksiPaket;
use Illuminate\Database\Seeder;

class UnitProduksiPaketSeeder extends Seeder
{
    /**
     * Seed paket harga Unit Produksi sesuai konten halaman publik.
     */
    public function run(): void
    {
        UnitProduksiPaket::truncate();

        foreach (UnitProduksiPaket::defaults() as $index => $paket) {
            UnitProduksiPaket::create([
                ...$paket,
                'order' => $index + 1,
                'is_active' => true,
            ]);
        }

        $this->command?->info('✓ Paket Unit Produksi seeded successfully ('.count(UnitProduksiPaket::defaults()).' records)');
    }
}
