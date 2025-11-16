<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Önce rolleri oluştur
        $this->call([
            RoleSeeder::class,
        ]);

        // Admin kullanıcı oluştur (idempotent)
        User::updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin User',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
                'role_id' => 1,
            ]
        );

        // Test kullanıcı oluştur (idempotent)
        User::updateOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'Test User',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
                'role_id' => 3,
            ]
        );

        // Kategorileri oluştur
        $this->call([
            CategorySeeder::class,
        ]);

        // Ürünleri oluştur
        $this->call([
            ProductSeeder::class,
        ]);

        // Rehber kayıtları
        $this->call([
            ContactSeeder::class,
        ]);

        // Müşteriler
        $this->call([
            CustomerSeeder::class,
        ]);
    }
}
