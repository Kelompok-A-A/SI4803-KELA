<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\EventClassification;
use App\Models\Region;
use App\Models\RegionAssignment;
use App\Models\Role;
use App\Models\SocialGroup;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/** PBI 5: profil kelompok sosial dan lampiran bukti oleh Community Chronicler. */
class SocialGroupTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Role::syncDefinitions();
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/social-groups')->assertRedirect('/login');
    }

    public function test_only_chronicler_can_access_social_groups(): void
    {
        $group = SocialGroup::create([
            'name' => 'Kelompok A',
            'group_type' => 'Komunitas',
        ]);

        foreach ([Role::USER, Role::ADMIN, Role::ANALYST, Role::LEADER] as $roleName) {
            $user = $this->makeUser($roleName);

            $this->actingAs($user)->get('/social-groups')->assertForbidden();

            $this->actingAs($user)->post('/social-groups', [
                'name' => 'Percobaan',
                'group_type' => 'Komunitas',
            ])->assertForbidden();

            $this->actingAs($user)->delete("/social-groups/{$group->id}")->assertForbidden();
        }

        $this->assertDatabaseCount('social_groups', 1);
    }

    public function test_chronicler_can_create_social_group(): void
    {
        $this->actingAs($this->makeUser(Role::CHRONICLER))
            ->post('/social-groups', [
                'name' => 'Karang Taruna Uji',
                'group_type' => 'Karang Taruna',
                'description' => 'Deskripsi uji',
                'address' => 'Alamat uji',
            ])
            ->assertRedirect(route('social-groups.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('social_groups', [
            'name' => 'Karang Taruna Uji',
        ]);
    }

    public function test_name_and_type_are_required(): void
    {
        $this->actingAs($this->makeUser(Role::CHRONICLER))
            ->post('/social-groups', [])
            ->assertSessionHasErrors(['name', 'group_type']);

        $this->assertDatabaseCount('social_groups', 0);
    }

    public function test_group_name_must_be_unique(): void
    {
        SocialGroup::create([
            'name' => 'Kelompok A',
            'group_type' => 'Komunitas',
        ]);

        $this->actingAs($this->makeUser(Role::CHRONICLER))
            ->post('/social-groups', [
                'name' => 'Kelompok A',
                'group_type' => 'PKK',
            ])
            ->assertSessionHasErrors('name');

        $this->assertDatabaseCount('social_groups', 1);
    }

    public function test_chronicler_can_update_and_delete_group(): void
    {
        $group = SocialGroup::create([
            'name' => 'Kelompok A',
            'group_type' => 'Komunitas',
        ]);

        $chronicler = $this->makeUser(Role::CHRONICLER);

        $this->actingAs($chronicler)
            ->put("/social-groups/{$group->id}", [
                'name' => 'Kelompok B',
                'group_type' => 'PKK',
            ])
            ->assertRedirect(route('social-groups.index'));

        $this->assertDatabaseHas('social_groups', [
            'id' => $group->id,
            'name' => 'Kelompok B',
        ]);

        $this->actingAs($chronicler)
            ->delete("/social-groups/{$group->id}")
            ->assertRedirect(route('social-groups.index'));

        $this->assertDatabaseMissing('social_groups', [
            'id' => $group->id,
        ]);
    }

    public function test_index_show_and_edit_pages_render(): void
    {
        $group = SocialGroup::create([
            'name' => 'Kelompok Tampil',
            'group_type' => 'Komunitas',
        ]);

        $chronicler = $this->makeUser(Role::CHRONICLER);

        $this->actingAs($chronicler)
            ->get('/social-groups')
            ->assertOk()
            ->assertSee('Kelompok Tampil');

        $this->actingAs($chronicler)
            ->get("/social-groups/{$group->id}")
            ->assertOk()
            ->assertSee('Kelompok Tampil');

        $this->actingAs($chronicler)
            ->get("/social-groups/{$group->id}/edit")
            ->assertOk();
    }

    public function test_event_can_be_recorded_with_groups_and_attachments(): void
    {
        Storage::fake('public');

        [$chronicler, $region, $classification] = $this->recordingSetup();

        $group = SocialGroup::create([
            'name' => 'Kelompok A',
            'group_type' => 'Komunitas',
        ]);

        $this->actingAs($chronicler)
            ->post('/events/record', $this->eventPayload($region, $classification, [
                'social_group_ids' => [$group->id],
                'attachments' => [
                    UploadedFile::fake()->image('bukti1.jpg'),
                    UploadedFile::fake()->image('bukti2.png'),
                ],
            ]))
            ->assertRedirect(route('events.record.index'))
            ->assertSessionHasNoErrors();

        $event = Event::firstOrFail();

        $this->assertSame(
            [$group->id],
            $event->socialGroups()->pluck('social_groups.id')->all()
        );

        $this->assertCount(2, $event->attachments);

        foreach ($event->attachments as $attachment) {
            Storage::disk('public')->assertExists($attachment->file_path);
        }
    }

    public function test_groups_and_attachments_are_optional(): void
    {
        [$chronicler, $region, $classification] = $this->recordingSetup();

        $this->actingAs($chronicler)
            ->post('/events/record', $this->eventPayload($region, $classification))
            ->assertRedirect(route('events.record.index'))
            ->assertSessionHasNoErrors();

        $event = Event::firstOrFail();

        $this->assertCount(0, $event->socialGroups);
        $this->assertCount(0, $event->attachments);
    }

    public function test_non_image_attachment_is_rejected(): void
    {
        Storage::fake('public');

        [$chronicler, $region, $classification] = $this->recordingSetup();

        $this->actingAs($chronicler)
            ->post('/events/record', $this->eventPayload($region, $classification, [
                'attachments' => [
                    UploadedFile::fake()->create('dokumen.pdf', 100, 'application/pdf'),
                ],
            ]))
            ->assertSessionHasErrors('attachments.0');

        $this->assertDatabaseCount('events', 0);
        $this->assertDatabaseCount('event_attachments', 0);
    }

    public function test_attachment_larger_than_5mb_is_rejected(): void
    {
        Storage::fake('public');

        [$chronicler, $region, $classification] = $this->recordingSetup();

        $this->actingAs($chronicler)
            ->post('/events/record', $this->eventPayload($region, $classification, [
                'attachments' => [
                    UploadedFile::fake()->image('besar.jpg')->size(6000),
                ],
            ]))
            ->assertSessionHasErrors('attachments.0');

        $this->assertDatabaseCount('events', 0);
    }

    public function test_more_than_ten_attachments_are_rejected(): void
    {
        Storage::fake('public');

        [$chronicler, $region, $classification] = $this->recordingSetup();

        $files = [];

        for ($i = 0; $i < 11; $i++) {
            $files[] = UploadedFile::fake()->image("bukti{$i}.jpg");
        }

        $this->actingAs($chronicler)
            ->post('/events/record', $this->eventPayload($region, $classification, [
                'attachments' => $files,
            ]))
            ->assertSessionHasErrors('attachments');

        $this->assertDatabaseCount('events', 0);
    }

    public function test_unknown_social_group_is_rejected(): void
    {
        [$chronicler, $region, $classification] = $this->recordingSetup();

        $this->actingAs($chronicler)
            ->post('/events/record', $this->eventPayload($region, $classification, [
                'social_group_ids' => [9999],
            ]))
            ->assertSessionHasErrors('social_group_ids.0');

        $this->assertDatabaseCount('events', 0);
    }

    public function test_event_form_lists_social_groups(): void
    {
        SocialGroup::create([
            'name' => 'Kelompok Pilihan',
            'group_type' => 'PKK',
        ]);

        [$chronicler] = $this->recordingSetup();

        $this->actingAs($chronicler)
            ->get('/events/record/create')
            ->assertOk()
            ->assertSee('Kelompok Pilihan');
    }

    public function test_analyst_sees_groups_and_attachments_on_verification_page(): void
    {
        $event = Event::factory()->create([
            'title' => 'Event Dengan Bukti',
        ]);

        $group = SocialGroup::create([
            'name' => 'Kelompok Bukti',
            'group_type' => 'PKK',
        ]);

        $event->socialGroups()->attach($group->id);

        $event->attachments()->create([
            'file_path' => 'event-attachments/bukti-uji.jpg',
            'original_name' => 'bukti-uji.jpg',
            'mime_type' => 'image/jpeg',
            'file_size' => 100,
        ]);

        $this->actingAs($this->makeUser(Role::ANALYST))
            ->get("/events/verification/{$event->id}")
            ->assertOk()
            ->assertSee('Kelompok Bukti')
            ->assertSee('/storage/event-attachments/bukti-uji.jpg', false)
            ->assertSee('bukti-uji.jpg');
    }

    public function test_verification_page_handles_event_without_groups_or_attachments(): void
    {
        $event = Event::factory()->create();

        $this->actingAs($this->makeUser(Role::ANALYST))
            ->get("/events/verification/{$event->id}")
            ->assertOk()
            ->assertSee('Pencatat tidak menautkan kelompok sosial.')
            ->assertSee('Pencatat tidak melampirkan foto bukti.');
    }

    /** @return array{0: User, 1: Region, 2: EventClassification} */
    private function recordingSetup(): array
    {
        $chronicler = $this->makeUser(Role::CHRONICLER);

        $region = Region::create([
            'code' => 'T-1',
            'name' => 'Wilayah Uji',
        ]);

        RegionAssignment::create([
            'region_id' => $region->id,
            'chronicler_id' => $chronicler->id,
        ]);

        return [
            $chronicler,
            $region,
            EventClassification::factory()->create(),
        ];
    }

    private function eventPayload(
        Region $region,
        EventClassification $classification,
        array $extra = []
    ): array {
        return array_merge([
            'title' => 'Event uji PBI 5',
            'description' => 'Deskripsi uji',
            'occurred_at' => now('Asia/Jakarta')->subHour()->format('Y-m-d\TH:i'),
            'latitude' => -6.9175,
            'longitude' => 107.6191,
            'region_id' => $region->id,
            'event_classification_id' => $classification->id,
            'source_type' => Event::SOURCE_DIRECT,
        ], $extra);
    }

    private function makeUser(string $roleName): User
    {
        $user = User::factory()->create();
        $user->assignRole($roleName);

        return $user;
    }
}