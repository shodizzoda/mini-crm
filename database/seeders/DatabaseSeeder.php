<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            AdminSeeder::class,
            ManagerSeeder::class,
            EmployeeSeeder::class,
            ClientSeeder::class,
            ContactSeeder::class,
            OrderSeeder::class,
        ]);
    }
}