<?php

namespace App\Http\Controllers;

use App\Models\Sopir;
use App\Services\SopirService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\ValidationException;

class SopirController extends Controller
{
    protected $sopirService;

    public function __construct(SopirService $sopirService)
    {
        $this->sopirService = $sopirService;
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $sopir = $this->sopirService->getAllSopir($request->all());

            return response()->json([
                'success' => true,
                'data' => $sopir,
                'message' => 'Data sopir berhasil diambil',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data sopir',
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
                'nama' => 'required|string|max:100',
                'id_pegawai' => 'required|string|max:50|unique:sopir,id_pegawai',
                'nomor_telepon' => 'nullable|string|max:20',
                'email' => 'nullable|email|max:100',
                'alamat' => 'nullable|string',
                'lisensi_driver' => 'nullable|string|max:20',
                'tanggal_lahir' => 'nullable|date',
                'jenis_kelamin' => 'nullable|in:L,P',
                'status_pegawai' => 'nullable|in:aktif,nonaktif,cuti,suspended',
                'tanggal_mulai_kerja' => 'nullable|date',
                'shift_kerja' => 'nullable|in:pagi,siang,malam,24jam',
                'rute_tetap' => 'nullable|array',
            ]);

            $sopir = $this->sopirService->createSopir($validated);

            return response()->json([
                'success' => true,
                'data' => $sopir,
                'message' => 'Sopir berhasil dibuat',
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
                'message' => 'Gagal membuat sopir',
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
            $sopir = $this->sopirService->getSopirById($id);

            return response()->json([
                'success' => true,
                'data' => $sopir,
                'message' => 'Data sopir berhasil diambil',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Sopir tidak ditemukan',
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
                'nama' => 'sometimes|string|max:100',
                'id_pegawai' => 'sometimes|string|max:50|unique:sopir,id_pegawai,' . $id . ',id_sopir',
                'nomor_telepon' => 'nullable|string|max:20',
                'email' => 'nullable|email|max:100',
                'alamat' => 'nullable|string',
                'lisensi_driver' => 'nullable|string|max:20',
                'tanggal_lahir' => 'nullable|date',
                'jenis_kelamin' => 'nullable|in:L,P',
                'status_pegawai' => 'nullable|in:aktif,nonaktif,cuti,suspended',
                'tanggal_mulai_kerja' => 'nullable|date',
                'shift_kerja' => 'nullable|in:pagi,siang,malam,24jam',
                'rute_tetap' => 'nullable|array',
            ]);

            $sopir = $this->sopirService->updateSopir($id, $validated);

            return response()->json([
                'success' => true,
                'data' => $sopir,
                'message' => 'Sopir berhasil diupdate',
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
                'message' => 'Gagal mengupdate sopir',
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
            $result = $this->sopirService->deleteSopir($id);

            return response()->json([
                'success' => $result,
                'message' => $result ? 'Sopir berhasil dihapus' : 'Sopir tidak ditemukan',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus sopir',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get active sopir.
     */
    public function getActive(): JsonResponse
    {
        try {
            $sopir = $this->sopirService->getActiveSopir();

            return response()->json([
                'success' => true,
                'data' => $sopir,
                'message' => 'Data sopir aktif berhasil diambil',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data sopir aktif',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get online sopir.
     */
    public function getOnline(): JsonResponse
    {
        try {
            $sopir = $this->sopirService->getOnlineSopir();

            return response()->json([
                'success' => true,
                'data' => $sopir,
                'message' => 'Data sopir online berhasil diambil',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data sopir online',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get sopir statistics.
     */
    public function getStatistics(): JsonResponse
    {
        try {
            $statistics = $this->sopirService->getSopirStatistics();

            return response()->json([
                'success' => true,
                'data' => $statistics,
                'message' => 'Statistik sopir berhasil diambil',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil statistik sopir',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get top performers.
     */
    public function getTopPerformers(Request $request): JsonResponse
    {
        try {
            $limit = $request->query('limit', 10);
            $sopir = $this->sopirService->getTopPerformers($limit);

            return response()->json([
                'success' => true,
                'data' => $sopir,
                'message' => 'Data sopir terbaik berhasil diambil',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data sopir terbaik',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get sopir with most violations.
     */
    public function getMostViolations(Request $request): JsonResponse
    {
        try {
            $limit = $request->query('limit', 10);
            $sopir = $this->sopirService->getSopirWithMostViolations($limit);

            return response()->json([
                'success' => true,
                'data' => $sopir,
                'message' => 'Data sopir dengan pelanggaran terbanyak berhasil diambil',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data sopir dengan pelanggaran terbanyak',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Search sopir.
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

            $sopir = $this->sopirService->searchSopir($query);

            return response()->json([
                'success' => true,
                'data' => $sopir,
                'message' => 'Hasil pencarian sopir berhasil diambil',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mencari sopir',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get sopir by shift.
     */
    public function getByShift(string $shift): JsonResponse
    {
        try {
            $sopir = $this->sopirService->getSopirByShift($shift);

            return response()->json([
                'success' => true,
                'data' => $sopir,
                'message' => "Data sopir shift {$shift} berhasil diambil",
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => "Gagal mengambil data sopir shift {$shift}",
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get sopir by status.
     */
    public function getByStatus(string $status): JsonResponse
    {
        try {
            $sopir = $this->sopirService->getSopirByStatus($status);

            return response()->json([
                'success' => true,
                'data' => $sopir,
                'message' => "Data sopir dengan status {$status} berhasil diambil",
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => "Gagal mengambil data sopir dengan status {$status}",
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get sopir performance.
     */
    public function getPerformance(string $id): JsonResponse
    {
        try {
            $performance = $this->sopirService->getSopirPerformance($id);

            return response()->json([
                'success' => true,
                'data' => $performance,
                'message' => 'Data performa sopir berhasil diambil',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data performa sopir',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Update sopir performance.
     */
    public function updatePerformance(Request $request, string $id): JsonResponse
    {
        try {
            $validated = $request->validate([
                'total_trips' => 'nullable|numeric',
                'total_distance' => 'nullable|numeric',
                'total_violations' => 'nullable|numeric',
                'average_speed' => 'nullable|numeric',
                'on_time_percentage' => 'nullable|numeric',
                'customer_rating' => 'nullable|numeric|min:0|max:5',
                'safety_score' => 'nullable|numeric|min:0|max:5',
            ]);

            $sopir = $this->sopirService->updateSopirPerformance($id, $validated);

            return response()->json([
                'success' => true,
                'data' => $sopir,
                'message' => 'Performa sopir berhasil diupdate',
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
                'message' => 'Gagal mengupdate performa sopir',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Update sopir status.
     */
    public function updateStatus(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'id_sopir' => 'required|string',
                'is_online' => 'nullable|boolean',
                'status_kerja' => 'nullable|in:online,offline,busy,break',
            ]);

            $sopir = $this->sopirService->updateSopirStatus($validated);

            return response()->json([
                'success' => true,
                'data' => $sopir,
                'message' => 'Status sopir berhasil diupdate',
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
                'message' => 'Gagal mengupdate status sopir',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Export sopir to Excel.
     */
    public function exportExcel(): JsonResponse
    {
        try {
            $filePath = $this->sopirService->exportSopirToExcel();

            return response()->json([
                'success' => true,
                'data' => ['file_path' => $filePath],
                'message' => 'Data sopir berhasil diexport',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengexport data sopir',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
