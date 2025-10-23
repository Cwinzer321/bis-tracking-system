<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Route extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_rute',
        'kode_rute',
        'deskripsi',
        'jarak_total',
        'estimasi_waktu',
        'status'
    ];

    protected $casts = [
        'jarak_total' => 'decimal:2',
        'estimasi_waktu' => 'integer'
    ];

    // Relationships
    public function busStops(): BelongsToMany
    {
        return $this->belongsToMany(BusStop::class, 'route_bus_stops')
                    ->withPivot(['urutan', 'estimasi_waktu_dari_halte_sebelumnya'])
                    ->withTimestamps()
                    ->orderBy('urutan');
    }

    public function assignments(): HasMany
    {
        return $this->hasMany(BusAssignment::class);
    }

    public function buses(): BelongsToMany
    {
        return $this->belongsToMany(Bus::class, 'bus_assignments')
                    ->withPivot(['sopir_id', 'tanggal_mulai', 'tanggal_selesai', 'status', 'keterangan'])
                    ->withTimestamps();
    }

    public function sopirs(): BelongsToMany
    {
        return $this->belongsToMany(Sopir::class, 'bus_assignments')
                    ->withPivot(['bus_id', 'tanggal_mulai', 'tanggal_selesai', 'status', 'keterangan'])
                    ->withTimestamps();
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
}
