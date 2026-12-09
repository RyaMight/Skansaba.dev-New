<?php

namespace Database\Seeders;

use App\Models\Alumni;
use App\Models\Berita;
use App\Models\DokumenKurikulum;
use App\Models\GlobalSetting;
use App\Models\LandingPageSlider;
use App\Models\Mitra;
use App\Models\Prestasi;
use App\Models\ProspekKarir;
use App\Models\StrukturOrganisasiRpl;
use App\Models\UnitProduksiPaket;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed data inti produksi Skansaba.dev (tanpa data dummy/uji coba).
     */
    public function run(): void
    {
        $this->command?->info('Starting database seeding (production essential data)...');
        $this->command?->newLine();

        Schema::disableForeignKeyConstraints();

        // 1. Bersihkan data uji coba / log lama agar database benar-benar bersih
        $tablesToClear = [
            'karya_siswa_members',
            'karya_likes',
            'karya_logs',
            'karya_siswas',
            'galeri_images',
            'galeris',
            'fasilitas',
            'contact_messages',
            'moderation_logs',
            'content_status_logs',
            'login_audits',
        ];

        foreach ($tablesToClear as $table) {
            if (Schema::hasTable($table)) {
                DB::table($table)->truncate();
            }
        }

        // 2. Buat akun utama (Admin, Guru) & 211 akun Siswa RPL (default nonaktif)
        $this->command?->info('Creating users...');

        User::withTrashed()->forceDelete();

        $adminEmail = config('auth.seed.admin_email', 'admin@rpl.sch.id');
        $adminPassword = config('auth.seed.admin_password') ?: Str::password(16);
        $guruEmail = config('auth.seed.guru_email', 'guru@rpl.sch.id');
        $guruPassword = config('auth.seed.guru_password') ?: Str::password(16);

        User::create([
            'name' => 'Administrator',
            'email' => $adminEmail,
            'password' => Hash::make($adminPassword),
            'role' => 'admin',
            'status' => 'active',
            'email_verified_at' => now(),
        ]);

        User::create([
            'name' => 'Guru RPL',
            'email' => $guruEmail,
            'password' => Hash::make($guruPassword),
            'role' => 'guru',
            'status' => 'active',
            'email_verified_at' => now(),
        ]);

        $this->call(SiswaRplSeeder::class);

        $totalSiswa = User::where('role', 'siswa')->count();
        $totalUsers = User::count();

        $this->command?->info("✓ Users created (1 Admin, 1 Guru, {$totalSiswa} Siswa RPL — default nonaktif)");
        $this->command?->info('  ├─ Admin: '.$adminEmail.' (password dari .env SEED_ADMIN_PASSWORD)');
        $this->command?->info('  ├─ Guru:  '.$guruEmail.' (password dari .env SEED_GURU_PASSWORD)');
        $this->command?->info("  └─ Siswa: {$totalSiswa} akun RPL (password dari .env SEED_SISWA_PASSWORD)");
        $this->command?->newLine();

        // 3. Seed data konten penting yang sudah fiks
        $this->command?->info('Seeding essential content tables...');

        $this->call([
            GlobalSettingSeeder::class,
            LandingPageSliderSeeder::class,
            StrukturOrganisasiGuruSeeder::class,
            ProspekKarirSeeder::class,
            PrestasiSiswaSeeder::class,
            BeritaSeeder::class,
            AlumniSeeder::class,
            MitraSeeder::class,
            DokumenKurikulumSeeder::class,
            UnitProduksiPaketSeeder::class,
        ]);

        Schema::enableForeignKeyConstraints();

        $this->command?->newLine();
        $this->command?->info('Database seeding completed successfully!');
        $this->command?->info('Summary:');
        $this->command?->info("  ├─ Users: {$totalUsers} records (1 Admin, 1 Guru, {$totalSiswa} Siswa RPL)");
        $this->command?->info('  ├─ Global Settings: '.GlobalSetting::count().' record');
        $this->command?->info('  ├─ Landing Page Sliders: '.LandingPageSlider::count().' records');
        $this->command?->info('  ├─ Struktur Organisasi RPL: '.StrukturOrganisasiRpl::count().' records');
        $this->command?->info('  ├─ Prospek Karir: '.ProspekKarir::count().' records');
        $this->command?->info('  ├─ Prestasi Siswa: '.Prestasi::count().' records');
        $this->command?->info('  ├─ Berita: '.Berita::count().' records');
        $this->command?->info('  ├─ Alumni: '.Alumni::count().' records');
        $this->command?->info('  ├─ Dokumen Kurikulum: '.DokumenKurikulum::count().' record');
        $this->command?->info('  ├─ Mitra: '.Mitra::count().' records');
        $this->command?->info('  ├─ Paket Unit Produksi: '.UnitProduksiPaket::count().' records');
        $this->command?->info('  └─ Karya Siswa / Galeri / Fasilitas: 0 records (bersih dari data dummy)');
        $this->command?->newLine();
    }
}
