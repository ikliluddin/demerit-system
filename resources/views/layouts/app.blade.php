<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ str_replace('SistemMeritDemeritKVDSAZI', 'Sistem Merit Demerit KVDSAZI', config('app.name', 'Sistem Merit Demerit KVDSAZI')) }}</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
        <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0&icon_names=arrow_forward" />
        <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
        <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
        <script defer src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
        <script defer src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
        <script defer src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.4.0/jspdf.umd.min.js"></script>
        <script defer src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.25/jspdf.plugin.autotable.min.js"></script>
        <script defer src="{{ asset('assets/script.js') }}"></script>
        <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
        <link rel="shortcut icon" href="{{ asset('favicon/favicon.ico') }}" type="image/x-icon">
        <link rel="icon" href="{{ asset('favicon/favicon.ico') }}" type="image/x-icon">
        <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('assets/apple-touch-icon.png') }}">
        <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('assets/favicon-32x32.png') }}">
        <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('assets/favicon-16x16.png') }}">
        <link rel="mask-icon" href="{{ asset('assets/safari-pinned-tab.svg') }}" color="#5bbad5">
        <meta name="msapplication-TileColor" content="#da532c">
        <meta name="theme-color" content="#ffffff">
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen bg-gray-100">
            @include('layouts.navigation')

            @isset($header)
                <header class="bg-white shadow">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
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
