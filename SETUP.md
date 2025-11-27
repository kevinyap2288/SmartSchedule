# Setup Instructions

## File .env Configuration

Buat file `.env` di root directory dengan konfigurasi berikut:

```env
APP_NAME="Smart Scheduler"
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_TIMEZONE=UTC
APP_URL=http://localhost:8000
APP_LOCALE=en
APP_FALLBACK_LOCALE=en
APP_FAKER_LOCALE=en_US

APP_MAINTENANCE_DRIVER=file
APP_MAINTENANCE_STORE=database

BCRYPT_ROUNDS=12

LOG_CHANNEL=stack
LOG_STACK=single
LOG_DEPRECATIONS_CHANNEL=null
LOG_LEVEL=debug

DB_CONNECTION=sqlite
DB_DATABASE=database/database.sqlite

SESSION_DRIVER=database
SESSION_LIFETIME=120
SESSION_ENCRYPT=false
SESSION_PATH=/
SESSION_DOMAIN=null

BROADCAST_CONNECTION=log
FILESYSTEM_DISK=local
QUEUE_CONNECTION=database

CACHE_STORE=database
CACHE_PREFIX=

MAIL_MAILER=log
MAIL_HOST=127.0.0.1
MAIL_PORT=2525
MAIL_USERNAME=null
MAIL_PASSWORD=null
MAIL_ENCRYPTION=null
MAIL_FROM_ADDRESS="hello@example.com"
MAIL_FROM_NAME="${APP_NAME}"

# AI Service Configuration
AI_SERVICE_URL=http://localhost:5000

# Open Router API (untuk Chatbot AI)
OPEN_ROUTER_API_KEY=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
```

## Setup Steps

1. **Copy .env file:**
   ```bash
   cp SETUP.md .env
   # Lalu edit .env dan paste konfigurasi di atas
   ```

2. **Generate Application Key:**
   ```bash
   php artisan key:generate
   ```

3. **Install PHP Dependencies:**
   ```bash
   composer install
   ```

4. **Run Migrations:**
   ```bash
   php artisan migrate
   ```

5. **Seed Database:**
   ```bash
   php artisan db:seed
   ```

6. **Install Python Dependencies:**
   ```bash
   pip install -r requirements.txt
   ```

7. **Start AI Service:**
   ```bash
   python ai_service.py
   ```
   (Jalankan di terminal terpisah, akan berjalan di http://localhost:5000)

8. **Start Laravel Server:**
   ```bash
   php artisan serve
   ```
   (Aplikasi akan berjalan di http://localhost:8000)

## Catatan Penting

- Pastikan AI service berjalan sebelum menggunakan fitur AI
- Database menggunakan SQLite secara default
- Untuk production, ubah `APP_ENV=production` dan `APP_DEBUG=false`
- Pastikan folder `storage` dan `bootstrap/cache` memiliki permission write

