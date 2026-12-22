<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class CommunityLeaderDashboardController extends Controller
{
    public function index(Request $request)
    {
        $validated = $request->validate([
            'start_date' => ['nullable', 'date', 'before_or_equal:today'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date', 'before_or_equal:today'],
            'category_id' => ['nullable', 'integer', 'exists:event_classifications,id'],
            'region_id' => ['nullable', 'integer', 'exists:regions,id'],
        ]);

        $now = now();

        $startDate = !empty($validated['start_date'])
            ? Carbon::parse($validated['start_date'])->startOfDay()
            : $now->copy()->subDays(29)->startOfDay();

        $endDate = !empty($validated['end_date'])
            ? Carbon::parse($validated['end_date'])->endOfDay()
            : $now->copy()->endOfDay();

        $categoryId = $validated['category_id'] ?? null;
        $regionId = $validated['region_id'] ?? null;

        /*
         * Query utama: mengikuti semua filter aktif.
         */
        $applyFilters = function ($query) use ($categoryId, $regionId) {
            return $query
                ->when($categoryId, fn ($q) => $q->where('event_classification_id', $categoryId))
                ->when($regionId, fn ($q) => $q->where('region_id', $regionId));
        };

        $approvedEvents = $applyFilters(
            Event::query()->approved()
        )->whereBetween('occurred_at', [$startDate, $endDate]);

        $pendingEvents = $applyFilters(
            Event::query()->pending()
        )->whereBetween('occurred_at', [$startDate, $endDate]);

        $rejectedEvents = $applyFilters(
            Event::query()->where('status', Event::STATUS_REJECTED)
        )->whereBetween('occurred_at', [$startDate, $endDate]);

        $totalApproved = (clone $approvedEvents)->count();
        $totalPending = (clone $pendingEvents)->count();
        $totalRejected = (clone $rejectedEvents)->count();

        $totalRecorded = $totalApproved + $totalPending + $totalRejected;

        $approvedShare = $totalRecorded > 0
            ? round(($totalApproved / $totalRecorded) * 100, 1)
            : 0;

        /*
         * Perbandingan dengan periode sebelumnya
         * yang memiliki durasi sama.
         */
        $periodDays = $startDate->copy()->startOfDay()
            ->diffInDays($endDate->copy()->startOfDay()) + 1;

        $previousPeriodEnd = $startDate->copy()->subSecond();
        $previousPeriodStart = $startDate->copy()
            ->subDays($periodDays)
            ->startOfDay();

        $previousApprovedEvents = $applyFilters(
            Event::query()->approved()
        )->whereBetween('occurred_at', [
            $previousPeriodStart,
            $previousPeriodEnd,
        ]);

        $previousPeriodEvents = (clone $previousApprovedEvents)->count();

        $activityChange = $this->percentageChange(
            $previousPeriodEvents,
            $totalApproved
        );

        /*
         * Aktor sosial unik pada event yang disetujui.
         */
        $actorQuery = function ($from, $to) use ($categoryId, $regionId) {
            return DB::table('event_social_actor')
                ->join('events', 'events.id', '=', 'event_social_actor.event_id')
                ->where('events.status', Event::STATUS_APPROVED)
                ->whereBetween('events.occurred_at', [$from, $to])
                ->when(
                    $categoryId,
                    fn ($q) => $q->where('events.event_classification_id', $categoryId)
                )
                ->when(
                    $regionId,
                    fn ($q) => $q->where('events.region_id', $regionId)
                );
        };

        $totalActorsInApprovedEvents = $actorQuery($startDate, $endDate)
            ->distinct()
            ->count('event_social_actor.social_actor_id');

        $previousPeriodActors = $actorQuery(
            $previousPeriodStart,
            $previousPeriodEnd
        )->distinct()->count('event_social_actor.social_actor_id');

        $actorChange = $this->percentageChange(
            $previousPeriodActors,
            $totalActorsInApprovedEvents
        );

        /*
         * Tren aktivitas per bulan.
         */
        $monthlyRows = (clone $approvedEvents)
            ->whereNotNull('occurred_at')
            ->get(['occurred_at']);

        $monthlyCounts = $monthlyRows
            ->groupBy(fn ($event) => Carbon::parse($event->occurred_at)->format('Y-m'))
            ->map(fn ($events) => $events->count());

        $monthCursor = $startDate->copy()->startOfMonth();
        $lastMonth = $endDate->copy()->startOfMonth();
        $activityTrend = collect();

        while ($monthCursor->lte($lastMonth)) {
            $key = $monthCursor->format('Y-m');

            $activityTrend->push([
                'key' => $key,
                'label' => $monthCursor->translatedFormat('M Y'),
                'count' => (int) ($monthlyCounts[$key] ?? 0),
            ]);

            $monthCursor->addMonth();
        }

        $maxMonthlyCount = max(1, (int) $activityTrend->max('count'));
        $monthlyAverage = round($activityTrend->avg('count') ?? 0, 1);

        $peakMonth = $activityTrend->sortByDesc('count')->first();
        $peakMonth = $peakMonth && $peakMonth['count'] > 0
            ? $peakMonth
            : null;

        /*
         * Distribusi kategori.
         * Filter wilayah tetap diterapkan, tetapi filter kategori
         * sengaja dilepas agar kategori lain tetap bisa dipilih.
         */
        $categoryStats = DB::table('events')
            ->leftJoin(
                'event_classifications',
                'event_classifications.id',
                '=',
                'events.event_classification_id'
            )
            ->where('events.status', Event::STATUS_APPROVED)
            ->whereBetween('events.occurred_at', [$startDate, $endDate])
            ->when($regionId, fn ($q) => $q->where('events.region_id', $regionId))
            ->selectRaw("COALESCE(event_classifications.name, 'Belum dikategorikan') as name")
            ->selectRaw('events.event_classification_id as category_id')
            ->selectRaw('COUNT(events.id) as total')
            ->groupBy('event_classification_id', 'event_classifications.name')
            ->orderByDesc('total')
            ->get();

        $categoryTotal = max(1, (int) $categoryStats->sum('total'));

        $categoryStats->transform(function ($category) use ($categoryTotal) {
            $category->percentage = round(
                ($category->total / $categoryTotal) * 100,
                1
            );

            return $category;
        });

        /*
         * Ranking wilayah.
         * Filter kategori tetap diterapkan, tetapi filter wilayah
         * dilepas agar ranking tetap menampilkan wilayah lainnya.
         */
        $regionStats = DB::table('events')
            ->leftJoin('regions', 'regions.id', '=', 'events.region_id')
            ->where('events.status', Event::STATUS_APPROVED)
            ->whereBetween('events.occurred_at', [$startDate, $endDate])
            ->when($categoryId, fn ($q) => $q->where('events.event_classification_id', $categoryId))
            ->selectRaw("COALESCE(regions.name, 'Belum ditentukan') as name")
            ->selectRaw('events.region_id as region_id')
            ->selectRaw('COUNT(events.id) as total')
            ->groupBy('events.region_id', 'regions.name')
            ->orderByDesc('total')
            ->orderBy('name')
            ->limit(6)
            ->get();

        $regionTotal = max(1, (int) $regionStats->sum('total'));
        $maxRegionCount = max(1, (int) $regionStats->max('total'));

        $regionStats->transform(function ($region, $index) use ($regionTotal) {
            $region->rank = $index + 1;
            $region->percentage = round(
                ($region->total / $regionTotal) * 100,
                1
            );

            return $region;
        });

        $topRegion = $regionStats->first();
        $topCategory = $categoryStats->first();

        /*
         * Aktivitas terbaru mengikuti semua filter aktif.
         */
        $recentEvents = (clone $approvedEvents)
            ->with(['classification', 'region'])
            ->withCount('socialActors')
            ->orderByDesc('occurred_at')
            ->orderByDesc('created_at')
            ->limit(8)
            ->get();

        /*
         * Event yang melibatkan lebih dari satu aktor sosial.
         */
        $multiActorEventIds = DB::table('event_social_actor')
            ->select('event_id')
            ->groupBy('event_id')
            ->havingRaw('COUNT(social_actor_id) > 1');

        $eventsWithMultipleActors = (clone $approvedEvents)
            ->whereIn('id', $multiActorEventIds)
            ->count();

        $multiActorShare = $totalApproved > 0
            ? round(($eventsWithMultipleActors / $totalApproved) * 100, 1)
            : 0;

        /*
         * Data dropdown filter.
         */
        $categories = DB::table('event_classifications')
            ->orderBy('name')
            ->get(['id', 'name']);

        $regions = DB::table('regions')
            ->orderBy('name')
            ->get(['id', 'name']);

        /*
         * Insight otomatis.
         */
        $insights = [];

        if ($totalApproved === 0) {
            $insights[] = [
                'type' => 'info',
                'title' => 'Belum ada aktivitas',
                'description' => 'Tidak ditemukan aktivitas yang disetujui pada filter yang dipilih.',
            ];
        } else {
            if ($topCategory) {
                $insights[] = [
                    'type' => 'success',
                    'title' => 'Kategori paling dominan',
                    'description' => $topCategory->name .
                        ' menjadi kategori dengan aktivitas terbanyak, yaitu ' .
                        number_format($topCategory->total) .
                        ' event (' . $topCategory->percentage . '%).',
                ];
            }

            if ($topRegion) {
                $insights[] = [
                    'type' => 'info',
                    'title' => 'Wilayah paling aktif',
                    'description' => $topRegion->name .
                        ' mencatat ' . number_format($topRegion->total) .
                        ' event disetujui.',
                ];
            }

            $insights[] = [
                'type' => $activityChange['direction'],
                'title' => 'Perubahan aktivitas',
                'description' => $activityChange['label'] .
                    ($activityChange['value'] !== null
                        ? ' ' . $activityChange['value'] . '% dibandingkan periode sebelumnya.'
                        : ' dibandingkan periode sebelumnya.'),
            ];
        }

        return view('dashboard.leader', [
            'totalApproved' => $totalApproved,
            'totalPending' => $totalPending,
            'totalRejected' => $totalRejected,
            'totalRecorded' => $totalRecorded,
            'approvedShare' => $approvedShare,

            'totalActorsInApprovedEvents' => $totalActorsInApprovedEvents,

            'currentPeriodEvents' => $totalApproved,
            'previousPeriodEvents' => $previousPeriodEvents,
            'activityChange' => $activityChange,

            'currentPeriodActors' => $totalActorsInApprovedEvents,
            'previousPeriodActors' => $previousPeriodActors,
            'actorChange' => $actorChange,

            'activityTrend' => $activityTrend,
            'maxMonthlyCount' => $maxMonthlyCount,
            'monthlyAverage' => $monthlyAverage,
            'peakMonth' => $peakMonth,

            'categoryStats' => $categoryStats,
            'regionStats' => $regionStats,
            'maxRegionCount' => $maxRegionCount,
            'topRegion' => $topRegion,
            'topCategory' => $topCategory,

            'recentEvents' => $recentEvents,
            'eventsWithMultipleActors' => $eventsWithMultipleActors,
            'multiActorShare' => $multiActorShare,

            'categories' => $categories,
            'regions' => $regions,
            'insights' => $insights,

            'startDate' => $startDate->format('Y-m-d'),
            'endDate' => $endDate->format('Y-m-d'),
            'selectedCategory' => $categoryId,
            'selectedRegion' => $regionId,
        ]);
    }

    private function percentageChange(int $previous, int $current): array
    {
        if ($previous === 0) {
            return [
                'value' => null,
                'direction' => $current > 0 ? 'up' : 'same',
                'label' => $current > 0 ? 'Data baru' : 'Tidak berubah',
            ];
        }

        $change = (($current - $previous) / $previous) * 100;

        return [
            'value' => round(abs($change), 1),
            'direction' => $change > 0
                ? 'up'
                : ($change < 0 ? 'down' : 'same'),
            'label' => $change > 0
                ? 'Naik'
                : ($change < 0 ? 'Turun' : 'Tidak berubah'),
        ];
    }
}
    