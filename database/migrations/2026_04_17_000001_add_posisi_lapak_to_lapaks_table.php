<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('lapaks', function (Blueprint $table) {
            $table->text('posisi_lapak')->nullable()->after('nama_lapak');
        });
    }

    public function down(): void
    {
        Schema::table('lapaks', function (Blueprint $table) {
            $table->dropColumn('posisi_lapak');
        });
    }
};