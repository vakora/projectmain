<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_attributes', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->enum('type', ['text', 'select', 'color', 'number', 'textarea'])->default('text');
            $table->boolean('is_filterable')->default(true);
            $table->boolean('is_variation')->default(false);
            $table->boolean('is_required')->default(false);
            $table->integer('order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();

            // Indexes
            $table->index(['slug', 'is_active']);
            $table->index('type');
            $table->index('is_filterable');
            $table->index('is_variation');
            $table->index('order');
        });

        Schema::table('product_attributes', function (Blueprint $table) {
            $table->comment('Product Attributes Table - Persian Name: ویژگی‌های محصولات');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_attributes');
    }
};
