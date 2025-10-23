# 🚌 BIS (Bus Information System) - System Overview

Sistem pemantauan kendaraan bus yang lengkap dengan fitur real-time GPS tracking, WhatsApp integration, dan dashboard admin modern.

## 🏗️ Arsitektur Sistem

```
┌─────────────────┐    ┌─────────────────┐    ┌─────────────────┐
│   Frontend      │    │    Backend      │    │    Database     │
│   (React)       │◄──►│   (Laravel)     │◄──►│   (MySQL)       │
│   Port: 3000    │    │   Port: 8000    │    │   Port: 3306    │
└─────────────────┘    └─────────────────┘    └─────────────────┘
         │                       │                       │
         │                       │                       │
         ▼                       ▼                       ▼
┌─────────────────┐    ┌─────────────────┐    ┌─────────────────┐
│   WhatsApp      │    │   GPS Tracking  │    │   File Storage  │
│   Integration   │    │   Service       │    │   (Sessions)    │
└─────────────────┘    └─────────────────┘    └─────────────────┘
```

## 🚀 Quick Start

### 1. **Setup Database**
```bash
# Pastikan MySQL running
sudo systemctl start mysql

# Buat database
mysql -u root -p
CREATE DATABASE bis_db;
```

### 2. **Setup Backend**
```bash
cd Bis-BE-Admin
./setup-database.sh
```

### 3. **Setup Frontend**
```bash
cd Bis-FE-Sopir
./setup-frontend.sh
```

### 4. **Start System**
```bash
# Dari root directory
./start-system.sh
```

## 📁 Struktur Project

```
Bis/
├── Bis-BE-Admin/             # Backend Laravel (Admin)
│   ├── app/
│   │   ├── Http/Controllers/  # API Controllers
│   │   ├── Models/           # Eloquent Models
│   │   └── Services/         # Business Logic
│   ├── config/               # Configuration Files
│   ├── database/             # Migrations & Seeders
│   ├── routes/               # API Routes
│   └── setup-database.sh     # Setup Script
├── Bis-FE-Sopir/             # Frontend React (Driver)
│   ├── src/
│   │   ├── components/       # React Components
│   │   ├── screens/          # Page Components
│   │   └── services/         # API Services
│   └── setup-frontend.sh     # Setup Script
├── start-system.sh           # Start All Services
├── stop-system.sh            # Stop All Services
└── SYSTEM_OVERVIEW.md        # This File
```

## 🔧 Komponen Utama

### 1. **Backend (Laravel)**

#### **Models**
- `Bus` - Data kendaraan bus
- `Sopir` - Data driver/sopir
- `Tracking` - Data GPS tracking
- `Violation` - Data pelanggaran
- `RestrictedZone` - Zona terlarang
- `StopReason` - Alasan berhenti lama
- `WhatsAppMessage` - Pesan WhatsApp
- `ChatBotSession` - Session chatbot

#### **Controllers**
- `BusController` - Manajemen bus
- `SopirController` - Manajemen sopir
- `TrackingController` - GPS tracking
- `ViolationController` - Pelanggaran
- `WhatsAppController` - WhatsApp API
- `StatisticsController` - Statistik

#### **Services**
- `GpsTrackingService` - GPS tracking logic
- `WhatsAppService` - WhatsApp integration
- `ChatBotService` - Chatbot management

### 2. **Frontend (React)**

#### **Screens**
- `AdminDashboard` - Dashboard utama
- `LoginScreen` - Login page

#### **Components**
- `RealtimeMap` - Peta real-time
- `WhatsAppStatus` - Status WhatsApp
- `ChatBotManager` - Manajemen chatbot
- `SopirManager` - Manajemen sopir
- `StatisticsPanel` - Panel statistik

## 🌐 API Endpoints

### **Bus Management**
```
GET    /api/bus                    # List semua bus
GET    /api/bus/{id}               # Detail bus
GET    /api/bus/active/list        # Bus aktif
GET    /api/bus/{id}/location      # Lokasi bus
```

### **Driver Management**
```
GET    /api/sopir                  # List sopir
POST   /api/sopir                  # Tambah sopir
PUT    /api/sopir/{id}             # Update sopir
DELETE /api/sopir/{id}             # Hapus sopir
```

### **GPS Tracking**
```
GET    /api/tracking               # Data tracking
GET    /api/tracking/active-buses  # Bus aktif
GET    /api/tracking/statistics    # Statistik tracking
```

