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
        Schema::table('soil_scans', function (Blueprint $table) {
            // GPS from EXIF
            $table->decimal('photo_latitude', 10, 7)->nullable()->after('longitude');
            $table->decimal('photo_longitude', 10, 7)->nullable()->after('photo_latitude');

            // GPS from device
            $table->decimal('device_latitude', 10, 7)->nullable()->after('photo_longitude');
            $table->decimal('device_longitude', 10, 7)->nullable()->after('device_latitude');

            // Location verification
            $table->boolean('location_verified')->default(false)->after('device_longitude');

            // AI Estimation fields
            $table->decimal('nitrogen_estimate', 5, 2)->nullable()->after('location_verified');
            $table->decimal('phosphorus_estimate', 5, 2)->nullable()->after('nitrogen_estimate');
            $table->decimal('potassium_estimate', 5, 2)->nullable()->after('phosphorus_estimate');
            $table->decimal('moisture_estimate', 5, 2)->nullable()->after('potassium_estimate');
            $table->decimal('confidence_level', 5, 2)->nullable()->after('moisture_estimate');

            // Analysis result as JSON
            $table->json('analysis_result')->nullable()->after('recommendations');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('soil_scans', function (Blueprint $table) {
            $table->dropColumn([
                'photo_latitude',
                'photo_longitude',
                'device_latitude',
                'device_longitude',
                'location_verified',
                'nitrogen_estimate',
                'phosphorus_estimate',
                'potassium_estimate',
                'moisture_estimate',
                'confidence_level',
                'analysis_result'
            ]);
        });
    }
};
