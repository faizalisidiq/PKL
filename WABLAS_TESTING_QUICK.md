# 🔍 Quick Testing - API Wablas

## Test Endpoints

Tambahkan routes ini ke `routes/api.php` atau `routes/web.php`:

```php
// routes/api.php
Route::prefix('test-wablas')->group(function () {
    Route::get('/status', [App\Http\Controllers\WablasTestController::class, 'status']);
    Route::get('/config', [App\Http\Controllers\WablasTestController::class, 'config']);
    Route::post('/send', [App\Http\Controllers\WablasTestController::class, 'send']);
    Route::post('/test-admin', [App\Http\Controllers\WablasTestController::class, 'testAdmin']);
    Route::get('/logs', [App\Http\Controllers\WablasTestController::class, 'logs']);
});
```

---

## 1️⃣ Test Status Konfigurasi

```bash
GET http://localhost:8000/api/test-wablas/status
```

**Response:**
```json
{
    "api_configured": true,
    "url_configured": true,
    "admin_phone_configured": true,
    "app_environment": "production",
    "will_send_notifications": true,
    "api_url": "https://app.wablas.com/api/send-message",
    "admin_phone": "6281****62"
}
```

---

## 2️⃣ Test Lihat Konfigurasi (Admin Only)

```bash
GET http://localhost:8000/api/test-wablas/config
```

**Response:**
```json
{
    "WHATSAPP_API_KEY": "✅ SET (Hidden)",
    "WHATSAPP_API_URL": "https://app.wablas.com/api/send-message",
    "WHATSAPP_WEBHOOK_SECRET": "❌ NOT SET",
    "ADMIN_PHONE": "6281****62",
    "APP_ENV": "production",
    "Notifications will send?": "✅ YES"
}
```

---

## 3️⃣ Test Kirim Pesan

### Kirim ke Nomor Spesifik
```bash
POST http://localhost:8000/api/test-wablas/send
Content-Type: application/json

{
    "phone": "628123456789",
    "message": "Halo, ini pesan test dari API Wablas PSB!"
}
```

**Response (Success):**
```json
{
    "success": true,
    "message": "Pesan berhasil dikirim",
    "data": {
        "status": 1,
        "messages": [
            {
                "id": "1234567890",
                "phone": "628123456789"
            }
        ]
    },
    "timestamp": "2026-05-25T10:30:45Z"
}
```

### Kirim ke Admin
```bash
POST http://localhost:8000/api/test-wablas/send
Content-Type: application/json

{
    "to_admin": true,
    "message": "Pesan untuk admin"
}
```

---

## 4️⃣ Test Cepat ke Admin

```bash
POST http://localhost:8000/api/test-wablas/test-admin
```

Akan langsung mengirim pesan test ke nomor admin yang dikonfigurasi.

---

## 5️⃣ Lihat Logs Pengiriman (Admin Only)

```bash
GET http://localhost:8000/api/test-wablas/logs?lines=100
```

**Response:**
```json
{
    "total_lines": 5420,
    "showing_lines": 100,
    "logs": [
        "[2026-05-25 10:30:45] local.INFO: 📱 📤 Test Notification - Mengirim pesan...",
        "[2026-05-25 10:30:46] local.INFO: 📱 📥 Test Notification - Response dari API",
        "[2026-05-25 10:30:46] local.INFO: ✅ Test Notification - Pesan berhasil dikirim!",
        ...
    ]
}
```

---

## 🧪 Testing dengan cURL

### Test Status
```bash
curl http://localhost:8000/api/test-wablas/status
```

### Test Send Message
```bash
curl -X POST http://localhost:8000/api/test-wablas/send \
  -H "Content-Type: application/json" \
  -d '{
    "phone": "628123456789",
    "message": "Test dari cURL"
  }'
```

### Test to Admin
```bash
curl -X POST http://localhost:8000/api/test-wablas/test-admin
```

---

## 🧪 Testing dengan Postman

1. Import collection atau buat request baru
2. Set method ke POST/GET sesuai endpoint
3. Set URL: `http://localhost:8000/api/test-wablas/...`
4. Untuk POST request, set Body:
```json
{
    "phone": "628xxxxxxxxx",
    "message": "Your test message here"
}
```

---

## 📊 Log Format

Setiap pengiriman akan dicatat di `storage/logs/laravel.log` dengan format:

### Success Log
```
[2026-05-25 10:30:45] local.INFO: 📱 📤 Test Notification - Mengirim pesan... {"phone":"6281****89","message_length":50,"timestamp":"2026-05-25T10:30:45Z"}
[2026-05-25 10:30:46] local.INFO: 📱 📥 Test Notification - Response dari API {"phone":"6281****89","status_code":200,"response":{"status":1,"messages":[...]}}
[2026-05-25 10:30:46] local.INFO: ✅ Test Notification - Pesan berhasil dikirim! {"phone":"6281****89","message_id":"1234567890","wablas_status":1}
```

### Error Log
```
[2026-05-25 10:30:45] local.ERROR: ❌ Test Notification - Gagal mengirim pesan {"phone":"6281****89","status_code":401,"response":"..."}
```

---

## ✅ Checklist Pengujian

- [ ] Test status → API configured: YES
- [ ] Test send message → Response: success
- [ ] Test to admin → Message received
- [ ] Check logs → Status OK, no errors
- [ ] Environment: production (bukan local)
- [ ] API Key valid (bukan 401 error)
- [ ] Admin phone configured

---

## 🚨 Common Issues & Solutions

### Issue: 401 Unauthorized
```
❌ API Key tidak valid
✅ Update WHATSAPP_API_KEY di .env
✅ Jalankan: php artisan config:clear
```

### Issue: 400 Bad Request
```
❌ Format nomor salah (harus 628xxxxxxxxx)
✅ Pastikan nomor dimulai 62, tidak ada +, minimal 7 digit setelah 62
```

### Issue: Pesan tidak terkirim tapi success = true
```
⚠️ Kemungkinan: APP_ENV = 'local' (pesan di-skip)
✅ Set APP_ENV=production di .env untuk testing real
```

### Issue: Route not found (404)
```
❌ Route belum terdaftar di routes file
✅ Tambahkan routes dari bagian di atas ke routes/api.php
✅ Jalankan: php artisan route:clear
```

