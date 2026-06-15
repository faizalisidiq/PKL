<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('iuran_operasional', function (Blueprint $table) {
            $table->id('iuran_operasional_id');
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('rombong_id')->nullable();
            $table->unsignedBigInteger('lapak_id')->nullable();
            $table->unsignedBigInteger('lapak_asli_id')->nullable();
            $table->date('tanggal_operasional');
            $table->integer('nominal')->default(3000);
            $table->enum('status', ['belum_bayar', 'lunas'])->default('belum_bayar');
            $table->dateTime('tanggal_bayar')->nullable();
            $table->text('keterangan')->nullable();
            $table->unsignedBigInteger('dicatat_oleh')->nullable();
            $table->timestamps();

            $table->foreign('user_id')->references('user_id')->on('users')->onDelete('cascade');
            $table->foreign('rombong_id')->references('rombong_id')->on('rombongs')->onDelete('set null');
            $table->foreign('lapak_id')->references('lapak_id')->on('lapaks')->onDelete('set null');
            $table->foreign('lapak_asli_id')->references('lapak_id')->on('lapaks')->onDelete('set null');
            $table->foreign('dicatat_oleh')->references('user_id')->on('users')->onDelete('set null');

            $table->index('tanggal_operasional');
            $table->index('status');
            $table->index(['user_id', 'tanggal_operasional']);
            $table->unique(['user_id', 'tanggal_operasional']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('iuran_operasional');
    }
};