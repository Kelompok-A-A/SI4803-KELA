<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-slate-800 dark:text-white leading-tight">
            Tambah Kelompok Sosial
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="mb-6">
                <a href="{{ route('social-groups.index') }}"
                   class="text-sm text-teal-500 hover:text-teal-400 hover:underline">
                    ← Kembali ke daftar kelompok
                </a>

                <p class="text-sm text-slate-500 dark:text-slate-400 mt-2">
                    Masukkan informasi profil kelompok sosial yang terlibat dalam kegiatan masyarakat.
                </p>
            </div>

            <div class="bg-white dark:bg-slate-900 rounded-xl shadow-sm border border-slate-200 dark:border-slate-700 p-6">

                @if($errors->any())
                    <div class="mb-5 p-4 rounded-lg bg-red-50 dark:bg-red-900/20 text-red-700 dark:text-red-300">
                        <p class="font-semibold mb-2">Terdapat kesalahan:</p>
                        <ul class="list-disc pl-5 text-sm">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('social-groups.store') }}" method="POST">
                    @csrf

                    <div class="space-y-5">

                        <!-- Nama Kelompok -->
                        <div>
                            <label for="name" class="block text-sm font-medium mb-2 text-slate-700 dark:text-slate-200">
                                Nama Kelompok <span class="text-red-500">*</span>
                            </label>

                            <input
                                type="text"
                                id="name"
                                name="name"
                                value="{{ old('name') }}"
                                required
                                maxlength="255"
                                placeholder="Contoh: Karang Taruna Muda Berkarya"
                                class="w-full rounded-lg border-slate-300 dark:border-slate-600 dark:bg-slate-800 dark:text-white focus:ring-teal-600 focus:border-teal-600"
                            >
                        </div>

                        <!-- Jenis Kelompok -->
                        <div>
                            <label for="group_type" class="block text-sm font-medium mb-2 text-slate-700 dark:text-slate-200">
                                Jenis Kelompok <span class="text-red-500">*</span>
                            </label>

                            <select
                                id="group_type"
                                name="group_type"
                                required
                                class="w-full rounded-lg border-slate-300 dark:border-slate-600 dark:bg-slate-800 dark:text-white focus:ring-teal-600 focus:border-teal-600"
                            >
                                <option value="">Pilih jenis kelompok</option>

                                @foreach(['Karang Taruna', 'PKK', 'Komunitas', 'Organisasi Masyarakat', 'Kelompok Pemuda', 'Lainnya'] as $type)
                                    <option value="{{ $type }}" @selected(old('group_type') === $type)>
                                        {{ $type }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Deskripsi -->
                        <div>
                            <label for="description" class="block text-sm font-medium mb-2 text-slate-700 dark:text-slate-200">
                                Deskripsi Kelompok
                            </label>

                            <textarea
                                id="description"
                                name="description"
                                rows="4"
                                placeholder="Jelaskan profil dan kegiatan kelompok..."
                                class="w-full rounded-lg border-slate-300 dark:border-slate-600 dark:bg-slate-800 dark:text-white focus:ring-teal-600 focus:border-teal-600"
                            >{{ old('description') }}</textarea>
                        </div>

                        <!-- Alamat -->
                        <div>
                            <label for="address" class="block text-sm font-medium mb-2 text-slate-700 dark:text-slate-200">
                                Alamat / Wilayah
                            </label>

                            <textarea
                                id="address"
                                name="address"
                                rows="3"
                                placeholder="Masukkan alamat atau wilayah kelompok"
                                class="w-full rounded-lg border-slate-300 dark:border-slate-600 dark:bg-slate-800 dark:text-white focus:ring-teal-600 focus:border-teal-600"
                            >{{ old('address') }}</textarea>
                        </div>

                    </div>

                    <!-- Tombol -->
                    <div class="flex justify-end gap-3 mt-7">
                        <a
                            href="{{ route('social-groups.index') }}"
                            class="px-5 py-2 rounded-lg border border-slate-300 text-slate-700 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-slate-800"
                        >
                            Batal
                        </a>

                        <button
                            type="submit"
                            class="px-5 py-2 rounded-lg bg-teal-700 text-white hover:bg-teal-600 transition"
                        >
                            Simpan Kelompok
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</x-app-layout>