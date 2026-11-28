<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/** PBI 11: satu sesi analisis teks oleh AI beserta draf event usulannya. */
class AiMappingDraft extends Model
{
    public const STATUS_DRAFT = 'draft';
    public const STATUS_SAVED = 'saved';
    public const STATUS_DISCARDED = 'discarded';

    public const STATUS_LABELS = [
        self::STATUS_DRAFT => 'Menunggu tinjauan',
        self::STATUS_SAVED => 'Sudah disimpan',
        self::STATUS_DISCARDED => 'Dibuang',
    ];

    protected $fillable = [
        'user_id',
        'source_type',
        'source_name',
        'source_url',
        'source_text',
        'model',
        'result',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'result' => 'array',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** Event yang dibuat dari draf ini. */
    public function events(): BelongsToMany
    {
        return $this->belongsToMany(Event::class, 'ai_mapping_draft_event')
            ->withTimestamps();
    }
}