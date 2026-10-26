@php($isEdit = $classification->exists)

<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold tracking-tight text-slate-900 dark:text-slate-100">
            {{ $isEdit ? __('Ubah Klasifikasi Event') : __('Tambah Klasifikasi Event') }}
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
            <form method="POST"
                  action="{{ $isEdit ? route('admin.event-classifications.update', $classification) : route('admin.event-classifications.store') }}"
                  class="space-y-5 rounded-2xl border border-slate-200 bg-white p-6 dark:border-slate-800 dark:bg-slate-900 sm:p-8">
                @csrf
                @if ($isEdit)
                    @method('PUT')
                @endif

                <div>
                    <x-input-label for="name" value="Nama klasifikasi" />
                    <x-text-input id="name" name="name" type="text" class="mt-1 block w-full"
                                  :value="old('name', $classification->name)" required autofocus maxlength="100" />
                    <x-input-error :messages="$errors->get('name')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="description" value="Deskripsi (opsional)" />
                    <textarea id="description" name="description" rows="4" maxlength="500"
                              class="mt-1 block w-full rounded-xl border-slate-300 bg-white py-2.5 text-slate-900 shadow-sm focus:border-teal-600 focus:ring-teal-600 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100 dark:focus:border-teal-500 dark:focus:ring-teal-500">{{ old('description', $classification->description) }}</textarea>
                    <x-input-error :messages="$errors->get('description')" class="mt-2" />
                </div>

                <div class="flex items-center gap-3">
                    <x-primary-button>{{ $isEdit ? 'Simpan perubahan' : 'Tambah' }}</x-primary-button>
                    <a href="{{ route('admin.event-classifications.index') }}"
                       class="rounded-xl px-4 py-2.5 text-sm font-semibold text-slate-600 hover:bg-slate-100 focus:outline-none focus-visible:ring-2 focus-visible:ring-teal-600 dark:text-slate-300 dark:hover:bg-slate-800">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>