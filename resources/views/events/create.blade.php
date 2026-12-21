<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold tracking-tight text-slate-900 dark:text-slate-100">
            {{ __('Catat Event Sosial') }}
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4">

            @if ($regions->isEmpty())
                <div class="rounded-2xl border border-amber-200 bg-amber-50 p-6 text-sm text-amber-800 dark:border-amber-500/30 dark:bg-amber-500/10 dark:text-amber-300">
                    Anda belum ditugaskan ke wilayah mana pun. Minta Spatial Temporal Analyst
                    untuk menugaskan Anda ke sebuah wilayah sebelum mencatat event.
                </div>
                <a href="{{ route('events.record.index') }}"
                   class="inline-block rounded-xl px-4 py-2.5 text-sm font-semibold text-slate-600 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800">
                    Kembali ke daftar
                </a>
            @else
                @include('events._form', [
                    'action' => route('events.record.store'),
                    'method' => 'POST',
                    'submitLabel' => 'Simpan event',
                ])
            @endif
        </div>
    </div>
</x-app-layout>
