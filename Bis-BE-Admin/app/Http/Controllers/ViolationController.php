<?php

namespace App\Http\Controllers;

use App\Services\ViolationService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\ValidationException;

class ViolationController extends Controller
{
    protected $violationService;

    public function __construct(ViolationService $violationService)
    {
        $this->violationService = $violationService;
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $violations = $this->violationService->getAllViolations($request->all());

            return response()->json([
                'success' => true,
                'data' => $violations,
                'message' => 'Data pelanggaran berhasil diambil',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data pelanggaran',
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
                'driver_id' => 'required|string',
                'location_id' => 'required|string|exists:driver_locations,id',
                'violation_type' => 'required|string|max:50',
                'zone_id' => 'nullable|string|max:100',
                'zone_name' => 'nullable|string|max:255',
                'duration_minutes' => 'nullable|numeric|min:0',
                'severity' => 'nullable|in:low,medium,high',
                'reason' => 'nullable|string',
            ]);

            $violation = $this->violationService->createViolation($validated);

            return response()->json([
                'success' => true,
                'data' => $violation,
                'message' => 'Pelanggaran berhasil dibuat',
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
                'message' => 'Gagal membuat pelanggaran',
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
            $violation = $this->violationService->getViolationById($id);

            return response()->json([
                'success' => true,
                'data' => $violation,
                'message' => 'Data pelanggaran berhasil diambil',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Pelanggaran tidak ditemukan',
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
                'violation_type' => 'sometimes|string|max:50',
                'zone_id' => 'nullable|string|max:100',
                'zone_name' => 'nullable|string|max:255',
                'duration_minutes' => 'nullable|numeric|min:0',
                'severity' => 'nullable|in:low,medium,high',
                'status' => 'nullable|in:pending,acknowledged,resolved',
                'reason' => 'nullable|string',
                'admin_notes' => 'nullable|string',
            ]);

            $violation = $this->violationService->updateViolation($id, $validated);

            return response()->json([
                'success' => true,
                'data' => $violation,
                'message' => 'Pelanggaran berhasil diupdate',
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
                'message' => 'Gagal mengupdate pelanggaran',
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
            $result = $this->violationService->deleteViolation($id);

            return response()->json([
                'success' => $result,
                'message' => $result ? 'Pelanggaran berhasil dihapus' : 'Pelanggaran tidak ditemukan',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus pelanggaran',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Acknowledge violation.
     */
    public function acknowledge(Request $request, string $id): JsonResponse
    {
        try {
            $validated = $request->validate([
                'reason' => 'nullable|string',
            ]);

            $violation = $this->violationService->acknowledgeViolation($id, $validated);

            return response()->json([
                'success' => true,
                'data' => $violation,
                'message' => 'Pelanggaran berhasil diakui',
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
                'message' => 'Gagal mengakui pelanggaran',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Resolve violation.
     */
    public function resolve(Request $request, string $id): JsonResponse
    {
        try {
            $validated = $request->validate([
                'admin_notes' => 'nullable|string',
            ]);

            $violation = $this->violationService->resolveViolation($id, $validated);

            return response()->json([
                'success' => true,
                'data' => $violation,
                'message' => 'Pelanggaran berhasil diselesaikan',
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
                'message' => 'Gagal menyelesaikan pelanggaran',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get violations by driver.
     */
    public function getByDriver(string $driverId): JsonResponse
    {
        try {
            $violations = $this->violationService->getViolationsByDriver($driverId);

            return response()->json([
                'success' => true,
                'data' => $violations,
                'message' => 'Data pelanggaran driver berhasil diambil',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data pelanggaran driver',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get pending violations.
     */
    public function getPending(): JsonResponse
    {
        try {
            $violations = $this->violationService->getPendingViolations();

            return response()->json([
                'success' => true,
                'data' => $violations,
                'message' => 'Data pelanggaran pending berhasil diambil',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data pelanggaran pending',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get high severity violations.
     */
    public function getHighSeverity(): JsonResponse
    {
        try {
            $violations = $this->violationService->getHighSeverityViolations();

            return response()->json([
                'success' => true,
                'data' => $violations,
                'message' => 'Data pelanggaran severity tinggi berhasil diambil',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data pelanggaran severity tinggi',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get violation statistics.
     */
    public function getStatistics(Request $request): JsonResponse
    {
        try {
            $filters = $request->only(['start_date', 'end_date', 'driver_id', 'violation_type', 'severity']);
            $statistics = $this->violationService->getViolationStatistics($filters);

            return response()->json([
                'success' => true,
                'data' => $statistics,
                'message' => 'Statistik pelanggaran berhasil diambil',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil statistik pelanggaran',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get recent violations.
     */
    public function getRecent(Request $request): JsonResponse
    {
        try {
            $days = $request->query('days', 7);
            $violations = $this->violationService->getRecentViolations($days);

            return response()->json([
                'success' => true,
                'data' => $violations,
                'message' => 'Data pelanggaran terbaru berhasil diambil',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data pelanggaran terbaru',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
