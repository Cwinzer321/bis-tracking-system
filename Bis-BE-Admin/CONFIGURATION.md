# ⚙️ Konfigurasi BIS System

Dokumentasi lengkap untuk konfigurasi sistem BIS (Bus Information System).

## 📁 Struktur Konfigurasi

Sistem BIS menggunakan struktur konfigurasi Laravel standar dengan file terpisah untuk setiap modul:

```
config/
├── whatsapp.php      # Konfigurasi WhatsApp
├── gps.php          # Konfigurasi GPS Tracking
├── chatbot.php      # Konfigurasi ChatBot
└── database.php     # Konfigurasi Database
```

## 🔧 File Konfigurasi

### 1. WhatsApp Configuration (`config/whatsapp.php`)

```php
return [
    'session_path' => env('WHATSAPP_SESSION_PATH', 'storage/whatsapp-sessions'),
    'qr_code_path' => env('WHATSAPP_QR_CODE_PATH', 'storage/whatsapp-qr'),
    'api_url' => env('WHATSAPP_API_URL', 'https://api.whatsapp.com'),
    'api_key' => env('WHATSAPP_API_KEY'),
    'bot_number' => env('WHATSAPP_BOT_NUMBER', '+6281234567890'),
    'admin_numbers' => [
        env('WHATSAPP_ADMIN_1', '+6281234567890'),
        env('WHATSAPP_ADMIN_2', '+6281234567891'),
    ],
    'message_settings' => [
        'max_retries' => env('WHATSAPP_MAX_RETRIES', 3),
        'retry_delay' => env('WHATSAPP_RETRY_DELAY', 5),
        'timeout' => env('WHATSAPP_TIMEOUT', 30),
        'rate_limit' => env('WHATSAPP_RATE_LIMIT', 60),
    ],
];
```

### 2. GPS Tracking Configuration (`config/gps.php`)

```php
return [
    'enabled' => env('GPS_TRACKING_ENABLED', true),
    'update_interval' => env('GPS_UPDATE_INTERVAL', 30),
    'violation_detection' => env('GPS_VIOLATION_DETECTION_ENABLED', true),
    
    'speed_limits' => [
        'highway' => env('GPS_SPEED_LIMIT_HIGHWAY', 80),
        'city' => env('GPS_SPEED_LIMIT_CITY', 60),
        'school_zone' => env('GPS_SPEED_LIMIT_SCHOOL', 30),
        'residential' => env('GPS_SPEED_LIMIT_RESIDENTIAL', 40),
    ],
    
    'maps' => [
        'provider' => env('MAPS_PROVIDER', 'openstreetmap'),
        'api_key' => env('MAPS_API_KEY'),
        'default_zoom' => env('MAPS_DEFAULT_ZOOM', 13),
        'center_lat' => env('MAPS_CENTER_LAT', -6.2088),
        'center_lng' => env('MAPS_CENTER_LNG', 106.8456),
    ],
];
```

### 3. ChatBot Configuration (`config/chatbot.php`)

```php
return [
    'enabled' => env('CHATBOT_ENABLED', true),
    'default_response' => env('CHATBOT_DEFAULT_RESPONSE', 'Terima kasih telah menghubungi kami.'),
    'session_timeout' => env('CHATBOT_SESSION_TIMEOUT', 30),
    
    'bot_settings' => [
        'max_retries' => env('CHATBOT_MAX_RETRIES', 3),
        'response_delay' => env('CHATBOT_RESPONSE_DELAY', 1),
        'auto_reset_session' => env('CHATBOT_AUTO_RESET_SESSION', true),
    ],
    
    'contact' => [
        'call_center' => env('CHATBOT_CALL_CENTER', '0804-1-500-500'),
        'email' => env('CHATBOT_EMAIL', 'support@bis-monitoring.com'),
        'website' => env('CHATBOT_WEBSITE', 'https://bis-monitoring.com'),
    ],
];
```

## 🌍 Environment Variables (.env)

### Database Configuration
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=bis_db
DB_USERNAME=root
DB_PASSWORD=your_password
```

### WhatsApp Configuration
```env
# WhatsApp API Settings
WHATSAPP_API_URL=https://api.whatsapp.com
WHATSAPP_API_KEY=your_whatsapp_api_key_here
WHATSAPP_BOT_NUMBER=+6281234567890

# Admin Numbers
WHATSAPP_ADMIN_1=+6281234567890
WHATSAPP_ADMIN_2=+6281234567891

# Session Management
WHATSAPP_SESSION_PATH=storage/whatsapp-sessions
WHATSAPP_QR_CODE_PATH=storage/whatsapp-qr

# Message Settings
WHATSAPP_MAX_RETRIES=3
WHATSAPP_RETRY_DELAY=5
WHATSAPP_TIMEOUT=30
WHATSAPP_RATE_LIMIT=60
```

### GPS Tracking Configuration
```env
# GPS Tracking
GPS_TRACKING_ENABLED=true
GPS_UPDATE_INTERVAL=30
GPS_VIOLATION_DETECTION_ENABLED=true

# Speed Limits (km/h)
GPS_SPEED_LIMIT_HIGHWAY=80
GPS_SPEED_LIMIT_CITY=60
GPS_SPEED_LIMIT_SCHOOL=30
GPS_SPEED_LIMIT_RESIDENTIAL=40

