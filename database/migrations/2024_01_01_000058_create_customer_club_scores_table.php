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
        Schema::create('customer_club_scores', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('user_id');
            $table->integer('total_points')->default(0);
            $table->integer('available_points')->default(0);
            $table->integer('used_points')->default(0);
            $table->string('tier', 50)->default('bronze');
            $table->timestamp('tier_updated_at')->nullable();
            $table->timestamps();

            // Foreign key constraints
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');

            // Unique constraint
            $table->unique('user_id');

            // Indexes
            $table->index('tier');
        });

        // Create indexes separately for better readability
        Schema::table('customer_club_scores', function (Blueprint $table) {
            $table->comment('Customer Club Scores Table - Persian Name: امتیازات باشگاه مشتریان');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('customer_club_scores');
    }
};