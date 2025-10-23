<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\RestrictedZone;

class RestrictedZoneSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $restrictedZones = [
            [
                'nama_zona' => 'Zona Terlarang Jalan Jenderal',
                'kode_zona' => 'RZ-001',
                'center_latitude' => -6.1751,
                'center_longitude' => 106.8294,
                'radius_meters' => 500,
                'jenis_zona' => 'no_stop',
                'deskripsi' => 'Zona terlarang untuk berhenti di Jalan Jenderal - Area padat lalu lintas',
                'status' => 'aktif',
                'waktu_berlaku' => '24/7',
                'denda' => 500000,
                'keterangan' => 'Bus dilarang berhenti di zona ini kecuali dalam keadaan darurat'
            ],
            [
                'nama_zona' => 'Zona Terlarang Persimpangan Utama',
                'kode_zona' => 'RZ-002',
                'center_latitude' => -6.1944,
                'center_longitude' => 106.8229,
                'radius_meters' => 300,
                'jenis_zona' => 'no_entry',
                'deskripsi' => 'Zona terlarang masuk di persimpangan utama - Hanya untuk kendaraan darurat',
                'status' => 'aktif',
                'waktu_berlaku' => '06:00-22:00',
                'denda' => 750000,
                'keterangan' => 'Bus dilarang masuk zona ini pada jam operasional'
            ],
            [
                'nama_zona' => 'Zona Terlarang Area Sekolah',
                'kode_zona' => 'RZ-003',
                'center_latitude' => -6.2276,
                'center_longitude' => 106.7997,
                'radius_meters' => 200,
                'jenis_zona' => 'speed_limit',
                'deskripsi' => 'Zona terlarang kecepatan tinggi di area sekolah',
                'status' => 'aktif',
                'waktu_berlaku' => '06:00-18:00',
                'denda' => 300000,
                'keterangan' => 'Kecepatan maksimal 20 km/jam di zona ini'
            ],
            [
                'nama_zona' => 'Zona Terlarang Terminal',
                'kode_zona' => 'RZ-004',
                'center_latitude' => -6.2433,
                'center_longitude' => 106.8006,
                'radius_meters' => 1000,
                'jenis_zona' => 'no_parking',
                'deskripsi' => 'Zona terlarang parkir di area terminal - Hanya untuk loading/unloading',
                'status' => 'aktif',
                'waktu_berlaku' => '24/7',
                'denda' => 1000000,
                'keterangan' => 'Bus hanya boleh berhenti maksimal 5 menit untuk loading/unloading'
            ],
            [
                'nama_zona' => 'Zona Terlarang Area Pemerintahan',
                'kode_zona' => 'RZ-005',
                'center_latitude' => -6.1751,
                'center_longitude' => 106.8650,
                'radius_meters' => 400,
                'jenis_zona' => 'restricted_access',
                'deskripsi' => 'Zona terlarang akses di area pemerintahan - Keamanan tinggi',
                'status' => 'aktif',
                'waktu_berlaku' => '24/7',
                'denda' => 2000000,
                'keterangan' => 'Akses terbatas untuk bus dengan izin khusus'
            ],
            [
                'nama_zona' => 'Zona Terlarang Area Komersial',
                'kode_zona' => 'RZ-006',
                'center_latitude' => -6.1944,
                'center_longitude' => 106.8456,
                'radius_meters' => 600,
                'jenis_zona' => 'no_stop',
                'deskripsi' => 'Zona terlarang berhenti di area komersial - Mengganggu aktivitas bisnis',
                'status' => 'aktif',
                'waktu_berlaku' => '08:00-20:00',
                'denda' => 400000,
                'keterangan' => 'Bus dilarang berhenti di zona ini pada jam sibuk'
            ],
            [
                'nama_zona' => 'Zona Terlarang Area Rumah Sakit',
                'kode_zona' => 'RZ-007',
                'center_latitude' => -6.1574,
                'center_longitude' => 106.7890,
                'radius_meters' => 150,
                'jenis_zona' => 'silent_zone',
                'deskripsi' => 'Zona terlarang suara keras di area rumah sakit',
                'status' => 'aktif',
                'waktu_berlaku' => '24/7',
                'denda' => 250000,
                'keterangan' => 'Bus harus mematikan mesin dan tidak boleh membunyikan klakson'
            ],
            [
                'nama_zona' => 'Zona Terlarang Area Ibadah',
                'kode_zona' => 'RZ-008',
                'center_latitude' => -6.1083,
                'center_longitude' => 106.8789,
                'radius_meters' => 300,
                'jenis_zona' => 'no_stop',
                'deskripsi' => 'Zona terlarang berhenti di area tempat ibadah',
                'status' => 'aktif',
                'waktu_berlaku' => '05:00-22:00',
                'denda' => 350000,
                'keterangan' => 'Bus dilarang berhenti di zona ini untuk menghormati aktivitas ibadah'
            ]
        ];

        foreach ($restrictedZones as $zone) {
            RestrictedZone::create($zone);
        }
    }
}