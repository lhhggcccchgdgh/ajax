<div class="sidebar bg--dark">
    <button class="res-sidebar-close-btn"><i class="las la-times"></i></button>
    <div class="sidebar__inner">
        <div class="sidebar__logo">
            <a href="{{ route('admin.dashboard') }}" class="sidebar__main-logo"><img src="{{ getImage(getFilePath('logoIcon') . '/logo.png') }}" alt="@lang('image')"></a>
        </div>
        <div class="sidebar__menu-wrapper" id="sidebar__menuWrapper">
            <ul class="sidebar__menu">
                
                {{-- Dashboard --}}
                <li class="sidebar-menu-item {{ menuActive('admin.dashboard') }}">
                    <a href="{{ route('admin.dashboard') }}" class="nav-link ">
                        <i class="menu-icon fa-solid fa-house"></i>
                        <span class="menu-title">@lang('Dashboard')</span>
                    </a>
                </li>
                
                {{-- User Management Section --}}
                <li class="sidebar__menu-header">@lang('User Management')</li>
                
                <li class="sidebar-menu-item sidebar-dropdown">
                    <a href="javascript:void(0)" class="{{ menuActive('admin.users*', 3) }}">
                        <i class="menu-icon fa-solid fa-users"></i>
                        <span class="menu-title">@lang('Manage Users')</span>
                        @if ($bannedUsersCount > 0 || $emailUnverifiedUsersCount > 0 || $mobileUnverifiedUsersCount > 0 || $kycUnverifiedUsersCount > 0 || $kycPendingUsersCount > 0)
                            <span class="menu-badge pill bg--danger ms-auto">
                                <i class="fa fa-exclamation"></i>
                            </span>
                        @endif
                    </a>
                    <div class="sidebar-submenu {{ menuActive('admin.users*', 2) }} ">
                        <ul>
                            <li class="sidebar-menu-item {{ menuActive('admin.users.active') }} ">
                                <a href="{{ route('admin.users.active') }}" class="nav-link">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">@lang('Plan Active Users')</span>
                                </a>
                            </li>
                            <li class="sidebar-menu-item {{ menuActive('admin.users.banned') }} ">
                                <a href="{{ route('admin.users.banned') }}" class="nav-link">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">@lang('Banned Users')</span>
                                    @if ($bannedUsersCount)
                                        <span class="menu-badge pill bg--danger ms-auto">{{ $bannedUsersCount }}</span>
                                    @endif
                                </a>
                            </li>
                            <li class="sidebar-menu-item {{ menuActive('admin.users.with.balance') }}">
                                <a href="{{ route('admin.users.with.balance') }}" class="nav-link">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">@lang('With Balance')</span>
                                </a>
                            </li>
                            <li class="sidebar-menu-item {{ menuActive('admin.users.all') }} ">
                                <a href="{{ route('admin.users.all') }}" class="nav-link">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">@lang('All Users')</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>
                
                <li class="sidebar-menu-item {{ menuActive('admin.referrals.*') }}">
                    <a href="{{ route('admin.referrals.index') }}" class="nav-link ">
                        <i class="menu-icon fa-solid fa-user-plus"></i>
                        <span class="menu-title">@lang('Team/Level System')</span>
                    </a>
                </li>
                
                
                <li class="sidebar-menu-item {{ menuActive('admin.leaderboard.index') }}">
                    <a href="{{ route('admin.leaderboard.index') }}" class="nav-link ">
                        <i class="menu-icon fa-solid fa-trophy"></i>
                        <span class="menu-title">@lang('Leaderboard')</span>
                    </a>
                </li>
                
                <li class="sidebar-menu-item {{ menuActive('admin.salary.list') }}">
                    <a href="{{ route('admin.salary.list') }}" class="nav-link ">
                        <i class="menu-icon fa-solid fa-money-bill-1-wave"></i>
                        <span class="menu-title">@lang('Salary System')</span>
                    </a>
                </li>

                {{-- Earning Modules Section --}}
                <li class="sidebar__menu-header">@lang('Earning Modules')</li>
                
                <li class="sidebar-menu-item {{ menuActive('admin.earning.methods.*') }}">
                    <a href="{{ route('admin.earning.methods.index') }}" class="nav-link ">
                        <i class="menu-icon fa-solid fa-list-check"></i>
                        <span class="menu-title">@lang('Modules Manager')</span>
                    </a>
                </li>

                @if(gs('games_module'))
                <li class="sidebar-menu-item sidebar-dropdown {{ menuActive('admin.games.*') }}">
                    <a href="javascript:void(0)" class="{{ menuActive('admin.games.*') }}">
                        <i class="menu-icon fa-solid fa-gamepad"></i>
                        <span class="menu-title">@lang('Games & Casino')</span>
                    </a>
                    <div class="sidebar-submenu {{ menuActive('admin.games.*', 2) }}">
                        <ul>
                            <li class="sidebar-menu-item {{ menuActive('admin.games.index') }}">
                                <a href="{{ route('admin.games.index') }}" class="nav-link">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">@lang('All Games')</span>
                                </a>
                            </li>
                            <li class="sidebar-menu-item {{ menuActive('admin.games.aviator.dashboard') }}">
                                <a href="{{ route('admin.games.aviator.dashboard') }}" class="nav-link">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">@lang('Aviator Dashboard')</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>
                @endif

                @if(gs('ai_bot_module'))
                <li class="sidebar-menu-item {{ menuActive('admin.aibots.*') }}">
                    <a href="{{ route('admin.aibots.index') }}" class="nav-link ">
                        <i class="menu-icon fa-solid fa-robot"></i>
                        <span class="menu-title">@lang('AI Trading Bots')</span>
                    </a>
                </li>
                @endif
                
                @if(gs('trading_module'))
                <li class="sidebar-menu-item {{ menuActive('admin.trading.setting.index') }}">
                    <a href="{{ route('admin.trading.setting.index') }}" class="nav-link ">
                        <i class="menu-icon fa-solid fa-chart-line"></i>
                        <span class="menu-title">@lang('Options Trading')</span>
                    </a>
                </li>
                @endif
                
                @if(gs('binary_module'))
                <li class="sidebar-menu-item {{ menuActive('admin.trading.setting.index') }}">
                    <a href="{{ route('admin.trading.setting.index') }}" class="nav-link ">
                        <i class="menu-icon fa-solid fa-money-bill-trend-up"></i>
                        <span class="menu-title">@lang('Options Settings')</span>
                    </a>
                </li>
                @endif

                <li  class="sidebar-menu-item sidebar-dropdown {{ menuActive('admin.forex.*', 3) }}">
                    <a href="javascript:void(0)" class="{{ menuActive('admin.forex.*', 3) }}">
                        <i class="menu-icon fa-solid fa-money-bill-transfer"></i>
                        <span class="menu-title">@lang('Forex Manager')</span>
                    </a>
                    <div class="sidebar-submenu {{ menuActive('admin.forex.*', 2) }} ">
                        <ul>
                            <li class="sidebar-menu-item {{ menuActive('admin.forex.index') }} ">
                                <a href="{{ route('admin.forex.index') }}" class="nav-link">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">@lang('All Pairs')</span>
                                </a>
                            </li>
                            <li class="sidebar-menu-item {{ menuActive('admin.forex.setting') }} ">
                                <a href="{{ route('admin.forex.setting') }}" class="nav-link">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">@lang('Trading Settings')</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>

                @if(gs('ptc_module'))
                <li class="sidebar-menu-item {{ menuActive('admin.ptc.*') }}">
                    <a href="{{ route('admin.ptc.index') }}" class="nav-link ">
                        <i class="menu-icon fa-solid fa-rectangle-ad"></i>
                        <span class="menu-title">@lang('PTC Ads Manager')</span>
                    </a>
                </li>
                @endif

                <li class="sidebar-menu-item {{ menuActive('admin.vip.index') }}">
                    <a href="{{ route('admin.vip.index') }}" class="nav-link ">
                        <i class="menu-icon fa-solid fa-crown"></i>
                        <span class="menu-title">@lang('VIP Plans')</span>
                    </a>
                </li>
                
                <li class="sidebar-menu-item {{ menuActive('admin.daily_reward.index') }}">
                    <a href="{{ route('admin.daily_reward.index') }}" class="nav-link ">
                        <i class="menu-icon fa-solid fa-calendar-check"></i>
                        <span class="menu-title">@lang('Daily Rewards')</span>
                    </a>
                </li>

                {{-- Financial Section --}}
                <li class="sidebar__menu-header">@lang('Finance & Transactions')</li>

                <li class="sidebar-menu-item sidebar-dropdown">
                    <a href="javascript:void(0)" class="{{ menuActive('admin.deposit*', 3) }}">
                        <i class="menu-icon fa-solid fa-piggy-bank"></i>
                        <span class="menu-title">@lang('Deposits')</span>
                        @if (0 < $pendingDepositsCount)
                            <span class="menu-badge pill bg--danger ms-auto">
                                <i class="fa fa-exclamation"></i>
                            </span>
                        @endif
                    </a>
                    <div class="sidebar-submenu {{ menuActive('admin.deposit*', 2) }} ">
                        <ul>
                            <li class="sidebar-menu-item {{ menuActive('admin.deposit.pending') }} ">
                                <a href="{{ route('admin.deposit.pending') }}" class="nav-link">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">@lang('Pending Deposits')</span>
                                    @if ($pendingDepositsCount)
                                        <span class="menu-badge pill bg--danger ms-auto">{{ $pendingDepositsCount }}</span>
                                    @endif
                                </a>
                            </li>
                            <li class="sidebar-menu-item {{ menuActive('admin.deposit.approved') }} ">
                                <a href="{{ route('admin.deposit.approved') }}" class="nav-link">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">@lang('Approved Deposits')</span>
                                </a>
                            </li>
                            <li class="sidebar-menu-item {{ menuActive('admin.deposit.successful') }} ">
                                <a href="{{ route('admin.deposit.successful') }}" class="nav-link">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">@lang('Successful Deposits')</span>
                                </a>
                            </li>
                            <li class="sidebar-menu-item {{ menuActive('admin.deposit.rejected') }} ">
                                <a href="{{ route('admin.deposit.rejected') }}" class="nav-link">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">@lang('Rejected Deposits')</span>
                                </a>
                            </li>
                            <li class="sidebar-menu-item {{ menuActive('admin.deposit.list') }} ">
                                <a href="{{ route('admin.deposit.list') }}" class="nav-link">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">@lang('All Deposits')</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>

                <li class="sidebar-menu-item sidebar-dropdown">
                    <a href="javascript:void(0)" class="{{ menuActive('admin.withdraw*', 3) }}">
                        <i class="menu-icon fa-solid fa-wallet"></i>
                        <span class="menu-title">@lang('Withdrawals') </span>
                        @if (0 < $pendingWithdrawCount)
                            <span class="menu-badge pill bg--danger ms-auto">
                                <i class="fa fa-exclamation"></i>
                            </span>
                        @endif
                    </a>
                    <div class="sidebar-submenu {{ menuActive('admin.withdraw*', 2) }} ">
                        <ul>
                            <li class="sidebar-menu-item {{ menuActive('admin.withdraw.data.pending') }} ">
                                <a href="{{ route('admin.withdraw.data.pending') }}" class="nav-link">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">@lang('Pending Withdrawals')</span>
                                    @if ($pendingWithdrawCount)
                                        <span class="menu-badge pill bg--danger ms-auto">{{ $pendingWithdrawCount }}</span>
                                    @endif
                                </a>
                            </li>
                            <li class="sidebar-menu-item {{ menuActive('admin.withdraw.data.approved') }} ">
                                <a href="{{ route('admin.withdraw.data.approved') }}" class="nav-link">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">@lang('Approved Withdrawals')</span>
                                </a>
                            </li>
                            <li class="sidebar-menu-item {{ menuActive('admin.withdraw.data.rejected') }} ">
                                <a href="{{ route('admin.withdraw.data.rejected') }}" class="nav-link">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">@lang('Rejected Withdrawals')</span>
                                </a>
                            </li>
                            <li class="sidebar-menu-item {{ menuActive('admin.withdraw.data.all') }} ">
                                <a href="{{ route('admin.withdraw.data.all') }}" class="nav-link">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">@lang('All Withdrawals')</span>
                                </a>
                            </li>
                            <li class="sidebar-menu-item {{ menuActive('admin.withdraw.method.*') }}">
                                <a href="{{ route('admin.withdraw.method.index') }}" class="nav-link">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">@lang('Withdrawal Methods')</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>

                <li class="sidebar-menu-item {{ menuActive('admin.promocode.list') }}">
                    <a href="{{ route('admin.promocode.list') }}" class="nav-link">
                        <i class="menu-icon las la-gift"></i>
                        <span class="menu-title">@lang('Promo Codes')</span>
                    </a>
                </li>
                
                {{-- Content & Reports Section --}}
                <li class="sidebar__menu-header">@lang('Content & Reports')</li>
                
                <li class="sidebar-menu-item {{ menuActive('admin.ticket.index') }}">
                    <a href="{{ route('admin.ticket.index') }}" class="nav-link ">
                        <i class="menu-icon fa-solid fa-headset"></i>
                        <span class="menu-title">@lang('Support Tickets')</span>
                    </a>
                </li>
                
                <li class="sidebar-menu-item {{ request()->path() == 'frontend/frontend-sections/banner' ? 'active' : '' }}">
                    <a href="{{route('admin.frontend.sections', 'banner')}}" class="nav-link">
                        <i class="menu-icon fas fa-image"></i>
                        <span class="menu-title">@lang('Sliding Banner')</span>
                    </a>
                </li>

                <li class="sidebar-menu-item sidebar-dropdown">
                    <a href="javascript:void(0)" class="{{ menuActive('admin.report*', 3) }}">
                        <i class="menu-icon fa-solid fa-clock-rotate-left"></i>
                        <span class="menu-title">@lang('Reports & Logs') </span>
                    </a>
                    <div class="sidebar-submenu {{ menuActive('admin.report*', 2) }} ">
                        <ul>
                            <li class="sidebar-menu-item {{ menuActive('admin.analytics.index') }}">
                                <a href="{{ route('admin.analytics.index') }}" class="nav-link">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">@lang('Site Analytics')</span>
                                </a>
                            </li>
                            <li class="sidebar-menu-item {{ menuActive(['admin.report.transaction', 'admin.report.transaction.search']) }}">
                                <a href="{{ route('admin.report.transaction') }}" class="nav-link">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">@lang('Transaction Logs')</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>

                {{-- Settings Section --}}
                <li class="sidebar__menu-header">@lang('System Settings')</li>
                
                <li class="sidebar-menu-item {{ menuActive('admin.setting.generalgeneral') }}">
                    <a href="{{ route('admin.setting.general') }}" class="nav-link">
                        <i class="menu-icon fa-solid fa-gear"></i>
                        <span class="menu-title">@lang('General Settings')</span>
                    </a>
                </li>
                
                <li class="sidebar-menu-item sidebar-dropdown">
                    <a href="javascript:void(0)" class="{{ menuActive('admin.gateway*', 3) }}">
                        <i class="menu-icon fa-solid fa-building-columns"></i>
                        <span class="menu-title">@lang('Payment Gateways')</span>
                    </a>
                    <div class="sidebar-submenu {{ menuActive('admin.gateway*', 2) }} ">
                        <ul>
                            <li class="sidebar-menu-item {{ menuActive('admin.gateway.manual.*') }} ">
                                <a href="{{ route('admin.gateway.manual.index') }}" class="nav-link">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">@lang('Manual Gateways')</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>

                <li class="sidebar-menu-item {{ menuActive('admin.app.settings.index') }}">
                    <a href="{{ route('admin.app.settings.index') }}" class="nav-link">
                        <i class="menu-icon fa-brands fa-google-play"></i>
                        <span class="menu-title">@lang('App Settings')</span>
                    </a>
                </li>

                <li class="sidebar-menu-item {{ menuActive('admin.setting.logo.icon') }}">
                    <a href="{{ route('admin.setting.logo.icon') }}" class="nav-link">
                        <i class="menu-icon fa-solid fa-image"></i>
                        <span class="menu-title">@lang('Logo & Favicon')</span>
                    </a>
                </li>
                
                <li class="sidebar-menu-item {{ menuActive('admin.setting.general') }}">
                    <a href="{{ route('admin.setting.general') }}" class="nav-link">
                        <i class="menu-icon fa-solid fa-money-bill-transfer"></i>
                        <span class="menu-title">@lang('Transfer Settings')</span>
                    </a>
                </li>

                <li class="sidebar-menu-item {{ menuActive('admin.seo') }}">
                    <a href="{{ route('admin.seo') }}" class="nav-link">
                        <i class="menu-icon fa-solid fa-globe"></i>
                        <span class="menu-title">@lang('SEO Configuration')</span>
                    </a>
                </li>

                <li class="sidebar-menu-item {{ menuActive(['admin.security', 'admin.security.login.history']) }}">
                    <a href="{{ route('admin.security') }}" class="nav-link">
                        <i class="menu-icon fa-solid fa-shield-halved"></i>
                        <span class="menu-title">@lang('Security Manager')</span>
                    </a>
                </li>
            </ul>
        </div>
    </div>
</div>
@push('script')
    <script>
        if ($('li').hasClass('active')) {
            $('#sidebar__menuWrapper').animate({
                scrollTop: eval($(".active").offset().top - 320)
            }, 500);
        }
    </script>
@endpush
