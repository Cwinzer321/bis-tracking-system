# Dokumentasi Diagram Laporan Pelanggaran

## 📊 Diagram yang Tersedia

Sistem Bis menyediakan berbagai diagram untuk analisis pelanggaran dengan visualisasi yang interaktif dan informatif.

### 🎯 **Diagram Utama**

#### 1. **Pelanggaran Berdasarkan Tingkat Keparahan**
- **Tipe Diagram**: Pie Chart / Bar Chart
- **Data**: Rendah, Sedang, Tinggi
- **Warna**:
  - 🟢 **Hijau**: Tingkat Rendah (Low)
  - 🟡 **Kuning**: Tingkat Sedang (Medium)  
  - 🔴 **Merah**: Tingkat Tinggi (High)
- **Fitur**: Toggle antara Pie Chart dan Bar Chart

#### 2. **Pelanggaran Berdasarkan Status**
- **Tipe Diagram**: Doughnut Chart / Bar Chart
- **Data**: Pending, Diterima, Selesai
- **Warna**:
  - 🟡 **Kuning**: Pending (Menunggu)
  - 🔵 **Biru**: Diterima (Acknowledged)
  - 🟢 **Hijau**: Selesai (Resolved)
- **Fitur**: Toggle antara Doughnut Chart dan Bar Chart

### 📈 **Diagram Tambahan**

#### 3. **Trend Pelanggaran 7 Hari Terakhir**
- **Tipe Diagram**: Line Chart
- **Data**: Jumlah pelanggaran per hari
- **Warna**: Ungu (#8b5cf6)
- **Fitur**: Smooth curve dengan area fill

#### 4. **Distribusi Pelanggaran per Jam**
- **Tipe Diagram**: Bar Chart
- **Data**: Jumlah pelanggaran per jam (00:00 - 23:00)
- **Warna**: Orange (#f97316)
- **Fitur**: 24 jam dengan maksimal 12 tick labels

## 🚀 **Cara Mengakses**

### Halaman Laporan Lengkap (Dengan Autentikasi)
```
http://localhost:8000/admin/reports
```
- Memerlukan login admin
- Data real dari database
- Filter berdasarkan tanggal, tingkat keparahan, dan status

### Halaman Laporan Sederhana (Tanpa Autentikasi)
```
http://localhost:8000/reports-simple
```
- Tidak memerlukan login
- Data demo yang realistis
- Interface yang bersih dan modern

## 🛠️ **Teknologi yang Digunakan**

### Chart Library
- **Chart.js**: Library JavaScript untuk diagram interaktif
- **Responsive**: Otomatis menyesuaikan ukuran layar
- **Animations**: Transisi smooth saat update data

### Styling
- **Tailwind CSS**: Framework CSS untuk styling modern
- **Font Awesome**: Icons untuk UI
- **Custom Colors**: Menggunakan warna hijau (#16A34A) dan putih (#FFFFFF) [[memory:8262003]]

## 📊 **Fitur Diagram**

### Interaktif
- **Tooltip**: Menampilkan detail saat hover
- **Legend**: Keterangan kategori dengan icon
- **Responsive**: Menyesuaikan ukuran container

### Toggle Chart Type
- **Pie ↔ Bar**: Untuk diagram tingkat keparahan
- **Doughnut ↔ Bar**: Untuk diagram status
- **Button States**: Visual feedback saat toggle

### Data Display
- **Persentase**: Otomatis menghitung persentase
- **Total Count**: Menampilkan jumlah absolut
- **Real-time Update**: Data dapat di-refresh

## 📋 **Summary Cards**

### Card Informasi
1. **Total Pelanggaran**: Jumlah keseluruhan
2. **Tingkat Rendah**: Pelanggaran dengan tingkat rendah
3. **Tingkat Sedang**: Pelanggaran dengan tingkat sedang
4. **Tingkat Tinggi**: Pelanggaran dengan tingkat tinggi

### Visual Indicators
- **Gradient Background**: Warna berbeda untuk setiap card
- **Icons**: Icon yang sesuai dengan kategori
- **Numbers**: Font besar untuk kemudahan membaca

## 📊 **Statistics Table**

### Tabel Detail
- **Kategori**: Nama kategori pelanggaran
- **Jumlah**: Jumlah absolut
- **Persentase**: Persentase dari total
- **Status**: Badge dengan status dan icon

### Badge Colors
- **Baik**: Hijau (tingkat rendah)
- **Waspada**: Kuning (tingkat sedang)
- **Kritis**: Merah (tingkat tinggi)
- **Menunggu**: Kuning (pending)
- **Diproses**: Biru (acknowledged)
- **Selesai**: Hijau (resolved)

## 🔄 **Fitur Refresh**

### Auto Refresh
- **Manual Refresh**: Tombol refresh untuk update data
- **Data Simulation**: Generate data acak yang realistis
- **Chart Update**: Otomatis update semua diagram
- **Table Update**: Update tabel statistik

### Print & Export
- **Print**: Print halaman laporan
- **Export PDF**: Export ke PDF (coming soon)
- **Responsive Print**: Layout yang optimal untuk print

## 📱 **Responsive Design**

### Breakpoints
- **Mobile**: 1 kolom layout
- **Tablet**: 2 kolom layout
- **Desktop**: 2-4 kolom layout

### Chart Sizing
- **Maintain Aspect Ratio**: False untuk fleksibilitas
- **Container Height**: 300px default
- **Responsive**: Otomatis menyesuaikan container

## 🎨 **Customization**

### Colors
```javascript
// Tingkat Keparahan
low: '#10b981'    // Green
medium: '#f59e0b' // Yellow  
high: '#ef4444'   // Red

// Status
pending: '#f59e0b'     // Yellow
acknowledged: '#3b82f6' // Blue
resolved: '#10b981'    // Green
```

### Chart Options
- **Border Width**: 2px untuk pie/doughnut
- **Point Radius**: 6px untuk line chart
- **Tension**: 0.4 untuk smooth curves
- **Fill**: True untuk area charts

## 📈 **Data Structure**

### Sample Data
```javascript
const violationData = {
    severity: {
        low: 15,
        medium: 8,
        high: 3
    },
    status: {
        pending: 12,
        acknowledged: 10,
        resolved: 4
    }
};
```

### Real Data (Admin)
```php
// From AdminController
$violationStats = collect([
    'low' => 15,
    'medium' => 8,
    'high' => 3
]);

$statusStats = collect([
    'pending' => 12,
    'acknowledged' => 10,
    'resolved' => 4
]);
```

## 🔧 **Troubleshooting**

### Chart Tidak Muncul
1. Pastikan Chart.js ter-load dengan benar
2. Cek console browser untuk error
3. Pastikan container memiliki ukuran yang cukup

### Data Tidak Update
1. Cek fungsi refreshReports()
2. Pastikan data structure sesuai
3. Cek update method pada chart

### Layout Rusak
1. Pastikan Tailwind CSS ter-load
2. Cek responsive breakpoints
3. Pastikan container width/height sesuai

## 📞 **Support**

Jika mengalami masalah:
1. Cek dokumentasi Chart.js
2. Cek console browser untuk error
3. Pastikan semua library ter-load dengan benar
4. Cek responsive design pada berbagai ukuran layar

## 🎯 **Best Practices**

1. **Data Validation**: Selalu validasi data sebelum render chart
2. **Error Handling**: Handle error saat chart gagal load
3. **Performance**: Destroy chart lama sebelum membuat yang baru
4. **Accessibility**: Gunakan warna yang kontras dan label yang jelas
5. **Mobile First**: Design untuk mobile terlebih dahulu
