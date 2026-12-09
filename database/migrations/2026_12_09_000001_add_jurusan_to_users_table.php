<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->string('jurusan', 20)->nullable()->after('kelas');
            $table->index('jurusan');
        });

        // Backfill kolom jurusan dari kolom kelas untuk akun siswa yang sudah ada
        $codes = ['RPL', 'TKJ', 'DKV', 'AK', 'LPS', 'MP', 'BR', 'BD'];

        DB::table('users')
            ->where('role', 'siswa')
            ->select(['id', 'kelas'])
            ->orderBy('id')
            ->chunkById(200, function ($rows) use ($codes): void {
                foreach ($rows as $row) {
                    $kelas = strtoupper(trim((string) ($row->kelas ?? '')));
                    $matched = null;

                    foreach ($codes as $code) {
                        if ($kelas !== '' && preg_match('/\b'.preg_quote($code, '/').'\b/', $kelas)) {
                            $matched = $code;
                            break;
                        }
                    }

                    DB::table('users')
                        ->where('id', $row->id)
                        ->update(['jurusan' => $matched ?? 'RPL']);
                }
            });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->dropIndex(['jurusan']);
            $table->dropColumn('jurusan');
        });
    }
};
