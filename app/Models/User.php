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
        'password',
        'role',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'is_active' => 'boolean',
    ];

    // Relations
    public function movements()
    {
        return $this->hasMany(StockMovement::class);
    }

    // Helpers rôles
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isSuperviseur(): bool
    {
        return $this->role === 'superviseur';
    }

    public function isCommercial(): bool
    {
        return $this->role === 'commercial';
    }

    public function getRoleLabelAttribute(): string
    {
        return match($this->role) {
            'admin'       => 'Administrateur',
            'superviseur' => 'Superviseur',
            'commercial'  => 'Commercial',
            default       => 'Utilisateur',
        };
    }

    public function getRoleBadgeAttribute(): string
    {
        return match($this->role) {
            'admin'       => 'badge-danger',
            'superviseur' => 'badge-info',
            'commercial'  => 'badge-success',
            default       => 'badge-secondary',
        };
    }
}
