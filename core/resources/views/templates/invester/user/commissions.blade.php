@extends($activeTemplate . 'layouts.master2', ['pageTitle' => trans('Commission Log')])
@section('content')

<style>
    /* --- COMPACT MATRIX CORE DNA --- */
    :root {
        --m-bg: #05070a;
        --m-surface: #0f172a;
        --m-orange: #f97316;
        --m-green: #22c55e;
        --m-border: rgba(255, 255, 255, 0.05);
        --m-text: #64748b;
    }

    body { 
        background-color: var(--m-bg) !important; 
        color: #f1f5f9; 
        font-family: 'Plus Jakarta Sans', sans-serif; 
    }

    /* Compact Header */
    .reg-header { text-align: center; padding: 25px 0 5px; }
    .reg-header h1 { 
        font-size: 18px; font-weight: 900; text-transform: uppercase; 
        letter-spacing: 3px; margin: 0;
        background: linear-gradient(to right, #fff, var(--m-orange));
        -webkit-background-clip: text; -webkit-text-fill-color: transparent;
    }
    .reg-header p { font-size: 8px; letter-spacing: 2px; color: var(--m-text); text-transform: uppercase; margin-top: 2px; }

    /* Slim Navigation (Scrollable) */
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

    /* --- COMPACT MATRIX NODE --- */
    .matrix-node {
        background: rgba(15, 23, 42, 0.6);
        border: 1px solid var(--m-border);
        backdrop-filter: blur(10px);
        border-radius: 18px;
        margin: 0 15px 8px;
        padding: 10px 14px;
        display: flex;
        align-items: center;
        gap: 12px;
        position: relative;
        border-left: 3px solid var(--m-orange); /* Highlight for commissions */
    }

    /* Small Icon Node */
    .icon-node {
        width: 40px; height: 40px; border-radius: 12px;
        background: rgba(255, 255, 255, 0.03); border: 1px solid var(--m-border);
        display: flex; align-items: center; justify-content: center;
        font-size: 14px; color: var(--m-orange);
    }

    .node-details { flex: 1; min-width: 0; }
    .node-details h4 { font-size: 13px; font-weight: 800; margin: 0; color: #fff; line-height: 1.2; }
    .node-details p { font-size: 9px; color: var(--m-text); margin-top: 2px; font-weight: 600; }

    .node-values { text-align: right; }
    .val-amt { font-size: 13px; font-weight: 900; color: var(--m-green); } /* Green for profit */
    .val-type { font-size: 8px; font-weight: 900; text-transform: uppercase; margin-top: 4px; color: var(--m-orange); }

</style>

<div class="reg-header">
    <h1>Commission <span>Registry</span></h1>
    <p>Network Rewards Stream</p>
</div>

{{-- Unified Navigation --}}
<div class="reg-nav-container">
    <div class="reg-nav">
        <a href="{{ route('user.deposit.history') }}" class="reg-nav-item {{ request()->routeIs('user.deposit.history') ? 'active' : '' }}">Deposit</a>
        <a href="{{ route('user.withdraw.history') }}" class="reg-nav-item {{ request()->routeIs('user.withdraw.history') ? 'active' : '' }}">Withdraw</a>
        <a href="{{ route('user.transactions') }}" class="reg-nav-item {{ request()->routeIs('user.transactions') ? 'active' : '' }}">Wallet</a>
        <a href="{{ route('user.commissions') }}" class="reg-nav-item {{ request()->routeIs('user.commissions') ? 'active' : '' }}">Commis.</a>
        
    </div>
</div>

<div class="history-container">
    @forelse($referralTransactions as $transaction)
    <div class="matrix-node">
        <div class="icon-node">
            <i class="fas fa-gift"></i>
        </div>

        <div class="node-details">
            <h4 class="truncate">{{ __($transaction->details) }}</h4>
            <p>{{ showDateTime($transaction->created_at, 'd M Y') }} • <span class="text-slate-400">ID: #{{ $transaction->id }}</span></p>
        </div>

        <div class="node-values">
            <div class="val-amt">
                +{{ showAmount($transaction->amount) }} {{ gs('cur_text') }}
            </div>
            <div class="val-type">
                {{ __($transaction->remark) ?? 'Reward' }}
            </div>
        </div>
    </div>
    @empty
    <div class="py-12 text-center bg-slate-900/20 rounded-[30px] border border-dashed border-slate-800 m-4">
        <i class="fas fa-box-open text-slate-700 text-xl mb-2 d-block"></i>
        <span class="text-[10px] font-bold text-slate-500 uppercase tracking-widest">No_Rewards_Found</span>
    </div>
    @endforelse

    @if($referralTransactions->hasPages())
    <div class="px-4 mt-4">
        {{ paginateLinks($referralTransactions) }}
    </div>
    @endif
</div>

@endsection