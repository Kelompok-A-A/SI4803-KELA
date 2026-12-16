<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;

class TrendReportExport implements FromCollection
{
    protected array $data;

    public function __construct(array $data)
    {
        $this->data = $data;
    }

    public function collection(): Collection
    {
        $rows = collect();

        // 1. Ringkasan aktivitas
        $rows->push(['LAPORAN TREN KEGIATAN']);
        $rows->push(['Tanggal laporan', $this->data['generatedAt']->format('d-m-Y H:i')]);
        $rows->push([]);
        $rows->push(['1. RINGKASAN AKTIVITAS']);
        $rows->push(['Total kegiatan disetujui', $this->data['totalActivities']]);
        $rows->push(['Jumlah wilayah aktif', $this->data['totalRegions']]);
        $rows->push(['Jumlah kelompok penggerak', $this->data['totalGroups']]);
        $rows->push([]);

        // 2. Peta sebaran kegiatan
        $rows->push(['2. PETA SEBARAN KEGIATAN']);
        $rows->push([
            'Nama Kegiatan',
            'Tanggal Kegiatan',
            'Wilayah',
            'Latitude',
            'Longitude',
        ]);

        foreach ($this->data['mapEvents'] as $event) {
            $rows->push([
                $event->title,
                $event->occurred_at?->format('d-m-Y'),
                $event->region?->name ?? 'Belum ditentukan',
                $event->latitude,
                $event->longitude,
            ]);
        }

        $rows->push([]);

        // 3. Statistik wilayah teraktif
        $rows->push(['3. STATISTIK WILAYAH TERAKTIF']);
        $rows->push(['Nama Wilayah', 'Jumlah Kegiatan']);

        foreach ($this->data['regionStats'] as $region) {
            $rows->push([
                $region->region_name,
                $region->total,
            ]);
        }

        $rows->push([]);

        // 4. Grafik tren kegiatan
        $rows->push(['4. GRAFIK TREN KEGIATAN']);
        $rows->push(['Bulan', 'Jumlah Kegiatan']);

        foreach ($this->data['activityTrend'] as $trend) {
            $rows->push([
                $trend['month'],
                $trend['total'],
            ]);
        }

        $rows->push([]);

        // 5. Daftar kelompok penggerak
        $rows->push(['5. DAFTAR KELOMPOK PENGGERAK']);
        $rows->push([
            'Nama Kelompok',
            'Jenis Kelompok',
            'Alamat',
            'Jumlah Kegiatan',
        ]);

        foreach ($this->data['groupStats'] as $group) {
            $rows->push([
                $group->name,
                $group->group_type,
                $group->address,
                $group->total_activities,
            ]);
        }

        $rows->push([]);

        // 6. Kesimpulan analisis
        $rows->push(['6. KESIMPULAN ANALISIS']);
        $rows->push([$this->data['conclusion']]);

        return $rows;
    }
}