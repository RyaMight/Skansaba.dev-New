<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (Schema::hasTable('users') && Schema::hasColumn('users', 'kelas')) {
            DB::table('users')
                ->where(function ($query): void {
                    $query->where('role', 'siswa')
                        ->orWhereNotNull('kelas');
                })
                ->update(['kelas' => 'RPL']);
        }

        if (Schema::hasTable('karya_siswas') && Schema::hasColumn('karya_siswas', 'kelas')) {
            DB::table('karya_siswas')->update(['kelas' => 'RPL']);
        }

        if (Schema::hasTable('prestasis') && Schema::hasColumn('prestasis', 'kelas')) {
            DB::table('prestasis')->update(['kelas' => 'RPL']);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Data normalization to RPL is non-reversible.
    }
};
