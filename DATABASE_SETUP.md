# 🗄️ Database Setup - BIS Tracking System

Panduan lengkap untuk setup database MySQL dengan data sample admin dan sopir.

## 📋 Data yang Akan Dibuat

### 👤 **Admin (1 user)**
- **Username**: admin
- **Password**: admin123
- **Role**: admin
- **Email**: admin@bis-tracking.com
- **WhatsApp**: 081234567890

### 👥 **Sopir (5 users)**
1. **Budi Santoso** (budi_santoso / sopir123)
   - ID Driver: DRV001
   - Plat Bus: B 1234 ABC
   - WhatsApp: 081234567891

2. **Siti Rahayu** (siti_rahayu / sopir123)
   - ID Driver: DRV002
   - Plat Bus: B 5678 DEF
   - WhatsApp: 081234567892

3. **Ahmad Wijaya** (ahmad_wijaya / sopir123)
   - ID Driver: DRV003
   - Plat Bus: B 9012 GHI
   - WhatsApp: 081234567893

4. **Rina Sari** (rina_sari / sopir123)
   - ID Driver: DRV004
   - Plat Bus: B 3456 JKL
   - WhatsApp: 081234567894

5. **Joko Susilo** (joko_susilo / sopir123)
   - ID Driver: DRV005
   - Plat Bus: B 7890 MNO
   - WhatsApp: 081234567895

### 🚌 **Bus (5 kendaraan)**
1. **B 1234 ABC** - Mercedes Benz (2020) - 50 kursi - Biru
2. **B 5678 DEF** - Scania (2019) - 45 kursi - Merah
3. **B 9012 GHI** - Volvo (2021) - 40 kursi - Kuning
4. **B 3456 JKL** - Hino (2022) - 35 kursi - Hijau
5. **B 7890 MNO** - Isuzu (2020) - 42 kursi - Putih

## 🚀 Cara Setup Database

### **1. Setup Lengkap (Database Baru)**
```bash
cd /opt/lampp/htdocs/Bis
./setup-database.sh
```

### **2. Seed Data Saja (Database Sudah Ada)**
```bash
cd /opt/lampp/htdocs/Bis
./seed-database.sh
```

### **3. Manual Setup**
```bash
cd Bis-BE-Admin

# Install dependencies
composer install

# Setup environment
cp env.example .env
php artisan key:generate

# Run migrations
php artisan migrate --force

# Seed database
php artisan db:seed --force
```

## 📊 Struktur Database

### **Tabel yang Dibuat:**
- `users` - Data admin dan sopir
- `sopir` - Data detail sopir
- `bus` - Data kendaraan
- `tracking` - Aktivitas tracking
- `driver_locations` - Lokasi GPS
- `violations` - Data pelanggaran
- `admin_logs` - Log aktivitas admin

### **Relasi Database:**
```
users (1:1) sopir
sopir (1:N) tracking
sopir (1:N) driver_locations
sopir (1:N) violations
bus (1:N) tracking
tracking (1:N) driver_locations
tracking (1:N) violations
```

## 🔧 Konfigurasi Database

### **Environment Variables (.env)**
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=bis_tracking_db
DB_USERNAME=root
DB_PASSWORD=
```

### **Database Requirements:**
- MySQL 5.7+ atau MariaDB 10.2+
- Charset: utf8mb4
- Collation: utf8mb4_unicode_ci

## ✅ Verifikasi Setup

### **1. Cek Database**
```sql
USE bis_tracking_db;
SELECT COUNT(*) as total_users FROM users;
SELECT COUNT(*) as total_sopir FROM sopir;
SELECT COUNT(*) as total_bus FROM bus;
```

### **2. Test Login Admin**
- URL: http://localhost:8000/login
- Username: admin
- Password: admin123

### **3. Test API Sopir**
```bash
curl http://localhost:8000/api/supir/status
```

## 🚨 Troubleshooting

### **Error: Table already exists**
```bash
php artisan migrate:fresh --seed
```

### **Error: Database connection failed**
1. Pastikan MySQL/MariaDB running
2. Cek konfigurasi .env
3. Pastikan database `bis_tracking_db` sudah dibuat

### **Error: Seeder failed**
```bash
php artisan db:wipe
php artisan migrate --seed
```

## 📱 Setelah Setup

### **1. Jalankan Sistem**
```bash
./run-system.sh
```

### **2. Akses Aplikasi**
- **Admin**: http://localhost:8000/login
- **Sopir**: http://localhost:3000
- **API**: http://localhost:8000/api

### **3. Test Fitur**
- Login admin dengan kredensial di atas
- Akses frontend sopir (tanpa login)
- Test GPS tracking
- Monitor via admin dashboard

---

**Database siap digunakan dengan data sample yang lengkap!** 🚌✨
