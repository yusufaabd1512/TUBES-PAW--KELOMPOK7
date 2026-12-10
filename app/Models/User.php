<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'no_hp',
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

    public function isPemilik(): bool
    {
        return $this->role === 'pemilik';
    }

    public function isStaf(): bool
    {
        return $this->role === 'staf';
    }

    public function isSupir(): bool
    {
        return $this->role === 'supir';
    }

    public function armada(): HasOne
    {
        return $this->hasOne(Armada::class);
    }
}
