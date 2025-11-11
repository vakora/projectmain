<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Check if user already exists
        $existingUser = User::where('email', 'v.arjmand66@gmail.com')
            ->orWhere('phone', '09128577539')
            ->orWhere('username', 'yakamo222')
            ->first();

        if ($existingUser) {
            $this->command->warn('⚠️  User already exists with email, phone, or username!');
            $this->command->info('Existing user ID: ' . $existingUser->id);
            return;
        }

        // Create admin user
        $user = User::create([
            'email' => 'v.arjmand66@gmail.com',
            'phone' => '09128577539',
            'password' => Hash::make('yakamoz66'),
            'username' => 'yakamoz87',
            'first_name' => 'vahid',
            'last_name' => 'arjmand',
            'user_type' => 'admin',
            'status' => 'active',
            'email_verified_at' => now(),
            'phone_verified_at' => now(),
        ]);

        $this->command->info('✅ Admin user created successfully!');
        $this->command->newLine();

        $this->command->table(
            ['Field', 'Value'],
            [
                ['ID', $user->id],
                ['Email', $user->email],
                ['Phone', $user->phone],
                ['Username', $user->username],
                ['First Name', $user->first_name],
                ['Last Name', $user->last_name],
                ['Full Name', $user->full_name ?? '-'],
                ['User Type', $user->user_type],
                ['Status', $user->status],
                ['Created At', $user->created_at->format('Y-m-d H:i:s')],
            ]
        );

        $this->command->newLine();
        $this->command->info('🎉 You can now login to the admin panel with these credentials:');
        $this->command->info('📧 Email: v.arjmand66@gmail.com');
        $this->command->info('📱 Phone: 09128577539');
        $this->command->info('🔒 Password: yakd32');
        $this->command->info('🔗 Admin Panel URL: ' . config('app.url') . '/admin');
    }
}
