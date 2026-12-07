@php
    $menuItems = \App\Support\Navigation::forUser(Auth::user());

    // Menu khusus Spatial Temporal Analyst untuk PBI #14.
    if (Auth::user()->role?->name === 'analyst') {
        $socialDynamicsUrl = route('social-dynamics.index');

        if (! collect($menuItems)->contains(fn ($item) => ($item['url'] ?? null) === $socialDynamicsUrl)) {
            $menuItems[] = [
                'label' => 'Social Dynamics',
                'url' => $socialDynamicsUrl,
            ];
        }
    }

    // Menu khusus Community Leader untuk dashboard ringkasan aktivitas warga (PBI #15).
    if (Auth::user()->role?->name === 'leader') {
        $leaderDashboardUrl = route('leader.dashboard');

        if (! collect($menuItems)->contains(fn ($item) => ($item['url'] ?? null) === $leaderDashboardUrl)) {
            $menuItems[] = [
                'label' => 'Dashboard Aktivitas Warga',
                'url' => $leaderDashboardUrl,
            ];
        }

        // Menu analisis perubahan sosial dengan Morphogenetic Approach (PBI #16).
        $morphogeneticUrl = route('leader.morphogenetic');

        if (! collect($menuItems)->contains(fn ($item) => ($item['url'] ?? null) === $morphogeneticUrl)) {
            $menuItems[] = [
                'label' => 'Analisis Morphogenetic Approach',
                'url' => $morphogeneticUrl,
            ];
        }

       
        $trackRecordUrl = route('leader.track-record');
        $trackRecordFound = false;

        $menuItems = collect($menuItems)->map(function ($item) use ($trackRecordUrl, &$trackRecordFound) {
            if (mb_strtolower(trim($item['label'] ?? '')) === 'rekam jejak wilayah') {
                $item['url'] = $trackRecordUrl;
                $trackRecordFound = true;
            }

            return $item;
        })->all();

        if (! $trackRecordFound && ! collect($menuItems)->contains(fn ($item) => ($item['url'] ?? null) === $trackRecordUrl)) {
            $menuItems[] = [
                'label' => 'Rekam jejak wilayah',
                'url' => $trackRecordUrl,
            ];
        }
    }

    $featureActive = collect($menuItems)->contains(
        fn ($item) => ! empty($item['url']) && str_starts_with(request()->url(), $item['url'])
    );
@endphp

<nav x-data="{ open: false }" class="sticky top-0 z-40 border-b border-slate-200/80 bg-white/80 backdrop-blur dark:border-slate-800 dark:bg-slate-900/80">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2 rounded-lg focus:outline-none focus-visible:ring-2 focus-visible:ring-teal-600">
                        <x-application-logo class="block h-8 w-8 fill-current text-teal-800 dark:text-teal-400" />
                        <span class="text-base font-bold tracking-tight text-slate-900 dark:text-slate-100">SIGUPM</span>
                    </a>
                </div>

                <div class="hidden gap-1 sm:ms-8 sm:flex sm:items-center">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                        {{ __('Dashboard') }}
                    </x-nav-link>

                    @if (count($menuItems) > 0)
                        <x-dropdown align="left" width="w-72">
                            <x-slot name="trigger">
                                <button type="button" class="inline-flex items-center gap-1 rounded-lg px-3 py-2 text-sm font-medium focus:outline-none focus-visible:ring-2 focus-visible:ring-teal-600 transition duration-150 ease-in-out {{ $featureActive ? 'bg-teal-50 text-teal-800 dark:bg-teal-500/10 dark:text-teal-300' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900 dark:text-slate-300 dark:hover:bg-slate-800 dark:hover:text-white' }}">
                                    <span>{{ __('Fitur') }}</span>
                                    <svg class="fill-current h-4 w-4 text-slate-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" aria-hidden="true">
                                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                    </svg>
                                </button>
                            </x-slot>

                            <x-slot name="content">
                                <div class="w-72 max-w-[calc(100vw-2rem)]">
                                    @foreach ($menuItems as $item)
                                        @if (! empty($item['url']))
                                            <x-dropdown-link :href="$item['url']">
                                                {{ $item['label'] }}
                                            </x-dropdown-link>
                                        @else
                                            <span class="flex cursor-not-allowed items-center justify-between gap-2 px-4 py-2 text-sm text-slate-400 dark:text-slate-500" aria-disabled="true">
                                                <span>{{ $item['label'] }}</span>
                                                <span class="shrink-0 rounded-full bg-slate-100 px-2 py-0.5 text-xs font-medium text-slate-500 dark:bg-slate-800 dark:text-slate-400">Segera hadir</span>
                                            </span>
                                        @endif
                                    @endforeach
                                </div>
                            </x-slot>
                        </x-dropdown>
                    @endif
                </div>
            </div>

            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center gap-2 rounded-full py-1.5 ps-1.5 pe-3 text-sm font-medium text-slate-700 hover:bg-slate-100 focus:outline-none focus-visible:ring-2 focus-visible:ring-teal-600 dark:text-slate-300 dark:hover:bg-slate-800 transition duration-150 ease-in-out">
                            <span class="flex h-8 w-8 items-center justify-center rounded-full bg-teal-100 text-sm font-semibold text-teal-800 dark:bg-teal-500/20 dark:text-teal-300" aria-hidden="true">{{ mb_strtoupper(mb_substr(Auth::user()->name, 0, 1)) }}</span>
                            <span>{{ Auth::user()->name }}</span>
                            <svg class="fill-current h-4 w-4 text-slate-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" aria-hidden="true">
                                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                            </svg>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <div class="border-b border-slate-200 px-4 py-2 text-xs text-slate-500 dark:border-slate-700 dark:text-slate-400">
                            Peran: {{ Auth::user()->role_label }}
                        </div>
                        <x-dropdown-link :href="route('profile.edit')">{{ __('Profile') }}</x-dropdown-link>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">
                                {{ __('Log Out') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" :aria-expanded="open" aria-label="Menu" class="inline-flex items-center justify-center rounded-lg p-2 text-slate-500 hover:bg-slate-100 hover:text-slate-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-teal-600 dark:text-slate-400 dark:hover:bg-slate-800 dark:hover:text-slate-200 transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden">
        <div class="px-3 pt-2 pb-3 space-y-1">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                {{ __('Dashboard') }}
            </x-responsive-nav-link>

            @foreach ($menuItems as $item)
                @if (! empty($item['url']))
                    <x-responsive-nav-link :href="$item['url']" :active="str_starts_with(request()->url(), $item['url'])">
                        {{ $item['label'] }}
                    </x-responsive-nav-link>
                @else
                    <span class="block cursor-not-allowed ps-3 pe-4 py-2 text-base font-medium text-slate-400 dark:text-slate-500" aria-disabled="true">
                        {{ $item['label'] }}
                        <span class="ms-1 text-xs">(Segera hadir)</span>
                    </span>
                @endif
            @endforeach
        </div>

        <div class="pt-4 pb-3 border-t border-slate-200 dark:border-slate-800">
            <div class="px-4">
                <div class="font-semibold text-base text-slate-900 dark:text-slate-100">{{ Auth::user()->name }}</div>
                <div class="font-medium text-sm text-slate-500">{{ Auth::user()->email }}</div>
                <div class="mt-1 text-xs text-slate-500">Peran: {{ Auth::user()->role_label }}</div>
            </div>

            <div class="mt-3 space-y-1 px-3">
                <x-responsive-nav-link :href="route('profile.edit')">{{ __('Profile') }}</x-responsive-nav-link>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-responsive-nav-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">
                        {{ __('Log Out') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>