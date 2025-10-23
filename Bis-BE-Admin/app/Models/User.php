<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'username',
        'password',
        'role',
        'status',
        'no_wa',
        'last_login_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'last_login_at' => 'datetime',
        'password' => 'hashed',
    ];

    // Relationship dengan Sopir
    public function sopir()
    {
        return $this->hasOne(Sopir::class, 'user_id');
    }

    // Relationship dengan AdminLogs
    public function adminLogs()
    {
        return $this->hasMany(AdminLog::class, 'admin_id');
    }

    // Check if user is admin
    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    // Check if user is supir
    public function isSupir()
    {
        return $this->role === 'supir';
    }

    // Check if user is active
    public function isActive()
    {
        return $this->status === 'active';
    }
}