<?php

namespace App\Http\Controllers;

use App\Models\Location;
use App\Services\LocationService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\ValidationException;

class LocationController extends Controller
{
    protected $locationService;

    public function __construct(LocationService $locationService)
    {
        $this->locationService = $locationService;
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $locations = $this->locationService->getAllLocations($request->all());

            return response()->json([
                'success' => true,
                'data' => $locations,
                'message' => 'Data lokasi berhasil diambil',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data lokasi',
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
                'address' => 'nullable|string|max:100',
                'city' => 'nullable|string|max:50',
                'province' => 'nullable|string|max:50',
                'postal_code' => 'nullable|string|max:10',
                'country' => 'nullable|string|max:50',
                'latitude' => 'nullable|numeric|between:-90,90',
                'longitude' => 'nullable|numeric|between:-180,180',
                'is_active' => 'nullable|boolean',
            ]);

            $location = $this->locationService->createLocation($validated);

            return response()->json([
                'success' => true,
                'data' => $location,
                'message' => 'Lokasi berhasil dibuat',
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
                'message' => 'Gagal membuat lokasi',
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
            $location = $this->locationService->getLocationById($id);

            return response()->json([
                'success' => true,
                'data' => $location,
                'message' => 'Data lokasi berhasil diambil',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Lokasi tidak ditemukan',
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
                'address' => 'nullable|string|max:100',
                'city' => 'nullable|string|max:50',
                'province' => 'nullable|string|max:50',
                'postal_code' => 'nullable|string|max:10',
                'country' => 'nullable|string|max:50',
                'latitude' => 'nullable|numeric|between:-90,90',
                'longitude' => 'nullable|numeric|between:-180,180',
                'is_active' => 'nullable|boolean',
            ]);

            $location = $this->locationService->updateLocation($id, $validated);

            return response()->json([
                'success' => true,
                'data' => $location,
                'message' => 'Lokasi berhasil diupdate',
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
                'message' => 'Gagal mengupdate lokasi',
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
            $result = $this->locationService->deleteLocation($id);

            return response()->json([
                'success' => $result,
                'message' => $result ? 'Lokasi berhasil dihapus' : 'Lokasi tidak ditemukan',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus lokasi',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get active locations.
     */
    public function getActive(): JsonResponse
    {
        try {
            $locations = $this->locationService->getActiveLocations();

            return response()->json([
                'success' => true,
                'data' => $locations,
                'message' => 'Data lokasi aktif berhasil diambil',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data lokasi aktif',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get locations by city.
     */
    public function getByCity(string $city): JsonResponse
    {
        try {
            $locations = $this->locationService->getLocationsByCity($city);

            return response()->json([
                'success' => true,
                'data' => $locations,
                'message' => "Data lokasi di {$city} berhasil diambil",
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => "Gagal mengambil data lokasi di {$city}",
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get locations by province.
     */
    public function getByProvince(string $province): JsonResponse
    {
        try {
            $locations = $this->locationService->getLocationsByProvince($province);

            return response()->json([
                'success' => true,
                'data' => $locations,
                'message' => "Data lokasi di {$province} berhasil diambil",
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => "Gagal mengambil data lokasi di {$province}",
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Search locations.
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

            $locations = $this->locationService->searchLocations($query);

            return response()->json([
                'success' => true,
                'data' => $locations,
                'message' => 'Hasil pencarian lokasi berhasil diambil',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mencari lokasi',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get nearby locations.
     */
    public function getNearby(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'latitude' => 'required|numeric|between:-90,90',
                'longitude' => 'required|numeric|between:-180,180',
                'radius' => 'nullable|numeric|min:0|max:100',
            ]);

            $locations = $this->locationService->getNearbyLocations(
                $validated['latitude'],
                $validated['longitude'],
                $validated['radius'] ?? 10
            );

            return response()->json([
                'success' => true,
                'data' => $locations,
                'message' => 'Data lokasi terdekat berhasil diambil',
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
                'message' => 'Gagal mengambil data lokasi terdekat',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
