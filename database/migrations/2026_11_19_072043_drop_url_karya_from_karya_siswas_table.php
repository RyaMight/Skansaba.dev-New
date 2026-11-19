<?php

use App\Models\KaryaSiswa;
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
        if (Schema::hasColumn('karya_siswas', 'url_karya')) {
            KaryaSiswa::withTrashed()
                ->whereNull('url_demo')
                ->whereNotNull('url_karya')
                ->eachById(function (KaryaSiswa $karya): void {
                    $karya->update(['url_demo' => $karya->url_karya]);
                });

            Schema::table('karya_siswas', function (Blueprint $table) {
                $table->dropColumn('url_karya');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (! Schema::hasColumn('karya_siswas', 'url_karya')) {
            Schema::table('karya_siswas', function (Blueprint $table) {
                $table->string('url_karya')->nullable()->after('url_repo');
            });
        }
    }
};
