<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ChatBotSession extends Model
{
    use HasFactory;

    protected $fillable = [
        'phone_number',
        'session_id',
        'current_state',
        'context',
        'last_activity',
        'is_active'
    ];

    protected $casts = [
        'context' => 'array',
        'last_activity' => 'datetime',
        'is_active' => 'boolean'
    ];

    // Scopes
    public function scopeAktif($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeNonaktif($query)
    {
        return $query->where('is_active', false);
    }

    // Methods
    public function updateContext($key, $value)
    {
        $context = $this->context ?? [];
        $context[$key] = $value;
        $this->update(['context' => $context]);
    }

    public function getContext($key, $default = null)
    {
        return $this->context[$key] ?? $default;
    }

    public function clearContext()
    {
        $this->update(['context' => []]);
    }

    public function resetSession()
    {
        $this->update([
            'current_state' => 'menu_utama',
            'context' => [],
            'is_active' => true,
            'last_activity' => now()
        ]);
    }

    public function isExpired($minutes = 30)
    {
        return $this->last_activity->diffInMinutes(now()) > $minutes;
    }
}
