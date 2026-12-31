<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ gs()->siteName(__()) }} - Authentication</title>

    <link rel="shortcut icon" href="{{ siteFavicon() }}" type="image/x-icon">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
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
            overflow-x: hidden;
            max-width: 430px;
            margin: 0 auto;
        }

        /* ── TOP TERMINAL BANNER ── */
        .auth-banner {
            height: 240px;
            background: linear-gradient(180deg, #111 0%, #050505 100%);
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            border-bottom: 1px solid var(--border);
        }
        
        .auth-banner::after {
            content: '';
            position: absolute;
            bottom: -50px;
            width: 150px;
            height: 150px;
            background: radial-gradient(circle, rgba(130, 224, 45, 0.1) 0%, transparent 70%);
            z-index: 1;
        }

        .auth-title {
            position: absolute;
            left: 25px;
            bottom: 30px;
            z-index: 10;
        }

        .auth-title h1 {
            font-size: 32px;
            font-weight: 900;
            letter-spacing: -1px;
            color: #fff;
            line-height: 1;
        }
        
        .auth-title span {
            color: var(--prime);
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 4px;
            font-weight: 800;
        }

        /* ── INPUT ARCHITECTURE ── */
        .input-wrapper {
            position: relative;
            margin-bottom: 18px;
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
            padding: 18px 20px 18px 55px !important;
            border-radius: 18px !important;
            color: #fff !important;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .carbon-input::placeholder {
            color: #3f3f46;
            text-transform: uppercase;
            font-size: 11px;
            letter-spacing: 1px;
            font-weight: 700;
        }

        .carbon-input:focus {
            border-color: var(--prime) !important;
            box-shadow: 0 0 20px rgba(130, 224, 45, 0.1) !important;
            outline: none;
        }

        .carbon-input:focus + i {
            color: var(--prime);
        }

        /* ── BUTTON STEALTH ── */
        .carbon-btn {
            background: var(--prime);
            color: #000;
            width: 100%;
            padding: 18px;
            border-radius: 18px;
            font-weight: 900;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 1px;
            border: none;
            box-shadow: 0 8px 25px rgba(130, 224, 45, 0.2);
            transition: all 0.3s ease;
            margin-top: 10px;
        }

        .carbon-btn:active {
            transform: scale(0.97);
            box-shadow: 0 4px 10px rgba(130, 224, 45, 0.1);
        }

        .utility-link {
            font-size: 10px;
            color: var(--text-dim);
            text-transform: uppercase;
            font-weight: 800;
            letter-spacing: 1px;
            text-decoration: none;
            transition: 0.3s;
        }

        .utility-link:hover { color: var(--prime); }

        .divider-box {
            display: flex;
            align-items: center;
            gap: 15px;
            margin: 40px 0 20px;
        }

        .divider-box span {
            font-size: 9px;
            color: #27272a;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: 2px;
            white-space: nowrap;
        }

        .divider-line {
            flex: 1;
            height: 1px;
            background: var(--border);
        }

        .create-acc-card {
            background: rgba(255,255,255,0.02);
            border: 1px solid var(--border);
            padding: 20px;
            border-radius: 20px;
            text-align: center;
        }
    </style>
</head>
<body>

<div class="auth-banner">
    <div class="auth-title">
        <span>SECURITY PROTOCOL</span>
        <h1>SYSTEM ACCESS</h1>
    </div>
    <img class="h-[150px] opacity-40 mix-blend-screen" src="{{ asset('assets/images/auth/investment_foreign_exchange_market_investor_trading_strategy_stock.png') }}" alt="Terminal" />
</div>

<div class="px-7 mt-8">
    <div class="flex items-center gap-4 mb-8">
        <div class="w-12 h-12 bg-white/5 border border-white/5 rounded-2xl flex items-center justify-center">
            <i class="fa-solid fa-fingerprint text-prime text-xl"></i>
        </div>
        <div>
            <h2 class="text-xl font-black">{{ __(@$authContent->data_values->login_title) }}</h2>
            <p class="text-[10px] text-zinc-500 font-bold uppercase tracking-widest">{{ __(@$authContent->data_values->login_subtitle) }}</p>
        </div>
    </div>

    <form action="{{ route('user.login') }}" method="POST" class="verify-gcaptcha">
        @csrf
        
        <div class="input-wrapper">
            <i class="fa-solid fa-user-shield"></i>
            <input type="text" name="username" class="carbon-input" placeholder="Username or Phone" required>
        </div>

        <div class="input-wrapper">
            <i class="fa-solid fa-key"></i>
            <input type="password" name="password" class="carbon-input" placeholder="password" required>
        </div>

        <div class="flex justify-between items-center px-1 mb-10">
            <div class="flex items-center gap-2">
                <input type="checkbox" id="remember" class="w-4 h-4 accent-[#82E02D] bg-zinc-900 border-zinc-700">
                <label for="remember" class="utility-link">Remember Me</label>
            </div>
            <a href="#" class="utility-link" style="color: var(--prime)">Forgot Password?</a>
        </div>

        <button type="submit" class="carbon-btn">Log In Now
        </button>
    </form>

    

    <div class="create-acc-card">
        <p class="text-[11px] text-zinc-500 font-bold uppercase tracking-widest mb-3">
            Don't have an account?
        </p>
        <a href="{{ route('user.register') }}" class="text-sm font-black text-prime uppercase tracking-wider">
            Create New Account <i class="fas fa-arrow-right ml-1 text-[10px]"></i>
        </a>
    </div>
</div>

<script src="{{ asset('assets/theme/theme3/frontend/js/jquery.min.js') }}"></script>
<script src="{{ asset('assets/theme/theme3/frontend/js/iziToast.min.js') }}"></script>

<script>
    "use strict";
    // System Notification Logic
    function notify(status, message) {
        iziToast[status]({
            message: message,
            position: "bottomCenter",
            theme: 'dark',
            backgroundColor: '#0E0E0E',
            messageColor: '#fff',
            iconColor: status === 'success' ? '#82E02D' : '#ff4b2b',
            progressBarColor: status === 'success' ? '#82E02D' : '#ff4b2b',
        });
    }
</script>

@include('partials.notify')

</body>
</html>