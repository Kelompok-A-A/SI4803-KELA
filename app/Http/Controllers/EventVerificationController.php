<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EventVerificationController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->query('status', Event::STATUS_PENDING);
        if ($status !== 'all' && ! array_key_exists($status, Event::STATUS_LABELS)) {
            $status = Event::STATUS_PENDING;
        }

        $events = Event::query()
            ->with(['classification', 'recorder'])
            ->when($status !== 'all', fn ($q) => $q->where('status', $status))
            ->latest('occurred_at')
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        $counts = Event::query()
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return view('events.verification.index', compact('events', 'status', 'counts'));
    }

    public function show(Event $event): View
    {
        $event->load(['classification', 'recorder', 'verifier']);

        return view('events.verification.show', compact('event'));
    }

    public function approve(Request $request, Event $event): RedirectResponse
    {
        if (! $this->decide($event, $request->user()->id, Event::STATUS_APPROVED)) {
            return back()->with('error', 'Event ini sudah diverifikasi sebelumnya.');
        }

        return redirect()
            ->route('events.verification.index')
            ->with('status', "Event \"{$event->title}\" disetujui dan masuk ke data analisis.");
    }

    public function reject(Request $request, Event $event): RedirectResponse
    {
        $validated = $request->validate([
            'rejection_reason' => ['required', 'string', 'min:5', 'max:500'],
        ], [
            'rejection_reason.required' => 'Alasan penolakan wajib diisi.',
            'rejection_reason.min' => 'Alasan penolakan minimal 5 karakter.',
            'rejection_reason.max' => 'Alasan penolakan maksimal 500 karakter.',
        ]);

        if (! $this->decide($event, $request->user()->id, Event::STATUS_REJECTED, $validated['rejection_reason'])) {
            return back()->with('error', 'Event ini sudah diverifikasi sebelumnya.');
        }

        return redirect()
            ->route('events.verification.index')
            ->with('status', "Event \"{$event->title}\" ditolak.");
    }

    /**
     * Update atomik: hanya berhasil bila event masih berstatus pending,
     * sehingga dua analis tidak bisa saling menimpa keputusan.
     */
    private function decide(Event $event, int $verifierId, string $status, ?string $reason = null): bool
    {
        return Event::query()
            ->whereKey($event->getKey())
            ->where('status', Event::STATUS_PENDING)
            ->update([
                'status' => $status,
                'verified_by' => $verifierId,
                'verified_at' => now(),
                'rejection_reason' => $status === Event::STATUS_REJECTED ? $reason : null,
            ]) === 1;
    }
}