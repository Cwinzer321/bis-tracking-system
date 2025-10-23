# Panduan Penggunaan Map Real-time Bus

## 🗺️ Fitur Map yang Tersedia

Sistem Bis menyediakan beberapa halaman map untuk pemantauan real-time bus:

### 1. **Map Admin (Dengan Autentikasi)**
- **URL**: `/admin/map`
- **Deskripsi**: Halaman map untuk admin dengan fitur lengkap
- **Fitur**:
  - Filter berdasarkan rute, status, dan driver
  - Tabel daftar bus aktif
  - Modal detail bus
  - Auto-refresh dengan interval yang dapat disesuaikan

### 2. **Map Gratis (Tanpa Autentikasi)**
- **URL**: `/map-free`
- **Deskripsi**: Halaman map standalone yang dapat diakses tanpa login
- **Fitur**:
  - Interface yang bersih dan modern
  - Menggunakan OpenStreetMap (gratis)
  - Data demo yang realistis
  - Kontrol map dasar

### 3. **Map Test**
- **URL**: `/map-test`
- **Deskripsi**: Halaman test untuk debugging
- **URL**: `/map-standalone`
- **Deskripsi**: Halaman map standalone untuk testing

## 🚀 Cara Menggunakan

### Akses Map Gratis
1. Buka browser dan kunjungi: `http://localhost/Bis-BE-Admin/public/map-free`
2. Map akan otomatis memuat dengan data demo
3. Gunakan kontrol di atas map untuk:
   - **Refresh**: Memuat ulang data bus
   - **Center Map**: Memusatkan map pada semua bus
   - **Filter**: Menyaring bus berdasarkan rute dan status

### Fitur Map
- **Marker Bus**: Setiap bus ditampilkan dengan marker berwarna:
  - 🟢 **Hijau**: Bus aktif (sedang beroperasi)
  - 🟡 **Kuning**: Bus idle (berhenti)
  - 🔴 **Merah**: Bus maintenance (perbaikan)

- **Popup Informasi**: Klik marker untuk melihat detail bus:
  - Nomor bus
  - Nama driver
  - Rute
  - Status
  - Kecepatan
  - Waktu update terakhir

- **Tabel Bus**: Daftar semua bus aktif dengan informasi lengkap

## 🛠️ Teknologi yang Digunakan

### Layanan Peta Gratis
- **OpenStreetMap**: Peta gratis dan open source
- **Leaflet.js**: Library JavaScript untuk map interaktif
- **Tidak memerlukan API key** atau registrasi

### Styling
- **Tailwind CSS**: Framework CSS untuk styling modern
- **Font Awesome**: Icons untuk UI
- **Responsive Design**: Dapat diakses dari desktop dan mobile

## 📊 Data Demo

Map menggunakan data demo yang realistis:
- 8 bus dengan nomor B001-B008
- 5 driver dengan nama berbeda
- 3 rute perjalanan
- Lokasi acak di sekitar Jakarta
- Status bus yang bervariasi (aktif/idle/maintenance)
- Kecepatan realistis (0-80 km/h)

## 🔧 Konfigurasi

### Interval Update
- **5 detik**: Update sangat cepat (untuk testing)
- **10 detik**: Default (seimbang)
- **30 detik**: Update sedang
- **1 menit**: Update lambat (menghemat bandwidth)

### Filter Data
- **Filter Rute**: Menyaring bus berdasarkan rute tertentu
- **Filter Status**: Menyaring berdasarkan status bus
- **Auto-refresh**: Data diperbarui otomatis sesuai interval

## 🚨 Troubleshooting

### Map Tidak Muncul
1. Pastikan koneksi internet stabil
2. Cek console browser untuk error
3. Pastikan Leaflet.js ter-load dengan benar
4. Coba refresh halaman

### Data Tidak Update
1. Cek koneksi ke API `/api/tracking/active-buses`
2. Pastikan server Laravel berjalan
3. Cek log error di browser console

### Marker Tidak Tampil
1. Pastikan data bus tersedia
2. Cek koordinat latitude/longitude valid
3. Pastikan map sudah ter-initialize

## 📱 Responsive Design

Map dirancang untuk bekerja di berbagai ukuran layar:
- **Desktop**: Layout penuh dengan sidebar
- **Tablet**: Layout responsif dengan kontrol yang mudah diakses
- **Mobile**: Interface yang dioptimalkan untuk layar kecil

## 🔒 Keamanan

- **Map Gratis**: Tidak memerlukan API key atau autentikasi
- **Data Demo**: Menggunakan data simulasi yang aman
- **CORS**: Dikonfigurasi untuk akses cross-origin yang aman

## 📈 Performa

- **Loading Cepat**: Menggunakan CDN untuk library eksternal
- **Caching**: Data di-cache untuk performa optimal
- **Optimized Markers**: Marker yang ringan dan responsif
- **Lazy Loading**: Map dimuat hanya saat diperlukan

## 🎯 Penggunaan Produksi

Untuk penggunaan produksi, pastikan:
1. Ganti data demo dengan data real dari database
2. Implementasikan autentikasi yang sesuai
3. Tambahkan error handling yang robust
4. Konfigurasi CORS untuk domain produksi
5. Implementasikan logging untuk monitoring

## 📞 Support

Jika mengalami masalah:
1. Cek dokumentasi Laravel
2. Cek dokumentasi Leaflet.js
3. Cek log error di browser dan server
4. Pastikan semua dependency ter-install dengan benar
