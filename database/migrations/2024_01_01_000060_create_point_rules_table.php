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
        Schema::create('point_rules', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name', 255);
            $table->string('event_type', 50);
            $table->integer('points_per_action')->nullable();
            $table->integer('points_per_currency')->nullable();
            $table->integer('max_points_per_transaction')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamp('valid_from')->nullable();
            $table->timestamp('valid_until')->nullable();
            $table->timestamps();

            // Indexes
            $table->index('event_type');
            $table->index('is_active');
        });

        // Create indexes separately for better readability
        Schema::table('point_rules', function (Blueprint $table) {
            $table->comment('Point Rules Table - Persian Name: قوانین امتیازات');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('point_rules');
    }
};