<?php

namespace App\Services;

use App\Models\Tracking;
use App\Models\Bus;
use App\Models\Sopir;
use App\Models\Violation;
use App\Models\RestrictedZone;
use Illuminate\Support\Facades\Log;

class GpsTrackingService
{
    /**
     * Update GPS location for bus and driver
     */
    public function updateLocation($busId, $sopirId, $latitude, $longitude, $speed = null, $heading = null)
    {
        try {
            // Create tracking record
            $tracking = Tracking::create([
                'bus_id' => $busId,
                'sopir_id' => $sopirId,
                'latitude' => $latitude,
                'longitude' => $longitude,
                'speed' => $speed,
                'heading' => $heading,
                'status' => 'beroperasi',
                'timestamp' => now(),
                'keterangan' => 'GPS update'
            ]);

            // Check for violations
            $this->checkViolations($tracking);

            // Check for restricted zones
            $this->checkRestrictedZones($tracking);

            return $tracking;
        } catch (\Exception $e) {
            Log::error('GPS Tracking Error: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Check for speed violations
     */
    private function checkViolations($tracking)
    {
        $speedLimit = 60; // km/h
        $speed = $tracking->speed;

        if ($speed && $speed > $speedLimit) {
            Violation::create([
                'bus_id' => $tracking->bus_id,
                'sopir_id' => $tracking->sopir_id,
                'jenis_pelanggaran' => 'Kecepatan Berlebihan',
                'deskripsi' => "Kecepatan {$speed} km/h melebihi batas {$speedLimit} km/h",
                'latitude' => $tracking->latitude,
                'longitude' => $tracking->longitude,
                'status' => 'terdeteksi',
                'tingkat_keparahan' => $speed > 80 ? 'berat' : ($speed > 70 ? 'sedang' : 'ringan'),
                'waktu_kejadian' => $tracking->waktu_mulai
            ]);
        }
    }

    /**
     * Check if bus is in restricted zone
     */
    private function checkRestrictedZones($tracking)
    {
        $restrictedZones = RestrictedZone::aktif()->get();

        foreach ($restrictedZones as $zone) {
            if ($zone->isPointInZone($tracking->latitude, $tracking->longitude)) {
                Violation::create([
                    'bus_id' => $tracking->bus_id,
                    'sopir_id' => $tracking->sopir_id,
                    'jenis_pelanggaran' => 'Masuk Zona Terlarang',
                    'deskripsi' => "Bus masuk zona terlarang: {$zone->nama_zona}",
                    'latitude' => $tracking->latitude,
                    'longitude' => $tracking->longitude,
                    'status' => 'terdeteksi',
                    'tingkat_keparahan' => 'berat',
                    'waktu_kejadian' => $tracking->waktu_mulai
                ]);
            }
        }
    }

    /**
     * Get current location of all active buses
     */
    public function getActiveBuses()
    {
        return Tracking::with(['bus', 'sopir'])
            ->where('timestamp', '>=', now()->subMinutes(5))
            ->orderBy('timestamp', 'desc')
            ->get()
            ->groupBy('bus_id')
            ->map(function ($trackings) {
                return $trackings->first();
            });
    }

    /**
     * Get tracking history for a bus
     */
    public function getTrackingHistory($busId, $startDate = null, $endDate = null)
    {
        $query = Tracking::where('bus_id', $busId)
            ->with(['bus', 'sopir']);

        if ($startDate) {
            $query->where('timestamp', '>=', $startDate);
        }

        if ($endDate) {
            $query->where('timestamp', '<=', $endDate);
        }

        return $query->orderBy('timestamp', 'desc')->get();
    }

    /**
     * Get real-time statistics
     */
    public function getStatistics()
    {
        $totalBuses = Bus::count();
        $activeBuses = Tracking::where('timestamp', '>=', now()->subMinutes(5))->distinct('bus_id')->count();
        $totalViolations = Violation::where('waktu_kejadian', '>=', now()->subDays(7))->count();
        $pendingViolations = Violation::terdeteksi()->count();

        return [
            'total_buses' => $totalBuses,
            'active_buses' => $activeBuses,
            'inactive_buses' => $totalBuses - $activeBuses,
            'total_violations_week' => $totalViolations,
            'pending_violations' => $pendingViolations,
            'active_percentage' => $totalBuses > 0 ? round(($activeBuses / $totalBuses) * 100, 2) : 0
        ];
    }

    /**
     * Get bus location by ID
     */
    public function getBusLocation($busId)
    {
        return Tracking::where('bus_id', $busId)
            ->where('timestamp', '>=', now()->subMinutes(5))
            ->with(['bus', 'sopir'])
            ->orderBy('timestamp', 'desc')
            ->first();
    }

    /**
     * Get nearby buses
     */
    public function getNearbyBuses($latitude, $longitude, $radius = 5)
    {
        $trackings = Tracking::where('timestamp', '>=', now()->subMinutes(5))
            ->with(['bus', 'sopir'])
            ->get();

        return $trackings->filter(function ($tracking) use ($latitude, $longitude, $radius) {
            $distance = $tracking->getDistanceFrom($latitude, $longitude);
            return $distance <= $radius;
        });
    }
}