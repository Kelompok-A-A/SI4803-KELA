<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class CommunityLeaderDashboardController extends Controller
{
    public function index()
    {
        $now = now();
        $currentPeriodStart = $now->copy()->subDays(29)->startOfDay();
        $previousPeriodStart = $now->copy()->subDays(59)->startOfDay();
        $previousPeriodEnd = $currentPeriodStart->copy()->subSecond();

        // Semua ringkasan aktivitas yang ditampilkan sebagai data sosial
        // hanya menggunakan event yang telah disetujui oleh analis.
        $approvedEvents = Event::query()->approved();

        $totalApproved = (clone $approvedEvents)->count();
        $totalPending = Event::pending()->count();
        $totalRejected = Event::query()
            ->where('status', Event::STATUS_REJECTED)
            ->count();

        $currentPeriodEvents = (clone $approvedEvents)
            ->where('occurred_at', '>=', $currentPeriodStart)
            ->count();

        $previousPeriodEvents = (clone $approvedEvents)
            ->whereBetween('occurred_at', [$previousPeriodStart, $previousPeriodEnd])
            ->count();

        $activityChange = $this->percentageChange(
            $previousPeriodEvents,
            $currentPeriodEvents
        );

        // Jumlah aktor unik yang terhubung ke event approved.
        $totalActorsInApprovedEvents = DB::table('event_social_actor')
            ->join('events', 'events.id', '=', 'event_social_actor.event_id')
            ->where('events.status', Event::STATUS_APPROVED)
            ->distinct()
            ->count('event_social_actor.social_actor_id');

        $currentPeriodActors = DB::table('event_social_actor')
            ->join('events', 'events.id', '=', 'event_social_actor.event_id')
            ->where('events.status', Event::STATUS_APPROVED)
            ->where('events.occurred_at', '>=', $currentPeriodStart)
            ->distinct()
            ->count('event_social_actor.social_actor_id');

        $previousPeriodActors = DB::table('event_social_actor')
            ->join('events', 'events.id', '=', 'event_social_actor.event_id')
            ->where('events.status', Event::STATUS_APPROVED)
            ->whereBetween('events.occurred_at', [$previousPeriodStart, $previousPeriodEnd])
            ->distinct()
            ->count('event_social_actor.social_actor_id');

        $actorChange = $this->percentageChange(
            $previousPeriodActors,
            $currentPeriodActors
        );

        // Tren aktivitas selama enam bulan terakhir.
        $monthStart = $now->copy()->subMonths(5)->startOfMonth();
        $monthlyEventRows = (clone $approvedEvents)
            ->whereNotNull('occurred_at')
            ->where('occurred_at', '>=', $monthStart)
            ->get(['occurred_at']);

        $monthlyCounts = $monthlyEventRows
            ->groupBy(fn ($event) => Carbon::parse($event->occurred_at)->format('Y-m'))
            ->map(fn ($events) => $events->count());

        $activityTrend = collect(range(0, 5))->map(function ($offset) use ($now, $monthlyCounts) {
            $month = $now->copy()->subMonths(5 - $offset);
            $key = $month->format('Y-m');

            return [
                'label' => $month->translatedFormat('M Y'),
                'count' => (int) ($monthlyCounts[$key] ?? 0),
            ];
        });

        $maxMonthlyCount = max(1, (int) $activityTrend->max('count'));

        // Distribusi event approved berdasarkan klasifikasi.
        $categoryStats = DB::table('events')
            ->leftJoin(
                'event_classifications',
                'event_classifications.id',
                '=',
                'events.event_classification_id'
            )
            ->where('events.status', Event::STATUS_APPROVED)
            ->selectRaw("COALESCE(event_classifications.name, 'Belum dikategorikan') as name")
            ->selectRaw('COUNT(events.id) as total')
            ->groupBy('event_classifications.name')
            ->orderByDesc('total')
            ->get();

        // Distribusi event approved berdasarkan wilayah.
        $regionStats = DB::table('events')
            ->leftJoin('regions', 'regions.id', '=', 'events.region_id')
            ->where('events.status', Event::STATUS_APPROVED)
            ->selectRaw("COALESCE(regions.name, 'Belum ditentukan') as name")
            ->selectRaw('COUNT(events.id) as total')
            ->groupBy('regions.name')
            ->orderByDesc('total')
            ->limit(6)
            ->get();

        $maxRegionCount = max(1, (int) $regionStats->max('total'));

        $recentEvents = Event::query()
            ->approved()
            ->with(['classification', 'region'])
            ->withCount('socialActors')
            ->orderByDesc('occurred_at')
            ->orderByDesc('created_at')
            ->limit(8)
            ->get();

        $eventsWithMultipleActors = (clone $approvedEvents)
            ->whereHas('socialActors', function ($query) {
                // Relasi tetap dipakai untuk memastikan event memiliki aktor.
            })
            ->withCount('socialActors')
            ->get()
            ->where('social_actors_count', '>', 1)
            ->count();

        return view('dashboard.leader', [
            'totalApproved' => $totalApproved,
            'totalPending' => $totalPending,
            'totalRejected' => $totalRejected,
            'totalActorsInApprovedEvents' => $totalActorsInApprovedEvents,
            'currentPeriodEvents' => $currentPeriodEvents,
            'activityChange' => $activityChange,
            'currentPeriodActors' => $currentPeriodActors,
            'actorChange' => $actorChange,
            'activityTrend' => $activityTrend,
            'maxMonthlyCount' => $maxMonthlyCount,
            'categoryStats' => $categoryStats,
            'regionStats' => $regionStats,
            'maxRegionCount' => $maxRegionCount,
            'recentEvents' => $recentEvents,
            'eventsWithMultipleActors' => $eventsWithMultipleActors,
        ]);
    }

    private function percentageChange(int $previous, int $current): array
    {
        if ($previous === 0) {
            return [
                'value' => $current > 0 ? 100 : 0,
                'direction' => $current > 0 ? 'up' : 'same',
                'label' => $current > 0 ? 'Naik' : 'Tidak berubah',
            ];
        }

        $change = (($current - $previous) / $previous) * 100;

        return [
            'value' => round(abs($change), 1),
            'direction' => $change > 0 ? 'up' : ($change < 0 ? 'down' : 'same'),
            'label' => $change > 0 ? 'Naik' : ($change < 0 ? 'Turun' : 'Tidak berubah'),
        ];
    }
}
