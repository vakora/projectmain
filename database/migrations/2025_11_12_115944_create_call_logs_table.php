<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('call_logs', function (Blueprint $table) {
            $table->id();
            $table->string('uid')->unique()->comment('شناسه تماس از VoIP');
            $table->string('customer_number')->nullable()->comment('شماره مشتری');
            $table->string('extension')->comment('شماره داخلی');
            $table->enum('kind', ['in', 'out'])->comment('نوع تماس: in=ورودی, out=خروجی');
            $table->string('line')->nullable()->comment('نام ترانک یا DID');

            $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null');
            $table->string('caller_name')->nullable()->comment('نام تماس گیرنده');

            $table->enum('status', ['ringing', 'answered', 'missed', 'busy', 'failed'])->default('ringing');
            $table->integer('duration')->nullable()->comment('مدت تماس (ثانیه)');
            $table->timestamp('answered_at')->nullable();
            $table->timestamp('ended_at')->nullable();

            $table->string('recording_file')->nullable()->comment('فایل ضبط شده');
            $table->text('notes')->nullable()->comment('یادداشت‌های اپراتور');

            $table->timestamps();

            $table->index(['customer_number', 'created_at']);
            $table->index(['user_id', 'kind']);
            $table->index('uid');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('call_logs');
    }
};
