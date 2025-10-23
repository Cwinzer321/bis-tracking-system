# ERD (Entity Relationship Diagram) - Sistem Bis

## Diagram ERD

```mermaid
erDiagram
    USERS {
        bigint id PK
        string name
        string email UK
        string username UK
        timestamp email_verified_at
        string password
        string role
        string status
        string phone
        text address
        string avatar
        timestamp last_login_at
        string last_login_ip
        int login_attempts
        timestamp locked_until
        timestamp created_at
        timestamp updated_at
    }

    SOPIR {
        bigint id_sopir PK
        string nama
        string id_pegawai UK
        string nomor_telepon
        string email
        text alamat
        string lisensi_driver
        date tanggal_lahir
        enum jenis_kelamin
        enum status_pegawai
        date tanggal_mulai_kerja
        enum shift_kerja
        json rute_tetap
        timestamp last_login
        boolean is_online
        enum status_kerja
        decimal total_trips
        decimal total_distance
        decimal total_violations
        decimal average_speed
        decimal on_time_percentage
        decimal customer_rating
        decimal safety_score
        timestamp created_at
        timestamp updated_at
    }

    BUS {
        bigint id_bus PK
        string no_polisi UK
        int kapasitas
        string merk
        string model
        int tahun_pembuatan
        string warna
        enum status
        string rute_tetap
        decimal total_km
        date tanggal_service_terakhir
        date tanggal_service_berikutnya
        text catatan
        timestamp created_at
        timestamp updated_at
    }

    ROUTES {
        bigint id PK
        string nama_rute
        string kode_rute
        text deskripsi
        decimal jarak_total
        int estimasi_waktu
        enum status
        timestamp created_at
        timestamp updated_at
    }

    BUS_STOPS {
        bigint id PK
        string nama_halte
        string kode_halte
        decimal latitude
        decimal longitude
        text alamat
        enum status
        text keterangan
        timestamp created_at
        timestamp updated_at
    }

    BUS_ASSIGNMENTS {
        bigint id PK
        bigint bus_id FK
        bigint sopir_id FK
        bigint route_id FK
        date tanggal_mulai
        date tanggal_selesai
        enum status
        text keterangan
        timestamp created_at
        timestamp updated_at
    }

    TRACKING {
        bigint id_tracking PK
        bigint id_sopir FK
        bigint id_bus FK
        timestamp waktu_mulai
        timestamp waktu_selesai
        enum status
        string rute
        string tujuan
        decimal total_distance
        decimal average_speed
        int total_violations
        text notes
        string no_polisi
        timestamp created_at
        timestamp updated_at
    }

    DRIVER_LOCATIONS {
        bigint id PK
        string driver_id
        decimal latitude
        decimal longitude
        decimal accuracy
        decimal altitude
        decimal speed
        decimal heading
        timestamp timestamp
        boolean is_moving
        string address
        string zone_id
        string zone_name
        boolean is_restricted_zone
        bigint id_tracking FK
    }

    VIOLATIONS {
        bigint id PK
        string driver_id
        bigint location_id FK
        string violation_type
        string zone_id
        string zone_name
        decimal duration_minutes
        enum severity
        enum status
        text reason
        text admin_notes
        timestamp created_at
        timestamp resolved_at
    }

    ROUTE_BUS_STOPS {
        bigint id PK
        bigint route_id FK
        bigint bus_stop_id FK
        int urutan
        int estimasi_waktu_dari_halte_sebelumnya
        timestamp created_at
        timestamp updated_at
    }

    AUDIT_LOGS {
        bigint id PK
        bigint user_id FK
        string action
        string table_name
        string record_id
        json old_values
        json new_values
        string ip_address
        string user_agent
        text description
        timestamp created_at
    }

    WHATSAPP_MESSAGES {
        bigint id PK
        string from_number
        string to_number
        text message
        string message_type
        string direction
        string status
        json metadata
        timestamp sent_at
        timestamp created_at
        timestamp updated_at
    }

    LOCATIONS {
        string id PK
        string name
        text description
        text address
        string city
        string province
        string postal_code
        string country
        decimal latitude
        decimal longitude
        boolean is_active
        timestamp created_at
        timestamp updated_at
    }

    STOP_REASONS {
        bigint id PK
        string kode_alasan
        string nama_alasan
        text deskripsi
        string kategori
        boolean memerlukan_konfirmasi
        enum status
        timestamp created_at
        timestamp updated_at
    }

    RESTRICTED_ZONES {
        bigint id PK
        string nama_zona
        text deskripsi
        json koordinat
        string jenis_zona
        enum status
        text keterangan
        timestamp created_at
        timestamp updated_at
    }

    %% Relationships
    USERS ||--o{ AUDIT_LOGS : "creates"
    
    SOPIR ||--o{ TRACKING : "has"
    BUS ||--o{ TRACKING : "has"
    
    SOPIR ||--o{ BUS_ASSIGNMENTS : "assigned_to"
    BUS ||--o{ BUS_ASSIGNMENTS : "assigned_to"
    ROUTES ||--o{ BUS_ASSIGNMENTS : "assigned_to"
    
    ROUTES ||--o{ ROUTE_BUS_STOPS : "has"
    BUS_STOPS ||--o{ ROUTE_BUS_STOPS : "belongs_to"
    
    TRACKING ||--o{ DRIVER_LOCATIONS : "tracks"
    SOPIR ||--o{ DRIVER_LOCATIONS : "located_at"
    
    DRIVER_LOCATIONS ||--o{ VIOLATIONS : "generates"
    SOPIR ||--o{ VIOLATIONS : "commits"
    
    STOP_REASONS ||--o{ BUS_STOPS : "categorizes"
```

