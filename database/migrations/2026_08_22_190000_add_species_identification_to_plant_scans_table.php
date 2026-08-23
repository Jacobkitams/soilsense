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
            // The user can now leave this blank and let the AI identify the
            // species from the photo instead.
            $table->string('plant_type')->nullable()->change();
        });

        Schema::table('plant_scans', function (Blueprint $table) {
            // AI-identified species, kept separate from plant_type (what the
            // user typed, if anything) so a mismatch between the two can be
            // surfaced rather than silently overwriting the user's input.
            $table->string('identified_plant')->nullable()->after('plant_type');
            $table->unsignedTinyInteger('identification_confidence')->nullable()->after('identified_plant');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('plant_scans', function (Blueprint $table) {
            $table->dropColumn(['identified_plant', 'identification_confidence']);
            $table->string('plant_type')->nullable(false)->change();
        });
    }
};
