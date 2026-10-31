@php
    $tabs = [
        'pending' => 'Menunggu',
        'approved' => 'Disetujui',
        'rejected' => 'Ditolak',
        'all' => 'Semua',
    ];
    $badge = [
        'pending' => 'bg-amber-50 text-amber-800 dark:bg-amber-500/10 dark:text-amber-300',
        'approved' => 'bg-teal-50 text-teal-800 dark:bg-teal-500/10 dark:text-teal-300',
        'rejected' => 'bg-red-50 text-red-800 dark:bg-red-500/10 dark:text-red-300',
    ];
@endphp

<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold tracking-tight text-slate-900 dark:text-slate-100">
            {{ __('Verifikasi Event') }}
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4">
            <x-auth-session-status :status="session('status')" />

            @if (session('error'))
                <div class="rounded-xl bg-red-50 px-4 py-3 text-sm font-medium text-red-800 dark:bg-red-500/10 dark:text-red-300">
                    {{ session('error') }}
                </div>
            @endif

            <nav class="flex flex-wrap gap-2" aria-label="Filter status">
                @foreach ($tabs as $key => $label)
                    <a href="{{ route('events.verification.index', ['status' => $key]) }}"
                       @if ($status === $key) aria-current="page" @endif
                       class="rounded-full px-4 py-1.5 text-sm font-medium focus:outline-none focus-visible:ring-2 focus-visible:ring-teal-600 {{ $status === $key ? 'bg-teal-700 text-white dark:bg-teal-500 dark:text-slate-950' : 'border border-slate-300 text-slate-700 hover:bg-slate-100 dark:border-slate-700 dark:text-slate-300 dark:hover:bg-slate-800' }}">
                        {{ $label }}
                        <span class="ms-1 opacity-75">{{ $key === 'all' ? $counts->sum() : ($counts[$key] ?? 0) }}</span>
                    </a>
                @endforeach
            </nav>

            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white dark:border-slate-800 dark:bg-slate-900">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200 text-sm dark:divide-slate-800">
                        <thead class="bg-slate-50 text-left text-slate-500 dark:bg-slate-800/50 dark:text-slate-400">
                            <tr>
                                <th scope="col" class="px-6 py-3 font-semibold">Event</th>
                                <th scope="col" class="px-6 py-3 font-semibold">Klasifikasi</th>
                                <th scope="col" class="px-6 py-3 font-semibold">Pencatat</th>
                                <th scope="col" class="px-6 py-3 font-semibold">Waktu kejadian</th>
                                <th scope="col" class="px-6 py-3 font-semibold">Status</th>
                                <th scope="col" class="px-6 py-3 font-semibold"><span class="sr-only">Aksi</span></th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200 dark:divide-slate-800">
                            @forelse ($events as $event)
                                <tr class="hover:bg-slate-50/60 dark:hover:bg-slate-800/30">
                                    <td class="px-6 py-4 font-semibold text-slate-900 dark:text-slate-100">{{ $event->title }}</td>
                                    <td class="whitespace-nowrap px-6 py-4 text-slate-600 dark:text-slate-400">{{ $event->classification?->name ?? '-' }}</td>
                                    <td class="whitespace-nowrap px-6 py-4 text-slate-600 dark:text-slate-400">{{ $event->recorder?->name ?? '-' }}</td>
                                    <td class="whitespace-nowrap px-6 py-4 text-slate-600 dark:text-slate-400">{{ $event->occurred_at?->format('d M Y H:i') ?? '-' }}</td>
                                    <td class="whitespace-nowrap px-6 py-4">
                                        <span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-semibold {{ $badge[$event->status] ?? '' }}">
                                            {{ $event->statusLabel() }}
                                        </span>
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-4 text-end">
                                        <a href="{{ route('events.verification.show', $event) }}"
                                           class="rounded-xl border border-slate-300 px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-teal-600 dark:border-slate-700 dark:text-slate-300 dark:hover:bg-slate-800">
                                            {{ $event->isPending() ? 'Tinjau' : 'Detail' }}
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-10 text-center text-slate-500 dark:text-slate-400">
                                        Tidak ada event pada filter ini.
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