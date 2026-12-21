<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EventAttachment extends Model
{
    protected $fillable = [
        'event_id',
        'file_path',
        'original_name',
        'mime_type',
        'file_size',
    ];

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }
}
