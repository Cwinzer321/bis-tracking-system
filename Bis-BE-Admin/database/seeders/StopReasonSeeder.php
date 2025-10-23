<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\StopReason;

class StopReasonSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $reasons = [
            // Teknis
            [
                'kode_alasan' => 'T001',
                'nama_alasan' => 'Mesin Bermasalah',
                'deskripsi' => 'Bus mengalami kerusakan mesin yang memerlukan perbaikan',
                'kategori' => 'teknis',
                'memerlukan_konfirmasi' => true,
                'status' => 'aktif'
            ],
            [
                'kode_alasan' => 'T002',
                'nama_alasan' => 'Ban Pecah',
                'deskripsi' => 'Ban bus mengalami kebocoran atau pecah',
                'kategori' => 'teknis',
                'memerlukan_konfirmasi' => true,
                'status' => 'aktif'
            ],
            [
                'kode_alasan' => 'T003',
                'nama_alasan' => 'Rem Bermasalah',
                'deskripsi' => 'Sistem rem bus tidak berfungsi dengan baik',
                'kategori' => 'teknis',
                'memerlukan_konfirmasi' => true,
                'status' => 'aktif'
            ],
            [
                'kode_alasan' => 'T004',
                'nama_alasan' => 'AC Rusak',
                'deskripsi' => 'Sistem pendingin udara tidak berfungsi',
                'kategori' => 'teknis',
                'memerlukan_konfirmasi' => false,
                'status' => 'aktif'
            ],
            [
                'kode_alasan' => 'T005',
                'nama_alasan' => 'Baterai Lemah',
                'deskripsi' => 'Baterai bus mengalami masalah',
                'kategori' => 'teknis',
                'memerlukan_konfirmasi' => true,
                'status' => 'aktif'
            ],

            // Operasional
            [
                'kode_alasan' => 'O001',
                'nama_alasan' => 'Istirahat Sopir',
                'deskripsi' => 'Sopir mengambil waktu istirahat sesuai jadwal',
                'kategori' => 'operasional',
                'memerlukan_konfirmasi' => false,
                'status' => 'aktif'
            ],
            [
                'kode_alasan' => 'O002',
                'nama_alasan' => 'Makan Siang',
                'deskripsi' => 'Sopir mengambil waktu makan siang',
                'kategori' => 'operasional',
                'memerlukan_konfirmasi' => false,
                'status' => 'aktif'
            ],
            [
                'kode_alasan' => 'O003',
                'nama_alasan' => 'Bensin Habis',
                'deskripsi' => 'Bus kehabisan bahan bakar',
                'kategori' => 'operasional',
                'memerlukan_konfirmasi' => true,
                'status' => 'aktif'
            ],
            [
                'kode_alasan' => 'O004',
                'nama_alasan' => 'Cuaca Buruk',
                'deskripsi' => 'Kondisi cuaca tidak memungkinkan untuk melanjutkan perjalanan',
                'kategori' => 'operasional',
                'memerlukan_konfirmasi' => false,
                'status' => 'aktif'
            ],
            [
                'kode_alasan' => 'O005',
                'nama_alasan' => 'Jalan Macet',
                'deskripsi' => 'Kemacetan lalu lintas yang parah',
                'kategori' => 'operasional',
                'memerlukan_konfirmasi' => false,
                'status' => 'aktif'
            ],

            // Darurat
            [
                'kode_alasan' => 'D001',
                'nama_alasan' => 'Kecelakaan',
                'deskripsi' => 'Bus terlibat dalam kecelakaan',
                'kategori' => 'darurat',
                'memerlukan_konfirmasi' => true,
                'status' => 'aktif'
            ],
            [
                'kode_alasan' => 'D002',
                'nama_alasan' => 'Penumpang Sakit',
                'deskripsi' => 'Penumpang mengalami kondisi darurat medis',
                'kategori' => 'darurat',
                'memerlukan_konfirmasi' => true,
                'status' => 'aktif'
            ],
            [
                'kode_alasan' => 'D003',
                'nama_alasan' => 'Kebakaran',
                'deskripsi' => 'Terjadi kebakaran di dalam atau sekitar bus',
                'kategori' => 'darurat',
                'memerlukan_konfirmasi' => true,
                'status' => 'aktif'
            ],
            [
                'kode_alasan' => 'D004',
                'nama_alasan' => 'Pencurian',
                'deskripsi' => 'Terjadi pencurian atau kejahatan',
                'kategori' => 'darurat',
                'memerlukan_konfirmasi' => true,
                'status' => 'aktif'
            ],

            // Lainnya
            [
                'kode_alasan' => 'L001',
                'nama_alasan' => 'Menunggu Penumpang',
                'deskripsi' => 'Menunggu penumpang yang terlambat',
                'kategori' => 'lainnya',
                'memerlukan_konfirmasi' => false,
                'status' => 'aktif'
            ],
            [
                'kode_alasan' => 'L002',
                'nama_alasan' => 'Pemeriksaan Polisi',
                'deskripsi' => 'Bus diperiksa oleh petugas kepolisian',
                'kategori' => 'lainnya',
                'memerlukan_konfirmasi' => false,
                'status' => 'aktif'
            ],
            [
                'kode_alasan' => 'L003',
                'nama_alasan' => 'Pemadaman Listrik',
                'deskripsi' => 'Terjadi pemadaman listrik di area',
                'kategori' => 'lainnya',
                'memerlukan_konfirmasi' => false,
                'status' => 'aktif'
            ],
            [
                'kode_alasan' => 'L004',
                'nama_alasan' => 'Protes/Demo',
                'deskripsi' => 'Terjadi protes atau demonstrasi di jalan',
                'kategori' => 'lainnya',
                'memerlukan_konfirmasi' => false,
                'status' => 'aktif'
            ],
            [
                'kode_alasan' => 'L005',
                'nama_alasan' => 'Lainnya',
                'deskripsi' => 'Alasan lain yang tidak tercantum',
                'kategori' => 'lainnya',
                'memerlukan_konfirmasi' => true,
                'status' => 'aktif'
            ]
        ];

        foreach ($reasons as $reason) {
            StopReason::create($reason);
        }
    }
}
