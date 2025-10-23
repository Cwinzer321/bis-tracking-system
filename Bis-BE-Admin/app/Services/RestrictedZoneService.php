<?php

namespace App\Services;

use App\Models\RestrictedZone;
use Illuminate\Support\Facades\DB;

class RestrictedZoneService
{
    /**
     * Get all restricted zones with optional filters.
     */
    public function getAllRestrictedZones(array $filters = [])
    {
        $query = RestrictedZone::query();

        // Apply filters
        if (isset($filters['is_active'])) {
            $query->where('is_active', $filters['is_active']);
        }

        if (isset($filters['zone_type'])) {
            $query->where('zone_type', $filters['zone_type']);
        }

        if (isset($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        return $query->orderBy('created_at', 'desc')->get();
    }

    /**
     * Get restricted zone by ID.
     */
    public function getRestrictedZoneById(string $id)
    {
        $restrictedZone = RestrictedZone::find($id);

        if (!$restrictedZone) {
            throw new \Exception("RestrictedZone dengan ID {$id} tidak ditemukan");
        }

        return $restrictedZone;
    }

    /**
     * Create new restricted zone.
     */
    public function createRestrictedZone(array $data)
    {
        $restrictedZone = RestrictedZone::create($data);

        // Update geometry using raw SQL for PostGIS
        if (isset($data['geometry'])) {
            $this->updateZoneGeometry($restrictedZone->id, $data['geometry']);
        }

        return $restrictedZone->fresh();
    }

    /**
     * Update restricted zone.
     */
    public function updateRestrictedZone(string $id, array $data)
    {
        $restrictedZone = $this->getRestrictedZoneById($id);
        $restrictedZone->update($data);

        // Update geometry if provided
        if (isset($data['geometry'])) {
            $this->updateZoneGeometry($restrictedZone->id, $data['geometry']);
        }

        return $restrictedZone->fresh();
    }

    /**
     * Delete restricted zone.
     */
    public function deleteRestrictedZone(string $id)
    {
        $restrictedZone = RestrictedZone::find($id);
        if (!$restrictedZone) {
            return false;
        }

        $restrictedZone->delete();
        return true;
    }

    /**
     * Get active restricted zones.
     */
    public function getActiveRestrictedZones()
    {
        return RestrictedZone::active()->get();
    }

    /**
     * Get restricted zones by type.
     */
    public function getRestrictedZonesByType(string $type)
    {
        return RestrictedZone::byType($type)->get();
    }

    /**
     * Check if point is in restricted zone.
     */
    public function checkPointInRestrictedZone(float $latitude, float $longitude)
    {
        $zones = DB::select(
            "SELECT id, name, zone_type, max_duration_minutes
             FROM restricted_zones 
             WHERE ST_Contains(geometry, ST_SetSRID(ST_MakePoint(?, ?), 4326)) 
             AND is_active = true",
            [$longitude, $latitude]
        );

        return [
            'in_restricted_zone' => !empty($zones),
            'zones' => $zones,
        ];
    }

    /**
     * Update zone geometry.
     */
    private function updateZoneGeometry(string $zoneId, array $geometry)
    {
        // Convert geometry array to PostGIS format
        $wkt = $this->arrayToWKT($geometry);

        DB::statement(
            "UPDATE restricted_zones SET geometry = ST_SetSRID(ST_GeomFromText(?), 4326) WHERE id = ?",
            [$wkt, $zoneId]
        );
    }

    /**
     * Convert geometry array to WKT format.
     */
    private function arrayToWKT(array $geometry)
    {
        if ($geometry['type'] === 'Polygon') {
            $coordinates = $geometry['coordinates'][0];
            $points = array_map(function ($coord) {
                return $coord[0] . ' ' . $coord[1];
            }, $coordinates);

            return 'POLYGON((' . implode(', ', $points) . '))';
        }

        throw new \Exception('Unsupported geometry type: ' . $geometry['type']);
    }
}
