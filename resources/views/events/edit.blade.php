<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold tracking-tight text-slate-900 dark:text-slate-100">
            {{ __('Ubah Event Sosial') }}
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4">

            @if ($event->status === \App\Models\Event::STATUS_REJECTED)
                <div class="rounded-2xl border border-red-200 bg-red-50 p-4 text-sm text-red-800 dark:border-red-500/30 dark:bg-red-500/10 dark:text-red-300">
                    <p class="font-semibold">Event ini ditolak analyst.</p>
                    @if ($event->rejection_reason)
                        <p class="mt-1">Alasan: {{ $event->rejection_reason }}</p>
                    @endif
                    <p class="mt-1">Setelah Anda menyimpan perbaikan, event akan diajukan ulang untuk verifikasi.</p>
                </div>
            @endif

            @include('events._form', [
                'action' => route('events.record.update', $event),
                'method' => 'PUT',
                'submitLabel' => 'Simpan perubahan',
                'event' => $event,
            ])
        </div>
    </div>
</x-app-layout>
