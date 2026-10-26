<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Models\Role;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public const ROLE_ADMIN = 'Admin system';
    public const ROLE_ANALYST = 'Spatial Temporal Analyst';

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
            'role_id' => 'integer',
        ];
    }

    public function isAdmin(): bool
    {
        return self::isAdminRoleId($this->role_id);
    }
        public function isAnalyst(): bool
    {
        return $this->hasRole(self::ROLE_ANALYST);
    }
    public function currentRoleValue(): string
    {
        return $this->belongsTo(Role::class);
    }

    public function currentRoleLabel(): string
    {
        return $this->role?->name ?? 'Belum diberi role';
    }

    public static function adminRoleId(): ?int
    {
        $roleId = Role::query()
            ->where('name', self::ROLE_ADMIN)
            ->where('guard_name', 'web')
            ->value('id');

        return $roleId === null ? null : (int) $roleId;
    }

    public static function isAdminRoleId(int|string|null $roleId): bool
    {
        $adminRoleId = self::adminRoleId();

        return $adminRoleId !== null && $roleId !== null && (int) $roleId === $adminRoleId;
    }
}
