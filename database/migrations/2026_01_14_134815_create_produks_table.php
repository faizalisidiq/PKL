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
        Schema::create('produks', function (Blueprint $table) {
            $table->id('produk_id');
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('lapak_id');
            $table->string('nama_produk');
            $table->string('slug')->unique()->nullable();
            $table->text('deskripsi')->nullable();
            $table->decimal('harga', 10, 2);
            $table->integer('stok')->default(0);
            $table->string('satuan')->default('porsi');
            $table->string('foto_produk')->nullable();
            $table->enum('kategori', ['makanan', 'minuman', 'snack', 'lainnya'])->default('makanan');
            $table->boolean('is_available')->default(true);
            $table->timestamps();

            // Foreign Keys
            $table->foreign('user_id')->references('user_id')->on('users')->onDelete('cascade');
            $table->foreign('lapak_id')->references('lapak_id')->on('lapaks')->onDelete('cascade');

            // Indexes
            $table->index('user_id');
            $table->index('lapak_id');
            $table->index('kategori');
            $table->index('is_available');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('produks');
    }
};
