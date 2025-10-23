<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DriverLocation extends Model
{
    use HasFactory;

    protected $table = 'driver_locations';

    protected $fillable = [
        'id_sopir',
        'id_tracking',
        'latitude',
        'longitude',
        'speed',
        'is_moving',
        'timestamp',
        'address',
    ];

    protected $casts = [
        'is_moving' => 'boolean',
        'timestamp' => 'datetime',
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
        'speed' => 'decimal:2',
    ];

    // Relationship dengan Sopir
    public function sopir()
    {
        return $this->belongsTo(Sopir::class, 'id_sopir');
    }

    // Relationship dengan Tracking
    public function tracking()
    {
        return $this->belongsTo(Tracking::class, 'id_tracking');
    }

    // Get distance from another location
    public function distanceFrom(DriverLocation $location)
    {
        $lat1 = deg2rad($this->latitude);
        $lon1 = deg2rad($this->longitude);
        $lat2 = deg2rad($location->latitude);
        $lon2 = deg2rad($location->longitude);

        $dLat = $lat2 - $lat1;
        $dLon = $lon2 - $lon1;

        $a = sin($dLat/2) * sin($dLat/2) + cos($lat1) * cos($lat2) * sin($dLon/2) * sin($dLon/2);
        $c = 2 * atan2(sqrt($a), sqrt(1-$a));

        return 6371 * $c; // Earth's radius in kilometers
    }

    // Check if location is stationary (within 50 meters)
    public function isStationary($previousLocation = null)
    {
        if (!$previousLocation) {
            return false;
        }

        $distance = $this->distanceFrom($previousLocation);
        return $distance < 0.05; // 50 meters
    }

    // Get formatted address
    public function getFormattedAddress()
    {
        return $this->address ?: "Lat: {$this->latitude}, Lng: {$this->longitude}";
    }
}