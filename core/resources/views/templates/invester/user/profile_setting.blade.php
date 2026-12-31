@extends($activeTemplate . 'layouts.master')
@section('content')

<div class="hidden" id="currentPath">Account</div>

{{-- Profile Header (matches password page) --}}
<div class="pink-gradient balance-card p-5 text-white relative overflow-hidden mb-5">
    <div class="absolute -top-8 -right-8 w-32 h-32 bg-white/10 rounded-full blur-2xl"></div>
    <div class="relative z-10 flex items-center gap-4">
        <div class="w-16 h-16 rounded-full bg-white/20 border-2 border-white/40 flex items-center justify-center shrink-0 backdrop-blur-md">
            <i class="fas fa-user text-3xl text-white"></i>
        </div>
        <div>
            <p class="text-[10px] font-bold opacity-70 uppercase tracking-[2px]">@lang('User ID')</p>
            <h2 class="text-xl font-black">{{ __($user->fullname) }}</h2>
            <p class="text-[11px] opacity-70">{{ $user->username }}</p>
        </div>
    </div>
</div>
{{-- Hidden upload input (kept for JS functionality) --}}
<input type="file" id="profilePicUpload" name="image" class="profilePicUpload sr-only" accept="image/*">

{{-- Tab Nav --}}
<div class="pink-box p-2 mb-5">
    <div class="grid grid-cols-2 gap-2">
        <a href="{{ route('user.profile.setting') }}"
            class="text-center py-2.5 rounded-2xl text-[11px] font-black uppercase transition-all pink-gradient text-white shadow-md shadow-pink-200">
            @lang('Account')
        </a>
        <a href="{{ route('user.change.password') }}"
            class="text-center py-2.5 rounded-2xl text-[11px] font-black uppercase transition-all text-gray-400 bg-white border border-pink-100 hover:border-pink-300">
            @lang('Password')
        </a>
    </div>
</div>

{{-- Profile Form --}}
<form id="profileSettingForm" action="" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="bg-white border border-pink-100 rounded-[24px] overflow-hidden shadow-sm shadow-pink-50 mb-6">

        {{-- Card Header --}}
        <div class="pink-gradient px-5 py-4 flex items-center gap-3">
            <div class="w-9 h-9 bg-white/20 rounded-xl flex items-center justify-center">
                <i class="fas fa-user-edit text-white"></i>
            </div>
            <h4 class="text-white font-black text-base">@lang('User Information')</h4>
        </div>

        {{-- Fields --}}
        <div class="p-5 space-y-4">

            {{-- Mobile --}}
            <div>
                <label class="text-[11px] font-black text-gray-500 uppercase tracking-wider mb-2 block">@lang('Mobile Number')</label>
                <div class="flex items-center gap-3 bg-pink-50 border-2 border-pink-100 rounded-2xl px-4 py-3 focus-within:border-pink-400 transition-all">
                    <i class="fas fa-phone text-pink-400"></i>
                    <input type="tel" name="mobile" id="phone"
                        value="{{ $user->mobile }}"
                        class="flex-1 bg-transparent font-bold text-gray-800 outline-none placeholder-gray-300"
                        required>
                </div>
            </div>

            {{-- Email --}}
            <div>
                <label class="text-[11px] font-black text-gray-500 uppercase tracking-wider mb-2 block">@lang('E-Mail')</label>
                <div class="flex items-center gap-3 bg-pink-50 border-2 border-pink-100 rounded-2xl px-4 py-3 focus-within:border-pink-400 transition-all">
                    <i class="fas fa-envelope text-pink-400"></i>
                    <input type="email" name="email" id="email"
                        value="{{ $user->email }}"
                        class="flex-1 bg-transparent font-bold text-gray-800 outline-none placeholder-gray-300"
                        required>
                </div>
            </div>
        </div>

        {{-- Submit --}}
        <div class="px-5 pb-5">
            <button type="submit"
                class="pink-gradient text-white py-3.5 rounded-2xl w-full font-black uppercase shadow-lg shadow-pink-200 active:scale-95 transition-all ProfileSubmitBtn flex items-center justify-center gap-2">
                <span class="btn-text"><i class="fas fa-save mr-1"></i> @lang('Update Information')</span>
                <div class="btn-spinner hidden">
                    <div class="w-5 h-5 border-2 border-white/30 border-t-white rounded-full animate-spin"></div>
                </div>
            </button>
        </div>
    </div>
</form>

@push('style')
<style>
    .profile-thumb { position: relative; display: inline-block; }
</style>
@endpush

@endsection

@push('script')
<script>
    (function($) {
        "use strict";

        $('#profileSettingForm').on('submit', function(e) {
            e.preventDefault();
            const form = $(this);
            const btn = form.find('.ProfileSubmitBtn');
            const btnText = btn.find('.btn-text');
            const btnSpinner = btn.find('.btn-spinner');

            btn.prop('disabled', true);
            btnText.text('Updating...');
            btnSpinner.removeClass('hidden');

            const formData = new FormData(this);

            $.ajax({
                url: form.attr('action'),
                method: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    if (response.success) {
                        notify('success', response.message);
                    } else {
                        notify('error', response.message);
                    }
                },
                error: function(response) {
                    const errors = response.responseJSON?.errors;
                    if (errors) {
                        Object.keys(errors).forEach(key => { notify('error', errors[key]); });
                    } else {
                        notify('error', 'Something went wrong. Please try again.');
                    }
                },
                complete: function() {
                    btn.prop('disabled', false);
                    btnText.html('<i class="fas fa-save mr-1"></i> Update Information');
                    btnSpinner.addClass('hidden');
                }
            });
        });

        function proPicURL(input) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    var preview = $(input).closest('.profile-thumb').find('.profilePicPreview');
                    preview.css('background-image', 'url(' + e.target.result + ')');
                    preview.hide().fadeIn(650);
                };
                reader.readAsDataURL(input.files[0]);
            }
        }

        $(".profilePicUpload").on('change', function() {
            proPicURL(this);
        });
    })(jQuery);
</script>
@endpush
