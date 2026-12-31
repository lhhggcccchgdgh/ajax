@extends($activeTemplate . 'layouts.master2', ['pageTitle' => trans('Investment Log')])
@section('content')

{{-- Header --}}
<div class="mb-5">
    <h1 class="text-xl font-black text-gray-800 uppercase tracking-tight">
        <i class="fas fa-bolt text-green-500 mr-1"></i> Investment Log
    </h1>
    <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">My investment history</p>
</div>

{{-- Nav Tabs --}}
<div class="pink-box p-3 mb-5">
    <div class="grid grid-cols-3 gap-2">
        <a class="nav-pill text-center {{ request()->routeIs('user.deposit.history') ? 'pink-gradient text-white' : '' }}" href="{{ route('user.deposit.history') }}">@lang('Deposit')</a>
        <a class="nav-pill text-center {{ request()->routeIs('user.withdraw.history') ? 'pink-gradient text-white' : '' }}" href="{{ route('user.withdraw.history') }}">@lang('Withdraw')</a>
        <a class="nav-pill text-center {{ request()->routeIs('user.invest.log') ? 'pink-gradient text-white' : '' }}" href="{{ route('user.invest.log') }}">@lang('Invest')</a>
        <a class="nav-pill text-center {{ request()->routeIs('user.transactions') ? 'pink-gradient text-white' : '' }}" href="{{ route('user.transactions') }}">@lang('Wallet')</a>
        <a class="nav-pill text-center {{ request()->routeIs('user.commissions') ? 'pink-gradient text-white' : '' }}" href="{{ route('user.commissions') }}">@lang('Commis.')</a>
        <a class="nav-pill text-center {{ request()->routeIs('user.mining.log') ? 'pink-gradient text-white' : '' }}" href="{{ route('user.mining.log') }}">@lang('Rig Log')</a>
    </div>
</div>

{{-- Items --}}
<div class="space-y-3 mb-6">
    @forelse($invests as $invest)
    <div class="bg-white border border-pink-100 rounded-[22px] px-4 py-3 flex items-center gap-4 shadow-sm shadow-pink-50 relative overflow-hidden">
        <div class="absolute top-0 right-0 px-3 py-1 rounded-bl-2xl text-[9px] font-black uppercase
            {{ $invest->status == 1 ? 'bg-green-50 text-green-600' : 'bg-gray-100 text-gray-500' }}">
            {{ $invest->status == 1 ? __('Running') : __('Completed') }}
        </div>
        <div class="w-12 h-12 shrink-0 rounded-2xl bg-green-100 flex items-center justify-center">
            <i class="fas fa-microchip text-green-500 text-lg"></i>
        </div>
        <div class="flex-1 min-w-0">
            <p class="font-black text-gray-800 text-sm truncate">{{ __($invest->plan->name) }}</p>
            <div class="flex gap-3 mt-0.5">
                <p class="text-[10px] font-bold text-gray-500">Inv: <span class="text-gray-800 font-black">{{ showAmount($invest->amount) }}</span></p>
                <p class="text-[10px] font-bold text-green-500">Earn: <span class="font-black">{{ showAmount($invest->interest) }}</span></p>
            </div>
            <p class="text-[9px] text-gray-400 mt-0.5">{{ showDateTime($invest->created_at, 'd M Y') }} &bull; {{ diffForHumans($invest->created_at) }}</p>
        </div>
    </div>
    @empty
    <div class="text-center py-10 bg-white border border-pink-100 rounded-[24px]">
        <div class="w-14 h-14 bg-pink-50 rounded-full flex items-center justify-center mx-auto mb-3">
            <i class="fas fa-inbox text-pink-300 text-2xl"></i>
        </div>
        <p class="font-black text-gray-600">@lang('No Investments Found')</p>
    </div>
    @endforelse

    @if($invests->hasPages())
    <div class="mt-4">{{ paginateLinks($invests) }}</div>
    @endif
</div>

@push('style')
<style>
    .nav-pill { border-radius: 20px; font-size: 10px; font-weight: 800; padding: 6px 12px; text-transform: uppercase; letter-spacing: 0.05em; transition: all 0.2s; }
    .nav-pill:not(.text-white) { background: white; border: 1.5px solid #ffe4ed; color: #9ca3af; }
</style>
@endpush
@endsection
