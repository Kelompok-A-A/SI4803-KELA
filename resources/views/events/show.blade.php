<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <h2 class="text-xl font-semibold tracking-tight text-slate-900 dark:text-slate-100">
                {{ __('Detail Event Sosial') }}
            </h2>
            <a href="{{ route('events.record.index') }}"
               class="rounded-xl px-4 py-2.5 text-sm font-semibold text-slate-600 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800">
                Kembali ke daftar
            </a>
        </div>
    </x-slot>

    @php
        $badge = [
            'pending'  => 'bg-amber-50 text-amber-800 dark:bg-amber-500/10 dark:text-amber-300',
            'approved' => 'bg-emerald-50 text-emerald-800 dark:bg-emerald-500/10 dark:text-emerald-300',
            'rejected' => 'bg-red-50 text-red-800 dark:bg-red-500/10 dark:text-red-300',
        ];
        $label = 'text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400';
        $editable = $event->status !== \App\Models\Event::STATUS_APPROVED;
    @endphp

    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">

    <div class="py-10">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4">
            <x-auth-session-status :status="session('status')" />

            <div class="space-y-6 rounded-2xl border border-slate-200 bg-white p-6 dark:border-slate-800 dark:bg-slate-900 sm:p-8">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <h3 class="text-lg font-semibold text-slate-900 dark:text-slate-100">{{ $event->title }}</h3>
                    <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold {{ $badge[$event->status] ?? '' }}">
                        {{ $event->statusLabel() }}
                    </span>
                </div>

                @if ($event->status === \App\Models\Event::STATUS_REJECTED && $event->rejection_reason)
                    <div class="rounded-xl border border-red-200 bg-red-50 p-3 text-sm text-red-800 dark:border-red-500/30 dark:bg-red-500/10 dark:text-red-300">
                        Alasan penolakan: {{ $event->rejection_reason }}
                    </div>
                @endif

                <dl class="grid grid-cols-1 gap-5 text-sm sm:grid-cols-2">
                    <div>
                        <dt class="{{ $label }}">Kategori</dt>
                        <dd class="mt-1 text-slate-900 dark:text-slate-100">{{ $event->classification?->name ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt class="{{ $label }}">Waktu kejadian (WIB)</dt>
                        <dd class="mt-1 text-slate-900 dark:text-slate-100">
                            {{ $event->occurred_at?->timezone('Asia/Jakarta')->format('d M Y, H:i') ?? '-' }}
                        </dd>
                    </div>
                    <div>
                        <dt class="{{ $label }}">Wilayah</dt>
                        <dd class="mt-1 text-slate-900 dark:text-slate-100">{{ $event->region?->name ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt class="{{ $label }}">Koordinat</dt>
                        <dd class="mt-1 text-slate-900 dark:text-slate-100">{{ $event->latitude }}, {{ $event->longitude }}</dd>
                    </div>
                    <div class="sm:col-span-2">
                        <dt class="{{ $label }}">Sumber asli ({{ $event->source_name ? $event->source_name . ' · ' : '' }}{{ $event->sourceLabel() }})</dt>
                        <dd class="mt-1 break-all">
                            @if ($event->source_url)
                                <a href="{{ $event->source_url }}" target="_blank" rel="noopener noreferrer"
                                   class="text-teal-700 hover:underline dark:text-teal-400">{{ $event->source_url }}</a>
                            @else
                                <span class="text-slate-500 dark:text-slate-400">-</span>
                            @endif
                        </dd>
                    </div>
                    <div class="sm:col-span-2">
                        <dt class="{{ $label }}">Kronologi</dt>
                        <dd class="mt-1 whitespace-pre-line text-slate-900 dark:text-slate-100">{{ $event->description ?: '-' }}</dd>
                    </div>
                    <div class="sm:col-span-2">
                        <dt class="{{ $label }}">Kelompok sosial terlibat</dt>
                        <dd class="mt-1 text-slate-900 dark:text-slate-100">
                            {{ $event->socialGroups->pluck('name')->join(', ') ?: '-' }}
                        </dd>
                    </div>
                </dl>

                @if ($event->latitude !== null && $event->longitude !== null)
                    <div id="detail-map" style="height: 16rem; z-index: 0;" class="w-full rounded-xl border border-slate-300 dark:border-slate-700"></div>
                @endif

                <div>
                    <p class="{{ $label }}">Foto bukti ({{ $event->attachments->count() }})</p>
                    @if ($event->attachments->isEmpty())
                        <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Tidak ada foto bukti.</p>
                    @else
                        <div class="mt-2 grid grid-cols-2 gap-3 sm:grid-cols-3">
                            @foreach ($event->attachments as $attachment)
                                @php $url = asset('storage/' . $attachment->file_path); @endphp
                                <a href="{{ $url }}" target="_blank" rel="noopener"
                                   class="block overflow-hidden rounded-xl border border-slate-200 dark:border-slate-700">
                                    <img src="{{ $url }}" alt="{{ $attachment->original_name }}" class="h-32 w-full object-cover">
                                </a>
                            @endforeach
                        </div>
                    @endif
                </div>

                @if ($editable)
                    <div class="flex items-center gap-3 border-t border-slate-200 pt-5 dark:border-slate-800">
                        <a href="{{ route('events.record.edit', $event) }}"
                           class="rounded-xl bg-teal-700 px-4 py-2.5 text-sm font-semibold text-white hover:bg-teal-800 dark:bg-teal-500 dark:text-slate-950 dark:hover:bg-teal-400">
                            Ubah event
                        </a>
                        <form method="POST" action="{{ route('events.record.destroy', $event) }}"
                              onsubmit="return confirm('Hapus event ini beserta foto buktinya? Tindakan ini tidak bisa dibatalkan.')">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="rounded-xl px-4 py-2.5 text-sm font-semibold text-red-600 hover:bg-red-50 dark:text-red-400 dark:hover:bg-red-500/10">
                                Hapus
                            </button>
                        </form>
                    </div>
                @else
                    <p class="border-t border-slate-200 pt-5 text-xs text-slate-500 dark:border-slate-800 dark:text-slate-400">
                        Event yang sudah disetujui analyst dikunci dan tidak dapat diubah atau dihapus.
                    </p>
                @endif
            </div>
        </div>
    </div>

    @if ($event->latitude !== null && $event->longitude !== null)
        <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
        <script>
            (function () {
                const batas = @json(\App\Models\Event::BANDUNG_BOUNDS);
                // Batas Kota Bandung: [[selatan, barat], [utara, timur]]
                const batasWilayah = L.latLngBounds(
                    [batas.lat_min, batas.lng_min],
                    [batas.lat_max, batas.lng_max]
                );

                const pos = [{{ (float) $event->latitude }}, {{ (float) $event->longitude }}];

                const map = L.map('detail-map', {
                    minZoom: 11,
                    maxBounds: batasWilayah.pad(0.1),
                    maxBoundsViscosity: 1.0
                });
                L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    maxZoom: 18,
                    attribution: '&copy; OpenStreetMap'
                }).addTo(map);

                map.setView(pos, 15);
                L.marker(pos).addTo(map);

                // Garis batas wilayah yang sama dengan peta analyst (diabaikan jika file tidak ada).
                fetch('/geojson/bandung.geojson')
                    .then((r) => (r.ok ? r.json() : null))
                    .then((g) => {
                        if (!g) return;
                        L.geoJSON(g, { style: { color: '#64748b', weight: 1, fillOpacity: 0 }, interactive: false }).addTo(map);
                    })
                    .catch(() => {});
            })();
        </script>
    @endif
</x-app-layout>