### **Violations**
```
GET    /api/violations             # List pelanggaran
POST   /api/violations/{id}/verify # Verifikasi pelanggaran
POST   /api/violations/{id}/reject # Tolak pelanggaran
```

### **WhatsApp Integration**
```
GET    /api/whatsapp/qr-code       # QR code
POST   /api/whatsapp/send-message  # Kirim pesan
GET    /api/whatsapp/stop-reasons  # Alasan berhenti
```

### **Statistics**
```
GET    /api/statistics/dashboard   # Dashboard stats
GET    /api/statistics/buses       # Statistik bus
GET    /api/statistics/drivers     # Statistik driver
```

## 🗺️ Maps Integration

### **OpenStreetMap (Default)**
- Gratis dan open source
- Tidak perlu API key
- Tiles dari OpenStreetMap
- Custom markers dan zones

### **Konfigurasi Maps**
```env
REACT_APP_MAPS_PROVIDER=openstreetmap
REACT_APP_MAPS_CENTER_LAT=-6.2088
REACT_APP_MAPS_CENTER_LNG=106.8456
REACT_APP_MAPS_DEFAULT_ZOOM=13
```

## 📱 WhatsApp Integration

### **Fitur WhatsApp**
- QR code scanner untuk koneksi
- Notifikasi pelanggaran otomatis
- Update lokasi berkala
- Pesan manual ke driver
- Template pesan custom

### **Setup WhatsApp**
1. Install WhatsApp Web library
2. Scan QR code di terminal
3. Tunggu status "Connected"
4. Test koneksi dari dashboard

## 🤖 ChatBot Features

### **Template Pesan**
- Pelanggaran otomatis
- Update lokasi
- Notifikasi status
- Alasan berhenti lama

### **Konfigurasi**
```php
// config/chatbot.php
'templates' => [
    'violation_alert' => 'Template pelanggaran',
    'location_update' => 'Template lokasi',
    'stop_reason' => 'Template alasan berhenti',
]
```

## 📊 Database Schema

### **Tabel Utama**
- `buses` - Data kendaraan
- `sopirs` - Data driver
- `trackings` - Data GPS
- `violations` - Data pelanggaran
- `restricted_zones` - Zona terlarang
- `stop_reasons` - Alasan berhenti
- `whatsapp_messages` - Pesan WhatsApp
- `chatbot_sessions` - Session chatbot

### **Relasi**
- Bus → Sopir (One to Many)
- Sopir → Tracking (One to Many)
- Tracking → Violation (One to Many)
- Bus → RestrictedZone (Many to Many)

## 🔒 Security

### **Backend Security**
- CORS configuration
- API rate limiting
- Input validation
- SQL injection protection

### **Frontend Security**
- Environment variables
- No sensitive data in code
- HTTPS in production
- Content Security Policy

## 📈 Performance

### **Backend Optimization**
- Database indexing
- Query optimization
- Caching strategies
- API response compression

### **Frontend Optimization**
- Code splitting
- Lazy loading
- Image optimization
- Bundle analysis

## 🚀 Deployment

### **Development**
```bash
./start-system.sh
```

### **Production**
```bash
# Backend
cd Bis-BE-Admin
composer install --optimize-autoloader --no-dev
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Frontend
cd Bis-FE-Sopir
npm run build
serve -s build
```

## 🐛 Troubleshooting

### **Common Issues**

#### Database Connection
```bash
# Check MySQL status
sudo systemctl status mysql

# Check database credentials in .env
# Test connection
php artisan tinker
>>> DB::connection()->getPdo();
```

#### WhatsApp Not Working
```bash
# Check WhatsApp service
php artisan tinker
>>> app(App\Services\WhatsAppService::class)

# Check QR code
curl http://localhost:8000/api/whatsapp/qr-code
```

#### Maps Not Loading
```bash
# Check browser console
# Verify API configuration
# Test network connectivity
```

## 📚 Documentation

### **Backend Docs**
- `Bis-BE-Admin/README.md` - Backend documentation
- `Bis-BE-Admin/CONFIGURATION.md` - Configuration guide
- `Bis-BE-Admin/API_ENDPOINTS.md` - API documentation

### **Frontend Docs**
- `Bis-FE-Sopir/README.md` - Frontend documentation
- Component documentation in code
- API service documentation

## 🤝 Contributing

1. Fork repository
2. Create feature branch
3. Make changes
4. Test thoroughly
5. Submit pull request

## 📄 License

MIT License - see LICENSE file for details

---

**BIS System** | Built with ❤️ using Laravel, React, and OpenStreetMap
