<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengaduans', function (Blueprint $table) {
            $table->bigIncrements('pengaduan_id');
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('lapak_id')->nullable();
            $table->unsignedBigInteger('rombong_id')->nullable();
            $table->string('kategori', 50);
            $table->string('judul');
            $table->text('deskripsi');
            $table->string('lampiran')->nullable();
            $table->string('status', 30)->default('baru');
            $table->text('respon_admin')->nullable();
            $table->unsignedBigInteger('admin_id')->nullable();
            $table->timestamp('respon_at')->nullable();
            $table->timestamps();

            $table->foreign('user_id')->references('user_id')->on('users')->cascadeOnDelete();
            $table->foreign('lapak_id')->references('lapak_id')->on('lapaks')->nullOnDelete();
            $table->foreign('rombong_id')->references('rombong_id')->on('rombongs')->nullOnDelete();
            $table->foreign('admin_id')->references('user_id')->on('users')->nullOnDelete();

            $table->index(['status', 'kategori']);
            $table->index(['user_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengaduans');
    }
};