<?php

namespace App\Http\Controllers;

use App\Services\TrackingService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\ValidationException;

class TrackingController extends Controller
{
    protected $trackingService;

    public function __construct(TrackingService $trackingService)
    {
        $this->trackingService = $trackingService;
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $trackings = $this->trackingService->getAllTrackings($request->all());

            return response()->json([
                'success' => true,
                'data' => $trackings,
                'message' => 'Data tracking berhasil diambil',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data tracking',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'id_sopir' => 'required|string|exists:sopir,id_sopir',
                'id_bus' => 'required|string|exists:bus,id_bus',
                'waktu_mulai' => 'required|date',
                'rute' => 'nullable|string|max:100',
                'tujuan' => 'nullable|string|max:100',
                'notes' => 'nullable|string',
            ]);

            $tracking = $this->trackingService->createTracking($validated);

            return response()->json([
                'success' => true,
                'data' => $tracking,
                'message' => 'Tracking berhasil dibuat',
            ], 201);
        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal membuat tracking',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id): JsonResponse
    {
        try {
            $tracking = $this->trackingService->getTrackingById($id);

            return response()->json([
                'success' => true,
                'data' => $tracking,
                'message' => 'Data tracking berhasil diambil',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Tracking tidak ditemukan',
                'error' => $e->getMessage(),
            ], 404);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id): JsonResponse
    {
        try {
            $validated = $request->validate([
                'waktu_selesai' => 'nullable|date|after:waktu_mulai',
                'status' => 'nullable|in:active,completed,cancelled',
                'rute' => 'nullable|string|max:100',
                'tujuan' => 'nullable|string|max:100',
                'total_distance' => 'nullable|numeric|min:0',
                'average_speed' => 'nullable|numeric|min:0',
                'total_violations' => 'nullable|integer|min:0',
                'notes' => 'nullable|string',
            ]);

            $tracking = $this->trackingService->updateTracking($id, $validated);

            return response()->json([
                'success' => true,
                'data' => $tracking,
                'message' => 'Tracking berhasil diupdate',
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
                'message' => 'Gagal mengupdate tracking',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id): JsonResponse
    {
        try {
            $result = $this->trackingService->deleteTracking($id);

            return response()->json([
                'success' => $result,
                'message' => $result ? 'Tracking berhasil dihapus' : 'Tracking tidak ditemukan',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus tracking',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get active trackings.
     */
    public function getActive(): JsonResponse
    {
        try {
            $trackings = $this->trackingService->getActiveTrackings();

            return response()->json([
                'success' => true,
                'data' => $trackings,
                'message' => 'Data tracking aktif berhasil diambil',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data tracking aktif',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Complete tracking.
     */
    public function complete(Request $request, string $id): JsonResponse
    {
        try {
            $validated = $request->validate([
                'waktu_selesai' => 'nullable|date',
                'total_distance' => 'nullable|numeric|min:0',
                'average_speed' => 'nullable|numeric|min:0',
                'total_violations' => 'nullable|integer|min:0',
                'notes' => 'nullable|string',
            ]);

            $tracking = $this->trackingService->completeTracking($id, $validated);

            return response()->json([
                'success' => true,
                'data' => $tracking,
                'message' => 'Tracking berhasil diselesaikan',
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
                'message' => 'Gagal menyelesaikan tracking',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Cancel tracking.
     */
    public function cancel(Request $request, string $id): JsonResponse
    {
        try {
            $validated = $request->validate([
                'reason' => 'nullable|string',
            ]);

            $tracking = $this->trackingService->cancelTracking($id, $validated);

            return response()->json([
                'success' => true,
                'data' => $tracking,
                'message' => 'Tracking berhasil dibatalkan',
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
                'message' => 'Gagal membatalkan tracking',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get tracking by driver.
     */
    public function getByDriver(string $driverId): JsonResponse
    {
        try {
            $trackings = $this->trackingService->getTrackingsByDriver($driverId);

            return response()->json([
                'success' => true,
                'data' => $trackings,
                'message' => 'Data tracking driver berhasil diambil',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data tracking driver',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get tracking by bus.
     */
    public function getByBus(string $busId): JsonResponse
    {
        try {
            $trackings = $this->trackingService->getTrackingsByBus($busId);

            return response()->json([
                'success' => true,
                'data' => $trackings,
                'message' => 'Data tracking bus berhasil diambil',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data tracking bus',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get tracking statistics.
     */
    public function getStatistics(Request $request): JsonResponse
    {
        try {
            $filters = $request->only(['start_date', 'end_date', 'driver_id', 'bus_id']);
            $statistics = $this->trackingService->getTrackingStatistics($filters);

            return response()->json([
                'success' => true,
                'data' => $statistics,
                'message' => 'Statistik tracking berhasil diambil',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil statistik tracking',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
