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
        Schema::create('user_group_user', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('user_group_id');
            $table->timestamps();

            // Foreign key constraints
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('user_group_id')->references('id')->on('user_groups')->onDelete('cascade');

            // Unique constraint
            $table->unique(['user_id', 'user_group_id']);

            // Indexes
            $table->index('user_id');
            $table->index('user_group_id');
        });

        // Create indexes separately for better readability
        Schema::table('user_group_user', function (Blueprint $table) {
            $table->comment('User Group Pivot Table - Persian Name: جدول رابطه کاربران و گروه‌های کاربری');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_group_user');
    }
};