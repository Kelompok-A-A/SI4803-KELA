<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Form Kategorisasi Aktivitas & Struktur Sosial (Spatial-Temporal Analyst)') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6 text-gray-900 dark:text-gray-100">
                
                @if(session('success'))
                    <div class="mb-4 p-4 bg-green-100 text-green-700 dark:bg-green-900 dark:text-green-300 rounded-lg">
                        {{ session('success') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-4 p-4 bg-red-100 text-red-700 dark:bg-red-900 dark:text-red-300 rounded-lg">
                        <ul class="list-disc pl-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('activities.store') }}" method="POST">
                    @csrf
                    <div class="mb-4">
                        <label class="block font-semibold mb-2">Nama Aktor Sosial</label>
                        <input type="text" name="actor_name" class="w-full border border-gray-300 dark:border-gray-700 dark:bg-gray-900 p-2 rounded" required placeholder="Contoh: Kelompok Tani Makmur">
                    </div>

                    <div class="mb-4">
                        <label class="block font-semibold mb-2">Jenis Aktivitas</label>
                        <select name="activity_type" class="w-full border border-gray-300 dark:border-gray-700 dark:bg-gray-900 p-2 rounded" required>
                            <option value="kejadian">Kejadian</option>
                            <option value="prestasi">Prestasi</option>
                            <option value="inovasi">Inovasi</option>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="block font-semibold mb-2">Kategori Struktur Sosial (Pembentukan Struktur)</label>
                        <input type="text" name="social_structure_category" class="w-full border border-gray-300 dark:border-gray-700 dark:bg-gray-900 p-2 rounded" required placeholder="Contoh: Kolektivisme Ekonomi / Jaringan Komunitas">
                    </div>

                    <div class="mb-4">
                        <label class="block font-semibold mb-2">Deskripsi Dinamika</label>
                        <textarea name="description" rows="3" class="w-full border border-gray-300 dark:border-gray-700 dark:bg-gray-900 p-2 rounded" required placeholder="Jelaskan bagaimana aktivitas aktor sosial membentuk struktur sosial..."></textarea>
                    </div>

                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block font-semibold mb-2">Latitude</label>
                            <input type="number" step="any" name="latitude" class="w-full border border-gray-300 dark:border-gray-700 dark:bg-gray-900 p-2 rounded" required value="-6.9175">
                        </div>
                        <div>
                            <label class="block font-semibold mb-2">Longitude</label>
                            <input type="number" step="any" name="longitude" class="w-full border border-gray-300 dark:border-gray-700 dark:bg-gray-900 p-2 rounded" required value="107.6191">
                        </div>
                    </div>

                    <div class="mb-6">
                        <label class="block font-semibold mb-2">Waktu Kejadian (Timestamp)</label>
                        <input type="datetime-local" name="activity_timestamp" class="w-full border border-gray-300 dark:border-gray-700 dark:bg-gray-900 p-2 rounded" required>
                    </div>

                    <div class="flex justify-between items-center">
                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">Simpan & Kategorisasikan</button>
                        <a href="{{ route('dashboard') }}" class="text-blue-600 dark:text-blue-400 hover:underline">Lihat Dashboard &rarr;</a>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>