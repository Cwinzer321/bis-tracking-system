<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bus extends Model
{
    use HasFactory;

    protected $table = 'bus';
    protected $primaryKey = 'id_bus';

    protected $fillable = [
        'plat_nomor',
        'kapasitas',
        'merk',
        'tahun',
        'warna',
        'status',
    ];

    // Relationship dengan Tracking
    public function trackings()
    {
        return $this->hasMany(Tracking::class, 'id_bus');
    }

    // Get active tracking
    public function activeTracking()
    {
        return $this->trackings()->where('status', 'aktif')->latest()->first();
    }

    // Check if bus is active
    public function isActive()
    {
        return $this->status === 'aktif';
    }

    // Check if bus is in maintenance
    public function isMaintenance()
    {
        return $this->status === 'maintenance';
    }
}