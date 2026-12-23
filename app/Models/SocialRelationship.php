<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;

class SocialRelationship extends Model
{

public function scopeActiveAt(Builder $query, Carbon $date): Builder
{
    $day = $date->toDateString();

    return $query
        ->where(fn ($q) => $q->whereNull('started_at')->orWhereDate('started_at', '<=', $day))
        ->where(fn ($q) => $q->whereNull('ended_at')->orWhereDate('ended_at', '>=', $day));
}

public function scopeStartedBetween(Builder $query, Carbon $start, Carbon $end): Builder
{
    return $query->whereDate('started_at', '>=', $start->toDateString())
                 ->whereDate('started_at', '<=', $end->toDateString());
}

public function scopeEndedBetween(Builder $query, Carbon $start, Carbon $end): Builder
{
    return $query->whereDate('ended_at', '>=', $start->toDateString())
                 ->whereDate('ended_at', '<=', $end->toDateString());
}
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
