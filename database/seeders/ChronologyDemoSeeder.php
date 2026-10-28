<?php

namespace Database\Seeders;

use App\Models\Event;
use App\Models\EventClassification;
use App\Models\Region;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

class ChronologyDemoSeeder extends Seeder
{
    /**
     * Akun dan data dummy untuk menguji PBI #9. Hanya untuk lokal.
     * Aman dijalankan berulang kali.
     */
    public function run(): void
    {
        Role::syncDefinitions();

        $analyst = User::firstOrCreate(
            ['email' => 'analyst@sigupm.test'],
            ['name' => 'Analyst SIGUPM', 'password' => 'Analyst12345!']
        );
        $chronicler = User::firstOrCreate(
            ['email' => 'chronicler@sigupm.test'],
            ['name' => 'Chronicler SIGUPM', 'password' => 'Chronicler12345!']
        );

        foreach ([$analyst, $chronicler] as $user) {
            if ($user->email_verified_at === null) {
                $user->forceFill(['email_verified_at' => now()])->save();
            }
        }

        $analyst->assignRole('analyst');
        $chronicler->assignRole('chronicler');

        if (Event::where('title', 'like', '[Demo]%')->exists()) {
            $this->command->info('Event dummy sudah ada, dilewati.');
        } else {
            $klasifikasi = EventClassification::pluck('id');
            $wilayah = Region::pluck('id');

            for ($i = 1; $i <= 30; $i++) {
                Event::create([
                    'title' => "[Demo] Kejadian sosial #{$i}",
                    'description' => "Deskripsi singkat untuk kejadian sosial dummy nomor {$i}.",
                    'occurred_at' => now()->subDays(rand(1, 365))->setTime(rand(6, 20), rand(0, 59)),
                    'latitude' => -6.9 + mt_rand(-300, 300) / 1000,
                    'longitude' => 107.6 + mt_rand(-300, 300) / 1000,
                    'region_id' => $wilayah->isNotEmpty() ? $wilayah->random() : null,
                    'event_classification_id' => $klasifikasi->isNotEmpty() ? $klasifikasi->random() : null,
                    'recorded_by' => $chronicler->id,
                    'status' => $i % 7 === 0 ? 'rejected' : ($i % 6 === 0 ? 'pending' : 'approved'),
                ]);
            }
        }

        $this->command->info('Analyst: analyst@sigupm.test / Analyst12345!');
        $this->command->info('Chronicler: chronicler@sigupm.test / Chronicler12345!');
    }
}