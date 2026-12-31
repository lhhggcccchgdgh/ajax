@extends($activeTemplate . 'layouts.master')
@section('content')

{{-- Header --}}
<div class="mb-5">
    <h1 class="text-xl font-black text-gray-800 uppercase tracking-tight">
        <i class="fas fa-history text-purple-500 mr-1"></i> @lang('Trade History')
    </h1>
    <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">@lang('All your trading activities')</p>
</div>

{{-- Summary Stats --}}
@php
    $wins   = $trades->where('status', 1)->count();
    $losses = $trades->where('status', 2)->count();
    $open   = $trades->where('status', 0)->count();
    $total  = $trades->total() ?? $trades->count();
@endphp
<div class="grid grid-cols-3 gap-3 mb-6">
    <div class="bg-white border-2 border-green-100 rounded-[20px] p-3 text-center shadow-sm">
        <p class="text-[9px] font-black text-gray-400 uppercase tracking-wider mb-1">@lang('Wins')</p>
        <p class="text-xl font-black text-green-500">{{ $wins }}</p>
    </div>
    <div class="bg-white border-2 border-red-100 rounded-[20px] p-3 text-center shadow-sm">
        <p class="text-[9px] font-black text-gray-400 uppercase tracking-wider mb-1">@lang('Losses')</p>
        <p class="text-xl font-black text-red-500">{{ $losses }}</p>
    </div>
    <div class="bg-white border-2 border-blue-100 rounded-[20px] p-3 text-center shadow-sm">
        <p class="text-[9px] font-black text-gray-400 uppercase tracking-wider mb-1">@lang('Open')</p>
        <p class="text-xl font-black text-blue-500">{{ $open }}</p>
    </div>
</div>

