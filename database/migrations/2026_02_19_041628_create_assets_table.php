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
        Schema::create('assets', function (Blueprint $table) {
            $table->string('id', 10)->primary();
            $table->string('name', 100);
            $table->string('image', 100)->nullable();

            $table->string('category_id', 10);
            $table->foreign('category_id')->references('id')->on('categories')->onDelete('restrict');

            $table->string('unit_id', 10);
            $table->foreign('unit_id')->references('id')->on('units')->onDelete('restrict');

            $table->unsignedSmallInteger('stock')->default(0);
            $table->unsignedSmallInteger('min_stock')->default(0);
            $table->text('description')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('assets');
    }
};
