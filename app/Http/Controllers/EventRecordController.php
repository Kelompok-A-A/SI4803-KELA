<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreEventRequest;
use App\Http\Requests\UpdateEventRequest;
use App\Models\Event;
use App\Models\EventClassification;
use App\Models\Region;
use App\Models\SocialGroup;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class EventRecordController extends Controller
{
    /** Daftar event yang dicatat oleh chronicler yang sedang login (dengan pencarian dan filter). */
    public function index(Request $request): View
    {
        $request->validate([
            'q' => ['nullable', 'string', 'max:255'],
            'classification' => ['nullable', 'integer'],
            'status' => ['nullable', 'in:' . implode(',', array_keys(Event::STATUS_LABELS))],
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
        ]);

        $query = Event::query()
            ->with(['classification', 'region'])
            ->withCount('attachments')
            ->where('recorded_by', $request->user()->id);

        if ($request->filled('q')) {
            $search = trim($request->input('q'));

            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhere('source_name', 'like', "%{$search}%")
                    ->orWhere('source_url', 'like', "%{$search}%");
            });
        }

        if ($request->filled('classification')) {
            $query->where('event_classification_id', $request->input('classification'));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        // Tanggal filter dibaca sebagai tanggal WIB, kolom disimpan UTC.
        if ($request->filled('from')) {
            $query->where('occurred_at', '>=',
                Carbon::parse($request->input('from'), 'Asia/Jakarta')->startOfDay()->utc());
        }

        if ($request->filled('to')) {
            $query->where('occurred_at', '<=',
                Carbon::parse($request->input('to'), 'Asia/Jakarta')->endOfDay()->utc());
        }

        $events = $query
            ->latest('occurred_at')
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        $classifications = EventClassification::query()->orderBy('name')->get();

        return view('events.index', compact('events', 'classifications'));
    }

    public function create(Request $request): View
    {
        return view('events.create', $this->formData($request->user()));
    }

    public function store(StoreEventRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $event = Event::create([
            'title' => $data['title'],
            'description' => $data['description'],
            ...$request->sourceAttributes(),
            'occurred_at' => $request->occurredAtUtc(),
            'latitude' => $data['latitude'],
            'longitude' => $data['longitude'],
            'region_id' => $data['region_id'],
            'event_classification_id' => $data['event_classification_id'],
            // Dua kolom ini sengaja tidak dari input form.
            'recorded_by' => $request->user()->id,
            'status' => Event::STATUS_PENDING,
        ]);

        // PBI 5: hubungkan event dengan kelompok sosial yang dipilih.
        $event->socialGroups()->sync($data['social_group_ids'] ?? []);

        $this->storeAttachments($event, $request);

        return redirect()
            ->route('events.record.index')
            ->with('status', 'Event berhasil dicatat dan menunggu verifikasi analyst.');
    }

    public function show(Request $request, Event $event): View
    {
        $this->authorizeOwner($request, $event);

        $event->load(['classification', 'region', 'socialGroups', 'attachments']);

        return view('events.show', compact('event'));
    }

    public function edit(Request $request, Event $event): View
    {
        $this->authorizeOwner($request, $event);
        $this->ensureEditable($event);

        $event->load(['socialGroups', 'attachments']);

        return view('events.edit', array_merge(
            $this->formData($request->user(), $event),
            ['event' => $event]
        ));
    }

    public function update(UpdateEventRequest $request, Event $event): RedirectResponse
    {
        $this->authorizeOwner($request, $event);
        $this->ensureEditable($event);

        $data = $request->validated();
        $wasRejected = $event->status === Event::STATUS_REJECTED;

        DB::transaction(function () use ($request, $event, $data, $wasRejected) {
            $event->update([
                'title' => $data['title'],
                'description' => $data['description'],
                ...$request->sourceAttributes(),
                'occurred_at' => $request->occurredAtUtc(),
                'latitude' => $data['latitude'],
                'longitude' => $data['longitude'],
                'region_id' => $data['region_id'],
                'event_classification_id' => $data['event_classification_id'],
            ]);

            // Event yang ditolak lalu diperbaiki diajukan ulang ke analyst.
            if ($wasRejected) {
                $event->forceFill([
                    'status' => Event::STATUS_PENDING,
                    'rejection_reason' => null,
                    'verified_by' => null,
                    'verified_at' => null,
                ])->save();
            }

            $event->socialGroups()->sync($data['social_group_ids'] ?? []);

            // Hapus foto lama yang dicentang (hanya milik event ini).
            $toRemove = $event->attachments()
                ->whereIn('id', $data['remove_attachments'] ?? [])
                ->get();

            foreach ($toRemove as $attachment) {
                Storage::disk('public')->delete($attachment->file_path);
                $attachment->delete();
            }

            $this->storeAttachments($event, $request);
        });

        return redirect()
            ->route('events.record.index')
            ->with('status', $wasRejected
                ? 'Event diperbarui dan diajukan ulang untuk verifikasi.'
                : 'Event berhasil diperbarui.');
    }

    public function destroy(Request $request, Event $event): RedirectResponse
    {
        $this->authorizeOwner($request, $event);
        $this->ensureEditable($event);

        DB::transaction(function () use ($event) {
            foreach ($event->attachments as $attachment) {
                Storage::disk('public')->delete($attachment->file_path);
            }

            // Lepas relasi pivot lebih dulu supaya aman apa pun aturan foreign key-nya.
            $event->socialGroups()->detach();
            $event->socialActors()->detach();

            $event->delete(); // baris event_attachments ikut terhapus (cascade).
        });

        return redirect()
            ->route('events.record.index')
            ->with('status', 'Event berhasil dihapus.');
    }

    /** Data dropdown/checkbox untuk form create dan edit. */
    private function formData(User $user, ?Event $event = null): array
    {
        // Hanya wilayah yang ditugaskan ke chronicler ini
        // (ditambah wilayah event yang sedang diedit, bila penugasan sudah berubah).
        $regions = Region::query()
            ->where(function ($q) use ($user, $event) {
                $q->whereHas('assignment', fn ($a) => $a->where('chronicler_id', $user->id));

                if ($event?->region_id) {
                    $q->orWhere('id', $event->region_id);
                }
            })
            ->orderBy('name')
            ->get();

        return [
            'regions' => $regions,
            'classifications' => EventClassification::query()->orderBy('name')->get(),
            // PBI 5: daftar kelompok sosial yang bisa dipilih untuk event ini.
            'socialGroups' => SocialGroup::query()->orderBy('name')->get(),
        ];
    }

    /** PBI 5: simpan foto bukti di storage publik, catat metadatanya di database. */
    private function storeAttachments(Event $event, Request $request): void
    {
        foreach ($request->file('attachments', []) as $file) {
            $path = $file->store('event-attachments', 'public');

            $event->attachments()->create([
                'file_path' => $path,
                'original_name' => $file->getClientOriginalName(),
                'mime_type' => $file->getMimeType(),
                'file_size' => $file->getSize(),
            ]);
        }
    }

    /** Chronicler hanya boleh mengakses event miliknya sendiri. */
    private function authorizeOwner(Request $request, Event $event): void
    {
        abort_unless(
            (int) $event->recorded_by === (int) $request->user()->id,
            403,
            'Anda hanya dapat mengelola event yang Anda catat sendiri.'
        );
    }

    /** Event yang sudah disetujui analyst dikunci agar data analisis tidak berubah. */
    private function ensureEditable(Event $event): void
    {
        abort_if(
            $event->status === Event::STATUS_APPROVED,
            403,
            'Event yang sudah disetujui analyst tidak dapat diubah atau dihapus.'
        );
    }
}
