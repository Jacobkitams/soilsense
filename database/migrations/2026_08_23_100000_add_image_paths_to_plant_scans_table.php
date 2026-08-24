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
            // Up to 3 storage paths for a scan. image_path (singular) is kept
            // and still populated with the first image, so every existing
            // view/query that reads it keeps working unchanged; image_paths
            // is the full set for views that want to show the gallery.
            $table->json('image_paths')->nullable()->after('image_path');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('plant_scans', function (Blueprint $table) {
            $table->dropColumn('image_paths');
        });
    }
};
