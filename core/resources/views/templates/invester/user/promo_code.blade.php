@extends($activeTemplate . 'layouts.master')
@section('content')

{{-- Header --}}
<div class="mb-5">
    <h1 class="text-xl font-black text-gray-800 uppercase tracking-tight">
        <i class="fas fa-tag text-pink-500 mr-1"></i> @lang('Promo Code')
    </h1>
    <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">@lang('Redeem your exclusive rewards')</p>
</div>

{{-- Hero Card --}}
<div class="pink-gradient balance-card p-6 text-white relative overflow-hidden mb-6">
    <div class="absolute -top-10 -right-10 w-48 h-48 bg-white/10 rounded-full blur-3xl"></div>
    <div class="absolute -bottom-10 -left-10 w-36 h-36 bg-white/5 rounded-full blur-2xl"></div>
    {{-- Decorative dots --}}
    <div class="absolute top-4 right-20 w-2 h-2 bg-white/30 rounded-full"></div>
    <div class="absolute top-10 right-10 w-1 h-1 bg-white/20 rounded-full"></div>
    <div class="absolute bottom-6 left-20 w-2 h-2 bg-white/20 rounded-full"></div>

    <div class="relative z-10 text-center">
        <div class="w-20 h-20 bg-white/20 rounded-[22px] flex items-center justify-center mx-auto mb-4 border border-white/30 backdrop-blur-md shadow-lg">
            <i class="fas fa-gift text-4xl text-white drop-shadow-lg"></i>
        </div>
        <h3 class="text-2xl font-black mb-2">@lang('Redeem Promo Code')</h3>
        <p class="text-[11px] opacity-75 leading-relaxed max-w-xs mx-auto">
            @lang('Got a special code? Enter it below to unlock exclusive rewards and bonuses instantly!')
        </p>

        {{-- Decorative badges --}}
        <div class="flex items-center justify-center gap-2 mt-4">
            <span class="bg-white/20 border border-white/30 text-white text-[9px] font-black px-3 py-1 rounded-full uppercase backdrop-blur-md">
                <i class="fas fa-bolt mr-1"></i>@lang('Instant')
            </span>
            <span class="bg-white/20 border border-white/30 text-white text-[9px] font-black px-3 py-1 rounded-full uppercase backdrop-blur-md">
                <i class="fas fa-shield-alt mr-1"></i>@lang('Secure')
            </span>
            <span class="bg-white/20 border border-white/30 text-white text-[9px] font-black px-3 py-1 rounded-full uppercase backdrop-blur-md">
                <i class="fas fa-star mr-1"></i>@lang('Exclusive')
            </span>
        </div>
    </div>
</div>

{{-- Promo Form --}}
<div class="bg-white border-2 border-pink-100 rounded-[28px] overflow-hidden shadow-sm shadow-pink-50 mb-6">
    {{-- Card Header --}}
    <div class="pink-gradient px-5 py-4 flex items-center gap-3">
        <div class="w-9 h-9 bg-white/20 rounded-xl flex items-center justify-center border border-white/30">
            <i class="fas fa-ticket-alt text-white"></i>
        </div>
        <div>
            <h4 class="text-white font-black text-base leading-tight">@lang('Enter Your Code')</h4>
            <p class="text-white/70 text-[10px] font-bold">@lang('Type or paste your promo code below')</p>
        </div>
    </div>

    <form action="{{ route('user.promocode.apply') }}" method="POST" class="p-5">
        @csrf

        {{-- Code Input --}}
        <div class="mb-5">
            <label class="text-[11px] font-black text-gray-400 uppercase tracking-wider mb-2 block">
                @lang('Promo Code')
            </label>
            <div class="flex items-center gap-3 bg-pink-50 border-2 border-pink-100 rounded-2xl px-4 py-3.5 focus-within:border-pink-400 focus-within:bg-white focus-within:shadow-lg focus-within:shadow-pink-100 transition-all">
                <div class="w-8 h-8 bg-pink-100 rounded-xl flex items-center justify-center shrink-0">
                    <i class="fas fa-hashtag text-pink-500 text-sm"></i>
                </div>
                <input type="text" name="code"
                    class="flex-1 bg-transparent font-black text-gray-800 text-lg outline-none placeholder-gray-300 uppercase tracking-widest"
                    placeholder="ENTER CODE" required>
            </div>
        </div>

        {{-- How it works --}}
        <div class="pink-box px-4 py-3 mb-5">
            <p class="text-[10px] font-black text-gray-500 uppercase tracking-wider mb-2 flex items-center gap-1">
                <i class="fas fa-info-circle text-pink-400"></i> @lang('How it works')
            </p>
            <div class="space-y-1.5">
                <div class="flex items-center gap-2 text-[11px] font-bold text-gray-500">
                    <div class="w-4 h-4 bg-pink-100 rounded-full flex items-center justify-center shrink-0">
                        <span class="text-pink-500 text-[8px] font-black">1</span>
                    </div>
                    @lang('Enter your unique promo code')
                </div>
                <div class="flex items-center gap-2 text-[11px] font-bold text-gray-500">
                    <div class="w-4 h-4 bg-pink-100 rounded-full flex items-center justify-center shrink-0">
                        <span class="text-pink-500 text-[8px] font-black">2</span>
                    </div>
                    @lang('Click Claim Reward button')
                </div>
                <div class="flex items-center gap-2 text-[11px] font-bold text-gray-500">
                    <div class="w-4 h-4 bg-pink-100 rounded-full flex items-center justify-center shrink-0">
                        <span class="text-pink-500 text-[8px] font-black">3</span>
                    </div>
                    @lang('Reward is instantly credited to your account')
                </div>
            </div>
        </div>

        <button type="submit"
            class="pink-gradient text-white py-4 rounded-2xl w-full font-black uppercase shadow-lg shadow-pink-200 active:scale-95 transition-all flex items-center justify-center gap-2 text-sm">
            <i class="fas fa-gift text-lg"></i> @lang('Claim Reward')
        </button>
    </form>
</div>

@endsection
