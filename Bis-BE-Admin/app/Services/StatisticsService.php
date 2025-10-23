<?php

namespace App\Services;

use App\Models\Sopir;
use App\Models\Bus;
use App\Models\Tracking;
use App\Models\Violation;
use App\Models\DriverLocation;
use Illuminate\Support\Facades\DB;

class StatisticsService
{
    /**
     * Get dashboard statistics.
     */
    public function getDashboardStatistics(array $filters = [])
    {
        $query = $this->applyDateFilters($filters);

        return [
            'total_drivers' => Sopir::count(),
            'active_drivers' => Sopir::active()->count(),
            'online_drivers' => Sopir::online()->count(),
            'total_buses' => Bus::count(),
            'active_buses' => Bus::active()->count(),
            'maintenance_buses' => Bus::maintenance()->count(),
            'total_trackings' => Tracking::count(),
            'active_trackings' => Tracking::active()->count(),
            'total_violations' => Violation::count(),
            'pending_violations' => Violation::pending()->count(),
            'recent_violations' => Violation::recent(7)->count(),
            'total_locations' => DriverLocation::count(),
            'recent_locations' => DriverLocation::recent(24)->count(),
        ];
    }

    /**
     * Get driver statistics.
     */
    public function getDriverStatistics(array $filters = [])
    {
        $query = Sopir::query();

        if (isset($filters['driver_id'])) {
            $query->where('id_sopir', $filters['driver_id']);
        }

        return [
            'total_drivers' => $query->count(),
            'active_drivers' => $query->active()->count(),
            'online_drivers' => $query->online()->count(),
            'by_shift' => $query->selectRaw('shift_kerja, COUNT(*) as count')
                ->groupBy('shift_kerja')
                ->get(),
            'by_status' => $query->selectRaw('status_pegawai, COUNT(*) as count')
                ->groupBy('status_pegawai')
                ->get(),
            'average_performance' => [
                'safety_score' => $query->avg('safety_score'),
                'customer_rating' => $query->avg('customer_rating'),
                'on_time_percentage' => $query->avg('on_time_percentage'),
            ],
            'top_performers' => $query->active()
                ->orderBy('safety_score', 'desc')
                ->limit(5)
                ->get(['id_sopir', 'nama', 'safety_score', 'customer_rating']),
        ];
    }

    /**
     * Get bus statistics.
     */
    public function getBusStatistics(array $filters = [])
    {
        $query = Bus::query();

        if (isset($filters['bus_id'])) {
            $query->where('id_bus', $filters['bus_id']);
        }

        return [
            'total_buses' => $query->count(),
            'active_buses' => $query->active()->count(),
            'maintenance_buses' => $query->maintenance()->count(),
            'need_service' => $query->where('tanggal_service_berikutnya', '<=', now())->count(),
            'by_merk' => $query->selectRaw('merk, COUNT(*) as count')
                ->whereNotNull('merk')
                ->groupBy('merk')
                ->get(),
            'by_status' => $query->selectRaw('status, COUNT(*) as count')
                ->groupBy('status')
                ->get(),
            'average_mileage' => $query->avg('total_km'),
        ];
    }

    /**
     * Get violation statistics.
     */
    public function getViolationStatistics(array $filters = [])
    {
        $query = Violation::query();

        $this->applyViolationFilters($query, $filters);

        return [
            'total_violations' => $query->count(),
            'pending_violations' => $query->pending()->count(),
            'acknowledged_violations' => $query->acknowledged()->count(),
            'resolved_violations' => $query->resolved()->count(),
            'by_type' => $query->selectRaw('violation_type, COUNT(*) as count')
                ->groupBy('violation_type')
                ->get(),
            'by_severity' => $query->selectRaw('severity, COUNT(*) as count')
                ->groupBy('severity')
                ->get(),
            'by_zone' => $query->selectRaw('zone_name, COUNT(*) as count')
                ->whereNotNull('zone_name')
                ->groupBy('zone_name')
                ->orderBy('count', 'desc')
                ->limit(10)
                ->get(),
            'recent_violations' => $query->recent(7)->count(),
        ];
    }

    /**
     * Get tracking statistics.
     */
    public function getTrackingStatistics(array $filters = [])
    {
        $query = Tracking::query();

        $this->applyTrackingFilters($query, $filters);

        return [
            'total_trackings' => $query->count(),
            'active_trackings' => $query->active()->count(),
            'completed_trackings' => $query->completed()->count(),
            'cancelled_trackings' => $query->where('status', 'cancelled')->count(),
            'average_duration' => $query->where('status', 'completed')
                ->whereNotNull('waktu_selesai')
                ->selectRaw('AVG(EXTRACT(EPOCH FROM (waktu_selesai - waktu_mulai))/60) as avg_duration')
                ->value('avg_duration'),
            'total_distance' => $query->sum('total_distance'),
            'total_violations' => $query->sum('total_violations'),
            'by_status' => $query->selectRaw('status, COUNT(*) as count')
                ->groupBy('status')
                ->get(),
        ];
    }

