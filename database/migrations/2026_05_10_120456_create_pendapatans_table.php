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
        Schema::create('pendapatans', function (Blueprint $table) {
            $table->id('pendapatan_id');
            $table->unsignedBigInteger('user_id');
            $table->date('tanggal_pendapatan');
            $table->enum('jenis', ['online', 'cash', 'lainnya'])->default('cash');
            $table->decimal('nominal', 12, 2);
            $table->text('keterangan')->nullable();
            $table->timestamps();

            // Foregin Key
            $table->foreign('user_id')->references('user_id')->on('users')->onDelete('cascade');

            // Index
            $table->index('user_id');
            $table->index('tanggal_pendapatan');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pendapatans');
    }
};
