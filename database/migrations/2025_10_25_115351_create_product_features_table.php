<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Product Features (Keys: Brand, Color, Size, etc.)
        Schema::create('product_features', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100); // برند، رنگ، سایز
            $table->string('slug', 100)->unique();
            $table->text('description')->nullable();
            $table->string('type', 50)->default('select'); // select, multiselect, color, text
            $table->jsonb('options'); // [{name: 'سامسونگ', slug: 'samsung', description: '...'}, ...]
            $table->boolean('is_filterable')->default(true); // قابل فیلتر در لیست محصولات
            $table->boolean('is_required')->default(false); // الزامی برای محصول
            $table->boolean('is_active')->default(true);
            $table->integer('order')->default(0);
            $table->timestamps();
            $table->softDeletes();
        });

        // Product-Feature Pivot (Many-to-Many with values)
        Schema::create('product_product_feature', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')
                ->constrained('products')
                ->onDelete('cascade');
            $table->foreignId('product_feature_id')
                ->constrained('product_features')
                ->onDelete('cascade');
            $table->jsonb('selected_values'); // ['samsung', 'apple'] or single value
            $table->timestamps();

            $table->unique(['product_id', 'product_feature_id']);
            $table->index('product_id');
            $table->index('product_feature_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_product_feature');
        Schema::dropIfExists('product_features');
    }
};
