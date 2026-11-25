{{--
    Form bersama untuk create dan edit event.
    Variabel: $action, $method ('POST'|'PUT'), $regions, $classifications, $socialGroups,
              $event (opsional, hanya saat edit), $submitLabel
--}}
@php
    $event = $event ?? null;
    $isEdit = $event !== null;

    $selectClass = 'mt-1 block w-full rounded-xl border-slate-300 bg-white py-2.5 text-slate-900 shadow-sm focus:border-teal-600 focus:ring-teal-600 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100 dark:focus:border-teal-500 dark:focus:ring-teal-500';

    $occurredDefault = $event?->occurred_at?->timezone('Asia/Jakarta')->format('Y-m-d\TH:i');
    $selectedGroups = old('social_group_ids', $event ? $event->socialGroups->pluck('id')->all() : []);
    $removeIds = old('remove_attachments', []);
@endphp

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">

<form method="POST" action="{{ $action }}" enctype="multipart/form-data"
      class="space-y-5 rounded-2xl border border-slate-200 bg-white p-6 dark:border-slate-800 dark:bg-slate-900 sm:p-8">
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    <div>
        <x-input-label for="title" value="Judul event" />
        <x-text-input id="title" name="title" type="text" class="mt-1 block w-full"
                      :value="old('title', $event?->title)" required autofocus maxlength="255" />
        <x-input-error :messages="$errors->get('title')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="event_classification_id" value="Kategori event" />
        <select id="event_classification_id" name="event_classification_id" required class="{{ $selectClass }}">
            <option value="">Pilih kategori</option>
            @foreach ($classifications as $classification)
                <option value="{{ $classification->id }}"
                    @selected(old('event_classification_id', $event?->event_classification_id) == $classification->id)>
                    {{ $classification->name }}
                </option>
            @endforeach
        </select>
        <x-input-error :messages="$errors->get('event_classification_id')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="description" value="Kronologi kejadian" />
        <textarea id="description" name="description" rows="6" maxlength="5000" required
                  placeholder="Tuliskan urutan kejadian: apa yang terjadi, kapan, siapa yang terlibat, dan dampaknya."
                  class="{{ $selectClass }}">{{ old('description', $event?->description) }}</textarea>
        <x-input-error :messages="$errors->get('description')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="occurred_at" value="Tanggal & waktu kejadian (WIB)" />
        <x-text-input id="occurred_at" name="occurred_at" type="datetime-local" class="mt-1 block w-full"
                      :value="old('occurred_at', $occurredDefault)" required
                      max="{{ now('Asia/Jakarta')->format('Y-m-d\TH:i') }}" />
        <x-input-error :messages="$errors->get('occurred_at')" class="mt-2" />
    </div>

    {{-- Sumber asli --}}
    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
        <div>
            <x-input-label for="source_type" value="Jenis sumber" />
            <select id="source_type" name="source_type" required class="{{ $selectClass }}">
                <option value="">Pilih jenis sumber</option>
                @foreach (\App\Models\Event::SOURCE_LABELS as $value => $label)
                    <option value="{{ $value }}" @selected(old('source_type', $event?->source_type) === $value)>
                        {{ $label }}
                    </option>
                @endforeach
            </select>
            <x-input-error :messages="$errors->get('source_type')" class="mt-2" />
        </div>
        <div data-source-field>
            <x-input-label for="source_name" value="Nama sumber" />
            <x-text-input id="source_name" name="source_name" type="text" class="mt-1 block w-full"
                          :value="old('source_name', $event?->source_name)" required maxlength="255"
                          placeholder="Detik, Kompas, Instagram, ..." />
            <x-input-error :messages="$errors->get('source_name')" class="mt-2" />
        </div>
    </div>
    <div data-source-field>
        <x-input-label for="source_url" value="Tautan (URL) sumber asli" />
        <x-text-input id="source_url" name="source_url" type="url" class="mt-1 block w-full"
                      :value="old('source_url', $event?->source_url)" required maxlength="2048"
                      placeholder="https://news.detik.com/..." />
        <x-input-error :messages="$errors->get('source_url')" class="mt-2" />
    </div>
    <p id="source-direct-note" style="display:none" class="text-xs text-slate-500 dark:text-slate-400">
        Pengamatan langsung tidak memerlukan nama sumber maupun tautan.
    </p>

    {{-- Lokasi --}}
    <div class="space-y-3">
        <x-input-label value="Titik lokasi kejadian" />
        <p class="text-xs text-slate-500 dark:text-slate-400">
            Peta dibatasi pada Kota Bandung. Klik peta untuk menandai lokasi, seret penanda untuk menggeser, atau isi koordinat secara manual.
        </p>
        <p id="location-warning" style="display:none" class="text-xs font-semibold text-red-600 dark:text-red-400"></p>
        <div id="location-map" style="height: 18rem; z-index: 0;" class="w-full rounded-xl border border-slate-300 dark:border-slate-700"></div>

        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
            <div>
                <x-input-label for="latitude" value="Latitude" />
                <x-text-input id="latitude" name="latitude" type="number" step="any" min="-7.05" max="-6.82"
                              class="mt-1 block w-full" :value="old('latitude', $event?->latitude)" required placeholder="-6.9175" />
                <x-input-error :messages="$errors->get('latitude')" class="mt-2" />
            </div>
            <div>
                <x-input-label for="longitude" value="Longitude" />
                <x-text-input id="longitude" name="longitude" type="number" step="any" min="107.52" max="107.76"
                              class="mt-1 block w-full" :value="old('longitude', $event?->longitude)" required placeholder="107.6191" />
                <x-input-error :messages="$errors->get('longitude')" class="mt-2" />
            </div>
        </div>
    </div>

    <div>
        <x-input-label for="region_id" value="Wilayah penugasan" />
        <select id="region_id" name="region_id" required class="{{ $selectClass }}">
            <option value="">Pilih wilayah</option>
            @foreach ($regions as $region)
                <option value="{{ $region->id }}" @selected(old('region_id', $event?->region_id) == $region->id)>
                    {{ $region->name }}
                </option>
            @endforeach
        </select>
        <x-input-error :messages="$errors->get('region_id')" class="mt-2" />
    </div>

    <div>
        <x-input-label value="Kelompok sosial yang terlibat (opsional)" />

        @if ($socialGroups->isEmpty())
            <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">
                Belum ada kelompok sosial.
                <a href="{{ route('social-groups.create') }}"
                   class="font-semibold text-teal-700 hover:underline dark:text-teal-400">
                    Tambah kelompok sosial
                </a>
            </p>
        @else
            <div class="mt-2 max-h-48 space-y-2 overflow-y-auto rounded-xl border border-slate-300 bg-white p-3 dark:border-slate-700 dark:bg-slate-900">
                @foreach ($socialGroups as $socialGroup)
                    <label class="flex items-center gap-3 text-sm text-slate-700 dark:text-slate-200">
                        <input type="checkbox" name="social_group_ids[]"
                               value="{{ $socialGroup->id }}"
                               @checked(in_array($socialGroup->id, $selectedGroups))
                               class="rounded border-slate-300 text-teal-700 focus:ring-teal-600 dark:border-slate-600 dark:bg-slate-800">
                        <span>{{ $socialGroup->name }} ({{ $socialGroup->group_type }})</span>
                    </label>
                @endforeach
            </div>
            <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">
                Centang kelompok yang terlibat. Boleh dikosongkan atau memilih lebih dari satu.
            </p>
        @endif

        <x-input-error :messages="$errors->get('social_group_ids')" class="mt-2" />
        <x-input-error :messages="collect($errors->get('social_group_ids.*'))->flatten()->all()" class="mt-2" />
    </div>

    {{-- Lampiran bukti --}}
    <div>
        <x-input-label for="attachments" value="Foto bukti pendukung (opsional)" />

        @if ($isEdit && $event->attachments->isNotEmpty())
            <div class="mt-2 grid grid-cols-2 gap-3 sm:grid-cols-3">
                @foreach ($event->attachments as $attachment)
                    <label class="block overflow-hidden rounded-xl border border-slate-200 text-xs dark:border-slate-700">
                        <img src="{{ asset('storage/' . $attachment->file_path) }}"
                             alt="{{ $attachment->original_name }}" class="h-28 w-full object-cover">
                        <span class="flex items-center gap-2 p-2 text-slate-600 dark:text-slate-300">
                            <input type="checkbox" name="remove_attachments[]" value="{{ $attachment->id }}"
                                   @checked(in_array($attachment->id, $removeIds))
                                   class="rounded border-slate-300 text-red-600 focus:ring-red-600 dark:border-slate-600 dark:bg-slate-800">
                            Hapus foto ini
                        </span>
                    </label>
                @endforeach
            </div>
        @endif

        <input id="attachments" name="attachments[]" type="file" multiple
               accept=".jpg,.jpeg,.png,image/jpeg,image/png"
               class="mt-2 block w-full rounded-xl border border-slate-300 bg-white p-2 text-sm text-slate-700 file:mr-4 file:rounded-lg file:border-0 file:bg-teal-50 file:px-4 file:py-2 file:font-semibold file:text-teal-700 hover:file:bg-teal-100 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-300 dark:file:bg-teal-500/10 dark:file:text-teal-300" />
        <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">
            Format JPG atau PNG, maksimal 5 MB per foto, maksimal 10 foto{{ $isEdit ? ' (termasuk foto yang sudah ada)' : '' }}.
        </p>
        <x-input-error :messages="$errors->get('attachments')" class="mt-2" />
        <x-input-error :messages="collect($errors->get('attachments.*'))->flatten()->all()" class="mt-2" />
    </div>

    <div class="flex items-center gap-3">
        <x-primary-button>{{ $submitLabel }}</x-primary-button>
        <a href="{{ route('events.record.index') }}"
           class="rounded-xl px-4 py-2.5 text-sm font-semibold text-slate-600 hover:bg-slate-100 focus:outline-none focus-visible:ring-2 focus-visible:ring-teal-600 dark:text-slate-300 dark:hover:bg-slate-800">
            Batal
        </a>
    </div>
