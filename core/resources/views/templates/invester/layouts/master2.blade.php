<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta name="viewport"
        content="width=device-width, initial-scale=1, minimum-scale=1, maximum-scale=1, viewport-fit=cover" />
    <meta name="apple-mobile-web-app-capable" content="yes" />
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="theme-color" content="#000000">
    
    @include('partials.seo')
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <link rel="shortcut icon" type="image/png" href="{{ siteFavicon() }}">
    <link rel="apple-touch-icon" href="{{ siteLogo() }}">
    
    <script src="https://cdn.jsdelivr.net/npm/flowbite@3.1.2/dist/flowbite.min.js"></script>
    <title>{{ gs()->siteName(__($pageTitle ?? '')) }}</title>
    
    <link href="{{ asset('assets/theme/theme3/frontend/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/theme/theme3/frontend/vendor/boxicons/css/boxicons.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/theme/theme3/frontend/vendor/glightbox/css/glightbox.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/theme/theme3/frontend/vendor/remixicon/remixicon.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/theme/theme3/frontend/vendor/swiper/swiper-bundle.min.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/theme/theme3/frontend/css/selectric.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/theme/theme3/frontend/css/animate.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/theme/theme3/frontend/css/font-awsome.min.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/@flaticon/flaticon-uicons@3.3.1/css/all/all.min.css" rel="stylesheet">
    <link rel='stylesheet' href='https://cdn-uicons.flaticon.com/3.0.0/uicons-regular-rounded/css/uicons-regular-rounded.css'>
    <link rel="stylesheet" href="{{ asset('assets/theme/theme3/frontend/css/iziToast.min.css') }}">
    <link rel="stylesheet" href="https://maxst.icons8.com/vue-static/landings/line-awesome/line-awesome/1.3.0/css/line-awesome.min.css">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400..900&display=swap" rel="stylesheet">

    <!-- Material icons-->
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">

    <style>
        .modal-backdrop.show { display: none !important; }

        /* ===== GLOBAL PINK THEME ===== */
        body { font-family: 'Outfit', sans-serif !important; background: #0a0a0a !important; }
        .pink-gradient { background: linear-gradient(135deg, #82e02d 0%, #d8ffb4 100%); }
        .glass-header {
            background: rgba(255,255,255,0.9);
            backdrop-filter: blur(15px);
            border: 1.5px solid rgba(255,192,203,0.3);
            border-radius: 20px;
            box-shadow: 0 10px 25px rgba(255,90,205,0.1);
        }
        .shadow-green-1100 {
    --tw-shadow-color: #000000;
    --tw-shadow: var(--tw-shadow-colored);
}
.border-pink-1200 {
    --tw-border-opacity: 1;
    border-color: rgb(76 65 71);
}
.shadow-pink-2200 {
    --tw-shadow-color: #fbcfe800;
    --tw-shadow: var(--tw-shadow-colored);
}
.bg-amber-500 {
    --tw-bg-opacity: 1;
    background-color: rgb(20 20 20);
}
.text-gray-5000 {
    --tw-text-opacity: 1;
    color: rgb(0 0 0);
}
        .floating-footer {
            border-radius: 25px;
            background: #1a1a1a;
            box-shadow: 0 15px 35px rgba(0,0,0,0.2);
        }
        .balance-card { border-radius: 35px 35px 5px 35px; box-shadow: 0 20px 40px rgba(255,60,172,0.25); }
        .pink-box { background: #82e02d; border: 1px solid #ffe4ed; border-radius: 24px; transition: all 0.3s ease; }
        .pink-box:hover { border-color: #ff5acd; background: #fff0f6; }
        .icon-bg { width: 50px; height: 50px; border-radius: 16px; display: flex; align-items: center; justify-content: center; margin-bottom: 8px; box-shadow: 0 5px 15px rgba(0,0,0,0.04); }
    </style>

    <link rel="stylesheet" href="{{ asset('assets/admin/build/css/intlTelInput.css') }}">
    <!-- Owl -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/owl.carousel@2.3.4/dist/assets/owl.carousel.min.css">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

    <style>
        .owl-dots { display: none; }
        .imgEdit { width: 35px !important; height: 35px !important; margin-left: -3.5rem !important; margin-bottom: 1.5rem !important; }
        .intl-tel-input { position: relative; display: inline-block; width: 100% !important; }
        .profile-thumb { position: relative; width: 11.25rem; height: 11.25rem; border-radius: 15px; display: inline-flex; }
        .profile-thumb .profilePicPreview { width: 11.25rem; height: 11.25rem; border-radius: 15px; display: block; border: 3px solid #ffffff; box-shadow: 0 0 5px 0 rgba(0, 0, 0, 0.25); background-size: cover; background-position: center; }
        .profile-thumb .avatar-edit { position: absolute; right: -15px; bottom: -20px; }
        .profile-thumb .avatar-edit label { width: 45px; height: 45px; background-color: #37ebec; border-radius: 50%; text-align: center; line-height: 45px; border: 2px solid #ffffff; font-size: 18px; cursor: pointer; color: #000000; }
        .custom_preload { position: fixed; top: 0; bottom: 0; left: 0; right: 0; z-index: 9999999999; }
        .loderCustom { position: absolute; top: 50%; left: 50%; transform: translate(-50% -50%) }
        .d-none { display: none; }

        /* Global Log/History Navigation Styling */
        .logNav.disabled {
            background-color: rgba(255, 255, 255, 0.3);
            cursor: default;
        }
        .pt-282 {
    padding-top: 0rem;
}
 <!-- all color --> 
 
 .text-allcolor {
    --tw-text-opacity: 1;
    color: #000;
}
.allpink-box {
    background: #141414;
    border: 1px solid #2d2d2d;
    border-radius: 24px;
    transition: all 0.3s ease;
}
.nav-pill1:not(.text-allcolor) {
    background: #434343;
    border: 1.5px solid #ffe4ed;
    color: #9ca3af;
}
.text-white-800 {
    --tw-text-opacity: 1;
    color: #fff;
}


 /* --- Footer --- */
    .nav-footer {
        position: fixed; bottom: 0; left: 0; right: 0;
        background: rgba(5, 5, 5, 0.85);
        backdrop-filter: blur(25px);
        height: 85px;
        display: flex; justify-content: space-around; align-items: center;
        border-top: 1px solid var(--glass-border);
        z-index: 1000;
        padding-bottom: 15px;
    }
    .nav-link { color: #444; font-size: 22px; transition: 0.3s; }
    .nav-link.active { color: #82e02d; filter: drop-shadow(0 0 8px var(--primary-glow)); }
    
    .center-action {
        width: 62px; height: 62px;
        background: #82e02d;
        border-radius: 22px;
        margin-top: -50px;
        display: flex; align-items: center; justify-content: center;
        box-shadow: 0 12px 30px rgba(130, 224, 45, 0.4);
        color: #000; transform: rotate(45deg);
        border: 5px solid #000;
    }
    .center-action i { transform: rotate(-45deg); }
    .text-1white {
    --tw-text-opacity: 1;
    color: #000;
}
.text-gray-1800 {
    --tw-text-opacity: 1;
    color: rgb(255 255 255);
}
.text-gray-18800 {
    --tw-text-opacity: 1;
    color: #000;
}
.bg-2white {
    --tw-bg-opacity: 1;
    background-color: #141414;
}

.border-pink-1100 {
    --tw-border-opacity: 1;
    border-color: #141414;
}
*, ::after, ::before {
    box-sizing: border-box;
    border-width: 0;
    border-style: solid;
}
.bg5-pink-50 {
    --tw-bg-opacity: 1;
    background-color: rgb(41 41 41);
}
.text-pink-1400 {
    --tw-text-opacity: 1;
    color: rgb(144 229 66);
}
.text-4white {
    --tw-text-opacity: 1;
    color: #fff;
}
.text-white1 {
    --tw-text-opacity: 1;
    color: rgb(0 0 0);
}
.shadow-pink-2100 {
    --tw-shadow-color: #000000;
    --tw-shadow: var(--tw-shadow-colored);
}
.border-green-2300 {
    --tw-border-opacity: 1;
    border-color: #2d2d2d;
}
.shadow-green-100 {
    --tw-shadow-color: #000000;
    --tw-shadow: var(--tw-shadow-colored);
}
.text-pink-6600 {
    --tw-text-opacity: 1;
    color: rgb(147 230 72);
}
.text-gray-5500 {
    --tw-text-opacity: 1;
    color: rgb(255 255 255);
}
.text-pink-5500 {
    --tw-text-opacity: 1;
    color: rgb(156 232 88);
}
    </style>

    <!-- Tailwind Css -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        orbitron: ['Orbitron', 'sans-serif'],
                    },
                    backgroundImage: {
                        'gradient-radial': 'radial-gradient(var(--tw-gradient-stops))',
                    },
                    animation: {
                        'wiggle': 'wiggle 1s ease-in-out infinite',
                    },
                    keyframes: {
                        wiggle: {
                            '0%, 100%': { transform: rotate('-3deg') },
                            '50%': { transform: rotate('3deg') },
                        }
                        
                    }
                },
            },
        };
    </script>

    <style>
        @keyframes wiggle { 0%, 100% { transform: rotate(-3deg); } 50% { transform: rotate(3deg); } }
        .wiggle-animation { animation: wiggle 1s ease-in-out infinite; }
        @keyframes left-right-move { 0%, 100% { transform: translateX(-10px); } 50% { transform: translateX(10px); } 75% { transform: translateX(5px); } }
        .left-right-animation { animation: left-right-move 1s ease-in-out infinite; }
        @keyframes up-down-move { 0%, 100% { transform: translateY(-10px); } 50% { transform: translateY(10px); } 75% { transform: translateY(5px); } }
        .up-down-animation { animation: up-down-move 5s ease-in-out infinite; }
        @keyframes fade-in { from { opacity: 0; } to { opacity: 1; } }
        .fade-in-animation { animation: fade-in 1s ease-in-out; }
        @keyframes slide-in { from { transform: translateX(-100%); opacity: 0; } to { transform: translateX(0); opacity: 1; } }
        .slide-in-animation { animation: slide-in 1s ease-in-out; }
        @keyframes bounce { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-20px); } }
        .bounce-animation { animation: bounce 1s ease-in-out infinite; }
        @keyframes rotate { 0% { transform: rotate(0deg); } 50% { transform: rotate(180deg); } 100% { transform: rotate(360deg); } }
        .rotate-animation { animation: rotate 1s ease-in-out infinite; }
        @keyframes zoom-in { from { transform: scale(0.5); opacity: 0; } to { transform: scale(1); opacity: 1; } }
        .zoom-in-animation { animation: zoom-in 1s ease-in-out; }
    </style>

    <!-- Swiper -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

    @stack('style')
</head>

<body class="pb-32" style="background:#fff5f8; font-family:'Outfit',sans-serif;">
    
    <main id="main">
        <div class="max-w-md mx-auto px-4 pt-282 pb-4 relative z-1" id="appCapsule">
            
            <!-- Header -->
            @include($activeTemplate . 'partials.app_header')

            @yield('content')

        </div>

    </main>

    <!-- Bottom Nav -->
    

    <script src="{{ asset('assets/theme/theme3/frontend/js/jquery.min.js') }}"></script>
    <script src="{{ asset('assets/templates/invester/js/main.js') }}"></script>
    <script src="{{ asset('assets/theme/theme3/frontend/js/iziToast.min.js') }}"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    @include('partials.notify')
    @stack('script')
    {{-- Global: hide bottom nav when any modal is open --}}
    <script>
    (function() {
        var nav = document.getElementById('appBottomNav');
        if (!nav) return;

        function isModalOpen() {
            // Check fixed full-screen overlays that are visible
            var els = document.querySelectorAll('[style*="position:fixed"], [style*="position: fixed"]');
            for (var i = 0; i < els.length; i++) {
                var el = els[i];
                if (el === nav) continue;
                var s = el.style;
                var display = s.display || window.getComputedStyle(el).display;
                if (display !== 'none' && display !== '') {
                    // Must cover most of the screen (has top/left/right/bottom or inset)
                    if ((s.top === '0px' || s.top === '0') && (s.left === '0px' || s.left === '0')) {
                        return true;
                    }
                }
            }
            // Also check Tailwind-class-based modals (hidden class removed = visible)
            var twModals = document.querySelectorAll('.modal-backdrop, [id$="Modal"], [id$="modal"]');
            for (var j = 0; j < twModals.length; j++) {
                var m = twModals[j];
                var disp = window.getComputedStyle(m).display;
                if (disp !== 'none') return true;
            }
            return false;
        }

        function syncNav() {
            if (isModalOpen()) {
                nav.style.transform = 'translateY(120%)';
                nav.style.opacity = '0';
                nav.style.pointerEvents = 'none';
            } else {
                nav.style.transform = 'translateY(0)';
                nav.style.opacity = '1';
                nav.style.pointerEvents = '';
            }
        }

        // Watch DOM mutations for modal open/close
        var observer = new MutationObserver(function(mutations) {
            mutations.forEach(function(m) {
                if (m.type === 'attributes' || m.type === 'childList') {
                    syncNav();
                }
            });
        });

        observer.observe(document.body, {
            attributes: true,
            attributeFilter: ['style', 'class'],
            childList: true,
            subtree: true
        });

        // Also sync on any click (catches JS-toggled modals)
        document.addEventListener('click', function() {
            setTimeout(syncNav, 50);
        });

        // Initial sync
        syncNav();
    })();
    </script>
</body>

</html>

{{-- NAVIGATION FOOTER --}}
<div class="nav-footer">
    <a href="/" class="nav-link "><i class="fa-solid fa-house-user"></i></a>
    <a href="{{ route('user.referrals') }}" class="nav-link"><i class="fa-solid fa-users-viewfinder"></i></a>
    <a href="{{ route('user.trading') }}">
        <div class="center-action"><i class="fa-solid fa-chart-line text-2xl"></i></div>
    </a>
    <a href="{{ route('user.games.index') }}" class="nav-link"><i class="fa-solid fa-gamepad"></i></a>
    <a href="{{ route('user.home') }}" class="nav-link"><i class="fa-solid fa-circle-user"></i></a>
</div>


