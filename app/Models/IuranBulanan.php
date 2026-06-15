<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class IuranBulanan extends Model
{
    use HasFactory;

    protected $table = 'iuran_bulanan';
    protected $primaryKey = 'iuran_id';

    protected $fillable = [
        'user_id',
        'rombong_id',
        'tanggal_sabtu',
        'nominal',
        'status',
        'tanggal_bayar',
        'keterangan',
        'dicatat_oleh',
        'payment_reference',
        'payment_status',
        'payment_method',
        'midtrans_transaction_id',
        'payment_paid_at'
    ];

    protected $casts = [
        'tanggal_sabtu' => 'date',
        'tanggal_bayar' => 'datetime',
        'payment_paid_at' => 'datetime',
        'nominal' => 'integer'
    ];

    // Relasi ke User (anggota yang bayar iuran)
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    // Relasi ke Rombong
    public function rombong()
    {
        return $this->belongsTo(rombong::class, 'rombong_id', 'rombong_id');
    }

    // Relasi ke Admin yang mencatat
    public function admin()
    {
        return $this->belongsTo(User::class, 'dicatat_oleh', 'user_id');
    }

    // Scope untuk filter status
    public function scopeBelumBayar($query)
    {
        return $query->where('status', 'belum_bayar');
    }

    public function scopeLunas($query)
    {
        return $query->where('status', 'lunas');
    }

    // Scope untuk filter tanggal
    public function scopeBulanIni($query)
    {
        return $query->whereMonth('tanggal_sabtu', now()->month)
                    ->whereYear('tanggal_sabtu', now()->year);
    }

    // Helper method
    public function isLunas()
    {
        return $this->status === 'lunas';
    }

    public function isBelumBayar()
    {
        return $this->status === 'belum_bayar';
    }

    public function isPendingPayment(): bool
    {
        return $this->payment_status === 'pending';
    }

    public function isPaidViaMidtrans(): bool
    {
        return in_array($this->payment_status, ['paid', 'settlement', 'capture'], true) || $this->status === 'lunas';
    }
}