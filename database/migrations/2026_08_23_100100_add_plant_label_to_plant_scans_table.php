<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('plant_scans', function (Blueprint $table) {
            // Optional user-typed label (e.g. "Balcony tomato #1") that lets
            // someone opt a scan into trend tracking against their own past
            // scans of the same label. Deliberately not automatic species
            // matching — two different tomato plants shouldn't get merged
            // just because they're both tomatoes.
            $table->string('plant_label')->nullable()->after('growth_stage');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('plant_scans', function (Blueprint $table) {
            $table->dropColumn('plant_label');
        });
    }
};
