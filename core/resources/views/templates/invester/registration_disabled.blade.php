@php
    $registrationDisabled = getContent('register_disable.content', true);
@endphp

@extends($activeTemplate . 'layouts.master')

@section('content')
    <div class="relative overflow-hidden pt-8 pb-12">
        <!-- Background Elements (Specific to this container since it is inside master) -->
        <div class="absolute -top-10 -left-10 w-40 h-40 bg-[#e91e63]/20 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute -bottom-10 -right-10 w-40 h-40 bg-[#5b28ff]/20 rounded-full blur-3xl pointer-events-none"></div>
        
        <div class="flex flex-col items-center justify-center text-center px-2">
            <!-- Illustration Area -->
            <div class="relative mb-8 group">
                <div class="absolute inset-0 bg-gradient-to-r from-[#e91e63] to-[#5b28ff] rounded-full blur-2xl opacity-20 group-hover:opacity-40 transition-all duration-500"></div>
                
                @if(@$registrationDisabled->data_values->image)
                    <img class="relative w-48 h-48 object-contain floating-img" src="{{ frontendImage('register_disable', @$registrationDisabled->data_values->image, '280x280') }}" alt="@lang('image')">
                @else
                    <!-- Fallback Premium SVG Icon if no image -->
                    <div class="relative w-48 h-48 flex items-center justify-center bg-white/10 backdrop-blur-md rounded-full border border-white/20 floating-img">
                        <svg class="w-24 h-24 text-[#e91e63]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                        </svg>
                    </div>
                @endif
            </div>

            <!-- Content Area -->
            <div class="glass-card-refined p-8 rounded-[40px] border border-white/10 shadow-2xl w-full">
                <h2 class="text-2xl font-bold text-gray-800 mb-4 tracking-tight leading-tight">
                    {{ __(@$registrationDisabled->data_values->heading) }}
                </h2>
                
                <p class="text-gray-500 text-base leading-relaxed mb-8 px-4">
                    {{ __(@$registrationDisabled->data_values->subheading) }}
                </p>
                
                <div class="flex flex-col gap-4">
                    <!-- Primary Action -->
                    <a href="{{ @$registrationDisabled->data_values->button_url }}" class="premium-solid-btn py-4 px-8 rounded-full text-white font-semibold text-lg hover:shadow-[0_8px_25px_rgba(233,30,99,0.4)] transform hover:-translate-y-1 transition-all duration-300">
                        {{ __(@$registrationDisabled->data_values->button_name) }}
                    </a>
                    
                    <!-- Secondary Action -->
                    <a href="{{ route('home') }}" class="text-[#e91e63] font-medium hover:underline flex items-center justify-center gap-2">
                        <i class="las la-arrow-left"></i> @lang('Go Back to Home')
                    </a>
                </div>

                <!-- Footer Decoration -->
                <div class="flex justify-center gap-2 mt-8 opacity-30">
                    <span class="w-1.5 h-1.5 rounded-full bg-gradient-to-r from-[#e91e63] to-[#5b28ff]"></span>
                    <span class="w-10 h-1.5 rounded-full bg-gradient-to-r from-[#e91e63] to-[#5b28ff]"></span>
                    <span class="w-1.5 h-1.5 rounded-full bg-gradient-to-r from-[#e91e63] to-[#5b28ff]"></span>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('style')
    <style>
        .glass-card-refined {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.1);
        }

        .premium-solid-btn {
            background: linear-gradient(135deg, #e91e63 0%, #ff5274 100%);
        }

        .floating-img {
            animation: float-refined 6s ease-in-out infinite;
        }

        @keyframes float-refined {
            0%, 100% { transform: translateY(0) rotate(0deg); }
            50% { transform: translateY(-15px) rotate(2deg); }
        }

        /* Override master layout's body background for continuity */
        body {
            background-color: #fffbfe !important;
        }

        #appCapsule {
            overflow: visible !important;
        }
    </style>
@endpush
