<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold tracking-tight text-slate-900 dark:text-slate-100">
            {{ __('Peta Sebaran Prestasi & Inovasi: Kota Bandung') }}
        </h2>
    </x-slot>

    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.5.3/dist/MarkerCluster.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.5.3/dist/MarkerCluster.Default.css">

    <style>
        .baris-wilayah { cursor: pointer; }
        .baris-wilayah:hover { background: rgba(148, 163, 184, .12); }
        .baris-pilih { background: rgba(13, 148, 136, .14); }
        .baris-sorot { background: rgba(217, 119, 6, .16); }
        .item-event { cursor: pointer; }
        .item-event:hover { background: rgba(148, 163, 184, .12); }
    </style>

    @php
        $input = 'mt-1 block w-full rounded-xl border-slate-300 bg-white text-sm text-slate-900 focus:border-teal-600 focus:ring-teal-600 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100';
        $label = 'block text-xs font-semibold text-slate-500 dark:text-slate-400';
        $card = 'rounded-2xl border border-slate-200 bg-white p-4 dark:border-slate-800 dark:bg-slate-900';
        $tombol = 'rounded-xl border border-slate-300 px-3 py-1.5 text-sm font-medium text-slate-700 hover:bg-slate-50 dark:border-slate-700 dark:text-slate-300 dark:hover:bg-slate-800';
    @endphp

    <div class="py-10">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4">

            {{-- PERIODE (memuat ulang halaman) --}}
            <form method="GET" action="{{ route('leader.achievement-map.index') }}" class="{{ $card }}">
                <div class="flex flex-wrap items-end gap-3">
                    <div>
                        <label for="dari" class="{{ $label }}">Dari tanggal</label>
                        <input id="dari" type="date" name="dari" value="{{ $dari->toDateString() }}" class="{{ $input }}">
                    </div>
                    <div>
                        <label for="sampai" class="{{ $label }}">Sampai tanggal</label>
                        <input id="sampai" type="date" name="sampai" value="{{ $sampai->toDateString() }}" class="{{ $input }}">
                    </div>
                    <button type="submit"
                            class="rounded-xl bg-teal-700 px-4 py-2 text-sm font-semibold text-white hover:bg-teal-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-teal-600 dark:bg-teal-500 dark:text-slate-950 dark:hover:bg-teal-400">
                        Terapkan periode
                    </button>
                </div>
                @if ($errors->any())
                    <p class="mt-3 text-sm font-medium text-red-700 dark:text-red-300">{{ $errors->first() }}</p>
                @endif
            </form>

            {{-- FILTER INSTAN --}}
            <div class="{{ $card }}">
                <div class="flex flex-wrap items-end gap-4">
                    <div>
                        <span class="{{ $label }}">Jenis</span>
                        <div class="mt-1 flex gap-2">
                            <button type="button" data-jenis="Prestasi" class="chip rounded-full border px-3 py-1 text-sm font-medium text-slate-700 dark:text-slate-300">Prestasi</button>
                            <button type="button" data-jenis="Inovasi" class="chip rounded-full border px-3 py-1 text-sm font-medium text-slate-700 dark:text-slate-300">Inovasi</button>
                        </div>
                    </div>
                    <div>
                        <label for="f-wilayah" class="{{ $label }}">Wilayah</label>
                        <select id="f-wilayah" class="{{ $input }}">
                            <option value="">Semua wilayah</option>
                            @foreach ($wilayahList as $w)
                                <option value="{{ $w->id }}">{{ $w->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="min-w-[12rem] flex-1">
                        <label for="f-cari" class="{{ $label }}">Cari judul event</label>
                        <input id="f-cari" type="search" placeholder="Ketik untuk mencari..." class="{{ $input }}">
                    </div>
                    <div>
                        <span class="{{ $label }}">Tampilan peta</span>
                        <div class="mt-1 flex gap-2">
                            <button type="button" data-mode="titik" class="mode {{ $tombol }}">Titik</button>
                            <button type="button" data-mode="kluster" class="mode {{ $tombol }}">Kluster</button>
                            <button type="button" data-mode="heat" class="mode {{ $tombol }}">Heatmap</button>
                        </div>
                    </div>
                    <button type="button" id="f-reset" class="{{ $tombol }}">Reset tampilan</button>
                </div>
                <p class="mt-3 text-xs text-slate-500 dark:text-slate-400">
                    Tip: klik baris wilayah di tabel untuk memfokuskan peta ke wilayah itu, atau klik sebuah event di daftar untuk terbang ke lokasinya.
                </p>
            </div>

            {{-- RINGKASAN --}}
            <div class="grid gap-4 sm:grid-cols-3">
                <div class="{{ $card }}">
                    <p class="{{ $label }}">Prestasi di peta</p>
                    <p id="k-prestasi" class="mt-1 text-3xl font-semibold text-amber-600 dark:text-amber-400">0</p>
                </div>
                <div class="{{ $card }}">
                    <p class="{{ $label }}">Inovasi di peta</p>
                    <p id="k-inovasi" class="mt-1 text-3xl font-semibold text-teal-600 dark:text-teal-400">0</p>
                </div>
                <div class="{{ $card }}">
                    <p class="{{ $label }}">Wilayah yang perlu dukungan</p>
                    <p id="k-perlu" class="mt-1 text-3xl font-semibold text-red-600 dark:text-red-400">0</p>
                </div>
            </div>

            {{-- PETA + DAFTAR EVENT --}}
            <div class="grid gap-4 lg:grid-cols-3">
                <div class="{{ $card }} lg:col-span-2">
                    <div class="mb-2 flex flex-wrap items-center gap-4 text-xs text-slate-600 dark:text-slate-400">
                        <span class="flex items-center gap-1"><span class="inline-block h-3 w-3 rounded-full" style="background:#d97706"></span> Prestasi</span>
                        <span class="flex items-center gap-1"><span class="inline-block h-3 w-3 rounded-full" style="background:#0d9488"></span> Inovasi</span>
                        <span id="info-mode"></span>
                    </div>
                    <div id="peta" style="height: 520px; isolation: isolate;" class="rounded-xl"></div>
                    <p id="kosong" class="mt-3 hidden text-center text-sm text-slate-500 dark:text-slate-400">
                        Tidak ada event yang cocok dengan pilihan ini.
                    </p>
                </div>

                <div class="{{ $card }}">
                    <h3 class="text-sm font-semibold text-slate-900 dark:text-slate-100">
                        Daftar event (<span id="jumlah-daftar">0</span>)
                    </h3>
                    <ul id="daftar" class="mt-2 divide-y divide-slate-200 overflow-y-auto text-sm dark:divide-slate-800" style="max-height: 480px;"></ul>
                </div>
            </div>

            {{-- TABEL PER WILAYAH --}}
            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white dark:border-slate-800 dark:bg-slate-900">
                <h3 class="px-4 pt-4 text-sm font-semibold text-slate-900 dark:text-slate-100">Sebaran per wilayah</h3>
                <p class="px-4 text-xs text-slate-500 dark:text-slate-400">
                    Status dibandingkan dengan rata-rata prestasi dan inovasi seluruh wilayah. Klik baris untuk memfokuskan peta.
                </p>
                <div class="overflow-x-auto">
                    <table class="mt-2 min-w-full divide-y divide-slate-200 text-sm dark:divide-slate-800">
                        <thead class="bg-slate-50 text-left text-slate-500 dark:bg-slate-800/50 dark:text-slate-400">
                            <tr>
                                <th scope="col" class="px-4 py-2 font-semibold">Wilayah</th>
                                <th scope="col" class="px-4 py-2 text-end font-semibold">Prestasi</th>
                                <th scope="col" class="px-4 py-2 text-end font-semibold">Inovasi</th>
                                <th scope="col" class="px-4 py-2 text-end font-semibold">Total</th>
                                <th scope="col" class="px-4 py-2 font-semibold">Status</th>
                            </tr>
                        </thead>
                        <tbody id="tabel-wilayah" class="divide-y divide-slate-200 dark:divide-slate-800"></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script src="https://unpkg.com/leaflet.markercluster@1.5.3/dist/leaflet.markercluster.js"></script>
    <script src="https://unpkg.com/leaflet.heat@0.2.0/dist/leaflet-heat.js"></script>
    <script>
        const titik = @json($titik);
        const wilayahList = @json($wilayahList);
        const batas = @json($batas);

        const WARNA = { 'Prestasi': '#d97706', 'Inovasi': '#0d9488' };
        const BADGE = {
            'Layak diapresiasi': 'bg-teal-50 text-teal-800 dark:bg-teal-500/10 dark:text-teal-300',
            'Perlu dukungan': 'bg-amber-50 text-amber-800 dark:bg-amber-500/10 dark:text-amber-300',
            'Belum ada kegiatan': 'bg-red-50 text-red-800 dark:bg-red-500/10 dark:text-red-300'
        };
        const INFO_MODE = {
            titik: 'Klik titik untuk melihat detail.',
            kluster: 'Titik berdekatan digabung, klik angka untuk memperbesar.',
            heat: 'Warna makin panas berarti makin banyak event di area itu.'
        };

        const $ = (id) => document.getElementById(id);
        const esc = (s) => String(s ?? '').replace(/[&<>"']/g, (c) => ({
            '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
        }[c]));

        const state = {
            jenis: new Set(['Prestasi', 'Inovasi']),
            wilayah: '',
            q: '',
            mode: 'titik',
            sorot: null
        };

        // ---------- Peta ----------
        const batasWilayah = L.latLngBounds(
            [batas.lat_min, batas.lng_min],
            [batas.lat_max, batas.lng_max]
        );

        const peta = L.map('peta', {
            minZoom: 11,
            maxBounds: batasWilayah.pad(0.1),
            maxBoundsViscosity: 1.0
        });
        L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 18,
            attribution: '&copy; OpenStreetMap'
        }).addTo(peta);
        peta.fitBounds(batasWilayah);

        let lapisan = null;
        let markerById = {};

        // ---------- Data terfilter ----------
        function dataPeta() {
            const q = state.q.trim().toLowerCase();
            return titik.filter((p) =>
                state.jenis.has(p.jenis) &&
                (state.wilayah === '' || String(p.wilayah_id) === state.wilayah) &&
                (q === '' || p.title.toLowerCase().includes(q))
            );
        }

        // Tabel tidak ikut filter wilayah/judul supaya perbandingan antarwilayah tetap adil
        function dataTabel() {
            return titik.filter((p) => state.jenis.has(p.jenis));
        }

        function popup(p) {
            return '<strong>' + esc(p.title) + '</strong><br>' +
                esc(p.jenis) + ' · ' + esc(p.wilayah) + '<br>' + esc(p.waktu);
        }

        // ---------- Render ----------
        function renderPeta(sesuaikan) {
            if (lapisan) peta.removeLayer(lapisan);
            markerById = {};
            const data = dataPeta();

            if (state.mode === 'heat') {
                lapisan = L.heatLayer(data.map((p) => [p.lat, p.lng, 1]), {
                    radius: 30, blur: 22, minOpacity: 0.4
                });
            } else {
                lapisan = state.mode === 'kluster'
                    ? L.markerClusterGroup({ maxClusterRadius: 40 })
                    : L.layerGroup();

                data.forEach((p) => {
                    const w = WARNA[p.jenis] || '#64748b';
                    const m = L.circleMarker([p.lat, p.lng], {
                        radius: 8, color: w, fillColor: w, fillOpacity: 0.6, weight: 2
                    }).bindPopup(popup(p));
                    m.on('click', () => sorotWilayah(p.wilayah_id));
                    markerById[p.id] = m;
                    lapisan.addLayer(m);
                });
            }
            lapisan.addTo(peta);

            if (sesuaikan) {
                if (data.length) {
                    peta.fitBounds(data.map((p) => [p.lat, p.lng]), { padding: [30, 30], maxZoom: 15 });
                } else {
                    peta.fitBounds(batasWilayah);
                }
            }
            $('kosong').classList.toggle('hidden', data.length > 0);
        }

        function renderKartu() {
            const data = dataPeta();
            $('k-prestasi').textContent = data.filter((p) => p.jenis === 'Prestasi').length;
            $('k-inovasi').textContent = data.filter((p) => p.jenis === 'Inovasi').length;
        }

        function renderDaftar() {
            const data = dataPeta();
            $('jumlah-daftar').textContent = data.length;
            $('daftar').innerHTML = data.length === 0
                ? '<li class="py-6 text-center text-slate-500 dark:text-slate-400">Tidak ada event.</li>'
                : data.map((p) =>
                    '<li class="item-event px-1 py-2" data-id="' + p.id + '">' +
                    '<div class="flex items-center gap-2">' +
                    '<span class="inline-block h-2.5 w-2.5 shrink-0 rounded-full" style="background:' + (WARNA[p.jenis] || '#64748b') + '"></span>' +
                    '<span class="font-medium text-slate-900 dark:text-slate-100">' + esc(p.title) + '</span></div>' +
                    '<div class="ms-4 text-xs text-slate-500 dark:text-slate-400">' + esc(p.wilayah) + ' · ' + esc(p.waktu) + '</div>' +
                    '</li>'
                ).join('');
        }

        function renderTabel() {
            const data = dataTabel();
            const baris = wilayahList.map((w) => {
                const e = data.filter((p) => p.wilayah_id === w.id);
                return {
                    id: w.id,
                    nama: w.name,
                    prestasi: e.filter((p) => p.jenis === 'Prestasi').length,
                    inovasi: e.filter((p) => p.jenis === 'Inovasi').length,
                    total: e.length
                };
            });
            const rata = baris.length ? baris.reduce((s, b) => s + b.total, 0) / baris.length : 0;
            baris.forEach((b) => {
                b.status = b.total === 0 ? 'Belum ada kegiatan' : (b.total < rata ? 'Perlu dukungan' : 'Layak diapresiasi');
            });

            $('k-perlu').textContent = baris.filter((b) => b.status !== 'Layak diapresiasi').length;

            $('tabel-wilayah').innerHTML = baris.length === 0
                ? '<tr><td colspan="5" class="px-4 py-6 text-center text-slate-500 dark:text-slate-400">Belum ada data wilayah.</td></tr>'
                : baris.map((b) => {
                    let kelas = 'baris-wilayah';
                    if (state.wilayah === String(b.id)) kelas += ' baris-pilih';
                    else if (state.sorot === b.id) kelas += ' baris-sorot';
                    return '<tr class="' + kelas + '" data-id="' + b.id + '">' +
                        '<td class="px-4 py-2 font-medium text-slate-900 dark:text-slate-100">' + esc(b.nama) + '</td>' +
                        '<td class="px-4 py-2 text-end text-slate-600 dark:text-slate-400">' + b.prestasi + '</td>' +
                        '<td class="px-4 py-2 text-end text-slate-600 dark:text-slate-400">' + b.inovasi + '</td>' +
                        '<td class="px-4 py-2 text-end font-semibold text-slate-900 dark:text-slate-100">' + b.total + '</td>' +
                        '<td class="px-4 py-2"><span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-semibold ' + BADGE[b.status] + '">' + b.status + '</span></td>' +
                        '</tr>';
                }).join('');
        }

        function renderKontrol() {
            document.querySelectorAll('.chip').forEach((btn) => {
                const aktif = state.jenis.has(btn.dataset.jenis);
                const w = WARNA[btn.dataset.jenis];
                btn.style.background = aktif ? w : 'transparent';
                btn.style.color = aktif ? '#fff' : '';
                btn.style.borderColor = w;
                btn.style.opacity = aktif ? '1' : '0.6';
                btn.setAttribute('aria-pressed', aktif ? 'true' : 'false');
            });
            document.querySelectorAll('.mode').forEach((btn) => {
                const aktif = state.mode === btn.dataset.mode;
                btn.style.background = aktif ? '#0f766e' : '';
                btn.style.color = aktif ? '#fff' : '';
                btn.style.borderColor = aktif ? '#0f766e' : '';
            });
            $('f-wilayah').value = state.wilayah;
            $('info-mode').textContent = INFO_MODE[state.mode];
        }

        function renderSemua(sesuaikan) {
            renderKontrol();
            renderKartu();
            renderDaftar();
            renderTabel();
            renderPeta(sesuaikan);
        }

        // ---------- Aksi ----------
        function sorotWilayah(id) {
            state.sorot = id;
            renderTabel();
        }

        function pilihWilayah(id) {
            state.wilayah = state.wilayah === String(id) ? '' : String(id);
            state.sorot = null;
            renderSemua(true);
        }

        function bukaEvent(id) {
            const p = titik.find((x) => x.id === id);
            if (!p) return;
            if (state.mode === 'heat') {
                peta.flyTo([p.lat, p.lng], 15, { duration: 0.8 });
                L.popup().setLatLng([p.lat, p.lng]).setContent(popup(p)).openOn(peta);
                return;
            }
            const m = markerById[id];
            if (!m) return;
            sorotWilayah(p.wilayah_id);
            if (state.mode === 'kluster' && lapisan.zoomToShowLayer) {
                lapisan.zoomToShowLayer(m, () => m.openPopup());
            } else {
                peta.flyTo([p.lat, p.lng], Math.max(peta.getZoom(), 15), { duration: 0.8 });
                peta.once('moveend', () => m.openPopup());
            }
        }

        // Chip jenis
        document.querySelectorAll('.chip').forEach((btn) => {
            btn.addEventListener('click', () => {
                const j = btn.dataset.jenis;
                if (state.jenis.has(j)) {
                    if (state.jenis.size === 1) return; // minimal satu jenis aktif
                    state.jenis.delete(j);
                } else {
                    state.jenis.add(j);
                }
                renderSemua(true);
            });
        });

        // Mode tampilan
        document.querySelectorAll('.mode').forEach((btn) => {
            btn.addEventListener('click', () => {
                state.mode = btn.dataset.mode;
                renderKontrol();
                renderPeta(false);
            });
        });

        // Wilayah, pencarian, reset
        $('f-wilayah').addEventListener('change', (e) => {
            state.wilayah = e.target.value;
            state.sorot = null;
            renderSemua(true);
        });

        let tundaCari = null;
        $('f-cari').addEventListener('input', (e) => {
            clearTimeout(tundaCari);
            tundaCari = setTimeout(() => {
                state.q = e.target.value;
                renderSemua(true);
            }, 200);
        });

        $('f-reset').addEventListener('click', () => {
            state.jenis = new Set(['Prestasi', 'Inovasi']);
            state.wilayah = '';
            state.q = '';
            state.mode = 'titik';
            state.sorot = null;
            $('f-cari').value = '';
            renderSemua(true);
        });

        // Klik baris tabel dan item daftar (delegasi, karena isinya dibuat ulang)
        $('tabel-wilayah').addEventListener('click', (e) => {
            const tr = e.target.closest('tr[data-id]');
            if (tr) pilihWilayah(Number(tr.dataset.id));
        });
        $('daftar').addEventListener('click', (e) => {
            const li = e.target.closest('li[data-id]');
            if (li) bukaEvent(Number(li.dataset.id));
        });

        renderSemua(true);
    </script>
</x-app-layout>