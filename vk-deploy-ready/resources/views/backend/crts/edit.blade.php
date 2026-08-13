@extends('backend.layouts.app')
@section('title', __('labels.backend.crts.title') . ' | ' . app_name())

@push('after-styles')
    <link rel="stylesheet" type="text/css" href="{{ asset('plugins/bootstrap-tagsinput/bootstrap-tagsinput.css') }}">

    <style>
        .has-error {
            border: 1px solid red !important;
            border-radius: 4px;
        }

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

        fieldset.scheduler-border {
            border: 1px groove #ddd !important;
            padding: 0 1.4em 1.4em 1.4em !important;
            margin: 0 !important;
            -webkit-box-shadow: 0px 0px 0px 0px #000;
            box-shadow: 0px 0px 0px 0px #000;
        }

        legend.scheduler-border {
            font-size: 1.2em !important;
            font-weight: bold !important;
            text-align: left !important;
            width: auto;
            padding: 0 10px;
            border-bottom: none;
        }

        /*  css for wizard*/
        .stepwizard-step p {
            margin-top: 10px;
        }

        .stepwizard-row {
            display: table-row;
        }

        .stepwizard {
            display: table;
            width: 100%;
            position: relative;
        }

        .stepwizard-step button[disabled] {
            opacity: 1 !important;
            filter: alpha(opacity=100) !important;
        }

        /*.stepwizard-row:before {
                        top: 14px;
                        bottom: 0;
                        position: absolute;
                        content: " ";
                        width: 100%;
                        height: 1px;
                        background-color: #ccc;
                        z-order: 0;

                    }*/
        legend.scheduler-border {
            font-size: 14px !important;
        }

        .employee_code button,
        .employee_inst_faculty button,
        button.btn.btn-light.pull-right,
        button.btn.btn-primary,
        .employee_code_resource button,
        .employee_insc_faculty_resource button {
            margin: 10px 5px;
        }

        .stepwizard-step {
            display: table-cell;
            text-align: center;
            position: relative;

        }

        .setup-content h5 {
            text-align: right;
            margin-top: 12px;
            margin-bottom: 0;
            font-size: 16px;
        }

        .card-header {
            border-bottom: none;
        }

        #step-4 button {
            margin-right: 10px;
            float: left;
        }

        #employeetb th {
            background-color: #4dbd74;
            color: white;
            border-color: #4dbd74;
        }

        .clbutton {
            color: #fff;
            background-color: #4dbd74;
            border-color: #4dbd74;
        }

        #ui-datepicker-div {
            visibility: hidden;
        }

        input#descriptionlength {
            border: none;
            width: auto;
            background: #fff;
            text-align: right;
        }

        .form-control:disabled,
        .form-control[readonly] {
            background-color: #e9ecef;
            opacity: 1;
        }

        span.select2.select2-container.select2-container--default {
            width: 100% !important;
        }

        span.select2.select2-container.select2-container--default.select2-container--below {
            width: 100% !important;
        }
    </style>
    <link rel="stylesheet" type="text/css" href="{{ asset('plugins/jqueryui-datetimepicker/jquery.datetimepicker.css') }}">
@endpush

