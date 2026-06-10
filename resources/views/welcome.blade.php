<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>KVDSAZI Merit Demerit System</title>

    <!-- Fonts and Icons -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,200..800;1,200..800&display=swap" rel="stylesheet">
    <link rel="shortcut icon" href="{{ asset('favicon/favicon.ico') }}" type="image/x-icon">
    <link rel="icon" href="{{ asset('favicon/favicon.ico') }}" type="image/x-icon">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('assets/apple-touch-icon.png') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('assets/favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('assets/favicon-16x16.png') }}">

    <!-- Tailwind CSS v3 JIT CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            50: '#f5f7ff',
                            100: '#ebf0fe',
                            200: '#dbe3fe',
                            300: '#bfcefc',
                            400: '#9cb1fa',
                            500: '#6366f1', // Indigo 500
                            600: '#4f46e5', // Indigo 600
                            700: '#4338ca', // Indigo 700
                            800: '#3730a3',
                            900: '#312e81',
                        }
                    }
                }
            }
        }
    </script>
</head>
<body class="font-sans antialiased text-slate-800 bg-slate-50 min-h-screen flex flex-col">

    <!-- Header Navbar -->
    <nav class="bg-white/80 backdrop-blur-md sticky top-0 z-50 border-b border-slate-100 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16 sm:h-20">
                <div class="flex-shrink-0">
                    <a href="{{ route('welcome') }}">
                        <img src="{{ asset('assets/kv_logo.png') }}" alt="KVDSAZI Logo" class="h-10 sm:h-12 w-auto object-contain">
                    </a>
                </div>

                @if (Route::has('login'))
                    <div>
                        @auth
                            <a href="{{ url('/dashboard') }}" class="inline-flex items-center justify-center px-5 py-2.5 rounded-xl text-sm font-semibold text-white bg-brand-600 hover:bg-brand-700 transition duration-200 shadow-sm active:scale-95">
                                {{ __('Dashboard') }}
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="inline-flex items-center justify-center px-5 py-2.5 rounded-xl text-sm font-semibold text-white bg-brand-600 hover:bg-brand-700 transition duration-200 shadow-sm active:scale-95">
                                {{ __('Log in') }}
                            </a>
                        @endauth
                    </div>
                @endif
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="relative bg-slate-900 overflow-hidden py-16 sm:py-24 lg:py-32 flex-1 flex items-center">
        <!-- Abstract glowing backgrounds -->
        <div class="absolute top-0 left-1/4 w-96 h-96 bg-brand-600/20 rounded-full blur-3xl -translate-y-12"></div>
        <div class="absolute bottom-0 right-1/4 w-96 h-96 bg-indigo-500/10 rounded-full blur-3xl translate-y-12"></div>
        
        <!-- Dot Pattern -->
        <div class="absolute inset-0 bg-[radial-gradient(#ffffff0a_1px,transparent_1px)] [background-size:16px_16px] pointer-events-none"></div>

        <div class="relative max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-3xl sm:text-5xl lg:text-6xl font-extrabold text-white tracking-tight leading-tight">
                {{ __('KVDSAZI Merit Demerit System') }}
            </h1>
            <p class="mt-4 sm:mt-6 text-base sm:text-lg lg:text-xl text-slate-300 max-w-2xl mx-auto leading-relaxed">
                {{ __('Efficiently manage and track student merit and demerit records with our comprehensive system') }}
            </p>

            <!-- Search student profile (no login) -->
            <div class="mt-10 max-w-xl mx-auto bg-white/10 backdrop-blur-md p-6 sm:p-8 rounded-3xl border border-white/10 shadow-2xl">
                <p class="text-white text-sm font-semibold mb-4 tracking-wide uppercase text-left sm:text-center">{{ __('Student Profile Lookup') }}</p>
                <form action="{{ route('student.view.by.ic') }}" method="POST" class="flex flex-col sm:flex-row gap-3 items-stretch sm:items-end">
                    @csrf
                    <div class="flex-1 text-left">
                        <label for="view_ic" class="block text-slate-200 text-xs font-semibold uppercase tracking-wider mb-2">{{ __('Student IC No.') }}</label>
                        <input 
                            type="text" 
                            name="ic" 
                            id="view_ic" 
                            class="w-full bg-slate-950/40 border border-slate-700/60 rounded-xl px-4 py-3 text-white placeholder-slate-400 focus:border-brand-500 focus:ring-2 focus:ring-brand-200 transition-all duration-200 text-sm focus:outline-none" 
                            placeholder="e.g. 050101011234" 
                            value="{{ old('ic') }}" 
                            maxlength="255"  
                            required
                        >
                    </div>
                    <button type="submit" class="bg-white hover:bg-slate-100 text-slate-900 font-semibold px-6 py-3 rounded-xl transition duration-200 text-sm shadow-md active:scale-95 flex items-center justify-center gap-2">
                        <span>{{ __('View Profile') }}</span>
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                        </svg>
                    </button>
                </form>

                @error('ic')
                    <span class="text-rose-400 text-xs text-left block mt-3 font-medium">{{ $message }}</span>
                @enderror
                @if (session('error'))
                    <span class="text-rose-400 text-xs text-left block mt-3 font-medium">{{ session('error') }}</span>
                @endif
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="py-16 sm:py-24 bg-white border-t border-slate-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12 sm:mb-16">
                <h2 class="text-2xl sm:text-4xl font-extrabold text-slate-900 tracking-tight">
                    Key Features
                </h2>
                <p class="mt-3 text-sm sm:text-base text-slate-500 max-w-xl mx-auto">
                    Everything you need to manage student records effectively
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Feature 1 -->
                <div class="bg-slate-50 border border-slate-100 rounded-3xl p-8 hover:translate-y-[-4px] hover:shadow-xl transition-all duration-300 flex flex-col items-center text-center">
                    <div class="w-14 h-14 bg-indigo-50 text-indigo-600 rounded-2xl flex items-center justify-center mb-6 shadow-sm border border-indigo-100/50">
                        <svg width="28" height="28" fill="none" stroke="currentColor" viewBox="0 0 24 24" class="stroke-2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-slate-800 mb-3">Track Merit Points</h3>
                    <p class="text-sm text-slate-600 leading-relaxed">
                        Record and monitor student contributions, achievements, and positive behaviors with ease.
                    </p>
                </div>

                <!-- Feature 2 -->
                <div class="bg-slate-50 border border-slate-100 rounded-3xl p-8 hover:translate-y-[-4px] hover:shadow-xl transition-all duration-300 flex flex-col items-center text-center">
                    <div class="w-14 h-14 bg-rose-50 text-rose-600 rounded-2xl flex items-center justify-center mb-6 shadow-sm border border-rose-100/50">
                        <svg width="28" height="28" fill="none" stroke="currentColor" viewBox="0 0 24 24" class="stroke-2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-slate-800 mb-3">Manage Offenses</h3>
                    <p class="text-sm text-slate-600 leading-relaxed">
                        Keep detailed records of student offenses and automatically calculate demerit points.
                    </p>
                </div>

                <!-- Feature 3 -->
                <div class="bg-slate-50 border border-slate-100 rounded-3xl p-8 hover:translate-y-[-4px] hover:shadow-xl transition-all duration-300 flex flex-col items-center text-center">
                    <div class="w-14 h-14 bg-emerald-50 text-emerald-600 rounded-2xl flex items-center justify-center mb-6 shadow-sm border border-emerald-100/50">
                        <svg width="28" height="28" fill="none" stroke="currentColor" viewBox="0 0 24 24" class="stroke-2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-slate-800 mb-3">Generate Reports</h3>
                    <p class="text-sm text-slate-600 leading-relaxed">
                        Create comprehensive reports, export data, and analyze student performance trends.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-slate-900 border-t border-slate-800 py-8 text-center text-slate-400">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <p class="text-sm font-semibold">&copy; {{ date('Y') }} {{ __('KVDSAZI Merit Demerit System') }}</p>
            <p class="text-xs opacity-75 mt-1">All rights reserved</p>
        </div>
    </footer>

    <script>
        function updateUserStats() {
            fetch("{{ route('user.stats') }}")
                .then(response => response.json())
                .then(data => {
                    if (document.getElementById("totalUsers")) {
                        document.getElementById("totalUsers").innerText = data.totalUsers;
                    }
                    if (document.getElementById("activeUsers")) {
                        document.getElementById("activeUsers").innerText = data.activeUsers;
                    }
                })
                .catch(err => console.log('Stats update failed'));
        }

        if (typeof route !== 'undefined' && route('user.stats')) {
            setInterval(updateUserStats, 5000);
        }
    </script>
</body>
</html>
