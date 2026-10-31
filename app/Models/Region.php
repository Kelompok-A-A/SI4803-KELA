<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Region extends Model
{
    protected $fillable = ['code', 'name', 'description'];

    public function assignment(): HasOne
    {
        return $this->hasOne(RegionAssignment::class);
    }
}