<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('suppliers', function (Blueprint $table) {
            $table->string('id', 10)->primary(); 
            $table->string('name', 100);
            $table->string('telephone', 15)->nullable();
            $table->text('address')->nullable(); // Pakai text biar alamat panjang bisa masuk
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('suppliers');
    }
};