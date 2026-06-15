<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('rombongs', function (Blueprint $table) {
            // Menyimpan lapak asli/tetap dari user
            $table->unsignedBigInteger('lapak_asli_id')->nullable()->after('lapak_id');
            
            $table->foreign('lapak_asli_id')
                  ->references('lapak_id')
                  ->on('lapaks')
                  ->onDelete('set null');
        });
    }

    public function down()
    {
        Schema::table('rombongs', function (Blueprint $table) {
            $table->dropForeign(['lapak_asli_id']);
            $table->dropColumn('lapak_asli_id');
        });
    }
};