<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Bus;

class BusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $buses = [
            [
                'nomor_bus' => 'TR-001',
                'plat_nomor' => 'B 1234 TR',
                'merk' => 'Mercedes-Benz',
                'tipe' => 'OF-1418',
                'tahun_pembuatan' => 2020,
                'warna' => 'Biru Transjakarta',
                'kapasitas' => 60,
                'status' => 'aktif',
                'keterangan' => 'Bus Transjakarta Koridor 1 - Blok M - Kota'
            ],
            [
                'nomor_bus' => 'TR-002',
                'plat_nomor' => 'B 2345 TR',
                'merk' => 'Mercedes-Benz',
                'tipe' => 'OF-1418',
                'tahun_pembuatan' => 2021,
                'warna' => 'Biru Transjakarta',
                'kapasitas' => 60,
                'status' => 'aktif',
                'keterangan' => 'Bus Transjakarta Koridor 2 - Pulogadung - Harmoni'
            ],
            [
                'nomor_bus' => 'TR-003',
                'plat_nomor' => 'B 3456 TR',
                'merk' => 'Hino',
                'tipe' => 'RK8',
                'tahun_pembuatan' => 2019,
                'warna' => 'Biru Transjakarta',
                'kapasitas' => 55,
                'status' => 'aktif',
                'keterangan' => 'Bus Transjakarta Koridor 3 - Kalideres - Pasar Baru'
            ],
            [
                'nomor_bus' => 'TR-004',
                'plat_nomor' => 'B 4567 TR',
                'merk' => 'Isuzu',
                'tipe' => 'NQR71',
                'tahun_pembuatan' => 2022,
                'warna' => 'Biru Transjakarta',
                'kapasitas' => 50,
                'status' => 'aktif',
                'keterangan' => 'Bus Transjakarta Koridor 4 - Pulo Gadung - Dukuh Atas'
            ],
            [
                'nomor_bus' => 'TR-005',
                'plat_nomor' => 'B 5678 TR',
                'merk' => 'Mercedes-Benz',
                'tipe' => 'OF-1418',
                'tahun_pembuatan' => 2018,
                'warna' => 'Biru Transjakarta',
                'kapasitas' => 60,
                'status' => 'maintenance',
                'keterangan' => 'Bus Transjakarta Koridor 5 - Ancol - Kampung Melayu - Sedang perawatan'
            ],
            [
                'nomor_bus' => 'TR-006',
                'plat_nomor' => 'B 6789 TR',
                'merk' => 'Hino',
                'tipe' => 'RK8',
                'tahun_pembuatan' => 2023,
                'warna' => 'Biru Transjakarta',
                'kapasitas' => 55,
                'status' => 'aktif',
                'keterangan' => 'Bus Transjakarta Koridor 6 - Ragunan - Dukuh Atas'
            ],
            [
                'nomor_bus' => 'TR-007',
                'plat_nomor' => 'B 7890 TR',
                'merk' => 'Isuzu',
                'tipe' => 'NQR71',
                'tahun_pembuatan' => 2021,
                'warna' => 'Biru Transjakarta',
                'kapasitas' => 50,
                'status' => 'aktif',
                'keterangan' => 'Bus Transjakarta Koridor 7 - Kampung Rambutan - Kampung Melayu'
            ],
            [
                'nomor_bus' => 'TR-008',
                'plat_nomor' => 'B 8901 TR',
                'merk' => 'Mercedes-Benz',
                'tipe' => 'OF-1418',
                'tahun_pembuatan' => 2020,
                'warna' => 'Biru Transjakarta',
                'kapasitas' => 60,
                'status' => 'aktif',
                'keterangan' => 'Bus Transjakarta Koridor 8 - Lebak Bulus - Harmoni'
            ],
            [
                'nomor_bus' => 'TR-009',
                'plat_nomor' => 'B 9012 TR',
                'merk' => 'Hino',
                'tipe' => 'RK8',
                'tahun_pembuatan' => 2019,
                'warna' => 'Biru Transjakarta',
                'kapasitas' => 55,
                'status' => 'nonaktif',
                'keterangan' => 'Bus Transjakarta Koridor 9 - Pinang Ranti - Pluit - Tidak aktif'
            ],
            [
                'nomor_bus' => 'TR-010',
                'plat_nomor' => 'B 0123 TR',
                'merk' => 'Isuzu',
                'tipe' => 'NQR71',
                'tahun_pembuatan' => 2022,
                'warna' => 'Biru Transjakarta',
                'kapasitas' => 50,
                'status' => 'aktif',
                'keterangan' => 'Bus Transjakarta Koridor 10 - Tanjung Priok - PGC'
            ]
        ];

        foreach ($buses as $bus) {
            Bus::create($bus);
        }
    }
}
