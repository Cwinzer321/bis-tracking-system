# BIS Monitoring System

Sistem monitoring bus yang dibangun dengan Laravel backend dan React frontend.

## 🚌 Overview

BIS (Bus Information System) adalah sistem monitoring bus yang menyediakan:

- **GPS Tracking Real-time** - Pelacakan lokasi bus dan driver secara real-time
- **WhatsApp Integration** - Notifikasi otomatis via WhatsApp
- **ChatBot System** - Sistem chatbot untuk komunikasi otomatis
- **Violation Detection** - Deteksi pelanggaran zona terlarang
- **Admin Dashboard** - Dashboard admin untuk monitoring dan manajemen
- **Real-time Broadcasting** - WebSocket untuk update real-time
- **Excel Import/Export** - Import dan export data sopir

## 🏗️ Arsitektur

```
BIS Monitoring System/
├── Bis-BE-Admin/        # Laravel Backend (Admin)
│   ├── app/             # Application logic
│   ├── config/          # Configuration files
│   ├── database/        # Migrations & seeders
│   ├── routes/          # API routes
│   └── storage/         # File storage
└── Bis-FE-Sopir/        # React Frontend (Driver)
    ├── src/             # Source code
    ├── public/          # Public assets
    └── build/           # Production build
```

## 🛠️ Tech Stack

### Backend (Laravel)
- **Laravel 10.10** - PHP framework
- **PostgreSQL** - Database dengan PostGIS extension
- **Redis** - Cache dan queue management
- **Laravel WebSockets** - Real-time communication
- **Laravel Sanctum** - API authentication

### Frontend (React)
- **React 19.1.1** - Frontend framework
- **TypeScript** - Type safety
- **Tailwind CSS** - Styling framework
- **Leaflet** - Maps integration
- **React Router** - Client-side routing

## 📋 Prerequisites

- PHP 8.1+
- Composer
- Node.js 18+
- PostgreSQL 15+ dengan PostGIS
- Redis 7+

## 🚀 Quick Start

### 1. Backend Setup

```bash
cd Bis-BE-Admin

# Install dependencies
composer install

# Setup environment
cp env.example .env
php artisan key:generate

# Configure database in .env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=bis_monitoring
DB_USERNAME=postgres
DB_PASSWORD=your_password

# Run migrations
php artisan migrate

# Create storage link
php artisan storage:link

# Install WebSocket dependencies
composer require beyondcode/laravel-websockets
php artisan vendor:publish --provider="BeyondCode\LaravelWebSockets\WebSocketsServiceProvider" --tag="migrations"
php artisan migrate
php artisan vendor:publish --provider="BeyondCode\LaravelWebSockets\WebSocketsServiceProvider" --tag="config"

# Start services
php artisan serve                    # Laravel server
php artisan queue:work              # Queue worker
php artisan websockets:serve        # WebSocket server
```

### 2. Frontend Setup

```bash
cd Bis-FE-Sopir

# Install dependencies
npm install

# Start development server
npm start
```

### 3. Database Setup

```sql
-- Enable PostGIS extension
CREATE EXTENSION postgis;

-- Create database
CREATE DATABASE bis_monitoring;
```

## 🔧 Configuration

### Environment Variables

```env
# App Configuration
APP_NAME="BIS Monitoring System"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000

# Database
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=bis_monitoring
DB_USERNAME=postgres
DB_PASSWORD=your_password

# Broadcasting
BROADCAST_DRIVER=pusher
PUSHER_APP_ID=local
PUSHER_APP_KEY=local
PUSHER_APP_SECRET=local
PUSHER_APP_CLUSTER=mt1

# WebSocket
WEBSOCKETS_PORT=6001
WEBSOCKETS_HOST=0.0.0.0

# WhatsApp
WHATSAPP_SESSION_PATH=storage/whatsapp-sessions
WHATSAPP_QR_CODE_PATH=storage/whatsapp-qr
WHATSAPP_ADMIN_1=+6281234567890
WHATSAPP_ADMIN_2=+6281234567891

# GPS Tracking
GPS_TRACKING_ENABLED=true
GPS_UPDATE_INTERVAL=30
GPS_VIOLATION_DETECTION_ENABLED=true

# ChatBot
CHATBOT_ENABLED=true
CHATBOT_DEFAULT_RESPONSE="Terima kasih telah menghubungi kami. Tim kami akan segera merespons."
```

## 📡 API Endpoints

### GPS Tracking
- `POST /api/gps/track` - Simpan data GPS
- `GET /api/gps/locations` - Ambil data lokasi
- `GET /api/gps/vehicles` - Status kendaraan

