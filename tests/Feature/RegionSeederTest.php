<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\Region;
use App\Models\RegionAssignment;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\RegionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** Data wilayah: 30 kecamatan Kota Bandung menggantikan wilayah dummy. */
class RegionSeederTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Role::syncDefinitions();
    }

    public function test_seeds_thirty_kecamatan_with_unique_codes(): void
    {
        $this->seed(RegionSeeder::class);

        $this->assertSame(30, Region::count());
        $this->assertSame(30, Region::query()->distinct()->count('code'));
        $this->assertTrue(Region::pluck('code')->every(fn ($code) => str_starts_with($code, 'BDG-')));
        $this->assertSame(0, Region::where('name', 'like', '%dummy%')->count());

        foreach (['Andir', 'Astana Anyar', 'Coblong', 'Sumur Bandung', 'Ujungberung'] as $name) {
            $this->assertDatabaseHas('regions', ['name' => $name]);
        }

        $this->assertSame(
            'Kecamatan Coblong, Kota Bandung.',
            Region::where('name', 'Coblong')->value('description')
        );
    }

    public function test_seeder_is_idempotent(): void
    {
        $this->seed(RegionSeeder::class);
        $this->seed(RegionSeeder::class);

        $this->assertSame(30, Region::count());
    }

    public function test_legacy_dummy_regions_are_renamed_in_place(): void
    {
        $legacy = Region::create(['code' => 'DUMMY-01', 'name' => 'Wilayah A (dummy)']);
        $event = Event::factory()->create(['region_id' => $legacy->id]);

        $chronicler = User::factory()->create();
        $chronicler->assignRole(Role::CHRONICLER);
        RegionAssignment::create(['region_id' => $legacy->id, 'chronicler_id' => $chronicler->id]);

        $this->seed(RegionSeeder::class);

        $legacy->refresh();

        $this->assertSame('Coblong', $legacy->name);
        $this->assertSame('BDG-COBLONG', $legacy->code);
        $this->assertSame($legacy->id, $event->fresh()->region_id);
        $this->assertDatabaseHas('region_assignments', [
            'region_id' => $legacy->id,
            'chronicler_id' => $chronicler->id,
        ]);
        $this->assertSame(30, Region::count());
    }

    public function test_regions_created_by_the_team_are_left_untouched(): void
    {
        Region::create(['code' => 'X-1', 'name' => 'Wilayah Khusus']);

        $this->seed(RegionSeeder::class);

        $this->assertSame(31, Region::count());
        $this->assertDatabaseHas('regions', ['code' => 'X-1', 'name' => 'Wilayah Khusus']);
    }
}