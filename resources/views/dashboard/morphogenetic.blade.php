
<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-sm font-semibold text-emerald-600 dark:text-emerald-400">
                    SIGUPM · Community Leader
                </p>
                <h2 class="text-xl font-bold tracking-tight text-slate-900 dark:text-white">
                    Social Change Intelligence
                </h2>
            </div>

            <a href="{{ route('leader.dashboard') }}"
               class="text-sm font-semibold text-emerald-700 hover:text-emerald-800 dark:text-emerald-300">
                ← Kembali ke Dashboard
            </a>
        </div>
    </x-slot>

    @php
        $formatNumber = fn ($value) => number_format((int) $value, 0, ',', '.');

        $comparisonSummary = $snapshotComparison['summary'] ?? null;
        $snapshotInsightData = $snapshotInsight ?? null;
    @endphp

    <main class="min-h-screen bg-slate-50 py-8 dark:bg-slate-950">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">

            {{-- HERO --}}
            <section class="overflow-hidden rounded-3xl bg-gradient-to-r from-slate-900 via-emerald-950 to-emerald-800 p-6 text-white shadow-lg sm:p-8">
                <p class="text-xs font-bold uppercase tracking-[0.2em] text-emerald-300">
                    Morphogenetic Approach · T1 — T2 — T3
                </p>

                <h1 class="mt-3 text-2xl font-bold sm:text-3xl">
                    Analisis Perubahan Struktur Sosial
                </h1>

                <p class="mt-3 max-w-3xl text-sm leading-7 text-slate-300">
                    Analisis kondisi struktur sosial, interaksi antaraktor,
                    serta perubahan jaringan masyarakat berdasarkan data
                    yang tercatat dalam SIGUPM.
                </p>

                <div class="mt-6 grid grid-cols-1 gap-3 sm:grid-cols-3">
                    <div class="rounded-xl border border-white/10 bg-white/10 p-4">
                        <p class="text-xs text-emerald-200">T1</p>
                        <p class="mt-1 font-bold">Structural Conditioning</p>
                        <p class="mt-1 text-xs text-slate-300">Kondisi awal struktur</p>
                    </div>

                    <div class="rounded-xl border border-white/10 bg-white/10 p-4">
                        <p class="text-xs text-emerald-200">T2</p>
                        <p class="mt-1 font-bold">Social Interaction</p>
                        <p class="mt-1 text-xs text-slate-300">Proses interaksi sosial</p>
                    </div>

                    <div class="rounded-xl border border-white/10 bg-white/10 p-4">
                        <p class="text-xs text-emerald-200">T3</p>
                        <p class="mt-1 font-bold">Structural Elaboration</p>
                        <p class="mt-1 text-xs text-slate-300">Perubahan struktur akhir</p>
                    </div>
                </div>
            </section>

            {{-- VALIDATION ERRORS --}}
            @if ($errors->any())
                <section class="rounded-xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-700 dark:border-rose-900 dark:bg-rose-950/30 dark:text-rose-300">
                    <p class="font-bold">Terdapat kesalahan input:</p>
                    <ul class="mt-2 list-inside list-disc space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </section>
            @endif

            {{-- DATE FILTER --}}
            <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                <div class="mb-4">
                    <h3 class="font-bold text-slate-900 dark:text-white">
                        Periode Analisis
                    </h3>
                    <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                        Tentukan tanggal awal dan akhir untuk menganalisis perubahan sosial.
                    </p>
                </div>

                <form method="GET"
                      action="{{ route('leader.morphogenetic') }}"
                      class="grid gap-4 sm:grid-cols-3 sm:items-end">

                    <div>
                        <label for="start_date"
                               class="mb-2 block text-sm font-semibold text-slate-700 dark:text-slate-300">
                            Tanggal Awal
                        </label>
                        <input type="date"
                               id="start_date"
                               name="start_date"
                               value="{{ $startDate->toDateString() }}"
                               required
                               class="w-full rounded-xl border-slate-300 text-sm dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                    </div>

                    <div>
                        <label for="end_date"
                               class="mb-2 block text-sm font-semibold text-slate-700 dark:text-slate-300">
                            Tanggal Akhir
                        </label>
                        <input type="date"
                               id="end_date"
                               name="end_date"
                               value="{{ $endDate->toDateString() }}"
                               min="{{ $startDate->toDateString() }}"
                               required
                               class="w-full rounded-xl border-slate-300 text-sm dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                    </div>

                    <button type="submit"
                            class="rounded-xl bg-emerald-700 px-5 py-3 text-sm font-semibold text-white transition hover:bg-emerald-800">
                        Terapkan Analisis
                    </button>
                </form>

                <p class="mt-4 text-xs text-slate-500 dark:text-slate-400">
                    Periode:
                    <strong>{{ $startDate->translatedFormat('d M Y') }}</strong>
                    sampai
                    <strong>{{ $endDate->translatedFormat('d M Y') }}</strong>.
                    Event yang dihitung hanya event yang disetujui.
                </p>
            </section>

            {{-- SUMMARY CARDS --}}
            <section class="grid gap-4 lg:grid-cols-3">

                {{-- T1 --}}
                <article class="rounded-2xl border border-sky-200 bg-white p-5 shadow-sm dark:border-sky-900 dark:bg-slate-900">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold uppercase tracking-wider text-sky-700 dark:text-sky-300">
                            T1 · Structural Conditioning
                        </span>
                        <span class="rounded-lg bg-sky-100 px-2 py-1 text-xs font-bold text-sky-700 dark:bg-sky-900/50 dark:text-sky-300">
                            Kondisi awal
                        </span>
                    </div>

                    <h3 class="mt-5 text-3xl font-bold text-slate-900 dark:text-white">
                        {{ $formatNumber($actorsAtStart) }}
                    </h3>
                    <p class="text-sm text-slate-500 dark:text-slate-400">
                        Aktor sosial pada awal periode
                    </p>

                    <div class="mt-5 border-t border-slate-100 pt-4 dark:border-slate-800">
                        <p class="text-2xl font-bold text-slate-900 dark:text-white">
                            {{ $formatNumber($relationshipsAtStart) }}
                        </p>
                        <p class="text-xs text-slate-500 dark:text-slate-400">
                            Hubungan aktif awal
                        </p>
                    </div>
                </article>

                {{-- T2 --}}
                <article class="rounded-2xl border border-amber-200 bg-white p-5 shadow-sm dark:border-amber-900 dark:bg-slate-900">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold uppercase tracking-wider text-amber-700 dark:text-amber-300">
                            T2 · Social Interaction
                        </span>
                        <span class="rounded-lg bg-amber-100 px-2 py-1 text-xs font-bold text-amber-700 dark:bg-amber-900/50 dark:text-amber-300">
                            Interaksi
                        </span>
                    </div>

                    <h3 class="mt-5 text-3xl font-bold text-slate-900 dark:text-white">
                        {{ $formatNumber($eventsInPeriod) }}
                    </h3>
                    <p class="text-sm text-slate-500 dark:text-slate-400">
                        Event disetujui
                    </p>

                    <div class="mt-5 grid grid-cols-2 gap-3 border-t border-slate-100 pt-4 dark:border-slate-800">
                        <div>
                            <p class="text-2xl font-bold text-slate-900 dark:text-white">
                                {{ $formatNumber($newRelationships) }}
                            </p>
                            <p class="text-xs text-slate-500 dark:text-slate-400">
                                Relasi baru
                            </p>
                        </div>

                        <div>
                            <p class="text-2xl font-bold text-slate-900 dark:text-white">
                                {{ $formatNumber($endedRelationships) }}
                            </p>
                            <p class="text-xs text-slate-500 dark:text-slate-400">
                                Relasi berakhir
                            </p>
                        </div>
                    </div>
                </article>

                {{-- T3 --}}
                <article class="rounded-2xl border border-emerald-200 bg-white p-5 shadow-sm dark:border-emerald-900 dark:bg-slate-900">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold uppercase tracking-wider text-emerald-700 dark:text-emerald-300">
                            T3 · Structural Elaboration
                        </span>
                        <span class="rounded-lg bg-emerald-100 px-2 py-1 text-xs font-bold text-emerald-700 dark:bg-emerald-900/50 dark:text-emerald-300">
                            Perubahan
                        </span>
                    </div>

                    <h3 class="mt-5 text-3xl font-bold text-slate-900 dark:text-white">
                        {{ $formatNumber($actorsAtEnd) }}
                    </h3>
                    <p class="text-sm text-slate-500 dark:text-slate-400">
                        Aktor sosial pada akhir periode
                    </p>

                    <div class="mt-5 grid grid-cols-2 gap-3 border-t border-slate-100 pt-4 dark:border-slate-800">
                        <div>
                            <p class="text-2xl font-bold {{ $netActorChange >= 0 ? 'text-emerald-600' : 'text-rose-600' }}">
                                {{ $netActorChange > 0 ? '+' : '' }}{{ $formatNumber($netActorChange) }}
                            </p>
                            <p class="text-xs text-slate-500 dark:text-slate-400">
                                Perubahan aktor
                            </p>
                        </div>

                        <div>
                            <p class="text-2xl font-bold {{ $netRelationshipChange >= 0 ? 'text-emerald-600' : 'text-rose-600' }}">
                                {{ $netRelationshipChange > 0 ? '+' : '' }}{{ $formatNumber($netRelationshipChange) }}
                            </p>
                            <p class="text-xs text-slate-500 dark:text-slate-400">
                                Perubahan relasi
                            </p>
                        </div>
                    </div>
                </article>
            </section>

            {{-- T1 STRUCTURE --}}
            <section class="grid gap-6 lg:grid-cols-2">

                <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wider text-sky-600">
                            T1 · Structural Conditioning
                        </p>
                        <h3 class="mt-1 font-bold text-slate-900 dark:text-white">
                            Komposisi Aktor Sosial
                        </h3>
                        <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                            Komposisi aktor berdasarkan jenis dan kategori pada awal periode.
                        </p>
                    </div>

                    <h4 class="mb-3 mt-6 text-sm font-semibold text-slate-700 dark:text-slate-300">
                        Jenis Aktor
                    </h4>

                    <div class="space-y-3">
                        @forelse ($actorTypesAtStart as $item)
                            <div class="flex items-center justify-between gap-3 text-sm">
                                <span class="capitalize text-slate-600 dark:text-slate-300">
                                    {{ $item->actor_type ?: 'Tidak dikategorikan' }}
                                </span>
                                <span class="font-bold text-slate-900 dark:text-white">
                                    {{ $formatNumber($item->total) }}
                                </span>
                            </div>
                        @empty
                            <p class="text-sm text-slate-500">Belum ada data jenis aktor.</p>
                        @endforelse
                    </div>

                    <h4 class="mb-3 mt-6 border-t border-slate-100 pt-4 text-sm font-semibold text-slate-700 dark:border-slate-800 dark:text-slate-300">
                        Kategori Sosial
                    </h4>

                    <div class="space-y-3">
                        @forelse ($actorCategoriesAtStart as $item)
                            <div class="flex items-center justify-between gap-3 text-sm">
                                <span class="text-slate-600 dark:text-slate-300">
                                    {{ $item->category ?: 'Tidak dikategorikan' }}
                                </span>
                                <span class="font-bold text-slate-900 dark:text-white">
                                    {{ $formatNumber($item->total) }}
                                </span>
                            </div>
                        @empty
                            <p class="text-sm text-slate-500">Belum ada kategori sosial.</p>
                        @endforelse
                    </div>
                </article>

                {{-- T2 --}}
                <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wider text-amber-600">
                            T2 · Social Interaction
                        </p>
                        <h3 class="mt-1 font-bold text-slate-900 dark:text-white">
                            Pola Interaksi Sosial
                        </h3>
                        <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                            Aktivitas event dan keterlibatan aktor selama periode analisis.
                        </p>
                    </div>

                    <div class="mt-5 grid grid-cols-2 gap-3">
                        <div class="rounded-xl bg-amber-50 p-4 dark:bg-amber-950/30">
                            <p class="text-2xl font-bold text-amber-800 dark:text-amber-300">
                                {{ $formatNumber($eventActorsInPeriod) }}
                            </p>
                            <p class="mt-1 text-xs text-amber-700 dark:text-amber-400">
                                Aktor unik pada event
                            </p>
                        </div>

                        <div class="rounded-xl bg-slate-50 p-4 dark:bg-slate-800">
                            <p class="text-2xl font-bold text-slate-900 dark:text-white">
                                {{ $formatNumber($newActorsInPeriod) }}
                            </p>
                            <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">
                                Aktor baru
                            </p>
                        </div>
                    </div>

                    <h4 class="mb-3 mt-6 text-sm font-semibold text-slate-700 dark:text-slate-300">
                        Jenis Hubungan Baru
                    </h4>

                    <div class="space-y-3">
                        @forelse ($interactionTypes as $item)
                            <div class="flex items-center justify-between gap-3 text-sm">
                                <span class="capitalize text-slate-600 dark:text-slate-300">
                                    {{ str_replace('_', ' ', $item->relationship_type ?: 'Tidak dikategorikan') }}
                                </span>
                                <span class="font-bold text-slate-900 dark:text-white">
                                    {{ $formatNumber($item->total) }}
                                </span>
                            </div>
                        @empty
                            <p class="text-sm text-slate-500 dark:text-slate-400">
                                Belum ada hubungan baru pada periode ini.
                            </p>
                        @endforelse
                    </div>
                </article>
            </section>

            {{-- T3 COMPARISON --}}
            <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                <p class="text-xs font-bold uppercase tracking-wider text-emerald-600">
                    T3 · Structural Elaboration
                </p>

                <h3 class="mt-1 font-bold text-slate-900 dark:text-white">
                    Perbandingan Struktur Sosial
                </h3>

                <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                    Perbandingan jumlah aktor dan hubungan aktif antara awal dan akhir periode.
                </p>

                @foreach ([
                    [
                        'label' => 'Aktor Sosial',
                        'start' => $actorsAtStart,
                        'end' => $actorsAtEnd,
                    ],
                    [
                        'label' => 'Hubungan Aktif',
                        'start' => $relationshipsAtStart,
                        'end' => $relationshipsAtEnd,
                    ],
                ] as $item)
                    @php
                        $maximum = max($item['start'], $item['end'], 1);
                        $startWidth = ($item['start'] / $maximum) * 100;
                        $endWidth = ($item['end'] / $maximum) * 100;
                    @endphp

                    <div class="mt-6">
                        <div class="mb-3 flex items-center justify-between gap-3 text-sm">
                            <span class="font-semibold text-slate-700 dark:text-slate-300">
                                {{ $item['label'] }}
                            </span>
                            <span class="font-bold text-slate-900 dark:text-white">
                                {{ $formatNumber($item['start']) }} → {{ $formatNumber($item['end']) }}
                            </span>
                        </div>

                        <div class="space-y-2">
                            <div class="flex items-center gap-3">
                                <span class="w-12 text-xs text-slate-500">Awal</span>
                                <div class="h-3 flex-1 overflow-hidden rounded-full bg-slate-100 dark:bg-slate-800">
                                    <div class="h-full rounded-full bg-sky-500"
                                         style="width: {{ $startWidth }}%"></div>
                                </div>
                            </div>

                            <div class="flex items-center gap-3">
                                <span class="w-12 text-xs text-slate-500">Akhir</span>
                                <div class="h-3 flex-1 overflow-hidden rounded-full bg-slate-100 dark:bg-slate-800">
                                    <div class="h-full rounded-full bg-emerald-500"
                                         style="width: {{ $endWidth }}%"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </section>

            {{-- NETWORK ANALYSIS --}}
            <section class="space-y-4">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-violet-600">
                        Social Network Intelligence
                    </p>
                    <h3 class="mt-1 text-xl font-bold text-slate-900 dark:text-white">
                        Analisis Jaringan Sosial
                    </h3>
                    <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                        Indikator struktur hubungan pada akhir periode analisis.
                    </p>
                </div>

                <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ([
                        ['label' => 'Network Density', 'value' => $networkAnalysis['density'] . '%'],
                        ['label' => 'Average Degree', 'value' => $networkAnalysis['average_degree']],
                        ['label' => 'Aktor Terisolasi', 'value' => $formatNumber($networkAnalysis['isolated_count'])],
                        ['label' => 'Relasi Valid', 'value' => $formatNumber($networkAnalysis['valid_relationship_count'])],
                    ] as $metric)
                        <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                            <p class="text-sm text-slate-500 dark:text-slate-400">
                                {{ $metric['label'] }}
                            </p>
                            <p class="mt-3 text-3xl font-bold text-slate-900 dark:text-white">
                                {{ $metric['value'] }}
                            </p>
                        </article>
                    @endforeach
                </div>

                {{-- MOST CONNECTED --}}
                <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                    <h3 class="font-bold text-slate-900 dark:text-white">
                        Aktor dengan Koneksi Terbanyak
                    </h3>
                    <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                        Peringkat berdasarkan jumlah hubungan masuk dan keluar.
                    </p>

                    <div class="mt-5 overflow-x-auto">
                        <table class="w-full min-w-[650px] text-left text-sm">
                            <thead>
                                <tr class="border-b border-slate-200 text-slate-500 dark:border-slate-700">
                                    <th class="pb-3 pr-4">Nama Aktor</th>
                                    <th class="pb-3 pr-4">Tipe</th>
                                    <th class="pb-3 pr-4">Kategori</th>
                                    <th class="pb-3 pr-4 text-center">Masuk</th>
                                    <th class="pb-3 pr-4 text-center">Keluar</th>
                                    <th class="pb-3 text-center">Total</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse ($networkAnalysis['most_connected_actors'] as $actor)
                                    <tr class="border-b border-slate-100 dark:border-slate-800">
                                        <td class="py-4 pr-4 font-semibold text-slate-900 dark:text-white">
                                            {{ $actor['name'] }}
                                        </td>
                                        <td class="py-4 pr-4 text-slate-600 dark:text-slate-300">
                                            {{ $actor['actor_type'] ?: '-' }}
                                        </td>
                                        <td class="py-4 pr-4 text-slate-600 dark:text-slate-300">
                                            {{ $actor['category'] ?: '-' }}
                                        </td>
                                        <td class="py-4 pr-4 text-center text-slate-700 dark:text-slate-300">
                                            {{ $actor['in_degree'] }}
                                        </td>
                                        <td class="py-4 pr-4 text-center text-slate-700 dark:text-slate-300">
                                            {{ $actor['out_degree'] }}
                                        </td>
                                        <td class="py-4 text-center font-bold text-emerald-700 dark:text-emerald-300">
                                            {{ $actor['total_degree'] }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="py-6 text-center text-slate-500">
                                            Belum ada hubungan aktif yang dapat dianalisis.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </article>

                {{-- ISOLATED ACTORS --}}
                <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                    <h3 class="font-bold text-slate-900 dark:text-white">
                        Aktor Tanpa Koneksi
                    </h3>
                    <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                        Aktor yang tidak memiliki hubungan masuk maupun keluar.
                    </p>

                    <div class="mt-4 flex flex-wrap gap-2">
                        @forelse ($networkAnalysis['isolated_actors'] as $actor)
                            <span class="rounded-lg bg-slate-100 px-3 py-2 text-sm font-medium text-slate-700 dark:bg-slate-800 dark:text-slate-300">
                                {{ $actor['name'] }}
                            </span>
                        @empty
                            <p class="text-sm text-emerald-600 dark:text-emerald-400">
                                Tidak ditemukan aktor tanpa koneksi.
                            </p>
                        @endforelse
                    </div>
                </article>
            </section>

            {{-- HISTORICAL SNAPSHOT COMPARISON --}}
            <section class="space-y-4">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-indigo-600">
                        Historical Network Comparison
                    </p>
                    <h3 class="mt-1 text-xl font-bold text-slate-900 dark:text-white">
                        Perbandingan Snapshot Jaringan
                    </h3>
                    <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                        Bandingkan dua rekaman struktur jaringan yang tersimpan dalam sistem.
                    </p>
                </div>

                <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                    <form method="GET"
                          action="{{ route('leader.morphogenetic') }}"
                          class="space-y-4">

                        <input type="hidden" name="start_date" value="{{ $startDate->toDateString() }}">
                        <input type="hidden" name="end_date" value="{{ $endDate->toDateString() }}">

                        <div class="grid gap-4 md:grid-cols-2">
                            <div>
                                <label for="first_snapshot_id"
                                       class="mb-2 block text-sm font-semibold text-slate-700 dark:text-slate-300">
                                    Snapshot Pertama
                                </label>

                                <select name="first_snapshot_id"
                                        id="first_snapshot_id"
                                        required
                                        class="w-full rounded-xl border-slate-300 text-sm dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                                    <option value="">Pilih snapshot awal</option>

                                    @foreach ($snapshots as $snapshot)
                                        <option value="{{ $snapshot->id }}"
                                            @selected((string) request('first_snapshot_id') === (string) $snapshot->id)>
                                            {{ $snapshot->name }} —
                                            {{ $snapshot->snapshot_date->format('d M Y') }}
                                            ({{ $snapshot->actor_count }} aktor)
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label for="second_snapshot_id"
                                       class="mb-2 block text-sm font-semibold text-slate-700 dark:text-slate-300">
                                    Snapshot Kedua
                                </label>

                                <select name="second_snapshot_id"
                                        id="second_snapshot_id"
                                        required
                                        class="w-full rounded-xl border-slate-300 text-sm dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                                    <option value="">Pilih snapshot akhir</option>

                                    @foreach ($snapshots as $snapshot)
                                        <option value="{{ $snapshot->id }}"
                                            @selected((string) request('second_snapshot_id') === (string) $snapshot->id)>
                                            {{ $snapshot->name }} —
                                            {{ $snapshot->snapshot_date->format('d M Y') }}
                                            ({{ $snapshot->actor_count }} aktor)
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <button type="submit"
                                class="w-full rounded-xl bg-indigo-700 px-5 py-3 text-sm font-semibold text-white transition hover:bg-indigo-800 sm:w-auto">
                            Bandingkan Snapshot
                        </button>

                        @if ($snapshots->isEmpty())
                            <p class="rounded-xl bg-amber-50 p-4 text-sm text-amber-800 dark:bg-amber-950/30 dark:text-amber-300">
                                Belum tersedia snapshot. Buat snapshot terlebih dahulu melalui fitur Social Dynamics.
                            </p>
                        @elseif ($snapshots->count() < 2)
                            <p class="text-sm text-slate-500 dark:text-slate-400">
                                Dibutuhkan minimal dua snapshot untuk melakukan perbandingan.
                            </p>
                        @endif
                    </form>
                </article>

                {{-- SNAPSHOT RESULTS --}}
                @if ($snapshotComparison)
                    <article class="rounded-2xl border border-indigo-200 bg-white p-6 shadow-sm dark:border-indigo-900 dark:bg-slate-900">
                        <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
                            <div>
                                <p class="text-xs font-bold uppercase tracking-wider text-indigo-600">
                                    Hasil Perbandingan Historis
                                </p>
                                <h3 class="mt-1 text-lg font-bold text-slate-900 dark:text-white">
                                    {{ $snapshotComparison['first_snapshot']->name }}
                                    <span class="text-indigo-500">→</span>
                                    {{ $snapshotComparison['second_snapshot']->name }}
                                </h3>
                            </div>

                            <span class="rounded-lg bg-indigo-50 px-3 py-2 text-xs font-semibold text-indigo-700 dark:bg-indigo-950 dark:text-indigo-300">
                                {{ $snapshotComparison['first_snapshot']->snapshot_date->format('d M Y') }}
                                →
                                {{ $snapshotComparison['second_snapshot']->snapshot_date->format('d M Y') }}
                            </span>
                        </div>

                        <div class="mt-5 grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
                            @foreach ([
                                ['label' => 'Perubahan Aktor', 'value' => $comparisonSummary['actor_difference']],
                                ['label' => 'Perubahan Relasi', 'value' => $comparisonSummary['relationship_difference']],
                                ['label' => 'Aktor Baru', 'value' => $comparisonSummary['new_actor_count']],
                                ['label' => 'Aktor Hilang', 'value' => $comparisonSummary['removed_actor_count']],
                                ['label' => 'Relasi Baru', 'value' => $comparisonSummary['new_relationship_count']],
                                ['label' => 'Relasi Hilang', 'value' => $comparisonSummary['removed_relationship_count']],
                                ['label' => 'Status Berubah', 'value' => $comparisonSummary['status_change_count']],
                                ['label' => 'Jenis Berubah', 'value' => $comparisonSummary['type_change_count']],
                            ] as $metric)
                                <div class="rounded-xl bg-slate-50 p-4 dark:bg-slate-800">
                                    <p class="text-xs text-slate-500 dark:text-slate-400">
                                        {{ $metric['label'] }}
                                    </p>
                                    <p class="mt-2 text-2xl font-bold text-slate-900 dark:text-white">
                                        {{ $formatNumber($metric['value']) }}
                                    </p>
                                </div>
                            @endforeach
                        </div>

                        <div class="mt-5 rounded-xl bg-indigo-50 p-5 dark:bg-indigo-950/30">
                            <p class="text-xs font-bold uppercase tracking-wider text-indigo-700 dark:text-indigo-300">
                                Historical Insight
                            </p>

                            <h4 class="mt-2 font-bold text-slate-900 dark:text-white">
                                {{ $snapshotInsightData['title'] }}
                            </h4>

                            <p class="mt-2 text-sm leading-6 text-slate-600 dark:text-slate-300">
                                {{ $snapshotInsightData['description'] }}
                            </p>

                            <div class="mt-4 grid gap-3 sm:grid-cols-2">
                                <p class="text-sm text-slate-700 dark:text-slate-300">
                                    <strong>Arah hubungan berubah:</strong>
                                    {{ $snapshotInsightData['direction_changes'] }} relasi
                                </p>
                                <p class="text-sm text-slate-700 dark:text-slate-300">
                                    <strong>Status hubungan berubah:</strong>
                                    {{ $snapshotInsightData['status_changes'] }} relasi
                                </p>
                            </div>
                        </div>

                        {{-- NEW ACTORS --}}
                        <div class="mt-6">
                            <h4 class="font-bold text-slate-900 dark:text-white">
                                ID Aktor Baru
                            </h4>
                            <p class="mt-1 text-xs text-slate-500">
                                Aktor yang tercatat pada snapshot kedua tetapi tidak ada pada snapshot pertama.
                            </p>

                            <div class="mt-3 flex flex-wrap gap-2">
                                @forelse ($snapshotComparison['new_actor_ids'] as $actorId)
                                    <span class="rounded-lg bg-emerald-50 px-3 py-2 text-sm font-semibold text-emerald-700 dark:bg-emerald-950/30 dark:text-emerald-300">
                                        ID #{{ $actorId }}
                                    </span>
                                @empty
                                    <span class="text-sm text-slate-500">Tidak ada aktor baru.</span>
                                @endforelse
                            </div>
                        </div>

                        {{-- REMOVED ACTORS --}}
                        <div class="mt-5">
                            <h4 class="font-bold text-slate-900 dark:text-white">
                                ID Aktor yang Tidak Lagi Tercatat
                            </h4>

                            <div class="mt-3 flex flex-wrap gap-2">
                                @forelse ($snapshotComparison['removed_actor_ids'] as $actorId)
                                    <span class="rounded-lg bg-rose-50 px-3 py-2 text-sm font-semibold text-rose-700 dark:bg-rose-950/30 dark:text-rose-300">
                                        ID #{{ $actorId }}
                                    </span>
                                @empty
                                    <span class="text-sm text-slate-500">Tidak ada aktor yang hilang.</span>
                                @endforelse
                            </div>
                        </div>

                        {{-- RELATIONSHIP CHANGES --}}
                        <div class="mt-6 grid gap-5 md:grid-cols-2">
                            <div>
                                <h4 class="font-bold text-slate-900 dark:text-white">
                                    Relasi Baru
                                </h4>
                                <div class="mt-3 flex flex-wrap gap-2">
                                    @forelse ($snapshotComparison['new_relationship_ids'] as $relationshipId)
                                        <span class="rounded-lg bg-emerald-50 px-3 py-2 text-sm text-emerald-700 dark:bg-emerald-950/30 dark:text-emerald-300">
                                            Relasi #{{ $relationshipId }}
                                        </span>
                                    @empty
                                        <span class="text-sm text-slate-500">Tidak ada relasi baru.</span>
                                    @endforelse
                                </div>
                            </div>

                            <div>
                                <h4 class="font-bold text-slate-900 dark:text-white">
                                    Relasi yang Hilang
                                </h4>
                                <div class="mt-3 flex flex-wrap gap-2">
                                    @forelse ($snapshotComparison['removed_relationship_ids'] as $relationshipId)
                                        <span class="rounded-lg bg-rose-50 px-3 py-2 text-sm text-rose-700 dark:bg-rose-950/30 dark:text-rose-300">
                                            Relasi #{{ $relationshipId }}
                                        </span>
                                    @empty
                                        <span class="text-sm text-slate-500">Tidak ada relasi yang hilang.</span>
                                    @endforelse
                                </div>
                            </div>
                        </div>

                        {{-- TYPE CHANGES --}}
                        <div class="mt-6">
                            <h4 class="font-bold text-slate-900 dark:text-white">
                                Detail Perubahan Jenis Hubungan
                            </h4>

                            <div class="mt-3 overflow-x-auto">
                                <table class="w-full min-w-[500px] text-left text-sm">
                                    <thead>
                                        <tr class="border-b border-slate-200 text-slate-500 dark:border-slate-700">
                                            <th class="pb-3 pr-4">ID Relasi</th>
                                            <th class="pb-3 pr-4">Jenis Sebelumnya</th>
                                            <th class="pb-3">Jenis Terbaru</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($snapshotComparison['type_changes'] as $change)
                                            <tr class="border-b border-slate-100 dark:border-slate-800">
                                                <td class="py-3 pr-4">#{{ $change['social_relationship_id'] }}</td>
                                                <td class="py-3 pr-4">{{ $change['previous_type'] ?: '-' }}</td>
                                                <td class="py-3">{{ $change['new_type'] ?: '-' }}</td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="3" class="py-4 text-slate-500">
                                                    Tidak ditemukan perubahan jenis hubungan.
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        {{-- STATUS CHANGES --}}
                        <div class="mt-6">
                            <h4 class="font-bold text-slate-900 dark:text-white">
                                Detail Perubahan Status Hubungan
                            </h4>

                            <div class="mt-3 overflow-x-auto">
                                <table class="w-full min-w-[500px] text-left text-sm">
                                    <thead>
                                        <tr class="border-b border-slate-200 text-slate-500 dark:border-slate-700">
                                            <th class="pb-3 pr-4">ID Relasi</th>
                                            <th class="pb-3 pr-4">Status Sebelumnya</th>
                                            <th class="pb-3">Status Terbaru</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($snapshotComparison['status_changes'] as $change)
                                            <tr class="border-b border-slate-100 dark:border-slate-800">
                                                <td class="py-3 pr-4">#{{ $change['social_relationship_id'] }}</td>
                                                <td class="py-3 pr-4">{{ $change['previous_status'] ?: '-' }}</td>
                                                <td class="py-3">{{ $change['new_status'] ?: '-' }}</td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="3" class="py-4 text-slate-500">
                                                    Tidak ditemukan perubahan status hubungan.
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        {{-- DIRECTION CHANGES --}}
                        <div class="mt-6">
                            <h4 class="font-bold text-slate-900 dark:text-white">
                                Detail Perubahan Arah Hubungan
                            </h4>

                            <div class="mt-3 overflow-x-auto">
                                <table class="w-full min-w-[550px] text-left text-sm">
                                    <thead>
                                        <tr class="border-b border-slate-200 text-slate-500 dark:border-slate-700">
                                            <th class="pb-3 pr-4">ID Relasi</th>
                                            <th class="pb-3 pr-4">Arah Sebelumnya</th>
                                            <th class="pb-3">Arah Terbaru</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($snapshotComparison['direction_changes'] as $change)
                                            <tr class="border-b border-slate-100 dark:border-slate-800">
                                                <td class="py-3 pr-4">#{{ $change['social_relationship_id'] }}</td>
                                                <td class="py-3 pr-4">
                                                    #{{ $change['previous_source_actor_id'] }}
                                                    →
                                                    #{{ $change['previous_target_actor_id'] }}
                                                </td>
                                                <td class="py-3">
                                                    #{{ $change['new_source_actor_id'] }}
                                                    →
                                                    #{{ $change['new_target_actor_id'] }}
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="3" class="py-4 text-slate-500">
                                                    Tidak ditemukan perubahan arah hubungan.
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </article>
                @endif
            </section>

            {{-- ANALYTICAL INTERPRETATION --}}
            <section class="rounded-2xl border border-emerald-200 bg-white p-6 shadow-sm dark:border-emerald-900 dark:bg-slate-900">
                <p class="text-xs font-bold uppercase tracking-wider text-emerald-600 dark:text-emerald-400">
                    Analytical Insight
                </p>

                <h3 class="mt-2 text-xl font-bold text-slate-900 dark:text-white">
                    {{ $structuralInterpretation['title'] }}
                </h3>

                <p class="mt-3 text-sm leading-7 text-slate-600 dark:text-slate-300">
                    {{ $structuralInterpretation['description'] }}
                </p>

                @if ($snapshotInsightData)
                    <div class="mt-5 border-t border-slate-100 pt-5 dark:border-slate-800">
                        <p class="text-xs font-bold uppercase tracking-wider text-indigo-600">
                            Historical Snapshot Insight
                        </p>
                        <h4 class="mt-2 font-bold text-slate-900 dark:text-white">
                            {{ $snapshotInsightData['title'] }}
                        </h4>
                        <p class="mt-2 text-sm leading-6 text-slate-600 dark:text-slate-300">
                            {{ $snapshotInsightData['description'] }}
                        </p>
                    </div>
                @endif

                <div class="mt-5 rounded-xl bg-slate-50 p-4 dark:bg-slate-800">
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">
                        Catatan Metodologis
                    </p>
                    <p class="mt-2 text-xs leading-6 text-slate-600 dark:text-slate-300">
                        Analisis T1, T2, dan T3 menggunakan data aktor, hubungan
                        sosial, serta event tervalidasi. Snapshot digunakan untuk
                        membandingkan rekaman jaringan pada waktu berbeda.
                        Perubahan jumlah relasi tidak otomatis menunjukkan
                        peningkatan atau penurunan kualitas sosial dan tidak
                        membuktikan hubungan sebab-akibat.
                        Degree menggambarkan jumlah koneksi langsung, bukan
                        ukuran pasti pengaruh sosial.
                    </p>
                </div>
            </section>

            {{-- FOOTER --}}
            <footer class="border-t border-slate-200 py-5 text-center text-xs text-slate-400 dark:border-slate-800">
                SIGUPM · Social Change Intelligence · Morphogenetic Approach
            </footer>

        </div>
    </main>
</x-app-layout>
