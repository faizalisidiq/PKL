<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class KehadiranToken extends Model
{
    protected $table = 'kehadiran_tokens';
    protected $primaryKey = 'kehadiran_token_id';
    
    protected $fillable = ['user_id', 'token', 'tanggal', 'expired_at', 'is_used'];

    protected $casts = [
        'tanggal' => 'date',
        'expired_at' => 'datetime',
        'is_used' => 'boolean'
    ];

    public static function generateToken($userId, $tanggal = null)
    {
        $tanggal = $tanggal ?? now()->format('Y-m-d');
        
        // LOG: Generate token baru
        \Log::info('Generate token baru', [
            'user_id' => $userId,
            'tanggal' => $tanggal
        ]);
        
        // Invalidate any existing tokens for this user and date
        $invalidated = static::where('user_id', $userId)
            ->where('tanggal', $tanggal)
            ->where('is_used', false)
            ->update(['is_used' => true]);
        
        if ($invalidated > 0) {
            \Log::info("Token lama di-invalidate", [
                'user_id' => $userId,
                'count' => $invalidated
            ]);
        }

        // Generate new token
        $newToken = static::create([
            'user_id' => $userId,
            'token' => bin2hex(random_bytes(32)),
            'tanggal' => $tanggal,
            'expired_at' => now()->addHours(24),
            'is_used' => false
        ]);
        
        \Log::info('Token baru berhasil dibuat', [
            'user_id' => $userId,
            'token_id' => $newToken->kehadiran_token_id,
            'expired_at' => $newToken->expired_at
        ]);
        
        return $newToken;
    }

    public static function validateToken($token)
    {
        \Log::info('Validasi token', ['token' => substr($token, 0, 10) . '...']);
        
        $tokenRecord = static::where('token', $token)
            ->where('is_used', false)
            ->where('expired_at', '>', now())
            ->first();
        
        if (!$tokenRecord) {
            // Cek kenapa token tidak valid
            $tokenExists = static::where('token', $token)->first();
            
            if (!$tokenExists) {
                \Log::warning('Token tidak ditemukan di database', [
                    'token' => substr($token, 0, 10) . '...'
                ]);
            } elseif ($tokenExists->is_used) {
                \Log::warning('Token sudah digunakan', [
                    'token_id' => $tokenExists->kehadiran_token_id,
                    'user_id' => $tokenExists->user_id,
                    'updated_at' => $tokenExists->updated_at
                ]);
            } elseif ($tokenExists->expired_at < now()) {
                \Log::warning('Token sudah expired', [
                    'token_id' => $tokenExists->kehadiran_token_id,
                    'user_id' => $tokenExists->user_id,
                    'expired_at' => $tokenExists->expired_at,
                    'now' => now()
                ]);
            }
            
            return null;
        }
        
        \Log::info('Token valid', [
            'token_id' => $tokenRecord->kehadiran_token_id,
            'user_id' => $tokenRecord->user_id
        ]);
        
        return $tokenRecord;
    }

    public function markAsUsed()
    {
        $this->update(['is_used' => true]);
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}