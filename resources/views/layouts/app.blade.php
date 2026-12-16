<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'My App')</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href="https://fonts.googleapis.com/css2?family=Libre+Franklin:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    <script src="https://cdn.tailwindcss.com"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#3E3E40',
                        secondary: '#97A0A1',
                        tertiary: "#D2C9D5",
                        background: "#F2F2F2",
                        border: "#727070"
                    },

                    backgroundImage: {
                        'dash-dot': 'repeating-linear-gradient(to right, rgba(0,0,0,0.4) 0 8px, transparent 8px 12px, rgba(0,0,0,0.4) 12px 20px, transparent 20px 24px, rgba(0,0,0,0.4) 24px 26px, transparent 20px 30px)',

                        'dash-dot-black': 'repeating-linear-gradient(to right, rgba(0,0,0) 0 8px, transparent 8px 12px, rgba(0,0,0) 12px 20px, transparent 20px 24px, rgba(0,0,0) 24px 26px, transparent 20px 30px)',

                        'dash-dot-white': 'repeating-linear-gradient(to right, rgba(255,255,255,0.4) 0 8px, transparent 8px 12px, rgba(255,255,255,0.4) 12px 20px, transparent 20px 24px, rgba(255,255,255,0.4) 24px 26px, transparent 26px 30px)',

                        'dash-dot-h': 'repeating-linear-gradient(to right, rgba(0,0,0,0.4) 0 8px, transparent 8px 12px, rgba(0,0,0,0.4) 12px 20px, transparent 20px 24px, rgba(0,0,0,0.4) 24px 26px, transparent 26px 30px)',

                        'dash-dot-v': 'repeating-linear-gradient(to bottom, rgba(0,0,0,0.4) 0 8px, transparent 8px 12px, rgba(0,0,0,0.4) 12px 20px, transparent 20px 24px, rgba(0,0,0,0.4) 24px 26px, transparent 26px 30px)',

                        'dash-dot-v-black': 'repeating-linear-gradient(to bottom, rgba(0,0,0) 0 8px, transparent 8px 12px, rgba(0,0,0) 12px 20px, transparent 20px 24px, rgba(0,0,0) 24px 26px, transparent 26px 30px)',

                        'dash-dot-v-white': 'repeating-linear-gradient(to bottom, rgba(255,255,255,0.4) 0 8px, transparent 8px 12px, rgba(255,255,255,0.4) 12px 20px, transparent 20px 24px, rgba(255,255,255,0.4) 24px 26px, transparent 26px 30px)',
                    }

                }
            }
        }
    </script>
    @if(session()->has('current_page_view_id'))
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            let startTime = Date.now();
            let viewId = "{{ session('current_page_view_id') }}";

            function sendTimeSpent() {
                let duration = Math.round((Date.now() - startTime) / 1000);
                if (viewId && duration > 0) {
                    let formData = new FormData();
                    formData.append('view_id', viewId);
                    formData.append('duration', duration);
                    formData.append('_token', "{{ csrf_token() }}");

                    navigator.sendBeacon("{{ url('/track-time-spent') }}", formData);
                }
            }

            // Send time spent when leaving, closing, or switching tabs
            document.addEventListener("visibilitychange", function () {
                if (document.visibilityState === "hidden") {
                    sendTimeSpent();
                }
            });

            window.addEventListener("beforeunload", sendTimeSpent);
        });
    </script>
    @endif

    <style>
        body {
            font-family: 'Libre Franklin', sans-serif;
        }

        html {
            scroll-behavior: smooth;
        }

        .cookie-reset {
            font-family: system-ui, -apple-system, BlinkMacSystemFont,
                "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
        }

        .no-scroll {
            overflow: hidden;
        }
    </style>

    <link rel="icon" href="{{ asset('images/cm-removebg-preview.png') }}" type="image/x-icon">
</head>

