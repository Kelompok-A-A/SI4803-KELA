<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SocialNetworkSnapshotRelationship extends Model
{
    protected $fillable = [
        'snapshot_id',
        'social_relationship_id',
        'source_actor_id',
        'target_actor_id',
        'relationship_type',
        'current_status',
        'started_at',
        'ended_at',
    ];

    protected function casts(): array
    {
        return [
            'started_at' => 'date',
            'ended_at' => 'date',
        ];
    }

    public function snapshot(): BelongsTo
    {
        return $this->belongsTo(
            SocialNetworkSnapshot::class,
            'snapshot_id'
        );
    }

    public function socialRelationship(): BelongsTo
    {
        return $this->belongsTo(
            SocialRelationship::class,
            'social_relationship_id'
        );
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
}
