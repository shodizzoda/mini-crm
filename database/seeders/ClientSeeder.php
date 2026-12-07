<?php

namespace Database\Seeders;

use App\Models\Client;
use Illuminate\Database\Seeder;

class ClientSeeder extends Seeder
{
    public function run(): void
    {
        $clients = [
            [
                'name' => 'ООО «Сомон Трейд»',
                'phone' => '+992 900 000 101',
                'email' => 'info@somon-trade.example',
            ],
            [
                'name' => 'ТехноМаркет',
                'phone' => '+992 900 000 102',
                'email' => 'info@technomarket.example',
            ],
            [
                'name' => 'Asia Logistics',
                'phone' => '+992 900 000 103',
                'email' => 'info@asia-logistics.example',
            ],
            [
                'name' => 'Green House',
                'phone' => '+992 900 000 104',
                'email' => 'info@greenhouse.example',
            ],
            [
                'name' => 'Мебель Плюс',
                'phone' => '+992 900 000 105',
                'email' => 'info@mebelplus.example',
            ],
        ];

        foreach ($clients as $data) {
            Client::updateOrCreate(
                ['name' => $data['name']],
                [
                    'phone' => $data['phone'],
                    'email' => $data['email'],
                ]
            );
        }
    }
}