{{-- Trade List --}}
<div class="space-y-3 mb-8">
    @forelse($trades as $trade)
    @php
        $sym = strtoupper($trade->crypto_currency ?? '');
        $forexPairs = ['EURUSD','GBPUSD','USDJPY','AUDUSD','USDCAD','USDCHF','NZDUSD','EURGBP','EURJPY','GBPJPY'];
        $stockSyms  = ['AAPL','MSFT','GOOGL','AMZN','TSLA','META','NVDA','NFLX','AMD','INTC'];
        if (in_array($sym, $forexPairs)) {
            $marketLabel = 'Forex'; $marketColor = 'blue';
        } elseif (in_array($sym, $stockSyms)) {
            $marketLabel = 'Stock'; $marketColor = 'purple';
        } else {
            $marketLabel = 'Crypto'; $marketColor = 'pink';
        }
    @endphp

    <div class="bg-white border-2 rounded-[22px] overflow-hidden shadow-sm transition-all hover:shadow-md
        @if($trade->status == 0) border-blue-100
        @elseif($trade->status == 1) border-green-100
        @elseif($trade->status == 2) border-red-100
        @else border-gray-100
        @endif">

        <div class="flex items-center gap-4 px-4 py-4">

            {{-- Direction Icon --}}
            <div class="w-12 h-12 rounded-2xl flex items-center justify-center shrink-0
                @if($trade->type == 'up') bg-green-50 border-2 border-green-100
                @else bg-red-50 border-2 border-red-100
                @endif">
                <i class="fas @if($trade->type == 'up') fa-arrow-up text-green-500 @else fa-arrow-down text-red-500 @endif text-xl"></i>
            </div>

            {{-- Info --}}
            <div class="flex-1 min-w-0">
                <div class="flex items-center gap-2 mb-1">
                    <h4 class="font-black text-gray-800 text-base leading-tight">{{ $trade->crypto_currency }}</h4>
                    <span class="text-[8px] font-black uppercase px-2 py-0.5 rounded-full
                        @if($marketColor == 'pink') bg-pink-50 text-pink-500 border border-pink-100
                        @elseif($marketColor == 'blue') bg-blue-50 text-blue-500 border border-blue-100
                        @else bg-purple-50 text-purple-500 border border-purple-100
                        @endif">
                        {{ $marketLabel }}
                    </span>
                    <span class="text-[9px] font-black uppercase px-2 py-0.5 rounded-full
                        @if($trade->type == 'up') bg-green-50 text-green-600 border border-green-100
                        @else bg-red-50 text-red-500 border border-red-100
                        @endif">
                        {{ $trade->type == 'up' ? 'CALL' : 'PUT' }}
                    </span>
                </div>
                <div class="flex items-center gap-3 text-[11px] text-gray-400 font-bold">
                    <span><i class="fas fa-coins text-pink-300 mr-1"></i>{{ showAmount($trade->amount) }}</span>
                    <span>•</span>
                    <span>{{ showDateTime($trade->created_at, 'd M Y') }}</span>
                </div>
            </div>

            {{-- Result --}}
            <div class="text-right shrink-0">
                @if($trade->status == 0)
                    <span class="countdown text-[9px] font-black text-blue-500 bg-blue-50 border border-blue-100 px-2 py-1 rounded-full uppercase block mb-1" data-finish="{{ $trade->finish_at->timestamp * 1000 }}">
                        <i class="las la-spinner la-spin"></i>
                    </span>
                @elseif($trade->status == 1)
                    <span class="text-[9px] font-black text-green-600 bg-green-50 border border-green-100 px-2 py-1 rounded-full uppercase block mb-1">Win</span>
                    <span class="text-sm font-black text-green-500">+{{ showAmount($trade->profit) }}</span>
                @elseif($trade->status == 2)
                    <span class="text-[9px] font-black text-red-500 bg-red-50 border border-red-100 px-2 py-1 rounded-full uppercase block mb-1">Loss</span>
                    <span class="text-sm font-black text-red-400">-{{ showAmount($trade->amount) }}</span>
                @else
                    <span class="text-[9px] font-black text-gray-400 bg-gray-50 border border-gray-100 px-2 py-1 rounded-full uppercase block mb-1">Draw</span>
                @endif
                <div class="text-[9px] text-gray-400 font-mono mt-0.5">{{ $trade->created_at->diffForHumans() }}</div>
            </div>
        </div>

        {{-- Status bar --}}
        <div class="h-1
            @if($trade->status == 0) bg-blue-400
            @elseif($trade->status == 1) bg-green-400
            @elseif($trade->status == 2) bg-red-400
            @else bg-gray-300
            @endif">
        </div>
    </div>
    @empty
    <div class="text-center py-12 bg-white border border-pink-100 rounded-[24px]">
        <div class="w-16 h-16 bg-pink-50 rounded-full flex items-center justify-center mx-auto mb-3">
            <i class="fas fa-chart-bar text-pink-300 text-2xl"></i>
        </div>
        <h3 class="font-black text-gray-600 mb-1">@lang('No Trades Found')</h3>
        <p class="text-xs text-gray-400">@lang('Your trading history will appear here.')</p>
    </div>
    @endforelse
</div>

{{-- Pagination --}}
@if($trades->hasPages())
<div class="mt-4 mb-8">
    {{ paginateLinks($trades) }}
</div>
@endif

@endsection

@push('script')
<script>
    (function($){
        "use strict";
        let timeOffset = 0;
        
        // Fetch server time for sync
        $.get('{{ route('user.trading.history') }}', function(response) {
            if(response.server_time) {
                timeOffset = response.server_time - new Date().getTime();
            }
            initCountdowns();
        });

        function checkResults() {
            $.get('{{ route('user.trading.result') }}', function(response) {
                if(response.processed > 0) location.reload();
            });
        }

        function initCountdowns() {
            $('.countdown').each(function() {
                let $this = $(this);
                let finishTime = parseInt($this.data('finish'));
                if($this.data('interval')) clearInterval($this.data('interval'));
                let interval = setInterval(function() {
                    let now = new Date().getTime() + timeOffset;
                    let distance = finishTime - now;
                    if (distance < 0) {
                        clearInterval(interval);
                        $this.text("Processing...");
                        setTimeout(checkResults, 1000);
                        return;
                    }
                    let minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                    let seconds = Math.floor((distance % (1000 * 60)) / 1000);
                    $this.text(minutes + "m " + seconds + "s");
                }, 1000);
                $this.data('interval', interval);
            });
        }
        
    })(jQuery);
</script>
@endpush
