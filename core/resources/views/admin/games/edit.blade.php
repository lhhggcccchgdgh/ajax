@extends('admin.layouts.app')
@section('panel')
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <form action="{{ route('admin.games.update', $game->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>@lang('Game Image')</label>
                                    <div class="image-upload">
                                        <div class="thumb">
                                            <div class="avatar-preview">
                                                <div class="profilePicPreview" style="background-image: url({{ getImage('assets/games/' . $game->image) }})">
                                                    <button type="button" class="remove-image"><i class="fa fa-times"></i></button>
                                                </div>
                                            </div>
                                            <div class="avatar-edit">
                                                <input type="file" class="profilePicUpload" name="image" id="profilePicUpload1" accept=".png, .jpg, .jpeg">
                                                <label for="profilePicUpload1" class="bg--success">@lang('Upload Image')</label>
                                                <small class="mt-2">@lang('Supported files'): <b>@lang('jpeg'), @lang('jpg'), @lang('png').</b></small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-8">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>@lang('Game Name')</label>
                                            <input type="text" class="form-control" name="name" value="{{ $game->name }}" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>@lang('Winning Chance (%)')</label>
                                            <div class="input-group">
                                                <input type="number" step="any" class="form-control" name="win_chance" value="{{ $game->win_chance }}" required>
                                                <span class="input-group-text">%</span>
                                            </div>
                                        </div>
                                    </div>
                                    @if(strtolower($game->name) == 'aviator')
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>@lang('Max Multiplier (e.g. 500.00)')</label>
                                            <div class="input-group">
                                                <input type="number" step="any" class="form-control" name="max_multiplier" value="{{ $game->max_multiplier ?? 500 }}" required>
                                                <span class="input-group-text">X</span>
                                            </div>
                                        </div>
                                    </div>
                                    @endif
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>@lang('Minimum Bet')</label>
                                            <div class="input-group">
                                                <input type="number" step="any" class="form-control" name="min_bet" value="{{ getAmount($game->min_bet) }}" required>
                                                <span class="input-group-text">{{ gs('cur_text') }}</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>@lang('Maximum Bet')</label>
                                            <div class="input-group">
                                                <input type="number" step="any" class="form-control" name="max_bet" value="{{ getAmount($game->max_bet) }}" required>
                                                <span class="input-group-text">{{ gs('cur_text') }}</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label>@lang('Bet Options') (separated by comma)</label>
                                            <input type="text" class="form-control" name="bet_options" value="{{ $game->bet_options }}" required>
                                            <small class="text-muted">@lang('Example'): 1,2,5,10,20,50,100</small>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label>@lang('Status')</label>
                                            <input type="checkbox" data-width="100%" data-onstyle="-success" data-offstyle="-danger"
                                                   data-bs-toggle="toggle" data-on="@lang('Active')" data-off="@lang('Inactive')" name="status"
                                                   @if($game->status) checked @endif>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer">
                        <button type="submit" class="btn btn--primary w-100 h-45">@lang('Update Game')</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('breadcrumb-plugins')
    <a href="{{ route('admin.games.index') }}" class="btn btn-sm btn-outline--primary"><i class="las la-undo"></i> @lang('Back')</a>
@endpush
