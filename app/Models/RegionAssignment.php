<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RegionAssignment extends Model
{
    protected $fillable = ['region_id', 'chronicler_id', 'assigned_by'];

    public function region(): BelongsTo
    {
        return $this->belongsTo(Region::class);
    }

    public function chronicler(): BelongsTo
    {
        return $this->belongsTo(User::class, 'chronicler_id');
    }

    public function assigner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_by');
    }
}