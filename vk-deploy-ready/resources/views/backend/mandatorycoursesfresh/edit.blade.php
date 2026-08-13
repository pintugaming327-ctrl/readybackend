@extends('backend.layouts.app')
@section('title', __('labels.backend.mandatorycoursesfresh.title').' | '.app_name())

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
 {{  html()->modelForm($mandatorycoursesfresh, 'PATCH', route('admin.mandatorycoursesfresh.update', $mandatorycoursesfresh->id))->class('form-horizontal')->acceptsFiles()->open() }}

<div class="card">
    <div class="card-header">
        <h3 class="page-title d-inline">@lang('labels.backend.mandatorycoursesfresh.edit')</h3>
        <div class="float-right">
            <a href="{{ route('admin.mandatorycoursesfresh.index') }}"
               class="btn btn-success">@lang('labels.backend.mandatorycoursesfresh.view')</a>
        </div>
    </div>
    
    <div class="card-body">
        <div class="row">
            <div class="col-12">
                <div class="form-group row">
                    
                    <div class="col-12 col-lg-4 form-group">
                        <label class="control-label require">Year</label>
                            <select name="mandatory_year" class="form-control select2  required"  >
                                <option value="">Please Select Year</option>
                         @foreach ($year as $yearval)
                             <option value="{{ $yearval->year }}" @if ($mandatorycoursesfresh->mandatory_year == $yearval->year) {{ 'selected' }} @endif>{{ $yearval->year }}</option>
                        @endforeach
                        </select>
                    </div>
                    <div class="col-12 col-lg-4 form-group">
                        <label class="control-label require">Categories</label>
                        <select name="mandatory_category" class="form-control select2 required"  >
                            <option value="">Please Select Categories</option>
                     @foreach ($workareacategories as  $workareacategoriesvalue)
                         <option value="{{ $workareacategoriesvalue->id }}" @if ($mandatorycoursesfresh->mandatory_category == $workareacategoriesvalue->id) {{ 'selected' }} @endif>{{ $workareacategoriesvalue->name }}</option>
                    @endforeach
                    </select>
                    </div>
                    <div class="col-12 col-lg-4 form-group">
                        {{ html()->label(__('Display Title'))->class('form-control-label require')->for('display_title') }}
                        
                        {!! Form::text('display_title', $mandatorycoursesfresh->display_title, [
                                                'class' => 'form-control title',
                                                'placeholder' => trans('Display Title'),
                                                'maxlength' => '100',
                                                'required',
                                            ]) !!}
                        
                        <p class="msgValidate"></p>
                    </div>
    
                    <div class="col-12 col-lg-4 form-group">
                        <label class="control-label require">Course Expertise</label>
                            <select name="mandatory_difficulty" class="form-control select2  required"  >
                                <option value="">Please Select Course</option>
                         @foreach ($coursedifficulty as $coursedifficultyval)
                             <option value="{{ $coursedifficultyval->id }}" @if ($mandatorycoursesfresh->mandatory_difficulty == $coursedifficultyval->id) {{ 'selected' }} @endif>{{ $coursedifficultyval->name }}</option>
                        @endforeach
                        </select>
                    </div>
                    <div class="col-12 col-lg-4 form-group">
                        <label class="control-label require">Course</label>
                            <select name="course_id" id="course_id" class="form-control select2  required"  >
                                <option value="">Please Select Course</option>
                         @foreach ($course as $courseval)
                             <option value="{{ $courseval->id }}"  @if (isset($mandatorycourselistpivot->course_id) && $mandatorycourselistpivot->course_id == $courseval->id) 
                                selected
                            @endif>{{ $courseval->title }}</option>
                        @endforeach
                        </select>
                    </div>
                    <div class="col-12 col-lg-4 form-group">
                        {{ html()->label(__('Duration'))->class('form-control-label require')->for('duration') }}
                        
                        {!! Form::text('duration', $mandatorycoursesfresh->duration, [
                                                'class' => 'form-control number',
                                                'placeholder' => trans('Duration'),
                                                'maxlength' => '50',
                                                'required',
                                            ]) !!}                        
                        <p class="msgValidate"></p>
                    </div>
                    
                    <div class="col-12 col-lg-4 form-group">
                        <label class="control-label require">Mandatory Type</label>
                            <select name="work_area" class="form-control select2  required"  >
                                <option value="">Please Select Mandatory Type</option>
                         @foreach ($mandatorytype as $mandatorytypeval)
                             <option value="{{ $mandatorytypeval->id }}" @if ($mandatorycoursesfresh->work_area == $mandatorytypeval->id) {{ 'selected' }} @endif >{{ $mandatorytypeval->name }}</option>
                        @endforeach
                        </select>
                    </div>
                  
                    <div class="col-12 col-lg-4 form-group">
                        <label class="control-label require">Designation</label>
                        
                    {!! Form::select('designations_id[]', $designations, $man_designation, [
                                                'class' => 'form-control selectpicker designationtab',
                                                'data-actions-box' => 'true',
                                                'multiple',
                                            ]) !!}
                </div>
                                     
                   

                </div>


                <div class="form-group row justify-content-center">
                    <div class="col-12">
                        {{ form_cancel(route('admin.mandatorycoursesfresh.index'), __('buttons.general.cancel')) }}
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