# Violation Detection
GPS_SPEED_THRESHOLD=5
GPS_IDLE_TIME_LIMIT=300
GPS_RESTRICTED_ZONE_CHECK=true

# Data Management
GPS_MAX_HISTORY_DAYS=30
GPS_CLEANUP_OLD_DATA=true
GPS_REAL_TIME_INTERVAL=10
```

### Maps Configuration
```env
# Maps Provider
MAPS_PROVIDER=openstreetmap
MAPS_API_KEY=
MAPS_DEFAULT_ZOOM=13
MAPS_CENTER_LAT=-6.2088
MAPS_CENTER_LNG=106.8456
```

### ChatBot Configuration
```env
# ChatBot Settings
CHATBOT_ENABLED=true
CHATBOT_DEFAULT_RESPONSE="Terima kasih telah menghubungi kami. Tim kami akan segera merespons."
CHATBOT_SESSION_TIMEOUT=30
CHATBOT_MAX_RETRIES=3
CHATBOT_RESPONSE_DELAY=1
CHATBOT_AUTO_RESET_SESSION=true

# Contact Information
CHATBOT_CALL_CENTER=0804-1-500-500
CHATBOT_EMAIL=support@bis-monitoring.com
CHATBOT_WEBSITE=https://bis-monitoring.com
```

## 🚀 Setup Konfigurasi

### 1. Buat File .env
```bash
cd Bis-BE
./create-env.sh
```

### 2. Edit Konfigurasi Database
```bash
nano .env
# Update: DB_DATABASE, DB_USERNAME, DB_PASSWORD
```

### 3. Jalankan Setup
```bash
./setup-database.sh
```

## 🔧 Konfigurasi Khusus

### WhatsApp API Integration

#### Menggunakan WhatsApp Business API
```env
WHATSAPP_API_URL=https://graph.facebook.com/v17.0
WHATSAPP_API_KEY=your_facebook_app_token
WHATSAPP_BOT_NUMBER=+6281234567890
```

#### Menggunakan WhatsApp Web (whatsapp-web.js)
```env
WHATSAPP_API_URL=http://localhost:3000
WHATSAPP_API_KEY=your_web_api_key
WHATSAPP_BOT_NUMBER=+6281234567890
```

### GPS Tracking Settings

#### Untuk Area Perkotaan
```env
GPS_SPEED_LIMIT_CITY=50
GPS_SPEED_LIMIT_SCHOOL=25
GPS_SPEED_LIMIT_RESIDENTIAL=30
GPS_UPDATE_INTERVAL=15
```

#### Untuk Area Pedesaan
```env
GPS_SPEED_LIMIT_CITY=60
GPS_SPEED_LIMIT_HIGHWAY=80
GPS_UPDATE_INTERVAL=30
```

### Maps Provider

#### OpenStreetMap (Gratis)
```env
MAPS_PROVIDER=openstreetmap
MAPS_API_KEY=
```

#### Google Maps
```env
MAPS_PROVIDER=google
MAPS_API_KEY=your_google_maps_api_key
```

#### Mapbox
```env
MAPS_PROVIDER=mapbox
MAPS_API_KEY=your_mapbox_api_key
```

## 📊 Monitoring Konfigurasi

### Cek Status Konfigurasi
```bash
php artisan tinker
>>> config('whatsapp.enabled')
>>> config('gps.enabled')
>>> config('chatbot.enabled')
```

### Test Konfigurasi
```bash
# Test database connection
php artisan migrate:status

# Test WhatsApp configuration
php artisan tinker
>>> app(App\Services\WhatsAppService::class)

# Test GPS configuration
php artisan tinker
>>> app(App\Services\GpsTrackingService::class)
```

## 🔒 Security Considerations

### Environment Variables
- Jangan commit file `.env` ke repository
- Gunakan `.env.example` sebagai template
- Rotate API keys secara berkala

### File Permissions
```bash
chmod 600 .env
chmod -R 775 storage/
chmod -R 775 bootstrap/cache/
```

### API Keys
- Simpan API keys di environment variables
- Jangan hardcode di source code
- Gunakan different keys untuk development/production

## 🐛 Troubleshooting

### Common Issues

#### Database Connection Error
```bash
# Check database credentials
php artisan config:show database

# Test connection
php artisan tinker
>>> DB::connection()->getPdo();
```

#### WhatsApp API Error
```bash
# Check WhatsApp configuration
php artisan config:show whatsapp

# Test API connection
curl -X POST "https://api.whatsapp.com/send" \
  -H "Authorization: Bearer YOUR_API_KEY"
```

#### GPS Tracking Not Working
```bash
# Check GPS configuration
php artisan config:show gps

# Test GPS service
php artisan tinker
>>> app(App\Services\GpsTrackingService::class)->getStatistics()
```

## 📝 Best Practices

1. **Environment Separation**
   - Gunakan `.env` untuk development
   - Gunakan environment variables untuk production
   - Jangan commit sensitive data

2. **Configuration Caching**
   ```bash
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   ```

3. **Regular Updates**
   - Update API keys secara berkala
   - Monitor rate limits
   - Backup konfigurasi penting

4. **Documentation**
   - Dokumentasikan perubahan konfigurasi
   - Update `.env.example` saat ada perubahan
   - Maintain changelog

---

**BIS Configuration Guide** | Untuk pertanyaan lebih lanjut, hubungi tim development
