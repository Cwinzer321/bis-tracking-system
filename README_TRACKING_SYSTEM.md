# 🚌 BIS Tracking System - Sistem Monitoring Bus Pegawai

Sistem tracking bus pegawai PT yang mengatasi masalah kemacetan karena menunggu lama (5+ menit) dengan monitoring real-time dan notifikasi WhatsApp.

## ✨ Fitur Utama

### 🎯 **Tanpa Login - Akses Langsung**
- Tidak perlu login, langsung akses dashboard
- Interface yang user-friendly dan mudah digunakan
- Simulasi GPS tracking yang realistis

### 📍 **GPS Tracking Real-time**
- Aktivasi GPS dengan satu klik
- Update lokasi otomatis setiap 1 menit
- Deteksi pergerakan (jalan/berhenti)
- Pencatatan koordinat dan alamat

### ⚠️ **Deteksi Pelanggaran Otomatis**
- Deteksi berhenti terlalu lama (>5 menit)
- Sistem peringatan otomatis
- Notifikasi WhatsApp ke sopir
- Dashboard admin untuk monitoring

### 📱 **Integrasi WhatsApp**
- Kirim peringatan otomatis ke sopir
- Template pesan yang profesional
- Tracking status pengiriman
- Notifikasi real-time

## 🏗️ Struktur Sistem

```
Bis/
├── Bis-BE-Admin/          # Backend Laravel
│   ├── app/
│   │   ├── Models/        # Model database
│   │   ├── Controllers/   # API controllers
│   │   └── Services/      # Business logic
│   ├── database/
│   │   ├── migrations/    # Database schema
│   │   └── seeders/       # Sample data
│   └── routes/
│       └── api.php        # API endpoints
├── Bis-FE-Sopir/          # Frontend React
│   ├── src/
│   │   ├── components/    # React components
│   │   └── App.jsx        # Main app
│   └── public/            # Static files
└── run-system.sh          # Start script
```

## 🚀 Cara Menjalankan

### 1. **Jalankan Script Otomatis**
```bash
cd /opt/lampp/htdocs/Bis
./run-system.sh
```

### 2. **Akses Aplikasi**
- **Frontend**: http://localhost:3000
- **Backend API**: http://localhost:8000/api

### 3. **Manual Setup** (jika diperlukan)

#### Backend (Laravel)
```bash
cd Bis-BE-Admin
cp env.example .env
composer install
npm install
php artisan key:generate
php artisan migrate --seed
php artisan serve --port=8000
```

#### Frontend (React)
```bash
cd Bis-FE-Sopir
npm install
npm start
```

## 📊 Database Schema

### Tabel Utama
- **users** - Data admin dan sopir
- **sopir** - Data sopir dengan GPS status
- **bus** - Data kendaraan
- **tracking** - Aktivitas tracking per sopir
- **driver_locations** - Lokasi GPS real-time
- **violations** - Data pelanggaran
- **admin_logs** - Log aktivitas admin

### Relasi Database
```
users (1:1) sopir
sopir (1:N) tracking
sopir (1:N) driver_locations
sopir (1:N) violations
bus (1:N) tracking
tracking (1:N) driver_locations
tracking (1:N) violations
```

## 🎮 Cara Penggunaan

### **Untuk Sopir**
1. **Buka aplikasi** di http://localhost:3000
2. **Edit profil** (nama, ID driver, plat nomor, no WA)
3. **Klik "Aktifkan GPS"** untuk mulai tracking
4. **Sistem otomatis** update lokasi setiap menit
5. **Klik "Nonaktifkan GPS"** untuk berhenti tracking

### **Untuk Admin**
1. **Monitor real-time** semua sopir yang online
2. **Lihat pelanggaran** yang terdeteksi otomatis
3. **Kirim peringatan** via WhatsApp ke sopir
4. **Selesaikan pelanggaran** setelah sopir memperbaiki

## ⚙️ Konfigurasi