## Deskripsi Entitas

### 1. **USERS** - Tabel Pengguna Sistem
- Menyimpan data pengguna admin, supervisor, dan operator
- Menggunakan role-based access control
- Memiliki sistem audit untuk tracking aktivitas

### 2. **SOPIR** - Tabel Data Sopir
- Menyimpan informasi lengkap sopir bus
- Memiliki statistik performa (total trips, distance, violations, dll)
- Status kerja real-time (online/offline/busy/break)

### 3. **BUS** - Tabel Data Bus
- Informasi kendaraan bus (merk, model, kapasitas, dll)
- Tracking maintenance dan service
- Status operasional (aktif/maintenance/nonaktif)

### 4. **ROUTES** - Tabel Rute
- Definisi rute perjalanan bus
- Estimasi jarak dan waktu tempuh
- Status aktif/nonaktif

### 5. **BUS_STOPS** - Tabel Halte
- Data halte bus dengan koordinat GPS
- Informasi alamat dan status operasional

### 6. **BUS_ASSIGNMENTS** - Tabel Penugasan
- Relasi many-to-many antara Bus, Sopir, dan Rute
- Periode penugasan dengan status tracking
- Sistem pivot table dengan data tambahan

### 7. **TRACKING** - Tabel Pelacakan Perjalanan
- Record perjalanan bus real-time
- Data performa perjalanan (jarak, kecepatan, violations)
- Status perjalanan (active/completed/cancelled)

### 8. **DRIVER_LOCATIONS** - Tabel Lokasi Sopir
- Tracking GPS real-time sopir
- Data pergerakan dan kecepatan
- Deteksi zona terbatas

### 9. **VIOLATIONS** - Tabel Pelanggaran
- Record pelanggaran sopir
- Kategori dan tingkat keparahan
- Status penanganan (pending/acknowledged/resolved)

### 10. **ROUTE_BUS_STOPS** - Tabel Relasi Rute-Halte
- Pivot table untuk relasi many-to-many
- Urutan halte dalam rute
- Estimasi waktu antar halte

### 11. **AUDIT_LOGS** - Tabel Log Audit
- Tracking semua aktivitas pengguna
- Log perubahan data
- Keamanan dan compliance

### 12. **WHATSAPP_MESSAGES** - Tabel Pesan WhatsApp
- Integrasi komunikasi WhatsApp
- Tracking pesan masuk/keluar
- Metadata dan status pengiriman

### 13. **LOCATIONS** - Tabel Lokasi Umum
- Data lokasi geografis
- Koordinat dan alamat lengkap
- Status aktif/nonaktif

### 14. **STOP_REASONS** - Tabel Alasan Berhenti
- Kategori alasan berhenti bus
- Sistem konfirmasi
- Klasifikasi (teknis/operasional/darurat)

### 15. **RESTRICTED_ZONES** - Tabel Zona Terbatas
- Definisi zona terlarang/terbatas
- Koordinat polygon zona
- Jenis dan status zona

## Relasi Utama

1. **Sopir ↔ Bus ↔ Rute**: Many-to-many melalui BUS_ASSIGNMENTS
2. **Rute ↔ Halte**: Many-to-many melalui ROUTE_BUS_STOPS  
3. **Sopir → Tracking**: One-to-many (sopir memiliki banyak tracking)
4. **Bus → Tracking**: One-to-many (bus memiliki banyak tracking)
5. **Tracking → Driver Locations**: One-to-many (tracking memiliki banyak lokasi)
6. **Driver Locations → Violations**: One-to-many (lokasi dapat menghasilkan pelanggaran)
7. **Users → Audit Logs**: One-to-many (user memiliki banyak log audit)

## Fitur Sistem

- **Real-time GPS Tracking**: Pelacakan lokasi sopir dan bus secara real-time
- **Violation Detection**: Deteksi otomatis pelanggaran berdasarkan lokasi
- **Route Management**: Manajemen rute dan halte bus
- **Assignment System**: Sistem penugasan sopir ke bus dan rute
- **Audit Trail**: Logging lengkap semua aktivitas sistem
- **WhatsApp Integration**: Komunikasi melalui WhatsApp
- **Performance Analytics**: Statistik performa sopir dan bus
