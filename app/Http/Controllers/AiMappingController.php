<?php

namespace App\Http\Controllers;

use App\Http\Requests\AnalyzeAiMappingRequest;
use App\Http\Requests\SaveAiMappedEventsRequest;
use App\Models\AiMappingDraft;
use App\Models\Event;
use App\Models\EventClassification;
use App\Models\Region;
use App\Models\SocialGroup;
use App\Services\Ai\AiServiceException;
use App\Services\Ai\EventExtractor;
use App\Services\Geocoding\NominatimGeocoder;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * PBI 11 - Pemetaan AI (Spatial Temporal Analyst).
 * AI hanya mengusulkan draf event; analyst yang meninjau dan menyimpannya.
 * Event hasil AI selalu berstatus "menunggu verifikasi".
 */
class AiMappingController extends Controller
{
    public function index(Request $request): View
    {
        $drafts = AiMappingDraft::query()
            ->where('user_id', $request->user()->id)
            ->withCount('events')
            ->latest()
            ->paginate(10);

        return view('ai-mapping.index', [
            'drafts' => $drafts,
            'sourceLabels' => Event::SOURCE_LABELS,
        ]);
    }

    public function analyze(
        AnalyzeAiMappingRequest $request,
        EventExtractor $extractor,
        NominatimGeocoder $geocoder,
    ): RedirectResponse {
        // Geocoding diberi jeda per permintaan, jadi beri ruang waktu yang cukup.
        set_time_limit(120);

        $data = $request->validated();

        $classifications = EventClassification::query()->orderBy('name')->get(['id', 'name']);
        $regions = Region::query()->orderBy('name')->get(['id', 'name']);
        $groups = SocialGroup::query()->orderBy('name')->get(['id', 'name']);

        try {
            $proposals = $extractor->extract(
                $data['source_text'],
                $classifications->pluck('name')->all(),
                $regions->pluck('name')->all(),
            );
        } catch (AiServiceException $e) {
            return back()->withInput()->withErrors(['source_text' => $e->getMessage()]);
        }

        if ($proposals === []) {
            return back()->withInput()->withErrors([
                'source_text' => 'AI tidak menemukan event pada teks ini. Pastikan teks memuat kejadian, waktu, dan lokasi.',
            ]);
        }

        $classificationIds = $classifications->mapWithKeys(fn ($c) => [mb_strtolower($c->name) => $c->id]);
        $regionIds = $regions->mapWithKeys(fn ($r) => [mb_strtolower($r->name) => $r->id]);
        $groupIds = $groups->mapWithKeys(fn ($g) => [mb_strtolower(trim($g->name)) => $g->id]);

        $result = [];

        foreach ($proposals as $proposal) {
            $geo = $geocoder->geocode($proposal['location_name']);

            $matchedGroups = [];
            $unmatchedGroups = [];

            foreach ($proposal['social_groups'] as $name) {
                $id = $groupIds->get(mb_strtolower($name));

                if ($id !== null) {
                    $matchedGroups[] = $id;
                } else {
                    $unmatchedGroups[] = $name;
                }
            }

            $result[] = [
                'title' => $proposal['title'],
                'description' => $proposal['description'],
                'occurred_at' => $proposal['occurred_at'],
                'occurred_at_note' => $proposal['occurred_at_note'],
                'occurred_at_raw' => $proposal['occurred_at_raw'],
                'location_name' => $proposal['location_name'],
                'latitude' => $geo['latitude'] ?? null,
                'longitude' => $geo['longitude'] ?? null,
                'location_label' => $geo['display_name'] ?? null,
                'event_classification_id' => $proposal['classification'] !== null
                    ? $classificationIds->get(mb_strtolower($proposal['classification']))
                    : null,
                'region_id' => $proposal['region'] !== null
                    ? $regionIds->get(mb_strtolower($proposal['region']))
                    : null,
                'social_group_ids' => array_values(array_unique($matchedGroups)),
                'unmatched_groups' => $unmatchedGroups,
            ];
        }

        $draft = AiMappingDraft::create([
            'user_id' => $request->user()->id,
            'source_type' => $data['source_type'],
            'source_name' => $data['source_name'] ?? null,
            'source_url' => $data['source_url'] ?? null,
            'source_text' => $data['source_text'],
            'model' => config('services.ai.model'),
            'result' => $result,
            'status' => AiMappingDraft::STATUS_DRAFT,
        ]);

        return redirect()
            ->route('ai-mapping.show', $draft)
            ->with('status', count($result).' draf event ditemukan. Tinjau dan lengkapi sebelum menyimpan.');
    }

