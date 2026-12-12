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
        Schema::create('asset_histories', function (Blueprint $table) {
            $table->id();

            //FK ke tabel aset keluar
            $table->foreignId('asset_out_goings_id')->constrained('asset_out_goings')->onDelete('cascade');

            //FK ke tabel user
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('set null');

            //Kolom JSON untuk menyimpan rekam medis data
            $table->json('old_values');
            $table->json('new_values');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('asset_histories');
    }
};
