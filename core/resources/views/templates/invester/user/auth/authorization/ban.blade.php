@extends($activeTemplate . 'layouts.master')
@section('content')
<div class="flex flex-col items-center justify-center min-h-[60vh] py-8">
    {{-- Main Banned Card --}}
    <div class="glass-header p-8 w-full max-w-sm text-center shadow-2xl shadow-red-200/50 border-red-100 ring-2 ring-red-50/50">
        {{-- Animated Icon Container --}}
        <div class="relative w-24 h-24 mx-auto mb-6">
            <div class="absolute inset-0 bg-red-500 rounded-full opacity-20 animate-ping"></div>
            <div class="relative z-10 w-full h-full bg-gradient-to-br from-red-500 to-pink-600 rounded-full shadow-lg shadow-red-200 flex items-center justify-center border-4 border-white">
                <i class="las la-user-slash text-4xl text-white"></i>
            </div>
        </div>

        {{-- Header Text --}}
        <h1 class="text-2xl font-black text-gray-800 tracking-tight mb-2 uppercase italic">
            Account <span class="text-red-500">Banned</span>
        </h1>
        
        <div class="h-1 w-12 bg-red-500 mx-auto rounded-full mb-6"></div>

        <p class="text-gray-500 font-medium leading-relaxed mb-6">
            @lang('Your account has been restricted by the administrator. Access to the platform features is currently disabled.')
        </p>

        {{-- Ban Reason Box --}}
        @if($user->ban_reason)
        <div class="bg-red-50 border border-red-100 rounded-2xl p-4 mb-8">
            <h4 class="text-[10px] font-black text-red-400 uppercase tracking-widest mb-1">Reason for Ban</h4>
            <p class="text-red-600 font-bold text-sm italic italic">
                "{{ $user->ban_reason }}"
            </p>
        </div>
        @else
        <div class="bg-gray-50 border border-gray-100 rounded-2xl p-4 mb-8">
            <p class="text-gray-400 font-bold text-sm italic">
                @lang('No specific reason mentioned.')
            </p>
        </div>
        @endif

        {{-- Contact Divider --}}
        <div class="flex items-center gap-3 mb-6">
            <div class="h-[1px] flex-1 bg-gray-200"></div>
            <span class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Help Center</span>
            <div class="h-[1px] flex-1 bg-gray-200"></div>
        </div>

        {{-- Contact Links --}}
        @php
            $dashboardLinks = getContent('links.content', true);
            $links = [
                ['url' => $dashboardLinks->data_values->whatsapp ?? '#', 'label' => 'WhatsApp', 'icon' => 'lab la-whatsapp', 'color' => 'bg-green-500'],
                ['url' => $dashboardLinks->data_values->telegram ?? '#', 'label' => 'Telegram', 'icon' => 'lab la-telegram', 'color' => 'bg-blue-500'],
                ['url' => $dashboardLinks->data_values->youtube ?? '#', 'label' => 'YouTube', 'icon' => 'lab la-youtube', 'color' => 'bg-red-600'],
            ];
        @endphp

        <div class="grid grid-cols-3 gap-3">
            @foreach($links as $link)
                @if($link['url'] != '#')
                <a href="{{ $link['url'] }}" target="_blank" class="group flex flex-col items-center">
                    <div class="w-12 h-12 {{ $link['color'] }} rounded-2xl flex items-center justify-center text-white text-2xl shadow-lg group-hover:scale-110 transition-transform duration-300">
                        <i class="{{ $link['icon'] }}"></i>
                    </div>
                    <span class="text-[10px] font-bold text-gray-600 mt-2 truncate w-full">{{ $link['label'] }}</span>
                </a>
                @endif
            @endforeach
        </div>
    </div>

    {{-- Support Footer --}}
    <div class="mt-8 text-center px-6">
        <p class="text-gray-400 text-[11px] font-medium leading-relaxed italic">
            @lang('If you believe this is a mistake, please reach out to our support team via the channels above.')
        </p>
    </div>
</div>
@endsection

@push('style')
<style>
    body { background: #fff5f8 !important; }
    #appBottomNav { display: none !important; } /* Hide bottom nav for banned users */
</style>
@endpush
