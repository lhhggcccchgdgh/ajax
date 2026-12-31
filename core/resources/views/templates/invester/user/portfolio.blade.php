@extends($activeTemplate . 'layouts.master')
@section('content')

{{-- Header --}}
<div class="flex items-center justify-between mb-5">
    <div>
        <h1 class="text-xl font-black text-gray-800 uppercase tracking-tight">
            <i class="fas fa-chart-pie text-pink-500 mr-1"></i> Portfolio
        </h1>
        <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Your Investment Overview</p>
    </div>
    <button id="downloadBtn"
        class="pink-gradient text-white px-4 py-2 rounded-2xl text-xs font-black uppercase shadow-md shadow-pink-200 flex items-center gap-2 active:scale-95 transition-all">
        <i class="fas fa-download"></i>
        <span>Save</span>
    </button>
</div>

{{-- Portfolio Card (captured area) --}}
<div id="portfolio-capture-area">
    <div id="portfolio-frame" class="bg-white border-2 border-pink-100 rounded-[28px] overflow-hidden shadow-sm shadow-pink-50 relative">

        {{-- Watermark --}}
        <div class="absolute bottom-5 right-5 text-[1.5rem] font-black text-pink-50 pointer-events-none select-none z-0">
            {{ gs('site_name') }}
        </div>

        {{-- User Header --}}
        <div class="pink-gradient p-5 relative overflow-hidden">
            <div class="absolute -top-8 -right-8 w-32 h-32 bg-white/10 rounded-full blur-2xl"></div>
            <div class="relative z-10 flex items-center gap-4">
                <div class="relative shrink-0">
                    <div class="w-16 h-16 rounded-full bg-white/20 border-2 border-white/40 flex items-center justify-center backdrop-blur-md">
                        <i class="fas fa-user text-3xl text-white"></i>
                    </div>
                    {{-- VIP / Status Badge --}}
                    <div class="absolute -bottom-1 -right-1 bg-white rounded-full p-0.5 shadow">
                        @if($user->vip_id && $user->vip_expiry > now())
                        <div class="w-5 h-5 rounded-full bg-gradient-to-br from-yellow-400 to-yellow-600 flex items-center justify-center">
                            <i class="fas fa-crown text-white text-[8px]"></i>
                        </div>
                        @else
                        <div class="w-5 h-5 rounded-full bg-pink-100 flex items-center justify-center">
                            <i class="fas fa-user text-pink-400 text-[8px]"></i>
                        </div>
                        @endif
                    </div>
                </div>
                <div>
                    <h2 class="text-xl font-black text-white">{{ $user->username }}</h2>
                    <p class="text-[11px] text-white/70 flex items-center gap-1 mt-0.5">
                        <i class="fas fa-calendar-alt"></i> Since {{ showDateTime($user->created_at, 'M Y') }}
                    </p>
                </div>
            </div>
        </div>

        <div class="p-4 relative z-10 space-y-4">

            {{-- Total Balance --}}
            <div class="pink-gradient balance-card p-5 text-white relative overflow-hidden">
                <div class="absolute -top-6 -right-6 w-24 h-24 bg-white/10 rounded-full blur-xl"></div>
                <div class="relative z-10 flex justify-between items-center">
                    <div>
                        <p class="text-[10px] font-bold opacity-70 uppercase tracking-[2px] mb-1">Total Balance</p>
                        <h1 class="text-3xl font-black tracking-tight">
                            {{ showAmount($user->interest_wallet + $user->deposit_wallet, 2, true, false, false) }}
                            <span class="text-base opacity-70">{{ gs('cur_text') }}</span>
                        </h1>
                    </div>
                    <div class="w-12 h-12 bg-white/20 rounded-2xl flex items-center justify-center backdrop-blur-md border border-white/30">
                        <i class="fas fa-wallet text-2xl text-white"></i>
                    </div>
                </div>
            </div>

            {{-- Stats Grid --}}
            <div class="grid grid-cols-2 gap-3">

                {{-- Total Deposit --}}
                <div class="bg-blue-50 border border-blue-100 rounded-2xl p-4">
                    <div class="flex items-center gap-2 mb-2">
                        <div class="w-8 h-8 rounded-xl bg-blue-100 flex items-center justify-center shrink-0">
                            <i class="fas fa-arrow-down text-blue-500 text-sm"></i>
                        </div>
                        <span class="text-[10px] font-black text-gray-400 uppercase">Total Deposit</span>
                    </div>
                    <p class="text-lg font-black text-blue-600">
                        {{ showAmount($totalDeposit, 2, true, false, false) }}
                        <span class="text-xs text-gray-400">{{ gs('cur_text') }}</span>
                    </p>
                </div>

                {{-- Total Withdraw --}}
                <div class="bg-red-50 border border-red-100 rounded-2xl p-4">
                    <div class="flex items-center gap-2 mb-2">
                        <div class="w-8 h-8 rounded-xl bg-red-100 flex items-center justify-center shrink-0">
                            <i class="fas fa-arrow-up text-red-500 text-sm"></i>
                        </div>
                        <span class="text-[10px] font-black text-gray-400 uppercase">Total Withdraw</span>
                    </div>
                    <p class="text-lg font-black text-red-500">
                        {{ showAmount($totalWithdraw, 2, true, false, false) }}
                        <span class="text-xs text-gray-400">{{ gs('cur_text') }}</span>
                    </p>
                </div>

                {{-- Total Invest --}}
                <div class="bg-purple-50 border border-purple-100 rounded-2xl p-4">
                    <div class="flex items-center gap-2 mb-2">
                        <div class="w-8 h-8 rounded-xl bg-purple-100 flex items-center justify-center shrink-0">
                            <i class="fas fa-briefcase text-purple-500 text-sm"></i>
                        </div>
                        <span class="text-[10px] font-black text-gray-400 uppercase">Total Invest</span>
                    </div>
                    <p class="text-lg font-black text-purple-600">
                        {{ showAmount($totalInvest, 2, true, false, false) }}
                        <span class="text-xs text-gray-400">{{ gs('cur_text') }}</span>
                    </p>
                </div>

                {{-- Total Commission --}}
                <div class="bg-orange-50 border border-orange-100 rounded-2xl p-4">
                    <div class="flex items-center gap-2 mb-2">
                        <div class="w-8 h-8 rounded-xl bg-orange-100 flex items-center justify-center shrink-0">
                            <i class="fas fa-coins text-orange-500 text-sm"></i>
                        </div>
                        <span class="text-[10px] font-black text-gray-400 uppercase">Commission</span>
                    </div>
                    <p class="text-lg font-black text-orange-500">
                        {{ showAmount($totalCommission, 2, true, false, false) }}
                        <span class="text-xs text-gray-400">{{ gs('cur_text') }}</span>
                    </p>
                </div>

                {{-- Net Earnings (full width) --}}
                <div class="col-span-2 bg-green-50 border border-green-100 rounded-2xl p-4">
                    <div class="flex items-center justify-between mb-2">
                        <div class="flex items-center gap-2">
                            <div class="w-8 h-8 rounded-xl bg-green-100 flex items-center justify-center shrink-0">
                                <i class="fas fa-chart-line text-green-500 text-sm"></i>
                            </div>
                            <span class="text-[10px] font-black text-gray-400 uppercase">Net Earnings</span>
                        </div>
                        <span class="text-[9px] font-black text-green-600 bg-green-100 px-2 py-0.5 rounded-full uppercase">Profit</span>
                    </div>
                    <div class="flex justify-between items-end">
                        <p class="text-2xl font-black text-green-600">
                            {{ showAmount($totalEarnings, 2, true, false, false) }}
                            <span class="text-sm text-gray-400">{{ gs('cur_text') }}</span>
                        </p>
                        <p class="text-[9px] font-bold text-gray-400">Includes Commission</p>
                    </div>
                </div>
            </div>

            {{-- Footer --}}
            <div class="flex justify-between items-center text-[10px] text-gray-400 border-t border-pink-50 pt-3">
                <p>Generated on {{ now()->format('d M, Y') }}</p>
                <p class="flex items-center gap-1">
                    <i class="fas fa-shield-alt text-pink-400"></i> Verified Investor
                </p>
            </div>
        </div>
    </div>
</div>

@endsection

@push('script')
<script src="https://html2canvas.hertzen.com/dist/html2canvas.min.js"></script>
<script>
    document.getElementById('downloadBtn').addEventListener('click', function() {
        const btn = this;
        const icon = btn.querySelector('i');
        const text = btn.querySelector('span');

        btn.disabled = true;
        icon.className = 'fas fa-spinner fa-spin';
        text.innerText = 'Capturing...';

        const element = document.getElementById('portfolio-frame');

        html2canvas(element, {
            scale: 2,
            backgroundColor: null,
            useCORS: true,
            logging: false
        }).then(canvas => {
            const link = document.createElement('a');
            link.download = '{{ $user->username }}_portfolio.png';
            link.href = canvas.toDataURL('image/png');
            link.click();

            btn.disabled = false;
            icon.className = 'fas fa-download';
            text.innerText = 'Save';

            if(typeof notify === 'function') notify('success', 'Portfolio saved successfully!');
        }).catch(err => {
            console.error('Capture failed:', err);
            btn.disabled = false;
            icon.className = 'fas fa-exclamation-circle';
            text.innerText = 'Error';
            if(typeof notify === 'function') notify('error', 'Failed to save portfolio image.');
        });
    });
</script>
@endpush
