<?php

namespace App\Services;

use App\Models\Location;
use Illuminate\Support\Facades\DB;

class LocationService
{
    /**
     * Get all locations with optional filters.
     */
    public function getAllLocations(array $filters = [])
    {
        $query = Location::query();

        // Apply filters
        if (isset($filters['is_active'])) {
            $query->where('is_active', $filters['is_active']);
        }

        if (isset($filters['city'])) {
            $query->where('city', $filters['city']);
        }

        if (isset($filters['province'])) {
            $query->where('province', $filters['province']);
        }

        if (isset($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('address', 'like', "%{$search}%")
                    ->orWhere('city', 'like', "%{$search}%");
            });
        }

        return $query->orderBy('created_at', 'desc')->get();
    }

    /**
     * Get location by ID.
     */
    public function getLocationById(string $id)
    {
        $location = Location::find($id);

        if (!$location) {
            throw new \Exception("Location dengan ID {$id} tidak ditemukan");
        }

        return $location;
    }

    /**
     * Create new location.
     */
    public function createLocation(array $data)
    {
        $location = Location::create($data);

        // Update coordinates using raw SQL for PostGIS
        if (isset($data['latitude']) && isset($data['longitude'])) {
            DB::statement(
                "UPDATE locations SET coordinates = ST_SetSRID(ST_MakePoint(?, ?), 4326) WHERE id = ?",
                [$data['longitude'], $data['latitude'], $location->id]
            );
        }

        return $location->fresh();
    }

    /**
     * Update location.
     */
    public function updateLocation(string $id, array $data)
    {
        $location = $this->getLocationById($id);
        $location->update($data);

        // Update coordinates if provided
        if (isset($data['latitude']) && isset($data['longitude'])) {
            DB::statement(
                "UPDATE locations SET coordinates = ST_SetSRID(ST_MakePoint(?, ?), 4326) WHERE id = ?",
                [$data['longitude'], $data['latitude'], $location->id]
            );
        }

        return $location->fresh();
    }

    /**
     * Delete location.
     */
    public function deleteLocation(string $id)
    {
        $location = Location::find($id);
        if (!$location) {
            return false;
        }

        $location->delete();
        return true;
    }

    /**
     * Get active locations.
     */
    public function getActiveLocations()
    {
        return Location::active()->get();
    }

    /**
     * Get locations by city.
     */
    public function getLocationsByCity(string $city)
    {
        return Location::byCity($city)->get();
    }

    /**
     * Get locations by province.
     */
    public function getLocationsByProvince(string $province)
    {
        return Location::byProvince($province)->get();
    }

    /**
     * Search locations.
     */
    public function searchLocations(string $query)
    {
        return Location::where(function ($q) use ($query) {
            $q->where('name', 'like', "%{$query}%")
                ->orWhere('address', 'like', "%{$query}%")
                ->orWhere('city', 'like', "%{$query}%")
                ->orWhere('province', 'like', "%{$query}%");
        })->get();
    }

    /**
     * Get nearby locations.
     */
    public function getNearbyLocations(float $latitude, float $longitude, float $radiusKm = 10)
    {
        return DB::select(
            "SELECT *, ST_Distance(coordinates, ST_SetSRID(ST_MakePoint(?, ?), 4326)) as distance
             FROM locations 
             WHERE ST_DWithin(coordinates, ST_SetSRID(ST_MakePoint(?, ?), 4326), ?)
             AND is_active = true
             ORDER BY distance",
            [$longitude, $latitude, $longitude, $latitude, $radiusKm * 1000]
        );
    }
}
