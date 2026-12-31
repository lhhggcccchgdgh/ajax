@extends($activeTemplate . 'layouts.master')
@section('content')

<style>
    /* Hide ALL master layout elements */
    header, 
    #appBottomNav, 
    .floating-footer,
    .glass-header { 
        display: none !important; 
    }
    
    /* Reset master layout constraints */
    #appCapsule {
        padding: 0 !important;
        margin: 0 !important;
        max-width: none !important;
        width: 100% !important;
    }
    
    body {
        background: #0f172a !important; 
        overflow: hidden !important; 
        padding: 0 !important;
    }
    
    main {
        padding: 0 !important;
    }
</style>

<div class="h-screen w-screen flex flex-col bg-gray-50 fixed inset-0 z-[9999]">

    {{-- Timer Bar --}}
    <div class="z-50 px-4 py-3 flex items-center justify-between shrink-0"
         style="background: rgba(255,255,255,0.97); border-bottom: 2px solid #fce7f3; box-shadow: 0 4px 20px rgba(255,60,172,0.1);">

        <div class="flex items-center gap-3">
            {{-- Circular Timer --}}
            <div class="relative w-12 h-12 flex items-center justify-center">
                <svg class="w-full h-full transform -rotate-90">
                    <circle cx="24" cy="24" r="20" stroke="#fce7f3" stroke-width="3" fill="transparent"/>
                    <circle id="progress-ring" cx="24" cy="24" r="20"
                        stroke="#ec4899" stroke-width="3" fill="transparent"
                        stroke-dasharray="125.6" stroke-dashoffset="0"
                        class="transition-all duration-1000 ease-linear"/>
                </svg>
                <div class="absolute inset-0 flex items-center justify-center">
                    <span id="counter" class="text-sm font-black text-gray-800">{{ $ad->duration }}</span>
                </div>
            </div>

            <div>
                <h4 class="font-black text-gray-800 text-sm">@lang('Viewing Ad')</h4>
                <p class="text-pink-500 text-[10px] font-bold animate-pulse flex items-center gap-1">
                    <i class="fas fa-clock"></i> @lang('Please wait...')
                </p>
            </div>
        </div>

        <div id="action-area">
            <span id="loader-badge"
                class="bg-pink-50 border border-pink-100 text-pink-400 px-4 py-1.5 rounded-xl text-xs font-black flex items-center gap-2">
                <i class="fas fa-spinner fa-spin text-pink-500"></i> @lang('Loading...')
            </span>

            <form id="confirmForm" action="{{ route('user.ptc.confirm', $ad->id) }}" method="POST" class="hidden">
                @csrf
                <button type="submit"
                    class="pink-gradient text-white px-6 py-2 rounded-xl font-black text-sm shadow-lg shadow-pink-200 active:scale-95 transition-all flex items-center gap-2">
                    <i class="fas fa-check-circle"></i> @lang('Claim Reward')
                </button>
            </form>
        </div>
    </div>

    {{-- Ad Content --}}
    <div class="flex-1 w-full relative overflow-hidden bg-gray-50">
        @if($ad->ad_type == 1)
            {{-- Website / Iframe --}}
            <iframe src="{{ $ad->url }}" class="w-full h-full border-0"></iframe>

        @elseif($ad->ad_type == 2)
            {{-- Video --}}
            <div class="w-full h-full flex items-center justify-center bg-black">
                @php
                    $url = $ad->url;
                    if(strpos($url, 'youtube.com') !== false || strpos($url, 'youtu.be') !== false){
                        $url = str_replace('watch?v=', 'embed/', $url);
                    }
                @endphp
                <iframe class="w-full h-full max-w-4xl max-h-[80vh] rounded-2xl shadow-2xl"
                    src="{{ $url }}?autoplay=1&mute=1"
                    frameborder="0"
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                    allowfullscreen></iframe>
            </div>

        @elseif($ad->ad_type == 3)
            {{-- Image --}}
            <div class="w-full h-full flex items-center justify-center bg-pink-50 p-4">
                <div class="relative">
                    <div class="absolute -inset-1 pink-gradient rounded-2xl blur opacity-20"></div>
                    <img src="{{ getImage(getFilePath('ptc') . '/' . $ad->image) }}"
                        class="relative max-w-full max-h-[85vh] object-contain rounded-xl shadow-2xl border border-pink-100"
                        alt="Ad">
                </div>
            </div>
        @endif
    </div>
</div>

@endsection

@push('script')
<script>
    (function($){
        "use strict";
        let duration = {{ $ad->duration }};
        let counter = duration;

        const circle = document.getElementById('progress-ring');
        const circumference = 2 * Math.PI * 20; // r=20 → ~125.6

        circle.style.strokeDasharray = `${circumference} ${circumference}`;
        circle.style.strokeDashoffset = 0;

        function setProgress(percent) {
            const offset = (percent / 100) * circumference;
            circle.style.strokeDashoffset = offset;
        }

        let timer = setInterval(function(){
            counter--;
            $('#counter').text(counter);

            let percentObj = ((duration - counter) / duration) * 100;
            const offset = (percentObj / 100) * circumference;
            circle.style.strokeDashoffset = offset;

            if(counter <= 0){
                clearInterval(timer);
                $('#counter').html('<i class="fas fa-check text-green-500"></i>');
                circle.setAttribute('stroke', '#22c55e');
                circle.style.strokeDashoffset = 0;

                $('#loader-badge').addClass('hidden');
                $('#confirmForm').removeClass('hidden');
                $('#confirmForm button').addClass('animate-bounce');
                notify('success', 'You can now claim your reward!');
            }
        }, 1000);
    })(jQuery);
</script>
@endpush
