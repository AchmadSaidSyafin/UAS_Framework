<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name', 'email', 'phone', 'gender', 'address', 'role', 'is_active', 'password',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isPengelola(): bool
    {
        return $this->role === 'pengelola';
    }

    public function isStaff(): bool
    {
        return in_array($this->role, ['admin', 'pengelola'], true);
    }

    public function isPenghuni(): bool
    {
        return $this->role === 'penghuni';
    }

    public function roleLabel(): string
    {
        return match ($this->role) {
            'admin' => 'Pemilik (Admin)',
            'pengelola' => 'Pengelola',
            default => 'Penghuni',
        };
    }

    public function leases(): HasMany
    {
        return $this->hasMany(Lease::class);
    }

    public function activeLease(): HasOne
    {
        return $this->hasOne(Lease::class)->where('status', 'aktif')->latestOfMany('start_date');
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }
}
