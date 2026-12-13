@php
    $selectClass = 'mt-1 block w-full rounded-xl border-slate-300 bg-white py-2.5 text-slate-900 shadow-sm focus:border-teal-600 focus:ring-teal-600 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100 dark:focus:border-teal-500 dark:focus:ring-teal-500';
    $badge = [
        'draft' => 'bg-amber-50 text-amber-800 dark:bg-amber-500/10 dark:text-amber-300',
        'saved' => 'bg-teal-50 text-teal-800 dark:bg-teal-500/10 dark:text-teal-300',
        'discarded' => 'bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-400',
    ];
@endphp

<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold tracking-tight text-slate-900 dark:text-slate-100">
            {{ __('Pemetaan AI') }}
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <x-auth-session-status :status="session('status')" />

            @if ($errors->has('draft'))
                <div class="rounded-xl bg-red-50 px-4 py-3 text-sm font-medium text-red-800 dark:bg-red-500/10 dark:text-red-300">
                    {{ $errors->first('draft') }}
                </div>
            @endif

            <form id="analyze-form" method="POST" action="{{ route('ai-mapping.analyze') }}"
                  class="space-y-5 rounded-2xl border border-slate-200 bg-white p-6 dark:border-slate-800 dark:bg-slate-900 sm:p-8">
                @csrf

                <div>
                    <h3 class="text-lg font-semibold text-slate-900 dark:text-slate-100">Analisis teks dengan AI</h3>
                    <p class="mt-1 text-sm text-slate-600 dark:text-slate-400">
                        Tempelkan teks berita atau catatan lapangan. AI akan mengusulkan draf event (judul, waktu, lokasi,
                        klasifikasi, dan kelompok sosial). Anda yang meninjau dan menyimpannya; event hasil AI masuk
                        dengan status <strong>menunggu verifikasi</strong>.
                    </p>
                    <p class="mt-2 rounded-xl bg-amber-50 px-3 py-2 text-xs text-amber-800 dark:bg-amber-500/10 dark:text-amber-300">
                        Teks dikirim ke layanan AI pihak ketiga. Gunakan hanya teks yang bersifat publik dan jangan
                        menyertakan data pribadi.
                    </p>
                </div>

                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                    <div>
                        <x-input-label for="source_type" value="Jenis sumber" />
                        <select id="source_type" name="source_type" required class="{{ $selectClass }}">
                            <option value="">Pilih jenis sumber</option>
                            @foreach ($sourceLabels as $value => $label)
                                <option value="{{ $value }}" @selected(old('source_type') === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('source_type')" class="mt-2" />
                    </div>
                    <div data-source-field>
                        <x-input-label for="source_name" value="Nama sumber" />
                        <x-text-input id="source_name" name="source_name" type="text" class="mt-1 block w-full"
                                      :value="old('source_name')" required maxlength="255"
                                      placeholder="Detik, Kompas, Instagram, ..." />
                        <x-input-error :messages="$errors->get('source_name')" class="mt-2" />
                    </div>
                </div>

                <div data-source-field>
                    <x-input-label for="source_url" value="Tautan (URL) sumber asli" />
                    <x-text-input id="source_url" name="source_url" type="url" class="mt-1 block w-full"
                                  :value="old('source_url')" required maxlength="2048"
                                  placeholder="https://news.detik.com/..." />
                    <x-input-error :messages="$errors->get('source_url')" class="mt-2" />
                </div>
                <p id="source-direct-note" style="display:none" class="text-xs text-slate-500 dark:text-slate-400">
                    Pengamatan langsung tidak memerlukan nama sumber maupun tautan.
                </p>

                <div>
                    <x-input-label for="source_text" value="Teks berita atau catatan lapangan" />
                    <textarea id="source_text" name="source_text" rows="9" required maxlength="6000"
                              placeholder="Tempelkan isi berita di sini (minimal 30 karakter)..."
                              class="{{ $selectClass }}">{{ old('source_text') }}</textarea>
                    <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">
                        <span id="text-count">0</span> / 6000 karakter
                    </p>
                    <x-input-error :messages="$errors->get('source_text')" class="mt-2" />
                </div>

                <div class="flex items-center gap-3">
                    <x-primary-button id="analyze-button">Analisis dengan AI</x-primary-button>
                    <p id="analyze-note" style="display:none" class="text-sm text-slate-600 dark:text-slate-400">
                        Sedang menganalisis, mohon tunggu beberapa detik...
                    </p>
                </div>
            </form>

            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white dark:border-slate-800 dark:bg-slate-900">
                <div class="border-b border-slate-200 px-6 py-4 dark:border-slate-800">
                    <h3 class="font-semibold text-slate-900 dark:text-slate-100">Riwayat analisis Anda</h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200 text-sm dark:divide-slate-800">
                        <thead class="bg-slate-50 text-left text-slate-500 dark:bg-slate-800/50 dark:text-slate-400">
                            <tr>
                                <th scope="col" class="px-6 py-3 font-semibold">Waktu analisis</th>
                                <th scope="col" class="px-6 py-3 font-semibold">Sumber</th>
                                <th scope="col" class="px-6 py-3 font-semibold">Usulan</th>
                                <th scope="col" class="px-6 py-3 font-semibold">Status</th>
                                <th scope="col" class="px-6 py-3 font-semibold"><span class="sr-only">Aksi</span></th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200 dark:divide-slate-800">
                            @forelse ($drafts as $draft)
                                <tr class="hover:bg-slate-50/60 dark:hover:bg-slate-800/30">
                                    <td class="whitespace-nowrap px-6 py-4 text-slate-600 dark:text-slate-400">
                                        {{ $draft->created_at->timezone('Asia/Jakarta')->format('d M Y H:i') }}
                                    </td>
                                    <td class="px-6 py-4 text-slate-900 dark:text-slate-100">
                                        {{ $draft->source_name ?: ($sourceLabels[$draft->source_type] ?? '-') }}
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-4 text-slate-600 dark:text-slate-400">
                                        {{ count($draft->result ?? []) }} event
                                        @if ($draft->events_count > 0)
                                            <span class="text-xs">({{ $draft->events_count }} disimpan)</span>
                                        @endif
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-4">
                                        <span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-semibold {{ $badge[$draft->status] ?? '' }}">
                                            {{ \App\Models\AiMappingDraft::STATUS_LABELS[$draft->status] ?? $draft->status }}
                                        </span>
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-4 text-end">
                                        <a href="{{ route('ai-mapping.show', $draft) }}"
                                           class="rounded-xl border border-slate-300 px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-teal-600 dark:border-slate-700 dark:text-slate-300 dark:hover:bg-slate-800">
                                            {{ $draft->status === 'draft' ? 'Tinjau' : 'Lihat' }}
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-10 text-center text-slate-500 dark:text-slate-400">
                                        Belum ada analisis. Tempelkan teks di atas untuk memulai.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{ $drafts->links() }}
        </div>
    </div>

    <script>
        (function () {
            const type = document.getElementById('source_type');
            const note = document.getElementById('source-direct-note');
            const fields = document.querySelectorAll('[data-source-field]');

            // Berita/media sosial: nama sumber & URL wajib. Pengamatan langsung: disembunyikan.
            function applySource() {
                const direct = type.value === @json(\App\Models\Event::SOURCE_DIRECT);
                fields.forEach((box) => {
                    box.style.display = direct ? 'none' : '';
                    const input = box.querySelector('input');
                    input.required = !direct;
                    input.disabled = direct;
                });
                note.style.display = direct ? 'block' : 'none';
            }
            type.addEventListener('change', applySource);
            applySource();

            const text = document.getElementById('source_text');
            const count = document.getElementById('text-count');
            function updateCount() { count.textContent = text.value.length; }
            text.addEventListener('input', updateCount);
            updateCount();

            // Cegah kirim ganda: analisis memakan waktu beberapa detik.
            const form = document.getElementById('analyze-form');
            const button = document.getElementById('analyze-button');
            const wait = document.getElementById('analyze-note');
            form.addEventListener('submit', function () {
                button.disabled = true;
                wait.style.display = 'block';
            });
            window.addEventListener('pageshow', function () {
                button.disabled = false;
                wait.style.display = 'none';
            });
        })();
    </script>
</x-app-layout>