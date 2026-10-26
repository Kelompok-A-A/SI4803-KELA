<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold tracking-tight text-slate-900 dark:text-slate-100">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="rounded-2xl border border-slate-200 bg-white p-6 dark:border-slate-800 dark:bg-slate-900 sm:p-8">
                <p class="text-2xl font-bold tracking-tight text-slate-900 dark:text-slate-100">
                    {{ __('Welcome back, :name', ['name' => \Illuminate\Support\Str::before(Auth::user()->name, ' ')]) }}
                </p>
                <p class="mt-1 text-sm text-slate-600 dark:text-slate-400">
                    {{ __("You're logged in!") }}
                </p>
            </div>
        </div>
    </div>
</x-app-layout>
