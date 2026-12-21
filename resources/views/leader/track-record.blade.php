<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold tracking-tight text-slate-900 dark:text-slate-100">
            {{ __('Rekam Jejak Spasial-Temporal: Kota Bandung') }}
        </h2>
    </x-slot>

    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">

    @php
        $input = 'mt-1 block w-full rounded-xl border-slate-300 bg-white text-sm text-slate-900 focus:border-teal-600 focus:ring-teal-600 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100';
        $label = 'block text-xs font-semibold text-slate-500 dark:text-slate-400';
        $card = 'rounded-2xl border border-slate-200 bg-white p-4 dark:border-slate-800 dark:bg-slate-900';
        // Selisih positif = event bertambah (perlu perhatian) -> merah; berkurang -> teal.
        $warnaSelisih = fn (int $s) => $s > 0
            ? 'text-red-600 dark:text-red-400'
            : ($s < 0 ? 'text-teal-600 dark:text-teal-400' : 'text-slate-500');
    @endphp

    <div class="py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4">

            {{-- FILTER --}}
            <form method="GET" action="{{ route('leader.track-record') }}" class="{{ $card }}">
                <div class="flex flex-wrap items-end gap-3">
                    <div>
                        <label for="dari" class="{{ $label }}">Dari</label>
                        <input id="dari" type="date" name="dari" value="{{ $dari->toDateString() }}" class="{{ $input }}">
                    </div>
                    <div>
                        <label for="sampai" class="{{ $label }}">Sampai</label>
                        <input id="sampai" type="date" name="sampai" value="{{ $sampai->toDateString() }}" class="{{ $input }}">
                    </div>
                    <div>
                        <label for="klasifikasi" class="{{ $label }}">Klasifikasi</label>
                        <select id="klasifikasi" name="klasifikasi" class="{{ $input }}">
                            <option value="">Semua</option>
                            @foreach ($klasifikasiList as $k)
                                <option value="{{ $k->id }}" @selected((string) request('klasifikasi') === (string) $k->id)>{{ $k->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="wilayah" class="{{ $label }}">Wilayah</label>
                        <select id="wilayah" name="wilayah" class="{{ $input }}">
                            <option value="">Semua</option>
                            @foreach ($wilayahList as $w)
                                <option value="{{ $w->id }}" @selected((string) request('wilayah') === (string) $w->id)>{{ $w->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit"
                            class="rounded-xl bg-teal-700 px-4 py-2 text-sm font-semibold text-white hover:bg-teal-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-teal-600 dark:bg-teal-500 dark:text-slate-950 dark:hover:bg-teal-400">
                        Terapkan
                    </button>
                    <a href="{{ route('leader.track-record') }}"
                       class="rounded-xl border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50 dark:border-slate-700 dark:text-slate-300 dark:hover:bg-slate-800">
                        Reset
                    </a>
                </div>
                <p class="mt-3 text-xs text-slate-500 dark:text-slate-400">
                    Data yang dipakai hanya event yang sudah disetujui analyst. Periode pembanding otomatis
                    dengan panjang yang sama tepat sebelum periode yang dipilih.
                </p>
                @if ($errors->any())
                    <p class="mt-3 text-sm font-medium text-red-700 dark:text-red-300">{{ $errors->first() }}</p>
                @endif
            </form>

            {{-- RINGKASAN --}}
            <div class="grid gap-4 sm:grid-cols-3">
                <div class="{{ $card }}">
                    <p class="{{ $label }}">Event periode ini</p>
                    <p class="mt-1 text-3xl font-semibold text-teal-600 dark:text-teal-400">{{ $total }}</p>
                    <p class="text-xs text-slate-500 dark:text-slate-400">{{ $dari->format('d M Y') }} – {{ $sampai->format('d M Y') }}</p>
                </div>
                <div class="{{ $card }}">
                    <p class="{{ $label }}">Event periode sebelumnya</p>
                    <p class="mt-1 text-3xl font-semibold text-amber-600 dark:text-amber-400">{{ $totalSebelum }}</p>
                    <p class="text-xs text-slate-500 dark:text-slate-400">{{ $sebelumDari->format('d M Y') }} – {{ $sebelumSampai->format('d M Y') }}</p>
                </div>
                <div class="{{ $card }}">
                    <p class="{{ $label }}">Perubahan</p>
                    <p class="mt-1 text-3xl font-semibold {{ $warnaSelisih($selisih) }}">
                        {{ $selisih > 0 ? '+' : '' }}{{ $selisih }}
                        @if ($persen !== null)
                            <span class="text-base font-medium text-slate-500 dark:text-slate-400">({{ $persen > 0 ? '+' : '' }}{{ $persen }}%)</span>
                        @endif
                    </p>
                    <p class="text-xs text-slate-500 dark:text-slate-400">{{ $jumlahWilayah }} wilayah memiliki event</p>
                </div>
            </div>

            @if ($total === 0 && $totalSebelum === 0)
                <div class="{{ $card }} text-center text-sm text-slate-500 dark:text-slate-400">
                    Belum ada event yang disetujui pada kedua periode ini. Ubah rentang tanggal atau filter,
                    atau pastikan analyst sudah memverifikasi event.
                </div>
            @endif

            {{-- SOROTAN + TREN BULANAN --}}
            <div class="grid gap-4 lg:grid-cols-2">
                <div class="{{ $card }}">
                    <h3 class="text-sm font-semibold text-slate-900 dark:text-slate-100">Sorotan data</h3>
                    @if (count($sorotan) === 0)
                        <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">Belum ada data pada periode ini.</p>
                    @else
                        <ul class="mt-2 list-disc space-y-1.5 ps-5 text-sm text-slate-700 dark:text-slate-300">
                            @foreach ($sorotan as $s)
                                <li>{{ $s }}</li>
                            @endforeach
                        </ul>
                        <p class="mt-3 text-xs text-slate-500 dark:text-slate-400">
                            Sorotan dibuat otomatis dari data yang tercatat, sebagai bahan pertimbangan, bukan rekomendasi kebijakan.
                        </p>
                    @endif

                    @if ($prioritas->isNotEmpty())
                        <h4 class="mt-4 text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">
                            Wilayah dengan event terbanyak
                        </h4>
                        <ol class="mt-2 space-y-1.5 text-sm">
                            @foreach ($prioritas as $p)
                                <li class="flex items-center justify-between gap-3">
                                    <span class="text-slate-900 dark:text-slate-100">{{ $loop->iteration }}. {{ $p['nama'] }}</span>
                                    <span class="whitespace-nowrap text-slate-600 dark:text-slate-400">
                                        {{ $p['sekarang'] }} event
                                        <span class="font-semibold {{ $warnaSelisih($p['selisih']) }}">
                                            ({{ $p['selisih'] > 0 ? '+' : '' }}{{ $p['selisih'] }})
                                        </span>
                                    </span>
                                </li>
                            @endforeach
                        </ol>
                    @endif
                </div>

                <div class="{{ $card }}">
                    <h3 class="text-sm font-semibold text-slate-900 dark:text-slate-100">Tren jumlah event per bulan</h3>
                    <div class="mt-3 overflow-x-auto">
                        <div style="display: flex; align-items: flex-end; gap: 8px; height: 190px; min-width: {{ max(count($perBulan) * 44, 200) }}px;">
                            @foreach ($perBulan as $b)
                                @php
                                    $tinggi = $puncakBulan > 0 ? max(round($b['jumlah'] / $puncakBulan * 140), $b['jumlah'] > 0 ? 3 : 0) : 0;
                                @endphp
                                <div style="flex: 1; display: flex; flex-direction: column; align-items: center; justify-content: flex-end; height: 100%;">
                                    <span class="text-xs font-semibold text-slate-700 dark:text-slate-300">{{ $b['jumlah'] }}</span>
                                    <div title="{{ $b['label'] }}: {{ $b['jumlah'] }} event"
                                         style="width: 100%; max-width: 36px; height: {{ $tinggi }}px; background: #0d9488; border-radius: 4px 4px 0 0; margin-top: 2px;"></div>
                                    <span class="mt-1 text-xs text-slate-500 dark:text-slate-400" style="white-space: nowrap;">{{ $b['label'] }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            {{-- PETA SEBARAN --}}
            <div class="{{ $card }}">
                <h3 class="mb-2 text-sm font-semibold text-slate-900 dark:text-slate-100">
                    Sebaran lokasi event: {{ $dari->format('d M Y') }} – {{ $sampai->format('d M Y') }}
                </h3>
                <div id="peta-sebaran" style="height: 460px; isolation: isolate;" class="rounded-xl"></div>
            </div>

            {{-- TABEL --}}
            <div class="grid gap-4 lg:grid-cols-2">
                @foreach (['Rekam jejak per wilayah' => $perWilayah, 'Rekam jejak per klasifikasi' => $perKlasifikasi] as $judul => $baris)
                    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white dark:border-slate-800 dark:bg-slate-900">
                        <h3 class="px-4 pt-4 text-sm font-semibold text-slate-900 dark:text-slate-100">{{ $judul }}</h3>
                        <div class="overflow-x-auto">
                            <table class="mt-2 min-w-full divide-y divide-slate-200 text-sm dark:divide-slate-800">
                                <thead class="bg-slate-50 text-left text-slate-500 dark:bg-slate-800/50 dark:text-slate-400">
                                    <tr>
                                        <th scope="col" class="px-4 py-2 font-semibold">Nama</th>
                                        <th scope="col" class="px-4 py-2 text-end font-semibold">Periode ini</th>
                                        <th scope="col" class="px-4 py-2 text-end font-semibold">Sebelumnya</th>
                                        <th scope="col" class="px-4 py-2 text-end font-semibold">Selisih</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-200 dark:divide-slate-800">
                                    @forelse ($baris as $r)
                                        <tr>
                                            <td class="px-4 py-2 text-slate-900 dark:text-slate-100">{{ $r['nama'] }}</td>
                                            <td class="px-4 py-2 text-end text-slate-600 dark:text-slate-400">{{ $r['sekarang'] }}</td>
                                            <td class="px-4 py-2 text-end text-slate-600 dark:text-slate-400">{{ $r['sebelum'] }}</td>
                                            <td class="px-4 py-2 text-end font-semibold {{ $warnaSelisih($r['selisih']) }}">
                                                {{ $r['selisih'] > 0 ? '+' : '' }}{{ $r['selisih'] }}
                                            </td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="4" class="px-4 py-6 text-center text-slate-500 dark:text-slate-400">Tidak ada data.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endforeach
            </div>
            <p class="text-xs text-slate-500 dark:text-slate-400">
                Selisih positif (merah) berarti jumlah event bertambah dibanding periode sebelumnya; negatif (hijau) berarti berkurang.
            </p>
        </div>
    </div>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        const data = @json($titik);
        const batas = @json($batas);

        // Batas Kota Bandung: [[selatan, barat], [utara, timur]]
        const batasWilayah = L.latLngBounds(
            [batas.lat_min, batas.lng_min],
            [batas.lat_max, batas.lng_max]
        );

        const esc = (s) => String(s ?? '').replace(/[&<>"']/g, (c) => ({
            '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
        }[c]));

        const peta = L.map('peta-sebaran', {
            minZoom: 11,
            maxBounds: batasWilayah.pad(0.1),
            maxBoundsViscosity: 1.0
        });
        L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 18,
            attribution: '&copy; OpenStreetMap'
        }).addTo(peta);
        peta.fitBounds(batasWilayah);

        data.forEach((p) => {
            L.circleMarker([p.lat, p.lng], {
                radius: 8, color: '#0d9488', fillColor: '#0d9488', fillOpacity: 0.5, weight: 2
            }).bindPopup(
                '<strong>' + esc(p.title) + '</strong><br>' +
                esc(p.klasifikasi) + ' · ' + esc(p.wilayah) + '<br>' + esc(p.waktu)
            ).addTo(peta);
        });

        if (data.length) {
            peta.fitBounds(L.latLngBounds(data.map((p) => [p.lat, p.lng])), { padding: [30, 30], maxZoom: 14 });
        }

        // Garis batas wilayah yang sama dengan peta analyst (diabaikan jika file tidak ada).
        fetch('/geojson/bandung.geojson')
            .then((r) => (r.ok ? r.json() : null))
            .then((g) => {
                if (!g) return;
                L.geoJSON(g, { style: { color: '#64748b', weight: 1, fillOpacity: 0 }, interactive: false }).addTo(peta);
            })
            .catch(() => {});
    </script>
</x-app-layout>
