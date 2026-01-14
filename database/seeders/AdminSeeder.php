<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeder.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Admin Event',
            'email' => 'admin@event.test',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'phone' => '081234567890',
        ]);

        User::create([
            'name' => 'User Test',
            'email' => 'user@event.test',
            'password' => Hash::make('password'),
            'role' => 'user',
            'phone' => '081234567891',
        ]);
    }
}
