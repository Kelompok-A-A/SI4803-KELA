<?php

namespace App\Http\Controllers;

<<<<<<< Updated upstream
use App\Models\Event;
use App\Models\Region;
use App\Models\SocialActor;
use App\Models\SocialRelationship;
use Illuminate\Http\Request;

class SocialDynamicsController extends Controller
{
    /**
     * Halaman utama analisis struktur sosial Spatial Temporal Analyst.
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
        ])->latest()->paginate(10);

        $regions = Region::orderBy('name')->get();

        $totalActors = SocialActor::count();
        $totalRelationships = SocialRelationship::count();

        $totalGroups = SocialActor::where('actor_type', 'kelompok')->count();

        $totalApprovedEvents = Event::where(
            'status',
            Event::STATUS_APPROVED
        )->count();

        return view('social-dynamics.index', compact(
            'actors',
            'allActors',
            'relationships',
            'regions',
            'totalActors',
            'totalRelationships',
            'totalGroups',
            'totalApprovedEvents'
        ));
    }

    /**
     * Menambahkan aktor sosial.
     */
    public function storeActor(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'actor_type' => 'required|string|max:50',
            'category' => 'required|string|max:100',
            'region_id' => 'nullable|exists:regions,id',
            'description' => 'nullable|string',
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
            'actor_type' => 'required|string|max:50',
            'category' => 'required|string|max:100',
            'region_id' => 'nullable|exists:regions,id',
            'description' => 'nullable|string',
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
                'participation_role' => $validated['participation_role'] ?? null,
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

        $validated['created_by'] = auth()->id();

        SocialRelationship::create($validated);

        return redirect()
            ->route('social-dynamics.index')
            ->with('success', 'Hubungan sosial berhasil ditambahkan.');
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
                    'region' => $actor->region?->name ?? 'Belum ditentukan',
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
     * Menganalisis perubahan struktur sosial berdasarkan periode.
     *
     * Hubungan dianggap aktif pada suatu tanggal apabila:
     * - started_at kosong atau tanggal mulai <= tanggal analisis; dan
     * - ended_at kosong atau tanggal berakhir >= tanggal analisis.
     *
     * Batas tanggal dibuat inklusif agar hubungan yang dimulai/berakhir
     * tepat pada tanggal pilihan tetap masuk dalam perhitungan periode.
     */
    public function temporalAnalysis(Request $request)
    {
        $validated = $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);

        $startDate = $validated['start_date'];
        $endDate = $validated['end_date'];

        // Hubungan yang masih aktif pada tanggal awal periode.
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

        // Hubungan yang masih aktif pada tanggal akhir periode.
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

        // Hubungan yang mulai terbentuk selama periode analisis.
        $newRelationships = SocialRelationship::with([
            'sourceActor',
            'targetActor',
        ])
            ->whereDate('started_at', '>=', $startDate)
            ->whereDate('started_at', '<=', $endDate)
            ->get();

        // Hubungan yang berakhir selama periode analisis.
        $endedRelationships = SocialRelationship::with([
            'sourceActor',
            'targetActor',
        ])
            ->whereDate('ended_at', '>=', $startDate)
            ->whereDate('ended_at', '<=', $endDate)
            ->get();

        // Aktor yang terdaftar selama periode analisis.
        $newActors = SocialActor::query()
            ->whereDate('created_at', '>=', $startDate)
            ->whereDate('created_at', '<=', $endDate)
            ->count();

        // Total aktor yang sudah terdaftar sampai tanggal akhir periode.
        $totalActorsAtEnd = SocialActor::query()
            ->whereDate('created_at', '<=', $endDate)
            ->count();

        // Kategorisasi hubungan aktif pada akhir periode berdasarkan tipenya.
        $relationshipTypeSummary = $activeAtEnd
            ->groupBy('relationship_type')
            ->map(function ($items, $type) {
                return [
                    'relationship_type' => $type,
                    'total' => $items->count(),
                ];
            })
            ->values();

        // Hitung keterlibatan aktor dalam hubungan aktif pada akhir periode.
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

            // Field utama yang juga digunakan oleh tampilan temporal saat ini.
            'total_relationships' => $activeAtEnd->count(),

            // Ringkasan perubahan struktur sosial.
            'active_at_start' => $activeAtStart->count(),
            'active_at_end' => $activeAtEnd->count(),
            'new_relationships' => $newRelationships->count(),
            'ended_relationships' => $endedRelationships->count(),
            'new_actors' => $newActors,
            'total_actors' => $totalActorsAtEnd,
            'net_change' => $netChange,

            // Rincian untuk analisis lebih lanjut.
            'relationship_type_summary' => $relationshipTypeSummary,
            'most_connected_actors' => $mostConnectedActors,
            'relationships' => $activeAtEnd,
            'new_relationship_details' => $newRelationships,
            'ended_relationship_details' => $endedRelationships,
        ]);
    }
}
=======
use Illuminate\Http\Request;
use App\Models\SocialActivity;
use Illuminate\Support\Facades\DB;

class SocialDynamicsController extends Controller
{
    // Peran Spatial-Temporal Analyst: Menyimpan dan mengkategorikan aktivitas
    public function store(Request $request)
    {
        $validated = $request->validate([
            'actor_name' => 'required|string|max:255',
            'activity_type' => 'required|string',
            'description' => 'required|string',
            'social_structure_category' => 'required|string',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'activity_timestamp' => 'required|date',
        ]);

        SocialActivity::create($validated);

        return redirect()->back()->with('success', 'Aktivitas berhasil dikategorikan dan dipetakan.');
    }

    // Peran Community Leader: Dashboard ringkasan aktivitas warga
    public function dashboard()
    {
        $totalActivities = SocialActivity::count();
        
        // Ringkasan pergeseran struktur sosial berdasarkan kategori
        $categorySummary = SocialActivity::select('social_structure_category', DB::raw('count(*) as total'))
            ->groupBy('social_structure_category')
            ->get();
        
        $recentActivities = SocialActivity::latest('activity_timestamp')->take(5)->get();

        return view('dashboard', compact('totalActivities', 'categorySummary', 'recentActivities'));
    }
}
>>>>>>> Stashed changes
