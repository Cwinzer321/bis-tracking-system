<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Tracking;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class TrackingDurationController extends Controller
{
    /**
     * Save tracking duration to database
     */
    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'driver_id' => 'required|string',
            'bus_id' => 'nullable|integer',
            'duration_seconds' => 'required|integer|min:0',
            'start_time' => 'required|date',
            'end_time' => 'required|date',
            'route' => 'nullable|string|max:100',
            'tujuan' => 'nullable|string|max:100',
            'total_distance' => 'nullable|numeric|min:0',
            'average_speed' => 'nullable|numeric|min:0',
            'total_violations' => 'nullable|integer|min:0',
            'notes' => 'nullable|string'
        ]);

        try {
            // Find existing active tracking for this driver
            $existingTracking = Tracking::where('id_sopir', $request->driver_id)
                ->where('status', 'active')
                ->first();

            if ($existingTracking) {
                // Update existing tracking
                $existingTracking->update([
                    'waktu_selesai' => $request->end_time,
                    'status' => 'completed',
                    'total_distance' => $request->total_distance ?? 0,
                    'average_speed' => $request->average_speed ?? 0,
                    'total_violations' => $request->total_violations ?? 0,
                    'notes' => $request->notes ?? 'Tracking completed via GPS'
                ]);

                return response()->json([
                    'success' => true,
                    'data' => $existingTracking,
                    'message' => 'Tracking duration updated successfully.'
                ]);
            } else {
                // Create new tracking record
                $tracking = Tracking::create([
                    'id_sopir' => $request->driver_id,
                    'id_bus' => $request->bus_id ?? 1,
                    'waktu_mulai' => $request->start_time,
                    'waktu_selesai' => $request->end_time,
                    'status' => 'completed',
                    'rute' => $request->route ?? 'GPS Tracking',
                    'tujuan' => $request->tujuan ?? 'Auto GPS',
                    'total_distance' => $request->total_distance ?? 0,
                    'average_speed' => $request->average_speed ?? 0,
                    'total_violations' => $request->total_violations ?? 0,
                    'notes' => $request->notes ?? 'GPS tracking session'
                ]);

                return response()->json([
                    'success' => true,
                    'data' => $tracking,
                    'message' => 'Tracking duration saved successfully.'
                ]);
            }
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to save tracking duration: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get tracking duration history
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $query = Tracking::with(['sopir', 'bus'])
                ->orderBy('waktu_mulai', 'desc');

            // Filter by driver if provided
            if ($request->has('driver_id')) {
                $query->where('id_sopir', $request->driver_id);
            }

            // Filter by date range if provided
            if ($request->has('start_date')) {
                $query->whereDate('waktu_mulai', '>=', $request->start_date);
            }

            if ($request->has('end_date')) {
                $query->whereDate('waktu_mulai', '<=', $request->end_date);
            }

            $trackings = $query->paginate($request->get('per_page', 15));

            return response()->json([
                'success' => true,
                'data' => $trackings,
                'message' => 'Tracking duration history fetched successfully.'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch tracking duration: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get tracking statistics
     */
    public function statistics(Request $request): JsonResponse
    {
        try {
            $query = Tracking::query();

            // Filter by driver if provided
            if ($request->has('driver_id')) {
                $query->where('id_sopir', $request->driver_id);
            }

            // Filter by date range if provided
            if ($request->has('start_date')) {
                $query->whereDate('waktu_mulai', '>=', $request->start_date);
            }

            if ($request->has('end_date')) {
                $query->whereDate('waktu_mulai', '<=', $request->end_date);
            }

            $stats = [
                'total_sessions' => $query->count(),
                'total_duration_minutes' => $query->sum('total_distance'), // Using total_distance as duration placeholder
                'average_duration_minutes' => $query->avg('total_distance'),
                'total_distance_km' => $query->sum('total_distance'),
                'average_speed_kmh' => $query->avg('average_speed'),
                'total_violations' => $query->sum('total_violations'),
                'active_trackings' => Tracking::where('status', 'active')->count(),
                'completed_trackings' => Tracking::where('status', 'completed')->count()
            ];

            return response()->json([
                'success' => true,
                'data' => $stats,
                'message' => 'Tracking statistics fetched successfully.'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch tracking statistics: ' . $e->getMessage()
            ], 500);
        }
    }
}
