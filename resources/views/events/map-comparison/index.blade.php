<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold tracking-tight text-slate-900 dark:text-slate-100">
            {{ __('Perbandingan Peta Multi-Temporal: Kota Bandung') }}
        </h2>
    </x-slot>

    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">

    <style>
        .baris-klik { cursor: pointer; }
        .baris-klik:hover { background: rgba(148, 163, 184, .12); }
        .baris-pilih { background: rgba(13, 148, 136, .16); }
    </style>

    @php
        $input = 'mt-1 block w-full rounded-xl border-slate-300 bg-white text-sm text-slate-900 focus:border-teal-600 focus:ring-teal-600 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100';
        $label = 'block text-xs font-semibold text-slate-500 dark:text-slate-400';
        $card = 'rounded-2xl border border-slate-200 bg-white p-4 dark:border-slate-800 dark:bg-slate-900';
        $tombol = 'rounded-xl border border-slate-300 px-3 py-1.5 text-sm font-medium text-slate-700 hover:bg-slate-50 dark:border-slate-700 dark:text-slate-300 dark:hover:bg-slate-800';
    @endphp

    <div class="py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4">

            {{-- PERIODE (memuat ulang halaman) --}}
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

                <div class="mt-4 flex flex-wrap items-center gap-3">
                    <button type="submit"
                            class="rounded-xl bg-teal-700 px-4 py-2 text-sm font-semibold text-white hover:bg-teal-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-teal-600 dark:bg-teal-500 dark:text-slate-950 dark:hover:bg-teal-400">
                        Bandingkan
                    </button>
                    <a href="{{ route('events.map-comparison.index') }}" class="{{ $tombol }}">Reset periode</a>
                </div>

                @if ($errors->any())
                    <p class="mt-3 text-sm font-medium text-red-700 dark:text-red-300">{{ $errors->first() }}</p>
                @endif
            </form>

            {{-- FILTER INSTAN --}}
            <div class="{{ $card }}">
                <div class="flex flex-wrap items-end gap-4">
                    <div>
                        <label for="f-klas" class="{{ $label }}">Klasifikasi</label>
                        <select id="f-klas" class="{{ $input }}">
                            <option value="">Semua klasifikasi</option>
                            @foreach ($klasifikasiList as $k)
                                <option value="{{ $k->id }}">{{ $k->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="f-wil" class="{{ $label }}">Wilayah</label>
                        <select id="f-wil" class="{{ $input }}">
                            <option value="">Semua wilayah</option>
                            @foreach ($wilayahList as $w)
                                <option value="{{ $w->id }}">{{ $w->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <span class="{{ $label }}">Tampilan peta</span>
                        <div class="mt-1 flex gap-2">
                            <button type="button" data-mode="titik" class="mode {{ $tombol }}">Titik</button>
                            <button type="button" data-mode="heat" class="mode {{ $tombol }}">Heatmap</button>
                        </div>
                    </div>
                    <button type="button" id="f-reset" class="{{ $tombol }}">Reset tampilan</button>
                    <label class="ms-auto flex items-center gap-2 text-sm text-slate-600 dark:text-slate-400">
                        <input id="sinkron" type="checkbox" checked class="rounded border-slate-300 text-teal-600 focus:ring-teal-600">
                        Sinkronkan gerakan peta
                    </label>
                </div>
                <p class="mt-3 text-xs text-slate-500 dark:text-slate-400">
                    <span id="info-mode"></span>
                    Klik baris di tabel bawah untuk memfokuskan kedua peta ke klasifikasi atau wilayah itu.
                </p>
            </div>

            {{-- RINGKASAN --}}
            <div class="grid gap-4 sm:grid-cols-3">
                <div class="{{ $card }}">
                    <p class="{{ $label }}">Event di Peta A</p>
                    <p id="k-a" class="mt-1 text-3xl font-semibold text-amber-600 dark:text-amber-400">0</p>
                    <p class="text-xs text-slate-500 dark:text-slate-400">{{ $aDari->format('d M Y') }} – {{ $aSampai->format('d M Y') }}</p>
                </div>
                <div class="{{ $card }}">
                    <p class="{{ $label }}">Event di Peta B</p>
                    <p id="k-b" class="mt-1 text-3xl font-semibold text-teal-600 dark:text-teal-400">0</p>
                    <p class="text-xs text-slate-500 dark:text-slate-400">{{ $bDari->format('d M Y') }} – {{ $bSampai->format('d M Y') }}</p>
                </div>
                <div class="{{ $card }}">
                    <p class="{{ $label }}">Perubahan (Peta B terhadap Peta A)</p>
                    <p class="mt-1 text-3xl font-semibold text-slate-900 dark:text-slate-100">
                        <span id="k-selisih">0</span>
                        <span id="k-persen" class="text-base font-medium text-slate-500 dark:text-slate-400"></span>
                    </p>
                </div>
            </div>

            {{-- DUA PETA --}}
            <div class="grid gap-4 lg:grid-cols-2">
                <div class="{{ $card }}">
                    <h3 class="mb-2 flex items-center gap-2 text-sm font-semibold text-amber-600 dark:text-amber-400">
                        <span class="inline-block h-3 w-3 rounded-full" style="background:#d97706"></span>
                        Peta A: {{ $aDari->format('d M Y') }} – {{ $aSampai->format('d M Y') }}
                        <span class="ms-auto text-xs font-normal text-slate-500 dark:text-slate-400"><span id="n-a">0</span> event</span>
                    </h3>
                    <div id="peta-a" style="height: 460px; isolation: isolate;" class="rounded-xl"></div>
                </div>
                <div class="{{ $card }}">
                    <h3 class="mb-2 flex items-center gap-2 text-sm font-semibold text-teal-600 dark:text-teal-400">
                        <span class="inline-block h-3 w-3 rounded-full" style="background:#0d9488"></span>
                        Peta B: {{ $bDari->format('d M Y') }} – {{ $bSampai->format('d M Y') }}
                        <span class="ms-auto text-xs font-normal text-slate-500 dark:text-slate-400"><span id="n-b">0</span> event</span>
                    </h3>
                    <div id="peta-b" style="height: 460px; isolation: isolate;" class="rounded-xl"></div>
                </div>
            </div>

            <p id="kosong" class="hidden text-center text-sm text-slate-500 dark:text-slate-400">
                Tidak ada event yang disetujui di Kota Bandung dengan pilihan ini. Coba ubah filter atau tanggalnya.
            </p>

            {{-- TABEL PERBANDINGAN --}}
            <div class="grid gap-4 lg:grid-cols-2">
                @foreach (['tabel-klas' => 'Perubahan per klasifikasi', 'tabel-wil' => 'Perubahan per wilayah'] as $idTabel => $judul)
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
                                        <th scope="col" class="px-4 py-2 font-semibold"><span class="sr-only">Perbandingan</span></th>
                                    </tr>
                                </thead>
                                <tbody id="{{ $idTabel }}" class="divide-y divide-slate-200 dark:divide-slate-800"></tbody>
                            </table>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script src="https://unpkg.com/leaflet.heat@0.2.0/dist/leaflet-heat.js"></script>
    <script>
        const dataA = @json($titikA);
        const dataB = @json($titikB);
        const klasList = @json($klasifikasiList);
        const wilList = @json($wilayahList);
        const batas = @json($batas);

        const WARNA = { a: '#d97706', b: '#0d9488' };
        const GRAD = {
            a: { 0.3: '#fde68a', 0.6: '#f59e0b', 1: '#b45309' },
            b: { 0.3: '#99f6e4', 0.6: '#14b8a6', 1: '#0f766e' }
        };
        const INFO = {
            titik: 'Klik titik untuk melihat detail.',
            heat: 'Warna makin pekat berarti makin banyak event di area itu.'
        };

        const $ = (id) => document.getElementById(id);
        const esc = (s) => String(s ?? '').replace(/[&<>"']/g, (c) => ({
            '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
        }[c]));

        const state = { klasifikasi: '', wilayah: '', mode: 'titik' };

        // ---------- Peta ----------
        const batasWilayah = L.latLngBounds(
            [batas.lat_min, batas.lng_min],
            [batas.lat_max, batas.lng_max]
        );

        function buatPeta(id) {
            const m = L.map(id, {
                minZoom: 11,
                maxBounds: batasWilayah.pad(0.1),
                maxBoundsViscosity: 1.0
            });
            L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 18,
                attribution: '&copy; OpenStreetMap'
            }).addTo(m);
            m.fitBounds(batasWilayah);
            return m;
        }

        const petaA = buatPeta('peta-a');
        const petaB = buatPeta('peta-b');
        let lapisanA = null;
        let lapisanB = null;

        // ---------- Penyaringan ----------
        const saring = (arr) => arr.filter((p) =>
            (state.klasifikasi === '' || String(p.klasifikasi_id) === state.klasifikasi) &&
            (state.wilayah === '' || String(p.wilayah_id) === state.wilayah)
        );

        // ---------- Menggambar ----------
        function gambar(peta, data, kunci, lapisanLama) {
            if (lapisanLama) peta.removeLayer(lapisanLama);
            let lapisan;

            if (state.mode === 'heat') {
                lapisan = L.heatLayer(data.map((p) => [p.lat, p.lng, 1]), {
                    radius: 30, blur: 22, minOpacity: 0.4, gradient: GRAD[kunci]
                });
            } else {
                lapisan = L.layerGroup();
                data.forEach((p) => {
                    L.circleMarker([p.lat, p.lng], {
                        radius: 7, color: WARNA[kunci], fillColor: WARNA[kunci], fillOpacity: 0.6, weight: 2
                    }).bindPopup(
                        '<strong>' + esc(p.title) + '</strong><br>' +
                        esc(p.klasifikasi) + ' · ' + esc(p.wilayah) + '<br>' + esc(p.waktu)
                    ).addTo(lapisan);
                });
            }
            lapisan.addTo(peta);
            return lapisan;
        }

        function renderPeta(sesuaikan) {
            const a = saring(dataA);
            const b = saring(dataB);
            lapisanA = gambar(petaA, a, 'a', lapisanA);
            lapisanB = gambar(petaB, b, 'b', lapisanB);

            $('n-a').textContent = a.length;
            $('n-b').textContent = b.length;
            $('kosong').classList.toggle('hidden', a.length + b.length > 0);

            if (sesuaikan) {
                const semua = a.concat(b).map((p) => [p.lat, p.lng]);
                const opsi = { padding: [30, 30], maxZoom: 15, animate: false };
                if (semua.length) {
                    petaA.fitBounds(semua, opsi);
                    petaB.fitBounds(semua, opsi);
                } else {
                    petaA.fitBounds(batasWilayah, { animate: false });
                    petaB.fitBounds(batasWilayah, { animate: false });
                }
            }
        }

        // ---------- Kartu ringkasan ----------
        function renderKartu() {
            const a = saring(dataA).length;
            const b = saring(dataB).length;
            const selisih = b - a;
            $('k-a').textContent = a;
            $('k-b').textContent = b;
            $('k-selisih').textContent = (selisih > 0 ? '+' : '') + selisih;
            $('k-persen').textContent = a > 0
                ? '(' + (selisih > 0 ? '+' : '') + (Math.round(selisih / a * 1000) / 10) + '%)'
                : '';
        }

        // ---------- Tabel ----------
        function bangunTabel(idTbody, daftar, ambilId, namaTanpa, saringLain, terpilih) {
            const a = dataA.filter(saringLain);
            const b = dataB.filter(saringLain);

            const baris = daftar.map((x) => ({
                id: x.id,
                nama: x.name,
                a: a.filter((p) => ambilId(p) === x.id).length,
                b: b.filter((p) => ambilId(p) === x.id).length
            }));
            const aN = a.filter((p) => ambilId(p) === null).length;
            const bN = b.filter((p) => ambilId(p) === null).length;
            if (aN + bN > 0) baris.push({ id: null, nama: namaTanpa, a: aN, b: bN });

            const tampil = baris.filter((r) => r.a + r.b > 0 || (r.id !== null && String(r.id) === terpilih));
            const maks = Math.max(1, ...tampil.map((r) => Math.max(r.a, r.b)));

            $(idTbody).innerHTML = tampil.length === 0
                ? '<tr><td colspan="5" class="px-4 py-6 text-center text-slate-500 dark:text-slate-400">Tidak ada data.</td></tr>'
                : tampil.map((r) => {
                    const selisih = r.b - r.a;
                    const warnaSel = selisih > 0
                        ? 'text-teal-600 dark:text-teal-400'
                        : (selisih < 0 ? 'text-red-600 dark:text-red-400' : 'text-slate-500');
                    const dipilih = r.id !== null && String(r.id) === terpilih;
                    const kelas = r.id === null ? '' : 'baris-klik' + (dipilih ? ' baris-pilih' : '');
                    const atribut = r.id === null ? '' : ' data-id="' + r.id + '"';

                    return '<tr class="' + kelas + '"' + atribut + '>' +
                        '<td class="px-4 py-2 text-slate-900 dark:text-slate-100">' + esc(r.nama) + '</td>' +
                        '<td class="px-4 py-2 text-end text-slate-600 dark:text-slate-400">' + r.a + '</td>' +
                        '<td class="px-4 py-2 text-end text-slate-600 dark:text-slate-400">' + r.b + '</td>' +
                        '<td class="px-4 py-2 text-end font-semibold ' + warnaSel + '">' + (selisih > 0 ? '+' : '') + selisih + '</td>' +
                        '<td class="w-32 px-4 py-2">' +
                        '<div class="h-1.5 rounded-full" style="width:' + (r.a / maks * 100) + '%;background:' + WARNA.a + '"></div>' +
                        '<div class="mt-1 h-1.5 rounded-full" style="width:' + (r.b / maks * 100) + '%;background:' + WARNA.b + '"></div>' +
                        '</td></tr>';
                }).join('');
        }

        function renderTabel() {
            // Tiap tabel disaring oleh filter lawannya, supaya baris yang dipilih tetap terlihat
            bangunTabel('tabel-klas', klasList, (p) => p.klasifikasi_id, 'Tanpa klasifikasi',
                (p) => state.wilayah === '' || String(p.wilayah_id) === state.wilayah, state.klasifikasi);
            bangunTabel('tabel-wil', wilList, (p) => p.wilayah_id, 'Tanpa wilayah',
                (p) => state.klasifikasi === '' || String(p.klasifikasi_id) === state.klasifikasi, state.wilayah);
        }

        // ---------- Kontrol ----------
        function renderKontrol() {
            $('f-klas').value = state.klasifikasi;
            $('f-wil').value = state.wilayah;
            $('info-mode').textContent = INFO[state.mode] + ' ';
            document.querySelectorAll('.mode').forEach((btn) => {
                const aktif = state.mode === btn.dataset.mode;
                btn.style.background = aktif ? '#0f766e' : '';
                btn.style.color = aktif ? '#fff' : '';
                btn.style.borderColor = aktif ? '#0f766e' : '';
            });
        }

        function renderSemua(sesuaikan) {
            renderKontrol();
            renderKartu();
            renderTabel();
            renderPeta(sesuaikan);
        }

        $('f-klas').addEventListener('change', (e) => { state.klasifikasi = e.target.value; renderSemua(true); });
        $('f-wil').addEventListener('change', (e) => { state.wilayah = e.target.value; renderSemua(true); });

        document.querySelectorAll('.mode').forEach((btn) => {
            btn.addEventListener('click', () => {
                state.mode = btn.dataset.mode;
                renderKontrol();
                renderPeta(false);
            });
        });

        $('f-reset').addEventListener('click', () => {
            state.klasifikasi = '';
            state.wilayah = '';
            state.mode = 'titik';
            renderSemua(true);
        });

        // Klik baris tabel: pilih atau batalkan filter
        $('tabel-klas').addEventListener('click', (e) => {
            const tr = e.target.closest('tr[data-id]');
            if (!tr) return;
            state.klasifikasi = state.klasifikasi === tr.dataset.id ? '' : tr.dataset.id;
            renderSemua(true);
        });
        $('tabel-wil').addEventListener('click', (e) => {
            const tr = e.target.closest('tr[data-id]');
            if (!tr) return;
            state.wilayah = state.wilayah === tr.dataset.id ? '' : tr.dataset.id;
            renderSemua(true);
        });

        // ---------- Sinkronisasi geser dan zoom ----------
        const cek = $('sinkron');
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

        renderSemua(true);
    </script>
</x-app-layout>