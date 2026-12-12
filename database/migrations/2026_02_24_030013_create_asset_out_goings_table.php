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
        Schema::create('asset_out_goings', function (Blueprint $table) {
            $table->id();

            //Relasi ke tabel master
            $table->string('asset_id', 10);
            $table->string('location_id', 10);

            //Data mutasi keluar
            $table->date('date');
            $table->integer('quantity');
            $table->string('serial_number', 30)->nullable();
            $table->enum('condition', ['Baik', 'Rusak', 'Pemeliharaan']);
            $table->text('notes')->nullable();

            $table->softDeletes();
            $table->timestamps();

            //Kunci Foreign Key
            $table->foreign('asset_id')->references('id')->on('assets')->onDelete('cascade');
            $table->foreign('location_id')->references('id')->on('locations')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('asset_out_goings');
    }
};
