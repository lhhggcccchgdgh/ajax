@extends($activeTemplate . 'layouts.master')
@section('content')

<script src="https://unpkg.com/@lottiefiles/dotlottie-wc@0.8.11/dist/dotlottie-wc.js" type="module"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
  * { margin:0; padding:0; box-sizing:border-box; }
  body { font-family:'Outfit',sans-serif; background:#000 !important; max-width:430px; margin:0 auto; min-height:100vh; padding-bottom:100px; overflow-x:hidden; color: #fff; }

  /* --- HEADER --- */
  .top-header { 
    background: linear-gradient(180deg, #121212 0%, #000 100%); 
    padding: 25px 20px 0; 
    position: relative; 
    border-bottom: 1px solid rgba(130, 224, 45, 0.1);
  }
  .hdr-row { display:flex; align-items:center; justify-content:space-between; position:relative; z-index:5; }
  .ai-badge { background:rgba(130, 224, 45, 0.1); color:#82e02d; font-size:10px; font-weight:800; padding:5px 14px; border-radius:20px; border:1px solid rgba(130, 224, 45, 0.2); }
  .hdr-title { color:white; font-size:18px; font-weight:900; letter-spacing:-0.5px; }
  .live-badge { display:flex; align-items:center; gap:6px; background:rgba(255,255,255,0.05); color:#fff; font-size:10px; font-weight:800; padding:5px 12px; border-radius:20px; }
  .live-dot { width:8px; height:8px; background:#82e02d; border-radius:50%; box-shadow:0 0 10px #82e02d; animation:blink 1.5s infinite; }
  
  @keyframes blink { 0%,100%{opacity:1;} 50%{opacity:0.4;} }

  .lottie-wrap { display:flex; justify-content:center; margin-top:-10px; filter: drop-shadow(0 0 15px rgba(130, 224, 45, 0.2)); }

  /* --- START BTN --- */
  .start-section { margin:-30px 16px 0; position:relative; z-index:10; }
  .start-btn {
    width:100%; border:none; cursor:pointer;
    background: #82e02d;
    border-radius:24px; padding:18px 24px;
    display:flex; align-items:center; gap:15px;
    box-shadow: 0 10px 30px rgba(130, 224, 45, 0.3);
    transition: 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
  }
  .start-btn:active { transform: scale(0.95); }
  .sb-ico { width:44px; height:44px; border-radius:14px; background:rgba(0,0,0,0.15); display:flex; align-items:center; justify-content:center; font-size:22px; color:#000; flex-shrink:0; }
  .sb-txt { flex:1; text-align:left; }
  .sb-title { font-size:16px; font-weight:900; color:#000; }
  .sb-sub { font-size:10px; color:#000; font-weight:700; opacity: 0.7; text-transform: uppercase; }

  /* --- STATS --- */
  .stats-row { display:grid; grid-template-columns:repeat(3,1fr); gap:12px; margin:20px 16px 0; }
  .s-card { background:#141414; border:1px solid #222; border-radius:20px; padding:15px 10px; text-align:center; transition: 0.3s; }
  .s-ico { width:36px; height:36px; border-radius:12px; margin:0 auto 8px; display:flex; align-items:center; justify-content:center; font-size:16px; }
  .s-val { font-size:16px; font-weight:900; color:#fff; }
  .s-lbl { font-size:10px; color:#666; font-weight:700; margin-top:4px; text-transform: uppercase; }

  /* --- SECTION HEAD --- */
  .sec-wrap { padding:24px 16px 0; }
  .sec-head { display:flex; align-items:center; justify-content:space-between; margin-bottom:15px; }
  .sec-title { font-size:14px; font-weight:900; color:#fff; text-transform: uppercase; letter-spacing: 0.5px; }
  .count-pill { background:rgba(130, 224, 45, 0.1); color:#82e02d; font-size:10px; font-weight:800; padding:4px 12px; border-radius:20px; }

  /* --- BOT CARDS --- */
  .bot-card { background:#141414; border-radius:24px; margin-bottom:15px; border:1px solid #222; overflow:hidden; }
  .bc-strip { height:3px; background:#82e02d; box-shadow: 0 0 10px #82e02d; }
  .bc-top { padding:16px; display:flex; align-items:center; gap:12px; }
  .bc-ico { width:44px; height:44px; border-radius:15px; background:#1a1a1a; border: 1px solid #333; display:flex; align-items:center; justify-content:center; font-size:22px; }
  .bc-name { font-size:14px; font-weight:900; color:#fff; }
  .bc-status { display:inline-flex; align-items:center; gap:5px; font-size:9px; font-weight:800; color:#82e02d; margin-top:4px; }
  .bc-timer { margin-left:auto; background:#222; color:#82e02d; font-size:10px; font-weight:800; padding:5px 12px; border-radius:12px; }
  
  .bc-body { padding:16px; display:grid; grid-template-columns:1fr 1fr; gap:10px; border-top: 1px solid #222; border-bottom: 1px solid #222; }
  .bc-stat-lbl { font-size:9px; color:#555; font-weight:800; text-transform:uppercase; }
  .bc-stat-val { font-size:16px; font-weight:900; color:#fff; margin-top:4px; }
  .bc-stat-val.profit { color:#82e02d; }

  .bc-progress { padding:16px; }
  .prog-lbl { display:flex; justify-content:space-between; font-size:10px; color:#666; font-weight:800; margin-bottom:8px; }
  .prog-bar { height:8px; background:#222; border-radius:10px; overflow:hidden; }
  .prog-fill { height:100%; background:linear-gradient(90deg, #82e02d, #5cb41a); border-radius:10px; box-shadow: 0 0 10px rgba(130, 224, 45, 0.4); }

  /* --- EMPTY STATE --- */
  .empty-box { text-align:center; padding:40px 20px; background:#111; border-radius:24px; border: 1px dashed #333; }
  .e-ico { width:64px; height:64px; border-radius:50%; background:#1a1a1a; margin:0 auto 15px; display:flex; align-items:center; justify-content:center; font-size:28px; color:#444; }
  .e-btn { display:inline-block; margin-top:15px; padding:12px 24px; background:#82e02d; color:#000; border-radius:15px; font-size:13px; font-weight:900; text-transform: uppercase; cursor:pointer; }

  /* --- MODAL SHEET --- */
  .modal-overlay { position:fixed; inset:0; background:rgba(0,0,0,0.8); backdrop-filter:blur(10px); z-index:999; display:flex; align-items:flex-end; opacity:0; pointer-events:none; transition:0.3s; }
  .modal-overlay.open { opacity:1; pointer-events:all; }
  .modal-sheet { background:#141414; border-radius:32px 32px 0 0; padding:20px 20px 40px; width:100%; border-top: 1px solid #333; transform:translateY(100%); transition: 0.4s cubic-bezier(0.25, 1, 0.5, 1); }
  .modal-overlay.open .modal-sheet { transform:translateY(0); }
  .modal-handle { width:40px; height:5px; background:#333; border-radius:10px; margin:0 auto 25px; }
  .modal-title { font-size:20px; font-weight:900; color:#fff; text-align:center; }
  .modal-sub { font-size:11px; color:#666; text-align:center; margin:6px 0 25px; font-weight:700; text-transform: uppercase; letter-spacing: 1px; }

  .m-lbl { font-size:11px; font-weight:800; color:#888; text-transform:uppercase; margin-bottom:8px; display:block; padding-left: 5px; }
  .m-inp-wrap { display:flex; align-items:center; border:1px solid #333; border-radius:18px; background:#000; overflow:hidden; margin-bottom:20px; }
  .m-cur { padding:0 15px; font-size:18px; font-weight:900; color:#82e02d; }
  .m-inp { flex:1; border:none; background:transparent; padding:16px 16px 16px 0; font-size:18px; font-weight:900; color:#fff; outline:none; }

  .return-box { background:rgba(130, 224, 45, 0.05); border:1px solid rgba(130, 224, 45, 0.2); border-radius:20px; padding:20px; text-align:center; margin-bottom:20px; }
  .rb-lbl { font-size:10px; color:#82e02d; font-weight:800; text-transform:uppercase; letter-spacing: 1px; }
  .rb-val { font-size:32px; font-weight:900; color:#fff; margin-top:5px; }

  .modal-btn { width:100%; padding:18px; border:none; border-radius:20px; cursor:pointer; background:#82e02d; color:#000; font-size:16px; font-weight:900; text-transform: uppercase; box-shadow:0 8px 25px rgba(130, 224, 45, 0.2); }

  /* --- Footer --- */
    .nav-footer {
        position: fixed; bottom: 0; left: 0; right: 0;
        background: rgba(5, 5, 5, 0.85);
        backdrop-filter: blur(25px);
        height: 85px;
        display: flex; justify-content: space-around; align-items: center;
        border-top: 1px solid var(--glass-border);
        z-index: 600;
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
</style>

@php
  $totalInvested = $myBots->sum('invest_amount');
  $totalProfit   = $myBots->sum('profit_earned');
  $activeCnt     = $myBots->count();
  $defaultBot    = $bots->first();
@endphp

{{-- HEADER --}}
<div class="top-header">
  <div class="hdr-row">
    <span class="ai-badge">AI PROTOCOL</span>
    <span class="hdr-title">ROBO<span style="color:#82e02d">TRADE</span></span>
    <div class="live-badge"><span class="live-dot"></span> LIVE</div>
  </div>
  <div class="lottie-wrap">
    <dotlottie-wc src="https://lottie.host/4f65ec4a-60ff-4236-8c98-5dcecb1ea9f6/3K1qNxHL5I.lottie"
      style="width:220px;height:220px;" autoplay loop></dotlottie-wc>
  </div>
</div>

{{-- START BTN --}}
@if($bots->count() > 0)
<div class="start-section">
  <button type="button" onclick="openModal()" class="start-btn">
    <div class="sb-ico"><i class="fa-solid fa-bolt"></i></div>
    <div class="sb-txt">
      <div class="sb-title">Start New Trade</div>
      <div class="sb-sub">Click to activate AI trading bot</div>
    </div>
    <i class="fa-solid fa-chevron-right" style="font-size: 12px; opacity: 0.5"></i>
  </button>
</div>
@endif

{{-- STATS GRID --}}
<div class="stats-row">
  <div class="s-card">
    <div class="s-ico" style="color:#82e02d; background: rgba(130, 224, 45, 0.1)"><i class="fa-solid fa-microchip"></i></div>
    <div class="s-val">{{ $activeCnt }}</div>
    <div class="s-lbl">Active Bots</div>
  </div>
  <div class="s-card">
    <div class="s-ico" style="color:#3b82f6; background: rgba(59, 130, 246, 0.1)"><i class="fa-solid fa-vault"></i></div>
    <div class="s-val">{{ gs('cur_sym') }}{{ showAmount($totalInvested,0) }}</div>
    <div class="s-lbl">Invested</div>
  </div>
  <div class="s-card">
    <div class="s-ico" style="color:#82e02d; background: rgba(130, 224, 45, 0.1)"><i class="fa-solid fa-chart-area"></i></div>
    <div class="s-val" style="color:#82e02d;">+{{ showAmount($totalProfit,0) }}</div>
    <div class="s-lbl">Profit</div>
  </div>
</div>

{{-- ACTIVE BOTS LIST --}}
<div class="sec-wrap">
  <div class="sec-head">
    <div class="sec-title">Active Deployments</div>
    <span class="count-pill">{{ $activeCnt }} RUNNING</span>
  </div>

  @forelse($myBots as $bot)
  @php
    $now = now();
    $start = $bot->created_at;
    $end = $bot->end_at;
    $total = $start->diffInSeconds($end);
    $passed = $start->diffInSeconds($now);
    $pct = $total > 0 ? min(100, round($passed / $total * 100)) : 0;
  @endphp
  <div class="bot-card">
    <div class="bc-strip"></div>
    <div class="bc-top">
      <div class="bc-ico">🤖</div>
      <div>
        <div class="bc-name">{{ $bot->bot->name }}</div>
        <span class="bc-status"><i class="fa-solid fa-circle" style="font-size:6px;"></i> ONLINE</span>
      </div>
      <span class="bc-timer">⏳ {{ diffForHumans($bot->end_at) }}</span>
    </div>
    <div class="bc-body">
      <div class="bc-stat">
        <div class="bc-stat-lbl">Invested</div>
        <div class="bc-stat-val">{{ gs('cur_sym') }}{{ showAmount($bot->invest_amount) }}</div>
      </div>
      <div class="bc-stat" style="text-align:right;">
        <div class="bc-stat-lbl">Profit Earned</div>
        <div class="bc-stat-val profit">+{{ gs('cur_sym') }}{{ showAmount($bot->profit_earned ?? 0) }}</div>
      </div>
    </div>
    <div class="bc-progress">
      <div class="prog-lbl"><span>Progress</span><span>{{ $pct }}%</span></div>
      <div class="prog-bar"><div class="prog-fill" style="width:{{ $pct }}%;"></div></div>
    </div>
  </div>
  @empty
  <div class="empty-box">
    <div class="e-ico"><i class="fa-solid fa-ghost"></i></div>
    <p style="color: #555; font-size: 12px; font-weight: 800; text-transform: uppercase;">No Bots Active</p>
    @if($bots->count() > 0)
      <button class="e-btn" onclick="openModal()">Start Deployment</button>
    @endif
  </div>
  @endforelse
</div>

{{-- MODAL SHEET --}}
@if($bots->count() > 0 && $defaultBot)
<div class="modal-overlay" id="investModal">
  <div class="modal-sheet">
    <div class="modal-handle"></div>
    <div class="modal-title">🚀 Start AI Trading</div>
    <div class="modal-sub">Automated High-Frequency Trading</div>

    <form action="{{ route('user.ai.bot.rent') }}" method="POST">
      @csrf
      <input type="hidden" name="bot_id" value="{{ $defaultBot->id }}">

      <label class="m-lbl">Investment Amount</label>
      <div class="m-inp-wrap">
        <span class="m-cur">{{ gs('cur_sym') }}</span>
        <input type="number" name="amount" class="m-inp"
          min="{{ $defaultBot->price }}"
          max="{{ $defaultBot->max_invest }}"
          step="any"
          placeholder="{{ showAmount($defaultBot->price,0) }} - {{ showAmount($defaultBot->max_invest,0) }}"
          required>
      </div>

      <div class="return-box">
        <div class="rb-lbl">Contracted Yield</div>
        <div class="rb-val">
          @if($defaultBot->profit_type == 1)
            {{ gs('cur_sym') }}{{ showAmount($defaultBot->daily_profit) }}<span style="font-size: 12px; color: #666">/day</span>
          @else
            {{ $defaultBot->daily_profit }}%<span style="font-size: 12px; color: #666">/day</span>
          @endif
        </div>
      </div>

      <button type="submit" class="modal-btn">Confirm Investment</button>
    </form>
  </div>
</div>
@endif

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

@push('script')
<script>
  function openModal() {
    document.getElementById('investModal').classList.add('open');
    document.body.style.overflow = 'hidden';
  }
  function closeModal() {
    document.getElementById('investModal').classList.remove('open');
    document.body.style.overflow = '';
  }
  document.getElementById('investModal')?.addEventListener('click', function(e) {
    if(e.target === this) closeModal();
  });
</script>
@endpush

@endsection