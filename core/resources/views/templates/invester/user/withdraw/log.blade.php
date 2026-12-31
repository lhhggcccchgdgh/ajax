@extends($activeTemplate . 'layouts.master2', ['pageTitle' => trans('Withdraw Log')])
@section('content')

<style>
    /* --- COMPACT MATRIX CORE DNA --- */
    :root {
        --m-bg: #07090c;
        --m-surface: #0f1218;
        --m-green: #00ff41;
        --m-orange: #ff9d00;
        --m-border: rgba(255, 255, 255, 0.05);
        --m-text: #64748b;
    }

    body { 
        background-color: var(--m-bg) !important; 
        color: #ffffff; 
        font-family: 'Inter', sans-serif; 
    }

    /* Tightened Header */
    .reg-header { text-align: center; padding: 25px 0 10px; }
    .reg-header h1 { 
        font-size: 20px; font-weight: 900; text-transform: uppercase; 
        letter-spacing: 4px; margin: 0; color: #fff;
    }
    .reg-header span { color: var(--m-orange); }
    .reg-header p { 
        font-size: 8px; letter-spacing: 2px; color: var(--m-text); 
        text-transform: uppercase; margin-top: 2px; 
    }

    /* Slim Navigation */
    .reg-nav-container { padding: 0 15px; margin: 10px 0; }
    .reg-nav { 
        background: var(--m-surface); 
        padding: 4px; 
        border-radius: 50px; 
        border: 1px solid var(--m-border); 
        display: flex; 
        overflow-x: auto; 
        scrollbar-width: none; 
    }
    .reg-nav::-webkit-scrollbar { display: none; }
    .reg-nav-item { 
        flex: 0 0 auto; 
        padding: 8px 18px; 
        border-radius: 40px; 
        font-size: 9px; 
        font-weight: 800; 
        text-transform: uppercase; 
        color: var(--m-text); 
        text-decoration: none; 
    }
    .reg-nav-item.active { 
        background: #1c222c; 
        color: var(--m-orange); 
        border: 1px solid rgba(255,157,0,0.15); 
    }

    /* COMPACT CARDS (Box size reduced) */
    .log-card {
        background: var(--m-surface);
        border: 1px solid var(--m-border);
        border-radius: 18px; /* Reduced from 30px */
        margin: 0 15px 8px;  /* Tighter spacing between cards */
        padding: 12px 16px;  /* Reduced from 20px */
        display: flex;
        align-items: center;
        position: relative;
        overflow: hidden;
    }

    .log-card::before {
        content: ""; position: absolute; left: 0; top: 30%; bottom: 30%; width: 3px; border-radius: 0 5px 5px 0;
    }
    .st-1::before { background: var(--m-green); box-shadow: 0 0 10px var(--m-green); }
    .st-2::before { background: var(--m-orange); box-shadow: 0 0 10px var(--m-orange); }
    .st-3::before { background: #ef4444; box-shadow: 0 0 10px #ef4444; }

    /* Scaled Down Icons */
    .icon-node {
        width: 42px; height: 42px; border-radius: 12px;
        background: #161b24; border: 1px solid var(--m-border);
        display: flex; align-items: center; justify-content: center;
        font-size: 16px; color: var(--m-orange); margin-right: 12px;
        position: relative;
    }
    .status-dot {
        position: absolute; top: 8px; right: 8px; width: 6px; height: 6px;
        border-radius: 50%; border: 1.5px solid var(--m-surface);
    }

    .log-details { flex: 1; min-width: 0; }
    .log-details h4 { font-size: 13px; font-weight: 800; margin: 0; color: #fff; line-height: 1.2; }
    .log-details p { font-size: 9px; color: var(--m-text); margin-top: 2px; font-weight: 600; }

    .log-values { text-align: right; }
    .val-amt { font-size: 13px; font-weight: 900; color: var(--m-orange); }
    .val-status { font-size: 8px; font-weight: 900; text-transform: uppercase; margin-top: 4px; letter-spacing: 0.5px; }

</style>

<div class="reg-header">
    <h1>System <span>Registry</span></h1>
    <p>Data Stream x0442</p>
</div>

<div class="reg-nav-container">
    <div class="reg-nav">
        <a href="{{ route('user.deposit.history') }}" class="reg-nav-item {{ request()->routeIs('user.deposit.history') ? 'active' : '' }}">Deposit</a>
        <a href="{{ route('user.withdraw.history') }}" class="reg-nav-item {{ request()->routeIs('user.withdraw.history') ? 'active' : '' }}">Withdraw</a>
        <a  href="{{ route('user.transactions') }}" class="reg-nav-item {{ request()->routeIs('user.transactions') ? 'active' : '' }}">Wallet</a>
        <a href="{{ route('user.commissions') }}" class="reg-nav-item {{ request()->routeIs('user.commissions') ? 'active' : '' }}">Commis.</a>
        
    </div>
</div>

<div class="log-container">
    @forelse($withdraws as $withdraw)
    <div class="log-card st-{{ $withdraw->status }}">
        <div class="icon-node">
            <i class="fas fa-arrow-up"></i>
            <div class="status-dot" style="background: @if($withdraw->status == 1) var(--m-green) @elseif($withdraw->status == 2) var(--m-orange) @else #ef4444 @endif"></div>
        </div>

        <div class="log-details">
            <h4>Withdraw via {{ __(@$withdraw->method->name) }}</h4>
            <p>{{ showDateTime($withdraw->created_at, 'd M Y') }} • {{ $withdraw->trx }}</p>
        </div>

        <div class="log-values">
            <div class="val-amt">+{{ showAmount($withdraw->amount) }} {{ gs('cur_text') }}</div>
            <div class="val-status" style="color: @if($withdraw->status == 1) var(--m-green) @elseif($withdraw->status == 2) var(--m-orange) @else #ef4444 @endif">
                @if($withdraw->status == 1) SUCCESS @elseif($withdraw->status == 2) PENDING @else REJECTED @endif
            </div>
        </div>
    </div>
    @empty
    <div style="text-align:center; padding:40px; color: var(--m-text); text-transform:uppercase; font-size:9px; letter-spacing:2px;">
        <i class="fas fa-database mb-3 d-block" style="font-size:18px; opacity:0.5;"></i>
        Registry_Empty
    </div>
    @endforelse

    @if($withdraws->hasPages())
    <div class="px-3 mt-2">
        {{ paginateLinks($withdraws) }}
    </div>
    @endif
</div>

@endsection