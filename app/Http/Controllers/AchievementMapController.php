<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Region;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AchievementMapController extends Controller
{
    /** Kotak batas Kota Bandung (perkiraan), sama dengan peta perbandingan. */
    private const BANDUNG = [
        'lat_min' => -7.05,
        'lat_max' => -6.82,
        'lng_min' => 107.52,
        'lng_max' => 107.76,
    ];

    /** Nama klasifikasi yang dihitung (harus sama dengan data master klasifikasi). */
    private const JENIS = ['Prestasi', 'Inovasi'];

    public function index(Request $request): View
    {
        $request->validate([
            'dari' => ['nullable', 'date'],
            'sampai' => ['nullable', 'date', 'after_or_equal:dari'],
        ], [
            'sampai.after_or_equal' => 'Tanggal akhir tidak boleh lebih awal dari tanggal mulai.',
        ]);

        $dari = $request->filled('dari') ? Carbon::parse($request->input('dari')) : now()->subMonths(12);
        $sampai = $request->filled('sampai') ? Carbon::parse($request->input('sampai')) : now();

        // Event prestasi/inovasi yang sudah disetujui, di dalam Kota Bandung
        $events = Event::query()
            ->approved()
            ->with(['classification', 'region'])
            ->whereHas('classification', fn ($q) => $q->whereIn('name', self::JENIS))
            ->whereBetween('latitude', [self::BANDUNG['lat_min'], self::BANDUNG['lat_max']])
            ->whereBetween('longitude', [self::BANDUNG['lng_min'], self::BANDUNG['lng_max']])
            ->whereBetween('occurred_at', [$dari->copy()->startOfDay(), $sampai->copy()->endOfDay()])
            ->orderBy('occurred_at')
            ->get();

        $titik = $events->map(fn ($e) => [
            'id' => $e->id,
            'title' => $e->title,
            'lat' => (float) $e->latitude,
            'lng' => (float) $e->longitude,
            'jenis' => $e->classification?->name ?? '-',
            'wilayah_id' => $e->region_id,
            'wilayah' => $e->region?->name ?? 'Tanpa wilayah',
            'waktu' => $e->occurred_at?->format('d M Y H:i'),
        ])->values();

        return view('leader.achievement-map.index', [
            'dari' => $dari,
            'sampai' => $sampai,
            'titik' => $titik,
            'wilayahList' => Region::orderBy('name')->get(['id', 'name']),
            'batas' => self::BANDUNG,
        ]);
    }
}