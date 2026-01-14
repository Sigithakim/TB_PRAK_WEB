<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeder.
     */
    public function run(): void
    {
        // Check if admin already exists
        $admin = User::where('email', 'admin@event.com')->first();
        
        if (!$admin) {
            User::create([
                'name' => 'Admin',
                'email' => 'admin@event.com',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]);
            
            $this->command->info('Admin user created: admin@event.com / password');
        } else {
            // Update existing user to admin
            $admin->role = 'admin';
            $admin->save();
            
            $this->command->info('User admin@event.com updated to admin role');
        }
        
        // Also update first user to admin if exists
        $firstUser = User::first();
        if ($firstUser && $firstUser->role !== 'admin') {
            $firstUser->role = 'admin';
            $firstUser->save();
            $this->command->info("First user {$firstUser->email} updated to admin role");
        }
    }
}
