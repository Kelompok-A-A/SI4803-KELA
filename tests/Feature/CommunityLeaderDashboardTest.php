<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CommunityLeaderDashboardTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Role::syncDefinitions();
    }

    private function createLeader(): User
    {
        $user = User::factory()->create();
        $user->assignRole(Role::LEADER);

        return $user;
    }

    public function test_community_leader_can_access_dashboard(): void
    {
        $user = $this->createLeader();

        $response = $this->actingAs($user)
            ->get(route('leader.dashboard'));

        $response->assertOk();
        $response->assertViewIs('dashboard.leader');
    }

    public function test_community_leader_can_access_morphogenetic_page(): void
    {
        $user = $this->createLeader();

        $response = $this->actingAs($user)
            ->get(route('leader.morphogenetic'));

        $response->assertOk();
        $response->assertViewIs('dashboard.morphogenetic');
    }

    public function test_guest_cannot_access_community_leader_dashboard(): void
    {
        $response = $this->get(route('leader.dashboard'));

        $response->assertRedirect(route('login'));
    }

    public function test_guest_cannot_access_morphogenetic_page(): void
    {
        $response = $this->get(route('leader.morphogenetic'));

        $response->assertRedirect(route('login'));
    }
}
