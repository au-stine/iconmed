<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'role',
        'organization',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    /**
     * Role checks normalise case and whitespace, matching ProductPolicy —
     * the column is an enum, but data can arrive from seeders and imports.
     */
    public function isAdmin(): bool
    {
        return $this->roleIs('admin');
    }

    public function roleIs(string ...$roles): bool
    {
        return in_array(Str::lower(trim((string) $this->role)), $roles, true);
    }

    /** Which price column on Product applies to this user. */
    public function priceColumn(): string
    {
        return match (true) {
            $this->roleIs('admin', 'hospital') => 'price_hospital',
            $this->roleIs('retailer')          => 'price_retailer',
            default                            => 'price_personal',
        };
    }
}