<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>KVDSAZI Merit Demerit System</title>

    <!-- Fonts and Bootstrap -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <script defer src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <link rel="shortcut icon" href="{{ asset('favicon/favicon.ico') }}" type="image/x-icon">
    <link rel="icon" href="{{ asset('favicon/favicon.ico') }}" type="image/x-icon">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('assets/apple-touch-icon.png') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('assets/favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('assets/favicon-16x16.png') }}">
    <link rel="manifest" href="{{ asset('assets/site.webmanifest') }}">
    <link rel="mask-icon" href="{{ asset('assets/safari-pinned-tab.svg') }}" color="#5bbad5">
    <meta name="msapplication-TileColor" content="#da532c">
    <meta name="theme-color" content="#ffffff">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Figtree', sans-serif;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            background: #f8f9fa;
        }

        /* Navbar */
        .navbar {
            background: white;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            padding: 1rem 0;
        }

        .navbar-brand img {
            max-width: 200px;
            height: auto;
        }

        @media (max-width: 576px) {
            .navbar-brand img {
                max-width: 150px;
            }
            .navbar .btn {
                padding: 0.5rem 1rem;
                font-size: 0.875rem;
            }
        }

        /* Hero Section */
        .hero-section {
            flex: 1;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 50%, #f093fb 100%);
            padding: 3rem 1rem;
            position: relative;
            overflow: hidden;
        }

        .hero-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg width="60" height="60" xmlns="http://www.w3.org/2000/svg"><circle cx="30" cy="30" r="2" fill="rgba(255,255,255,0.1)"/></svg>');
            opacity: 0.5;
        }

        .hero-content {
            position: relative;
            z-index: 1;
            max-width: 1200px;
            margin: 0 auto;
        }

        .hero-title {
            font-size: 2.5rem;
            font-weight: 700;
            color: white;
            margin-bottom: 1rem;
            line-height: 1.2;
        }

        .hero-subtitle {
            font-size: 1.25rem;
            color: rgba(255,255,255,0.9);
            margin-bottom: 2rem;
            line-height: 1.6;
        }

        @media (max-width: 768px) {
            .hero-title {
                font-size: 1.75rem;
            }
            .hero-subtitle {
                font-size: 1rem;
            }
            .hero-section {
                padding: 2rem 1rem;
            }
        }

        @media (max-width: 576px) {
            .hero-title {
                font-size: 1.5rem;
            }
            .hero-subtitle {
                font-size: 0.9rem;
            }
        }

        /* Buttons */
        .btn-hero {
            padding: 0.75rem 2rem;
            font-size: 1.1rem;
            font-weight: 600;
            border-radius: 50px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
            transition: all 0.3s ease;
        }

        .btn-hero:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0,0,0,0.3);
        }

        @media (max-width: 576px) {
            .btn-hero {
                padding: 0.6rem 1.5rem;
                font-size: 1rem;
                width: 100%;
                margin-bottom: 0.5rem;
            }
        }

        /* Feature Cards */
        .features-section {
            padding: 4rem 1rem;
            background: white;
        }

        .feature-card {
            background: white;
            border-radius: 15px;
            padding: 2rem;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
            height: 100%;
            border: 1px solid #f0f0f0;
        }

        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
        }

        .feature-icon {
            width: 60px;
            height: 60px;
            margin: 0 auto 1.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 15px;
        }

        .feature-icon.primary {
            background: #e3f2fd;
            color: #1976d2;
        }

        .feature-icon.danger {
            background: #ffebee;
            color: #d32f2f;
        }

        .feature-icon.success {
            background: #e8f5e9;
            color: #388e3c;
        }

        .feature-card h4 {
            font-size: 1.25rem;
            font-weight: 600;
            margin-bottom: 1rem;
            color: #333;
        }

        .feature-card p {
            color: #666;
            line-height: 1.6;
            margin: 0;
        }

        @media (max-width: 768px) {
            .features-section {
                padding: 2rem 1rem;
            }
            .feature-card {
                padding: 1.5rem;
                margin-bottom: 1.5rem;
            }
        }

        /* Footer */
        footer {
            background: linear-gradient(135deg, #1e3a8a 0%, #1e40af 100%);
            color: white;
            padding: 2rem 1rem;
            text-align: center;
        }

        footer p {
            margin: 0.25rem 0;
        }

        @media (max-width: 576px) {
            footer {
                padding: 1.5rem 1rem;
                font-size: 0.875rem;
            }
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center w-100">
                <a class="navbar-brand" href="{{ route('welcome') }}">
                    <img src="{{ asset('assets/kv_logo.png') }}" alt="KVDSAZI Logo">
                </a>

                @if (Route::has('login'))
                    <div>
                        @auth
                            <a href="{{ url('/dashboard') }}" class="btn btn-primary">
                                {{ __('Dashboard') }}
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="btn btn-primary">
                                {{ __('Log in') }}
                            </a>
                        @endauth
                    </div>
                @endif
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="hero-content">
            <div class="text-center text-white">
                <h1 class="hero-title">{{ __('KVDSAZI Merit Demerit System') }}</h1>
                <p class="hero-subtitle">
                    {{ __('Efficiently manage and track student merit and demerit records with our comprehensive system') }}
                </p>

                {{-- View student profile by IC (no login – for student/parent) --}}
                <div class="mt-4 pt-3 border-top border-white border-2">
                    <p class="text-white mb-2 small opacity-90">{{ __('View student profile') }}</p>
                    <form action="{{ route('student.view.by.ic') }}" method="POST" class="d-flex flex-wrap justify-content-center gap-2 align-items-end">
                        @csrf
                        <div class="form-group mb-0">
                            <label for="view_ic" class="form-label text-white small mb-1">{{ __('Student IC No.') }}</label>
                            <input type="text" name="ic" id="view_ic" class="form-control form-control-lg" placeholder="e.g. 050101011234" value="{{ old('ic') }}" maxlength="255" required>
                            @error('ic')
                                <span class="text-white small d-block mt-1">{{ $message }}</span>
                            @enderror
                        </div>
                        <button type="submit" class="btn btn-light btn-hero py-2">{{ __('View Profile') }}</button>
                    </form>
                    @if (session('error'))
                        <p class="text-white small mt-2 mb-0">{{ session('error') }}</p>
                    @endif
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features-section">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="fw-bold mb-3" style="color: #333; font-size: 2rem;">Key Features</h2>
                <p class="text-muted">Everything you need to manage student records effectively</p>
            </div>

            <div class="row g-4">
                <div class="col-md-4 col-sm-6">
                    <div class="feature-card">
                        <div class="feature-icon primary">
                            <svg width="32" height="32" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <h4>Track Merit Points</h4>
                        <p>Record and monitor student contributions, achievements, and positive behaviors with ease.</p>
                    </div>
                </div>

                <div class="col-md-4 col-sm-6">
                    <div class="feature-card">
                        <div class="feature-icon danger">
                            <svg width="32" height="32" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                            </svg>
                        </div>
                        <h4>Manage Offenses</h4>
                        <p>Keep detailed records of student offenses and automatically calculate demerit points.</p>
                    </div>
                </div>

                <div class="col-md-4 col-sm-6">
                    <div class="feature-card">
                        <div class="feature-icon success">
                            <svg width="32" height="32" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                        </div>
                        <h4>Generate Reports</h4>
                        <p>Create comprehensive reports, export data, and analyze student performance trends.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container">
            <p class="fw-semibold mb-1">&copy; {{ date('Y') }} {{ __('KVDSAZI Merit Demerit System') }}</p>
            <p class="mb-0 opacity-75 small">All rights reserved</p>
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
