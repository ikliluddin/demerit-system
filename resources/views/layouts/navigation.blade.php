<nav x-data="{ open: false }" class="bg-white/85 backdrop-blur-md border-b border-slate-100 sticky top-0 z-50 shadow-sm">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16 sm:h-20">
            <div class="flex items-center gap-6">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}" class="transition-transform duration-200 hover:scale-105">
                        <img src="{{ asset('assets/kv_logo.png') }}" alt="KVDSAZI Logo" class="h-9 sm:h-11 w-auto object-contain">
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden lg:flex items-center space-x-1 ml-6">
                    <x-nav-link 
                        :href="route('dashboard')" 
                        :active="request()->routeIs('dashboard')"
                        class="px-4 py-2 rounded-xl text-sm font-semibold transition-all duration-200"
                    >
                        {{ __('Dashboard') }}
                    </x-nav-link>
                    
                    <x-nav-link 
                        :href="route('students')" 
                        :active="request()->routeIs('students') || request()->routeIs('students.show')"
                        class="px-4 py-2 rounded-xl text-sm font-semibold transition-all duration-200"
                    >
                        {{ __('Students') }}
                    </x-nav-link>
                    
                    <x-nav-link 
                        :href="route('contribution')"
                        :active="request()->routeIs('contribution') || request()->routeIs('contribution.add') || request()->routeIs('contribution.edit')"
                        class="px-4 py-2 rounded-xl text-sm font-semibold transition-all duration-200"
                    >
                        {{ __('Contributions') }}
                    </x-nav-link>
                    
                    <x-nav-link 
                        :href="route('offense')"
                        :active="request()->routeIs('offense') || request()->routeIs('offense.add') || request()->routeIs('offense.edit')"
                        class="px-4 py-2 rounded-xl text-sm font-semibold transition-all duration-200"
                    >
                        {{ __('Offenses') }}
                    </x-nav-link>

                    @if (Auth::user() && Auth::user()->role === 'admin')
                        <x-nav-link 
                            :href="route('users')" 
                            :active="request()->routeIs('users') || request()->routeIs('users.show')"
                            class="px-4 py-2 rounded-xl text-sm font-semibold transition-all duration-200"
                        >
                            {{ __('Users') }}
                        </x-nav-link>
                    @endif
                </div>
            </div>

            <!-- Settings & Quick Actions Dropdown -->
            <div class="hidden lg:flex lg:items-center lg:ms-6 gap-5">
                @php
                    $lowMeritCount = \App\Models\Student::where('merit_points', '<=', 20)->count();
                @endphp

                <!-- Mail icon / Low merit warnings -->
                <a href="{{ route('mail') }}" class="relative p-2 text-slate-500 hover:text-slate-700 bg-slate-50 hover:bg-slate-100 rounded-xl transition-all duration-200" title="Low merit warnings">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                    </svg>
                    @if($lowMeritCount > 0)
                        <span class="absolute -top-1 -right-1.5 flex h-4 w-4 items-center justify-center rounded-full bg-rose-500 text-[9px] font-extrabold text-white animate-pulse">
                            {{ $lowMeritCount }}
                        </span>
                    @endif
                </a>

                <!-- Profile Dropdown -->
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center gap-2 px-3 py-1.5 rounded-xl border border-slate-100 bg-slate-50 hover:bg-slate-100 text-sm font-semibold text-slate-600 transition duration-200 focus:outline-none">
                            <div class="w-6 h-6 rounded-full bg-brand-500 text-white flex items-center justify-center text-xs font-bold shadow-sm">
                                {{ strtoupper(substr(Auth::user()->name ?? 'G', 0, 1)) }}
                            </div>
                            <div class="max-w-[100px] truncate">{{ Auth::user()->name ?? 'Guest' }}</div>
                            <svg class="fill-current h-4 w-4 text-slate-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                            </svg>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <!-- Profile link -->
                        <x-dropdown-link :href="route('profile.edit')" class="font-medium text-slate-700">
                            {{ __('My Profile') }}
                        </x-dropdown-link>

                        <div class="border-t border-slate-100 my-1"></div>

                        <!-- Authentication -->
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault(); this.closest('form').submit();"
                                    class="font-medium text-rose-600 hover:bg-rose-50/50">
                                {{ __('Log Out') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Hamburger -->
            <div class="-me-2 flex items-center lg:hidden gap-3">
                <!-- Notifications icon on mobile -->
                @php
                    $lowMeritCount = \App\Models\Student::where('merit_points', '<=', 20)->count();
                @endphp
                <a href="{{ route('mail') }}" class="relative p-2 text-slate-500 hover:text-slate-700 bg-slate-50 rounded-xl transition duration-200">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                    </svg>
                    @if($lowMeritCount > 0)
                        <span class="absolute -top-1 -right-1 flex h-4 w-4 items-center justify-center rounded-full bg-rose-500 text-[8px] font-extrabold text-white">
                            {{ $lowMeritCount }}
                        </span>
                    @endif
                </a>

                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-xl text-slate-500 hover:text-slate-600 hover:bg-slate-100 focus:outline-none transition duration-150">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden lg:hidden border-t border-slate-100 bg-white/95 backdrop-blur-md">
        <div class="pt-2 pb-3 space-y-1 px-4">
            <x-responsive-nav-link 
                :href="route('dashboard')" 
                :active="request()->routeIs('dashboard')"
                class="rounded-xl px-4 py-2 text-sm font-semibold block transition duration-200"
            >
                {{ __('Dashboard') }}
            </x-responsive-nav-link>

            <x-responsive-nav-link 
                :href="route('students')" 
                :active="request()->routeIs('students') || request()->routeIs('students.show')"
                class="rounded-xl px-4 py-2 text-sm font-semibold block transition duration-200"
            >
                {{ __('Students') }}
            </x-responsive-nav-link>

            <x-responsive-nav-link 
                :href="route('contribution')" 
                :active="request()->routeIs('contribution') || request()->routeIs('contribution.add') || request()->routeIs('contribution.edit')"
                class="rounded-xl px-4 py-2 text-sm font-semibold block transition duration-200"
            >
                {{ __('Contributions') }}
            </x-responsive-nav-link>

            <x-responsive-nav-link 
                :href="route('offense')" 
                :active="request()->routeIs('offense') || request()->routeIs('offense.add') || request()->routeIs('offense.edit')"
                class="rounded-xl px-4 py-2 text-sm font-semibold block transition duration-200"
            >
                {{ __('Offenses') }}
            </x-responsive-nav-link>

            @if (Auth::user() && Auth::user()->role === 'admin')
                <x-responsive-nav-link 
                    :href="route('users')" 
                    :active="request()->routeIs('users') || request()->routeIs('users.show')"
                    class="rounded-xl px-4 py-2 text-sm font-semibold block transition duration-200"
                >
                    {{ __('Users') }}
                </x-responsive-nav-link>
            @endif
        </div>

        <!-- Responsive Settings Options -->
        <div class="pt-4 pb-4 border-t border-slate-100 bg-slate-50/50 px-4 rounded-b-2xl">
            <div class="flex items-center gap-3 px-4 mb-3">
                <div class="w-9 h-9 rounded-full bg-brand-500 text-white flex items-center justify-center text-sm font-bold shadow-sm">
                    {{ strtoupper(substr(Auth::user()->name ?? 'G', 0, 1)) }}
                </div>
                <div>
                    <div class="font-bold text-sm text-slate-800">{{ Auth::user()->name }}</div>
                    <div class="text-xs text-slate-500">{{ Auth::user()->email }}</div>
                </div>
            </div>

            <div class="space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')" class="rounded-xl px-4 py-2 text-sm font-semibold block transition duration-200">
                    {{ __('My Profile') }}
                </x-responsive-nav-link>

                <!-- Authentication -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-responsive-nav-link :href="route('logout')"
                            onclick="event.preventDefault(); this.closest('form').submit();"
                            class="rounded-xl px-4 py-2 text-sm font-semibold block text-rose-600 transition duration-200 hover:bg-rose-50/50">
                        {{ __('Log Out') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>
