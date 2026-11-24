<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold tracking-tight text-slate-900 dark:text-slate-100">
            Profil Kelompok Sosial
        </h2>
    </x-slot>

<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

    <div class="mb-6">
        <a href="{{ route('social-groups.index') }}"
           class="text-sm text-teal-700 hover:underline">
            ← Kembali ke daftar kelompok
        </a>

        <h1 class="text-2xl font-bold text-slate-900 dark:text-white mt-3">
            Edit Kelompok Sosial
        </h1>
        <p class="text-sm text-slate-500 mt-1">
            Perbarui informasi profil kelompok sosial.
        </p>
    </div>

    <div class="bg-white dark:bg-slate-900 rounded-xl shadow-sm border border-slate-200 dark:border-slate-700 p-6">

        @if($errors->any())
            <div class="mb-5 p-4 rounded-lg bg-red-50 text-red-700">
                <ul class="list-disc pl-5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('social-groups.update', $socialGroup) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="space-y-5">
                <div>
                    <label class="block text-sm font-medium mb-2 text-slate-700 dark:text-slate-200">
                        Nama Kelompok <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="name"
                           value="{{ old('name', $socialGroup->name) }}"
                           required maxlength="255"
                           class="w-full rounded-lg border-slate-300 dark:border-slate-600 dark:bg-slate-800 dark:text-white focus:ring-teal-600 focus:border-teal-600">
                </div>

                <div>
                    <label class="block text-sm font-medium mb-2 text-slate-700 dark:text-slate-200">
                        Jenis Kelompok <span class="text-red-500">*</span>
                    </label>
                    <select name="group_type" required
                            class="w-full rounded-lg border-slate-300 dark:border-slate-600 dark:bg-slate-800 dark:text-white focus:ring-teal-600 focus:border-teal-600">
                        <option value="">Pilih jenis kelompok</option>
                        @foreach(['Karang Taruna', 'PKK', 'Komunitas', 'Organisasi Masyarakat', 'Kelompok Pemuda', 'Lainnya'] as $type)
                            <option value="{{ $type }}"
                                @selected(old('group_type', $socialGroup->group_type) === $type)>
                                {{ $type }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium mb-2 text-slate-700 dark:text-slate-200">
                        Deskripsi Kelompok
                    </label>
                    <textarea name="description" rows="4"
                              class="w-full rounded-lg border-slate-300 dark:border-slate-600 dark:bg-slate-800 dark:text-white focus:ring-teal-600 focus:border-teal-600">{{ old('description', $socialGroup->description) }}</textarea>
                </div>

                <div>
                    <label class="block text-sm font-medium mb-2 text-slate-700 dark:text-slate-200">
                        Alamat / Wilayah
                    </label>
                    <textarea name="address" rows="3"
                              class="w-full rounded-lg border-slate-300 dark:border-slate-600 dark:bg-slate-800 dark:text-white focus:ring-teal-600 focus:border-teal-600">{{ old('address', $socialGroup->address) }}</textarea>
                </div>
            </div>

            <div class="flex justify-end gap-3 mt-7">
                <a href="{{ route('social-groups.index') }}"
                   class="px-5 py-2 rounded-lg border border-slate-300 text-slate-700 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-slate-800">
                    Batal
                </a>

                <button type="submit"
                        class="px-5 py-2 rounded-lg bg-teal-800 text-white hover:bg-teal-700">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

</x-app-layout>
