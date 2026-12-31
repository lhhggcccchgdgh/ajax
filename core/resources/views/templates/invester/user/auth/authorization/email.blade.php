@extends($activeTemplate . 'layouts.master')
@section('content')
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Outfit:wght@400;600;800&display=swap');

        .auth-card {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 90, 205, 0.2);
            border-radius: 40px;
            box-shadow: 0 25px 50px -12px rgba(255, 90, 205, 0.25);
            transition: all 0.4s ease;
        }

        .auth-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 30px 60px -12px rgba(255, 90, 205, 0.35);
        }

        .pink-gradient-bg {
            background: linear-gradient(135deg, #FF5ACD 0%, #FBDA61 100%);
        }

        .verify-input-field {
            background: #FFF5F9;
            border: 2px solid transparent;
            border-radius: 18px;
            transition: all 0.3s ease;
        }

        .verify-input-field:focus {
            border-color: #FF5ACD;
            background: #fff;
            box-shadow: 0 0 20px rgba(255, 90, 205, 0.15);
        }

        .btn-premium {
            background: linear-gradient(135deg, #FF5ACD 0%, #FBDA61 100%);
            border-radius: 20px;
            transition: all 0.3s;
            box-shadow: 0 10px 20px rgba(255, 90, 205, 0.3);
            border: none;
            color: white;
            font-weight: 800;
        }

        .btn-premium:hover {
            transform: translateY(-2px);
            box-shadow: 0 15px 25px rgba(255, 90, 205, 0.4);
            filter: brightness(1.05);
        }

        .floating-icon {
            animation: float 3s ease-in-out infinite;
        }

        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
            100% { transform: translateY(0px); }
        }

        .verification-code {
            position: relative;
            display: flex;
            justify-content: center;
        }

        .verification-code input {
            width: 100% !important;
            max-width: 280px !important;
            height: 60px !important;
            padding: 0 20px !important;
            border-radius: 20px !important;
            border: 2px solid #FFE4F1 !important;
            background: #FFF5F9 !important;
            font-size: 24px !important;
            font-weight: 800 !important;
            color: #FF5ACD !important;
            text-align: center !important;
            transition: all 0.3s !important;
            letter-spacing: 8px !important;
            opacity: 1 !important;
        }

        .verification-code .boxes {
            display: none !important;
        }

        .verification-code input:focus {
            border-color: #FF5ACD !important;
            background: #fff !important;
            box-shadow: 0 0 20px rgba(255, 90, 205, 0.2) !important;
            outline: none !important;
        }
    </style>

    <div class="container py-20 px-4 min-h-[80vh] flex items-center justify-center font-['Outfit']">
        <div class="auth-card max-w-[450px] w-full p-8 text-center relative overflow-hidden">
            <!-- Decorative Background Elements -->
            <div class="absolute -top-10 -right-10 w-32 h-32 pink-gradient-bg opacity-10 rounded-full blur-2xl"></div>
            <div class="absolute -bottom-10 -left-10 w-32 h-32 pink-gradient-bg opacity-10 rounded-full blur-2xl"></div>

            <div class="mb-8">
                <div class="w-20 h-20 pink-gradient-bg rounded-[25px] flex items-center justify-center mx-auto mb-6 shadow-lg shadow-pink-200 floating-icon">
                    <i class="fas fa-envelope-open-text text-white text-3xl"></i>
                </div>
                <h3 class="text-3xl font-black text-gray-800 mb-2">Verify Email</h3>
                <p class="text-gray-500 text-sm font-semibold max-w-[280px] mx-auto">
                    We've sent a 6-digit verification code to
                    <span class="text-pink-500 font-bold block mt-1">{{ showEmailAddress(auth()->user()->email) }}</span>
                </p>
            </div>

            <form action="{{ route('user.verify.email') }}" method="POST" class="submit-form">
                @csrf
                
                <div class="mb-8 flex justify-center">
                    @include($activeTemplate . 'partials.verification_code')
                </div>

                <button type="submit" class="btn-premium w-full py-4 uppercase tracking-widest text-sm mb-6">
                    Verify My Account
                </button>

                <div class="pt-6 border-t border-pink-50">
                    <p class="text-[13px] font-bold text-gray-400 mb-4">
                        @lang("Didn't receive the code?")
                        <span class="countdown-wrapper text-pink-500 ml-1">
                            @lang('Resend in') <span id="countdown" class="font-black">--</span>s
                        </span>
                        <a href="{{ route('user.send.verify.code', 'email') }}" class="try-again-link text-pink-500 hover:text-pink-600 transition-colors uppercase tracking-wider font-extrabold d-none">
                            @lang('Resend Code')
                        </a>
                    </p>

                    <a href="{{ route('user.logout') }}" class="text-[11px] font-black text-gray-400 hover:text-pink-500 uppercase tracking-widest flex items-center justify-center gap-2">
                        <i class="fas fa-sign-out-alt"></i> @lang('Log Out & Try Later')
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('script')
    <script>
        (function($) {
            "use strict";
            var distance = Number("{{ @$user->ver_code_send_at->addMinutes(2)->timestamp - time() }}");
            var x = setInterval(function() {
                distance--;
                if(document.getElementById("countdown")) {
                    document.getElementById("countdown").innerHTML = distance;
                }
                if (distance <= 0) {
                    clearInterval(x);
                    $('.countdown-wrapper').addClass('d-none');
                    $('.try-again-link').removeClass('d-none');
                }
            }, 1000);
        })(jQuery);
    </script>
@endpush
