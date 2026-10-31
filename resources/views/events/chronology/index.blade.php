<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold tracking-tight text-slate-900 dark:text-slate-100">
            {{ __('Data Kronologis Kejadian') }}
        </h2>
    </x-slot>

    @php
        $input = 'mt-1 block w-full rounded-xl border-slate-300 bg-white text-sm text-slate-900 focus:border-teal-600 focus:ring-teal-600 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100';
        $label = 'block text-xs font-semibold text-slate-500 dark:text-slate-400';
    @endphp

    <div class="py-10">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4">

            <p class="text-sm text-slate-600 dark:text-slate-400">
                Menampilkan kejadian yang sudah disetujui, berurutan berdasarkan waktu kejadian.
                Total: <span class="font-semibold text-slate-900 dark:text-slate-100">{{ $events->total() }}</span> event.
            </p>

            {{-- FILTER --}}
            <form method="GET" action="{{ route('events.chronology.index') }}"
                  class="rounded-2xl border border-slate-200 bg-white p-4 dark:border-slate-800 dark:bg-slate-900">
                <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-6">
                    <div class="lg:col-span-2">
                        <label for="q" class="{{ $label }}">Cari judul</label>
                        <input id="q" type="text" name="q" value="{{ request('q') }}" placeholder="Judul event" class="{{ $input }}">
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

                    <div>
                        <label for="dari" class="{{ $label }}">Dari tanggal</label>
                        <input id="dari" type="date" name="dari" value="{{ request('dari') }}" class="{{ $input }}">
                    </div>

                    <div>
                        <label for="sampai" class="{{ $label }}">Sampai tanggal</label>
                        <input id="sampai" type="date" name="sampai" value="{{ request('sampai') }}" class="{{ $input }}">
                    </div>
                </div>

                @if ($errors->any())
                    <p class="mt-3 text-sm font-medium text-red-700 dark:text-red-300">{{ $errors->first() }}</p>
                @endif

                <div class="mt-4 flex flex-wrap items-end gap-3">
                    <div>
                        <label for="urutan" class="{{ $label }}">Urutan waktu</label>
                        <select id="urutan" name="urutan" class="{{ $input }}">
                            <option value="asc" @selected($urutan === 'asc')>Terlama ke terbaru</option>
                            <option value="desc" @selected($urutan === 'desc')>Terbaru ke terlama</option>
                        </select>
                    </div>
                    <button type="submit"
                            class="rounded-xl bg-teal-700 px-4 py-2 text-sm font-semibold text-white hover:bg-teal-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-teal-600 dark:bg-teal-500 dark:text-slate-950 dark:hover:bg-teal-400">
                        Terapkan
                    </button>
                    <a href="{{ route('events.chronology.index') }}"
                       class="rounded-xl border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50 dark:border-slate-700 dark:text-slate-300 dark:hover:bg-slate-800">
                        Reset
                    </a>
                </div>
            </form>

            {{-- TABEL --}}
            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white dark:border-slate-800 dark:bg-slate-900">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200 text-sm dark:divide-slate-800">
                        <thead class="bg-slate-50 text-left text-slate-500 dark:bg-slate-800/50 dark:text-slate-400">
                            <tr>
                                <th scope="col" class="px-6 py-3 font-semibold">No</th>
                                <th scope="col" class="px-6 py-3 font-semibold">Waktu kejadian</th>
                                <th scope="col" class="px-6 py-3 font-semibold">Event</th>
                                <th scope="col" class="px-6 py-3 font-semibold">Klasifikasi</th>
                                <th scope="col" class="px-6 py-3 font-semibold">Wilayah</th>
                                <th scope="col" class="px-6 py-3 font-semibold">Koordinat</th>
                                <th scope="col" class="px-6 py-3 font-semibold">Pencatat</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200 dark:divide-slate-800">
                            @forelse ($events as $event)
                                <tr class="hover:bg-slate-50/60 dark:hover:bg-slate-800/30">
                                    <td class="whitespace-nowrap px-6 py-4 text-slate-500 dark:text-slate-400">{{ $events->firstItem() + $loop->index }}</td>
                                    <td class="whitespace-nowrap px-6 py-4 text-slate-600 dark:text-slate-400">{{ $event->occurred_at?->format('d M Y H:i') ?? '-' }}</td>
                                    <td class="px-6 py-4">
                                        <div class="font-semibold text-slate-900 dark:text-slate-100">{{ $event->title }}</div>
                                        @if ($event->description)
                                            <div class="mt-0.5 text-xs text-slate-500 dark:text-slate-400">{{ \Illuminate\Support\Str::limit($event->description, 90) }}</div>
                                        @endif
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-4 text-slate-600 dark:text-slate-400">{{ $event->classification?->name ?? '-' }}</td>
                                    <td class="whitespace-nowrap px-6 py-4 text-slate-600 dark:text-slate-400">{{ $event->region?->name ?? '-' }}</td>
                                    <td class="whitespace-nowrap px-6 py-4 text-slate-600 dark:text-slate-400">
                                        @if ($event->latitude !== null && $event->longitude !== null)
                                            {{ number_format((float) $event->latitude, 5) }}, {{ number_format((float) $event->longitude, 5) }}
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-4 text-slate-600 dark:text-slate-400">{{ $event->recorder?->name ?? '-' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-6 py-10 text-center text-slate-500 dark:text-slate-400">
                                        Belum ada event yang disetujui pada filter ini.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div>
                {{ $events->links() }}
            </div>
        </div>
    </div>
</x-app-layout>