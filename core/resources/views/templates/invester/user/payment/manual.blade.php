@extends($activeTemplate . 'layouts.master')
@section('content')

<style>
    :root {
        --primary-glow: #82E02D;
        --deep-carbon: #0D0D0D;
        --surface-light: #161616;
        --border-subtle: rgba(255, 255, 255, 0.06);
    }

    body { background: #000 !important; }

    /* --- Professional Carbon Vault --- */
    .carbon-vault {
        background: linear-gradient(135deg, #141414 0%, #080808 100%);
        border: 1px solid var(--border-subtle);
        border-radius: 28px;
        position: relative;
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
    }
    
    .vault-accent {
        position: absolute; top: 0; left: 10%; right: 10%; height: 1px;
        background: linear-gradient(90deg, transparent, var(--primary-glow), transparent);
        opacity: 0.5;
    }

    .copy-field {
        background: #000;
        border: 1px solid var(--border-subtle);
        border-radius: 18px;
        padding: 6px 6px 6px 18px;
        transition: border 0.3s ease;
    }
    .copy-field:focus-within { border-color: var(--primary-glow); }

    /* --- Financial Summary --- */
    .fin-summary {
        background: var(--surface-light);
        border-radius: 24px;
        overflow: hidden;
    }
    .fin-row {
        padding: 16px 20px;
        display: flex; justify-content: space-between; align-items: center;
        border-bottom: 1px solid rgba(255,255,255,0.03);
    }

    /* --- Professional Form Logic --- */
    .form-group label {
        font-size: 10px;
        font-weight: 800;
        color: #555;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        margin-left: 4px;
        margin-bottom: 10px;
    }

    .form-group .form-control {
        background: var(--surface-light) !important;
        border: 1px solid var(--border-subtle) !important;
        border-radius: 16px !important;
        color: #fff !important;
        padding: 14px 18px !important;
        font-size: 14px;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .form-group .form-control:focus {
        border-color: var(--primary-glow) !important;
        background: #000 !important;
        box-shadow: 0 0 0 4px rgba(130, 224, 45, 0.05) !important;
    }

    /* --- Action Button --- */
    .btn-confirm {
        background: var(--primary-glow);
        color: #000;
        font-weight: 900;
        font-size: 13px;
        letter-spacing: 1px;
        padding: 18px;
        border-radius: 20px;
        box-shadow: 0 15px 30px rgba(130, 224, 45, 0.2);
        transition: 0.3s;
    }
    .btn-confirm:active { transform: translateY(2px) scale(0.98); box-shadow: none; }

    /* --- Instruction Slab --- */
    .instruction-slab {
        background: rgba(130, 224, 45, 0.02);
        border: 1px solid rgba(130, 224, 45, 0.1);
        border-radius: 22px;
        padding: 20px;
    }
    .bg-pink-50 {
    --tw-bg-opacity: 1;
    background-color: #0d0d0d;
}
.border-pink-100 {
    --tw-border-opacity: 1;
    border-color: #1a1a1a;
}
</style>

<div class="px-5 pt-8 pb-12">
    {{-- Header Section --}}
    <div class="mb-8">
        <h2 class="text-2xl font-black text-white tracking-tighter">Settlement</h2>
        <p class="text-gray-500 text-xs font-bold uppercase tracking-widest mt-1">Manual Asset Transfer</p>
    </div>

    {{-- Carbon Vault Card --}}
    <div class="carbon-vault p-6 mb-8">
        <div class="vault-accent"></div>
        <div class="flex items-center gap-3 mb-6">
            <div class="w-10 h-10 rounded-full bg-black border border-white/5 flex items-center justify-center">
                <i class="fa-solid fa-building-columns text-[#82E02D]"></i>
            </div>
            <div>
                <p class="text-[10px] text-gray-500 font-black uppercase">Recipient Method</p>
                <h4 class="text-white font-bold text-sm leading-none">{{ __($data->gateway->name) }}</h4>
            </div>
        </div>

        <div class="copy-field flex items-center mb-4">
            <input type="text" value="{{ $gateway->receiver_number ?? $gateway->admin_number }}" id="gateway_number" readonly
                class="bg-transparent border-none text-white font-black w-full text-lg outline-none select-all">
            <button class="bg-[#82E02D] text-black w-11 h-11 rounded-xl flex items-center justify-center copy_now active:scale-90 transition">
                <i class="fa-solid fa-copy"></i>
            </button>
        </div>

        @if(@$data->gateway->extra->receiver_name)
            <div class="flex justify-between items-center px-2">
                <span class="text-[10px] font-black text-gray-500 uppercase">Beneficiary Name</span>
                <span class="text-xs font-bold text-white">{{ $data->gateway->extra->receiver_name }}</span>
            </div>
        @endif
    </div>

    {{-- Transaction Summary --}}
    <div class="fin-summary mb-8">
        <div class="fin-row">
            <span class="text-[10px] font-black text-gray-500 uppercase">Transfer Amount</span>
            <span class="text-sm font-black text-white">
                {{ showAmount($data->final_amount, currencyFormat: false) }} {{ __($data->method_currency) }}
            </span>
        </div>
        <div class="fin-row">
            <span class="text-[10px] font-black text-gray-500 uppercase">Network Fee</span>
            <span class="text-xs font-bold text-gray-400">0.00%</span>
        </div>
    </div>

    {{-- Submission Terminal --}}
    <div class="mb-10">
        <div class="flex items-center gap-2 mb-6">
            <div class="h-[2px] w-6 bg-[#82E02D]"></div>
            <span class="text-[10px] font-black text-white uppercase tracking-widest">Verification Form</span>
        </div>

        <form action="{{ route('user.deposit.manual.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            <x-viser-form identifier="id" identifierValue="{{ $gateway->form_id }}" />

            <button type="submit" class="btn-confirm w-full flex items-center justify-center gap-3 mt-10">
                <i class="fa-solid fa-fingerprint text-lg"></i>
                @lang(' DEPOSIT')
            </button>
        </form>
    </div>

    {{-- Professional Instructions --}}
    <div class="instruction-slab">
        <div class="flex items-center gap-2 mb-3">
            <i class="fa-solid fa-circle-exclamation text-[#82E02D] text-xs"></i>
            <span class="text-[10px] font-black text-white uppercase">Official Protocol</span>
        </div>
        <div class="text-[11px] text-gray-500 leading-relaxed font-medium">
            @php echo $data->gateway->description @endphp
        </div>
    </div>
</div>

@endsection

@push('script')
<script>
    $('.copy_now').on('click', function() {
        const copyText = document.getElementById("gateway_number");
        copyText.select();
        copyText.setSelectionRange(0, 99999);
        document.execCommand("copy");
        
        // Custom micro-interaction for professional feel
        const originalIcon = $(this).find('i').attr('class');
        $(this).find('i').attr('class', 'fa-solid fa-check');
        setTimeout(() => {
            $(this).find('i').attr('class', originalIcon);
        }, 1500);
        
        notify('success', 'Address secured to clipboard');
    });
</script>
@endpush