<?php

namespace App\Http\Controllers;

use App\Models\RestrictedZone;
use App\Services\RestrictedZoneService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\ValidationException;

class RestrictedZoneController extends Controller
{
    protected $restrictedZoneService;

    public function __construct(RestrictedZoneService $restrictedZoneService)
    {
        $this->restrictedZoneService = $restrictedZoneService;
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $restrictedZones = $this->restrictedZoneService->getAllRestrictedZones($request->all());

            return response()->json([
                'success' => true,
                'data' => $restrictedZones,
                'message' => 'Data zona terbatas berhasil diambil',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data zona terbatas',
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
                'zone_type' => 'required|string|max:50',
                'max_duration_minutes' => 'nullable|numeric|min:0',
                'is_active' => 'nullable|boolean',
                'geometry' => 'required|array',
            ]);

            $restrictedZone = $this->restrictedZoneService->createRestrictedZone($validated);

            return response()->json([
                'success' => true,
                'data' => $restrictedZone,
                'message' => 'Zona terbatas berhasil dibuat',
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
                'message' => 'Gagal membuat zona terbatas',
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
            $restrictedZone = $this->restrictedZoneService->getRestrictedZoneById($id);

            return response()->json([
                'success' => true,
                'data' => $restrictedZone,
                'message' => 'Data zona terbatas berhasil diambil',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Zona terbatas tidak ditemukan',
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
                'zone_type' => 'sometimes|string|max:50',
                'max_duration_minutes' => 'nullable|numeric|min:0',
                'is_active' => 'nullable|boolean',
                'geometry' => 'sometimes|array',
            ]);

            $restrictedZone = $this->restrictedZoneService->updateRestrictedZone($id, $validated);

            return response()->json([
                'success' => true,
                'data' => $restrictedZone,
                'message' => 'Zona terbatas berhasil diupdate',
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
                'message' => 'Gagal mengupdate zona terbatas',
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
            $result = $this->restrictedZoneService->deleteRestrictedZone($id);

            return response()->json([
                'success' => $result,
                'message' => $result ? 'Zona terbatas berhasil dihapus' : 'Zona terbatas tidak ditemukan',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus zona terbatas',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get active restricted zones.
     */
    public function getActive(): JsonResponse
    {
        try {
            $restrictedZones = $this->restrictedZoneService->getActiveRestrictedZones();

            return response()->json([
                'success' => true,
                'data' => $restrictedZones,
                'message' => 'Data zona terbatas aktif berhasil diambil',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data zona terbatas aktif',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get restricted zones by type.
     */
    public function getByType(string $type): JsonResponse
    {
        try {
            $restrictedZones = $this->restrictedZoneService->getRestrictedZonesByType($type);

            return response()->json([
                'success' => true,
                'data' => $restrictedZones,
                'message' => "Data zona terbatas tipe {$type} berhasil diambil",
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => "Gagal mengambil data zona terbatas tipe {$type}",
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Check if point is in restricted zone.
     */
    public function checkPoint(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'latitude' => 'required|numeric|between:-90,90',
                'longitude' => 'required|numeric|between:-180,180',
            ]);

            $result = $this->restrictedZoneService->checkPointInRestrictedZone(
                $validated['latitude'],
                $validated['longitude']
            );

            return response()->json([
                'success' => true,
                'data' => $result,
                'message' => 'Pengecekan zona terbatas berhasil',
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
                'message' => 'Gagal mengecek zona terbatas',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
