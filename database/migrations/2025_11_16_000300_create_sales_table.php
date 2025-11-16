<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('sales', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained('products')->onDelete('restrict');
            $table->foreignId('customer_id')->nullable()->constrained('customers')->onDelete('set null');
            $table->integer('quantity');
            $table->decimal('unit_price', 10, 2); // anlık satılan birim fiyat
            $table->decimal('total_price', 10, 2); // quantity * unit_price
            $table->enum('payment_method', ['cash','card','transfer'])->default('cash');
            $table->date('sale_date'); // gün sonu raporlaması için
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index('sale_date');
            $table->index('payment_method');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sales');
    }
};

