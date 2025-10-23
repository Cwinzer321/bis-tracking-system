<?php

namespace App\Http\Controllers;

use App\Models\BusStop;
use App\Services\BusStopService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\ValidationException;

class BusStopController extends Controller
{
    protected $busStopService;

    public function __construct(BusStopService $busStopService)
    {
        $this->busStopService = $busStopService;
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $busStops = $this->busStopService->getAllBusStops($request->all());

            return response()->json([
                'success' => true,
                'data' => $busStops,
                'message' => 'Data halte bus berhasil diambil',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data halte bus',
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
                'name' => 'required|string|max:255',
                'description' => 'nullable|string',
                'stop_code' => 'required|string|max:20|unique:bus_stops,stop_code',
                'is_active' => 'nullable|boolean',
                'latitude' => 'required|numeric|between:-90,90',
                'longitude' => 'required|numeric|between:-180,180',
            ]);

            $busStop = $this->busStopService->createBusStop($validated);

            return response()->json([
                'success' => true,
                'data' => $busStop,
                'message' => 'Halte bus berhasil dibuat',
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
                'message' => 'Gagal membuat halte bus',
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
            $busStop = $this->busStopService->getBusStopById($id);

            return response()->json([
                'success' => true,
                'data' => $busStop,
                'message' => 'Data halte bus berhasil diambil',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Halte bus tidak ditemukan',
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
                'name' => 'sometimes|string|max:255',
                'description' => 'nullable|string',
                'stop_code' => 'sometimes|string|max:20|unique:bus_stops,stop_code,' . $id . ',id',
                'is_active' => 'nullable|boolean',
                'latitude' => 'sometimes|numeric|between:-90,90',
                'longitude' => 'sometimes|numeric|between:-180,180',
            ]);

            $busStop = $this->busStopService->updateBusStop($id, $validated);

            return response()->json([
                'success' => true,
                'data' => $busStop,
                'message' => 'Halte bus berhasil diupdate',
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
                'message' => 'Gagal mengupdate halte bus',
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
            $result = $this->busStopService->deleteBusStop($id);

            return response()->json([
                'success' => $result,
                'message' => $result ? 'Halte bus berhasil dihapus' : 'Halte bus tidak ditemukan',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus halte bus',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get active bus stops.
     */
    public function getActive(): JsonResponse
    {
        try {
            $busStops = $this->busStopService->getActiveBusStops();

            return response()->json([
                'success' => true,
                'data' => $busStops,
                'message' => 'Data halte bus aktif berhasil diambil',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data halte bus aktif',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Search bus stops.
     */
    public function search(Request $request): JsonResponse
    {
        try {
            $query = $request->query('q');

            if (!$query) {
                return response()->json([
                    'success' => false,
                    'message' => 'Query pencarian diperlukan',
                ], 400);
            }

            $busStops = $this->busStopService->searchBusStops($query);

            return response()->json([
                'success' => true,
                'data' => $busStops,
                'message' => 'Hasil pencarian halte bus berhasil diambil',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mencari halte bus',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get nearby bus stops.
     */
    public function getNearby(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'latitude' => 'required|numeric|between:-90,90',
                'longitude' => 'required|numeric|between:-180,180',
                'radius' => 'nullable|numeric|min:0|max:10',
            ]);

            $busStops = $this->busStopService->getNearbyBusStops(
                $validated['latitude'],
                $validated['longitude'],
                $validated['radius'] ?? 1
            );

            return response()->json([
                'success' => true,
                'data' => $busStops,
                'message' => 'Data halte bus terdekat berhasil diambil',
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
                'message' => 'Gagal mengambil data halte bus terdekat',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
