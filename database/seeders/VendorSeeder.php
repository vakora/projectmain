<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\User;
use App\Models\Vendor;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class VendorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create vendor user first
        $vendorUser = User::create([
            'username' => 'avanid',
            'first_name' => 'شرکت',
            'last_name' => 'آوانید',
            'email' => 'vendor@avanid.com',
            'phone' => '09123456789',
            'password' => Hash::make('password'),
            'user_type' => 'vendor',
            'status' => 'active',
            'email_verified_at' => now(),
            'phone_verified_at' => now(),
        ]);

        // Create vendor
        Vendor::create([
            'user_id' => $vendorUser->id,
            'shop_name' => 'آوانید',
            'shop_slug' => 'avanid',
            'shop_description' => 'فروشگاه آوانید - ارائه‌دهنده محصولات با کیفیت',
            'legal_name' => 'شرکت آوانید',
            'registration_number' => null,
            'economic_code' => null,
            'national_id' => null,
            'shahkar_verified' => false,
            'shahkar_verification_date' => null,
            'status' => 'approved',
            'commission_rate' => 10.00,
            'rating' => 5.00,
            'total_sales' => 0.00,
            'total_orders' => 0,
            'working_hours' => [
                'saturday' => ['open' => '09:00', 'close' => '18:00'],
                'sunday' => ['open' => '09:00', 'close' => '18:00'],
                'monday' => ['open' => '09:00', 'close' => '18:00'],
                'tuesday' => ['open' => '09:00', 'close' => '18:00'],
                'wednesday' => ['open' => '09:00', 'close' => '18:00'],
                'thursday' => ['open' => '09:00', 'close' => '18:00'],
                'friday' => ['open' => '10:00', 'close' => '14:00'],
            ],
            'is_featured' => true,
            'approval_date' => now(),
            'approved_by' => 1, // Assuming admin user with ID 1 exists
        ]);

        $this->command->info('✅ Vendor "آوانید" created successfully!');
    }
}
