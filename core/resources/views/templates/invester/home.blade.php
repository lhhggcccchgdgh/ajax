@extends($activeTemplate . 'layouts.master')

@push('style')
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700;800;900&display=swap" rel="stylesheet">
<style>
    :root {
        --primary-glow: #82E02D;
        --dark-bg: #000000;
        --card-bg: #111111;
        --glass: rgba(255, 255, 255, 0.03);
        --glass-border: rgba(255, 255, 255, 0.07);
    }

    body {
        font-family: 'Outfit', sans-serif !important;
        background: var(--dark-bg) !important;
        color: #fff;
        -webkit-font-smoothing: antialiased;
    }

    /* --- Swiper Banner Modernization --- */
    .banner-container { padding: 18px; }
    .banner-container .swiper { 
        border-radius: 30px; 
        overflow: hidden; 
        border: 1px solid var(--glass-border);
        box-shadow: 0 15px 35px rgba(0,0,0,0.8);
    }
    .banner-container .swiper-slide img { 
        width: 100%; height: 175px; object-fit: cover; 
    }
    .swiper-pagination-bullet { background: #333 !important; opacity: 1; height: 4px; width: 12px; border-radius: 2px; transition: 0.3s; }
    .swiper-pagination-bullet-active { background: var(--primary-glow) !important; width: 24px; }

    /* --- 2026 Yearly Plan --- */
    .plan-2026 {
        background: linear-gradient(165deg, #181818 0%, #050505 100%);
        border: 1px solid rgba(130, 224, 45, 0.25);
        border-radius: 32px;
        padding: 24px;
        margin: 15px;
        position: relative;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0,0,0,0.5);
    }
    .plan-badge {
        position: absolute; top: 0; right: 25px;
        background: var(--primary-glow);
        color: #000;
        font-size: 10px; font-weight: 900;
        padding: 6px 14px;
        border-radius: 0 0 12px 12px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    /* --- Quick Action Grid --- */
    .action-card {
        background: var(--glass);
        border: 1px solid var(--glass-border);
        border-radius: 24px;
        padding: 18px 10px;
        transition: 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    }
    .action-card:active { transform: scale(0.92); background: rgba(130, 224, 45, 0.08); border-color: var(--primary-glow); }
    .action-icon { font-size: 22px; margin-bottom: 8px; filter: drop-shadow(0 0 8px rgba(255,255,255,0.1)); }

    /* --- Market Styling --- */
    .market-row {
        background: linear-gradient(90deg, #0d0d0d 0%, #141414 100%);
        margin-bottom: 12px;
        padding: 16px 20px;
        border-radius: 26px;
        border: 1px solid var(--glass-border);
        display: flex; align-items: center; justify-content: space-between;
    }
    .price-pill {
        padding: 4px 10px;
        border-radius: 10px;
        font-size: 11px;
        font-weight: 800;
    }
    .pill-up { background: rgba(130, 224, 45, 0.1); color: var(--primary-glow); }
    .pill-down { background: rgba(255, 77, 77, 0.1); color: #ff4d4d; }

    /* --- Tabs --- */
    .tab-btn {
        padding: 10px 22px;
        background: transparent;
        border-radius: 18px;
        color: #555;
        font-size: 14px; font-weight: 700;
        border: 1px solid transparent;
        transition: 0.3s;
    }
    .tab-btn.active {
        background: #111;
        color: var(--primary-glow);
        border-color: var(--glass-border);
        box-shadow: 0 5px 15px rgba(0,0,0,0.3);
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
    .nav-link.active { color: var(--primary-glow); filter: drop-shadow(0 0 8px var(--primary-glow)); }
    
    .center-action {
        width: 62px; height: 62px;
        background: var(--primary-glow);
        border-radius: 22px;
        margin-top: -50px;
        display: flex; align-items: center; justify-content: center;
        box-shadow: 0 12px 30px rgba(130, 224, 45, 0.4);
        color: #000; transform: rotate(45deg);
        border: 5px solid #000;
    }
    .center-action i { transform: rotate(-45deg); }
</style>
@endpush

@section('content')



@php $bannerItems = getContent('banner.element'); @endphp
<div class="banner-container">
    <div class="swiper bannerSwiper">
        <div class="swiper-wrapper">
            @foreach($bannerItems as $banner)
            <div class="swiper-slide">
                <img src="{{ asset('assets/images/frontend/banner/' . $banner->data_values->image) }}" alt="Slider">
            </div>
            @endforeach
        </div>
        <div class="swiper-pagination"></div>
    </div>
</div>

<div class="plan-2026">
    <div class="plan-badge">Al Bot</div>
    <div class="flex justify-between items-start">
        <div>
            <h3 class="font-black text-xl tracking-tight">Al Bot</h3>
            <p class="text-[11px] text-gray-500 font-bold mt-1">Smart Auto Profit Engine</p>
        </div>
        <div class="text-right">
            <div class="text-[#82E02D] font-black text-3xl">245%</div>
            <div class="text-[9px] text-gray-400 uppercase font-black">Fixed APR</div>
        </div>
    </div>
    <div class="mt-5 bg-[#222] h-2 rounded-full overflow-hidden">
        <div class="bg-[#82E02D] h-full w-[72%] shadow-[0_0_15px_rgba(130,224,45,0.6)] animate-pulse"></div>
    </div>
    <div class="flex justify-between items-center mt-5">
        <div class="flex flex-col">
            <span class="text-[9px] text-gray-500 uppercase font-black">Pool Progress</span>
            <span class="text-xs font-bold text-white">72.45% Filled</span>
        </div>
        <button onclick="location.href='/user/ai-bots'" class="bg-white text-black text-[11px] font-black px-8 py-3 rounded-2xl active:scale-95 transition">JOIN NOW</button>
    </div>
</div>

<div class="grid grid-cols-4 gap-3 px-5 py-3">
    <a href="{{ route('user.deposit.index') }}" class="action-card flex flex-col items-center">
        <i class="fa-solid fa-wallet action-icon text-[#82E02D]"></i>
        <span class="text-[10px] font-black text-gray-500 uppercase">Deposit</span>
    </a>
    <a href="{{ route('user.withdraw') }}" class="action-card flex flex-col items-center">
        <i class="fa-solid fa-arrow-trend-up action-icon text-white"></i>
        <span class="text-[10px] font-black text-gray-500 uppercase">withdraw</span>
    </a>
    <a href="{{ route('user.vip.index') }}" class="action-card flex flex-col items-center">
        <i class="fa-solid fa-crown action-icon text-white"></i>
        <span class="text-[10px] font-black text-gray-500 uppercase">vip</span>
    </a>
    <a href="{{ route('user.deposit.history') }}" class="action-card flex flex-col items-center">
        <i class="fa-solid fa-clock-rotate-left action-icon text-white"></i>
        <span class="text-[10px] font-black text-gray-500 uppercase">History</span>
    </a>
</div>

<div class="tabs-scroll mt-6 px-4" id="marketTabs">
    <button class="tab-btn active" data-tab="hot">🔥 Hot</button>
    <button class="tab-btn" data-tab="future">🚀 Scalp</button>
    <button class="tab-btn" data-tab="spot">💎 Gems</button>
</div>

<div class="px-5 pb-32 mt-4">
    <div id="coinListContainer"></div>
</div>

<div class="nav-footer">
    <a href="/" class="nav-link active"><i class="fa-solid fa-house-user"></i></a>
    <a href="{{ route('user.referrals') }}" class="nav-link"><i class="fa-solid fa-users-viewfinder"></i></a>
    <a href="{{ route('user.trading') }}">
        <div class="center-action"><i class="fa-solid fa-chart-line text-2xl"></i></div>
    </a>
    <a href="{{ route('user.games.index') }}" class="nav-link"><i class="fa-solid fa-gamepad"></i></a>
    <a href="{{ route('user.home') }}" class="nav-link"><i class="fa-solid fa-circle-user"></i></a>
</div>

<script>
// Crypto Icon Helper
const getIcon = (s) => `https://raw.githubusercontent.com/spothq/cryptocurrency-icons/master/128/color/${s.toLowerCase()}.png`;

const coinConfig = {
    hot: ['BTC','ETH','SOL','BNB','XRP','ADA'],
    future: ['LINK','AVAX','DOT','MATIC','NEAR','ATOM'],
    spot: ['DOGE','SHIB','PEPE','LTC','BCH','UNI']
};

let currentTab = 'hot';

function renderCoins() {
    const container = document.getElementById('coinListContainer');
    container.innerHTML = '';
    
    coinConfig[currentTab].forEach(sym => {
        const row = document.createElement('div');
        row.className = 'market-row';
        row.innerHTML = `
            <div class="flex items-center gap-4">
                <div class="w-10 h-10 bg-[#1a1a1a] rounded-full flex items-center justify-center p-2 border border-white/5">
                    <img src="${getIcon(sym)}" onerror="this.src='https://bin.v7fx.com/symbols/${sym.toLowerCase()}.png';" class="w-full">
                </div>
                <div>
                    <div class="font-black text-[15px] leading-none">${sym}<span class="text-gray-600 text-[10px] ml-1">/USDT</span></div>
                    <div class="text-[9px] text-gray-500 font-bold mt-1">VOL: $${(Math.random()*900+100).toFixed(1)}M</div>
                </div>
            </div>
            <div class="text-right">
                <div id="price-${sym}" class="font-black text-base tracking-tighter">0.00</div>
                <div id="chg-${sym}" class="price-pill mt-1 inline-block">0.00%</div>
            </div>
        `;
        container.appendChild(row);
    });
    fetchPrices();
}

async function fetchPrices() {
    try {
        const res = await fetch('https://api.binance.com/api/v3/ticker/24hr');
        const data = await res.json();
        const priceMap = {};
        data.forEach(item => priceMap[item.symbol] = item);

        coinConfig[currentTab].forEach(sym => {
            const coinData = priceMap[sym + 'USDT'];
            if(coinData) {
                const pEl = document.getElementById(`price-${sym}`);
                const cEl = document.getElementById(`chg-${sym}`);
                if(pEl) {
                    pEl.innerText = parseFloat(coinData.lastPrice).toLocaleString(undefined, {minimumFractionDigits: 2});
                    const chg = parseFloat(coinData.priceChangePercent);
                    cEl.innerText = (chg >= 0 ? '+' : '') + chg.toFixed(2) + '%';
                    cEl.className = `price-pill mt-1 inline-block ${chg >= 0 ? 'pill-up' : 'pill-down'}`;
                }
            }
        });
    } catch(e) {}
}

var swiper = new Swiper(".bannerSwiper", {
    pagination: { el: ".swiper-pagination", clickable: true },
    autoplay: { delay: 4000 },
    loop: true
});

document.querySelectorAll('.tab-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
        this.classList.add('active');
        currentTab = this.dataset.tab;
        renderCoins();
    });
});

renderCoins();
setInterval(fetchPrices, 4000);
</script>
@endsection