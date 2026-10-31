<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\EventClassification;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EventClassificationTest extends TestCase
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
        $this->get('/admin/event-classifications')->assertRedirect('/login');
    }

    public function test_non_admin_cannot_access_classification_pages(): void
    {
        $user = User::factory()->create();
        $classification = EventClassification::factory()->create();

        $this->actingAs($user)->get('/admin/event-classifications')->assertForbidden();
        $this->actingAs($user)->get('/admin/event-classifications/create')->assertForbidden();
        $this->actingAs($user)->post('/admin/event-classifications', ['name' => 'X'])->assertForbidden();
        $this->actingAs($user)->put("/admin/event-classifications/{$classification->id}", ['name' => 'Y'])->assertForbidden();
        $this->actingAs($user)->delete("/admin/event-classifications/{$classification->id}")->assertForbidden();

        $this->assertDatabaseMissing('event_classifications', ['name' => 'X']);
        $this->assertDatabaseHas('event_classifications', ['id' => $classification->id, 'name' => $classification->name]);
    }

    public function test_admin_can_list_classifications(): void
    {
        EventClassification::factory()->create(['name' => 'Prestasi']);

        $this->actingAs($this->admin())
            ->get('/admin/event-classifications')
            ->assertOk()
            ->assertSee('Prestasi');
    }

    public function test_admin_can_create_classification(): void
    {
        $this->actingAs($this->admin())
            ->post('/admin/event-classifications', ['name' => '  Kejadian  ', 'description' => 'Peristiwa sosial'])
            ->assertRedirect('/admin/event-classifications')
            ->assertSessionHas('status');

        $this->assertDatabaseHas('event_classifications', ['name' => 'Kejadian', 'description' => 'Peristiwa sosial']);
    }

    public function test_name_is_required_and_unique(): void
    {
        EventClassification::factory()->create(['name' => 'Inovasi']);
        $admin = $this->admin();

        $this->actingAs($admin)->post('/admin/event-classifications', ['name' => ''])
            ->assertSessionHasErrors('name');
        $this->actingAs($admin)->post('/admin/event-classifications', ['name' => 'Inovasi'])
            ->assertSessionHasErrors('name');

        $this->assertSame(1, EventClassification::count());
    }

    public function test_admin_can_update_classification(): void
    {
        $classification = EventClassification::factory()->create(['name' => 'Lama']);

        $this->actingAs($this->admin())
            ->put("/admin/event-classifications/{$classification->id}", ['name' => 'Baru'])
            ->assertRedirect('/admin/event-classifications')
            ->assertSessionHas('status');

        $this->assertSame('Baru', $classification->fresh()->name);
    }

    public function test_update_may_keep_its_own_name(): void
    {
        $classification = EventClassification::factory()->create(['name' => 'Prestasi']);

        $this->actingAs($this->admin())
            ->put("/admin/event-classifications/{$classification->id}", ['name' => 'Prestasi', 'description' => 'Diubah'])
            ->assertSessionHasNoErrors();

        $this->assertSame('Diubah', $classification->fresh()->description);
    }

    public function test_update_cannot_take_another_classifications_name(): void
    {
        EventClassification::factory()->create(['name' => 'Prestasi']);
        $other = EventClassification::factory()->create(['name' => 'Inovasi']);

        $this->actingAs($this->admin())
            ->put("/admin/event-classifications/{$other->id}", ['name' => 'Prestasi'])
            ->assertSessionHasErrors('name');

        $this->assertSame('Inovasi', $other->fresh()->name);
    }

    public function test_admin_can_delete_unused_classification(): void
    {
        $classification = EventClassification::factory()->create();

        $this->actingAs($this->admin())
            ->delete("/admin/event-classifications/{$classification->id}")
            ->assertSessionHas('status');

        $this->assertDatabaseMissing('event_classifications', ['id' => $classification->id]);
    }

    public function test_classification_in_use_cannot_be_deleted(): void
    {
        $classification = EventClassification::factory()->create();
        Event::factory()->create(['event_classification_id' => $classification->id]);

        $this->actingAs($this->admin())
            ->delete("/admin/event-classifications/{$classification->id}")
            ->assertSessionHas('error');

        $this->assertDatabaseHas('event_classifications', ['id' => $classification->id]);
    }

    private function admin(): User
    {
        $admin = User::factory()->create();
        $admin->assignRole(Role::ADMIN);

        return $admin;
    }
}