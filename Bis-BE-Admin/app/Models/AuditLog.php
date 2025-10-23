<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AuditLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'action',
        'table_name',
        'record_id',
        'old_values',
        'new_values',
        'ip_address',
        'user_agent',
        'description',
    ];

    protected $casts = [
        'old_values' => 'array',
        'new_values' => 'array',
        'created_at' => 'datetime',
    ];

    public $timestamps = false;

    // Relationships
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Scopes
    public function scopeByUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopeByAction($query, $action)
    {
        return $query->where('action', $action);
    }

    public function scopeByTable($query, $tableName)
    {
        return $query->where('table_name', $tableName);
    }

    public function scopeRecent($query, $days = 30)
    {
        return $query->where('created_at', '>=', now()->subDays($days));
    }

    // Static methods for logging
    public static function logLogin($user, $ip, $userAgent)
    {
        return self::create([
            'user_id' => $user->id,
            'action' => 'login',
            'ip_address' => $ip,
            'user_agent' => $userAgent,
            'description' => 'User logged in successfully',
        ]);
    }

    public static function logLogout($user, $ip, $userAgent)
    {
        return self::create([
            'user_id' => $user->id,
            'action' => 'logout',
            'ip_address' => $ip,
            'user_agent' => $userAgent,
            'description' => 'User logged out',
        ]);
    }

    public static function logFailedLogin($email, $ip, $userAgent)
    {
        return self::create([
            'user_id' => null,
            'action' => 'failed_login',
            'ip_address' => $ip,
            'user_agent' => $userAgent,
            'description' => "Failed login attempt for email: {$email}",
        ]);
    }

    public static function logDataChange($user, $action, $tableName, $recordId, $oldValues = null, $newValues = null, $description = null)
    {
        return self::create([
            'user_id' => $user->id,
            'action' => $action,
            'table_name' => $tableName,
            'record_id' => $recordId,
            'old_values' => $oldValues,
            'new_values' => $newValues,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'description' => $description ?? "{$action} record in {$tableName}",
        ]);
    }
}