### **Environment Variables** (.env)
```env
# Database
DB_DATABASE=bis_tracking_db
DB_USERNAME=root
DB_PASSWORD=

# WhatsApp Integration
WHATSAPP_API_TOKEN=your_token_here
WHATSAPP_PHONE_NUMBER_ID=your_phone_id

# Violation Settings
VIOLATION_STOPPING_THRESHOLD=5
VIOLATION_STATIONARY_DISTANCE=50
```

### **Deteksi Pelanggaran**
- **Threshold berhenti**: 5 menit (dapat diubah)
- **Jarak stasioner**: 50 meter
- **Interval pengecekan**: 1 menit
- **Notifikasi otomatis**: Via WhatsApp

## 🔧 API Endpoints

### **Sopir Endpoints**
- `POST /api/supir/activate-gps` - Aktifkan GPS
- `POST /api/supir/update-location` - Update lokasi
- `POST /api/supir/deactivate-gps` - Nonaktifkan GPS
- `PUT /api/supir/profile` - Update profil
- `GET /api/supir/status` - Status sopir

### **Admin Endpoints**
- `GET /api/admin/dashboard` - Dashboard data
- `GET /api/admin/sopir-locations` - Lokasi sopir
- `GET /api/admin/violations` - Data pelanggaran
- `POST /api/admin/send-violation-warning` - Kirim peringatan
- `POST /api/admin/resolve-violation` - Selesaikan pelanggaran

## 📱 Fitur WhatsApp

### **Template Pesan Peringatan**
```
🚨 PERINGATAN PELANGGARAN 🚨

Halo [Nama Sopir],

Kami mendeteksi bahwa Anda telah berhenti di satu tempat selama [Durasi].

📋 Detail Pelanggaran:
• Nama: [Nama]
• ID Driver: [ID]
• Plat Nomor: [Plat]
• Durasi Berhenti: [Durasi]
• Waktu: [Timestamp]

⚠️ Tindakan yang diperlukan:
• Segera lanjutkan perjalanan Anda
• Hindari berhenti terlalu lama
• Patuhi aturan lalu lintas

Terima kasih atas perhatiannya.
Sistem Monitoring Bus PT
```

## 🎨 UI/UX Features

### **Warna Tema Biru**
- Primary: #2563eb (Biru)
- Secondary: #FFFFFF (Putih)
- Success: #16a34a (Hijau)
- Warning: #f59e0b (Kuning)
- Error: #dc2626 (Merah)

### **Responsive Design**
- Mobile-first approach
- Touch-friendly controls
- Optimized untuk semua device
- Real-time updates tanpa refresh

## 🔍 Monitoring & Analytics

### **Dashboard Admin**
- Total sopir online/offline
- Tracking aktif real-time
- Pelanggaran pending
- Log aktivitas admin

### **Statistik Sopir**
- Status GPS (aktif/tidak)
- Status kerja (jalan/berhenti)
- Total pelanggaran
- Lokasi terakhir

## 🛠️ Troubleshooting

### **GPS Tidak Berfungsi**
- Pastikan browser mendukung geolocation
- Izinkan akses lokasi di browser
- Cek koneksi internet

### **Database Error**
- Pastikan MySQL/MariaDB running
- Cek konfigurasi .env
- Jalankan `php artisan migrate:fresh --seed`

### **WhatsApp Tidak Terkirim**
- Cek token API WhatsApp
- Pastikan nomor format benar
- Cek koneksi internet

## 📈 Roadmap

### **Fitur Mendatang**
- [ ] Peta interaktif dengan Leaflet
- [ ] Notifikasi push browser
- [ ] Export laporan PDF
- [ ] Dashboard analytics
- [ ] Multi-role user management
- [ ] API documentation

## 🤝 Kontribusi

1. Fork repository
2. Buat feature branch
3. Commit changes
4. Push ke branch
5. Buat Pull Request

## 📄 Lisensi

MIT License - bebas digunakan untuk keperluan komersial dan non-komersial.

---

**Dibuat dengan ❤️ untuk mengatasi masalah kemacetan bus pegawai PT**
