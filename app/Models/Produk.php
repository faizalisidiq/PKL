<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Carbon\Carbon;
use App\Models\Lapak;
use App\Models\Cart;
use App\Models\OrderItem;
use App\Models\ProductReview;
use App\Models\User;

class Produk extends Model
{
    protected $table = 'produks';
    protected $primaryKey = 'produk_id';
    
    protected $fillable = [
        'user_id',
        'lapak_id',
        'nama_produk',
        'slug',
        'deskripsi',
        'harga',
        'stok',
        'satuan',
        'foto_produk',
        'kategori',
        'is_available',
    ];

    protected $casts = [
        'harga' => 'decimal:2',
        'stok' => 'integer',
        'is_available' => 'boolean',
    ];

    // Auto-generate slug saat create/update
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($produk) {
            if (empty($produk->slug)) {
                $produk->slug = Str::slug($produk->nama_produk);
                
                // Cek jika slug sudah ada, tambahkan suffix angka
                $count = static::where('slug', 'LIKE', "{$produk->slug}%")->count();
                if ($count > 0) {
                    $produk->slug = "{$produk->slug}-" . ($count + 1);
                }
            }
        });

        static::updating(function ($produk) {
            if ($produk->isDirty('nama_produk') && empty($produk->slug)) {
                $produk->slug = Str::slug($produk->nama_produk);
            }
        });
    }

    // ========== RELATIONSHIPS ==========

    /**
     * Produk dimiliki oleh 1 user (pedagang)
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    /**
     * Alias untuk user (pedagang)
     */
    public function pedagang()
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    /**
     * Produk ada di 1 lapak
     */
    public function lapak()
    {
        return $this->belongsTo(Lapak::class, 'lapak_id', 'lapak_id');
    }

    /**
     * Produk bisa ada di banyak keranjang
     */
    public function carts()
    {
        return $this->hasMany(Cart::class, 'product_id', 'produk_id');
    }

    /**
     * Produk bisa ada di banyak order items
     */
    public function orderItems()
    {
        return $this->hasMany(OrderItem::class, 'product_id', 'produk_id');
    }

    /**
     * Produk punya banyak review (optional)
     */
    public function reviews()
    {
        return $this->hasMany(ProductReview::class, 'product_id', 'produk_id');
    }

    // ========== SCOPES ==========

    /**
     * Scope: Hanya produk yang tersedia
     */
    public function scopeAvailable($query)
    {
        return $query->where('is_available', true)->where('stok', '>', 0);
    }

    /**
     * Scope: Filter by kategori
     */
    public function scopeKategori($query, $kategori)
    {
        return $query->where('kategori', $kategori);
    }

    /**
     * Scope: Filter by lapak
     */
    public function scopeLapak($query, $lapakId)
    {
        return $query->where('lapak_id', $lapakId);
    }

    /**
     * Scope: Filter by pedagang
     */
    public function scopePedagang($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    /**
     * Scope: Hanya produk dari pedagang yang hadir hari ini
     */
    public function scopePedagangBuka($query)
    {
        $tanggalTampil = $this->getTanggalAktifKehadiran()->toDateString();
        
        return $query->whereHas('user', function($q) use ($tanggalTampil) {
            $q->whereHas('kehadiran', function($kq) use ($tanggalTampil) {
                $kq->where('tanggal', $tanggalTampil)
                   ->where('status', 'masuk');
            });
        });
    }

    // ========== ACCESSORS & MUTATORS ==========

    /**
     * Format harga ke Rupiah
     */
    public function getHargaFormatAttribute()
    {
        return 'Rp ' . number_format($this->harga, 0, ',', '.');
    }

    /**
     * Get foto produk URL
     */
    public function getFotoUrlAttribute()
    {
        if ($this->foto_produk) {
            // Cek apakah file ada di public/ atau storage/
            if (file_exists(public_path($this->foto_produk))) {
                return asset($this->foto_produk);
            } else {
                return asset('storage/' . $this->foto_produk);
            }
        }
        return asset('img/no-image-product.png');
    }

    /**
     * Cek apakah stok tersedia
     */
    public function getIsInStockAttribute()
    {
        return $this->stok > 0 && $this->is_available;
    }

    /**
     * Get nama pedagang dari rombong
     */
    public function getNamaPedagangAttribute()
    {
        return $this->user->rombong->nama_jualan ?? $this->user->name;
    }

    public function getStatusTokoAttribute()
    {
        $tanggalTampil = $this->getTanggalAktifKehadiran();

        $kehadiranHariIni = null;
        if ($this->relationLoaded('user') && $this->user && $this->user->relationLoaded('kehadiran')) {
            $kehadiranHariIni = $this->user->kehadiran->first();
        }

        if (!$kehadiranHariIni) {
            $kehadiranHariIni = \App\Models\kehadiran::where('user_id', $this->user_id)
                ->whereDate('tanggal', $tanggalTampil)
                ->first();
        }

        if ($kehadiranHariIni?->status === 'masuk') {
            return 'buka';
        }

        if ($kehadiranHariIni?->status === 'libur') {
            return 'libur';
        }

        return 'belum_buka';
    }

    public function getLabelStatusTokoAttribute()
    {
        return match ($this->status_toko) {
            'buka' => 'Buka',
            'belum_buka' => 'Belum Buka',
            default => 'Libur',
        };
    }

    private function getTanggalAktifKehadiran()
    {
        $now = Carbon::now();
        $jamReset = 8;
        $menitReset = 29;

        if ($now->hour < $jamReset || ($now->hour == $jamReset && $now->minute < $menitReset)) {
            return $now->copy()->subDay()->startOfDay();
        }

        return $now->copy()->startOfDay();
    }

    /**
     * Tanggal absensi yang dipakai untuk status toko hari ini.
     * Mengikuti reset jam 08:29 supaya sama dengan dashboard kehadiran.
     */
    private function getTanggalAbsensiUntukTampilan()
    {
        return $this->getTanggalAktifKehadiran();
    }

    /**
     * Get nama lapak
     */
    public function getNamaLapakAttribute()
    {
        return $this->lapak->nama_lapak ?? '-';
    }

    /**
     * Get space yang ditempati pedagang
     */
    public function getNamaSpaceAttribute()
    {
        return $this->lapak->nama_lapak ?? 'Space belum diatur';
    }

    /**
     * Get average rating (jika ada review)
     */
    public function getAverageRatingAttribute()
    {
        return $this->reviews()->avg('rating') ?? 0;
    }

    /**
     * Get total reviews
     */
    public function getTotalReviewsAttribute()
    {
        return $this->reviews()->count();
    }

    // ========== METHODS ==========

    /**
     * Kurangi stok produk
     */
    public function kurangiStok($jumlah)
    {
        if ($this->stok >= $jumlah) {
            $this->decrement('stok', $jumlah);
            
            // Auto set is_available = false jika stok habis
            if ($this->stok == 0) {
                $this->update(['is_available' => false]);
            }
            
            return true;
        }
        return false;
    }

    /**
     * Tambah stok produk
     */
    public function tambahStok($jumlah)
    {
        $this->increment('stok', $jumlah);
        
        // Auto set is_available = true jika stok bertambah
        if ($this->stok > 0 && !$this->is_available) {
            $this->update(['is_available' => true]);
        }
        
        return true;
    }

    /**
     * Cek apakah pedagang sedang buka (hadir hari ini)
     */
    public function isPedagangBuka()
    {
        $tanggalTampil = $this->getTanggalAbsensiUntukTampilan()->toDateString();
        
        return \App\Models\kehadiran::where('user_id', $this->user_id)
            ->where('tanggal', $tanggalTampil)
            ->where('status', 'masuk')
            ->exists();
    }

    /**
     * Validasi stok mencukupi
     */
    public function cekStok($jumlah)
    {
        return $this->stok >= $jumlah && $this->is_available;
    }
}

