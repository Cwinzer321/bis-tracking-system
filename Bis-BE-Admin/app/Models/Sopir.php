<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sopir extends Model
{
    use HasFactory;

    protected $table = 'sopir';
    protected $primaryKey = 'id_sopir';

    protected $fillable = [
        'user_id',
        'nama_sopir',
        'id_driver',
        'plat_nomor_bus',
        'no_wa',
        'status_kerja',
        'gps_active',
        'last_active_at',
        'total_violations',
    ];

    protected $casts = [
        'gps_active' => 'boolean',
        'last_active_at' => 'datetime',
    ];

    // Relationship dengan User
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Relationship dengan Tracking
    public function trackings()
    {
        return $this->hasMany(Tracking::class, 'id_sopir');
    }

    // Relationship dengan DriverLocations
    public function driverLocations()
    {
        return $this->hasMany(DriverLocation::class, 'id_sopir');
    }

    // Relationship dengan Violations
    public function violations()
    {
        return $this->hasMany(Violation::class, 'id_sopir');
    }

    // Get active tracking
    public function activeTracking()
    {
        return $this->trackings()->where('status', 'aktif')->latest()->first();
    }

    // Get latest location
    public function latestLocation()
    {
        return $this->driverLocations()->latest('timestamp')->first();
    }

    // Check if sopir is online
    public function isOnline()
    {
        return $this->status_kerja === 'online' && $this->gps_active;
    }

    // Check if sopir is moving
    public function isMoving()
    {
        $latestLocation = $this->latestLocation();
        return $latestLocation ? $latestLocation->is_moving : false;
    }
}