<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public const ROLE_USER = Role::USER;
    public const ROLE_ADMIN = Role::ADMIN;
    public const ROLE_CHRONICLER = Role::CHRONICLER;
    public const ROLE_ANALYST = Role::ANALYST;
    public const ROLE_LEADER = Role::LEADER;

    public const ROLE_LABELS = Role::DEFINITIONS;

    /**
     * The attributes that are mass assignable.
     * 'role_id' sengaja tidak dimasukkan agar peran tidak bisa diubah
     * lewat mass assignment; gunakan assignRole().
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    protected static function booted(): void
    {
        // Akun baru otomatis berperan "user".
        static::creating(function (User $user) {
            if ($user->role_id === null) {
                $user->role_id = Role::where('name', Role::USER)->value('id');
            }
        });
    }

    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }

    public function regionAssignments(): HasMany
    {
    return $this->hasMany(RegionAssignment::class, 'chronicler_id');
    }

    /**
     * Ubah peran akun. $roleName adalah nama peran (slug), mis. 'admin'.
     */
    public function assignRole(string $roleName): void
    {
        $role = Role::where('name', $roleName)->firstOrFail();

        $this->role()->associate($role)->save();
    }

    public function hasRole(string $roleName): bool
    {
        return $this->currentRoleValue() === $roleName;
    }

    /**
     * Bisa dipanggil hasAnyRole(['admin', 'analyst']) atau hasAnyRole('admin', 'analyst').
     */
    public function hasAnyRole(array|string ...$roles): bool
    {
        $names = collect($roles)->flatten()->all();

        return in_array($this->currentRoleValue(), $names, true);
    }

    public function isAdmin(): bool
    {
        return $this->hasRole(Role::ADMIN);
    }

    public function isAnalyst(): bool
    {
        return $this->hasRole(Role::ANALYST);
    }

    public function isChronicler(): bool
    {
        return $this->hasRole(Role::CHRONICLER);
    }

    public function isLeader(): bool
    {
        return $this->hasRole(Role::LEADER);
    }

    public function currentRoleValue(): string
    {
        return $this->role?->name ?? Role::USER;
    }

    public function currentRoleLabel(): string
    {
        return $this->role?->label ?? Role::DEFINITIONS[Role::USER];
    }

    /** Dipakai di dashboard: Auth::user()->role_label */
    public function getRoleLabelAttribute(): string
    {
        return $this->currentRoleLabel();
    }

    public static function adminRoleId(): ?int
    {
        return Role::where('name', Role::ADMIN)->value('id');
    }

    public static function isAdminRoleId(int $roleId): bool
    {
        return $roleId === static::adminRoleId();
    }

    public static function isAdminRoleName(string $roleName): bool
    {
        $name = mb_strtolower(trim($roleName));

        return $name === Role::ADMIN
            || $name === mb_strtolower(Role::DEFINITIONS[Role::ADMIN]);
    }
}