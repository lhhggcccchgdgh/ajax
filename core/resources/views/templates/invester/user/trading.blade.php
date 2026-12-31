@extends($activeTemplate . 'layouts.master2')
@section('content')

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

<style>
    /* Premium Dark Theme */
    body { background-color: #000000 !important; color: #ffffff; font-family: 'Inter', sans-serif; }
    .trade-container { max-width: 480px; margin: 0 auto; padding: 10px; }
    
    .live-indicator { background: #121212; border: 1px solid #1f1f1f; padding: 4px 12px; border-radius: 20px; display: flex; align-items: center; gap: 6px; }
    .live-dot { height: 6px; width: 6px; background-color: #94d82d; border-radius: 50%; box-shadow: 0 0 8px #94d82d; animation: pulse 2s infinite; }
    
    .chart-card { background: #0b0b0b; border-radius: 12px; border: 1px solid #1a1a1a; overflow: hidden; margin-bottom: 15px; height: 300px; }
    
    .market-scroll { display: flex; gap: 8px; overflow-x: auto; padding-bottom: 15px; }
    .pill { background: #1a1a1a; color: #666; padding: 8px 16px; border-radius: 20px; font-size: 11px; font-weight: 800; border: none; white-space: nowrap; cursor: pointer; }
    .pill.active { background: #94d82d; color: #000; }

    .input-box { background: #121212; border: 1px solid #1f1f1f; border-radius: 10px; padding: 12px; width: 100%; color: #fff; font-weight: 700; font-size: 16px; outline: none; border: 1px solid #333; }
    .label-text { color: #444; font-size: 10px; font-weight: 900; text-transform: uppercase; margin-bottom: 5px; display: block; }
    
    /* Trade Buttons with Icons */
    .btn-action { height: 55px; border-radius: 10px; font-weight: 900; font-size: 16px; display: flex; align-items: center; justify-content: center; gap: 10px; border: none; cursor: pointer; width: 100%; transition: 0.2s; }
    .btn-rise { background: #26e67a; color: #000; }
    .btn-fall { background: #ff5252; color: #fff; }
    .btn-action:active { transform: scale(0.98); }

    /* History Cards */
    .history-card { background: #121212; border-radius: 15px; padding: 15px; margin-bottom: 10px; display: flex; justify-content: space-between; align-items: center; border: 1px solid #1f1f1f; }
    .card-won { border-left: 4px solid #26e67a; }
    .card-lost { border-left: 4px solid #ff5252; }
    
    .asset-name { font-size: 14px; font-weight: 900; color: #fff; text-transform: uppercase; }
    .entry-info { font-size: 11px; font-weight: 700; color: #555; line-height: 1.5; }
    .price-val { color: #94d82d; font-weight: 900; } 
    
    .trade-amount-display { font-size: 15px; font-weight: 900; }
    .status-tag { font-size: 9px; font-weight: 900; text-transform: uppercase; }

    @keyframes pulse { 0% { opacity: 1; } 50% { opacity: 0.4; } 100% { opacity: 1; } }
</style>

<div class="trade-container">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-xl font-black italic tracking-tighter">BINARY TRADE.</h1>
        <div class="live-indicator"><span class="live-dot"></span><span class="text-[10px] font-black text-lime-500 uppercase">Live WSS</span></div>
    </div>

    <div class="flex justify-between items-end mb-4">
        <div>
            <span class="label-text">Main Balance</span>
            <h2 class="text-xl font-black text-lime-400">{{ gs('cur_sym') }}{{ number_format(auth()->user()->interest_wallet, 2) }}</h2>
        </div>
        <div class="text-right">
            <span class="label-text" id="activeAssetName">BTC/USDT</span>
            <h2 class="text-xl font-black text-rose-500" id="livePrice">0.00</h2>
        </div>
    </div>

    <div class="chart-card"><div id="tradingview_chart" class="h-full w-full"></div></div>

    <div class="market-scroll">
        @foreach($cryptos as $symbol => $name)
            <button onclick="changeAsset('{{ $symbol }}')" class="pill {{ $loop->first ? 'active' : '' }}" data-symbol="{{ $symbol }}">{{ $symbol }}/USDT</button>
        @endforeach
    </div>

    <div class="grid grid-cols-2 gap-4 mb-6">
        <div><label class="label-text">Amount ({{ gs('cur_sym') }})</label><input type="number" name="amount" class="input-box" value="1000"></div>
        <div><label class="label-text">Duration</label>
            <select name="duration" class="input-box" id="durationSelect">
                @foreach($durations as $time)<option value="{{ trim($time) }}">{{ trim($time) }} Min</option>@endforeach
            </select>
        </div>
    </div>

    <div class="grid grid-cols-2 gap-3 mb-8">
        <button class="btn-action btn-rise trade-btn" data-value="up">
            <i class="fa-solid fa-arrow-trend-up"></i> BUY UP
        </button>
        <button class="btn-action btn-fall trade-btn" data-value="down">
            <i class="fa-solid fa-arrow-trend-down"></i> BUY UP
        </button>
    </div>

    <div class="flex justify-between items-center mb-4">
        <h3 class="text-xs font-black text-zinc-500 uppercase">Trade History</h3>
        <button onclick="loadTradeHistory()" class="text-[10px] font-black text-zinc-600">SYNC</button>
    </div>

    <div id="tradeHistoryBody" class="space-y-2 pb-10"></div>
</div>

@push('script')
<script type="text/javascript" src="https://s3.tradingview.com/tv.js"></script>
<script>
    (function($){
        "use strict";
        let currentSymbol = 'BTC';

        function initChart(symbol) {
            if (typeof TradingView === 'undefined') { setTimeout(() => initChart(symbol), 500); return; }
            let clean = symbol.replace('/', '').toUpperCase();
            if(!clean.endsWith('USDT')) clean += 'USDT';
            new TradingView.widget({
                "autosize": true, "symbol": "BINANCE:" + clean, "interval": "1",
                "theme": "dark", "style": "1", "container_id": "tradingview_chart",
                "backgroundColor": "#0b0b0b", "hide_top_toolbar": true
            });
        }

        window.changeAsset = function(s) {
            currentSymbol = s; $('.pill').removeClass('active'); $(`[data-symbol="${s}"]`).addClass('active');
            $('#activeAssetName').text(s + '/USDT'); initChart(s);
        };

        $('.trade-btn').on('click', function() {
            let btn = $(this);
            let type = btn.data('value');
            let amount = $('input[name="amount"]').val();
            let duration = $('#durationSelect').val();
            let coin = currentSymbol;
            let entry_price = $('#livePrice').text(); 

            if(!amount || amount <= 0) { notify('error', 'Please enter a valid amount'); return; }

            btn.prop('disabled', true).css('opacity', 0.5);

            $.post('{{ route('user.trading.place') }}', {
                _token: '{{ csrf_token() }}',
                type: type,
                amount: amount,
                duration: duration,
                coin: coin,
                entry_price: entry_price 
            }, function(res) {
                btn.prop('disabled', false).css('opacity', 1);
                if(res.error) notify('error', res.error);
                else { notify('success', res.success); loadTradeHistory(); }
            });
        });

        function startCountdowns() {
            if (window.timerInt) clearInterval(window.timerInt);
            window.timerInt = setInterval(function() {
                $('.countdown-timer').each(function() {
                    let start = new Date($(this).data('created')).getTime();
                    let dur = parseInt($(this).data('duration'));
                    let diff = (start + (dur * 60 * 1000)) - new Date().getTime();
                    if (diff <= 0) { $(this).text("00:00").css('color', '#26e67a'); } 
                    else {
                        let m = Math.floor((diff % 3600000) / 60000);
                        let s = Math.floor((diff % 60000) / 1000);
                        $(this).text((m < 10 ? "0"+m : m) + ":" + (s < 10 ? "0"+s : s));
                    }
                });
            }, 1000);
        }

        window.loadTradeHistory = function() {
            $.get('{{ route('user.trading.history') }}', function(res) {
                if(res.trades) {
                    let h = '';
                    res.trades.forEach(t => {
                        let won = t.status == 1, lost = t.status == 2, pend = t.status == 0;
                        let entry = t.entry_price || t.price || '0.00';
                        let invest = parseFloat(t.amount || 0);
                        let profit = parseFloat(t.profit || 0);
                        let totalResult = won ? (invest + profit).toFixed(2) : (lost ? "0.00" : invest.toFixed(2));
                        
                        let d = new Date(t.created_at);
                        let dateStr = d.toLocaleDateString('en-GB', {day:'2-digit', month:'short', year:'numeric'}) + 
                                      ' | ' + d.toLocaleTimeString('en-GB', {hour:'2-digit', minute:'2-digit'});

                        let rightSide = pend ? 
                            `<p class="trade-amount-display countdown-timer" style="color:#aaa" data-created="${t.created_at}" data-duration="${t.duration}">--:--</p>
                             <p class="status-tag text-zinc-600">PENDING</p>` :
                            `<p class="trade-amount-display ${won ? 'text-lime-500' : 'text-rose-500'}">{{ gs('cur_sym') }}${totalResult}</p>
                             <p class="status-tag ${won ? 'text-lime-500' : 'text-rose-500'}">${won ? 'WON' : 'LOST'}</p>`;

                        h += `
                        <div class="history-card ${won ? 'card-won' : (lost ? 'card-lost' : '')}">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-lg bg-zinc-900 flex items-center justify-center">
                                    <i class="fa-solid ${t.type == 'up' ? 'fa-arrow-trend-up text-lime-500' : 'fa-arrow-trend-down text-rose-500'} text-sm"></i>
                                </div>
                                <div>
                                    <h4 class="asset-name">${t.symbol}/USDT</h4>
                                    <p class="entry-info">Entry: <span class="price-val">${dateStr}</span><br><span style="color:#444"></span></p>
                                </div>
                            </div>
                            <div class="text-right">${rightSide}</div>
                        </div>`;
                    });
                    $('#tradeHistoryBody').html(h); 
                    startCountdowns();
                }
            });
        };

        $(document).ready(() => { initChart('BTC'); loadTradeHistory(); });
    })(jQuery);
</script>
@endpush
@endsection