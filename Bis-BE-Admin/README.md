# 🚌 Sistem Tracking Bus

Sistem tracking bus yang komprehensif untuk manajemen dan monitoring operasional bus dengan fitur real-time tracking, WhatsApp integration, dan chatbot.

## 🎯 Fitur Utama

### 1. **Real-time GPS Tracking**
- Tracking lokasi bus secara real-time
- Monitoring pergerakan kendaraan
- Update lokasi driver otomatis
- Peta interaktif untuk tracking

### 2. **Manajemen Bus & Driver**
- Data master bus dan sopir
- Import data driver dari Excel
- Manajemen informasi kendaraan
- Assignment driver ke bus

### 3. **Sistem Rute & Halte**
- Manajemen rute bus
- Data halte bus
- Perencanaan perjalanan
- Monitoring rute aktif

### 4. **Monitoring & Pelanggaran**
- Deteksi pelanggaran driver
- Alert sistem untuk pelanggaran
- Tracking status kendaraan
- Zona terbatas monitoring

### 5. **WhatsApp Integration & Chatbot**
- Integrasi WhatsApp Business API
- Chatbot untuk informasi bus
- Notifikasi real-time
- QR code authentication
- Auto-response system

### 6. **Dashboard Admin**
- Interface admin dengan AdminLTE theme
- Statistik dan laporan real-time
- Monitoring sistem
- Grafik performa

### 7. **Import/Export Excel**
- Import data driver massal
- Export laporan ke Excel
- Template standar
- Validasi data otomatis

### 8. **Sistem Notifikasi**
- Alert pelanggaran driver
- Update status bus
- Peringatan sistem
- Broadcasting ke driver

## 🛠️ Teknologi yang Digunakan

### Backend (Laravel)
- PHP 8.x
- Laravel Framework
- MySQL/PostgreSQL/SQLite
- Real-time events dengan broadcasting
- WhatsApp API integration

### Frontend Admin (React)
- React 18
- TypeScript
- Tailwind CSS
- AdminLTE theme
- Chart.js untuk grafik

## 📊 Struktur Data Utama

- **Bus** - Data kendaraan
- **Sopir** - Data driver
- **Tracking** - GPS tracking
- **Violation** - Data pelanggaran
- **BusStop** - Data halte
- **RestrictedZone** - Zona terbatas
- **ChatBot** - Data chatbot
- **StopReason** - Alasan berhenti lama

## 🚀 Instalasi

### Prerequisites
- PHP 8.1 atau lebih tinggi
- Composer
- MySQL/PostgreSQL
- Node.js (untuk frontend)

### 1. Clone Repository
```bash
git clone <repository-url>
cd Bis-BE
```

### 2. Install Dependencies
```bash
composer install
```

### 3. Setup Environment
```bash
cp .env.example .env
# Edit .env file dengan konfigurasi database Anda
```

### 4. Setup Database
```bash
# Jalankan script setup otomatis
./setup-database.sh

# Atau manual:
php artisan key:generate
php artisan migrate
php artisan db:seed
```

### 5. Run Server
```bash
php artisan serve
```

## 📡 API Endpoints

### Bus Management
- `GET /api/bus` - List semua bus
- `POST /api/bus` - Buat bus baru
- `GET /api/bus/{id}` - Detail bus
- `PUT /api/bus/{id}` - Update bus
- `DELETE /api/bus/{id}` - Hapus bus
- `GET /api/bus/{id}/location` - Lokasi bus
- `GET /api/bus/active/list` - Bus aktif

### Driver Management
- `GET /api/sopir` - List semua sopir
- `POST /api/sopir` - Buat sopir baru
- `GET /api/sopir/{id}` - Detail sopir
- `PUT /api/sopir/{id}` - Update sopir
- `DELETE /api/sopir/{id}` - Hapus sopir
- `GET /api/sopir/active/list` - Sopir aktif

### GPS Tracking
- `GET /api/tracking` - List tracking data
- `POST /api/tracking/update-location` - Update lokasi
- `GET /api/tracking/active-buses` - Bus aktif
- `GET /api/tracking/statistics` - Statistik tracking
- `GET /api/tracking/nearby` - Bus terdekat

### Violations
- `GET /api/violations` - List pelanggaran
- `POST /api/violations` - Buat pelanggaran
- `GET /api/violations/{id}` - Detail pelanggaran
- `PUT /api/violations/{id}` - Update pelanggaran
- `POST /api/violations/{id}/verify` - Verifikasi pelanggaran
- `POST /api/violations/{id}/reject` - Tolak pelanggaran

