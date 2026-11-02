<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\EventClassification;
use App\Models\Region;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class MapComparisonController extends Controller
{
    /** Kotak batas Provinsi Jawa Barat (perkiraan). */
    private const JABAR = [
        'lat_min' => -7.82,
        'lat_max' => -5.90,
        'lng_min' => 106.37,
        'lng_max' => 108.85,
    ];

    public function index(Request $request): View
    {
        $request->validate([
            'a_dari' => ['nullable', 'date'],
            'a_sampai' => ['nullable', 'date', 'after_or_equal:a_dari'],
            'b_dari' => ['nullable', 'date'],
            'b_sampai' => ['nullable', 'date', 'after_or_equal:b_dari'],
            'klasifikasi' => ['nullable', 'integer'],
            'wilayah' => ['nullable', 'integer'],
        ], [
            'a_sampai.after_or_equal' => 'Peta A: tanggal akhir tidak boleh lebih awal dari tanggal mulai.',
            'b_sampai.after_or_equal' => 'Peta B: tanggal akhir tidak boleh lebih awal dari tanggal mulai.',
        ]);

        // Bawaan: Peta A = 6 bulan sebelum Peta B, Peta B = 6 bulan terakhir
        $tanggal = fn (string $key, Carbon $default) => $request->filled($key)
            ? Carbon::parse($request->input($key))
            : $default;

        $aDari = $tanggal('a_dari', now()->subMonths(12));
        $aSampai = $tanggal('a_sampai', now()->subMonths(6)->subDay());
        $bDari = $tanggal('b_dari', now()->subMonths(6));
        $bSampai = $tanggal('b_sampai', now());

        $ambil = fn (Carbon $dari, Carbon $sampai) => Event::query()
            ->approved()
            ->with(['classification', 'region'])
            ->whereBetween('latitude', [self::JABAR['lat_min'], self::JABAR['lat_max']])
            ->whereBetween('longitude', [self::JABAR['lng_min'], self::JABAR['lng_max']])
            ->whereBetween('occurred_at', [$dari->copy()->startOfDay(), $sampai->copy()->endOfDay()])
            ->when($request->filled('klasifikasi'), fn ($q) => $q->where('event_classification_id', $request->klasifikasi))
            ->when($request->filled('wilayah'), fn ($q) => $q->where('region_id', $request->wilayah))
            ->orderBy('occurred_at')
            ->get();

        $eventA = $ambil($aDari, $aSampai);
        $eventB = $ambil($bDari, $bSampai);

        $keTitik = fn (Collection $c) => $c->map(fn ($e) => [
            'title' => $e->title,
            'lat' => (float) $e->latitude,
            'lng' => (float) $e->longitude,
            'klasifikasi' => $e->classification?->name ?? '-',
            'wilayah' => $e->region?->name ?? '-',
            'waktu' => $e->occurred_at?->format('d M Y H:i'),
        ])->values();

        $ringkas = function (callable $kunci) use ($eventA, $eventB) {
            $ca = $eventA->countBy($kunci);
            $cb = $eventB->countBy($kunci);

            return $ca->keys()->merge($cb->keys())->unique()->sort()->values()->map(fn ($k) => [
                'nama' => $k,
                'a' => $ca[$k] ?? 0,
                'b' => $cb[$k] ?? 0,
                'selisih' => ($cb[$k] ?? 0) - ($ca[$k] ?? 0),
            ]);
        };

        $totalA = $eventA->count();
        $totalB = $eventB->count();

        return view('events.map-comparison.index', [
            'aDari' => $aDari, 'aSampai' => $aSampai,
            'bDari' => $bDari, 'bSampai' => $bSampai,
            'titikA' => $keTitik($eventA),
            'titikB' => $keTitik($eventB),
            'totalA' => $totalA,
            'totalB' => $totalB,
            'persen' => $totalA > 0 ? round(($totalB - $totalA) / $totalA * 100, 1) : null,
            'perKlasifikasi' => $ringkas(fn ($e) => $e->classification?->name ?? 'Tanpa klasifikasi'),
            'perWilayah' => $ringkas(fn ($e) => $e->region?->name ?? 'Tanpa wilayah'),
            'klasifikasiList' => EventClassification::orderBy('name')->get(),
            'wilayahList' => Region::orderBy('name')->get(),
            'jabar' => self::JABAR,
        ]);
    }
}