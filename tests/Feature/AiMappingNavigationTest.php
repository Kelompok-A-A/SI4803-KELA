<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\User;
use App\Support\Navigation;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** PBI 11: menu Pemetaan AI hanya untuk analyst. */
class AiMappingNavigationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Role::syncDefinitions();
    }

    public function test_analyst_menu_has_working_ai_mapping_item(): void
    {
        $items = collect(Navigation::forUser($this->makeUser(Role::ANALYST)));
        $item = $items->firstWhere('label', 'Pemetaan AI');

        $this->assertNotNull($item);
        $this->assertSame(route('ai-mapping.index'), $item['url']);
    }

    public function test_other_roles_do_not_see_ai_mapping_menu(): void
    {
        foreach ([Role::USER, Role::ADMIN, Role::CHRONICLER, Role::LEADER] as $roleName) {
            $labels = collect(Navigation::forUser($this->makeUser($roleName)))->pluck('label');

            $this->assertFalse($labels->contains('Pemetaan AI'), "Peran {$roleName} tidak boleh melihat menu ini.");
        }
    }

    public function test_analyst_dashboard_shows_the_menu(): void
    {
        $this->actingAs($this->makeUser(Role::ANALYST))
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('Pemetaan AI');
    }

    private function makeUser(string $roleName): User
    {
        $user = User::factory()->create();
        $user->assignRole($roleName);

        return $user;
    }
}