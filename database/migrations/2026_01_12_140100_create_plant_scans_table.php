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
        Schema::create('plant_scans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('company_id')->constrained()->onDelete('cascade');
            $table->string('image_path');
            $table->string('plant_type'); // e.g., maize, tomato, cassava
            $table->string('growth_stage')->nullable(); // e.g., seedling, vegetative, flowering
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();

            // Analysis results
            $table->string('detected_issue')->nullable(); // disease, pest, deficiency, stress
            $table->decimal('confidence_percentage', 5, 2)->nullable();
            $table->enum('severity_level', ['low', 'medium', 'high'])->nullable();
            $table->text('likely_cause')->nullable();
            $table->text('recommendations')->nullable();

            // Detailed analysis as JSON
            $table->json('analysis_result')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('plant_scans');
    }
};
