@extends($activeTemplate . 'layouts.master')
@section('content')

<style>
    :root {
        --primary-glow: #82E02D;
        --surface-dark: #0D0D0D;
        --surface-light: #151515;
        --border-subtle: rgba(255, 255, 255, 0.05);
    }

    body { background: #000 !important; }

    /* --- Page Header --- */
    .terminal-header { margin-bottom: 25px; }
    .terminal-header h1 { font-size: 22px; font-weight: 900; letter-spacing: -0.5px; }

    /* --- Method Glass Card --- */
    .method-vault {
        background: linear-gradient(135deg, #1a1a1a 0%, #0a0a0a 100%);
        border: 1px solid var(--border-subtle);
        border-radius: 28px;
        padding: 24px;
        position: relative;
        overflow: hidden;
    }
    .bg-pink-50 {
    --tw-bg-opacity: 1;
    background-color: #0d0d0d;
}
.border-pink-100 {
    --tw-border-opacity: 1;
    border-color: #1a1a1a;
}
    .method-vault::after {
        content: ''; position: absolute; top: 0; right: 0; width: 100px; height: 100px;
        background: radial-gradient(circle, rgba(130, 224, 45, 0.08) 0%, transparent 70%);
    }

    /* --- Financial Ledger --- */
    .ledger-box {
        background: var(--surface-light);
        border-radius: 24px;
        padding: 20px;
        border: 1px solid var(--border-subtle);
    }
    .ledger-row {
        display: flex; justify-content: space-between; align-items: center;
        padding: 12px 0;
        border-bottom: 1px solid rgba(255,255,255,0.03);
    }
    .ledger-row:last-child { border-bottom: none; }
    .ledger-label { font-size: 10px; font-weight: 800; color: #555; text-transform: uppercase; letter-spacing: 1px; }
    .ledger-value { font-size: 14px; font-weight: 900; color: #fff; }

    /* --- Form Styling --- */
    .form-group label {
        font-size: 10px; font-weight: 800; color: #666;
        text-transform: uppercase; letter-spacing: 1.2px; margin-bottom: 10px; display: block;
    }
    .form-group .form-control {
        background: var(--surface-light) !important;
        border: 1px solid var(--border-subtle) !important;
        border-radius: 16px !important;
        color: #fff !important;
        padding: 14px 18px !important;
        font-weight: 600;
    }
    .form-group .form-control:focus {
        border-color: var(--primary-glow) !important;
        background: #000 !important;
        box-shadow: 0 0 15px rgba(130, 224, 45, 0.05) !important;
    }

    /* --- Instruction Slab --- */
    .instruction-slab {
        background: rgba(130, 224, 45, 0.02);
        border: 1px solid rgba(130, 224, 45, 0.1);
        border-radius: 20px;
        padding: 18px;
        margin-bottom: 25px;
    }

    /* --- Auth Input --- */
    .auth-field {
        background: var(--surface-light);
        border: 2px solid var(--border-subtle);
        border-radius: 20px;
        padding: 14px 20px;
        display: flex; align-items: center; gap: 12px;
        transition: 0.3s;
    }
    .auth-field:focus-within { border-color: var(--primary-glow); background: #000; }

    /* --- Action Button --- */
    .btn-action {
        background: var(--primary-glow);
        color: #000;
        font-weight: 900;
        text-transform: uppercase;
        letter-spacing: 1px;
        padding: 18px;
        border-radius: 22px;
        width: 100%;
        box-shadow: 0 12px 30px rgba(130, 224, 45, 0.25);
        transition: 0.3s;
    }
    .btn-action:active { transform: scale(0.97); }
</style>

<div class="px-5 pt-8 pb-12">
    {{-- Header --}}
    <div class="terminal-header">
        <h1 class="text-white uppercase tracking-tighter">Authorize <span class="text-[#82E02D]">Withdraw</span></h1>
        <p class="text-[10px] font-black text-gray-500 uppercase tracking-widest mt-1">Final Asset Settlement</p>
    </div>

    {{-- Method Card --}}
    <div class="method-vault mb-6">
        <div class="flex items-center gap-5">
            <div class="w-16 h-16 rounded-2xl bg-black border border-white/5 p-3 flex items-center justify-center shadow-inner">
                <img src="{{ getImage(getFilePath('withdrawMethod') . '/' . $withdraw->method->image, getFileSize('withdrawMethod')) }}"
                     alt="" class="w-full h-full object-contain filter brightness-110">
            </div>
            <div>
                <span class="text-[9px] font-black text-[#82E02D] uppercase tracking-widest">Protocol</span>
                <h2 class="text-white text-xl font-black leading-none mt-1">{{ __($withdraw->method->name) }}</h2>
                <p class="text-[11px] text-gray-500 font-bold mt-1 tracking-tight">External Wallet Transfer</p>
            </div>
        </div>
    </div>

    {{-- Ledger --}}
    <div class="ledger-box mb-8">
        <div class="ledger-row">
            <span class="ledger-label">Requested</span>
            <span class="ledger-value">{{ showAmount($withdraw->amount, currencyFormat: false) }} {{ gs('cur_text') }}</span>
        </div>
        <div class="ledger-row">
            <span class="ledger-label">Gas Fee</span>
            <span class="ledger-value text-red-500">-{{ showAmount($withdraw->charge, currencyFormat: false) }} {{ gs('cur_text') }}</span>
        </div>
        <div class="ledger-row">
            <span class="ledger-label">Payable</span>
            <span class="ledger-value">{{ showAmount($withdraw->after_charge, currencyFormat: false) }} {{ gs('cur_text') }}</span>
        </div>
        <div class="ledger-row">
            <span class="ledger-label">Rate (1 {{ gs('cur_text') }})</span>
            <span class="ledger-value text-gray-400">{{ showAmount($withdraw->rate, currencyFormat: false) }} {{ __($withdraw->currency) }}</span>
        </div>
        <div class="flex justify-between items-center mt-4 pt-4 border-t border-white/5">
            <span class="text-[11px] font-black text-white uppercase">Net Settlement</span>
            <span class="text-2xl font-black text-[#82E02D] tracking-tighter">
                {{ showAmount($withdraw->final_amount, currencyFormat: false) }} {{ __($withdraw->currency) }}
            </span>
        </div>
    </div>

    {{-- Submission Form --}}
    <form action="{{ route('user.withdraw.submit') }}" method="post" enctype="multipart/form-data">
        @csrf
        <input type="hidden" name="amount" value="{{ $withdraw->amount }}">

        @if($withdraw->method->description)
        <div class="instruction-slab">
            <h5 class="text-[#82E02D] font-black text-[11px] mb-3 uppercase tracking-widest flex items-center gap-2">
                <i class="fa-solid fa-circle-nodes"></i> Withdrawal Protocol
            </h5>
            <div class="text-gray-400 text-xs leading-relaxed font-medium">
                @php echo $withdraw->method->description; @endphp
            </div>
        </div>
        @endif

        {{-- Dynamic ViserForm Fields --}}
        <div class="mb-8 terminal-inputs">
            <x-viser-form identifier="id" identifierValue="{{ $withdraw->method->form_id }}" />
        </div>

        @if(auth()->user()->ts)
        <div class="mb-8">
            <label class="text-[10px] font-black text-gray-500 uppercase tracking-widest mb-3">Google MFA Authentication</label>
            <div class="auth-field">
                <i class="fa-solid fa-fingerprint text-[#82E02D] text-lg"></i>
                <input type="text" name="authenticator_code"
                    class="flex-1 bg-transparent font-black text-white outline-none placeholder-gray-700 text-lg"
                    placeholder="0 0 0 - 0 0 0" required>
            </div>
        </div>
        @endif

        <button type="submit" class="btn-action flex items-center justify-center gap-3">
            <i class="fa-solid fa-lock-keyhole"></i>
            Confirm Release
        </button>
    </form>
</div>

@push('style')
<style>
    /* Styling fix for dynamic form elements injected by ViserForm */
    .terminal-inputs .form-group { margin-bottom: 20px; }
    .instruction-slab img { max-width: 100%; border-radius: 12px; margin: 10px 0; border: 1px solid rgba(255,255,255,0.05); }
</style>
@endpush

@endsection