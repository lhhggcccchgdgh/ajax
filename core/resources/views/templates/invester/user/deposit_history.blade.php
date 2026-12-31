@extends($activeTemplate . 'layouts.master2')
@section('content')

<style>
    /* --- COMPACT MATRIX CORE DNA --- */
    :root {
        --m-bg: #05070a;
        --m-surface: #0f172a;
        --m-orange: #f97316;
        --m-green: #22c55e;
        --m-red: #ef4444;
        --m-border: rgba(255, 255, 255, 0.05);
        --m-text: #64748b;
    }

    body { background: var(--m-bg) !important; color: #f1f5f9; font-family: 'Plus Jakarta Sans', sans-serif; }

    /* Ultra-Compact Header */
    .reg-header { text-align: center; padding: 25px 0 5px; }
    .reg-header h1 { 
        font-size: 18px; font-weight: 900; text-transform: uppercase; 
        letter-spacing: 3px; margin: 0;
        background: linear-gradient(to right, #fff, var(--m-orange));
        -webkit-background-clip: text; -webkit-text-fill-color: transparent;
    }
    .reg-header p { font-size: 8px; letter-spacing: 2px; color: var(--m-text); text-transform: uppercase; margin-top: 2px; }

    /* Slim Navigation (Scrollable for all 6 items) */
    .reg-nav-container { padding: 0 15px; margin: 15px 0; }
    .reg-nav { 
        background: rgba(15, 23, 42, 0.7); padding: 4px; border-radius: 50px; 
        border: 1px solid var(--m-border); display: flex; overflow-x: auto; scrollbar-width: none; 
    }
    .reg-nav::-webkit-scrollbar { display: none; }
    .reg-nav-item { 
        flex: 0 0 auto; padding: 8px 15px; border-radius: 40px; 
        font-size: 9px; font-weight: 800; text-transform: uppercase; color: var(--m-text); text-decoration: none; 
    }
    .reg-nav-item.active { background: rgba(249, 115, 22, 0.1); color: var(--m-orange); border: 1px solid rgba(249, 115, 22, 0.2); }

    /* --- REDUCED BOX SIZE (Compact Matrix Node) --- */
    .matrix-node {
        background: rgba(15, 23, 42, 0.6);
        border: 1px solid var(--m-border);
        backdrop-filter: blur(10px);
        border-radius: 18px; /* Reduced roundness */
        margin: 0 15px 8px;  /* Minimal gap between boxes */
        padding: 10px 14px;  /* High density padding */
        display: flex;
        align-items: center;
        gap: 12px;
        position: relative;
    }

    /* Minimal Status Indicator */
    .matrix-node.st-1 { border-left: 3px solid var(--m-green); } /* Success */
    .matrix-node.st-2 { border-left: 3px solid #eab308; }        /* Pending */
    .matrix-node.st-3 { border-left: 3px solid var(--m-red); }   /* Rejected */

    /* Small Icon Node */
    .icon-node {
        width: 40px; height: 40px; border-radius: 12px;
        background: rgba(255, 255, 255, 0.03); border: 1px solid var(--m-border);
        display: flex; align-items: center; justify-content: center;
        font-size: 14px; position: relative;
    }
    .status-dot {
        position: absolute; top: -1px; right: -1px; width: 8px; height: 8px;
        border-radius: 50%; border: 1.5px solid var(--m-bg);
    }

    .node-details { flex: 1; min-width: 0; }
    .node-details h4 { font-size: 13px; font-weight: 800; margin: 0; color: #fff; line-height: 1.2; }
    .node-details p { font-size: 9px; color: var(--m-text); margin-top: 2px; font-weight: 600; }

    .node-values { text-align: right; }
    .val-amt { font-size: 13px; font-weight: 900; color: var(--m-orange); }
    .val-status { font-size: 8px; font-weight: 900; text-transform: uppercase; margin-top: 4px; }

</style>

<div class="reg-header">
    <h1>{{ __($pageTitle) }} <span>Matrix</span></h1>
    <p>Financial Data Stream</p>
</div>

{{-- Unified 6-Link Compact Navigation --}}
<div class="reg-nav-container">
    <div class="reg-nav">
        <a href="{{ route('user.deposit.history') }}" class="reg-nav-item {{ request()->routeIs('user.deposit.history') ? 'active' : '' }}">Deposit</a>
        <a href="{{ route('user.withdraw.history') }}" class="reg-nav-item {{ request()->routeIs('user.withdraw.history') ? 'active' : '' }}">Withdraw</a>
        <a  href="{{ route('user.transactions') }}" class="reg-nav-item {{ request()->routeIs('user.transactions') ? 'active' : '' }}">Wallet</a>
        <a href="{{ route('user.commissions') }}" class="reg-nav-item {{ request()->routeIs('user.commissions') ? 'active' : '' }}">Commis.</a>
       
    </div>
</div>

<div class="history-container">
    {{-- NOTE: Change $deposits to $withdraws or $transactions depending on the page --}}
    @forelse($deposits as $log)
    <div class="matrix-node st-{{ $log->status }}">
        <div class="icon-node">
            <i class="fas @if($log->trx_type == '-') fa-arrow-up text-red-400 @else fa-arrow-down text-orange-400 @endif"></i>
            <div class="status-dot @if($log->status == 1) bg-green-500 @elseif($log->status == 2) bg-yellow-500 @else bg-red-500 @endif"></div>
        </div>

        <div class="node-details">
            <h4 class="truncate">{{ __($log->details ?? $log->gateway?->name ?? $log->method?->name) }}</h4>
            <p>{{ showDateTime($log->created_at, 'd M Y') }} • <span class="text-slate-400">{{ $log->trx }}</span></p>
        </div>

        <div class="node-values">
            <div class="val-amt">
                {{ $log->trx_type ?? '+' }}{{ showAmount($log->amount) }}
            </div>
            <div class="val-status @if($log->status == 1) text-green-500 @elseif($log->status == 2) text-yellow-500 @else text-red-500 @endif">
                @if($log->status == 1) SUCCESS @elseif($log->status == 2) PENDING @else DECLINED @endif
            </div>
        </div>
    </div>
    @empty
    <div class="py-12 text-center bg-slate-900/20 rounded-[30px] border border-dashed border-slate-800 m-4">
        <i class="fas fa-folder-open text-slate-700 text-xl mb-2 d-block"></i>
        <span class="text-[10px] font-bold text-slate-500 uppercase tracking-widest">Registry_Empty</span>
    </div>
    @endforelse

    @if($deposits->hasPages())
    <div class="px-4 mt-4">
        {{ paginateLinks($deposits) }}
    </div>
    @endif
</div>

@endsection