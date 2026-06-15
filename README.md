# TubanWeb - Sistem Manajemen PKL

Aplikasi web untuk mengelola data keuangan dan user management.

## 🚀 Fitur

-   Login dengan nomor telepon
-   Dashboard admin
-   Manajemen user
-   Pencatatan keuangan
-   Laporan keuangan

## 🛠️ Teknologi

-   Laravel 10
-   MySQL
-   Bootstrap 5
-   PHP 8.1

## 📦 Instalasi

### 1. Clone Repository

```bash
git clone https://github.com/renaldidnp/PKL.git
cd TubanWeb
```

### 2. Install Dependencies

```bash
composer install
npm install
```

### 3. Setup Environment

```bash
cp .env.example .env
php artisan key:generate
```

### 4. Setup Database

Edit file `.env`:

```
DB_DATABASE=tuban_web
DB_USERNAME=root
DB_PASSWORD=
```

Jalankan migration:

```bash
php artisan migrate --seed
```

### 5. Jalankan Aplikasi

```bash
php artisan serve
npm run dev
```

Buka browser: `http://localhost:8000`

## 👤 Default Login

**Admin:**

-   Phone: `08123456789`
-   Password: `admin123`

**User:**

-   Phone: `08987654321`
-   Password: `user123`

## 📁 Struktur Folder

```
TubanWeb/
├── app/
│   ├── Http/Controllers/
│   │   └── Admin/
│   │       ├── UserController.php
│   │       └── KeuanganController.php
│   └── Models/
├── resources/
│   └── views/
│       ├── admin/
│       └── user/
└── routes/
    └── web.php
```

## 📸 Screenshot

## 🤝 Kontribusi

Pull requests are welcome!

## 📄 License

MIT License

## 👨‍💻 Author

**Renaldi**

-   GitHub: [@renaldidnp](https://github.com/renaldidnp)
