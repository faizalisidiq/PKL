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
        Schema::table('lapaks', function (Blueprint $table) {
            $table->integer('kapasitas_max')->default(3);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('lapaks', function (Blueprint $table) {
            $table->dropColumn('kapasitas_max');
        });
    }
};
