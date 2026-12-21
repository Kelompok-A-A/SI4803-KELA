<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class SocialGroup extends Model
{
    protected $fillable = [
        'name',
        'description',
        'group_type',
        'address',
    ];

    public function events(): BelongsToMany
    {
        return $this->belongsToMany(Event::class, 'event_social_group')
            ->withTimestamps();
    }
}