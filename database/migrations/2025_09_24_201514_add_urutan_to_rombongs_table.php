<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('iuran_bulanan', function (Blueprint $table) {
            $table->id('iuran_id');
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('rombong_id')->nullable();
            $table->date('tanggal_sabtu'); // Tanggal sabtu yang dipilih admin
            $table->integer('nominal')->default(5000);
            $table->enum('status', ['lunas', 'belum_bayar'])->default('belum_bayar');
            $table->dateTime('tanggal_bayar')->nullable(); // Kapan admin ceklist
            $table->text('keterangan')->nullable();
            $table->unsignedBigInteger('dicatat_oleh')->nullable(); // Admin yang input
            $table->timestamps();

            // Foreign keys
            $table->foreign('user_id')->references('user_id')->on('users')->onDelete('cascade');
            $table->foreign('rombong_id')->references('rombong_id')->on('rombongs')->onDelete('set null');
            $table->foreign('dicatat_oleh')->references('user_id')->on('users')->onDelete('set null');
            
            // Index untuk performa
            $table->index('tanggal_sabtu');
            $table->index(['user_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('iuran_bulanan');
    }
};