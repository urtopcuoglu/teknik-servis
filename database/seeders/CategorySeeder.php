<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        // Ana Kategoriler
        $bilgisayar = Category::updateOrCreate(
            ['slug' => 'bilgisayar'],
            [
                'name' => 'Bilgisayar',
                'description' => 'Masaüstü ve dizüstü bilgisayarlar',
                'order' => 1,
            ]
        );

        $parca = Category::updateOrCreate(
            ['slug' => 'bilgisayar-parcasi'],
            [
                'name' => 'Bilgisayar Parçası',
                'description' => 'Bilgisayar donanım parçaları',
                'order' => 2,
            ]
        );

        $yedek = Category::updateOrCreate(
            ['slug' => 'yedek-parca'],
            [
                'name' => 'Yedek Parça',
                'description' => 'Yedek parça ve aksesuar',
                'order' => 3,
            ]
        );

        // Bilgisayar Alt Kategorileri
        Category::updateOrCreate(
            ['slug' => 'masaustu-bilgisayar'],
            [
                'name' => 'Masaüstü Bilgisayar',
                'parent_id' => $bilgisayar->id,
                'order' => 1,
            ]
        );

        Category::updateOrCreate(
            ['slug' => 'dizustu-bilgisayar'],
            [
                'name' => 'Dizüstü Bilgisayar',
                'parent_id' => $bilgisayar->id,
                'order' => 2,
            ]
        );

        // Bilgisayar Parçası Alt Kategorileri
        Category::updateOrCreate(
            ['slug' => 'ram'],
            [
                'name' => 'RAM',
                'parent_id' => $parca->id,
                'order' => 1,
            ]
        );

        Category::updateOrCreate(
            ['slug' => 'hdd-ssd'],
            [
                'name' => 'HDD/SSD',
                'parent_id' => $parca->id,
                'order' => 2,
            ]
        );

        Category::updateOrCreate(
            ['slug' => 'islemci'],
            [
                'name' => 'İşlemci',
                'parent_id' => $parca->id,
                'order' => 3,
            ]
        );

        Category::updateOrCreate(
            ['slug' => 'anakart'],
            [
                'name' => 'Anakart',
                'parent_id' => $parca->id,
                'order' => 4,
            ]
        );

        Category::updateOrCreate(
            ['slug' => 'ekran-karti'],
            [
                'name' => 'Ekran Kartı',
                'parent_id' => $parca->id,
                'order' => 5,
            ]
        );

        Category::updateOrCreate(
            ['slug' => 'guc-kaynagi'],
            [
                'name' => 'Güç Kaynağı',
                'parent_id' => $parca->id,
                'order' => 6,
            ]
        );

        // Yedek Parça Alt Kategorileri
        Category::updateOrCreate(
            ['slug' => 'klavye'],
            [
                'name' => 'Klavye',
                'parent_id' => $yedek->id,
                'order' => 1,
            ]
        );

        Category::updateOrCreate(
            ['slug' => 'mouse'],
            [
                'name' => 'Mouse',
                'parent_id' => $yedek->id,
                'order' => 2,
            ]
        );

        Category::updateOrCreate(
            ['slug' => 'kablo-adaptor'],
            [
                'name' => 'Kablo ve Adaptör',
                'parent_id' => $yedek->id,
                'order' => 3,
            ]
        );
    }
}
