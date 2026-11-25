<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <h2 class="text-xl font-semibold tracking-tight text-slate-900 dark:text-slate-100">
                {{ __('Event Sosial Saya') }}
            </h2>
            <a href="{{ route('events.record.create') }}"
               class="inline-flex items-center justify-center rounded-xl bg-teal-700 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-teal-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-teal-600 focus-visible:ring-offset-2 dark:bg-teal-500 dark:text-slate-950 dark:hover:bg-teal-400 dark:focus-visible:ring-offset-slate-900">
                Catat event baru
            </a>
        </div>
    </x-slot>

    @php
        $badge = [
            'pending'  => 'bg-amber-50 text-amber-800 dark:bg-amber-500/10 dark:text-amber-300',
            'approved' => 'bg-emerald-50 text-emerald-800 dark:bg-emerald-500/10 dark:text-emerald-300',
            'rejected' => 'bg-red-50 text-red-800 dark:bg-red-500/10 dark:text-red-300',
        ];
        $fieldClass = 'block w-full rounded-xl border-slate-300 bg-white py-2 text-sm text-slate-900 shadow-sm focus:border-teal-600 focus:ring-teal-600 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100 dark:focus:border-teal-500 dark:focus:ring-teal-500';
        $hasFilter = request()->hasAny(['q', 'classification', 'status', 'from', 'to']);
    @endphp

    <div class="py-10">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4">
            <x-auth-session-status :status="session('status')" />

            {{-- Pencarian dan filter --}}
            <form method="GET" action="{{ route('events.record.index') }}"
                  class="grid grid-cols-1 gap-3 rounded-2xl border border-slate-200 bg-white p-4 dark:border-slate-800 dark:bg-slate-900 sm:grid-cols-2 lg:grid-cols-6">
                <div class="lg:col-span-2">
                    <label for="q" class="mb-1 block text-xs font-semibold text-slate-500 dark:text-slate-400">Cari</label>
                    <input id="q" name="q" type="search" value="{{ request('q') }}"
                           placeholder="Judul, kronologi, atau URL sumber" class="{{ $fieldClass }}">
                </div>
                <div>
                    <label for="classification" class="mb-1 block text-xs font-semibold text-slate-500 dark:text-slate-400">Kategori</label>
                    <select id="classification" name="classification" class="{{ $fieldClass }}">
                        <option value="">Semua</option>
                        @foreach ($classifications as $classification)
                            <option value="{{ $classification->id }}" @selected(request('classification') == $classification->id)>
                                {{ $classification->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="status" class="mb-1 block text-xs font-semibold text-slate-500 dark:text-slate-400">Status</label>
                    <select id="status" name="status" class="{{ $fieldClass }}">
                        <option value="">Semua</option>
                        @foreach (\App\Models\Event::STATUS_LABELS as $value => $label)
                            <option value="{{ $value }}" @selected(request('status') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="from" class="mb-1 block text-xs font-semibold text-slate-500 dark:text-slate-400">Dari tanggal</label>
                    <input id="from" name="from" type="date" value="{{ request('from') }}" class="{{ $fieldClass }}">
                </div>
                <div>
                    <label for="to" class="mb-1 block text-xs font-semibold text-slate-500 dark:text-slate-400">Sampai tanggal</label>
                    <input id="to" name="to" type="date" value="{{ request('to') }}" class="{{ $fieldClass }}">
                </div>
                <div class="flex items-center gap-2 sm:col-span-2 lg:col-span-6">
                    <button type="submit"
                            class="rounded-xl bg-teal-700 px-4 py-2 text-sm font-semibold text-white hover:bg-teal-800 dark:bg-teal-500 dark:text-slate-950 dark:hover:bg-teal-400">
                        Terapkan
                    </button>
                    @if ($hasFilter)
                        <a href="{{ route('events.record.index') }}"
                           class="rounded-xl px-4 py-2 text-sm font-semibold text-slate-600 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800">
                            Reset
                        </a>
                    @endif
                    @error('to')
                        <span class="text-xs text-red-600 dark:text-red-400">{{ $message }}</span>
                    @enderror
                </div>
            </form>

            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white dark:border-slate-800 dark:bg-slate-900">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200 text-sm dark:divide-slate-800">
                        <thead class="bg-slate-50 text-left text-slate-500 dark:bg-slate-800/50 dark:text-slate-400">
                            <tr>
                                <th scope="col" class="px-6 py-3 font-semibold">Waktu kejadian (WIB)</th>
                                <th scope="col" class="px-6 py-3 font-semibold">Judul & sumber</th>
                                <th scope="col" class="px-6 py-3 font-semibold">Wilayah</th>
                                <th scope="col" class="px-6 py-3 font-semibold">Kategori</th>
                                <th scope="col" class="px-6 py-3 font-semibold">Koordinat</th>
                                <th scope="col" class="px-6 py-3 font-semibold">Status</th>
                                <th scope="col" class="px-6 py-3 text-right font-semibold">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200 dark:divide-slate-800">
                            @forelse ($events as $event)
                                <tr class="hover:bg-slate-50/60 dark:hover:bg-slate-800/30">
                                    <td class="whitespace-nowrap px-6 py-4 text-slate-600 dark:text-slate-400">
                                        {{ $event->occurred_at?->timezone('Asia/Jakarta')->format('d M Y, H:i') ?? '-' }}
                                    </td>
                                    <td class="px-6 py-4">
                                        <a href="{{ route('events.record.show', $event) }}"
                                           class="font-semibold text-slate-900 hover:underline dark:text-slate-100">
                                            {{ $event->title }}
                                        </a>
                                        @if ($event->source_url)
                                            <div class="mt-1 text-xs text-slate-500 dark:text-slate-400">
                                                {{ $event->source_name ?: $event->sourceLabel() }} ·
                                                <a href="{{ $event->source_url }}" target="_blank" rel="noopener noreferrer"
                                                   class="text-teal-700 hover:underline dark:text-teal-400">
                                                    {{ parse_url($event->source_url, PHP_URL_HOST) ?: 'Buka sumber' }}
                                                </a>
                                            </div>
                                        @else
                                            <div class="mt-1 text-xs text-slate-500 dark:text-slate-400">
                                                {{ $event->sourceLabel() }}
                                            </div>
                                        @endif
                                        @if ($event->attachments_count > 0)
                                            <div class="mt-1 text-xs text-slate-500 dark:text-slate-400">
                                                {{ $event->attachments_count }} foto bukti
                                            </div>
                                        @endif
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-4 text-slate-600 dark:text-slate-400">
                                        {{ $event->region?->name ?? '-' }}
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-4 text-slate-600 dark:text-slate-400">
                                        {{ $event->classification?->name ?? '-' }}
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-4 text-slate-600 dark:text-slate-400">
                                        {{ $event->latitude }}, {{ $event->longitude }}
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold {{ $badge[$event->status] ?? '' }}">
                                            {{ $event->statusLabel() }}
                                        </span>
                                        @if ($event->status === \App\Models\Event::STATUS_REJECTED && $event->rejection_reason)
                                            <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">
                                                Alasan: {{ $event->rejection_reason }}
                                            </p>
                                        @endif
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-4 text-right">
                                        <div class="flex items-center justify-end gap-3">
                                            <a href="{{ route('events.record.show', $event) }}"
                                               class="font-semibold text-slate-700 hover:underline dark:text-slate-300">Lihat</a>

                                            @if ($event->status !== \App\Models\Event::STATUS_APPROVED)
                                                <a href="{{ route('events.record.edit', $event) }}"
                                                   class="font-semibold text-teal-700 hover:underline dark:text-teal-400">Ubah</a>

                                                <form method="POST" action="{{ route('events.record.destroy', $event) }}"
                                                      onsubmit="return confirm('Hapus event ini beserta foto buktinya? Tindakan ini tidak bisa dibatalkan.')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                            class="font-semibold text-red-600 hover:underline dark:text-red-400">Hapus</button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-6 py-10 text-center text-slate-500 dark:text-slate-400">
                                        {{ $hasFilter ? 'Tidak ada event yang cocok dengan filter.' : 'Belum ada event yang Anda catat.' }}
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
