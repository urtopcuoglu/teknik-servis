<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('service_records', function (Blueprint $table) {
            $table->id();
            $table->string('record_number')->unique(); // Kayıt numarası (otomatik)
            $table->foreignId('customer_id')->constrained('customers')->onDelete('restrict');
            $table->string('brand'); // Marka
            $table->string('model'); // Model
            $table->text('problem_description'); // Problem açıklaması
            $table->enum('status', [
                'yeni',
                'parca_bekleniyor',
                'atolyede',
                'hazir',
                'teslim_edildi',
                'iptal'
            ])->default('yeni');
            $table->foreignId('received_by')->nullable()->constrained('users')->onDelete('set null'); // Kaydı alan personel
            $table->date('received_date'); // Kayıt tarihi
            $table->date('completed_date')->nullable(); // Tamamlanma tarihi
            $table->text('notes')->nullable(); // Notlar/Güncellemeler
            $table->decimal('cost', 10, 2)->nullable(); // Maliyet
            $table->timestamps();
            $table->softDeletes();

            $table->index('record_number');
            $table->index('customer_id');
            $table->index('status');
            $table->index('received_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('service_records');
    }
};

