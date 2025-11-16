<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('staff', function (Blueprint $table) {
            $table->id();
            $table->string('first_name');
            $table->string('last_name');
            $table->string('national_id', 11)->unique(); // TC Kimlik No (11 hane)
            $table->string('phone')->nullable();
            $table->text('address')->nullable();
            $table->string('duty'); // Görev/Unvan
            $table->timestamps();

            $table->index(['first_name', 'last_name']);
            $table->index('duty');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('staff');
    }
};

