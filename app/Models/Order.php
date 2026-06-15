<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Order extends Model
{
    protected $table = 'orders';
    protected $primaryKey = 'order_id';
    
    protected $fillable = [
        'order_number',
        'pembeli_id',
        'user_id',
        'lapak_id',
        'total_harga',
        'status',
        'catatan_pembeli',
        'alasan_batal',
        'payment_reference',
        'payment_status',
        'payment_method',
        'midtrans_transaction_id',
        'payment_paid_at',
        'tanggal_order',
        'waktu_ambil',
    ];

    protected $casts = [
        'total_harga' => 'decimal:2',
        'payment_paid_at' => 'datetime',
        'tanggal_order' => 'date',
        'waktu_ambil' => 'datetime:H:i',
    ];

    // Auto-generate order number
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($order) {
            if (empty($order->order_number)) {
                $order->order_number = static::generateOrderNumber();
            }
            if (empty($order->tanggal_order)) {
                $order->tanggal_order = now()->toDateString();
            }
        });
    }

    // ========== RELATIONSHIPS ==========

    /**
     * Order dari 1 pembeli
     */
    public function pembeli()
    {
        return $this->belongsTo(User::class, 'pembeli_id', 'user_id');
    }

    /**
     * Order untuk 1 pedagang
     */
    public function pedagang()
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    /**
     * Order di 1 lapak
     */
    public function lapak()
    {
        return $this->belongsTo(Lapak::class, 'lapak_id', 'lapak_id');
    }

    /**
     * Order punya banyak items
     */
    public function items()
    {
        return $this->hasMany(OrderItem::class, 'order_id', 'order_id');
    }

    /**
     * Alias untuk items (dipakai controller/view pedagang)
     */
    public function orderItems()
    {
        return $this->hasMany(OrderItem::class, 'order_id', 'order_id');
    }

    // ========== SCOPES ==========

    /**
     * Scope: Order untuk pembeli tertentu
     */
    public function scopeForPembeli($query, $userId)
    {
        return $query->where('pembeli_id', $userId);
    }

    /**
     * Scope: Order untuk pedagang tertentu
     */
    public function scopeForPedagang($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    /**
     * Scope: Filter by status
     */
    public function scopeStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Scope: Order pending
     */
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    /**
     * Scope: Order hari ini
     */
    public function scopeToday($query)
    {
        return $query->whereDate('tanggal_order', now()->toDateString());
    }

    // ========== ACCESSORS ==========

    /**
     * Format total harga
     */
    public function getTotalHargaFormatAttribute()
    {
        return 'Rp ' . number_format($this->total_harga, 0, ',', '.');
    }

    /**
     * Format tanggal Indonesia
     */
    public function getTanggalOrderFormatAttribute()
    {
        return Carbon::parse($this->tanggal_order)->locale('id')->isoFormat('D MMMM YYYY');
    }

    /**
     * Status badge color
     */
    public function getStatusColorAttribute()
    {
        return [
            'pending' => 'yellow',
            'dikonfirmasi' => 'blue',
            'siap' => 'green',
            'selesai' => 'gray',
            'dibatalkan' => 'red',
        ][$this->status] ?? 'gray';
    }

    /**
     * Status label Indonesia
     */
    public function getStatusLabelAttribute()
    {
        return [
            'pending' => 'Menunggu Konfirmasi',
            'dikonfirmasi' => 'Sedang Diproses',
            'siap' => 'Siap Diambil',
            'selesai' => 'Selesai',
            'dibatalkan' => 'Dibatalkan',
        ][$this->status] ?? $this->status;
    }

    /**
     * Status pembayaran label
     */
    public function getPaymentStatusLabelAttribute()
    {
        return [
            'pending' => 'Menunggu Pembayaran',
            'settlement' => 'Lunas',
            'capture' => 'Lunas',
            'paid' => 'Lunas',
            'deny' => 'Ditolak',
            'cancel' => 'Dibatalkan',
            'expire' => 'Kedaluwarsa',
            'refund' => 'Refund',
            'challenge' => 'Perlu Verifikasi',
        ][$this->payment_status ?? 'pending'] ?? ($this->payment_status ?? 'pending');
    }

    // ========== METHODS ==========

    /**
     * Generate order number: ORD-YYYYMMDD-XXX
     */
    public static function generateOrderNumber()
    {
        $date = now()->format('Ymd');
        $lastOrder = static::whereDate('created_at', now()->toDateString())
                          ->orderBy('order_id', 'desc')
                          ->first();
        
        $sequence = $lastOrder ? (int) substr($lastOrder->order_number, -3) + 1 : 1;
        
        return 'ORD-' . $date . '-' . str_pad($sequence, 3, '0', STR_PAD_LEFT);
    }

    /**
     * Konfirmasi pesanan (pedagang)
     */
    public function konfirmasi($waktuAmbil = null)
    {
        $this->update([
            'status' => 'dikonfirmasi',
            'waktu_ambil' => $waktuAmbil ?? now()->addMinutes(30)->format('H:i'),
        ]);
    }

    /**
     * Tandai siap diambil
     */
    public function siap()
    {
        $this->update(['status' => 'siap']);
    }

    /**
     * Tandai selesai
     */
    public function selesai()
    {
        $this->update(['status' => 'selesai']);
    }

    /**
     * Batalkan pesanan
     */
    public function batalkan($alasan = null)
    {
        // Kembalikan stok produk
        foreach ($this->items as $item) {
            $item->produk->tambahStok($item->jumlah);
        }

        $this->update([
            'status' => 'dibatalkan',
            'alasan_batal' => $alasan,
        ]);
    }

    /**
     * Cek apakah bisa dibatalkan
     */
    public function canBeCancelled()
    {
        return in_array($this->status, ['pending', 'dikonfirmasi']);
    }
}
