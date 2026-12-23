
<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-1 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-sm font-medium text-emerald-600 dark:text-emerald-400">
                    SIGUPM · Community Leader
                </p>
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

            {{-- HERO --}}
            <section class="overflow-hidden rounded-3xl bg-gradient-to-r from-emerald-700 to-teal-600 p-6 text-white shadow-sm sm:p-8">
                <p class="text-sm font-medium text-emerald-100">
                    Selamat datang, {{ Auth::user()->name }}
                </p>

                <h1 class="mt-2 max-w-2xl text-2xl font-bold tracking-tight sm:text-3xl">
                    Pantau dinamika aktivitas dan keterlibatan masyarakat.
                </h1>

                <p class="mt-3 max-w-3xl text-sm leading-6 text-emerald-50">
                    Dashboard ini menyajikan ringkasan aktivitas yang telah disetujui,
                    persebaran wilayah, kategori kegiatan, serta keterlibatan aktor sosial.
                </p>
            </section>

            {{-- FILTER --}}
            <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                <div class="mb-4 flex flex-col gap-1 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h3 class="font-bold text-slate-900 dark:text-white">
                            Filter dashboard
                        </h3>
                        <p class="text-sm text-slate-500 dark:text-slate-400">
                            Pilih periode, kategori, dan wilayah untuk menyesuaikan statistik.
                        </p>
                    </div>

                    <a href="{{ route('leader.dashboard') }}"
                       class="text-sm font-semibold text-emerald-600 hover:text-emerald-700 dark:text-emerald-400">
                        Reset filter
                    </a>
                </div>

                <form method="GET" action="{{ route('leader.dashboard') }}"
                      class="grid gap-4 sm:grid-cols-2 lg:grid-cols-5">

                    <div>
                        <label for="start_date" class="mb-1 block text-xs font-semibold text-slate-600 dark:text-slate-300">
                            Tanggal mulai
                        </label>
                        <input type="date" id="start_date" name="start_date"
                               value="{{ $startDate }}"
                               max="{{ now()->format('Y-m-d') }}"
                               class="w-full rounded-xl border-slate-300 text-sm shadow-sm focus:border-emerald-500 focus:ring-emerald-500 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                    </div>

                    <div>
                        <label for="end_date" class="mb-1 block text-xs font-semibold text-slate-600 dark:text-slate-300">
                            Tanggal akhir
                        </label>
                        <input type="date" id="end_date" name="end_date"
                               value="{{ $endDate }}"
                               max="{{ now()->format('Y-m-d') }}"
                               min="{{ $startDate }}"
                               class="w-full rounded-xl border-slate-300 text-sm shadow-sm focus:border-emerald-500 focus:ring-emerald-500 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                    </div>

                    <div>
                        <label for="category_id" class="mb-1 block text-xs font-semibold text-slate-600 dark:text-slate-300">
                            Kategori kegiatan
                        </label>
                        <select id="category_id" name="category_id"
                                class="w-full rounded-xl border-slate-300 text-sm shadow-sm focus:border-emerald-500 focus:ring-emerald-500 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                            <option value="">Semua kategori</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}"
                                    @selected((string) $selectedCategory === (string) $category->id)>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="region_id" class="mb-1 block text-xs font-semibold text-slate-600 dark:text-slate-300">
                            Wilayah
                        </label>
                        <select id="region_id" name="region_id"
                                class="w-full rounded-xl border-slate-300 text-sm shadow-sm focus:border-emerald-500 focus:ring-emerald-500 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                            <option value="">Semua wilayah</option>
                            @foreach ($regions as $region)
                                <option value="{{ $region->id }}"
                                    @selected((string) $selectedRegion === (string) $region->id)>
                                    {{ $region->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="flex items-end">
                        <button type="submit"
                                class="w-full rounded-xl bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2">
                            Terapkan filter
                        </button>
                    </div>
                </form>

                @if ($errors->any())
                    <div class="mt-4 rounded-xl border border-rose-200 bg-rose-50 p-3 text-sm text-rose-700 dark:border-rose-900 dark:bg-rose-900/20 dark:text-rose-300">
                        <p class="font-semibold">Filter tidak valid.</p>
                        <ul class="mt-1 list-inside list-disc">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </section>

            {{-- KPI --}}
            <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">

                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                    <div class="flex items-center justify-between">
                        <p class="text-sm font-medium text-slate-500 dark:text-slate-400">
                            Aktivitas disetujui
                        </p>
                        <span class="rounded-xl bg-emerald-100 p-2 text-emerald-700 dark:bg-emerald-900/40 dark:text-emerald-300">✓</span>
                    </div>

                    <p class="mt-4 text-3xl font-bold text-slate-900 dark:text-white">
                        {{ number_format($totalApproved) }}
                    </p>

                    <div class="mt-2 flex flex-wrap items-center gap-1 text-xs">
                        <span class="font-bold {{ $activityChange['direction'] === 'up' ? 'text-emerald-600' : ($activityChange['direction'] === 'down' ? 'text-rose-600' : 'text-slate-500') }}">
                            {{ $activityChange['label'] }}
                            @if (!is_null($activityChange['value']))
                                {{ $activityChange['value'] }}%
                            @endif
                        </span>
                        <span class="text-slate-500 dark:text-slate-400">
                            dari periode sebelumnya
                        </span>
                    </div>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                    <div class="flex items-center justify-between">
                        <p class="text-sm font-medium text-slate-500 dark:text-slate-400">
                            Menunggu verifikasi
                        </p>
                        <span class="rounded-xl bg-amber-100 p-2 text-amber-700 dark:bg-amber-900/40 dark:text-amber-300">◷</span>
                    </div>

                    <p class="mt-4 text-3xl font-bold text-slate-900 dark:text-white">
                        {{ number_format($totalPending) }}
                    </p>

                    <p class="mt-2 text-xs text-slate-500 dark:text-slate-400">
                        Belum masuk analisis sosial
                    </p>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                    <div class="flex items-center justify-between">
                        <p class="text-sm font-medium text-slate-500 dark:text-slate-400">
                            Aktor sosial terlibat
                        </p>
                        <span class="rounded-xl bg-sky-100 p-2 text-sky-700 dark:bg-sky-900/40 dark:text-sky-300">◎</span>
                    </div>

                    <p class="mt-4 text-3xl font-bold text-slate-900 dark:text-white">
                        {{ number_format($totalActorsInApprovedEvents) }}
                    </p>

                    <div class="mt-2 flex flex-wrap items-center gap-1 text-xs">
                        <span class="font-bold {{ $actorChange['direction'] === 'up' ? 'text-emerald-600' : ($actorChange['direction'] === 'down' ? 'text-rose-600' : 'text-slate-500') }}">
                            {{ $actorChange['label'] }}
                            @if (!is_null($actorChange['value']))
                                {{ $actorChange['value'] }}%
                            @endif
                        </span>
                        <span class="text-slate-500 dark:text-slate-400">
                            dari periode sebelumnya
                        </span>
                    </div>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                    <div class="flex items-center justify-between">
                        <p class="text-sm font-medium text-slate-500 dark:text-slate-400">
                            Aktivitas ditolak
                        </p>
                        <span class="rounded-xl bg-rose-100 p-2 text-rose-700 dark:bg-rose-900/40 dark:text-rose-300">×</span>
                    </div>

                    <p class="mt-4 text-3xl font-bold text-slate-900 dark:text-white">
                        {{ number_format($totalRejected) }}
                    </p>

                    <p class="mt-2 text-xs text-slate-500 dark:text-slate-400">
                        Tidak dihitung dalam analisis
                    </p>
                </div>
            </section>

            {{-- TREND DAN PERBANDINGAN --}}
            <section class="grid gap-6 xl:grid-cols-3">

                <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900 xl:col-span-2">
                    <div class="flex flex-col gap-2 sm:flex-row sm:items-start sm:justify-between">
                        <div>
                            <h3 class="font-bold text-slate-900 dark:text-white">
                                Tren aktivitas warga
                            </h3>
                            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                                Jumlah event disetujui berdasarkan bulan pada periode terpilih
                            </p>
                        </div>

                        <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-300">
                            {{ $activityTrend->count() }} bulan
                        </span>
                    </div>

                    @if ($activityTrend->isNotEmpty())
                        <div class="mt-7 flex min-h-56 items-end gap-3 sm:gap-5">
                            @foreach ($activityTrend as $month)
                                <div class="flex h-56 min-w-0 flex-1 flex-col items-center justify-end gap-2">
                                    <span class="text-xs font-semibold tabular-nums text-slate-600 dark:text-slate-300">
                                        {{ number_format($month['count']) }}
                                    </span>

                                    <div class="flex h-40 w-full items-end overflow-hidden rounded-t-lg bg-slate-100 dark:bg-slate-800">
                                        <div class="w-full rounded-t-lg bg-emerald-500 transition-all"
                                             style="height: {{ $month['count'] > 0 ? max(5, ($month['count'] / $maxMonthlyCount) * 100) : 0 }}%">
                                        </div>
                                    </div>

                                    <span class="text-center text-[11px] text-slate-500 dark:text-slate-400">
                                        {{ $month['label'] }}
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="mt-6 rounded-xl bg-slate-50 p-5 text-center text-sm text-slate-500 dark:bg-slate-800 dark:text-slate-400">
                            Belum ada data tren aktivitas pada periode ini.
                        </p>
                    @endif

                    <div class="mt-5 grid gap-3 border-t border-slate-100 pt-4 sm:grid-cols-2 dark:border-slate-800">
                        <div>
                            <p class="text-xs text-slate-500 dark:text-slate-400">Rata-rata aktivitas per bulan</p>
                            <p class="mt-1 text-xl font-bold text-slate-900 dark:text-white">
                                {{ number_format($monthlyAverage, 1, ',', '.') }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs text-slate-500 dark:text-slate-400">Bulan paling aktif</p>
                            <p class="mt-1 text-xl font-bold text-slate-900 dark:text-white">
                                {{ $peakMonth['label'] ?? 'Belum tersedia' }}
                            </p>
                        </div>
                    </div>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                    <h3 class="font-bold text-slate-900 dark:text-white">
                        Perbandingan periode
                    </h3>

                    <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                        Periode terpilih dibandingkan periode sebelumnya dengan durasi sama.
                    </p>

                    <div class="mt-6 space-y-5">
                        <div>
                            <p class="text-sm text-slate-500 dark:text-slate-400">
                                Aktivitas tervalidasi
                            </p>
                            <p class="mt-1 text-2xl font-bold tabular-nums text-slate-900 dark:text-white">
                                {{ number_format($currentPeriodEvents) }}
                            </p>
                            <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">
                                Sebelumnya: {{ number_format($previousPeriodEvents) }}
                            </p>
                            <p class="mt-1 text-xs font-semibold {{ $activityChange['direction'] === 'up' ? 'text-emerald-600' : ($activityChange['direction'] === 'down' ? 'text-rose-600' : 'text-slate-500') }}">
                                {{ $activityChange['label'] }}
                                @if (!is_null($activityChange['value']))
                                    {{ $activityChange['value'] }}%
                                @endif
                            </p>
                        </div>

                        <div class="border-t border-slate-100 pt-5 dark:border-slate-800">
                            <p class="text-sm text-slate-500 dark:text-slate-400">
                                Aktor sosial terlibat
                            </p>
                            <p class="mt-1 text-2xl font-bold tabular-nums text-slate-900 dark:text-white">
                                {{ number_format($currentPeriodActors) }}
                            </p>
                            <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">
                                Sebelumnya: {{ number_format($previousPeriodActors) }}
                            </p>
                            <p class="mt-1 text-xs font-semibold {{ $actorChange['direction'] === 'up' ? 'text-emerald-600' : ($actorChange['direction'] === 'down' ? 'text-rose-600' : 'text-slate-500') }}">
                                {{ $actorChange['label'] }}
                                @if (!is_null($actorChange['value']))
                                    {{ $actorChange['value'] }}%
                                @endif
                            </p>
                        </div>

                        <div class="border-t border-slate-100 pt-5 dark:border-slate-800">
                            <p class="text-sm text-slate-500 dark:text-slate-400">
                                Event dengan lebih dari satu aktor
                            </p>
                            <p class="mt-1 text-2xl font-bold tabular-nums text-slate-900 dark:text-white">
                                {{ number_format($eventsWithMultipleActors) }}
                            </p>
                            <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">
                                {{ number_format($multiActorShare, 1, ',', '.') }}% dari seluruh aktivitas disetujui
                            </p>
                        </div>
                    </div>
                </div>
            </section>

            {{-- INSIGHT --}}
            <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                <div class="mb-4">
                    <h3 class="font-bold text-slate-900 dark:text-white">
                        Insight aktivitas komunitas
                    </h3>
                    <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                        Ringkasan otomatis berdasarkan data dan filter yang sedang digunakan.
                    </p>
                </div>

                <div class="grid gap-3 md:grid-cols-3">
                    @forelse ($insights as $insight)
                        <div class="rounded-xl border p-4
                            {{ $insight['type'] === 'success'
                                ? 'border-emerald-200 bg-emerald-50 dark:border-emerald-900 dark:bg-emerald-900/20'
                                : ($insight['type'] === 'up'
                                    ? 'border-emerald-200 bg-emerald-50 dark:border-emerald-900 dark:bg-emerald-900/20'
                                    : ($insight['type'] === 'down'
                                        ? 'border-rose-200 bg-rose-50 dark:border-rose-900 dark:bg-rose-900/20'
                                        : 'border-sky-200 bg-sky-50 dark:border-sky-900 dark:bg-sky-900/20')) }}">
                            <p class="text-sm font-bold text-slate-900 dark:text-white">
                                {{ $insight['title'] }}
                            </p>
                            <p class="mt-2 text-sm leading-6 text-slate-600 dark:text-slate-300">
                                {{ $insight['description'] }}
                            </p>
                        </div>
                    @empty
                        <p class="text-sm text-slate-500 dark:text-slate-400">
                            Belum tersedia insight untuk periode ini.
                        </p>
                    @endforelse
                </div>
            </section>

            {{-- DISTRIBUSI KATEGORI DAN RANKING WILAYAH --}}
            <section class="grid gap-6 lg:grid-cols-2">

                <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                    <div class="mb-5">
                        <h3 class="font-bold text-slate-900 dark:text-white">
                            Aktivitas berdasarkan kategori
                        </h3>
                        <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                            Klik kategori untuk melihat aktivitas terkait.
                        </p>
                    </div>

                    <div class="space-y-4">
                        @forelse ($categoryStats as $category)
                            <a href="{{ route('leader.dashboard', [
                                'start_date' => $startDate,
                                'end_date' => $endDate,
                                'category_id' => $category->category_id,
                                'region_id' => $selectedRegion,
                            ]) }}"
                               class="group block rounded-xl p-2 transition hover:bg-slate-50 dark:hover:bg-slate-800/60">

                                <div class="mb-2 flex items-center justify-between gap-3 text-sm">
                                    <span class="font-medium text-slate-700 group-hover:text-emerald-700 dark:text-slate-300 dark:group-hover:text-emerald-400">
                                        {{ $category->name }}
                                    </span>

                                    <span class="text-right font-bold tabular-nums text-slate-900 dark:text-white">
                                        {{ number_format($category->total) }}
                                        <span class="ml-1 text-xs font-normal text-slate-500">
                                            ({{ number_format($category->percentage, 1) }}%)
                                        </span>
                                    </span>
                                </div>

                                <div class="h-2 overflow-hidden rounded-full bg-slate-100 dark:bg-slate-800">
                                    <div class="h-full rounded-full bg-teal-500 transition-all"
                                         style="width: {{ $category->percentage }}%">
                                    </div>
                                </div>
                            </a>
                        @empty
                            <p class="rounded-xl bg-slate-50 p-4 text-sm text-slate-500 dark:bg-slate-800 dark:text-slate-400">
                                Belum ada aktivitas berdasarkan kategori.
                            </p>
                        @endforelse
                    </div>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                    <div class="mb-5">
                        <h3 class="font-bold text-slate-900 dark:text-white">
                            Ranking wilayah paling aktif
                        </h3>
                        <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                            Enam wilayah berdasarkan jumlah aktivitas disetujui. Klik untuk melihat detail.
                        </p>
                    </div>

                    <div class="space-y-3">
                        @forelse ($regionStats as $region)
                            <a href="{{ route('leader.dashboard', [
                                'start_date' => $startDate,
                                'end_date' => $endDate,
                                'category_id' => $selectedCategory,
                                'region_id' => $region->region_id,
                            ]) }}"
                               class="flex items-center gap-3 rounded-xl p-3 transition hover:bg-slate-50 dark:hover:bg-slate-800/60">

                                <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl
                                    {{ $region->rank === 1
                                        ? 'bg-amber-100 text-amber-700 dark:bg-amber-900/40 dark:text-amber-300'
                                        : 'bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-300' }}">
                                    <span class="text-sm font-bold">
                                        {{ $region->rank }}
                                    </span>
                                </div>

                                <div class="min-w-0 flex-1">
                                    <div class="flex items-center justify-between gap-3">
                                        <span class="truncate text-sm font-semibold text-slate-800 dark:text-slate-200">
                                            {{ $region->name }}
                                        </span>

                                        <span class="text-right text-sm font-bold tabular-nums text-slate-900 dark:text-white">
                                            {{ number_format($region->total) }}
                                        </span>
                                    </div>

                                    <div class="mt-2 h-2 overflow-hidden rounded-full bg-slate-100 dark:bg-slate-800">
                                        <div class="h-full rounded-full bg-indigo-500"
                                             style="width: {{ ($region->total / $maxRegionCount) * 100 }}%">
                                        </div>
                                    </div>

                                    <p class="mt-1 text-right text-xs text-slate-500 dark:text-slate-400">
                                        {{ number_format($region->percentage, 1) }}% dari enam wilayah teratas
                                    </p>
                                </div>
                            </a>
                        @empty
                            <p class="rounded-xl bg-slate-50 p-4 text-sm text-slate-500 dark:bg-slate-800 dark:text-slate-400">
                                Belum ada data wilayah.
                            </p>
                        @endforelse
                    </div>
                </div>
            </section>

            {{-- AKTIVITAS TERBARU --}}
            <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">
                <div class="flex flex-col gap-1 border-b border-slate-100 px-6 py-5 dark:border-slate-800 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h3 class="font-bold text-slate-900 dark:text-white">
                            Aktivitas warga terbaru
                        </h3>
                        <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                            Daftar event tervalidasi berdasarkan filter aktif.
                        </p>
                    </div>

                    <span class="text-xs text-slate-500 dark:text-slate-400">
                        {{ $recentEvents->count() }} aktivitas ditampilkan
                    </span>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-100 dark:divide-slate-800">
                        <thead class="bg-slate-50 dark:bg-slate-800/60">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">
                                    Aktivitas
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">
                                    Kategori
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">
                                    Wilayah
                                </th>
                                <th class="px-6 py-3 text-right text-xs font-semibold uppercase tracking-wide text-slate-500">
                                    Aktor
                                </th>
                                <th class="px-6 py-3 text-right text-xs font-semibold uppercase tracking-wide text-slate-500">
                                    Tanggal
                                </th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                            @forelse ($recentEvents as $event)
                                <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/40">
                                    <td class="px-6 py-4">
                                        <p class="max-w-xs truncate text-sm font-semibold text-slate-900 dark:text-white">
                                            {{ $event->title }}
                                        </p>
                                        <p class="mt-1 max-w-xs truncate text-xs text-slate-500 dark:text-slate-400">
                                            {{ $event->description ?: 'Tidak ada deskripsi' }}
                                        </p>
                                    </td>

                                    <td class="whitespace-nowrap px-6 py-4 text-sm text-slate-600 dark:text-slate-300">
                                        {{ $event->classification?->name ?? 'Belum dikategorikan' }}
                                    </td>

                                    <td class="whitespace-nowrap px-6 py-4 text-sm text-slate-600 dark:text-slate-300">
                                        {{ $event->region?->name ?? 'Belum ditentukan' }}
                                    </td>

                                    <td class="whitespace-nowrap px-6 py-4 text-right text-sm font-semibold tabular-nums text-slate-700 dark:text-slate-300">
                                        {{ number_format($event->social_actors_count) }}
                                    </td>

                                    <td class="whitespace-nowrap px-6 py-4 text-right text-sm tabular-nums text-slate-600 dark:text-slate-300">
                                        {{ $event->occurred_at?->translatedFormat('d M Y') ?? '—' }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-10 text-center text-sm text-slate-500 dark:text-slate-400">
                                        Belum ada aktivitas yang disetujui untuk ditampilkan pada filter ini.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>

            {{-- CATATAN --}}
            <div class="rounded-xl border border-slate-200 bg-white p-4 text-xs leading-6 text-slate-500 dark:border-slate-800 dark:bg-slate-900 dark:text-slate-400">
                <p>
                    <strong class="text-slate-700 dark:text-slate-200">Catatan:</strong>
                    Statistik aktivitas, kategori, wilayah, dan keterlibatan aktor dihitung berdasarkan event berstatus disetujui.
                    Data menunggu verifikasi dan ditolak hanya ditampilkan sebagai informasi status, bukan sebagai bagian dari analisis sosial.
                    Perbandingan periode menggunakan rentang sebelumnya dengan durasi yang sama.
                </p>
            </div>

        </div>
    </div>
</x-app-layout>
