@extends($activeTemplate . 'layouts.master')
@section('content')

{{-- Header --}}
<div class="px-5 pt-6 mb-5">
    <h1 class="text-2xl font-black text-[#82E02D] uppercase tracking-tight">
        My Team
    </h1>
    <p class="text-[10px] font-bold text-gray-500 uppercase tracking-widest">Network & Referral Insights</p>
</div>

{{-- Stats Row --}}
<div class="grid grid-cols-2 gap-3 px-5 mb-5">
    <div class="p-4 rounded-[24px] bg-[#141414] border border-[#222] shadow-xl">
        <div class="w-10 h-10 rounded-xl bg-[#82E02D]/10 flex items-center justify-center mb-3">
            <i class="fas fa-users text-[#82E02D]"></i>
        </div>
        <p class="text-[9px] font-bold text-gray-500 uppercase leading-none mb-1">Total Members</p>
        <p class="text-xl font-black text-white">{{ $teamCount }}</p>
    </div>
    
    <div class="p-4 rounded-[24px] bg-[#141414] border border-[#222] shadow-xl">
        <div class="w-10 h-10 rounded-xl bg-orange-500/10 flex items-center justify-center mb-3">
            <i class="fas fa-chart-line text-orange-500"></i>
        </div>
        <p class="text-[9px] font-bold text-gray-500 uppercase leading-none mb-1">Team Invest</p>
        <p class="text-xl font-black text-white">{{ showAmount($totalInvest) }}</p>
    </div>
</div>

{{-- Referral Link Card --}}
<div class="mx-5 mb-6 p-5 rounded-[28px] bg-gradient-to-br from-[#1a1a1a] to-[#000] border border-[#82E02D]/30 relative overflow-hidden">
    <div class="absolute -top-10 -right-10 w-32 h-32 bg-[#82E02D]/5 rounded-full blur-3xl"></div>
    
    <div class="relative z-10">
        <div class="flex justify-between items-center mb-3">
            <p class="text-[10px] font-bold text-[#82E02D] uppercase tracking-widest">Your Invite Link</p>
            <i class="fas fa-share-nodes text-gray-600 text-xs"></i>
        </div>
        
        <div class="flex items-center gap-2 bg-black/40 border border-white/10 rounded-2xl p-1">
            <input type="text"
                value="{{ route('home') }}/user/register?{{ gs('referral_parameter') ?? 'reference' }}={{ auth()->user()->referral_code ?? auth()->user()->username }}"
                readonly
                class="flex-1 bg-transparent text-xs font-medium text-gray-300 pl-3 py-2 focus:outline-none truncate"
                id="referralURL">
            <button id="copyBoard"
                class="bg-[#82E02D] hover:bg-[#6fc424] text-black px-5 py-2.5 rounded-xl flex items-center gap-2 font-black text-[10px] uppercase transition active:scale-95 shrink-0">
                <i class="fas fa-copy"></i> Copy
            </button>
        </div>
    </div>
</div>

{{-- Level Navigation --}}
<div class="px-5 mb-5">
    <div class="flex gap-2 overflow-x-auto pb-2 no-scrollbar">
        @for ($i = 1; $i <= $maxLevel; $i++)
            <a href="{{ route('user.referrals', $i) }}"
               class="shrink-0 px-6 py-2 rounded-full text-[11px] font-bold uppercase transition-all
                   {{ $level == $i ? 'bg-[#82E02D] text-black shadow-lg shadow-[#82E02D]/20' : 'bg-[#141414] border border-[#333] text-gray-500' }}">
                Level {{ $i }}
            </a>
        @endfor
    </div>
</div>

