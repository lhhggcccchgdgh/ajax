@php
    $planContent   = getContent('plan_section.content', true);
    $planGradients = [
        ['from'=>'#FF5ACD','to'=>'#a855f7', 'icon'=>'fa-gem',          'shadow'=>'rgba(255,90,205,0.3)'],
        ['from'=>'#3b82f6','to'=>'#6366f1', 'icon'=>'fa-rocket',       'shadow'=>'rgba(99,102,241,0.3)'],
        ['from'=>'#f59e0b','to'=>'#ef4444', 'icon'=>'fa-crown',        'shadow'=>'rgba(245,158,11,0.3)'],
        ['from'=>'#22c55e','to'=>'#14b8a6', 'icon'=>'fa-leaf',         'shadow'=>'rgba(34,197,94,0.3)'],
        ['from'=>'#8b5cf6','to'=>'#ec4899', 'icon'=>'fa-star',         'shadow'=>'rgba(139,92,246,0.3)'],
        ['from'=>'#f97316','to'=>'#facc15', 'icon'=>'fa-bolt',         'shadow'=>'rgba(249,115,22,0.3)'],
        ['from'=>'#06b6d4','to'=>'#3b82f6', 'icon'=>'fa-chart-line',   'shadow'=>'rgba(6,182,212,0.3)'],
        ['from'=>'#a3e635','to'=>'#22c55e', 'icon'=>'fa-seedling',     'shadow'=>'rgba(163,230,53,0.3)'],
    ];
@endphp

{{-- Section Header --}}
<div class="flex items-center gap-2 mb-4 px-1">
    <div class="w-8 h-8 rounded-xl flex items-center justify-center shrink-0"
         style="background:linear-gradient(135deg,#FF5ACD,#a855f7); box-shadow: 0 4px 12px rgba(255,90,205,0.3);">
        <i class="fas fa-layer-group text-white text-xs"></i>
    </div>
    <h2 class="text-gray-800 font-black text-base flex-1">
        {{ __(@$planContent->data_values->heading ?? 'Investment Plans') }}
    </h2>
    <span class="text-[10px] font-black text-pink-500 bg-pink-50 border border-pink-100 px-2 py-1 rounded-full uppercase tracking-wide">
        {{ $plans->count() }} @lang('Plans')
    </span>
</div>

<div class="space-y-4 mb-6">
@foreach($plans as $key => $plan)
@php
    $grad   = $planGradients[$key % count($planGradients)];
    $imgSrc = null;
    if (!empty($plan->image))    $imgSrc = getImage('assets/images/plans/' . $plan->image);
    elseif (!empty($planImages)) $imgSrc = $planImages[$key % count($planImages)];
@endphp

