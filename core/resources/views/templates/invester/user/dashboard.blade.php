@extends($activeTemplate . 'layouts.master')

@push('style')

<style>
    :root {
        --prime-neon: #82E02D;
        --deep-dark: #0a0a0a;
        --card-bg: #141414;
        --glass-border: rgba(255, 255, 255, 0.05);
        --text-muted: #a0a0a0;
    }

    body {
        font-family: 'Outfit', sans-serif !important;
        background: var(--deep-dark) !important;
        color: white;
    }

    /* --- PREMIUM BALANCE CARD --- */
    .premium-balance-box {
        background: linear-gradient(135deg, #82e02d 0%, #1a3a00 100%);
        border-radius: 30px;
        padding: 30px 20px;
        position: relative;
        overflow: hidden;
        border: 1px solid rgba(255,255,255,0.1);
        box-shadow: 0 20px 40px rgba(130, 224, 45, 0.15);
    }

    .premium-balance-box::before {
        content: '';
        position: absolute;
        top: -50%;
        left: -20%;
        width: 100%;
        height: 200%;
        background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
        transform: rotate(30deg);
    }

    .balance-label {
        font-size: 10px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 2px;
        color: #000;
    }
    .text-black500 {
    color: rgb(255 255 255 / 50%);
}

    .balance-val {
        font-family: 'Orbitron', sans-serif;
        font-size: 32px;
        font-weight: 900;
        color: #fff;
        margin-top: 5px;
    }

    /* --- DASHBOARD TILES --- */
    .stat-tile {
        background: var(--card-bg);
        border: 1px solid var(--glass-border);
        border-radius: 24px;
        padding: 15px;
        display: flex;
        align-items: center;
        gap: 12px;
        transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    }

    .stat-tile:active { transform: scale(0.95); }

    .tile-icon {
        width: 40px;
        height: 40px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
    }

    /* --- QUICK SERVICES (Grid) --- */
    .service-link {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 8px;
        text-decoration: none !important;
    }

    .service-icon-box {
        width: 58px;
        height: 58px;
        border-radius: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: var(--card-bg);
        border: 1px solid var(--glass-border);
        color: white;
        font-size: 20px;
        transition: 0.3s;
        box-shadow: 0 8px 15px rgba(0,0,0,0.2);
    }

    .service-link:hover .service-icon-box {
        border-color: var(--prime-neon);
        color: var(--prime-neon);
        transform: translateY(-5px);
    }

    .service-label {
        font-size: 10px;
        font-weight: 700;
        color: var(--text-muted);
        text-transform: uppercase;
        letter-spacing: 0.5px;
        text-align: center;
    }

    /* --- REFERRAL BOX --- */
    .ref-box {
        background: rgba(130, 224, 45, 0.05);
        border: 1px dashed var(--prime-neon);
        border-radius: 20px;
        padding: 15px;
    }
    .text-black1 {
    --tw-text-opacity: 1;
    color: rgb(255 255 255);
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

    

    .no-scrollbar::-webkit-scrollbar { display: none; }
</style>
@endpush

@section('content')

<div class="px-4 pt-4 pb-32">
    
    {{-- PROFILE HEADER --}}
    <div class="flex items-center justify-between mb-6">
        <div class="flex items-center gap-3">
            <div class="w-12 h-12 rounded-full border-2 border-prime-neon p-0.5">
                <img src="https://ui-avatars.com/api/?name={{ $user->username }}&background=82E02D&color=000" class="w-full h-full rounded-full">
            </div>
            <div>
                <p class="text-[10px] font-bold text-muted uppercase leading-none">Welcome back,</p>
                <h4 class="text-lg font-black tracking-tight">{{ $user->username }}</h4>
            </div>
        </div>
        <div class="bg-card-bg p-3 rounded-2xl border border-glass-border">
            <i class="fas fa-bell text-prime-neon"></i>
        </div>
    </div>

    {{-- BALANCE CARD --}}
    <div class="premium-balance-box mb-6">
        <div class="relative z-10">
            <div class="flex justify-between items-start">
                <div>
                    <p class="balance-label">Available Balance</p>
                    <h2 class="balance-val">{{ showAmount($user->interest_wallet, 2) }}</h2>
                </div>
                <div class="bg-black/10 p-2 rounded-xl">
                    <i class="fas fa-shield-alt text-black1"></i>
                </div>
            </div>
            
            <div class="mt-6 pt-4 border-t border-black/10 flex justify-between">
                <div>
                    <p class="text-[9px] font-bold text-black500 uppercase">Upliner</p>
                    <p class="text-xs font-bold text-black1">{{ $user->referrer ? $user->referrer->username : 'Direct' }}</p>
                </div>
                <div class="text-right">
                    <p class="text-[9px] font-bold text-black500 uppercase">Network</p>
                    <p class="text-xs font-bold text-black1">{{ $user->referrals->count() }} Partners</p>
                </div>
            </div>
        </div>
    </div>

    {{-- REFERRAL --}}
    <div class="ref-box mb-8">
        <p class="text-[9px] font-black text-prime-neon uppercase tracking-widest mb-2">Partner Invitation Link</p>
        <div class="flex items-center gap-2 bg-black/40 rounded-xl p-2 border border-white/5">
            <input type="text" value="{{ route('home') }}/user/register?reference={{ auth()->user()->username }}" id="referralURL" readonly 
                   class="bg-transparent border-none text-[11px] text-white flex-1 outline-none font-semibold px-2">
            <button class="copy_ref bg-prime-neon text-black1 px-4 py-2 rounded-lg text-xs font-bold">
                <i class="fa fa-copy"></i>
            </button>
        </div>
    </div>

    {{-- STATS GRID --}}
    <div class="grid grid-cols-2 gap-3 mb-8">
        <div class="stat-tile">
            <div class="tile-icon bg-orange-500/10 text-orange-500"><i class="fas fa-arrow-down"></i></div>
            <div class="overflow-hidden">
                <p class="text-[9px] font-bold text-muted uppercase">Deposits</p>
                <p class="text-sm font-black tracking-tighter">{{ showAmount($totalInvest, 2) }}</p>
            </div>
        </div>
        <div class="stat-tile">
            <div class="tile-icon bg-blue-500/10 text-blue-500"><i class="fas fa-arrow-up"></i></div>
            <div class="overflow-hidden">
                <p class="text-[9px] font-bold text-muted uppercase">Withdrawals</p>
                <p class="text-sm font-black tracking-tighter">{{ showAmount($totalWithdraw, 2) }}</p>
            </div>
        </div>
        <div class="stat-tile">
            <div class="tile-icon bg-prime-neon/10 text-prime-neon"><i class="fas fa-chart-pie"></i></div>
            <div class="overflow-hidden">
                <p class="text-[9px] font-bold text-muted uppercase">Invested</p>
                <p class="text-sm font-black tracking-tighter">{{ showAmount($totalInvest, 2) }}</p>
            </div>
        </div>
        <div class="stat-tile">
            <div class="tile-icon bg-yellow-500/10 text-yellow-500"><i class="fas fa-gift"></i></div>
            <div class="overflow-hidden">
                <p class="text-[9px] font-bold text-muted uppercase">Bonus</p>
                <p class="text-sm font-black tracking-tighter">{{ showAmount($referralEarnings, 2) }}</p>
            </div>
        </div>
    </div>

    {{-- QUICK SERVICES --}}
    <div class="flex items-center justify-between mb-5">
        <h3 class="text-xs font-black uppercase tracking-[3px]">Quick Services</h3>
        <div class="h-[1px] flex-1 bg-white/5 ml-4"></div>
    </div>

    <div class="grid grid-cols-4 gap-y-8 gap-x-2 mb-10">
        @php
            $services = [
                ['route' => 'user.deposit.index', 'icon' => 'fa-wallet', 'color' => '#f97316', 'label' => 'Deposit'],
                ['route' => 'user.withdraw', 'icon' => 'fa-hand-holding-usd', 'color' => '#2563eb', 'label' => 'Withdraw'],
                ['route' => 'user.salary', 'icon' => 'fa-trophy', 'color' => '#82e02d', 'label' => 'Salary'],
                ['route' => 'user.daily.reward', 'icon' => 'fa-calendar-check', 'color' => '#10b981', 'label' => 'Check-in'],
                ['route' => 'user.transactions', 'icon' => 'fa-history', 'color' => '#a855f7', 'label' => 'History'],
                ['route' => 'user.ptc.index', 'icon' => 'fa-ad', 'color' => '#06b6d4', 'label' => 'Ads'],
                ['route' => 'user.ai.bots', 'icon' => 'fa-robot', 'color' => '#8b5cf6', 'label' => 'AI Bots'],
                ['route' => 'ticket.index', 'icon' => 'fa-headset', 'color' => '#84cc16', 'label' => 'Support'],
            ];
        @endphp

        @foreach($services as $service)
        <a href="{{ route($service['route']) }}" class="service-link">
            <div class="service-icon-box">
                <i class="fas {{ $service['icon'] }}" style="color: {{ $service['color'] }}"></i>
            </div>
            <span class="service-label">{{ $service['label'] }}</span>
        </a>
        @endforeach
    </div>

    {{-- LOGOUT BUTTON --}}
    <a href="{{ route('user.logout') }}" class="flex items-center justify-center gap-3 bg-red-500/10 border border-red-500/20 p-4 rounded-2xl text-red-500 font-bold uppercase text-xs tracking-widest">
        <i class="fas fa-power-off"></i> Terminate Session
    </a>

</div>


{{-- NAVIGATION FOOTER --}}
<div class="nav-footer">
    <a href="/" class="nav-link "><i class="fa-solid fa-house-user"></i></a>
    <a href="{{ route('user.referrals') }}" class="nav-link"><i class="fa-solid fa-users-viewfinder"></i></a>
    <a href="{{ route('user.trading') }}">
        <div class="center-action"><i class="fa-solid fa-chart-line text-2xl"></i></div>
    </a>
    <a href="{{ route('user.games.index') }}" class="nav-link "><i class="fa-solid fa-gamepad"></i></a>
    <a href="{{ route('user.home') }}" class="nav-link active"><i class="fa-solid fa-circle-user"></i></a>
</div>


@endsection

@push('script')
<script>
    $('.copy_ref').on('click', function() {
        var copyText = document.getElementById("referralURL");
        copyText.select();
        copyText.setSelectionRange(0, 99999);
        document.execCommand("copy");
        notify("success", "Link Copied!");
    });
</script>
@endpush