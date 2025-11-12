<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Sopir;
use App\Models\Bus;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Create admin user (username must have uppercase, password must meet criteria)
        $admin = User::create([
            'name' => 'Administrator',
            'username' => 'Admin', // Username dengan huruf besar
            'email' => 'admin@bis-tracking.com',
            'password' => Hash::make('Admin123!'), // Password: Admin123! (memenuhi semua kriteria)
            'role' => 'admin',
            'status' => 'active',
            'no_wa' => '081234567890',
        ]);

        $this->command->info('Admin user created: Admin / Admin123!');

        // Create sample sopir users
        $sopirData = [
            [
                'name' => 'Budi Santoso',
                'username' => 'budi_santoso',
                'password' => 'sopir123',
                'no_wa' => '081234567891',
                'nama_sopir' => 'Budi Santoso',
                'id_driver' => 'DRV001',
                'plat_nomor_bus' => 'B 1234 ABC',
            ],
            [
                'name' => 'Siti Rahayu',
                'username' => 'siti_rahayu',
                'password' => 'sopir123',
                'no_wa' => '081234567892',
                'nama_sopir' => 'Siti Rahayu',
                'id_driver' => 'DRV002',
                'plat_nomor_bus' => 'B 5678 DEF',
            ],
            [
                'name' => 'Ahmad Wijaya',
                'username' => 'ahmad_wijaya',
                'password' => 'sopir123',
                'no_wa' => '081234567893',
                'nama_sopir' => 'Ahmad Wijaya',
                'id_driver' => 'DRV003',
                'plat_nomor_bus' => 'B 9012 GHI',
            ],
            [
                'name' => 'Rina Sari',
                'username' => 'rina_sari',
                'password' => 'sopir123',
                'no_wa' => '081234567894',
                'nama_sopir' => 'Rina Sari',
                'id_driver' => 'DRV004',
                'plat_nomor_bus' => 'B 3456 JKL',
            ],
            [
                'name' => 'Joko Susilo',
                'username' => 'joko_susilo',
                'password' => 'sopir123',
                'no_wa' => '081234567895',
                'nama_sopir' => 'Joko Susilo',
                'id_driver' => 'DRV005',
                'plat_nomor_bus' => 'B 7890 MNO',
            ],
        ];

        foreach ($sopirData as $data) {
            // Create user
            $user = User::create([
                'name' => $data['name'],
                'username' => $data['username'],
                'password' => Hash::make($data['password']),
                'role' => 'supir',
                'status' => 'active',
                'no_wa' => $data['no_wa'],
            ]);

            // Create sopir data
            Sopir::create([
                'user_id' => $user->id,
                'nama_sopir' => $data['nama_sopir'],
                'id_driver' => $data['id_driver'],
                'plat_nomor_bus' => $data['plat_nomor_bus'],
                'no_wa' => $data['no_wa'],
                'status_kerja' => 'offline',
                'gps_active' => false,
            ]);

            $this->command->info("Sopir created: {$data['username']} / {$data['password']}");
        }

        // Create sample buses
        $busData = [
            [
                'plat_nomor' => 'B 1234 ABC',
                'kapasitas' => 50,
                'merk' => 'Mercedes Benz',
                'tahun' => 2020,
                'warna' => 'Biru',
                'status' => 'aktif',
            ],
            [
                'plat_nomor' => 'B 5678 DEF',
                'kapasitas' => 45,
                'merk' => 'Scania',
                'tahun' => 2019,
                'warna' => 'Merah',
                'status' => 'aktif',
            ],
            [
                'plat_nomor' => 'B 9012 GHI',
                'kapasitas' => 40,
                'merk' => 'Volvo',
                'tahun' => 2021,
                'warna' => 'Kuning',
                'status' => 'aktif',
            ],
            [
                'plat_nomor' => 'B 3456 JKL',
                'kapasitas' => 35,
                'merk' => 'Hino',
                'tahun' => 2022,
                'warna' => 'Hijau',
                'status' => 'aktif',
            ],
            [
                'plat_nomor' => 'B 7890 MNO',
                'kapasitas' => 42,
                'merk' => 'Isuzu',
                'tahun' => 2020,
                'warna' => 'Putih',
                'status' => 'aktif',
            ],
        ];

        foreach ($busData as $data) {
            Bus::create($data);
            $this->command->info("Bus created: {$data['plat_nomor']}");
        }

        $this->command->info('✅ Database seeded successfully!');
        $this->command->info('📋 Login Credentials:');
        $this->command->info('   Admin: Admin / Admin123!');
        $this->command->info('   Sopir: budi_santoso / sopir123');
        $this->command->info('   Sopir: siti_rahayu / sopir123');
        $this->command->info('   Sopir: ahmad_wijaya / sopir123');
        $this->command->info('   Sopir: rina_sari / sopir123');
        $this->command->info('   Sopir: joko_susilo / sopir123');
    }
}