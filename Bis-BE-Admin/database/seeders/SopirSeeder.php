<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Sopir;

class SopirSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $sopirs = [
            [
                'nama' => 'Ahmad Rizki',
                'id_driver' => 'TR-DRV-001',
                'no_hp' => '081234567890',
                'alamat' => 'Jl. Blok M Raya No. 15, Jakarta Selatan',
                'status' => 'aktif',
                'tanggal_lahir' => '1985-03-15',
                'jenis_kelamin' => 'L',
                'keterangan' => 'Sopir Transjakarta Koridor 1 - Pengalaman 8 tahun'
            ],
            [
                'nama' => 'Siti Rahayu',
                'id_driver' => 'TR-DRV-002',
                'no_hp' => '081234567891',
                'alamat' => 'Jl. Pulogadung Raya No. 42, Jakarta Timur',
                'status' => 'aktif',
                'tanggal_lahir' => '1990-07-22',
                'jenis_kelamin' => 'P',
                'keterangan' => 'Sopir Transjakarta Koridor 2 - Pengalaman 6 tahun'
            ],
            [
                'nama' => 'Budi Santoso',
                'id_driver' => 'TR-DRV-003',
                'no_hp' => '081234567892',
                'alamat' => 'Jl. Kalideres Raya No. 78, Jakarta Barat',
                'status' => 'aktif',
                'tanggal_lahir' => '1988-11-10',
                'jenis_kelamin' => 'L',
                'keterangan' => 'Sopir Transjakarta Koridor 3 - Pengalaman 7 tahun'
            ],
            [
                'nama' => 'Rina Wulandari',
                'id_driver' => 'TR-DRV-004',
                'no_hp' => '081234567893',
                'alamat' => 'Jl. Pulo Gadung Raya No. 123, Jakarta Timur',
                'status' => 'aktif',
                'tanggal_lahir' => '1992-05-18',
                'jenis_kelamin' => 'P',
                'keterangan' => 'Sopir Transjakarta Koridor 4 - Pengalaman 4 tahun'
            ],
            [
                'nama' => 'Eko Prasetyo',
                'id_driver' => 'TR-DRV-005',
                'no_hp' => '081234567894',
                'alamat' => 'Jl. Ancol Raya No. 56, Jakarta Utara',
                'status' => 'cuti',
                'tanggal_lahir' => '1987-09-25',
                'jenis_kelamin' => 'L',
                'keterangan' => 'Sopir Transjakarta Koridor 5 - Sedang cuti sakit'
            ],
            [
                'nama' => 'Dewi Kartika',
                'id_driver' => 'TR-DRV-006',
                'no_hp' => '081234567895',
                'alamat' => 'Jl. Ragunan Raya No. 89, Jakarta Selatan',
                'status' => 'aktif',
                'tanggal_lahir' => '1991-12-03',
                'jenis_kelamin' => 'P',
                'keterangan' => 'Sopir Transjakarta Koridor 6 - Pengalaman 5 tahun'
            ],
            [
                'nama' => 'Joko Susilo',
                'id_driver' => 'TR-DRV-007',
                'no_hp' => '081234567896',
                'alamat' => 'Jl. Kampung Rambutan Raya No. 34, Jakarta Timur',
                'status' => 'aktif',
                'tanggal_lahir' => '1983-01-30',
                'jenis_kelamin' => 'L',
                'keterangan' => 'Sopir Transjakarta Koridor 7 - Pengalaman 10 tahun'
            ],
            [
                'nama' => 'Maya Sari',
                'id_driver' => 'TR-DRV-008',
                'no_hp' => '081234567897',
                'alamat' => 'Jl. Lebak Bulus Raya No. 67, Jakarta Selatan',
                'status' => 'aktif',
                'tanggal_lahir' => '1989-08-14',
                'jenis_kelamin' => 'P',
                'keterangan' => 'Sopir Transjakarta Koridor 8 - Pengalaman 6 tahun'
            ],
            [
                'nama' => 'Agus Wijaya',
                'id_driver' => 'TR-DRV-009',
                'no_hp' => '081234567898',
                'alamat' => 'Jl. Pinang Ranti Raya No. 12, Jakarta Timur',
                'status' => 'nonaktif',
                'tanggal_lahir' => '1980-04-20',
                'jenis_kelamin' => 'L',
                'keterangan' => 'Sopir Transjakarta Koridor 9 - Pensiun dini'
            ],
            [
                'nama' => 'Sari Indah',
                'id_driver' => 'TR-DRV-010',
                'no_hp' => '081234567899',
                'alamat' => 'Jl. Tanjung Priok Raya No. 45, Jakarta Utara',
                'status' => 'aktif',
                'tanggal_lahir' => '1993-06-12',
                'jenis_kelamin' => 'P',
                'keterangan' => 'Sopir Transjakarta Koridor 10 - Pengalaman 3 tahun'
            ]
        ];

        foreach ($sopirs as $sopir) {
            Sopir::create($sopir);
        }
    }
}
