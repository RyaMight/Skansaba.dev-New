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
        Schema::create('sertifikat_siswas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('judul', 160);
            $table->string('penerbit', 120);
            $table->date('tanggal_terbit');
            $table->date('tanggal_kedaluwarsa')->nullable();
            $table->string('nomor_kredensial', 100)->nullable();
            $table->string('url_kredensial', 500)->nullable();
            $table->text('deskripsi')->nullable();
            $table->string('file_path');
            $table->string('file_type', 10)->default('image');
            $table->string('status', 20)->default('review');
            $table->text('catatan_admin')->nullable();
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('published_at')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'status']);
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sertifikat_siswas');
    }
};
