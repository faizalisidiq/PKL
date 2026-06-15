<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    protected $table = 'order_items';
    protected $primaryKey = 'order_item_id';
    
    protected $fillable = [
        'order_id',
        'produk_id',
        'nama_produk',
        'harga_satuan',
        'jumlah',
        'subtotal',
        'catatan',
    ];

    protected $casts = [
        'harga_satuan' => 'decimal:2',
        'subtotal' => 'decimal:2',
        'jumlah' => 'integer',
    ];

    // Auto-calculate subtotal
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($item) {
            $item->subtotal = $item->jumlah * $item->harga_satuan;
        });

        static::updating(function ($item) {
            if ($item->isDirty(['jumlah', 'harga_satuan'])) {
                $item->subtotal = $item->jumlah * $item->harga_satuan;
            }
        });
    }

    // ========== RELATIONSHIPS ==========

    /**
     * Item milik 1 order
     */
    public function order()
    {
        return $this->belongsTo(Order::class, 'order_id', 'order_id');
    }

    /**
     * Item adalah 1 produk (bisa null jika produk dihapus)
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
     * Format harga satuan
     */
    public function getHargaSatuanFormatAttribute()
    {
        return 'Rp ' . number_format($this->harga_satuan, 0, ',', '.');
    }

    /**
     * Format subtotal
     */
    public function getSubtotalFormatAttribute()
    {
        return 'Rp ' . number_format($this->subtotal, 0, ',', '.');
    }

    /**
     * Get foto produk (jika masih ada)
     */
    public function getFotoProdukAttribute()
    {
        return $this->product ? $this->product->foto_url : asset('img/no-image-product.png');
    }
}
