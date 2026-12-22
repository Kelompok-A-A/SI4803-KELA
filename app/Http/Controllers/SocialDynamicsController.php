<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Region;
use App\Models\SocialActivity;
use App\Models\SocialActor;
use App\Models\SocialRelationship;
use App\Models\SocialRelationshipHistory;
use App\Services\SocialIntelligence\DataQualityService;
use App\Services\SocialIntelligence\NetworkAnalysisService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class SocialDynamicsController extends Controller
{
    /**
     * Daftar kondisi hubungan sosial.
     */
    private const RELATIONSHIP_STATUSES = [
        'konflik',
        'tegang',
        'netral',
        'membaik',
        'kolaboratif',
        'harmonis',
    ];

    /**
     * Halaman utama analisis struktur sosial.
     */
    public function index()
    {
        $actors = SocialActor::with(['region'])
            ->withCount('events')
            ->latest()
            ->paginate(10);

        $allActors = SocialActor::orderBy('name')->get();

        $relationships = SocialRelationship::with([
            'sourceActor',
            'targetActor',
            'creator',
            'histories.changer',
        ])
            ->latest()
            ->paginate(10);

        $regions = Region::orderBy('name')->get();

        // Pemeriksaan kualitas data dipisahkan ke service agar controller fokus
        // pada alur HTTP dan komposisi data halaman.
        $dataQuality = app(DataQualityService::class)->analyze();
        $actorsWithoutRegion = $dataQuality['actorsWithoutRegion'];
        $relationshipsWithoutStartDate = $dataQuality['relationshipsWithoutStartDate'];
        $relationshipsWithoutHistory = $dataQuality['relationshipsWithoutHistory'];
        $relationshipsWithInvalidDateRange = $dataQuality['relationshipsWithInvalidDateRange'];
        $dataQualityIssues = $dataQuality['issues'];
        $dataQualityIssueCount = $dataQuality['issueCount'];

        $totalActors = SocialActor::count();
        $totalRelationships = SocialRelationship::count();

        $totalGroups = SocialActor::where(
            'actor_type',
            'kelompok'
        )->count();

        $totalApprovedEvents = Event::where(
            'status',
            Event::STATUS_APPROVED
        )->count();

        $relationshipStatusSummary = SocialRelationship::query()
            ->select('current_status', DB::raw('COUNT(*) as total'))
            ->groupBy('current_status')
            ->pluck('total', 'current_status');

        $totalConflictRelationships = SocialRelationship::whereIn(
            'current_status',
            ['konflik', 'tegang']
        )->count();

        $totalPositiveRelationships = SocialRelationship::whereIn(
            'current_status',
            ['membaik', 'kolaboratif', 'harmonis']
        )->count();

        // Social Intelligence Dashboard: distribusi status dan indikator jaringan.
        $relationshipStatusLabels = [
            'konflik' => 'Konflik',
            'tegang' => 'Tegang',
            'netral' => 'Netral',
            'membaik' => 'Membaik',
            'kolaboratif' => 'Kolaboratif',
            'harmonis' => 'Harmonis',
        ];

        $relationshipStatusDistribution = collect($relationshipStatusLabels)
            ->map(function ($label, $status) use ($relationshipStatusSummary, $totalRelationships) {
                $total = (int) ($relationshipStatusSummary[$status] ?? 0);

                return [
                    'status' => $status,
                    'label' => $label,
                    'total' => $total,
                    'percentage' => $totalRelationships > 0
                        ? round(($total / $totalRelationships) * 100, 1)
                        : 0,
                ];
            })
            ->values();

        $relationshipRiskRate = $totalRelationships > 0
            ? round(($totalConflictRelationships / $totalRelationships) * 100, 1)
            : 0;

        // Estimasi kepadatan menggunakan pasangan aktor berarah (N x (N-1)).
        // Nilai ini indikator deskriptif, bukan ukuran centrality atau prediksi.
        $possibleDirectedRelationships = $totalActors > 1
            ? $totalActors * ($totalActors - 1)
            : 0;

        $networkDensity = $possibleDirectedRelationships > 0
            ? round(min(100, ($totalRelationships / $possibleDirectedRelationships) * 100), 1)
            : 0;

        $dominantRelationshipStatus = $relationshipStatusDistribution
            ->sortByDesc('total')
            ->first();

        $intelligenceHighlights = [];

        if ($totalActors === 0) {
            $intelligenceHighlights[] = 'Belum ada aktor sosial. Tambahkan aktor agar analisis jaringan dapat dimulai.';
        }

        if ($totalRelationships === 0) {
            $intelligenceHighlights[] = 'Belum ada hubungan sosial yang tercatat; indikator distribusi status dan kepadatan jaringan belum memiliki dasar data.';
        } else {
            $intelligenceHighlights[] = 'Status hubungan yang paling banyak tercatat adalah '
                . strtolower($dominantRelationshipStatus['label'])
                . ' (' . $dominantRelationshipStatus['total'] . ' hubungan).';
        }

        if ($totalConflictRelationships > 0) {
            $intelligenceHighlights[] = $totalConflictRelationships
                . ' hubungan berstatus konflik atau tegang (' . $relationshipRiskRate
                . '% dari seluruh hubungan) perlu ditinjau berdasarkan konteks dan riwayatnya.';
        } else {
            $intelligenceHighlights[] = 'Tidak ada hubungan berstatus konflik atau tegang pada data saat ini.';
        }

        // Relationship Risk Monitoring: hanya hubungan yang masih aktif
        // dan memiliki status konflik atau tegang yang masuk pemantauan.
        $activeRiskRelationships = SocialRelationship::with([
            'sourceActor',
            'targetActor',
            'histories.changer',
        ])
            // Gunakan tanggal dari database agar konsisten dengan CURDATE()
            // dan tidak terpengaruh perbedaan timezone PHP/Laravel.
            ->whereRaw('(started_at IS NULL OR started_at <= CURDATE())')
            ->whereRaw('(ended_at IS NULL OR ended_at >= CURDATE())')
            ->whereIn('current_status', ['konflik', 'tegang'])
            ->get()
            ->map(function ($relationship) {
                if ($relationship->current_status === 'konflik') {
                    $relationship->risk_level = 'tinggi';
                    $relationship->risk_priority = 1;
                    $relationship->risk_explanation =
                        'Hubungan tercatat dalam kondisi konflik dan perlu diprioritaskan untuk ditinjau.';
                } else {
                    $relationship->risk_level = 'sedang';
                    $relationship->risk_priority = 2;
                    $relationship->risk_explanation =
                        'Hubungan menunjukkan ketegangan dan perlu dipantau perkembangannya.';
                }

                return $relationship;
            })
            ->sortBy('risk_priority')
            ->values();

        $totalHighRisk = $activeRiskRelationships
            ->where('risk_level', 'tinggi')
            ->count();

        $totalMediumRisk = $activeRiskRelationships
            ->where('risk_level', 'sedang')
            ->count();

        $totalMonitoredRisk = $activeRiskRelationships->count();

        $priorityRiskRelationships = $activeRiskRelationships
            ->take(8)
            ->values();

        // Relationship Intelligence: membaca arah perubahan status berdasarkan histori.
        // Skor hanya dipakai untuk membandingkan urutan kondisi, bukan probabilitas risiko.
        $relationshipStatusScores = [
            'konflik' => 0,
            'tegang' => 1,
            'netral' => 2,
            'membaik' => 3,
            'kolaboratif' => 4,
            'harmonis' => 5,
        ];

        $relationshipAnalysisStartDate = now()->subDays(30)->toDateString();

        $relationshipChangesLast30Days = SocialRelationshipHistory::query()
            ->whereDate('changed_at', '>=', $relationshipAnalysisStartDate)
            ->whereNotNull('previous_status')
            ->get(['id', 'previous_status', 'new_status', 'changed_at']);

        $relationshipImprovementCount = 0;
        $relationshipDeteriorationCount = 0;
        $relationshipUnchangedCount = 0;

        foreach ($relationshipChangesLast30Days as $change) {
            $previousScore = $relationshipStatusScores[$change->previous_status] ?? null;
            $newScore = $relationshipStatusScores[$change->new_status] ?? null;

            if ($previousScore === null || $newScore === null) {
                continue;
            }

            if ($newScore > $previousScore) {
                $relationshipImprovementCount++;
            } elseif ($newScore < $previousScore) {
                $relationshipDeteriorationCount++;
            } else {
                $relationshipUnchangedCount++;
            }
        }

        $relationshipChangeCountLast30Days = $relationshipChangesLast30Days->count();

        $recentRelationshipChanges = SocialRelationshipHistory::with([
            'socialRelationship.sourceActor',
            'socialRelationship.targetActor',
            'changer',
        ])
            ->whereDate('changed_at', '>=', $relationshipAnalysisStartDate)
            ->whereNotNull('previous_status')
            ->orderByDesc('changed_at')
            ->orderByDesc('id')
            ->take(8)
            ->get()
            ->map(function ($history) use ($relationshipStatusScores) {
                $previousScore = $relationshipStatusScores[$history->previous_status] ?? null;
                $newScore = $relationshipStatusScores[$history->new_status] ?? null;

                $history->change_direction = 'tetap';
                $history->change_direction_label = 'Tidak berubah';

                if ($previousScore !== null && $newScore !== null) {
                    if ($newScore > $previousScore) {
                        $history->change_direction = 'membaik';
                        $history->change_direction_label = 'Membaik';
                    } elseif ($newScore < $previousScore) {
                        $history->change_direction = 'memburuk';
                        $history->change_direction_label = 'Memburuk';
                    }
                }

                return $history;
            });

        $relationshipIntelligenceFindings = [];

        if ($relationshipChangeCountLast30Days === 0) {
            $relationshipIntelligenceFindings[] = 'Belum ada perubahan status hubungan dalam 30 hari terakhir yang tercatat. Ini tidak otomatis berarti kondisi sosial tidak berubah di lapangan.';
        } else {
            $relationshipIntelligenceFindings[] = $relationshipChangeCountLast30Days
                . ' perubahan status hubungan tercatat dalam 30 hari terakhir.';
        }

        if ($relationshipDeteriorationCount > 0) {
            $relationshipIntelligenceFindings[] = $relationshipDeteriorationCount
                . ' perubahan menunjukkan penurunan kondisi berdasarkan urutan status yang digunakan sistem dan layak ditinjau.';
        }

        if ($relationshipImprovementCount > 0) {
            $relationshipIntelligenceFindings[] = $relationshipImprovementCount
                . ' perubahan menunjukkan perbaikan kondisi hubungan berdasarkan urutan status.';
        }

        // Analisis struktur jaringan dipisahkan ke service khusus.
        // Nama variabel dipertahankan agar kompatibel dengan Blade yang sudah ada.
        $networkIntelligence = app(NetworkAnalysisService::class)->analyze();
        $mostConnectedActors = $networkIntelligence['mostConnectedActors'];
        $isolatedActorCount = $networkIntelligence['isolatedActorCount'];
        $connectedActorCount = $networkIntelligence['connectedActorCount'];
        $networkCoverageRate = $networkIntelligence['networkCoverageRate'];
        $averageDegree = $networkIntelligence['averageDegree'];
        $maximumObservedDegree = $networkIntelligence['maximumObservedDegree'];
        $socialNetworkFindings = $networkIntelligence['socialNetworkFindings'];
        $detectedCommunities = $networkIntelligence['detectedCommunities'];
        $communityCount = $networkIntelligence['communityCount'];
        $largestCommunitySize = $networkIntelligence['largestCommunitySize'];
        $communityFindings = $networkIntelligence['communityFindings'];

        // Temporal Intelligence: tren aktivitas relasi dan perubahan status selama 6 bulan.
        // Data historis dibaca dari started_at, ended_at, dan social_relationship_histories.
        // Status masa lalu tidak direkonstruksi karena tabel histori hanya menyimpan perubahan, bukan snapshot berkala.
        $temporalEndDate = now()->toDateString();
        $temporalStartDate = now()->startOfMonth()->subMonths(5)->toDateString();

        $temporalRelationshipRows = SocialRelationship::query()
            ->get(['id', 'started_at', 'ended_at']);

        $temporalHistoryRows = SocialRelationshipHistory::query()
            ->whereDate('changed_at', '>=', $temporalStartDate)
            ->whereDate('changed_at', '<=', $temporalEndDate)
            ->get(['id', 'changed_at', 'previous_status', 'new_status']);

        $temporalMonths = collect();
        for ($monthOffset = 5; $monthOffset >= 0; $monthOffset--) {
            $month = now()->startOfMonth()->subMonths($monthOffset);
            $monthKey = $month->format('Y-m');
            $temporalMonths->push([
                'key' => $monthKey,
                'label' => $month->translatedFormat('M Y'),
                'new_relationships' => 0,
                'ended_relationships' => 0,
                'status_changes' => 0,
            ]);
        }

        $temporalMonthIndex = $temporalMonths->keyBy('key')->all();

        foreach ($temporalRelationshipRows as $temporalRelationship) {
            if ($temporalRelationship->started_at) {
                $monthKey = \Illuminate\Support\Carbon::parse($temporalRelationship->started_at)->format('Y-m');
                if (array_key_exists($monthKey, $temporalMonthIndex)) {
                    $temporalMonthIndex[$monthKey]['new_relationships']++;
                }
            }

            if ($temporalRelationship->ended_at) {
                $monthKey = \Illuminate\Support\Carbon::parse($temporalRelationship->ended_at)->format('Y-m');
                if (array_key_exists($monthKey, $temporalMonthIndex)) {
                    $temporalMonthIndex[$monthKey]['ended_relationships']++;
                }
            }
        }

        foreach ($temporalHistoryRows as $temporalHistory) {
            if ($temporalHistory->changed_at) {
                $monthKey = \Illuminate\Support\Carbon::parse($temporalHistory->changed_at)->format('Y-m');
                if (array_key_exists($monthKey, $temporalMonthIndex)) {
                    $temporalMonthIndex[$monthKey]['status_changes']++;
                }
            }
        }

        $temporalTrend = collect(array_values($temporalMonthIndex));
        $temporalNewRelationshipCount = (int) $temporalTrend->sum('new_relationships');
        $temporalEndedRelationshipCount = (int) $temporalTrend->sum('ended_relationships');
        $temporalStatusChangeCount = (int) $temporalTrend->sum('status_changes');
        $temporalPeakActivity = (int) ($temporalTrend->max(function ($month) {
            return $month['new_relationships'] + $month['ended_relationships'] + $month['status_changes'];
        }) ?? 0);

        // Conflict Trend Detection: hitung eskalasi histori yang bergerak ke status lebih berisiko.
        // Ini mendeteksi catatan perubahan, bukan memprediksi konflik di masa depan.
        $conflictTrendByMonth = $temporalMonths->map(function ($month) {
            return [
                'key' => $month['key'],
                'label' => $month['label'],
                'risk_entries' => 0,
                'escalations' => 0,
            ];
        })->keyBy('key')->all();

        $statusSeverity = [
            'harmonis' => 0,
            'kolaboratif' => 1,
            'membaik' => 2,
            'netral' => 3,
            'tegang' => 4,
            'konflik' => 5,
        ];

        foreach ($temporalHistoryRows as $temporalHistory) {
            if (!$temporalHistory->changed_at) {
                continue;
            }

            $monthKey = \Illuminate\Support\Carbon::parse($temporalHistory->changed_at)->format('Y-m');
            if (!array_key_exists($monthKey, $conflictTrendByMonth)) {
                continue;
            }

            if (in_array($temporalHistory->new_status, ['konflik', 'tegang'], true)) {
                $conflictTrendByMonth[$monthKey]['risk_entries']++;
            }

            $previousSeverity = $statusSeverity[$temporalHistory->previous_status] ?? null;
            $newSeverity = $statusSeverity[$temporalHistory->new_status] ?? null;
            if ($previousSeverity !== null && $newSeverity !== null && $newSeverity > $previousSeverity) {
                $conflictTrendByMonth[$monthKey]['escalations']++;
            }
        }

        $conflictTrend = collect(array_values($conflictTrendByMonth));
        $totalRiskStatusEntries = (int) $conflictTrend->sum('risk_entries');
        $totalRiskEscalations = (int) $conflictTrend->sum('escalations');
        $peakRiskEscalations = (int) ($conflictTrend->max('escalations') ?? 0);
        $peakRiskMonth = $conflictTrend->sortByDesc('risk_entries')->first();
        $latestRiskMonth = $conflictTrend->last();
        $previousRiskMonth = $conflictTrend->count() > 1
            ? $conflictTrend->slice(-2, 1)->first()
            : null;
        $riskTrendDelta = $previousRiskMonth
            ? ((int) $latestRiskMonth['risk_entries'] - (int) $previousRiskMonth['risk_entries'])
            : 0;
        $riskTrendDirection = $riskTrendDelta > 0 ? 'meningkat' : ($riskTrendDelta < 0 ? 'menurun' : 'stabil');
        $riskTrendPeakLabel = $peakRiskMonth && $peakRiskMonth['risk_entries'] > 0
            ? $peakRiskMonth['label']
            : 'Belum ada';

        $temporalFindings = [];
        if ($temporalNewRelationshipCount === 0 && $temporalEndedRelationshipCount === 0 && $temporalStatusChangeCount === 0) {
            $temporalFindings[] = 'Belum ada pencatatan pembentukan, pengakhiran, atau perubahan status hubungan dalam rentang enam bulan ini.';
        } else {
            $temporalFindings[] = $temporalNewRelationshipCount . ' hubungan mulai tercatat dan ' . $temporalEndedRelationshipCount
                . ' hubungan berakhir berdasarkan tanggal yang tersimpan selama enam bulan terakhir.';
            $temporalFindings[] = $temporalStatusChangeCount . ' perubahan status tercatat pada histori selama rentang yang sama.';
        }
        if ($temporalPeakActivity > 0) {
            $temporalFindings[] = 'Aktivitas pencatatan tertinggi dalam satu bulan mencapai ' . $temporalPeakActivity
                . ' kejadian (pembentukan, pengakhiran, dan perubahan status digabung).';
        }
        $temporalFindings[] = $totalRiskEscalations > 0
            ? $totalRiskEscalations . ' perubahan histori bergerak ke status yang lebih berisiko selama periode analisis.'
            : 'Tidak ditemukan perubahan histori menuju status yang lebih berisiko selama periode analisis.';

        // Community Detection sudah dihitung oleh NetworkAnalysisService di atas.

        return view('social-dynamics.index', compact(
            'actors',
            'allActors',
            'relationships',
            'regions',
            'actorsWithoutRegion',
            'relationshipsWithoutStartDate',
            'relationshipsWithoutHistory',
            'relationshipsWithInvalidDateRange',
            'dataQualityIssues',
            'dataQualityIssueCount',
            'totalActors',
            'totalRelationships',
            'totalGroups',
            'totalApprovedEvents',
            'relationshipStatusSummary',
            'totalConflictRelationships',
            'totalPositiveRelationships',
            'relationshipStatusDistribution',
            'relationshipRiskRate',
            'networkDensity',
            'intelligenceHighlights',
            'activeRiskRelationships',
            'totalHighRisk',
            'totalMediumRisk',
            'totalMonitoredRisk',
            'priorityRiskRelationships',
            'relationshipChangeCountLast30Days',
            'relationshipImprovementCount',
            'relationshipDeteriorationCount',
            'relationshipUnchangedCount',
            'recentRelationshipChanges',
            'relationshipIntelligenceFindings',
            'mostConnectedActors',
            'isolatedActorCount',
            'connectedActorCount',
            'networkCoverageRate',
            'averageDegree',
            'maximumObservedDegree',
            'socialNetworkFindings',
            'temporalStartDate',
            'temporalEndDate',
            'temporalTrend',
            'temporalNewRelationshipCount',
            'temporalEndedRelationshipCount',
            'temporalStatusChangeCount',
            'temporalPeakActivity',
            'temporalFindings',
            'conflictTrend',
            'totalRiskStatusEntries',
            'totalRiskEscalations',
            'peakRiskEscalations',
            'peakRiskMonth',
            'riskTrendDelta',
            'riskTrendDirection',
            'riskTrendPeakLabel',
            'detectedCommunities',
            'communityCount',
            'largestCommunitySize',
            'communityFindings'
        ));
    }

    /**
     * Menambahkan aktor sosial.
     */
    public function storeActor(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'actor_type' => ['required', 'string', Rule::in(['individu', 'kelompok', 'organisasi'])],
            'category' => 'required|string|max:255',
            'region_id' => 'nullable|exists:regions,id',
            'description' => 'nullable|string|max:2000',
        ]);

        SocialActor::create($validated);

        return redirect()
            ->route('social-dynamics.index')
            ->with('success', 'Aktor sosial berhasil ditambahkan.');
    }

    /**
     * Memperbarui aktor sosial.
     */
    public function updateActor(Request $request, SocialActor $actor)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'actor_type' => ['required', 'string', Rule::in(['individu', 'kelompok', 'organisasi'])],
            'category' => 'required|string|max:255',
            'region_id' => 'nullable|exists:regions,id',
            'description' => 'nullable|string|max:2000',
        ]);

        $actor->update($validated);

        return redirect()
            ->route('social-dynamics.index')
            ->with('success', 'Aktor sosial berhasil diperbarui.');
    }

    /**
     * Menghapus aktor sosial.
     */
    public function destroyActor(SocialActor $actor)
    {
        $hasRelationships = SocialRelationship::query()
            ->where('source_actor_id', $actor->id)
            ->orWhere('target_actor_id', $actor->id)
            ->exists();

        $hasEvents = $actor->events()->exists();

        if ($hasRelationships || $hasEvents) {
            return redirect()
                ->route('social-dynamics.index')
                ->with('error', 'Aktor tidak dapat dihapus karena masih terhubung dengan relasi sosial atau event. Hapus atau pindahkan keterkaitannya terlebih dahulu.');
        }

        $actor->delete();

        return redirect()
            ->route('social-dynamics.index')
            ->with('success', 'Aktor sosial berhasil dihapus.');
    }

    /**
     * Menghubungkan aktor dengan event yang sudah disetujui.
     */
    public function attachEvent(Request $request, SocialActor $actor)
    {
        $validated = $request->validate([
            'event_id' => 'required|exists:events,id',
            'participation_role' => 'nullable|string|max:100',
        ]);

        $event = Event::where('status', Event::STATUS_APPROVED)
            ->findOrFail($validated['event_id']);

        $actor->events()->syncWithoutDetaching([
            $event->id => [
                'participation_role' =>
                    $validated['participation_role'] ?? null,
            ],
        ]);

        return back()->with(
            'success',
            'Event berhasil dihubungkan dengan aktor sosial.'
        );
    }

    /**
     * Mencatat hubungan antaraktor.
     */
    public function storeRelationship(Request $request)
    {
        $validated = $request->validate([
            'source_actor_id' => 'required|exists:social_actors,id',
            'target_actor_id' => [
                'required',
                'different:source_actor_id',
                'exists:social_actors,id',
            ],
            'relationship_type' => 'required|string|max:100',
            'started_at' => 'nullable|date',
            'ended_at' => 'nullable|date|after_or_equal:started_at',
            'notes' => 'nullable|string',
        ]);

        DB::transaction(function () use ($validated) {
            $validated['created_by'] = Auth::id();
            $validated['current_status'] = 'netral';

            $relationship = SocialRelationship::create($validated);

            SocialRelationshipHistory::create([
                'social_relationship_id' => $relationship->id,
                'previous_status' => null,
                'new_status' => 'netral',
                'notes' => 'Kondisi awal hubungan sosial dicatat.',
                'changed_at' => now()->toDateString(),
                'changed_by' => Auth::id(),
            ]);
        });

        return redirect()
            ->route('social-dynamics.index')
            ->with('success', 'Hubungan sosial berhasil ditambahkan.');
    }

    /**
     * Memperbarui kondisi hubungan sosial.
     * Setiap perubahan otomatis dicatat dalam riwayat.
     */
    public function updateRelationshipStatus(
        Request $request,
        SocialRelationship $relationship
    ) {
        $validated = $request->validate([
            'current_status' => [
                'required',
                'string',
                Rule::in(self::RELATIONSHIP_STATUSES),
            ],
            'notes' => 'nullable|string|max:2000',
        ]);

        $result = DB::transaction(function () use (
            $relationship,
            $validated
        ) {
            $relationship = SocialRelationship::query()
                ->lockForUpdate()
                ->findOrFail($relationship->id);

            $previousStatus = $relationship->current_status ?? 'netral';
            $newStatus = $validated['current_status'];

            if ($previousStatus === $newStatus) {
                return false;
            }

            $relationship->update([
                'current_status' => $newStatus,
            ]);

            SocialRelationshipHistory::create([
                'social_relationship_id' => $relationship->id,
                'previous_status' => $previousStatus,
                'new_status' => $newStatus,
                'notes' => $validated['notes'] ?? null,
                'changed_at' => now()->toDateString(),
                'changed_by' => Auth::id(),
            ]);

            return true;
        });

        if (!$result) {
            return back()->with(
                'info',
                'Kondisi hubungan tidak berubah. Riwayat baru tidak dibuat.'
            );
        }

        return back()->with(
            'success',
            'Kondisi hubungan berhasil diperbarui dan riwayat perubahan tersimpan.'
        );
    }

    /**
     * Menyediakan data jaringan sosial untuk Cytoscape.js.
     */
    public function networkData()
    {
        $actors = SocialActor::with('region')->get();

        $relationships = SocialRelationship::with([
            'sourceActor',
            'targetActor',
        ])->get();

        $nodes = $actors->map(function ($actor) {
            return [
                'data' => [
                    'id' => (string) $actor->id,
                    'label' => $actor->name,
                    'category' => $actor->category,
                    'type' => $actor->actor_type,
                    'region' => $actor->region?->name
                        ?? 'Belum ditentukan',
                ],
            ];
        })->values();

        $edges = $relationships->map(function ($relationship) {
            return [
                'data' => [
                    'id' => (string) $relationship->id,
                    'source' => (string) $relationship->source_actor_id,
                    'target' => (string) $relationship->target_actor_id,
                    'label' => $relationship->relationship_type,
                    'status' => $relationship->current_status ?? 'netral',
                    'started_at' => $relationship->started_at,
                    'ended_at' => $relationship->ended_at,
                ],
            ];
        })->values();

        return response()->json([
            'nodes' => $nodes,
            'edges' => $edges,
        ]);
    }

    /**
     * Menyediakan riwayat perubahan kondisi suatu hubungan.
     */
    public function relationshipHistory(SocialRelationship $relationship)
    {
        $histories = $relationship->histories()
            ->with('changer')
            ->get();

        return response()->json([
            'relationship_id' => $relationship->id,
            'current_status' => $relationship->current_status,
            'histories' => $histories,
        ]);
    }

    /**
     * Menganalisis perubahan struktur sosial berdasarkan periode.
     */
    public function temporalAnalysis(Request $request)
    {
        $validated = $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);

        $startDate = $validated['start_date'];
        $endDate = $validated['end_date'];

        $activeAtStart = SocialRelationship::query()
            ->where(function ($query) use ($startDate) {
                $query->whereNull('started_at')
                    ->orWhereDate('started_at', '<=', $startDate);
            })
            ->where(function ($query) use ($startDate) {
                $query->whereNull('ended_at')
                    ->orWhereDate('ended_at', '>=', $startDate);
            })
            ->get();

        $activeAtEnd = SocialRelationship::with([
            'sourceActor',
            'targetActor',
        ])
            ->where(function ($query) use ($endDate) {
                $query->whereNull('started_at')
                    ->orWhereDate('started_at', '<=', $endDate);
            })
            ->where(function ($query) use ($endDate) {
                $query->whereNull('ended_at')
                    ->orWhereDate('ended_at', '>=', $endDate);
            })
            ->get();

        $newRelationships = SocialRelationship::with([
            'sourceActor',
            'targetActor',
        ])
            ->whereNotNull('started_at')
            ->whereDate('started_at', '>=', $startDate)
            ->whereDate('started_at', '<=', $endDate)
            ->get();

        $endedRelationships = SocialRelationship::with([
            'sourceActor',
            'targetActor',
        ])
            ->whereNotNull('ended_at')
            ->whereDate('ended_at', '>=', $startDate)
            ->whereDate('ended_at', '<=', $endDate)
            ->get();

        $newActors = SocialActor::query()
            ->whereDate('created_at', '>=', $startDate)
            ->whereDate('created_at', '<=', $endDate)
            ->count();

        $totalActorsAtEnd = SocialActor::query()
            ->whereDate('created_at', '<=', $endDate)
            ->count();

        $relationshipTypeSummary = $activeAtEnd
            ->groupBy('relationship_type')
            ->map(function ($items, $type) {
                return [
                    'relationship_type' => $type,
                    'total' => $items->count(),
                ];
            })
            ->values();

        $relationshipStatusSummary = $activeAtEnd
            ->groupBy('current_status')
            ->map(function ($items, $status) {
                return [
                    'current_status' => $status ?? 'netral',
                    'total' => $items->count(),
                ];
            })
            ->values();

        $actorRelationshipCounts = [];

        foreach ($activeAtEnd as $relationship) {
            $sourceId = (string) $relationship->source_actor_id;
            $targetId = (string) $relationship->target_actor_id;

            $actorRelationshipCounts[$sourceId] =
                ($actorRelationshipCounts[$sourceId] ?? 0) + 1;

            $actorRelationshipCounts[$targetId] =
                ($actorRelationshipCounts[$targetId] ?? 0) + 1;
        }

        $mostConnectedActorIds = collect($actorRelationshipCounts)
            ->sortDesc()
            ->take(5)
            ->keys()
            ->all();

        $mostConnectedActors = SocialActor::query()
            ->whereIn('id', $mostConnectedActorIds)
            ->get(['id', 'name', 'actor_type', 'category'])
            ->map(function ($actor) use ($actorRelationshipCounts) {
                return [
                    'id' => $actor->id,
                    'name' => $actor->name,
                    'actor_type' => $actor->actor_type,
                    'category' => $actor->category,
                    'active_relationships' =>
                        $actorRelationshipCounts[(string) $actor->id] ?? 0,
                ];
            })
            ->sortByDesc('active_relationships')
            ->values();

        $netChange = $activeAtEnd->count() - $activeAtStart->count();

        return response()->json([
            'period' => [
                'start' => $startDate,
                'end' => $endDate,
            ],

            'total_relationships' => $activeAtEnd->count(),

            'active_at_start' => $activeAtStart->count(),
            'active_at_end' => $activeAtEnd->count(),
            'new_relationships' => $newRelationships->count(),
            'ended_relationships' => $endedRelationships->count(),
            'new_actors' => $newActors,
            'total_actors' => $totalActorsAtEnd,
            'net_change' => $netChange,

            'relationship_type_summary' => $relationshipTypeSummary,
            'relationship_status_summary' => $relationshipStatusSummary,
            'most_connected_actors' => $mostConnectedActors,

            'relationships' => $activeAtEnd,
            'new_relationship_details' => $newRelationships,
            'ended_relationship_details' => $endedRelationships,
        ]);
    }

    /**
     * Menyimpan dan mengkategorikan aktivitas sosial.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'actor_name' => 'required|string|max:255',
            'activity_type' => 'required|string|max:100',
            'description' => 'required|string|max:3000',
            'social_structure_category' => 'required|string|max:100',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'activity_timestamp' => 'required|date',
        ]);

        SocialActivity::create($validated);

        return redirect()->back()->with(
            'success',
            'Aktivitas berhasil dikategorikan dan dipetakan.'
        );
    }

    /**
     * Dashboard ringkasan aktivitas warga.
     */
    public function dashboard()
    {
        $totalActivities = SocialActivity::count();

        $categorySummary = SocialActivity::select(
            'social_structure_category',
            DB::raw('count(*) as total')
        )
            ->groupBy('social_structure_category')
            ->get();

        $recentActivities = SocialActivity::latest(
            'activity_timestamp'
        )
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'totalActivities',
            'categorySummary',
            'recentActivities'
        ));
    }
}
