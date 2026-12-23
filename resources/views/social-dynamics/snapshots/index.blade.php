
@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-[#070d1d] text-slate-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

        {{-- Header --}}
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-8">
            <div>
                <p class="text-xs font-bold tracking-[0.2em] text-teal-400 uppercase mb-2">
                    Social Dynamics Intelligence
                </p>
                <h1 class="text-2xl md:text-3xl font-bold text-white">
                    Historical Network Snapshot
                </h1>
                <p class="text-sm text-slate-400 mt-2">
                    Pantau, simpan, dan bandingkan perkembangan jaringan sosial berdasarkan kondisi jaringan pada waktu tertentu.
                </p>
            </div>

            <a href="{{ route('social-dynamics.snapshots.create') }}"
               class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl bg-teal-500 hover:bg-teal-400 text-slate-950 font-semibold text-sm transition">
                <span>+</span> Buat Snapshot
            </a>
        </div>

        {{-- Breadcrumb --}}
        <div class="text-xs text-slate-500 mb-6">
            <a href="{{ route('social-dynamics.index') }}" class="hover:text-teal-400">Social Dynamics</a>
            <span class="mx-2">/</span>
            <span class="text-teal-400">Historical Snapshot</span>
        </div>

        {{-- Flash Message --}}
        @if(session('success'))
            <div class="mb-6 rounded-xl border border-teal-500/30 bg-teal-500/10 px-4 py-3 text-sm text-teal-300">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="mb-6 rounded-xl border border-red-500/30 bg-red-500/10 px-4 py-3 text-sm text-red-300">
                {{ session('error') }}
            </div>
        @endif

        {{-- Summary Cards --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-6">

            <div class="rounded-2xl border border-slate-700/70 bg-[#111c31] p-5">
                <div class="flex items-center justify-between">
                    <p class="text-sm text-slate-400">Total Snapshot</p>
                    <div class="w-10 h-10 rounded-xl bg-teal-500/10 flex items-center justify-center text-teal-400">
                        <span>▣</span>
                    </div>
                </div>
                <p class="text-3xl font-bold text-white mt-4">{{ $snapshots->count() }}</p>
                <p class="text-xs text-slate-500 mt-1">Snapshot tersimpan</p>
            </div>

            <div class="rounded-2xl border border-slate-700/70 bg-[#111c31] p-5">
                <div class="flex items-center justify-between">
                    <p class="text-sm text-slate-400">Total Data Aktor</p>
                    <div class="w-10 h-10 rounded-xl bg-teal-500/10 flex items-center justify-center text-teal-400">
                        <span>♟</span>
                    </div>
                </div>
                <p class="text-3xl font-bold text-teal-300 mt-4">
                    {{ $snapshots->sum('actors_count') }}
                </p>
                <p class="text-xs text-slate-500 mt-1">Akumulasi seluruh snapshot</p>
            </div>

            <div class="rounded-2xl border border-slate-700/70 bg-[#111c31] p-5">
                <div class="flex items-center justify-between">
                    <p class="text-sm text-slate-400">Total Hubungan</p>
                    <div class="w-10 h-10 rounded-xl bg-teal-500/10 flex items-center justify-center text-teal-400">
                        <span>↔</span>
                    </div>
                </div>
                <p class="text-3xl font-bold text-teal-300 mt-4">
                    {{ $snapshots->sum('relationships_count') }}
                </p>
                <p class="text-xs text-slate-500 mt-1">Akumulasi seluruh snapshot</p>
            </div>

            <div class="rounded-2xl border border-slate-700/70 bg-[#111c31] p-5">
                <div class="flex items-center justify-between">
                    <p class="text-sm text-slate-400">Snapshot Terakhir</p>
                    <div class="w-10 h-10 rounded-xl bg-teal-500/10 flex items-center justify-center text-teal-400">
                        <span>◷</span>
                    </div>
                </div>
                <p class="text-xl font-bold text-white mt-4">
                    {{ $snapshots->first()?->snapshot_date?->format('d M Y') ?? 'Belum tersedia' }}
                </p>
                <p class="text-xs text-slate-500 mt-1">Tanggal snapshot terbaru</p>
            </div>

        </div>

        {{-- Information --}}
        <div class="rounded-2xl border border-teal-500/20 bg-teal-500/5 p-5 mb-6">
            <div class="flex gap-3">
                <div class="w-9 h-9 shrink-0 rounded-lg bg-teal-500/10 flex items-center justify-center text-teal-400">
                    <span>ⓘ</span>
                </div>
                <div>
                    <h3 class="text-sm font-semibold text-teal-300 mb-1">
                        Tentang Historical Network Snapshot
                    </h3>
                    <p class="text-sm text-slate-400 leading-relaxed">
                        Snapshot menyimpan salinan kondisi aktor dan hubungan sosial pada tanggal tertentu.
                        Data ini dapat digunakan untuk membandingkan perkembangan jaringan, mendeteksi
                        hubungan baru, hubungan yang hilang, serta perubahan status hubungan.
                    </p>
                </div>
            </div>
        </div>

        {{-- Snapshot History --}}
        <div class="rounded-2xl border border-slate-700/70 bg-[#111c31] overflow-hidden">

            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 px-5 py-5 border-b border-slate-700/70">
                <div>
                    <h2 class="text-base font-semibold text-white">Riwayat Snapshot</h2>
                    <p class="text-xs text-slate-400 mt-1">
                        Daftar kondisi jaringan sosial yang telah disimpan.
                    </p>
                </div>

                <a href="{{ route('social-dynamics.snapshots.compare') }}"
                   class="inline-flex items-center justify-center gap-2 px-4 py-2 rounded-lg border border-slate-600 text-slate-300 hover:bg-slate-700/50 hover:text-white text-xs font-semibold transition">
                    ⇄ Bandingkan Snapshot
                </a>
            </div>

            @if($snapshots->isNotEmpty())
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="bg-[#0c1629] text-xs uppercase text-slate-400">
                            <tr>
                                <th class="px-5 py-4 font-semibold">Nama Snapshot</th>
                                <th class="px-5 py-4 font-semibold">Tanggal</th>
                                <th class="px-5 py-4 font-semibold text-center">Aktor</th>
                                <th class="px-5 py-4 font-semibold text-center">Hubungan</th>
                                <th class="px-5 py-4 font-semibold">Dibuat Oleh</th>
                                <th class="px-5 py-4 font-semibold text-center">Aksi</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-700/60">
                            @foreach($snapshots as $snapshot)
                                <tr class="hover:bg-slate-800/40 transition">
                                    <td class="px-5 py-4">
                                        <p class="font-semibold text-white">
                                            {{ $snapshot->name }}
                                        </p>
                                        <p class="text-xs text-slate-500 mt-1">
                                            ID Snapshot: #{{ $snapshot->id }}
                                        </p>
                                    </td>

                                    <td class="px-5 py-4">
                                        <p class="text-slate-300">
                                            {{ $snapshot->snapshot_date?->format('d M Y') ?? '-' }}
                                        </p>
                                        <p class="text-xs text-slate-500 mt-1">
                                            {{ $snapshot->captured_at?->format('H:i') ?? '-' }}
                                        </p>
                                    </td>

                                    <td class="px-5 py-4 text-center">
                                        <span class="inline-flex min-w-8 justify-center rounded-lg bg-teal-500/10 px-2 py-1 text-xs font-bold text-teal-300">
                                            {{ $snapshot->actors_count }}
                                        </span>
                                    </td>

                                    <td class="px-5 py-4 text-center">
                                        <span class="inline-flex min-w-8 justify-center rounded-lg bg-cyan-500/10 px-2 py-1 text-xs font-bold text-cyan-300">
                                            {{ $snapshot->relationships_count }}
                                        </span>
                                    </td>

                                    <td class="px-5 py-4 text-slate-400">
                                        {{ $snapshot->creator?->name ?? 'System' }}
                                    </td>

                                    <td class="px-5 py-4">
                                        <div class="flex items-center justify-center gap-2">
                                            <a href="{{ route('social-dynamics.snapshots.show', $snapshot->id) }}"
                                               class="rounded-lg border border-teal-500/30 bg-teal-500/10 px-3 py-2 text-xs font-semibold text-teal-300 hover:bg-teal-500/20 transition">
                                                Detail
                                            </a>

                                            <form action="{{ route('social-dynamics.snapshots.destroy', $snapshot->id) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('Yakin ingin menghapus snapshot ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="rounded-lg border border-red-500/30 bg-red-500/10 px-3 py-2 text-xs font-semibold text-red-300 hover:bg-red-500/20 transition">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="px-5 py-4 border-t border-slate-700/70">
                    <p class="text-xs text-slate-500">
                        Menampilkan {{ $snapshots->count() }} snapshot terbaru.
                    </p>
                </div>
            @else
                <div class="px-5 py-16 text-center">
                    <div class="w-16 h-16 mx-auto rounded-2xl bg-teal-500/10 flex items-center justify-center text-3xl text-teal-400 mb-4">
                        ▥
                    </div>
                    <h3 class="text-base font-semibold text-white">Belum Ada Snapshot</h3>
                    <p class="text-sm text-slate-400 max-w-md mx-auto mt-2">
                        Belum ada kondisi jaringan yang disimpan. Buat snapshot pertama
                        untuk mulai memantau perkembangan jaringan sosial.
                    </p>
                    <a href="{{ route('social-dynamics.snapshots.create') }}"
                       class="inline-flex mt-5 px-5 py-3 rounded-xl bg-teal-500 hover:bg-teal-400 text-slate-950 font-semibold text-sm transition">
                        Buat Snapshot Pertama
                    </a>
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
