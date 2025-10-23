<?php

namespace App\Http\Controllers;

use App\Services\GpsTrackingService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\ValidationException;

class GpsController extends Controller
{
    protected $gpsTrackingService;

    public function __construct(GpsTrackingService $gpsTrackingService)
    {
        $this->gpsTrackingService = $gpsTrackingService;
    }

    /**
     * Track GPS data.
     */
    public function track(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'driver_id' => 'required|string|max:100',
                'latitude' => 'required|numeric|between:-90,90',
                'longitude' => 'required|numeric|between:-180,180',
                'accuracy' => 'nullable|numeric|min:0',
                'altitude' => 'nullable|numeric',
                'speed' => 'nullable|numeric|min:0',
                'heading' => 'nullable|numeric|between:0,360',
                'is_moving' => 'nullable|boolean',
                'address' => 'nullable|string',
                'id_tracking' => 'nullable|string',
            ]);

            $location = $this->gpsTrackingService->saveGpsData($validated);

            // Broadcast to admin clients via WebSocket
            $this->gpsTrackingService->broadcastGpsUpdate($location);

            return response()->json([
                'success' => true,
                'data' => $location,
                'message' => 'GPS data saved successfully',
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to save GPS data',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get vehicle locations.
     */
    public function getLocations(Request $request): JsonResponse
    {
        try {
            $filters = $request->only(['driver_id', 'start_date', 'end_date', 'limit']);
            $locations = $this->gpsTrackingService->getLocations($filters);

            return response()->json([
                'success' => true,
                'data' => $locations,
                'message' => 'Vehicle locations retrieved successfully',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve vehicle locations',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get current location of a driver.
     */
    public function getCurrentLocation(string $driverId): JsonResponse
    {
        try {
            $location = $this->gpsTrackingService->getCurrentLocation($driverId);

            return response()->json([
                'success' => true,
                'data' => $location,
                'message' => 'Current location retrieved successfully',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve current location',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get vehicle statuses.
     */
    public function getVehicleStatuses(): JsonResponse
    {
        try {
            $statuses = $this->gpsTrackingService->getVehicleStatuses();

            return response()->json([
                'success' => true,
                'data' => $statuses,
                'message' => 'Vehicle statuses retrieved successfully',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve vehicle statuses',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get violations.
     */
    public function getViolations(Request $request): JsonResponse
    {
        try {
            $filters = $request->only([
                'driver_id',
                'status',
                'violation_type',
                'start_date',
                'end_date',
                'severity'
            ]);

            $violations = $this->gpsTrackingService->getViolations($filters);

            return response()->json([
                'success' => true,
                'data' => $violations,
                'message' => 'Violations retrieved successfully',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve violations',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get violation by ID.
     */
    public function getViolationById(string $id): JsonResponse
    {
        try {
            $violation = $this->gpsTrackingService->getViolationById($id);

            return response()->json([
                'success' => true,
                'data' => $violation,
                'message' => 'Violation retrieved successfully',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Violation not found',
                'error' => $e->getMessage(),
            ], 404);
        }
    }

    /**
     * Acknowledge violation.
     */
    public function acknowledgeViolation(Request $request, string $id): JsonResponse
    {
        try {
            $validated = $request->validate([
                'reason' => 'nullable|string',
            ]);

            $violation = $this->gpsTrackingService->acknowledgeViolation($id, $validated);

            return response()->json([
                'success' => true,
                'data' => $violation,
                'message' => 'Violation acknowledged successfully',
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to acknowledge violation',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Resolve violation.
     */
    public function resolveViolation(Request $request, string $id): JsonResponse
    {
        try {
            $validated = $request->validate([
                'admin_notes' => 'nullable|string',
            ]);

            $violation = $this->gpsTrackingService->resolveViolation($id, $validated);

            return response()->json([
                'success' => true,
                'data' => $violation,
                'message' => 'Violation resolved successfully',
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to resolve violation',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get GPS statistics.
     */
    public function getStats(): JsonResponse
    {
        try {
            $stats = $this->gpsTrackingService->getStats();

            return response()->json([
                'success' => true,
                'data' => $stats,
                'message' => 'GPS statistics retrieved successfully',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve GPS statistics',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get heatmap data.
     */
    public function getHeatmapData(): JsonResponse
    {
        try {
            $heatmapData = $this->gpsTrackingService->getHeatmapData();

            return response()->json([
                'success' => true,
                'data' => $heatmapData,
                'message' => 'Heatmap data retrieved successfully',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve heatmap data',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Check for violations at current location.
     */
    public function checkViolations(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'driver_id' => 'required|string',
                'latitude' => 'required|numeric|between:-90,90',
                'longitude' => 'required|numeric|between:-180,180',
            ]);

            $violations = $this->gpsTrackingService->checkViolations($validated);

            return response()->json([
                'success' => true,
                'data' => $violations,
                'message' => 'Violation check completed',
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to check violations',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
