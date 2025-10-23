<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Route;

class RouteSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $routes = [
            [
                'nama_rute' => 'Transjakarta Koridor 1 - Blok M - Kota',
                'kode_rute' => 'TJ-01',
                'deskripsi' => 'Rute Transjakarta dari Terminal Blok M menuju Kota Tua',
                'jarak_total' => 12.9,
                'estimasi_waktu' => 45,
                'status' => 'aktif'
            ],
            [
                'nama_rute' => 'Transjakarta Koridor 2 - Pulogadung - Harmoni',
                'kode_rute' => 'TJ-02',
                'deskripsi' => 'Rute Transjakarta dari Terminal Pulogadung menuju Harmoni',
                'jarak_total' => 15.2,
                'estimasi_waktu' => 50,
                'status' => 'aktif'
            ],
            [
                'nama_rute' => 'Transjakarta Koridor 3 - Kalideres - Pasar Baru',
                'kode_rute' => 'TJ-03',
                'deskripsi' => 'Rute Transjakarta dari Terminal Kalideres menuju Pasar Baru',
                'jarak_total' => 18.5,
                'estimasi_waktu' => 55,
                'status' => 'aktif'
            ],
            [
                'nama_rute' => 'Transjakarta Koridor 4 - Pulo Gadung - Dukuh Atas',
                'kode_rute' => 'TJ-04',
                'deskripsi' => 'Rute Transjakarta dari Terminal Pulo Gadung menuju Dukuh Atas',
                'jarak_total' => 16.8,
                'estimasi_waktu' => 48,
                'status' => 'aktif'
            ],
            [
                'nama_rute' => 'Transjakarta Koridor 5 - Ancol - Kampung Melayu',
                'kode_rute' => 'TJ-05',
                'deskripsi' => 'Rute Transjakarta dari Terminal Ancol menuju Kampung Melayu',
                'jarak_total' => 14.3,
                'estimasi_waktu' => 42,
                'status' => 'maintenance'
            ],
            [
                'nama_rute' => 'Transjakarta Koridor 6 - Ragunan - Dukuh Atas',
                'kode_rute' => 'TJ-06',
                'deskripsi' => 'Rute Transjakarta dari Terminal Ragunan menuju Dukuh Atas',
                'jarak_total' => 17.1,
                'estimasi_waktu' => 52,
                'status' => 'aktif'
            ],
            [
                'nama_rute' => 'Transjakarta Koridor 7 - Kampung Rambutan - Kampung Melayu',
                'kode_rute' => 'TJ-07',
                'deskripsi' => 'Rute Transjakarta dari Terminal Kampung Rambutan menuju Kampung Melayu',
                'jarak_total' => 19.7,
                'estimasi_waktu' => 58,
                'status' => 'aktif'
            ],
            [
                'nama_rute' => 'Transjakarta Koridor 8 - Lebak Bulus - Harmoni',
                'kode_rute' => 'TJ-08',
                'deskripsi' => 'Rute Transjakarta dari Terminal Lebak Bulus menuju Harmoni',
                'jarak_total' => 13.4,
                'estimasi_waktu' => 40,
                'status' => 'aktif'
            ],
            [
                'nama_rute' => 'Transjakarta Koridor 9 - Pinang Ranti - Pluit',
                'kode_rute' => 'TJ-09',
                'deskripsi' => 'Rute Transjakarta dari Terminal Pinang Ranti menuju Pluit',
                'jarak_total' => 21.3,
                'estimasi_waktu' => 65,
                'status' => 'nonaktif'
            ],
            [
                'nama_rute' => 'Transjakarta Koridor 10 - Tanjung Priok - PGC',
                'kode_rute' => 'TJ-10',
                'deskripsi' => 'Rute Transjakarta dari Terminal Tanjung Priok menuju PGC',
                'jarak_total' => 20.6,
                'estimasi_waktu' => 62,
                'status' => 'aktif'
            ]
        ];

        foreach ($routes as $route) {
            Route::create($route);
        }
    }
}
