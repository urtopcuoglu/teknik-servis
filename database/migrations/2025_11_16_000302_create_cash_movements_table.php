<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('cash_movements', function (Blueprint $table) {
            $table->id();
            $table->date('movement_date');
            $table->enum('type', ['in','out']); // kasaya giriş veya çıkış
            $table->decimal('amount', 12, 2);
            $table->string('category')->nullable(); // ör: "kira", "elektrik", "ödemeler", "iade"
            $table->text('description')->nullable();
            $table->timestamps();
            $table->index('movement_date');
            $table->index('type');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cash_movements');
    }
};

