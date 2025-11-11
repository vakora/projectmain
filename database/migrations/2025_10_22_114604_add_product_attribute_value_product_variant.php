<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Create pivot table for variant attribute values
        Schema::create('product_attribute_value_product_variant', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('product_variant_id');
            $table->unsignedBigInteger('product_attribute_value_id');
            $table->timestamps();

            $table->foreign('product_variant_id', 'pavpv_variant_fk')
                ->references('id')
                ->on('product_variants')
                ->onDelete('cascade');

            $table->foreign('product_attribute_value_id', 'pavpv_value_fk')
                ->references('id')
                ->on('product_attribute_values')
                ->onDelete('cascade');

            $table->unique(['product_variant_id', 'product_attribute_value_id'], 'pavpv_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_attribute_value_product_variant');
    }
};
