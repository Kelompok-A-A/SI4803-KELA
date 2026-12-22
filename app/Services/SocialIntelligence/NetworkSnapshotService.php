<?php

namespace App\Services\SocialIntelligence;

use App\Models\SocialActor;
use App\Models\SocialNetworkSnapshot;
use App\Models\SocialNetworkSnapshotActor;
use App\Models\SocialNetworkSnapshotRelationship;
use App\Models\SocialRelationship;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class NetworkSnapshotService
{
    /**
     * Membuat snapshot kondisi jaringan pada tanggal tertentu.
     */
    public function createSnapshot(
        string $name,
        ?string $snapshotDate = null,
        ?string $notes = null,
        ?int $createdBy = null
    ): SocialNetworkSnapshot {
        return DB::transaction(function () use (
            $name,
            $snapshotDate,
            $notes,
            $createdBy
        ) {
            $capturedAt = now();

            $date = $snapshotDate
                ? Carbon::parse($snapshotDate)->toDateString()
                : $capturedAt->toDateString();

            // Hanya aktor yang sudah terdaftar pada tanggal snapshot.
            $actors = SocialActor::query()
                ->whereDate('created_at', '<=', $date)
                ->orderBy('id')
                ->get(['id']);

            $actorIds = $actors->pluck('id')->map(
                fn ($id) => (int) $id
            );

            // Ambil hubungan yang aktif pada tanggal snapshot.
            // Kedua aktor harus termasuk dalam struktur snapshot.
            $relationships = SocialRelationship::query()
                ->whereIn('source_actor_id', $actorIds)
                ->whereIn('target_actor_id', $actorIds)
                ->where(function ($query) use ($date) {
                    $query->whereNull('started_at')
                        ->orWhereDate('started_at', '<=', $date);
                })
                ->where(function ($query) use ($date) {
                    $query->whereNull('ended_at')
                        ->orWhereDate('ended_at', '>=', $date);
                })
                ->orderBy('id')
                ->get([
                    'id',
                    'source_actor_id',
                    'target_actor_id',
                    'relationship_type',
                    'current_status',
                    'started_at',
                    'ended_at',
                ]);

            $snapshot = SocialNetworkSnapshot::create([
                'name' => $name,
                'snapshot_date' => $date,
                'captured_at' => $capturedAt,
                'actor_count' => $actors->count(),
                'relationship_count' => $relationships->count(),
                'notes' => $notes,
                'created_by' => $createdBy,
            ]);

            // Simpan detail aktor.
            $actorRows = $actors->map(
                function ($actor) use ($snapshot, $capturedAt) {
                    return [
                        'snapshot_id' => $snapshot->id,
                        'social_actor_id' => $actor->id,
                        'created_at' => $capturedAt,
                        'updated_at' => $capturedAt,
                    ];
                }
            )->all();

            foreach (array_chunk($actorRows, 500) as $chunk) {
                SocialNetworkSnapshotActor::insert($chunk);
            }

            // Simpan detail hubungan.
            $relationshipRows = $relationships->map(
                function ($relationship) use ($snapshot, $capturedAt) {
                    return [
                        'snapshot_id' => $snapshot->id,
                        'social_relationship_id' => $relationship->id,
                        'source_actor_id' => $relationship->source_actor_id,
                        'target_actor_id' => $relationship->target_actor_id,
                        'relationship_type' => $relationship->relationship_type,
                        'current_status' => $relationship->current_status,
                        'started_at' => $relationship->started_at,
                        'ended_at' => $relationship->ended_at,
                        'created_at' => $capturedAt,
                        'updated_at' => $capturedAt,
                    ];
                }
            )->all();

            foreach (array_chunk($relationshipRows, 500) as $chunk) {
                SocialNetworkSnapshotRelationship::insert($chunk);
            }

            return $snapshot->loadCount([
                'actors',
                'relationships',
            ]);
        });
    }

    /**
     * Membandingkan dua snapshot jaringan.
     */
    public function compareSnapshots(
        int $firstSnapshotId,
        int $secondSnapshotId
    ): array {
        if ($firstSnapshotId === $secondSnapshotId) {
            throw ValidationException::withMessages([
                'snapshot' => 'Pilih dua snapshot yang berbeda.',
            ]);
        }

        $first = SocialNetworkSnapshot::query()
            ->with(['actors', 'relationships'])
            ->findOrFail($firstSnapshotId);

        $second = SocialNetworkSnapshot::query()
            ->with(['actors', 'relationships'])
            ->findOrFail($secondSnapshotId);

        // ---------------------------------------------------------
        // ACTOR COMPARISON
        // ---------------------------------------------------------

        $firstActorIds = $first->actors
            ->pluck('social_actor_id')
            ->map(fn ($id) => (int) $id);

        $secondActorIds = $second->actors
            ->pluck('social_actor_id')
            ->map(fn ($id) => (int) $id);

        $newActorIds = $secondActorIds
            ->diff($firstActorIds)
            ->values();

        $removedActorIds = $firstActorIds
            ->diff($secondActorIds)
            ->values();

        // ---------------------------------------------------------
        // RELATIONSHIP COMPARISON
        // ---------------------------------------------------------

        $firstRelationships = $first->relationships
            ->keyBy('social_relationship_id');

        $secondRelationships = $second->relationships
            ->keyBy('social_relationship_id');

        $firstRelationshipIds = $firstRelationships
            ->keys()
            ->map(fn ($id) => (int) $id);

        $secondRelationshipIds = $secondRelationships
            ->keys()
            ->map(fn ($id) => (int) $id);

        $newRelationshipIds = $secondRelationshipIds
            ->diff($firstRelationshipIds)
            ->values();

        $removedRelationshipIds = $firstRelationshipIds
            ->diff($secondRelationshipIds)
            ->values();

        // ---------------------------------------------------------
        // EXISTING RELATIONSHIP CHANGES
        // ---------------------------------------------------------

        $statusChanges = [];
        $typeChanges = [];
        $directionChanges = [];

        foreach ($firstRelationships as $relationshipId => $old) {
            $current = $secondRelationships->get($relationshipId);

            if (!$current) {
                continue;
            }

            $relationshipId = (int) $relationshipId;

            if ($old->current_status !== $current->current_status) {
                $statusChanges[] = [
                    'social_relationship_id' => $relationshipId,
                    'previous_status' => $old->current_status,
                    'new_status' => $current->current_status,
                ];
            }

            if ($old->relationship_type !== $current->relationship_type) {
                $typeChanges[] = [
                    'social_relationship_id' => $relationshipId,
                    'previous_type' => $old->relationship_type,
                    'new_type' => $current->relationship_type,
                ];
            }

            if (
                (int) $old->source_actor_id !== (int) $current->source_actor_id ||
                (int) $old->target_actor_id !== (int) $current->target_actor_id
            ) {
                $directionChanges[] = [
                    'social_relationship_id' => $relationshipId,
                    'previous_source_actor_id' => $old->source_actor_id,
                    'previous_target_actor_id' => $old->target_actor_id,
                    'new_source_actor_id' => $current->source_actor_id,
                    'new_target_actor_id' => $current->target_actor_id,
                ];
            }
        }

        // ---------------------------------------------------------
        // SUMMARY
        // ---------------------------------------------------------

        $actorDifference =
            (int) $second->actor_count - (int) $first->actor_count;

        $relationshipDifference =
            (int) $second->relationship_count -
            (int) $first->relationship_count;

        return [
            'first_snapshot' => $first,
            'second_snapshot' => $second,

            'summary' => [
                'actor_difference' => $actorDifference,
                'relationship_difference' => $relationshipDifference,

                'new_actor_count' => $newActorIds->count(),
                'removed_actor_count' => $removedActorIds->count(),

                'new_relationship_count' => $newRelationshipIds->count(),
                'removed_relationship_count' => $removedRelationshipIds->count(),

                'status_change_count' => count($statusChanges),
                'type_change_count' => count($typeChanges),
                'direction_change_count' => count($directionChanges),
            ],

            'new_actor_ids' => $newActorIds,
            'removed_actor_ids' => $removedActorIds,

            'new_relationship_ids' => $newRelationshipIds,
            'removed_relationship_ids' => $removedRelationshipIds,

            'status_changes' => $statusChanges,
            'type_changes' => $typeChanges,
            'direction_changes' => $directionChanges,
        ];
    }

    /**
     * Mengambil daftar snapshot terbaru.
     */
    public function getSnapshots(int $limit = 50)
    {
        $limit = max(1, min($limit, 100));

        return SocialNetworkSnapshot::query()
            ->with('creator')
            ->withCount([
                'actors',
                'relationships',
            ])
            ->orderByDesc('snapshot_date')
            ->orderByDesc('captured_at')
            ->limit($limit)
            ->get();
    }
}
