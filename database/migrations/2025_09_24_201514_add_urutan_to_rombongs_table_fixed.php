<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('rombongs', function (Blueprint $table) {
            if (!Schema::hasColumn('rombongs', 'urutan')) {
                $table->integer('urutan')->nullable()->after('lapak_id');
            }
        });
    }

    public function down(): void
    {
        Schema::table('rombongs', function (Blueprint $table) {
            if (Schema::hasColumn('rombongs', 'urutan')) {
                $table->dropColumn('urutan');
            }
        });
    }
};
