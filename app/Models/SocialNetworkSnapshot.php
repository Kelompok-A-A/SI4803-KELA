<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SocialNetworkSnapshot extends Model
{
    protected $fillable = [
        'name',
        'snapshot_date',
        'captured_at',
        'actor_count',
        'relationship_count',
        'notes',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'snapshot_date' => 'date',
            'captured_at' => 'datetime',
            'actor_count' => 'integer',
            'relationship_count' => 'integer',
        ];
    }

    public function actors(): HasMany
    {
        return $this->hasMany(
            SocialNetworkSnapshotActor::class,
            'snapshot_id'
        );
    }

    public function relationships(): HasMany
    {
        return $this->hasMany(
            SocialNetworkSnapshotRelationship::class,
            'snapshot_id'
        );
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'created_by'
        );
    }
}
