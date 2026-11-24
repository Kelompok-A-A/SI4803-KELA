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
    /** Kotak batas Kota Bandung (perkiraan). */
    private const BANDUNG = [
        'lat_min' => -7.05,
        'lat_max' => -6.82,
        'lng_min' => 107.52,
        'lng_max' => 107.76,
    ];

    public function index(Request $request): View
    {
        $request->validate([
            'a_dari' => ['nullable', 'date'],
            'a_sampai' => ['nullable', 'date', 'after_or_equal:a_dari'],
            'b_dari' => ['nullable', 'date'],
            'b_sampai' => ['nullable', 'date', 'after_or_equal:b_dari'],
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
            ->whereBetween('latitude', [self::BANDUNG['lat_min'], self::BANDUNG['lat_max']])
            ->whereBetween('longitude', [self::BANDUNG['lng_min'], self::BANDUNG['lng_max']])
            ->whereBetween('occurred_at', [$dari->copy()->startOfDay(), $sampai->copy()->endOfDay()])
            ->orderBy('occurred_at')
            ->get();

        $keTitik = fn (Collection $c) => $c->map(fn ($e) => [
            'id' => $e->id,
            'title' => $e->title,
            'lat' => (float) $e->latitude,
            'lng' => (float) $e->longitude,
            'klasifikasi' => $e->classification?->name ?? 'Tanpa klasifikasi',
            'klasifikasi_id' => $e->event_classification_id,
            'wilayah' => $e->region?->name ?? 'Tanpa wilayah',
            'wilayah_id' => $e->region_id,
            'waktu' => $e->occurred_at?->format('d M Y H:i'),
        ])->values();

        return view('events.map-comparison.index', [
            'aDari' => $aDari, 'aSampai' => $aSampai,
            'bDari' => $bDari, 'bSampai' => $bSampai,
            'titikA' => $keTitik($ambil($aDari, $aSampai)),
            'titikB' => $keTitik($ambil($bDari, $bSampai)),
            'klasifikasiList' => EventClassification::orderBy('name')->get(['id', 'name']),
            'wilayahList' => Region::orderBy('name')->get(['id', 'name']),
            'batas' => self::BANDUNG,
        ]);
    }
}