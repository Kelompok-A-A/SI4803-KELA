<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold tracking-tight text-slate-900 dark:text-slate-100">
            {{ __('Perbandingan Peta Multi-Temporal: Jawa Barat') }}
        </h2>
    </x-slot>

    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">

    @php
        $input = 'mt-1 block w-full rounded-xl border-slate-300 bg-white text-sm text-slate-900 focus:border-teal-600 focus:ring-teal-600 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100';
        $label = 'block text-xs font-semibold text-slate-500 dark:text-slate-400';
        $card = 'rounded-2xl border border-slate-200 bg-white p-4 dark:border-slate-800 dark:bg-slate-900';
    @endphp

    <div class="py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4">

            {{-- FORM --}}
            <form method="GET" action="{{ route('events.map-comparison.index') }}" class="{{ $card }}">
                <div class="grid gap-4 lg:grid-cols-2">
                    <fieldset class="rounded-xl border border-amber-300/60 p-3">
                        <legend class="px-2 text-sm font-semibold text-amber-600 dark:text-amber-400">Peta A (pembanding)</legend>
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label for="a_dari" class="{{ $label }}">Dari</label>
                                <input id="a_dari" type="date" name="a_dari" value="{{ $aDari->toDateString() }}" class="{{ $input }}">
                            </div>
                            <div>
                                <label for="a_sampai" class="{{ $label }}">Sampai</label>
                                <input id="a_sampai" type="date" name="a_sampai" value="{{ $aSampai->toDateString() }}" class="{{ $input }}">
                            </div>
                        </div>
                    </fieldset>

                    <fieldset class="rounded-xl border border-teal-400/60 p-3">
                        <legend class="px-2 text-sm font-semibold text-teal-600 dark:text-teal-400">Peta B (terbaru)</legend>
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label for="b_dari" class="{{ $label }}">Dari</label>
                                <input id="b_dari" type="date" name="b_dari" value="{{ $bDari->toDateString() }}" class="{{ $input }}">
                            </div>
                            <div>
                                <label for="b_sampai" class="{{ $label }}">Sampai</label>
                                <input id="b_sampai" type="date" name="b_sampai" value="{{ $bSampai->toDateString() }}" class="{{ $input }}">
                            </div>
                        </div>
                    </fieldset>
                </div>

                <div class="mt-4 flex flex-wrap items-end gap-3">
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
                        Bandingkan
                    </button>
                    <a href="{{ route('events.map-comparison.index') }}"
                       class="rounded-xl border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50 dark:border-slate-700 dark:text-slate-300 dark:hover:bg-slate-800">
                        Reset
                    </a>
                    <label class="ms-auto flex items-center gap-2 text-sm text-slate-600 dark:text-slate-400">
                        <input id="sinkron" type="checkbox" checked class="rounded border-slate-300 text-teal-600 focus:ring-teal-600">
                        Sinkronkan gerakan peta
                    </label>
                </div>

                @if ($errors->any())
                    <p class="mt-3 text-sm font-medium text-red-700 dark:text-red-300">{{ $errors->first() }}</p>
                @endif
            </form>

            {{-- RINGKASAN --}}
            <div class="grid gap-4 sm:grid-cols-3">
                <div class="{{ $card }}">
                    <p class="{{ $label }}">Event di Peta A</p>
                    <p class="mt-1 text-3xl font-semibold text-amber-600 dark:text-amber-400">{{ $totalA }}</p>
                    <p class="text-xs text-slate-500 dark:text-slate-400">{{ $aDari->format('d M Y') }} – {{ $aSampai->format('d M Y') }}</p>
                </div>
                <div class="{{ $card }}">
                    <p class="{{ $label }}">Event di Peta B</p>
                    <p class="mt-1 text-3xl font-semibold text-teal-600 dark:text-teal-400">{{ $totalB }}</p>
                    <p class="text-xs text-slate-500 dark:text-slate-400">{{ $bDari->format('d M Y') }} – {{ $bSampai->format('d M Y') }}</p>
                </div>
                <div class="{{ $card }}">
                    <p class="{{ $label }}">Perubahan (Peta B terhadap Peta A)</p>
                    <p class="mt-1 text-3xl font-semibold text-slate-900 dark:text-slate-100">
                        {{ $totalB - $totalA > 0 ? '+' : '' }}{{ $totalB - $totalA }}
                        @if ($persen !== null)
                            <span class="text-base font-medium text-slate-500 dark:text-slate-400">({{ $persen > 0 ? '+' : '' }}{{ $persen }}%)</span>
                        @endif
                    </p>
                </div>
            </div>

            {{-- DUA PETA --}}
            <div class="grid gap-4 lg:grid-cols-2">
                <div class="{{ $card }}">
                    <h3 class="mb-2 text-sm font-semibold text-amber-600 dark:text-amber-400">
                        Peta A: {{ $aDari->format('d M Y') }} – {{ $aSampai->format('d M Y') }}
                    </h3>
                    <div id="peta-a" style="height: 460px; isolation: isolate;" class="rounded-xl"></div>
                </div>
                <div class="{{ $card }}">
                    <h3 class="mb-2 text-sm font-semibold text-teal-600 dark:text-teal-400">
                        Peta B: {{ $bDari->format('d M Y') }} – {{ $bSampai->format('d M Y') }}
                    </h3>
                    <div id="peta-b" style="height: 460px; isolation: isolate;" class="rounded-xl"></div>
                </div>
            </div>

            @if ($totalA === 0 && $totalB === 0)
                <p class="text-center text-sm text-slate-500 dark:text-slate-400">
                    Tidak ada event yang disetujui di Jawa Barat pada kedua rentang tanggal ini. Coba ubah tanggalnya.
                </p>
            @endif

            {{-- TABEL PERBANDINGAN --}}
            <div class="grid gap-4 lg:grid-cols-2">
                @foreach (['Perubahan per klasifikasi' => $perKlasifikasi, 'Perubahan per wilayah' => $perWilayah] as $judul => $baris)
                    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white dark:border-slate-800 dark:bg-slate-900">
                        <h3 class="px-4 pt-4 text-sm font-semibold text-slate-900 dark:text-slate-100">{{ $judul }}</h3>
                        <div class="overflow-x-auto">
                            <table class="mt-2 min-w-full divide-y divide-slate-200 text-sm dark:divide-slate-800">
                                <thead class="bg-slate-50 text-left text-slate-500 dark:bg-slate-800/50 dark:text-slate-400">
                                    <tr>
                                        <th scope="col" class="px-4 py-2 font-semibold">Nama</th>
                                        <th scope="col" class="px-4 py-2 text-end font-semibold">Peta A</th>
                                        <th scope="col" class="px-4 py-2 text-end font-semibold">Peta B</th>
                                        <th scope="col" class="px-4 py-2 text-end font-semibold">Selisih</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-200 dark:divide-slate-800">
                                    @forelse ($baris as $r)
                                        <tr>
                                            <td class="px-4 py-2 text-slate-900 dark:text-slate-100">{{ $r['nama'] }}</td>
                                            <td class="px-4 py-2 text-end text-slate-600 dark:text-slate-400">{{ $r['a'] }}</td>
                                            <td class="px-4 py-2 text-end text-slate-600 dark:text-slate-400">{{ $r['b'] }}</td>
                                            <td class="px-4 py-2 text-end font-semibold {{ $r['selisih'] > 0 ? 'text-teal-600 dark:text-teal-400' : ($r['selisih'] < 0 ? 'text-red-600 dark:text-red-400' : 'text-slate-500') }}">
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
        </div>
    </div>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        const dataA = @json($titikA);
        const dataB = @json($titikB);
        const jabar = @json($jabar);

        // Batas Jawa Barat: [[selatan, barat], [utara, timur]]
        const batasJabar = L.latLngBounds(
            [jabar.lat_min, jabar.lng_min],
            [jabar.lat_max, jabar.lng_max]
        );

        const esc = (s) => String(s ?? '').replace(/[&<>"']/g, (c) => ({
            '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
        }[c]));

        function buatPeta(id) {
            const m = L.map(id, {
                minZoom: 8,
                maxBounds: batasJabar.pad(0.1),
                maxBoundsViscosity: 1.0
            });
            L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 18,
                attribution: '&copy; OpenStreetMap'
            }).addTo(m);
            m.fitBounds(batasJabar);
            return m;
        }

        function gambar(peta, data, warna) {
            data.forEach((p) => {
                L.circleMarker([p.lat, p.lng], {
                    radius: 7, color: warna, fillColor: warna, fillOpacity: 0.6, weight: 2
                }).bindPopup(
                    '<strong>' + esc(p.title) + '</strong><br>' +
                    esc(p.klasifikasi) + ' · ' + esc(p.wilayah) + '<br>' + esc(p.waktu)
                ).addTo(peta);
            });
        }

        const petaA = buatPeta('peta-a');
        const petaB = buatPeta('peta-b');
        gambar(petaA, dataA, '#d97706');
        gambar(petaB, dataB, '#0d9488');

        // Zoom ke sebaran titik (kedua peta) supaya setara
        const semua = dataA.concat(dataB).map((p) => [p.lat, p.lng]);
        if (semua.length) {
            const area = L.latLngBounds(semua);
            petaA.fitBounds(area, { padding: [30, 30], maxZoom: 11 });
            petaB.fitBounds(area, { padding: [30, 30], maxZoom: 11 });
        }

        // Sinkronisasi geser dan zoom antar dua peta
        const cek = document.getElementById('sinkron');
        let sedangSinkron = false;

        function sinkronkan(dari, ke) {
            dari.on('move', () => {
                if (!cek.checked || sedangSinkron) return;
                sedangSinkron = true;
                ke.setView(dari.getCenter(), dari.getZoom(), { animate: false });
                sedangSinkron = false;
            });
        }
        sinkronkan(petaA, petaB);
        sinkronkan(petaB, petaA);

        // Opsional: batas kabupaten/kota Jabar.
        // Taruh file GeoJSON di public/geojson/jabar.geojson; kalau tidak ada, dilewati.
        fetch('/geojson/jabar.geojson')
            .then((r) => (r.ok ? r.json() : null))
            .then((g) => {
                if (!g) return;
                const gaya = { color: '#64748b', weight: 1, fillOpacity: 0 };
                L.geoJSON(g, { style: gaya }).addTo(petaA);
                L.geoJSON(g, { style: gaya }).addTo(petaB);
            })
            .catch(() => {});
    </script>
</x-app-layout>