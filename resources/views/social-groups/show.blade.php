<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold tracking-tight text-slate-900 dark:text-slate-100">
            Profil Kelompok Sosial
        </h2>
    </x-slot>

<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

    <div class="mb-6">
        <a href="{{ route('social-groups.index') }}"
           class="text-sm text-teal-700 hover:underline">
            ← Kembali ke daftar kelompok
        </a>

        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mt-3">
            <div>
                <h1 class="text-2xl font-bold text-slate-900 dark:text-white">
                    Detail Kelompok Sosial
                </h1>
                <p class="text-sm text-slate-500 mt-1">
                    Informasi lengkap profil kelompok sosial.
                </p>
            </div>

            <a href="{{ route('social-groups.edit', $socialGroup) }}"
               class="inline-flex justify-center px-4 py-2 rounded-lg bg-teal-800 text-white hover:bg-teal-700">
                Edit Profil
            </a>
        </div>
    </div>

    <div class="bg-white dark:bg-slate-900 rounded-xl shadow-sm border border-slate-200 dark:border-slate-700 p-6">

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <p class="text-sm text-slate-500 mb-1">Nama Kelompok</p>
                <p class="font-semibold text-slate-900 dark:text-white">
                    {{ $socialGroup->name }}
                </p>
            </div>

            <div>
                <p class="text-sm text-slate-500 mb-1">Jenis Kelompok</p>
                <p class="font-semibold text-slate-900 dark:text-white">
                    {{ $socialGroup->group_type }}
                </p>
            </div>

            <div class="md:col-span-2">
                <p class="text-sm text-slate-500 mb-1">Deskripsi</p>
                <p class="text-slate-700 dark:text-slate-200 whitespace-pre-line">
                    {{ $socialGroup->description ?: 'Belum ada deskripsi.' }}
                </p>
            </div>

            <div class="md:col-span-2">
                <p class="text-sm text-slate-500 mb-1">Alamat / Wilayah</p>
                <p class="text-slate-700 dark:text-slate-200 whitespace-pre-line">
                    {{ $socialGroup->address ?: 'Belum ada alamat.' }}
                </p>
            </div>
        </div>

        <div class="border-t border-slate-200 dark:border-slate-700 mt-7 pt-6">
            <h2 class="font-semibold text-lg text-slate-900 dark:text-white mb-3">
                Event yang Melibatkan Kelompok
            </h2>

            @forelse($socialGroup->events as $event)
                <div class="border border-slate-200 dark:border-slate-700 rounded-lg p-4 mb-3">
                    <p class="font-medium text-slate-900 dark:text-white">
                        {{ $event->title }}
                    </p>
                    <p class="text-sm text-slate-500 mt-1">
                        {{ $event->occurred_at?->timezone('Asia/Jakarta')->format('d M Y H:i') ?? 'Tanggal belum tersedia' }}
                    </p>
                    <p class="text-sm text-slate-500 mt-1">
                        Status: {{ $event->statusLabel() }}
                    </p>
                </div>
            @empty
                <p class="text-sm text-slate-500">
                    Belum ada event yang melibatkan kelompok ini.
                </p>
            @endforelse
        </div>
    </div>
</div>

</x-app-layout>