@section('content')
    {{ html()->modelForm($crttrainings, 'PATCH', route('admin.crt.update', $crttrainings->id))->class('form-horizontal crt_form')->acceptsFiles()->open() }}
    <div class="card">
        <div class="card-header">
            <h3 class="page-title d-inline">@lang('labels.backend.crts.edit')</h3>
            <div class="float-right">
                <a href="{{ route('admin.crt.index') }}" class="btn btn-success">@lang('labels.backend.crts.view')</a>
            </div>
        </div>
        <div class="card-body">
            @if ($message = Session::get('emperror'))
                <div class="alert alert-danger alert-block">
                    <button type="button" class="close" data-dismiss="alert">�</button>
                    <strong>{{ $message }}</strong>
                </div>
            @endif
            <div class="row">
                <div class="col-12">
                    <div class="form-group">
                        <!-------------------------------------- wizard start ------------------------------------------------------------------>
                        <div class="stepwizard col-12">
                            <div class="stepwizard-row setup-panel">
                                <div class="stepwizard-step">
                                    <a href="#step-1" type="button" class="btn btn-primary"><span>Details</span></a>
                                </div>
                                <div class="stepwizard-step">
                                    <a href="#step-2" type="button" class="btn btn-default"
                                        disabled="disabled"><span>Coordinators</span></a>
                                </div>
                                <div class="stepwizard-step">
                                    <a href="#step-3" type="button" class="btn btn-default"
                                        disabled="disabled"><span>Resource Persons</span></a>
                                </div>
                                <div class="stepwizard-step">
                                    <a href="#step-4" type="button" class="btn btn-default"
                                        disabled="disabled"><span>Schedule</span></a>
                                </div>
                            </div>
                        </div>
                        <div class="setup-content" id="step-1">
                            <div class="col-12">
                                <h5 style="text-align:right;">Step 1/4</h5>
                                <div class="row">
                                    <div class="col-12 col-lg-6 form-group">
                                        <div class="form-group float-right mb-0">
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input new-training" type="radio" name="repeating"
                                                    id="new" value="0"
                                                    @if ($multiple == '0') {{ 'checked' }} @endif
                                                    autocomplete="off" disabled>
                                                <input class="form-check-input new-training" type="hidden" name="repeating"
                                                    id="new" value="0"
                                                    @if ($multiple == '0') {{ 'checked' }} @endif
                                                    autocomplete="off">

                                                <label class="form-check-label" for="new"><strong> New Training/Event
                                                    </strong></label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input alltitle" type="radio" name="repeating"
                                                    id="repeat" value="1"
                                                    @if ($multiple != '0') {{ 'checked' }} @endif
                                                    autocomplete="off" disabled>
                                                <input class="form-check-input alltitle" type="hidden" name="repeating"
                                                    id="repeat" value="1"
                                                    @if ($multiple != '0') {{ 'checked' }} @endif
                                                    autocomplete="off">

                                                <label class="form-check-label" for="repeat"><strong> Repeat
                                                        Training/Event
                                                    </strong></label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                 <div class="row">
                                {{-- <div class="col-12 col-lg-6 form-group"> --}}
                                        <div class="form-group float-right mb-0">
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="radio" name="event_type"
                                                    id="NIC" value="0" @if ($crttrainings->event_type == '0') {{ 'checked' }} @endif autocomplete="off">
                                                <label class="form-check-label" for="NIC"><strong> NIC Training/Event
                                                    </strong></label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="radio" name="event_type"
                                                    id="Other" value="1"  @if ($crttrainings->event_type == '1') {{ 'checked' }} @endif autocomplete="off">
                                                <label class="form-check-label" for="Other"><strong> Other
                                                        Training/Event </strong></label>
                                            </div>
                                        </div>
                                    {{-- </div> --}}
                                </div>
                                 <div class="row">
                                {{-- Dropdown for T-xx --}}
                                @php
                                $seriesOptions = [
                                '11' => '11-Training',
                                '12' => '12-Workshop',
                                '13' => '13-Seminar',
                                '14' => '14-Conference',
                                '15' => '15-Demo',
                                '16' => '16-Meetings',
                                '17' => '17-Achievements',
                                '18' => '18-Awards',
                                '19' => '19-Research and Technical Papers',
                                ];
                                @endphp
                                <div class="col-lg-2 form-group">
                                    {!! Form::label('series_no', 'Series No.', ['class' => 'control-label require']) !!}
                                    <select name="series_no" id="series_no" class="form-control require">
                                        <option value="">Select</option>
                                        @foreach ($seriesOptions as $value => $label)
                                        <option value="{{ $value }}" {{ old('series_no') == $value ? 'selected' : '' }}>
                                            {{ $label }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>
                                {{-- Numeric part (like 26) --}}
                                <div class="col-lg-2 form-group">
                                    {!! Form::label('number', 'File Number', ['class' => 'control-label require']) !!}
                                    {!! Form::number('number', old('number'), ['class' => 'form-control require', 'placeholder' => 'e.g. 26']) !!}
                                </div>
                                {{-- Financial Year --}}
                                <div class="col-lg-2 form-group">
                                    {!! Form::label('financial_year', 'Financial Year', ['class' => 'control-label require']) !!}
                                    <select name="financial_year" id="financial_year" class="form-control require">
                                        @php
                                        $currentYear = date('Y');
                                        $years = [$currentYear, $currentYear - 1, $currentYear + 1];
                                        @endphp
                                        @foreach ($years as $year)
                                        <option value="{{ $year }}" {{ old('financial_year') == $year ? 'selected' : '' }}>
                                            {{ $year }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>
                                {{-- Suffix --}}
                                <div class="col-lg-2 form-group">
                                    {!! Form::label('suffix', 'Suffix', ['class' => 'control-label require']) !!}
                                    <select name="suffix" id="suffix" class="form-control require">
                                        <option value="TRG" {{ old('suffix') == 'TRG' ? 'selected' : '' }}>TRG</option>
                                        <option value="ADM" {{ old('suffix') == 'ADM' ? 'selected' : '' }}>ADM</option>
                                        {{-- Add more options as needed --}}
                                    </select>
                                </div>
                                {{-- Final field (read-only) --}}
                                <div class="col-lg-4 form-group">
                                    {!! Form::label('file_no', 'File No.', ['class' => 'control-label require']) !!}
                                    {!! Form::text('file_no',$crttrainings->file_no, ['class' => 'form-control require', 'readonly' => true, 'id' => 'file_no']) !!}
                                </div>
                            </div>
                                <div class="row">
                                    <div class="col-12 col-lg-4 form-group">
                                        <?php $selectedID = 3;
                                        ?>
                                        <input type="hidden" id="login_user_id" value="{{ $logged_in_user->id }}">
                                        <input type="hidden" id="main_id" value="{{ $crttrainings->id }}">
                                        <input type="hidden" id="category_id" value="{{ $crttrainings->categoryId }}">
                                        <input type="hidden" id="department_id" name="department_id"
                                            value="{{ $crttrainings->deptid }}">
                                        <input type="hidden" id="year_id" name="year_id"
                                            value="{{ $crttrainings->yearid }}">
                                        <input type="hidden" id="training_for_id"
                                            value="{{ $crttrainings->training_for }}">
                                        <input type="hidden" id="training_type_id"
                                            value="{{ $crttrainings->training_type }}">


                                        {!! Form::label('z', trans('labels.backend.crts.fields.track_id'), ['class' => 'control-label require']) !!}
                                        <div class="form-validation-control" id="d2">{!! Form::select('track_id', $tracks, $crttrainings->trackid, [
                                            'class' => 'form-control select2 js-example-placeholder-single track_id',
                                            'multiple' => false,
                                            'required',
                                        ]) !!}</div>
                                    </div>
                                    <div class="col-12 col-lg-4 form-group">
                                        {!! Form::label('z', trans('labels.backend.crts.fields.category_id'), ['class' => 'control-label require']) !!}
                                        <div class="form-validation-control" id="d5">{!! Form::select('category_id', $category, $crttrainings->categoryid, [
                                            'class' => 'form-control select2 js-example-placeholder-single',
                                            'multiple' => false,
                                            'required',
                                        ]) !!}</div>
                                    </div>
                                    <div class="col-12 col-lg-4 form-group">
                                        {!! Form::label('z', trans('labels.backend.crts.fields.subcategory_id'), ['class' => 'control-label require']) !!}
                                        <div class="form-validation-control" id="d7">{!! Form::select('subcategory_id', $subcategory, $crttrainings->subcategory_id, [
                                            'class' => 'form-control select2 js-example-placeholder-single subcategory_id',
                                            'multiple' => false,
                                            'required',
                                        ]) !!}</div>
                                    </div>
                                </div>

                               <div class="row">
                                    <div class="col-12 col-lg-6 form-group">

                                        <label for="Courses" class="control-label">Courses</label>
                                        <div class="form-validation-control" id="dCourses">
                                            <select class="form-control reqfield selectpicker" name="trainingcourses_id[]"
                                                id="trainingcourses_id" multiple = "multiple" data-action-box="true"
                                                data-live-search="true">
                                            <option value="">Please Select</option>
                                                @foreach ($totalcourses as $totalcoursesss)                                                    
                                                    <option value="{{ $totalcoursesss->id }}"
                                                        @if(in_array($totalcoursesss->id, $coursesVidyakosh)) selected @endif>
                                                        {{ $totalcoursesss->title }}
                                                    </option>
                                                @endforeach
                                                
                                            </select>
                                        </div>


                                    </div>

                                    <div class="col-12 col-lg-6 form-group">

                                        <label for="Courses" class="control-label">iGOT Courses</label>
                                        <div class="form-validation-control" id="dCourses">
                                            <select class="form-control reqfield selectpicker" name="igotcourses_id[]"
                                                id="igotcourses_id" multiple = "multiple" data-action-box="true"
                                                data-live-search="true">
                                                @php
                                                    $coursesiGot
                                                @endphp
                                                <option value="">Please Select</option>
                                                @foreach ($igotcourses as $igotcoursesall)                                                    
                                                    <option value="{{ $igotcoursesall->course_id }}"
                                                        @if(in_array($igotcoursesall->course_id, $coursesiGot)) selected @endif>
                                                        {{ $igotcoursesall->course_name }} <b>By -</b> {{ $igotcoursesall->course_provider }}
                                                    </option>
                                                    @endforeach

                                            </select>
                                        </div>


                                    </div>
                                </div>

                                <div class="row">
                                    <div class="{{ $crttrainings->stateid != 44 ? 'col-12 col-lg-6' : 'col-12 col-lg-4' }} form-group"
                                        id="hosting_state_div">
                                        {!! Form::label('z', trans('labels.backend.crts.fields.state_id'), ['class' => 'control-label require']) !!}
                                        <div class="form-validation-control" id="d3"> {!! Form::select('state_id', $states, $crttrainings->stateid, [
                                            'class' => 'form-control select2 js-example-placeholder-single',
                                            'multiple' => false,
                                            'required',
                                        ]) !!}</div>
                                    </div>
                                    <div class="col-12 col-lg-4 form-group" id="venue_state_div"
                                        style="{{ $crttrainings->stateid != 44 ? 'display:none' : '' }}">
                                        {!! Form::label('z', 'Venue State', ['class' => 'control-label require']) !!}
                                        <select id="venue_state_id" name="venue_state_id"
                                            class="form-control reqfield select2 js-example-placeholder-single ">
                                            @foreach ($states as $state_id => $state)
                                                @if (!empty($crttrainings->venue_state_id) && $crttrainings->venue_state_id == $state_id)
                                                    <option value="{{ $state_id }}"
                                                        data-city-url="{{ route('admin.crt.city-ajax', ['id' => $state_id]) }}"
                                                        selected>{{ $state }}
                                                    </option>
                                                @else
                                                    @if (!empty($state_id))
                                                        <option value="{{ $state_id }}"
                                                            data-city-url="{{ route('admin.crt.city-ajax', ['id' => $state_id]) }}">
                                                            {{ $state }}</option>
                                                    @else
                                                        <option value="{{ $state_id }}">{{ $state }}</option>
                                                    @endif
                                                @endif
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="{{ $crttrainings->stateid != 44 ? 'col-12 col-lg-6' : 'col-12 col-lg-4' }} form-group"
                                        id="venue_city_div">
                                        {!! Form::label('z', trans('labels.backend.crts.fields.city_id'), ['class' => 'control-label require']) !!}
                                        <div class="form-validation-control" id="d7">{!! Form::select('city_id', $cities, $crttrainings->cityid, [
                                            'class' => 'form-control select2 js-example-placeholder-single city_id',
                                            'multiple' => false,
                                            'required',
                                        ]) !!}</div>
                                    </div>

                                </div>
                                <div class="row">
                                    <div class="col-12 col-lg-6 form-group">
                                        {!! Form::label('z', trans('labels.backend.crts.fields.venue_id'), ['class' => 'control-label require']) !!}
                                        <div class="form-validation-control" id="d8">{!! Form::select('venue_id', $venues, $crttrainings->venuid, [
                                            'class' => 'form-control select2 js-example-placeholder-single',
                                            'multiple' => false,
                                            'id' => 'venue_id',
                                            'required',
                                        ]) !!}</div>
                                    </div>

                                    <div class="col-12 col-lg-6  form-group">
                                        {!! Form::label('z', trans('labels.backend.crts.fields.trainees'), ['class' => 'control-label require']) !!}
                                        <span class="design">
                                            <input class="form-check-input designfunct" type="radio" name="designfunct"
                                                id="showDes" value="1" <?php if ($crttrainings->designationid == 1) {
                                                    echo 'checked';
                                                } ?>
                                                style="margin-left: 1%!important;">
                                            <label class="form-check-label" for="new"
                                                style="margin-left: 5%!important;">
                                                Designation Wise
                                            </label>
                                            <input class="form-check-input designfunct" type="radio" name="designfunct"
                                                <?php if ($crttrainings->designationid == 0) {
                                                    echo 'checked';
                                                } ?> id="funRole" value="0"
                                                style="margin-left: 1%!important;">
                                            <label class="form-check-label" for="repeat"
                                                style="margin-left: 5%!important;">
                                                Functional Role Wise
                                            </label>
                                        </span>
                                        <span class="showDes" <?php if ($crttrainings->designationid == 0) {
                                            echo 'style=" display:none"';
                                        } ?>>
                                            <div class="form-validation-control">{!! Form::select('designation_id[]', $designations, $crt_designation, [
                                                'class' => 'form-control selectpicker designationtab',
                                                'data-actions-box' => 'true',
                                                'multiple',
                                            ]) !!}</div>
                                        </span>
                                        <span class="funRole" <?php if ($crttrainings->designationid == 1) {
                                            echo 'style=" display:none"';
                                        } ?>>

                                            <div class="form-validation-control">
                                                {!! Form::select('fn_role_id[]', $functional_role, $crt_fn_role_id, [
                                                    'class' => 'form-control selectpicker functionalroletab',
                                                    'multiple' => 'multiple',
                                                    'data-action-box' => 'true',
                                                ]) !!}</div>
                                        </span>
                                    </div>

                                </div>
                                <div class="row">
                                    <div class="col-12 col-lg-3 form-group">
                                        {!! Form::label('z', trans('labels.backend.crts.fields.training_type'), ['class' => 'control-label require']) !!}
                                        <div class="form-validation-control" id="d12">{!! Form::select('training_type', $training_types, $crttrainings->training_type, [
                                            'class' => 'form-control select2 js-example-placeholder-single',
                                            'multiple' => false,
                                            'required',
                                        ]) !!}
                                        </div>
                                    </div>
                                    <div class="col-2 col-lg-3 form-group">

                                        {!! Form::label('z', trans('labels.backend.crts.fields.mode_training'), ['class' => 'control-label require']) !!}
                                        <div class="form-validation-control" id="d12">{!! Form::select('mode_of_training', $modeoftraining, $crttrainings->mode_of_training, [
                                            'class' => 'form-control select2 js-example-placeholder-single',
                                            'multiple' => false,
                                            'required',
                                        ]) !!}
                                        </div>

                                    </div>
                                    <div class="col-2 col-lg-3 form-group">
                                        {!! Form::label('z', trans('labels.backend.crts.fields.nomination_required'), [
                                            'class' => 'control-label require',
                                        ]) !!}
                                        <select name="nomination_required" class="form-control">
                                            <option @if ($crttrainings->nomination_required == '0') {{ 'selected' }} @endif
                                                value="0">Not required</option>
                                            <option @if ($crttrainings->nomination_required == '1') {{ 'selected' }} @endif
                                                value="1">Required</option>
                                            <option @if ($crttrainings->nomination_required == '2') {{ 'selected' }} @endif
                                                value="2">Required and to be uploaded through csv</option>
                                        </select>
                                    </div>

                                    <div class="col-12 col-lg-3 form-group">
                                        {!! Form::label('z', trans('labels.backend.crts.fields.training_for'), ['class' => 'control-label require']) !!}
                                        <div class="form-validation-control" id="d11"><select name="training_for"
                                                class="form-control select2 js-example-placeholder-single" required>
                                                <option value="">Please Select</option>
                                            </select>
                                        </div>
                                    </div>
                                    

                                </div>
                                <div class="row">
                                    <div class="col-12 col-lg-6 form-group">
                                        {!! Form::label('z', trans('labels.backend.crts.fields.title'), ['class' => 'control-label require']) !!}

                                        <div class="form-validation-control" id="d9">
                                            {!! Form::text('title', $crttrainings->title, [
                                                'class' => 'form-control restrictInput',
                                                'placeholder' => trans('labels.backend.lessons.slug_placeholder'),
                                                'id' => 'title_training',
                                                'required',
                                            ]) !!}<span style="color:red;font-size:12px">Alphanumeric
                                                and special characters ():- are allowed.</span>
                                        </div>
                                    </div>
                                    <div class="col-12 col-lg-6 form-group">
                                        {!! Form::label('z', trans('labels.backend.crts.fields.titlehindi'), ['class' => 'control-label require ']) !!}
                                        <div class="form-validation-control" id="d9">

                                            {!! Form::text('title_hindi', $crttrainings->title_hindi, [
                                                'class' => 'form-control',
                                                'placeholder' => trans('Enter Title Hindi'),
                                                'required',
                                            ]) !!}
                                        </div>
                                    </div>
                                    <div class="col-12 col-lg-3 form-group">
                                        {!! Form::label('z', trans('labels.backend.crts.fields.training_short_title'), ['class' => 'control-label']) !!}

                                        <div class="form-validation-control" id="d9">
                                            {!! Form::text('training_short_title', $crttrainings->training_short_title, [
                                                'class' => 'form-control restrictInput',
                                                'placeholder' => trans('Enter Short Title'),
                                                'id' => 'training_short_title',                                                
                                            ]) !!}
                                            <span style="color:red;font-size:12px" class="check-msg"> </span>
                                        </div>
                                    </div>
                                    <div class="col-12 col-lg-3 form-group">
                                        {!! Form::label('z', trans('labels.backend.crts.fields.training_short_title_hindi'), [
                                            'class' => 'control-label ',
                                        ]) !!}
                                        <div class="form-validation-control" id="d9">

                                            {!! Form::text('training_short_title_hindi', $crttrainings->training_short_title_hindi, [
                                                'class' => 'form-control',
                                                'id' => 'training_short_title_hindi',
                                                'placeholder' => trans('Enter Short Title Hindi'),
                                            ]) !!}
                                            <span style="color:red;font-size:12px" class="check-msg-hindi"> </span>
                                        </div>
                                    </div>
                                    <div class="col-12 col-lg-2 form-group">
                                        {!! Form::label('z', trans('labels.backend.crts.fields.training_competency_level'), [
                                            'class' => 'control-label require',
                                        ]) !!}
                                        <div class="form-validation-control" id="d12">{!! Form::select('competency_level', $training_competency_level, $crttrainings->competency_level, [
                                            'class' => 'form-control select2 js-example-placeholder-single',
                                            'multiple' => false,
                                            'required',
                                        ]) !!}
                                        </div>
                                    </div>

                                    <div class="col-12 col-lg-2 form-group">
                                        {!! Form::label('z', trans('labels.backend.crts.fields.tier_type'), ['class' => 'control-label require']) !!}
                                        <div class="form-validation-control" id="d12">{!! Form::select('tier', $tiertype, $crttrainings->tier, [
                                            'class' => 'form-control select2 js-example-placeholder-single',
                                            'multiple' => false,
                                            'required',
                                        ]) !!}
                                        </div>
                                    </div>
                                    @if ($multiple == '0')
                                        <div class="col-12 col-lg-2 form-group ">
                                            {!! Form::label('z', trans('labels.backend.crts.fields.batch_type'), ['class' => 'control-label require']) !!}
                                            <div class="form-validation-control" id="d12">{!! Form::select('batch', $batchtype, $crttrainings->batch, [
                                                'class' => 'form-control select2 js-example-placeholder-single',
                                                'multiple' => false,
                                                'required',
                                                'disabled',
                                            ]) !!}
                                            </div>
                                        </div>
                                    @else
                                        <div class="col-12 col-lg-2 form-group ">
                                            {!! Form::label('z', trans('labels.backend.crts.fields.batch_type'), ['class' => 'control-label require']) !!}
                                            <div class="form-validation-control" id="d12">{!! Form::select('batch', $batchtype, $crttrainings->batch, [
                                                'class' => 'form-control select2 js-example-placeholder-single',
                                                'multiple' => false,
                                                'required',
                                            ]) !!}
                                            </div>
                                        </div>
                                    @endif


                                </div>

                                <?php $description_length = 500; ?>
                                <div class="row">
                                    <div class="col-12 col-lg-12 form-group">
                                        {!! Form::label('z', trans('labels.backend.crts.fields.description'), ['class' => 'control-label require']) !!}
                                        <div class="form-validation-control" id="d10">
                                            {!! Form::textarea('description', $crttrainings->description, [
                                                'id' => 'cdescription',
                                                'class' => 'form-control restrictText',
                                                'rows' => 1,
                                                'placeholder' => trans('Enter Description'),
                                                'id' => 'description_training',
                                                'required',
                                                'onKeyDown' => 'textCounter(this,$description_length)',
                                                'onKeyUp' => "textCounter(this,'descriptionlength' ,$description_length)",
                                            ]) !!}</div>
                                        <div class="text-right"> <input id="descriptionlength"
                                                value="{{ config('self.assigned.course.description') }}"
                                                disabled="disabled"> Letters Left </div>
                                    </div>
                                </div>


                                <div class="row">
                                    <div class="col-12 col-lg-6 form-group fielddomainexperience">
                                        {!! Form::label('z', 'Job Responsbility Assigned', ['class' => 'control-label']) !!}
                                        <div class="form-group float-right mb-0">
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input work-ex-toggle" type="radio"
                                                    name="workex_text" id="work-ex-toggle1" value="0"
                                                    @if ($crttrainings->workex_text == 0) checked @endif autocomplete="off">
                                                <label class="form-check-label" for="work-ex-toggle1">Not
                                                    Required</label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input work-ex-toggle" type="radio"
                                                    name="workex_text" id="work-ex-toggle2" value="1"
                                                    @if ($crttrainings->workex_text == 1) checked @endif autocomplete="off">
                                                <label class="form-check-label" for="work-ex-toggle2">Required</label>
                                            </div>
                                        </div>
                                        <div class="form-validation-control">
                                            <input type="text" class="form-control workex_titles" name="workex_title"
                                                value="{{ $crttrainings->workex_title }}" autocomplete="off"
                                                @if ($crttrainings->workex_title == null) disabled @endif
                                                placeholder="Job Responsbility Assigned">
                                        </div>
                                    </div>
                                    <div class="col-2 col-lg-2 form-group">
                                        {!! Form::label('z', trans('labels.backend.crts.fields.feedback'), ['class' => 'control-label require']) !!}
                                        <select name="feedback" class="form-control">
                                            <option @if ($crttrainings->feedback == 'Yes') {{ 'selected' }} @endif
                                                value="Yes">Yes</option>
                                            <option @if ($crttrainings->feedback == 'No') {{ 'selected' }} @endif
                                                value="No">No</option>
                                        </select>
                                    </div>
                                    <div class="col-2 col-lg-3 form-group">
                                        {!! Form::label('z', 'Is test Part of Training', ['class' => 'control-label require']) !!}
                                        <div class="form-validation-control">
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input test_of_training" type="radio"
                                                    name="test_of_training" id="test_of_training1" required
                                                    @if ($crttrainings->test_of_training == 0) checked @endif value="0"
                                                    autocomplete="off">
                                                <label class="form-check-label" for="test_of_training1">No </label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input test_of_training" type="radio"
                                                    name="test_of_training" id="test_of_training2" required
                                                    value="1" autocomplete="off"
                                                    @if ($crttrainings->test_of_training == 1) checked @endif>
                                                <label class="form-check-label" for="test_of_training2">Yes</label>
                                            </div>
                                        </div>
                                    </div>


                                </div>

                                <button class="btn btn-primary nextBtn pull-right" type="button">Next</button>

                            </div>
                        </div>


                        <div class="row setup-content" id="step-2">
                            <div class="col-12">
                                <h5 style="text-align:right;">Step 2/4</h5>
                                <div class="row">
                                    <div class="col-12 col-lg-6 form-group">
                                        <fieldset class="scheduler-border">
                                            <legend class="scheduler-border">Internal Coordinator</legend>

                                            <div class="employee_code">
                                                <label for="z" class="control-label require">Select User by
                                                    Name / Emp.Code / Email</label>
                                                <div class="containerSelect" style="display: flex;margin-bottom: 15px;">
                                                    <div class="selectContainer" style="flex: 1;margin-right: 15px;">
                                                        <select class="form-control select2 js-example-placeholder-single "
                                                            id="userID" name="userID" tabindex="-1"
                                                            aria-hidden="true">
                                                            <option value="" selected>Select User</option>
                                                            @foreach ($usersList as $user)
                                                                <option class="traDet"
                                                                    value="{{ base64_encode($user->id) }}"
                                                                    data-empcode="{{ $user->emp_code }}"
                                                                    data-name="{{ $user->first_name }} {{ $user->last_name }}"
                                                                    data-email="{{ $user->email }}"
                                                                    data-state="{{ $user->state }}">
                                                                    {{ $user->first_name }}
                                                                    {{ $user->last_name }} | {{ $user->emp_code }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                    <button
                                                        class="btn btn-success pull-right verify verifyCoo"id="cooVerify"
                                                        type="button" style="margin: 0px;">Add</button>
                                                </div>

                                            </div>

                                            <table id="employeetblcoo" class="table table-bordered <?php if (isset($coordinatorint)) {
                                            } else {
                                                echo 'd-none';
                                            } ?>">
                                                <thead>
                                                    <tr>
                                                        <th>Emp code</th>
                                                        <th>Name</th>
                                                        <th>Email</th>
                                                        <th>State</th>
                                                        <th>Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($coordinatorint as $rc)
                                                        @if ($rc->internalexternal == 0)
                                                            <tr class='cooInt'>
                                                                <td><input type='hidden' class='coordinator'
                                                                        name='cooInternal[]'
                                                                        value='{{ $rc->emp_code }}' />{{ $rc->emp_code }}
                                                                </td>
                                                                <td>{{ $rc->first_name }}</td>
                                                                <td>{{ $rc->email }}</td>
                                                                <td>{{ $rc->state }}</td>
                                                                <td><span class='btn btn-danger removeIntCoo'
                                                                        empcode="{{ $rc->emp_code }}">Remove</span>
                                                                </td>
                                                            </tr>
                                                        @endif
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </fieldset>
                                    </div>
                                    <div class="col-12 col-lg-6 form-group external-coordinators">
                                        <fieldset class="scheduler-border">
                                            <legend class="scheduler-border">External Coordinator</legend>
                                            <div class="row">
                                                <div class="col-12 col-md-8 col-lg-8 ">
                                                </div>
                                                <div class="col-12 col-md-3 col-lg-3">
                                                    <button type="button" class="btn btn-primary"
                                                        style="margin-bottom: 0px;" data-toggle="modal"
                                                        data-title="Coordinator" id="Modalcoordinator"
                                                        data-target="#exampleModalfaculty">
                                                        Add Coordinator
                                                    </button><br />
                                                    <span style="color:red;font-size:12px;margin-left: 8px;">(If not exists
                                                        in list)</span>
                                                </div>
                                            </div>
                                            <div class="coordinatorSelect" style="display: flex;margin-bottom: 15px;">
                                                <div class="employee_inst_faculty ">

                                                    {!! Form::label('z', trans('labels.backend.crts.fields.instituteIndustry'), ['class' => 'control-label']) !!}
                                                    <select class="form-control js-example-placeholder-single"
                                                        id="Institute_Cooexternal"
                                                        name="cooExternal[instituteIndustry][]">
                                                        <option value="" selected="">Select Institute / Industry
                                                        </option>
                                                        @foreach ($instituteIndustry as $key => $institute)
                                                            <option value="{{ $institute->venue_id }}"
                                                                data-institute="{{ $institute->name }}"
                                                                data-instituteId="{{ $institute->venue_id }}">
                                                                {{ $institute->name }}</option>
                                                        @endforeach
                                                    </select>
                                                    <label for="z" class="control-label">Coordinator</label>
                                                    <select class="form-control js-example-placeholder-single faculty_co"
                                                        id="Faculty_Cooexternal" name="cooExternal[faculty][]">
                                                        <option value="">Please Select</option>
                                                        <select>

                                                            <button
                                                                class="btn btn-success pull-right verify verifyCooexternal"
                                                                id="cooexternalVerify" type="button"
                                                                style="margin: 0px;">Add</button>
                                                </div>
                                            </div>

                                            <table id="employeetblcooexternal"
                                                class="table table-bordered <?php if (isset($coordinatorint)) {
                                                } else {
                                                    echo 'd-none';
                                                } ?>">
                                                <thead>
                                                    <tr>
                                                        <th>Institute</th>
                                                        <th>Name</th>
                                                        <th>Email</th>
                                                        <th>Mobile</th>
                                                        <th>Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($cooFacultyArr as $rc)
                                                        @if ($rc->internalexternal == 1)
                                                            <tr class='cooInt'>
                                                                <td><input type="hidden" class="coordinator"
                                                                        name="cooExternal[instituteIndustry][]"
                                                                        value="{{ $rc->industry_id }}">{{ $rc->industryname }}
                                                                </td>
                                                                <td><input type="hidden" class="coordinator"
                                                                        name="cooExternal[faculty][]"
                                                                        value="{{ $rc->faculty_id }}">{{ $rc->facultyname }}
                                                                </td>
                                                                <td>{{ $rc->email }}</td>
                                                                <td>{{ $rc->mobile }}</td>
                                                                <td><span class="btn btn-danger removeIntcooexternal"
                                                                        empid="{{ $rc->faculty_id }}">Remove</span>
                                                                </td>
                                                            </tr>
                                                        @endif
                                                    @endforeach
                                                </tbody>
                                            </table>

                                        </fieldset>
                                    </div>
                                </div>
                                <button class="btn btn-primary nextBtn pull-right" type="button">Next</button>
                            </div>
                        </div>


                        <div class="row setup-content" id="step-3">
                            <div class="col-md-12">
                                <h5 style="text-align:right;">Step 3/4</h5>
                                <div class="row">
                                    <div class="col-12 col-lg-6 form-group">
                                        <fieldset class="scheduler-border">
                                            <legend class="scheduler-border">Internal Resource Person</legend>

                                            <div class="employee_code_resource employee_code">

                                                <label for="z" class="control-label require">Select User by
                                                    Name / Emp.Code / Email</label>
                                                <div class="containerSelect" style="display: flex;margin-bottom: 15px;">
                                                    <div class="selectContainer" style="flex: 1;margin-right: 15px;">
                                                        <select class="form-control select2 js-example-placeholder-single "
                                                            id="userIDverifyRes" name="userID" tabindex="-1"
                                                            aria-hidden="true">
                                                            <option value="" selected>Select User</option>
                                                            @foreach ($usersList as $user)
                                                                <option class="traDet"
                                                                    value="{{ base64_encode($user->id) }}"
                                                                    data-empcode="{{ $user->emp_code }}"
                                                                    data-name="{{ $user->first_name }} {{ $user->last_name }}"
                                                                    data-email="{{ $user->email }}"
                                                                    data-state="{{ $user->state }}">
                                                                    {{ $user->first_name }}
                                                                    {{ $user->last_name }} | {{ $user->emp_code }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                    <button class="btn btn-success pull-right verify verifyRes"
                                                        id="resVerify" type="button" style="margin: 0px;">Add</button>
                                                </div>
                                            </div>

                                            <table id="employeetbl" class="table table-bordered <?php if (isset($resourceint)) {
                                            } else {
                                                echo 'd-none';
                                            } ?>">
                                                <thead>
                                                    <tr>
                                                        <th>Emp code</th>
                                                        <th>Name</th>
                                                        <th>Email</th>
                                                        <th>State</th>
                                                        <th>Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($resourceint as $rc)
                                                        @if ($rc->internalexternal == 0)
                                                            <tr class='resInt'>
                                                                <td><input type='hidden' class='resource'
                                                                        name='resourceInternal[]'
                                                                        value='{{ $rc->emp_code }}' />{{ $rc->emp_code }}
                                                                </td>
                                                                <td>{{ $rc->first_name }}</td>
                                                                <td>{{ $rc->email }}</td>
                                                                <td>{{ $rc->state }}</td>
                                                                <td><span class='btn btn-danger removeIntRes'
                                                                        empcode="{{ $rc->emp_code }}">Remove</span>
                                                                </td>
                                                            </tr>
                                                        @endif
                                                    @endforeach
                                                </tbody>
                                            </table>

                                        </fieldset>
                                    </div>
                                    <div class="col-12 col-lg-6 form-group external-resource-persons">
                                        <fieldset class="scheduler-border">
                                            <legend class="scheduler-border">External Resource Person</legend>
                                            <div class="row">
                                                <div class="col-12 col-md-8 col-lg-8 ">
                                                </div>
                                                <div class="col-12 col-md-3 col-lg-3 ">
                                                    <button type="button" class="btn btn-primary"
                                                        style="margin-bottom: 0px;" data-toggle="modal"
                                                        data-title="Faculty" id="Modalfaculty"
                                                        data-target="#exampleModalfaculty">
                                                        Add New Faculty
                                                    </button>
                                                    <span style="color:red;font-size:12px;margin-left: 8px;">(If not exists
                                                        in list)</span>
                                                </div>
                                            </div>
                                            <div class="externalSelect" style="display: flex;margin-bottom: 15px;">
                                                <div class="employee_inst_faculty_resource">
                                                    {!! Form::label('z', trans('labels.backend.crts.fields.instituteIndustry'), ['class' => 'control-label']) !!}
                                                    <select class="form-control js-example-placeholder-single"
                                                        id="Institute_Resource"
                                                        name="resourceExternal[instituteIndustry][]">
                                                        <option value="" selected="">Select Institute / Industry
                                                        </option>
                                                        @foreach ($instituteIndustry as $key => $institute)
                                                            <option value="{{ $institute->venue_id }}"
                                                                data-institute="{{ $institute->name }}"
                                                                data-instituteId="{{ $institute->venue_id }}">
                                                                {{ $institute->name }}</option>
                                                        @endforeach
                                                    </select>
                                                    {!! Form::label('z', trans('labels.backend.crts.fields.faculty'), ['class' => 'control-label']) !!}
                                                    <select
                                                        class="form-control js-example-placeholder-single faculty_co_external"
                                                        id="Faculty_Resource" name="resourceExternal[faculty][]">
                                                        <option value="">Please Select</option>
                                                        <select>
                                                            <button
                                                                class="btn btn-success pull-right verify verifyResource"
                                                                id="resourceFaculty" type="button"
                                                                style="margin: 0px;">Add</button>
                                                </div>
                                            </div>
                                            <table id="employeetblexternal"
                                                class="table table-bordered <?php if (isset($recFacultyArr)) {
                                                } else {
                                                    echo 'd-none';
                                                } ?>">
                                                <thead>
                                                    <tr>
                                                        <th>Institute</th>
                                                        <th>Name</th>
                                                        <th>Email</th>
                                                        <th>Mobile</th>
                                                        <th>Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($recFacultyArr as $rc)
                                                        @if ($rc->internalexternal == 1)
                                                            <tr class='cooInt'>
                                                                <td><input type="hidden" class="coordinator"
                                                                        name="resourceExternal[instituteIndustry][]"
                                                                        value="{{ $rc->industry_id }}">{{ $rc->industryname }}
                                                                </td>
                                                                <td><input type="hidden" class="coordinator"
                                                                        name="resourceExternal[faculty][]"
                                                                        value="{{ $rc->faculty_id }}">{{ $rc->facultyname }}
                                                                </td>
                                                                <td>{{ $rc->email }}</td>
                                                                <td>{{ $rc->mobile }}</td>
                                                                <td><span class="btn btn-danger removeIntexternal"
                                                                        empid="{{ $rc->faculty_id }}">Remove</span>
                                                                </td>
                                                            </tr>
                                                        @endif
                                                    @endforeach
                                                </tbody>
                                            </table>

                                        </fieldset>
                                    </div>
                                </div>
                                <button class="btn btn-primary nextBtn pull-right" type="button">Next</button>
                            </div>
                        </div>
                        <div class="row setup-content" id="step-4">
                            <div class="col-md-12">
                                <h5>Step 4/4</h5>
                                <div class="row">
                                    <div class="col-12 col-lg-12">
                                        <h4 class="page-title d-inline">{!! Form::label('z', trans('labels.backend.crts.fields.nominne'), ['class' => 'control-label']) !!}</h5>
                                    </div>
                                </div>

                                <div class="row nomDiv" @if ($crttrainings->nomination_required == 0 || $crttrainings->nomination_required == 2) style="display:none" @endif>
                                    @if ($crttrainings->lastnominne == null)
                                        <div class="col-12 col-lg-3 form-group">
                                            {!! Form::label('z', trans('labels.backend.crts.fields.lastnominne'), ['class' => 'control-label require']) !!}
                                            <div class="form-validation-control" id="d121">{!! Form::text('lastnominne', '', [
                                                'class' => 'form-control date last_nomination ln123 hasDatepicker',
                                                'placeholder' => trans('labels.backend.courses.fields.last_nomination') . ' (Ex . 2019-01-01)',
                                                'autocomplete' => 'off',
                                            ]) !!}
                                            </div>
                                        </div>
                                        <div class="col-12 col-lg-3 form-group">
                                            {!! Form::label('z', trans('labels.backend.crts.fields.lastapproval'), ['class' => 'control-label require']) !!}
                                            <div class="form-validation-control" id="d121">{!! Form::text('last_approval', '', [
                                                'class' => 'form-control date last_approval ln123 hasDatepicker',
                                                'placeholder' => trans('labels.backend.courses.fields.last_approval') . ' (Ex . 2019-01-01)',
                                                'autocomplete' => 'off',
                                            ]) !!}
                                                <span style="color:red;font-size:12px">(for Training coordinator after
                                                    consultation with SIO)</span>
                                            </div>
                                        </div>
                                    @else
                                        <div class="col-12 col-lg-3 form-group">
                                            {!! Form::label('z', trans('labels.backend.crts.fields.lastnominne'), ['class' => 'control-label require']) !!}
                                            <div class="form-validation-control" id="d121">{!! Form::text('lastnominne', date('Y-m-d', strtotime($crttrainings->lastnominne)), [
                                                'class' => 'form-control date last_nomination ln123 hasDatepicker',
                                                'placeholder' => trans('labels.backend.courses.fields.last_nomination') . ' (Ex . 2019-01-01)',
                                                'autocomplete' => 'off',
                                                'required',
                                            ]) !!}
                                            </div>
                                        </div>
                                        <div class="col-12 col-lg-3 form-group">
                                            {!! Form::label('z', trans('labels.backend.crts.fields.lastapproval'), ['class' => 'control-label require']) !!}
                                            <div class="form-validation-control" id="d121">{!! Form::text('last_approval', date('Y-m-d', strtotime($crttrainings->last_approval)), [
                                                'class' => 'form-control date last_approval ln123 hasDatepicker',
                                                'placeholder' => trans('labels.backend.courses.fields.last_approval') . ' (Ex . 2019-01-01)',
                                                'autocomplete' => 'off',
                                                'required',
                                            ]) !!}
                                                <span style="color:red;font-size:12px">(for Training coordinator after
                                                    consultation with SIO)</span>
                                            </div>
                                        </div>
                                    @endif

                                </div>

                                <div class="row">
                                    <div class="col-12 col-lg-6 form-group">
                                        {!! Form::label('z', trans('labels.backend.crts.fields.timing'), ['class' => 'control-label require']) !!}

                                        <select name="timing" class="form-control select2 js-example-placeholder-single"
                                            required>
                                            <option
                                                {{ old('timing', $crttrainings->timing) == 'Half Day' ? 'selected' : '' }}
                                                value="Half Day">Half Day</option>
                                            <option
                                                {{ old('timing', $crttrainings->timing) == 'Full Day' ? 'selected' : '' }}
                                                value="Full Day">Full Day</option>
                                        </select>

                                    </div>

                                </div>
                                <div class="row">
                                    <div class="col-12 col-lg-12">
                                        <h4 class="page-title d-inline">{!! Form::label('z', trans('labels.backend.crts.fields.timings'), ['class' => 'control-label']) !!}</h5>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-12 col-lg-6 form-group">

                                        {!! Form::label('z', trans('labels.backend.crts.fields.startdate'), ['class' => 'control-label require']) !!}
                                        <div class="form-validation-control" id="d13">{!! Form::text('start_date', date('Y-m-d H:i', strtotime($crttrainings->startdate)), [
                                            'class' => 'form-control date startDate hasDatepicker',
                                            'placeholder' => trans('labels.backend.courses.fields.start_date') . ' (Ex . 2019-01-01 00:00)',
                                            'autocomplete' => 'off',
                                            'required',
                                            'id' => 'startDate',
                                        ]) !!}
                                        </div>
                                    </div>
                                    <div class="col-12 col-lg-6 form-group">
                                        {!! Form::label('z', trans('labels.backend.crts.fields.enddate'), ['class' => 'control-label require']) !!}
                                        <div class="form-validation-control" id="d14">{!! Form::text('end_date', date('Y-m-d H:i', strtotime($crttrainings->enddate)), [
                                            'class' => 'form-control date endDate hasDatepicker',
                                            'placeholder' => trans('labels.backend.courses.fields.end_date') . ' (Ex . 2019-01-01 00:00)',
                                            'autocomplete' => 'off',
                                            'required',
                                            'id' => 'endDate',
                                        ]) !!}
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-12 col-lg-6 form-group">
                                        <label class="control-label">Status</label>
                                        <select class="form-control select2" name="status">
                                            <option value="0"
                                                {{ old('status', $crttrainings->status) == '0' ? 'selected' : '' }}>Unpublish
                                            </option>
                                            <option value="1"
                                                {{ old('status', $crttrainings->status) == '1' ? 'selected' : '' }}>
                                                Publish</option>
                                                <option value="2"
                                                {{ old('status', $crttrainings->status) == '2' ? 'selected' : '' }}>Tentative</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-12 col-lg-12">
                                        <div class="form-group row justify-content-center">
                                            <div class="col-4">
                                                {{ form_cancel(route('admin.crt.index'), __('buttons.general.cancel')) }}
                                                {{ form_submit(__('buttons.general.crud.update')) }}
                                            </div>
                                        </div>
                                        <!--col-->
                                    </div>
                                </div>
                            </div>

                        </div>
                        {{ html()->closeModelForm() }}
                        <!-------------------------------------- wizard end ------------------------------------------------------------------>

                        <!---------new Faculty------->

                        <div class="modal fade bd-example-modal-xl" id="exampleModalfaculty" tabindex="-1"
                            role="dialog" aria-labelledby="myExtraLargeModalLabel" aria-hidden="true">
                            <div class="modal-dialog modal-xl" role="document">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="exampleModalLabel">Add New <span
                                                class="modeltitle"></span> <br /> <span class="errormsg"
                                                style="color: red;"></span></h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                    <div class="modal-body">
                                        <form id="cform">
                                        <div class="form-group">
                                            <div class="row">
                                                <div class="col-md-4">

                                                    <label class="control-label require">Institute / Industry</label>
                                                    <select class="form-control" name="institute_industry_id"
                                                        id="institute_industry_id">
                                                        <option value="" selected>Select Institute / Industry
                                                        </option>
                                                        @foreach ($instituteIndustry as $institute)
                                                            <option value="{{ $institute->venue_id }}">
                                                                {{ $institute->name }}</option>
                                                        @endforeach
                                                    </select>

                                                    </div>
                                                    <div class="col-md-4">
                                                        <label for="recipient-name"
                                                            class="col-form-label require">Name:</label>
                                                        <input type="text" class="form-control restrict"
                                                            id="name" name="name" maxlength="50">
                                                    </div>
                                                    <div class="col-md-4">
                                                        <label for="recipient-name" class="col-form-label require">Hindi
                                                            Name:</label>
                                                        <input type="text" class="form-control " id="name_hindi"
                                                            name="name_hindi">
                                                    </div>


                                                </div>
                                                <div class="form-group">
                                                    <div class="row">
                                                        <div class="col-md-4">
                                                            <label for="recipient-designation"
                                                                class="col-form-label require">Designation:</label>
                                                            <input type="text" class="form-control restrict"
                                                                id="designation" name="designation" maxlength="70">
                                                        </div>
                                                        <div class="col-md-4">
                                                            <label for="recipient-designation"
                                                                class="col-form-label require">Hindi Designation:</label>
                                                            <input type="text" class="form-control"
                                                                id="designation_hindi" name="designation_hindi">
                                                        </div>
                                                        <div class="col-md-4">
                                                            <label for="recipient-mobile"
                                                                class="col-form-label require">Mobile:</label>
                                                            <input type="text" class="form-control mobile"
                                                                id="mobile" name="mobile" maxlength="10">
                                                        </div>


                                                    </div>
                                                </div>
                                                <div class="form-group">
                                                    <div class="row">
                                                        <div class="col-md-4">
                                                            <label for="recipient-email"
                                                                class="col-form-label require">Email:</label>
                                                            <label id="error_email" style="color: red;"></label>

                                                            <input type="email" class="form-control email"
                                                                id="email" name="email" maxlength="100">
                                                        </div>
                                                        <div class="col-md-4">
                                                            <label for="recipient-address"
                                                                class="col-form-label require">Address:</label>
                                                            <input type="text" class="form-control restrict"
                                                                id="address" name="address">
                                                        </div>
                                                        <div class="col-md-4">
                                                            <label class="control-label require">Subjects</label>
                                                            <select class="form-control" name="subject_id"
                                                                id="subject_id">
                                                                <option value="" selected>Select Subjects</option>
                                                                @foreach ($subjects as $subject)
                                                                    <option value="{{ $subject->id }}">
                                                                        {{ $subject->name }}
                                                                    </option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>

                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary"
                                                    data-dismiss="modal">Close</button>
                                                <button type="button" class="btn btn-primary"
                                                    id="new-faculty">Submit</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>


                            <!------- modal start---------------------->
                            <div id="getmodal" class="modal fade">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h4 class="modal-title">Verified Result</h4>
                                        </div>
                                        <div class="modal-body">
                                            <table id="employeetb" class="table table-bordered">
                                                <thead>
                                                    <tr>
                                                        <th>Emp Code</th>
                                                        <th>Name</th>
                                                        <th>Email</th>
                                                        <th>Contact No</th>
                                                    </tr>
                                                </thead>
                                                <tbody>

                                                </tbody>
                                            </table>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-primary clbutton"
                                                data-dismiss="modal">Close</button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!------- modal end---------------------->

                        </div>
                    </div>
                </div>
            </div>
            

        @endsection
        @push('after-scripts')
           

            <script src="{{ asset('plugins/jqueryui-datetimepicker/jquery.datetimepicker.full.min.js') }}"></script>

            <script>

