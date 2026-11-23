<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-1 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-sm font-medium text-emerald-600 dark:text-emerald-400">SIGUPM · Community Leader</p>
                <h2 class="text-xl font-bold tracking-tight text-slate-900 dark:text-slate-100">
                    Dashboard Ringkasan Aktivitas Warga
                </h2>
            </div>
            <p class="text-sm text-slate-500 dark:text-slate-400">
                {{ now()->translatedFormat('l, d F Y') }}
            </p>
        </div>
    </x-slot>

    <div class="min-h-screen bg-slate-50 py-8 dark:bg-slate-950">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">

            <section class="overflow-hidden rounded-3xl bg-gradient-to-r from-emerald-700 to-teal-600 p-6 text-white shadow-sm sm:p-8">
                <p class="text-sm font-medium text-emerald-100">Selamat datang, {{ Auth::user()->name }}</p>
                <h1 class="mt-2 max-w-2xl text-2xl font-bold tracking-tight sm:text-3xl">
                    Pantau dinamika aktivitas dan keterlibatan masyarakat.
                </h1>
                <p class="mt-3 max-w-3xl text-sm leading-6 text-emerald-50">
                    Ringkasan ini menyajikan aktivitas yang telah disetujui analis, persebaran wilayah,
                    kategori kegiatan, serta keterlibatan aktor sosial.
                </p>
            </section>

            <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                    <div class="flex items-center justify-between">
                        <p class="text-sm font-medium text-slate-500 dark:text-slate-400">Aktivitas disetujui</p>
                        <span class="rounded-xl bg-emerald-100 p-2 text-emerald-700 dark:bg-emerald-900/40 dark:text-emerald-300">✓</span>
                    </div>
                    <p class="mt-4 text-3xl font-bold text-slate-900 dark:text-white">{{ number_format($totalApproved) }}</p>
                    <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Event tervalidasi analis</p>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                    <div class="flex items-center justify-between">
                        <p class="text-sm font-medium text-slate-500 dark:text-slate-400">Menunggu verifikasi</p>
                        <span class="rounded-xl bg-amber-100 p-2 text-amber-700 dark:bg-amber-900/40 dark:text-amber-300">◷</span>
                    </div>
                    <p class="mt-4 text-3xl font-bold text-slate-900 dark:text-white">{{ number_format($totalPending) }}</p>
                    <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Belum masuk analisis sosial</p>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                    <div class="flex items-center justify-between">
                        <p class="text-sm font-medium text-slate-500 dark:text-slate-400">Aktor sosial terlibat</p>
                        <span class="rounded-xl bg-sky-100 p-2 text-sky-700 dark:bg-sky-900/40 dark:text-sky-300">◎</span>
                    </div>
                    <p class="mt-4 text-3xl font-bold text-slate-900 dark:text-white">{{ number_format($totalActorsInApprovedEvents) }}</p>
                    <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Aktor unik pada event disetujui</p>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                    <div class="flex items-center justify-between">
                        <p class="text-sm font-medium text-slate-500 dark:text-slate-400">Aktivitas ditolak</p>
                        <span class="rounded-xl bg-rose-100 p-2 text-rose-700 dark:bg-rose-900/40 dark:text-rose-300">×</span>
                    </div>
                    <p class="mt-4 text-3xl font-bold text-slate-900 dark:text-white">{{ number_format($totalRejected) }}</p>
                    <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Tidak dihitung dalam analisis</p>
                </div>
            </section>

            <section class="grid gap-6 xl:grid-cols-3">
                <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900 xl:col-span-2">
                    <div class="flex flex-col gap-2 sm:flex-row sm:items-start sm:justify-between">
                        <div>
                            <h3 class="font-bold text-slate-900 dark:text-white">Tren aktivitas warga</h3>
                            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Jumlah event disetujui dalam enam bulan terakhir</p>
                        </div>
                        <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-300">6 bulan</span>
                    </div>

                    <div class="mt-7 flex h-56 items-end gap-3 sm:gap-5">
                        @foreach ($activityTrend as $month)
                            <div class="flex h-full min-w-0 flex-1 flex-col items-center justify-end gap-2">
                                <span class="text-xs font-semibold text-slate-600 dark:text-slate-300">{{ $month['count'] }}</span>
                                <div class="flex h-40 w-full items-end overflow-hidden rounded-t-lg bg-slate-100 dark:bg-slate-800">
                                    <div class="w-full rounded-t-lg bg-emerald-500 transition-all"
                                         style="height: {{ $month['count'] > 0 ? max(5, ($month['count'] / $maxMonthlyCount) * 100) : 0 }}%">
                                    </div>
                                </div>
                                <span class="text-center text-[11px] text-slate-500 dark:text-slate-400">{{ $month['label'] }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                    <h3 class="font-bold text-slate-900 dark:text-white">Indikator perubahan sosial</h3>
                    <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Perbandingan 30 hari terakhir dengan 30 hari sebelumnya</p>

                    <div class="mt-6 space-y-5">
                        <div>
                            <p class="text-sm text-slate-500 dark:text-slate-400">Aktivitas tervalidasi</p>
                            <div class="mt-1 flex items-baseline gap-2">
                                <span class="text-2xl font-bold text-slate-900 dark:text-white">{{ number_format($currentPeriodEvents) }}</span>
                                <span class="text-xs font-semibold {{ $activityChange['direction'] === 'down' ? 'text-rose-600' : 'text-emerald-600' }}">
                                    {{ $activityChange['label'] }} {{ $activityChange['value'] }}%
                                </span>
                            </div>
                        </div>
                        <div class="border-t border-slate-100 pt-5 dark:border-slate-800">
                            <p class="text-sm text-slate-500 dark:text-slate-400">Aktor sosial terlibat</p>
                            <div class="mt-1 flex items-baseline gap-2">
                                <span class="text-2xl font-bold text-slate-900 dark:text-white">{{ number_format($currentPeriodActors) }}</span>
                                <span class="text-xs font-semibold {{ $actorChange['direction'] === 'down' ? 'text-rose-600' : 'text-emerald-600' }}">
                                    {{ $actorChange['label'] }} {{ $actorChange['value'] }}%
                                </span>
                            </div>
                        </div>
                        <div class="border-t border-slate-100 pt-5 dark:border-slate-800">
                            <p class="text-sm text-slate-500 dark:text-slate-400">Event dengan lebih dari satu aktor</p>
                            <p class="mt-1 text-2xl font-bold text-slate-900 dark:text-white">{{ number_format($eventsWithMultipleActors) }}</p>
                            <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Menunjukkan aktivitas yang melibatkan beberapa aktor sosial</p>
                        </div>
                    </div>
                </div>
            </section>

            <section class="grid gap-6 lg:grid-cols-2">
                <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                    <h3 class="font-bold text-slate-900 dark:text-white">Aktivitas berdasarkan kategori</h3>
                    <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Distribusi event yang telah disetujui</p>

                    <div class="mt-5 space-y-4">
                        @forelse ($categoryStats as $category)
                            <div>
                                <div class="mb-1 flex items-center justify-between gap-3 text-sm">
                                    <span class="truncate text-slate-700 dark:text-slate-300">{{ $category->name }}</span>
                                    <span class="font-semibold text-slate-900 dark:text-white">{{ number_format($category->total) }}</span>
                                </div>
                                <div class="h-2 overflow-hidden rounded-full bg-slate-100 dark:bg-slate-800">
                                    <div class="h-full rounded-full bg-teal-500"
                                         style="width: {{ $totalApproved > 0 ? ($category->total / $totalApproved) * 100 : 0 }}%"></div>
                                </div>
                            </div>
                        @empty
                            <p class="rounded-xl bg-slate-50 p-4 text-sm text-slate-500 dark:bg-slate-800 dark:text-slate-400">Belum ada aktivitas yang disetujui.</p>
                        @endforelse
                    </div>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                    <h3 class="font-bold text-slate-900 dark:text-white">Aktivitas berdasarkan wilayah</h3>
                    <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Enam wilayah dengan jumlah aktivitas terbanyak</p>

                    <div class="mt-5 space-y-4">
                        @forelse ($regionStats as $region)
                            <div>
                                <div class="mb-1 flex items-center justify-between gap-3 text-sm">
                                    <span class="truncate text-slate-700 dark:text-slate-300">{{ $region->name }}</span>
                                    <span class="font-semibold text-slate-900 dark:text-white">{{ number_format($region->total) }}</span>
                                </div>
                                <div class="h-2 overflow-hidden rounded-full bg-slate-100 dark:bg-slate-800">
                                    <div class="h-full rounded-full bg-indigo-500"
                                         style="width: {{ ($region->total / $maxRegionCount) * 100 }}%"></div>
                                </div>
                            </div>
                        @empty
                            <p class="rounded-xl bg-slate-50 p-4 text-sm text-slate-500 dark:bg-slate-800 dark:text-slate-400">Belum ada data wilayah.</p>
                        @endforelse
                    </div>
                </div>
            </section>

            <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">
                <div class="flex flex-col gap-1 border-b border-slate-100 px-6 py-5 dark:border-slate-800 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h3 class="font-bold text-slate-900 dark:text-white">Aktivitas warga terbaru</h3>
                        <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Daftar event tervalidasi terbaru</p>
                    </div>
                    <span class="text-xs text-slate-500 dark:text-slate-400">{{ $recentEvents->count() }} aktivitas ditampilkan</span>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-100 dark:divide-slate-800">
                        <thead class="bg-slate-50 dark:bg-slate-800/60">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Aktivitas</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Kategori</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Wilayah</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Aktor</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Tanggal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                            @forelse ($recentEvents as $event)
                                <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/40">
                                    <td class="px-6 py-4">
                                        <p class="max-w-xs truncate text-sm font-semibold text-slate-900 dark:text-white">{{ $event->title }}</p>
                                        <p class="mt-1 max-w-xs truncate text-xs text-slate-500 dark:text-slate-400">{{ $event->description ?: 'Tidak ada deskripsi' }}</p>
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-4 text-sm text-slate-600 dark:text-slate-300">
                                        {{ $event->classification?->name ?? 'Belum dikategorikan' }}
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-4 text-sm text-slate-600 dark:text-slate-300">
                                        {{ $event->region?->name ?? 'Belum ditentukan' }}
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-4 text-sm text-slate-600 dark:text-slate-300">
                                        {{ $event->social_actors_count }}
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-4 text-sm text-slate-600 dark:text-slate-300">
                                        {{ $event->occurred_at?->translatedFormat('d M Y') ?? '—' }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-10 text-center text-sm text-slate-500 dark:text-slate-400">
                                        Belum ada aktivitas yang disetujui untuk ditampilkan.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>

            <p class="text-xs leading-5 text-slate-500 dark:text-slate-400">
                Catatan: statistik aktivitas, kategori, wilayah, dan keterlibatan aktor pada dashboard ini dihitung dari event berstatus disetujui.
                Data menunggu verifikasi dan ditolak hanya ditampilkan sebagai jumlah status, bukan sebagai bagian dari analisis sosial.
            </p>
        </div>
    </div>
</x-app-layout>
