
@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-slate-950 text-slate-100 px-4 py-8">
    <div class="max-w-3xl mx-auto">

        <a href="{{ route('social-dynamics.snapshots.index') }}"
           class="inline-flex items-center gap-2 text-sm text-slate-400 hover:text-teal-300 mb-6 transition">
            <span>&larr;</span> Kembali ke Snapshot Jaringan
        </a>

        <div class="mb-6">
            <p class="text-xs font-semibold uppercase tracking-widest text-teal-400 mb-2">
                Social Dynamics Intelligence
            </p>
            <h1 class="text-2xl md:text-3xl font-bold text-white">
                Buat Snapshot Jaringan
            </h1>
            <p class="text-sm text-slate-400 mt-2">
                Simpan kondisi jaringan sosial sebagai arsip untuk analisis dan perbandingan.
            </p>
        </div>

        @if ($errors->any())
            <div class="mb-5 rounded-xl border border-red-500/30 bg-red-500/10 p-4 text-sm text-red-300">
                <p class="font-semibold mb-2">Terdapat kesalahan input:</p>
                <ul class="list-disc pl-5 space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="rounded-2xl border border-slate-700 bg-slate-900 shadow-xl shadow-black/20 overflow-hidden">
            <div class="border-b border-slate-700 px-6 py-5">
                <h2 class="font-semibold text-white">Informasi Snapshot</h2>
                <p class="text-sm text-slate-400 mt-1">
                    Lengkapi informasi snapshot yang akan disimpan.
                </p>
            </div>

            <form action="{{ route('social-dynamics.snapshots.store') }}"
                  method="POST"
                  class="p-6 space-y-6">
                @csrf

                <div>
                    <label for="name" class="block text-sm font-medium text-slate-200 mb-2">
                        Nama Snapshot <span class="text-red-400">*</span>
                    </label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name') }}"
                        required
                        maxlength="255"
                        placeholder="Contoh: Snapshot Jaringan Desember 2026"
                        class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-3 text-sm text-white placeholder-slate-500 focus:border-teal-400 focus:ring-2 focus:ring-teal-400/20 outline-none"
                    >
                    @error('name')
                        <p class="text-sm text-red-400 mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="snapshot_date" class="block text-sm font-medium text-slate-200 mb-2">
                        Tanggal Snapshot
                    </label>
                    <input
                        type="date"
                        id="snapshot_date"
                        name="snapshot_date"
                        value="{{ old('snapshot_date') }}"
                        class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-3 text-sm text-white focus:border-teal-400 focus:ring-2 focus:ring-teal-400/20 outline-none [color-scheme:dark]"
                    >
                    <p class="text-xs text-slate-500 mt-2">
                        Jika dikosongkan, sistem menggunakan tanggal saat snapshot dibuat.
                    </p>
                    @error('snapshot_date')
                        <p class="text-sm text-red-400 mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="notes" class="block text-sm font-medium text-slate-200 mb-2">
                        Catatan
                    </label>
                    <textarea
                        id="notes"
                        name="notes"
                        rows="4"
                        maxlength="5000"
                        placeholder="Tambahkan keterangan mengenai snapshot jaringan ini..."
                        class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-3 text-sm text-white placeholder-slate-500 focus:border-teal-400 focus:ring-2 focus:ring-teal-400/20 outline-none resize-y"
                    >{{ old('notes') }}</textarea>
                    @error('notes')
                        <p class="text-sm text-red-400 mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <div class="rounded-xl border border-teal-500/20 bg-teal-500/5 p-4">
                    <div class="flex items-start gap-3">
                        <span class="text-teal-400 text-lg">ⓘ</span>
                        <div>
                            <p class="text-sm font-semibold text-teal-300">
                                Informasi Snapshot
                            </p>
                            <p class="text-xs leading-relaxed text-slate-400 mt-1">
                                Sistem akan menyimpan salinan data aktor dan hubungan sosial
                                yang tercatat pada jaringan. Snapshot dapat digunakan untuk
                                membandingkan perubahan jaringan pada waktu yang berbeda.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="flex flex-col-reverse sm:flex-row justify-end gap-3 pt-2">
                    <a href="{{ route('social-dynamics.snapshots.index') }}"
                       class="inline-flex justify-center items-center rounded-xl border border-slate-600 px-5 py-3 text-sm font-medium text-slate-300 hover:bg-slate-800 transition">
                        Batal
                    </a>

                    <button type="submit"
                            class="inline-flex justify-center items-center rounded-xl bg-teal-500 px-5 py-3 text-sm font-semibold text-slate-950 hover:bg-teal-400 transition shadow-lg shadow-teal-500/10">
                        Simpan Snapshot
                    </button>
                </div>
            </form>
        </div>

        <div class="flex justify-between text-xs text-slate-600 mt-6">
            <span>Social Dynamics Intelligence System</span>
            <span>Historical Network Snapshot Module</span>
        </div>
    </div>
</div>
@endsection
