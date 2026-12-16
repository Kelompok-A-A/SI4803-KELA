<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\EventClassification;
use App\Models\Region;
use App\Models\RegionAssignment;
use App\Models\Role;
use App\Models\User;
use App\Support\Navigation;
use Database\Seeders\EventClassificationSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** PBI 6: chronicler memilih klasifikasi event yang dibuat admin (master data PBI 7). */
class EventClassificationChoiceTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Role::syncDefinitions();
    }

    public function test_default_classifications_are_kejadian_prestasi_inovasi(): void
    {
        $this->seed(EventClassificationSeeder::class);

        foreach (['Kejadian', 'Prestasi', 'Inovasi'] as $name) {
            $this->assertDatabaseHas('event_classifications', ['name' => $name]);
        }
    }

    public function test_form_lists_classifications_created_by_admin(): void
    {
        EventClassification::create(['name' => 'Tradisi Buatan Admin']);
        [$chronicler] = $this->setup_chronicler();

        $this->actingAs($chronicler)
            ->get('/events/record/create')
            ->assertOk()
            ->assertSee('Tradisi Buatan Admin');
    }

    public function test_chronicler_can_record_event_with_chosen_classification(): void
    {
        $classification = EventClassification::create(['name' => 'Prestasi']);
        [$chronicler, $region] = $this->setup_chronicler();

        $this->actingAs($chronicler)
            ->post('/events/record', $this->payload($region, [
                'event_classification_id' => $classification->id,
            ]))
            ->assertRedirect(route('events.record.index'))
            ->assertSessionHasNoErrors();

        $this->assertSame(
            $classification->id,
            Event::firstOrFail()->event_classification_id
        );

        $this->actingAs($chronicler)
            ->get('/events/record')
            ->assertOk()
            ->assertSee('Prestasi');
    }

    public function test_classification_is_required(): void
    {
        [$chronicler, $region] = $this->setup_chronicler();

        $this->actingAs($chronicler)
            ->post('/events/record', $this->payload($region, [
                'event_classification_id' => '',
            ]))
            ->assertSessionHasErrors('event_classification_id');

        $this->assertDatabaseCount('events', 0);
    }

    public function test_unknown_classification_is_rejected(): void
    {
        [$chronicler, $region] = $this->setup_chronicler();

        $this->actingAs($chronicler)
            ->post('/events/record', $this->payload($region, [
                'event_classification_id' => 9999,
            ]))
            ->assertSessionHasErrors('event_classification_id');

        $this->assertDatabaseCount('events', 0);
    }

    public function test_chronicler_cannot_manage_classification_master_data(): void
    {
        $classification = EventClassification::create(['name' => 'Kejadian']);
        [$chronicler] = $this->setup_chronicler();

        $this->actingAs($chronicler)
            ->get('/admin/event-classifications')
            ->assertForbidden();

        $this->actingAs($chronicler)
            ->post('/admin/event-classifications', [
                'name' => 'Buatan Chronicler',
            ])
            ->assertForbidden();

        $this->actingAs($chronicler)
            ->put("/admin/event-classifications/{$classification->id}", [
                'name' => 'Diubah',
            ])
            ->assertForbidden();

        $this->actingAs($chronicler)
            ->delete("/admin/event-classifications/{$classification->id}")
            ->assertForbidden();

        $this->assertDatabaseHas('event_classifications', [
            'id' => $classification->id,
            'name' => 'Kejadian',
        ]);

        $this->assertDatabaseMissing('event_classifications', [
            'name' => 'Buatan Chronicler',
        ]);
    }

    public function test_chronicler_menu_has_no_separate_classification_item(): void
    {
        [$chronicler] = $this->setup_chronicler();

        $labels = collect(Navigation::forUser($chronicler))->pluck('label');

        $this->assertTrue($labels->contains('Catat event sosial'));
        $this->assertFalse($labels->contains('Klasifikasi event'));
    }

    /** @return array{0: User, 1: Region} */
    private function setup_chronicler(): array
    {
        $chronicler = User::factory()->create();
        $chronicler->assignRole(Role::CHRONICLER);

        $region = Region::create([
            'code' => 'T-1',
            'name' => 'Wilayah Uji',
        ]);

        RegionAssignment::create([
            'region_id' => $region->id,
            'chronicler_id' => $chronicler->id,
        ]);

        return [$chronicler, $region];
    }

    private function payload(Region $region, array $extra = []): array
    {
        return array_merge([
            'title' => 'Event uji PBI 6',
            'description' => 'Kronologi event uji PBI 6',
            'occurred_at' => now('Asia/Jakarta')->subHour()->format('Y-m-d\TH:i'),
            'latitude' => -6.9175,
            'longitude' => 107.6191,
            'region_id' => $region->id,
            'source_type' => Event::SOURCE_DIRECT,
        ], $extra);
    }
}