<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $email = env('ADMIN_EMAIL');
        $password = env('ADMIN_PASSWORD');

        // Validate admin configuration
        if (!$email || !$password ||
            $password === 'ReplaceWithYourOwnStrongPassword' ||
            strlen($password) < 12) {

            $this->command->error(
                'Please configure ADMIN_EMAIL and a strong ADMIN_PASSWORD in .env.'
            );

            return;
        }

        // Check if the account already exists
        if (User::where('email', $email)->exists()) {

            $this->command->warn(
                'The account already exists. No changes were made.'
            );

            return;
        }

        // Create admin account
        $admin = new User();

        $admin->name = env('ADMIN_NAME', 'Library Admin');
        $admin->email = $email;
        $admin->password = Hash::make($password);
        $admin->role = User::ROLE_ADMIN;

        $admin->save();

        $this->command->info(
            'Admin account created successfully.'
        );
    }
}
