<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class StopReason extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode_alasan',
        'nama_alasan',
        'deskripsi',
        'kategori',
        'memerlukan_konfirmasi',
        'status'
    ];

    protected $casts = [
        'memerlukan_konfirmasi' => 'boolean'
    ];

    // Relationships
    public function busStops(): HasMany
    {
        return $this->hasMany(BusStop::class);
    }

    // Scopes
    public function scopeAktif($query)
    {
        return $query->where('status', 'aktif');
    }

    public function scopeTeknis($query)
    {
        return $query->where('kategori', 'teknis');
    }

    public function scopeOperasional($query)
    {
        return $query->where('kategori', 'operasional');
    }

    public function scopeDarurat($query)
    {
        return $query->where('kategori', 'darurat');
    }

    public function scopeLainnya($query)
    {
        return $query->where('kategori', 'lainnya');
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

    public function getKategoriLabelAttribute()
    {
        return match($this->kategori) {
            'teknis' => 'Teknis',
            'operasional' => 'Operasional',
            'darurat' => 'Darurat',
            'lainnya' => 'Lainnya',
            default => 'Tidak Diketahui'
        };
    }
}
