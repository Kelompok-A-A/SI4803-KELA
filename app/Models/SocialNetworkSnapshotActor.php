<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SocialNetworkSnapshotActor extends Model
{
    protected $fillable = [
        'snapshot_id',
        'social_actor_id',
    ];

    public function snapshot(): BelongsTo
    {
        return $this->belongsTo(
            SocialNetworkSnapshot::class,
            'snapshot_id'
        );
    }

    public function actor(): BelongsTo
    {
        return $this->belongsTo(
            SocialActor::class,
            'social_actor_id'
        );
    }
}
