<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Администратор',
                'password' => Hash::make('DemoPass123!'),
                'role' => 'admin',
            ]
        );

        $admin->forceFill([
            'email_verified_at' => now(),
        ])->save();
    }
}