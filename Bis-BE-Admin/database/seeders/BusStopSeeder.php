<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\BusStop;

class BusStopSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $busStops = [
            // Transjakarta Koridor 1 - Blok M - Kota
            [
                'nama_halte' => 'Terminal Blok M',
                'kode_halte' => 'TJ-01-01',
                'latitude' => -6.2433,
                'longitude' => 106.8006,
                'alamat' => 'Jl. Bulungan, Blok M, Jakarta Selatan',
                'status' => 'aktif',
                'keterangan' => 'Terminal Transjakarta Koridor 1'
            ],
            [
                'nama_halte' => 'Halte Senayan',
                'kode_halte' => 'TJ-01-02',
                'latitude' => -6.2276,
                'longitude' => 106.7997,
                'alamat' => 'Jl. Asia Afrika, Jakarta Selatan',
                'status' => 'aktif',
                'keterangan' => 'Halte Transjakarta dekat Stadion Gelora Bung Karno'
            ],
            [
                'nama_halte' => 'Halte Bundaran HI',
                'kode_halte' => 'TJ-01-03',
                'latitude' => -6.1944,
                'longitude' => 106.8229,
                'alamat' => 'Jl. MH Thamrin, Jakarta Pusat',
                'status' => 'aktif',
                'keterangan' => 'Halte Transjakarta di kawasan bisnis'
            ],
            [
                'nama_halte' => 'Halte Monas',
                'kode_halte' => 'TJ-01-04',
                'latitude' => -6.1751,
                'longitude' => 106.8650,
                'alamat' => 'Jl. Medan Merdeka Utara, Jakarta Pusat',
                'status' => 'aktif',
                'keterangan' => 'Halte Transjakarta di Monumen Nasional'
            ],
            [
                'nama_halte' => 'Halte Kota',
                'kode_halte' => 'TJ-01-05',
                'latitude' => -6.1352,
                'longitude' => 106.8133,
                'alamat' => 'Jl. Taman Fatahillah, Jakarta Barat',
                'status' => 'aktif',
                'keterangan' => 'Halte Transjakarta di Kota Tua'
            ],
            // Transjakarta Koridor 2 - Pulogadung - Harmoni
            [
                'nama_halte' => 'Terminal Pulogadung',
                'kode_halte' => 'TJ-02-01',
                'latitude' => -6.1944,
                'longitude' => 106.9123,
                'alamat' => 'Jl. Raya Bekasi, Jakarta Timur',
                'status' => 'aktif',
                'keterangan' => 'Terminal Transjakarta Koridor 2'
            ],
            [
                'nama_halte' => 'Halte Cempaka Putih',
                'kode_halte' => 'TJ-02-02',
                'latitude' => -6.1751,
                'longitude' => 106.8789,
                'alamat' => 'Jl. Cempaka Putih, Jakarta Pusat',
                'status' => 'aktif',
                'keterangan' => 'Halte Transjakarta di Cempaka Putih'
            ],
            [
                'nama_halte' => 'Halte Harmoni',
                'kode_halte' => 'TJ-02-03',
                'latitude' => -6.1751,
                'longitude' => 106.8294,
                'alamat' => 'Jl. Gajah Mada, Jakarta Pusat',
                'status' => 'aktif',
                'keterangan' => 'Halte Transjakarta di Harmoni'
            ],
            // Transjakarta Koridor 3 - Kalideres - Pasar Baru
            [
                'nama_halte' => 'Terminal Kalideres',
                'kode_halte' => 'TJ-03-01',
                'latitude' => -6.1256,
                'longitude' => 106.7123,
                'alamat' => 'Jl. Raya Kalideres, Jakarta Barat',
                'status' => 'aktif',
                'keterangan' => 'Terminal Transjakarta Koridor 3'
            ],
            [
                'nama_halte' => 'Halte Grogol',
                'kode_halte' => 'TJ-03-02',
                'latitude' => -6.1574,
                'longitude' => 106.7890,
                'alamat' => 'Jl. S. Parman, Jakarta Barat',
                'status' => 'aktif',
                'keterangan' => 'Halte Transjakarta di Grogol'
            ],
            [
                'nama_halte' => 'Halte Pasar Baru',
                'kode_halte' => 'TJ-03-03',
                'latitude' => -6.1751,
                'longitude' => 106.8456,
                'alamat' => 'Jl. Pasar Baru, Jakarta Pusat',
                'status' => 'aktif',
                'keterangan' => 'Halte Transjakarta di Pasar Baru'
            ],
            // Transjakarta Koridor 4 - Pulo Gadung - Dukuh Atas
            [
                'nama_halte' => 'Terminal Pulo Gadung',
                'kode_halte' => 'TJ-04-01',
                'latitude' => -6.1944,
                'longitude' => 106.9123,
                'alamat' => 'Jl. Raya Bekasi, Jakarta Timur',
                'status' => 'aktif',
                'keterangan' => 'Terminal Transjakarta Koridor 4'
            ],
            [
                'nama_halte' => 'Halte Cawang',
                'kode_halte' => 'TJ-04-02',
                'latitude' => -6.2433,
                'longitude' => 106.8567,
                'alamat' => 'Jl. Raya Bogor, Jakarta Timur',
                'status' => 'aktif',
                'keterangan' => 'Halte Transjakarta di Cawang'
            ],
            [
                'nama_halte' => 'Halte Dukuh Atas',
                'kode_halte' => 'TJ-04-03',
                'latitude' => -6.1944,
                'longitude' => 106.8456,
                'alamat' => 'Jl. Sudirman, Jakarta Pusat',
                'status' => 'aktif',
                'keterangan' => 'Halte Transjakarta di Dukuh Atas'
            ],
            // Transjakarta Koridor 5 - Ancol - Kampung Melayu
            [
                'nama_halte' => 'Terminal Ancol',
                'kode_halte' => 'TJ-05-01',
                'latitude' => -6.1256,
                'longitude' => 106.8456,
                'alamat' => 'Jl. Lodan Raya, Jakarta Utara',
                'status' => 'maintenance',
                'keterangan' => 'Terminal Transjakarta Koridor 5 - Sedang perawatan'
            ],
            [
                'nama_halte' => 'Halte Kampung Melayu',
                'kode_halte' => 'TJ-05-02',
                'latitude' => -6.2433,
                'longitude' => 106.8567,
                'alamat' => 'Jl. Raya Bogor, Jakarta Timur',
                'status' => 'maintenance',
                'keterangan' => 'Halte Transjakarta di Kampung Melayu - Sedang perawatan'
            ],
            // Transjakarta Koridor 6 - Ragunan - Dukuh Atas
            [
                'nama_halte' => 'Terminal Ragunan',
                'kode_halte' => 'TJ-06-01',
                'latitude' => -6.3089,
                'longitude' => 106.8123,
                'alamat' => 'Jl. Harsono RM, Jakarta Selatan',
                'status' => 'aktif',
                'keterangan' => 'Terminal Transjakarta Koridor 6'
            ],
            [
                'nama_halte' => 'Halte Blok M',
                'kode_halte' => 'TJ-06-02',
                'latitude' => -6.2433,
                'longitude' => 106.8006,
                'alamat' => 'Jl. Bulungan, Jakarta Selatan',
                'status' => 'aktif',
                'keterangan' => 'Halte Transjakarta di Blok M'
            ],
            [
                'nama_halte' => 'Halte Dukuh Atas',
                'kode_halte' => 'TJ-06-03',
                'latitude' => -6.1944,
                'longitude' => 106.8456,
                'alamat' => 'Jl. Sudirman, Jakarta Pusat',
                'status' => 'aktif',
                'keterangan' => 'Halte Transjakarta di Dukuh Atas'
            ],
            // Transjakarta Koridor 7 - Kampung Rambutan - Kampung Melayu
            [
                'nama_halte' => 'Terminal Kampung Rambutan',
                'kode_halte' => 'TJ-07-01',
                'latitude' => -6.3089,
                'longitude' => 106.8456,
                'alamat' => 'Jl. Raya Bogor, Jakarta Timur',
                'status' => 'aktif',
                'keterangan' => 'Terminal Transjakarta Koridor 7'
            ],
            [
                'nama_halte' => 'Halte Cawang',
                'kode_halte' => 'TJ-07-02',
                'latitude' => -6.2433,
                'longitude' => 106.8567,
                'alamat' => 'Jl. Raya Bogor, Jakarta Timur',
                'status' => 'aktif',
                'keterangan' => 'Halte Transjakarta di Cawang'
            ],
            [
                'nama_halte' => 'Halte Kampung Melayu',
                'kode_halte' => 'TJ-07-03',
                'latitude' => -6.2433,
                'longitude' => 106.8567,
                'alamat' => 'Jl. Raya Bogor, Jakarta Timur',
                'status' => 'aktif',
                'keterangan' => 'Halte Transjakarta di Kampung Melayu'
            ],
            // Transjakarta Koridor 8 - Lebak Bulus - Harmoni
            [
                'nama_halte' => 'Terminal Lebak Bulus',
                'kode_halte' => 'TJ-08-01',
                'latitude' => -6.3089,
                'longitude' => 106.7890,
                'alamat' => 'Jl. Lebak Bulus Raya, Jakarta Selatan',
                'status' => 'aktif',
                'keterangan' => 'Terminal Transjakarta Koridor 8'
            ],
            [
                'nama_halte' => 'Halte Blok M',
                'kode_halte' => 'TJ-08-02',
                'latitude' => -6.2433,
                'longitude' => 106.8006,
                'alamat' => 'Jl. Bulungan, Jakarta Selatan',
                'status' => 'aktif',
                'keterangan' => 'Halte Transjakarta di Blok M'
            ],
            [
                'nama_halte' => 'Halte Harmoni',
                'kode_halte' => 'TJ-08-03',
                'latitude' => -6.1751,
                'longitude' => 106.8294,
                'alamat' => 'Jl. Gajah Mada, Jakarta Pusat',
                'status' => 'aktif',
                'keterangan' => 'Halte Transjakarta di Harmoni'
            ],
            // Transjakarta Koridor 9 - Pinang Ranti - Pluit
            [
                'nama_halte' => 'Terminal Pinang Ranti',
                'kode_halte' => 'TJ-09-01',
                'latitude' => -6.3089,
                'longitude' => 106.9123,
                'alamat' => 'Jl. Raya Bogor, Jakarta Timur',
                'status' => 'nonaktif',
                'keterangan' => 'Terminal Transjakarta Koridor 9 - Tidak aktif'
            ],
            [
                'nama_halte' => 'Halte Pluit',
                'kode_halte' => 'TJ-09-02',
                'latitude' => -6.1256,
                'longitude' => 106.7890,
                'alamat' => 'Jl. Pluit Raya, Jakarta Utara',
                'status' => 'nonaktif',
                'keterangan' => 'Halte Transjakarta di Pluit - Tidak aktif'
            ],
            // Transjakarta Koridor 10 - Tanjung Priok - PGC
            [
                'nama_halte' => 'Terminal Tanjung Priok',
                'kode_halte' => 'TJ-10-01',
                'latitude' => -6.1083,
                'longitude' => 106.8789,
                'alamat' => 'Jl. Raya Pelabuhan, Jakarta Utara',
                'status' => 'aktif',
                'keterangan' => 'Terminal Transjakarta Koridor 10'
            ],
            [
                'nama_halte' => 'Halte PGC',
                'kode_halte' => 'TJ-10-02',
                'latitude' => -6.3089,
                'longitude' => 106.9123,
                'alamat' => 'Jl. Raya Bogor, Jakarta Timur',
                'status' => 'aktif',
                'keterangan' => 'Halte Transjakarta di PGC'
            ]
        ];

        foreach ($busStops as $busStop) {
            BusStop::create($busStop);
        }
    }
}