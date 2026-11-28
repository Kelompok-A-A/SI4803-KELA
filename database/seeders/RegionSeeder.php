<?php

namespace Database\Seeders;

use App\Models\Region;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class RegionSeeder extends Seeder
{
    /**
     * 30 kecamatan Kota Bandung, Jawa Barat (nama mengikuti pembagian administrasi resmi).
     */
    private const KECAMATAN = [
        'Andir', 'Antapani', 'Arcamanik', 'Astana Anyar', 'Babakan Ciparay',
        'Bandung Kidul', 'Bandung Kulon', 'Bandung Wetan', 'Batununggal', 'Bojongloa Kaler',
        'Bojongloa Kidul', 'Buahbatu', 'Cibeunying Kaler', 'Cibeunying Kidul', 'Cibiru',
        'Cicendo', 'Cidadap', 'Cinambo', 'Coblong', 'Gedebage',
        'Kiaracondong', 'Lengkong', 'Mandalajati', 'Panyileukan', 'Rancasari',
        'Regol', 'Sukajadi', 'Sukasari', 'Sumur Bandung', 'Ujungberung',
    ];

    /**
     * Wilayah dummy lama dan kecamatan penggantinya. Barisnya diubah di tempat
     * (id tetap) agar event dan penugasan pencatat yang sudah ada tidak hilang.
     */
    private const LEGACY = [
        'DUMMY-01' => 'Coblong',
        'DUMMY-02' => 'Sumur Bandung',
        'DUMMY-03' => 'Bandung Wetan',
        'DUMMY-04' => 'Cicendo',
        'DUMMY-05' => 'Regol',
        'DUMMY-06' => 'Lengkong',
    ];

    /**
     * Catatan: kolom "code" adalah kode internal tim (BDG-<NAMA>), bukan kode
     * Kemendagri. Ubah di sini bila nanti ada data GeoJSON dengan kode resmi.
     * Aman dijalankan berulang kali.
     */
    public function run(): void
    {
        foreach (self::KECAMATAN as $name) {
            $code = 'BDG-'.Str::upper(Str::slug($name));
            $attributes = [
                'name' => $name,
                'description' => "Kecamatan {$name}, Kota Bandung.",
            ];

            $legacyCode = array_search($name, self::LEGACY, true);
            $legacy = $legacyCode !== false ? Region::where('code', $legacyCode)->first() : null;

            if ($legacy !== null && ! Region::where('code', $code)->exists()) {
                $legacy->update(['code' => $code] + $attributes);

                continue;
            }

            Region::updateOrCreate(['code' => $code], $attributes);
        }
    }
}