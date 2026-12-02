<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('karya_siswas', function (Blueprint $table): void {
            $table->string('tipe_karya', 20)->default('personal')->after('kategori')->index();
            $table->string('nama_tim', 100)->nullable()->after('tipe_karya');
            $table->string('peran_pembuat', 80)->nullable()->after('nama_tim');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('karya_siswas', function (Blueprint $table): void {
            $table->dropColumn(['tipe_karya', 'nama_tim', 'peran_pembuat']);
        });
    }
};
