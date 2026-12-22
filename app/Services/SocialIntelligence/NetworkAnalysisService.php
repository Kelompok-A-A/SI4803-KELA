<?php

namespace App\Services\SocialIntelligence;

use App\Models\SocialActor;
use App\Models\SocialRelationship;

/**
 * Mengolah struktur jaringan sosial berdasarkan aktor dan relasi.
 *
 * Relasi dibaca sebagai koneksi dua arah untuk metrik konektivitas
 * dan identifikasi komponen jaringan.
 */
class NetworkAnalysisService
{
    /**
     * Menghasilkan metrik jaringan dan komponen terhubung.
     *
     * @return array<string, mixed>
     */
    public function analyze(): array
    {
        $actors = SocialActor::with('region')->get();

        $relationships = SocialRelationship::query()
            ->get([
                'id',
                'source_actor_id',
                'target_actor_id',
                'current_status',
            ]);

        $actorIds = $actors->pluck('id')->all();
        $degree = array_fill_keys($actorIds, 0);

        // Menghitung jumlah koneksi setiap aktor.
        foreach ($relationships as $relationship) {
            $sourceId = $relationship->source_actor_id;
            $targetId = $relationship->target_actor_id;

            if (array_key_exists($sourceId, $degree)) {
                $degree[$sourceId]++;
            }

            if (array_key_exists($targetId, $degree)) {
                $degree[$targetId]++;
            }
        }

        $socialNetworkActors = $actors->map(function ($actor) use ($degree) {
            $actor->connection_count = (int) ($degree[$actor->id] ?? 0);

            return $actor;
        })->sortByDesc('connection_count')->values();

        $mostConnectedActors = $socialNetworkActors
            ->filter(fn ($actor) => $actor->connection_count > 0)
            ->take(5)
            ->values();

        $totalActors = $actors->count();

        $isolatedActorCount = $socialNetworkActors
            ->where('connection_count', 0)
            ->count();

        $connectedActorCount = $totalActors - $isolatedActorCount;

        $networkCoverageRate = $totalActors > 0
            ? round(($connectedActorCount / $totalActors) * 100, 1)
            : 0;

        $maximumObservedDegree = (int) (
            $socialNetworkActors->max('connection_count') ?? 0
        );

        $averageDegree = $totalActors > 0
            ? round(($relationships->count() * 2) / $totalActors, 2)
            : 0;

        $socialNetworkFindings = [];

        if ($totalActors === 0) {
            $socialNetworkFindings[] =
                'Belum ada aktor untuk dianalisis dalam jaringan sosial.';
        } elseif ($relationships->isEmpty()) {
            $socialNetworkFindings[] =
                'Belum ada relasi tercatat. Semua aktor saat ini belum memiliki koneksi dalam data jaringan.';
        } else {
            $socialNetworkFindings[] = $connectedActorCount
                . ' dari ' . $totalActors
                . ' aktor memiliki setidaknya satu koneksi yang tercatat ('
                . $networkCoverageRate . '%).';

            $socialNetworkFindings[] =
                'Rata-rata koneksi per aktor adalah ' . $averageDegree
                . ', dihitung dari dua ujung setiap relasi dibagi jumlah aktor.';

            if ($isolatedActorCount > 0) {
                $socialNetworkFindings[] = $isolatedActorCount
                    . ' aktor belum memiliki relasi tercatat dan dapat ditinjau kelengkapan datanya.';
            }
        }

        // Membentuk adjacency list untuk analisis komponen jaringan.
        $adjacency = array_fill_keys($actorIds, []);

        foreach ($relationships as $relationship) {
            $sourceId = (int) $relationship->source_actor_id;
            $targetId = (int) $relationship->target_actor_id;

            if (
                $sourceId === $targetId
                || !array_key_exists($sourceId, $adjacency)
                || !array_key_exists($targetId, $adjacency)
            ) {
                continue;
            }

            $adjacency[$sourceId][$targetId] = true;
            $adjacency[$targetId][$sourceId] = true;
        }

        // Community Detection berbasis connected components menggunakan BFS.
        // Hasil ini bukan algoritma Louvain atau modularity-based clustering.
        $actorsById = $actors->keyBy('id');
        $visited = [];
        $detectedCommunities = [];

        foreach (array_keys($adjacency) as $actorId) {
            if (isset($visited[$actorId]) || empty($adjacency[$actorId])) {
                continue;
            }

            $queue = [$actorId];
            $visited[$actorId] = true;
            $memberIds = [];

            while (!empty($queue)) {
                $currentId = array_shift($queue);
                $memberIds[] = $currentId;

                foreach (array_keys($adjacency[$currentId]) as $neighborId) {
                    if (!isset($visited[$neighborId])) {
                        $visited[$neighborId] = true;
                        $queue[] = $neighborId;
                    }
                }
            }

            $memberActors = collect($memberIds)
                ->map(function ($id) use ($actorsById) {
                    $actor = $actorsById->get($id);

                    return $actor ? [
                        'id' => $actor->id,
                        'name' => $actor->name,
                        'type' => $actor->actor_type ?? 'Aktor',
                    ] : null;
                })
                ->filter()
                ->values();

            $memberNames = $memberActors->pluck('name');
            $communityEdges = [];

            foreach ($memberIds as $memberId) {
                foreach (array_keys($adjacency[$memberId]) as $neighborId) {
                    if (
                        $memberId < $neighborId
                        && in_array($neighborId, $memberIds, true)
                    ) {
                        $communityEdges[] = [
                            'source' => $memberId,
                            'target' => $neighborId,
                        ];
                    }
                }
            }

            $detectedCommunities[] = [
                'size' => count($memberIds),
                'actor_names' => $memberNames,
                'members' => $memberActors,
                'edges' => $communityEdges,
                'label' => $memberNames->take(3)->implode(', ')
                    . ($memberNames->count() > 3 ? ', dan lainnya' : ''),
            ];
        }

        usort(
            $detectedCommunities,
            fn ($a, $b) => $b['size'] <=> $a['size']
        );

        $communityCount = count($detectedCommunities);

        $largestCommunitySize = (int) (
            $detectedCommunities[0]['size'] ?? 0
        );

        $communityFindings = [];

        if ($communityCount === 0) {
            $communityFindings[] =
                'Belum ada komunitas terhubung yang dapat diidentifikasi dari relasi tercatat.';
        } else {
            $communityFindings[] = $communityCount
                . ' komponen jaringan terhubung teridentifikasi.';

            $communityFindings[] =
                'Komponen terbesar terdiri dari '
                . $largestCommunitySize . ' aktor.';

            if ($isolatedActorCount > 0) {
                $communityFindings[] = $isolatedActorCount
                    . ' aktor terisolasi tidak dimasukkan ke daftar komunitas terhubung.';
            }
        }

        return [
            'mostConnectedActors' => $mostConnectedActors,
            'isolatedActorCount' => $isolatedActorCount,
            'connectedActorCount' => $connectedActorCount,
            'networkCoverageRate' => $networkCoverageRate,
            'averageDegree' => $averageDegree,
            'maximumObservedDegree' => $maximumObservedDegree,
            'socialNetworkFindings' => $socialNetworkFindings,
            'detectedCommunities' => $detectedCommunities,
            'communityCount' => $communityCount,
            'largestCommunitySize' => $largestCommunitySize,
            'communityFindings' => $communityFindings,
        ];
    }
}
