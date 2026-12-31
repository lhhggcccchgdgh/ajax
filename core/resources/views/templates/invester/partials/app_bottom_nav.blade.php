<div id="appBottomNav" class="fixed floating-footer h-16 flex justify-around items-center px-4 z-[1000] max-w-md mx-auto"
     style="bottom:15px; left:15px; right:15px; transition: transform 0.3s ease, opacity 0.3s ease;">

    {{-- Home --}}
    @php
        $homeRoute  = auth()->check() ? route('user.home') : route('home');
        $homeActive = request()->routeIs('user.home') || request()->routeIs('home');
    @endphp
    <a href="{{ $homeRoute }}" class="flex flex-col items-center {{ $homeActive ? 'text-pink-500' : 'text-gray-500' }}">
        <i class="fas fa-home text-xl"></i>
        <span class="text-[8px] font-black mt-1 uppercase">@lang('Home')</span>
    </a>

    {{-- Plans --}}
    <a href="{{ route('plan') }}" class="flex flex-col items-center {{ request()->routeIs('plan') ? 'text-pink-500' : 'text-gray-500' }}">
        <i class="fas fa-layer-group text-xl"></i>
        <span class="text-[8px] font-black mt-1 uppercase">@lang('Plans')</span>
    </a>

    @if(auth()->check())
    {{-- Team --}}
    <a href="{{ route('user.referrals') }}" class="flex flex-col items-center {{ request()->routeIs('user.referrals') ? 'text-pink-500' : 'text-gray-500' }}">
        <i class="fas fa-user-friends text-xl"></i>
        <span class="text-[8px] font-black mt-1 uppercase">@lang('Team')</span>
    </a>

    {{-- Stats --}}
    <a href="{{ route('user.transactions') }}" class="flex flex-col items-center {{ request()->routeIs('user.transactions') ? 'text-pink-500' : 'text-gray-500' }}">
        <i class="fas fa-chart-bar text-xl"></i>
        <span class="text-[8px] font-black mt-1 uppercase">@lang('Stats')</span>
    </a>
    @else
    {{-- Login --}}
    <a href="{{ route('user.login') }}" class="flex flex-col items-center {{ request()->routeIs('user.login') ? 'text-pink-500' : 'text-gray-500' }}">
        <i class="fas fa-sign-in-alt text-xl"></i>
        <span class="text-[8px] font-black mt-1 uppercase">@lang('Login')</span>
    </a>

    {{-- Register --}}
    <a href="{{ route('user.register') }}" class="flex flex-col items-center {{ request()->routeIs('user.register') ? 'text-pink-500' : 'text-gray-500' }}">
        <i class="fas fa-user-plus text-xl"></i>
        <span class="text-[8px] font-black mt-1 uppercase">@lang('Join')</span>
    </a>
    @endif

</div>
