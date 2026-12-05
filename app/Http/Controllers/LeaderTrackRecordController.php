<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\EventClassification;
use App\Models\Region;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;

/**
 * PBI 30 - Policy maker (Community Leader): rekam jejak dinamika spasial-temporal
 * sebagai landasan objektif pengambilan keputusan.
 *
 * Sumber data: HANYA event berstatus disetujui analyst (Event::approved()),
 * di dalam batas Kota Bandung (sama dengan peta analyst).
 */
class LeaderTrackRecordController extends Controller
{
    private const TZ = 'Asia/Jakarta';

    private const BULAN = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

    private const BULAN_PENUH = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];

    public function index(Request $request): View
    {
        $request->validate([
            'dari' => ['nullable', 'date'],
            'sampai' => ['nullable', 'date', 'after_or_equal:dari'],
            'klasifikasi' => ['nullable', 'integer'],
            'wilayah' => ['nullable', 'integer'],
        ], [
            'sampai.after_or_equal' => 'Tanggal akhir tidak boleh lebih awal dari tanggal mulai.',
        ]);

        // Bawaan: 6 bulan terakhir.
        $sampai = $request->filled('sampai')
            ? Carbon::parse($request->input('sampai'), self::TZ)->startOfDay()
            : now(self::TZ)->startOfDay();

        $dari = $request->filled('dari')
            ? Carbon::parse($request->input('dari'), self::TZ)->startOfDay()
            : $sampai->copy()->subMonths(6)->addDay();

        if ($dari->gt($sampai)) {
            $sampai = $dari->copy();
        }

        // Periode pembanding: rentang waktu yang sama panjangnya, tepat sebelum periode ini.
        $jumlahHari = (int) round(abs($dari->diffInDays($sampai))) + 1;
        $sebelumSampai = $dari->copy()->subDay();
        $sebelumDari = $sebelumSampai->copy()->subDays($jumlahHari - 1);

        $batas = Event::BANDUNG_BOUNDS;

        $ambil = fn (Carbon $a, Carbon $b) => Event::query()
            ->approved()
            ->with(['classification', 'region'])
            ->whereBetween('latitude', [$batas['lat_min'], $batas['lat_max']])
            ->whereBetween('longitude', [$batas['lng_min'], $batas['lng_max']])
            ->whereBetween('occurred_at', [
                $a->copy()->startOfDay()->utc(),
                $b->copy()->endOfDay()->utc(),
            ])
            ->when($request->filled('klasifikasi'), fn ($q) => $q->where('event_classification_id', $request->input('klasifikasi')))
            ->when($request->filled('wilayah'), fn ($q) => $q->where('region_id', $request->input('wilayah')))
            ->orderBy('occurred_at')
            ->get();

        $sekarang = $ambil($dari, $sampai);
        $sebelum = $ambil($sebelumDari, $sebelumSampai);

        $total = $sekarang->count();
        $totalSebelum = $sebelum->count();

        $perWilayah = $this->ringkas($sekarang, $sebelum, fn ($e) => $e->region?->name ?? 'Tanpa wilayah');
        $perKlasifikasi = $this->ringkas($sekarang, $sebelum, fn ($e) => $e->classification?->name ?? 'Tanpa klasifikasi');
        $perBulan = $this->perBulan($sekarang, $dari, $sampai);

        $titik = $sekarang->map(fn ($e) => [
            'title' => $e->title,
            'lat' => (float) $e->latitude,
            'lng' => (float) $e->longitude,
            'klasifikasi' => $e->classification?->name ?? '-',
            'wilayah' => $e->region?->name ?? '-',
            'waktu' => $e->occurred_at?->timezone(self::TZ)->format('d M Y H:i'),
        ])->values();

        return view('leader.track-record', [
            'dari' => $dari,
            'sampai' => $sampai,
            'sebelumDari' => $sebelumDari,
            'sebelumSampai' => $sebelumSampai,
            'total' => $total,
            'totalSebelum' => $totalSebelum,
            'selisih' => $total - $totalSebelum,
            'persen' => $totalSebelum > 0 ? round(($total - $totalSebelum) / $totalSebelum * 100, 1) : null,
            'jumlahWilayah' => $perWilayah->where('sekarang', '>', 0)->count(),
            'perWilayah' => $perWilayah,
            'perKlasifikasi' => $perKlasifikasi,
            'perBulan' => $perBulan,
            'puncakBulan' => $perBulan->max('jumlah') ?: 0,
            'prioritas' => $perWilayah->where('sekarang', '>', 0)->take(3)->values(),
            'sorotan' => $this->sorotan($total, $perWilayah, $perKlasifikasi, $perBulan),
            'titik' => $titik,
            'batas' => $batas,
            'klasifikasiList' => EventClassification::orderBy('name')->get(),
            'wilayahList' => Region::orderBy('name')->get(),
        ]);
    }

    /** Hitung event per kelompok pada periode ini dan periode sebelumnya. */
    private function ringkas(Collection $sekarang, Collection $sebelum, callable $kunci): Collection
    {
        $cs = $sekarang->countBy($kunci);
        $cb = $sebelum->countBy($kunci);

        return $cs->keys()->merge($cb->keys())->unique()->values()
            ->map(fn ($k) => [
                'nama' => $k,
                'sekarang' => $cs[$k] ?? 0,
                'sebelum' => $cb[$k] ?? 0,
                'selisih' => ($cs[$k] ?? 0) - ($cb[$k] ?? 0),
            ])
            ->sortBy([['sekarang', 'desc'], ['nama', 'asc']])
            ->values();
    }

    /** Jumlah event per bulan (WIB) pada periode, termasuk bulan yang kosong. */
    private function perBulan(Collection $events, Carbon $dari, Carbon $sampai): Collection
    {
        $jumlah = $events
            ->countBy(fn ($e) => $e->occurred_at->timezone(self::TZ)->format('Y-m'));

        $hasil = collect();
        $kursor = $dari->copy()->startOfMonth();
        $akhir = $sampai->copy()->startOfMonth();

        while ($kursor->lte($akhir)) {
            $kunci = $kursor->format('Y-m');
            $hasil->push([
                'label' => self::BULAN[$kursor->month - 1] . ' ' . $kursor->format('y'),
                'bulan' => self::BULAN_PENUH[$kursor->month - 1],
                'jumlah' => $jumlah[$kunci] ?? 0,
            ]);
            $kursor->addMonth();
        }

        return $hasil;
    }

    /**
     * Sorotan otomatis berbasis aturan sederhana. Murni ringkasan data,
     * bukan rekomendasi kebijakan.
     *
     * @return list<string>
     */
    private function sorotan(int $total, Collection $perWilayah, Collection $perKlasifikasi, Collection $perBulan): array
    {
        if ($total === 0) {
            return [];
        }

        $hasil = [];

        $wilayah = $perWilayah->first();
        $persen = round($wilayah['sekarang'] / $total * 100);
        $hasil[] = "{$wilayah['nama']} adalah wilayah dengan event terbanyak: {$wilayah['sekarang']} dari {$total} event ({$persen}%).";

        $wilayahNaik = $perWilayah->where('selisih', '>', 0)->sortByDesc('selisih')->first();
        if ($wilayahNaik) {
            $hasil[] = "Peningkatan terbesar terjadi di {$wilayahNaik['nama']}: +{$wilayahNaik['selisih']} event dibanding periode sebelumnya.";
        }

        $wilayahTurun = $perWilayah->where('selisih', '<', 0)->sortBy('selisih')->first();
        if ($wilayahTurun) {
            $hasil[] = "Penurunan terbesar terjadi di {$wilayahTurun['nama']}: {$wilayahTurun['selisih']} event dibanding periode sebelumnya.";
        }

        $klasifikasi = $perKlasifikasi->first();
        $hasil[] = "Klasifikasi paling sering muncul: {$klasifikasi['nama']} ({$klasifikasi['sekarang']} event).";

        $klasifikasiNaik = $perKlasifikasi->where('selisih', '>', 0)->sortByDesc('selisih')->first();
        if ($klasifikasiNaik) {
            $hasil[] = "Klasifikasi yang paling meningkat: {$klasifikasiNaik['nama']} (+{$klasifikasiNaik['selisih']}).";
        }

        $puncak = $perBulan->sortByDesc('jumlah')->first();
        if ($puncak && $puncak['jumlah'] > 0) {
            $hasil[] = "Bulan dengan event terbanyak: {$puncak['bulan']} ({$puncak['jumlah']} event).";
        }

        return $hasil;
    }
}