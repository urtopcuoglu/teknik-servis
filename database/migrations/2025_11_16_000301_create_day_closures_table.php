<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('day_closures', function (Blueprint $table) {
            $table->id();
            $table->date('date')->unique();
            $table->decimal('total_sales', 12, 2)->default(0); // o gün satılan toplam tutar
            $table->decimal('total_cash', 12, 2)->default(0); // nakit
            $table->decimal('total_card', 12, 2)->default(0); // kart
            $table->decimal('total_transfer', 12, 2)->default(0); // havale/eft
            $table->decimal('total_payments', 12, 2)->default(0); // gider/ödemeler
            $table->decimal('net_amount', 12, 2)->default(0); // total_sales - total_payments
            $table->timestamps();
            $table->index('date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('day_closures');
    }
};

