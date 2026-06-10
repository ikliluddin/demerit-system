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
        <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0&icon_names=arrow_forward" />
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
            /* Custom Scrollbar */
            ::-webkit-scrollbar {
                width: 6px;
                height: 6px;
            }
            ::-webkit-scrollbar-track {
                background: #f8fafc;
            }
            ::-webkit-scrollbar-thumb {
                background: #cbd5e1;
                border-radius: 9999px;
            }
            ::-webkit-scrollbar-thumb:hover {
                background: #94a3b8;
            }

            /* Customizing Bootstrap to blend with Tailwind */
            .form-control, .form-select {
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
            .btn-secondary {
                @apply bg-slate-100 hover:bg-slate-200 text-slate-700 border-none focus:ring-2 focus:ring-slate-100 !important;
            }
            .btn-success {
                @apply bg-emerald-600 hover:bg-emerald-700 text-white border-none focus:ring-2 focus:ring-emerald-200 !important;
            }
            .btn-danger {
                @apply bg-rose-600 hover:bg-rose-700 text-white border-none focus:ring-2 focus:ring-rose-200 !important;
            }
            .btn-warning {
                @apply bg-amber-500 hover:bg-amber-600 text-white border-none focus:ring-2 focus:ring-amber-200 !important;
            }
            
            /* Table formatting */
            .table-responsive {
                @apply border border-slate-100 rounded-2xl overflow-x-auto shadow-sm bg-white !important;
            }
            .table {
                @apply mb-0 w-full text-slate-700 border-collapse !important;
            }
            .table thead th {
                @apply bg-slate-50/75 border-b border-slate-100 text-slate-500 font-semibold text-xs uppercase tracking-wider py-4 px-6 text-center !important;
            }
            .table tbody td, .table tbody th {
                @apply border-b border-slate-100 py-4 px-6 text-center align-middle text-sm !important;
            }
            .table-striped tbody tr:nth-of-type(odd) {
                @apply bg-slate-50/30 !important;
            }
            .table-striped tbody tr:hover {
                @apply bg-slate-50/80 transition-colors duration-150 !important;
            }

            /* Dropdown and Modals */
            .dropdown-menu {
                @apply bg-white border border-slate-100 rounded-2xl shadow-xl p-2 !important;
            }
            .dropdown-item {
                @apply rounded-xl px-4 py-2.5 text-sm text-slate-700 hover:bg-slate-50 hover:text-slate-900 transition-colors duration-150 !important;
            }
            .modal-content {
                @apply border-none rounded-3xl shadow-2xl overflow-hidden bg-white !important;
            }
            .modal-header {
                @apply border-b border-slate-100 px-6 py-4 bg-slate-50/50 !important;
            }
            .modal-title {
                @apply font-bold text-lg text-slate-800 !important;
            }
            .modal-body {
                @apply p-6 !important;
            }
            .modal-footer {
                @apply border-t border-slate-100 px-6 py-4 bg-slate-50/50 flex gap-2 justify-end !important;
            }

            /* Toasts */
            .toast {
                @apply border-none rounded-2xl shadow-2xl bg-white overflow-hidden !important;
            }
            .toast-header {
                @apply border-b border-slate-50 px-4 py-3 font-semibold !important;
            }
            .toast-body {
                @apply p-4 text-slate-600 text-sm !important;
            }
        </style>
        <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
        <script defer src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
        <script defer src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
        <script defer src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.4.0/jspdf.umd.min.js"></script>
        <script defer src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.25/jspdf.plugin.autotable.min.js"></script>
        <script defer src="{{ asset('assets/script.js') }}"></script>
        <link rel="shortcut icon" href="{{ asset('favicon/favicon.ico') }}" type="image/x-icon">
        <link rel="icon" href="{{ asset('favicon/favicon.ico') }}" type="image/x-icon">
        <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('assets/apple-touch-icon.png') }}">
        <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('assets/favicon-32x32.png') }}">
        <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('assets/favicon-16x16.png') }}">
        <link rel="mask-icon" href="{{ asset('assets/safari-pinned-tab.svg') }}" color="#5bbad5">
        <meta name="msapplication-TileColor" content="#da532c">
        <meta name="theme-color" content="#ffffff">
    </head>
    <body class="font-sans antialiased bg-slate-50 text-slate-800">
        <div class="min-h-screen bg-gradient-to-br from-slate-50 via-slate-100/70 to-indigo-50/30">
            @include('layouts.navigation')

            @isset($header)
                <header class="bg-white/80 backdrop-blur-md border-b border-slate-100 sticky top-16 z-40 shadow-sm">
                    <div class="max-w-7xl mx-auto pt-4 pb-3 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <main>
                {{ $slot }}
            </main>

            {{-- Global back-to-top floating button --}}
            <button id="backToTop" type="button"
                    class="hidden fixed bottom-6 right-6 z-50 bg-blue-600 hover:bg-blue-700 text-white rounded-full shadow-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
                ↑ Top
            </button>

            {{-- Toast container --}}
            <div id="toastContainer" class="position-fixed top-0 end-0 p-3" style="z-index: 1080;"></div>

            {{-- Confirm modal (global) --}}
            <div class="modal fade" id="confirmModal" tabindex="-1" aria-labelledby="confirmModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="confirmModalLabel">Please Confirm</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body" id="confirmModalMessage"></div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="button" class="btn btn-danger" id="confirmModalYes">Yes</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const backToTopBtn = document.getElementById('backToTop');
                if (!backToTopBtn) return;

                window.addEventListener('scroll', () => {
                    if (window.scrollY > 200) backToTopBtn.classList.remove('hidden');
                    else backToTopBtn.classList.add('hidden');
                });

                backToTopBtn.addEventListener('click', () => {
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                });

                initConfirmHandlers();
            });

            // Simple Bootstrap toast helper
            function showToast(type = 'info', message = '') {
                const container = document.getElementById('toastContainer');
                if (!container) return;

                const colors = {
                    success: 'bg-success text-white',
                    error: 'bg-danger text-white',
                    warning: 'bg-warning text-dark',
                    info: 'bg-primary text-white'
                };

                const headerClass = colors[type] || colors.info;
                const toast = document.createElement('div');
                toast.className = 'toast align-items-center show';
                toast.role = 'alert';
                toast.ariaLive = 'assertive';
                toast.ariaAtomic = 'true';
                toast.innerHTML = `
                    <div class="toast-header ${headerClass}">
                        <strong class="me-auto text-white text-capitalize">${type}</strong>
                        <button type="button" class="btn-close btn-close-white ms-2 mb-1" data-bs-dismiss="toast" aria-label="Close"></button>
                    </div>
                    <div class="toast-body">${message}</div>
                `;
                container.appendChild(toast);

                const bsToast = new bootstrap.Toast(toast, { delay: 3000, autohide: true });
                bsToast.show();
                toast.addEventListener('hidden.bs.toast', () => toast.remove());
            }

            // Global confirm modal helper
            function confirmAction(message, onConfirm) {
                const modalEl = document.getElementById('confirmModal');
                const messageEl = document.getElementById('confirmModalMessage');
                const yesBtn = document.getElementById('confirmModalYes');
                if (!modalEl || !messageEl || !yesBtn) {
                    // Fallback to native confirm if modal missing
                    if (confirm(message)) onConfirm?.();
                    return;
                }

                messageEl.textContent = message;
                const modal = bootstrap.Modal.getOrCreateInstance(modalEl);

                const handler = () => {
                    yesBtn.removeEventListener('click', handler);
                    modal.hide();
                    onConfirm?.();
                };

                yesBtn.addEventListener('click', handler);
                modal.show();
            }

            // Convert data-confirm elements to use confirmAction
            function initConfirmHandlers() {
                document.querySelectorAll('[data-confirm]').forEach(el => {
                    if (el.dataset.confirmBound === 'true') return;
                    el.dataset.confirmBound = 'true';

                    if (el.tagName === 'FORM') {
                        el.addEventListener('submit', function (e) {
                            e.preventDefault();
                            const form = this;
                            confirmAction(form.dataset.confirm || 'Are you sure?', () => form.submit());
                        });
                    } else {
                        el.addEventListener('click', function (e) {
                            e.preventDefault();
                            const target = this;
                            confirmAction(target.dataset.confirm || 'Are you sure?', () => {
                                if (target.tagName === 'A' && target.href) window.location.href = target.href;
                                if (target.tagName === 'BUTTON' && target.type === 'submit') target.form?.submit();
                            });
                        });
                    }
                });
            }
        </script>
    </body>
</html>
