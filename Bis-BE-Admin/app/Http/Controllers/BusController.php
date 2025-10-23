<?php

namespace App\Http\Controllers;

use App\Models\Bus;
use App\Services\BusService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\ValidationException;

class BusController extends Controller
{
    protected $busService;

    public function __construct(BusService $busService)
    {
        $this->busService = $busService;
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $buses = $this->busService->getAllBuses($request->all());

            return response()->json([
                'success' => true,
                'data' => $buses,
                'message' => 'Data bus berhasil diambil',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data bus',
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
                'no_polisi' => 'required|string|max:20|unique:bus,no_polisi',
                'kapasitas' => 'required|integer|min:1',
                'merk' => 'nullable|string|max:100',
                'model' => 'nullable|string|max:100',
                'tahun_pembuatan' => 'nullable|integer|min:1900|max:' . date('Y'),
                'warna' => 'nullable|string|max:50',
                'status' => 'nullable|in:aktif,maintenance,nonaktif',
                'rute_tetap' => 'nullable|string|max:100',
                'total_km' => 'nullable|numeric|min:0',
                'tanggal_service_terakhir' => 'nullable|date',
                'tanggal_service_berikutnya' => 'nullable|date|after:today',
                'catatan' => 'nullable|string',
            ]);

            $bus = $this->busService->createBus($validated);

            return response()->json([
                'success' => true,
                'data' => $bus,
                'message' => 'Bus berhasil dibuat',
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
                'message' => 'Gagal membuat bus',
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
            $bus = $this->busService->getBusById($id);

            return response()->json([
                'success' => true,
                'data' => $bus,
                'message' => 'Data bus berhasil diambil',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Bus tidak ditemukan',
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
                'no_polisi' => 'sometimes|string|max:20|unique:bus,no_polisi,' . $id . ',id_bus',
                'kapasitas' => 'sometimes|integer|min:1',
                'merk' => 'nullable|string|max:100',
                'model' => 'nullable|string|max:100',
                'tahun_pembuatan' => 'nullable|integer|min:1900|max:' . date('Y'),
                'warna' => 'nullable|string|max:50',
                'status' => 'nullable|in:aktif,maintenance,nonaktif',
                'rute_tetap' => 'nullable|string|max:100',
                'total_km' => 'nullable|numeric|min:0',
                'tanggal_service_terakhir' => 'nullable|date',
                'tanggal_service_berikutnya' => 'nullable|date',
                'catatan' => 'nullable|string',
            ]);

            $bus = $this->busService->updateBus($id, $validated);

            return response()->json([
                'success' => true,
                'data' => $bus,
                'message' => 'Bus berhasil diupdate',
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
                'message' => 'Gagal mengupdate bus',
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
            $result = $this->busService->deleteBus($id);

            return response()->json([
                'success' => $result,
                'message' => $result ? 'Bus berhasil dihapus' : 'Bus tidak ditemukan',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus bus',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get active buses.
     */
    public function getActive(): JsonResponse
    {
        try {
            $buses = $this->busService->getActiveBuses();

            return response()->json([
                'success' => true,
                'data' => $buses,
                'message' => 'Data bus aktif berhasil diambil',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data bus aktif',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get buses in maintenance.
     */
    public function getMaintenance(): JsonResponse
    {
        try {
            $buses = $this->busService->getMaintenanceBuses();

            return response()->json([
                'success' => true,
                'data' => $buses,
                'message' => 'Data bus dalam maintenance berhasil diambil',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data bus dalam maintenance',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get buses that need service.
     */
    public function getNeedService(): JsonResponse
    {
        try {
            $buses = $this->busService->getBusesNeedService();

            return response()->json([
                'success' => true,
                'data' => $buses,
                'message' => 'Data bus yang perlu service berhasil diambil',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data bus yang perlu service',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Update bus status.
     */
    public function updateStatus(Request $request, string $id): JsonResponse
    {
        try {
            $validated = $request->validate([
                'status' => 'required|in:aktif,maintenance,nonaktif',
            ]);

            $bus = $this->busService->updateBusStatus($id, $validated['status']);

            return response()->json([
                'success' => true,
                'data' => $bus,
                'message' => 'Status bus berhasil diupdate',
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
                'message' => 'Gagal mengupdate status bus',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Update service information.
     */
    public function updateService(Request $request, string $id): JsonResponse
    {
        try {
            $validated = $request->validate([
                'tanggal_service_terakhir' => 'nullable|date',
                'tanggal_service_berikutnya' => 'nullable|date|after:today',
                'total_km' => 'nullable|numeric|min:0',
                'catatan' => 'nullable|string',
            ]);

            $bus = $this->busService->updateBusService($id, $validated);

            return response()->json([
                'success' => true,
                'data' => $bus,
                'message' => 'Informasi service bus berhasil diupdate',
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
                'message' => 'Gagal mengupdate informasi service bus',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
