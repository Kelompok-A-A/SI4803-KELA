<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold tracking-tight text-slate-900 dark:text-slate-100">
            {{ __('Peringkat Wilayah yang Perlu Perhatian') }}
        </h2>
    </x-slot>

    @php
        $input = 'mt-1 block w-full rounded-xl border-slate-300 bg-white text-sm text-slate-900 focus:border-teal-600 focus:ring-teal-600 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100';
        $label = 'block text-xs font-semibold text-slate-500 dark:text-slate-400';
        $card = 'rounded-2xl border border-slate-200 bg-white p-4 dark:border-slate-800 dark:bg-slate-900';
        $badge = [
            'Tinggi' => 'bg-red-50 text-red-800 dark:bg-red-500/10 dark:text-red-300',
            'Sedang' => 'bg-amber-50 text-amber-800 dark:bg-amber-500/10 dark:text-amber-300',
            'Rendah' => 'bg-teal-50 text-teal-800 dark:bg-teal-500/10 dark:text-teal-300',
        ];
        $bar = [
            'Tinggi' => 'bg-red-500',
            'Sedang' => 'bg-amber-500',
            'Rendah' => 'bg-teal-500',
        ];
    @endphp

    <div class="py-10">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4">

            {{-- PERIODE --}}
            <form method="GET" action="{{ route('leader.region-ranking.index') }}" class="{{ $card }}">
                <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
                    <div>
                        <label for="dari" class="{{ $label }}">Periode saat ini: dari</label>
                        <input id="dari" type="date" name="dari" value="{{ $dari->toDateString() }}" class="{{ $input }}">
                    </div>
                    <div>
                        <label for="sampai" class="{{ $label }}">Sampai</label>
                        <input id="sampai" type="date" name="sampai" value="{{ $sampai->toDateString() }}" class="{{ $input }}">
                    </div>
                    <div class="flex items-end gap-3 lg:col-span-2">
                        <button type="submit"
                                class="rounded-xl bg-teal-700 px-4 py-2 text-sm font-semibold text-white hover:bg-teal-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-teal-600 dark:bg-teal-500 dark:text-slate-950 dark:hover:bg-teal-400">
                            Terapkan
                        </button>
                        <a href="{{ route('leader.region-ranking.index') }}"
                           class="rounded-xl border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50 dark:border-slate-700 dark:text-slate-300 dark:hover:bg-slate-800">
                            Reset
                        </a>
                    </div>
                </div>
                @if ($errors->any())
                    <p class="mt-3 text-sm font-medium text-red-700 dark:text-red-300">{{ $errors->first() }}</p>
                @endif
                <p class="mt-3 text-xs text-slate-500 dark:text-slate-400">
                    Dibandingkan dengan periode sebelumnya:
                    {{ $sebelumDari->format('d M Y') }} – {{ $sebelumSampai->format('d M Y') }}.
                </p>
            </form>

            {{-- CARA MENGHITUNG --}}
            <details class="{{ $card }}">
                <summary class="cursor-pointer text-sm font-semibold text-slate-900 dark:text-slate-100">
                    Bagaimana skor dihitung?
                </summary>
                <div class="mt-3 space-y-1 text-sm text-slate-600 dark:text-slate-400">
                    <p>Skor 0–100, makin tinggi makin perlu perhatian. Hanya event yang sudah disetujui yang dihitung.</p>
                    <ul class="list-disc ps-5">
                        <li><strong>Maks. 40 poin:</strong> sedikitnya prestasi dan inovasi dibanding wilayah terbaik.</li>
                        <li><strong>Maks. 30 poin:</strong> penurunan prestasi dan inovasi dibanding periode sebelumnya.</li>
                        <li><strong>Maks. 30 poin:</strong> banyaknya event berklasifikasi "Kejadian" dibanding wilayah tertinggi.</li>
                    </ul>
                    <p>Tingkat: <strong>Tinggi</strong> (60 ke atas), <strong>Sedang</strong> (30–59), <strong>Rendah</strong> (di bawah 30).</p>
                </div>
            </details>

            {{-- RINGKASAN --}}
            <div class="grid gap-4 sm:grid-cols-3">
                <div class="{{ $card }}">
                    <p class="{{ $label }}">Perhatian tinggi</p>
                    <p class="mt-1 text-3xl font-semibold text-red-600 dark:text-red-400">{{ $jumlah['Tinggi'] ?? 0 }}</p>
                </div>
                <div class="{{ $card }}">
                    <p class="{{ $label }}">Perhatian sedang</p>
                    <p class="mt-1 text-3xl font-semibold text-amber-600 dark:text-amber-400">{{ $jumlah['Sedang'] ?? 0 }}</p>
                </div>
                <div class="{{ $card }}">
                    <p class="{{ $label }}">Perhatian rendah</p>
                    <p class="mt-1 text-3xl font-semibold text-teal-600 dark:text-teal-400">{{ $jumlah['Rendah'] ?? 0 }}</p>
                </div>
            </div>

            {{-- TABEL PERINGKAT --}}
            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white dark:border-slate-800 dark:bg-slate-900">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200 text-sm dark:divide-slate-800">
                        <thead class="bg-slate-50 text-left text-slate-500 dark:bg-slate-800/50 dark:text-slate-400">
                            <tr>
                                <th scope="col" class="px-4 py-3 font-semibold">#</th>
                                <th scope="col" class="px-4 py-3 font-semibold">Wilayah</th>
                                <th scope="col" class="px-4 py-3 font-semibold">Skor</th>
                                <th scope="col" class="px-4 py-3 font-semibold">Alasan</th>
                                <th scope="col" class="px-4 py-3 text-end font-semibold">Prestasi + inovasi<br><span class="font-normal">(lalu → kini)</span></th>
                                <th scope="col" class="px-4 py-3 text-end font-semibold">Kejadian<br><span class="font-normal">(lalu → kini)</span></th>
                                <th scope="col" class="px-4 py-3 font-semibold">Saran tindakan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200 dark:divide-slate-800">
                            @forelse ($hasil as $r)
                                <tr class="align-top hover:bg-slate-50/60 dark:hover:bg-slate-800/30">
                                    <td class="px-4 py-4 font-semibold text-slate-500 dark:text-slate-400">{{ $r['peringkat'] }}</td>
                                    <td class="px-4 py-4 font-semibold text-slate-900 dark:text-slate-100">
                                        {{ $r['nama'] }}
                                        @if ($r['terakhir'])
                                            <div class="mt-0.5 text-xs font-normal text-slate-500 dark:text-slate-400">
                                                Event terakhir {{ $r['terakhir']->format('d M Y') }}
                                            </div>
                                        @endif
                                    </td>
                                    <td class="px-4 py-4">
                                        <span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-semibold {{ $badge[$r['tingkat']] }}">
                                            {{ $r['tingkat'] }}
                                        </span>
                                        <div class="mt-2 h-2 w-28 rounded-full bg-slate-200 dark:bg-slate-700">
                                            <div class="h-2 rounded-full {{ $bar[$r['tingkat']] }}" style="width: {{ min(100, max(0, $r['skor'])) }}%"></div>
                                        </div>
                                        <div class="mt-1 text-xs text-slate-500 dark:text-slate-400">{{ $r['skor'] }} / 100</div>
                                    </td>
                                    <td class="px-4 py-4 text-slate-600 dark:text-slate-400">
                                        <ul class="list-disc space-y-0.5 ps-4">
                                            @foreach ($r['alasan'] as $a)
                                                <li>{{ $a }}</li>
                                            @endforeach
                                        </ul>
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-4 text-end text-slate-600 dark:text-slate-400">
                                        {{ $r['positif_prev'] }} → {{ $r['positif_now'] }}
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-4 text-end text-slate-600 dark:text-slate-400">
                                        {{ $r['kejadian_prev'] }} → {{ $r['kejadian_now'] }}
                                    </td>
                                    <td class="px-4 py-4 text-slate-600 dark:text-slate-400">{{ $r['saran'] }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-4 py-10 text-center text-slate-500 dark:text-slate-400">
                                        Belum ada data wilayah.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>