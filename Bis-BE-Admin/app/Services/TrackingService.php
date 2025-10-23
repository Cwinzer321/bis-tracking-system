<?php

namespace App\Services;

use App\Models\Tracking;
use App\Models\Sopir;
use App\Models\Bus;
use Illuminate\Support\Facades\DB;

class TrackingService
{
    /**
     * Get all trackings with optional filters.
     */
    public function getAllTrackings(array $filters = [])
    {
        $query = Tracking::with(['sopir', 'bus', 'driverLocations']);

        // Apply filters
        if (isset($filters['id_sopir'])) {
            $query->where('id_sopir', $filters['id_sopir']);
        }

        if (isset($filters['id_bus'])) {
            $query->where('id_bus', $filters['id_bus']);
        }

        if (isset($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (isset($filters['start_date'])) {
            $query->where('waktu_mulai', '>=', $filters['start_date']);
        }

        if (isset($filters['end_date'])) {
            $query->where('waktu_mulai', '<=', $filters['end_date']);
        }

        return $query->orderBy('waktu_mulai', 'desc')->get();
    }

    /**
     * Get tracking by ID.
     */
    public function getTrackingById(string $id)
    {
        $tracking = Tracking::with(['sopir', 'bus', 'driverLocations'])->find($id);

        if (!$tracking) {
            throw new \Exception("Tracking dengan ID {$id} tidak ditemukan");
        }

        return $tracking;
    }

    /**
     * Create new tracking.
     */
    public function createTracking(array $data)
    {
        // Validate sopir and bus exist
        $sopir = Sopir::find($data['id_sopir']);
        if (!$sopir) {
            throw new \Exception("Sopir dengan ID {$data['id_sopir']} tidak ditemukan");
        }

        $bus = Bus::find($data['id_bus']);
        if (!$bus) {
            throw new \Exception("Bus dengan ID {$data['id_bus']} tidak ditemukan");
        }

        // Set no_polisi from bus
        $data['no_polisi'] = $bus->no_polisi;

        return Tracking::create($data);
    }

    /**
     * Update tracking.
     */
    public function updateTracking(string $id, array $data)
    {
        $tracking = $this->getTrackingById($id);
        $tracking->update($data);
        return $tracking->fresh();
    }

    /**
     * Delete tracking.
     */
    public function deleteTracking(string $id)
    {
        $tracking = Tracking::find($id);
        if (!$tracking) {
            return false;
        }

        $tracking->delete();
        return true;
    }

    /**
     * Get active trackings.
     */
    public function getActiveTrackings()
    {
        return Tracking::active()
            ->with(['sopir', 'bus', 'driverLocations'])
            ->get();
    }

    /**
     * Complete tracking.
     */
    public function completeTracking(string $id, array $data = [])
    {
        $tracking = $this->getTrackingById($id);

        $updateData = array_merge($data, [
            'status' => 'completed',
            'waktu_selesai' => $data['waktu_selesai'] ?? now(),
        ]);

        $tracking->update($updateData);
        return $tracking->fresh();
    }

    /**
     * Cancel tracking.
     */
    public function cancelTracking(string $id, array $data = [])
    {
        $tracking = $this->getTrackingById($id);

        $updateData = [
            'status' => 'cancelled',
            'waktu_selesai' => now(),
        ];

        if (isset($data['reason'])) {
            $updateData['notes'] = $data['reason'];
        }

        $tracking->update($updateData);
        return $tracking->fresh();
    }

    /**
     * Get trackings by driver.
     */
    public function getTrackingsByDriver(string $driverId)
    {
        return Tracking::where('id_sopir', $driverId)
            ->with(['sopir', 'bus', 'driverLocations'])
            ->orderBy('waktu_mulai', 'desc')
            ->get();
    }

    /**
     * Get trackings by bus.
     */
    public function getTrackingsByBus(string $busId)
    {
        return Tracking::where('id_bus', $busId)
            ->with(['sopir', 'bus', 'driverLocations'])
            ->orderBy('waktu_mulai', 'desc')
            ->get();
    }

    /**
     * Get tracking statistics.
     */
    public function getTrackingStatistics(array $filters = [])
    {
        $query = Tracking::query();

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

        return [
            'total_trackings' => $query->count(),
            'active_trackings' => $query->where('status', 'active')->count(),
            'completed_trackings' => $query->where('status', 'completed')->count(),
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
}
