<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'NW Express Laundry - Bersih, Rapi, Wangi & Cepat, Kami Solusinya!')</title>
    <meta name="description" content="@yield('meta_description', 'Layanan laundry kiloan dan satuan premium di 6 cabang resmi Pekanbaru dengan fasilitas antar-jemput gratis radius 4 km.')">

    <!-- Favicon -->
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">

    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <!-- Leaflet.js CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />

    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.8/dist/cdn.min.js"></script>

    <!-- Compiled CSS & JS via Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Pure CSS Scroll Reveal Animation -->
    <style>
        .reveal-on-scroll {
            opacity: 0;
            transform: translateY(24px);
            transition: opacity 0.6s ease-out, transform 0.6s ease-out;
            will-change: opacity, transform;
        }
        .reveal-on-scroll.is-revealed {
            opacity: 1;
            transform: translateY(0);
        }
        .stagger-1 { transition-delay: 100ms; }
        .stagger-2 { transition-delay: 200ms; }
        .stagger-3 { transition-delay: 300ms; }
        .stagger-4 { transition-delay: 400ms; }
        .stagger-5 { transition-delay: 500ms; }
        .stagger-6 { transition-delay: 600ms; }
    </style>

    @stack('styles')
</head>
<body class="bg-[#FFFFFF] text-[#0B1F3A] antialiased min-h-screen flex flex-col font-sans selection:bg-[#EAB308] selection:text-[#0B1F3A]">

    <!-- Header / Navbar Sticky -->
    <x-navbar :profile="$profile ?? null" />

    <!-- Main Content -->
    <main class="flex-grow pt-20">
        @yield('content')
    </main>

    <!-- Footer -->
    <x-footer :profile="$profile ?? null" :outlets="$outlets ?? collect()" />

    <!-- Leaflet JS -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>

    <!-- Pop-up Modal Form Order 3-Step -->
    <div id="orderModal"
         class="fixed inset-0 z-50 hidden overflow-y-auto bg-black/60 backdrop-blur-xs transition-opacity duration-300"
         aria-modal="true"
         role="dialog"
         onclick="if(event.target === this) closeOrderModal()">
        <div class="min-h-screen px-4 py-8 flex items-center justify-center">
            <div class="relative w-full max-w-xl animate-fade-in" onclick="event.stopPropagation()">
                <x-order-form :outlets="$outlets ?? collect()" :isModal="true" id="modal-order-form-component" />
            </div>
        </div>
    </div>

    <!-- Global Modal Helpers -->
    <script>
        function openOrderModal(outletId = null, serviceName = null, speed = null) {
            const modal = document.getElementById('orderModal');
            if (modal) {
                modal.classList.remove('hidden');
                document.body.style.overflow = 'hidden';

                if (outletId || serviceName) {
                    window.dispatchEvent(new CustomEvent('open-order-form', {
                        detail: { outletId, serviceName, speed }
                    }));
                }
            }
        }

        function closeOrderModal() {
            const modal = document.getElementById('orderModal');
            if (modal) {
                modal.classList.add('hidden');
                document.body.style.overflow = '';
            }
        }

        // Close modal on Escape key
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') closeOrderModal();
        });
    </script>

    <!-- Scroll Reveal Observer (Pure JS, zero external dependencies) -->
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
                    threshold: 0.12,
                    rootMargin: '0px 0px -40px 0px'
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
