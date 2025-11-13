<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notifications', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('type');
            $table->morphs('notifiable');
            $table->jsonb('data'); // ⬅️ استفاده از jsonb به جای json
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
        });

        // اضافه کردن Index برای بهینه‌سازی
        // ⬅️ اضافه کردن Index با استفاده از table name کامل
        $tableName = config('database.connections.pgsql.prefix') . 'notifications';
        DB::statement("CREATE INDEX notifications_data_format_index ON {$tableName} USING gin ((data->'format'))");
    }

    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};
