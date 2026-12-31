@extends($activeTemplate . 'layouts.master')
@section('content')

{{-- Header --}}
<div class="mb-5">
    <h1 class="text-xl font-black text-gray-800 uppercase tracking-tight">
        <i class="fas fa-exchange-alt text-pink-500 mr-1"></i> @lang('Transfer Balance')
    </h1>
    <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">@lang('Instantly transfer funds to another user')</p>
</div>

{{-- Balance Card --}}
<div class="pink-gradient balance-card p-5 text-white relative overflow-hidden mb-5">
    <div class="absolute -top-8 -right-8 w-32 h-32 bg-white/10 rounded-full blur-2xl"></div>
    <div class="absolute -bottom-6 -left-6 w-24 h-24 bg-white/5 rounded-full blur-xl"></div>
    <div class="relative z-10 flex items-center justify-between">
        <div>
            <p class="text-[10px] font-bold opacity-70 uppercase tracking-[2px] mb-1">@lang('Available Balance')</p>
            <h2 class="text-3xl font-black">
                {{ showAmount($user->interest_wallet) }}
            </h2>
        </div>
        <div class="w-14 h-14 bg-white/20 rounded-2xl flex items-center justify-center border border-white/30 backdrop-blur-md">
            <i class="fas fa-wallet text-2xl text-white"></i>
        </div>
    </div>
</div>

{{-- Transfer Form --}}
<div class="bg-white border border-pink-100 rounded-[24px] overflow-hidden shadow-sm shadow-pink-50 mb-6">
    <div class="pink-gradient px-5 py-4 flex items-center gap-3">
        <div class="w-9 h-9 bg-white/20 rounded-xl flex items-center justify-center">
            <i class="fas fa-paper-plane text-white"></i>
        </div>
        <h4 class="text-white font-black text-base">@lang('Transfer Details')</h4>
    </div>

    <form method="post" enctype="multipart/form-data" class="p-5 space-y-4">
        @csrf
        <input type="hidden" name="wallet" value="interest_wallet">

        {{-- Receiver Username --}}
        <div>
            <label class="text-[11px] font-black text-gray-500 uppercase tracking-wider mb-2 block">
                @lang('Receiver Username')
            </label>
            <div class="flex items-center gap-3 bg-pink-50 border-2 border-pink-100 rounded-2xl px-4 py-3 focus-within:border-pink-400 transition-all">
                <i class="fas fa-user text-pink-400"></i>
                <input type="text" name="username"
                    class="flex-1 bg-transparent font-bold text-gray-800 outline-none placeholder-gray-300 findUser"
                    placeholder="@lang('Enter username')" required>
            </div>
            <code class="error-message text-red-500 text-[11px] font-bold block mt-1.5 ml-1 min-h-[1rem]"></code>
        </div>

        {{-- Amount --}}
        <div>
            <label class="text-[11px] font-black text-gray-500 uppercase tracking-wider mb-2 block">
                @lang('Amount to Transfer')
            </label>
            <div class="flex items-center gap-3 bg-pink-50 border-2 border-pink-100 rounded-2xl px-4 py-3 focus-within:border-pink-400 transition-all text-gray-800">
                <input type="number" step="any" autocomplete="off" name="amount"
                    class="flex-1 bg-transparent font-black outline-none placeholder-gray-300"
                    placeholder="0.00" required>
                <span class="text-[11px] font-black text-pink-400 uppercase">{{ gs('cur_text') }}</span>
            </div>

            {{-- Limit & Charge info --}}
            <div class="pink-box px-4 py-3 mt-3 space-y-1.5">
                <div class="flex justify-between items-center">
                    <span class="text-[11px] font-bold text-gray-400">@lang('Limit')</span>
                    <span class="text-[11px] font-black text-gray-700">
                        {{ showAmount(gs('min_transfer')) }} – {{ showAmount(gs('max_transfer')) }}
                    </span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-[11px] font-bold text-gray-400">@lang('Charge')</span>
                    <span class="text-[11px] font-black text-pink-500">
                        {{ showAmount(gs('f_charge')) }} + {{ getAmount(gs('p_charge')) }}%
                    </span>
                </div>
            </div>
            <code class="calculation text-pink-500 text-[11px] font-black block mt-2 text-right min-h-[1rem]"></code>
        </div>

        {{-- 2FA --}}
        @if(auth()->user()->ts)
        <div>
            <label class="text-[11px] font-black text-gray-500 uppercase tracking-wider mb-2 block">
                @lang('Google 2FA Code')
            </label>
            <div class="flex items-center gap-3 bg-pink-50 border-2 border-pink-100 rounded-2xl px-4 py-3 focus-within:border-pink-400 transition-all">
                <i class="fas fa-shield-alt text-pink-400"></i>
                <input type="text" name="authenticator_code"
                    class="flex-1 bg-transparent font-bold text-gray-800 outline-none placeholder-gray-300"
                    placeholder="@lang('Enter 6-digit code')" required>
            </div>
        </div>
        @endif

        {{-- Submit --}}
        <button type="submit"
            class="pink-gradient text-white py-3.5 rounded-2xl w-full font-black uppercase shadow-lg shadow-pink-200 active:scale-95 transition-all flex items-center justify-center gap-2 mt-2">
            <i class="fas fa-paper-plane"></i> @lang('Transfer Now')
        </button>
    </form>
</div>

@endsection

@push('script')
<script>
    $('input[name=amount]').on('input', function() {
        var amo = parseFloat($(this).val());
        var calculation = amo + (parseFloat({{ gs('f_charge') }}) + (amo * parseFloat({{ gs('p_charge') }})) / 100);
        if (calculation) {
            $('.calculation').text('@lang('Total Deduction'): ' + calculation.toFixed(2) + ' {{ gs('cur_text') }}');
        } else {
            $('.calculation').text('');
        }
    });

    $('.findUser').on('focusout', function(e) {
        var url = '{{ route('user.findUser') }}';
        var value = $(this).val();
        var token = '{{ csrf_token() }}';

        var data = {
            username: value,
            _token: token
        }
        $.post(url, data, function(response) {
            if (response.message) {
                $('.error-message').text(response.message).removeClass('text-green-500').addClass('text-red-500');
            } else {
                $('.error-message').text('@lang('User found!')').removeClass('text-red-500').addClass('text-green-500');
            }
        });
    });
</script>
@endpush
