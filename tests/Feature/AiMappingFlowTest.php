<?php

namespace Tests\Feature;

use App\Models\AiMappingDraft;
use App\Models\Event;
use App\Models\EventClassification;
use App\Models\Region;
use App\Models\Role;
use App\Models\SocialGroup;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Sleep;
use Tests\TestCase;

/** PBI 11: alur analisis AI, tinjauan, dan penyimpanan event oleh analyst. */
class AiMappingFlowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Role::syncDefinitions();
        Sleep::fake();

        $this->travelTo(Carbon::parse('2026-11-29 10:00:00', 'Asia/Jakarta'));

        config([
            'services.ai.key' => 'test-key',
            'services.ai.base_url' => 'https://ai.test/v1',
            'services.ai.model' => 'model-uji',
            'services.geocoder.url' => 'https://nominatim.test/search',
        ]);
    }

    public function test_guests_are_redirected_and_non_analysts_are_forbidden(): void
    {
        Http::fake();

        $this->post('/ai-mapping', [])->assertRedirect('/login');

        foreach ([Role::USER, Role::ADMIN, Role::CHRONICLER, Role::LEADER] as $roleName) {
            $user = $this->makeUser($roleName);

            $this->actingAs($user)->get('/ai-mapping')->assertForbidden();
            $this->actingAs($user)->post('/ai-mapping', $this->analyzePayload())->assertForbidden();
        }

        Http::assertNothingSent();
        $this->assertDatabaseCount('ai_mapping_drafts', 0);
    }

    public function test_analyze_creates_a_draft_with_matched_proposals(): void
    {
        [$classification, $region, $group] = $this->catalog();
        [$lat, $lng] = $this->insideBandung();

        Http::fake([
            'ai.test/*' => Http::response($this->aiReply([[
                'title' => 'Kerja Bakti Sungai Cikapundung',
                'description' => 'Warga membersihkan sungai.',
                'occurred_at' => '2026-11-14 07:30',
                'location_name' => 'Sungai Cikapundung, Dago',
                'classification' => 'kejadian',
                'region' => 'Dago',
                'social_groups' => ['Karang Taruna Dago', 'Warga'],
            ]]), 200),
            'nominatim.test/*' => Http::response([
                ['lat' => (string) $lat, 'lon' => (string) $lng, 'display_name' => 'Sungai Cikapundung, Bandung'],
            ], 200),
        ]);

        $analyst = $this->makeUser(Role::ANALYST);

        $response = $this->actingAs($analyst)->post('/ai-mapping', $this->analyzePayload());

        $draft = AiMappingDraft::firstOrFail();
        $response->assertRedirect(route('ai-mapping.show', $draft))->assertSessionHasNoErrors();

        $this->assertSame($analyst->id, $draft->user_id);
        $this->assertSame(AiMappingDraft::STATUS_DRAFT, $draft->status);
        $this->assertSame('model-uji', $draft->model);
        $this->assertSame(Event::SOURCE_NEWS, $draft->source_type);
        $this->assertSame('Media Uji', $draft->source_name);

        $proposal = $draft->result[0];
        $this->assertSame('Kerja Bakti Sungai Cikapundung', $proposal['title']);
        $this->assertSame('2026-11-14T07:30', $proposal['occurred_at']);
        $this->assertEqualsWithDelta($lat, $proposal['latitude'], 0.000001);
        $this->assertEqualsWithDelta($lng, $proposal['longitude'], 0.000001);
        $this->assertSame($classification->id, $proposal['event_classification_id']);
        $this->assertSame($region->id, $proposal['region_id']);
        $this->assertSame([$group->id], $proposal['social_group_ids']);
        $this->assertSame(['Warga'], $proposal['unmatched_groups']);

        // Analisis saja tidak membuat event apa pun.
        $this->assertDatabaseCount('events', 0);
    }

    public function test_analyze_validates_input(): void
    {
        Http::fake();
        $analyst = $this->makeUser(Role::ANALYST);

        $this->actingAs($analyst)
            ->post('/ai-mapping', $this->analyzePayload(['source_text' => 'terlalu pendek']))
            ->assertSessionHasErrors('source_text');

        $this->actingAs($analyst)
            ->post('/ai-mapping', $this->analyzePayload(['source_type' => 'lainnya']))
            ->assertSessionHasErrors('source_type');

        $this->actingAs($analyst)
            ->post('/ai-mapping', $this->analyzePayload(['source_name' => null, 'source_url' => null]))
            ->assertSessionHasErrors(['source_name', 'source_url']);

        Http::assertNothingSent();
        $this->assertDatabaseCount('ai_mapping_drafts', 0);
    }

    public function test_direct_source_needs_no_name_or_url(): void
    {
        Http::fake([
            'ai.test/*' => Http::response($this->aiReply([['title' => 'Event Lapangan']]), 200),
            'nominatim.test/*' => Http::response([], 200),
        ]);

        $this->actingAs($this->makeUser(Role::ANALYST))
            ->post('/ai-mapping', $this->analyzePayload([
                'source_type' => Event::SOURCE_DIRECT,
                'source_name' => null,
                'source_url' => null,
            ]))
            ->assertSessionHasNoErrors();

        $this->assertDatabaseCount('ai_mapping_drafts', 1);
    }

    public function test_ai_failure_shows_error_and_creates_no_draft(): void
    {
        Http::fake(['ai.test/*' => Http::response('Layanan sibuk', 503)]);

        $this->actingAs($this->makeUser(Role::ANALYST))
            ->post('/ai-mapping', $this->analyzePayload())
            ->assertSessionHasErrors('source_text');

        $this->assertDatabaseCount('ai_mapping_drafts', 0);
        $this->assertDatabaseCount('events', 0);
    }

    public function test_text_without_events_creates_no_draft(): void
    {
        Http::fake(['ai.test/*' => Http::response($this->aiReply([]), 200)]);

        $this->actingAs($this->makeUser(Role::ANALYST))
            ->post('/ai-mapping', $this->analyzePayload())
            ->assertSessionHasErrors('source_text');

        $this->assertDatabaseCount('ai_mapping_drafts', 0);
    }

    public function test_geocoding_miss_leaves_coordinates_empty(): void
    {
        Http::fake([
            'ai.test/*' => Http::response($this->aiReply([[
                'title' => 'Event Tanpa Titik',
                'location_name' => 'Tempat Tidak Dikenal',
            ]]), 200),
            'nominatim.test/*' => Http::response([], 200),
        ]);

        $this->actingAs($this->makeUser(Role::ANALYST))
            ->post('/ai-mapping', $this->analyzePayload())
            ->assertSessionHasNoErrors();

        $proposal = AiMappingDraft::firstOrFail()->result[0];

        $this->assertNull($proposal['latitude']);
        $this->assertNull($proposal['longitude']);
        $this->assertNull($proposal['location_label']);
    }

    public function test_save_creates_pending_events_linked_to_the_draft(): void
    {
        [$classification, $region, $group] = $this->catalog();
        $analyst = $this->makeUser(Role::ANALYST);
        $draft = $this->makeDraft($analyst);
        $occurredAt = $this->pastLocalTime();

        $this->actingAs($analyst)
            ->post("/ai-mapping/{$draft->id}/save", ['events' => [
                0 => $this->eventItem($region, $classification, [
                    'occurred_at' => $occurredAt,
                    'social_group_ids' => [$group->id],
                ]),
            ]])
            ->assertRedirect(route('ai-mapping.index'))
            ->assertSessionHasNoErrors();

        $event = Event::firstOrFail();

        $this->assertSame(Event::STATUS_PENDING, $event->status);
        $this->assertSame($analyst->id, (int) $event->recorded_by);
        $this->assertSame('Kerja Bakti Sungai', $event->title);
        $this->assertSame(Event::SOURCE_NEWS, $event->source_type);
        $this->assertSame('Media Uji', $event->source_name);
        $this->assertSame('https://contoh.test/berita', $event->source_url);
        $this->assertSame(
            Carbon::parse($occurredAt, 'Asia/Jakarta')->utc()->format('Y-m-d H:i:s'),
            $event->getRawOriginal('occurred_at')
        );
        $this->assertSame([$group->id], $event->socialGroups()->pluck('social_groups.id')->all());

        $draft->refresh();
        $this->assertSame(AiMappingDraft::STATUS_SAVED, $draft->status);
        $this->assertSame([$event->id], $draft->events()->pluck('events.id')->all());
    }

    public function test_only_selected_events_are_saved(): void
    {
        [$classification, $region] = $this->catalog();
        $analyst = $this->makeUser(Role::ANALYST);
        $draft = $this->makeDraft($analyst);

        $skipped = $this->eventItem($region, $classification, ['title' => '', 'description' => '']);
        unset($skipped['selected']);

        $this->actingAs($analyst)
            ->post("/ai-mapping/{$draft->id}/save", ['events' => [
                0 => $this->eventItem($region, $classification, ['title' => 'Dipilih']),
                1 => $skipped,
            ]])
            ->assertSessionHasNoErrors();

        $this->assertDatabaseCount('events', 1);
        $this->assertDatabaseHas('events', ['title' => 'Dipilih']);
    }

    public function test_at_least_one_event_must_be_selected(): void
    {
        [$classification, $region] = $this->catalog();
        $analyst = $this->makeUser(Role::ANALYST);
        $draft = $this->makeDraft($analyst);

        $item = $this->eventItem($region, $classification);
        unset($item['selected']);

        $this->actingAs($analyst)
            ->post("/ai-mapping/{$draft->id}/save", ['events' => [0 => $item]])
            ->assertSessionHasErrors('events');

        $this->assertDatabaseCount('events', 0);
        $this->assertSame(AiMappingDraft::STATUS_DRAFT, $draft->fresh()->status);
    }

    public function test_invalid_event_data_is_rejected(): void
    {
        [$classification, $region] = $this->catalog();
        $analyst = $this->makeUser(Role::ANALYST);
        $draft = $this->makeDraft($analyst);

        $cases = [
            'events.0.latitude' => ['latitude' => -7.98, 'longitude' => 112.63],
            'events.0.occurred_at' => ['occurred_at' => now('Asia/Jakarta')->addDay()->format('Y-m-d\TH:i')],
            'events.0.region_id' => ['region_id' => 9999],
            'events.0.event_classification_id' => ['event_classification_id' => 9999],
            'events.0.title' => ['title' => ''],
        ];

        foreach ($cases as $errorKey => $override) {
            $this->actingAs($analyst)
                ->post("/ai-mapping/{$draft->id}/save", ['events' => [
                    0 => $this->eventItem($region, $classification, $override),
                ]])
                ->assertSessionHasErrors($errorKey);
        }

        $this->assertDatabaseCount('events', 0);
        $this->assertSame(AiMappingDraft::STATUS_DRAFT, $draft->fresh()->status);
    }

    public function test_analyst_cannot_touch_another_analysts_draft(): void
    {
        [$classification, $region] = $this->catalog();
        $owner = $this->makeUser(Role::ANALYST);
        $other = $this->makeUser(Role::ANALYST);
        $draft = $this->makeDraft($owner);

        $this->actingAs($other)->get("/ai-mapping/{$draft->id}")->assertForbidden();
        $this->actingAs($other)
            ->post("/ai-mapping/{$draft->id}/save", ['events' => [0 => $this->eventItem($region, $classification)]])
            ->assertForbidden();
        $this->actingAs($other)->delete("/ai-mapping/{$draft->id}")->assertForbidden();

        $this->assertDatabaseCount('events', 0);
        $this->assertSame(AiMappingDraft::STATUS_DRAFT, $draft->fresh()->status);
    }

    public function test_draft_cannot_be_saved_twice(): void
    {
        [$classification, $region] = $this->catalog();
        $analyst = $this->makeUser(Role::ANALYST);
        $draft = $this->makeDraft($analyst);

        $payload = ['events' => [0 => $this->eventItem($region, $classification)]];

        $this->actingAs($analyst)->post("/ai-mapping/{$draft->id}/save", $payload)->assertSessionHasNoErrors();
        $this->actingAs($analyst)->post("/ai-mapping/{$draft->id}/save", $payload)->assertSessionHasErrors('draft');

        $this->assertDatabaseCount('events', 1);
    }

    public function test_draft_can_be_discarded_once(): void
    {
        $analyst = $this->makeUser(Role::ANALYST);
        $draft = $this->makeDraft($analyst);

        $this->actingAs($analyst)
            ->delete("/ai-mapping/{$draft->id}")
            ->assertRedirect(route('ai-mapping.index'))
            ->assertSessionHasNoErrors();

        $this->assertSame(AiMappingDraft::STATUS_DISCARDED, $draft->fresh()->status);

        $this->actingAs($analyst)->delete("/ai-mapping/{$draft->id}")->assertSessionHasErrors('draft');
    }

    public function test_saved_draft_cannot_be_discarded(): void
    {
        [$classification, $region] = $this->catalog();
        $analyst = $this->makeUser(Role::ANALYST);
        $draft = $this->makeDraft($analyst);

        $this->actingAs($analyst)
            ->post("/ai-mapping/{$draft->id}/save", ['events' => [0 => $this->eventItem($region, $classification)]]);

        $this->actingAs($analyst)->delete("/ai-mapping/{$draft->id}")->assertSessionHasErrors('draft');

        $this->assertSame(AiMappingDraft::STATUS_SAVED, $draft->fresh()->status);
        $this->assertDatabaseCount('events', 1);
    }

        public function test_analyze_keeps_a_hint_when_the_ai_gives_no_usable_date(): void
    {
        Http::fake([
            'ai.test/*' => Http::response($this->aiReply([
                ['title' => 'Tanpa Tanggal', 'occurred_at' => null],
                ['title' => 'Tanggal Relatif', 'occurred_at' => 'kemarin'],
                ['title' => 'Tanggal Lengkap', 'occurred_at' => '2026-11-14 07:30:00'],
            ]), 200),
            'nominatim.test/*' => Http::response([], 200),
        ]);

        $this->actingAs($this->makeUser(Role::ANALYST))
            ->post('/ai-mapping', $this->analyzePayload())
            ->assertSessionHasNoErrors();

        $result = AiMappingDraft::firstOrFail()->result;

        $this->assertNull($result[0]['occurred_at']);
        $this->assertSame('missing', $result[0]['occurred_at_note']);
        $this->assertNull($result[1]['occurred_at']);
        $this->assertSame('unreadable', $result[1]['occurred_at_note']);
        $this->assertSame('kemarin', $result[1]['occurred_at_raw']);
        $this->assertSame('2026-11-14T07:30', $result[2]['occurred_at']);
        $this->assertNull($result[2]['occurred_at_note']);
    }

    
    /** @return array{0: EventClassification, 1: Region, 2: SocialGroup} */
    private function catalog(): array
    {
        $classification = EventClassification::factory()->create(['name' => 'Kejadian']);
        EventClassification::factory()->create(['name' => 'Prestasi']);
        $region = Region::create(['code' => 'T-1', 'name' => 'Dago']);
        $group = SocialGroup::create(['name' => 'Karang Taruna Dago', 'group_type' => 'Karang Taruna']);

        return [$classification, $region, $group];
    }

    /** @return array{0: float, 1: float} */
    private function insideBandung(): array
    {
        $bounds = Event::BANDUNG_BOUNDS;

        return [
            round(($bounds['lat_min'] + $bounds['lat_max']) / 2, 6),
            round(($bounds['lng_min'] + $bounds['lng_max']) / 2, 6),
        ];
    }

    private function pastLocalTime(): string
    {
        return now('Asia/Jakarta')->subDays(3)->setTime(7, 30)->format('Y-m-d\TH:i');
    }

    private function makeUser(string $roleName): User
    {
        $user = User::factory()->create();
        $user->assignRole($roleName);

        return $user;
    }

    private function analyzePayload(array $override = []): array
    {
        return array_merge([
            'source_text' => 'Warga Dago menggelar kerja bakti membersihkan sungai pada Sabtu pagi.',
            'source_type' => Event::SOURCE_NEWS,
            'source_name' => 'Media Uji',
            'source_url' => 'https://contoh.test/berita',
        ], $override);
    }

    /** @param array<int, mixed> $events */
    private function aiReply(array $events): array
    {
        return ['choices' => [['message' => ['content' => json_encode(['events' => $events])]]]];
    }

    private function makeDraft(User $analyst): AiMappingDraft
    {
        return AiMappingDraft::create([
            'user_id' => $analyst->id,
            'source_type' => Event::SOURCE_NEWS,
            'source_name' => 'Media Uji',
            'source_url' => 'https://contoh.test/berita',
            'source_text' => 'Teks sumber uji untuk draf.',
            'model' => 'model-uji',
            'result' => [],
        ]);
    }

    private function eventItem(Region $region, EventClassification $classification, array $extra = []): array
    {
        return array_merge([
            'selected' => '1',
            'title' => 'Kerja Bakti Sungai',
            'description' => 'Warga membersihkan sungai.',
            'occurred_at' => $this->pastLocalTime(),
            'latitude' => -6.9175,
            'longitude' => 107.6191,
            'region_id' => $region->id,
            'event_classification_id' => $classification->id,
        ], $extra);
    }
}