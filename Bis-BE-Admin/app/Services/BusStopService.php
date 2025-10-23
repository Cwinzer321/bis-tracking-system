<?php

namespace App\Services;

use App\Models\BusStop;
use Illuminate\Support\Facades\DB;

class BusStopService
{
    /**
     * Get all bus stops with optional filters.
     */
    public function getAllBusStops(array $filters = [])
    {
        $query = BusStop::query();

        // Apply filters
        if (isset($filters['is_active'])) {
            $query->where('is_active', $filters['is_active']);
        }

        if (isset($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('stop_code', 'like', "%{$search}%");
            });
        }

        return $query->orderBy('created_at', 'desc')->get();
    }

    /**
     * Get bus stop by ID.
     */
    public function getBusStopById(string $id)
    {
        $busStop = BusStop::find($id);

        if (!$busStop) {
            throw new \Exception("BusStop dengan ID {$id} tidak ditemukan");
        }

        return $busStop;
    }

    /**
     * Create new bus stop.
     */
    public function createBusStop(array $data)
    {
        $busStop = BusStop::create($data);

        // Update coordinates using raw SQL for PostGIS
        if (isset($data['latitude']) && isset($data['longitude'])) {
            DB::statement(
                "UPDATE bus_stops SET coordinates = ST_SetSRID(ST_MakePoint(?, ?), 4326) WHERE id = ?",
                [$data['longitude'], $data['latitude'], $busStop->id]
            );
        }

        return $busStop->fresh();
    }

    /**
     * Update bus stop.
     */
    public function updateBusStop(string $id, array $data)
    {
        $busStop = $this->getBusStopById($id);
        $busStop->update($data);

        // Update coordinates if provided
        if (isset($data['latitude']) && isset($data['longitude'])) {
            DB::statement(
                "UPDATE bus_stops SET coordinates = ST_SetSRID(ST_MakePoint(?, ?), 4326) WHERE id = ?",
                [$data['longitude'], $data['latitude'], $busStop->id]
            );
        }

        return $busStop->fresh();
    }

    /**
     * Delete bus stop.
     */
    public function deleteBusStop(string $id)
    {
        $busStop = BusStop::find($id);
        if (!$busStop) {
            return false;
        }

        $busStop->delete();
        return true;
    }

    /**
     * Get active bus stops.
     */
    public function getActiveBusStops()
    {
        return BusStop::active()->get();
    }

    /**
     * Search bus stops.
     */
    public function searchBusStops(string $query)
    {
        return BusStop::where(function ($q) use ($query) {
            $q->where('name', 'like', "%{$query}%")
                ->orWhere('stop_code', 'like', "%{$query}%");
        })->get();
    }

    /**
     * Get nearby bus stops.
     */
    public function getNearbyBusStops(float $latitude, float $longitude, float $radiusKm = 1)
    {
        return DB::select(
            "SELECT *, ST_Distance(coordinates, ST_SetSRID(ST_MakePoint(?, ?), 4326)) as distance
             FROM bus_stops 
             WHERE ST_DWithin(coordinates, ST_SetSRID(ST_MakePoint(?, ?), 4326), ?)
             AND is_active = true
             ORDER BY distance",
            [$longitude, $latitude, $longitude, $latitude, $radiusKm * 1000]
        );
    }
}
