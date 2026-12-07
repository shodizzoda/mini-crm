<?php

namespace Database\Seeders;

use App\Models\Client;
use App\Models\Contact;
use Illuminate\Database\Seeder;

class ContactSeeder extends Seeder
{
    public function run(): void
    {
        $contacts = [
            [
                'client' => 'ООО «Сомон Трейд»',
                'name' => 'Фаридун Саидов',
                'phone' => '+992 900 000 201',
                'email' => 'faridun@example.com',
                'position' => 'Директор',
            ],
            [
                'client' => 'ООО «Сомон Трейд»',
                'name' => 'Мадина Каримова',
                'phone' => '+992 900 000 202',
                'email' => 'madina@example.com',
                'position' => 'Менеджер по закупкам',
            ],
            [
                'client' => 'ТехноМаркет',
                'name' => 'Азиз Рахимов',
                'phone' => '+992 900 000 203',
                'email' => 'aziz@example.com',
                'position' => 'Руководитель отдела продаж',
            ],
            [
                'client' => 'ТехноМаркет',
                'name' => 'Зухро Назарова',
                'phone' => '+992 900 000 204',
                'email' => 'zuhro@example.com',
                'position' => 'Специалист',
            ],
            [
                'client' => 'Asia Logistics',
                'name' => 'Шерзод Алиев',
                'phone' => '+992 900 000 205',
                'email' => 'sherzod@example.com',
                'position' => 'Директор',
            ],
            [
                'client' => 'Asia Logistics',
                'name' => 'Нигина Юсуфова',
                'phone' => '+992 900 000 206',
                'email' => 'nigina@example.com',
                'position' => 'Логист',
            ],
            [
                'client' => 'Green House',
                'name' => 'Бахтиёр Исмоилов',
                'phone' => '+992 900 000 207',
                'email' => 'bakhtiyor@example.com',
                'position' => 'Директор',
            ],
            [
                'client' => 'Green House',
                'name' => 'Малика Абдуллоева',
                'phone' => '+992 900 000 208',
                'email' => 'malika@example.com',
                'position' => 'Менеджер',
            ],
            [
                'client' => 'Мебель Плюс',
                'name' => 'Камол Джураев',
                'phone' => '+992 900 000 209',
                'email' => 'kamol@example.com',
                'position' => 'Владелец',
            ],
            [
                'client' => 'Мебель Плюс',
                'name' => 'Фирдавс Хакимов',
                'phone' => '+992 900 000 210',
                'email' => 'firdavs@example.com',
                'position' => 'Менеджер',
            ],
        ];

        foreach ($contacts as $data) {
            $client = Client::where('name', $data['client'])->firstOrFail();

            Contact::updateOrCreate(
                [
                    'client_id' => $client->id,
                    'name' => $data['name'],
                ],
                [
                    'phone' => $data['phone'],
                    'email' => $data['email'],
                    'position' => $data['position'],
                ]
            );
        }
    }
}