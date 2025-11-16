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
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Kategori adı (Bilgisayar, RAM, HDD vs.)
            $table->string('slug')->unique(); // URL-friendly slug
            $table->text('description')->nullable(); // Açıklama
            $table->foreignId('parent_id')->nullable()->constrained('categories')->onDelete('cascade'); // Hiyerarşik yapı
            $table->integer('order')->default(0); // Sıralama
            $table->boolean('is_active')->default(true); // Aktif/Pasif
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};
