<?php

namespace Database\Seeders;

use App\Models\Prestasi;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PrestasiSiswaSeeder extends Seeder
{
    /**
     * Data prestasi nyata siswa RPL SMKN 1 Bantul (sinkron dengan berita resmi skansaba.dev).
     */
    public function run(): void
    {
        Prestasi::query()->forceDelete();

        $admin = User::where('role', 'admin')->first();

        if (! $admin) {
            $admin = User::firstOrCreate(
                ['email' => config('auth.seed.admin_email', 'admin@rpl.sch.id')],
                [
                    'name' => 'Administrator',
                    'password' => Hash::make(config('auth.seed.admin_password') ?: Str::password(16)),
                    'role' => 'admin',
                    'status' => 'active',
                ]
            );
        }

        $prestasi = [
            [
                'judul' => 'Juara 3 Business Plan JHIC 2026',
                'deskripsi' => 'Tim Patang Puluh Patang (Arrassyd Nanda Fairuz, Faiz Baraka Putra, dan Reifan Putra Pratama — XII RPL 2) meraih Juara 3 kategori Business Plan pada Grand Final Jagoan Hosting Innovation Competition (JHIC) 2026 di UNY melalui inovasi FINSPIRE.',
                'jenis' => 'kompetisi',
                'tingkat' => 'nasional',
                'penyelenggara' => 'Jagoan Hosting Innovation Competition (JHIC)',
                'nama_siswa' => 'Tim Patang Puluh Patang',
                'kelas' => 'XII RPL 2',
                'tanggal_prestasi' => '2026-10-19',
                'tahun' => 2026,
                'gambar' => 'landing-sliders/6ad576bb9285b_1792374459.webp',
            ],
            [
                'judul' => '5 Tim Lolos Short Bootcamp JHIC 2.0',
                'deskripsi' => 'Dari 9 tim yang diikutkan, 5 tim SMKN 1 Bantul berhasil lolos ke tahap Short Bootcamp JHIC 2.0 (4 tim kategori Website Development dan 1 tim kategori Business Plan).',
                'jenis' => 'kompetisi',
                'tingkat' => 'nasional',
                'penyelenggara' => 'Jagoan Hosting Innovation Competition (JHIC)',
                'nama_siswa' => '5 Tim RPL SMKN 1 Bantul',
                'kelas' => 'RPL',
                'tanggal_prestasi' => '2026-10-01',
                'tahun' => 2026,
                'gambar' => 'news/6abdb3326142d_1790817074.webp',
            ],
            [
                'judul' => 'Serah Terima Website ke SMKN 1 Dlingo',
                'deskripsi' => 'Unit Produksi SKANSABA.DEV melaksanakan serah terima website kepada SMKN 1 Dlingo sebagai wujud nyata pembelajaran berbasis proyek (Project-Based Learning) dengan klien eksternal.',
                'jenis' => 'non-akademik',
                'tingkat' => 'kota',
                'penyelenggara' => 'SMKN 1 Dlingo',
                'nama_siswa' => 'Tim Unit Produksi SKANSABA.DEV',
                'kelas' => 'RPL',
                'tanggal_prestasi' => '2026-08-20',
                'tahun' => 2026,
                'gambar' => 'landing-sliders/6a8564cd56da5_1787126989.webp',
            ],
        ];

        foreach ($prestasi as $data) {
            if ($data['gambar'] && ! Storage::disk('public')->exists($data['gambar'])) {
                $this->command?->warn("Gambar tidak ditemukan: {$data['gambar']}");
                $data['gambar'] = null;
            }

            Prestasi::create([
                'user_id' => $admin->id,
                'judul' => $data['judul'],
                'deskripsi' => $data['deskripsi'],
                'jenis' => $data['jenis'],
                'tingkat' => $data['tingkat'],
                'penyelenggara' => $data['penyelenggara'],
                'nama_siswa' => $data['nama_siswa'],
                'kelas' => $data['kelas'],
                'tanggal_prestasi' => $data['tanggal_prestasi'],
                'tahun' => $data['tahun'],
                'gambar' => $data['gambar'],
                'status' => 'published',
                'published_at' => $data['tanggal_prestasi'],
            ]);
        }

        $this->command?->info('✓ Prestasi Siswa seeded successfully ('.count($prestasi).' records)');
    }
}
