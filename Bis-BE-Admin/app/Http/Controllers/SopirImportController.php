<?php

namespace App\Http\Controllers;

use App\Services\SopirImportService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\ValidationException;

class SopirImportController extends Controller
{
    protected $sopirImportService;

    public function __construct(SopirImportService $sopirImportService)
    {
        $this->sopirImportService = $sopirImportService;
    }

    /**
     * Import sopir from Excel file.
     */
    public function import(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'file' => 'required|file|mimes:xlsx,xls,csv|max:10240', // 10MB max
                'update_existing' => 'nullable|boolean',
            ]);

            $result = $this->sopirImportService->importFromExcel(
                $validated['file'],
                $validated['update_existing'] ?? false
            );

            return response()->json([
                'success' => true,
                'data' => $result,
                'message' => 'Import sopir berhasil',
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
                'message' => 'Gagal mengimport data sopir',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Download template for import.
     */
    public function downloadTemplate(): JsonResponse
    {
        try {
            $filePath = $this->sopirImportService->downloadTemplate();

            return response()->json([
                'success' => true,
                'data' => ['file_path' => $filePath],
                'message' => 'Template berhasil diunduh',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengunduh template',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Validate import data.
     */
    public function validateImport(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'file' => 'required|file|mimes:xlsx,xls,csv|max:10240',
            ]);

            $result = $this->sopirImportService->validateImportData($validated['file']);

            return response()->json([
                'success' => true,
                'data' => $result,
                'message' => 'Validasi data import berhasil',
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
                'message' => 'Gagal memvalidasi data import',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get import history.
     */
    public function getImportHistory(Request $request): JsonResponse
    {
        try {
            $filters = $request->only(['start_date', 'end_date', 'status']);
            $history = $this->sopirImportService->getImportHistory($filters);

            return response()->json([
                'success' => true,
                'data' => $history,
                'message' => 'Riwayat import berhasil diambil',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil riwayat import',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get import status.
     */
    public function getImportStatus(string $importId): JsonResponse
    {
        try {
            $status = $this->sopirImportService->getImportStatus($importId);

            return response()->json([
                'success' => true,
                'data' => $status,
                'message' => 'Status import berhasil diambil',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil status import',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Cancel import.
     */
    public function cancelImport(string $importId): JsonResponse
    {
        try {
            $result = $this->sopirImportService->cancelImport($importId);

            return response()->json([
                'success' => $result,
                'message' => $result ? 'Import berhasil dibatalkan' : 'Gagal membatalkan import',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal membatalkan import',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
