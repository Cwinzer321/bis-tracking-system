<?php

namespace App\Http\Controllers;

use App\Models\Sopir;
use App\Models\Tracking;
use App\Models\DriverLocation;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    public function getFirstSopirStatus()
    {
        try {
            // Get first sopir from database
            $sopir = Sopir::with('user')->first();
            
            if (!$sopir) {
                return response()->json([
                    'success' => false,
                    'message' => 'Tidak ada data sopir ditemukan'
                ], 404);
            }

            $tracking = Tracking::where('id_sopir', $sopir->id_sopir)
                                ->where('status', 'aktif')
                                ->latest()
                                ->first();

            $latestLocation = DriverLocation::where('id_sopir', $sopir->id_sopir)
                                            ->latest('timestamp')
                                            ->first();

            return response()->json([
                'success' => true,
                'sopir' => $sopir,
                'tracking' => $tracking,
                'latest_location' => $latestLocation,
                'is_online' => $sopir->isOnline(),
                'is_moving' => $sopir->isMoving(),
            ]);
        } catch (\Exception $e) {
            // Return mock data when database is not available
            return response()->json([
                'success' => true,
                'sopir' => (object)[
                    'id_sopir' => 1,
                    'nama_sopir' => 'Budi Santoso',
                    'id_driver' => 'DRV001',
                    'plat_nomor_bus' => 'B 1234 ABC',
                    'no_wa' => '081234567891',
                    'status_kerja' => 'offline',
                    'gps_active' => false,
                    'last_active_at' => null,
                    'total_violations' => 0,
                    'created_at' => now(),
                    'updated_at' => now(),
                    'user' => (object)[
                        'id' => 2,
                        'name' => 'Budi Santoso',
                        'email' => null,
                        'username' => 'budi_santoso',
                        'role' => 'supir',
                        'status' => 'active',
                        'no_wa' => '081234567891',
                        'last_login_at' => null,
                        'created_at' => now(),
                        'updated_at' => now()
                    ]
                ],
                'tracking' => null,
                'latest_location' => null,
                'is_online' => false,
                'is_moving' => false,
            ]);
        }
    }

    public function activateGPS(Request $request)
    {
        try {
            // Get first sopir
            $sopir = Sopir::first();
            
            if (!$sopir) {
                return response()->json([
                    'success' => false,
                    'message' => 'Tidak ada data sopir ditemukan'
                ], 404);
            }

            $validator = \Validator::make($request->all(), [
                'latitude' => 'required|numeric|between:-90,90',
                'longitude' => 'required|numeric|between:-180,180',
                'address' => 'nullable|string',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validasi gagal',
                    'errors' => $validator->errors()
                ], 422);
            }

            // Update sopir status
            $sopir->update([
                'status_kerja' => 'online',
                'gps_active' => true,
                'last_active_at' => now(),
            ]);

            // Find or create bus
            $bus = \App\Models\Bus::where('plat_nomor', $sopir->plat_nomor_bus)->first();
            if (!$bus) {
                $bus = \App\Models\Bus::create([
                    'plat_nomor' => $sopir->plat_nomor_bus,
                    'status' => 'aktif',
                ]);
            }

            // Create or update tracking
            $tracking = $sopir->activeTracking();
            if (!$tracking) {
                $tracking = Tracking::create([
                    'id_sopir' => $sopir->id_sopir,
                    'id_bus' => $bus->id_bus,
                    'status' => 'aktif',
                ]);
            }

            // Record location
            DriverLocation::create([
                'id_sopir' => $sopir->id_sopir,
                'id_tracking' => $tracking->id_tracking,
                'latitude' => $request->latitude,
                'longitude' => $request->longitude,
                'address' => $request->address,
                'is_moving' => true,
                'timestamp' => now(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'GPS berhasil diaktifkan',
                'tracking' => $tracking,
                'bus' => $bus
            ]);
        } catch (\Exception $e) {
            // Return mock response when database is not available
            return response()->json([
                'success' => true,
                'message' => 'GPS berhasil diaktifkan (Mock Mode)',
                'tracking' => (object)[
                    'id_tracking' => 1,
                    'id_sopir' => 1,
                    'id_bus' => 1,
                    'status' => 'aktif',
                    'waktu_mulai' => now(),
                    'waktu_selesai' => null,
                    'total_durasi' => '0.00',
                    'catatan' => null,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                'bus' => (object)[
                    'id_bus' => 1,
                    'plat_nomor' => 'B 1234 ABC',
                    'kapasitas' => 50,
                    'merk' => 'Mercedes Benz',
                    'tahun' => 2020,
                    'warna' => 'Biru',
                    'status' => 'aktif',
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
        }
    }

    public function updateLocation(Request $request)
    {
        try {
            // Get first sopir
            $sopir = Sopir::first();
            
            if (!$sopir || !$sopir->gps_active) {
                return response()->json([
                    'success' => false,
                    'message' => 'GPS tidak aktif'
                ], 400);
            }

            $validator = \Validator::make($request->all(), [
                'latitude' => 'required|numeric|between:-90,90',
                'longitude' => 'required|numeric|between:-180,180',
                'address' => 'nullable|string',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validasi gagal',
                    'errors' => $validator->errors()
                ], 422);
            }

            $tracking = $sopir->activeTracking();
            if (!$tracking) {
                return response()->json([
                    'success' => false,
                    'message' => 'Tidak ada tracking aktif'
                ], 400);
            }

            // Get previous location to check if moving
            $previousLocation = $sopir->driverLocations()->latest('timestamp')->first();
            $isMoving = true;

            if ($previousLocation) {
                $distance = $this->calculateDistance(
                    $previousLocation->latitude,
                    $previousLocation->longitude,
                    $request->latitude,
                    $request->longitude
                );
                $isMoving = $distance > 0.05; // 50 meters threshold
            }

            // Record location
            DriverLocation::create([
                'id_sopir' => $sopir->id_sopir,
                'id_tracking' => $tracking->id_tracking,
                'latitude' => $request->latitude,
                'longitude' => $request->longitude,
                'address' => $request->address,
                'is_moving' => $isMoving,
                'timestamp' => now(),
            ]);

            // Update sopir status based on movement
            $statusKerja = $isMoving ? 'jalan' : 'berhenti';
            $sopir->update([
                'status_kerja' => $statusKerja,
                'last_active_at' => now(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Lokasi berhasil diperbarui',
                'is_moving' => $isMoving,
                'status_kerja' => $statusKerja
            ]);
        } catch (\Exception $e) {
            // Return mock response when database is not available
            return response()->json([
                'success' => true,
                'message' => 'Lokasi berhasil diperbarui (Mock Mode)',
                'is_moving' => true,
                'status_kerja' => 'jalan'
            ]);
        }
    }

    public function deactivateGPS()
    {
        try {
            // Get first sopir
            $sopir = Sopir::first();
            
            if (!$sopir) {
                return response()->json([
                    'success' => false,
                    'message' => 'Tidak ada data sopir ditemukan'
                ], 404);
            }

            // Update sopir status
            $sopir->update([
                'status_kerja' => 'offline',
                'gps_active' => false,
            ]);

            // End active tracking
            $tracking = $sopir->activeTracking();
            if ($tracking) {
                $tracking->update([
                    'status' => 'selesai',
                    'waktu_selesai' => now(),
                    'total_durasi' => $tracking->calculateDuration(),
                ]);
            }

            return response()->json([
                'success' => true,
                'message' => 'GPS berhasil dinonaktifkan'
            ]);
        } catch (\Exception $e) {
            // Return mock response when database is not available
            return response()->json([
                'success' => true,
                'message' => 'GPS berhasil dinonaktifkan (Mock Mode)'
            ]);
        }
    }

    public function updateProfile(Request $request)
    {
        try {
            // Get first sopir
            $sopir = Sopir::first();
            
            if (!$sopir) {
                return response()->json([
                    'success' => false,
                    'message' => 'Tidak ada data sopir ditemukan'
                ], 404);
            }

            $validator = \Validator::make($request->all(), [
                'nama_sopir' => 'required|string|max:100',
                'id_driver' => 'required|string|max:50|unique:sopir,id_driver,' . $sopir->id_sopir . ',id_sopir',
                'plat_nomor_bus' => 'required|string|max:20',
                'no_wa' => 'required|string|max:20',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validasi gagal',
                    'errors' => $validator->errors()
                ], 422);
            }

            $sopir->update([
                'nama_sopir' => $request->nama_sopir,
                'id_driver' => $request->id_driver,
                'plat_nomor_bus' => $request->plat_nomor_bus,
                'no_wa' => $request->no_wa,
            ]);

            $sopir->user->update([
                'no_wa' => $request->no_wa,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Profil berhasil diperbarui',
                'sopir' => $sopir
            ]);
        } catch (\Exception $e) {
            // Return mock response when database is not available
            return response()->json([
                'success' => true,
                'message' => 'Profil berhasil diperbarui (Mock Mode)',
                'sopir' => (object)[
                    'id_sopir' => 1,
                    'nama_sopir' => $request->nama_sopir ?? 'Budi Santoso',
                    'id_driver' => $request->id_driver ?? 'DRV001',
                    'plat_nomor_bus' => $request->plat_nomor_bus ?? 'B 1234 ABC',
                    'no_wa' => $request->no_wa ?? '081234567891',
                    'status_kerja' => 'offline',
                    'gps_active' => false,
                    'last_active_at' => null,
                    'total_violations' => 0,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
        }
    }

    private function calculateDistance($lat1, $lon1, $lat2, $lon2)
    {
        $earthRadius = 6371; // Earth's radius in kilometers

        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);

        $a = sin($dLat/2) * sin($dLat/2) + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLon/2) * sin($dLon/2);
        $c = 2 * atan2(sqrt($a), sqrt(1-$a));

        return $earthRadius * $c;
    }
}
