@php $tutorialContent = getContent('tutorial.content', true); @endphp

<div class="mb-4 pink-box p-4">
    <div class="flex items-center gap-3 mb-3">
        <div class="w-9 h-9 rounded-2xl flex items-center justify-center shrink-0"
             style="background: linear-gradient(135deg,#FF5ACD,#a855f7); box-shadow: 0 4px 12px rgba(255,90,205,0.3);">
            <i class="fab fa-youtube text-white text-sm"></i>
        </div>
        <div>
            <h2 class="text-gray-800 font-black text-sm leading-tight">
                {{ __(@$tutorialContent->data_values->heading ?? 'Watch & Learn') }}
            </h2>
            <p class="text-gray-400 text-[10px] font-semibold uppercase tracking-wider">@lang('Official Tutorial')</p>
        </div>
    </div>
    <div class="rounded-[16px] overflow-hidden border border-pink-100 shadow-sm" style="padding-bottom:56.25%; height:0; position:relative;">
        <iframe style="position:absolute;top:0;left:0;width:100%;height:100%;"
            src="{{ @$tutorialContent->data_values->youtube_link ?? 'https://www.youtube.com/embed/wM-SvtYcyZo?autoplay=1&mute=1&rel=0&showinfo=0' }}"
            frameborder="0" allow="autoplay; encrypted-media; fullscreen; picture-in-picture" allowfullscreen>
        </iframe>
    </div>
</div>
