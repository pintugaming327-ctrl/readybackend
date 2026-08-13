@extends('backend.layouts.app')
@section('title', __('labels.backend.masterofficeordermail.title').' | '.app_name())
<meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
@push('after-styles')
<link rel="stylesheet" type="text/css" href="{{asset('plugins/bootstrap-tagsinput/bootstrap-tagsinput.css')}}">
<style>
    .select2-container--default .select2-selection--single {
        height: 35px;
    }

    .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: 35px;
    }

    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 35px;
    }

    .bootstrap-tagsinput {
        width: 100% !important;
        display: inline-block;
    }

    .bootstrap-tagsinput .tag {
        line-height: 1;
        margin-right: 2px;
        background-color: #2f353a;
        color: white;
        padding: 3px;
        border-radius: 3px;
    }

</style> 

@endpush

@section('content')
 {{  html()->modelForm($mail, 'PATCH', route('admin.masterofficeordermail.update', $mail->id))->class('form-horizontal')->acceptsFiles()->open() }}

<div class="card">
    <div class="card-header">
        <h3 class="page-title d-inline">@lang('labels.backend.masterofficeordermail.edit')</h3>
        <div class="float-right">
            <a href="{{ route('admin.masterofficeordermail.index') }}"
               class="btn btn-success">@lang('labels.backend.masterofficeordermail.view')</a>
        </div>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-12">
             

                <div class="form-group row">

                    <div class="col-12 col-lg-8 form-group">
                    {{ html()->label(__('Select User'))->class('form-control-label require')->for('Title') }}
                <select class="select2" name="emp_code" id="emp_code" required>
                                <option value="">Please Select</option>
                                    @foreach($users as $user)
                                    <option value="{{$user->emp_code}}" @if($mail->emp_code ===$user->emp_code){{'selected'}}@else {{''}} @endif >{{$user->first_name}} {{$user->last_name}} | {{$user->emp_code}} | {{$user->email}}</option>
                                    @endforeach
                                </select>
                   
                </div>

                

                    <div class="col-12 col-lg-4 form-group">
                        <label class="control-label">Status</label>
                        <select class="form-control select2"  name="status">
                            <option value="0" {{old('status',$mail->status)=="0"? 'selected':''}}>Save</option>
                            <option value="1" {{old('status',$mail->status)=="1"? 'selected':''}}>Save & Publish</option>
                        </select>
                    </div>
                

                <div class=" col-12 form-group row justify-content-center">
                    <div class="col-12">
                        {{ form_cancel(route('admin.masterofficeordermail.index'), __('buttons.general.cancel')) }}
                        &nbsp;
                        {{ form_submit(__('buttons.general.crud.update')) }}
                    </div>
                </div><!--col-->
            </div>
        </div>
    </div>

</div>
{{ html()->closeModelForm() }}

@endsection


