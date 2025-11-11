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
        Schema::create('vendors', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('user_id');
            $table->string('shop_name', 255);
            $table->string('shop_slug', 255)->unique();
            $table->text('shop_description')->nullable();
            $table->string('shop_logo', 500)->nullable();
            $table->string('shop_banner', 500)->nullable();
            $table->string('legal_name', 255)->nullable();
            $table->string('registration_number', 50)->nullable();
            $table->string('economic_code', 50)->nullable();
            $table->string('national_id', 10)->nullable();
            $table->boolean('shahkar_verified')->default(false);
            $table->timestamp('shahkar_verification_date')->nullable();
            $table->string('status', 50)->default('pending');
            $table->decimal('commission_rate', 5, 2)->default(0.00);
            $table->decimal('rating', 3, 2)->default(0.00);
            $table->decimal('total_sales', 15, 2)->default(0.00);
            $table->integer('total_orders')->default(0);
            $table->jsonb('working_hours')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->timestamp('approval_date')->nullable();
            $table->unsignedBigInteger('approved_by')->nullable();
            $table->timestamps();
            $table->timestamp('deleted_at')->nullable();

            // Foreign key constraints
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('approved_by')->references('id')->on('users')->onDelete('set null');

            // Indexes
            $table->unique('user_id');
            $table->index('shop_slug');
            $table->index('status');
            $table->index('deleted_at');
        });

        // Create indexes separately for better readability
        Schema::table('vendors', function (Blueprint $table) {
            $table->comment('Vendors Table - Persian Name: فروشنده‌ها');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vendors');
    }
};