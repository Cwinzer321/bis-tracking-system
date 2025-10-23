<?php

namespace App\Services;

use App\Models\Bus;
use Illuminate\Support\Facades\DB;

class BusService
{
    /**
     * Get all buses with optional filters.
     */
    public function getAllBuses(array $filters = [])
    {
        $query = Bus::query();

        // Apply filters
        if (isset($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (isset($filters['merk'])) {
            $query->where('merk', 'like', "%{$filters['merk']}%");
        }

        if (isset($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('no_polisi', 'like', "%{$search}%")
                    ->orWhere('merk', 'like', "%{$search}%")
                    ->orWhere('model', 'like', "%{$search}%");
            });
        }

        return $query->with(['trackings'])->orderBy('created_at', 'desc')->get();
    }

    /**
     * Get bus by ID.
     */
    public function getBusById(string $id)
    {
        $bus = Bus::with(['trackings'])->find($id);

        if (!$bus) {
            throw new \Exception("Bus dengan ID {$id} tidak ditemukan");
        }

        return $bus;
    }

    /**
     * Create new bus.
     */
    public function createBus(array $data)
    {
        return Bus::create($data);
    }

    /**
     * Update bus.
     */
    public function updateBus(string $id, array $data)
    {
        $bus = $this->getBusById($id);
        $bus->update($data);
        return $bus->fresh();
    }

    /**
     * Delete bus.
     */
    public function deleteBus(string $id)
    {
        $bus = Bus::find($id);
        if (!$bus) {
            return false;
        }

        $bus->delete();
        return true;
    }

    /**
     * Get active buses.
     */
    public function getActiveBuses()
    {
        return Bus::active()->with(['trackings'])->get();
    }

    /**
     * Get maintenance buses.
     */
    public function getMaintenanceBuses()
    {
        return Bus::maintenance()->with(['trackings'])->get();
    }

    /**
     * Get buses that need service.
     */
    public function getBusesNeedService()
    {
        return Bus::where('tanggal_service_berikutnya', '<=', now())
            ->where('status', 'aktif')
            ->with(['trackings'])
            ->get();
    }

    /**
     * Update bus status.
     */
    public function updateBusStatus(string $id, string $status)
    {
        $bus = $this->getBusById($id);
        $bus->update(['status' => $status]);
        return $bus->fresh();
    }

    /**
     * Update bus service information.
     */
    public function updateBusService(string $id, array $data)
    {
        $bus = $this->getBusById($id);
        $bus->update($data);
        return $bus->fresh();
    }

    /**
     * Get bus statistics.
     */
    public function getBusStatistics()
    {
        return [
            'total' => Bus::count(),
            'active' => Bus::active()->count(),
            'maintenance' => Bus::maintenance()->count(),
            'need_service' => $this->getBusesNeedService()->count(),
            'by_merk' => Bus::selectRaw('merk, COUNT(*) as count')
                ->groupBy('merk')
                ->get(),
            'by_status' => Bus::selectRaw('status, COUNT(*) as count')
                ->groupBy('status')
                ->get(),
        ];
    }
}