### Sopir Management
- `GET /api/sopir` - Daftar sopir
- `POST /api/sopir` - Tambah sopir
- `PUT /api/sopir/{id}` - Update sopir
- `DELETE /api/sopir/{id}` - Hapus sopir

### WhatsApp
- `POST /api/whatsapp/send` - Kirim pesan WhatsApp
- `GET /api/whatsapp/status` - Status WhatsApp
- `GET /api/whatsapp/qr` - QR Code WhatsApp

### ChatBot
- `GET /api/chatbot` - Daftar chatbot
- `POST /api/chatbot` - Tambah chatbot
- `POST /api/chatbot/send-message` - Kirim pesan via chatbot

### Violations
- `GET /api/violations` - Daftar pelanggaran
- `POST /api/violations/{id}/acknowledge` - Akui pelanggaran
- `POST /api/violations/{id}/resolve` - Selesaikan pelanggaran

### Statistics
- `GET /api/statistics/dashboard` - Statistik dashboard
- `GET /api/statistics/drivers` - Statistik driver
- `GET /api/statistics/buses` - Statistik bus
- `GET /api/statistics/violations` - Statistik pelanggaran

## 🗄️ Database Schema

### Tabel Utama:
- `sopir` - Data driver/sopir
- `bus` - Data bus
- `tracking` - Data tracking perjalanan
- `driver_locations` - Data lokasi GPS
- `violations` - Data pelanggaran
- `chatbots` - Template chatbot
- `locations` - Data lokasi
- `bus_stops` - Data halte bus
- `restricted_zones` - Zona terbatas

## 🔌 WebSocket Events

### Channels:
- `gps-updates` - Update lokasi GPS
- `violation-alerts` - Alert pelanggaran
- `driver.{driver_id}` - Channel khusus driver
- `system-status` - Status sistem

### Events:
- `gps.update` - Update lokasi GPS
- `violation.alert` - Alert pelanggaran
- `driver.warning` - Peringatan untuk driver
- `system.status` - Status sistem

## 🐳 Docker Support

```bash
# Start with Docker Compose
docker-compose up -d

# Services:
# - Laravel App: http://localhost:8000
# - PostgreSQL: localhost:5432
# - Redis: localhost:6379
```

## 🧪 Testing

```bash
# Backend tests
cd Bis-BE-Admin
php artisan test

# Frontend tests
cd Bis-FE-Sopir
npm test
```

## 📦 Dependencies

### Backend (Laravel)
- `laravel/framework: ^10.10`
- `laravel/sanctum: ^3.2`
- `beyondcode/laravel-websockets: ^1.14`
- `spatie/laravel-permission: ^5.10`
- `maatwebsite/excel: ^3.1`
- `intervention/image: ^2.7`
- `endroid/qr-code: ^4.8`

### Frontend (React)
- `react: ^19.1.1`
- `typescript: ^4.9.5`
- `tailwindcss: ^3.4.17`
- `leaflet: ^1.9.4`
- `react-leaflet: ^5.0.0`
- `react-router-dom: ^7.9.1`

## 🚀 Deployment

### Production Setup

```bash
# Backend
composer install --optimize-autoloader --no-dev
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Frontend
npm run build
```

### Supervisor Configuration

```ini
[program:bis-queue-worker]
process_name=%(program_name)s_%(process_num)02d
command=php /path/to/Bis-BE/artisan queue:work --sleep=3 --tries=3 --max-time=3600
autostart=true
autorestart=true
stopasgroup=true
killasgroup=true
user=www-data
numprocs=2
redirect_stderr=true
stdout_logfile=/path/to/Bis-BE/storage/logs/worker.log
stopwaitsecs=3600
```

## 🔒 Security

- Laravel Sanctum untuk API authentication
- Input validation dan sanitization
- SQL injection prevention
- XSS protection
- Rate limiting
- CORS configuration

## 📊 Monitoring

- Error logging dengan Laravel Log
- Performance monitoring
- Queue monitoring
- Database query optimization
- WebSocket connection monitoring

## 🤝 Contributing

1. Fork repository
2. Create feature branch
3. Commit changes
4. Push to branch
5. Create Pull Request

## 📄 License

MIT License

## 📞 Support

Untuk bantuan dan pertanyaan:
- Cek dokumentasi di folder masing-masing
- Lihat log error di `storage/logs/`
- Verifikasi konfigurasi environment
- Pastikan semua dependencies terinstall

---

**BIS Monitoring System** - Sistem monitoring bus yang powerful dan mudah digunakan! 🚌✨
