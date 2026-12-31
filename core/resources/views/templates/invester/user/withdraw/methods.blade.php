@extends($activeTemplate . 'layouts.master')
@section('content')

<style>
    :root {
        --bg-main: #000000;
        --card-bg: #0d0d0d;
        --accent-green: #a3ff12;
        --border-color: #1a1a1a;
        --text-muted: #666666;
    }

    body {
        background-color: var(--bg-main) !important;
        font-family: 'Inter', -apple-system, sans-serif;
        color: #ffffff;
        margin: 0;
    }

    /* --- TOP NAVIGATION --- */
    .pro-header {
        padding: 25px 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-bottom: 1px solid var(--border-color);
    }
    .pro-header h1 {
        font-size: 18px;
        font-weight: 900;
        text-transform: uppercase;
        letter-spacing: 1px;
        margin: 0;
    }
    .pro-header span { color: var(--accent-green); }

    .history-link {
        color: var(--text-muted);
        text-decoration: none;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        border: 1px solid var(--border-color);
        padding: 6px 12px;
        border-radius: 4px;
    }

    /* --- BALANCE DISPLAY --- */
    .balance-banner {
        padding: 30px 20px;
        background: linear-gradient(to bottom, #0d0d0d, #000000);
    }
    .bal-label {
        font-size: 10px;
        font-weight: 800;
        color: var(--text-muted);
        text-transform: uppercase;
        letter-spacing: 2px;
    }
    .bal-value {
        font-size: 32px;
        font-weight: 900;
        margin-top: 5px;
        color: #fff;
    }
    .bal-value small { color: var(--accent-green); font-size: 14px; }

    /* --- FORM ELEMENTS --- */
    .form-section { padding: 0 20px 40px; }
    
    .input-label {
        font-size: 11px;
        font-weight: 800;
        color: var(--accent-green);
        text-transform: uppercase;
        margin-bottom: 10px;
        display: block;
        letter-spacing: 1px;
    }

    .custom-input-group {
        background: var(--card-bg);
        border: 1px solid var(--border-color);
        border-radius: 8px;
        padding: 15px;
        margin-bottom: 20px;
    }
    .custom-input-group input, .custom-input-group select {
        width: 100%;
        background: transparent;
        border: none;
        outline: none;
        color: #fff;
        font-size: 16px;
        font-weight: 600;
    }
    .custom-input-group input::placeholder { color: #333; }

    /* --- GATEWAY GRID --- */
    .gateway-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 12px;
        margin-bottom: 25px;
    }
    .gw-option {
        background: var(--card-bg);
        border: 1px solid var(--border-color);
        padding: 20px 10px;
        border-radius: 8px;
        text-align: center;
        transition: 0.2s;
    }
    .gw-option.selected {
        border-color: var(--accent-green);
        background: rgba(163, 255, 18, 0.03);
    }
    .gw-option img {
        height: 35px;
        filter: grayscale(1) brightness(0.8);
        margin-bottom: 10px;
    }
    .gw-option.selected img { filter: grayscale(0) brightness(1); }
    .gw-option p { font-size: 11px; font-weight: 800; margin: 0; text-transform: uppercase; }

    /* --- QUICK AMOUNT CHIPS --- */
    .chip-container {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 8px;
        margin-bottom: 15px;
    }
    .amt-chip {
        background: var(--card-bg);
        border: 1px solid var(--border-color);
        padding: 12px;
        border-radius: 6px;
        text-align: center;
        font-size: 12px;
        font-weight: 800;
        cursor: pointer;
    }
    .amt-chip.active {
        background: var(--accent-green);
        color: #000;
        border-color: var(--accent-green);
    }

    /* --- SUBMIT --- */
    .btn-withdraw-final {
        background: var(--accent-green);
        color: #000;
        width: 100%;
        padding: 18px;
        border: none;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 900;
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-top: 10px;
        cursor: pointer;
    }
    .btn-withdraw-final:disabled {
        background: #1a1a1a;
        color: #444;
    }

</style>

<div class="pro-header">
    <h1>Withdraw <span>Portal</span></h1>
    <a href="{{ route('user.withdraw.history') }}" class="history-link">History</a>
</div>

<div class="balance-banner">
    <div class="bal-label">Available Balance</div>
    <div class="bal-value">
        {{ showAmount(auth()->user()->interest_wallet) }} <small>{{ gs('cur_text') }}</small>
    </div>
</div>

<form action="{{ route('user.withdraw.money') }}" method="POST" class="form-section" id="withdrawForm">
    @csrf
    <input type="hidden" name="method_code" id="method_code">

    <label class="input-label">Step 01: Select Gateway</label>
    <div class="gateway-grid">
        @foreach($withdrawMethod as $method)
        <div class="gw-option" onclick="setGateway(this, '{{ $method->id }}')">
            <img src="{{ getImage(getFilePath('withdrawMethod') . '/' . $method->image) }}">
            <p>{{ __($method->name) }}</p>
        </div>
        @endforeach
    </div>

    

    <label class="input-label">Step 03: Amount</label>
    <div class="chip-container">
        @foreach([500, 1000, 5000, 10000, 25000, 50000] as $amount)
        <div class="amt-chip" onclick="quickAmt(this, '{{ $amount }}')">{{ $amount }}</div>
        @endforeach
    </div>
    
    <div class="custom-input-group">
        <input type="number" step="any" name="amount" id="final_amount" placeholder="0.00" oninput="validate()">
    </div>

    <button type="submit" class="btn-withdraw-final" id="submitBtn" disabled>Authorize Transfer</button>
</form>

<script>
    let gwSelected = false;

    function setGateway(el, id) {
        document.querySelectorAll('.gw-option').forEach(x => x.classList.remove('selected'));
        el.classList.add('selected');
        document.getElementById('method_code').value = id;
        gwSelected = true;
        validate();
    }

    function quickAmt(el, val) {
        document.querySelectorAll('.amt-chip').forEach(x => x.classList.remove('active'));
        el.classList.add('active');
        document.getElementById('final_amount').value = val;
        validate();
    }

    function validate() {
        const amt = document.getElementById('final_amount').value;
        const btn = document.getElementById('submitBtn');
        btn.disabled = !(gwSelected && amt > 0);
    }
</script>

@endsection