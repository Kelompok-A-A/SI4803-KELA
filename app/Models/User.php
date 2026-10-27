<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Schema;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, HasRoles;

    public const ROLE_USER = 'user';
    public const ROLE_ADMIN = 'Admin system';
    public const ROLE_ANALYST = 'Spatial Temporal Analyst';

    public const ROLE_LABELS = [
        self::ROLE_USER => 'User',
        self::ROLE_ADMIN => 'Admin system',
        self::ROLE_ANALYST => 'Spatial Temporal Analyst',
        
    ];

    /**
     * The attributes that are mass assignable.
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

    public function isAdmin(): bool
    {
        if (Schema::hasTable(config('permission.table_names.roles'))) {
            return $this->getRoleNames()->contains(
                fn (string $role): bool => self::isAdminRoleName($role)
            );
        }

        return Schema::hasColumn($this->getTable(), 'role')
            && $this->role === self::ROLE_ADMIN;
    }
        public function isAnalyst(): bool
    {
        return $this->hasRole(self::ROLE_ANALYST);
    }
    public function currentRoleValue(): string
    {
        return $this->getRoleNames()->first()
            ?? (Schema::hasColumn($this->getTable(), 'role') ? $this->role : null)
            ?? self::ROLE_USER;
    }

    public function currentRoleLabel(): string
    {
        if (Schema::hasTable(config('permission.table_names.roles'))) {
            return $this->getRoleNames()->join(', ') ?: self::ROLE_LABELS[self::ROLE_USER];
        }

        $role = $this->currentRoleValue();

        return self::ROLE_LABELS[$role] ?? ucfirst(str_replace('-', ' ', $role));
    }

    public static function isAdminRoleName(string $roleName): bool
    {
        return mb_strtolower(trim($roleName)) === mb_strtolower(self::ROLE_ADMIN);
    }
}