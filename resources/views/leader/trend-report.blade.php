<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-1 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-sm font-medium text-teal-600 dark:text-teal-400">
                    SIGUPM · Community Leader
                </p>
                <h2 class="text-xl font-semibold tracking-tight text-slate-900 dark:text-slate-100">
                    Laporan Tren Kegiatan
                </h2>
            </div>

            <p class="text-sm text-slate-500 dark:text-slate-400">
                {{ $generatedAt->translatedFormat('l, d F Y') }}
            </p>
        </div>
    </x-slot>

    @php
        $card = 'rounded-2xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900';
        $label = 'text-xs font-semibold text-slate-500 dark:text-slate-400';
        $sectionTitle = 'text-base font-semibold text-slate-900 dark:text-slate-100';
        $description = 'mt-1 text-sm text-slate-500 dark:text-slate-400';
        $tableHead = 'bg-slate-50 text-left text-xs font-semibold uppercase tracking-wide text-slate-500 dark:bg-slate-800/50 dark:text-slate-400';
        $tableCell = 'px-4 py-3 text-sm text-slate-700 dark:text-slate-300';
        $tableRow = 'border-t border-slate-200 transition-colors hover:bg-slate-50 dark:border-slate-800 dark:hover:bg-slate-800';
    @endphp

    <div class="py-10">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">

            {{-- HEADER LAPORAN --}}
            <section class="{{ $card }}">
                <div class="flex flex-col gap-5 lg:flex-row lg:items-center lg:justify-between">
                    <div class="max-w-3xl">
                        <p class="text-sm font-medium text-teal-600 dark:text-teal-400">
                            Laporan analisis perubahan sosial
                        </p>

                        <h1 class="mt-2 text-2xl font-bold tracking-tight text-slate-900 dark:text-slate-100 sm:text-3xl">
                            Tren Aktivitas dan Keterlibatan Masyarakat
                        </h1>

                        <p class="mt-3 text-sm leading-7 text-slate-600 dark:text-slate-400">
                            Laporan ini menyajikan ringkasan aktivitas yang telah disetujui analis,
                            persebaran kegiatan, wilayah teraktif, tren bulanan, serta kelompok
                            penggerak perubahan sosial.
                        </p>
                    </div>

                    <div class="flex flex-wrap gap-2">
                        <a href="{{ route('leader.trend-report.pdf') }}"
                           class="inline-flex items-center justify-center rounded-xl bg-teal-700 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-teal-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-teal-600 dark:bg-teal-500 dark:text-slate-950 dark:hover:bg-teal-400">
                            Download PDF
                        </a>

                        <a href="{{ route('leader.trend-report.excel') }}"
                           class="inline-flex items-center justify-center rounded-xl border border-slate-300 px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-teal-600 dark:border-slate-700 dark:text-slate-300 dark:hover:bg-slate-800">
                            Download Excel
                        </a>
                    </div>
                </div>
            </section>

            {{-- 1. RINGKASAN AKTIVITAS --}}
            <section class="space-y-4">
                <div class="flex items-center gap-3">
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-teal-700 text-sm font-bold text-white dark:bg-teal-500 dark:text-slate-950">
                        01
                    </span>
                    <div>
                        <h3 class="{{ $sectionTitle }}">Ringkasan Aktivitas</h3>
                        <p class="{{ $description }}">
                            Gambaran umum kegiatan yang telah disetujui analis.
                        </p>
                    </div>
                </div>

                <div class="grid gap-4 sm:grid-cols-3">
                    <div class="{{ $card }}">
                        <p class="{{ $label }}">Total Aktivitas</p>
                        <p class="mt-2 text-3xl font-semibold text-teal-600 dark:text-teal-400">
                            {{ number_format($totalActivities) }}
                        </p>
                        <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">
                            Kegiatan disetujui
                        </p>
                    </div>

                    <div class="{{ $card }}">
                        <p class="{{ $label }}">Wilayah Terlibat</p>
                        <p class="mt-2 text-3xl font-semibold text-teal-600 dark:text-teal-400">
                            {{ number_format($totalRegions) }}
                        </p>
                        <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">
                            Wilayah dengan kegiatan
                        </p>
                    </div>

                    <div class="{{ $card }}">
                        <p class="{{ $label }}">Kelompok Penggerak</p>
                        <p class="mt-2 text-3xl font-semibold text-teal-600 dark:text-teal-400">
                            {{ number_format($totalGroups) }}
                        </p>
                        <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">
                            Kelompok yang terlibat
                        </p>
                    </div>
                </div>
            </section>

            {{-- 2. PETA SEBARAN KEGIATAN --}}
            <section class="overflow-hidden {{ $card }}">
                <div class="flex items-center gap-3">
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-teal-700 text-sm font-bold text-white dark:bg-teal-500 dark:text-slate-950">
                        02
                    </span>
                    <div>
                        <h3 class="{{ $sectionTitle }}">Peta Sebaran Kegiatan</h3>
                        <p class="{{ $description }}">
                            Daftar kegiatan yang memiliki koordinat lokasi.
                        </p>
                    </div>
                </div>

                <div class="mt-5 overflow-x-auto">
                    <table class="min-w-full">
                        <thead class="{{ $tableHead }}">
                            <tr>
                                <th class="px-4 py-3">Nama Kegiatan</th>
                                <th class="px-4 py-3">Wilayah</th>
                                <th class="px-4 py-3">Latitude</th>
                                <th class="px-4 py-3">Longitude</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($mapEvents as $event)
                                <tr class="{{ $tableRow }}">
                                    <td class="{{ $tableCell }} font-medium">
                                        {{ $event->title }}
                                    </td>
                                    <td class="{{ $tableCell }}">
                                        {{ $event->region?->name ?? 'Belum ditentukan' }}
                                    </td>
                                    <td class="{{ $tableCell }}">
                                        {{ $event->latitude }}
                                    </td>
                                    <td class="{{ $tableCell }}">
                                        {{ $event->longitude }}
                                    </td>
                                </tr>
                            @empty
                                <tr class="{{ $tableRow }}">
                                    <td colspan="4" class="px-4 py-10 text-center text-sm text-slate-500 dark:text-slate-400">
                                        Belum ada kegiatan dengan koordinat lokasi.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <p class="mt-4 text-xs text-slate-500 dark:text-slate-400">
                    Total {{ $mapEvents->count() }} kegiatan memiliki data koordinat.
                </p>
            </section>

            {{-- 3. STATISTIK WILAYAH TERAKTIF --}}
            <section class="overflow-hidden {{ $card }}">
                <div class="flex items-center gap-3">
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-teal-700 text-sm font-bold text-white dark:bg-teal-500 dark:text-slate-950">
                        03
                    </span>
                    <div>
                        <h3 class="{{ $sectionTitle }}">Statistik Wilayah Teraktif</h3>
                        <p class="{{ $description }}">
                            Jumlah kegiatan yang telah disetujui berdasarkan wilayah.
                        </p>
                    </div>
                </div>

                <div class="mt-5 overflow-x-auto">
                    <table class="min-w-full">
                        <thead class="{{ $tableHead }}">
                            <tr>
                                <th class="px-4 py-3">Peringkat</th>
                                <th class="px-4 py-3">Wilayah</th>
                                <th class="px-4 py-3">Total Kegiatan</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($regionStats as $index => $region)
                                <tr class="{{ $tableRow }}">
                                    <td class="{{ $tableCell }}">
                                        {{ $index + 1 }}
                                    </td>
                                    <td class="{{ $tableCell }} font-medium">
                                        {{ $region->region_name }}
                                    </td>
                                    <td class="px-4 py-3 text-sm font-semibold text-teal-600 dark:text-teal-400">
                                        {{ number_format($region->total) }}
                                    </td>
                                </tr>
                            @empty
                                <tr class="{{ $tableRow }}">
                                    <td colspan="3" class="px-4 py-10 text-center text-sm text-slate-500 dark:text-slate-400">
                                        Belum ada data statistik wilayah.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>

            {{-- 4. TREN KEGIATAN --}}
            <section class="overflow-hidden {{ $card }}">
                <div class="flex items-center gap-3">
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-teal-700 text-sm font-bold text-white dark:bg-teal-500 dark:text-slate-950">
                        04
                    </span>
                    <div>
                        <h3 class="{{ $sectionTitle }}">Tren Kegiatan</h3>
                        <p class="{{ $description }}">
                            Jumlah kegiatan berdasarkan bulan dalam 12 bulan terakhir.
                        </p>
                    </div>
                </div>

                <div class="mt-5 overflow-x-auto">
                    <table class="min-w-full">
                        <thead class="{{ $tableHead }}">
                            <tr>
                                <th class="px-4 py-3">Bulan</th>
                                <th class="px-4 py-3">Jumlah Kegiatan</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($activityTrend as $trend)
                                <tr class="{{ $tableRow }}">
                                    <td class="{{ $tableCell }}">
                                        {{ $trend['month'] }}
                                    </td>
                                    <td class="px-4 py-3 text-sm font-semibold text-teal-600 dark:text-teal-400">
                                        {{ number_format($trend['total']) }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </section>

            {{-- 5. DAFTAR KELOMPOK PENGGERAK --}}
            <section class="overflow-hidden {{ $card }}">
                <div class="flex items-center gap-3">
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-teal-700 text-sm font-bold text-white dark:bg-teal-500 dark:text-slate-950">
                        05
                    </span>
                    <div>
                        <h3 class="{{ $sectionTitle }}">Daftar Kelompok Penggerak</h3>
                        <p class="{{ $description }}">
                            Kelompok yang terlibat dalam kegiatan yang telah disetujui.
                        </p>
                    </div>
                </div>

                <div class="mt-5 overflow-x-auto">
                    <table class="min-w-full">
                        <thead class="{{ $tableHead }}">
                            <tr>
                                <th class="px-4 py-3">Nama Kelompok</th>
                                <th class="px-4 py-3">Jenis Kelompok</th>
                                <th class="px-4 py-3">Alamat</th>
                                <th class="px-4 py-3">Total Kegiatan</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($groupStats as $group)
                                <tr class="{{ $tableRow }}">
                                    <td class="{{ $tableCell }} font-medium">
                                        {{ $group->name }}
                                    </td>
                                    <td class="{{ $tableCell }}">
                                        {{ $group->group_type ?? '—' }}
                                    </td>
                                    <td class="{{ $tableCell }}">
                                        {{ $group->address ?? '—' }}
                                    </td>
                                    <td class="px-4 py-3 text-sm font-semibold text-teal-600 dark:text-teal-400">
                                        {{ number_format($group->total_activities) }}
                                    </td>
                                </tr>
                            @empty
                                <tr class="{{ $tableRow }}">
                                    <td colspan="4" class="px-4 py-10 text-center text-sm text-slate-500 dark:text-slate-400">
                                        Belum ada kelompok penggerak yang terlibat.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>

            {{-- 6. KESIMPULAN ANALISIS --}}
            <section class="{{ $card }}">
                <div class="flex items-center gap-3">
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-teal-700 text-sm font-bold text-white dark:bg-teal-500 dark:text-slate-950">
                        06
                    </span>
                    <div>
                        <h3 class="{{ $sectionTitle }}">Kesimpulan Analisis</h3>
                        <p class="{{ $description }}">
                            Rangkuman hasil analisis tren aktivitas masyarakat.
                        </p>
                    </div>
                </div>

                {{-- Kotak kesimpulan: warna gelap, tidak putih --}}
                <div class="mt-5 rounded-xl border border-slate-700 bg-slate-800 p-5">
                    <p class="text-sm leading-7 text-slate-200">
                        {{ $conclusion }}
                    </p>
                </div>
            </section>

            {{-- CATATAN --}}
            <p class="text-xs leading-6 text-slate-500 dark:text-slate-400">
                Catatan: laporan ini menggunakan data kegiatan yang telah disetujui analis.
                Data kegiatan yang belum disetujui atau ditolak tidak dimasukkan dalam perhitungan.
                Data sebaran menampilkan koordinat kegiatan yang tersedia.
            </p>

        </div>
    </div>
</x-app-layout>