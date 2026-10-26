<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasRoles;

    public const ROLES = [
        'admin'        => 'Admin',
        'chronicler'   => 'Pencatat (Community Chronicler)',
        'analyst'      => 'Spatial-Temporal Analyst',
        'leader'       => 'Community Leader',
        'policy_maker' => 'Policy Maker',
    ];

    protected $fillable = ['name', 'email', 'password', 'is_active'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
            'is_active'         => 'boolean',
        ];
    }

    public function getRoleNameAttribute(): ?string
    {
        return $this->getRoleNames()->first();
    }

    public function getRoleLabelAttribute(): string
    {
        return self::ROLES[$this->role_name] ?? '-';
    }
}