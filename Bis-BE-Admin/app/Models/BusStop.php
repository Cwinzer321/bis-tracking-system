<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BusStop extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_halte',
        'kode_halte',
        'latitude',
        'longitude',
        'alamat',
        'status',
        'keterangan'
    ];

    protected $casts = [
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8'
    ];

    // Relationships
    public function routes(): BelongsToMany
    {
        return $this->belongsToMany(Route::class, 'route_bus_stops')
                    ->withPivot(['urutan', 'estimasi_waktu_dari_halte_sebelumnya'])
                    ->withTimestamps()
                    ->orderBy('urutan');
    }

    public function busStops(): HasMany
    {
        return $this->hasMany(BusStop::class);
    }

    // Scopes
    public function scopeAktif($query)
    {
        return $query->where('status', 'aktif');
    }

    // Accessors
    public function getStatusLabelAttribute()
    {
        return match($this->status) {
            'aktif' => 'Aktif',
            'nonaktif' => 'Nonaktif',
            default => 'Tidak Diketahui'
        };
    }

    public function getCoordinatesAttribute()
    {
        return [
            'lat' => $this->latitude,
            'lng' => $this->longitude
        ];
    }
}