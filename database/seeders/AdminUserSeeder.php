<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    /**
     * Membuat akun admin pengembangan. Aman dijalankan berulang kali.
     * Hanya untuk lokal: jangan dipakai di lingkungan produksi.
     */
    public function run(): void
    {
        Role::syncDefinitions();

        $user = User::firstOrCreate(
            ['email' => 'admin@sigupm.test'],
            [
                'name' => 'Admin SIGUPM',
                'password' => 'Admin12345!',
            ]
        );

        if ($user->email_verified_at === null) {
            $user->forceFill(['email_verified_at' => now()])->save();
        }

        $user->assignRole(Role::ADMIN);

        $this->command->info('Admin account ready: admin@sigupm.test / Admin12345! (Admin system)');
    }
}