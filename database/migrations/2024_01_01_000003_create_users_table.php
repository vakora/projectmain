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
        Schema::create('users', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('username', 100)->unique()->nullable();
            $table->string('name', 255)->nullable();
            $table->string('first_name', 255);
            $table->string('last_name', 255);
            $table->string('email', 255)->unique();
            $table->string('phone', 20)->unique();
             $table->string('code', 6);
            $table->timestamp('expires_at');
            $table->boolean('used')->default(false);
            $table->string('password', 255);
            $table->string('national_code', 10)->unique()->nullable();
            $table->string('user_type', 50)->default('customer');
            $table->string('status', 50)->default('active');
            $table->timestamp('email_verified_at')->nullable();
            $table->timestamp('phone_verified_at')->nullable();
            $table->boolean('is_legal_user')->default(false);
            $table->string('legal_verification_status', 50)->default('pending');
            $table->boolean('shahkar_verified')->default(false);
            $table->timestamp('shahkar_verification_date')->nullable();
            $table->decimal('purchase_limit', 15, 2)->nullable();
            $table->string('avatar', 500)->nullable();
            $table->string('remember_token', 100)->nullable();
            $table->timestamp('last_login_at')->nullable();
            $table->timestamps();
            $table->timestamp('deleted_at')->nullable();

            // Indexes
            $table->index('email');
            $table->index('phone');
            $table->index('national_code');
            $table->index('user_type');
            $table->index('status');
            $table->index('deleted_at');
        });

        // Create indexes separately for better readability
        Schema::table('users', function (Blueprint $table) {
            $table->comment('Users Table - Persian Name: کاربران');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
