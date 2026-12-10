<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Fitur aset SVG README diaktifkan kembali secara terbatas
     * (hanya untuk akun NIS tertentu), dengan sanitasi berlapis.
     */
    public function up(): void
    {
        if (Schema::hasTable('profil_asets')) {
            return;
        }

        Schema::create('profil_asets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('nama_file');
            $table->string('path')->unique();
            $table->integer('size')->default(0); // in bytes
            $table->timestamps();

            $table->index('user_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('profil_asets');
    }
};
