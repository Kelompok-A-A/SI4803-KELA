
@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-[#070d1d] text-slate-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

        {{-- Header --}}
        <div class="mb-6">
            <a href="{{ route('social-dynamics.snapshots.index') }}"
               class="inline-flex items-center gap-2 text-sm text-slate-400 hover:text-teal-400 transition mb-6">
                ← Kembali ke Snapshot Jaringan
            </a>

            <p class="text-xs font-bold tracking-[0.2em] text-teal-400 uppercase mb-2">
                Social Dynamics Intelligence
            </p>

            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div>
                    <h1 class="text-2xl md:text-3xl font-bold text-white">
                        Detail Snapshot Jaringan
                    </h1>
                    <p class="text-sm text-slate-400 mt-2">
                        Informasi lengkap kondisi jaringan sosial yang telah diarsipkan.
                    </p>
                </div>

                <a href="{{ route('social-dynamics.snapshots.compare') }}"
                   class="inline-flex items-center justify-center gap-2 rounded-xl border border-teal-500/30 bg-teal-500/10 px-5 py-3 text-sm font-semibold text-teal-300 hover:bg-teal-500/20 transition">
                    ⇄ Bandingkan Snapshot
                </a>
            </div>
        </div>

        {{-- Snapshot Information --}}
        <div class="rounded-2xl border border-slate-700/70 bg-[#111c31] overflow-hidden mb-6">
            <div class="border-b border-slate-700/70 px-5 py-5">
                <h2 class="text-base font-semibold text-white">Informasi Snapshot</h2>
                <p class="text-xs text-slate-400 mt-1">Identitas dan waktu penyimpanan snapshot.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5 p-5">
                <div>
                    <p class="text-xs text-slate-500 mb-2">Nama Snapshot</p>
                    <p class="font-semibold text-white">{{ $snapshot->name }}</p>
                </div>

                <div>
                    <p class="text-xs text-slate-500 mb-2">Tanggal Snapshot</p>
                    <p class="font-semibold text-white">
                        {{ $snapshot->snapshot_date?->format('d M Y') ?? '-' }}
                    </p>
                </div>

                <div>
                    <p class="text-xs text-slate-500 mb-2">Waktu Dibuat</p>
                    <p class="font-semibold text-white">
                        {{ $snapshot->captured_at?->format('d M Y H:i') ?? '-' }}
                    </p>
                </div>

                <div>
                    <p class="text-xs text-slate-500 mb-2">Dibuat Oleh</p>
                    <p class="font-semibold text-white">
                        {{ $snapshot->creator?->name ?? 'System' }}
                    </p>
                </div>
            </div>

            @if($snapshot->notes)
                <div class="mx-5 mb-5 rounded-xl border border-slate-700 bg-[#0b1426] p-4">
                    <p class="text-xs font-semibold text-teal-300 mb-2">Catatan</p>
                    <p class="text-sm text-slate-300 leading-relaxed">{{ $snapshot->notes }}</p>
                </div>
            @endif
        </div>

        {{-- Summary --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-4 mb-6">

            <div class="rounded-2xl border border-slate-700/70 bg-[#111c31] p-5">
                <p class="text-sm text-slate-400">Total Aktor</p>
                <p class="text-3xl font-bold text-teal-300 mt-3">
                    {{ $snapshot->actors->count() }}
                </p>
                <p class="text-xs text-slate-500 mt-1">Aktor dalam snapshot</p>
            </div>

            <div class="rounded-2xl border border-slate-700/70 bg-[#111c31] p-5">
                <p class="text-sm text-slate-400">Total Hubungan</p>
                <p class="text-3xl font-bold text-teal-300 mt-3">
                    {{ $snapshot->relationships->count() }}
                </p>
                <p class="text-xs text-slate-500 mt-1">Hubungan dalam snapshot</p>
            </div>

            <div class="rounded-2xl border border-slate-700/70 bg-[#111c31] p-5">
                <p class="text-sm text-slate-400">Status Hubungan</p>
                <p class="text-3xl font-bold text-teal-300 mt-3">
                    {{ $statusSummary->count() }}
                </p>
                <p class="text-xs text-slate-500 mt-1">Kategori status yang tercatat</p>
            </div>

        </div>

        {{-- Status Summary --}}
        <div class="rounded-2xl border border-slate-700/70 bg-[#111c31] p-5 mb-6">
            <h2 class="text-base font-semibold text-white">Distribusi Status Hubungan</h2>
            <p class="text-xs text-slate-400 mt-1 mb-5">
                Ringkasan kondisi hubungan sosial dalam snapshot ini.
            </p>

            @php
                $statusStyles = [
                    'konflik' => 'bg-red-500/10 text-red-300 border-red-500/20',
                    'tegang' => 'bg-orange-500/10 text-orange-300 border-orange-500/20',
                    'netral' => 'bg-slate-500/10 text-slate-300 border-slate-500/20',
                    'membaik' => 'bg-cyan-500/10 text-cyan-300 border-cyan-500/20',
                    'kolaboratif' => 'bg-teal-500/10 text-teal-300 border-teal-500/20',
                    'harmonis' => 'bg-emerald-500/10 text-emerald-300 border-emerald-500/20',
                ];
            @endphp

            @if($statusSummary->isNotEmpty())
                <div class="grid grid-cols-2 sm:grid-cols-3 xl:grid-cols-6 gap-3">
                    @foreach($statusSummary as $status => $count)
                        <div class="rounded-xl border p-4 {{ $statusStyles[$status] ?? 'border-slate-700 bg-slate-800/50 text-slate-300' }}">
                            <p class="text-xs font-semibold uppercase tracking-wide">
                                {{ ucfirst($status) }}
                            </p>
                            <p class="text-2xl font-bold mt-2">{{ $count }}</p>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-sm text-slate-500">Belum ada data status hubungan.</p>
            @endif
        </div>

        {{-- Actor List --}}
        <div class="rounded-2xl border border-slate-700/70 bg-[#111c31] overflow-hidden mb-6">
            <div class="px-5 py-5 border-b border-slate-700/70">
                <h2 class="text-base font-semibold text-white">Daftar Aktor Snapshot</h2>
                <p class="text-xs text-slate-400 mt-1">
                    Aktor yang tercatat pada saat snapshot dibuat.
                </p>
            </div>

            @if($snapshot->actors->isNotEmpty())
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="bg-[#0c1629] text-xs uppercase text-slate-400">
                            <tr>
                                <th class="px-5 py-4">ID Aktor</th>
                                <th class="px-5 py-4">Nama Aktor</th>
                                <th class="px-5 py-4">Jenis Aktor</th>
                                <th class="px-5 py-4">Kategori</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-700/60">
                            @foreach($snapshot->actors as $item)
                                <tr class="hover:bg-slate-800/40 transition">
                                    <td class="px-5 py-4 text-slate-400">
                                        #{{ $item->social_actor_id }}
                                    </td>
                                    <td class="px-5 py-4 font-medium text-white">
                                        {{ $item->actor?->name ?? 'Aktor tidak tersedia' }}
                                    </td>
                                    <td class="px-5 py-4 text-slate-300">
                                        {{ $item->actor?->actor_type ?? '-' }}
                                    </td>
                                    <td class="px-5 py-4 text-slate-300">
                                        {{ $item->actor?->category ?? '-' }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="p-10 text-center text-sm text-slate-500">
                    Tidak ada data aktor dalam snapshot ini.
                </div>
            @endif
        </div>

        {{-- Relationship List --}}
        <div class="rounded-2xl border border-slate-700/70 bg-[#111c31] overflow-hidden">
            <div class="px-5 py-5 border-b border-slate-700/70">
                <h2 class="text-base font-semibold text-white">Daftar Hubungan Snapshot</h2>
                <p class="text-xs text-slate-400 mt-1">
                    Hubungan sosial yang tersimpan dalam arsip snapshot.
                </p>
            </div>

            @if($snapshot->relationships->isNotEmpty())
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="bg-[#0c1629] text-xs uppercase text-slate-400">
                            <tr>
                                <th class="px-5 py-4">ID Hubungan</th>
                                <th class="px-5 py-4">Aktor Sumber</th>
                                <th class="px-5 py-4">Aktor Tujuan</th>
                                <th class="px-5 py-4">Jenis Hubungan</th>
                                <th class="px-5 py-4">Status</th>
                                <th class="px-5 py-4">Periode</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-700/60">
                            @foreach($snapshot->relationships as $relationship)
                                @php
                                    $statusClass = $statusStyles[$relationship->current_status]
                                        ?? 'bg-slate-500/10 text-slate-300 border-slate-500/20';
                                @endphp

                                <tr class="hover:bg-slate-800/40 transition">
                                    <td class="px-5 py-4 text-slate-400">
                                        #{{ $relationship->social_relationship_id }}
                                    </td>

                                    <td class="px-5 py-4 text-white">
                                        {{ $relationship->sourceActor?->name ?? 'Aktor #' . $relationship->source_actor_id }}
                                    </td>

                                    <td class="px-5 py-4 text-white">
                                        {{ $relationship->targetActor?->name ?? 'Aktor #' . $relationship->target_actor_id }}
                                    </td>

                                    <td class="px-5 py-4 text-slate-300">
                                        {{ $relationship->relationship_type }}
                                    </td>

                                    <td class="px-5 py-4">
                                        <span class="inline-flex rounded-lg border px-2.5 py-1 text-xs font-semibold {{ $statusClass }}">
                                            {{ ucfirst($relationship->current_status) }}
                                        </span>
                                    </td>

                                    <td class="px-5 py-4 text-xs text-slate-400">
                                        {{ $relationship->started_at?->format('d M Y') ?? '-' }}
                                        <span class="mx-1">s/d</span>
                                        {{ $relationship->ended_at?->format('d M Y') ?? 'Sekarang' }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="p-10 text-center text-sm text-slate-500">
                    Tidak ada data hubungan dalam snapshot ini.
                </div>
            @endif
        </div>

        {{-- Footer --}}
        <div class="flex flex-col sm:flex-row justify-between gap-2 mt-6 text-xs text-slate-600">
            <span>Social Dynamics Intelligence System</span>
            <span>Historical Network Snapshot Module</span>
        </div>

    </div>
</div>
@endsection
