<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold tracking-tight text-slate-900 dark:text-slate-100">
            Profil Kelompok Sosial
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
                <div>
                    <h1 class="text-2xl font-bold text-slate-900 dark:text-white">
                        Profil Kelompok Sosial
                    </h1>
                    <p class="text-sm text-slate-500 mt-1">
                        Kelola data kelompok sosial yang terlibat dalam kegiatan masyarakat.
                    </p>
                </div>

                <a href="{{ route('social-groups.create') }}"
                   class="inline-flex items-center justify-center px-4 py-2 rounded-lg bg-teal-800 text-white hover:bg-teal-700 transition">
                    + Tambah Kelompok
                </a>
            </div>

            @if(session('success'))
                <div class="mb-5 p-4 rounded-lg bg-teal-50 text-teal-800 border border-teal-200">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="mb-5 p-4 rounded-lg bg-red-50 text-red-700">
                    <ul class="list-disc pl-5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="bg-white dark:bg-slate-900 rounded-xl shadow-sm border border-slate-200 dark:border-slate-700 p-5">

                <form action="{{ route('social-groups.index') }}" method="GET"
                      class="flex flex-col sm:flex-row gap-3 mb-5">

                    <input type="text"
                           name="search"
                           value="{{ request('search') }}"
                           placeholder="Cari nama, jenis, atau alamat kelompok..."
                           class="flex-1 rounded-lg border-slate-300 dark:border-slate-600 dark:bg-slate-800 dark:text-white focus:ring-teal-600 focus:border-teal-600">

                    <button type="submit"
                            class="px-5 py-2 rounded-lg bg-teal-800 text-white hover:bg-teal-700">
                        Cari
                    </button>

                    <a href="{{ route('social-groups.index') }}"
                       class="px-5 py-2 rounded-lg border border-slate-300 text-slate-700 dark:text-slate-200 text-center hover:bg-slate-50 dark:hover:bg-slate-800">
                        Reset
                    </a>
                </form>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="bg-slate-50 dark:bg-slate-800 text-slate-600 dark:text-slate-300">
                            <tr>
                                <th class="px-4 py-3">No.</th>
                                <th class="px-4 py-3">Nama Kelompok</th>
                                <th class="px-4 py-3">Jenis Kelompok</th>
                                <th class="px-4 py-3">Alamat</th>
                                <th class="px-4 py-3 text-center">Aksi</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-200 dark:divide-slate-700">
                            @forelse($socialGroups as $group)
                                <tr class="text-slate-700 dark:text-slate-200">
                                    <td class="px-4 py-3">
                                        {{ $socialGroups->firstItem() + $loop->index }}
                                    </td>

                                    <td class="px-4 py-3 font-medium">
                                        {{ $group->name }}
                                    </td>

                                    <td class="px-4 py-3">
                                        {{ $group->group_type }}
                                    </td>

                                    <td class="px-4 py-3">
                                        {{ $group->address ?: '-' }}
                                    </td>

                                    <td class="px-4 py-3">
                                        <div class="flex items-center justify-center gap-3">
                                            <a href="{{ route('social-groups.show', $group) }}"
                                               class="text-teal-700 hover:underline">
                                                Detail
                                            </a>

                                            <a href="{{ route('social-groups.edit', $group) }}"
                                               class="text-blue-600 hover:underline">
                                                Edit
                                            </a>

                                            <form action="{{ route('social-groups.destroy', $group) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('Yakin ingin menghapus kelompok sosial ini?')">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        class="text-red-600 hover:underline">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-4 py-8 text-center text-slate-500">
                                        Belum ada data kelompok sosial.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-5">
                    {{ $socialGroups->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
