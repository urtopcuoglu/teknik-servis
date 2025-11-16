<?php

namespace Database\Seeders;

use App\Models\Customer;
use Illuminate\Database\Seeder;

class CustomerSeeder extends Seeder
{
    public function run(): void
    {
        Customer::updateOrCreate(
            ['email' => 'ali.veli@example.com'],
            [
                'first_name' => 'Ali',
                'last_name' => 'Veli',
                'phone' => '0532 123 45 67',
                'address' => 'Kadıköy, İstanbul',
                'notes' => 'VIP müşteri, kampanyalardan haberdar edilmeli.',
            ]
        );

        Customer::updateOrCreate(
            ['email' => 'ayse.yilmaz@example.com'],
            [
                'first_name' => 'Ayşe',
                'last_name' => 'Yılmaz',
                'phone' => '0533 987 65 43',
                'address' => 'Çankaya, Ankara',
                'notes' => 'Kurumsal müşteri.',
            ]
        );

        Customer::updateOrCreate(
            ['phone' => '0534 555 66 77'],
            [
                'first_name' => 'Mehmet',
                'last_name' => 'Demir',
                'email' => null,
                'address' => 'Bornova, İzmir',
                'notes' => null,
            ]
        );
    }
}

