@extends('backend.layouts.app')
<meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="page-title d-inline">@lang('labels.backend.marquee.edit')</h3>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-12">
                {!! Form::model($marqueetitle, ['route' => ['admin.marquee.update', $marqueetitle->id], 'method' => 'PUT']) !!}
                <div class="form-group row">
                    <div class="col-12 col-lg-6 form-group">
                        {!! Form::label('showpage', 'Show Page', ['class' => 'control-label require']) !!}
                        <br/>
                        {!! Form::radio('showpage', 0, $marqueetitle->showpage == 0, ['id' => 'front_page']) !!}
                        <label for="front_page">Front Page</label>
                        
                        {!! Form::radio('showpage', 1, $marqueetitle->showpage == 1, ['id' => 'dashboard']) !!}
                        <label for="dashboard">Dashboard</label>
                        
                        {!! Form::radio('showpage', 2, $marqueetitle->showpage == 2, ['id' => 'both']) !!}
                        <label for="both">Both</label>
                    </div>

                    <div class="col-12 col-lg-6 form-group">
                        {!! Form::label('check_auth', 'Check Auth', ['class' => 'control-label require']) !!}
                        <br/>
                        {!! Form::radio('check_auth', 0, $marqueetitle->check_auth == 0, ['id' => 'auth_no']) !!}
                        <label for="auth_no">No</label>
                        
                        {!! Form::radio('check_auth', 1, $marqueetitle->check_auth == 1, ['id' => 'auth_yes']) !!}
                        <label for="auth_yes">Yes</label>
                    </div>

                    <div class="col-12 col-lg-12 form-group">
                        {!! Form::label('marquee', 'Marquee Text', ['class' => 'control-label require']) !!}
                        <textarea class="form-control required" placeholder="Marquee Text" name="marquee" cols="5" rows="3" id="marquee">{{$marqueetitle->title}}</textarea>
                    </div>

                    <div class="col-12 col-lg-4 form-group">
                        <label class="control-label">Status</label>
                        <select class="form-control select2" name="status">
                            <option value="0" {{ old('status', $marqueetitle->status) == "0" ? 'selected' : '' }}>Unpublish</option>
                            <option value="1" {{ old('status', $marqueetitle->status) == "1" ? 'selected' : '' }}>Publish</option>
                        </select>
                    </div>
                </div>

                <div class="form-group row justify-content-center">
                    <div class="col-12">
                        {{ form_cancel(route('admin.marquee.index'), __('buttons.general.cancel')) }}
                        {{ form_submit(__('buttons.general.crud.update')) }}
                    </div>
                </div>
                {!! Form::close() !!}
            </div>  
        </div>
    </div>
</div>
@endsection
