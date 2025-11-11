<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class CreateFilamentUser extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'make:filament-user
                            {--email= : The email address of the user}
                            {--phone= : The phone number of the user}
                            {--password= : The password for the user}
                            {--username= : The username (optional)}
                            {--first_name= : The first name of the user (optional)}
                            {--last_name= : The last name of the user (optional)}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create a new Filament admin user with phone number';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $this->info('🚀 Creating New Filament User');
        $this->newLine();

        // Get user inputs
        $email = $this->option('email') ?: $this->ask('📧 Enter user email');
        $phone = $this->option('phone') ?: $this->ask('📱 Enter phone number (e.g., 09123456789)');
        $password = $this->option('password') ?: $this->secret('🔒 Enter password (minimum 8 characters)');
        $username = $this->option('username') ?: $this->ask('👤 Enter username (optional, press Enter to skip)', null);
        $firstName = $this->option('first_name') ?: $this->ask('📝 Enter first name (optional, press Enter to skip)', null);
        $lastName = $this->option('last_name') ?: $this->ask('📝 Enter last name (optional, press Enter to skip)', null);

        // Prepare validation data
        $validationData = [
            'email' => $email,
            'phone' => $phone,
            'password' => $password,
        ];
        
        if ($firstName) {
            $validationData['first_name'] = $firstName;
        }
        
        if ($lastName) {
            $validationData['last_name'] = $lastName;
        }

        // Validate inputs
        $validator = Validator::make($validationData, [
            'email' => ['required', 'email', 'unique:users,email'],
            'phone' => ['required', 'regex:/^09[0-9]{9}$/', 'unique:users,phone'],
            'password' => ['required', 'min:8'],
            'first_name' => ['nullable', 'string', 'max:255'],
            'last_name' => ['nullable', 'string', 'max:255'],
        ], [
            'email.required' => 'Email is required.',
            'email.email' => 'Email format is invalid.',
            'email.unique' => 'This email has already been registered.',
            'phone.required' => 'Phone number is required.',
            'phone.regex' => 'Phone number format must be 09xxxxxxxxx.',
            'phone.unique' => 'This phone number has already been registered.',
            'password.required' => 'Password is required.',
            'password.min' => 'Password must be at least 8 characters.',
            'first_name.string' => 'First name must be a string.',
            'first_name.max' => 'First name must not exceed 255 characters.',
            'last_name.string' => 'Last name must be a string.',
            'last_name.max' => 'Last name must not exceed 255 characters.',
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error('❌ ' . $error);
            }
            return self::FAILURE;
        }

        // Check username uniqueness if provided
        if ($username) {
            $usernameValidator = Validator::make(['username' => $username], [
                'username' => ['unique:users,username'],
            ], [
                'username.unique' => 'This username has already been taken.',
            ]);

            if ($usernameValidator->fails()) {
                $this->error('❌ ' . $usernameValidator->errors()->first());
                return self::FAILURE;
            }
        }

        // Confirm creation
        $this->newLine();
        $this->info('📋 User Information:');
        $this->table(
            ['Field', 'Value'],
            [
                ['Email', $email],
                ['Phone', $phone],
                ['Username', $username ?: 'Not set'],
                ['First Name', $firstName ?: 'Not set'],
                ['Last Name', $lastName ?: 'Not set'],
                ['Password', str_repeat('*', strlen($password))],
            ]
        );

        if (!$this->confirm('Are you sure you want to create this user?', true)) {
            $this->warn('⚠️  Operation cancelled.');
            return self::FAILURE;
        }

        try {
            // Create user
            $user = User::create([
                'email' => $email,
                'phone' => $phone,
                'password' => Hash::make($password),
                'username' => $username,
                'first_name' => $firstName,
                'last_name' => $lastName,
                'user_type' => 'admin',
                'status' => 'active',
                'email_verified_at' => now(),
                'phone_verified_at' => now(),
            ]);

            $this->newLine();
            $this->info('✅ User created successfully!');
            $this->newLine();

            $this->table(
                ['Field', 'Value'],
                [
                    ['ID', $user->id],
                    ['Email', $user->email],
                    ['Phone', $user->phone],
                    ['Username', $user->username ?: '-'],
                    ['First Name', $user->first_name ?: '-'],
                    ['Last Name', $user->last_name ?: '-'],
                    ['Full Name', $user->full_name ?: '-'],
                    ['User Type', $user->user_type],
                    ['Status', $user->status],
                    ['Created At', $user->created_at->format('Y-m-d H:i:s')],
                ]
            );

            $this->newLine();
            $this->info('🎉 You can now login to the admin panel with these credentials.');
            $this->info('🔗 Admin Panel URL: ' . config('app.url') . '/admin');

            return self::SUCCESS;

        } catch (\Exception $e) {
            $this->error('❌ Error creating user: ' . $e->getMessage());
            return self::FAILURE;
        }
    }
}