<body class="m-0 p-0 overflow-x-hidden scroll-smooth">


    @if (!request()->is(['createaccount', 'accountconfirmed', 'bag', 'checkout', 'order-completed', 'location']))
        @include('partials.header')
    @endif

    <main>
        @yield('content')
    </main>

    @if (!request()->is(['location', 'accountconfirmed', 'order-completed']))
        @include('partials.footer')
    @endif


    @include('partials.searchbar')

    @include('partials.cookies')

    @include('shared.filter')

    @include('shared.sizeguide')

    @include('shared.login')

    @include('shared.newsletter')



    @include('shared.changeshippingaddress')

    @include('shared.changebillingaddress')

    @include('shared.editbillingaddress')

    @include('shared.editshippingaddress')

    @include('shared.chooseshippingaddress')

    @include('shared.choosebillingaddress')




    <!-- WhatsApp Button -->
    <div id="whatsappBtn" class="fixed bottom-6 left-6 z-50 hidden">
        <a href="https://wa.me/919999999999" target="_blank"
            class="text-green-600 text-4xl hover:text-6xl transition-all">
            <i class="fab fa-whatsapp"></i>
        </a>
    </div>

    <!-- Scroll To Top Button -->
    <div id="scrollToTop" class="fixed bottom-6 right-6 z-50 hidden">
        <button onclick="window.scrollTo({ top: 0, behavior: 'smooth' })"
            class="bg-tertiary text-primary px-4 py-2  shadow hover:bg-secondary hover:text-primary transition">
            <i class="fas fa-arrow-up"></i>
        </button>
    </div>


    {{-- For scroll to top --}}
    <script>
        const scrollToTopBtn = document.getElementById("scrollToTop");
        const whatsappBtn = document.getElementById("whatsappBtn");

        window.addEventListener("scroll", () => {
            if (window.scrollY > 200) {
                scrollToTopBtn.classList.remove("hidden");
                whatsappBtn.classList.remove("hidden");
            } else {
                scrollToTopBtn.classList.add("hidden");
                whatsappBtn.classList.add("hidden");
            }
        });
    </script>

    {{-- For search bar --}}
    {{-- <script>
        const openSearchBtn = document.getElementById("openSearchBtn");
        const searchOverlay = document.getElementById("searchOverlay");

        if (openSearchBtn) {
            openSearchBtn.addEventListener("click", () => {
                searchOverlay.classList.remove("hidden");
            });
        }
    </script> --}}

    <script>
        document.addEventListener("click", function(e) {
            if (e.target.closest(".openSearch")) {
                e.preventDefault();

                const searchOverlay = document.getElementById("searchOverlay");
                if (searchOverlay) {
                    searchOverlay.classList.remove("hidden");
                    document.body.classList.add("overflow-hidden");
                }
            }
        });
    </script>


    {{-- For cookies display --}}
    <script>
        const cookieConsent = document.getElementById("cookieConsent");
        let cookiePopupAddedBodyOverflow = false;
        let cookiePopupAddedBodyNoScroll = false;
        let cookiePopupAddedHtmlOverflow = false;

        function lockCookiePopupScroll() {
            if (!document.body || !document.documentElement) return;

            cookiePopupAddedBodyOverflow = !document.body.classList.contains("overflow-hidden");
            cookiePopupAddedBodyNoScroll = !document.body.classList.contains("no-scroll");
            cookiePopupAddedHtmlOverflow = !document.documentElement.classList.contains("overflow-hidden");

            document.body.classList.add("overflow-hidden", "no-scroll");
            document.documentElement.classList.add("overflow-hidden");
        }

        function unlockCookiePopupScroll() {
            if (!document.body || !document.documentElement) return;

            if (cookiePopupAddedBodyOverflow) {
                document.body.classList.remove("overflow-hidden");
            }

            if (cookiePopupAddedBodyNoScroll) {
                document.body.classList.remove("no-scroll");
            }

            if (cookiePopupAddedHtmlOverflow) {
                document.documentElement.classList.remove("overflow-hidden");
            }

            cookiePopupAddedBodyOverflow = false;
            cookiePopupAddedBodyNoScroll = false;
            cookiePopupAddedHtmlOverflow = false;
        }

        function showCookiePopup() {
            if (!cookieConsent || !cookieConsent.classList.contains("hidden")) return;

            cookieConsent.classList.remove("hidden");
            lockCookiePopupScroll();
        }

        window.addEventListener("load", () => {
            setTimeout(() => {

                const cookieDecision = localStorage.getItem("cookieConsent");
                if (!cookieDecision) {
                    showCookiePopup();
                }

            }, 2000);
        });

        function acceptCookies() {
            localStorage.setItem("cookieConsent", "accepted");
            closeCookiePopup();
        }

        function rejectCookies() {
            closeCookiePopup();
        }

        function customiseCookies() {
            localStorage.setItem("cookieConsent", "customised");
            closeCookiePopup();
        }

        function closeCookiePopup() {
            if (!cookieConsent) return;

            cookieConsent.classList.add("hidden");
            unlockCookiePopupScroll();
        }
    </script>

    {{-- Script for the filter drawer --}}
    <script>
        function toggleDrawer() {
            if (typeof updateFilterCounts === 'function') {
                updateFilterCounts();
            }
            const drawer = document.querySelector('#drawer');
            if (drawer) {
                drawer.classList.toggle('translate-x-full');
                drawer.classList.toggle('translate-x-0');
            }
        }
    </script>


    {{-- Script for the other drawer --}}
    <script>
        function toggleMasterDrawer(id) {
            const drawer = document.getElementById(id);
            if (!drawer) return;

            drawer.classList.toggle('translate-x-full');
            drawer.classList.toggle('translate-x-0');
        }
    </script>

    <script>
        window.appliedFilters = {};
    </script>


    <script>
        window.addEventListener("scroll", function() {

            const elements = document.querySelectorAll(".scroll-glass");

            elements.forEach((el) => {
                if (window.scrollY > 10) {
                    el.classList.remove("bg-black");
                    el.classList.add(
                        "bg-black/70",
                        "backdrop-blur-lg",
                    );
                } else {
                    el.classList.remove(
                        "bg-black/70",
                        "backdrop-blur-lg",
                    );
                    el.classList.add("bg-black");
                }
            });

        });
    </script>

</body>

</html>
