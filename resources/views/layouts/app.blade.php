<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) ?: 'id' }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'NW Express Laundry - Bersih, Rapi, Wangi & Cepat, Kami Solusinya!')</title>
    <meta name="description" content="@yield('meta_description', 'Layanan laundry kiloan dan satuan profesional di 6 cabang resmi Pekanbaru dengan fasilitas antar-jemput gratis radius 4 km.')">

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">

    <!-- Google Fonts: Plus Jakarta Sans & JetBrains Mono -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Leaflet.js CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />

    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.8/dist/cdn.min.js"></script>

    <!-- Leaflet JS (deferred to prevent render blocking) -->
    <script defer src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>

    <!-- Compiled CSS & JS via Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Subtle Scroll Reveal -->
    <style>
        .reveal-on-scroll {
            opacity: 0;
            transform: translateY(14px);
            transition: opacity 0.35s ease-out, transform 0.35s ease-out;
        }
        .reveal-on-scroll.is-revealed {
            opacity: 1;
            transform: translateY(0);
        }
        .stagger-1 { transition-delay: 50ms; }
        .stagger-2 { transition-delay: 100ms; }
        .stagger-3 { transition-delay: 150ms; }
        .stagger-4 { transition-delay: 200ms; }
    </style>

    @stack('styles')
</head>
<body class="bg-[#FFFFFF] text-[#0B1F3A] antialiased min-h-screen flex flex-col font-sans selection:bg-[#EAB308] selection:text-[#0B1F3A]">

    <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-50 focus:px-4 focus:py-2 focus:bg-[#0B1F3A] focus:text-white focus:rounded-lg focus:text-sm focus:font-semibold">
        Lewati ke konten utama
    </a>

    <!-- Header / Navbar Sticky -->
    <x-navbar :profile="$profile ?? null" />

    <!-- Main Content -->
    <main id="main-content" class="flex-grow pt-20">
        @yield('content')
    </main>

    <!-- Footer -->
    <x-footer :profile="$profile ?? null" :outlets="$outlets ?? collect()" />

    <!-- Pop-up Modal Form Order 3-Step -->
    <div id="orderModal"
         class="fixed inset-0 z-[60] hidden overflow-y-auto bg-[#0B1F3A]/65 transition-opacity duration-200"
         aria-modal="true"
         role="dialog"
         aria-label="Form Pemesanan Antar Jemput"
         onclick="if(event.target === this) requestCloseOrderModal()">
        <div class="min-h-screen px-4 py-8 flex items-center justify-center"
             onclick="if(event.target === this) requestCloseOrderModal()">
            <div class="relative w-full max-w-xl" onclick="event.stopPropagation()">
                <x-order-form :outlets="$outlets ?? collect()" :isModal="true" id="modal-order-form-component" />
            </div>
        </div>
    </div>

    <!-- Global Modal Helpers -->
    <script>
        function openOrderModal(outletId = null, serviceName = null, speed = null, serviceId = null) {
            const modal = document.getElementById('orderModal');
            if (modal) {
                modal.classList.remove('hidden');
                document.body.style.overflow = 'hidden';

                window.dispatchEvent(new CustomEvent('open-order-form', {
                    detail: { outletId, serviceName, speed, serviceId }
                }));
            }
        }

        function requestCloseOrderModal() {
            const modal = document.getElementById('orderModal');
            if (!modal || modal.classList.contains('hidden')) return;
            window.dispatchEvent(new CustomEvent('request-close-order-modal'));
        }

        function forceCloseOrderModal() {
            const modal = document.getElementById('orderModal');
            if (modal) {
                modal.classList.add('hidden');
                document.body.style.overflow = '';
            }
        }

        // Backward-compatible alias routes through confirmation popup
        function closeOrderModal() {
            requestCloseOrderModal();
        }

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                const modal = document.getElementById('orderModal');
                if (modal && !modal.classList.contains('hidden')) {
                    requestCloseOrderModal();
                }
            }
        });
    </script>

    <!-- Scroll Reveal Observer -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            if ('IntersectionObserver' in window) {
                const observer = new IntersectionObserver((entries, obs) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('is-revealed');
                            obs.unobserve(entry.target);
                        }
                    });
                }, {
                    threshold: 0.08,
                    rootMargin: '0px 0px -24px 0px'
                });

                document.querySelectorAll('.reveal-on-scroll').forEach(el => {
                    observer.observe(el);
                });
            } else {
                document.querySelectorAll('.reveal-on-scroll').forEach(el => {
                    el.classList.add('is-revealed');
                });
            }
        });
    </script>

    @stack('scripts')
</body>
</html>