### WhatsApp Integration
- `POST /api/whatsapp/send-message` - Kirim pesan
- `POST /api/whatsapp/send-stop-reason` - Kirim alasan berhenti
- `POST /api/whatsapp/send-violation-alert` - Kirim alert pelanggaran
- `POST /api/whatsapp/send-broadcast` - Broadcast ke semua driver
- `POST /api/whatsapp/webhook` - Webhook untuk pesan masuk
- `GET /api/whatsapp/message-history` - Riwayat pesan
- `GET /api/whatsapp/stop-reasons` - Daftar alasan berhenti
- `GET /api/whatsapp/qr-code` - QR code untuk koneksi

### Statistics
- `GET /api/statistics/dashboard` - Statistik dashboard
- `GET /api/statistics/buses` - Statistik bus
- `GET /api/statistics/drivers` - Statistik driver
- `GET /api/statistics/violations` - Statistik pelanggaran
- `GET /api/statistics/tracking` - Statistik tracking

## 🤖 WhatsApp Chatbot

### Menu Utama
- `MENU` - Tampilkan menu utama
- `STATUS` - Cek status bus
- `TRACK` - Lacak posisi bus
- `PELANGGARAN` - Lihat pelanggaran
- `ALASAN` - Daftar alasan berhenti

### Contoh Penggunaan
```
User: MENU
Bot: 🚌 SELAMAT DATANG DI BIS CHATBOT
     Silakan pilih menu:
     1️⃣ STATUS - Cek status bus
     2️⃣ TRACK - Lacak posisi bus
     3️⃣ PELANGGARAN - Lihat pelanggaran
     4️⃣ ALASAN - Daftar alasan berhenti

User: STATUS
Bot: 🚌 STATUS BUS SAAT INI
     Total Bus: 6
     Bus Aktif: 5
     • BUS001 - Beroperasi
     • BUS002 - Beroperasi
```

## 📋 Alasan Berhenti Lama

Sistem menyediakan daftar alasan berhenti lama yang terorganisir:

### Teknis
- Mesin Bermasalah
- Ban Pecah
- Rem Bermasalah
- AC Rusak
- Baterai Lemah

### Operasional
- Istirahat Sopir
- Makan Siang
- Bensin Habis
- Cuaca Buruk
- Jalan Macet

### Darurat
- Kecelakaan
- Penumpang Sakit
- Kebakaran
- Pencurian

### Lainnya
- Menunggu Penumpang
- Pemeriksaan Polisi
- Pemadaman Listrik
- Protes/Demo

## 🔧 Konfigurasi

### Database
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=bis_db
DB_USERNAME=root
DB_PASSWORD=
```

### WhatsApp
```env
WHATSAPP_SESSION_PATH=storage/whatsapp-sessions
WHATSAPP_QR_CODE_PATH=storage/whatsapp-qr
WHATSAPP_ADMIN_1=+6281234567890
WHATSAPP_ADMIN_2=+6281234567891
```

### GPS Tracking
```env
GPS_TRACKING_ENABLED=true
GPS_UPDATE_INTERVAL=30
GPS_VIOLATION_DETECTION_ENABLED=true
```

## 📊 Data Testing

Sistem sudah dilengkapi dengan data testing:
- 6 Bus dengan berbagai status
- 8 Sopir dengan data lengkap
- 5 Rute bus
- 14 Halte bus
- 20+ Alasan berhenti lama
- Data pelanggaran sample

## 🚀 Deployment

### Production
1. Update `.env` dengan konfigurasi production
2. Run `composer install --no-dev --optimize-autoloader`
3. Run `php artisan config:cache`
4. Run `php artisan route:cache`
5. Run `php artisan view:cache`

### Docker
```bash
docker-compose up -d
```

## 📝 Changelog

### v1.0.0
- ✅ Setup database dan migration
- ✅ Model dan relationship
- ✅ API endpoints lengkap
- ✅ WhatsApp integration
- ✅ Chatbot system
- ✅ GPS tracking service
- ✅ Violation detection
- ✅ Stop reasons management
- ✅ Data testing dan seeder

## 🤝 Kontribusi

1. Fork repository
2. Buat feature branch
3. Commit perubahan
4. Push ke branch
5. Buat Pull Request

## 📄 Lisensi

MIT License

## 📞 Support

- Email: support@bis-monitoring.com
- Phone: 0804-1-500-500
- Documentation: [Link ke dokumentasi]

---

**BIS - Bus Information System** | Dibuat dengan ❤️ menggunakan Laravel & React# Bus-BE-Admin
