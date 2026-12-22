<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\SocialActor;
use App\Models\SocialRelationship;
use App\Services\SocialIntelligence\NetworkSnapshotService;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class CommunityLeaderMorphogeneticController extends Controller
{
    protected NetworkSnapshotService $snapshotService;

    public function __construct(NetworkSnapshotService $snapshotService)
    {
        $this->snapshotService = $snapshotService;
    }

    public function index(Request $request)
    {
        $validated = $request->validate([
            'start_date' => ['nullable', 'date'],
            'end_date' => [
                'nullable',
                'date',
                'after_or_equal:start_date',
            ],
            'first_snapshot_id' => [
                'nullable',
                'integer',
                'different:second_snapshot_id',
                'exists:social_network_snapshots,id',
            ],
            'second_snapshot_id' => [
                'nullable',
                'integer',
                'exists:social_network_snapshots,id',
            ],
        ]);

        $startDate = isset($validated['start_date'])
            ? Carbon::parse($validated['start_date'])->startOfDay()
            : now()->copy()->subDays(29)->startOfDay();

        $endDate = isset($validated['end_date'])
            ? Carbon::parse($validated['end_date'])->endOfDay()
            : now()->endOfDay();

        /*
        |--------------------------------------------------------------------------
        | SNAPSHOT COMPARISON
        |--------------------------------------------------------------------------
        */

        $snapshots = $this->snapshotService->getSnapshots(100);

        $snapshotComparison = null;

        if (
            !empty($validated['first_snapshot_id']) &&
            !empty($validated['second_snapshot_id'])
        ) {
            $snapshotComparison = $this->snapshotService->compareSnapshots(
                (int) $validated['first_snapshot_id'],
                (int) $validated['second_snapshot_id']
            );
        }

        /*
        |--------------------------------------------------------------------------
        | T1 - STRUCTURAL CONDITIONING
        |--------------------------------------------------------------------------
        */

        $actorsAtStartQuery = SocialActor::query()
            ->where('created_at', '<=', $startDate);

        $actorsAtStart = (clone $actorsAtStartQuery)->count();

        $relationshipsAtStartQuery = $this->activeRelationshipsAt($startDate);

        $relationshipsAtStart = (clone $relationshipsAtStartQuery)->count();

        $actorTypesAtStart = (clone $actorsAtStartQuery)
            ->select('actor_type', DB::raw('COUNT(*) as total'))
            ->groupBy('actor_type')
            ->orderByDesc('total')
            ->get();

        $actorCategoriesAtStart = (clone $actorsAtStartQuery)
            ->select('category', DB::raw('COUNT(*) as total'))
            ->groupBy('category')
            ->orderByDesc('total')
            ->limit(6)
            ->get();

        /*
        |--------------------------------------------------------------------------
        | T2 - SOCIAL INTERACTION
        |--------------------------------------------------------------------------
        */

        $eventsInPeriod = Event::query()
            ->approved()
            ->whereBetween('occurred_at', [$startDate, $endDate])
            ->count();

        $eventActorsInPeriod = DB::table('event_social_actor')
            ->join(
                'events',
                'events.id',
                '=',
                'event_social_actor.event_id'
            )
            ->where('events.status', Event::STATUS_APPROVED)
            ->whereBetween('events.occurred_at', [$startDate, $endDate])
            ->distinct()
            ->count('event_social_actor.social_actor_id');

        $newActorsInPeriod = SocialActor::query()
            ->whereBetween('created_at', [$startDate, $endDate])
            ->count();

        $newRelationships = SocialRelationship::query()
            ->whereDate('started_at', '>=', $startDate->toDateString())
            ->whereDate('started_at', '<=', $endDate->toDateString())
            ->count();

        $endedRelationships = SocialRelationship::query()
            ->whereDate('ended_at', '>=', $startDate->toDateString())
            ->whereDate('ended_at', '<=', $endDate->toDateString())
            ->count();

        $interactionTypes = SocialRelationship::query()
            ->whereDate('started_at', '>=', $startDate->toDateString())
            ->whereDate('started_at', '<=', $endDate->toDateString())
            ->select('relationship_type', DB::raw('COUNT(*) as total'))
            ->groupBy('relationship_type')
            ->orderByDesc('total')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | T3 - STRUCTURAL ELABORATION
        |--------------------------------------------------------------------------
        */

        $actorsAtEnd = SocialActor::query()
            ->where('created_at', '<=', $endDate)
            ->count();

        $relationshipsAtEnd = $this->activeRelationshipsAt($endDate)
            ->count();

        $netActorChange = $actorsAtEnd - $actorsAtStart;

        $netRelationshipChange =
            $relationshipsAtEnd - $relationshipsAtStart;

        /*
        |--------------------------------------------------------------------------
        | NETWORK ANALYSIS
        |--------------------------------------------------------------------------
        */

        $networkAnalysis = $this->analyzeNetwork(
            $endDate,
            $actorsAtEnd,
            $relationshipsAtEnd
        );

        /*
        |--------------------------------------------------------------------------
        | STRUCTURAL INTERPRETATION
        |--------------------------------------------------------------------------
        */

        $structuralInterpretation = $this->interpretChange(
            $netActorChange,
            $netRelationshipChange,
            $eventsInPeriod,
            $newRelationships,
            $endedRelationships,
            $networkAnalysis
        );

        /*
        |--------------------------------------------------------------------------
        | SNAPSHOT INSIGHT
        |--------------------------------------------------------------------------
        */

        $snapshotInsight = $snapshotComparison
            ? $this->interpretSnapshotComparison($snapshotComparison)
            : null;

        return view('dashboard.morphogenetic', [
            'startDate' => $startDate,
            'endDate' => $endDate,

            // T1
            'actorsAtStart' => $actorsAtStart,
            'relationshipsAtStart' => $relationshipsAtStart,
            'actorTypesAtStart' => $actorTypesAtStart,
            'actorCategoriesAtStart' => $actorCategoriesAtStart,

            // T2
            'eventsInPeriod' => $eventsInPeriod,
            'eventActorsInPeriod' => $eventActorsInPeriod,
            'newActorsInPeriod' => $newActorsInPeriod,
            'newRelationships' => $newRelationships,
            'endedRelationships' => $endedRelationships,
            'interactionTypes' => $interactionTypes,

            // T3
            'actorsAtEnd' => $actorsAtEnd,
            'relationshipsAtEnd' => $relationshipsAtEnd,
            'netActorChange' => $netActorChange,
            'netRelationshipChange' => $netRelationshipChange,

            // Network
            'networkAnalysis' => $networkAnalysis,

            // Snapshot
            'snapshots' => $snapshots,
            'snapshotComparison' => $snapshotComparison,
            'snapshotInsight' => $snapshotInsight,

            // Interpretation
            'structuralInterpretation' => $structuralInterpretation,
        ]);
    }

    /**
     * Mendapatkan hubungan yang aktif pada tanggal tertentu.
     */
    private function activeRelationshipsAt(Carbon $date)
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

    /**
     * Menghitung indikator jaringan sosial.
     */
    private function analyzeNetwork(
        Carbon $date,
        int $actorCount,
        int $relationshipCount
    ): array {
        $actors = SocialActor::query()
            ->where('created_at', '<=', $date)
            ->get(['id', 'name', 'actor_type', 'category']);

        $relationships = $this->activeRelationshipsAt($date)
            ->get(['source_actor_id', 'target_actor_id']);

        $inDegree = [];
        $outDegree = [];

        foreach ($actors as $actor) {
            $inDegree[$actor->id] = 0;
            $outDegree[$actor->id] = 0;
        }

        $validRelationshipCount = 0;

        foreach ($relationships as $relationship) {
            $sourceId = (int) $relationship->source_actor_id;
            $targetId = (int) $relationship->target_actor_id;

            if (
                !array_key_exists($sourceId, $outDegree) ||
                !array_key_exists($targetId, $inDegree)
            ) {
                continue;
            }

            $outDegree[$sourceId]++;
            $inDegree[$targetId]++;
            $validRelationshipCount++;
        }

        $actorMetrics = [];

        foreach ($actors as $actor) {
            $incoming = $inDegree[$actor->id] ?? 0;
            $outgoing = $outDegree[$actor->id] ?? 0;

            $actorMetrics[] = [
                'id' => $actor->id,
                'name' => $actor->name,
                'actor_type' => $actor->actor_type,
                'category' => $actor->category,
                'in_degree' => $incoming,
                'out_degree' => $outgoing,
                'total_degree' => $incoming + $outgoing,
            ];
        }

        $mostConnectedActors = collect($actorMetrics)
            ->filter(fn ($actor) => $actor['total_degree'] > 0)
            ->sortByDesc('total_degree')
            ->take(10)
            ->values();

        $isolatedActors = collect($actorMetrics)
            ->filter(fn ($actor) => $actor['total_degree'] === 0)
            ->values();

        $possibleRelationships = $actorCount > 1
            ? $actorCount * ($actorCount - 1)
            : 0;

        $density = $possibleRelationships > 0
            ? ($validRelationshipCount / $possibleRelationships) * 100
            : 0;

        return [
            'actor_count' => $actorCount,
            'relationship_count' => $relationshipCount,
            'valid_relationship_count' => $validRelationshipCount,
            'density' => round($density, 2),
            'isolated_count' => $isolatedActors->count(),
            'isolated_actors' => $isolatedActors,
            'most_connected_actors' => $mostConnectedActors,
            'average_degree' => $actorCount > 0
                ? round(($validRelationshipCount * 2) / $actorCount, 2)
                : 0,
        ];
    }

    /**
     * Menginterpretasikan perubahan dari dua snapshot.
     */
    private function interpretSnapshotComparison(array $comparison): array
    {
        $summary = $comparison['summary'];

        $actorChange = $summary['actor_difference'];
        $relationshipChange = $summary['relationship_difference'];

        if ($relationshipChange > 0) {
            $title = 'Jaringan mengalami perluasan';
            $description = 'Jumlah hubungan pada snapshot kedua lebih banyak dibandingkan snapshot pertama.';
        } elseif ($relationshipChange < 0) {
            $title = 'Jaringan mengalami penyusutan';
            $description = 'Jumlah hubungan pada snapshot kedua lebih sedikit dibandingkan snapshot pertama.';
        } else {
            $title = 'Jumlah hubungan relatif stabil';
            $description = 'Jumlah hubungan pada kedua snapshot sama, tetapi komposisi hubungan masih dapat mengalami perubahan.';
        }

        return [
            'title' => $title,
            'description' => $description,
            'actor_change' => $actorChange,
            'relationship_change' => $relationshipChange,
            'new_actors' => $summary['new_actor_count'],
            'removed_actors' => $summary['removed_actor_count'],
            'new_relationships' => $summary['new_relationship_count'],
            'removed_relationships' => $summary['removed_relationship_count'],
            'status_changes' => $summary['status_change_count'],
            'type_changes' => $summary['type_change_count'],
            'direction_changes' => $summary['direction_change_count'],
        ];
    }

    /**
     * Interpretasi perubahan sosial berbasis periode.
     */
    private function interpretChange(
        int $actorChange,
        int $relationshipChange,
        int $events,
        int $newRelationships,
        int $endedRelationships,
        array $network
    ): array {
        if (
            $events === 0 &&
            $newRelationships === 0 &&
            $endedRelationships === 0 &&
            $actorChange === 0
        ) {
            return [
                'title' => 'Aktivitas perubahan belum teridentifikasi',
                'description' => 'Belum ditemukan aktivitas event atau perubahan aktor dan hubungan yang tercatat selama periode ini.',
                'tone' => 'neutral',
            ];
        }

        if ($relationshipChange > 0) {
            $title = 'Struktur hubungan menunjukkan perluasan';

            $description =
                "Hubungan aktif bertambah sebanyak {$relationshipChange}. "
                . "Terdapat {$newRelationships} hubungan baru dan "
                . "{$endedRelationships} hubungan berakhir.";
        } elseif ($relationshipChange < 0) {
            $title = 'Struktur hubungan menunjukkan penyusutan';

            $description =
                'Hubungan aktif berkurang sebanyak '
                . abs($relationshipChange)
                . ". Terdapat {$newRelationships} hubungan baru dan "
                . "{$endedRelationships} hubungan berakhir.";
        } else {
            $title = 'Jumlah hubungan aktif relatif stabil';

            $description =
                "Jumlah hubungan aktif tidak berubah secara bersih. "
                . "Tercatat {$newRelationships} hubungan baru dan "
                . "{$endedRelationships} hubungan berakhir.";
        }

        $description .=
            " Jumlah aktor berubah sebanyak {$actorChange}. "
            . "Terdapat {$network['isolated_count']} aktor tanpa hubungan tercatat.";

        return [
            'title' => $title,
            'description' => $description,
            'tone' => 'neutral',
        ];
    }
}
