@extends($activeTemplate . 'layouts.master2')
@section('content')

<style>
    @import url('https://fonts.googleapis.com/css2?family=Outfit:wght@400;600;700;800;900&display=swap');

    /* Global Context */
    body { background-color: #0b0b0b; color: #fff; font-family: 'Outfit', sans-serif; }
    #appCapsule { padding-bottom: 100px; }

    /* ── VIP Status Hero ── */
    .vip-hero {
        background: linear-gradient(135deg, #1a1a1a 0%, #000 100%);
        border: 1px solid #82e02d44;
        border-radius: 28px;
        position: relative;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0,0,0,0.5);
    }
    .hero-glow {
        position: absolute; top: -20px; right: -20px;
        width: 120px; height: 120px;
        background: radial-gradient(circle, rgba(130, 224, 45, 0.2) 0%, transparent 70%);
    }

    /* ── Plan Cards ── */
    .plan-card {
        background: #161616;
        border: 1px solid #2d2d2d;
        border-radius: 26px;
        position: relative;
        overflow: hidden;
        transition: all 0.3s ease;
    }
    .plan-card.active-plan {
        border-color: #82e02d;
        background: linear-gradient(160deg, #161616 0%, #152216 100%);
        box-shadow: 0 0 25px rgba(130, 224, 45, 0.1);
    }
    .plan-card:hover:not(.active-plan) {
        border-color: #444;
        transform: translateY(-3px);
    }

    /* ── UI Components ── */
    .price-tag { font-size: 28px; font-weight: 900; color: #82e02d; letter-spacing: -1px; }
    .feature-row { 
        display: flex; justify-content: space-between; align-items: center; 
        padding: 12px 0; border-bottom: 1px solid #222;
    }
    .feature-row:last-child { border-bottom: none; }
    
    .feature-icon {
        width: 32px; height: 32px; border-radius: 10px;
        background: #252525; display: flex; align-items: center; justify-content: center;
        font-size: 14px; color: #82e02d;
    }

    /* ── Buttons ── */
    .btn-unlock {
        background: #82e02d; color: #000 !important;
        font-weight: 900; text-transform: uppercase;
        padding: 14px; border-radius: 16px; width: 100%;
        box-shadow: 0 4px 15px rgba(130, 224, 45, 0.3);
        transition: 0.2s; border: none;
    }
    .btn-unlock:active { transform: scale(0.96); }
    
    .btn-active-status {
        background: rgba(130, 224, 45, 0.1);
        color: #82e02d !important;
        border: 1px solid rgba(130, 224, 45, 0.3);
        font-weight: 800; padding: 14px; border-radius: 16px; width: 100%;
    }

    .badge-premium {
        font-size: 10px; font-weight: 900; background: #82e02d; color: #000;
        padding: 4px 12px; border-radius: 20px; text-transform: uppercase;
    }

</style>

<div id="appCapsule" class="px-3 pt-4">

    {{-- Title --}}
    <div class="mb-5">
        <h1 class="text-3xl font-black text-white">VIP <span style="color:#82e02d">MEMBERSHIP</span></h1>
        <p class="text-[10px] font-bold text-gray-500 uppercase tracking-widest">Upgrade your daily earning potential</p>
    </div>

    {{-- Current Status Hero --}}
    <div class="vip-hero p-5 mb-8">
        <div class="hero-glow"></div>
        <div class="relative z-10">
            <span class="text-[9px] font-black uppercase tracking-[2px] text-gray-400 bg-white/5 px-3 py-1.5 rounded-full inline-block mb-4 border border-white/10">
                @lang('Your Subscription')
            </span>

            <div class="flex items-center justify-between">
                <div>
                    @if(auth()->user()->vip_id && auth()->user()->vip_expiry > now())
                        <h3 class="text-2xl font-black text-white mb-1">{{ __(auth()->user()->vipPlan->name) }}</h3>
                        <div class="flex gap-2">
                            <div class="text-[10px] font-black text-[#82e02d] bg-[#82e02d22] px-2 py-1 rounded-md">
                                <i class="fas fa-clock mr-1"></i> {{ intval(abs(\Carbon\Carbon::parse(auth()->user()->vip_expiry)->diffInDays(now()))) }} DAYS LEFT
                            </div>
                            <div class="text-[10px] font-black text-white bg-white/10 px-2 py-1 rounded-md">
                                <i class="fas fa-bolt mr-1"></i> {{ auth()->user()->vipPlan->daily_ad_limit }} LIMIT
                            </div>
                        </div>
                    @else
                        <h3 class="text-2xl font-black text-white mb-1">@lang('Free Tier')</h3>
                        <p class="text-xs font-bold text-gray-500 uppercase">@lang('Upgrade to start earning')</p>
                    @endif
                </div>

                <div class="w-16 h-16 bg-gradient-to-br from-[#82e02d] to-[#5ba31a] rounded-2xl flex items-center justify-center shadow-lg">
                    <i class="fas fa-crown text-black text-3xl"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- Plans Grid --}}
    <div id="plans-grid">
        <div class="flex items-center gap-3 mb-5">
            <span class="text-[11px] font-black text-gray-500 uppercase tracking-widest">Available Tiers</span>
            <div class="h-[1px] flex-1 bg-gray-900"></div>
        </div>

        <div class="space-y-5">
            @foreach($plans as $plan)
            @php $isUserPlan = (auth()->user()->vip_id == $plan->id && auth()->user()->vip_expiry > now()); @endphp

            <div class="plan-card {{ $isUserPlan ? 'active-plan' : '' }}">
                {{-- Decorative top bar --}}
                <div class="h-1.5 w-full {{ $isUserPlan ? 'bg-[#82e02d]' : 'bg-[#2d2d2d]' }}"></div>

                <div class="p-5">
                    {{-- Header --}}
                    <div class="flex justify-between items-start mb-4">
                        <div>
                            <h2 class="text-xl font-black text-white uppercase">{{ __($plan->name) }}</h2>
                            <p class="price-tag">{{ showAmount($plan->price) }}</p>
                        </div>
                        @if($isUserPlan)
                            <span class="badge-premium">@lang('Current')</span>
                        @else
                            <div class="w-10 h-10 rounded-xl bg-[#1a1a1a] border border-[#333] flex items-center justify-center">
                                <i class="fas fa-gem text-gray-600"></i>
                            </div>
                        @endif
                    </div>

                    {{-- Feature List --}}
                    <div class="bg-black/20 rounded-2xl p-4 mb-6 border border-white/5">
                        <div class="feature-row">
                            <div class="flex items-center gap-3">
                                <div class="feature-icon"><i class="fas fa-play"></i></div>
                                <span class="text-sm font-bold text-gray-400">@lang('Daily Ads')</span>
                            </div>
                            <span class="font-black text-white">{{ $plan->daily_ad_limit }}</span>
                        </div>
                        <div class="feature-row">
                            <div class="flex items-center gap-3">
                                <div class="feature-icon"><i class="fas fa-calendar"></i></div>
                                <span class="text-sm font-bold text-gray-400">@lang('Duration')</span>
                            </div>
                            <span class="font-black text-white">{{ $plan->validity }} <span class="text-gray-500">Days</span></span>
                        </div>
                        <div class="feature-row">
                            <div class="flex items-center gap-3">
                                <div class="feature-icon"><i class="fas fa-shield-alt"></i></div>
                                <span class="text-sm font-bold text-gray-400">@lang('Withdrawals')</span>
                            </div>
                            <span class="text-[10px] font-black text-[#82e02d] uppercase">Instant Access</span>
                        </div>
                    </div>

                    {{-- Action --}}
                    @if($isUserPlan)
                        <button disabled class="btn-active-status">
                            <i class="fas fa-check-circle mr-2"></i> @lang('Active Subscription')
                        </button>
                    @else
                        <form action="{{ route('user.vip.buy') }}" method="POST">
                            @csrf
                            <input type="hidden" name="id" value="{{ $plan->id }}">
                            <button type="submit" class="btn-unlock">
                                @lang('Purchase Level') <i class="fas fa-arrow-right ml-2 text-xs"></i>
                            </button>
                        </form>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>

@endsection