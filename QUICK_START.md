# Quick Start Guide

## Setup Awal

### 1. Install Dependencies
```bash
composer install
```

### 2. Setup Environment
```bash
# Copy file .env (jika belum ada)
# Edit .env dan set konfigurasi yang diperlukan
php artisan key:generate
```

### 3. Setup Database
```bash
# Jalankan migration
php artisan migrate

# Buat user default (PENTING!)
php artisan db:seed --class=UserSeeder
```

### 4. Start Server
```bash
php artisan serve
```

## Login

Setelah menjalankan seeder, gunakan kredensial berikut:

### Admin
- **Email:** `admin@smartscheduler.com`
- **Password:** `admin123`

### User
- **Email:** `user@smartscheduler.com`
- **Password:** `user123`

### Manager
- **Email:** `manager@smartscheduler.com`
- **Password:** `manager123`

## Troubleshooting Login

Jika tidak bisa login, coba langkah berikut:

### 1. Pastikan Seeder Sudah Dijalankan
```bash
php artisan db:seed --class=UserSeeder
```

### 2. Reset Password Manual (jika perlu)
Buka terminal dan jalankan:
```bash
php artisan tinker
```

Lalu ketik:
```php
use App\Models\User;
use Illuminate\Support\Facades\Hash;

$admin = User::where('email', 'admin@smartscheduler.com')->first();
if ($admin) {
    $admin->password = Hash::make('admin123');
    $admin->save();
    echo "Password reset berhasil!";
} else {
    echo "User tidak ditemukan!";
}
```

### 3. Cek User yang Ada
```bash
php artisan tinker
```
Lalu ketik:
```php
use App\Models\User;
User::all(['id', 'name', 'email', 'role']);
```

### 4. Buat User Baru Manual
```bash
php artisan tinker
```
Lalu ketik:
```php
use App\Models\User;
use Illuminate\Support\Facades\Hash;

User::create([
    'name' => 'Admin',
    'email' => 'admin@smartscheduler.com',
    'password' => Hash::make('admin123'),
    'role' => 'admin',
    'email_verified_at' => now(),
]);
```

## Catatan Penting

1. **Password di-hash dengan Hash::make()** - jangan lupa ini saat membuat user manual
2. **Email harus unik** - pastikan tidak ada duplikat
3. **Role harus:** `admin`, `influencer`, atau `manager`
4. **Ganti password default** setelah login pertama untuk keamanan

## Fitur yang Tersedia

- ✅ Dashboard dengan statistik
- ✅ Scheduling & AI Recommendations
- ✅ Posts Management dengan prediksi performa
- ✅ Campaigns & Analysis
- ✅ Analytics & Insights
- ✅ Financial Reports
- ✅ Projects & Tasks
- ✅ Teams & Collaboration
- ✅ Chatbot AI (dengan Open Router API)
- ✅ Notifications & Reminders

Selamat menggunakan Smart Scheduler! 🚀

