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
        Schema::create('seo_schema_templates', function (Blueprint $table) {
            $table->id();
            $table->string('metable_type')->unique()->comment('نوع مدل (مثلاً App\Models\Page)');
            $table->jsonb('schema_markup')->nullable()->comment('کد اسکیما مارک‌آپ JSON');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('seo_schema_templates');
    }
};
