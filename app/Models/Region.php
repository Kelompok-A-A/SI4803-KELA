<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Region extends Model
{
    protected $fillable = ['code', 'name', 'description'];

    public function assignment(): HasOne
    {
        return $this->hasOne(RegionAssignment::class);
    }

    public function socialActors(): HasMany
    {
        return $this->hasMany(SocialActor::class);
    }
}