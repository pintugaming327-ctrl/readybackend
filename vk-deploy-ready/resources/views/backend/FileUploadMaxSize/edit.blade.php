@extends('backend.layouts.app')
@section('title', __('labels.backend.mandatoryCourseExpireDate.title').' | '.app_name())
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
<link rel="stylesheet" type="text/css" href="{{ asset('plugins/jqueryui-datetimepicker/jquery.datetimepicker.css') }}">
@endpush

@section('content')
 {{  html()->modelForm($size, 'PATCH', route('admin.fileUploadMaxSize.update', $size->id))->class('form-horizontal')->acceptsFiles()->open() }}

<div class="card">
    <div class="card-header">
        <h3 class="page-title d-inline">@lang('labels.backend.fileUploadMaxSize.edit')</h3>
        <!-- <div class="float-right">
            <a href="{{ route('admin.budgethead.index') }}"
               class="btn btn-success">@lang('labels.backend.mandatoryCourseExpireDate.view')</a>
        </div> -->
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-12">
                <div class="form-group row">
                <div class="col-12 col-lg-6 form-group">
                                        {!! Form::label('z', 'File Upload Max Size', ['class' => 'control-label require']) !!}
                                        {!! Form::text('size', $size->size, ['class' => 'form-control  size','placeholder' => '(Ex . 3000, 3MB)', 'autocomplete' => 'off', 'required']) !!}
                                    </div>

          
                  
                   
                </div>

                <div class="form-group row">
                    {{-- <div class="col-12 col-lg-6 form-group">
                        <label class="control-label">Status</label>
                        <select class="form-control select2"  name="status">
                            <option value="0" {{old('status',$size->status)=="0"? 'selected':''}}>Save</option>
                            <option value="1" {{old('status',$size->status)=="1"? 'selected':''}}>Save & Publish</option>
                        </select>
                    </div>
                    --}}
                </div>

                <div class="form-group row justify-content-center">
                    <div class="col-12">
                        {{ form_cancel(route('admin.fileUploadMaxSize.index'), __('buttons.general.cancel')) }}
                        {{ form_submit(__('buttons.general.crud.update')) }}
                    </div>
                </div><!--col-->
            </div>  
        </div>
    </div>

</div>
{{ html()->closeModelForm() }}

@endsection

@push('after-scripts')
<script src="{{ asset('plugins/jqueryui-datetimepicker/jquery.datetimepicker.full.min.js') }}"></script>
<script>
          $(".expireDate").datetimepicker({
                autoclose: true,
                format: "Y-m-d H:i",
                timepicker: true,
                timePickerSeconds: true,
                timePickerIncrement: 30
            });
</script>
@endpush