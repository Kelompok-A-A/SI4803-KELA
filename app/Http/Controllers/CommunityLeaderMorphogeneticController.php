<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\SocialActor;
use App\Models\SocialRelationship;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class CommunityLeaderMorphogeneticController extends Controller
{
    public function index(Request $request)
    {
        $validated = $request->validate([
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
        ]);

        $startDate = isset($validated['start_date'])
            ? Carbon::parse($validated['start_date'])->startOfDay()
            : now()->copy()->subDays(29)->startOfDay();

        $endDate = isset($validated['end_date'])
            ? Carbon::parse($validated['end_date'])->endOfDay()
            : now()->endOfDay();

        /*
         * T1 — Structural Conditioning
         * Snapshot kondisi aktor dan relasi yang sudah ada pada awal periode.
         */
        $actorsAtStart = SocialActor::query()
            ->where('created_at', '<=', $startDate)
            ->count();

        $relationshipsAtStart = $this->activeRelationshipsAt($startDate)->count();

        $actorTypesAtStart = SocialActor::query()
            ->where('created_at', '<=', $startDate)
            ->select('actor_type', DB::raw('COUNT(*) as total'))
            ->groupBy('actor_type')
            ->orderByDesc('total')
            ->get();

        $actorCategoriesAtStart = SocialActor::query()
            ->where('created_at', '<=', $startDate)
            ->select('category', DB::raw('COUNT(*) as total'))
            ->groupBy('category')
            ->orderByDesc('total')
            ->limit(6)
            ->get();

        /*
         * T2 — Social Interaction
         * Aktivitas event yang telah disetujui dan relasi yang mulai/berakhir
         * di dalam periode yang dipilih.
         */
        $approvedEventsInPeriod = Event::query()
            ->approved()
            ->whereBetween('occurred_at', [$startDate, $endDate]);

        $eventsInPeriod = (clone $approvedEventsInPeriod)->count();

        $eventActorsInPeriod = DB::table('event_social_actor')
            ->join('events', 'events.id', '=', 'event_social_actor.event_id')
            ->where('events.status', Event::STATUS_APPROVED)
            ->whereBetween('events.occurred_at', [$startDate, $endDate])
            ->distinct()
            ->count('event_social_actor.social_actor_id');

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
         * T3 — Structural Elaboration
         * Bandingkan snapshot struktur di awal dan akhir periode.
         */
        $actorsAtEnd = SocialActor::query()
            ->where('created_at', '<=', $endDate)
            ->count();

        $relationshipsAtEnd = $this->activeRelationshipsAt($endDate)->count();

        $newActorsInPeriod = SocialActor::query()
            ->whereBetween('created_at', [$startDate, $endDate])
            ->count();

        $netActorChange = $actorsAtEnd - $actorsAtStart;
        $netRelationshipChange = $relationshipsAtEnd - $relationshipsAtStart;

        $mostConnectedActors = $this->mostConnectedActors($endDate);

        $structuralInterpretation = $this->interpretChange(
            $netActorChange,
            $netRelationshipChange,
            $eventsInPeriod,
            $newRelationships,
            $endedRelationships
        );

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
            'newRelationships' => $newRelationships,
            'endedRelationships' => $endedRelationships,
            'interactionTypes' => $interactionTypes,

            // T3
            'actorsAtEnd' => $actorsAtEnd,
            'relationshipsAtEnd' => $relationshipsAtEnd,
            'newActorsInPeriod' => $newActorsInPeriod,
            'netActorChange' => $netActorChange,
            'netRelationshipChange' => $netRelationshipChange,
            'mostConnectedActors' => $mostConnectedActors,
            'structuralInterpretation' => $structuralInterpretation,
        ]);
    }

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

    private function mostConnectedActors(Carbon $date)
    {
        $relationships = $this->activeRelationshipsAt($date)
            ->get(['source_actor_id', 'target_actor_id']);

        $connectionCounts = [];

        foreach ($relationships as $relationship) {
            $sourceId = (int) $relationship->source_actor_id;
            $targetId = (int) $relationship->target_actor_id;

            $connectionCounts[$sourceId] = ($connectionCounts[$sourceId] ?? 0) + 1;
            $connectionCounts[$targetId] = ($connectionCounts[$targetId] ?? 0) + 1;
        }

        arsort($connectionCounts);
        $topActorIds = array_slice(array_keys($connectionCounts), 0, 5);

        if (empty($topActorIds)) {
            return collect();
        }

        return SocialActor::query()
            ->whereIn('id', $topActorIds)
            ->get(['id', 'name', 'actor_type', 'category'])
            ->map(function ($actor) use ($connectionCounts) {
                return [
                    'name' => $actor->name,
                    'actor_type' => $actor->actor_type,
                    'category' => $actor->category,
                    'connections' => (int) ($connectionCounts[$actor->id] ?? 0),
                ];
            })
            ->sortByDesc('connections')
            ->values();
    }

    private function interpretChange(
        int $actorChange,
        int $relationshipChange,
        int $events,
        int $newRelationships,
        int $endedRelationships
    ): array {
        if ($events === 0 && $newRelationships === 0 && $endedRelationships === 0) {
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
                'description' => 'Jumlah hubungan aktif berkurang ' . abs($relationshipChange) . " dibandingkan awal periode. Terdapat {$newRelationships} hubungan baru dan {$endedRelationships} hubungan berakhir. Perlu peninjauan konteks sebelum mengambil keputusan.",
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
