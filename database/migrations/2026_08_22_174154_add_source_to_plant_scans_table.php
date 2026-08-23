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
            // 'ai_vision'  — result came from the Groq multimodal vision call
            // 'heuristic_fallback' — Groq was unreachable / returned something
            //                        unusable, so the keyword heuristic answered instead
            $table->string('source')->nullable()->after('analysis_result');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('plant_scans', function (Blueprint $table) {
            $table->dropColumn('source');
        });
    }
};
