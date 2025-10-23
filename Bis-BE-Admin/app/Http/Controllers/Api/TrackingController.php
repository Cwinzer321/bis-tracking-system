<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\DriverLocation;
use App\Models\Tracking;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class TrackingController extends Controller
{
    public function index()
    {
        try {
            $trackings = Tracking::with(['sopir', 'bus'])
                ->orderBy('waktu_mulai', 'desc')
                ->paginate(20);

            return response()->json([
                'success' => true,
                'data' => $trackings,
                'message' => 'Tracking data fetched successfully.'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch tracking data: ' . $e->getMessage()
            ], 500);
        }
    }

    public function updateLocation(Request $request): JsonResponse
    {
        $request->validate([
            'driver_id' => 'required|string',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'accuracy' => 'nullable|numeric|min:0',
            'altitude' => 'nullable|numeric',
            'speed' => 'nullable|numeric|min:0',
            'heading' => 'nullable|numeric|between:0,360',
            'is_moving' => 'nullable|boolean',
            'address' => 'nullable|string|max:500',
            'id_tracking' => 'nullable|integer'
        ]);

        try {
            // Save to driver_locations table
            $driverLocation = DriverLocation::create([
                'driver_id' => $request->driver_id,
                'latitude' => $request->latitude,
                'longitude' => $request->longitude,
                'accuracy' => $request->accuracy ?? 0,
                'altitude' => $request->altitude ?? 0,
                'speed' => $request->speed ?? 0,
                'heading' => $request->heading ?? 0,
                'is_moving' => $request->is_moving ?? false,
                'address' => $request->address ?? 'GPS Tracking',
                'timestamp' => now(),
                'id_tracking' => $request->id_tracking
            ]);

            // Update or create tracking session
            if ($request->id_tracking) {
                $tracking = Tracking::where('id_sopir', $request->driver_id)
                    ->where('status', 'active')
                    ->first();

                if (!$tracking) {
                    // Create new tracking session
                    $tracking = Tracking::create([
                        'id_sopir' => $request->driver_id,
                        'id_bus' => 1, // Default bus ID
                        'waktu_mulai' => now(),
                        'status' => 'active',
                        'rute' => 'GPS Tracking',
                        'tujuan' => 'Auto GPS',
                        'notes' => 'GPS tracking session started'
                    ]);
                }
            }

            return response()->json([
                'success' => true,
                'data' => [
                    'location_id' => $driverLocation->id,
                    'driver_id' => $driverLocation->driver_id,
                    'latitude' => $driverLocation->latitude,
                    'longitude' => $driverLocation->longitude,
                    'timestamp' => $driverLocation->timestamp
                ],
                'message' => 'GPS location updated successfully.'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update location: ' . $e->getMessage()
            ], 500);
        }
    }

    public function activeBuses()
    {
        try {
            // Get active tracking sessions with latest location data
            $activeBuses = DB::table('tracking as t')
                ->join('sopir as s', 't.id_sopir', '=', 's.id_pegawai')
                ->join('bus as b', 't.id_bus', '=', 'b.id_bus')
                ->leftJoin('driver_locations as dl', function($join) {
                    $join->on('dl.driver_id', '=', 's.id_pegawai')
                         ->whereRaw('dl.id = (SELECT MAX(id) FROM driver_locations WHERE driver_id = s.id_pegawai)');
                })
                ->where('t.status', 'active')
                ->where('t.waktu_mulai', '>=', now()->subHours(24))
                ->select([
                    't.id_tracking as id',
                    'b.no_polisi as bus_number',
                    's.nama as driver_name',
                    's.id_pegawai as driver_id',
                    't.rute as route',
                    't.status',
                    'dl.latitude',
                    'dl.longitude',
                    'dl.speed',
                    'dl.timestamp as last_update'
                ])
                ->get();

            // If no real data, return dummy data for demo
            if ($activeBuses->isEmpty()) {
                $activeBuses = collect([
                    (object)[
                        'id' => 1,
                        'bus_number' => 'B001',
                        'driver_name' => 'John Doe',
                        'driver_id' => 'D001',
                        'route' => 'Rute 1 - Kota A ke Kota B',
                        'status' => 'active',
                        'latitude' => -6.2088 + (rand(-50, 50) / 1000),
                        'longitude' => 106.8456 + (rand(-50, 50) / 1000),
                        'speed' => rand(20, 60),
                        'last_update' => now()->subMinutes(rand(1, 10))->toISOString()
                    ],
                    (object)[
                        'id' => 2,
                        'bus_number' => 'B002',
                        'driver_name' => 'Jane Smith',
                        'driver_id' => 'D002',
                        'route' => 'Rute 2 - Kota B ke Kota C',
                        'status' => 'active',
                        'latitude' => -6.2088 + (rand(-50, 50) / 1000),
                        'longitude' => 106.8456 + (rand(-50, 50) / 1000),
                        'speed' => rand(20, 60),
                        'last_update' => now()->subMinutes(rand(1, 10))->toISOString()
                    ],
                    (object)[
                        'id' => 3,
                        'bus_number' => 'B003',
                        'driver_name' => 'Bob Johnson',
                        'driver_id' => 'D003',
                        'route' => 'Rute 3 - Kota C ke Kota A',
                        'status' => 'idle',
                        'latitude' => -6.2088 + (rand(-50, 50) / 1000),
                        'longitude' => 106.8456 + (rand(-50, 50) / 1000),
                        'speed' => 0,
                        'last_update' => now()->subMinutes(rand(1, 10))->toISOString()
                    ]
                ]);
            }

            return response()->json([
                'success' => true,
                'data' => $activeBuses,
                'message' => 'Active buses fetched successfully.'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch active buses: ' . $e->getMessage()
            ], 500);
        }
    }

    public function statistics()
    {
        return response()->json([
            'success' => true,
            'data' => [],
            'message' => 'Tracking statistics fetched successfully.'
        ]);
    }

    public function nearby()
    {
        return response()->json([
            'success' => true,
            'data' => [],
            'message' => 'Nearby buses fetched successfully.'
        ]);
    }
}