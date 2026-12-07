<?php

namespace Database\Seeders;

use App\Enums\OrderStatus;
use App\Models\Client;
use App\Models\Order;
use App\Models\User;
use Illuminate\Database\Seeder;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        $orders = [
            [
                'title' => 'Поставка офисной мебели',
                'client' => 'Мебель Плюс',
                'employee' => 'employee1@example.com',
                'status' => OrderStatus::NEW,
            ],
            [
                'title' => 'Разработка корпоративного сайта',
                'client' => 'ООО «Сомон Трейд»',
                'employee' => 'employee2@example.com',
                'status' => OrderStatus::IN_PROGRESS,
            ],
            [
                'title' => 'Поставка ноутбуков',
                'client' => 'ТехноМаркет',
                'employee' => 'employee3@example.com',
                'status' => OrderStatus::FINISHED,
            ],
            [
                'title' => 'Организация доставки оборудования',
                'client' => 'Asia Logistics',
                'employee' => 'employee1@example.com',
                'status' => OrderStatus::IN_PROGRESS,
            ],
            [
                'title' => 'Установка системы полива',
                'client' => 'Green House',
                'employee' => 'employee2@example.com',
                'status' => OrderStatus::CANCELED,
            ],
            [
                'title' => 'Обновление CRM-системы',
                'client' => 'ООО «Сомон Трейд»',
                'employee' => 'employee3@example.com',
                'status' => OrderStatus::NEW,
            ],
            [
                'title' => 'Поставка мониторов',
                'client' => 'ТехноМаркет',
                'employee' => 'employee1@example.com',
                'status' => OrderStatus::FINISHED,
            ],
            [
                'title' => 'Международная перевозка груза',
                'client' => 'Asia Logistics',
                'employee' => 'employee2@example.com',
                'status' => OrderStatus::NEW,
            ],
            [
                'title' => 'Поставка садового оборудования',
                'client' => 'Green House',
                'employee' => null,
                'status' => OrderStatus::NEW,
            ],
            [
                'title' => 'Изготовление офисных столов',
                'client' => 'Мебель Плюс',
                'employee' => 'employee3@example.com',
                'status' => OrderStatus::IN_PROGRESS,
            ],
        ];

        foreach ($orders as $data) {
            $client = Client::where('name', $data['client'])->firstOrFail();

            $employee = $data['employee']
                ? User::where('email', $data['employee'])->firstOrFail()
                : null;

            Order::updateOrCreate(
                ['title' => $data['title']],
                [
                    'client_id' => $client->id,
                    'assigned_user_id' => $employee?->id,
                    'status' => $data['status'],
                ]
            );
        }
    }
}