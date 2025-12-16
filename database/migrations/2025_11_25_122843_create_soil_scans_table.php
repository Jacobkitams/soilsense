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
    Schema::create('soil_scans', function (Blueprint $table) {
        $table->id();
        $table->string('image_path');
        $table->decimal('latitude', 10, 7)->nullable();
        $table->decimal('longitude', 10, 7)->nullable();
        $table->string('soil_type')->nullable();
        $table->string('moisture_level')->nullable(); // e.g. Low, Medium, High
        $table->integer('health_score')->nullable();  // 0–100
        $table->text('recommendations')->nullable();
        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('soil_scans');
    }
};
