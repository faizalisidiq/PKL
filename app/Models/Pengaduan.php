<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class Pengaduan extends Model
{
    protected $table = 'pengaduans';
    protected $primaryKey = 'pengaduan_id';

    protected $fillable = [
        'user_id',
        'lapak_id',
        'rombong_id',
        'kategori',
        'judul',
        'deskripsi',
        'lampiran',
        'status',
        'respon_admin',
        'admin_id',
        'respon_at',
    ];

    protected $casts = [
        'respon_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    public function admin()
    {
        return $this->belongsTo(User::class, 'admin_id', 'user_id');
    }

    public function lapak()
    {
        return $this->belongsTo(Lapak::class, 'lapak_id', 'lapak_id');
    }

    public function rombong()
    {
        return $this->belongsTo(Rombong::class, 'rombong_id', 'rombong_id');
    }

    public function scopeTerbaru($query)
    {
        return $query->orderByDesc('created_at');
    }

    public function getStatusLabelAttribute(): string
    {
        return [
            'baru' => 'Baru',
            'diproses' => 'Diproses',
            'menunggu_info' => 'Menunggu Info',
            'selesai' => 'Selesai',
            'ditolak' => 'Ditolak',
        ][$this->status] ?? ucfirst((string) $this->status);
    }

    public function getStatusBadgeColorAttribute(): string
    {
        return [
            'baru' => 'bg-sky-100 text-sky-700',
            'diproses' => 'bg-amber-100 text-amber-700',
            'menunggu_info' => 'bg-violet-100 text-violet-700',
            'selesai' => 'bg-emerald-100 text-emerald-700',
            'ditolak' => 'bg-rose-100 text-rose-700',
        ][$this->status] ?? 'bg-slate-100 text-slate-700';
    }

    public function getResponAtFormatAttribute(): string
    {
        if (!$this->respon_at) {
            return '-';
        }

        return Carbon::parse($this->respon_at)->locale('id')->isoFormat('D MMMM YYYY, HH:mm');
    }
}