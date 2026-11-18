<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreEventRequest;
use App\Models\Event;
use App\Models\EventClassification;
use App\Models\Region;
use App\Models\SocialGroup;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EventRecordController extends Controller
{
    /** Daftar event yang dicatat oleh chronicler yang sedang login. */
    public function index(Request $request): View
    {
        $events = Event::query()
            ->with(['classification', 'region'])
            ->where('recorded_by', $request->user()->id)
            ->latest('occurred_at')
            ->latest('id')
            ->paginate(15);

        return view('events.index', compact('events'));
    }

    public function create(Request $request): View
    {
        // Hanya wilayah yang ditugaskan ke chronicler ini.
        $regions = Region::query()
            ->whereHas('assignment', fn ($q) => $q->where('chronicler_id', $request->user()->id))
            ->orderBy('name')
            ->get();

        $classifications = EventClassification::query()
            ->orderBy('name')
            ->get();

        // Mengambil daftar kelompok sosial.
        $socialGroups = SocialGroup::query()
            ->orderBy('name')
            ->get();

        return view('events.create', compact(
            'regions',
            'classifications',
            'socialGroups'
        ));
    }

    public function store(StoreEventRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $event = Event::create([
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'occurred_at' => $request->occurredAtUtc(),
            'latitude' => $data['latitude'],
            'longitude' => $data['longitude'],
            'region_id' => $data['region_id'],
            'event_classification_id' => $data['event_classification_id'],
            // Dua kolom ini sengaja tidak dari input form.
            'recorded_by' => $request->user()->id,
            'status' => Event::STATUS_PENDING,
        ]);

        // Menghubungkan event dengan kelompok sosial yang dipilih.
        $event->socialGroups()->sync($data['social_group_ids'] ?? []);

        // Menyimpan foto bukti event.
        foreach ($request->file('attachments', []) as $file) {
            $path = $file->store('event-attachments', 'public');

            $event->attachments()->create([
                'file_path' => $path,
                'original_name' => $file->getClientOriginalName(),
                'mime_type' => $file->getMimeType(),
                'file_size' => $file->getSize(),
            ]);
        }

        return redirect()
            ->route('events.record.index')
            ->with('status', 'Event berhasil dicatat dan menunggu verifikasi analyst.');
    }
}