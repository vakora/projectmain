<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('media_gallery', function (Blueprint $table) {
            $table->id();
            $table->foreignId('media_id')->constrained('media')->onDelete('cascade');

            // دسته‌بندی و برچسب‌ها
            $table->string('category')->nullable();
            $table->json('tags')->nullable();

            // آمار
            $table->unsignedInteger('views_count')->default(0);
            $table->unsignedInteger('download_count')->default(0);

            // وضعیت نمایش
            $table->enum('visibility', ['public', 'private', 'unlisted'])->default('public');
            $table->boolean('is_featured')->default(false);

            $table->timestamps();
            $table->softDeletes();

            // Index
            $table->index('category');
            $table->index('visibility');
            $table->index('is_featured');
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('media_gallery');
    }
};
