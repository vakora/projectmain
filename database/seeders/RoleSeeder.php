<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\{Role, Permission};

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        // 1️⃣ سوپر ادمین - دسترسی به همه چیز
        $superAdmin = Role::updateOrCreate(
            ['slug' => 'super_admin'],
            [
                'name' => 'مدیر کل سیستم',
                'slug' => 'super_admin',
                'description' => 'دسترسی کامل به تمام بخش‌های سیستم',
                'guard_name' => 'web',
            ]
        );
        $superAdmin->permissions()->sync(Permission::all());

        // 2️⃣ ادمین - دسترسی مدیریتی
        $admin = Role::updateOrCreate(
            ['slug' => 'admin'],
            [
                'name' => 'مدیر',
                'slug' => 'admin',
                'description' => 'دسترسی مدیریتی به اکثر بخش‌ها',
                'guard_name' => 'web',
            ]
        );
        $adminPermissions = Permission::whereIn('slug', [
            'view_users', 'create_users', 'edit_users',
            'view_products', 'create_products', 'edit_products', 'delete_products',
            'view_orders', 'edit_orders', 'change_order_status',
            'view_posts', 'create_posts', 'edit_posts', 'publish_posts',
            'view_comments', 'approve_comments',
            'view_tickets', 'reply_tickets',
            'view_sales_reports', 'view_financial_reports',
            'access_admin_panel',
        ])->get();
        $admin->permissions()->sync($adminPermissions);

        // 3️⃣ مدیر محتوا
        $contentManager = Role::updateOrCreate(
            ['slug' => 'content_manager'],
            [
                'name' => 'مدیر محتوا',
                'slug' => 'content_manager',
                'description' => 'مدیریت مطالب و محتوای سایت',
                'guard_name' => 'web',
            ]
        );
        $contentPermissions = Permission::whereIn('slug', [
            'view_posts', 'create_posts', 'edit_posts', 'publish_posts',
            'view_post_categories', 'create_post_categories', 'edit_post_categories',
            'view_comments', 'approve_comments',
            'access_admin_panel',
        ])->get();
        $contentManager->permissions()->sync($contentPermissions);

        // 4️⃣ مدیر فروشگاه
        $shopManager = Role::updateOrCreate(
            ['slug' => 'shop_manager'],
            [
                'name' => 'مدیر فروشگاه',
                'slug' => 'shop_manager',
                'description' => 'مدیریت محصولات و سفارشات',
                'guard_name' => 'web',
            ]
        );
        $shopPermissions = Permission::whereIn('slug', [
            'view_products', 'create_products', 'edit_products',
            'view_product_categories', 'create_product_categories', 'edit_product_categories',
            'view_orders', 'edit_orders', 'change_order_status',
            'manage_product_stock', 'manage_product_pricing',
            'view_vendors',
            'access_admin_panel',
        ])->get();
        $shopManager->permissions()->sync($shopPermissions);

        // 5️⃣ پشتیبان
        $support = Role::updateOrCreate(
            ['slug' => 'support'],
            [
                'name' => 'پشتیبان',
                'slug' => 'support',
                'description' => 'پاسخگویی به تیکت‌ها و درخواست‌های کاربران',
                'guard_name' => 'web',
            ]
        );
        $supportPermissions = Permission::whereIn('slug', [
            'view_tickets', 'reply_tickets', 'close_tickets',
            'view_users',
            'view_orders',
            'access_admin_panel',
        ])->get();
        $support->permissions()->sync($supportPermissions);

        // 6️⃣ فروشنده
        $vendor = Role::updateOrCreate(
            ['slug' => 'vendor'],
            [
                'name' => 'فروشنده',
                'slug' => 'vendor',
                'description' => 'مدیریت محصولات خود',
                'guard_name' => 'web',
            ]
        );
        $vendorPermissions = Permission::whereIn('slug', [
            'view_products', 'create_products', 'edit_products',
            'view_orders',
            'manage_product_stock',
        ])->get();
        $vendor->permissions()->sync($vendorPermissions);

        // 7️⃣ مشتری
        $customer = Role::updateOrCreate(
            ['slug' => 'customer'],
            [
                'name' => 'مشتری',
                'slug' => 'customer',
                'description' => 'کاربر عادی سایت',
                'guard_name' => 'web',
            ]
        );
        // مشتری دسترسی خاصی ندارد

        $this->command->info('✅ نقش‌ها با موفقیت ایجاد شدند!');
    }
}
