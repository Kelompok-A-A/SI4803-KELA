<?php

namespace App\Http\Controllers;

use App\Http\Requests\MorphogeneticPeriodRequest;
use App\Models\SocialActor;
use App\Models\SocialRelationship;
use App\Services\Morphogenetic\MorphogeneticAnalysisService;
use App\Services\SocialIntelligence\NetworkSnapshotService;
use Illuminate\Support\Carbon;

class CommunityLeaderMorphogeneticController extends Controller
{
    protected NetworkSnapshotService $snapshotService;

    protected MorphogeneticAnalysisService $analysis;

    public function __construct(
        NetworkSnapshotService $snapshotService,
        MorphogeneticAnalysisService $analysis
    ) {
        $this->snapshotService = $snapshotService;
        $this->analysis = $analysis;
    }

    public function index(MorphogeneticPeriodRequest $request)
    {
        $validated = $request->validate([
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

        $startDate = $request->startDate();
        $endDate = $request->endDate();

        // Analisis morfogenetik T1, T2, dan T3
        $analysisData = $this->analysis->analyze(
            $startDate,
            $endDate
        );

        // Network Snapshot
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

        // Analisis jaringan sosial
        $networkAnalysis = $this->analyzeNetwork(
            $endDate,
            $analysisData['actorsAtEnd'],
            $analysisData['relationshipsAtEnd']
        );

        // Interpretasi perbandingan snapshot
        $snapshotInsight = $snapshotComparison
            ? $this->interpretSnapshotComparison($snapshotComparison)
            : null;

        return view('dashboard.morphogenetic', array_merge(
            $analysisData,
            [
                'startDate' => $startDate,
                'endDate' => $endDate,
                'networkAnalysis' => $networkAnalysis,
                'snapshots' => $snapshots,
                'snapshotComparison' => $snapshotComparison,
                'snapshotInsight' => $snapshotInsight,
            ]
        ));
    }

    /**
     * Mendapatkan hubungan yang aktif pada tanggal tertentu.
     */
    private function activeRelationshipsAt(Carbon $date)
    {
        return SocialRelationship::query()
            ->where(function ($query) use ($date) {
                $query->whereNull('started_at')
                    ->orWhereDate(
                        'started_at',
                        '<=',
                        $date->toDateString()
                    );
            })
            ->where(function ($query) use ($date) {
                $query->whereNull('ended_at')
                    ->orWhereDate(
                        'ended_at',
                        '>=',
                        $date->toDateString()
                    );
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
                ? round(
                    ($validRelationshipCount * 2) / $actorCount,
                    2
                )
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
}
