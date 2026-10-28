<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold tracking-tight text-slate-900 dark:text-slate-100">
            {{ __('Kelola Role Pengguna') }}
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4">
            <x-auth-session-status :status="session('status')" />

            @if (session('error') || $errors->any())
                <div class="rounded-xl bg-red-50 px-4 py-3 text-sm font-medium text-red-800 dark:bg-red-500/10 dark:text-red-300">
                    {{ session('error') ?? $errors->first() }}
                </div>
            @endif

            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white dark:border-slate-800 dark:bg-slate-900">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200 text-sm dark:divide-slate-800">
                        <thead class="bg-slate-50 text-left text-slate-500 dark:bg-slate-800/50 dark:text-slate-400">
                            <tr>
                                <th scope="col" class="px-6 py-3 font-semibold">Pengguna</th>
                                <th scope="col" class="px-6 py-3 font-semibold">Terdaftar</th>
                                <th scope="col" class="px-6 py-3 font-semibold">Role saat ini</th>
                                <th scope="col" class="px-6 py-3 font-semibold">Ubah role</th>
                                <th scope="col" class="px-6 py-3 font-semibold">Aksi</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-200 dark:divide-slate-800">
                            @forelse ($users as $user)
                                <tr class="hover:bg-slate-50/60 dark:hover:bg-slate-800/30">
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-3">
                                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-teal-100 text-sm font-semibold text-teal-800 dark:bg-teal-500/20 dark:text-teal-300" aria-hidden="true">
                                                {{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}
                                            </span>
                                            <div class="min-w-0">
                                                <p class="truncate font-semibold text-slate-900 dark:text-slate-100">{{ $user->name }}</p>
                                                <p class="truncate text-slate-500 dark:text-slate-400">{{ $user->email }}</p>
                                            </div>
                                        </div>
                                    </td>

                                    <td class="whitespace-nowrap px-6 py-4 text-slate-600 dark:text-slate-400">
                                        {{ $user->created_at?->format('d M Y') }}
                                    </td>

                                    <td class="whitespace-nowrap px-6 py-4">
                                        @if ($user->isAdmin())
                                            <span class="inline-flex items-center rounded-full bg-teal-50 px-3 py-1 text-xs font-semibold text-teal-800 dark:bg-teal-500/10 dark:text-teal-300">
                                                {{ $user->currentRoleLabel() }}
                                            </span>
                                        @else
                                            <span class="inline-flex items-center rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700 dark:bg-slate-800 dark:text-slate-300">
                                                {{ $user->currentRoleLabel() }}
                                            </span>
                                        @endif
                                    </td>

                                    <td class="px-6 py-4">
                                        @if (auth()->id() === $user->id)
                                            <span class="text-slate-500 dark:text-slate-400">Akun Anda</span>
                                        @else
                                            <form method="POST" action="{{ route('admin.users.role.update', $user) }}" class="flex items-center gap-2">
                                                @csrf
                                                @method('PATCH')

                                                <label for="role-{{ $user->id }}" class="sr-only">Role untuk {{ $user->name }}</label>
                                                <select id="role-{{ $user->id }}" name="role_id" required
                                                        class="rounded-xl border-slate-300 bg-white py-2 text-sm text-slate-900 shadow-sm focus:border-teal-600 focus:ring-teal-600 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100 dark:focus:border-teal-500 dark:focus:ring-teal-500">
                                                    <option value="" disabled @selected($user->role_id === null)>Pilih role</option>
                                                    @foreach ($roles as $role)
                                                        <option value="{{ $role->id }}" @selected($user->role_id === $role->id)>{{ $role->label }}</option>
                                                    @endforeach
                                                </select>

                                                <x-primary-button class="!py-2">Simpan</x-primary-button>
                                            </form>
                                        @endif
                                    </td>

                                    <td class="px-6 py-4">
                                        @if (auth()->id() !== $user->id)
                                            <form method="POST" action="{{ route('admin.users.destroy', $user) }}"
                                                  onsubmit="return confirm('Yakin ingin menghapus akun ini? Tindakan ini tidak dapat dibatalkan.');">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        class="rounded-xl border border-red-300 px-3 py-2 text-sm font-medium text-red-700 hover:bg-red-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-red-600 dark:border-red-800 dark:text-red-300 dark:hover:bg-red-500/10">
                                                    Hapus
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
                                        Belum ada pengguna terdaftar.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div>
                {{ $users->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
