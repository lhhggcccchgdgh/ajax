@extends($activeTemplate . 'layouts.master', ['pageTitle' => trans('My Mining Rigs')])

@push('style')
<style>
    .pink-gradient { background: linear-gradient(135deg, #FF3CAC 0%, #fbda61 100%); }
    .balance-card { border-radius: 35px 35px 5px 35px; box-shadow: 0 20px 40px rgba(255, 60, 172, 0.25); }
    .pink-box { background: rgba(255,255,255,0.85); border: 1px solid #ffe4ed; border-radius: 24px; }
    .rig-card { background: white; border: 1.5px solid #ffe4ed; border-radius: 28px; transition: all 0.3s ease; box-shadow: 0 4px 20px rgba(255,90,205,0.07); }
    .rig-card:hover { border-color: #FF5ACD; box-shadow: 0 8px 30px rgba(255,90,205,0.15); }
    .nav-pill { border-radius: 20px; font-size: 10px; font-weight: 800; padding: 6px 12px; text-transform: uppercase; letter-spacing: 0.05em; transition: all 0.2s; }
    .nav-pill.active { color: white; }
    .nav-pill:not(.active) { background: white; border: 1.5px solid #ffe4ed; color: #9ca3af; }
</style>
@endpush

@section('content')

{{-- ===== PAGE HEADER ===== --}}
<div class="flex items-center justify-between mb-5">
    <div>
        <h1 class="text-xl font-black text-gray-800 uppercase tracking-tight">
            <i class="fas fa-list-ul text-pink-500 mr-1"></i> Mining Account
        </h1>
        <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">My Active Rigs & History</p>
    </div>
    <a href="{{ route('user.miners') }}"
        class="flex items-center gap-1.5 pink-gradient text-white rounded-2xl px-4 py-2 text-[10px] font-black uppercase shadow-sm shadow-pink-200 transition-all">
        <i class="fas fa-plus text-sm"></i> Rent Rig
    </a>
</div>

{{-- ===== LOG NAVIGATION ===== --}}
<div class="pink-box p-3 mb-5">
    <div class="grid grid-cols-3 gap-2">
        <a class="nav-pill text-center {{ request()->routeIs('user.deposit.history') ? 'pink-gradient active' : '' }}"
            href="{{ route('user.deposit.history') }}">Deposit</a>
        <a class="nav-pill text-center {{ request()->routeIs('user.withdraw.history') ? 'pink-gradient active' : '' }}"
            href="{{ route('user.withdraw.history') }}">Withdraw</a>
        <a class="nav-pill text-center {{ request()->routeIs('user.invest.log') ? 'pink-gradient active' : '' }}"
            href="{{ route('user.invest.log') }}">Invest</a>
        <a class="nav-pill text-center {{ request()->routeIs('user.transactions') ? 'pink-gradient active' : '' }}"
            href="{{ route('user.transactions') }}">Wallet</a>
        <a class="nav-pill text-center {{ request()->routeIs('user.commissions') ? 'pink-gradient active' : '' }}"
            href="{{ route('user.commissions') }}">Commis.</a>
        <a class="nav-pill text-center {{ request()->routeIs('user.mining.log') ? 'pink-gradient active' : '' }}"
            href="{{ route('user.mining.log') }}">Rig Log</a>
    </div>
</div>

{{-- ===== STATS SUMMARY ===== --}}
<div class="grid grid-cols-2 gap-3 mb-5">
    <div class="flex items-center gap-3 p-4 rounded-[20px] bg-white border border-pink-100 shadow-sm shadow-pink-50">
        <div class="w-11 h-11 shrink-0 rounded-xl bg-green-100 flex items-center justify-center">
            <i class="fas fa-microchip text-green-500"></i>
        </div>
        <div>
            <p class="text-[9px] font-bold text-gray-400 uppercase leading-none">Active Rigs</p>
            <p class="text-xl font-black text-gray-800">{{ $minings->where('status', 1)->count() }}</p>
        </div>
    </div>
    <div class="flex items-center gap-3 p-4 rounded-[20px] bg-white border border-pink-100 shadow-sm shadow-pink-50">
        <div class="w-11 h-11 shrink-0 rounded-xl bg-yellow-100 flex items-center justify-center">
            <i class="fas fa-server text-yellow-500"></i>
        </div>
        <div>
            <p class="text-[9px] font-bold text-gray-400 uppercase leading-none">Total Rented</p>
            <p class="text-xl font-black text-gray-800">{{ $minings->count() }}</p>
        </div>
    </div>
</div>

{{-- ===== RIGS LIST ===== --}}
<div class="space-y-4 mb-6">
    @forelse($minings as $mining)
        @php
            $plan = $mining->miningPlan;
            $dailyProfit = ($mining->amount * $plan->min_return) / 100;
        @endphp

        <div class="rig-card p-4">
            <div class="flex items-start gap-4">
                {{-- Icon --}}
                <div class="shrink-0">
                    <div class="w-14 h-14 rounded-2xl p-[2px] pink-gradient">
                        <img class="w-full h-full rounded-[12px] object-cover bg-white"
                             src="{{ getImage('assets/images/mining/' . @$plan->icon) }}"
                             alt="Miner">
                    </div>
                </div>

                {{-- Content --}}
                <div class="flex-1 min-w-0">
                    <div class="flex justify-between items-start mb-1">
                        <div>
                            <h3 class="text-base font-black text-gray-800 truncate pr-2">{{ __($plan->name) }}</h3>
                            <p class="text-[10px] font-bold text-pink-400">
                                Inv: {{ showAmount($mining->amount, 0, currencyFormat: false) }} {{ gs('cur_text') }}
                            </p>
                        </div>
                        <div>
                            @if($mining->status == 1)
                                @if($mining->next_profit_at && now()->greaterThanOrEqualTo($mining->next_profit_at))
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[9px] font-black bg-yellow-50 text-yellow-600 border border-yellow-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-yellow-500 mr-1 animate-pulse"></span>
                                        Processing
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[9px] font-black bg-green-50 text-green-600 border border-green-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-green-500 mr-1 animate-pulse"></span>
                                        Running
                                    </span>
                                @endif
                            @else
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[9px] font-black bg-gray-100 text-gray-500 border border-gray-200">
                                    Completed
                                </span>
                            @endif
                        </div>
                    </div>

                    {{-- Stats Row --}}
                    <div class="grid grid-cols-2 gap-2 mt-3 pt-3 border-t border-pink-50">
                        <div>
                            <p class="text-[9px] font-bold text-gray-400 uppercase">Profit Return</p>
                            <p class="text-sm font-black text-gray-800">
                                {{ showAmount($dailyProfit, 2, currencyFormat: false) }} {{ gs('cur_text') }}
                                <span class="text-[10px] text-green-500">({{ number_format($plan->min_return, 2) }}%)</span>
                            </p>
                        </div>
                        <div class="text-right">
                            <p class="text-[9px] font-bold text-gray-400 uppercase">Start Date</p>
                            <p class="text-sm font-black text-gray-800">{{ showDateTime($mining->created_at, 'M d, Y') }}</p>
                        </div>
                    </div>

                    {{-- Timer Rows --}}
                    <div class="mt-3 space-y-1.5">
                        <div class="flex justify-between items-center bg-pink-50 rounded-xl px-3 py-2">
                            <span class="text-[10px] font-bold text-gray-400 uppercase">Next Profit</span>
                            <span class="text-[10px] font-black text-pink-500 next-profit-timer"
                                  data-time="{{ $mining->next_profit_at ? $mining->next_profit_at->timestamp * 1000 : '' }}">
                                @if($mining->status == 1 && $mining->next_profit_at)
                                    @if(now()->greaterThanOrEqualTo($mining->next_profit_at))
                                        Processing...
                                    @else
                                        Calculating...
                                    @endif
                                @else
                                    N/A
                                @endif
                            </span>
                        </div>
                        <div class="flex justify-between items-center bg-pink-50 rounded-xl px-3 py-2">
                            <span class="text-[10px] font-bold text-gray-400 uppercase">Plan End</span>
                            <span class="text-[10px] font-black text-gray-700 plan-end-timer"
                                  data-time="{{ $mining->end_at ? $mining->end_at->timestamp * 1000 : '' }}">
                                @if($mining->end_at && now()->greaterThanOrEqualTo($mining->end_at))
                                    <span class="text-red-500">Expired</span>
                                @elseif($mining->end_at)
                                    {{ diffForHumans($mining->end_at) }}
                                @else
                                    N/A
                                @endif
                            </span>
                        </div>
                        <div class="flex justify-between items-center bg-pink-50 rounded-xl px-3 py-2">
                            <span class="text-[10px] font-bold text-gray-400 uppercase">Duration</span>
                            <span class="text-[10px] font-black text-gray-700">{{ $mining->duration }} Days</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="text-center py-10 bg-white border border-pink-100 rounded-[28px]">
            <div class="w-16 h-16 bg-pink-50 rounded-full flex items-center justify-center mx-auto mb-3">
                <i class="fas fa-server text-pink-300 text-2xl"></i>
            </div>
            <h3 class="font-black text-gray-700 mb-1">No Mining Rigs Yet</h3>
            <p class="text-[11px] text-gray-400 mb-4">You haven't rented any mining rigs yet.</p>
            <a href="{{ route('user.miners') }}"
                class="inline-block pink-gradient text-white px-6 py-2.5 rounded-2xl font-black text-xs shadow-lg shadow-pink-200">
                Rent a Rig
            </a>
        </div>
    @endforelse

    @if($minings->hasPages())
        <div class="mt-4">
            {{ paginateLinks($minings) }}
        </div>
    @endif
</div>

@endsection

@push('script')
<script>
    $(document).ready(function() {
        function updateTimers() {
            $('.next-profit-timer').each(function() {
                try {
                    let nextProfitTime = $(this).attr('data-time');
                    if (!nextProfitTime || nextProfitTime == '') return;
                    let distance = parseInt(nextProfitTime) - new Date().getTime();
                    if (distance < 0) { $(this).text('Processing...'); return; }
                    let h = Math.floor((distance % (1000*60*60*24)) / (1000*60*60));
                    let m = Math.floor((distance % (1000*60*60)) / (1000*60));
                    let s = Math.floor((distance % (1000*60)) / 1000);
                    $(this).text(h + 'h ' + m + 'm ' + s + 's');
                } catch(e) {}
            });

            $('.plan-end-timer').each(function() {
                try {
                    let endTime = $(this).attr('data-time');
                    if (!endTime || endTime == '') return;
                    let distance = parseInt(endTime) - new Date().getTime();
                    if (distance < 0) { $(this).html('<span class="text-red-500">Expired</span>'); return; }
                    let d = Math.floor(distance / (1000*60*60*24));
                    let h = Math.floor((distance % (1000*60*60*24)) / (1000*60*60));
                    let m = Math.floor((distance % (1000*60*60)) / (1000*60));
                    let s = Math.floor((distance % (1000*60)) / 1000);
                    $(this).text(d > 0 ? d + 'd ' + h + 'h ' + m + 'm' : h + 'h ' + m + 'm ' + s + 's');
                } catch(e) {}
            });
        }

        setInterval(updateTimers, 1000);
        updateTimers();
    });
</script>
@endpush
