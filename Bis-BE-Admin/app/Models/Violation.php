<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Violation extends Model
{
    use HasFactory;

    protected $table = 'violations';
    protected $primaryKey = 'id_violation';

    protected $fillable = [
        'id_sopir',
        'id_tracking',
        'violation_type',
        'duration_minutes',
        'status',
        'admin_message',
        'sent_to_whatsapp',
    ];

    protected $casts = [
        'sent_to_whatsapp' => 'boolean',
        'duration_minutes' => 'decimal:2',
    ];

    // Relationship dengan Sopir
    public function sopir()
    {
        return $this->belongsTo(Sopir::class, 'id_sopir');
    }

    // Relationship dengan Tracking (nullable)
    public function tracking()
    {
        return $this->belongsTo(Tracking::class, 'id_tracking');
    }

    // Check if violation is pending
    public function isPending()
    {
        return $this->status === 'pending';
    }

    // Check if violation is sent
    public function isSent()
    {
        return $this->status === 'dikirim';
    }

    // Check if violation is fixed
    public function isFixed()
    {
        return $this->status === 'diperbaiki';
    }

    // Check if violation is for stopping too long
    public function isStoppingTooLong()
    {
        return $this->violation_type === 'berhenti_terlalu_lama';
    }

    // Check if violation is for restricted zone
    public function isRestrictedZone()
    {
        return $this->violation_type === 'zona_terlarang';
    }

    // Get formatted duration
    public function getFormattedDuration()
    {
        $hours = floor($this->duration_minutes / 60);
        $minutes = $this->duration_minutes % 60;
        
        if ($hours > 0) {
            return "{$hours} jam {$minutes} menit";
        }
        
        return "{$minutes} menit";
    }
}