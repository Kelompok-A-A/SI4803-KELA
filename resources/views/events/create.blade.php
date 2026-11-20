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
                <form method="POST" action="{{ route('events.record.store') }}"
                      class="space-y-5 rounded-2xl border border-slate-200 bg-white p-6 dark:border-slate-800 dark:bg-slate-900 sm:p-8">
                    @csrf

                    <div>
                        <x-input-label for="title" value="Judul event" />
                        <x-text-input id="title" name="title" type="text" class="mt-1 block w-full"
                                      :value="old('title')" required autofocus maxlength="255" />
                        <x-input-error :messages="$errors->get('title')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="description" value="Deskripsi (opsional)" />
                        <textarea id="description" name="description" rows="4" maxlength="2000"
                                  class="mt-1 block w-full rounded-xl border-slate-300 bg-white py-2.5 text-slate-900 shadow-sm focus:border-teal-600 focus:ring-teal-600 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100 dark:focus:border-teal-500 dark:focus:ring-teal-500">{{ old('description') }}</textarea>
                        <x-input-error :messages="$errors->get('description')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="occurred_at" value="Waktu kejadian (WIB)" />
                        <x-text-input id="occurred_at" name="occurred_at" type="datetime-local" class="mt-1 block w-full"
                                      :value="old('occurred_at')" required
                                      max="{{ now('Asia/Jakarta')->format('Y-m-d\TH:i') }}" />
                        <x-input-error :messages="$errors->get('occurred_at')" class="mt-2" />
                    </div>

                    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                        <div>
                            <x-input-label for="latitude" value="Latitude" />
                            <x-text-input id="latitude" name="latitude" type="number" step="any" min="-90" max="90"
                                          class="mt-1 block w-full" :value="old('latitude')" required placeholder="-6.2088" />
                            <x-input-error :messages="$errors->get('latitude')" class="mt-2" />
                        </div>
                        <div>
                            <x-input-label for="longitude" value="Longitude" />
                            <x-text-input id="longitude" name="longitude" type="number" step="any" min="-180" max="180"
                                          class="mt-1 block w-full" :value="old('longitude')" required placeholder="106.8456" />
                            <x-input-error :messages="$errors->get('longitude')" class="mt-2" />
                        </div>
                    </div>

                    <div>
                        <x-input-label for="region_id" value="Wilayah penugasan" />
                        <select id="region_id" name="region_id" required
                                class="mt-1 block w-full rounded-xl border-slate-300 bg-white py-2.5 text-slate-900 shadow-sm focus:border-teal-600 focus:ring-teal-600 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100 dark:focus:border-teal-500 dark:focus:ring-teal-500">
                            <option value="">Pilih wilayah</option>
                            @foreach ($regions as $region)
                                <option value="{{ $region->id }}" @selected(old('region_id') == $region->id)>
                                    {{ $region->name }}
                                </option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('region_id')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="event_classification_id" value="Klasifikasi event" />
                        <select id="event_classification_id" name="event_classification_id" required
                                class="mt-1 block w-full rounded-xl border-slate-300 bg-white py-2.5 text-slate-900 shadow-sm focus:border-teal-600 focus:ring-teal-600 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100 dark:focus:border-teal-500 dark:focus:ring-teal-500">
                            <option value="">Pilih klasifikasi</option>
                            @foreach ($classifications as $classification)
                                <option value="{{ $classification->id }}" @selected(old('event_classification_id') == $classification->id)>
                                    {{ $classification->name }}
                                </option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('event_classification_id')" class="mt-2" />
                    </div>

                    <div class="flex items-center gap-3">
                        <x-primary-button>Simpan event</x-primary-button>
                        <a href="{{ route('events.record.index') }}"
                           class="rounded-xl px-4 py-2.5 text-sm font-semibold text-slate-600 hover:bg-slate-100 focus:outline-none focus-visible:ring-2 focus-visible:ring-teal-600 dark:text-slate-300 dark:hover:bg-slate-800">
                            Batal
                        </a>
                    </div>
                </form>
            @endif
        </div>
    </div>
</x-app-layout>