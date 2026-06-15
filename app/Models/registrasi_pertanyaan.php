<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class registrasi_pertanyaan extends Model
{
    protected $table = 'registrasi_pertanyaans'; // ✅ Sesuaikan nama tabel
    protected $primaryKey = 'registrasi_pertanyaan_id'; // ✅ Sesuaikan primary key

    protected $fillable = [
        'user_id',
        'pertanyaan1',
        'pertanyaan1_custom',
        'pertanyaan2',
        'pertanyaan2_custom',
        'mulai_jual',
        'penjaga_stand',
        'lapak_id_pilihan',  // ✅ Tambahkan ini
    ];

    protected $casts = [
        'pertanyaan1' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    // ✅ Relasi ke lapak pilihan
    public function lapakPilihan()
    {
        return $this->belongsTo(\App\Models\Lapak::class, 'lapak_id_pilihan', 'lapak_id');
    }
}