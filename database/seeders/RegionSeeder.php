<?php

namespace Database\Seeders;

use App\Models\Region;
use Illuminate\Database\Seeder;

class RegionSeeder extends Seeder
{
    /**
     * Wilayah DUMMY untuk pengembangan, bukan data wilayah resmi.
     * Ganti/tambah dengan data nyata saat sumbernya sudah ditetapkan tim.
     * Aman dijalankan berulang kali.
     */
    public function run(): void
    {
        $regions = [
            'DUMMY-01' => 'Wilayah A (dummy)',
            'DUMMY-02' => 'Wilayah B (dummy)',
            'DUMMY-03' => 'Wilayah C (dummy)',
            'DUMMY-04' => 'Wilayah D (dummy)',
            'DUMMY-05' => 'Wilayah E (dummy)',
            'DUMMY-06' => 'Wilayah F (dummy)',
        ];

        foreach ($regions as $code => $name) {
            Region::firstOrCreate(
                ['code' => $code],
                ['name' => $name, 'description' => 'Data dummy untuk pengembangan; bukan data wilayah resmi.']
            );
        }
    }
}