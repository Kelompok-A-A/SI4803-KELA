<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <h2 class="text-xl font-semibold tracking-tight text-slate-900 dark:text-slate-100">
                {{ __('Tinjau Event') }}
            </h2>
            <a href="{{ route('events.verification.index') }}"
               class="text-sm font-medium text-teal-700 hover:underline focus:outline-none focus-visible:ring-2 focus-visible:ring-teal-600 dark:text-teal-400">
                &larr; Kembali ke daftar
            </a>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4">
            <x-auth-session-status :status="session('status')" />

            @if (session('error'))
                <div class="rounded-xl bg-red-50 px-4 py-3 text-sm font-medium text-red-800 dark:bg-red-500/10 dark:text-red-300">
                    {{ session('error') }}
                </div>
            @endif

            <div class="space-y-5 rounded-2xl border border-slate-200 bg-white p-6 dark:border-slate-800 dark:bg-slate-900 sm:p-8">
                <div>
                    <h3 class="text-xl font-bold tracking-tight text-slate-900 dark:text-slate-100">{{ $event->title }}</h3>
                    <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Status: {{ $event->statusLabel() }}</p>
                </div>

                <dl class="grid grid-cols-1 gap-4 text-sm sm:grid-cols-2">
                    <div>
                        <dt class="font-semibold text-slate-500 dark:text-slate-400">Klasifikasi</dt>
                        <dd class="mt-1 text-slate-900 dark:text-slate-100">{{ $event->classification?->name ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt class="font-semibold text-slate-500 dark:text-slate-400">Pencatat</dt>
                        <dd class="mt-1 text-slate-900 dark:text-slate-100">{{ $event->recorder?->name ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt class="font-semibold text-slate-500 dark:text-slate-400">Waktu kejadian</dt>
                        <dd class="mt-1 text-slate-900 dark:text-slate-100">{{ $event->occurred_at?->format('d M Y H:i') ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt class="font-semibold text-slate-500 dark:text-slate-400">Koordinat</dt>
                        <dd class="mt-1 text-slate-900 dark:text-slate-100">
                            @if ($event->latitude !== null && $event->longitude !== null)
                                {{ $event->latitude }}, {{ $event->longitude }}
                            @else
                                -
                            @endif
                        </dd>
                    </div>
                    <div class="sm:col-span-2">
                        <dt class="font-semibold text-slate-500 dark:text-slate-400">Deskripsi</dt>
                        <dd class="mt-1 whitespace-pre-line text-slate-900 dark:text-slate-100">{{ $event->description ?: '-' }}</dd>
                    </div>
                </dl>

                                <div class="space-y-5 border-t border-slate-200 pt-5 dark:border-slate-800">
                    <div>
                        <h4 class="text-sm font-semibold text-slate-500 dark:text-slate-400">Kelompok sosial yang terlibat</h4>
                        @forelse ($event->socialGroups as $group)
                            @if ($loop->first)
                                <ul class="mt-2 flex flex-wrap gap-2">
                            @endif
                                <li class="rounded-full bg-teal-50 px-3 py-1 text-sm text-teal-800 dark:bg-teal-500/10 dark:text-teal-300">
                                    {{ $group->name }} ({{ $group->group_type }})
                                </li>
                            @if ($loop->last)
                                </ul>
                            @endif
                        @empty
                            <p class="mt-1 text-sm text-slate-600 dark:text-slate-400">Pencatat tidak menautkan kelompok sosial.</p>
                        @endforelse
                    </div>

                    <div>
                        <h4 class="text-sm font-semibold text-slate-500 dark:text-slate-400">Foto bukti pendukung</h4>
                        @forelse ($event->attachments as $attachment)
                            @if ($loop->first)
                                <div class="mt-2 grid grid-cols-2 gap-3 sm:grid-cols-3">
                            @endif
                                @php($photoUrl = asset('storage/'.$attachment->file_path))                                <a href="{{ $photoUrl }}" target="_blank" rel="noopener"
                                   class="block focus:outline-none focus-visible:ring-2 focus-visible:ring-teal-600">
                                    <img src="{{ $photoUrl }}" alt="{{ $attachment->original_name }}" loading="lazy"
                                         class="h-32 w-full rounded-xl border border-slate-200 object-cover dark:border-slate-700">
                                    <span class="mt-1 block truncate text-xs text-slate-500 dark:text-slate-400">{{ $attachment->original_name }}</span>
                                </a>
                            @if ($loop->last)
                                </div>
                            @endif
                        @empty
                            <p class="mt-1 text-sm text-slate-600 dark:text-slate-400">Pencatat tidak melampirkan foto bukti.</p>
                        @endforelse
                    </div>
                </div>

                @if ($event->isPending())
                    <div class="space-y-4 border-t border-slate-200 pt-5 dark:border-slate-800">
                        <form method="POST" action="{{ route('events.verification.approve', $event) }}">
                            @csrf
                            @method('PATCH')
                            <x-primary-button>Setujui event</x-primary-button>
                        </form>

                        <form method="POST" action="{{ route('events.verification.reject', $event) }}" class="space-y-3">
                            @csrf
                            @method('PATCH')

                            <div>
                                <x-input-label for="rejection_reason" value="Alasan penolakan" />
                                <textarea id="rejection_reason" name="rejection_reason" rows="3" maxlength="500" required
                                          class="mt-1 block w-full rounded-xl border-slate-300 bg-white py-2.5 text-slate-900 shadow-sm focus:border-red-600 focus:ring-red-600 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100">{{ old('rejection_reason') }}</textarea>
                                <x-input-error :messages="$errors->get('rejection_reason')" class="mt-2" />
                            </div>

                            <button type="submit"
                                    class="rounded-xl border border-red-300 px-4 py-2.5 text-sm font-semibold text-red-700 hover:bg-red-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-red-600 dark:border-red-800 dark:text-red-300 dark:hover:bg-red-500/10">
                                Tolak event
                            </button>
                        </form>
                    </div>
                @else
                    <div class="border-t border-slate-200 pt-5 text-sm text-slate-600 dark:border-slate-800 dark:text-slate-400">
                        <p>
                            Diverifikasi oleh <span class="font-semibold">{{ $event->verifier?->name ?? '-' }}</span>
                            pada {{ $event->verified_at?->format('d M Y H:i') ?? '-' }}.
                        </p>
                        @if ($event->rejection_reason)
                            <p class="mt-2">Alasan penolakan: {{ $event->rejection_reason }}</p>
                        @endif
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>