</form>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    (function () {
        const batas = @json(\App\Models\Event::BANDUNG_BOUNDS);
        // Batas Kota Bandung: [[selatan, barat], [utara, timur]]
        const batasWilayah = L.latLngBounds(
            [batas.lat_min, batas.lng_min],
            [batas.lat_max, batas.lng_max]
        );

        const latInput = document.getElementById('latitude');
        const lngInput = document.getElementById('longitude');
        const warning = document.getElementById('location-warning');

        function warn(message) {
            warning.textContent = message || '';
            warning.style.display = message ? 'block' : 'none';
        }

        const map = L.map('location-map', {
            minZoom: 11,
            maxBounds: batasWilayah.pad(0.1),
            maxBoundsViscosity: 1.0
        });

        L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 18,
            attribution: '&copy; OpenStreetMap'
        }).addTo(map);

        map.fitBounds(batasWilayah);

        // Garis batas wilayah yang sama dengan peta analyst (diabaikan jika file tidak ada).
        fetch('/geojson/bandung.geojson')
            .then((r) => (r.ok ? r.json() : null))
            .then((g) => {
                if (!g) return;
                L.geoJSON(g, { style: { color: '#64748b', weight: 1, fillOpacity: 0 }, interactive: false }).addTo(map);
            })
            .catch(() => {});

        let marker = null;
        let lastValid = null;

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

        function writeInputs(lat, lng) {
            latInput.value = lat.toFixed(7);
            lngInput.value = lng.toFixed(7);
        }

        // Koordinat awal (saat edit atau setelah validasi gagal).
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
    })();
</script>

<script>
    (function () {
        const type = document.getElementById('source_type');
        const note = document.getElementById('source-direct-note');
        const fields = document.querySelectorAll('[data-source-field]');

        // Berita/media sosial: nama sumber & URL wajib. Pengamatan langsung: disembunyikan.
        function apply() {
            const direct = type.value === @json(\App\Models\Event::SOURCE_DIRECT);
            fields.forEach((box) => {
                box.style.display = direct ? 'none' : '';
                const input = box.querySelector('input');
                input.required = !direct;
                input.disabled = direct;
            });
            note.style.display = direct ? 'block' : 'none';
        }

        type.addEventListener('change', apply);
        apply();
    })();
</script>
