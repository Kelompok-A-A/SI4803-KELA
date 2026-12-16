<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\SocialActor;
use App\Models\SocialRelationship;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

class CommunityLeaderMorphogeneticController extends Controller
{
    public function index(Request $request)
    {
        $validated = $request->validate([
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
        ]);

        [$startDate, $endDate] = $this->resolveDateRange($validated);

        $t1 = $this->structuralConditioning($startDate);

        $t2 = $this->socialInteraction($startDate, $endDate);

        $t3 = $this->structuralElaboration(
            $startDate,
            $endDate,
            $t1,
            $t2
        );

        return view('dashboard.morphogenetic', array_merge(
            [
                'startDate' => $startDate,
                'endDate' => $endDate,
            ],
            $t1,
            $t2,
            $t3
        ));
    }

    /*
     * Date Range
     */

    private function resolveDateRange(array $validated): array
    {
        $startDate = isset($validated['start_date'])
            ? Carbon::parse($validated['start_date'])->startOfDay()
            : now()->copy()->subDays(29)->startOfDay();

        $endDate = isset($validated['end_date'])
            ? Carbon::parse($validated['end_date'])->endOfDay()
            : now()->endOfDay();

        return [$startDate, $endDate];
    }

    /*
     * T1 — Structural Conditioning
     */

    private function structuralConditioning(Carbon $date): array
    {
        return [
            'actorsAtStart' => $this->actorsAt($date)->count(),

            'relationshipsAtStart' => $this->activeRelationshipsAt($date)->count(),

            'actorTypesAtStart' => $this->actorBreakdown(
                $date,
                'actor_type'
            ),

            'actorCategoriesAtStart' => $this->actorBreakdown(
                $date,
                'category',
                6
            ),
        ];
    }

    private function actorBreakdown(
        Carbon $date,
        string $column,
        ?int $limit = null
    ) {
        $query = $this->actorsAt($date)
            ->select($column, DB::raw('COUNT(*) as total'))
            ->groupBy($column)
            ->orderByDesc('total');

        if ($limit !== null) {
            $query->limit($limit);
        }

        return $query->get();
    }

    /*
     * T2 — Social Interaction
     */

    private function socialInteraction(
        Carbon $startDate,
        Carbon $endDate
    ): array {
        $approvedEvents = Event::query()
            ->approved()
            ->whereBetween('occurred_at', [$startDate, $endDate]);

        $startedRelationships = $this->relationshipsInPeriod(
            'started_at',
            $startDate,
            $endDate
        );

        return [
            'eventsInPeriod' => (clone $approvedEvents)->count(),

            'eventActorsInPeriod' => $this->countEventActors(
                $startDate,
                $endDate
            ),

            'newRelationships' => (clone $startedRelationships)->count(),

            'endedRelationships' => $this->relationshipsInPeriod(
                'ended_at',
                $startDate,
                $endDate
            )->count(),

            'interactionTypes' => (clone $startedRelationships)
                ->select(
                    'relationship_type',
                    DB::raw('COUNT(*) as total')
                )
                ->groupBy('relationship_type')
                ->orderByDesc('total')
                ->get(),
        ];
    }

    private function countEventActors(
        Carbon $startDate,
        Carbon $endDate
    ): int {
        return DB::table('event_social_actor')
            ->join('events', 'events.id', '=', 'event_social_actor.event_id')
            ->where('events.status', Event::STATUS_APPROVED)
            ->whereBetween('events.occurred_at', [$startDate, $endDate])
            ->distinct()
            ->count('event_social_actor.social_actor_id');
    }

    /*
     * T3 — Structural Elaboration
     */

    private function structuralElaboration(
        Carbon $startDate,
        Carbon $endDate,
        array $t1,
        array $t2
    ): array {
        $actorsAtEnd = $this->actorsAt($endDate)->count();

        $relationshipsAtEnd = $this->activeRelationshipsAt($endDate)->count();

        $netActorChange = $actorsAtEnd - $t1['actorsAtStart'];

        $netRelationshipChange = $relationshipsAtEnd
            - $t1['relationshipsAtStart'];

        return [
            'actorsAtEnd' => $actorsAtEnd,

            'relationshipsAtEnd' => $relationshipsAtEnd,

            'newActorsInPeriod' => SocialActor::query()
                ->whereBetween('created_at', [$startDate, $endDate])
                ->count(),

            'netActorChange' => $netActorChange,

            'netRelationshipChange' => $netRelationshipChange,

            'mostConnectedActors' => $this->mostConnectedActors($endDate),

            'structuralInterpretation' => $this->interpretChange(
                $netRelationshipChange,
                $t2['eventsInPeriod'],
                $t2['newRelationships'],
                $t2['endedRelationships']
            ),
        ];
    }

