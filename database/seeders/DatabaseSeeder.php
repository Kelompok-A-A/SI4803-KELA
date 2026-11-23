<?php

namespace Database\Seeders;

<<<<<<< Updated upstream
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
=======
>>>>>>> Stashed changes
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
<<<<<<< Updated upstream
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
=======
        $this->call(RoleSeeder::class);
    }
}
>>>>>>> Stashed changes
