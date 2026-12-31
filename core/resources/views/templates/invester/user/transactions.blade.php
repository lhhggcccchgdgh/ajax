@extends($activeTemplate . 'layouts.master2')
@section('content')

<style>
    /* --- COMPACT MATRIX REGISTRY DNA --- */
    :root {
        --m-bg: #07090c;
        --m-surface: #0f1218;
        --m-green: #00ff41;
        --m-orange: #ff9d00;
        --m-red: #ff3e3e;
        --m-border: rgba(255, 255, 255, 0.05);
        --m-text-dim: #64748b;
    }

    body { background-color: var(--m-bg) !important; color: #ffffff; font-family: 'Inter', sans-serif; }

    /* Compact Header */
    .reg-header { text-align: center; padding: 25px 0 5px; }
    .reg-header h1 { font-size: 20px; font-weight: 900; text-transform: uppercase; letter-spacing: 4px; margin: 0; }
    .reg-header span { color: var(--m-orange); }
    .reg-header p { font-size: 8px; letter-spacing: 2px; color: var(--m-text-dim); text-transform: uppercase; margin-top: 2px; }

    /* Tight Navigation */
    .reg-nav-container { padding: 0 15px; margin: 15px 0; }
    .reg-nav { background: var(--m-surface); padding: 4px; border-radius: 50px; border: 1px solid var(--m-border); display: flex; overflow-x: auto; scrollbar-width: none; }
    .reg-nav-item { flex: 0 0 auto; padding: 8px 18px; border-radius: 40px; font-size: 9px; font-weight: 800; text-transform: uppercase; color: var(--m-text-dim); text-decoration: none; }
    .reg-nav-item.active { background: #1c222c; color: var(--m-orange); border: 1px solid rgba(255,157,0,0.15); }

    /* REDUCED BOX SIZE (Compact Cards) */
    .matrix-card {
        background: var(--m-surface);
        border: 1px solid var(--m-border);
        border-radius: 20px; /* Reduced roundness for compact feel */
        margin: 0 15px 8px;  /* Reduced margin between boxes */
        padding: 12px 16px;  /* Significantly reduced internal padding */
        display: flex;
        align-items: center;
        position: relative;
        overflow: hidden;
    }

    .matrix-card::before {
        content: ""; position: absolute; left: 0; top: 30%; bottom: 30%; width: 3px; border-radius: 0 5px 5px 0;
    }
    .status-plus::before { background: var(--m-green); box-shadow: 0 0 10px var(--m-green); }
    .status-minus::before { background: var(--m-red); box-shadow: 0 0 10px var(--m-red); }

    /* Scaled Down Icon Node */
    .icon-node {
        width: 42px; height: 42px; border-radius: 12px;
        background: #161b24; border: 1px solid var(--m-border);
        display: flex; align-items: center; justify-content: center;
        font-size: 14px; margin-right: 12px; position: relative;
    }

    .indicator-dot { position: absolute; top: 8px; right: 8px; width: 6px; height: 6px; border-radius: 50%; border: 1.5px solid var(--m-surface); }

    .log-info { flex: 1; min-width: 0; }
    .log-info h4 { font-size: 13px; font-weight: 800; margin: 0; color: #fff; text-transform: uppercase; line-height: 1.2; }
    .log-info p { font-size: 9px; color: var(--m-text-dim); margin-top: 2px; font-weight: 600; }

    .log-values { text-align: right; }
    .log-amt { font-size: 14px; font-weight: 900; }
    .post-bal { font-size: 8px; font-weight: 700; color: var(--m-text-dim); margin-top: 4px; text-transform: uppercase; }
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

<div class="list-container">
    @forelse($transactions as $trx)
    <div class="matrix-card {{ $trx->trx_type == '+' ? 'status-plus' : 'status-minus' }}">
        <div class="icon-node">
            <i class="fas {{ $trx->trx_type == '+' ? 'fa-arrow-down' : 'fa-arrow-up' }} {{ $trx->trx_type == '+' ? 'text-success' : 'text-danger' }}" style="color: {{ $trx->trx_type == '+' ? 'var(--m-green)' : 'var(--m-red)' }}"></i>
            <div class="indicator-dot" style="background: {{ $trx->trx_type == '+' ? 'var(--m-green)' : 'var(--m-red)' }}"></div>
        </div>

        <div class="log-info">
            <h4>{{ __($trx->details) }}</h4>
            <p>{{ showDateTime($trx->created_at, 'd M Y') }}</p>
        </div>

        <div class="log-values">
            <div class="log-amt" style="color: {{ $trx->trx_type == '+' ? 'var(--m-green)' : 'var(--m-red)' }}">
                {{ $trx->trx_type }}{{ showAmount($trx->amount) }}
            </div>
            <div class="post-bal">Bal: {{ showAmount($trx->post_balance) }}</div>
        </div>
    </div>
    @empty
    <div style="text-align:center; padding:50px 20px; color: var(--m-text-dim); text-transform:uppercase; font-size:9px; letter-spacing:2px;">
        Registry_Logs_Void
    </div>
    @endforelse

    @if($transactions->hasPages())
    <div class="px-4 mt-2">
        {{ paginateLinks($transactions) }}
    </div>
    @endif
</div>

@endsection