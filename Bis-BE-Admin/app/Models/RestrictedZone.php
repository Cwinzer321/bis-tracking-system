<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RestrictedZone extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_zona',
        'deskripsi',
        'koordinat',
        'jenis_zona',
        'status',
        'keterangan'
    ];

    protected $casts = [
        'koordinat' => 'array'
    ];

    // Scopes
    public function scopeAktif($query)
    {
        return $query->where('status', 'aktif');
    }

    public function scopeTerlarang($query)
    {
        return $query->where('jenis_zona', 'terlarang');
    }

    public function scopeTerbatas($query)
    {
        return $query->where('jenis_zona', 'terbatas');
    }

    public function scopeKhusus($query)
    {
        return $query->where('jenis_zona', 'khusus');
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

    public function getJenisZonaLabelAttribute()
    {
        return match($this->jenis_zona) {
            'terlarang' => 'Terlarang',
            'terbatas' => 'Terbatas',
            'khusus' => 'Khusus',
            default => 'Tidak Diketahui'
        };
    }

    // Methods
    public function isPointInZone($latitude, $longitude)
    {
        $coordinates = $this->koordinat;
        if (empty($coordinates) || count($coordinates) < 3) {
            return false;
        }

        $x = $longitude;
        $y = $latitude;
        $inside = false;

        for ($i = 0, $j = count($coordinates) - 1; $i < count($coordinates); $j = $i++) {
            $xi = $coordinates[$i]['lng'];
            $yi = $coordinates[$i]['lat'];
            $xj = $coordinates[$j]['lng'];
            $yj = $coordinates[$j]['lat'];

            if ((($yi > $y) !== ($yj > $y)) && ($x < ($xj - $xi) * ($y - $yi) / ($yj - $yi) + $xi)) {
                $inside = !$inside;
            }
        }

        return $inside;
    }
}