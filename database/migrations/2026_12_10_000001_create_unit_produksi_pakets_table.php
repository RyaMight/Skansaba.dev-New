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
        Schema::create('unit_produksi_pakets', function (Blueprint $table): void {
            $table->id();
            $table->string('nama', 80);
            $table->unsignedBigInteger('harga')->default(0);
            $table->unsignedSmallInteger('halaman')->default(1);
            $table->unsignedSmallInteger('waktu')->default(1);
            $table->string('disk', 50)->default('1 GB');
            $table->unsignedSmallInteger('email')->default(1);
            $table->unsignedSmallInteger('subdomain')->default(0);
            $table->unsignedSmallInteger('database')->default(0);
            $table->unsignedBigInteger('setup')->default(0);
            $table->boolean('highlight')->default(false);
            $table->unsignedSmallInteger('order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['is_active', 'order']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('unit_produksi_pakets');
    }
};
