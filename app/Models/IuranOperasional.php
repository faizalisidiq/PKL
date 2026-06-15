<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class IuranOperasional extends Model
{
    use HasFactory;

    protected $table = 'iuran_operasional';
    protected $primaryKey = 'iuran_operasional_id';

    protected $fillable = [
        'user_id',
        'rombong_id',
        'lapak_id',
        'lapak_asli_id',
        'tanggal_operasional',
        'nominal',
        'status',
        'tanggal_bayar',
        'keterangan',
        'dicatat_oleh',
        'payment_reference',
        'payment_status',
        'payment_method',
        'midtrans_transaction_id',
        'payment_paid_at',
    ];

    protected $casts = [
        'tanggal_operasional' => 'date',
        'tanggal_bayar' => 'datetime',
        'payment_paid_at' => 'datetime',
        'nominal' => 'integer',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    public function rombong()
    {
        return $this->belongsTo(rombong::class, 'rombong_id', 'rombong_id');
    }

    public function admin()
    {
        return $this->belongsTo(User::class, 'dicatat_oleh', 'user_id');
    }

    public function isPendingPayment(): bool
    {
        return $this->payment_status === 'pending' || $this->status === 'belum_bayar';
    }

    public function isPaidViaMidtrans(): bool
    {
        return in_array($this->payment_status, ['paid', 'settlement', 'capture'], true) || $this->status === 'lunas';
    }
}