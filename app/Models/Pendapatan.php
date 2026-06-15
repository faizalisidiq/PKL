<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pendapatan extends Model
{
    protected $table = 'pendapatans';
    protected $primaryKey = 'pendapatan_id';

    protected $fillable = [
        'user_id',
        'tanggal_pendapatan',
        'jenis',
        'nominal',
        'keterangan',
    ];

    protected $casts = [
        'tanggal_pendapatan' => 'date',
        'nominal' => 'decimal:2',
    ];

    // Relasi ke User (pedagang)
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }
}
