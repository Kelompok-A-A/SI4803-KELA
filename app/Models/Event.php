<?php

namespace App\Models;

use Database\Factories\EventFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;


class Event extends Model
{
    /** @use HasFactory<EventFactory> */
    use HasFactory;

    public const STATUS_PENDING = 'pending';
    public const STATUS_APPROVED = 'approved';
    public const STATUS_REJECTED = 'rejected';

    public const STATUS_LABELS = [
        self::STATUS_PENDING => 'Menunggu verifikasi',
        self::STATUS_APPROVED => 'Disetujui',
        self::STATUS_REJECTED => 'Ditolak',
    ];

    /** Batas Kota Bandung; sama dengan MapComparisonController::BANDUNG (peta analyst). */
    public const BANDUNG_BOUNDS = [
        'lat_min' => -7.05,
        'lat_max' => -6.82,
        'lng_min' => 107.52,
        'lng_max' => 107.76,
    ];

    public const SOURCE_NEWS = 'news';
    public const SOURCE_SOCIAL = 'social_media';
    /** Pengamatan langsung: tanpa nama sumber dan tautan. */
    public const SOURCE_DIRECT = 'direct';

    public const SOURCE_LABELS = [
        self::SOURCE_NEWS => 'Berita media mainstream',
        self::SOURCE_SOCIAL => 'Media sosial',
        self::SOURCE_DIRECT => 'Pengamatan langsung (tanpa tautan)',
    ];

    protected $fillable = [
        'title',
        'description',
        'source_name',
        'source_type',
        'source_url',
        'occurred_at',
        'latitude',
        'longitude',
        'region_id',
        'event_classification_id',
        'recorded_by',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'occurred_at' => 'datetime',
            'verified_at' => 'datetime',
        ];
    }

    public function classification(): BelongsTo
    {
        return $this->belongsTo(EventClassification::class, 'event_classification_id');
    }

        public function region(): BelongsTo
    {
        return $this->belongsTo(Region::class);
    }

    public function socialActors(): BelongsToMany
    {
        return $this->belongsToMany(
            SocialActor::class,
            'event_social_actor'
        )->withPivot('participation_role')
     ->withTimestamps();
    }

        /** PBI 5: kelompok sosial yang terlibat dalam event ini. */
    public function socialGroups(): BelongsToMany
    {
        return $this->belongsToMany(SocialGroup::class, 'event_social_group')
            ->withTimestamps();
    }

    /** PBI 5: foto bukti pendukung event ini. */
    public function attachments(): HasMany
    {
        return $this->hasMany(EventAttachment::class);
    }

    public function recorder(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function isPending(): bool
    {
        return $this->status === self::STATUS_PENDING;
    }

    public function sourceLabel(): string
    {
        return self::SOURCE_LABELS[$this->source_type] ?? '-';
    }

    public function statusLabel(): string
    {
        return self::STATUS_LABELS[$this->status] ?? ucfirst($this->status);
    }

    public function scopePending(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_PENDING);
    }
    

    /**
     * Hanya event yang sudah divalidasi analis yang boleh masuk analisis.
     * Fitur analisis/peta/dashboard sebaiknya selalu memakai scope ini.
     */
    public function scopeApproved(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_APPROVED);
    }
}