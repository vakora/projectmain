<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Permission;
use Illuminate\Support\Str;

class PermissionSeeder extends Seeder
{
    /**
     * تعریف دسترسی‌ها بر اساس مدل‌ها و عملیات CRUD
     */
    private function getPermissions(): array
    {
        return [
            // 👤 کاربران (Users)
            'users' => [
                ['name' => 'مشاهده کاربران', 'slug' => 'view_users'],
                ['name' => 'ایجاد کاربر', 'slug' => 'create_users'],
                ['name' => 'ویرایش کاربران', 'slug' => 'edit_users'],
                ['name' => 'حذف کاربران', 'slug' => 'delete_users'],
                ['name' => 'مدیریت نقش‌های کاربران', 'slug' => 'manage_user_roles'],
                ['name' => 'مدیریت گروه‌های کاربران', 'slug' => 'manage_user_groups'],
            ],

            // 👥 گروه‌های کاربری (User Groups)
            'user_groups' => [
                ['name' => 'مشاهده گروه‌های کاربری', 'slug' => 'view_user_groups'],
                ['name' => 'ایجاد گروه کاربری', 'slug' => 'create_user_groups'],
                ['name' => 'ویرایش گروه‌های کاربری', 'slug' => 'edit_user_groups'],
                ['name' => 'حذف گروه‌های کاربری', 'slug' => 'delete_user_groups'],
            ],

            // 🔐 نقش‌ها و دسترسی‌ها (Roles & Permissions)
            'roles_permissions' => [
                ['name' => 'مشاهده نقش‌ها', 'slug' => 'view_roles'],
                ['name' => 'ایجاد نقش', 'slug' => 'create_roles'],
                ['name' => 'ویرایش نقش‌ها', 'slug' => 'edit_roles'],
                ['name' => 'حذف نقش‌ها', 'slug' => 'delete_roles'],
                ['name' => 'مشاهده دسترسی‌ها', 'slug' => 'view_permissions'],
                ['name' => 'مدیریت دسترسی‌ها', 'slug' => 'manage_permissions'],
            ],

            // 📦 محصولات (Products)
            'products' => [
                ['name' => 'مشاهده محصولات', 'slug' => 'view_products'],
                ['name' => 'ایجاد محصول', 'slug' => 'create_products'],
                ['name' => 'ویرایش محصولات', 'slug' => 'edit_products'],
                ['name' => 'حذف محصولات', 'slug' => 'delete_products'],
                ['name' => 'تایید محصولات', 'slug' => 'approve_products'],
                ['name' => 'مدیریت موجودی', 'slug' => 'manage_product_stock'],
                ['name' => 'مدیریت قیمت', 'slug' => 'manage_product_pricing'],
            ],

            // 🏷️ دسته‌بندی محصولات (Product Categories)
            'product_categories' => [
                ['name' => 'مشاهده دسته‌بندی محصولات', 'slug' => 'view_product_categories'],
                ['name' => 'ایجاد دسته‌بندی محصول', 'slug' => 'create_product_categories'],
                ['name' => 'ویرایش دسته‌بندی محصولات', 'slug' => 'edit_product_categories'],
                ['name' => 'حذف دسته‌بندی محصولات', 'slug' => 'delete_product_categories'],
            ],

            // 🏪 فروشندگان (Vendors)
            'vendors' => [
                ['name' => 'مشاهده فروشندگان', 'slug' => 'view_vendors'],
                ['name' => 'ایجاد فروشنده', 'slug' => 'create_vendors'],
                ['name' => 'ویرایش فروشندگان', 'slug' => 'edit_vendors'],
                ['name' => 'حذف فروشندگان', 'slug' => 'delete_vendors'],
                ['name' => 'تایید فروشندگان', 'slug' => 'approve_vendors'],
            ],

            // 🛒 سفارشات (Orders)
            'orders' => [
                ['name' => 'مشاهده سفارشات', 'slug' => 'view_orders'],
                ['name' => 'ایجاد سفارش', 'slug' => 'create_orders'],
                ['name' => 'ویرایش سفارشات', 'slug' => 'edit_orders'],
                ['name' => 'حذف سفارشات', 'slug' => 'delete_orders'],
                ['name' => 'تغییر وضعیت سفارش', 'slug' => 'change_order_status'],
                ['name' => 'کنسل کردن سفارش', 'slug' => 'cancel_orders'],
            ],

            // 💰 تراکنش‌ها (Transactions)
            'transactions' => [
                ['name' => 'مشاهده تراکنش‌ها', 'slug' => 'view_transactions'],
                ['name' => 'ایجاد تراکنش', 'slug' => 'create_transactions'],
                ['name' => 'ویرایش تراکنش‌ها', 'slug' => 'edit_transactions'],
                ['name' => 'حذف تراکنش‌ها', 'slug' => 'delete_transactions'],
            ],

            // 📝 مطالب (Posts)
            'posts' => [
                ['name' => 'مشاهده مطالب', 'slug' => 'view_posts'],
                ['name' => 'ایجاد مطلب', 'slug' => 'create_posts'],
                ['name' => 'ویرایش مطالب', 'slug' => 'edit_posts'],
                ['name' => 'حذف مطالب', 'slug' => 'delete_posts'],
                ['name' => 'انتشار مطالب', 'slug' => 'publish_posts'],
            ],

            // 📂 دسته‌بندی مطالب (Post Categories)
            'post_categories' => [
                ['name' => 'مشاهده دسته‌بندی مطالب', 'slug' => 'view_post_categories'],
                ['name' => 'ایجاد دسته‌بندی مطلب', 'slug' => 'create_post_categories'],
                ['name' => 'ویرایش دسته‌بندی مطالب', 'slug' => 'edit_post_categories'],
                ['name' => 'حذف دسته‌بندی مطالب', 'slug' => 'delete_post_categories'],
            ],

            // 💬 نظرات (Comments)
            'comments' => [
                ['name' => 'مشاهده نظرات', 'slug' => 'view_comments'],
                ['name' => 'ایجاد نظر', 'slug' => 'create_comments'],
                ['name' => 'ویرایش نظرات', 'slug' => 'edit_comments'],
                ['name' => 'حذف نظرات', 'slug' => 'delete_comments'],
                ['name' => 'تایید نظرات', 'slug' => 'approve_comments'],
            ],

            // ⭐ نقد و بررسی‌ها (Reviews)
            'reviews' => [
                ['name' => 'مشاهده نقد و بررسی‌ها', 'slug' => 'view_reviews'],
                ['name' => 'ایجاد نقد و بررسی', 'slug' => 'create_reviews'],
                ['name' => 'ویرایش نقد و بررسی‌ها', 'slug' => 'edit_reviews'],
                ['name' => 'حذف نقد و بررسی‌ها', 'slug' => 'delete_reviews'],
                ['name' => 'تایید نقد و بررسی‌ها', 'slug' => 'approve_reviews'],
            ],

            // 🎫 تیکت‌ها (Tickets)
            'tickets' => [
                ['name' => 'مشاهده تیکت‌ها', 'slug' => 'view_tickets'],
                ['name' => 'ایجاد تیکت', 'slug' => 'create_tickets'],
                ['name' => 'پاسخ به تیکت‌ها', 'slug' => 'reply_tickets'],
                ['name' => 'بستن تیکت‌ها', 'slug' => 'close_tickets'],
                ['name' => 'حذف تیکت‌ها', 'slug' => 'delete_tickets'],
            ],

            // 🎁 کوپن‌های تخفیف (Discount Coupons)
            'coupons' => [
                ['name' => 'مشاهده کوپن‌ها', 'slug' => 'view_coupons'],
                ['name' => 'ایجاد کوپن', 'slug' => 'create_coupons'],
                ['name' => 'ویرایش کوپن‌ها', 'slug' => 'edit_coupons'],
                ['name' => 'حذف کوپن‌ها', 'slug' => 'delete_coupons'],
            ],

            // 🎯 بازاریابی (Marketing)
            'marketing' => [
                ['name' => 'مشاهده کمپین‌ها', 'slug' => 'view_campaigns'],
                ['name' => 'ایجاد کمپین', 'slug' => 'create_campaigns'],
                ['name' => 'ویرایش کمپین‌ها', 'slug' => 'edit_campaigns'],
                ['name' => 'حذف کمپین‌ها', 'slug' => 'delete_campaigns'],
            ],

            // 📊 گزارشات (Reports)
            'reports' => [
                ['name' => 'مشاهده گزارشات فروش', 'slug' => 'view_sales_reports'],
                ['name' => 'مشاهده گزارشات مالی', 'slug' => 'view_financial_reports'],
                ['name' => 'مشاهده گزارشات کاربران', 'slug' => 'view_user_reports'],
                ['name' => 'خروجی گزارشات', 'slug' => 'export_reports'],
            ],

            // ⚙️ تنظیمات (Settings)
            'settings' => [
                ['name' => 'مشاهده تنظیمات', 'slug' => 'view_settings'],
                ['name' => 'ویرایش تنظیمات عمومی', 'slug' => 'edit_general_settings'],
                ['name' => 'ویرایش تنظیمات پرداخت', 'slug' => 'edit_payment_settings'],
                ['name' => 'ویرایش تنظیمات ایمیل', 'slug' => 'edit_email_settings'],
                ['name' => 'ویرایش تنظیمات SMS', 'slug' => 'edit_sms_settings'],
            ],

            // 🔧 سیستم (System)
            'system' => [
                ['name' => 'دسترسی به پنل مدیریت', 'slug' => 'access_admin_panel'],
                ['name' => 'مشاهده لاگ‌ها', 'slug' => 'view_activity_logs'],
                ['name' => 'مدیریت کش', 'slug' => 'manage_cache'],
                ['name' => 'مدیریت صف', 'slug' => 'manage_queues'],
                ['name' => 'مدیریت فایل‌ها', 'slug' => 'manage_media'],
            ],
        ];
    }

    public function run(): void
    {
        $permissions = $this->getPermissions();

        foreach ($permissions as $group => $groupPermissions) {
            foreach ($groupPermissions as $permission) {
                Permission::updateOrCreate(
                    ['slug' => $permission['slug']],
                    [
                        'name' => $permission['name'],
                        'slug' => $permission['slug'],
                        'description' => $permission['description'] ?? null,
                        'group' => $group,
                        'guard_name' => 'web', // یا 'api' برای API
                    ]
                );
            }
        }

        $this->command->info('✅ دسترسی‌ها با موفقیت ایجاد شدند!');
    }
}
