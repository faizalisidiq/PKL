# 🔧 Panduan Implementasi API Wablas - PERBAIKAN

## 📋 Overview Perbaikan

Sudah dibuat **Service Wablas** baru (`app/Services/Wablas.php`) yang:
- ✅ Standardized & secure
- ✅ Consistent error handling & logging
- ✅ Tidak ada hardcoded token
- ✅ Environment-aware (skip di local)
- ✅ Proper response validation

---

## 🚀 Setup & Konfigurasi

### 1. **Set Environment Variables di `.env`**

```env
# .env
APP_ENV=production           # atau 'local' untuk development

# Wablas API Configuration
WHATSAPP_API_KEY=your_token_from_wablas_here
WHATSAPP_API_URL=https://app.wablas.com/api/send-message
WHATSAPP_WEBHOOK_SECRET=your_secret_key_if_needed
ADMIN_PHONE=628xxxxxxxxxx     # Nomor admin untuk notifikasi
```

### 2. **Verifikasi Konfigurasi**

Buka terminal dan jalankan:
```bash
php artisan tinker
```

Lalu cek di Tinker:
```php
>>> env('WHATSAPP_API_KEY')
>>> env('WHATSAPP_API_URL')
>>> env('ADMIN_PHONE')
```

Pastikan semuanya terisi, bukan `null`.

---

## 📱 Cara Menggunakan Service Wablas

### **Contoh 1: Kirim Notifikasi Biasa**
```php
<?php
use App\Services\Wablas;

// Di dalam controller atau service
$wablas = new Wablas();

$result = $wablas->send(
    phone: '628123456789',
    message: 'Halo! Ini pesan test dari PSB.',
    label: 'Test Notification'
);

if ($result['success']) {
    echo "✅ Berhasil: " . $result['message'];
} else {
    echo "❌ Gagal: " . $result['message'];
}
```

### **Contoh 2: Kirim ke Admin**
```php
use App\Services\Wablas;

$wablas = new Wablas();

$result = $wablas->sendToAdmin(
    message: 'Ada pengaduan baru yang masuk!',
    label: 'Pengaduan Alert'
);
```

### **Contoh 3: Menggunakan Dependency Injection (Recommended)**
```php
<?php
namespace App\Http\Controllers;

use App\Services\Wablas;

class SomeController extends Controller
{
    public function __construct(
        private Wablas $wablas
    ) {}

    public function sendNotification()
    {
        $result = $this->wablas->send(
            phone: '628123456789',
            message: 'Notifikasi penting!',
            label: 'Important Notification'
        );

        return response()->json($result);
    }
}
```

---

## 🔄 Update Existing Services

### **Update NotifikasiPersetujuan.php**
```php
<?php
namespace App\Services;

use App\Services\Wablas;

class NotifikasiPersetujuan
{
    public function __construct(
        private Wablas $wablas
    ) {}

    public function sendApprovalNotification(string $phone, string $userName): array
    {
        $message = "Halo *{$userName}*! 🎉\n\n"
            . "Akun Anda telah *DISETUJUI* oleh admin. ✅\n\n"
            . "Silakan login kembali untuk melanjutkan aktivitas Anda.";

        return $this->wablas->send($phone, $message, 'User Approval');
    }
}
```

### **Update WaitingListController.php**
```php
<?php
namespace App\Http\Controllers\Admin;

use App\Services\Wablas;

class WaitingListController extends Controller
{
    public function __construct(
        private Wablas $wablas
    ) {}

    public function approveAnggota($waitingListId)
    {
        // ... code untuk update waiting list ...

        // Kirim notifikasi
        $message = "Halo *{$user->name}*! 🎉\n\n"
                 . "Pengajuan Anda telah DISETUJUI!";

        $result = $this->wablas->send(
            phone: $user->no_telp,
            message: $message,
            label: 'Waiting List Approval'
        );

        // Log hasil
        if (!$result['success']) {
            \Log::warning('Pengajuan approve, tapi notifikasi WA gagal', $result);
        }

        return response()->json([
            'success' => true,
            'message' => 'Anggota berhasil disetujui'
        ]);
    }
}
```

---

## 🧪 Testing

### **Test via Browser (jika route terdaftar)**
```
GET http://localhost:8000/test-wablas?phone=628xxxxxxxxx
```

### **Test via Tinker**
```bash
php artisan tinker

# Test send
>>> $wablas = new App\Services\Wablas();
>>> $result = $wablas->send('628xxxxxxxxx', 'Test message', 'Manual Test');
>>> dd($result);

# Test send to admin
>>> $result = $wablas->sendToAdmin('Test admin notification');
>>> dd($result);
```

### **Test via Artisan Command**
```bash
php artisan tinker
>>> app(App\Services\Wablas::class)->send('628xxxxxxxxx', 'Test', 'CLI Test')
```

### **Lihat Logs**
```bash
# Real-time log
tail -f storage/logs/laravel.log

# Atau via artisan
php artisan logs
```

---

## ✅ Response Format

### **Success Response**
```json
{
    "success": true,
    "message": "Pesan berhasil dikirim",
    "data": {
        "status": 1,
        "messages": [
            {
                "id": "message_id_from_wablas",
                "phone": "628xxxxxxxxx"
            }
        ]
    },
    "timestamp": "2026-05-25T10:30:45Z"
}
```

### **Fail Response**
```json
{
    "success": false,
    "message": "Gagal mengirim pesan ke Wablas API",
    "data": {
        "http_status": 401,
        "api_response": {
            "status": 0,
            "message": "Invalid API Key"
        }
    },
    "timestamp": "2026-05-25T10:30:45Z"
}
```

---

## 🐛 Troubleshooting

### **Error: "WHATSAPP_API_KEY tidak dikonfigurasi"**
```
✅ Solusi: Tambahkan WHATSAPP_API_KEY di .env
✅ Jalankan: php artisan config:clear
```

### **Error: 401 Unauthorized**
```
❌ Penyebab: API Key tidak valid atau format salah
✅ Solusi: Verifikasi API Key dari Wablas dashboard
```

### **Error: 400 Bad Request**
```
❌ Penyebab: Format nomor atau pesan salah
✅ Solusi: 
   - Pastikan nomor format: 628xxxxxxxxx (dimulai 62, tidak ada +)
   - Pesan harus valid UTF-8
```

### **Pesan tidak terkirim tapi tidak ada error**
```
❌ Penyebab: Environment = 'local', pesan di-skip
✅ Solusi: 
   - Set APP_ENV=production di .env
   - Atau cek log: tail -f storage/logs/laravel.log
```

---

## 📝 Checklist Setup

- [ ] API Key dari Wablas sudah disiapkan
- [ ] `.env` sudah dikonfigurasi dengan benar
- [ ] `php artisan config:clear` sudah dijalankan
- [ ] Test notifikasi berhasil dikirim
- [ ] Log file bisa dilihat dan berisi info pengiriman
- [ ] Environment variables tidak terekspos di git
- [ ] `.gitignore` mencakup `.env`

---

## 📞 Support

Jika ada error:
1. Cek log: `storage/logs/laravel.log`
2. Cek konfigurasi: `php artisan tinker` → `env('WHATSAPP_API_KEY')`
3. Test via curl:
```bash
curl -X POST https://app.wablas.com/api/send-message \
  -H "Authorization: YOUR_TOKEN" \
  -d "phone=628xxxxxxxxx" \
  -d "message=test"
```

