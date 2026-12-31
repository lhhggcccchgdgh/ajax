@extends($activeTemplate . 'layouts.master')
@section('content')

    <div class="px-1 mt-4 mb-20">
        {{-- Header Section --}}
        <div class="flex items-center justify-between mb-8 px-1">
            <a href="{{ route('user.home') }}" class="w-10 h-10 pink-gradient rounded-xl flex items-center justify-center shadow-lg shadow-pink-200">
                <i class="fas fa-arrow-left text-white text-xs"></i>
            </a>
            <div class="text-center">
                <h1 class="text-xl font-black text-gray-800 uppercase tracking-tight font-orbitron">
                    Important <span class="text-pink-600">Links</span>
                </h1>
                <p class="text-gray-400 text-[9px] font-bold uppercase tracking-widest leading-none mt-1">@lang('Resources • Support • Channels')</p>
            </div>
            <div class="w-10 h-10"></div> {{-- Spacer --}}
        </div>

        @php
            $links = getContent('links.element', false, null, true);
        @endphp

        <div class="grid grid-cols-1 gap-4">
            {{-- Default Support Link --}}
            <a href="{{ route('ticket.index') }}" class="pink-box p-4 flex items-center gap-4 group">
                <div class="w-14 h-14 shrink-0 rounded-2xl bg-blue-100 flex items-center justify-center border border-blue-200 group-hover:bg-blue-200 transition-colors">
                    <img src="https://cdn3d.iconscout.com/3d/premium/thumb/support-3d-icon-png-download-7838090.png" class="w-10 h-10 object-contain drop-shadow-sm transform group-hover:scale-110 transition-transform" alt="Support">
                </div>
                <div class="flex-1 min-w-0">
                    <h5 class="text-sm font-black text-gray-800 uppercase font-orbitron group-hover:text-pink-600 transition-colors">
                        @lang('Help & Support')
                    </h5>
                    <p class="text-[10px] text-gray-400 font-bold uppercase tracking-wider">@lang('Contact our 24/7 team')</p>
                </div>
                <div class="w-8 h-8 rounded-full bg-pink-50 flex items-center justify-center text-pink-500 border border-pink-100 group-hover:pink-gradient group-hover:text-white transition-all">
                    <i class="fas fa-headset text-sm"></i>
                </div>
            </a>

            @forelse($links as $link)
                <a href="{{ $link->data_values->url }}" target="_blank" class="pink-box p-4 flex items-center gap-4 group">
                    <div class="w-14 h-14 shrink-0 rounded-2xl bg-pink-50 flex items-center justify-center border border-pink-100 group-hover:bg-pink-100 transition-colors">
                        @if(@$link->data_values->image)
                            <img src="{{ getImage('assets/images/frontend/links/' . @$link->data_values->image, '65x65') }}" class="w-10 h-10 object-contain drop-shadow-sm transform group-hover:scale-110 transition-transform" alt="{{ @$link->data_values->name }}">
                        @else
                            <i class="fas fa-link text-pink-500 text-xl"></i>
                        @endif
                    </div>
                    <div class="flex-1 min-w-0">
                        <h5 class="text-sm font-black text-gray-800 uppercase font-orbitron group-hover:text-pink-600 transition-colors">
                            {{ __(@$link->data_values->name) }}
                        </h5>
                        <p class="text-[10px] text-gray-400 font-bold uppercase tracking-wider">@lang('Official Resource')</p>
                    </div>
                    <div class="w-8 h-8 rounded-full bg-pink-50 flex items-center justify-center text-pink-500 border border-pink-100 group-hover:pink-gradient group-hover:text-white transition-all">
                        <i class="fas fa-external-link-alt text-xs"></i>
                    </div>
                </a>
            @empty
                <div class="pink-box p-12 text-center bg-white/50 border-dashed border-2 border-pink-100">
                    <div class="w-20 h-20 mx-auto mb-4 bg-pink-50 rounded-full flex items-center justify-center border border-pink-100">
                        <i class="fas fa-folder-open text-3xl text-pink-200"></i>
                    </div>
                    <h3 class="text-sm font-black text-gray-800 uppercase font-orbitron mb-1">@lang('No Links Found')</h3>
                    <p class="text-[10px] text-gray-400 font-bold uppercase">@lang('Links will appear here once added')</p>
                </div>
            @endforelse
        </div>
    </div>

@endsection

@push('style')
<style>
    .pink-gradient { background: linear-gradient(135deg, #FF3CAC 0%, #fbda61 100%); }
    .pink-box { background: #fff; border: 1px solid #ffe4ed; border-radius: 24px; transition: all 0.3s ease; box-shadow: 0 4px 6px -1px rgba(255, 60, 172, 0.05); }
    .pink-box:hover { border-color: #ff5acd; background: #fffcfd; transform: translateY(-3px); box-shadow: 0 10px 20px -5px rgba(255, 60, 172, 0.15); }
</style>
@endpush
