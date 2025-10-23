<?php

namespace App\Services;

use App\Models\Violation;
use App\Models\DriverLocation;
use Illuminate\Support\Facades\DB;

class ViolationService
{
    /**
     * Get all violations with optional filters.
     */
    public function getAllViolations(array $filters = [])
    {
        $query = Violation::with(['driverLocation', 'sopir']);

        // Apply filters
        if (isset($filters['driver_id'])) {
            $query->where('driver_id', $filters['driver_id']);
        }

        if (isset($filters['violation_type'])) {
            $query->where('violation_type', $filters['violation_type']);
        }

        if (isset($filters['severity'])) {
            $query->where('severity', $filters['severity']);
        }

        if (isset($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (isset($filters['zone_id'])) {
            $query->where('zone_id', $filters['zone_id']);
        }

        if (isset($filters['start_date'])) {
            $query->where('created_at', '>=', $filters['start_date']);
        }

        if (isset($filters['end_date'])) {
            $query->where('created_at', '<=', $filters['end_date']);
        }

        return $query->orderBy('created_at', 'desc')->get();
    }

    /**
     * Get violation by ID.
     */
    public function getViolationById(string $id)
    {
        $violation = Violation::with(['driverLocation', 'sopir'])->find($id);

        if (!$violation) {
            throw new \Exception("Violation dengan ID {$id} tidak ditemukan");
        }

        return $violation;
    }

    /**
     * Create new violation.
     */
    public function createViolation(array $data)
    {
        // Validate location exists
        $location = DriverLocation::find($data['location_id']);
        if (!$location) {
            throw new \Exception("Location dengan ID {$data['location_id']} tidak ditemukan");
        }

        return Violation::create($data);
    }

    /**
     * Update violation.
     */
    public function updateViolation(string $id, array $data)
    {
        $violation = $this->getViolationById($id);
        $violation->update($data);
        return $violation->fresh();
    }

    /**
     * Delete violation.
     */
    public function deleteViolation(string $id)
    {
        $violation = Violation::find($id);
        if (!$violation) {
            return false;
        }

        $violation->delete();
        return true;
    }

    /**
     * Acknowledge violation.
     */
    public function acknowledgeViolation(string $id, array $data = [])
    {
        $violation = $this->getViolationById($id);
        $violation->acknowledge();

        if (isset($data['reason'])) {
            $violation->update(['reason' => $data['reason']]);
        }

        return $violation->fresh();
    }

    /**
     * Resolve violation.
     */
    public function resolveViolation(string $id, array $data = [])
    {
        $violation = $this->getViolationById($id);
        $violation->resolve();

        if (isset($data['admin_notes'])) {
            $violation->update(['admin_notes' => $data['admin_notes']]);
        }

        return $violation->fresh();
    }

    /**
     * Get violations by driver.
     */
    public function getViolationsByDriver(string $driverId)
    {
        return Violation::where('driver_id', $driverId)
            ->with(['driverLocation', 'sopir'])
            ->orderBy('created_at', 'desc')
            ->get();
    }

    /**
     * Get pending violations.
     */
    public function getPendingViolations()
    {
        return Violation::pending()
            ->with(['driverLocation', 'sopir'])
            ->orderBy('created_at', 'desc')
            ->get();
    }

    /**
     * Get high severity violations.
     */
    public function getHighSeverityViolations()
    {
        return Violation::highSeverity()
            ->with(['driverLocation', 'sopir'])
            ->orderBy('created_at', 'desc')
            ->get();
    }

    /**
     * Get recent violations.
     */
    public function getRecentViolations(int $days = 7)
    {
        return Violation::recent($days)
            ->with(['driverLocation', 'sopir'])
            ->orderBy('created_at', 'desc')
            ->get();
    }

    /**
     * Get violation statistics.
     */
    public function getViolationStatistics(array $filters = [])
    {
        $query = Violation::query();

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

        return [
            'total_violations' => $query->count(),
            'pending_violations' => $query->where('status', 'pending')->count(),
            'acknowledged_violations' => $query->where('status', 'acknowledged')->count(),
            'resolved_violations' => $query->where('status', 'resolved')->count(),
            'by_type' => $query->selectRaw('violation_type, COUNT(*) as count')
                ->groupBy('violation_type')
                ->get(),
            'by_severity' => $query->selectRaw('severity, COUNT(*) as count')
                ->groupBy('severity')
                ->get(),
            'by_status' => $query->selectRaw('status, COUNT(*) as count')
                ->groupBy('status')
                ->get(),
            'by_zone' => $query->selectRaw('zone_name, COUNT(*) as count')
                ->whereNotNull('zone_name')
                ->groupBy('zone_name')
                ->orderBy('count', 'desc')
                ->limit(10)
                ->get(),
        ];
    }
}
