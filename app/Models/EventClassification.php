<?php

namespace App\Models;

use Database\Factories\EventClassificationFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EventClassification extends Model
{
    /** @use HasFactory<EventClassificationFactory> */
    use HasFactory;

    protected $fillable = ['name', 'description'];

    public function events(): HasMany
    {
        return $this->hasMany(Event::class);
    }
}