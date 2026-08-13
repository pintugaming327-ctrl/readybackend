@extends('backend.layouts.app')
@section('title', __('labels.backend.faculty.title').' | '.app_name())

@section('content')
{{ html()->modelForm($faculty, 'PATCH', route('admin.faculty.update', $faculty->id))->class('form-horizontal')->acceptsFiles()->open() }}


<link rel="stylesheet" type="text/css" href="{{asset('plugins/bootstrap-tagsinput/bootstrap-tagsinput.css')}}">

<script src="{{asset('assets/js/jquery.min.js')}}"></script>

<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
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
<div class="card">
    <div class="card-header">
        <h3 class="page-title d-inline">@lang('labels.backend.faculty.edit')</h3>
        <div class="float-right">
            <a href="{{ route('admin.faculty.index') }}"
               class="btn btn-success">@lang('labels.backend.faculty.view')</a>
        </div>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-12">
                <div class="form-group row">
                    <div class="col-12 col-lg-6 form-group">
                        {!! Form::label('z',trans('labels.backend.faculty.fields.department_id'), ['class' => 'control-label require']) !!}
                        {!! Form::select('department_id', $department, $faculty->deptid, ['class' => 'form-control select2 js-example-placeholder-single', 'multiple' => false, 'required']) !!}
                    </div> 
                    <div class="col-12 col-lg-6 form-group">
                        {!! Form::label('z',trans('labels.backend.faculty.fields.institute_industry_id'), ['class' => 'control-label require']) !!}
                        {!! Form::select('institute_industry_id', $institute_industry, $faculty->institute_industry_id, ['class' => 'form-control select2 js-example-placeholder-single', 'multiple' => false, 'required']) !!}
                    </div>
                    <div class="col-12 col-lg-6 form-group">
                        {!! Form::label('z',trans('labels.backend.faculty.fields.name'), ['class' => 'control-label require']) !!}
                        {{ html()->text('name')
                                ->class('form-control restrict')
                                ->placeholder(__('labels.backend.faculty.fields.name'))
                                ->attribute('maxlength', 100)
                                ->required()
                                ->autofocus() }}
                    </div>
                    <div class="col-12 col-lg-6 form-group">
                        {!! Form::label('z',trans('labels.backend.faculty.fields.designation'), ['class' => 'control-label require']) !!}
                        {{ html()->text('designation')
                        ->class('form-control restrict')
                        ->placeholder(__('labels.backend.faculty.fields.designation'))
                        ->attribute('maxlength', 500)
                        ->required()
                        ->autofocus() }}
                    </div>
                    <div class="col-12 col-lg-6 form-group">
                        {!! Form::label('z',trans('labels.backend.faculty.fields.name_hindi'), ['class' => 'control-label require']) !!}
                        {{ html()->text('name_hindi')
                                ->class('form-control ')
                                ->placeholder(__('labels.backend.faculty.fields.name_hindi'))
                                ->attribute('maxlength', 100)
                                ->required()
                                ->autofocus() }}
                    </div>
                    <div class="col-12 col-lg-6 form-group">
                        {!! Form::label('z',trans('labels.backend.faculty.fields.designation_hindi'), ['class' => 'control-label require']) !!}
                        {{ html()->text('designation_hindi')
                        ->class('form-control ')
                        ->placeholder(__('labels.backend.faculty.fields.designation_hindi'))
                        ->attribute('maxlength', 500)
                        ->required()
                        ->autofocus() }}
                    </div>
                    <div class="col-12 col-lg-6 form-group">
                        {!! Form::label('z',trans('labels.backend.faculty.fields.mobile'), ['class' => 'control-label require']) !!}
                        {{ html()->text('mobile')
                        ->class('form-control mobile')
                        ->placeholder(__('labels.backend.faculty.fields.mobile'))
                        ->attribute('maxlength', 10)
                        ->attribute('minlength', 10)
                        ->attribute('pattern', '\d*')
                        ->required()
                        ->autofocus() }}
                    </div>
                    <div class="col-12 col-lg-6 form-group">
                        {!! Form::label('z',trans('labels.backend.faculty.fields.email'), ['class' => 'control-label require']) !!}
                        {{ html()->email('email')
                        ->class('form-control email')
                        ->placeholder(__('labels.backend.faculty.fields.email'))
                        ->attribute('maxlength', 500)
                        ->required()
                        ->autofocus() }}
                    </div>
                    <div class="col-12 col-lg-6 form-group">
                        {!! Form::label('z',trans('labels.backend.faculty.fields.address'), ['class' => 'control-label require']) !!}
                        {{ html()->text('address')
                        ->class('form-control restrict')
                        ->placeholder(__('labels.backend.faculty.fields.address'))
                        ->attribute('maxlength', 500)
                        ->required()
                        ->autofocus() }}
                    </div>
                    <div class="col-12 col-lg-6 form-group">
                        {!! Form::label('z',trans('labels.backend.faculty.fields.subject'), ['class' => 'control-label require']) !!}
                        {!! Form::select('subject_id[]', $categories, $faculty_subject, ['class' => 'form-control select2 js-example-placeholder-single', 'multiple' => true, 'required']) !!}
                    </div>
                    <div class="col-12 col-lg-6 form-group">
                        <label class="control-label">Status</label>
                        <select class="form-control select2"  name="status">
                            <option value="0" {{old('status',$faculty->status)=="0"? 'selected':''}}>Save</option>
                            <option value="1" {{old('status',$faculty->status)=="1"? 'selected':''}}>Save & Publish</option>
                        </select>
                    </div>
                </div><!--form-group-->


                <div class="form-group row justify-content-center">
                    <div class="col-12">
                        {{ form_cancel(route('admin.faculty.index'), __('buttons.general.cancel')) }}
                        {{ form_submit(__('buttons.general.crud.update')) }}
                    </div>
                </div><!--col-->
            </div>
        </div>
    </div>
</div>
{{ html()->closeModelForm() }}

<script>
    $(function() {//<-- wrapped here
  $('.restrict').on('input', function() {
    this.value =  this.value.replace(/[^a-zA-Z0-9,-\s]/g, ''); //<-- replace all other than given set of values
  });

$('.mobile').on('input', function() {
    this.value = this.value.replace(/[^0-9]/g, ''); //<-- replace all other than given set of values
  });
$('.email').on('input', function() {
    this.value = this.value.replace(/[^a-zA-Z0-9-@.\s]/g, ''); //<-- replace all other than given set of values
  });

});
    </script>
@endsection