<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@demo.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make(env('ADMIN_PASSWORD', 'password')),
                'role' => 'admin',
            ]
        );

        User::updateOrCreate(
            ['email' => 'staff@demo.com'],
            [
                'name' => 'Staff',
                'password' => Hash::make(env('STAFF_PASSWORD', 'password')),
                'role' => 'staff',
            ]
        );
    }
}