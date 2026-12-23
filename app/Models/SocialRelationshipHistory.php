<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SocialRelationshipHistory extends Model
{
    protected $fillable = [
        'social_relationship_id',
        'previous_status',
        'new_status',
        'notes',
        'changed_at',
        'changed_by',
    ];

    protected function casts(): array
    {
        return [
            'changed_at' => 'date',
        ];
    }

    public function socialRelationship(): BelongsTo
    {
        return $this->belongsTo(
            SocialRelationship::class,
            'social_relationship_id'
        );
    }

    public function changer(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'changed_by'
        );
    }
}
