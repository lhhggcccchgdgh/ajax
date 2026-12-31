@extends($activeTemplate . 'layouts.master')

@push('style')
<style>
    .pink-gradient { background: linear-gradient(135deg, #FF3CAC 0%, #fbda61 100%); }
    .balance-card { border-radius: 35px 35px 5px 35px; box-shadow: 0 20px 40px rgba(255, 60, 172, 0.25); }
    .pink-box { background: rgba(255,255,255,0.85); border: 1px solid #ffe4ed; border-radius: 24px; transition: all 0.3s ease; }
    .pink-box:hover { border-color: #ff5acd; background: #fff0f6; }
    .icon-bg { width: 50px; height: 50px; border-radius: 16px; display: flex; align-items: center; justify-content: center; box-shadow: 0 5px 15px rgba(0,0,0,0.06); }
    .rig-card { background: white; border: 1.5px solid #ffe4ed; border-radius: 28px; transition: all 0.3s ease; box-shadow: 0 4px 20px rgba(255,90,205,0.07); }
    .rig-card:hover { border-color: #FF5ACD; box-shadow: 0 8px 30px rgba(255,90,205,0.15); transform: translateY(-2px); }
    .hot-badge { background: linear-gradient(135deg, #FF3CAC, #ff6b6b); font-size: 9px; font-weight: 900; color: white; padding: 2px 8px; border-radius: 20px; }
    @keyframes pulse-ring {
        0%, 100% { transform: scale(1); opacity: 1; }
        50% { transform: scale(1.15); opacity: 0.7; }
    }
    .mining-pulse { animation: pulse-ring 1.5s ease-in-out infinite; }
</style>
@endpush

@section('content')

{{-- ===== PAGE HEADER ===== --}}
<div class="flex items-center justify-between mb-5">
    <div>
        <h1 class="text-xl font-black text-gray-800 uppercase tracking-tight">
            <i class="fas fa-microchip text-pink-500 mr-1"></i> AI Mining
        </h1>
        <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Rent High-Power Mining Rigs</p>
    </div>
    <a href="{{ route('user.mining.log') }}"
        class="flex items-center gap-1.5 bg-white border border-pink-200 text-pink-500 rounded-2xl px-4 py-2 text-[10px] font-black uppercase shadow-sm hover:bg-pink-50 transition-all">
        <i class="fas fa-list-ul text-sm"></i> My Rigs
    </a>
</div>

{{-- ===== LIVE STATS CARD ===== --}}
<div class="pink-gradient balance-card p-6 text-white relative overflow-hidden mb-6">
    <div class="absolute -top-10 -right-10 w-40 h-40 bg-white/10 rounded-full blur-3xl"></div>
    <div class="absolute -bottom-8 -left-8 w-32 h-32 bg-white/10 rounded-full blur-2xl"></div>

    <div class="relative z-10">
        <div class="flex items-start justify-between mb-4">
            <div>
                <p class="text-[10px] font-bold opacity-80 uppercase tracking-[2px] mb-1">Total Mined</p>
                <h2 class="text-3xl font-black tracking-tight"
                    id="live-total-mined"
                    data-balance="{{ $totalMined ?? 0 }}"
                    data-profit="{{ $totalProfitPerSecond ?? 0 }}"
                    data-paid="{{ $totalPaid ?? 0 }}">
                    {{ showAmount($totalMined ?? 0, currencyFormat: false) }}
                    <span class="text-sm font-normal opacity-70">{{ gs('cur_text') }}</span>
                </h2>
            </div>
            <div class="bg-white/20 p-3 rounded-2xl backdrop-blur-md">
                <i class="fas fa-hammer text-xl mining-pulse"></i>
            </div>
        </div>

        {{-- Progress Bar --}}
        @php $powerWidth = min(100, (($activeHashrate ?? 0) / 500) * 100); @endphp
        <div class="mb-3">
            <div class="flex justify-between text-[9px] font-bold opacity-70 uppercase mb-1">
                <span>Mining Power</span>
                <span>{{ showAmount($activeHashrate ?? 0, 2, currencyFormat: false) }} TH/s</span>
            </div>
            <div class="h-2 w-full bg-white/20 rounded-full overflow-hidden">
                <div class="h-full bg-white rounded-full transition-all duration-1000" style="width: {{ $powerWidth }}%;"></div>
            </div>
        </div>

        {{-- Bottom Row --}}
        <div class="flex justify-between items-center bg-white/10 rounded-2xl px-4 py-3 border border-white/20">
            <div>
                <p class="text-[9px] font-bold opacity-70 uppercase leading-none mb-1">Session Profit</p>
                <p class="text-sm font-black" id="live-session-profit">
                    +{{ showAmount(($totalMined ?? 0) - ($totalPaid ?? 0), 4, currencyFormat: false) }}
                </p>
            </div>
            <div class="w-[1px] h-8 bg-white/20"></div>
            <div class="text-right">
                <p class="text-[9px] font-bold opacity-70 uppercase leading-none mb-1">Efficiency</p>
                <p class="text-sm font-black">99.8% <span class="text-[10px] opacity-70">Up</span></p>
            </div>
            <div class="w-[1px] h-8 bg-white/20"></div>
            <div class="text-right">
                <p class="text-[9px] font-bold opacity-70 uppercase leading-none mb-1">Status</p>
                <p class="text-sm font-black flex items-center gap-1">
                    <span class="w-1.5 h-1.5 bg-white rounded-full animate-ping inline-block"></span> Live
                </p>
            </div>
        </div>
    </div>
</div>

{{-- ===== MINING RIGS LIST ===== --}}
<h3 class="text-gray-800 font-extrabold text-sm px-1 mb-4 flex items-center gap-2 uppercase tracking-widest">
    <i class="fas fa-server text-pink-500"></i> Available Mining Rigs
</h3>

<div class="space-y-4 mb-8">
    @forelse($miners as $miner)
        <div class="rig-card p-4">
            <div class="flex items-start gap-4">
                {{-- Icon --}}
                <div class="relative shrink-0">
                    <div class="w-16 h-16 rounded-2xl p-[2px] pink-gradient">
                        <img src="{{ getImage('assets/images/mining/' . $miner->icon) }}"
                             class="w-full h-full object-cover rounded-[14px] bg-white"
                             alt="{{ $miner->coin_code }}">
                    </div>
                    @if($loop->first || $miner->min_return > 5)
                        <span class="hot-badge absolute -top-2 -right-2 shadow-lg">HOT</span>
                    @endif
                </div>

                {{-- Content --}}
                <div class="flex-1 min-w-0">
                    <div class="flex justify-between items-start mb-1">
                        <h3 class="text-base font-black text-gray-800 truncate">{{ $miner->name }}</h3>
                        <span class="bg-pink-50 text-pink-500 border border-pink-100 text-[9px] font-black px-2 py-0.5 rounded-full uppercase">
                            {{ $miner->tag }}
                        </span>
                    </div>

                    <div class="flex items-end justify-between mt-3">
                        <div>
                            <p class="text-[9px] font-bold text-gray-400 uppercase">Price</p>
                            <p class="text-lg font-black text-gray-800">
                                {{ showAmount($miner->price, 0, currencyFormat: false) }}
                                <span class="text-xs text-gray-400">{{ gs('cur_text') }}</span>
                            </p>
                        </div>
                        <div class="text-center">
                            <p class="text-[9px] font-bold text-gray-400 uppercase">Return</p>
                            <p class="text-sm font-black text-green-500">{{ number_format($miner->min_return, 2) }}% / Day</p>
                        </div>
                        <div class="text-right">
                            <p class="text-[9px] font-bold text-gray-400 uppercase">Duration</p>
                            <p class="text-sm font-black text-gray-700">{{ $miner->duration }} Days</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Action --}}
            <div class="mt-4 pt-3 border-t border-pink-50 flex items-center justify-between gap-3">
                <p class="text-[10px] text-gray-400 leading-tight max-w-[50%]">
                    Includes maintenance fee & electricity cost
                </p>
                <form action="{{ route('user.mining.rent') }}" method="POST" class="flex-1">
                    @csrf
                    <input type="hidden" name="id" value="{{ $miner->id }}">
                    <button type="submit"
                        class="w-full pink-gradient text-white font-black py-2.5 rounded-2xl shadow-lg shadow-pink-200 transition-all active:scale-95 text-xs flex items-center justify-center gap-2">
                        <i class="fas fa-bolt"></i> RENT RIG
                    </button>
                </form>
            </div>
        </div>
    @empty
        <div class="text-center py-10 bg-white border border-pink-100 rounded-[28px]">
            <div class="w-16 h-16 bg-pink-50 rounded-full flex items-center justify-center mx-auto mb-3">
                <i class="fas fa-server text-pink-300 text-2xl"></i>
            </div>
            <h3 class="font-black text-gray-700 mb-1">No Mining Plans Available</h3>
            <p class="text-[11px] text-gray-400">Check back soon for new rigs</p>
        </div>
    @endforelse
</div>

@push('script')
<script>
    $(document).ready(function() {
        let totalElement = $('#live-total-mined');
        let sessionElement = $('#live-session-profit');

        if (!totalElement.length) return;

        let currentTotal = parseFloat(totalElement.attr('data-balance')) || 0;
        let profitPerSecond = parseFloat(totalElement.attr('data-profit')) || 0;
        let totalPaid = parseFloat(totalElement.attr('data-paid')) || 0;

        if (profitPerSecond <= 0) return;

        let updateInterval = 50;
        let profitPerTick = profitPerSecond * (updateInterval / 1000);

        setInterval(function() {
            currentTotal += profitPerTick;

            totalElement.text(currentTotal.toLocaleString(undefined, {
                minimumFractionDigits: 4,
                maximumFractionDigits: 4
            }) + ' {{ gs("cur_text") }}');

            let sessionProfit = currentTotal - totalPaid;
            sessionElement.text('+' + sessionProfit.toLocaleString(undefined, {
                minimumFractionDigits: 4,
                maximumFractionDigits: 4
            }));
        }, updateInterval);
    });
</script>
@endpush

@endsection
