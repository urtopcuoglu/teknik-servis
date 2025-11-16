<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Ürün adı (Örn: "Kingston 8GB DDR4 RAM")
            $table->string('slug')->unique(); // URL-friendly slug
            $table->text('description')->nullable(); // Detaylı açıklama
            $table->foreignId('category_id')->constrained('categories')->onDelete('restrict'); // Kategori
            $table->enum('condition', ['new', 'second_hand'])->default('new'); // Durum: Sıfır/İkinci El
            $table->string('barcode')->unique()->nullable(); // Barkod/Stok Kodu
            $table->string('sku')->unique()->nullable(); // Stok Takip Kodu (Stock Keeping Unit) - Otomatik oluşturulacak
            $table->integer('stock_quantity')->default(0); // Stok Miktarı
            $table->integer('min_stock_level')->default(5); // Minimum stok seviyesi (uyarı için)
            $table->decimal('purchase_price', 10, 2)->default(0); // Alış fiyatı
            $table->decimal('sale_price', 10, 2)->default(0); // Satış fiyatı
            $table->string('brand')->nullable(); // Marka
            $table->string('model')->nullable(); // Model
            $table->string('image')->nullable(); // Ürün resmi
            $table->boolean('is_active')->default(true); // Aktif/Pasif
            $table->timestamps();
            $table->softDeletes(); // Soft delete için

            // Index'ler
            $table->index('barcode');
            $table->index('sku');
            $table->index('category_id');
            $table->index('condition');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
