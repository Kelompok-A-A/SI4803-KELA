<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SocialRelationship extends Model
{
    protected $fillable = [
        'source_actor_id',
        'target_actor_id',
        'relationship_type',
        'current_status',
        'started_at',
        'ended_at',
        'notes',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'started_at' => 'date',
            'ended_at' => 'date',
        ];
    }

    public function sourceActor(): BelongsTo
    {
        return $this->belongsTo(
            SocialActor::class,
            'source_actor_id'
        );
    }

    public function targetActor(): BelongsTo
    {
        return $this->belongsTo(
            SocialActor::class,
            'target_actor_id'
        );
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'created_by'
        );
    }

    public function histories(): HasMany
    {
        return $this->hasMany(
            SocialRelationshipHistory::class,
            'social_relationship_id'
        )->orderBy('changed_at', 'desc');
    }
}
