<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class AdminRoleTest extends TestCase
{
    use RefreshDatabase;

    public function test_regular_user_cannot_open_admin_page(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/admin/users')->assertForbidden();
    }

    public function test_admin_can_open_admin_page(): void
    {
        $adminRole = $this->createRole('Admin system');
        $fieldRole = $this->createRole('Pencatat Lapangan');
        $admin = User::factory()->create(['role_id' => $adminRole->id]);
        User::factory()->create();

        $this->actingAs($admin)
            ->get('/admin/users')
            ->assertOk()
            ->assertSee('Admin system')
            ->assertSee('value="'.$fieldRole->id.'"', false)
            ->assertSee('Pencatat Lapangan');
    }

    public function test_admin_can_change_another_users_role(): void
    {
        $adminRole = $this->createRole('Admin system');
        $admin = User::factory()->create(['role_id' => $adminRole->id]);
        $target = User::factory()->create();
        $targetRole = $this->createRole('Pencatat Lapangan');

        $this->actingAs($admin)
            ->patch("/admin/users/{$target->id}/role", ['role_id' => $targetRole->id])
            ->assertSessionHas('status');

        $this->assertSame($targetRole->id, $target->fresh()->role_id);
    }

    public function test_invalid_role_is_rejected(): void
    {
        $adminRole = $this->createRole('Admin system');
        $admin = User::factory()->create(['role_id' => $adminRole->id]);
        $target = User::factory()->create();

        $this->actingAs($admin)
            ->patch("/admin/users/{$target->id}/role", ['role_id' => 9999])
            ->assertSessionHasErrors('role_id');

        $this->assertNull($target->fresh()->role_id);
    }

    public function test_admin_cannot_demote_self(): void
    {
        $adminRole = $this->createRole('Admin system');
        $admin = User::factory()->create(['role_id' => $adminRole->id]);
        $otherRole = $this->createRole('Policy Maker');

        $this->actingAs($admin)
            ->patch("/admin/users/{$admin->id}/role", ['role_id' => $otherRole->id])
            ->assertSessionHas('error');

        $this->assertSame($adminRole->id, $admin->fresh()->role_id);
    }

    public function test_admin_can_delete_another_user(): void
    {
        $adminRole = $this->createRole('Admin system');
        $admin = User::factory()->create(['role_id' => $adminRole->id]);
        $target = User::factory()->create();

        $this->actingAs($admin)
            ->delete("/admin/users/{$target->id}")
            ->assertSessionHas('status');

        $this->assertDatabaseMissing('users', ['id' => $target->id]);
    }

    public function test_admin_cannot_delete_their_own_account(): void
    {
        $adminRole = $this->createRole('Admin system');
        $admin = User::factory()->create(['role_id' => $adminRole->id]);

        $this->actingAs($admin)
            ->delete("/admin/users/{$admin->id}")
            ->assertSessionHas('error');

        $this->assertDatabaseHas('users', ['id' => $admin->id]);
    }

    public function test_admin_can_delete_another_admin_without_removing_own_access(): void
    {
        $adminRole = $this->createRole('Admin system');
        $admin = User::factory()->create(['role_id' => $adminRole->id]);
        $targetAdmin = User::factory()->create(['role_id' => $adminRole->id]);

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

    private function createRole(string $name): Role
    {
        return Role::create([
            'name' => $name,
            'guard_name' => 'web',
        ]);
    }
}
