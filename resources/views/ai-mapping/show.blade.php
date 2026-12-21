@php
    $inputClass = 'mt-1 block w-full rounded-xl border-slate-300 bg-white py-2.5 text-slate-900 shadow-sm focus:border-teal-600 focus:ring-teal-600 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100 dark:focus:border-teal-500 dark:focus:ring-teal-500';
    $isDraft = $draft->status === \App\Models\AiMappingDraft::STATUS_DRAFT;
    $proposals = $draft->result ?? [];
    $hasOld = old('events') !== null;
    $maxTime = now('Asia/Jakarta')->format('Y-m-d\TH:i');
@endphp

<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <h2 class="text-xl font-semibold tracking-tight text-slate-900 dark:text-slate-100">
                {{ __('Tinjau Hasil Analisis AI') }}
            </h2>
            <a href="{{ route('ai-mapping.index') }}"
               class="rounded-xl px-4 py-2 text-sm font-semibold text-slate-600 hover:bg-slate-100 focus:outline-none focus-visible:ring-2 focus-visible:ring-teal-600 dark:text-slate-300 dark:hover:bg-slate-800">
                &larr; Kembali
            </a>
        </div>
    </x-slot>

    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">

    <div class="py-10">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <x-auth-session-status :status="session('status')" />

            {{-- Ringkasan sumber --}}
            <div class="rounded-2xl border border-slate-200 bg-white p-6 dark:border-slate-800 dark:bg-slate-900">
                <dl class="grid grid-cols-1 gap-4 text-sm sm:grid-cols-2">
                    <div>
                        <dt class="font-semibold text-slate-500 dark:text-slate-400">Jenis sumber</dt>
                        <dd class="mt-1 text-slate-900 dark:text-slate-100">{{ $sourceLabels[$draft->source_type] ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt class="font-semibold text-slate-500 dark:text-slate-400">Nama sumber</dt>
                        <dd class="mt-1 text-slate-900 dark:text-slate-100">{{ $draft->source_name ?: '-' }}</dd>
                    </div>
                    @if ($draft->source_url)
                        <div class="sm:col-span-2">
                            <dt class="font-semibold text-slate-500 dark:text-slate-400">Tautan sumber</dt>
                            <dd class="mt-1 break-all">
                                <a href="{{ $draft->source_url }}" target="_blank" rel="noopener noreferrer"
                                   class="text-teal-700 hover:underline dark:text-teal-400">{{ $draft->source_url }}</a>
                            </dd>
                        </div>
                    @endif
                    <div>
                        <dt class="font-semibold text-slate-500 dark:text-slate-400">Dianalisis</dt>
                        <dd class="mt-1 text-slate-900 dark:text-slate-100">
                            {{ $draft->created_at->timezone('Asia/Jakarta')->format('d M Y H:i') }} WIB
                            @if ($draft->model)
                                <span class="text-xs text-slate-500 dark:text-slate-400">({{ $draft->model }})</span>
                            @endif
                        </dd>
                    </div>
                    <div>
                        <dt class="font-semibold text-slate-500 dark:text-slate-400">Status</dt>
                        <dd class="mt-1 text-slate-900 dark:text-slate-100">
                            {{ \App\Models\AiMappingDraft::STATUS_LABELS[$draft->status] ?? $draft->status }}
                        </dd>
                    </div>
                </dl>

                <details class="mt-4">
                    <summary class="cursor-pointer text-sm font-semibold text-teal-700 dark:text-teal-400">
                        Lihat teks sumber
                    </summary>
                    <p class="mt-2 whitespace-pre-line rounded-xl bg-slate-50 p-4 text-sm text-slate-700 dark:bg-slate-800/50 dark:text-slate-300">{{ $draft->source_text }}</p>
                </details>
            </div>

            @if ($isDraft)
                <div class="rounded-xl bg-amber-50 px-4 py-3 text-sm text-amber-800 dark:bg-amber-500/10 dark:text-amber-300">
                    Ini hanya <strong>usulan AI</strong> dan bisa saja keliru. Periksa setiap isian, tentukan titik di
                    peta, lalu centang event yang ingin disimpan. Event yang disimpan berstatus
                    <strong>menunggu verifikasi</strong>.
                </div>

                @if ($errors->has('events'))
                    <div class="rounded-xl bg-red-50 px-4 py-3 text-sm font-medium text-red-800 dark:bg-red-500/10 dark:text-red-300">
                        {{ $errors->first('events') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('ai-mapping.save', $draft) }}" class="space-y-6">
                    @csrf

                    @foreach ($proposals as $i => $item)
                        @php
                            $err = fn ($field) => collect($errors->get("events.$i.$field"))->flatten()->all();
                            $checked = $hasOld ? ! empty(old("events.$i.selected")) : true;
                            $selectedGroups = old("events.$i.social_group_ids", $item['social_group_ids'] ?? []);
                            $dateNote = $item['occurred_at_note'] ?? null;
                            $dateRaw = $item['occurred_at_raw'] ?? null;
                        @endphp

                        <section data-map-card
                                 class="space-y-5 rounded-2xl border border-slate-200 bg-white p-6 dark:border-slate-800 dark:bg-slate-900 sm:p-8">
                            <label class="flex items-center gap-3 text-sm font-semibold text-slate-900 dark:text-slate-100">
                                <input type="checkbox" name="events[{{ $i }}][selected]" value="1"
                                       @checked($checked)
                                       class="js-selected rounded border-slate-300 text-teal-700 focus:ring-teal-600 dark:border-slate-600 dark:bg-slate-800">
                                Simpan event usulan #{{ $loop->iteration }}
                            </label>

                            <div>
                                <x-input-label :for="'title-'.$i" value="Judul event" />
                                <input id="title-{{ $i }}" name="events[{{ $i }}][title]" type="text" maxlength="255"
                                       value="{{ old("events.$i.title", $item['title'] ?? '') }}" class="{{ $inputClass }}">
                                <x-input-error :messages="$err('title')" class="mt-2" />
                            </div>

                            <div>
                                <x-input-label :for="'description-'.$i" value="Kronologi kejadian" />
                                <textarea id="description-{{ $i }}" name="events[{{ $i }}][description]" rows="5" maxlength="5000"
                                          class="{{ $inputClass }}">{{ old("events.$i.description", $item['description'] ?? '') }}</textarea>
                                <x-input-error :messages="$err('description')" class="mt-2" />
                            </div>

                            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                                <div>
                                    <x-input-label :for="'occurred-'.$i" value="Tanggal & waktu kejadian (WIB)" />
                                    <input id="occurred-{{ $i }}" name="events[{{ $i }}][occurred_at]" type="datetime-local"
                                           max="{{ $maxTime }}"
                                           value="{{ old("events.$i.occurred_at", $item['occurred_at'] ?? '') }}" class="{{ $inputClass }}">
                                    <x-input-error :messages="$err('occurred_at')" class="mt-2" />
                                     @if ($dateNote === 'date_only')
                                        <p class="mt-1 text-xs text-amber-700 dark:text-amber-300">Jam tidak disebut di teks, diisi 00:00. Sesuaikan jika perlu.</p>
                                    @elseif ($dateNote === 'missing')
                                        <p class="mt-1 text-xs text-amber-700 dark:text-amber-300">AI tidak menemukan tanggal kejadian pada teks. Isi secara manual.</p>
                                    @elseif ($dateNote === 'unreadable')
                                        <p class="mt-1 text-xs text-amber-700 dark:text-amber-300">Format tanggal dari AI ({{ $dateRaw }}) tidak dapat dibaca. Isi secara manual.</p>
                                    @elseif ($dateNote === 'future')
                                        <p class="mt-1 text-xs text-amber-700 dark:text-amber-300">Tanggal usulan AI ({{ $dateRaw }}) berada di masa depan, jadi dikosongkan. Isi secara manual.</p>
                                    @endif
                                </div>
                                <div>
                                    <x-input-label :for="'classification-'.$i" value="Klasifikasi" />
                                    <select id="classification-{{ $i }}" name="events[{{ $i }}][event_classification_id]" class="{{ $inputClass }}">
                                        <option value="">Pilih klasifikasi</option>
                                        @foreach ($classifications as $classification)
                                            <option value="{{ $classification->id }}"
                                                @selected(old("events.$i.event_classification_id", $item['event_classification_id'] ?? null) == $classification->id)>
                                                {{ $classification->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <x-input-error :messages="$err('event_classification_id')" class="mt-2" />
                                </div>
                            </div>

                            <div>
                                <x-input-label :for="'region-'.$i" value="Wilayah" />
                                <select id="region-{{ $i }}" name="events[{{ $i }}][region_id]" class="{{ $inputClass }}">
                                    <option value="">Pilih wilayah</option>
                                    @foreach ($regions as $region)
                                        <option value="{{ $region->id }}"
                                            @selected(old("events.$i.region_id", $item['region_id'] ?? null) == $region->id)>
                                            {{ $region->name }}
                                        </option>
                                    @endforeach
                                </select>
                                <x-input-error :messages="$err('region_id')" class="mt-2" />
                            </div>

                            {{-- Lokasi --}}
                            <div class="space-y-3">
                                <x-input-label value="Titik lokasi kejadian" />
                                <p class="text-xs text-slate-500 dark:text-slate-400">
                                    @if (! empty($item['location_name']))
                                        Lokasi menurut teks: <strong>{{ $item['location_name'] }}</strong>.
                                    @endif
                                    @if (! empty($item['location_label']))
                                        Titik ditemukan otomatis ({{ $item['location_label'] }}); geser jika kurang tepat.
                                    @else
                                        Titik belum ditemukan otomatis. Klik peta untuk menandai lokasi atau isi koordinat manual.
                                    @endif
                                </p>
                                <p class="js-warn text-xs font-semibold text-red-600 dark:text-red-400" style="display:none"></p>
                                <div id="map-{{ $i }}" class="js-map w-full rounded-xl border border-slate-300 dark:border-slate-700"
                                     style="height: 15rem; z-index: 0;"></div>

                                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                                    <div>
                                        <x-input-label :for="'lat-'.$i" value="Latitude" />
                                        <input id="lat-{{ $i }}" name="events[{{ $i }}][latitude]" type="number" step="any"
                                               min="{{ $bounds['lat_min'] }}" max="{{ $bounds['lat_max'] }}"
                                               value="{{ old("events.$i.latitude", $item['latitude'] ?? '') }}"
                                               class="js-lat {{ $inputClass }}" placeholder="-6.9175">
                                        <x-input-error :messages="$err('latitude')" class="mt-2" />
                                    </div>
                                    <div>
                                        <x-input-label :for="'lng-'.$i" value="Longitude" />
                                        <input id="lng-{{ $i }}" name="events[{{ $i }}][longitude]" type="number" step="any"
                                               min="{{ $bounds['lng_min'] }}" max="{{ $bounds['lng_max'] }}"
                                               value="{{ old("events.$i.longitude", $item['longitude'] ?? '') }}"
                                               class="js-lng {{ $inputClass }}" placeholder="107.6191">
                                        <x-input-error :messages="$err('longitude')" class="mt-2" />
                                    </div>
                                </div>
                            </div>

                            {{-- Kelompok sosial --}}
                            <div>
                                <x-input-label value="Kelompok sosial yang terlibat (opsional)" />
                                @if ($socialGroups->isEmpty())
                                    <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">Belum ada kelompok sosial terdaftar.</p>
                                @else
                                    <div class="mt-2 max-h-40 space-y-2 overflow-y-auto rounded-xl border border-slate-300 bg-white p-3 dark:border-slate-700 dark:bg-slate-900">
                                        @foreach ($socialGroups as $socialGroup)
                                            <label class="flex items-center gap-3 text-sm text-slate-700 dark:text-slate-200">
                                                <input type="checkbox" name="events[{{ $i }}][social_group_ids][]"
                                                       value="{{ $socialGroup->id }}"
                                                       @checked(in_array($socialGroup->id, $selectedGroups))
                                                       class="rounded border-slate-300 text-teal-700 focus:ring-teal-600 dark:border-slate-600 dark:bg-slate-800">
                                                <span>{{ $socialGroup->name }} ({{ $socialGroup->group_type }})</span>
                                            </label>
                                        @endforeach
                                    </div>
                                @endif
                                @if (! empty($item['unmatched_groups']))
                                    <p class="mt-2 text-xs text-slate-500 dark:text-slate-400">
                                        Disebut AI tetapi belum terdaftar:
                                        <strong>{{ implode(', ', $item['unmatched_groups']) }}</strong>.
                                        Chronicler dapat mendaftarkannya di menu Profil kelompok sosial.
                                    </p>
                                @endif
                                <x-input-error :messages="$err('social_group_ids')" class="mt-2" />
                            </div>
                        </section>
                    @endforeach

                    <div class="flex flex-wrap items-center gap-3">
                        <x-primary-button>Simpan event terpilih</x-primary-button>
                        <a href="{{ route('ai-mapping.index') }}"
                           class="rounded-xl px-4 py-2.5 text-sm font-semibold text-slate-600 hover:bg-slate-100 focus:outline-none focus-visible:ring-2 focus-visible:ring-teal-600 dark:text-slate-300 dark:hover:bg-slate-800">
                            Kembali
                        </a>
                    </div>
                </form>

                <form method="POST" action="{{ route('ai-mapping.discard', $draft) }}"
                      onsubmit="return confirm('Buang draf ini? Event usulan tidak akan disimpan.');">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            class="rounded-xl border border-red-300 px-4 py-2.5 text-sm font-semibold text-red-700 hover:bg-red-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-red-600 dark:border-red-500/40 dark:text-red-300 dark:hover:bg-red-500/10">
                        Buang draf
                    </button>
                </form>
            @elseif ($draft->status === \App\Models\AiMappingDraft::STATUS_SAVED)
                <div class="rounded-2xl border border-slate-200 bg-white p-6 dark:border-slate-800 dark:bg-slate-900">
                    <h3 class="font-semibold text-slate-900 dark:text-slate-100">Event yang disimpan dari draf ini</h3>
                    <ul class="mt-3 divide-y divide-slate-200 text-sm dark:divide-slate-800">
                        @forelse ($draft->events as $event)
                            <li class="flex flex-wrap items-center justify-between gap-3 py-3">
                                <span class="font-medium text-slate-900 dark:text-slate-100">{{ $event->title }}</span>
                                <span class="flex items-center gap-3">
                                    <span class="text-slate-500 dark:text-slate-400">{{ $event->statusLabel() }}</span>
                                    <a href="{{ route('events.verification.show', $event) }}"
                                       class="text-teal-700 hover:underline dark:text-teal-400">Buka</a>
                                </span>
                            </li>
                        @empty
                            <li class="py-3 text-slate-500 dark:text-slate-400">Event sudah tidak tersedia.</li>
                        @endforelse
                    </ul>
                </div>
            @else
                <div class="rounded-xl bg-slate-100 px-4 py-3 text-sm text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                    Draf ini sudah dibuang dan tidak ada event yang disimpan.
                </div>
            @endif
        </div>
    </div>

    @if ($isDraft)
        <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
        <script>
            (function () {
                const batas = @json($bounds);
                // Batas Kota Bandung: [[selatan, barat], [utara, timur]]
                const batasWilayah = L.latLngBounds(
                    [batas.lat_min, batas.lng_min],
                    [batas.lat_max, batas.lng_max]
                );
                const maps = [];

                document.querySelectorAll('[data-map-card]').forEach(function (card) {
                    const latInput = card.querySelector('.js-lat');
                    const lngInput = card.querySelector('.js-lng');
                    const warning = card.querySelector('.js-warn');
                    const checkbox = card.querySelector('.js-selected');

                    function warn(message) {
                        warning.textContent = message || '';
                        warning.style.display = message ? 'block' : 'none';
                    }

                    const map = L.map(card.querySelector('.js-map'), {
                        minZoom: 11,
                        maxBounds: batasWilayah.pad(0.1),
                        maxBoundsViscosity: 1.0
                    });
                    L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
                        maxZoom: 18,
                        attribution: '&copy; OpenStreetMap'
                    }).addTo(map);
                    map.fitBounds(batasWilayah);
                    maps.push(map);

                    let marker = null;
                    let lastValid = null;

                    function writeInputs(lat, lng) {
                        latInput.value = lat.toFixed(7);
                        lngInput.value = lng.toFixed(7);
                    }

                    function setMarker(lat, lng) {
                        lastValid = [lat, lng];
                        if (marker) {
                            marker.setLatLng([lat, lng]);
                            return;
                        }
                        marker = L.marker([lat, lng], { draggable: true }).addTo(map);
                        marker.on('dragend', function () {
                            const p = marker.getLatLng();
                            if (!batasWilayah.contains(p)) {
                                marker.setLatLng(lastValid);
                                warn('Lokasi harus berada di dalam wilayah Kota Bandung.');
                                return;
                            }
                            warn('');
                            lastValid = [p.lat, p.lng];
                            writeInputs(p.lat, p.lng);
                        });
                    }

                    const startLat = parseFloat(latInput.value);
                    const startLng = parseFloat(lngInput.value);
                    if (!isNaN(startLat) && !isNaN(startLng) && batasWilayah.contains([startLat, startLng])) {
                        setMarker(startLat, startLng);
                        map.setView([startLat, startLng], 15);
                    }

                    map.on('click', function (e) {
                        if (!batasWilayah.contains(e.latlng)) {
                            warn('Lokasi harus berada di dalam wilayah Kota Bandung.');
                            return;
                        }
                        warn('');
                        setMarker(e.latlng.lat, e.latlng.lng);
                        writeInputs(e.latlng.lat, e.latlng.lng);
                    });

                    function syncFromInputs() {
                        const lat = parseFloat(latInput.value);
                        const lng = parseFloat(lngInput.value);
                        if (isNaN(lat) || isNaN(lng)) return;
                        if (!batasWilayah.contains([lat, lng])) {
                            warn('Koordinat berada di luar wilayah Kota Bandung.');
                            return;
                        }
                        warn('');
                        setMarker(lat, lng);
                        map.setView([lat, lng], Math.max(map.getZoom(), 15));
                    }
                    latInput.addEventListener('change', syncFromInputs);
                    lngInput.addEventListener('change', syncFromInputs);

                    // Kartu yang tidak dicentang tampil redup.
                    function applyChecked() { card.classList.toggle('opacity-60', !checkbox.checked); }
                    checkbox.addEventListener('change', applyChecked);
                    applyChecked();
                });

                // Garis batas wilayah yang sama dengan peta lain (diabaikan jika file tidak ada).
                fetch('/geojson/bandung.geojson')
                    .then((r) => (r.ok ? r.json() : null))
                    .then((g) => {
                        if (!g) return;
                        maps.forEach((m) => L.geoJSON(g, { style: { color: '#64748b', weight: 1, fillOpacity: 0 }, interactive: false }).addTo(m));
                    })
                    .catch(() => {});
            })();
        </script>
    @endif
</x-app-layout>