    /*
     * Reusable Query Methods
     */

    private function actorsAt(Carbon $date): Builder
    {
        return SocialActor::query()
            ->where('created_at', '<=', $date);
    }

    private function activeRelationshipsAt(Carbon $date): Builder
    {
        return SocialRelationship::query()
            ->where(function ($query) use ($date) {
                $query->whereNull('started_at')
                    ->orWhereDate('started_at', '<=', $date->toDateString());
            })
            ->where(function ($query) use ($date) {
                $query->whereNull('ended_at')
                    ->orWhereDate('ended_at', '>=', $date->toDateString());
            });
    }

    private function relationshipsInPeriod(
        string $column,
        Carbon $startDate,
        Carbon $endDate
    ): Builder {
        return SocialRelationship::query()
            ->whereDate($column, '>=', $startDate->toDateString())
            ->whereDate($column, '<=', $endDate->toDateString());
    }

    /*
     * Most Connected Actors
     */

    private function mostConnectedActors(Carbon $date)
    {
        $relationships = $this->activeRelationshipsAt($date)
            ->get(['source_actor_id', 'target_actor_id']);

        $connectionCounts = $this->countActorConnections($relationships);

        if (empty($connectionCounts)) {
            return collect();
        }

        arsort($connectionCounts);

        $topActorIds = array_slice(
            array_keys($connectionCounts),
            0,
            5
        );

        return SocialActor::query()
            ->whereIn('id', $topActorIds)
            ->get(['id', 'name', 'actor_type', 'category'])
            ->map(function ($actor) use ($connectionCounts) {
                return [
                    'name' => $actor->name,
                    'actor_type' => $actor->actor_type,
                    'category' => $actor->category,
                    'connections' => (int) (
                        $connectionCounts[$actor->id] ?? 0
                    ),
                ];
            })
            ->sortByDesc('connections')
            ->values();
    }

    private function countActorConnections($relationships): array
    {
        $connectionCounts = [];

        foreach ($relationships as $relationship) {
            $sourceId = (int) $relationship->source_actor_id;
            $targetId = (int) $relationship->target_actor_id;

            $connectionCounts[$sourceId] =
                ($connectionCounts[$sourceId] ?? 0) + 1;

            $connectionCounts[$targetId] =
                ($connectionCounts[$targetId] ?? 0) + 1;
        }

        return $connectionCounts;
    }

    /*
     * Structural Interpretation
     */

    private function interpretChange(
        int $relationshipChange,
        int $events,
        int $newRelationships,
        int $endedRelationships
    ): array {
        if (
            $events === 0 &&
            $newRelationships === 0 &&
            $endedRelationships === 0
        ) {
            return [
                'title' => 'Belum cukup aktivitas untuk membaca perubahan',
                'description' => 'Tidak ditemukan event tervalidasi atau perubahan hubungan yang tercatat pada periode ini. Tambahkan data aktor, hubungan, dan event agar dinamika sosial dapat dibandingkan.',
                'tone' => 'neutral',
            ];
        }

        if ($relationshipChange > 0) {
            return [
                'title' => 'Struktur hubungan menunjukkan perluasan',
                'description' => "Jumlah hubungan aktif bertambah {$relationshipChange} dibandingkan awal periode. Terdapat {$newRelationships} hubungan baru dan {$endedRelationships} hubungan berakhir. Ini mengindikasikan perluasan jaringan pada data yang tercatat, bukan bukti sebab-akibat.",
                'tone' => 'positive',
            ];
        }

        if ($relationshipChange < 0) {
            return [
                'title' => 'Struktur hubungan mengalami penyusutan',
                'description' => 'Jumlah hubungan aktif berkurang '
                    . abs($relationshipChange)
                    . " dibandingkan awal periode. Terdapat {$newRelationships} hubungan baru dan {$endedRelationships} hubungan berakhir. Perlu peninjauan konteks sebelum mengambil keputusan.",
                'tone' => 'warning',
            ];
        }

        return [
            'title' => 'Jumlah hubungan aktif relatif stabil',
            'description' => "Jumlah hubungan aktif tidak berubah secara bersih. Selama periode ini tercatat {$newRelationships} hubungan baru dan {$endedRelationships} hubungan berakhir. Perubahan komposisi relasi tetap perlu diperhatikan.",
            'tone' => 'neutral',
        ];
    }
}