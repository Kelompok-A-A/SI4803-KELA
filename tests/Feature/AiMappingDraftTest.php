<?php

namespace Tests\Feature;

use App\Models\AiMappingDraft;
use App\Models\Event;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** PBI 11: tabel audit draf pemetaan AI. */
class AiMappingDraftTest extends TestCase
{
    use RefreshDatabase;

    public function test_draft_stores_result_as_array_and_defaults_to_draft_status(): void
    {
        $draft = AiMappingDraft::create([
            'user_id' => User::factory()->create()->id,
            'source_type' => Event::SOURCE_NEWS,
            'source_name' => 'Media Uji',
            'source_url' => 'https://contoh.test/berita',
            'source_text' => 'Teks berita uji.',
            'model' => 'model-uji',
            'result' => [['title' => 'Event usulan', 'region' => null]],
        ]);

        $fresh = $draft->fresh();

        $this->assertSame(AiMappingDraft::STATUS_DRAFT, $fresh->status);
        $this->assertSame('Event usulan', $fresh->result[0]['title']);
        $this->assertNull($fresh->result[0]['region']);
    }

    public function test_draft_can_be_linked_to_created_events(): void
    {
        $draft = $this->makeDraft();
        $event = Event::factory()->create();

        $draft->events()->attach($event->id);

        $this->assertTrue($draft->fresh()->events->contains($event));
    }

    public function test_event_cannot_belong_to_two_drafts(): void
    {
        $event = Event::factory()->create();

        $this->makeDraft()->events()->attach($event->id);

        $this->expectException(\Illuminate\Database\QueryException::class);

        $this->makeDraft()->events()->attach($event->id);
    }

    public function test_deleting_draft_keeps_the_event(): void
    {
        $draft = $this->makeDraft();
        $event = Event::factory()->create();
        $draft->events()->attach($event->id);

        $draft->delete();

        $this->assertDatabaseMissing('ai_mapping_draft_event', ['event_id' => $event->id]);
        $this->assertDatabaseHas('events', ['id' => $event->id]);
    }

    public function test_deleting_event_removes_only_the_link(): void
    {
        $draft = $this->makeDraft();
        $event = Event::factory()->create();
        $draft->events()->attach($event->id);

        $event->delete();

        $this->assertDatabaseMissing('ai_mapping_draft_event', ['event_id' => $event->id]);
        $this->assertDatabaseHas('ai_mapping_drafts', ['id' => $draft->id]);
    }

    public function test_deleting_the_user_removes_their_drafts(): void
    {
        $draft = $this->makeDraft();

        $draft->user->delete();

        $this->assertDatabaseMissing('ai_mapping_drafts', ['id' => $draft->id]);
    }

    private function makeDraft(): AiMappingDraft
    {
        return AiMappingDraft::create([
            'user_id' => User::factory()->create()->id,
            'source_text' => 'Teks sumber uji.',
        ]);
    }
}