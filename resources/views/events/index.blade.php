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
    @endphp

    <div class="py-10">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4">
            <x-auth-session-status :status="session('status')" />

            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white dark:border-slate-800 dark:bg-slate-900">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200 text-sm dark:divide-slate-800">
                        <thead class="bg-slate-50 text-left text-slate-500 dark:bg-slate-800/50 dark:text-slate-400">
                            <tr>
                                <th scope="col" class="px-6 py-3 font-semibold">Waktu kejadian (WIB)</th>
                                <th scope="col" class="px-6 py-3 font-semibold">Judul</th>
                                <th scope="col" class="px-6 py-3 font-semibold">Wilayah</th>
                                <th scope="col" class="px-6 py-3 font-semibold">Klasifikasi</th>
                                <th scope="col" class="px-6 py-3 font-semibold">Koordinat</th>
                                <th scope="col" class="px-6 py-3 font-semibold">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200 dark:divide-slate-800">
                            @forelse ($events as $event)
                                <tr class="hover:bg-slate-50/60 dark:hover:bg-slate-800/30">
                                    <td class="whitespace-nowrap px-6 py-4 text-slate-600 dark:text-slate-400">
                                        {{ $event->occurred_at?->timezone('Asia/Jakarta')->format('d M Y, H:i') ?? '-' }}
                                    </td>
                                    <td class="px-6 py-4 font-semibold text-slate-900 dark:text-slate-100">
                                        {{ $event->title }}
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
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-10 text-center text-slate-500 dark:text-slate-400">
                                        Belum ada event yang Anda catat.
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