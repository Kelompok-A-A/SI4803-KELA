<?php

namespace App\Http\Controllers;

use App\Models\SocialNetworkSnapshot;
use App\Services\SocialIntelligence\NetworkSnapshotService;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;

class NetworkSnapshotController extends Controller
{
    protected NetworkSnapshotService $snapshotService;

    public function __construct(NetworkSnapshotService $snapshotService)
    {
        $this->snapshotService = $snapshotService;
    }

    public function index(): View
    {
        $snapshots = $this->snapshotService->getSnapshots();

        return view('social-dynamics.snapshots.index', compact('snapshots'));
    }

    public function create(): View
    {
        return view('social-dynamics.snapshots.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'snapshot_date' => ['nullable', 'date'],
            'notes' => ['nullable', 'string', 'max:5000'],
        ]);

        $snapshot = $this->snapshotService->createSnapshot(
            name: $validated['name'],
            snapshotDate: $validated['snapshot_date'] ?? null,
            notes: $validated['notes'] ?? null,
            createdBy: Auth::id()
        );

        return redirect()
            ->route('social-dynamics.snapshots.show', $snapshot->id)
            ->with('success', 'Snapshot jaringan berhasil dibuat.');
    }

    public function show(int $snapshot): View
    {
        $networkSnapshot = SocialNetworkSnapshot::query()
            ->with([
                'creator',
                'actors',
                'relationships',
            ])
            ->findOrFail($snapshot);

        $statusSummary = $networkSnapshot->relationships
            ->groupBy('current_status')
            ->map(fn ($items) => $items->count());

        return view('social-dynamics.snapshots.show', [
            'snapshot' => $networkSnapshot,
            'statusSummary' => $statusSummary,
        ]);
    }

    public function compare(Request $request): View
    {
        $snapshots = SocialNetworkSnapshot::query()
            ->orderByDesc('snapshot_date')
            ->orderByDesc('captured_at')
            ->get();

        $comparison = null;

        if (
            $request->filled('first_snapshot_id') ||
            $request->filled('second_snapshot_id')
        ) {
            $validated = $request->validate([
                'first_snapshot_id' => [
                    'required',
                    'integer',
                    'different:second_snapshot_id',
                    'exists:social_network_snapshots,id',
                ],
                'second_snapshot_id' => [
                    'required',
                    'integer',
                    'exists:social_network_snapshots,id',
                ],
            ]);

            $comparison = $this->snapshotService->compareSnapshots(
                (int) $validated['first_snapshot_id'],
                (int) $validated['second_snapshot_id']
            );
        }

        return view('social-dynamics.snapshots.compare', [
            'snapshots' => $snapshots,
            'comparison' => $comparison,
        ]);
    }

    public function destroy(int $snapshot): RedirectResponse
    {
        $networkSnapshot = SocialNetworkSnapshot::findOrFail($snapshot);

        $networkSnapshot->delete();

        return redirect()
            ->route('social-dynamics.snapshots.index')
            ->with('success', 'Snapshot berhasil dihapus.');
    }
}
