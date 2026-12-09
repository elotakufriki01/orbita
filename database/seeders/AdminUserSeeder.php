<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@orbita.local'],
            [
                'name' => 'Admin Orbita',
                'phone' => '3000000000',
                'password' => Hash::make('OrbitaAdmin2026!'),
                'is_admin' => true,
                'email_verified_at' => now(),
            ],
        );
    }
}