    /**
     * Get performance statistics.
     */
    public function getPerformanceStatistics(array $filters = [])
    {
        $query = Sopir::query();

        if (isset($filters['driver_id'])) {
            $query->where('id_sopir', $filters['driver_id']);
        }

        return [
            'average_safety_score' => $query->avg('safety_score'),
            'average_customer_rating' => $query->avg('customer_rating'),
            'average_on_time_percentage' => $query->avg('on_time_percentage'),
            'total_trips' => $query->sum('total_trips'),
            'total_distance' => $query->sum('total_distance'),
            'total_violations' => $query->sum('total_violations'),
            'performance_distribution' => [
                'excellent' => $query->where('safety_score', '>=', 4.5)->count(),
                'good' => $query->whereBetween('safety_score', [3.5, 4.4])->count(),
                'average' => $query->whereBetween('safety_score', [2.5, 3.4])->count(),
                'poor' => $query->where('safety_score', '<', 2.5)->count(),
            ],
        ];
    }

    /**
     * Get real-time statistics.
     */
    public function getRealtimeStatistics()
    {
        return [
            'online_drivers' => Sopir::online()->count(),
            'active_trackings' => Tracking::active()->count(),
            'recent_violations' => Violation::recent(1)->count(),
            'recent_locations' => DriverLocation::recent(1)->count(),
            'last_updated' => now(),
        ];
    }

    /**
     * Get monthly report.
     */
    public function getMonthlyReport(int $year, int $month)
    {
        $startDate = "{$year}-{$month}-01";
        $endDate = date('Y-m-t', strtotime($startDate));

        return [
            'month' => $month,
            'year' => $year,
            'drivers' => $this->getDriverStatistics(['start_date' => $startDate, 'end_date' => $endDate]),
            'buses' => $this->getBusStatistics(['start_date' => $startDate, 'end_date' => $endDate]),
            'violations' => $this->getViolationStatistics(['start_date' => $startDate, 'end_date' => $endDate]),
            'tracking' => $this->getTrackingStatistics(['start_date' => $startDate, 'end_date' => $endDate]),
        ];
    }

    /**
     * Get weekly report.
     */
    public function getWeeklyReport(string $startDate, string $endDate)
    {
        return [
            'start_date' => $startDate,
            'end_date' => $endDate,
            'drivers' => $this->getDriverStatistics(['start_date' => $startDate, 'end_date' => $endDate]),
            'buses' => $this->getBusStatistics(['start_date' => $startDate, 'end_date' => $endDate]),
            'violations' => $this->getViolationStatistics(['start_date' => $startDate, 'end_date' => $endDate]),
            'tracking' => $this->getTrackingStatistics(['start_date' => $startDate, 'end_date' => $endDate]),
        ];
    }

    /**
     * Apply date filters to query.
     */
    private function applyDateFilters(array $filters)
    {
        // This would apply date filters to various queries
        // Implementation depends on specific requirements
    }

    /**
     * Apply violation filters to query.
     */
    private function applyViolationFilters($query, array $filters)
    {
        if (isset($filters['start_date'])) {
            $query->where('created_at', '>=', $filters['start_date']);
        }

        if (isset($filters['end_date'])) {
            $query->where('created_at', '<=', $filters['end_date']);
        }

        if (isset($filters['driver_id'])) {
            $query->where('driver_id', $filters['driver_id']);
        }

        if (isset($filters['violation_type'])) {
            $query->where('violation_type', $filters['violation_type']);
        }

        if (isset($filters['severity'])) {
            $query->where('severity', $filters['severity']);
        }
    }

    /**
     * Apply tracking filters to query.
     */
    private function applyTrackingFilters($query, array $filters)
    {
        if (isset($filters['start_date'])) {
            $query->where('waktu_mulai', '>=', $filters['start_date']);
        }

        if (isset($filters['end_date'])) {
            $query->where('waktu_mulai', '<=', $filters['end_date']);
        }

        if (isset($filters['driver_id'])) {
            $query->where('id_sopir', $filters['driver_id']);
        }

        if (isset($filters['bus_id'])) {
            $query->where('id_bus', $filters['bus_id']);
        }
    }
}
