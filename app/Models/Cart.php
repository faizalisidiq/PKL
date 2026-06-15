<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    protected $table = 'carts';
    protected $primaryKey = 'cart_id';
    
    protected $fillable = [
        'user_id',
        'produk_id',
        'jumlah',
        'harga_satuan',
        'catatan',
        'is_selected',
    ];

    protected $casts = [
        'jumlah' => 'integer',
        'harga_satuan' => 'decimal:2',
        'is_selected' => 'boolean',
    ];

    // ========== RELATIONSHIPS ==========

    /**
     * Cart milik 1 pembeli
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    /**
     * Alias: pembeli
     */
    public function pembeli()
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    /**
     * Cart berisi 1 produk
     */
    public function product()
    {
        return $this->belongsTo(Produk::class, 'produk_id', 'produk_id');
    }

    /**
     * Alias: produk
     */
    public function produk()
    {
        return $this->belongsTo(Produk::class, 'produk_id', 'produk_id');
    }

    // ========== ACCESSORS ==========

    /**
     * Hitung subtotal (jumlah × harga_satuan)
     */
    public function getSubtotalAttribute()
    {
        return $this->jumlah * $this->harga_satuan;
    }

    /**
     * Format subtotal ke Rupiah
     */
    public function getSubtotalFormatAttribute()
    {
        return 'Rp ' . number_format($this->subtotal, 0, ',', '.');
    }

    /**
     * Info pedagang dari produk
     */
    public function getPedagangAttribute()
    {
        return $this->product->user ?? null;
    }

    // ========== SCOPES ==========

    /**
     * Scope: Cart untuk user tertentu
     */
    public function scopeForUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    /**
     * Scope: Group by pedagang
     */
    public function scopeGroupByPedagang($query)
    {
        return $query->with(['product.user.rombong.lapak'])
                     ->get()
                     ->groupBy('product.user_id');
    }

    // ========== METHODS ==========

    /**
     * Update jumlah item
     */
    public function updateJumlah($jumlah)
    {
        // Validasi stok
        if ($this->product->cekStok($jumlah)) {
            $this->update(['jumlah' => $jumlah]);
            return true;
        }
        return false;
    }

    /**
     * Cek validitas item (produk masih ada, stok cukup, pedagang buka)
     */
    public function isValid()
    {
        return $this->product 
            && $this->product->is_available 
            && $this->product->stok >= $this->jumlah
            && $this->product->isPedagangBuka();
    }
}
