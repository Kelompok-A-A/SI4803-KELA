<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
            EventClassificationSeeder::class,
            RegionSeeder::class,
        ]);

        // Akun DUMMY untuk pengembangan lokal saja (satu per peran),
        // bukan data resmi. Tidak dibuat di lingkungan selain "local".
        // Login: <peran>@example.com, kata sandi: password
        if (app()->environment('local')) {
            foreach (Role::DEFINITIONS as $name => $label) {
                $user = User::firstOrCreate(
                    ['email' => "{$name}@example.com"],
                    ['name' => "{$label} (dummy)", 'password' => 'password'],
                );

                $user->assignRole($name);
            }
        }
    }
} 