<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_attribute_values', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_attribute_id')
                ->constrained('product_attributes')
                ->cascadeOnDelete();
            $table->string('name');
            $table->string('slug');
            $table->text('description')->nullable();
            $table->string('value'); // For text/number values or color code
            $table->integer('order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();

            // Indexes
            $table->index('product_attribute_id');
            $table->index(['slug', 'is_active']);
            $table->index('order');

            // Unique constraint for slug within same attribute
            $table->unique(['product_attribute_id', 'slug']);
        });

        Schema::table('product_attribute_values', function (Blueprint $table) {
            $table->comment('Product Attribute Values Table - Persian Name: مقادیر ویژگی‌های محصولات');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_attribute_values');
    }
};
