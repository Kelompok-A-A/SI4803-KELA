<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\TrendReportExport;

class TrendReportController extends Controller
{
    /**
     * Mengambil seluruh data laporan tren.
     * Hanya kegiatan yang sudah disetujui analis.
     */
    private function getReportData(): array
    {
        $events = Event::query()
            ->approved()
            ->with([
                'region',
                'classification',
                'socialGroups',
            ])
            ->orderByDesc('occurred_at')
            ->get();

        // 1. Ringkasan aktivitas
        $totalActivities = $events->count();

        $totalRegions = $events
            ->pluck('region_id')
            ->filter()
            ->unique()
            ->count();

        $totalGroups = $events
            ->flatMap(fn ($event) => $event->socialGroups)
            ->unique('id')
            ->count();

        // 2. Data peta sebaran kegiatan
        $mapEvents = $events
            ->filter(fn ($event) =>
                $event->latitude !== null &&
                $event->longitude !== null
            )
            ->values();

        // 3. Statistik wilayah teraktif
        $regionStats = DB::table('events')
            ->leftJoin(
                'regions',
                'regions.id',
                '=',
                'events.region_id'
            )
            ->where('events.status', Event::STATUS_APPROVED)
            ->selectRaw(
                "COALESCE(regions.name, 'Belum ditentukan') as region_name"
            )
            ->selectRaw('COUNT(events.id) as total')
            ->groupBy('regions.name')
            ->orderByDesc('total')
            ->get();

        // 4. Grafik tren kegiatan bulanan
        $monthlyCounts = $events
            ->filter(fn ($event) => $event->occurred_at !== null)
            ->groupBy(fn ($event) =>
                $event->occurred_at->format('Y-m')
            )
            ->map(fn ($items) => $items->count());

        $activityTrend = collect(range(11, 0))
            ->map(function ($offset) use ($monthlyCounts) {
                $month = now()->subMonths($offset);
                $key = $month->format('Y-m');

                return [
                    'month' => $month->translatedFormat('M Y'),
                    'total' => (int) ($monthlyCounts[$key] ?? 0),
                ];
            })
            ->values();

        // 5. Daftar kelompok penggerak
        $groupStats = DB::table('social_groups')
            ->join(
                'event_social_group',
                'social_groups.id',
                '=',
                'event_social_group.social_group_id'
            )
            ->join(
                'events',
                'events.id',
                '=',
                'event_social_group.event_id'
            )
            ->where('events.status', Event::STATUS_APPROVED)
            ->select(
                'social_groups.id',
                'social_groups.name',
                'social_groups.group_type',
                'social_groups.address'
            )
            ->selectRaw('COUNT(DISTINCT events.id) as total_activities')
            ->groupBy(
                'social_groups.id',
                'social_groups.name',
                'social_groups.group_type',
                'social_groups.address'
            )
            ->orderByDesc('total_activities')
            ->get();

        // 6. Kesimpulan analisis
        $mostActiveRegion = $regionStats->first();
        $mostActiveGroup = $groupStats->first();

        $conclusion = $totalActivities === 0
            ? 'Belum terdapat kegiatan yang disetujui untuk dianalisis.'
            : "Terdapat {$totalActivities} kegiatan yang telah disetujui. "
                . "Kegiatan tersebar di {$totalRegions} wilayah "
                . "dan melibatkan {$totalGroups} kelompok penggerak.";

        if ($mostActiveRegion) {
            $conclusion .= " Wilayah dengan aktivitas tertinggi adalah "
                . $mostActiveRegion->region_name
                . " dengan {$mostActiveRegion->total} kegiatan.";
        }

        if ($mostActiveGroup) {
            $conclusion .= " Kelompok yang paling banyak terlibat adalah "
                . $mostActiveGroup->name
                . " dengan {$mostActiveGroup->total_activities} kegiatan.";
        }

        return [
            'generatedAt' => now(),
            'totalActivities' => $totalActivities,
            'totalRegions' => $totalRegions,
            'totalGroups' => $totalGroups,
            'events' => $events,
            'mapEvents' => $mapEvents,
            'regionStats' => $regionStats,
            'activityTrend' => $activityTrend,
            'groupStats' => $groupStats,
            'conclusion' => $conclusion,
        ];
    }

    /**
     * Menampilkan halaman utama laporan tren kegiatan.
     */
    public function index()
    {
        $data = $this->getReportData();

        return view('leader.trend-report', $data);
    }

    /**
     * Download laporan dalam format PDF.
     */
    public function downloadPdf()
    {
        $data = $this->getReportData();

        $pdf = Pdf::loadView(
            'reports.trend-report-pdf',
            $data
        )->setPaper('a4', 'landscape');

        return $pdf->download('laporan-tren-kegiatan.pdf');
    }

    /**
     * Download laporan dalam format Excel.
     */
    public function downloadExcel()
    {
        $data = $this->getReportData();

        return Excel::download(
            new TrendReportExport($data),
            'laporan-tren-kegiatan.xlsx'
        );
    }
}