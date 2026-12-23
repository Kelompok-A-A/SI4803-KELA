<?php

namespace App\Services\Morphogenetic;

use App\Models\Event;
use App\Models\SocialActor;
use App\Models\SocialRelationship;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class MorphogeneticAnalysisService
{
    public function __construct(private StructuralChangeInterpreter $interpreter)
    {
    }

    public function analyze(Carbon $start, Carbon $end): array
    {
        $t1 = $this->structuralConditioning($start);
        $t2 = $this->socialInteraction($start, $end);
        $t3 = $this->structuralElaboration($start, $end, $t1, $t2);

        return $t1 + $t2 + $t3;
    }

    /** T1 — snapshot kondisi di awal periode. */
    private function structuralConditioning(Carbon $start): array
    {
        $actors = SocialActor::createdUntil($start);

        return [
            'actorsAtStart'          => (clone $actors)->count(),
            'relationshipsAtStart'   => SocialRelationship::activeAt($start)->count(),
            'actorTypesAtStart'      => $this->groupedCount(clone $actors, 'actor_type'),
            'actorCategoriesAtStart' => $this->groupedCount(clone $actors, 'category', 6),
        ];
    }

    /** T2 — aktivitas event dan perubahan relasi selama periode. */
    private function socialInteraction(Carbon $start, Carbon $end): array
    {
        $startedInPeriod = SocialRelationship::startedBetween($start, $end);

        return [
            'eventsInPeriod' => Event::approved()
                ->whereBetween('occurred_at', [$start, $end])
                ->count(),
            'eventActorsInPeriod' => DB::table('event_social_actor')
                ->join('events', 'events.id', '=', 'event_social_actor.event_id')
                ->where('events.status', Event::STATUS_APPROVED)
                ->whereBetween('events.occurred_at', [$start, $end])
                ->distinct()
                ->count('event_social_actor.social_actor_id'),
            'newRelationships'   => (clone $startedInPeriod)->count(),
            'endedRelationships' => SocialRelationship::endedBetween($start, $end)->count(),
            'interactionTypes'   => $this->groupedCount(clone $startedInPeriod, 'relationship_type'),
        ];
    }

    /** T3 — bandingkan struktur awal dan akhir periode. */
    private function structuralElaboration(Carbon $start, Carbon $end, array $t1, array $t2): array
    {
        $actorsAtEnd         = SocialActor::createdUntil($end)->count();
        $relationshipsAtEnd  = SocialRelationship::activeAt($end)->count();
        $netRelationshipChange = $relationshipsAtEnd - $t1['relationshipsAtStart'];

        return [
            'actorsAtEnd'           => $actorsAtEnd,
            'relationshipsAtEnd'    => $relationshipsAtEnd,
            'newActorsInPeriod'     => SocialActor::whereBetween('created_at', [$start, $end])->count(),
            'netActorChange'        => $actorsAtEnd - $t1['actorsAtStart'],
            'netRelationshipChange' => $netRelationshipChange,
            'mostConnectedActors'   => $this->mostConnectedActors($end),
            'structuralInterpretation' => $this->interpreter->interpret(
                $netRelationshipChange,
                $t2['eventsInPeriod'],
                $t2['newRelationships'],
                $t2['endedRelationships']
            ),
        ];
    }

    private function groupedCount(Builder $query, string $column, ?int $limit = null): Collection
    {
        $query->select($column, DB::raw('COUNT(*) as total'))
              ->groupBy($column)
              ->orderByDesc('total');

        return $limit ? $query->limit($limit)->get() : $query->get();
    }

    private function mostConnectedActors(Carbon $date): Collection
    {
        $counts = SocialRelationship::activeAt($date)
            ->get(['source_actor_id', 'target_actor_id'])
            ->flatMap(fn ($r) => [(int) $r->source_actor_id, (int) $r->target_actor_id])
            ->countBy()
            ->sortDesc()
            ->take(5);

        if ($counts->isEmpty()) {
            return collect();
        }

        return SocialActor::whereIn('id', $counts->keys())
            ->get(['id', 'name', 'actor_type', 'category'])
            ->map(fn ($actor) => [
                'name'        => $actor->name,
                'actor_type'  => $actor->actor_type,
                'category'    => $actor->category,
                'connections' => (int) $counts->get($actor->id, 0),
            ])
            ->sortByDesc('connections')
            ->values();
    }
}