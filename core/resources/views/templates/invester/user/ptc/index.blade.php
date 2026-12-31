@extends($activeTemplate . 'layouts.master2')
@section('content')

<style>
    @import url('https://fonts.googleapis.com/css2?family=Outfit:wght@400;600;700;800;900&display=swap');

    /* Global Context */
    body { background-color: #0b0b0b; color: #fff; font-family: 'Outfit', sans-serif; }
    #appCapsule { padding-bottom: 100px; }

    /* ── Daily Status Card ── */
    .status-card {
        background: linear-gradient(135deg, #1a1a1a 0%, #000 100%);
        border: 1px solid #82e02d44;
        border-radius: 24px;
        position: relative;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0,0,0,0.5);
    }
    .status-card::before {
        content: ''; position: absolute; top: -50px; right: -50px;
        width: 150px; height: 150px;
        background: radial-gradient(circle, rgba(130, 224, 45, 0.15) 0%, transparent 70%);
    }

    /* ── Custom Progress Bar ── */
    .custom-prog-bg { background: rgba(255,255,255,0.05); border-radius: 20px; height: 10px; }
    .custom-prog-fill { 
        background: linear-gradient(90deg, #82e02d, #b4ff6a); 
        box-shadow: 0 0 10px rgba(130, 224, 45, 0.5);
        border-radius: 20px;
        transition: width 1s cubic-bezier(0.4, 0, 0.2, 1);
    }

    /* ── Ad Cards ── */
    .ad-item {
        background: #161616;
        border: 1px solid #2d2d2d;
        border-radius: 22px;
        padding: 16px;
        transition: all 0.3s ease;
    }
    .ad-item:hover {
        border-color: #82e02d;
        transform: translateY(-2px);
        background: #1a1a1a;
    }

    .ad-icon-box {
        width: 50px; height: 50px;
        background: #252525;
        border-radius: 16px;
        display: flex; align-items: center; justify-content: center;
        border: 1px solid #333;
    }

    /* ── Badges ── */
    .badge-neon {
        font-size: 9px; font-weight: 800;
        background: rgba(130, 224, 45, 0.1);
        color: #82e02d;
        border: 1px solid rgba(130, 224, 45, 0.2);
        padding: 3px 10px; border-radius: 20px;
        text-transform: uppercase;
    }

    /* ── Action Buttons ── */
    .btn-neon {
        background: #82e02d;
        color: #000 !important;
        font-weight: 900;
        font-size: 12px;
        padding: 10px 20px;
        border-radius: 14px;
        text-transform: uppercase;
        box-shadow: 0 4px 15px rgba(130, 224, 45, 0.3);
        border: none;
        display: inline-flex; align-items: center; gap: 6px;
    }
    .btn-neon:active { transform: scale(0.95); }

    .btn-locked {
        background: #222; color: #555 !important;
        font-weight: 800; font-size: 12px;
        padding: 10px 20px; border-radius: 14px;
        cursor: not-allowed; border: 1px solid #333;
    }

    /* Section Divider */
    .sec-header {
        font-size: 11px; font-weight: 900; color: #666;
        text-transform: uppercase; letter-spacing: 2px;
        display: flex; align-items: center; gap: 10px;
        margin-bottom: 20px;
    }
    .sec-header::after { content: ''; flex: 1; height: 1px; background: #222; }

</style>

<div id="appCapsule" class="px-3 pt-4">

    {{-- Status Card --}}
    <div class="status-card p-5 mb-6">
        <div class="relative z-10">
            <div class="flex items-center justify-between mb-4">
                <span class="badge-neon" style="background: rgba(255,255,255,0.05); color: #fff; border-color: #444;">
                    @lang('Daily Earning Status')
                </span>
                <i class="fas fa-bolt text-[#82e02d]"></i>
            </div>

            @if($noPlan)
                <h3 class="text-2xl font-black text-white mb-1">@lang('No Active Plan')</h3>
                <p class="text-xs text-gray-500 mb-4">@lang('Purchase a VIP plan to start earning.')</p>
                <a href="{{ route('user.vip.index') }}" class="btn-neon">
                    @lang('Activate Now') <i class="fas fa-rocket"></i>
                </a>
            @else
                @php $percent = $limit > 0 ? ($watchedToday / $limit) * 100 : 0; @endphp
                <div class="flex items-end justify-between mb-2">
                    <div>
                        <h3 class="text-4xl font-black text-white">
                            {{ $watchedToday }}<span class="text-lg text-gray-600 font-bold">/{{ $limit > 0 ? $limit : '∞' }}</span>
                        </h3>
                        <p class="text-[11px] font-bold text-gray-500 uppercase tracking-widest">@lang('Ads Viewed Today')</p>
                    </div>
                    <div class="text-right">
                        <span class="text-xl font-black text-[#82e02d]">{{ number_format($percent, 0) }}%</span>
                    </div>
                </div>

                @if($limit > 0)
                    <div class="custom-prog-bg mb-2">
                        <div class="custom-prog-fill" style="width: {{ $percent }}%"></div>
                    </div>
                @else
                    <div class="py-2 text-[11px] text-[#82e02d] font-black uppercase">
                        <i class="fas fa-infinity mr-1"></i> @lang('Unlimited Daily Capacity')
                    </div>
                @endif
            @endif
        </div>
    </div>

    {{-- Alert for No Plan --}}
    @if($noPlan)
    <div class="bg-[#1a1500] border border-[#82e02d44] rounded-2xl p-4 mb-6 flex items-center gap-4">
        <div class="ad-icon-box" style="background: #82e02d; border: none;">
            <i class="fas fa-crown text-black"></i>
        </div>
        <div class="flex-1">
            <p class="font-black text-sm text-white">@lang('Upgrade Required')</p>
            <p class="text-[10px] text-gray-500 font-bold uppercase">@lang('Unlock daily income streams')</p>
        </div>
        <a href="{{ route('user.vip.index') }}" class="text-[#82e02d] font-black text-xs">@lang('PLANS')</a>
    </div>
    @endif

    {{-- Ads List --}}
    <div class="sec-header">@lang('Available Missions')</div>

    <div class="space-y-4">
        @forelse($ads as $ad)
        <div class="ad-item">
            <div class="flex items-center gap-4">
                {{-- Ad Icon --}}
                <div class="ad-icon-box shrink-0">
                    @if($ad->ad_type == 2)
                        <i class="fas fa-play-circle text-[#82e02d] text-xl"></i>
                    @elseif($ad->ad_type == 3)
                        <i class="fas fa-image text-[#82e02d] text-xl"></i>
                    @else
                        <i class="fas fa-mouse-pointer text-[#82e02d] text-xl"></i>
                    @endif
                </div>

                {{-- Ad Details --}}
                <div class="flex-1 min-w-0">
                    <h4 class="font-black text-white text-sm mb-2 truncate uppercase">{{ __($ad->title) }}</h4>
                    <div class="flex items-center gap-2">
                        <span class="badge-neon"><i class="fas fa-clock mr-1"></i>{{ $ad->duration }}s</span>
                        <span class="badge-neon" style="color: #fff; border-color: #333;"><i class="fas fa-coins text-[#82e02d] mr-1"></i>{{ showAmount($ad->amount) }}</span>
                    </div>
                </div>

                {{-- Action Button --}}
                <div class="shrink-0">
                    @if($noPlan)
                        <a href="{{ route('user.vip.index') }}" class="btn-neon" style="padding: 10px 15px;">
                            <i class="fas fa-lock"></i>
                        </a>
                    @elseif($limit > 0 && $watchedToday >= $limit)
                        <button disabled class="btn-locked">
                            <i class="fas fa-ban"></i>
                        </button>
                    @else
                        <a href="{{ route('user.ptc.show', $ad->id) }}" class="btn-neon">
                            @lang('View')
                        </a>
                    @endif
                </div>
            </div>
        </div>
        @empty
        <div class="text-center py-20 bg-[#0f0f0f] rounded-3xl border border-dashed border-[#2d2d2d]">
            <div class="ad-icon-box mx-auto mb-4" style="width: 70px; height: 70px; font-size: 30px;">
                <i class="fas fa-history text-gray-700"></i>
            </div>
            <h3 class="font-black text-white uppercase">@lang('All Caught Up!')</h3>
            <p class="text-xs text-gray-500 mt-2 font-bold uppercase tracking-widest">@lang('New ads arrive every 24 hours')</p>
        </div>
        @endforelse
    </div>
</div>

@endsection