$(".selectpicker").selectpicker({
        noneSelectedText : 'Please select'
    });

                $("#title_training").keyup(function() {
                    var Text = $(this).val();
                    $("#description_training").val(Text);
                });

                $(function() { //<-- wrapped here
                    $('.restrictInput').on('input', function() {
                        this.value = this.value.replace(/[^a-zA-Z0-9()-:-\s]/g,
                            ''); //<-- replace all other than given set of values
                    });
                    $('.restrictText').on('textarea', function() {
                        this.value = this.value.replace(/[^a-zA-Z0-9()-:-\s]/g,
                            ''); //<-- replace all other than given set of values
                    });
                    $('.number').on('input', function() {
                        this.value = this.value.replace(/[^a-zA-Z0-9]/g,
                            ''); //<-- replace all other than given set of values
                    });
                });
            </script>
            <script type="text/javascript">
                function textCounter(field, cnt, maxlimit) {
                    var cntfield = document.getElementById(cnt)
                    if (field.value.length > maxlimit) // if too long...trim it!
                        field.value = field.value.substring(0, maxlimit);
                    // otherwise, update 'characters left' counter
                    else
                        cntfield.value = maxlimit - field.value.length;
                }

                $(document).ready(function() {

                    if ($("#slot").hasClass("d-none")) {
                        var timing = $('select[name="timing"]').val();
                        if (timing == "Half Day") {
                            $(".time_slot").attr("required", "true");
                            $("#slot").removeClass('d-none');
                        } else {
                            $(".time_slot").removeAttr("required");
                            $("#slot").addClass('d-none');
                        }
                    }

                    if ($(".last_nomination").val() == "") {
                        $('.startDate').prop('disabled', true);
                        $('.endDate').prop('disabled', true);
                    } else {
                        $('.startDate').prop('disabled', false);
                        $('.endDate').prop('disabled', false);
                    }

                    $(".work-ex-toggle").on('change', function() {
                        if ($(this).val() == 0) {
                            $(this).closest('.row').find('.workex_titles').attr('disabled', true);
                        } else {
                            $(this).closest('.row').find('.workex_titles').attr('disabled', false);
                        }
                    });
                    $(".crt_form").submit(function(e) {
                        var title = $("input[name='title']").val();

                        /*For Coordinator Validation*/
                        var cooInternal = $("input[name='cooInternal[]']").map(function() {
                            return $(this).val();
                        }).get();
                        var cooInstInd = $('select[name="cooExternal[\'instituteIndustry\'][]"]').map(function() {
                            return $(this).val();
                        }).get();
                        var cooFaculty = $('select[name="cooExternal[\'faculty\'][]"]').map(function() {
                            return $(this).val();
                        }).get();

                        var cooIntCnt = 0;
                        $.each(cooInternal, function(cooInternalKey, cooInternalVal) {
                            if (cooInternalVal == "") {
                                cooIntCnt = cooIntCnt + 1;
                            }
                        });
                        var cooInstCnt = 0;
                        $.each(cooInstInd, function(cooInstKey, cooInstVal) {
                            if (cooInstVal == "") {
                                cooInstCnt = cooInstCnt + 1;
                            }
                        });
                        var cooFacCnt = 0;
                        $.each(cooFaculty, function(cooFacKey, cooFacVal) {
                            if (cooFacVal == "") {
                                cooFacCnt = cooFacCnt + 1;
                            }
                        });

                        if (cooIntCnt != 0 && cooInstCnt != 0 && cooFacCnt != 0) {
                            jQuery('.crt_form').before(
                                '<div class="alert alert-danger" role="alert"><button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">X</span></button>Internal or External Coordinator must be require.<br></div>'
                            );
                            return false;
                        }


                        /*For Resourse Person Validation*/
                        var resInternal = $("input[name='resourceInternal[]']").map(function() {
                            return $(this).val();
                        }).get();
                        var resInstInd = $('select[name="resourceExternal[\'instituteIndustry\'][]"]').map(
                            function() {
                                return $(this).val();
                            }).get();
                        var resFaculty = $('select[name="resourceExternal[\'faculty\'][]"]').map(function() {
                            return $(this).val();
                        }).get();

                        var resIntCnt = 0;
                        $.each(resInternal, function(resInternalKey, resInternalVal) {
                            if (resInternalVal == "") {
                                resIntCnt = resIntCnt + 1;
                            }
                        });
                        var resInstCnt = 0;
                        $.each(resInstInd, function(resInstKey, resInstVal) {
                            if (resInstVal == "") {
                                resInstCnt = resInstCnt + 1;
                            }
                        });
                        var resFacCnt = 0;
                        $.each(resFaculty, function(resFacKey, resFacVal) {
                            if (resFacVal == "") {
                                resFacCnt = resFacCnt + 1;
                            }
                        });

                        if (resIntCnt != 0 && resInstCnt != 0 && resFacCnt != 0) {
                            jQuery('.crt_form').before(
                                '<div class="alert alert-danger" role="alert"><button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">X</span></button>Internal or External Resource Person must be require.<br></div>'
                            );
                            return false;
                        }



                        var cooInternal = $("input[name='cooInternal[]']").map(function() {
                            return $(this).val();
                        }).get();
                        var cooArray = cooInternal.sort();
                        var cooDuplicate = [];
                        for (var i = 0; i < cooArray.length - 1; i++) {
                            if (cooArray[i + 1] == cooArray[i]) {
                                cooDuplicate.push(cooArray[i]);
                            }
                        }
                        if (cooDuplicate.length > 0) {
                            jQuery('.crt_form').before(
                                '<div class="alert alert-danger" role="alert"><button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">X</span></button>The Employee Code must be unique.<br></div>'
                            );
                            return false;
                        }
                        /*Resource Person*/
                        var resourceInternal = $("input[name='resourceInternal[]']").map(function() {
                            return $(this).val();
                        }).get();
                        var resourceArray = resourceInternal.sort();
                        var resourceDuplicate = [];
                        for (var i = 0; i < resourceArray.length - 1; i++) {
                            if (resourceArray[i + 1] == resourceArray[i]) {
                                resourceDuplicate.push(resourceArray[i]);
                            }
                        }
                        if (resourceDuplicate.length > 0) {
                            jQuery('.crt_form').before(
                                '<div class="alert alert-danger" role="alert"><button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true"> </span></button>The Employee Code must be unique.<br></div>'
                            );
                            return false;
                        }
                    });

                    $("input[name='cooInternal[]']").keyup(function() {
                        $(':input[type="submit"]').prop('disabled', false);
                    });
                    $("input[name='resourceInternal[]']").keyup(function() {
                        $(':input[type="submit"]').prop('disabled', false);
                    });
                    $("input[name='title']").keyup(function() {
                        $(':input[type="submit"]').prop('disabled', false);
                    });
                    $("textarea[name='description']").keyup(function() {
                        $(':input[type="submit"]').prop('disabled', false);
                    });

                    /* ------------------------------ Rishabh Modified 28-Apr-2022 ------------------------------------*/

                    /* DateTimePicker Input restrictions */
                    $('input.last_nomination:eq(0)').on('change', function() {

                        if (new Date(jQuery('.last_approval:eq(0)').val()) < new Date($(this).val())) {

                            $(this).val("");

                        }


                    });

                    $('input.last_approval:eq(0)').on('change', function() {

                        if (new Date(jQuery('input.last_nomination:eq(0)').val()) > new Date($(this).val()) ||
                            new Date(jQuery('.startDate:eq(0)').val()) < new Date($(this).val())) {

                            $(this).val("");

                        }

                    });

                    $('input.startDate:eq(0)').on('change', function() {
                        /* If date is less than approval date or greater than start date*/
                        if (new Date(jQuery('input.last_approval:eq(0)').val()) > new Date($(this).val()) ||
                            new Date(jQuery('.endDate:eq(0)').val()) < new Date($(this).val())) {

                            $(this).val("");

                        }
                    });

                    $('input.endDate:eq(0)').on('change', function() {
                        /* If date is less than approval date or less than start date  */
                        if (new Date(jQuery('input.last_approval:eq(0)').val()) > new Date($(this).val()) ||
                            new Date(jQuery('.startDate:eq(0)').val()) > new Date($(this).val())) {

                            $(this).val("");

                        }
                    });

                    /* Disable Start and End dates if nomination and approval dates are not entered */
                    $(document).on('change', '.ln123', function() {
                        var flag = 1;
                        $('input.ln123').each(function(key, value) {
                            $(value).val() == "" ? flag = 0 : false;
                        });
                        if (flag == 0) {
                        $('.last_approval').val("");  
                        // $('.startDate').prop('disabled', true).val("");
                           // $('.endDate').prop('disabled', true).val("");
                        } else {
                        $('.last_approval').prop('disabled', false);   
                        // $('.startDate').prop('disabled', false);
                            //$('.endDate').prop('disabled', false);
                        }
                    });

                    $('.last_nomination:eq(0)').datetimepicker({
                        autoclose: true,
                        minDate: 0,
                        format: "Y-m-d",
                        onShow: function(ct) {
                            this.setOptions({
                                maxDate: jQuery('.last_nomination:eq(1)').val() ? jQuery(
                                    '.last_nomination:eq(1)').val() : false,
                            });
                        },
                        timepicker: false,
                    });
                    $('.last_approval:eq(0)').datetimepicker({
                        autoclose: true,
                        minDate: 0,
                        format: "Y-m-d",
                        onShow: function(ct) {
                            this.setOptions({
                                minDate: jQuery('.last_nomination:eq(0)').val() ? jQuery(
                                    '.last_nomination:eq(0)').val() : false,
                                defaultDate: jQuery('.last_nomination:eq(0)').val() ? jQuery(
                                    '.last_nomination:eq(0)').val() : false,
                                defaultTime: jQuery('.last_nomination:eq(0)').val() ? new Date(jQuery(
                                    '.last_nomination:eq(0)').val()).getHours() + ":" + new Date(
                                    jQuery('.last_nomination:eq(0)').val()).getMinutes() : false,
                            });
                        },
                        timepicker: false,
                    });


                    $(".startDate").datetimepicker({
                        autoclose: true,
                        format: "Y-m-d H:i",
                        onShow: function(ct) {
                            this.setOptions({
                                minDate: jQuery('.last_approval:eq(0)').val() ? jQuery(
                                    '.last_approval:eq(0)').val() : false,
                                maxDate: jQuery('.endDate:eq(0)').val() ? jQuery('.endDate:eq(0)')
                                    .val() : false,
                                defaultDate: jQuery('.last_nomination:eq(1)').val() ? jQuery(
                                    '.last_nomination:eq(1)').val() : false,
                                defaultTime: jQuery('.last_nomination:eq(1)').val() ? new Date(jQuery(
                                    '.last_nomination:eq(1)').val()).getHours() + ":" + new Date(
                                    jQuery('.last_nomination:eq(1)').val()).getMinutes() : false,
                            })
                        },
                        timepicker: true,
                    });

                    $(".endDate").datetimepicker({
                        autoclose: true,
                        format: "Y-m-d H:i",
                        onShow: function(ct) {
                            this.setOptions({
                                minDate: jQuery('.startDate:eq(0)').val() ? jQuery('.startDate:eq(0)')
                                    .val() : false,
                                defaultDate: jQuery('.startDate:eq(0)').val() ? jQuery(
                                    '.startDate:eq(0)').val() : false,
                                defaultTime: jQuery('.startDate:eq(0)').val() ? new Date(jQuery(
                                    '.startDate:eq(0)').val()).getHours() + ":" + new Date(jQuery(
                                    '.startDate:eq(0)').val()).getMinutes() : false,
                            })
                        },
                        timepicker: true,
                    });



                    /* ------------------------------ Rishabh Modified End 28-Apr-2022 ------------------------------------*/

                });
            </script>
            <script type="text/javascript">
                $(document).ready(function() {
                    var APP_URL = {!! json_encode(url('/')) !!};

                    $("#training_short_title").on("focusout", function(e){
                        var training_short_title = $("#training_short_title").val();
                        checkShortTitle('training_short_title',training_short_title)
                    });
                    $("#training_short_title_hindi").on("focusout", function(e){
                        var training_short_title_hindi =  $("#training_short_title_hindi").val();
                        checkShortTitle('training_short_title_hindi',training_short_title_hindi)
                    });

                    function checkShortTitle(type,short_title) {
                    var crt_id = '{{$crttrainings->id}}';
                        $.ajax({
                            url: '{{ route('admin.crt.check-short-title') }}',
                            type: "POST",
                            data: {
                                'type': type,
                                'short_title': short_title,
                                'crt_id': crt_id,
                                '_token': '{{ csrf_token() }}'
                            },
                            success: function(res) {
                                if (res.count == 1) {
                                    if (res.type == 'Hindi') {
                                        $('.check-msg-hindi').html(res.msg);
                                        $('.check-msg').html('');
                                        $("#training_short_title_hindi").val('');
                                       
                                    }

                                    if (res.type == 'Title') {
                                        $('.check-msg').html(res.msg);
                                        $('.check-msg-hindi').html('');
                                        $("#training_short_title").val('');
                                      
                                    }
                                   
                                } else {
                                    $('.check-msg').html('');
                                    $('.check-msg-hindi').html('');
                                }
                            }
                        });
                    }


                    /*For Coordinator*/
                    $('select[name="cooExternal[instituteIndustry][]"]').on('change', function() {
                        var insIndId = $(this).val();
                        //$(':input[type="submit"]').prop('disabled', false);
                        var test = $(this).next().next();
                        if (insIndId) {
                            $.ajax({
                                url: APP_URL + '/user/crt/faculty-ajax/' + insIndId,
                                type: "GET",
                                dataType: "json",
                                success: function(data) {
                                    var facultyHtml = '<option value="">Please select</option>';
                                    $.each(data, function(key, val) {
                                        facultyHtml += '<option value="' + val.id +
                                            '" empid="' + val.id + '" data-name="' + val.name +
                                            '" data-email="' + val.email + '" data-mobile="' +
                                            val.mobile + '">' + val.name +
                                            '</option>';
                                    });
                                    test.html(facultyHtml);
                                    //test.prop('required', true);
                                }
                            });
                        }
                    });

                    /*For Resource Person*/
                    $('select[name="resourceExternal[instituteIndustry][]"').on('change', function() {
                        var insIndId = $(this).val();
                        $(':input[type="submit"]').prop('disabled', false);
                        var test = $(this).next().next();
                        if (insIndId) {
                            $.ajax({
                                url: APP_URL + '/user/crt/faculty-ajax/' + insIndId,
                                type: "GET",
                                dataType: "json",
                                success: function(data) {
                                    var facultyHtml = '<option value="">Please select</option>';
                                    $.each(data, function(key, val) {
                                        facultyHtml += '<option value="' + val.id +
                                            '" empid="' + val.id + '" data-name="' + val.name +
                                            '" data-email="' + val.email + '" data-mobile="' +
                                            val.mobile + '">' + val.name +
                                            '</option>';
                                    });
                                    test.html(facultyHtml);
                                    //test.prop('required', true);
                                }
                            });
                        }
                    });
                    $('select[name="category_id"]').on('change', function() {
                        $("#d5").removeClass("has-error");
                    });
                    $('select[name="year_id"]').on('change', function() {
                        $("#d6").removeClass("has-error");
                    });
                    $('select[name="city_id"]').on('change', function() {
                        $("#d7").removeClass("has-error");
                    });
                    $('select[name="venue_id"]').on('change', function() {
                        $("#d8").removeClass("has-error");
                    });
                    $('select[name="training_for"]').on('change', function() {
                        $("#d11").removeClass("has-error");
                    });
                    $('select[name="training_type"]').on('change', function() {
                        $("#d12").removeClass("has-error");
                    });

                    $("input[name='title']").keypress(function() {
                        $("#d9").removeClass("has-error");
                    });
                    $("textarea[name='description").keypress(function() {
                        $("#d10").removeClass("has-error");
                    });
                    $("input[name='start_date']").click(function() {
                        $("#d13").removeClass("has-error");
                    });
                    $("input[name='end_date']").click(function() {
                        $("#d14").removeClass("has-error");
                    });

                    $('input[name="lastnominne"]').click(function() {
                        $("#d121").removeClass("has-error");
                    });
                    $('select[name="department_id"]').on('change', function() {
                        $("#d1").removeClass("has-error");
                        var departmentID = $(this).val();
                        if (departmentID) {
                            $.ajax({
                                url: APP_URL + '/user/crt/office-ajax/' + departmentID,
                                type: "GET",
                                dataType: "json",
                                success: function(data) {
                                    var trackHtml = '<option value="">Please select</option>';
                                    var yearHtml = '<option value="">Please select</option>';
                                    var levelHtml = '<option value="">Please select</option>';
                                    var institute_industryHtml =
                                        '<option value="">Please select</option>';
                                    var facultyHtml = '<option value="">Please select</option>';
                                    var training_typesHtml = '<option value="">Please select</option>';
                                    var office_locationHtml = '<option value="">Please select</option>';
                                    $.each(data, function(stdkey, stdValue) {
                                        $.each(stdValue, function(key, val) {
                                            if (stdkey == "tracks") {
                                                trackHtml += '<option value="' + key +
                                                    '">' + val + '</option>';
                                            }
                                            if (stdkey == "years") {
                                                yearHtml += '<option value="' + key +
                                                    '">' + val + '</option>';
                                            }
                                            if (stdkey == "level") {
                                                levelHtml += '<option value="' + key +
                                                    '">' + val + '</option>';
                                            }
                                            if (stdkey == "institute_industry") {
                                                institute_industryHtml +=
                                                    '<option value="' + key + '">' +
                                                    val + '</option>';
                                            }
                                            if (stdkey == "faculty") {
                                                facultyHtml += '<option value="' + key +
                                                    '">' + val + '</option>';
                                            }
                                            if (stdkey == "training_types") {
                                                training_typesHtml +=
                                                    '<option value="' + key + '">' +
                                                    val + '</option>';
                                            }
                                            if (stdkey == "office_location") {
                                                office_locationHtml +=
                                                    '<option value="' + key + '">' +
                                                    val + '</option>';
                                            }
                                        });

                                    });
                                    $('select[name="track_id"]').html(trackHtml);
                                    $('select[name="year_id"]').html(yearHtml);
                                    $('select[name="designation_id"]').html(levelHtml);
                                    $('select[name="cooExternal[\'instituteIndustry\'][]"]').html(
                                        institute_industryHtml);
                                    $('select[name="cooExternal[\'faculty\'][]"]').html(facultyHtml);
                                    $('select[name="resourceExternal[\'instituteIndustry\'][]"]').html(
                                        institute_industryHtml);
                                    $('select[name="resourceExternal[\'faculty\'][]"]').html(
                                        facultyHtml);
                                    $('select[name="training_type"]').html(training_typesHtml);

                                }
                            });
                        } else {
                            $('select[name="office_id"]').empty().append('<option value="">Please Select</option>');
                            $('select[name="designation_id[]"]').empty();

                            $('select[name="track_id"]').empty().append('<option value="">Please Select</option>');
                            $('select[name="year_id"]').empty().append('<option value="">Please Select</option>');
                            $('select[name="category_id"]').empty().append(
                                '<option value="">Please Select</option>');
                        }
                    });

                    $('select[name="track_id"]').on('change', function() {
                        $("#d2").removeClass("has-error");
                        const trackID = $(this).val();

                        if (trackID) {
                            $.ajax({
                                url: APP_URL + '/user/crt/category-ajax/' + trackID,
                                type: "GET",
                                dataType: "json",
                                success: function(data) {
                                    let categoryHtml = '<option value="">Please select</option>';
                                    $.each(data, function(key, val) {
                                        categoryHtml +=
                                            `<option value="${val.id}">${val.name}</option>`;
                                    });
                                    $('select[name="category_id"]').html(categoryHtml);

                                    if (trackID === '3') {
                                        loadSubCategories('23'); // static category ID
                                    }
                                }
                            });
                        } else {
                            $('select[name="office_id"]').html('<option value="">Please Select</option>');
                            $('select[name="designation_id[]"]').empty();
                            $('select[name="category_id"]').html('<option value="">Please Select</option>');
                            $('select[name="subcategory_id"]').html('<option value="">Please Select</option>');
                        }
                    });

                    // Category change — always active
                    $('select[name="category_id"]').on('change', function() {
                        const categoryid = $(this).val();
                        const trackID = $('select[name="track_id"]').val();
                        if (categoryid) {
                            loadSubCategories(categoryid);
                            loadTrainingCourses(categoryid);
                        } else {
                            $('select[name="subcategory_id"]').html('<option value="">Please Select</option>');
                            $('#trainingcourses_id').html('<option value="" disabled>Please select</option>')
                                .trigger('change');
                        }
                    });

                    // Helper: Load Subcategories
                    function loadSubCategories(categoryid) {

                        $.ajax({
                            url: APP_URL + '/user/crt/sub-category-ajax/' + categoryid,
                            type: "GET",
                            dataType: "json",
                            success: function(data) {
                                let subCategoryHtml = '<option value="">Please select</option>';
                                $.each(data, function(key, val) {
                                    subCategoryHtml += `<option value="${val.id}">${val.name}</option>`;
                                });

                                $('select[name="subcategory_id"]').html(subCategoryHtml);
                            }
                        });
                    }

                    // Helper: Load Training Courses
                    function loadTrainingCourses(categoryid) {
                        $.ajax({
                            url: APP_URL + '/user/crt/training-courses-ajax/' + categoryid,
                            type: "GET",
                            dataType: "json",
                            success: function(data) {
                                let trainingCourseHtml = '';
                                $.each(data, function(key, val) {
                                    trainingCourseHtml +=
                                        `<option value="${val.id}">${val.title}</option>`;
                                });
                                $('#trainingcourses_id').html(trainingCourseHtml);
                                $('#trainingcourses_id').selectpicker('refresh');
                            }
                        });
                    }

                    // $('select[name="track_id"]').on('change', function() {
                    //     $("#d2").removeClass("has-error");
                    //     var trackID = $(this).val();
                    //     var APP_URL = {!! json_encode(url('/')) !!};
                    //     if (trackID) {
                    //         $.ajax({
                    //             url: APP_URL + '/user/crt/category-ajax/' + trackID,
                    //             type: "GET",
                    //             dataType: "json",
                    //             success: function(data) {
                    //                 if (trackID == '3') {
                    //                     $.each(data, function(key, val) {
                    //                         categoryHtml = '<option value="' + val.id + '">' +
                    //                             val
                    //                             .name +
                    //                             '</option>';
                    //                     });
                    //                 } else {
                    //                     var categoryHtml = '<option value="">Please select</option>';
                    //                     $.each(data, function(key, val) {
                    //                         categoryHtml += '<option value="' + val.id + '">' +
                    //                             val
                    //                             .name +
                    //                             '</option>';
                    //                     });

                    //                 }
                    //                 $('select[name="category_id"]').html(categoryHtml);
                    //             }
                    //         });
                    //     } else {
                    //         $('select[name="office_id"]').empty().append('<option value="">Please Select</option>');
                    //         $('select[name="designation_id[]"]').empty();

                    //         $('select[name="category_id"]').empty().append(
                    //             '<option value="">Please Select</option>');
                    //     }

                    //     if (trackID == '3') {
                    //         var categoryid = '23';
                    //         var APP_URL = {!! json_encode(url('/')) !!};
                    //         if (categoryid) {
                    //             $.ajax({
                    //                 url: APP_URL + '/user/crt/sub-category-ajax/' + categoryid,
                    //                 type: "GET",
                    //                 dataType: "json",
                    //                 success: function(data) {
                    //                     $.each(data, function(key, val) {
                    //                         categoryHtml = '<option value="' + val.id + '">' +
                    //                             val
                    //                             .name +
                    //                             '</option>';
                    //                     });
                    //                     $('select[name="subcategory_id"]').html(categoryHtml);
                    //                 }
                    //             });
                    //         } else {
                    //             $('select[name="subcategory_id"]').empty().append(
                    //                 '<option value="">Please Select</option>');
                    //         }

                    //     } else {
                    //         $('select[name="category_id"]').on('change', function() {
                    //             var categoryid = $(this).val();
                    //             var APP_URL = {!! json_encode(url('/')) !!};
                    //             if (categoryid) {
                    //                 $.ajax({
                    //                     url: APP_URL + '/user/crt/sub-category-ajax/' + categoryid,
                    //                     type: "GET",
                    //                     dataType: "json",
                    //                     success: function(data) {
                    //                         var categoryHtml =
                    //                             '<option value="">Please select</option>';
                    //                         $.each(data, function(key, val) {
                    //                             categoryHtml += '<option value="' + val
                    //                                 .id + '">' + val
                    //                                 .name +
                    //                                 '</option>';
                    //                         });
                    //                         $('select[name="subcategory_id"]').html(
                    //                             categoryHtml);
                    //                     }
                    //                 });
                    //                 // Training course handling                            
                    //                 $.ajax({
                    //                     url: APP_URL + '/user/crt/training-courses-ajax/' +
                    //                         categoryid,
                    //                     type: "GET",
                    //                     dataType: "json",
                    //                     success: function(data) {
                    //                         var trainingCourseHtml = '';
                    //                         $.each(data, function(key, val) {
                    //                             trainingCourseHtml +=
                    //                                 '<option value="' + val.id + '">' +
                    //                                 val.title + '</option>';
                    //                         });
                    //                         console.log(trainingCourseHtml);

                    //                         $('#trainingcourses_id').html(trainingCourseHtml);
                    //                         $('#trainingcourses_id').selectpicker('refresh');
                    //                     }
                    //                 });


                    //             } else {
                    //                 $('select[name="subcategory_id"]').empty().append(
                    //                     '<option value="">Please Select</option>');
                    //                 $('#trainingcourses_id').html(
                    //                     '<option value="" disabled>Please select</option>').trigger(
                    //                     'change');
                    //             }
                    //         });
                    //     }

                    // });

                    /*For Category*/
                    var trackID = $('select[name="track_id"]').val();
                    if (trackID) {
                        $.ajax({
                            url: APP_URL + '/user/crt/category-ajax/' + trackID,
                            type: "GET",
                            dataType: "json",
                            success: function(data) {
                                var catId = $("#category_id").val();
                                var categoryHtml = '<option value="">Please select</option>';
                                $.each(data, function(key, val) {
                                    selected = "";
                                    if (val.id == catId) {
                                        var selected = 'selected="selected"';
                                    }
                                    categoryHtml += '<option value="' + val.id + '" ' + selected + '>' +
                                        val.name + '</option>';
                                });
                                $('select[name="category_id"]').html(categoryHtml);
                            }
                        });
                    }

                    

                    $('select[name="track_id"]').on('change', function() {
                        var trackID = $(this).val();
                        var APP_URL = {!! json_encode(url('/')) !!};
                        if (trackID) {
                            $.ajax({
                                url: APP_URL + '/user/crt/training-type-ajax/' + trackID,
                                type: "GET",
                                dataType: "json",
                                success: function(data) {
                                    if (trackID == '3') {
                                        $.each(data, function(key, val) {
                                            categoryHtml = '<option value="' + val.id + '">' +
                                                val
                                                .title +
                                                '</option>';
                                        });
                                    } else {
                                        var categoryHtml = '<option value="">Please select</option>';
                                        $.each(data, function(key, val) {
                                            categoryHtml += '<option value="' + val.id + '">' +
                                                val
                                                .title +
                                                '</option>';
                                        });

                                }
                                    $('select[name="training_type"]').html(categoryHtml);
                                }
                            });
                        } else {
                            $('select[name="training_type"]').empty().append(
                                '<option value="">Please Select</option>');
                        }
                    });

                    // Code updated by Surendra 02/01/2023
                    $('select[name="state_id"]').on('change', function() {
                        $("#d3").removeClass("has-error");
                        if ($(this).val() == 44) {
                            $("#venue_state_div").show();
                            $("#venue_state_id").val('').trigger('change');
                            $("#venue_id").val('').trigger('change');
                            $("#venue_state_div").attr('class', 'col-12 col-lg-4 form-group');
                            $("#hosting_state_div").attr('class', 'col-12 col-lg-4 form-group');
                            $("#venue_city_div").attr('class', 'col-12 col-lg-4 form-group');
                        } else {
                            $("#venue_state_div").hide();
                            $("#hosting_state_div").attr('class', 'col-12 col-lg-6 form-group');
                            $("#venue_city_div").attr('class', 'col-12 col-lg-6 form-group');
                            $("#venue_state").val($(this).val()).trigger('change');
                        }
                    });

                    $("#venue_state_id").on('change', function() {
                        let url = $('#venue_state_id :selected').data('city-url');

                        if (url) {
                            $.ajax({
                                url: url,
                                type: "GET",
                                dataType: "json",
                                success: function(data) {
                                    
                                    var cityHtml = '<option value="">Please select</option>';

                                    $.each(data, function(stdkey, stdValue) {
                                        $.each(stdValue, function(key, val) {
                                            if (stdkey == "city") {
                                                cityHtml += '<option value="' + key +
                                                    '">' + val + '</option>';
                                            }
                                        });
                                    });
                                    $('select[name="city_id"]').html(cityHtml);
                                }
                            });
                        } else {
                            $('select[name="city_id"]').empty().append('<option value="">Please Select</option>');
                        }
                    });

                    $('select[name="city_id"]').on('change', function() {
                        var cityid = $('.city_id').val();
                        if (cityid) {
                            $.ajax({
                                url: APP_URL + '/user/crt/venue-ajax/' + cityid,
                                type: "GET",
                                dataType: "json",
                                success: function(data) {
                                    var venuesHtml = '<option value="">Please select</option>';
                                    $.each(data, function(stdkey, stdValue) {
                                        $.each(stdValue, function(key, val) {

                                            if (stdkey == "venues") {
                                                venuesHtml += '<option value="' + key +
                                                    '">' + val + '</option>';
                                            }
                                        });
                                    });
                                    $('select[name="venue_id"]').html(venuesHtml);
                                }
                            });
                        } else {
                            $('select[name="venue_id"]').empty().append('<option value="">Please Select</option>');
                        }
                    });

                    // Code Updated end by Surendra


                    $('select[name="state_id"]').on('change', function() {
                        $("#d3").removeClass("has-error");
                        var stateID = $(this).val();
                        if (stateID) {
                            $.ajax({
                                url: APP_URL + '/user/crt/city-ajax/' + stateID,
                                type: "GET",
                                dataType: "json",
                                success: function(data) {
                                    var cityHtml = '<option value="">Please select</option>';
                                    var venuesHtml = '<option value="">Please select</option>';
                                    $.each(data, function(stdkey, stdValue) {
                                        $.each(stdValue, function(key, val) {

                                            if (stdkey == "city") {
                                                cityHtml += '<option value="' + key +
                                                    '">' + val + '</option>';
                                            }
                                            if (stdkey == "venues") {
                                                venuesHtml += '<option value="' + key +
                                                    '">' + val + '</option>';
                                            }
                                        });
                                    });
                                    $('select[name="city_id"]').html(cityHtml);
                                    $('select[name="venue_id"]').html(venuesHtml);
                                }
                            });
                        } else {
                            $('select[name="city_id"]').empty().append('<option value="">Please Select</option>');
                            $('select[name="venue_id"]').empty().append('<option value="">Please Select</option>');

                        }
                    });

                    var login_user_id = $("#login_user_id").val();
                    if (login_user_id) {
                        $.ajax({
                            url: APP_URL + '/user/crt/training_for-ajax/' + login_user_id,
                            type: "GET",
                            dataType: "json",
                            success: function(data) {
                                var typeForHtml = '<option value="">Please select</option>';
                                $.each(data, function(key, val) {
                                    var tf = $("#training_for_id").val();
                                    var selected = "";
                                    if (val == tf) {
                                        var selected = "selected='selected'";
                                    }
                                    typeForHtml += '<option value="' + val + '" ' + selected + '>' +
                                        val + '</option>';
                                });
                                $('select[name="training_for"]').html(typeForHtml);
                            }
                        });
                    }
                    /*Coordinator*/
                    $(".add_emp_code").on('click', function() {
                        var ele = $(this).closest('.employee_code').clone(true);
                        $(this).closest('.employee_code').before(ele).find("input:text").val("");

                        if ($('.employee_code').length == 1) {
                            $(".rem_emp_code").addClass('d-none')
                        } else {
                            $(".rem_emp_code").removeClass('d-none')
                        }
                    });
                    $(".add_emp_inst_faculty").on('click', function() {
                        var ele = $(this).closest('.employee_inst_faculty').clone(true);
                        $(this).closest('.employee_inst_faculty').after(ele);

                        if ($('.employee_inst_faculty').length == 1) {
                            $(".rem_emp_inst_faculty").addClass('d-none')
                        } else {
                            $(".rem_emp_inst_faculty").removeClass('d-none')
                        }

                    });
                    $(".rem_emp_code").on('click', function() {
                        $(this).closest('.employee_code').remove();

                        if ($('.employee_code').length == 1) {
                            $(".rem_emp_code").addClass('d-none')
                        } else {
                            $(".rem_emp_code").removeClass('d-none')
                        }
                    });
                    $(".rem_emp_inst_faculty").on('click', function() {
                        $(this).closest('.employee_inst_faculty').remove();

                        if ($('.employee_inst_faculty').length == 1) {
                            $(".rem_emp_inst_faculty").addClass('d-none')
                        } else {
                            $(".rem_emp_inst_faculty").removeClass('d-none')
                        }
                    });
                    /*Resource*/
                    $(".add_emp_code_resource").on('click', function() {
                        var ele = $(this).closest('.employee_code_resource').clone(true);
                        $(this).closest('.employee_code_resource').before(ele).find("input:text").val("");

                        if ($('.employee_code_resource').length == 1) {
                            $(".rem_emp_code_resource").addClass('d-none')
                        } else {
                            $(".rem_emp_code_resource").removeClass('d-none')
                        }
                    });
                    $(".add_emp_inst_faculty_resource").on('click', function() {
                        var ele = $(this).closest('.employee_inst_faculty_resource').clone(true);
                        $(this).closest('.employee_inst_faculty_resource').after(ele);

                        if ($('.employee_inst_faculty_resource').length == 1) {
                            $(".rem_emp_inst_faculty_resource").addClass('d-none')
                        } else {
                            $(".rem_emp_inst_faculty_resource").removeClass('d-none')
                        }
                    });
                    $(".rem_emp_code_resource").on('click', function() {
                        $(this).closest('.employee_code_resource').remove();

                        if ($('.employee_code_resource').length == 1) {
                            $(".rem_emp_code_resource").addClass('d-none')
                        } else {
                            $(".rem_emp_code_resource").removeClass('d-none')
                        }
                    });
                    $(".rem_emp_inst_faculty_resource").on('click', function() {
                        $(this).closest('.employee_inst_faculty_resource').remove();

                        if ($('.employee_inst_faculty_resource').length == 1) {
                            $(".rem_emp_inst_faculty_resource").addClass('d-none')
                        } else {
                            $(".rem_emp_inst_faculty_resource").removeClass('d-none')
                        }
                    });

                    if ($('.employee_code').length == 1) {
                        $(".rem_emp_code").addClass('d-none')
                    } else {
                        $(".rem_emp_code").removeClass('d-none')
                    }

                    if ($('.employee_code_resource').length == 1) {
                        $(".rem_emp_code_resource").addClass('d-none')
                    } else {
                        $(".rem_emp_code_resource").removeClass('d-none')
                    }
                    if ($('.employee_inst_faculty').length == 1) {
                        $(".rem_emp_inst_faculty").addClass('d-none')
                    } else {
                        $(".rem_emp_inst_faculty").removeClass('d-none')
                    }
                    if ($('.employee_inst_faculty_resource').length == 1) {
                        $(".rem_emp_inst_faculty_resource").addClass('d-none')
                    } else {
                        $(".rem_emp_inst_faculty_resource").removeClass('d-none')
                    }

                    /*For Slot*/

                    $('select[name="timing"]').on('change', function() {
                        var timing = $(this).val();
                        if (timing == "Half Day") {
                            $(".time_slot").attr("required", "true");
                            $("#slot").removeClass('d-none');
                        } else {
                            $(".time_slot").removeAttr("required");
                            $("#slot").addClass('d-none');
                        }
                    });
                    var timing1 = $('select[name="timing"]').val();
                    if (timing1 == "Half Day") {
                        $("#slot").removeClass('d-none');
                    } else {
                        $("#slot").addClass('d-none');
                    }

                });
            </script>

            <!-- js for wizard -->

            <script type="text/javascript">
                $(document).ready(function() {

                    var navListItems = $('div.setup-panel div a'),
                        allWells = $('.setup-content'),
                        allNextBtn = $('.nextBtn');

                    allWells.hide();

                    navListItems.click(function(e) {
                        e.preventDefault();
                        var $target = $($(this).attr('href')),
                            $item = $(this);

                        if (!$item.hasClass('disabled')) {
                            navListItems.removeClass('btn-primary').addClass('btn-default');
                            $item.addClass('btn-primary');
                            allWells.hide();
                            $target.show();
                        }
                    });

                    allNextBtn.click(function() {
                        var curStep = $(this).closest(".setup-content"),
                            curStepBtn = curStep.attr("id"),
                            nextStepWizard = $('div.setup-panel div a[href="#' + curStepBtn + '"]').parent().next()
                            .children("a"),
                            curInputs = curStep.find(
                                "input[type='text'],input[type='url'],input[type='date'],select.select2,textarea.txtarea"
                            ),
                            isValid = true;

                        $(".form-validation-control").removeClass("has-error");
                        for (var i = 0; i < curInputs.length; i++) {
                            if (!curInputs[i].validity.valid) {
                                isValid = false;
                                $(curInputs[i]).closest(".form-validation-control").addClass("has-error");
                            }
                        }

                        if (isValid)
                            nextStepWizard.removeAttr('disabled').trigger('click');
                    });

                    $('div.setup-panel div a.btn-primary').trigger('click');
                });
            </script>
            <script type="text/javascript">
                $(document).ready(function() {
                    $(".removeIntCoo").click(function() {
                        if ($(this).parent().parent()) {
                            $(this).closest('tr').remove();
                            if ($(".removeIntCoo").length == 0) {
                                $("#employeetblcoo ").addClass('d-none');
                            }
                        }

                    });

                    $(".removeIntRes").click(function() {
                        if ($(this).parent().parent()) {
                            $(this).parent().parent().remove();
                            if ($(".removeIntRes").length == 0) {
                                $("#employeetbl ").addClass('d-none');
                            }
                        }
                    });

                    $(".removeIntcooexternal").click(function() {
                        if ($(this).parent().parent()) {
                            $(this).closest('tr').remove();
                            if ($(".removeIntcooexternal").length == 0) {
                                $("#employeetblcooexternal").addClass('d-none');
                            }
                        }

                    });

                    $(".removeIntexternal").click(function() {
                        if ($(this).parent().parent()) {
                            $(this).parent().parent().remove();
                            if ($(".removeIntexternal").length == 0) {
                                $("#employeetblexternal").addClass('d-none');
                            }
                        }
                    });

                    $(".verifyCoo").click(function() {
                        var name;
                        var empCode;
                        var email;
                        var state;
                        var checker = 0;

                        name = $(this).closest('.containerSelect').find('select :selected').attr('data-name');
                        empCode = $(this).closest('.containerSelect').find('select :selected').attr('data-empcode');
                        email = $(this).closest('.containerSelect').find('select :selected').attr('data-email');
                        state = $(this).closest('.containerSelect').find('select :selected').attr('data-state');

                        if ($(this).closest('.containerSelect').find('select :selected').val() == "") {
                            alert('please select a Coordinator');
                        } else {
                            if ($("#employeetblcoo").hasClass('d-none')) {
                                $("#employeetblcoo").removeClass('d-none');
                            }

                            $('#employeetblcoo tbody tr').each(function() {
                                if ($(this).find('.removeIntCoo').attr('empcode') == empCode) {
                                    return checker = 1;
                                }
                            });

                            if (checker == 0) {
                                $("#employeetblcoo tbody").prepend($("<tr class='cooInt'>")
                                    .append($(
                                        "<td><input type='hidden' class='coordinator' name='cooInternal[]'  value='" +
                                        empCode + "'/>" + empCode + "</td>"))
                                    .append($("<td>" + name + "</td>"))
                                    .append($("<td>" + email + "</td>"))
                                    .append($("<td>" + state + "</td>"))
                                    .append($("<td><span class='btn btn-danger removeIntCoo' empcode=" +
                                        empCode + ">Remove</span></td>"))
                                );
                                $("#userID").val('').trigger('change');
                            } else {
                                alert('coordinator already added')
                            }

                            $(".removeIntCoo").click(function() {
                                if ($(this).parent().parent()) {
                                    $(this).closest('tr').remove();
                                    if ($(".removeIntCoo").length == 0) {
                                        $("#employeetblcoo ").addClass('d-none');
                                    }
                                }

                            });

                        }

                    });
                    $(".verifyCooexternal").click(function() {

                        var institute;
                        var institute_id;
                        var name;
                        var email;
                        var mobile;
                        var empid;
                        var checker = 0;

                        institute = $(this).closest('.coordinatorSelect').find('select :selected').attr(
                            'data-institute');
                        institute_id = $(this).closest('.coordinatorSelect').find('select :selected').attr(
                            'data-instituteId');
                        name = $('.faculty_co option:selected').attr('data-name');
                        mobile = $('.faculty_co option:selected').attr('data-mobile');
                        email = $('.faculty_co option:selected').attr('data-email');
                        empid = $('.faculty_co option:selected').attr('empid');


                        if ($(this).closest('.coordinatorSelect').find('select :selected').val() == "") {
                            alert('please select a Institute');
                            alert('please select a Faculty');
                        } else if ($('.faculty_co option:selected').val() == "") {
                            alert('please select a Faculty');
                        } else {
                            if ($("#employeetblcooexternal").hasClass('d-none')) {
                                $("#employeetblcooexternal").removeClass('d-none');
                            }

                            $('#employeetblcooexternal tbody tr').each(function() {
                                if ($(this).find('.removeIntcooexternal').attr('empid') == empid) {
                                    return checker = 1;
                                }
                            });

                            if (checker == 0) {
                                $("#employeetblcooexternal tbody").prepend($("<tr class='cooInt'>")
                                    .append($(
                                        "<td><input type='hidden' class='coordinator' name='cooExternal[instituteIndustry][]'  value='" +
                                        institute_id + "'/>" + institute + "</td>"))
                                    .append($(
                                        "<td><input type='hidden' class='coordinator' name='cooExternal[faculty][]'  value='" +
                                        empid + "'/>" + name + "</td>"))
                                    .append($("<td>" + email + "</td>"))
                                    .append($("<td>" + mobile + "</td>"))
                                    .append($("<td><span class='btn btn-danger removeIntcooexternal' empid=" +
                                        empid + ">Remove</span></td>"))
                                );
                                $('#Institute_Cooexternal').val('');
                                $('#Faculty_Cooexternal').val('');
                            } else {
                                alert('please select a Institute');
                                alert('please select a Faculty');
                            }

                            $(".removeIntcooexternal").click(function() {
                                if ($(this).parent().parent()) {
                                    $(this).closest('tr').remove();
                                    if ($(".removeIntcooexternal").length == 0) {
                                        $("#employeetblcooexternal ").addClass('d-none');
                                    }
                                }

                            });

                        }

                    });

                    $(".verifyResource").click(function() {

                        var institute;
                        var institute_id;
                        var name;
                        var email;
                        var mobile;
                        var empid;
                        var checker = 0;

                        institute = $(this).closest('.externalSelect').find('select :selected').attr(
                            'data-institute');
                        institute_id = $(this).closest('.externalSelect').find('select :selected').attr(
                            'data-instituteId');
                        name = $('.faculty_co_external option:selected').attr('data-name');
                        mobile = $('.faculty_co_external option:selected').attr('data-mobile');
                        email = $('.faculty_co_external option:selected').attr('data-email');
                        empid = $('.faculty_co_external option:selected').attr('empid');


                        if ($(this).closest('.externalSelect').find('select :selected').val() == "") {
                            alert('please select a Institute');
                            alert('please select a Faculty');
                        } else if ($('.faculty_co_external option:selected').val() == "") {
                            alert('please select a Faculty');
                        } else {
                            if ($("#employeetblexternal").hasClass('d-none')) {
                                $("#employeetblexternal").removeClass('d-none');
                            }

                            $('#employeetblexternal tbody tr').each(function() {
                                if ($(this).find('.removeIntexternal').attr('empid') == empid) {
                                    return checker = 1;
                                }
                            });

                            if (checker == 0) {
                                $("#employeetblexternal tbody").prepend($("<tr class='cooInt'>")
                                    .append($(
                                        "<td><input type='hidden' class='coordinator' name='resourceExternal[instituteIndustry][]'  value='" +
                                        institute_id + "'/>" + institute + "</td>"))
                                    .append($(
                                        "<td><input type='hidden' class='coordinator' name='resourceExternal[faculty][]'  value='" +
                                        empid + "'/>" + name + "</td>"))
                                    .append($("<td>" + email + "</td>"))
                                    .append($("<td>" + mobile + "</td>"))
                                    .append($("<td><span class='btn btn-danger removeIntexternal' empid=" +
                                        empid + ">Remove</span></td>"))
                                );
                                $('#Institute_Resource').val('');
                                $('#Faculty_Resource').val('');
                            } else {
                                alert('please select a Institute');
                                alert('please select a Faculty');
                            }

                            $(".removeIntexternal").click(function() {
                                if ($(this).parent().parent()) {
                                    $(this).closest('tr').remove();
                                    if ($(".removeIntexternal").length == 0) {
                                        $("#employeetblexternal ").addClass('d-none');
                                    }
                                }

                            });

                        }

                    });
                    $(".verifyRes").click(function() {
                        var name;
                        var empCode;
                        var email;
                        var state;
                        var checker = 0;

                        name = $(this).closest('.containerSelect').find('select :selected').attr('data-name');
                        empCode = $(this).closest('.containerSelect').find('select :selected').attr('data-empcode');
                        email = $(this).closest('.containerSelect').find('select :selected').attr('data-email');
                        state = $(this).closest('.containerSelect').find('select :selected').attr('data-state');

                        if ($(this).closest('.containerSelect').find('select :selected').val() == "") {
                            alert('please select a Resource Person');
                        } else {
                            if ($("#employeetbl").hasClass('d-none')) {
                                $("#employeetbl").removeClass('d-none');
                            }

                            $('#employeetbl tbody tr').each(function() {
                                if ($(this).find('.removeIntRes').attr('empcode') == empCode) {
                                    return checker = 1;
                                }
                            });

                            if (checker == 0) {
                                $("#employeetbl tbody").prepend($("<tr class='resInt'>")
                                    .append($(
                                        "<td><input type='hidden' class='resource' name='resourceInternal[]'  value='" +
                                        empCode + "'/>" + empCode + "</td>"))
                                    .append($("<td>" + name + "</td>"))
                                    .append($("<td>" + email + "</td>"))
                                    .append($("<td>" + state + "</td>"))
                                    .append($("<td><span class='btn btn-danger removeIntRes' empcode=" +
                                        empCode + ">Remove</span></td>"))
                                );

                                $("#userIDverifyRes").val('').trigger('change');

                            } else {
                                alert('Resource Person already added')
                            }

                            $(".removeIntRes").click(function() {
                                if ($(this).parent().parent()) {
                                    $(this).closest('tr').remove();
                                    if ($(".removeIntRes").length == 0) {
                                        $("#employeetbl ").addClass('d-none');
                                    }
                                }

                            });

                        }

                    });

                    $('select[name="nomination_required"]').change(function() {
                        var nom = $(this).val();

                        if (nom == "0" || nom == "2") {

                            $('select[name="lastnominne"]').val("<?php echo date('d-m-Y'); ?>");
                            $('select[name="last_approval"]').val("<?php echo date('d-m-Y'); ?>");
                            $('.nomDiv').hide();
                            $('.startDate').removeAttr('disabled');
                            $('.endDate').removeAttr('disabled');
                            $('#ui-datepicker-div').css('visibility', 'visible');
                            $(".startDate").datepicker("option", "minDate", "<?php echo date('d-m-Y'); ?>")

                        } else {
                            var endDate = $(".endDate").val();
                            $('select[name="lastnominne"]').attr('required', true);
                            $('.nomDiv').show();



                        }
                    });

                    $('select[name="track_id"]').change(function() {
                var nom = $(this).val();
                if (nom == "2" || nom == "3") {
                    $('.fielddomainexperience').hide();
                }else{
                    $('.fielddomainexperience').show();
                }
            });

                    $('.designfunct').click(function() {
                        if ($(this).attr('id') == 'funRole') {                            
                            $('.funRole').show();
                            $('.showDes').hide();
                        } else {
                            
                            $('.funRole').hide();
                            $('.showDes').show();

                        }
                    });

                });

                $(function() { //<-- wrapped here
                    $('.restrict').on('input', function() {
                        this.value = this.value.replace(/[^a-zA-Z0-9,-\s]/g,
                        ''); //<-- replace all other than given set of values
                    });

                    $('.mobile').on('input', function() {
                        this.value = this.value.replace(/[^0-9]/g,
                        ''); //<-- replace all other than given set of values
                    });

                });

                $("#Modalfaculty").click(function() {
                    var title = $('#Modalfaculty').attr('data-title');
                    $('.modeltitle').html(title);

                })
                $("#Modalcoordinator").click(function() {
                    var title = $('#Modalcoordinator').attr('data-title');
                    $('.modeltitle').html(title);

                })

                $("#new-faculty").click(function() {

                    var email = $("#email").val();
                    var filter = /^([a-zA-Z0-9_\.\-])+\@(([a-zA-Z0-9\-])+\.)+([a-zA-Z0-9]{2,4})+$/;
                    if (!filter.test(email)) {
                        $("#error_email").text("The email address you provide is not valid");
                        $("#email").focus();
                        return false;
                    } else {

                        var institute_industry_id = $("#institute_industry_id").val();
                        var name = $("#name").val();
                        var designation = $("#designation").val();
                        var mobile = $("#mobile").val();
                        var email = $("#email").val();
                        var address = $("#address").val();
                        var name_hindi = $("#name_hindi").val();
                        var designation_hindi = $("#designation_hindi").val();
                        var subject_id = $("#subject_id").val();
                        if (name_hindi != '' && designation_hindi != '' && subject_id != '' && institute_industry_id !=
                            '' &&
                            name != '' && designation != '' && mobile != '' && email != '' && address != '') {

                            var empdata = {
                                'institute_industry_id': institute_industry_id,
                                'name': name,
                                'designation': designation,
                                'mobile': mobile,
                                'email': email,
                                'address': address,
                                'name_hindi': name_hindi,
                                'designation_hindi': designation_hindi,
                                'subject_id': subject_id,
                                '_token': '{{ csrf_token() }}',
                                '_method': 'post',
                            };
                            $("#exampleModalfaculty").modal("hide");
                            $.ajax({
                                url: '{{ route('admin.crt.crtfaculty') }}',
                                type: "post",
                                data: empdata,
                                dataType: "json",
                                success: function(data) {
                                    if (data.error) {
                                        document.getElementById("cform").reset();
                                        $("#error_email").text("");

                                    } else {
                                        document.getElementById("cform").reset();
                                        $("#error_email").text("");
                                    }

        },
        error: function(e) {
            alert('Something Went Wrong');
        }
    });
} else {

    $('.errormsg').html('All fields are required');

}


}

});
            </script>

             @if ($crttrainings->nomination_required == 0 || $crttrainings->nomination_required == 2)
             <script type="text/javascript">
                $(document).ready(function() {
                    $('#startDate').prop("disabled", false);
                    $('#endDate').prop("disabled", false);
                });
            </script>
        @endif

                    <script>
              function generateFileNo() {
            const series = document.getElementById('series_no').value;
            const number = document.querySelector('input[name="number"]').value;
            const year = document.getElementById('financial_year').value;
            const suffix = document.getElementById('suffix').value;

            if (series && number && year && suffix) {
                const fileNo = `T-${series}/${number}/${year}-${suffix}`;
                document.getElementById('file_no').value = fileNo;
            }
        }

        document.getElementById('series_no').addEventListener('change', generateFileNo);
        document.getElementById('financial_year').addEventListener('change', generateFileNo);
        document.getElementById('suffix').addEventListener('change', generateFileNo);
        document.querySelector('input[name="number"]').addEventListener('input', generateFileNo);
    </script>
        @endpush
