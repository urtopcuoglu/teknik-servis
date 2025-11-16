<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('contacts', function (Blueprint $table) {
            $table->string('type')->nullable()->after('notes'); // tedarikci, musteri, diger
            $table->string('tags')->nullable()->after('type'); // virgülle ayrılmış etiketler
        });
    }

    public function down(): void
    {
        Schema::table('contacts', function (Blueprint $table) {
            $table->dropColumn(['type', 'tags']);
        });
    }
};

