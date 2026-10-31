<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminRoleTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Peran sudah diisi oleh migration; ini hanya memastikan lengkap.
        Role::syncDefinitions();
    }

    public function test_regular_user_cannot_open_admin_page(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/admin/users')->assertForbidden();
    }

    public function test_new_user_gets_default_user_role(): void
    {
        $user = User::factory()->create();

        $this->assertSame($this->role(Role::USER)->id, $user->fresh()->role_id);
        $this->assertSame(Role::USER, $user->fresh()->currentRoleValue());
    }

    public function test_admin_can_open_admin_page(): void
    {
        $admin = $this->makeUser(Role::ADMIN);
        User::factory()->create();
        $chronicler = $this->role(Role::CHRONICLER);

        $this->actingAs($admin)
            ->get('/admin/users')
            ->assertOk()
            ->assertSee('value="'.$chronicler->id.'"', false);
    }

    public function test_admin_can_change_another_users_role(): void
    {
        $admin = $this->makeUser(Role::ADMIN);
        $target = User::factory()->create();
        $targetRole = $this->role(Role::CHRONICLER);

        $this->actingAs($admin)
            ->patch("/admin/users/{$target->id}/role", ['role_id' => $targetRole->id])
            ->assertSessionHas('status');

        $this->assertSame($targetRole->id, $target->fresh()->role_id);
    }

    public function test_invalid_role_is_rejected(): void
    {
        $admin = $this->makeUser(Role::ADMIN);
        $target = User::factory()->create();

        $this->actingAs($admin)
            ->patch("/admin/users/{$target->id}/role", ['role_id' => 9999])
            ->assertSessionHasErrors('role_id');

        $this->assertSame($this->role(Role::USER)->id, $target->fresh()->role_id);
    }

    public function test_admin_cannot_demote_self(): void
    {
        $admin = $this->makeUser(Role::ADMIN);
        $otherRole = $this->role(Role::LEADER);

        $this->actingAs($admin)
            ->patch("/admin/users/{$admin->id}/role", ['role_id' => $otherRole->id])
            ->assertSessionHas('error');

        $this->assertSame($this->role(Role::ADMIN)->id, $admin->fresh()->role_id);
    }

    public function test_admin_can_delete_another_user(): void
    {
        $admin = $this->makeUser(Role::ADMIN);
        $target = User::factory()->create();

        $this->actingAs($admin)
            ->delete("/admin/users/{$target->id}")
            ->assertSessionHas('status');

        $this->assertDatabaseMissing('users', ['id' => $target->id]);
    }

    public function test_admin_cannot_delete_their_own_account(): void
    {
        $admin = $this->makeUser(Role::ADMIN);

        $this->actingAs($admin)
            ->delete("/admin/users/{$admin->id}")
            ->assertSessionHas('error');

        $this->assertDatabaseHas('users', ['id' => $admin->id]);
    }

    public function test_admin_can_delete_another_admin_without_removing_own_access(): void
    {
        $adminRole = $this->role(Role::ADMIN);
        $admin = $this->makeUser(Role::ADMIN);
        $targetAdmin = $this->makeUser(Role::ADMIN);

        $this->assertSame(2, User::where('role_id', $adminRole->id)->count());

        $this->actingAs($admin)
            ->delete("/admin/users/{$targetAdmin->id}")
            ->assertSessionHas('status');

        $this->assertDatabaseMissing('users', ['id' => $targetAdmin->id]);
        $this->assertSame($adminRole->id, $admin->fresh()->role_id);
    }

    public function test_regular_user_cannot_delete_an_account(): void
    {
        $user = User::factory()->create();
        $target = User::factory()->create();

        $this->actingAs($user)
            ->delete("/admin/users/{$target->id}")
            ->assertForbidden();

        $this->assertDatabaseHas('users', ['id' => $target->id]);
    }

    private function role(string $name): Role
    {
        return Role::where('name', $name)->firstOrFail();
    }

    private function makeUser(string $roleName): User
    {
        $user = User::factory()->create();
        $user->assignRole($roleName);

        return $user;
    }
}