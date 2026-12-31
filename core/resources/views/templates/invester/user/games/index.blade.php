@extends($activeTemplate . 'layouts.master')

@section('content')

<style>
   

    :root {
        --bg-dark: #0b0b0b;
        --card-bg: rgba(22, 22, 22, 0.8);
        --accent-green: #82e02d;
        --glass-border: rgba(130, 224, 45, 0.15);
        --text-gray: #666;
    }

    body {
        background: var(--bg-dark);
        color: #fff;
        font-family: 'Outfit', sans-serif;
    }

    .premium-container { padding-bottom: 100px; }

    /* Hide Scrollbar */
    .no-scrollbar::-webkit-scrollbar { display: none; }

    /* Hi-Tech Header */
    .header-glass {
        background: linear-gradient(135deg, rgba(255,255,255,0.03) 0%, rgba(0,0,0,0.5) 100%);
        backdrop-filter: blur(15px);
        border-radius: 28px;
        border: 1px solid var(--glass-border);
        box-shadow: 0 10px 30px rgba(0,0,0,0.5);
    }

    .brand-text {
        font-size: 1.7rem;
        font-weight: 900;
        letter-spacing: -1px;
        text-transform: uppercase;
    }

    .neon-glow {
        color: var(--accent-green);
        text-shadow: 0 0 15px rgba(130, 224, 45, 0.4);
    }

    .status-dot {
        width: 6px; height: 6px;
        background: var(--accent-green);
        border-radius: 50%;
        box-shadow: 0 0 10px var(--accent-green);
        animation: pulse 2s infinite;
    }

    /* Wallet Badge */
    .wallet-badge {
        display: flex; align-items: center; gap: 10px;
        background: #000;
        padding: 6px 16px 6px 8px;
        border-radius: 50px;
        border: 1px solid #222;
    }

    .coin-hex {
        width: 34px; height: 34px;
        background: var(--accent-green);
        border-radius: 14px;
        display: flex; align-items: center; justify-content: center;
        color: #000; font-size: 16px;
    }

    /* Category Selector */
    .cat-pill {
        padding: 10px 22px;
        background: #161616;
        border: 1px solid #2d2d2d;
        border-radius: 16px;
        color: var(--text-gray);
        font-size: 11px; font-weight: 900;
        text-transform: uppercase;
        white-space: nowrap;
        transition: 0.3s;
    }

    .cat-pill.active {
        background: var(--accent-green);
        color: #000;
        box-shadow: 0 8px 20px rgba(130, 224, 45, 0.2);
        border-color: transparent;
    }

    /* Game Card */
    .game-card-premium {
        position: relative;
        background: var(--card-bg);
        border: 1px solid #2d2d2d;
        border-radius: 26px;
        padding: 16px;
        overflow: hidden;
        transition: 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .game-link:active .game-card-premium {
        transform: scale(0.96);
        border-color: var(--accent-green);
    }

    .img-container {
        width: 75px; height: 75px;
        border-radius: 20px;
        overflow: hidden;
        border: 2px solid #222;
        background: #000;
    }

    .game-img { width: 100%; height: 100%; object-fit: cover; }

    .game-title {
        color: #fff;
        font-size: 16px;
        font-weight: 900;
        margin-bottom: 4px;
    }

    .badge-premium {
        background: rgba(0,0,0,0.4);
        padding: 4px 10px;
        border-radius: 10px;
        font-size: 9px;
        font-weight: 900;
        text-transform: uppercase;
        border: 1px solid #222;
        display: flex; align-items: center; gap: 4px;
    }

    .play-btn-hex {
        width: 44px; height: 44px;
        background: var(--accent-green);
        border-radius: 16px;
        display: flex; align-items: center; justify-content: center;
        box-shadow: 0 5px 15px rgba(130, 224, 45, 0.3);
        color: #000;
        transition: 0.3s;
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

    @keyframes pulse {
        0% { transform: scale(1); opacity: 1; }
        50% { transform: scale(1.5); opacity: 0.5; }
        100% { transform: scale(1); opacity: 1; }
    }
</style>

<div class="premium-container px-4 pt-6">
    
    {{-- ===== HI-TECH HEADER ===== --}}
    <div class="header-glass mb-8 p-5 flex items-center justify-between">
        <div>
            <h1 class="brand-text">
                <span class="neon-glow">PRO</span>
                <span class="text-white">ARENA</span>
            </h1>
            <div class="flex items-center gap-2 mt-1">
                <span class="status-dot"></span>
                <p class="text-[9px] text-[#82e02d] font-black tracking-[0.2em] uppercase">Server: Active</p>
            </div>
        </div>

        <div class="wallet-badge">
            <div class="coin-hex">
                <i class="fas fa-wallet"></i>
            </div>
            <div class="flex flex-col">
                <span class="text-[8px] text-gray-500 font-black uppercase">Balance</span>
                <span class="text-sm font-black text-white">
                    {{ showAmount(auth()->user()->interest_wallet) }}
                </span>
            </div>
        </div>
    </div>

    {{-- ===== CATEGORY SELECTOR ===== --}}
    <div class="flex gap-3 overflow-x-auto pb-6 no-scrollbar">
        <button class="cat-pill active">All Games</button>
        <button class="cat-pill">Crash</button>
        <button class="cat-pill">Popular</button>
        <button class="cat-pill">Newest</button>
    </div>

    {{-- ===== GAMES LIST ===== --}}
    <div class="grid gap-4">
        @foreach($games as $game)
            @if(in_array($game->game_key, ['head-tail', 'cyber-dice'])) @continue @endif
            
            <a href="{{ route('user.games.' . str_replace('-', '_', $game->game_key)) }}" class="game-link">
                <div class="game-card-premium">
                    <div class="flex items-center gap-4 relative z-10">
                        {{-- Game Image --}}
                        <div class="img-container">
                            @if($game->image)
                                <img src="{{ url('assets/games') }}/{{ $game->image }}" class="game-img" alt="{{ $game->name }}">
                            @else
                                <div class="flex items-center justify-center h-full text-gray-700">
                                    <i class="fas fa-gamepad text-2xl"></i>
                                </div>
                            @endif
                        </div>
                        
                        {{-- Text Content --}}
                        <div class="flex-1">
                            <h3 class="game-title uppercase tracking-tight">{{ $game->name }}</h3>
                            <div class="flex items-center gap-2 mt-1">
                                <div class="badge-premium">
                                    <span class="text-[#82e02d]">PRO</span>
                                    <span class="text-white">99%</span>
                                </div>
                                <div class="badge-premium">
                                    <i class="fas fa-fire text-orange-500"></i>
                                    <span class="text-gray-400">HOT</span>
                                </div>
                            </div>
                        </div>

                        {{-- Action Button --}}
                        <div class="play-btn-hex">
                            <i class="fas fa-play"></i>
                        </div>
                    </div>
                </div>
            </a>
        @endforeach
    </div>
</div>
{{-- NAVIGATION FOOTER --}}
<div class="nav-footer">
    <a href="/" class="nav-link "><i class="fa-solid fa-house-user"></i></a>
    <a href="{{ route('user.referrals') }}" class="nav-link"><i class="fa-solid fa-users-viewfinder"></i></a>
    <a href="{{ route('user.trading') }}">
        <div class="center-action"><i class="fa-solid fa-chart-line text-2xl"></i></div>
    </a>
    <a href="{{ route('user.games.index') }}" class="nav-link active"><i class="fa-solid fa-gamepad"></i></a>
    <a href="{{ route('user.home') }}" class="nav-link"><i class="fa-solid fa-circle-user"></i></a>
</div>


@endsection