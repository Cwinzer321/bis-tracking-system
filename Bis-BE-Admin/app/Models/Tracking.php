<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tracking extends Model
{
    use HasFactory;

    protected $table = 'tracking';
    protected $primaryKey = 'id_tracking';

    protected $fillable = [
        'id_sopir',
        'id_bus',
        'status',
        'waktu_mulai',
        'waktu_selesai',
        'total_durasi',
        'catatan',
    ];

    protected $casts = [
        'waktu_mulai' => 'datetime',
        'waktu_selesai' => 'datetime',
    ];

    // Relationship dengan Sopir
    public function sopir()
    {
        return $this->belongsTo(Sopir::class, 'id_sopir');
    }

    // Relationship dengan Bus
    public function bus()
    {
        return $this->belongsTo(Bus::class, 'id_bus');
    }

    // Relationship dengan DriverLocations
    public function driverLocations()
    {
        return $this->hasMany(DriverLocation::class, 'id_tracking');
    }

    // Relationship dengan Violations
    public function violations()
    {
        return $this->hasMany(Violation::class, 'id_tracking');
    }

    // Check if tracking is active
    public function isActive()
    {
        return $this->status === 'aktif';
    }

    // Check if tracking is completed
    public function isCompleted()
    {
        return $this->status === 'selesai';
    }

    // Check if tracking is stopped
    public function isStopped()
    {
        return $this->status === 'dihentikan';
    }

    // Calculate duration
    public function calculateDuration()
    {
        if ($this->waktu_selesai) {
            return $this->waktu_mulai->diffInMinutes($this->waktu_selesai);
        }
        return $this->waktu_mulai->diffInMinutes(now());
    }

    // Get latest location
    public function latestLocation()
    {
        return $this->driverLocations()->latest('timestamp')->first();
    }
}