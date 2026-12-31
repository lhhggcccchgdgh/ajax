@extends($activeTemplate . 'layouts.master2')
@section('content')

<style>
    @import url('https://fonts.googleapis.com/css2?family=Outfit:wght@400;600;700;800;900&display=swap');

    .sal-page { font-family: 'Outfit', sans-serif; }
    
    
    {{-- ── Page Title ── --}}
    

    /* ── Turnover Hero ── */
    .turnover-hero {
        background: linear-gradient(135deg, #1a1a1a 0%, #000 100%);
        border-radius: 24px;
        padding: 20px;
        position: relative;
        overflow: hidden;
        box-shadow: 0 8px 32px rgba(168,85,247,0.35);
    }
    .text-white60 {
    color: #fff;
}
    .turnover-hero::before {
        content: '';
        position: absolute;
        top: -40px; right: -40px;
        width: 160px; height: 160px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(130, 224, 45, 0.2) 0%, transparent 70%);
    }
    .text-gray-8010 {
    --tw-text-opacity: 1;
    color: #fff;
}
    .turnover-hero::after {
        content: '';
        position: absolute;
        bottom: -30px; left: -30px;
        width: 120px; height: 120px;
        border-radius: 50%;
        background: rgba(255,255,255,0.08);
    }

    /* ── Level Cards ── */
    .sal-card {
        background: #fff;
        border-radius: 20px;
        border: 2px solid #fce7f3;
        padding: 16px;
        position: relative;
        overflow: hidden;
        transition: all 0.3s ease;
        box-shadow: 0 2px 12px rgba(236,72,153,0.07);
    }
    .sal-card:hover { transform: translateY(-2px); box-shadow: 0 8px 28px rgba(236,72,153,0.15); }

    .sal-card.is-active {
        border-color: #a855f7;
        background: linear-gradient(135deg, #fdf4ff 0%, #fce7f3 100%);
        box-shadow: 0 4px 24px rgba(168,85,247,0.18);
    }
    .sal-card.is-passed {
        border-color: #bbf7d0;
        background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%);
        box-shadow: 0 4px 16px rgba(34,197,94,0.1);
    }
    .sal-card.is-locked {
        border-color: #2d2d2d;
        background: #141414;
        opacity: 0.75;
    }
    .text-gray-5400 {
    --tw-text-opacity: 1;
    color: rgb(255 255 255);
}
.text-red-5400 {
    --tw-text-opacity: 1;
    color: rgb(130 224 45);
}

    /* ── Active Glow ── */
    .sal-card.is-active .card-glow {
        position: absolute; top: -20px; right: -20px;
        width: 100px; height: 100px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(168,85,247,0.2) 0%, transparent 70%);
    }

    /* ── Level Badge ── */
    .level-badge {
        width: 48px; height: 48px;
        border-radius: 14px;
        display: flex; align-items: center; justify-content: center;
        font-size: 20px;
        font-weight: 900;
        flex-shrink: 0;
    }
    .badge-active  { background: linear-gradient(135deg, #ec4899, #a855f7); color: #fff; box-shadow: 0 4px 14px rgba(168,85,247,0.4); }
    .badge-passed  { background: linear-gradient(135deg, #22c55e, #16a34a); color: #fff; box-shadow: 0 4px 14px rgba(34,197,94,0.35); }
    .badge-locked  { background: #e2e8f0; color: #94a3b8; }

    /* ── Status Chip ── */
    .status-chip {
        display: inline-flex; align-items: center; gap: 4px;
        font-size: 10px; font-weight: 800;
        text-transform: uppercase; letter-spacing: 0.06em;
        padding: 3px 10px; border-radius: 999px;
    }
    .chip-active   { background: rgba(168,85,247,0.12); color: #9333ea; }
    .chip-collect  { background: rgba(34,197,94,0.15);  color: #16a34a; }
    .chip-locked   { background: rgba(148,163,184,0.15); color: #64748b; }
    .chip-passed   { background: rgba(34,197,94,0.12);  color: #15803d; }
    .chip-waiting  { background: rgba(234,179,8,0.15);  color: #b45309; }

    /* ── Progress Bar ── */
    .prog-track {
        height: 7px; border-radius: 999px;
        background: rgba(0,0,0,0.07);
        overflow: hidden;
        margin: 8px 0 4px;
    }
    .prog-fill {
        height: 100%; border-radius: 999px;
        transition: width 0.8s cubic-bezier(.4,0,.2,1);
    }
    .prog-fill.active-fill  { background: linear-gradient(90deg, #ec4899, #a855f7); }
    .prog-fill.passed-fill  { background: linear-gradient(90deg, #22c55e, #16a34a); }
    .prog-fill.locked-fill  { background: #cbd5e1; }

    /* ── Action Buttons ── */
    .sal-btn {
        width: 100%; border: none; cursor: pointer;
        border-radius: 13px; padding: 10px 0;
        font-size: 13px; font-weight: 800;
        letter-spacing: 0.04em; text-align: center;
        display: flex; align-items: center; justify-content: center; gap: 6px;
        transition: all 0.2s ease;
    }
    .sal-btn:active { transform: scale(0.97); }
    .btn-activate { background: linear-gradient(135deg, #ec4899, #a855f7); color: #fff; box-shadow: 0 4px 16px rgba(168,85,247,0.35); }
    .btn-activate:hover { box-shadow: 0 6px 24px rgba(168,85,247,0.5); }
    .btn-collect  { background: linear-gradient(135deg, #22c55e, #16a34a); color: #fff; box-shadow: 0 4px 16px rgba(34,197,94,0.3); }
    .btn-collect:hover  { box-shadow: 0 6px 24px rgba(34,197,94,0.45); }
    .btn-disabled { background: #f1f5f9; color: #94a3b8; cursor: not-allowed; }
    .btn-completed{ background: rgba(34,197,94,0.1); color: #16a34a; cursor: not-allowed; border: 1.5px solid rgba(34,197,94,0.2); }
    .btn-locked   { background: rgba(148,163,184,0.1); color: #94a3b8; cursor: not-allowed; border: 1.5px solid rgba(148,163,184,0.15); }

    /* ── Info Mini Row ── */
    .info-row {
        display: flex; align-items: center; gap: 6px;
        font-size: 11px; color: #64748b; margin-bottom: 3px;
    }
    .info-row i { width: 14px; text-align: center; }

    /* ── Divider ── */
    .sec-divider {
        display: flex; align-items: center; gap: 10px; margin: 16px 0 12px;
    }
    .sec-divider::before, .sec-divider::after {
        content: ''; flex: 1; height: 1px; background: #f1e8ff;
    }
    .sec-divider span {
        font-size: 10px; font-weight: 800; text-transform: uppercase;
        letter-spacing: 0.1em; color: #82e02d;
    }

    /* ── How it Works ── */
    .how-card {
        background: #141414;
        border: 1.5px solid #2d2d2d;
        border-radius: 18px;
        padding: 16px;
    }
    .text-gray-6600 {
    --tw-text-opacity: 1;
    color: rgb(255 255 255);
}
.text-purple-7700 {
    --tw-text-opacity: 1;
    color: rgb(130 224 45);
}
    .how-step {
        display: flex; align-items: flex-start; gap: 10px;
        margin-bottom: 10px;
    }
    .text-pink-5010 {
    --tw-text-opacity: 1;
    color: rgb(130 224 45);
}
    .step-dot {
        width: 22px; height: 22px; border-radius: 50%;
        background: linear-gradient(135deg, #82e02d 0%, #82e02d 50%, #d8ffb4 100%);
        color: #000; font-size: 10px; font-weight: 900;
        display: flex; align-items: center; justify-content: center;
        flex-shrink: 0; margin-top: 1px;
        box-shadow: 0 2px 8px rgba(168,85,247,0.35);
    }
    .text-purple-6600 {
    --tw-text-opacity: 1;
    color: #82e02d;
}

    /* ── Countdown timer ── */
    .timer-box {
        background: rgba(234,179,8,0.08); border: 1px solid rgba(234,179,8,0.2);
        border-radius: 10px; padding: 6px 10px; margin-bottom: 8px;
        display: flex; align-items: center; gap-6: 6px;
    }
    .timer-val {
        font-family: 'Outfit', monospace;
        font-weight: 800; font-size: 13px; color: #b45309;
        letter-spacing: 0.05em;
    }
     .nav-footer { position: fixed; bottom: 0; left: 0; right: 0; background: #000; height: 75px; display: flex; justify-content: space-around; align-items: center; box-shadow: 0 -5px 20px rgba(0,0,0,0.05); z-index: 1000; border-radius: 20px 20px 0 0; }
    .nav-item { display: flex; flex-direction: column; align-items: center; text-decoration: none; color: #555; }
    .nav-item.active { color: #82E02D; }
    .nav-item i { font-size: 20px; }
    .nav-item span { font-size: 10px; font-weight: 700; margin-top: 4px; }
    .center-game { width: 60px; height: 60px; background: #82E02D; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-top: -45px; border: 5px solid #000; box-shadow: 0 8px 15px rgb(119 116 117 / 30%); color: #000; }
    .bg-white2 {

    /* ── Pulse for active card ── */
    @keyframes pulseBorder {
        0%,100% { box-shadow: 0 4px 24px rgba(168,85,247,0.18); }
        50% { box-shadow: 0 4px 32px rgba(168,85,247,0.32); }
    }
    .sal-card.is-active { animation: pulseBorder 2.5s ease-in-out infinite; }
</style>



<div class="sal-page pb-8 px-1">

    

    {{-- ── Turnover Hero Card ── --}}
    <div class="turnover-hero mb-5">
        <div class="relative z-10">
            <p class="text-white60 text-[10px] font-bold uppercase tracking-widest mb-1">@lang('Live Team Turnover')</p>
            <div class="flex items-baseline gap-2 mb-3">
                <span class="text-3xl font-black text-white">{{ showAmount($teamTurnover, 2, true, false, false) }}</span>
                <span class="text-lg font-bold text-pink-200">{{ gs('cur_sym') }}</span>
            </div>
            <div class="flex items-center gap-3 flex-wrap">
                <div class="bg-white/15 backdrop-blur-sm rounded-xl px-3 py-1.5 flex items-center gap-2">
                    <i class="fas fa-users text-white/80 text-xs"></i>
                    <span class="text-white text-[11px] font-bold">@lang('Active Investments')</span>
                </div>
                <div class="bg-white/15 backdrop-blur-sm rounded-xl px-3 py-1.5 flex items-center gap-2">
                    <i class="fas fa-sync-alt text-white/80 text-xs"></i>
                    <span class="text-white text-[11px] font-bold">@lang('Live Data')</span>
                </div>
            </div>
        </div>
    </div>

    {{-- ── Section Divider ── --}}
    <div class="sec-divider">
        <span>@lang('Salary Levels')</span>
    </div>

    {{-- ── Salary Level Cards ── --}}
    @php
        $currentSalary = $salaries->where('min_turnover', '<=', $teamTurnover)
                                  ->filter(function($s) use ($teamTurnover) {
                                      return $s->max_turnover == 0 || $teamTurnover <= $s->max_turnover;
                                  })
                                  ->sortByDesc('min_turnover')
                                  ->first();
        $currentSalaryId = $currentSalary ? $currentSalary->id : null;
        $levelNum = 0;
    @endphp

    <div class="space-y-3">
        @forelse($salaries as $salary)
            @php
                $levelNum++;
                $isLocked = $teamTurnover < $salary->min_turnover;
                $isPassed = ($currentSalary && $salary->min_turnover < $currentSalary->min_turnover) ||
                            ($salary->max_turnover > 0 && $teamTurnover > $salary->max_turnover);
                $isActive = $salary->id == $currentSalaryId;

                $lastClaim = \App\Models\UserSalaryLog::where('user_id', auth()->id())
                    ->where('user_salary_id', $salary->id)
                    ->latest()->first();
                $isActivated = $lastClaim ? true : false;

                $nextClaimAt   = $isActivated ? $lastClaim->created_at->copy()->addDays(7) : null;
                $canCollect    = true; // DEMO MODE: always collectable

                $secsRemaining = ($isActivated && !$canCollect && $nextClaimAt)
                    ? max(0, (int) $nextClaimAt->diffInSeconds(now()))
                    : 0;

                // Progress
                $progress = 0;
                if ($salary->max_turnover > 0 && $salary->min_turnover >= 0) {
                    $range    = $salary->max_turnover - $salary->min_turnover;
                    $progress = $range > 0
                        ? min(100, max(0, (($teamTurnover - $salary->min_turnover) / $range) * 100))
                        : ($teamTurnover >= $salary->min_turnover ? 100 : 0);
                } elseif ($salary->max_turnover == 0 && $salary->min_turnover > 0) {
                    $progress = $teamTurnover >= $salary->min_turnover ? 100 : min(99, ($teamTurnover / $salary->min_turnover) * 100);
                }

                // Card class
                if ($isPassed)      { $cardClass = 'is-passed'; $fillClass = 'passed-fill'; }
                elseif ($isLocked)  { $cardClass = 'is-locked'; $fillClass = 'locked-fill'; }
                else                { $cardClass = 'is-active'; $fillClass = 'active-fill'; }

                // Status chip
                if ($isPassed) {
                    $chipLabel = 'Completed'; $chipClass = 'chip-passed'; $chipIcon = 'fa-check-circle';
                } elseif ($isLocked) {
                    $chipLabel = 'Locked'; $chipClass = 'chip-locked'; $chipIcon = 'fa-lock';
                } elseif ($isActive && $isActivated && $canCollect) {
                    $chipLabel = 'Collect Now!'; $chipClass = 'chip-collect'; $chipIcon = 'fa-coins';
                } elseif ($isActive && $isActivated && !$canCollect) {
                    $chipLabel = 'Waiting'; $chipClass = 'chip-waiting'; $chipIcon = 'fa-clock';
                } elseif ($isActive) {
                    $chipLabel = 'Unlocked'; $chipClass = 'chip-active'; $chipIcon = 'fa-unlock';
                } else {
                    $chipLabel = 'Locked'; $chipClass = 'chip-locked'; $chipIcon = 'fa-lock';
                }

                // Badge class
                if ($isPassed)      $badgeClass = 'badge-passed';
                elseif ($isLocked)  $badgeClass = 'badge-locked';
                else                $badgeClass = 'badge-active';

                // Emojis for levels
                $emojis = ['💰','💎','🏆','👑','🚀','⭐','🔥','🌟','💫','🎯'];
                $emoji = $emojis[($levelNum - 1) % count($emojis)];
            @endphp

            <div class="sal-card {{ $cardClass }}">
                <div class="card-glow"></div>

                <div class="relative z-10">
                    {{-- Header Row --}}
                    <div class="flex items-center gap-3 mb-3">

                        {{-- Level Badge --}}
                        <div class="level-badge {{ $badgeClass }}">
                            {{ $emoji }}
                        </div>

                        {{-- Name & status --}}
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center justify-between gap-2 flex-wrap mb-0.5">
                                <h2 class="font-black text-gray-8010 text-[14px] leading-tight">{{ __($salary->name) }}</h2>
                                <span class="status-chip {{ $chipClass }}">
                                    <i class="fas {{ $chipIcon }} text-[9px]"></i>{{ __($chipLabel) }}
                                </span>
                            </div>
                            <p class="text-[11px] text-gray-5400 font-semibold">
                                @lang('Lvl') {{ $levelNum }} &nbsp;·&nbsp;
                                <span class="text-pink-5010 font-black">{{ number_format($salary->amount, 2) }}%</span>
                                @lang('reward')
                            </p>
                        </div>
                    </div>

                    {{-- Turnover Range --}}
                    <div class="flex items-center justify-between mb-1">
                        <span class="text-[10px] font-bold text-gray-5400 uppercase tracking-wider">@lang('Turnover Required')</span>
                        <span class="text-[11px] font-black {{ $isLocked ? 'text-slate-400' : ($isPassed ? 'text-green-600' : 'text-purple-6600') }}">
                            {{ gs('cur_sym') }}{{ showAmount($salary->min_turnover) }}
                            @if($salary->max_turnover > 0)
                                – {{ gs('cur_sym') }}{{ showAmount($salary->max_turnover) }}
                            @else
                                +
                            @endif
                        </span>
                    </div>

                    {{-- Progress Bar --}}
                    <div class="prog-track">
                        <div class="prog-fill {{ $fillClass }}" style="width: {{ $progress }}%"></div>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-[10px] text-gray-5400">
                            <i class="fas fa-chart-bar text-[9px] mr-0.5"></i>
                            @lang('Your turnover:') <strong class="{{ $isLocked ? 'text-red-5400' : 'text-green-600' }}">{{ gs('cur_sym') }}{{ showAmount($teamTurnover) }}</strong>
                        </span>
                        <span class="text-[10px] font-bold {{ $isLocked ? 'text-red-5400' : 'text-purple-500' }}">{{ number_format($progress, 0) }}%</span>
                    </div>

                    @if($isLocked)
                        <p class="text-[10px] text-red-5400 font-semibold mt-1 flex items-center gap-1">
                            <i class="fas fa-exclamation-circle"></i>
                            @lang('Need') {{ gs('cur_sym') }}{{ showAmount($salary->min_turnover - $teamTurnover) }} @lang('more team turnover')
                        </p>
                    @endif

                    {{-- Last Claim Info --}}
                    @if($isActivated)
                        <div class="mt-3 bg-white/60 rounded-xl p-2.5 border border-gray-100 space-y-1.5">
                            <div class="info-row">
                                <i class="fas fa-history text-purple-400"></i>
                                <span>@lang('Last Claim:')</span>
                                <strong class="ml-auto text-gray-700">{{ $lastClaim->created_at->format('d M Y, h:i A') }}</strong>
                            </div>
                            @if(!$canCollect && $nextClaimAt)
                                <div class="info-row">
                                    <i class="fas fa-calendar-check text-yellow-500"></i>
                                    <span>@lang('Next Claim:')</span>
                                    <strong class="ml-auto text-gray-700">{{ $nextClaimAt->format('d M Y, h:i A') }}</strong>
                                </div>
                                <div class="info-row">
                                    <i class="fas fa-hourglass-half text-orange-400"></i>
                                    <span>@lang('Time Left:')</span>
                                    <strong class="timer-val ml-auto countdown-timer" data-seconds="{{ $secsRemaining }}">
                                        {{ gmdate('H:i:s', $secsRemaining) }}
                                    </strong>
                                </div>
                            @elseif($canCollect)
                                <div class="info-row">
                                    <i class="fas fa-check-circle text-green-500"></i>
                                    <span class="text-green-600 font-bold">@lang('Your reward is ready to collect!')</span>
                                </div>
                            @endif
                        </div>
                    @endif

                    {{-- Action Button --}}
                    <div class="mt-3">
                        @if($isActive)
                            @if(!$isActivated)
                                <form action="{{ route('user.salary.claim') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="id" value="{{ $salary->id }}">
                                    <button type="submit" class="sal-btn btn-activate">
                                        <i class="fas fa-bolt"></i> @lang('Activate Salary')
                                    </button>
                                </form>
                            @elseif($canCollect)
                                <form action="{{ route('user.salary.claim') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="id" value="{{ $salary->id }}">
                                    <button type="submit" class="sal-btn btn-collect">
                                        <i class="fas fa-coins"></i> @lang('Claim Reward')
                                    </button>
                                </form>
                            @else
                                <button class="sal-btn btn-disabled countdown-btn" disabled data-salary-id="{{ $salary->id }}">
                                    <i class="fas fa-clock"></i>
                                    @lang('Next in:')&nbsp;
                                    <span class="countdown-timer" data-seconds="{{ $secsRemaining }}">
                                        @php
                                            $d = floor($secsRemaining / 86400);
                                            $h = floor(($secsRemaining % 86400) / 3600);
                                            $m = floor(($secsRemaining % 3600) / 60);
                                            $s = $secsRemaining % 60;
                                        @endphp
                                        {{ $d > 0 ? $d.'d ' : '' }}{{ str_pad($h,2,'0',STR_PAD_LEFT) }}h {{ str_pad($m,2,'0',STR_PAD_LEFT) }}m {{ str_pad($s,2,'0',STR_PAD_LEFT) }}s
                                    </span>
                                </button>
                            @endif
                        @elseif($isPassed)
                            <button class="sal-btn btn-completed" disabled>
                                <i class="fas fa-check-circle"></i> @lang('Level Completed')
                            </button>
                        @else
                            <button class="sal-btn btn-locked" disabled>
                                <i class="fas fa-lock"></i> @lang('Locked')
                            </button>
                        @endif
                    </div>

                </div>
            </div>

        @empty
            <div class="bg-pink-50 border-2 border-dashed border-pink-200 rounded-[22px] py-14 text-center">
                <div class="w-16 h-16 bg-pink-100 rounded-full flex items-center justify-center mx-auto mb-3">
                    <i class="fas fa-briefcase text-pink-400 text-2xl"></i>
                </div>
                <h3 class="font-black text-gray-6600 text-sm mb-1">@lang('No Salary Levels Yet')</h3>
                <p class="text-gray-5400 text-xs">@lang('Admin hasn\'t configured salary levels yet. Check back soon!')</p>
            </div>
        @endforelse
    </div>

    {{-- ── How It Works ── --}}
    <div class="sec-divider mt-6">
        <span>@lang('How It Works')</span>
    </div>

    <div class="how-card">
        <h3 class="font-black text-purple-7700 text-sm mb-3 flex items-center gap-2">
            <i class="fas fa-info-circle"></i> @lang('Salary Guide')
        </h3>
        <div class="how-step">
            <div class="step-dot">1</div>
            <p class="text-[12px] text-gray-6600 leading-relaxed">@lang('Build your <strong class="text-purple-6600">team turnover</strong> by referring members who invest actively.', [], '', false)</p>
        </div>
        <div class="how-step">
            <div class="step-dot">2</div>
            <p class="text-[12px] text-gray-6600 leading-relaxed">@lang('Once your turnover matches a salary level, it <strong class="text-purple-6600">unlocks automatically</strong>.', [], '', false)</p>
        </div>
        <div class="how-step">
            <div class="step-dot">3</div>
            <p class="text-[12px] text-gray-6600 leading-relaxed">@lang('Click <strong class="text-purple-6600">Activate</strong> to enroll in the salary level, then collect weekly rewards.', [], '', false)</p>
        </div>
        <div class="how-step mb-0">
            <div class="step-dot">4</div>
            <p class="text-[12px] text-gray-6600 leading-relaxed">@lang('Rewards are credited directly to your <strong class="text-purple-6600">Interest Wallet</strong>.', [], '', false)</p>
        </div>
    </div>

</div>

@push('script')
<script>
(function() {
    var csrfToken = (document.querySelector('meta[name="csrf-token"]') || {}).content || '';
    var claimRoute = '{{ route("user.salary.claim") }}';

    function swapToCollect(countdownEl) {
        var btn = countdownEl.closest('.countdown-btn');
        if (!btn) return;
        var salaryId = btn.getAttribute('data-salary-id');
        if (!salaryId) return;

        var card = btn.closest('.sal-card');
        if (card) {
            var timeLeftRow = card.querySelector('.time-left-row');
            if (timeLeftRow) {
                timeLeftRow.innerHTML =
                    '<i class="fas fa-check-circle text-green-500"></i>' +
                    '<span class="text-green-600 font-bold">Ready to collect your reward!</span>';
            }
        }

        var form = document.createElement('form');
        form.method = 'POST';
        form.action = claimRoute;
        form.innerHTML =
            '<input type="hidden" name="_token" value="' + csrfToken + '">' +
            '<input type="hidden" name="id" value="' + salaryId + '">' +
            '<button type="submit" class="sal-btn btn-collect">' +
            '  <i class="fas fa-coins"></i> Claim Reward' +
            '</button>';
        btn.parentNode.replaceChild(form, btn);
    }

    function updateCountdowns() {
        document.querySelectorAll('.countdown-timer[data-seconds]').forEach(function(el) {
            var secs = parseInt(el.getAttribute('data-seconds'));
            if (isNaN(secs) || secs <= 0) {
                swapToCollect(el);
                el.removeAttribute('data-seconds');
                return;
            }
            var days    = Math.floor(secs / 86400);
            var hours   = Math.floor((secs % 86400) / 3600);
            var minutes = Math.floor((secs % 3600) / 60);
            var seconds = secs % 60;
            var parts = [];
            if (days > 0) parts.push(days + 'd');
            parts.push(String(hours).padStart(2,'0') + 'h');
            parts.push(String(minutes).padStart(2,'0') + 'm');
            parts.push(String(seconds).padStart(2,'0') + 's');
            el.textContent = parts.join(' ');
            el.setAttribute('data-seconds', secs - 1);
        });
    }

    updateCountdowns();
    setInterval(updateCountdowns, 1000);
})();
</script>
@endpush

@endsection