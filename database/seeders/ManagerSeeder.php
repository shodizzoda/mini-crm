<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class ManagerSeeder extends Seeder
{
    public function run(): void
    {
        $manager = User::updateOrCreate(
            ['email' => 'manager@example.com'],
            [
                'name' => 'Менеджер',
                'password' => Hash::make('DemoPass123!'),
                'role' => 'manager',
            ]
        );

        $manager->forceFill([
            'email_verified_at' => now(),
        ])->save();
    }
}