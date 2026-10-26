<?php

namespace Database\Seeders;

use App\Models\EventClassification;
use Illuminate\Database\Seeder;

class EventClassificationSeeder extends Seeder
{
    public function run(): void
    {
        $defaults = [
            'Kejadian' => 'Peristiwa sosial yang terjadi di masyarakat.',
            'Prestasi' => 'Pencapaian warga atau komunitas.',
            'Inovasi' => 'Gagasan atau karya baru dari warga atau komunitas.',
        ];

        foreach ($defaults as $name => $description) {
            EventClassification::firstOrCreate(['name' => $name], ['description' => $description]);
        }
    }
}
