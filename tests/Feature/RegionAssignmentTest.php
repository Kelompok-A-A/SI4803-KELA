<?php

namespace Tests\Feature;

use App\Models\Region;
use App\Models\RegionAssignment;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegionAssignmentTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Role::syncDefinitions();
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/region-assignments')->assertRedirect('/login');
    }

    public function test_only_analyst_can_access_assignment_pages(): void
    {
        $region = $this->region('Wilayah A');
        $chronicler = $this->makeUser(Role::CHRONICLER);
        $assignment = RegionAssignment::create(['region_id' => $region->id, 'chronicler_id' => $chronicler->id]);

        foreach ([Role::USER, Role::ADMIN, Role::CHRONICLER, Role::LEADER] as $roleName) {
            $user = $this->makeUser($roleName);

            $this->actingAs($user)->get('/region-assignments')->assertForbidden();
            $this->actingAs($user)->post('/region-assignments', [
                'region_id' => $region->id,
                'chronicler_id' => $chronicler->id,
            ])->assertForbidden();
            $this->actingAs($user)->delete("/region-assignments/{$assignment->id}")->assertForbidden();
        }

        $this->assertDatabaseHas('region_assignments', ['id' => $assignment->id]);
    }

    public function test_analyst_sees_regions_and_their_chroniclers(): void
    {
        $assigned = $this->region('Wilayah Terisi', 'R-1');
        $this->region('Wilayah Kosong', 'R-2');
        $chronicler = $this->makeUser(Role::CHRONICLER, 'Budi Pencatat');
        RegionAssignment::create(['region_id' => $assigned->id, 'chronicler_id' => $chronicler->id]);

        $this->actingAs($this->makeUser(Role::ANALYST))
            ->get('/region-assignments')
            ->assertOk()
            ->assertSee('Wilayah Terisi')
            ->assertSee('Wilayah Kosong')
            ->assertSee('Budi Pencatat')
            ->assertSee('Belum ditugaskan')
            ->assertSee('1 dari 2 wilayah');
    }

    public function test_analyst_can_assign_chronicler_to_region(): void
    {
        $analyst = $this->makeUser(Role::ANALYST);
        $region = $this->region('Wilayah A');
        $chronicler = $this->makeUser(Role::CHRONICLER);

        $this->actingAs($analyst)
            ->post('/region-assignments', ['region_id' => $region->id, 'chronicler_id' => $chronicler->id])
            ->assertSessionHas('status');

        $this->assertDatabaseHas('region_assignments', [
            'region_id' => $region->id,
            'chronicler_id' => $chronicler->id,
            'assigned_by' => $analyst->id,
        ]);
    }

    public function test_region_cannot_have_two_chroniclers(): void
    {
        $region = $this->region('Wilayah A');
        $first = $this->makeUser(Role::CHRONICLER);
        $second = $this->makeUser(Role::CHRONICLER);
        RegionAssignment::create(['region_id' => $region->id, 'chronicler_id' => $first->id]);

        $this->actingAs($this->makeUser(Role::ANALYST))
            ->post('/region-assignments', ['region_id' => $region->id, 'chronicler_id' => $second->id])
            ->assertSessionHas('error');

        $this->assertSame(1, RegionAssignment::where('region_id', $region->id)->count());
        $this->assertSame($first->id, RegionAssignment::where('region_id', $region->id)->value('chronicler_id'));
    }

    public function test_only_chronicler_accounts_can_be_assigned(): void
    {
        $region = $this->region('Wilayah A');
        $notChronicler = $this->makeUser(Role::LEADER);

        $this->actingAs($this->makeUser(Role::ANALYST))
            ->post('/region-assignments', ['region_id' => $region->id, 'chronicler_id' => $notChronicler->id])
            ->assertSessionHasErrors('chronicler_id');

        $this->assertDatabaseCount('region_assignments', 0);
    }

    public function test_invalid_region_is_rejected(): void
    {
        $chronicler = $this->makeUser(Role::CHRONICLER);

        $this->actingAs($this->makeUser(Role::ANALYST))
            ->post('/region-assignments', ['region_id' => 9999, 'chronicler_id' => $chronicler->id])
            ->assertSessionHasErrors('region_id');

        $this->assertDatabaseCount('region_assignments', 0);
    }

    public function test_region_and_chronicler_are_required(): void
    {
        $this->actingAs($this->makeUser(Role::ANALYST))
            ->post('/region-assignments', [])
            ->assertSessionHasErrors(['region_id', 'chronicler_id']);
    }

    public function test_analyst_can_revoke_assignment(): void
    {
        $region = $this->region('Wilayah A');
        $chronicler = $this->makeUser(Role::CHRONICLER);
        $assignment = RegionAssignment::create(['region_id' => $region->id, 'chronicler_id' => $chronicler->id]);

        $this->actingAs($this->makeUser(Role::ANALYST))
            ->delete("/region-assignments/{$assignment->id}")
            ->assertSessionHas('status');

        $this->assertDatabaseMissing('region_assignments', ['id' => $assignment->id]);
        $this->assertDatabaseHas('regions', ['id' => $region->id]);
    }

    public function test_revoked_region_can_be_assigned_again(): void
    {
        $region = $this->region('Wilayah A');
        $first = $this->makeUser(Role::CHRONICLER);
        $second = $this->makeUser(Role::CHRONICLER);
        $assignment = RegionAssignment::create(['region_id' => $region->id, 'chronicler_id' => $first->id]);
        $analyst = $this->makeUser(Role::ANALYST);

        $this->actingAs($analyst)->delete("/region-assignments/{$assignment->id}");
        $this->actingAs($analyst)
            ->post('/region-assignments', ['region_id' => $region->id, 'chronicler_id' => $second->id])
            ->assertSessionHas('status');

        $this->assertSame($second->id, RegionAssignment::where('region_id', $region->id)->value('chronicler_id'));
    }

    public function test_page_shows_number_of_regions_per_chronicler(): void
    {
        $chronicler = $this->makeUser(Role::CHRONICLER, 'Siti Pencatat');
        $this->makeUser(Role::CHRONICLER, 'Andi Pencatat');
        RegionAssignment::create(['region_id' => $this->region('Wilayah A', 'R-1')->id, 'chronicler_id' => $chronicler->id]);
        RegionAssignment::create(['region_id' => $this->region('Wilayah B', 'R-2')->id, 'chronicler_id' => $chronicler->id]);

        $this->actingAs($this->makeUser(Role::ANALYST))
            ->get('/region-assignments')
            ->assertOk()
            ->assertSee('Siti Pencatat')
            ->assertSee('2 wilayah')
            ->assertSee('Andi Pencatat')
            ->assertSee('0 wilayah');
    }

    private function region(string $name, ?string $code = null): Region
    {
        return Region::create([
            'code' => $code ?? 'T-'.str_replace(' ', '-', $name),
            'name' => $name,
        ]);
    }

    private function makeUser(string $roleName, ?string $name = null): User
    {
        $user = User::factory()->create($name ? ['name' => $name] : []);
        $user->assignRole($roleName);

        return $user;
    }
}