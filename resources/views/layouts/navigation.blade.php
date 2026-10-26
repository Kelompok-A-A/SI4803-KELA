<nav x-data="{ open: false }" class="sticky top-0 z-40 border-b border-slate-200/80 bg-white/80 backdrop-blur dark:border-slate-800 dark:bg-slate-900/80">
    <!-- Primary Navigation Menu -->
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2 rounded-lg focus:outline-none focus-visible:ring-2 focus-visible:ring-teal-600">
                        <x-application-logo class="block h-8 w-8 fill-current text-teal-800 dark:text-teal-400" />
                        <span class="text-base font-bold tracking-tight text-slate-900 dark:text-slate-100">SIGUPM</span>
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden gap-1 sm:ms-8 sm:flex sm:items-center">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                        {{ __('Dashboard') }}
                    </x-nav-link>

                                        @if (Auth::user()->isAdmin())
                        <x-nav-link :href="route('admin.users.index')" :active="request()->routeIs('admin.users.*')">
                            {{ __('Kelola Role') }}
                        </x-nav-link>
                        <x-nav-link :href="route('admin.event-classifications.index')" :active="request()->routeIs('admin.event-classifications.*')">
                            {{ __('Klasifikasi Event') }}
                        </x-nav-link>
                    @endif

                    @if (Auth::user()->isAnalyst())
                        <x-nav-link :href="route('events.verification.index')" :active="request()->routeIs('events.verification.*')">
                            {{ __('Verifikasi Event') }}
                        </x-nav-link>
                    @endif
                </div>
            </div>

            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                {{ __('Dashboard') }}
            </x-responsive-nav-link>

                        @if (Auth::user()->isAdmin())
                <x-responsive-nav-link :href="route('admin.users.index')" :active="request()->routeIs('admin.users.*')">
                    {{ __('Kelola Role') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin.event-classifications.index')" :active="request()->routeIs('admin.event-classifications.*')">
                    {{ __('Klasifikasi Event') }}
                </x-responsive-nav-link>
            @endif

            @if (Auth::user()->isAnalyst())
                <x-responsive-nav-link :href="route('events.verification.index')" :active="request()->routeIs('events.verification.*')">
                    {{ __('Verifikasi Event') }}
                </x-responsive-nav-link>
            @endif
        </div>

        <!-- Responsive Settings Options -->
        <div class="pt-4 pb-3 border-t border-slate-200 dark:border-slate-800">
            <div class="px-4">
                <div class="font-semibold text-base text-slate-900 dark:text-slate-100">{{ Auth::user()->name }}</div>
                <div class="font-medium text-sm text-slate-500">{{ Auth::user()->email }}</div>
            </div>

            <div class="mt-3 space-y-1 px-3">
                <x-responsive-nav-link :href="route('profile.edit')">
                    {{ __('Profile') }}
                </x-responsive-nav-link>

                <!-- Authentication -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <x-responsive-nav-link :href="route('logout')"
                            onclick="event.preventDefault();
                                        this.closest('form').submit();">
                        {{ __('Log Out') }}
                    </x-responsive-nav-link>
