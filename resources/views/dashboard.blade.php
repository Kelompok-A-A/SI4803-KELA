<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard Community Leader - Ringkasan Aktivitas Warga') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Statistik Ringkas -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow border border-gray-200 dark:border-gray-700">
                    <h3 class="text-sm font-semibold text-gray-500 dark:text-gray-400">Total Aktivitas Warga</h3>
                    <p class="text-3xl font-bold text-blue-600 dark:text-blue-400 mt-2">{{ $totalActivities ?? 0 }}</p>
                </div>
            </div>

            <!-- Distribusi Kategori Struktur Sosial -->
            <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow mb-6 border border-gray-200 dark:border-gray-700">
                <h3 class="text-lg font-bold text-gray-800 dark:text-gray-200 mb-4">Distribusi Kategori Struktur Sosial</h3>
                <ul class="list-disc pl-5 text-gray-700 dark:text-gray-300 space-y-2">
                    @forelse($categorySummary ?? [] as $cat)
                        <li><strong>{{ $cat->social_structure_category }}</strong>: {{ $cat->total }} aktivitas</li>
                    @empty
                        <p class="text-gray-500 dark:text-gray-400">Belum ada data kategorisasi struktur sosial.</p>
                    @endforelse
                </ul>
            </div>

            <!-- Tabel Aktivitas Terbaru -->
            <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow border border-gray-200 dark:border-gray-700">
                <h3 class="text-lg font-bold text-gray-800 dark:text-gray-200 mb-4">Daftar Aktivitas Terbaru</h3>
                <div class="overflow-x-auto">
                    <table class="w-full border-collapse border border-gray-200 dark:border-gray-700 text-left text-sm text-gray-700 dark:text-gray-300">
                        <thead>
                            <tr class="bg-gray-50 dark:bg-gray-700">
                                <th class="border border-gray-200 dark:border-gray-700 p-3">Aktor Sosial</th>
                                <th class="border border-gray-200 dark:border-gray-700 p-3">Kategori Struktur</th>
                                <th class="border border-gray-200 dark:border-gray-700 p-3">Waktu Kejadian</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentActivities ?? [] as $activity)
                                <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
                                    <td class="border border-gray-200 dark:border-gray-700 p-3">{{ $activity->actor_name }}</td>
                                    <td class="border border-gray-200 dark:border-gray-700 p-3">{{ $activity->social_structure_category }}</td>
                                    <td class="border border-gray-200 dark:border-gray-700 p-3">{{ $activity->activity_timestamp }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="border border-gray-200 dark:border-gray-700 p-4 text-center text-gray-500 dark:text-gray-400">Belum ada data aktivitas tercatat.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>