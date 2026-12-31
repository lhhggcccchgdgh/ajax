@php $fbrContent = getContent('fbr.content', true); @endphp

<div class="mb-4 pink-box p-4">
    <div class="flex items-center gap-3 mb-3">
        <div class="w-9 h-9 rounded-2xl flex items-center justify-center shrink-0"
             style="background: linear-gradient(135deg,#f59e0b,#ef4444); box-shadow: 0 4px 12px rgba(245,158,11,0.3);">
            <i class="fas fa-layer-group text-white text-sm"></i>
        </div>
        <div>
            <h2 class="text-gray-800 font-black text-sm leading-tight">
                {{ __(@$fbrContent->data_values->heading ?? 'Package Plan') }}
            </h2>
            <p class="text-gray-400 text-[10px] font-semibold uppercase tracking-wider">@lang('How it works')</p>
        </div>
    </div>

    @if(!empty(@$fbrContent->data_values->description))
    <p class="text-gray-600 text-xs leading-relaxed mb-3">
        {{ __($fbrContent->data_values->description) }}
    </p>
    @endif

    @if(!empty(@$fbrContent->data_values->image))
    <div class="rounded-[16px] overflow-hidden border border-pink-100 shadow-sm">
        <img class="w-full object-cover"
             src="{{ getImage('assets/images/frontend/fbr/' . $fbrContent->data_values->image, '800x400') }}"
             alt="Plan Info">
    </div>
    @endif
</div>
