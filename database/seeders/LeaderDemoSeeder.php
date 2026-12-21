<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

class LeaderDemoSeeder extends Seeder
{
    /**
     * Akun Community Leader untuk menguji PBI #17 dan #18. Hanya untuk lokal.
     * Aman dijalankan berulang kali.
     */
    public function run(): void
    {
        Role::syncDefinitions();

        $leader = User::firstOrCreate(
            ['email' => 'leader@example.com'],
            ['name' => 'Leader SIGUPM', 'password' => 'password']
        );

        if ($leader->email_verified_at === null) {
            $leader->forceFill(['email_verified_at' => now()])->save();
        }

        $leader->assignRole('leader');

        $this->command->info('Leader: leader@example.com / password');
    }
}