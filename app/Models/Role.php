<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Role extends Model
{
    public const USER = 'user';
    public const ADMIN = 'admin';
    public const CHRONICLER = 'chronicler';
    public const ANALYST = 'analyst';
    public const LEADER = 'leader';

    /**
     * Satu-satunya tempat daftar peran didefinisikan.
     * Format: nama (slug, dipakai di kode) => label (ditampilkan di UI).
     */
    public const DEFINITIONS = [
        self::USER       => 'User',
        self::ADMIN      => 'Admin system',
        self::CHRONICLER => 'Community Chronicler',
        self::ANALYST    => 'Spatial Temporal Analyst',
        self::LEADER     => 'Community Leader',
    ];

    protected $fillable = ['name', 'label'];

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    /**
     * Isi/perbarui semua peran. Aman dijalankan berulang kali.
     */
    public static function syncDefinitions(): void
    {
        foreach (self::DEFINITIONS as $name => $label) {
            static::updateOrCreate(['name' => $name], ['label' => $label]);
        }
    }
}