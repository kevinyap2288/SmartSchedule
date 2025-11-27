# Kredensial Login Default

Setelah menjalankan seeder, gunakan kredensial berikut untuk login:

## 👤 Admin
- **Email:** `admin@smartscheduler.com`
- **Password:** `admin123`
- **Role:** Admin (akses penuh, bisa manage users)

## 👤 User/Influencer
- **Email:** `user@smartscheduler.com`
- **Password:** `user123`
- **Role:** Influencer (user biasa)

## 👤 Manager
- **Email:** `manager@smartscheduler.com`
- **Password:** `manager123`
- **Role:** Manager

## Cara Menjalankan Seeder

### Opsi 1: Menggunakan Seeder (Recommended)
```bash
# Jalankan semua seeder (termasuk user)
php artisan db:seed

# Atau jalankan seeder khusus user saja
php artisan db:seed --class=UserSeeder
```

### Opsi 2: Menggunakan Artisan Command
```bash
# Jalankan command khusus untuk membuat default users
php artisan users:create-default
```

### Opsi 3: Reset Database dan Seed Ulang
```bash
# Hapus semua data dan buat ulang (HATI-HATI: akan menghapus semua data!)
php artisan migrate:fresh --seed
```

## Troubleshooting

Jika masih tidak bisa login:

1. **Pastikan seeder sudah dijalankan:**
   ```bash
   php artisan db:seed --class=UserSeeder
   ```

2. **Cek apakah user sudah dibuat:**
   ```bash
   php artisan tinker
   # Lalu ketik:
   User::all();
   ```

3. **Reset password manual (jika perlu):**
   ```bash
   php artisan tinker
   # Lalu ketik:
   $user = User::where('email', 'admin@smartscheduler.com')->first();
   $user->password = Hash::make('admin123');
   $user->save();
   ```

## Catatan Keamanan

⚠️ **PENTING:** Ganti password default setelah pertama kali login untuk keamanan!

Untuk production, pastikan untuk:
1. Mengganti semua password default
2. Menggunakan password yang kuat
3. Menghapus atau mengubah email default jika diperlukan

