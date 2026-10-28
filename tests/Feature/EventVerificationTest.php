<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EventVerificationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Peran sudah diisi oleh migration; ini hanya memastikan lengkap.
        Role::syncDefinitions();
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/events/verification')->assertRedirect('/login');
    }

    public function test_only_analyst_can_access_verification(): void
    {
        $event = Event::factory()->create();

        foreach ([Role::ADMIN, Role::CHRONICLER, Role::LEADER] as $roleName) {
            $user = User::factory()->create();
            $user->assignRole($roleName);

            $this->actingAs($user)->get('/events/verification')->assertForbidden();
            $this->actingAs($user)->get("/events/verification/{$event->id}")->assertForbidden();
            $this->actingAs($user)->patch("/events/verification/{$event->id}/approve")->assertForbidden();
            $this->actingAs($user)->patch("/events/verification/{$event->id}/reject", ['rejection_reason' => 'Tidak valid'])->assertForbidden();
        }

        $this->actingAs(User::factory()->create())->get('/events/verification')->assertForbidden();
        $this->assertSame(Event::STATUS_PENDING, $event->fresh()->status);
    }

    public function test_analyst_sees_pending_events_by_default(): void
    {
        Event::factory()->create(['title' => 'Event Menunggu']);
        Event::factory()->approved()->create(['title' => 'Event Disetujui']);

        $this->actingAs($this->analyst())
            ->get('/events/verification')
            ->assertOk()
            ->assertSee('Event Menunggu')
            ->assertDontSee('Event Disetujui');
    }

    public function test_analyst_can_filter_by_status(): void
    {
        Event::factory()->create(['title' => 'Event Menunggu']);
        Event::factory()->rejected()->create(['title' => 'Event Ditolak']);

        $this->actingAs($this->analyst())
            ->get('/events/verification?status=rejected')
            ->assertOk()
            ->assertSee('Event Ditolak')
            ->assertDontSee('Event Menunggu');

        $this->actingAs($this->analyst())
            ->get('/events/verification?status=all')
            ->assertSee('Event Ditolak')
            ->assertSee('Event Menunggu');
    }

    public function test_invalid_status_filter_falls_back_to_pending(): void
    {
        Event::factory()->create(['title' => 'Event Menunggu']);

        $this->actingAs($this->analyst())
            ->get('/events/verification?status=bogus')
            ->assertOk()
            ->assertSee('Event Menunggu');
    }

    public function test_analyst_can_view_event_detail(): void
    {
        $event = Event::factory()->create(['title' => 'Detail Event']);

        $this->actingAs($this->analyst())
            ->get("/events/verification/{$event->id}")
            ->assertOk()
            ->assertSee('Detail Event')
            ->assertSee('Setujui event');
    }

    public function test_analyst_can_approve_pending_event(): void
    {
        $analyst = $this->analyst();
        $event = Event::factory()->create();

        $this->actingAs($analyst)
            ->patch("/events/verification/{$event->id}/approve")
            ->assertRedirect('/events/verification')
            ->assertSessionHas('status');

        $event->refresh();
        $this->assertSame(Event::STATUS_APPROVED, $event->status);
        $this->assertSame($analyst->id, $event->verified_by);
        $this->assertNotNull($event->verified_at);
        $this->assertNull($event->rejection_reason);
    }

    public function test_analyst_can_reject_pending_event_with_reason(): void
    {
        $analyst = $this->analyst();
        $event = Event::factory()->create();

        $this->actingAs($analyst)
            ->patch("/events/verification/{$event->id}/reject", ['rejection_reason' => 'Lokasi tidak sesuai.'])
            ->assertRedirect('/events/verification')
            ->assertSessionHas('status');

        $event->refresh();
        $this->assertSame(Event::STATUS_REJECTED, $event->status);
        $this->assertSame($analyst->id, $event->verified_by);
        $this->assertSame('Lokasi tidak sesuai.', $event->rejection_reason);
    }

    public function test_rejection_requires_a_reason(): void
    {
        $event = Event::factory()->create();

        $this->actingAs($this->analyst())
            ->patch("/events/verification/{$event->id}/reject", ['rejection_reason' => ''])
            ->assertSessionHasErrors('rejection_reason');

        $this->assertSame(Event::STATUS_PENDING, $event->fresh()->status);
    }

    public function test_already_verified_event_cannot_be_changed(): void
    {
        $analyst = $this->analyst();
        $approved = Event::factory()->approved()->create();
        $rejected = Event::factory()->rejected()->create();

        $this->actingAs($analyst)->patch("/events/verification/{$approved->id}/reject", ['rejection_reason' => 'Terlambat menolak'])
            ->assertSessionHas('error');
        $this->actingAs($analyst)->patch("/events/verification/{$rejected->id}/approve")
            ->assertSessionHas('error');

        $this->assertSame(Event::STATUS_APPROVED, $approved->fresh()->status);
        $this->assertSame(Event::STATUS_REJECTED, $rejected->fresh()->status);
    }

    public function test_only_approved_events_are_included_by_approved_scope(): void
    {
        Event::factory()->create();
        Event::factory()->rejected()->create();
        $approved = Event::factory()->approved()->create();

        $this->assertSame([$approved->id], Event::approved()->pluck('id')->all());
    }

    private function analyst(): User
    {
        $user = User::factory()->create();
        $user->assignRole(Role::ANALYST);

        return $user;
    }
}