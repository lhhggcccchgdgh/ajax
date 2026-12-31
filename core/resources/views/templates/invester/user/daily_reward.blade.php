
@extends($activeTemplate . 'layouts.master2')
@section('content')

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<script src="https://unpkg.com/@lottiefiles/dotlottie-wc@0.8.11/dist/dotlottie-wc.js" type="module"></script>

<style>
  * { margin:0; padding:0; box-sizing:border-box; }
  body { font-family:'Segoe UI',sans-serif; background:#f0f4f8; max-width:430px; margin:0 auto; min-height:100vh; padding-bottom:100px; overflow-x:hidden; }

  .top-header { background:#000; padding:18px 18px 70px; position:relative; overflow:hidden; }
  .top-header::before { content:''; position:absolute; top:-60px; right:-60px; width:200px; height:200px; border-radius:50%; background:rgba(255,255,255,0.07); }
  .top-header::after  { content:''; position:absolute; bottom:-30px; left:-30px; width:130px; height:130px; border-radius:50%; background:rgba(255,255,255,0.05); }
  .hdr-row { display:flex; align-items:center; gap:12px; position:relative; z-index:1; }
  .back-btn { width:36px; height:36px; border-radius:50%; background:rgba(255,255,255,0.2); border:1.5px solid rgba(255,255,255,0.3); display:flex; align-items:center; justify-content:center; color:white; text-decoration:none; font-size:15px; flex-shrink:0; }
  .hdr-title { color:white; font-size:17px; font-weight:700; flex:1; text-align:center; }
  .hdr-space { width:36px; }
  .hdr-info { position:relative; z-index:1; text-align:center; margin-top:14px; color:white; }
  .hi-tag { display:inline-flex; align-items:center; gap:6px; background:rgba(255,255,255,0.18); padding:4px 14px; border-radius:20px; font-size:12px; font-weight:600; margin-bottom:6px; }
  .hi-title { font-size:22px; font-weight:900; }
  .hi-sub { font-size:12px; opacity:0.75; margin-top:4px; }

  /* Stats */
  .stats-row { display:grid; grid-template-columns:repeat(3,1fr); gap:10px; margin:-42px 12px 0; position:relative; z-index:10; }
  .stat-card { background:#141414; border-radius:16px; padding:12px 8px; text-align:center; box-shadow:0 4px 16px rgba(0,0,0,0.08); }
  .s-ico { width:34px; height:34px; border-radius:10px; margin:0 auto 6px; display:flex; align-items:center; justify-content:center; font-size:16px; }
  .s-val { font-size:15px; font-weight:800; color:#fff; }
  .s-lbl { font-size:10px; color:#94a3b8; font-weight:600; margin-top:2px; }

  /* Grid */
  .rewards-wrap { padding:18px 12px 0; }
  .sec-title { font-size:14px; font-weight:700; color:#fff; margin-bottom:14px; display:flex; align-items:center; gap:7px; }
  .sec-title i { color:#1a9e8f; }
  .rewards-grid { display:grid; grid-template-columns:repeat(2,1fr); gap:14px; }

  /* Card base */
  .r-card {
    border-radius:20px;
    padding:16px 12px 14px;
    display:flex; flex-direction:column; align-items:center;
    position:relative; text-align:center; min-height:190px;
    border:2.5px solid;
  }

  /* Today active glow */
  .r-card.today-card {
    transform:scale(1.03); z-index:5;
    animation:todayGlow 2.5s ease-in-out infinite;
  }
  @keyframes todayGlow {
    0%,100%{ box-shadow:0 0 0 3px rgba(0,0,0,0.08),0 6px 20px rgba(0,0,0,0.1); }
    50%    { box-shadow:0 0 0 6px rgba(0,0,0,0.04),0 8px 28px rgba(0,0,0,0.15); }
  }

  /* Locked — keep color but overlay lock */
  .r-card.locked-card { filter:brightness(0.92) saturate(0.7); }
  .lock-overlay {
    position:absolute; inset:0; border-radius:18px;
    background:rgba(255,255,255,0.35);
    display:flex; align-items:center; justify-content:center;
    backdrop-filter:blur(1px); z-index:2;
  }
  .lock-overlay i { font-size:32px; color:rgba(0,0,0,0.25); }

  /* Day badge */
  .day-badge { position:absolute; top:-11px; left:50%; transform:translateX(-50%); color:white; font-size:10px; font-weight:800; padding:3px 13px; border-radius:20px; white-space:nowrap; box-shadow:0 2px 6px rgba(0,0,0,0.2); z-index:3; }

  /* Icon circle */
  .r-icon-wrap { width:72px; height:72px; border-radius:50%; border:3px solid rgba(255,255,255,0.6); margin:14px auto 10px; display:flex; align-items:center; justify-content:center; font-size:30px; background:rgba(255,255,255,0.5); }

  /* Amount */
  .r-amount { font-size:16px; font-weight:900; margin-bottom:12px; }

  /* Buttons */
  .r-btn { width:100%; padding:10px 6px; border:none; border-radius:13px; font-size:13px; font-weight:700; cursor:pointer; display:flex; align-items:center; justify-content:center; gap:6px; margin-top:auto; position:relative; z-index:3; }
  .btn-collect { color:white; box-shadow:0 4px 14px rgba(0,0,0,0.2); }
  .btn-collect:active { transform:scale(0.97); }
  .btn-collected { background:rgba(255,255,255,0.7); color:#16a34a; cursor:default; font-weight:800; }
  .btn-missed    { background:rgba(255,255,255,0.7); color:#ef4444; cursor:default; font-weight:800; }
  .btn-locked    { background:rgba(255,255,255,0.5); color:rgba(0,0,0,0.35); cursor:not-allowed; font-weight:700; }

  /* Info */
  .info-card { margin:16px 12px 0; background:#141414; border-radius:18px; padding:14px 16px; box-shadow:0 2px 10px rgba(0,0,0,0.05); border-left:4px solid #82e02d; }
  .info-hd { font-size:13px; font-weight:700; color:#82e02d; margin-bottom:10px; display:flex; align-items:center; gap:7px; }
  .info-hd i { color:#82e02d; }
  .info-li { font-size:11.5px; color:#fff; padding:4px 0; display:flex; gap:8px; }
  .info-li::before { content:'•'; color:#82e02d; font-weight:900; flex-shrink:0; }
  .nav-footer { position: fixed; bottom: 0; left: 0; right: 0; background: #000; height: 75px; display: flex; justify-content: space-around; align-items: center; box-shadow: 0 -5px 20px rgba(0,0,0,0.05); z-index: 1000; border-radius: 20px 20px 0 0; }
    .nav-item { display: flex; flex-direction: column; align-items: center; text-decoration: none; color: #555; }
    .nav-item.active { color: #82E02D; }
    .nav-item i { font-size: 20px; }
    .nav-item span { font-size: 10px; font-weight: 700; margin-top: 4px; }
    .center-game { width: 60px; height: 60px; background: #82E02D; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-top: -45px; border: 5px solid #000; box-shadow: 0 8px 15px rgb(119 116 117 / 30%); color: #000; }
    

  /* Footer */
  .footer-nav { position:fixed; bottom:0; left:50%; transform:translateX(-50%); width:100%; max-width:430px; background:white; display:flex; justify-content:space-around; padding:10px 0 14px; box-shadow:0 -2px 15px rgba(0,0,0,0.08); border-top-left-radius:18px; border-top-right-radius:18px; z-index:100; }
  .nav-item { text-decoration:none; display:flex; flex-direction:column; align-items:center; gap:3px; flex:1; color:#aaa; }
  .nav-item.active { color:#1a73e8; }
  .nav-item i { font-size:20px; display:block; }
  .nav-item span { font-size:10px; font-weight:600; }
</style>

<div class="top-header">
  <div class="hdr-row">
    <a href="javascript:history.back()" class="back-btn"><i class="fa-solid fa-chevron-left"></i></a>
    <div class="hdr-title">Daily Reward</div>
    <div class="hdr-space"></div>
  </div>
  <div class="hdr-info">
    <div class="hi-tag"><i class="fa-solid fa-calendar-check"></i> Daily Check-In</div>
    <div class="hi-title">Collect Every Day! 🎁</div>
    <div class="hi-sub">Missed days cannot be recovered</div>
  </div>
</div>

@php
  $totalDays   = $rewards->count();
  $todayReward = $rewards->get($currentDayIndex - 1);

  // Each day: full vivid background gradient + matching colors
  $palette = [
    1 => ['grad'=>'linear-gradient(135deg,#fbbf24,#f59e0b)','border'=>'#f59e0b','badge'=>'#d97706','icon'=>'fa-coins',   'amount_c'=>'#7c2d12','btn_bg'=>'#d97706'],
    2 => ['grad'=>'linear-gradient(135deg,#34d399,#10b981)','border'=>'#10b981','badge'=>'#047857','icon'=>'fa-gem',    'amount_c'=>'#022c22','btn_bg'=>'#047857'],
    3 => ['grad'=>'linear-gradient(135deg,#60a5fa,#3b82f6)','border'=>'#3b82f6','badge'=>'#1d4ed8','icon'=>'fa-star',   'amount_c'=>'#1e3a5f','btn_bg'=>'#1d4ed8'],
    4 => ['grad'=>'linear-gradient(135deg,#a78bfa,#8b5cf6)','border'=>'#8b5cf6','badge'=>'#6d28d9','icon'=>'fa-bolt',   'amount_c'=>'#2e1065','btn_bg'=>'#6d28d9'],
    5 => ['grad'=>'linear-gradient(135deg,#f472b6,#ec4899)','border'=>'#ec4899','badge'=>'#be185d','icon'=>'fa-fire',   'amount_c'=>'#500724','btn_bg'=>'#be185d'],
    6 => ['grad'=>'linear-gradient(135deg,#22d3ee,#06b6d4)','border'=>'#06b6d4','badge'=>'#0e7490','icon'=>'fa-rocket', 'amount_c'=>'#083344','btn_bg'=>'#0e7490'],
    7 => ['grad'=>'linear-gradient(135deg,#fb923c,#f97316)','border'=>'#f97316','badge'=>'#c2410c','icon'=>'fa-trophy', 'amount_c'=>'#431407','btn_bg'=>'#c2410c'],
  ];
@endphp



<div class="stats-row">
  <div class="stat-card">
    <div class="s-ico" style="background: #1a9e8f;color: #e0f2f1;"><i class="fa-solid fa-fire"></i></div>
    <div class="s-val">{{ $currentDayIndex }}</div>
    <div class="s-lbl">Current Day</div>
  </div>
  <div class="stat-card">
    <div class="s-ico" style="background:#e3f2fd;color:#1565c0;"><i class="fa-solid fa-layer-group"></i></div>
    <div class="s-val">{{ $totalDays }}</div>
    <div class="s-lbl">Total Days</div>
  </div>
  <div class="stat-card">
    <div class="s-ico" style="background:#f97316;color:#fff7ed;"><i class="fa-solid fa-coins"></i></div>
    <div class="s-val">{{ ($todayReward->amount ?? 0) > 0 ? gs('cur_sym').showAmount($todayReward->amount,0) : '🎁' }}</div>
    <div class="s-lbl">Today's Reward</div>
  </div>
</div>

<div class="rewards-wrap">
  <div class="sec-title"><i class="fa-solid fa-calendar-days"></i> Your 7-Day Rewards</div>
  <div class="rewards-grid">

    @forelse($rewards as $reward)
    @php
      $i        = $loop->iteration;
      $isToday  = $i == $currentDayIndex;
      $isPast   = $i < $currentDayIndex;
      $isLocked = $i > $currentDayIndex;
      $isDone   = ($isToday && $isClaimed) || $isPast;
      $p        = $palette[$i] ?? $palette[($i % 7) ?: 7];
      $cardCls  = $isLocked ? 'locked-card' : ($isToday && !$isClaimed ? 'today-card' : '');
      $hasAmt   = ($reward->amount ?? 0) > 0;
    @endphp

    <div class="r-card {{ $cardCls }}"
         style="background:{{ $p['grad'] }};border-color:{{ $p['border'] }};">

      {{-- Day badge --}}
      <div class="day-badge" style="background:{{ $p['badge'] }};">
        @if($isDone) ✓ @elseif($isLocked) 🔒 @else ⭐ @endif
        Day {{ $reward->name ?? $i }}
      </div>

      {{-- Lock overlay for locked cards (keeps color visible) --}}
      @if($isLocked)
        <div class="lock-overlay"><i class="fa-solid fa-lock"></i></div>
      @endif

      {{-- Icon / Lottie --}}
      @if($isToday && !$isClaimed)
        <div style="margin:14px auto 10px;">
          <dotlottie-wc src="https://lottie.host/013b4191-dae2-4ac0-ab47-8a3297f81fed/ZKZWnkvzTz.lottie"
            style="width:76px;height:76px;" autoplay loop></dotlottie-wc>
        </div>
      @else
        <div class="r-icon-wrap">
          @if($isDone)
            <i class="fa-solid fa-check" style="color:#16a34a;"></i>
          @else
            <i class="fa-solid {{ $p['icon'] }}" style="color:white;"></i>
          @endif
        </div>
      @endif

      {{-- Amount --}}
      <div class="r-amount" style="color:white;text-shadow:0 1px 4px rgba(0,0,0,0.25);">
        @if($hasAmt)
          {{ gs('cur_sym') }}{{ showAmount($reward->amount) }}
        @else
          🎁 Reward
        @endif
      </div>

      {{-- Button --}}
      @if($isToday)
        @if($isClaimed)
          <button class="r-btn btn-collected"><i class="fa-solid fa-check"></i> Collected!</button>
        @else
          <form action="{{ route('user.daily.reward.claim') }}" method="POST" style="width:100%;">
            @csrf
            <button type="submit" class="r-btn btn-collect" style="background:{{ $p['btn_bg'] }};">
              <i class="fa-solid fa-bolt"></i> Collect Now
            </button>
          </form>
        @endif
      @elseif($isPast)
        <button class="r-btn btn-missed"><i class="fa-solid fa-xmark"></i> Missed</button>
      @else
        <button class="r-btn btn-locked"><i class="fa-solid fa-lock"></i> Locked</button>
      @endif

    </div>
    @empty
      <div style="grid-column:1/-1;text-align:center;padding:50px 0;">
        <p style="font-size:14px;color:#94a3b8;">No rewards configured yet.</p>
      </div>
    @endforelse
  </div>
</div>

<div class="info-card">
  <div class="info-hd"><i class="fa-solid fa-circle-info"></i> Instructions</div>
  <div class="info-li">Rewards available 24 hours based on server time.</div>
  <div class="info-li">Click "Collect Now" to receive your daily reward.</div>
  <div class="info-li">Unclaimed rewards cannot be recovered.</div>
  <div class="info-li">Rewards credited to your Interest Wallet.</div>
</div>


@endsection