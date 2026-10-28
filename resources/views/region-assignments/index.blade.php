<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold tracking-tight text-slate-900 dark:text-slate-100">
            {{ __('Penugasan Pencatat') }}
        </h2>
    </x-slot>

    @php
        $unassigned = $regions->filter(fn ($region) => $region->assignment === null);
        $assignedCount = $regions->count() - $unassigned->count();
        $hasDummy = $regions->contains(fn ($region) => str_contains($region->name, '(dummy)'));
    @endphp

    <div class="py-10">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <x-auth-session-status :status="session('status')" />

            @if (session('error') || $errors->any())
                <div class="rounded-xl bg-red-50 px-4 py-3 text-sm font-medium text-red-800 dark:bg-red-500/10 dark:text-red-300">
                    {{ session('error') ?? $errors->first() }}
                </div>
            @endif

            @if ($hasDummy)
                <div class="rounded-xl bg-amber-50 px-4 py-3 text-sm text-amber-800 dark:bg-amber-500/10 dark:text-amber-300">
                    Data wilayah pada halaman ini masih <strong>dummy</strong> untuk pengembangan, bukan data wilayah resmi.
                </div>
            @endif

            <!-- Ringkasan cakupan -->
            <div class="rounded-2xl border border-slate-200 bg-white p-6 dark:border-slate-800 dark:bg-slate-900">
                <p class="text-sm font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">Cakupan penugasan</p>
                <p class="mt-1 text-2xl font-bold tracking-tight text-slate-900 dark:text-slate-100">
                    {{ $assignedCount }} dari {{ $regions->count() }} wilayah sudah memiliki pencatat
                </p>
            </div>

            <!-- Form penugasan -->
            <div class="rounded-2xl border border-slate-200 bg-white p-6 dark:border-slate-800 dark:bg-slate-900">
                <h3 class="text-base font-semibold text-slate-900 dark:text-slate-100">Tugaskan pencatat ke wilayah</h3>

                @if ($chroniclers->isEmpty())
                    <p class="mt-3 text-sm text-slate-600 dark:text-slate-400">
                        Belum ada akun berperan Community Chronicler. Minta Admin menetapkan peran tersebut pada sebuah akun.
                    </p>
                @elseif ($unassigned->isEmpty())
                    <p class="mt-3 text-sm text-slate-600 dark:text-slate-400">
                        Semua wilayah sudah memiliki pencatat. Cabut penugasan terlebih dahulu bila ingin memindahkan.
                    </p>
                @else
                    <form method="POST" action="{{ route('region-assignments.store') }}" class="mt-4 grid gap-4 sm:grid-cols-3 sm:items-end">
                        @csrf

                        <div>
                            <label for="region_id" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Wilayah</label>
                            <select id="region_id" name="region_id" required
                                    class="mt-1 block w-full rounded-xl border-slate-300 bg-white py-2 text-sm text-slate-900 shadow-sm focus:border-teal-600 focus:ring-teal-600 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100">
                                <option value="" disabled @selected(old('region_id') === null)>Pilih wilayah</option>
                                @foreach ($unassigned as $region)
                                    <option value="{{ $region->id }}" @selected((int) old('region_id') === $region->id)>{{ $region->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="chronicler_id" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Pencatat</label>
                            <select id="chronicler_id" name="chronicler_id" required
                                    class="mt-1 block w-full rounded-xl border-slate-300 bg-white py-2 text-sm text-slate-900 shadow-sm focus:border-teal-600 focus:ring-teal-600 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100">
                                <option value="" disabled @selected(old('chronicler_id') === null)>Pilih pencatat</option>
                                @foreach ($chroniclers as $chronicler)
                                    <option value="{{ $chronicler->id }}" @selected((int) old('chronicler_id') === $chronicler->id)>
                                        {{ $chronicler->name }} ({{ $chronicler->region_assignments_count }} wilayah)
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <x-primary-button>Tugaskan</x-primary-button>
                        </div>
                    </form>
                @endif
            </div>

            <!-- Daftar wilayah -->
            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white dark:border-slate-800 dark:bg-slate-900">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200 text-sm dark:divide-slate-800">
                        <thead class="bg-slate-50 text-left text-slate-500 dark:bg-slate-800/50 dark:text-slate-400">
                            <tr>
                                <th scope="col" class="px-6 py-3 font-semibold">Kode</th>
                                <th scope="col" class="px-6 py-3 font-semibold">Wilayah</th>
                                <th scope="col" class="px-6 py-3 font-semibold">Pencatat</th>
                                <th scope="col" class="px-6 py-3 font-semibold">Ditugaskan</th>
                                <th scope="col" class="px-6 py-3 font-semibold">Aksi</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-200 dark:divide-slate-800">
                            @forelse ($regions as $region)
                                <tr class="hover:bg-slate-50/60 dark:hover:bg-slate-800/30">
                                    <td class="whitespace-nowrap px-6 py-4 text-slate-500 dark:text-slate-400">{{ $region->code }}</td>
                                    <td class="px-6 py-4 font-semibold text-slate-900 dark:text-slate-100">{{ $region->name }}</td>
                                    <td class="px-6 py-4">
                                        @if ($region->assignment)
                                            <span class="font-medium text-slate-900 dark:text-slate-100">{{ $region->assignment->chronicler?->name }}</span>
                                            @if ($region->assignment->chronicler && ! $region->assignment->chronicler->isChronicler())
                                                <span class="ms-1 rounded-full bg-amber-50 px-2 py-0.5 text-xs font-medium text-amber-800 dark:bg-amber-500/10 dark:text-amber-300">bukan pencatat lagi</span>
                                            @endif
                                        @else
                                            <span class="inline-flex items-center rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-600 dark:bg-slate-800 dark:text-slate-300">Belum ditugaskan</span>
                                        @endif
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-4 text-slate-600 dark:text-slate-400">
                                        {{ $region->assignment?->created_at?->format('d M Y') ?? '-' }}
                                    </td>
                                    <td class="px-6 py-4">
                                        @if ($region->assignment)
                                            <form method="POST" action="{{ route('region-assignments.destroy', $region->assignment) }}"
                                                  onsubmit="return confirm('Cabut penugasan pencatat dari wilayah ini?');">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        class="rounded-xl border border-red-300 px-3 py-2 text-sm font-medium text-red-700 hover:bg-red-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-red-600 dark:border-red-800 dark:text-red-300 dark:hover:bg-red-500/10">
                                                    Cabut
                                                </button>
                                            </form>
                                        @else
                                            <span class="text-slate-500 dark:text-slate-400">-</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-10 text-center text-slate-500 dark:text-slate-400">
                                        Belum ada data wilayah.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Pemerataan: jumlah wilayah per pencatat -->
            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white dark:border-slate-800 dark:bg-slate-900">
                <div class="border-b border-slate-200 px-6 py-4 dark:border-slate-800">
                    <h3 class="text-base font-semibold text-slate-900 dark:text-slate-100">Jumlah wilayah per pencatat</h3>
                    <p class="text-sm text-slate-500 dark:text-slate-400">Dipakai untuk memantau agar beban pencatatan merata.</p>
                </div>

                <ul class="divide-y divide-slate-200 text-sm dark:divide-slate-800">
                    @forelse ($chroniclers as $chronicler)
                        <li class="flex items-center justify-between px-6 py-3">
                            <span class="text-slate-900 dark:text-slate-100">{{ $chronicler->name }}</span>
                            <span class="font-semibold text-slate-700 dark:text-slate-300">{{ $chronicler->region_assignments_count }} wilayah</span>
                        </li>
                    @empty
                        <li class="px-6 py-6 text-center text-slate-500 dark:text-slate-400">Belum ada pencatat.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
</x-app-layout>