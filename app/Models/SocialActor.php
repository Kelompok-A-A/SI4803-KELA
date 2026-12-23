<?php

    namespace App\Models;

    use Illuminate\Database\Eloquent\Model;
    use Illuminate\Database\Eloquent\Relations\BelongsTo;
    use Illuminate\Database\Eloquent\Relations\BelongsToMany;
    use Illuminate\Database\Eloquent\Relations\HasMany;

    class SocialActor extends Model
    {
        protected $fillable = [
            'name',
            'actor_type',
            'category',
            'region_id',
            'description',
        ];

        public function region(): BelongsTo
        {
            return $this->belongsTo(Region::class);
        }

        public function events(): BelongsToMany
        {
            return $this->belongsToMany(
                Event::class,
                'event_social_actor'
            )->withPivot('participation_role')
            ->withTimestamps();
        }

        public function outgoingRelationships(): HasMany
        {
            return $this->hasMany(
                SocialRelationship::class,
                'source_actor_id'
            );
        }

        public function incomingRelationships(): HasMany
        {
            return $this->hasMany(
                SocialRelationship::class,
                'target_actor_id'
            );
        }

        public function scopeCreatedUntil(Builder $query, Carbon $date): Builder
{
    return $query->where('created_at', '<=', $date);
}
    }
