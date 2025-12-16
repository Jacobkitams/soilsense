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
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('company_id')->nullable()->after('id')->constrained()->onDelete('cascade');
            $table->enum('role', ['super_admin', 'admin', 'staff'])->default('staff')->after('company_id');
            $table->string('phone')->nullable()->after('email');
            $table->string('profile_picture')->nullable()->after('phone');
            $table->enum('status', ['active', 'inactive'])->default('active')->after('profile_picture');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['company_id']);
            $table->dropColumn(['company_id', 'role', 'phone', 'profile_picture', 'status']);
        });
    }
};
