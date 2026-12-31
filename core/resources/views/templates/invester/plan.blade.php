@extends($activeTemplate . 'layouts.master')
@section('content')

@php $planImages = $planImages ?? []; @endphp

{{-- Header --}}
<div class="flex items-center justify-between mb-5">
    <div>
        <h1 class="text-xl font-black text-gray-800 uppercase tracking-tight">
            <i class="fas fa-layer-group text-pink-500 mr-1"></i> Investment Plans
        </h1>
        <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Choose your growth strategy</p>
    </div>
</div>

{{-- Plan Cards --}}
<div class="grid gap-5 mb-8">
    @foreach($plans as $key => $plan)
    <div class="bg-white border-2 border-pink-100 rounded-[28px] overflow-hidden shadow-sm shadow-pink-50 hover:border-pink-300 hover:shadow-pink-100 hover:shadow-lg transition-all duration-300">

        {{-- Plan Top Banner --}}
        <div class="pink-gradient p-5 relative overflow-hidden">
            <div class="absolute -top-8 -right-8 w-32 h-32 bg-white/10 rounded-full blur-2xl"></div>
            <div class="absolute -bottom-6 -left-6 w-24 h-24 bg-white/5 rounded-full blur-xl"></div>

            <div class="relative z-10 flex items-center gap-4">
                {{-- Plan Image --}}
                <div class="relative shrink-0">
                    <div class="w-16 h-16 rounded-2xl overflow-hidden border-2 border-white/40 shadow-lg bg-white/10">
                        @php
                            $imgSrc = getImage('assets/images/default.png');
                            if (!empty($plan->image)) {
                                $imgSrc = getImage('assets/images/plans/' . $plan->image);
                            } elseif (!empty($planImages) && count($planImages) > 0) {
                                $imgSrc = $planImages[$key % count($planImages)];
                            }
                        @endphp
                        <img src="{{ $imgSrc }}" alt="{{ __($plan->name) }}" class="w-full h-full object-cover">
                    </div>
                    <div class="absolute -top-1 -right-1 w-3 h-3 bg-yellow-300 rounded-full animate-ping opacity-80"></div>
                </div>

                {{-- Plan Name & Amount --}}
                <div class="flex-1">
                    <h2 class="text-white font-black text-xl leading-tight">{{ __($plan->name) }}</h2>
                    <div class="mt-1">
                        <span class="text-yellow-200 font-black text-2xl">
                            @if($plan->fixed_amount > 0)
                                {{ showAmount($plan->fixed_amount, 0) }}
                            @else
                                {{ showAmount($plan->minimum, 0) }} – {{ showAmount($plan->maximum, 0) }}
                            @endif
                        </span>
                        <span class="text-white/60 text-xs font-bold ml-1">{{ gs('cur_text') }}</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Plan Stats --}}
        <div class="p-4 space-y-2.5">

            {{-- Daily Profit --}}
            <div class="flex justify-between items-center bg-purple-50 border border-purple-100 rounded-2xl px-4 py-3">
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 rounded-xl bg-purple-100 flex items-center justify-center">
                        <i class="fas fa-clock text-purple-500 text-sm"></i>
                    </div>
                    <span class="text-sm font-black text-gray-700">Daily Profit</span>
                </div>
                <span class="font-black text-purple-600 text-lg">
                    {{ showAmount($plan->interest, 0, true, false, false) }}{{ $plan->interest_type == 1 ? '%' : ' '.gs('cur_text') }}
                </span>
            </div>

            {{-- Monthly Profit --}}
            <div class="flex justify-between items-center bg-green-50 border border-green-100 rounded-2xl px-4 py-3">
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 rounded-xl bg-green-100 flex items-center justify-center">
                        <i class="fas fa-calendar-alt text-green-500 text-sm"></i>
                    </div>
                    <span class="text-sm font-black text-gray-700">Monthly Profit</span>
                </div>
                <span class="font-black text-green-600 text-lg">
                    @if($plan->interest_type == 1)
                        {{ showAmount($plan->interest * 30, 0, currencyFormat: false) }}%
                    @else
                        {{ showAmount($plan->interest * 30, 0, true, false, false) }} {{ gs('cur_text') }}
                    @endif
                </span>
            </div>

            {{-- Total Profit --}}
            <div class="flex justify-between items-center bg-blue-50 border border-blue-100 rounded-2xl px-4 py-3">
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 rounded-xl bg-blue-100 flex items-center justify-center">
                        <i class="fas fa-coins text-blue-500 text-sm"></i>
                    </div>
                    <span class="text-sm font-black text-gray-700">Total Profit</span>
                </div>
                <span class="font-black text-blue-600 text-lg">
                    @if($plan->lifetime == 0)
                        @if($plan->interest_type == 1)
                            {{ showAmount($plan->interest * $plan->repeat_time, 0, currencyFormat: false) }}%
                        @else
                            {{ showAmount($plan->interest * $plan->repeat_time, 0, true, false, false) }} {{ gs('cur_text') }}
                        @endif
                    @else
                        @lang('Unlimited')
                    @endif
                </span>
            </div>

            {{-- Commission & Validity --}}
            <div class="grid grid-cols-2 gap-2">
                <div class="bg-orange-50 border border-orange-100 rounded-2xl px-3 py-3 text-center">
                    <p class="font-black text-orange-500 text-lg">
                        @php $commission = $referrals->first()->percent ?? 0; @endphp
                        {{ showAmount($commission, 0, currencyFormat: false) }}%
                    </p>
                    <p class="text-[10px] font-black text-gray-400 uppercase">Commission</p>
                </div>
                <div class="bg-pink-50 border border-pink-100 rounded-2xl px-3 py-3 text-center">
                    <p class="font-black text-pink-500 text-lg">
                        @if($plan->lifetime == 0)
                            {{ $plan->repeat_time }} {{ __($plan->timeSetting->name) }}
                        @else
                            @lang('Lifetime')
                        @endif
                    </p>
                    <p class="text-[10px] font-black text-gray-400 uppercase">Validity</p>
                </div>
            </div>

            {{-- Invest Button --}}
            <a href="{{ route('user.deposit.index', ['plan_id' => $plan->id]) }}"
                class="pink-gradient text-white py-3.5 rounded-2xl w-full font-black uppercase shadow-lg shadow-pink-200 active:scale-95 transition-all flex items-center justify-center gap-2 mt-1">
                <i class="fas fa-rocket"></i> Invest Now
                <i class="fas fa-arrow-right text-xs opacity-70"></i>
            </a>
        </div>
    </div>
    @endforeach
</div>

@endsection
