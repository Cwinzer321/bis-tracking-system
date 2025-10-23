<?php

namespace App\Http\Controllers;

use App\Services\StatisticsService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class StatisticsController extends Controller
{
    protected $statisticsService;

    public function __construct(StatisticsService $statisticsService)
    {
        $this->statisticsService = $statisticsService;
    }

    /**
     * Get dashboard statistics.
     */
    public function dashboard(Request $request): JsonResponse
    {
        try {
            $filters = $request->only(['start_date', 'end_date']);
            $statistics = $this->statisticsService->getDashboardStatistics($filters);

            return response()->json([
                'success' => true,
                'data' => $statistics,
                'message' => 'Statistik dashboard berhasil diambil',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil statistik dashboard',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get driver statistics.
     */
    public function drivers(Request $request): JsonResponse
    {
        try {
            $filters = $request->only(['start_date', 'end_date', 'driver_id']);
            $statistics = $this->statisticsService->getDriverStatistics($filters);

            return response()->json([
                'success' => true,
                'data' => $statistics,
                'message' => 'Statistik driver berhasil diambil',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil statistik driver',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get bus statistics.
     */
    public function buses(Request $request): JsonResponse
    {
        try {
            $filters = $request->only(['start_date', 'end_date', 'bus_id']);
            $statistics = $this->statisticsService->getBusStatistics($filters);

            return response()->json([
                'success' => true,
                'data' => $statistics,
                'message' => 'Statistik bus berhasil diambil',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil statistik bus',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get violation statistics.
     */
    public function violations(Request $request): JsonResponse
    {
        try {
            $filters = $request->only(['start_date', 'end_date', 'driver_id', 'violation_type', 'severity']);
            $statistics = $this->statisticsService->getViolationStatistics($filters);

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
     * Get tracking statistics.
     */
    public function tracking(Request $request): JsonResponse
    {
        try {
            $filters = $request->only(['start_date', 'end_date', 'driver_id', 'bus_id']);
            $statistics = $this->statisticsService->getTrackingStatistics($filters);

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

    /**
     * Get performance statistics.
     */
    public function performance(Request $request): JsonResponse
    {
        try {
            $filters = $request->only(['start_date', 'end_date', 'driver_id']);
            $statistics = $this->statisticsService->getPerformanceStatistics($filters);

            return response()->json([
                'success' => true,
                'data' => $statistics,
                'message' => 'Statistik performa berhasil diambil',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil statistik performa',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get real-time statistics.
     */
    public function realtime(): JsonResponse
    {
        try {
            $statistics = $this->statisticsService->getRealtimeStatistics();

            return response()->json([
                'success' => true,
                'data' => $statistics,
                'message' => 'Statistik real-time berhasil diambil',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil statistik real-time',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get monthly report.
     */
    public function monthlyReport(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'year' => 'required|integer|min:2020|max:' . date('Y'),
                'month' => 'required|integer|min:1|max:12',
            ]);

            $report = $this->statisticsService->getMonthlyReport($validated['year'], $validated['month']);

            return response()->json([
                'success' => true,
                'data' => $report,
                'message' => 'Laporan bulanan berhasil diambil',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil laporan bulanan',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get weekly report.
     */
    public function weeklyReport(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'start_date' => 'required|date',
                'end_date' => 'required|date|after:start_date',
            ]);

            $report = $this->statisticsService->getWeeklyReport($validated['start_date'], $validated['end_date']);

            return response()->json([
                'success' => true,
                'data' => $report,
                'message' => 'Laporan mingguan berhasil diambil',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil laporan mingguan',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