<div class="pink-box overflow-hidden" style="padding:0;">

    {{-- Gradient top bar --}}
    <div class="h-1.5 w-full" style="background: linear-gradient(90deg, {{ $grad['from'] }}, {{ $grad['to'] }});"></div>

    <div class="p-4">
        {{-- Plan header --}}
        <div class="flex items-center gap-3 mb-3">

            {{-- Icon Badge --}}
            <div class="w-12 h-12 rounded-[16px] flex items-center justify-center shrink-0 border border-pink-100"
                 style="background: linear-gradient(135deg, {{ $grad['from'] }}, {{ $grad['to'] }}); box-shadow: 0 4px 14px {{ $grad['shadow'] }};">
                @if($imgSrc)
                    <img src="{{ $imgSrc }}" class="w-9 h-9 rounded-xl object-cover" alt="{{ $plan->name }}">
                @else
                    <i class="fas {{ $grad['icon'] }} text-white text-lg"></i>
                @endif
            </div>

            <div class="flex-1 min-w-0">
                <h3 class="text-gray-800 font-black text-base leading-tight truncate">{{ __($plan->name) }}</h3>
                <div class="flex items-baseline gap-1 mt-0.5">
                    <span class="font-black text-lg" style="background:linear-gradient(135deg,{{ $grad['from'] }},{{ $grad['to'] }});-webkit-background-clip:text;-webkit-text-fill-color:transparent;">
                        @if($plan->fixed_amount > 0)
                            {{ gs('cur_sym') }}{{ showAmount($plan->fixed_amount, 0, true, false, false) }}
                        @else
                            {{ gs('cur_sym') }}{{ showAmount($plan->minimum, 0, true, false, false) }} – {{ gs('cur_sym') }}{{ showAmount($plan->maximum, 0, true, false, false) }}
                        @endif
                    </span>
                </div>
            </div>

            {{-- Daily Return Chip --}}
            <div class="shrink-0 text-center bg-pink-50 border border-pink-100 rounded-2xl px-3 py-1.5">
                <div class="font-black text-lg leading-none" style="background:linear-gradient(135deg,{{ $grad['from'] }},{{ $grad['to'] }});-webkit-background-clip:text;-webkit-text-fill-color:transparent;">
                    {{ showAmount($plan->interest, 0, true, false, false) }}{{ $plan->interest_type == 1 ? '%' : gs('cur_text') }}
                </div>
                <div class="text-gray-400 text-[9px] font-bold uppercase tracking-wide">@lang('daily')</div>
            </div>
        </div>

        {{-- Stats Row --}}
        <div class="grid grid-cols-3 gap-2 mb-3">
            <div class="bg-gray-50 border border-gray-100 rounded-2xl py-2 text-center">
                <div class="text-[9px] text-gray-400 font-bold uppercase tracking-wider mb-0.5">
                    <i class="fas fa-calendar-alt text-[8px] mr-0.5"></i>@lang('Monthly')
                </div>
                <div class="text-gray-800 font-black text-sm">
                    {{ showAmount($plan->interest * 30, 0, true, false, false) }}{{ $plan->interest_type == 1 ? '%' : '' }}
                </div>
            </div>
            <div class="bg-gray-50 border border-gray-100 rounded-2xl py-2 text-center">
                <div class="text-[9px] text-gray-400 font-bold uppercase tracking-wider mb-0.5">
                    <i class="fas fa-coins text-[8px] mr-0.5"></i>@lang('Total')
                </div>
                <div class="text-gray-800 font-black text-sm">
                    @if($plan->lifetime == 1)
                        <span class="text-green-500">∞</span>
                    @elseif($plan->interest_type == 1)
                        {{ showAmount($plan->interest * $plan->repeat_time, 0, true, false, false) }}%
                    @else
                        {{ showAmount($plan->interest * $plan->repeat_time, 0, true, false, false) }}
                    @endif
                </div>
            </div>
            <div class="bg-gray-50 border border-gray-100 rounded-2xl py-2 text-center">
                <div class="text-[9px] text-gray-400 font-bold uppercase tracking-wider mb-0.5">
                    <i class="fas fa-clock text-[8px] mr-0.5"></i>@lang('Term')
                </div>
                <div class="text-gray-800 font-black text-sm">
                    @if($plan->lifetime == 1)
                        @lang('Life')
                    @else
                        {{ $plan->repeat_time }}<span class="text-[10px] font-semibold text-gray-400"> {{ __($plan->timeSetting->name) }}</span>
                    @endif
                </div>
            </div>
        </div>

        {{-- Referral Commission --}}
        @if(isset($referrals) && $referrals->count())
        <div class="flex items-center gap-2 bg-pink-50 border border-pink-100 rounded-xl px-3 py-2 mb-3">
            <i class="fas fa-users text-pink-400 text-xs"></i>
            <span class="text-gray-500 text-[11px] font-semibold">@lang('Referral Commission')</span>
            <span class="font-black text-[12px] ml-auto text-pink-500">{{ $referrals->first()->percent ?? 0 }}%</span>
        </div>
        @endif

        {{-- Invest Button --}}
        <a href="{{ route('user.deposit.index', ['plan_id' => $plan->id]) }}"
           class="relative group block w-full text-center rounded-[16px] py-3 overflow-hidden active:scale-95 transition-all duration-200"
           style="background: linear-gradient(135deg, {{ $grad['from'] }}, {{ $grad['to'] }}); box-shadow: 0 4px 16px {{ $grad['shadow'] }};">
            <span class="relative z-10 text-white font-black uppercase tracking-widest text-sm flex items-center justify-center gap-2">
                <i class="fas fa-paper-plane text-xs"></i>
                <span>@lang('Invest Now')</span>
            </span>
            <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white/15 to-transparent -skew-x-12 translate-x-full group-hover:translate-x-[-200%] transition-transform duration-700"></div>
        </a>
    </div>

</div>
@endforeach
</div>
