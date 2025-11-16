<?php

namespace Database\Seeders;

use App\Models\ServiceRecord;
use App\Models\Customer;
use App\Models\User;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $customer = Customer::first();
        $user = User::where('role_id', 1)->first();

        if (!$customer || !$user) {
            return;
        }

        ServiceRecord::updateOrCreate(
            ['record_number' => 'SRV-20251116-0001'],
            [
                'customer_id' => $customer->id,
                'brand' => 'Apple',
                'model' => 'iPhone 12',
                'problem_description' => 'Ekran çatlamış, dokunmatik çalışmıyor.',
                'status' => 'atolyede',
                'received_by' => $user->id,
                'received_date' => now()->subDays(2),
            ]
        );

        ServiceRecord::updateOrCreate(
            ['record_number' => 'SRV-20251116-0002'],
            [
                'customer_id' => $customer->id,
                'brand' => 'Samsung',
                'model' => 'Galaxy S21',
                'problem_description' => 'Batarya şişmiş.',
                'status' => 'parca_bekleniyor',
                'received_by' => $user->id,
                'received_date' => now()->subDays(1),
            ]
        );
    }
}

