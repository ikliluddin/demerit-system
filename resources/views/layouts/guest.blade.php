<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ str_replace('SistemMeritDemeritKVDSAZI', 'Sistem Merit Demerit KVDSAZI', config('app.name', 'Sistem Merit Demerit KVDSAZI')) }}</title>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,200..800;1,200..800&display=swap" rel="stylesheet">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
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
                                500: '#6366f1',
                                600: '#4f46e5',
                                700: '#4338ca',
                                800: '#3730a3',
                                900: '#312e81',
                            }
                        }
                    }
                }
            }
        </script>
        <style type="text/tailwindcss">
            .form-control {
                @apply bg-white border border-slate-200 rounded-xl px-4 py-2.5 text-slate-800 placeholder-slate-400 focus:border-brand-500 focus:ring-2 focus:ring-brand-200 transition-all duration-200 shadow-sm text-sm !important;
            }
            .form-label {
                @apply text-slate-700 font-semibold text-xs mb-1.5 uppercase tracking-wide block !important;
            }
            .btn {
                @apply font-semibold text-sm px-5 py-2.5 rounded-xl transition-all duration-200 flex items-center justify-center gap-2 shadow-sm active:scale-95 !important;
            }
            .btn-primary {
                @apply bg-brand-600 hover:bg-brand-700 text-white border-none focus:ring-2 focus:ring-brand-200 !important;
            }
        </style>
        <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
        <script defer src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
        <link rel="shortcut icon" href="{{ asset('favicon/favicon.ico') }}" type="image/x-icon">
        <link rel="icon" href="{{ asset('favicon/favicon.ico') }}" type="image/x-icon">
        <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('assets/apple-touch-icon.png') }}">
        <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('assets/favicon-32x32.png') }}">
        <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('assets/favicon-16x16.png') }}">
        {{-- <link rel="manifest" href="{{ asset('assets/site.webmanifest') }}"> --}}
        <link rel="mask-icon" href="{{ asset('assets/safari-pinned-tab.svg') }}" color="#5bbad5">
        <meta name="msapplication-TileColor" content="#da532c">
        <meta name="theme-color" content="#ffffff">
    </head>
    <body class="font-sans text-gray-900 antialiased bg-slate-50">
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-gradient-to-br from-slate-50 via-slate-100/70 to-indigo-50/30 px-4">
            <div class="mb-4">
                <a href="/">
                    <img src="{{ asset('assets/kv_logo.png') }}" alt="" class="w-64 max-w-full drop-shadow-md" >
                </a>
            </div>

            <div class="w-full sm:max-w-md mt-4 px-8 py-8 bg-white border border-slate-100 shadow-xl rounded-3xl">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>
