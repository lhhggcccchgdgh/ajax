@php $banners = getContent('banner.element'); @endphp

<div class="relative mt-3 mb-5">
    <div class="swiper swiper-banner rounded-[24px] overflow-hidden shadow-lg" style="box-shadow: 0 8px 28px rgba(236,72,153,0.2);">
        <div class="swiper-wrapper">
            @if($banners->count())
                @foreach($banners as $banner)
                <div class="swiper-slide relative">
                    <img class="w-full object-cover" style="max-height:210px; object-position:center;"
                         src="{{ getImage('assets/images/frontend/banner/' . @$banner->data_values->image, '1080x720') }}" alt="Banner">
                </div>
                @endforeach
            @else
                <div class="swiper-slide">
                    <div style="height:180px; background: linear-gradient(135deg,#FF5ACD,#fbda61);" class="flex items-center justify-center rounded-[24px]">
                        <span class="text-white text-2xl font-black opacity-60">{{ gs('site_name') }}</span>
                    </div>
                </div>
            @endif
        </div>
        <div class="swiper-pagination" style="--swiper-pagination-color:#FF5ACD; --swiper-pagination-bullet-inactive-color:rgba(255,255,255,0.5);"></div>
    </div>
</div>
