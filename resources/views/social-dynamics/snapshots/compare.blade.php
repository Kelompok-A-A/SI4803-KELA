
@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-[#070d1d] text-slate-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

        {{-- Header --}}
        <div class="mb-7">
            <a href="{{ route('social-dynamics.snapshots.index') }}"
               class="inline-flex items-center gap-2 text-sm text-slate-400 hover:text-teal-400 transition mb-6">
                ← Kembali ke Snapshot Jaringan
            </a>

            <p class="text-xs font-bold tracking-[0.2em] text-teal-400 uppercase mb-2">
                Social Dynamics Intelligence
            </p>

            <h1 class="text-2xl md:text-3xl font-bold text-white">
                Perbandingan Snapshot Jaringan
            </h1>

            <p class="text-sm text-slate-400 mt-2">
                Analisis perubahan aktor dan hubungan sosial dari dua snapshot jaringan yang berbeda.
            </p>
        </div>

        {{-- Validation Errors --}}
        @if($errors->any())
            <div class="rounded-xl border border-red-500/30 bg-red-500/10 p-4 mb-6">
                <p class="text-sm font-semibold text-red-300 mb-2">
                    Terdapat kesalahan pada pilihan snapshot:
                </p>
                <ul class="list-disc list-inside text-sm text-red-300 space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Snapshot Selection --}}
        <div class="rounded-2xl border border-slate-700/70 bg-[#111c31] p-5 mb-6">
            <div class="mb-5">
                <h2 class="text-base font-semibold text-white">
                    Pilih Snapshot untuk Dibandingkan
                </h2>
                <p class="text-xs text-slate-400 mt-1">
                    Pilih dua snapshot berbeda untuk melihat perubahan jaringan sosial.
                </p>
            </div>

            <form action="{{ route('social-dynamics.snapshots.compare') }}" method="GET">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                    <div>
                        <label for="first_snapshot_id"
                               class="block text-sm font-medium text-slate-300 mb-2">
                            Snapshot Pertama
                        </label>

                        <select name="first_snapshot_id"
                                id="first_snapshot_id"
                                required
                                class="w-full rounded-xl border border-slate-600 bg-[#0b1426] text-slate-100 px-4 py-3 text-sm focus:border-teal-400 focus:ring-2 focus:ring-teal-500/20">
                            <option value="">Pilih snapshot pertama</option>

                            @foreach($snapshots as $item)
                                <option value="{{ $item->id }}"
                                    @selected((string) request('first_snapshot_id') === (string) $item->id)>
                                    {{ $item->name }} ({{ $item->snapshot_date?->format('d M Y') ?? '-' }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="second_snapshot_id"
                               class="block text-sm font-medium text-slate-300 mb-2">
                            Snapshot Kedua
                        </label>

                        <select name="second_snapshot_id"
                                id="second_snapshot_id"
                                required
                                class="w-full rounded-xl border border-slate-600 bg-[#0b1426] text-slate-100 px-4 py-3 text-sm focus:border-teal-400 focus:ring-2 focus:ring-teal-500/20">
                            <option value="">Pilih snapshot kedua</option>

                            @foreach($snapshots as $item)
                                <option value="{{ $item->id }}"
                                    @selected((string) request('second_snapshot_id') === (string) $item->id)>
                                    {{ $item->name }} ({{ $item->snapshot_date?->format('d M Y') ?? '-' }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                </div>

                <div class="flex justify-end gap-3 mt-5">
                    <a href="{{ route('social-dynamics.snapshots.compare') }}"
                       class="inline-flex items-center justify-center rounded-xl border border-slate-600 px-5 py-2.5 text-sm text-slate-300 hover:bg-slate-700/50 transition">
                        Reset
                    </a>

                    <button type="submit"
                            class="inline-flex items-center justify-center rounded-xl bg-teal-500 px-5 py-2.5 text-sm font-semibold text-slate-950 hover:bg-teal-400 transition">
                        Bandingkan Snapshot
                    </button>
                </div>
            </form>
        </div>

        {{-- Empty State --}}
        @if($snapshots->count() < 2)
            <div class="rounded-2xl border border-slate-700/70 bg-[#111c31] p-10 text-center mb-6">
                <div class="w-14 h-14 mx-auto rounded-2xl bg-teal-500/10 flex items-center justify-center text-2xl text-teal-400 mb-4">
                    ⇄
                </div>

                <h3 class="text-base font-semibold text-white">
                    Snapshot Belum Mencukupi
                </h3>

                <p class="text-sm text-slate-400 max-w-lg mx-auto mt-2">
                    Perbandingan membutuhkan minimal dua snapshot jaringan yang tersimpan.
                    Buat snapshot tambahan untuk mulai membandingkan perkembangan jaringan.
                </p>

                <a href="{{ route('social-dynamics.snapshots.create') }}"
                   class="inline-flex mt-5 rounded-xl bg-teal-500 px-5 py-3 text-sm font-semibold text-slate-950 hover:bg-teal-400 transition">
                    + Buat Snapshot
                </a>
            </div>
        @endif

        {{-- Comparison Results --}}
        @if($comparison)

            {{-- Snapshot Overview --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">

                <div class="rounded-2xl border border-teal-500/20 bg-[#111c31] p-5">
                    <div class="flex items-center gap-2 mb-3">
                        <span class="w-2.5 h-2.5 rounded-full bg-teal-400"></span>
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                            Snapshot Pertama
                        </p>
                    </div>

                    <h3 class="text-lg font-bold text-white">
                        {{ $comparison['first_snapshot']->name }}
                    </h3>

                    <p class="text-sm text-slate-400 mt-1">
                        {{ $comparison['first_snapshot']->snapshot_date?->format('d M Y') ?? '-' }}
                    </p>

                    <div class="grid grid-cols-2 gap-3 mt-5">
                        <div class="rounded-xl bg-[#0b1426] p-3">
                            <p class="text-xs text-slate-500">Aktor</p>
                            <p class="text-xl font-bold text-teal-300 mt-1">
                                {{ $comparison['first_snapshot']->actor_count }}
                            </p>
                        </div>

                        <div class="rounded-xl bg-[#0b1426] p-3">
                            <p class="text-xs text-slate-500">Hubungan</p>
                            <p class="text-xl font-bold text-teal-300 mt-1">
                                {{ $comparison['first_snapshot']->relationship_count }}
                            </p>
                        </div>
                    </div>
                </div>

                <div class="rounded-2xl border border-cyan-500/20 bg-[#111c31] p-5">
                    <div class="flex items-center gap-2 mb-3">
                        <span class="w-2.5 h-2.5 rounded-full bg-cyan-400"></span>
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                            Snapshot Kedua
                        </p>
                    </div>

                    <h3 class="text-lg font-bold text-white">
                        {{ $comparison['second_snapshot']->name }}
                    </h3>

                    <p class="text-sm text-slate-400 mt-1">
                        {{ $comparison['second_snapshot']->snapshot_date?->format('d M Y') ?? '-' }}
                    </p>

                    <div class="grid grid-cols-2 gap-3 mt-5">
                        <div class="rounded-xl bg-[#0b1426] p-3">
                            <p class="text-xs text-slate-500">Aktor</p>
                            <p class="text-xl font-bold text-cyan-300 mt-1">
                                {{ $comparison['second_snapshot']->actor_count }}
                            </p>
                        </div>

                        <div class="rounded-xl bg-[#0b1426] p-3">
                            <p class="text-xs text-slate-500">Hubungan</p>
                            <p class="text-xl font-bold text-cyan-300 mt-1">
                                {{ $comparison['second_snapshot']->relationship_count }}
                            </p>
                        </div>
                    </div>
                </div>

            </div>

            {{-- Change Summary --}}
            <div class="rounded-2xl border border-slate-700/70 bg-[#111c31] p-5 mb-6">
                <div class="mb-5">
                    <h2 class="text-base font-semibold text-white">
                        Ringkasan Perubahan Jaringan
                    </h2>
                    <p class="text-xs text-slate-400 mt-1">
                        Ikhtisar perubahan aktor, hubungan, dan status jaringan.
                    </p>
                </div>

                @php
                    $metrics = [
                        [
                            'label' => 'Aktor Baru',
                            'value' => count($comparison['new_actor_ids']),
                            'color' => 'emerald',
                            'description' => 'Aktor yang muncul pada snapshot kedua',
                        ],
                        [
                            'label' => 'Aktor Dihapus',
                            'value' => count($comparison['removed_actor_ids']),
                            'color' => 'red',
                            'description' => 'Aktor yang tidak ditemukan pada snapshot kedua',
                        ],
                        [
                            'label' => 'Hubungan Baru',
                            'value' => count($comparison['new_relationship_ids']),
                            'color' => 'cyan',
                            'description' => 'Hubungan baru pada snapshot kedua',
                        ],
                        [
                            'label' => 'Hubungan Dihapus',
                            'value' => count($comparison['removed_relationship_ids']),
                            'color' => 'orange',
                            'description' => 'Hubungan yang tidak ditemukan pada snapshot kedua',
                        ],
                        [
                            'label' => 'Perubahan Status',
                            'value' => count($comparison['status_changes']),
                            'color' => 'teal',
                            'description' => 'Hubungan dengan status yang berubah',
                        ],
                    ];

                    $metricStyles = [
                        'emerald' => 'border-emerald-500/20 bg-emerald-500/5 text-emerald-300',
                        'red' => 'border-red-500/20 bg-red-500/5 text-red-300',
                        'cyan' => 'border-cyan-500/20 bg-cyan-500/5 text-cyan-300',
                        'orange' => 'border-orange-500/20 bg-orange-500/5 text-orange-300',
                        'teal' => 'border-teal-500/20 bg-teal-500/5 text-teal-300',
                    ];
                @endphp

                <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-3">
                    @foreach($metrics as $metric)
                        <div class="rounded-xl border p-4 {{ $metricStyles[$metric['color']] }}">
                            <p class="text-sm font-medium">{{ $metric['label'] }}</p>
                            <p class="text-3xl font-bold mt-2">{{ $metric['value'] }}</p>
                            <p class="text-xs text-slate-500 mt-2">
                                {{ $metric['description'] }}
                            </p>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Actor Changes --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">

                <div class="rounded-2xl border border-slate-700/70 bg-[#111c31] overflow-hidden">
                    <div class="px-5 py-4 border-b border-slate-700/70">
                        <h2 class="text-sm font-semibold text-emerald-300">Aktor Baru</h2>
                        <p class="text-xs text-slate-500 mt-1">ID aktor yang baru muncul.</p>
                    </div>

                    <div class="p-5">
                        @forelse($comparison['new_actor_ids'] as $actorId)
                            <span class="inline-flex rounded-lg bg-emerald-500/10 border border-emerald-500/20 text-emerald-300 text-xs px-3 py-2 mr-2 mb-2">
                                Aktor #{{ $actorId }}
                            </span>
                        @empty
                            <p class="text-sm text-slate-500">Tidak ada aktor baru.</p>
                        @endforelse
                    </div>
                </div>

                <div class="rounded-2xl border border-slate-700/70 bg-[#111c31] overflow-hidden">
                    <div class="px-5 py-4 border-b border-slate-700/70">
                        <h2 class="text-sm font-semibold text-red-300">Aktor Dihapus</h2>
                        <p class="text-xs text-slate-500 mt-1">ID aktor yang tidak ditemukan lagi.</p>
                    </div>

                    <div class="p-5">
                        @forelse($comparison['removed_actor_ids'] as $actorId)
                            <span class="inline-flex rounded-lg bg-red-500/10 border border-red-500/20 text-red-300 text-xs px-3 py-2 mr-2 mb-2">
                                Aktor #{{ $actorId }}
                            </span>
                        @empty
                            <p class="text-sm text-slate-500">Tidak ada aktor yang dihapus.</p>
                        @endforelse
                    </div>
                </div>

            </div>

            {{-- Relationship Changes --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">

                <div class="rounded-2xl border border-slate-700/70 bg-[#111c31] overflow-hidden">
                    <div class="px-5 py-4 border-b border-slate-700/70">
                        <h2 class="text-sm font-semibold text-cyan-300">Hubungan Baru</h2>
                        <p class="text-xs text-slate-500 mt-1">ID hubungan yang baru tercatat.</p>
                    </div>

                    <div class="p-5">
                        @forelse($comparison['new_relationship_ids'] as $relationshipId)
                            <span class="inline-flex rounded-lg bg-cyan-500/10 border border-cyan-500/20 text-cyan-300 text-xs px-3 py-2 mr-2 mb-2">
                                Hubungan #{{ $relationshipId }}
                            </span>
                        @empty
                            <p class="text-sm text-slate-500">Tidak ada hubungan baru.</p>
                        @endforelse
                    </div>
                </div>

                <div class="rounded-2xl border border-slate-700/70 bg-[#111c31] overflow-hidden">
                    <div class="px-5 py-4 border-b border-slate-700/70">
                        <h2 class="text-sm font-semibold text-orange-300">Hubungan Dihapus</h2>
                        <p class="text-xs text-slate-500 mt-1">ID hubungan yang tidak ditemukan lagi.</p>
                    </div>

                    <div class="p-5">
                        @forelse($comparison['removed_relationship_ids'] as $relationshipId)
                            <span class="inline-flex rounded-lg bg-orange-500/10 border border-orange-500/20 text-orange-300 text-xs px-3 py-2 mr-2 mb-2">
                                Hubungan #{{ $relationshipId }}
                            </span>
                        @empty
                            <p class="text-sm text-slate-500">Tidak ada hubungan yang dihapus.</p>
                        @endforelse
                    </div>
                </div>

            </div>

            {{-- Status Changes --}}
            <div class="rounded-2xl border border-slate-700/70 bg-[#111c31] overflow-hidden mb-6">
                <div class="px-5 py-5 border-b border-slate-700/70">
                    <h2 class="text-base font-semibold text-white">Perubahan Status Hubungan</h2>
                    <p class="text-xs text-slate-400 mt-1">
                        Hubungan yang memiliki status berbeda antara kedua snapshot.
                    </p>
                </div>

                @if(count($comparison['status_changes']) > 0)
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left">
                            <thead class="bg-[#0c1629] text-xs uppercase text-slate-400">
                                <tr>
                                    <th class="px-5 py-4">ID Hubungan</th>
                                    <th class="px-5 py-4">Status Sebelumnya</th>
                                    <th class="px-5 py-4">Status Terbaru</th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-slate-700/60">
                                @foreach($comparison['status_changes'] as $change)
                                    <tr class="hover:bg-slate-800/40 transition">
                                        <td class="px-5 py-4 text-slate-300">
                                            #{{ $change['relationship_id'] ?? $change['social_relationship_id'] ?? '-' }}
                                        </td>

                                        <td class="px-5 py-4">
                                            <span class="inline-flex rounded-lg bg-orange-500/10 border border-orange-500/20 text-orange-300 px-3 py-1.5 text-xs">
                                                {{ ucfirst($change['previous_status'] ?? '-') }}
                                            </span>
                                        </td>

                                        <td class="px-5 py-4">
                                            <span class="inline-flex rounded-lg bg-teal-500/10 border border-teal-500/20 text-teal-300 px-3 py-1.5 text-xs">
                                                {{ ucfirst($change['new_status'] ?? '-') }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="p-10 text-center">
                        <p class="text-sm text-slate-400">
                            Tidak ada perubahan status hubungan antara kedua snapshot.
                        </p>
                    </div>
                @endif
            </div>

        @elseif($snapshots->count() >= 2)
            {{-- Initial State --}}
            <div class="rounded-2xl border border-slate-700/70 bg-[#111c31] p-10 text-center">
                <div class="w-14 h-14 mx-auto rounded-2xl bg-teal-500/10 flex items-center justify-center text-2xl text-teal-400 mb-4">
                    ⇄
                </div>

                <h3 class="text-base font-semibold text-white">
                    Siap Membandingkan Jaringan
                </h3>

                <p class="text-sm text-slate-400 max-w-lg mx-auto mt-2">
                    Pilih dua snapshot di atas, kemudian klik tombol Bandingkan Snapshot
                    untuk melihat perubahan struktur jaringan sosial.
                </p>
            </div>
        @endif

        {{-- Footer --}}
        <div class="flex flex-col sm:flex-row justify-between gap-2 mt-6 text-xs text-slate-600">
            <span>Social Dynamics Intelligence System</span>
            <span>Historical Network Snapshot Module</span>
        </div>

    </div>
</div>
@endsection
