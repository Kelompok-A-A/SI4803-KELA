<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $role = Role::firstOrCreate([
            'name' => 'Admin system',
            'guard_name' => 'web',
        ]);
        $user = User::firstOrCreate(
            ['email' => 'admin@sigupm.test'],
            [
                'name' => 'Admin SIGUPM',
                'password' => Hash::make('Admin12345!'),
                'email_verified_at' => now(),
            ]
        );

        if ($user->role_id !== $role->id) {
            $user->role()->associate($role);
            $user->save();
        }

        $this->command->info('Admin account created: admin@sigupm.test / Admin12345! (Admin system)');
    }
}