{{-- Reference Tree --}}
<div class="mx-5 mb-28">
    <div class="bg-[#141414] border border-[#222] rounded-[28px] overflow-hidden shadow-2xl">
        <div class="bg-[#1a1a1a] px-5 py-4 border-b border-[#222] flex items-center justify-between">
            <div class="flex items-center gap-3">
                <i class="fas fa-sitemap text-[#82E02D] text-sm"></i>
                <h5 class="text-white font-bold text-sm">Tree Level {{ $level }}</h5>
            </div>
            <span class="text-[10px] font-bold text-gray-500 bg-black px-3 py-1 rounded-full">{{ $referrals->count() }} Users</span>
        </div>

        <div class="p-4">
            @if($referrals->count() > 0 && $user)
            <div class="relative">
                {{-- Me Node --}}
                <div class="flex items-center gap-3 bg-[#1f1f1f] border border-[#333] rounded-2xl px-4 py-3 mb-4">
                    <div class="w-10 h-10 rounded-full bg-gradient-to-tr from-[#82E02D] to-[#6fc424] flex items-center justify-center shrink-0 shadow-lg">
                        <i class="fas fa-user-tie text-black text-sm"></i>
                    </div>
                    <div>
                        <p class="font-black text-white text-sm">{{ auth()->user()->username }}</p>
                        <p class="text-[10px] font-bold text-[#82E02D] uppercase">Account Leader</p>
                    </div>
                </div>

                {{-- Connection Line --}}
                <div class="ml-5 border-l-2 border-dashed border-[#333] pl-6 space-y-3">
                    @foreach($referrals as $referral)
                    <div class="relative flex items-center gap-3 bg-[#0a0a0a] border border-[#222] rounded-2xl px-4 py-3 hover:border-[#82E02D]/50 transition-all group">
                        <div class="absolute -left-6 top-1/2 w-6 border-t-2 border-dashed border-[#333]"></div>
                        
                        <div class="w-9 h-9 rounded-full bg-[#1a1a1a] border border-[#333] flex items-center justify-center shrink-0 group-hover:bg-[#82E02D]/10">
                            <i class="fas fa-user text-gray-500 text-xs group-hover:text-[#82E02D]"></i>
                        </div>
                        <div>
                            <p class="font-bold text-gray-200 text-sm">{{ $referral->username }}</p>
                            <p class="text-[9px] font-bold text-gray-500 uppercase">Joined: admin334{{ $referral->created_at->format('d M Y') }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @else
            <div class="text-center py-12">
                <div class="w-16 h-16 bg-[#1a1a1a] rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-user-plus text-[#333] text-2xl"></i>
                </div>
                <p class="font-bold text-gray-400">No members in this level</p>
                <p class="text-[10px] text-gray-600 mt-1 uppercase tracking-widest">Share link to expand your reach</p>
            </div>
            @endif
        </div>
    </div>
</div>

{{-- NAVIGATION FOOTER --}}
<div class="nav-footer">
    <a href="/" class="nav-link "><i class="fa-solid fa-house-user"></i></a>
    <a href="{{ route('user.referrals') }}" class="nav-link active"><i class="fa-solid fa-users-viewfinder"></i></a>
    <a href="{{ route('user.trading') }}">
        <div class="center-action"><i class="fa-solid fa-chart-line text-2xl"></i></div>
    </a>
    <a href="{{ route('user.games.index') }}" class="nav-link "><i class="fa-solid fa-gamepad"></i></a>
    <a href="{{ route('user.home') }}" class="nav-link"><i class="fa-solid fa-circle-user"></i></a>
</div>

@push('style')
<style>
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
</style>
@endpush

@endsection

@push('script')
<script>
    $('#copyBoard').on('click', function() {
        var copyText = document.getElementById("referralURL");
        copyText.select();
        copyText.setSelectionRange(0, 99999);
        document.execCommand("copy");
        
        // Visual feedback for copy
        const originalBtn = $(this).html();
        $(this).html('<i class="fas fa-check"></i> Copied').addClass('bg-white text-black');
        
        setTimeout(() => {
            $(this).html(originalBtn).removeClass('bg-white text-black');
        }, 2000);

        if(typeof notify === 'function') {
            notify('success', 'Referral link copied!');
        }
    });
</script>
@endpush