    public function show(Request $request, AiMappingDraft $aiMappingDraft): View
    {
        $this->authorizeOwner($request, $aiMappingDraft);

        $aiMappingDraft->load('events');

        return view('ai-mapping.show', [
            'draft' => $aiMappingDraft,
            'classifications' => EventClassification::query()->orderBy('name')->get(),
            'regions' => Region::query()->orderBy('name')->get(),
            'socialGroups' => SocialGroup::query()->orderBy('name')->get(),
            'bounds' => Event::BANDUNG_BOUNDS,
            'sourceLabels' => Event::SOURCE_LABELS,
        ]);
    }

    public function save(SaveAiMappedEventsRequest $request, AiMappingDraft $aiMappingDraft): RedirectResponse
    {
        if ($aiMappingDraft->status !== AiMappingDraft::STATUS_DRAFT) {
            return redirect()
                ->route('ai-mapping.index')
                ->withErrors(['draft' => 'Draf ini sudah diproses sebelumnya.']);
        }

        $created = DB::transaction(function () use ($request, $aiMappingDraft) {
            $count = 0;

            foreach ($request->validated('events') as $item) {
                $event = Event::create([
                    'title' => $item['title'],
                    'description' => $item['description'],
                    // Pengamatan langsung disimpan sebagai string kosong, sama seperti PBI 9.
                    'source_name' => $aiMappingDraft->source_name ?? '',
                    'source_type' => $aiMappingDraft->source_type,
                    'source_url' => $aiMappingDraft->source_url ?? '',
                    // Input form dalam WIB, disimpan dalam UTC.
                    'occurred_at' => Carbon::parse($item['occurred_at'], 'Asia/Jakarta')->utc(),
                    'latitude' => $item['latitude'],
                    'longitude' => $item['longitude'],
                    'region_id' => $item['region_id'],
                    'event_classification_id' => $item['event_classification_id'],
                    // Dua kolom ini sengaja tidak dari input form.
                    'recorded_by' => $request->user()->id,
                    'status' => Event::STATUS_PENDING,
                ]);

                $event->socialGroups()->sync($item['social_group_ids'] ?? []);
                $aiMappingDraft->events()->attach($event->id);

                $count++;
            }

            $aiMappingDraft->update(['status' => AiMappingDraft::STATUS_SAVED]);

            return $count;
        });

        return redirect()
            ->route('ai-mapping.index')
            ->with('status', "{$created} event disimpan dan menunggu verifikasi di menu Verifikasi event.");
    }

    public function discard(Request $request, AiMappingDraft $aiMappingDraft): RedirectResponse
    {
        $this->authorizeOwner($request, $aiMappingDraft);

        if ($aiMappingDraft->status !== AiMappingDraft::STATUS_DRAFT) {
            return redirect()
                ->route('ai-mapping.index')
                ->withErrors(['draft' => 'Hanya draf yang belum disimpan yang dapat dibuang.']);
        }

        $aiMappingDraft->update(['status' => AiMappingDraft::STATUS_DISCARDED]);

        return redirect()
            ->route('ai-mapping.index')
            ->with('status', 'Draf dibuang.');
    }

    /** Analyst hanya boleh mengakses draf miliknya sendiri. */
    private function authorizeOwner(Request $request, AiMappingDraft $draft): void
    {
        abort_unless(
            (int) $draft->user_id === (int) $request->user()->id,
            403,
            'Anda hanya dapat mengakses draf analisis milik Anda sendiri.'
        );
    }
}