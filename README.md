# Smart Scheduler & Financial Report untuk Influencer

Sistem informasi lengkap untuk membantu influencer mengelola jadwal posting, menganalisis performa, dan mengelola keuangan dengan bantuan AI.

## Fitur Utama

### 1. AI Analisis Engagement Audience
- Analisis jam aktif follower
- Analisis interaksi (likes, comments, shares)
- Deteksi tren topik yang sedang populer
- Rekomendasi waktu posting optimal per platform

### 2. Rekomendasi Waktu Posting
- Rekomendasi waktu terbaik untuk posting di setiap platform (Instagram, TikTok, YouTube, dll)
- Berdasarkan analisis AI dari data engagement historis
- Confidence score untuk setiap rekomendasi

### 3. Auto-generate Schedule
- Generate draft jadwal mingguan/bulanan secara otomatis
- Menggunakan AI untuk optimasi konsistensi posting
- Dapat disesuaikan dan di-edit setelah di-generate

### 4. Prediksi Performa Konten
- AI memprediksi performa konten sebelum diposting
- Estimasi likes, comments, reach, dan engagement rate
- Berdasarkan data historis dan jenis konten

### 5. Perbandingan Performa Campaign
- Membandingkan performa tiap campaign/brand deal
- Menentukan strategi terbaik berdasarkan ROI dan engagement
- Insight campaign mana yang paling efektif

### 6. Insight Jenis Konten
- Analisis jenis konten yang paling efektif (video pendek, reels, foto, dll)
- Rekomendasi jenis konten berdasarkan performa historis
- Breakdown performa per jenis konten

### 7. Manajemen Keuangan Otomatis
- Otomatis menghitung pemasukan dari brand deal, adsense, afiliasi, dll
- Tracking pengeluaran (equipment, software, marketing, dll)
- Breakdown income dan expense per sumber

### 8. Laporan Keuangan AI
- AI membuat laporan keuangan otomatis (income, pengeluaran, net profit)
- Breakdown per periode (weekly, monthly, yearly)
- Insight dan rekomendasi keuangan

### 9. Forecasting Pendapatan
- Memprediksi pendapatan bulan depan berdasarkan tren campaign dan engagement
- Confidence score untuk prediksi
- Breakdown per sumber pendapatan

### 10. Manajemen Jadwal & Kalender Konten
- Kalender visual untuk jadwal posting
- Filter berdasarkan platform, status, tanggal
- Reminder untuk posting yang akan datang

### 11. Manajemen Proyek & Campaign
- Organisasi campaign dalam project
- Task management untuk setiap project
- Tracking progress dan deadline

### 12. Manajemen Keuangan Dasar
- Input transaksi income dan expense
- Kategorisasi sumber pendapatan dan pengeluaran
- Dashboard ringkasan keuangan

### 13. Laporan & Dashboard
- Dashboard komprehensif dengan statistik utama
- Laporan performa konten
- Laporan keuangan dengan grafik

### 14. Notifikasi & Reminder
- Notifikasi untuk deadline posting
- Reminder untuk task dan project deadline
- Notifikasi update campaign dan performa

### 15. Manajemen Tim (Collaboration Tools)
- Buat dan kelola team
- Assign member dengan role (member, editor, manager)
- Collaboration pada project dan task

## Teknologi yang Digunakan

### Backend
- **Laravel 12** - PHP Framework
- **SQLite** - Database (dapat diganti dengan MySQL/PostgreSQL)
- **Python Flask** - AI Service dengan scikit-learn

### Frontend
- **Blade Templates** - Laravel templating engine
- **Bootstrap 5** - CSS Framework
- **Font Awesome** - Icons
- **JavaScript** - Interaktivitas

### AI/ML
- **scikit-learn** - Machine Learning library
- **pandas** - Data analysis
- **numpy** - Numerical computing

## Instalasi

### Prerequisites
- PHP 8.2+
- Composer
- Python 3.8+
- pip

### Setup Laravel

1. Install dependencies:
```bash
composer install
```

2. Setup environment:
```bash
cp .env.example .env
php artisan key:generate
```

3. Run migrations:
```bash
php artisan migrate
```

4. Seed initial data:
```bash
php artisan db:seed
```

5. Start Laravel server:
```bash
php artisan serve
```

### Setup AI Service

1. Install Python dependencies:
```bash
cd "Smartscheduler - Copy"
pip install -r requirements.txt
```

2. Start AI service:
```bash
python ai_service.py
```

AI service akan berjalan di `http://localhost:5000`

## Struktur Database

### Tabel Utama
- `users` - Data user/influencer
- `platforms` - Platform sosial media (Instagram, TikTok, dll)
- `content_types` - Jenis konten (Video, Reels, Foto, dll)
- `audience_engagements` - Data engagement audience
- `posts` - Post yang dijadwalkan/diposting
- `schedules` - Jadwal mingguan/bulanan
- `campaigns` - Campaign/brand deal
- `financial_transactions` - Transaksi keuangan
- `financial_reports` - Laporan keuangan
- `teams` - Team untuk collaboration
- `team_members` - Member dalam team
- `projects` - Project untuk campaign
- `tasks` - Task dalam project
- `notifications` - Notifikasi dan reminder

## API Endpoints (AI Service)

### Engagement Analysis
- `POST /analyze_engagement` - Analisis engagement audience

### Posting Recommendations
- `POST /recommend_posting_times` - Rekomendasi waktu posting

### Schedule Generation
- `POST /generate_schedule` - Generate jadwal otomatis

### Performance Prediction
- `POST /predict_performance` - Prediksi performa konten

### Campaign Comparison
- `POST /compare_campaigns` - Bandingkan performa campaign

### Content Insights
- `POST /content_insights` - Insight jenis konten efektif

### Financial Forecasting
- `POST /forecast_revenue` - Prediksi pendapatan
- `POST /generate_financial_report` - Generate laporan keuangan

## Penggunaan

1. **Login/Register** - Buat akun atau login
2. **Dashboard** - Lihat ringkasan performa dan statistik
3. **Scheduling** - Generate jadwal posting dengan AI
4. **Posts** - Kelola dan buat post baru dengan prediksi performa
5. **Campaigns** - Buat dan kelola campaign, bandingkan performa
6. **Analytics** - Lihat insight konten dan engagement
7. **Financial** - Kelola keuangan dan generate laporan
8. **Projects** - Organisasi campaign dalam project dengan task management
9. **Teams** - Buat team dan collaborate
10. **Notifications** - Lihat notifikasi dan reminder

## Catatan Penting

- Pastikan AI service berjalan sebelum menggunakan fitur AI
- Database menggunakan SQLite secara default, dapat diganti di `.env`
- Untuk production, gunakan database yang lebih robust (MySQL/PostgreSQL)
- AI predictions menggunakan data historis, semakin banyak data semakin akurat

## Kontribusi

Silakan buat issue atau pull request untuk improvement.

## License

MIT License
