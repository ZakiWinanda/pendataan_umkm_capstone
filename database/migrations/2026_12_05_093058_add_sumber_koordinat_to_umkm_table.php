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
        if (! Schema::hasTable('umkm') || Schema::hasColumn('umkm', 'sumber_koordinat')) {
            return;
        }

        Schema::table('umkm', function (Blueprint $table) {
            $table->string('sumber_koordinat', 20)->nullable()->after('longitude');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (! Schema::hasTable('umkm') || ! Schema::hasColumn('umkm', 'sumber_koordinat')) {
            return;
        }

        Schema::table('umkm', function (Blueprint $table) {
            $table->dropColumn('sumber_koordinat');
        });
    }
};
