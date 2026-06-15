<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('registrasi_pertanyaans', function (Blueprint $table) {
            // Menyimpan lapak yang dipilih user saat registrasi
            $table->unsignedBigInteger('lapak_id_pilihan')->nullable()->after('penjaga_stand');
            
            $table->foreign('lapak_id_pilihan')
                  ->references('lapak_id')
                  ->on('lapaks')
                  ->onDelete('set null');
        });
    }

    public function down()
    {
        Schema::table('registrasi_pertanyaans', function (Blueprint $table) {
            $table->dropForeign(['lapak_id_pilihan']);
            $table->dropColumn('lapak_id_pilihan');
        });
    }
};