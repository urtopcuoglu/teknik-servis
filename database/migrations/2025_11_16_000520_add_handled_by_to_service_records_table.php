<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('service_records', function (Blueprint $table) {
            $table->foreignId('handled_by')->nullable()->after('received_by')->constrained('users')->nullOnDelete();
            $table->index('handled_by');
        });
    }

    public function down(): void
    {
        Schema::table('service_records', function (Blueprint $table) {
            $table->dropConstrainedForeignId('handled_by');
        });
    }
};

