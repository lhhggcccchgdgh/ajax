{{-- Login / Sign Up CTAs --}}
<div class="grid grid-cols-2 gap-3 mb-5">

    {{-- Login --}}
    <a href="{{ route('user.login') }}"
       class="relative overflow-hidden rounded-[22px] py-4 px-4 flex items-center gap-3 active:scale-95 transition-all duration-200"
       style="background: linear-gradient(135deg,#3b82f6,#6366f1); box-shadow: 0 6px 20px rgba(99,102,241,0.35);">
        <div class="w-10 h-10 rounded-full bg-white/20 flex items-center justify-center shrink-0">
            <i class="fas fa-sign-in-alt text-white text-base"></i>
        </div>
        <div>
            <span class="text-white font-black text-sm block leading-tight">@lang('Login')</span>
            <span class="text-white/70 text-[10px] font-semibold">@lang('Access account')</span>
        </div>
        <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white/10 to-transparent -skew-x-12 translate-x-full hover:translate-x-[-200%] transition-transform duration-700"></div>
    </a>

    {{-- Sign Up --}}
    <a href="{{ route('user.register') }}"
       class="relative overflow-hidden rounded-[22px] py-4 px-4 flex items-center gap-3 active:scale-95 transition-all duration-200"
       style="background: linear-gradient(135deg,#FF5ACD,#a855f7); box-shadow: 0 6px 20px rgba(168,85,247,0.35);">
        <div class="w-10 h-10 rounded-full bg-white/20 flex items-center justify-center shrink-0">
            <i class="fas fa-user-plus text-white text-base"></i>
        </div>
        <div>
            <span class="text-white font-black text-sm block leading-tight">@lang('Sign Up')</span>
            <span class="text-white/70 text-[10px] font-semibold">@lang('Join free')</span>
        </div>
        <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white/10 to-transparent -skew-x-12 translate-x-full hover:translate-x-[-200%] transition-transform duration-700"></div>
    </a>

</div>
