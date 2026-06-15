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
        Schema::create('iuran_bulanan', function (Blueprint $table) {
            $table->id('iuran_id');
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('rombong_id')->nullable();
            $table->date('tanggal_sabtu');
            $table->integer('nominal')->default(5000);
            $table->enum('status', ['belum_bayar', 'lunas'])->default('belum_bayar');
            $table->dateTime('tanggal_bayar')->nullable();
            $table->text('keterangan')->nullable();
            $table->unsignedBigInteger('dicatat_oleh')->nullable();
            $table->timestamps();

            // Foreign keys
            $table->foreign('user_id')->references('user_id')->on('users')->onDelete('cascade');
            $table->foreign('rombong_id')->references('rombong_id')->on('rombongs')->onDelete('set null');
            $table->foreign('dicatat_oleh')->references('user_id')->on('users')->onDelete('set null');

            // Indexes
            $table->index('tanggal_sabtu');
            $table->index('status');
            $table->index(['user_id', 'tanggal_sabtu']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('iuran_bulanan');
    }
};
