<?php

namespace Database\Seeders;

use App\Models\Contact;
use Illuminate\Database\Seeder;

class ContactSeeder extends Seeder
{
    public function run(): void
    {
        Contact::updateOrCreate(
            ['email' => 'ahmet.yilmaz@abcbilisim.com'],
            [
                'name' => 'Ahmet Yılmaz',
                'company' => 'ABC Bilişim',
                'position' => 'Satın Alma Uzmanı',
                'phone' => '0555 111 22 33',
                'notes' => 'Ram ve SSD tedariklerinde öncelikli kişi.',
                'type' => 'tedarikci',
                'tags' => 'donanım,ram,ssd',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );

        Contact::updateOrCreate(
            ['email' => 'ayse.demir@xyzteknoloji.com'],
            [
                'name' => 'Ayşe Demir',
                'company' => 'XYZ Teknoloji',
                'position' => 'Satış Yöneticisi',
                'phone' => '0532 444 55 66',
                'notes' => 'Kurumsal müşterilere özel indirim bilgisi var.',
                'type' => 'tedarikci',
                'tags' => 'kurumsal,indirim',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );

        Contact::updateOrCreate(
            ['email' => 'mehmet.kaya@kayaelektronik.com'],
            [
                'name' => 'Mehmet Kaya',
                'company' => 'Kaya Elektronik',
                'position' => 'Teknik Servis Sorumlusu',
                'phone' => '0543 777 88 99',
                'notes' => 'Teknik servis yedek parça temini.',
                'type' => 'musteri',
                'tags' => 'yedek parça,servis',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );
    }
}
