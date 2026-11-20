<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SocialRelationship extends Model
{
    protected $fillable = [
        'source_actor_id',
        'target_actor_id',
        'relationship_type',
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
}
