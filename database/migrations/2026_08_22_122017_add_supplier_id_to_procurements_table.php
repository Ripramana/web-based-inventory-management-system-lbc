<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // 1. Buang dulu kolom yang gagal bikin relasi tadi (kalau nyangkut)
        if (Schema::hasColumn('procurements', 'supplier_id')) {
            Schema::table('procurements', function (Blueprint $table) {
                $table->dropColumn('supplier_id');
            });
        }

        // 2. Bikin ulang dengan tipe varchar(10) biar kembar identik sama id supplier!
        Schema::table('procurements', function (Blueprint $table) {
            $table->string('supplier_id', 10)->nullable()->after('item_name');
            $table->foreign('supplier_id')->references('id')->on('suppliers')->onDelete('set null');
        });
    }

    public function down()
    {
        Schema::table('procurements', function (Blueprint $table) {
            $table->dropForeign(['supplier_id']);
            $table->dropColumn('supplier_id');
        });
    }
};