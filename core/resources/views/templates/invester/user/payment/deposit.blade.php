

@section('content')
@php
    $planId = request()->query('plan_id');
    $plan = $planId ? App\Models\Plan::find($planId) : null;
@endphp

<meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Deposit</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { background-color: #0a0a0a !important; font-family: sans-serif; }
        #appCapsule { max-width: 500px; margin: 0 auto; min-height: 100vh; padding-bottom: 80px; background: #0a0a0a !important; }
        
        .gateway-card.active { border-color: #82e02d !important; background-color:#000000 !important; }
        .amount-chip.active { background-color: #82e02d; color: #000 !important; border-color: #82e02d; }
        .btn-active-red { background-color: #82e02d !important; color: #000 !important; cursor: pointer; box-shadow: 0 4px 10px rgba(255, 77, 77, 0.3); }
        .bg-\[\#FF4D4D2\] {
    background-color: #82e02d;
}
.text-white2 {
    --tw-text-opacity: 1;
    color: rgb(0 0 0);
}
.text-gray-8010 {
    --tw-text-opacity: 1;
    color: rgb(255 255 255);
}
.bg-white1 {
    --tw-bg-opacity: 1;
    background-color: #141414;
}
.border-gray-2010 {
    --tw-border-opacity: 1;
    border-color: #141414;
}
.text-gray-7010 {
    --tw-text-opacity: 1;
    color: #fff;
}
.text-\[\#FF4D4D\] {
    --tw-text-opacity: 1;
    color: #fff;
}
.bg-gray-510 {
    --tw-bg-opacity: 1;
    background-color: #141414;
}
/* --- Footer --- */
    .nav-footer {
        position: fixed; bottom: 0; left: 0; right: 0;
        background: rgba(5, 5, 5, 0.85);
        backdrop-filter: blur(25px);
        height: 85px;
        display: flex; justify-content: space-around; align-items: center;
        border-top: 1px solid var(--glass-border);
        z-index: 1000;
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
    .text-1white {
    --tw-text-opacity: 1;
    color: #000;


        .
    .bg-white2 {
    </style>
</head>
<body>

<div id="appCapsule" class="shadow-2xl">
    <!-- Header with Back Button + Title -->
    <div class="bg-[#FF4D4D2] px-5 pt-5 pb-7 rounded-b-[2rem] shadow-md mb-4">
        <div class="flex items-center justify-between mb-3">
            <button onclick="window.history.back()" class="text-white2 text-lg">
                <i class="fas fa-chevron-left"></i>
            </button>
            <h1 class="text-base font-black text-white2 uppercase tracking-widest">Deposit</h1>
            <div class="w-6"></div>
        </div>
        <div class="flex items-center gap-2 mb-1">
            <span class="bg-[#FFCC00] px-2 py-0.5 rounded text-[9px] font-bold text-black uppercase">BALANCE</span>
        </div>
        <div class="flex items-center justify-between">
            <h1 class="text-3xl font-black text-white2">{{ showAmount(auth()->user()->balance) }}</h1>
            <div class="bg-white/20 p-2 rounded-full text-white2 cursor-pointer active:scale-90 transition" onclick="location.reload()">
                <i class="fas fa-sync-alt text-sm"></i>
            </div>
        </div>
    </div>

    <form action="{{ route('user.deposit.insert') }}" method="post" id="depositForm">
        @csrf
        <input type="hidden" name="gateway" id="gateway_code">
        <input type="hidden" name="currency" id="gateway_currency">

        <div class="px-4">
            <h3 class="text-gray-7010 font-bold mb-3 flex items-center gap-2 text-sm">
                <i class="fas fa-university text-[#FF4D4D2]"></i> Select Channel
            </h3>
            
            <div class="grid grid-cols-3 gap-2 mb-5">
                @foreach ($gatewayCurrency as $data)
                    <div class="gateway-card relative border border-gray-2010 bg-white1 p-2 rounded-xl text-center cursor-pointer transition-all" 
                         onclick="selectGateway(this, '{{ $data->method_code }}', '{{ $data->currency }}', '{{ getAmount($data->min_amount) }}', '{{ getAmount($data->max_amount) }}')">
                        <div class="absolute -top-1.5 -right-1 bg-[#FF4D4D2] text-white text-[8px] px-1 rounded font-bold">+5%</div>
                        <img src="{{ getImage(getFilePath('gateway') . '/' . $data->method->image) }}" class="w-8 h-8 mx-auto mb-1 rounded-md object-cover">
                        <span class="text-[10px] font-bold text-gray-7010 block truncate">{{ __($data->name) }}</span>
                    </div>
                @endforeach
            </div>

            <h3 class="text-gray-7010 font-bold mb-3 flex items-center gap-2 text-sm">
                <i class="fas fa-wallet text-[#FF4D4D2]"></i> Deposit Amount
            </h3>
            
            <div class="grid grid-cols-3 gap-2 mb-4">
                @foreach([100, 500, 1000, 5000, 10000, 50000] as $amt)
                    <div class="amount-chip bg-white1 border border-gray-2010 text-gray-600 font-bold py-2 rounded-lg text-center text-xs cursor-pointer transition-all" 
                         onclick="setAmount('{{ $amt }}', this)">
                       {{ $amt > 999 ? ($amt/1000).'K' : $amt }} {{ gs('cur_text') }}
                    </div>
                @endforeach
            </div>

            <div class="relative mb-5">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                    <span class="text-[#FF4D4D2] font-black text-lg"></span>
                </div>
                <input type="number" step="any" name="amount" id="amount_input" 
                       class="w-full pl-10 pr-4 py-3 rounded-xl border border-gray-2010 shadow-sm bg-gray-510 focus:border-red-400 focus:outline-none text-lg font-bold text-gray-8010" 
                       placeholder="0.00" required>
            </div>

            <div class="mb-6 text-center">
                <button type="submit" class="w-full bg-gray-300 text-gray-500 py-3.5 rounded-xl font-bold transition-all" id="depositBtn" disabled>
                    Deposit Now
                </button>
                <p class="text-[9px] text-gray-400 mt-2 uppercase tracking-tighter">Selected Method: <span id="selected_method_name" class="font-bold text-[#FF4D4D2]">None</span></p>
            </div>

            <div class="bg-gray-510 p-3 rounded-xl border border-dashed border-gray-300">
                <h4 class="text-gray-7010 font-bold text-xs mb-2 flex items-center gap-2">
                    <i class="fas fa-info-circle text-[#FF4D4D2]"></i> Note:
                </h4>
                <ul class="text-[10px] text-gray-500 leading-tight space-y-1">
                    <li class="flex gap-1"><span>*</span> Transfer amount must match your order.</li>
                    <li class="flex gap-1"><span>*</span> Money cannot be credited if time expires.</li>
                </ul>
            </div>
        </div>
    </form>
</div>


<script>
    "use strict";

    function selectGateway(el, code, currency, min, max) {
        document.querySelectorAll('.gateway-card').forEach(c => c.classList.remove('active'));
        el.classList.add('active');
        document.getElementById('gateway_code').value = code;
        document.getElementById('gateway_currency').value = currency;
        document.getElementById('amount_input').placeholder = `Limit: ${min} - ${max}`;
        document.getElementById('selected_method_name').innerText = el.querySelector('span').innerText;
        const btn = document.getElementById('depositBtn');
        btn.disabled = false;
        btn.classList.remove('bg-gray-300', 'text-gray-500');
        btn.classList.add('btn-active-red');
    }

    function setAmount(amt, el) {
        document.querySelectorAll('.amount-chip').forEach(c => c.classList.remove('active'));
        el.classList.add('active');
        const inputField = document.getElementById('amount_input');
        inputField.value = amt;
        inputField.dispatchEvent(new Event('input'));
    }
</script>

