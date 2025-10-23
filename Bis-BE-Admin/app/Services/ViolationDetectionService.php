<?php

namespace App\Services;

use App\Models\Sopir;
use App\Models\DriverLocation;
use App\Models\Violation;
use App\Models\Tracking;
use Carbon\Carbon;

class ViolationDetectionService
{
    const STOPPING_THRESHOLD_MINUTES = 5; // 5 menit threshold
    const STATIONARY_DISTANCE_METERS = 50; // 50 meter threshold

    public function checkViolations()
    {
        $activeSopir = Sopir::where('gps_active', true)
            ->where('status_kerja', '!=', 'offline')
            ->get();

        foreach ($activeSopir as $sopir) {
            $this->checkStoppingTooLong($sopir);
        }
    }

    private function checkStoppingTooLong(Sopir $sopir)
    {
        $tracking = $sopir->activeTracking();
        if (!$tracking) {
            return;
        }

        // Get locations from the last 10 minutes
        $tenMinutesAgo = Carbon::now()->subMinutes(10);
        $recentLocations = DriverLocation::where('id_sopir', $sopir->id_sopir)
            ->where('id_tracking', $tracking->id_tracking)
            ->where('timestamp', '>=', $tenMinutesAgo)
            ->orderBy('timestamp', 'asc')
            ->get();

        if ($recentLocations->count() < 2) {
            return;
        }

        // Check if sopir has been stationary for too long
        $stationaryStart = null;
        $currentStationaryDuration = 0;

        for ($i = 1; $i < $recentLocations->count(); $i++) {
            $current = $recentLocations[$i];
            $previous = $recentLocations[$i - 1];

            $distance = $this->calculateDistance(
                $previous->latitude,
                $previous->longitude,
                $current->latitude,
                $current->longitude
            );

            if ($distance < self::STATIONARY_DISTANCE_METERS / 1000) { // Convert to kilometers
                if ($stationaryStart === null) {
                    $stationaryStart = $previous->timestamp;
                }
                $currentStationaryDuration = $stationaryStart->diffInMinutes($current->timestamp);
            } else {
                $stationaryStart = null;
                $currentStationaryDuration = 0;
            }
        }

        // Check if violation threshold is exceeded
        if ($currentStationaryDuration >= self::STOPPING_THRESHOLD_MINUTES) {
            $this->createViolation($sopir, $tracking, $currentStationaryDuration);
        }
    }

    private function createViolation(Sopir $sopir, Tracking $tracking, $durationMinutes)
    {
        // Check if there's already a pending violation for this tracking
        $existingViolation = Violation::where('id_sopir', $sopir->id_sopir)
            ->where('id_tracking', $tracking->id_tracking)
            ->where('violation_type', 'berhenti_terlalu_lama')
            ->where('status', 'pending')
            ->first();

        if ($existingViolation) {
            // Update existing violation duration
            $existingViolation->update([
                'duration_minutes' => $durationMinutes,
            ]);
        } else {
            // Create new violation
            Violation::create([
                'id_sopir' => $sopir->id_sopir,
                'id_tracking' => $tracking->id_tracking,
                'violation_type' => 'berhenti_terlalu_lama',
                'duration_minutes' => $durationMinutes,
                'status' => 'pending',
            ]);

            // Update sopir violation count
            $sopir->increment('total_violations');
        }
    }

    private function calculateDistance($lat1, $lon1, $lat2, $lon2)
    {
        $earthRadius = 6371; // Earth's radius in kilometers

        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);

        $a = sin($dLat/2) * sin($dLat/2) + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLon/2) * sin($dLon/2);
        $c = 2 * atan2(sqrt($a), sqrt(1-$a));

        return $earthRadius * $c;
    }

    public function getViolationStats()
    {
        $today = Carbon::today();
        $thisWeek = Carbon::now()->startOfWeek();
        $thisMonth = Carbon::now()->startOfMonth();

        return [
            'today' => Violation::whereDate('created_at', $today)->count(),
            'this_week' => Violation::where('created_at', '>=', $thisWeek)->count(),
            'this_month' => Violation::where('created_at', '>=', $thisMonth)->count(),
            'pending' => Violation::where('status', 'pending')->count(),
            'sent' => Violation::where('status', 'dikirim')->count(),
            'resolved' => Violation::where('status', 'diperbaiki')->count(),
        ];
    }
}
