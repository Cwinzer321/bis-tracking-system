<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\DriverLocation;
use App\Models\Tracking;
use App\Models\Sopir;
use App\Models\Bus;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class VehicleController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        try {
            $query = DriverLocation::with(['sopir', 'tracking.bus'])
                ->where('timestamp', '>=', now()->subHours(24))
                ->orderBy('timestamp', 'desc');

            // Filter by status
            if ($request->has('status')) {
                $query->whereHas('tracking', function($q) use ($request) {
                    $q->where('status', $request->status);
                });
            }

            // Filter by driver name
            if ($request->has('driver')) {
                $query->whereHas('sopir', function($q) use ($request) {
                    $q->where('nama', 'like', '%' . $request->driver . '%');
                });
            }

            // Filter by route
            if ($request->has('route')) {
                $query->whereHas('tracking', function($q) use ($request) {
                    $q->where('rute', 'like', '%' . $request->route . '%');
                });
            }

            // Filter by date
            if ($request->has('date_from')) {
                $query->whereDate('timestamp', '>=', $request->date_from);
            }

            if ($request->has('date_to')) {
                $query->whereDate('timestamp', '<=', $request->date_to);
            }

            $vehicles = $query->paginate(20);

            return response()->json([
                'success' => true,
                'data' => $vehicles,
                'message' => 'Vehicles fetched successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch vehicles: ' . $e->getMessage()
            ], 500);
        }
    }

    public function show($id): JsonResponse
    {
        try {
            $vehicle = DriverLocation::with(['sopir', 'tracking.bus'])
                ->findOrFail($id);

            $data = [
                'id' => $vehicle->id,
                'driver_name' => $vehicle->sopir->nama ?? 'N/A',
                'driver_id' => $vehicle->sopir->id_pegawai ?? 'N/A',
                'phone' => $vehicle->sopir->nomor_telepon ?? 'N/A',
                'bus_id' => $vehicle->tracking->id_bus ?? 'N/A',
                'plate_number' => $vehicle->tracking->no_polisi ?? 'N/A',
                'route' => $vehicle->tracking->rute ?? 'N/A',
                'destination' => $vehicle->tracking->tujuan ?? 'N/A',
                'latitude' => $vehicle->latitude,
                'longitude' => $vehicle->longitude,
                'speed' => $vehicle->speed ?? 0,
                'heading' => $vehicle->heading ?? 0,
                'accuracy' => $vehicle->accuracy ?? 0,
                'is_moving' => $vehicle->is_moving ?? false,
                'address' => $vehicle->address ?? 'N/A',
                'last_update' => $vehicle->timestamp ? $vehicle->timestamp->format('d/m/Y H:i:s') : 'N/A',
                'status' => $vehicle->tracking->status ?? 'idle',
                'average_speed' => $vehicle->tracking->average_speed ?? 0,
                'total_distance' => $vehicle->tracking->total_distance ?? 0,
                'total_violations' => $vehicle->tracking->total_violations ?? 0,
                'notes' => $vehicle->tracking->notes ?? 'N/A'
            ];

            return response()->json([
                'success' => true,
                'data' => $data,
                'message' => 'Vehicle detail fetched successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch vehicle detail: ' . $e->getMessage()
            ], 500);
        }
    }

    public function history($id): JsonResponse
    {
        try {
            $vehicle = DriverLocation::with(['sopir', 'tracking.bus'])
                ->findOrFail($id);

            // Get location history for the last 24 hours
            $history = DriverLocation::where('driver_id', $vehicle->driver_id)
                ->where('timestamp', '>=', now()->subHours(24))
                ->orderBy('timestamp', 'desc')
                ->get()
                ->map(function($location) {
                    return [
                        'id' => $location->id,
                        'latitude' => $location->latitude,
                        'longitude' => $location->longitude,
                        'speed' => $location->speed ?? 0,
                        'heading' => $location->heading ?? 0,
                        'accuracy' => $location->accuracy ?? 0,
                        'is_moving' => $location->is_moving ?? false,
                        'address' => $location->address ?? 'N/A',
                        'timestamp' => $location->timestamp ? $location->timestamp->format('d/m/Y H:i:s') : 'N/A'
                    ];
                });

            return response()->json([
                'success' => true,
                'data' => [
                    'vehicle' => [
                        'id' => $vehicle->id,
                        'driver_name' => $vehicle->sopir->nama ?? 'N/A',
                        'driver_id' => $vehicle->sopir->id_pegawai ?? 'N/A',
                        'bus_id' => $vehicle->tracking->id_bus ?? 'N/A',
                        'plate_number' => $vehicle->tracking->no_polisi ?? 'N/A',
                        'route' => $vehicle->tracking->rute ?? 'N/A'
                    ],
                    'history' => $history
                ],
                'message' => 'Vehicle history fetched successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch vehicle history: ' . $e->getMessage()
            ], 500);
        }
    }

    public function statistics(): JsonResponse
    {
        try {
            $totalVehicles = DriverLocation::where('timestamp', '>=', now()->subHours(24))->distinct('driver_id')->count();
            $activeVehicles = DriverLocation::whereHas('tracking', function($q) {
                $q->where('status', 'active');
            })->where('timestamp', '>=', now()->subHours(1))->distinct('driver_id')->count();
            $idleVehicles = DriverLocation::whereHas('tracking', function($q) {
                $q->where('status', 'completed');
            })->where('timestamp', '>=', now()->subHours(1))->distinct('driver_id')->count();
            $maintenanceVehicles = DriverLocation::whereHas('tracking', function($q) {
                $q->where('status', 'cancelled');
            })->where('timestamp', '>=', now()->subHours(1))->distinct('driver_id')->count();

            return response()->json([
                'success' => true,
                'data' => [
                    'total' => $totalVehicles,
                    'active' => $activeVehicles,
                    'idle' => $idleVehicles,
                    'maintenance' => $maintenanceVehicles
                ],
                'message' => 'Vehicle statistics fetched successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch vehicle statistics: ' . $e->getMessage()
            ], 500);
        }
    }

    public function export(Request $request): JsonResponse
    {
        try {
            $query = DriverLocation::with(['sopir', 'tracking.bus'])
                ->where('timestamp', '>=', now()->subDays(7))
                ->orderBy('timestamp', 'desc');

            // Apply same filters as index
            if ($request->has('status')) {
                $query->whereHas('tracking', function($q) use ($request) {
                    $q->where('status', $request->status);
                });
            }

            if ($request->has('driver')) {
                $query->whereHas('sopir', function($q) use ($request) {
                    $q->where('nama', 'like', '%' . $request->driver . '%');
                });
            }

            if ($request->has('route')) {
                $query->whereHas('tracking', function($q) use ($request) {
                    $q->where('rute', 'like', '%' . $request->route . '%');
                });
            }

            if ($request->has('date_from')) {
                $query->whereDate('timestamp', '>=', $request->date_from);
            }

            if ($request->has('date_to')) {
                $query->whereDate('timestamp', '<=', $request->date_to);
            }

            $vehicles = $query->get()->map(function($vehicle) {
                return [
                    'driver_name' => $vehicle->sopir->nama ?? 'N/A',
                    'driver_id' => $vehicle->sopir->id_pegawai ?? 'N/A',
                    'bus_id' => $vehicle->tracking->id_bus ?? 'N/A',
                    'plate_number' => $vehicle->tracking->no_polisi ?? 'N/A',
                    'route' => $vehicle->tracking->rute ?? 'N/A',
                    'destination' => $vehicle->tracking->tujuan ?? 'N/A',
                    'latitude' => $vehicle->latitude,
                    'longitude' => $vehicle->longitude,
                    'speed' => $vehicle->speed ?? 0,
                    'heading' => $vehicle->heading ?? 0,
                    'status' => $vehicle->tracking->status ?? 'idle',
                    'last_update' => $vehicle->timestamp ? $vehicle->timestamp->format('d/m/Y H:i:s') : 'N/A'
                ];
            });

            return response()->json([
                'success' => true,
                'data' => $vehicles,
                'message' => 'Vehicle data exported successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to export vehicle data: ' . $e->getMessage()
            ], 500);
        }
    }
}
