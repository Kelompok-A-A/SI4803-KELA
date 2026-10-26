<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <h2 class="text-xl font-semibold tracking-tight text-slate-900 dark:text-slate-100">
                {{ __('Klasifikasi Event') }}
            </h2>
            <a href="{{ route('admin.event-classifications.create') }}"
               class="inline-flex items-center justify-center rounded-xl bg-teal-700 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-teal-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-teal-600 focus-visible:ring-offset-2 dark:bg-teal-500 dark:text-slate-950 dark:hover:bg-teal-400 dark:focus-visible:ring-offset-slate-900">
                Tambah klasifikasi
            </a>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4">
            <x-auth-session-status :status="session('status')" />

            @if (session('error'))
                <div class="rounded-xl bg-red-50 px-4 py-3 text-sm font-medium text-red-800 dark:bg-red-500/10 dark:text-red-300">
                    {{ session('error') }}
                </div>
            @endif

            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white dark:border-slate-800 dark:bg-slate-900">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200 text-sm dark:divide-slate-800">
                        <thead class="bg-slate-50 text-left text-slate-500 dark:bg-slate-800/50 dark:text-slate-400">
                            <tr>
                                <th scope="col" class="px-6 py-3 font-semibold">Nama</th>
                                <th scope="col" class="px-6 py-3 font-semibold">Deskripsi</th>
                                <th scope="col" class="px-6 py-3 font-semibold">Dipakai</th>
                                <th scope="col" class="px-6 py-3 font-semibold">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200 dark:divide-slate-800">
                            @forelse ($classifications as $classification)
                                <tr class="hover:bg-slate-50/60 dark:hover:bg-slate-800/30">
                                    <td class="whitespace-nowrap px-6 py-4 font-semibold text-slate-900 dark:text-slate-100">
                                        {{ $classification->name }}
                                    </td>
                                    <td class="px-6 py-4 text-slate-600 dark:text-slate-400">
                                        {{ $classification->description ?: '-' }}
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-4 text-slate-600 dark:text-slate-400">
                                        {{ $classification->events_count }} event
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-2">
                                            <a href="{{ route('admin.event-classifications.edit', $classification) }}"
                                               class="rounded-xl border border-slate-300 px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-teal-600 dark:border-slate-700 dark:text-slate-300 dark:hover:bg-slate-800">
                                                Ubah
                                            </a>

                                            <form method="POST" action="{{ route('admin.event-classifications.destroy', $classification) }}"
                                                  onsubmit="return confirm('Yakin ingin menghapus klasifikasi ini?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="rounded-xl border border-red-300 px-3 py-2 text-sm font-medium text-red-700 hover:bg-red-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-red-600 dark:border-red-800 dark:text-red-300 dark:hover:bg-red-500/10">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-10 text-center text-slate-500 dark:text-slate-400">
                                        Belum ada klasifikasi event.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div>
                {{ $classifications->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
'@ | Set-Content -Encoding UTF8 resources\views\admin\event-classifications\index.blade.php