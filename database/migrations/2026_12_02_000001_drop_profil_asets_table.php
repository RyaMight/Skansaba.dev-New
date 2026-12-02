<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Fitur unggah aset SVG dihapus karena berisiko menjadi celah eksploitasi.
     */
    public function up(): void
    {
        Schema::dropIfExists('profil_asets');
    }

    public function down(): void
    {
        Schema::create('profil_asets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('nama_file');
            $table->string('path')->unique();
            $table->integer('size')->default(0);
            $table->timestamps();

            $table->index('user_id');
        });
    }
};
