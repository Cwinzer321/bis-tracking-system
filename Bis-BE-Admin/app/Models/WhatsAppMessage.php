<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WhatsAppMessage extends Model
{
    use HasFactory;

    protected $fillable = [
        'from_number',
        'to_number',
        'message',
        'message_type',
        'direction',
        'status',
        'metadata',
        'sent_at'
    ];

    protected $casts = [
        'metadata' => 'array',
        'sent_at' => 'datetime'
    ];

    // Scopes
    public function scopeIncoming($query)
    {
        return $query->where('direction', 'incoming');
    }

    public function scopeOutgoing($query)
    {
        return $query->where('direction', 'outgoing');
    }

    public function scopeSent($query)
    {
        return $query->where('status', 'sent');
    }

    public function scopeDelivered($query)
    {
        return $query->where('status', 'delivered');
    }

    public function scopeRead($query)
    {
        return $query->where('status', 'read');
    }

    public function scopeFailed($query)
    {
        return $query->where('status', 'failed');
    }

    // Accessors
    public function getStatusLabelAttribute()
    {
        return match($this->status) {
            'sent' => 'Terkirim',
            'delivered' => 'Terkirim',
            'read' => 'Dibaca',
            'failed' => 'Gagal',
            default => 'Tidak Diketahui'
        };
    }

    public function getDirectionLabelAttribute()
    {
        return match($this->direction) {
            'incoming' => 'Masuk',
            'outgoing' => 'Keluar',
            default => 'Tidak Diketahui'
        };
    }

    public function getMessageTypeLabelAttribute()
    {
        return match($this->message_type) {
            'text' => 'Teks',
            'image' => 'Gambar',
            'document' => 'Dokumen',
            'location' => 'Lokasi',
            default => 'Tidak Diketahui'
        };
    }
}
