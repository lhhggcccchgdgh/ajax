@extends($activeTemplate . 'layouts.master')
@section('content')

{{-- Header --}}
<div class="mb-5">
    <h1 class="text-xl font-black text-gray-800 uppercase tracking-tight">
        <i class="fas fa-bullhorn text-pink-500 mr-1"></i> {{ __($pageTitle) }}
    </h1>
    <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">
        @lang('Use these banners to grow your referrals')
    </p>
</div>

{{-- Banner Cards --}}
<div class="grid gap-5 mb-8">
    @foreach($banners as $banner)
    @php
        $referralParam = gs('referral_parameter') ?? 'reference';
        $string = '<a href="'.route('home').'?'.$referralParam.'='.base64_encode(auth()->user()->username).'" target="_blank"> <img src="'.getImage(fileManager()->promotions()->path.  '/'. @$banner->banner) .'" alt="image"/></a>';
    @endphp

    <div class="bg-white border border-pink-100 rounded-[24px] overflow-hidden shadow-sm shadow-pink-50">

        {{-- Banner Preview --}}
        <div class="p-3 bg-pink-50 border-b border-pink-100">
            <img src="{{ getImage(fileManager()->promotions()->path . '/' . @$banner->banner) }}"
                 alt="Promo Banner" class="w-full rounded-xl object-cover">
        </div>

        {{-- Code Box --}}
        <div class="p-4">
            <label class="text-[11px] font-black text-gray-500 uppercase tracking-wider mb-2 block">
                <i class="fas fa-code text-pink-400 mr-1"></i> @lang('HTML Embed Code')
            </label>
            <div class="relative referral-form" id="refForm{{ $banner->id }}">
                <textarea id="reflink{{ $banner->id }}"
                    class="refCode w-full bg-pink-50 border-2 border-pink-100 rounded-2xl px-4 py-3 text-xs font-mono text-gray-600 resize-none focus:outline-none focus:border-pink-400 transition-all"
                    rows="4" readonly>@php echo $string @endphp</textarea>
                <button type="button"
                    onclick="copyCode('reflink{{ $banner->id }}', this)"
                    class="absolute top-2 right-2 pink-gradient text-white text-[10px] font-black px-3 py-1.5 rounded-xl uppercase shadow-sm shadow-pink-200 active:scale-95 transition-all flex items-center gap-1">
                    <i class="fas fa-copy"></i> Copy
                </button>
            </div>
        </div>
    </div>
    @endforeach
</div>

@push('script')
<script>
    function copyCode(id, btn) {
        var textarea = document.getElementById(id);
        textarea.select();
        textarea.setSelectionRange(0, 99999);
        document.execCommand('copy');

        var orig = btn.innerHTML;
        btn.innerHTML = '<i class="fas fa-check"></i> Copied!';
        btn.classList.add('bg-green-500');
        setTimeout(function() {
            btn.innerHTML = orig;
            btn.classList.remove('bg-green-500');
        }, 1500);
    }
</script>
@endpush

@endsection
