<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Bus;
use App\Models\Sopir;
use App\Models\Tracking;
use App\Models\DriverLocation;
use App\Models\Violation;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Get dashboard overview data
     */
    public function overview(Request $request): JsonResponse
    {
        try {
            // Get total buses
            $totalBuses = Bus::count();
            
            // Get active buses (with recent tracking data)
            $activeBuses = Tracking::where('status', 'active')
                ->where('waktu_mulai', '>=', now()->subHours(24))
                ->distinct('id_bus')
                ->count();
            
            // Get total drivers
            $totalDrivers = Sopir::where('status_pegawai', 'aktif')->count();
            
            // Get online drivers
            $onlineDrivers = Sopir::where('is_online', true)->count();
            
            // Get recent violations
            $recentViolations = Violation::where('created_at', '>=', now()->subDays(7))->count();
            
            // Get pending violations
            $pendingViolations = Violation::where('status', 'pending')->count();
            
            // Get vehicles with recent GPS data
            $vehiclesWithGPS = DriverLocation::where('timestamp', '>=', now()->subHours(1))
                ->distinct('driver_id')
                ->count();

            return response()->json([
                'success' => true,
                'data' => [
                    'total_buses' => $totalBuses,
                    'active_buses' => $activeBuses,
                    'total_drivers' => $totalDrivers,
                    'online_drivers' => $onlineDrivers,
                    'recent_violations' => $recentViolations,
                    'pending_violations' => $pendingViolations,
                    'vehicles_with_gps' => $vehiclesWithGPS
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data dashboard: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get real-time vehicle data
     */
    public function vehicles(Request $request): JsonResponse
    {
        try {
            $vehicles = DriverLocation::with(['sopir', 'tracking'])
                ->where('timestamp', '>=', now()->subHours(24))
                ->orderBy('timestamp', 'desc')
                ->get()
                ->map(function ($location) {
                    return [
                        'id' => $location->id,
                        'driver_id' => $location->driver_id,
                        'driver_name' => $location->sopir->nama ?? 'Unknown',
                        'bus_id' => $location->tracking->id_bus ?? 'N/A',
                        'latitude' => (float) $location->latitude,
                        'longitude' => (float) $location->longitude,
                        'speed' => (float) $location->speed ?? 0,
                        'heading' => (float) $location->heading ?? 0,
                        'accuracy' => (float) $location->accuracy ?? 0,
                        'is_moving' => $location->is_moving,
                        'last_update' => $location->timestamp,
                        'address' => $location->address,
                        'zone_name' => $location->zone_name,
                        'is_restricted_zone' => $location->is_restricted_zone
                    ];
                });

            return response()->json([
                'success' => true,
                'data' => $vehicles
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data kendaraan: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get violations data
     */
    public function violations(Request $request): JsonResponse
    {
        try {
            $violations = Violation::with(['driverLocation.sopir'])
                ->orderBy('created_at', 'desc')
                ->limit(50)
                ->get()
                ->map(function ($violation) {
                    return [
                        'id' => $violation->id,
                        'driver_id' => $violation->driverLocation->driver_id ?? 'Unknown',
                        'driver_name' => $violation->driverLocation->sopir->nama ?? 'Unknown',
                        'violation_type' => $violation->violation_type,
                        'severity' => $violation->severity,
                        'status' => $violation->status,
                        'zone_name' => $violation->zone_name,
                        'duration_minutes' => $violation->duration_minutes,
                        'created_at' => $violation->created_at,
                        'reason' => $violation->reason,
                        'admin_notes' => $violation->admin_notes
                    ];
                });

            return response()->json([
                'success' => true,
                'data' => $violations
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data pelanggaran: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get statistics data
     */
    public function statistics(Request $request): JsonResponse
    {
        try {
            // Violation statistics by severity
            $violationStats = Violation::select('severity', DB::raw('count(*) as count'))
                ->groupBy('severity')
                ->get()
                ->pluck('count', 'severity');

            // Violation statistics by status
            $statusStats = Violation::select('status', DB::raw('count(*) as count'))
                ->groupBy('status')
                ->get()
                ->pluck('count', 'status');

            // Recent activity (last 7 days)
            $recentActivity = [
                'violations' => Violation::where('created_at', '>=', now()->subDays(7))->count(),
                'gps_updates' => DriverLocation::where('timestamp', '>=', now()->subDays(7))->count(),
                'active_tracking' => Tracking::where('status', 'active')->count()
            ];

            return response()->json([
                'success' => true,
                'data' => [
                    'violation_stats' => $violationStats,
                    'status_stats' => $statusStats,
                    'recent_activity' => $recentActivity
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data statistik: ' . $e->getMessage()
            ], 500);
        }
    }
}
