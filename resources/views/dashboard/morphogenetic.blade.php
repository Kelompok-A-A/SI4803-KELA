<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-1 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-sm font-semibold text-emerald-600 dark:text-emerald-400">SIGUPM · Community Leader</p>
                <h2 class="text-xl font-bold tracking-tight text-slate-900 dark:text-white">Analisis Perubahan Sosial — Morphogenetic Approach</h2>
            </div>
            <a href="{{ route('leader.dashboard') }}" class="text-sm font-semibold text-emerald-700 hover:text-emerald-800 dark:text-emerald-300">
                ← Kembali ke Dashboard
            </a>
        </div>
    </x-slot>

    <main class="min-h-screen bg-slate-50 py-8 dark:bg-slate-950">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">

            <section class="rounded-3xl bg-gradient-to-r from-slate-900 to-emerald-900 p-6 text-white shadow-sm sm:p-8">
                <p class="text-xs font-bold uppercase tracking-[0.2em] text-emerald-300">Morphogenetic Approach · T1 — T2 — T3</p>
                <h1 class="mt-3 text-2xl font-bold sm:text-3xl">Memahami proses perubahan struktur sosial</h1>
                <p class="mt-3 max-w-3xl text-sm leading-6 text-slate-300">
                    Lihat kondisi struktur sosial pada awal periode, interaksi yang berlangsung,
                    dan perubahan struktur yang tercatat pada akhir periode.
                </p>
            </section>

            <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                <form method="GET" action="{{ route('leader.morphogenetic') }}" class="grid gap-4 sm:grid-cols-3 sm:items-end">
                    <div>
                        <label for="start_date" class="mb-1 block text-sm font-semibold text-slate-700 dark:text-slate-300">Tanggal awal</label>
                        <input id="start_date" name="start_date" type="date" value="{{ $startDate->toDateString() }}" required
                               class="w-full rounded-xl border-slate-300 text-sm dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                    </div>
                    <div>
                        <label for="end_date" class="mb-1 block text-sm font-semibold text-slate-700 dark:text-slate-300">Tanggal akhir</label>
                        <input id="end_date" name="end_date" type="date" value="{{ $endDate->toDateString() }}" required
                               class="w-full rounded-xl border-slate-300 text-sm dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                    </div>
                    <button type="submit" class="rounded-xl bg-emerald-700 px-5 py-3 text-sm font-semibold text-white transition hover:bg-emerald-800">
                        Analisis Periode
                    </button>
                </form>
                @if ($errors->any())
                    <div class="mt-3 rounded-xl bg-rose-50 p-3 text-sm text-rose-700 dark:bg-rose-950/40 dark:text-rose-300">
                        @foreach ($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif
                <p class="mt-3 text-xs text-slate-500 dark:text-slate-400">
                    Periode analisis: {{ $startDate->translatedFormat('d M Y') }} – {{ $endDate->translatedFormat('d M Y') }}.
                    Event yang dihitung hanya event berstatus disetujui.
                </p>
            </section>

            <section class="grid gap-4 lg:grid-cols-3">
                <article class="rounded-2xl border border-sky-200 bg-white p-5 shadow-sm dark:border-sky-900 dark:bg-slate-900">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold uppercase tracking-wider text-sky-700 dark:text-sky-300">T1 · Structural Conditioning</span>
                        <span class="rounded-lg bg-sky-100 px-2 py-1 text-xs font-bold text-sky-700 dark:bg-sky-900/50 dark:text-sky-300">Kondisi awal</span>
                    </div>
                    <h3 class="mt-4 text-3xl font-bold text-slate-900 dark:text-white">{{ number_format($actorsAtStart) }}</h3>
                    <p class="text-sm text-slate-500 dark:text-slate-400">Aktor sosial terdaftar pada awal periode</p>
                    <div class="mt-4 border-t border-slate-100 pt-4 dark:border-slate-800">
                        <p class="text-2xl font-bold text-slate-900 dark:text-white">{{ number_format($relationshipsAtStart) }}</p>
                        <p class="text-xs text-slate-500 dark:text-slate-400">Hubungan aktif pada awal periode</p>
                    </div>
                </article>

                <article class="rounded-2xl border border-amber-200 bg-white p-5 shadow-sm dark:border-amber-900 dark:bg-slate-900">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold uppercase tracking-wider text-amber-700 dark:text-amber-300">T2 · Social Interaction</span>
                        <span class="rounded-lg bg-amber-100 px-2 py-1 text-xs font-bold text-amber-700 dark:bg-amber-900/50 dark:text-amber-300">Interaksi</span>
                    </div>
                    <h3 class="mt-4 text-3xl font-bold text-slate-900 dark:text-white">{{ number_format($eventsInPeriod) }}</h3>
                    <p class="text-sm text-slate-500 dark:text-slate-400">Event tervalidasi pada periode</p>
                    <div class="mt-4 grid grid-cols-2 gap-3 border-t border-slate-100 pt-4 dark:border-slate-800">
                        <div>
                            <p class="text-2xl font-bold text-slate-900 dark:text-white">{{ number_format($newRelationships) }}</p>
                            <p class="text-xs text-slate-500 dark:text-slate-400">Hubungan baru</p>
                        </div>
                        <div>
                            <p class="text-2xl font-bold text-slate-900 dark:text-white">{{ number_format($endedRelationships) }}</p>
                            <p class="text-xs text-slate-500 dark:text-slate-400">Hubungan berakhir</p>
                        </div>
                    </div>
                </article>

                <article class="rounded-2xl border border-emerald-200 bg-white p-5 shadow-sm dark:border-emerald-900 dark:bg-slate-900">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold uppercase tracking-wider text-emerald-700 dark:text-emerald-300">T3 · Structural Elaboration</span>
                        <span class="rounded-lg bg-emerald-100 px-2 py-1 text-xs font-bold text-emerald-700 dark:bg-emerald-900/50 dark:text-emerald-300">Perubahan</span>
                    </div>
                    <h3 class="mt-4 text-3xl font-bold text-slate-900 dark:text-white">{{ number_format($actorsAtEnd) }}</h3>
                    <p class="text-sm text-slate-500 dark:text-slate-400">Aktor sosial pada akhir periode</p>
                    <div class="mt-4 grid grid-cols-2 gap-3 border-t border-slate-100 pt-4 dark:border-slate-800">
                        <div>
                            <p class="text-2xl font-bold {{ $netActorChange >= 0 ? 'text-emerald-600' : 'text-rose-600' }}">
                                {{ $netActorChange > 0 ? '+' : '' }}{{ number_format($netActorChange) }}
                            </p>
                            <p class="text-xs text-slate-500 dark:text-slate-400">Perubahan aktor</p>
                        </div>
                        <div>
                            <p class="text-2xl font-bold {{ $netRelationshipChange >= 0 ? 'text-emerald-600' : 'text-rose-600' }}">
                                {{ $netRelationshipChange > 0 ? '+' : '' }}{{ number_format($netRelationshipChange) }}
                            </p>
                            <p class="text-xs text-slate-500 dark:text-slate-400">Perubahan hubungan</p>
                        </div>
                    </div>
                </article>
            </section>

            <section class="grid gap-6 lg:grid-cols-2">
                <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                    <h3 class="font-bold text-slate-900 dark:text-white">T1 · Kondisi struktur sosial awal</h3>
                    <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Komposisi aktor pada awal periode berdasarkan jenis dan kategori.</p>

                    <h4 class="mb-3 mt-5 text-sm font-semibold text-slate-700 dark:text-slate-300">Jenis aktor</h4>
                    <div class="space-y-3">
                        @forelse ($actorTypesAtStart as $item)
                            <div class="flex items-center justify-between gap-3 text-sm">
                                <span class="capitalize text-slate-600 dark:text-slate-300">{{ $item->actor_type }}</span>
                                <span class="font-bold text-slate-900 dark:text-white">{{ number_format($item->total) }}</span>
                            </div>
                        @empty
                            <p class="text-sm text-slate-500">Belum ada aktor pada awal periode.</p>
                        @endforelse
                    </div>

                    <h4 class="mb-3 mt-6 border-t border-slate-100 pt-4 text-sm font-semibold text-slate-700 dark:border-slate-800 dark:text-slate-300">Kategori sosial</h4>
                    <div class="space-y-3">
                        @forelse ($actorCategoriesAtStart as $item)
                            <div class="flex items-center justify-between gap-3 text-sm">
                                <span class="text-slate-600 dark:text-slate-300">{{ $item->category }}</span>
                                <span class="font-bold text-slate-900 dark:text-white">{{ number_format($item->total) }}</span>
                            </div>
                        @empty
                            <p class="text-sm text-slate-500">Belum ada kategori sosial.</p>
                        @endforelse
                    </div>
                </article>

                <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                    <h3 class="font-bold text-slate-900 dark:text-white">T2 · Pola interaksi selama periode</h3>
                    <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Event dan keterlibatan aktor sosial pada kegiatan yang telah disetujui.</p>

                    <div class="mt-5 grid grid-cols-2 gap-3">
                        <div class="rounded-xl bg-amber-50 p-4 dark:bg-amber-950/30">
                            <p class="text-2xl font-bold text-amber-800 dark:text-amber-300">{{ number_format($eventActorsInPeriod) }}</p>
                            <p class="mt-1 text-xs text-amber-700 dark:text-amber-400">Aktor unik pada event</p>
                        </div>
                        <div class="rounded-xl bg-slate-50 p-4 dark:bg-slate-800">
                            <p class="text-2xl font-bold text-slate-900 dark:text-white">{{ number_format($newActorsInPeriod) }}</p>
                            <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Aktor baru terdaftar</p>
                        </div>
                    </div>

                    <h4 class="mb-3 mt-6 text-sm font-semibold text-slate-700 dark:text-slate-300">Jenis hubungan baru</h4>
                    <div class="space-y-3">
                        @forelse ($interactionTypes as $item)
                            <div class="flex items-center justify-between gap-3 text-sm">
                                <span class="capitalize text-slate-600 dark:text-slate-300">{{ str_replace('_', ' ', $item->relationship_type) }}</span>
                                <span class="font-bold text-slate-900 dark:text-white">{{ number_format($item->total) }}</span>
                            </div>
                        @empty
                            <p class="text-sm text-slate-500 dark:text-slate-400">Belum ada hubungan baru yang dicatat pada periode ini.</p>
                        @endforelse
                    </div>
                </article>
            </section>

            <section class="grid gap-6 lg:grid-cols-2">
                <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                    <h3 class="font-bold text-slate-900 dark:text-white">T3 · Perbandingan struktur sosial</h3>
                    <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Snapshot awal dan akhir periode berdasarkan data aktor dan relasi.</p>

                    <div class="mt-6 space-y-5">
                        <div>
                            <div class="mb-2 flex justify-between text-sm">
                                <span class="text-slate-600 dark:text-slate-300">Aktor sosial</span>
                                <span class="font-semibold text-slate-900 dark:text-white">{{ $actorsAtStart }} → {{ $actorsAtEnd }}</span>
                            </div>
                            <div class="grid grid-cols-2 gap-2">
                                <div class="h-3 rounded-full bg-sky-200 dark:bg-sky-950"><div class="h-3 rounded-full bg-sky-500" style="width: {{ $actorsAtEnd > 0 ? min(100, ($actorsAtStart / max($actorsAtStart, $actorsAtEnd)) * 100) : 0 }}%"></div></div>
                                <div class="h-3 rounded-full bg-emerald-200 dark:bg-emerald-950"><div class="h-3 rounded-full bg-emerald-500" style="width: {{ $actorsAtEnd > 0 ? min(100, ($actorsAtEnd / max($actorsAtStart, $actorsAtEnd)) * 100) : 0 }}%"></div></div>
                            </div>
                        </div>
                        <div>
                            <div class="mb-2 flex justify-between text-sm">
                                <span class="text-slate-600 dark:text-slate-300">Hubungan aktif</span>
                                <span class="font-semibold text-slate-900 dark:text-white">{{ $relationshipsAtStart }} → {{ $relationshipsAtEnd }}</span>
                            </div>
                            <div class="grid grid-cols-2 gap-2">
                                <div class="h-3 rounded-full bg-sky-200 dark:bg-sky-950"><div class="h-3 rounded-full bg-sky-500" style="width: {{ $relationshipsAtEnd > 0 || $relationshipsAtStart > 0 ? min(100, ($relationshipsAtStart / max(1, $relationshipsAtStart, $relationshipsAtEnd)) * 100) : 0 }}%"></div></div>
                                <div class="h-3 rounded-full bg-emerald-200 dark:bg-emerald-950"><div class="h-3 rounded-full bg-emerald-500" style="width: {{ $relationshipsAtEnd > 0 || $relationshipsAtStart > 0 ? min(100, ($relationshipsAtEnd / max(1, $relationshipsAtStart, $relationshipsAtEnd)) * 100) : 0 }}%"></div></div>
                            </div>
                        </div>
                    </div>
                    <div class="mt-5 flex flex-wrap gap-4 text-xs text-slate-500 dark:text-slate-400">
                        <span><span class="mr-1 inline-block h-2.5 w-2.5 rounded-full bg-sky-500"></span>Awal periode</span>
                        <span><span class="mr-1 inline-block h-2.5 w-2.5 rounded-full bg-emerald-500"></span>Akhir periode</span>
                    </div>
                </article>

                <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                    <h3 class="font-bold text-slate-900 dark:text-white">Aktor dengan koneksi terbanyak</h3>
                    <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Lima aktor dengan jumlah hubungan aktif tertinggi pada akhir periode.</p>
                    <div class="mt-5 space-y-3">
                        @forelse ($mostConnectedActors as $actor)
                            <div class="flex items-center justify-between gap-3 rounded-xl bg-slate-50 p-3 dark:bg-slate-800">
                                <div class="min-w-0">
                                    <p class="truncate text-sm font-semibold text-slate-900 dark:text-white">{{ $actor['name'] }}</p>
                                    <p class="text-xs capitalize text-slate-500 dark:text-slate-400">{{ $actor['actor_type'] }} · {{ $actor['category'] }}</p>
                                </div>
                                <span class="shrink-0 rounded-lg bg-emerald-100 px-3 py-1 text-sm font-bold text-emerald-800 dark:bg-emerald-900/50 dark:text-emerald-300">{{ $actor['connections'] }} relasi</span>
                            </div>
                        @empty
                            <p class="rounded-xl bg-slate-50 p-4 text-sm text-slate-500 dark:bg-slate-800 dark:text-slate-400">Belum ada hubungan aktif yang tercatat.</p>
                        @endforelse
                    </div>
                </article>
            </section>

            <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                <p class="text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">Ringkasan interpretasi data</p>
                <h3 class="mt-2 text-xl font-bold text-slate-900 dark:text-white">{{ $structuralInterpretation['title'] }}</h3>
                <p class="mt-2 text-sm leading-6 text-slate-600 dark:text-slate-300">{{ $structuralInterpretation['description'] }}</p>
                <p class="mt-4 rounded-xl bg-slate-50 p-3 text-xs leading-5 text-slate-500 dark:bg-slate-800 dark:text-slate-400">
                    Catatan metodologis: T1, T2, dan T3 pada halaman ini merupakan ringkasan operasional berdasarkan waktu pendaftaran aktor,
                    periode hubungan antaraktor, dan event tervalidasi. Interpretasi menunjukkan pola pada data yang tercatat,
                    bukan kesimpulan kausal otomatis. Penilaian substantif tetap memerlukan konteks sosial dari analis.
                </p>
            </section>
        </div>
    </main>
</x-app-layout>
