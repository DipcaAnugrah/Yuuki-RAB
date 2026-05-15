<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
        ];
    }

    // ── Helpers ──────────────────────────────────────
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isManager(): bool
    {
        return $this->role === 'manager';
    }

    public function isStaff(): bool
    {
        return $this->role === 'staff';
    }

    public function hasRole(string|array $roles): bool
    {
        $roles = (array) $roles;
        return in_array($this->role, $roles);
    }

    /**
     * Landing page setelah login sesuai role
     */
    public function landingPage(): string
    {
        return match ($this->role) {
            'manager' => route('dashboard.progress'),
            'staff'   => route('dashboard.boq'),
            default   => route('dashboard'),
        };
    }

    /**
     * Inisial avatar
     */
    public function initials(): string
    {
        $words = explode(' ', $this->name);
        return strtoupper(
            implode('', array_map(fn($w) => $w[0] ?? '', array_slice($words, 0, 2)))
        );
    }

    /**
     * Label pill role
     */
    public function rolePillLabel(): string
    {
        return match ($this->role) {
            'admin'   => 'Admin',
            'manager' => 'Manager',
            'staff'   => 'Staff',
            default   => ucfirst($this->role),
        };
    }
}
