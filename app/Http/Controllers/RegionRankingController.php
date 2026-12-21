<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\EventClassification;
use App\Models\Region;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class RegionRankingController extends Controller
{
    /** Klasifikasi yang dianggap positif. Harus sama dengan data master. */
    private const POSITIF = ['Prestasi', 'Inovasi'];

    /** Klasifikasi yang dianggap perlu diwaspadai. */
    private const KEJADIAN = 'Kejadian';

    public function index(Request $request): View
    {
        $request->validate([
            'dari' => ['nullable', 'date'],
            'sampai' => ['nullable', 'date', 'after_or_equal:dari'],
        ], [
            'sampai.after_or_equal' => 'Tanggal akhir tidak boleh lebih awal dari tanggal mulai.',
        ]);

        // Periode saat ini (bawaan: 6 bulan terakhir)
        $sampai = $request->filled('sampai') ? Carbon::parse($request->input('sampai')) : now();
        $dari = $request->filled('dari') ? Carbon::parse($request->input('dari')) : $sampai->copy()->subMonths(6);

        // Periode pembanding: rentang yang sama panjang tepat sebelum periode saat ini
        $hari = max(1, (int) abs($dari->copy()->startOfDay()->diffInDays($sampai->copy()->startOfDay())) + 1);
        $sebelumSampai = $dari->copy()->subDay();
        $sebelumDari = $sebelumSampai->copy()->subDays($hari - 1);

        $kelas = EventClassification::pluck('name', 'id');

        $ambil = fn (Carbon $a, Carbon $b) => Event::query()
            ->approved()
            ->whereNotNull('region_id')
            ->whereBetween('occurred_at', [$a->copy()->startOfDay(), $b->copy()->endOfDay()])
            ->get(['id', 'region_id', 'event_classification_id', 'occurred_at'])
            ->groupBy('region_id')
            ->map(function (Collection $g) use ($kelas) {
                $nama = fn ($e) => $kelas[$e->event_classification_id] ?? null;

                return [
                    'positif' => $g->filter(fn ($e) => in_array($nama($e), self::POSITIF, true))->count(),
                    'kejadian' => $g->filter(fn ($e) => $nama($e) === self::KEJADIAN)->count(),
                    'total' => $g->count(),
                    'terakhir' => $g->max('occurred_at'),
                ];
            });

        $sekarang = $ambil($dari, $sampai);
        $sebelum = $ambil($sebelumDari, $sebelumSampai);
        $kosong = ['positif' => 0, 'kejadian' => 0, 'total' => 0, 'terakhir' => null];

        $data = Region::orderBy('name')->get()->map(fn ($r) => [
            'region' => $r,
            'now' => $sekarang->get($r->id, $kosong),
            'prev' => $sebelum->get($r->id, $kosong),
        ]);

        $maxPositif = max(1, $data->max(fn ($d) => $d['now']['positif']) ?? 0);
        $maxKejadian = max(1, $data->max(fn ($d) => $d['now']['kejadian']) ?? 0);
        $rataPositif = $data->avg(fn ($d) => $d['now']['positif']) ?? 0;
        $rataKejadian = $data->avg(fn ($d) => $d['now']['kejadian']) ?? 0;

        $hasil = $data->map(function ($d) use ($maxPositif, $maxKejadian, $rataPositif, $rataKejadian) {
            $n = $d['now'];
            $p = $d['prev'];
            $skor = 0.0;
            $alasan = [];

            // 1) Sedikitnya prestasi dan inovasi (maks. 40 poin)
            $skor += 40 * (1 - $n['positif'] / $maxPositif);
            if ($n['total'] === 0) {
                $alasan[] = 'Belum ada event tercatat pada periode ini.';
            } elseif ($n['positif'] === 0) {
                $alasan[] = 'Tidak ada prestasi atau inovasi pada periode ini.';
            } elseif ($n['positif'] < $rataPositif) {
                $alasan[] = "Prestasi dan inovasi ({$n['positif']}) di bawah rata-rata wilayah ("
                    .round($rataPositif, 1).').';
            }

            // 2) Penurunan dibanding periode sebelumnya (maks. 30 poin)
            if ($p['positif'] > $n['positif']) {
                $turun = ($p['positif'] - $n['positif']) / $p['positif'];
                $skor += 30 * $turun;
                $alasan[] = "Prestasi dan inovasi turun dari {$p['positif']} menjadi {$n['positif']} ("
                    .round($turun * 100).'%).';
            }

            // 3) Banyaknya kejadian (maks. 30 poin)
            $skor += 30 * $n['kejadian'] / $maxKejadian;
            if ($n['kejadian'] > 0 && $n['kejadian'] > $rataKejadian) {
                $alasan[] = "Jumlah kejadian ({$n['kejadian']}) di atas rata-rata ("
                    .round($rataKejadian, 1).').';
            }

            if ($alasan === []) {
                $alasan[] = 'Tidak ada indikator yang menonjol pada periode ini.';
            }

            $skor = round($skor, 1);
            $tingkat = $skor >= 60 ? 'Tinggi' : ($skor >= 30 ? 'Sedang' : 'Rendah');
            $saran = match ($tingkat) {
                'Tinggi' => 'Prioritaskan pendampingan dan pembinaan segera.',
                'Sedang' => 'Pantau berkala dan beri dukungan terarah.',
                default => 'Pertahankan dan jadikan contoh bagi wilayah lain.',
            };

            return [
                'nama' => $d['region']->name,
                'skor' => $skor,
                'tingkat' => $tingkat,
                'alasan' => $alasan,
                'saran' => $saran,
                'positif_now' => $n['positif'],
                'positif_prev' => $p['positif'],
                'kejadian_now' => $n['kejadian'],
                'kejadian_prev' => $p['kejadian'],
                'terakhir' => $n['terakhir'],
            ];
        })
            ->sortBy([['skor', 'desc'], ['nama', 'asc']])
            ->values()
            ->map(fn ($h, $i) => $h + ['peringkat' => $i + 1]);

        return view('leader.region-ranking.index', [
            'hasil' => $hasil,
            'jumlah' => $hasil->countBy('tingkat'),
            'dari' => $dari,
            'sampai' => $sampai,
            'sebelumDari' => $sebelumDari,
            'sebelumSampai' => $sebelumSampai,
        ]);
    }
}