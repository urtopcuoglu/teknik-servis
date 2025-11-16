<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $ramCategory = Category::where('name', 'RAM')->first();
        $hddCategory = Category::where('name', 'HDD/SSD')->first();
        $klavyeCategory = Category::where('name', 'Klavye')->first();

        // RAM Ürünleri
        if ($ramCategory) {
            Product::updateOrCreate(
                ['slug' => 'kingston-8gb-ddr4-ram-2666mhz'],
                [
                    'name' => 'Kingston 8GB DDR4 RAM 2666MHz',
                    'category_id' => $ramCategory->id,
                    'condition' => 'new',
                    'barcode' => '123456789001',
                    'stock_quantity' => 25,
                    'min_stock_level' => 5,
                    'purchase_price' => 450.00,
                    'sale_price' => 650.00,
                    'brand' => 'Kingston',
                    'model' => 'ValueRAM 8GB DDR4',
                    'description' => 'Kingston ValueRAM 8GB DDR4 2666MHz CL19 Masaüstü Ram',
                    'is_active' => true,
                ]
            );

            Product::updateOrCreate(
                ['slug' => 'corsair-16gb-ddr4-ram-3200mhz'],
                [
                    'name' => 'Corsair 16GB DDR4 RAM 3200MHz',
                    'category_id' => $ramCategory->id,
                    'condition' => 'new',
                    'barcode' => '123456789002',
                    'stock_quantity' => 3,
                    'min_stock_level' => 5,
                    'purchase_price' => 850.00,
                    'sale_price' => 1200.00,
                    'brand' => 'Corsair',
                    'model' => 'Vengeance LPX 16GB',
                    'description' => 'Corsair Vengeance LPX 16GB DDR4 3200MHz Gaming Ram',
                    'is_active' => true,
                ]
            );
        }

        // HDD/SSD Ürünleri
        if ($hddCategory) {
            Product::updateOrCreate(
                ['slug' => 'samsung-500gb-ssd-870-evo'],
                [
                    'name' => 'Samsung 500GB SSD 870 EVO',
                    'category_id' => $hddCategory->id,
                    'condition' => 'new',
                    'barcode' => '123456789003',
                    'stock_quantity' => 15,
                    'min_stock_level' => 5,
                    'purchase_price' => 1200.00,
                    'sale_price' => 1650.00,
                    'brand' => 'Samsung',
                    'model' => '870 EVO 500GB',
                    'description' => 'Samsung 870 EVO 500GB 560MB-530MB/s Sata 3 SSD',
                    'is_active' => true,
                ]
            );

            Product::updateOrCreate(
                ['slug' => 'wd-1tb-hdd-blue'],
                [
                    'name' => 'WD 1TB HDD Blue',
                    'category_id' => $hddCategory->id,
                    'condition' => 'second_hand',
                    'barcode' => '123456789004',
                    'stock_quantity' => 0,
                    'min_stock_level' => 3,
                    'purchase_price' => 250.00,
                    'sale_price' => 400.00,
                    'brand' => 'Western Digital',
                    'model' => 'WD Blue 1TB',
                    'description' => 'Western Digital Blue 1TB 7200RPM 64MB Cache SATA 3',
                    'is_active' => true,
                ]
            );
        }

        // Klavye Ürünleri
        if ($klavyeCategory) {
            Product::updateOrCreate(
                ['slug' => 'logitech-k120-kablolu-klavye'],
                [
                    'name' => 'Logitech K120 Kablolu Klavye',
                    'category_id' => $klavyeCategory->id,
                    'condition' => 'new',
                    'barcode' => '123456789005',
                    'stock_quantity' => 50,
                    'min_stock_level' => 10,
                    'purchase_price' => 120.00,
                    'sale_price' => 200.00,
                    'brand' => 'Logitech',
                    'model' => 'K120',
                    'description' => 'Logitech K120 USB Kablolu Türkçe Q Klavye',
                    'is_active' => true,
                ]
            );
        }
    }
}
