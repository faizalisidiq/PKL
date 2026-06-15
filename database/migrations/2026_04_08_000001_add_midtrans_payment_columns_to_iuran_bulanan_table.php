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
        Schema::table('iuran_bulanan', function (Blueprint $table) {
            $table->string('payment_reference', 100)->nullable()->after('dicatat_oleh');
            $table->string('payment_status', 30)->nullable()->after('payment_reference');
            $table->string('payment_method', 50)->nullable()->after('payment_status');
            $table->string('midtrans_transaction_id', 100)->nullable()->after('payment_method');
            $table->dateTime('payment_paid_at')->nullable()->after('midtrans_transaction_id');

            $table->index('payment_reference');
            $table->index('payment_status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('iuran_bulanan', function (Blueprint $table) {
            $table->dropIndex(['payment_reference']);
            $table->dropIndex(['payment_status']);
            $table->dropColumn([
                'payment_reference',
                'payment_status',
                'payment_method',
                'midtrans_transaction_id',
                'payment_paid_at',
            ]);
        });
    }
};
