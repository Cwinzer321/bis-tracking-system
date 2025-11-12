<?php

namespace App\Http\Controllers;

use App\Models\Sopir;
use App\Models\Tracking;
use App\Models\DriverLocation;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    public function getFirstSopirStatus(Request $request)
    {
        try {
            // Try to get sopir by authenticated user first
            $sopir = null;
            if ($request->user()) {
                $sopir = Sopir::where('user_id', $request->user()->id)->with('user')->first();
            }
            
            // If no authenticated user or sopir not found, get first sopir
            if (!$sopir) {
                $sopir = Sopir::with('user')->first();
            }
            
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
            // Get sopir by authenticated user
            $user = $request->user();
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'User tidak terautentikasi'
                ], 401);
            }
            
            $sopir = Sopir::where('user_id', $user->id)->first();
            if (!$sopir) {
                // Fallback to first sopir if user sopir not found
                $sopir = Sopir::first();
            }
            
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

            // Validate coordinates are in Indonesia range
            // Indonesia latitude range: -11 to 6, longitude range: 95 to 141
            $lat = (float)$request->latitude;
            $lng = (float)$request->longitude;
            
            if ($lat < -11 || $lat > 6 || $lng < 95 || $lng > 141) {
                \Log::warning('GPS Activation - Coordinates outside Indonesia range', [
                    'user_id' => $user->id,
                    'sopir_id' => $sopir->id_sopir,
                    'latitude' => $lat,
                    'longitude' => $lng,
                ]);
                return response()->json([
                    'success' => false,
                    'message' => 'Koordinat GPS tidak valid. Pastikan GPS aktif dan akurat. Koordinat: ' . $lat . ', ' . $lng
                ], 422);
            }
            
            // Log received coordinates for debugging
            \Log::info('GPS Activation - Received coordinates', [
                'user_id' => $user->id,
                'sopir_id' => $sopir->id_sopir,
                'latitude' => $lat,
                'longitude' => $lng,
                'address' => $request->address
            ]);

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

            // Get address from reverse geocoding if not provided
            $address = $request->address;
            if (empty($address) || $address === 'Lokasi saat ini') {
                $address = $this->reverseGeocode($request->latitude, $request->longitude);
            }

            // Record location
            $driverLocation = DriverLocation::create([
                'id_sopir' => $sopir->id_sopir,
                'id_tracking' => $tracking->id_tracking,
                'latitude' => $lat,
                'longitude' => $lng,
                'address' => $address,
                'is_moving' => true,
                'timestamp' => now(),
            ]);

            // Log saved coordinates for debugging
            \Log::info('GPS Activation - Saved location', [
                'driver_location_id' => $driverLocation->id,
                'latitude' => $driverLocation->latitude,
                'longitude' => $driverLocation->longitude,
                'address' => $driverLocation->address
            ]);

            return response()->json([
                'success' => true,
                'message' => 'GPS berhasil diaktifkan',
                'tracking' => $tracking,
                'bus' => $bus,
                'location' => [
                    'latitude' => $driverLocation->latitude,
                    'longitude' => $driverLocation->longitude,
                    'address' => $driverLocation->address
                ]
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
            // Get sopir by authenticated user
            $user = $request->user();
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'User tidak terautentikasi'
                ], 401);
            }
            
            $sopir = Sopir::where('user_id', $user->id)->first();
            if (!$sopir) {
                // Fallback to first sopir if user sopir not found
                $sopir = Sopir::first();
            }
            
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

            // Validate coordinates are in Indonesia range
            $lat = (float)$request->latitude;
            $lng = (float)$request->longitude;
            
            if ($lat < -11 || $lat > 6 || $lng < 95 || $lng > 141) {
                \Log::warning('GPS Update Location - Coordinates outside Indonesia range', [
                    'user_id' => $user->id,
                    'sopir_id' => $sopir->id_sopir,
                    'latitude' => $lat,
                    'longitude' => $lng,
                ]);
                return response()->json([
                    'success' => false,
                    'message' => 'Koordinat GPS tidak valid. Koordinat: ' . $lat . ', ' . $lng
                ], 422);
            }
            
            // Log received coordinates for debugging
            \Log::info('GPS Update Location - Received coordinates', [
                'user_id' => $user->id,
                'sopir_id' => $sopir->id_sopir,
                'latitude' => $lat,
                'longitude' => $lng,
                'address' => $request->address
            ]);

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

            // Get address from reverse geocoding if not provided
            $address = $request->address;
            if (empty($address) || $address === 'Lokasi saat ini') {
                $address = $this->reverseGeocode($request->latitude, $request->longitude);
            }

            // Record location
            $driverLocation = DriverLocation::create([
                'id_sopir' => $sopir->id_sopir,
                'id_tracking' => $tracking->id_tracking,
                'latitude' => $lat,
                'longitude' => $lng,
                'address' => $address,
                'is_moving' => $isMoving,
                'timestamp' => now(),
            ]);

            // Log saved coordinates for debugging
            \Log::info('GPS Update Location - Saved location', [
                'driver_location_id' => $driverLocation->id,
                'latitude' => $driverLocation->latitude,
                'longitude' => $driverLocation->longitude,
                'address' => $driverLocation->address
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
                'status_kerja' => $statusKerja,
                'location' => [
                    'latitude' => $driverLocation->latitude,
                    'longitude' => $driverLocation->longitude,
                    'address' => $driverLocation->address
                ]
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

    public function deactivateGPS(Request $request)
    {
        try {
            // Get sopir by authenticated user
            $user = $request->user();
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'User tidak terautentikasi'
                ], 401);
            }
            
            $sopir = Sopir::where('user_id', $user->id)->first();
            if (!$sopir) {
                // Fallback to first sopir if user sopir not found
                $sopir = Sopir::first();
            }
            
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
            // Get sopir by authenticated user
            $user = $request->user();
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'User tidak terautentikasi'
                ], 401);
            }
            
            $sopir = Sopir::where('user_id', $user->id)->first();
            if (!$sopir) {
                return response()->json([
                    'success' => false,
                    'message' => 'Data sopir tidak ditemukan'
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

    /**
     * Reverse geocode coordinates to address using Nominatim API
     */
    private function reverseGeocode($latitude, $longitude)
    {
        try {
            $url = "https://nominatim.openstreetmap.org/reverse?format=json&lat={$latitude}&lon={$longitude}&zoom=18&addressdetails=1";
            
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_USERAGENT, 'BIS Tracking System');
            curl_setopt($ch, CURLOPT_TIMEOUT, 5);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            
            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);
            
            if ($httpCode === 200 && $response) {
                $data = json_decode($response, true);
                if (isset($data['display_name'])) {
                    return $data['display_name'];
                }
            }
        } catch (\Exception $e) {
            \Log::warning('Reverse geocoding failed', [
                'latitude' => $latitude,
                'longitude' => $longitude,
                'error' => $e->getMessage()
            ]);
        }
        
        // Fallback: return coordinates as address
        return "Lat: {$latitude}, Lng: {$longitude}";
    }
}
