@extends('admin.layouts.app')
@section('panel')
    <div class="row">
        <div class="col-lg-12">
            <div class="card b-radius--10">
                <div class="card-body p-0">
                    <div class="table-responsive--md table-responsive">
                        <table class="table table--light style--two mb-0">
                            <thead>
                                <tr>
                                    <th>@lang('Image')</th>
                                    <th>@lang('Game Name')</th>
                                    <th>@lang('Win Chance')</th>
                                    <th>@lang('Min Bet')</th>
                                    <th>@lang('Max Bet')</th>
                                    <th>@lang('Status')</th>
                                    <th>@lang('Action')</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($games as $game)
                                    <tr>
                                        <td>
                                            <div class="user">
                                                <div class="thumb">
                                                    <img src="{{ getImage('assets/games/' . $game->image) }}" alt="image">
                                                </div>
                                            </div>
                                        </td>
                                        <td>{{ __($game->name) }}</td>
                                        <td>{{ $game->win_chance }}%</td>
                                        <td>{{ showAmount($game->min_bet, 0) }} {{ gs('cur_text') }}</td>
                                        <td>{{ showAmount($game->max_bet, 0) }} {{ gs('cur_text') }}</td>
                                        <td>
                                            @if ($game->status == 1)
                                                <span class="badge badge--success">@lang('Active')</span>
                                            @else
                                                <span class="badge badge--warning">@lang('Inactive')</span>
                                            @endif
                                        </td>
                                        <td>
                                            <a href="{{ route('admin.games.edit', $game->id) }}" class="btn btn-sm btn-outline--primary">
                                                <i class="las la-pen"></i> @lang('Edit')
                                            </a>
                                            @if(strtolower($game->name) == 'aviator')
                                                <a href="{{ route('admin.games.aviator.dashboard') }}" class="btn btn-sm btn-outline--info">
                                                    <i class="las la-broadcast-tower"></i> @lang('Live Data')
                                                </a>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td class="text-muted text-center" colspan="100%">{{ __($emptyMessage ?? 'No data found') }}</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
