@extends('backend.layouts.app')
@section('title', __('labels.backend.studyMaterial.title').' | '.app_name())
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
 {{  html()->modelForm($study_material, 'PATCH', route('admin.study_material.update', $study_material->id))->class('form-horizontal')->acceptsFiles()->open() }}

<div class="card">
    <div class="card-header">
        <h3 class="page-title d-inline">@lang('labels.backend.studyMaterial.edit')</h3>
        <div class="float-right">
            <a href="{{ route('admin.study_material.index') }}"
               class="btn btn-success">@lang('labels.backend.studyMaterial.view')</a>
        </div>
    </div>
    
    <div class="card-body">
        <div class="row">
            <div class="col-12">
                <div class="form-group row">
                    
                <div class="col-12 col-lg-5 form-group">
                    {!! Form::label('z', trans('labels.backend.studyMaterial.fields.title'), ['class' => 'control-label require ']) !!}
                    <div class="form-validation-control">
                        {!! Form::text('title', $study_material->title, [
                            'class' => 'form-control',
                            'placeholder' => trans('Enter Title'),
                            'required',
                        ]) !!}
                    </div>
                </div>

                <div class="col-12 col-lg-5 form-group">
                    {!! Form::label('z', trans('labels.backend.studyMaterial.fields.title_hindi'), ['class' => 'control-label require ']) !!}
                    <div class="form-validation-control">
                        {!! Form::text('title_hindi', $study_material->title_hindi, [
                            'class'       => 'form-control',
                            'placeholder' => trans('Enter Title Hindi'),
                            'required'    => 'required', // If 'required' attribute is needed
                        ]) !!}
                    </div>
                </div>

                                     
                <div class="col-12 col-lg-2 form-group">
                    <label class="control-label">Status</label>
                    <select class="form-control select2"  name="status">
                        <option value="0" {{old('status',$study_material->status)=="0"? 'selected':''}}>Save</option>
                        <option value="1" {{old('status',$study_material->status)=="1"? 'selected':''}}>Save & Publish</option>
                    </select>
                </div>

                </div>

                <div class="form-group row justify-content-center">
                    <div class="col-12">
                        <button class="btn btn-success">Update</button>
                    </div>
                </div><!--col-->
            </div>
        </div>
    </div>

</div>
{{ html()->closeModelForm() }}

@endsection
@push('after-scripts')
<script src="{{asset('plugins/bootstrap-iconpicker/js/bootstrap-iconpicker.bundle.min.js')}}"></script>
<script type="text/javascript">
    var APP_URL = {!!json_encode(url('/')) !!};
    $('.title').keyup(function() {
        var $th = $(this);
        var inputValue = $th.val();
        var regex = /^[a-zA-Z.,()-\s]+$/;
        if (!regex.test(inputValue)) {
            $th.val(inputValue.replace(/[^a-zA-Z.,()-\s]/g, ''));
        } 
    });
	
</script>
@endpush

