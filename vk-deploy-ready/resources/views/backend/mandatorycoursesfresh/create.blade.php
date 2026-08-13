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
    {{ html()->form('POST', route('admin.mandatorycoursesfresh.store'))->acceptsFiles()->class('form-horizontal')->open() }}
    <div class="card">
        <div class="card-header">
            <h3 class="page-title d-inline">@lang('labels.backend.mandatorycoursesfresh.create')</h3>
            <div class="float-right">
                <a href="{{ route('admin.mandatorycoursesfresh.index') }}"
                   class="btn btn-success">@lang('labels.backend.mandatorycoursesfresh.view')</a>
            </div>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-12 col-lg-4 form-group">
                    <label class="control-label require">Year</label>
                        <select name="mandatory_year" class="form-control select2  required"  >
                            <option value="0">Please Select Year</option>
                     @foreach ($year as $yearval)
                         <option value="{{ $yearval->year }}" >{{ $yearval->year }}</option>
                    @endforeach
                    </select>
                </div>
                <div class="col-12 col-lg-4 form-group">
                    <label class="control-label require">Categories</label>
                    <select name="mandatory_category" class="form-control select2 required"  >
                        <option value="0">Please Select Categories</option>
                 @foreach ($workareacategories as  $workareacategoriesvalue)
                     <option value="{{ $workareacategoriesvalue->id }}" >{{ $workareacategoriesvalue->name }}</option>
                @endforeach
                </select>
                </div>
                <div class="col-12 col-lg-4 form-group">
                    {{ html()->label(__('Display Title'))->class('form-control-label require')->for('display_title') }}

                    {{ html()
                    ->text('name')
                    ->class('form-control title')
                    ->name('display_title')
                    ->placeholder(__('Display Title'))
                    ->attribute('maxlength', 500)
                    ->value(old('display_title')) }} 
                    <p class="msgValidate"></p>
                </div>

                <div class="col-12 col-lg-4 form-group">
                    <label class="control-label require">Course Expertise</label>
                        <select name="mandatory_difficulty" class="form-control select2  required"  >
                            <option value="">Please Select Course</option>
                     @foreach ($coursedifficulty as $coursedifficultyval)
                         <option value="{{ $coursedifficultyval->id }}" >{{ $coursedifficultyval->name }}</option>
                    @endforeach
                    </select>
                </div>
                <div class="col-12 col-lg-4 form-group">
                    <label class="control-label require">Course</label>
                        <select name="course_id" id="course_id" class="form-control select2  required"  >
                            <option value="">Please Select Course</option>
                     @foreach ($course as $courseval)
                         <option value="{{ $courseval->id }}" >{{ $courseval->title }}</option>
                    @endforeach
                    </select>
                </div>
                <div class="col-12 col-lg-4 form-group">
                    {{ html()->label(__('Duration'))->class('form-control-label require')->for('duration') }}

                    {{ html()
                    ->text('name')
                    ->class('form-control number')
                    ->name('duration')
                    ->placeholder(__('Duration'))
                    ->attribute('maxlength', 50)
                    ->value(old('duration')) }} 
                    <p class="msgValidate"></p>
                </div>
                
                <div class="col-12 col-lg-4 form-group">
                    <label class="control-label require">Mandatory Type</label>
                        <select name="work_area" class="form-control select2  required"  >
                            <option value="">Please Select Mandatory Type</option>
                     @foreach ($mandatorytype as $mandatorytypeval)
                         <option value="{{ $mandatorytypeval->id }}" >{{ $mandatorytypeval->name }}</option>
                    @endforeach
                    </select>
                </div>

                <div class="col-12 col-lg-4 form-group">
                    <label class="control-label require">Designation</label>
                <select class="form-control selectpicker "  name="designations_id[]" id="designations_id" multiple="multiple" data-live-search="true" data-actions-box="true" >                            
                    
                    @foreach($designations as $dval)                           
                    <option value="{{$dval->id}}">{{$dval->designation}}</option>
             
                    @endforeach
                </select>
            </div>

                    <div class="col-12 form-group row justify-content-center">
                        <div class="col-12">
                            {{ form_cancel(route('admin.mandatorycoursesfresh.index'), __('buttons.general.cancel')) }}
                            &nbsp;
                            {{ form_submit(__('buttons.general.crud.create')) }}
                        </div>
                    </div><!--col-->
                </div>
            </div>
        </div>
    </div>
    {{ html()->form()->close() }}
	
	
<script>

    $('.title').keyup(function() {
        var $th = $(this);
        var inputValue = $th.val();
        var regex = /^[a-zA-Z.,()-\s]+$/;
        if (!regex.test(inputValue)) {
            $th.val(inputValue.replace(/[^a-zA-Z.,()-\s]/g, ''));
        } 
    });

    $('.number').on('input', function() {
    this.value = this.value.replace(/[^0-9]/g, ''); //<-- replace all other than given set of values
  });

</script>
@endsection
