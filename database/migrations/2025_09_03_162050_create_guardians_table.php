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
        //Information sur le tuteur
        Schema::create('guardians', function (Blueprint $table) {
            $table->id();
            $table->string('full_name');
            $table->string('identification_number')->unique();
            $table->string('phone', 50);
            $table->string('email')->unique();
            $table->string('address')->nullable();
            $table->string('password')->nullable();
            $table->boolean('is_active')->default(false);
            $table->string('image', 2048)->nullable();
            $table->timestamp('email_verified_at')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });

        // Table pour reset password des guardians
        Schema::create('guardian_password_resets', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

    }

    
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('guardians', function (Blueprint $table) {
            $table->dropColumn([
                'password',
                'is_active',
                'email_verified_at',
                'remember_token'
            ]);
        });
    }
};
