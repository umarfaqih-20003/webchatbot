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
        Schema::table('users', function (Blueprint $blueprint) {
            $blueprint->string('role')->default('pengguna');
            $blueprint->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $blueprint->boolean('password_reset_approved')->default(true);
            $blueprint->string('temp_password')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $blueprint) {
            $blueprint->dropColumn(['role', 'status', 'password_reset_approved']);
        });
    }
};
