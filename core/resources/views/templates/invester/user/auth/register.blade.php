<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ gs()->siteName(__()) }} - Identity Initialization</title>

    <link rel="shortcut icon" href="{{ siteFavicon() }}" type="image/x-icon">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;800;900&display=swap" rel="stylesheet">

    <style>
        :root {
            --prime: #82E02D;
            --bg-dark: #050505;
            --surface: #0E0E0E;
            --border: rgba(255, 255, 255, 0.05);
            --text-dim: #71717a;
        }

        body {
            background-color: var(--bg-dark);
            font-family: 'Outfit', sans-serif;
            color: #ffffff;
            max-width: 430px;
            margin: 0 auto;
        }

        /* ── TOP TERMINAL BANNER ── */
        .auth-banner {
            height: 220px;
            background: linear-gradient(180deg, #111 0%, #050505 100%);
            position: relative;
            display: flex;
            align-items: center;
            justify-content: flex-end;
            border-bottom: 1px solid var(--border);
            overflow: hidden;
        }

        .page-title {
            position: absolute;
            left: 25px;
            bottom: 30px;
            z-index: 10;
        }

        .page-title h1 {
            font-size: 32px;
            font-weight: 900;
            color: #fff;
            line-height: 1;
        }
        
        .page-title span {
            color: var(--prime);
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 4px;
            font-weight: 800;
        }

        /* ── FORM ARCHITECTURE ── */
        .input-wrapper {
            position: relative;
            margin-bottom: 16px;
        }

        .input-wrapper i {
            position: absolute;
            left: 20px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-dim);
            font-size: 16px;
            transition: 0.3s;
        }

        .carbon-input {
            width: 100%;
            background: var(--surface) !important;
            border: 1px solid var(--border) !important;
            padding: 16px 20px 16px 55px !important;
            border-radius: 18px !important;
            color: #fff !important;
            font-size: 14px;
            font-weight: 500;
            transition: 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .carbon-input::placeholder {
            color: #3f3f46;
            text-transform: uppercase;
            font-size: 10px;
            letter-spacing: 1px;
            font-weight: 700;
        }

        .carbon-input:focus {
            border-color: var(--prime) !important;
            box-shadow: 0 0 15px rgba(130, 224, 45, 0.1) !important;
            outline: none;
        }

        .carbon-input:focus + i {
            color: var(--prime);
        }

        /* ── SPECIAL REFERRAL FIELD ── */
        .refer-box {
            background: rgba(130, 224, 45, 0.03) !important;
            border: 1px dashed rgba(130, 224, 45, 0.3) !important;
            color: var(--prime) !important;
            font-weight: 800 !important;
        }

        /* ── ACTION BUTTON ── */
        .carbon-btn {
            background: var(--prime);
            color: #000;
            width: 100%;
            padding: 18px;
            border-radius: 50px;
            font-weight: 900;
            font-size: 15px;
            text-transform: uppercase;
            letter-spacing: 1px;
            border: none;
            box-shadow: 0 8px 25px rgba(130, 224, 45, 0.2);
            transition: 0.3s ease;
            margin-top: 15px;
        }

        .carbon-btn:active {
            transform: scale(0.96);
        }

        .footer-nav {
            text-align: center;
            margin-top: 35px;
            padding-bottom: 40px;
        }

        .footer-nav p {
            font-size: 11px;
            color: var(--text-dim);
            text-transform: uppercase;
            font-weight: 700;
            letter-spacing: 1px;
        }

        .footer-nav a {
            color: var(--prime);
            font-weight: 900;
            font-size: 14px;
            text-decoration: none;
            display: inline-block;
            margin-top: 5px;
        }
    </style>
</head>
<body>

<div id="appCapsule">
    <div class="auth-banner">
        <div class="page-title">
            <span>NETWORK JOIN REQUEST</span>
            <h1>REGISTER</h1>
        </div>
        <img class="h-[140px] opacity-30 mix-blend-lighten mr-[-20px]" src="{{ asset('assets/images/auth/investment_foreign_exchange_market_investor_trading_strategy_stock.png') }}" alt="Register Image" />
    </div>

    <div class="px-7 mt-8">
        <div class="mb-8">
            <h2 class="text-xl font-black text-white leading-tight">
                {{ __(@$authContent->data_values->register_title) }}
            </h2>
            <div class="flex items-center gap-2 mt-1">
                <div class="h-1 w-8 bg-prime rounded-full"></div>
                <p class="text-[10px] font-bold text-zinc-500 uppercase tracking-widest">
                    {{ __(@$authContent->data_values->register_subtitle) }}
                </p>
            </div>
        </div>

        <form action="{{ route('user.register') }}" method="POST" class="verify-gcaptcha">
            @csrf
            
            <input type="hidden" name="country_code" value="{{ $country_code }}">
            <input type="hidden" name="country_name" value="{{ $country_name }}">
            <input type="hidden" name="mobile_code" value="{{ $mobile_code }}">

            <div class="input-wrapper">
                <i class="fa-solid fa-id-badge"></i>
                <input type="text" name="username" id="username" class="carbon-input" placeholder="Unique Username" required value="{{ old('username') }}">
                <div class="usernameCheck text-[10px] mt-1 ml-2 font-bold text-red-500 uppercase"></div>
            </div>

            <div class="input-wrapper">
                <i class="fa-solid fa-phone-flip"></i>
                <input type="tel" name="mobile" class="carbon-input" placeholder="Mobile Terminal Number" required value="{{ old('mobile') }}">
            </div>

            <div class="input-wrapper">
                <i class="fa-solid fa-shield-halved"></i>
                <input type="password" name="password" class="carbon-input" placeholder="Access Password" required>
            </div>

            @if (session()->get('reference') != null)
            <div class="input-wrapper">
                <i class="fa-solid fa-link text-prime"></i>
                <input type="text" name="referBy" class="carbon-input refer-box" value="{{ session()->get('reference') }}" readonly>
            </div>
            @endif

            <div class="text-[10px] text-zinc-600 font-bold px-2 mb-4 uppercase tracking-tighter">
                By initializing, you agree to our <span class="text-zinc-400">Node Protocols</span> & <span class="text-zinc-400">Security Terms</span>.
            </div>

            <button type="submit" class="carbon-btn">
                Register Now
            </button>
        </form>

        <div class="footer-nav">
            <p>Already have an account?</p>
            <a href="{{ route('user.login') }}">
                <i class="fa-solid fa-right-to-bracket mr-1"></i> Login Now
            </a>
        </div>
    </div>
</div>

<script src="{{ asset('assets/theme/theme3/frontend/js/jquery.min.js') }}"></script>
<script src="{{ asset('assets/theme/theme3/frontend/js/iziToast.min.js') }}"></script>

<script>
    "use strict";

    // AJAX Check for Username
    $(document).on('focusout', '#username', function(e) {
        let username = $(this).val();
        if(!username) return;
        $.ajax({
            type: "POST",
            url: "{{ route('user.checkUser') }}",
            data: { _token: "{{ csrf_token() }}", username: username },
            success: function(res) {
                if(res.cls == 'error') {
                    $('.usernameCheck').html('<i class="fas fa-circle-exclamation mr-1"></i> ID already taken');
                    $('#username').css('border-color', '#ef4444');
                } else {
                    $('.usernameCheck').html('');
                    $('#username').css('border-color', 'var(--prime)');
                }
            }
        });
    });

    // Notify System
    function notify(status, message) {
        iziToast[status]({
            message: message,
            position: "bottomCenter",
            theme: 'dark',
            backgroundColor: '#0E0E0E',
            messageColor: '#fff',
            progressBarColor: '#82E02D'
        });
    }
</script>

@include('partials.notify')

</body>
</html>