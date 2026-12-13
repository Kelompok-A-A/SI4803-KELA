<?php

namespace Tests\Feature;

use App\Models\AiMappingDraft;
use App\Models\Event;
use App\Models\EventClassification;
use App\Models\Region;
use App\Models\Role;
use App\Models\SocialGroup;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\MessageBag;
use Illuminate\Support\ViewErrorBag;
use Tests\TestCase;

/** PBI 11: halaman input dan halaman tinjau pemetaan AI. */
class AiMappingPagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Role::syncDefinitions();
    }

    public function test_index_shows_form_and_only_own_drafts(): void
    {
        $analyst = $this->makeAnalyst();
        $other = $this->makeAnalyst();

        $this->makeDraft($analyst, ['source_name' => 'Sumber Saya']);
        $this->makeDraft($other, ['source_name' => 'Sumber Orang Lain']);

        $this->actingAs($analyst)
            ->get('/ai-mapping')
            ->assertOk()
            ->assertSee('Pemetaan AI')
            ->assertSee('name="source_text"', false)
            ->assertSee(route('ai-mapping.analyze'), false)
            ->assertSee('Sumber Saya')
            ->assertSee('Menunggu tinjauan')
            ->assertDontSee('Sumber Orang Lain');
    }

    public function test_index_shows_empty_state(): void
    {
        $this->actingAs($this->makeAnalyst())
            ->get('/ai-mapping')
            ->assertOk()
            ->assertSee('Belum ada analisis');
    }

    public function test_review_page_shows_proposals_and_save_form(): void
    {
        [$classification, $region, $group] = $this->catalog();
        $analyst = $this->makeAnalyst();
        $draft = $this->makeDraft($analyst, [
            'source_url' => 'https://contoh.test/berita',
            'result' => [$this->proposal($classification, $region, $group)],
        ]);

        $this->actingAs($analyst)
            ->get("/ai-mapping/{$draft->id}")
            ->assertOk()
            ->assertSee('Tinjau Hasil Analisis AI')
            ->assertSee('Kerja Bakti Sungai')
            ->assertSee('Warga membersihkan sungai.')
            ->assertSee('Sungai Cikapundung, Bandung')
            ->assertSee('Karang Taruna Dago')
            ->assertSee('Warga')
            ->assertSee('Simpan event terpilih')
            ->assertSee('https://contoh.test/berita')
            ->assertSee(route('ai-mapping.save', $draft), false)
            ->assertSee('id="map-0"', false);
    }

    public function test_review_page_for_saved_draft_lists_events_without_form(): void
    {
        $analyst = $this->makeAnalyst();
        $draft = $this->makeDraft($analyst, ['status' => AiMappingDraft::STATUS_SAVED]);
        $event = Event::factory()->create(['title' => 'Event Tersimpan']);
        $draft->events()->attach($event->id);

        $this->actingAs($analyst)
            ->get("/ai-mapping/{$draft->id}")
            ->assertOk()
            ->assertSee('Event Tersimpan')
            ->assertSee(route('events.verification.show', $event), false)
            ->assertDontSee('Simpan event terpilih');
    }

    public function test_review_page_for_discarded_draft_has_no_form(): void
    {
        $analyst = $this->makeAnalyst();
        $draft = $this->makeDraft($analyst, ['status' => AiMappingDraft::STATUS_DISCARDED]);

        $this->actingAs($analyst)
            ->get("/ai-mapping/{$draft->id}")
            ->assertOk()
            ->assertSee('sudah dibuang')
            ->assertDontSee('Simpan event terpilih');
    }

    public function test_validation_errors_are_shown_next_to_the_event(): void
    {
        [$classification, $region, $group] = $this->catalog();
        $analyst = $this->makeAnalyst();
        $draft = $this->makeDraft($analyst, [
            'result' => [$this->proposal($classification, $region, $group)],
        ]);

        $errors = (new ViewErrorBag)->put('default', new MessageBag([
            'events.0.latitude' => ['Lokasi event ke-1 harus berada di dalam wilayah Kota Bandung.'],
        ]));

        $this->actingAs($analyst)
            ->withSession(['errors' => $errors])
            ->get("/ai-mapping/{$draft->id}")
            ->assertOk()
            ->assertSee('Lokasi event ke-1 harus berada di dalam wilayah Kota Bandung.');
    }

        public function test_review_page_prefills_dates_and_explains_missing_ones(): void
    {
        [$classification, $region, $group] = $this->catalog();
        $analyst = $this->makeAnalyst();

        $complete = $this->proposal($classification, $region, $group);
        $missing = array_merge($complete, [
            'title' => 'Tanpa Tanggal',
            'occurred_at' => null,
            'occurred_at_note' => 'missing',
            'occurred_at_raw' => null,
        ]);
        $dateOnly = array_merge($complete, [
            'title' => 'Hanya Tanggal',
            'occurred_at' => '2026-11-14T00:00',
            'occurred_at_note' => 'date_only',
            'occurred_at_raw' => '2026-11-14',
        ]);

        $draft = $this->makeDraft($analyst, ['result' => [$complete, $missing, $dateOnly]]);

        $this->actingAs($analyst)
            ->get("/ai-mapping/{$draft->id}")
            ->assertOk()
            ->assertSee('value="2026-11-14T07:30"', false)
            ->assertSee('value="2026-11-14T00:00"', false)
            ->assertSee('AI tidak menemukan tanggal kejadian pada teks. Isi secara manual.')
            ->assertSee('Jam tidak disebut di teks, diisi 00:00. Sesuaikan jika perlu.');
    }

    private function makeAnalyst(): User
    {
        $user = User::factory()->create();
        $user->assignRole(Role::ANALYST);

        return $user;
    }

    /** @return array{0: EventClassification, 1: Region, 2: SocialGroup} */
    private function catalog(): array
    {
        return [
            EventClassification::factory()->create(['name' => 'Kejadian']),
            Region::create(['code' => 'T-1', 'name' => 'Dago']),
            SocialGroup::create(['name' => 'Karang Taruna Dago', 'group_type' => 'Karang Taruna']),
        ];
    }

    private function proposal(EventClassification $classification, Region $region, SocialGroup $group): array
    {
        return [
            'title' => 'Kerja Bakti Sungai',
            'description' => 'Warga membersihkan sungai.',
            'occurred_at' => '2026-11-14T07:30',
            'location_name' => 'Sungai Cikapundung',
            'latitude' => -6.9175,
            'longitude' => 107.6191,
            'location_label' => 'Sungai Cikapundung, Bandung',
            'event_classification_id' => $classification->id,
            'region_id' => $region->id,
            'social_group_ids' => [$group->id],
            'unmatched_groups' => ['Warga'],
        ];
    }

    private function makeDraft(User $analyst, array $override = []): AiMappingDraft
    {
        return AiMappingDraft::create(array_merge([
            'user_id' => $analyst->id,
            'source_type' => Event::SOURCE_NEWS,
            'source_name' => 'Media Uji',
            'source_url' => null,
            'source_text' => 'Teks sumber uji untuk draf.',
            'model' => 'model-uji',
            'result' => [],
            'status' => AiMappingDraft::STATUS_DRAFT,
        ], $override));
    }
}