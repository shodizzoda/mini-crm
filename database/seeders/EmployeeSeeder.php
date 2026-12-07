<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class EmployeeSeeder extends Seeder
{
    public function run(): void
    {
        $employees = [
            [
                'name' => 'Алишер Саидов',
                'email' => 'employee1@example.com',
            ],
            [
                'name' => 'Фаридун Каримов',
                'email' => 'employee2@example.com',
            ],
            [
                'name' => 'Мадина Назарова',
                'email' => 'employee3@example.com',
            ],
        ];

        foreach ($employees as $data) {
            $employee = User::updateOrCreate(
                ['email' => $data['email']],
                [
                    'name' => $data['name'],
                    'password' => Hash::make('DemoPass123!'),
                    'role' => 'employee',
                ]
            );

            $employee->forceFill([
                'email_verified_at' => now(),
            ])->save();
        }
    }
}