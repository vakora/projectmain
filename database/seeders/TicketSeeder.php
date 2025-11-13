<?php

namespace Database\Seeders;

use App\Models\Ticket;
use App\Models\TicketMessage;
use App\Models\TicketAttachment;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class TicketSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // پاک کردن داده‌های قبلی (اختیاری)
        DB::table('ticket_attachments')->truncate();
        DB::table('ticket_messages')->truncate();
        DB::table('tickets')->truncate();

        // دریافت کاربران
        $customers = User::where('user_type', 'customer')->get();
        $admins = User::whereIn('user_type', ['admin', 'support'])->get();

        if ($customers->isEmpty()) {
            $this->command->error('❌ هیچ کاربری با نوع customer وجود ندارد!');
            return;
        }

        if ($admins->isEmpty()) {
            $this->command->warn('⚠️ هیچ کاربری با نوع admin/support وجود ندارد. تخصیص تیکت‌ها خالی خواهد بود.');
        }

        // ========================================
        // تیکت ۱: تیکت باز با اولویت بالا
        // ========================================
        $ticket1 = Ticket::create([
            'user_id' => $customers->random()->id,
            'department' => 'فنی',
            'subject' => 'مشکل در ورود به حساب کاربری',
            'priority' => 'high',
            'status' => 'open',
            'assigned_to' => $admins->isNotEmpty() ? $admins->random()->id : null,
        ]);

        // پیام اولیه از مشتری
        TicketMessage::create([
            'ticket_id' => $ticket1->id,
            'user_id' => $ticket1->user_id,
            'message' => '<p>سلام، من نمی‌توانم به حساب کاربری خود وارد شوم. هنگام ورود پیغام خطای "نام کاربری یا رمز عبور اشتباه است" نمایش داده می‌شود، در حالی که مطمئنم رمز عبور صحیح است.</p><p>لطفاً به من کمک کنید.</p>',
            'is_internal' => false,
        ]);

        // پاسخ از ادمین
        if ($admins->isNotEmpty()) {
            TicketMessage::create([
                'ticket_id' => $ticket1->id,
                'user_id' => $admins->random()->id,
                'message' => '<p>سلام کاربر عزیز،</p><p>لطفاً موارد زیر را بررسی کنید:</p><ul><li>آیا Caps Lock فعال است؟</li><li>آیا از مرورگر دیگری امتحان کرده‌اید؟</li><li>آیا کوکی‌ها و کش مرورگر را پاک کرده‌اید؟</li></ul><p>منتظر پاسخ شما هستیم.</p>',
                'is_internal' => false,
            ]);
        }

        $this->command->info("✅ تیکت #{$ticket1->ticket_number} ایجاد شد");

        // ========================================
        // تیکت ۲: تیکت در حال پیگیری با اولویت متوسط
        // ========================================
        $ticket2 = Ticket::create([
            'user_id' => $customers->random()->id,
            'department' => 'مالی',
            'subject' => 'درخواست بازگشت وجه سفارش',
            'priority' => 'medium',
            'status' => 'in_progress',
            'assigned_to' => $admins->isNotEmpty() ? $admins->random()->id : null,
        ]);

        // پیام اولیه
        TicketMessage::create([
            'ticket_id' => $ticket2->id,
            'user_id' => $ticket2->user_id,
            'message' => '<p>سلام، من سفارش شماره <strong>#12345</strong> را لغو کردم و می‌خواهم وجه آن را پس بگیرم.</p><p>مبلغ: <strong>۲,۵۰۰,۰۰۰ تومان</strong></p><p>چه زمانی وجه به حساب من برمی‌گردد؟</p>',
            'is_internal' => false,
        ]);

        // پاسخ اول از ادمین
        if ($admins->isNotEmpty()) {
            TicketMessage::create([
                'ticket_id' => $ticket2->id,
                'user_id' => $admins->random()->id,
                'message' => '<p>سلام،</p><p>درخواست شما در حال بررسی است. بازگشت وجه تا ۷۲ ساعت کاری به حساب شما واریز خواهد شد.</p>',
                'is_internal' => false,
            ]);

            // یادداشت داخلی
            TicketMessage::create([
                'ticket_id' => $ticket2->id,
                'user_id' => $admins->random()->id,
                'message' => '<p><strong>یادداشت داخلی:</strong> سفارش بررسی شد. مبلغ به واحد مالی ارسال گردید.</p>',
                'is_internal' => true,
            ]);
        }

        $this->command->info("✅ تیکت #{$ticket2->ticket_number} ایجاد شد");

        // ========================================
        // تیکت ۳: تیکت بسته شده با اولویت کم
        // ========================================
        $ticket3 = Ticket::create([
            'user_id' => $customers->random()->id,
            'department' => 'پشتیبانی',
            'subject' => 'سوال درباره نحوه ثبت سفارش',
            'priority' => 'low',
            'status' => 'closed',
            'assigned_to' => $admins->isNotEmpty() ? $admins->random()->id : null,
            'closed_at' => Carbon::now()->subDays(2),
            'closed_by' => $admins->isNotEmpty() ? $admins->random()->id : null,
        ]);

        // پیام اولیه
        TicketMessage::create([
            'ticket_id' => $ticket3->id,
            'user_id' => $ticket3->user_id,
            'message' => '<p>سلام، چطور می‌توانم سفارش خود را ثبت کنم؟ آیا ویدیو آموزشی دارید؟</p>',
            'is_internal' => false,
        ]);

        // پاسخ ادمین
        if ($admins->isNotEmpty()) {
            TicketMessage::create([
                'ticket_id' => $ticket3->id,
                'user_id' => $admins->random()->id,
                'message' => '<p>سلام،</p><p>لطفاً به راهنمای زیر مراجعه کنید:</p><ol><li>به بخش محصولات بروید</li><li>محصول مورد نظر را انتخاب کنید</li><li>روی دکمه "افزودن به سبد خرید" کلیک کنید</li><li>به سبد خرید بروید و روی "تکمیل خرید" کلیک کنید</li></ol><p>ویدیو آموزشی: <a href="#">لینک ویدیو</a></p>',
                'is_internal' => false,
            ]);

            // پاسخ تشکر از مشتری
            TicketMessage::create([
                'ticket_id' => $ticket3->id,
                'user_id' => $ticket3->user_id,
                'message' => '<p>ممنون، مشکل من حل شد! 🎉</p>',
                'is_internal' => false,
            ]);
        }

        $this->command->info("✅ تیکت #{$ticket3->ticket_number} ایجاد شد (بسته شده)");

        // ========================================
        // خلاصه
        // ========================================
        $this->command->newLine();
        $this->command->info('🎯 خلاصه:');
        $this->command->table(
            ['شماره تیکت', 'موضوع', 'وضعیت', 'اولویت', 'تعداد پیام‌ها'],
            [
                [$ticket1->ticket_number, $ticket1->subject, 'باز', 'بالا', $ticket1->messages()->count()],
                [$ticket2->ticket_number, $ticket2->subject, 'در حال پیگیری', 'متوسط', $ticket2->messages()->count()],
                [$ticket3->ticket_number, $ticket3->subject, 'بسته شده', 'کم', $ticket3->messages()->count()],
            ]
        );
    }
}
