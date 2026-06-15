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
        Schema::create('orders', function (Blueprint $table) {
            $table->id('order_id');
            $table->string('order_number')->unique();
            $table->unsignedBigInteger('pembeli_id');
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('lapak_id');
            $table->decimal('total_harga', 10, 2);
            $table->enum('status', ['pending', 'dikonfirmasi', 'siap', 'selesai', 'dibatalkan'])->default('pending');
            $table->text('catatan_pembeli')->nullable();
            $table->text('alasan_batal')->nullable();
            $table->date('tanggal_order');
            $table->time('waktu_ambil')->nullable();
            $table->timestamps();

            // Foreign Keys
            $table->foreign('pembeli_id')->references('user_id')->on('users')->onDelete('cascade');
            $table->foreign('user_id')->references('user_id')->on('users')->onDelete('cascade');
            $table->foreign('lapak_id')->references('lapak_id')->on('lapaks')->onDelete('cascade');

            // Indexes
            $table->index('pembeli_id');
            $table->index('user_id');
            $table->index('status');
            $table->index('tanggal_order');
            $table->index('order_number');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
