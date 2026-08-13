@extends('backend.layouts.app')

@section('title', __('labels.backend.crts.title') . ' | ' . app_name())
@push('after-styles')
    <link rel="stylesheet" type="text/css" href="{{ asset('plugins/bootstrap-tagsinput/bootstrap-tagsinput.css') }}">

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

        .has-error {
            border: 1px solid red !important;
            border-radius: 4px;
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

        .stepwizard-step {
            display: table-cell;
            text-align: center;
            position: relative;

        }

        .card-header {
            border-bottom: none;
        }

        /**#step-4 button {
                                    margin-right: 10px;
                                    float: left;
                                }**/
        legend.scheduler-border {
            font-size: 14px !important;
        }

        .setup-content h5 {
            text-align: right;
            margin-top: 12px;
            margin-bottom: 0;
            font-size: 16px;
        }

        .employee_code button,
        .employee_inst_faculty button,
        .employee_code_resource button,
        .employee_inst_faculty_resource button {
            margin: 10px 5px;
        }

        #employeetb th {
            background-color: #4dbd74;
            color: white;
            border-color: #4dbd74;
        }

        /* #employeetbl th{
                                background-color: #4dbd74;
                                color: white;
                                border-color: #4dbd74;
                                } */
        /* #employeetblcoo th{
                                background-color: #4dbd74;
                                color: white;
                                border-color: #4dbd74;
                                } */
        .clbutton {
            color: #fff;
            background-color: #4dbd74;
            border-color: #4dbd74;
        }

        /*.btn:not(:disabled):not(.disabled) {
                                    cursor: pointer;
                                    width: 100%;
                                    border-top-left-radius: 16px;*/

        /* #ui-datepicker-div {visibility: hidden;} */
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

        .select2-container {
            display: flow;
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

    <div class="card">
        <div class="card-header">
            <h3 class="page-title d-inline">@lang('labels.backend.crts.create') </h3>
            <div class="float-right">
                <a href="{{ route('admin.crt.index') }}" class="btn btn-success">@lang('labels.backend.crts.view')</a>
            </div>
        </div>
        <div class="card-body">
            @if ($message = Session::get('emperror'))
                <div class="alert alert-danger alert-block">
                    <button type="button" class="close" data-dismiss="alert"> </button>
                    <strong>{{ $message }}</strong>
                </div>
            @endif
            <div class="row alertrow">
                <div class="col-12">
                    <div class="form-group">
                        <!-------------------------------------------------------------------------------Wizard start--------------------------->
                        <div class="stepwizard col-12">
                            <div class="stepwizard-row setup-panel">
                                <div class="stepwizard-step">
                                    <a href="#step-1" type="button" class="btn btn-primary"><span>Details</span></a>
                                </div>
                                <div class="stepwizard-step">
                                    <a href="#step-2" type="button" class="btn btn-default"><span>Coordinators</span></a>
                                </div>
                                <div class="stepwizard-step">
                                    <a href="#step-3" type="button" class="btn btn-default"><span>Resource
                                            Persons</span></a>
                                </div>
                                <div class="stepwizard-step">
                                    <a href="#step-4" type="button" class="btn btn-default"><span>Schedule</span></a>
                                </div>
                            </div>
                        </div>
                        {{ html()->form('POST', route('admin.crt.store'))->acceptsFiles()->id('crtform')->class('form-horizontal crt_form col-12')->open() }}
                        <div class="setup-content" id="step-1">
                            <div class="col-12">

                                <h5>Step 1/4</h5>
                                <div class="row">
                                    <div class="col-12 col-lg-6 form-group">
                                        <div class="form-group float-right mb-0">
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input new-training" type="radio" name="repeating"
                                                    id="new" value="0" checked autocomplete="off">
                                                <label class="form-check-label" for="new"><strong> New Training/Event
                                                    </strong></label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input alltitle" type="radio" name="repeating"
                                                    id="repeat" value="1" autocomplete="off">
                                                <label class="form-check-label" for="repeat"><strong> Repeat
                                                        Training/Event </strong></label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                 <div class="row">
                                {{-- <div class="col-12 col-lg-6 form-group"> --}}
                                        <div class="form-group float-right mb-0">
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="radio" name="event_type"
                                                    id="NIC" value="0" checked autocomplete="off">
                                                <label class="form-check-label" for="NIC"><strong> NIC Training/Event
                                                    </strong></label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="radio" name="event_type"
                                                    id="Other" value="1" autocomplete="off">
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
                                    {!! Form::text('file_no', old('file_no'), ['class' => 'form-control require', 'readonly' => true, 'id' => 'file_no']) !!}
                                </div>
                            </div>
                                <div class="row">
                                    <div class="col-12 col-lg-4 form-group">

                                        <input type="hidden" id="login_user_id" value="{{ $logged_in_user->id }}">
                                        <input type="hidden" id="created_by" name="created_by"
                                            value="{{ $logged_in_user->id }}">
                                        <input type="hidden" id="main_title" name="main_title" value="">

                                        {!! Form::label('z', trans('labels.backend.crts.fields.track_id'), ['class' => 'control-label require']) !!}
                                        <div class="form-validation-control" id="d2"> {!! Form::select('track_id', $tracks, 'null', [
                                            'class' => 'form-control reqfield select2  js-example-placeholder-single track_id',
                                            'multiple' => false,
                                            'required',
                                        ]) !!} </div>

                                    </div>
                                    <div class="col-12 col-lg-4 form-group">
                                        {!! Form::label('z', trans('labels.backend.crts.fields.category_id'), ['class' => 'control-label require']) !!}
                                        <div class="form-validation-control" id="d5">
                                            {!! Form::select('category_id', $category, old('category_id'), [
                                                'class' => 'form-control reqfield select2 js-example-placeholder-single',
                                                'multiple' => false,
                                                'required',
                                            ]) !!}
                                        </div>

                                    </div>
                                    <div class="col-12 col-lg-4 form-group">
                                        {!! Form::label('z', trans('labels.backend.crts.fields.subcategory_id'), ['class' => 'control-label require']) !!}
                                        <div class="form-validation-control" id="d7">
                                            <select class="form-control  reqfield select2 js-example-placeholder-single "
                                                name="subcategory_id" id="subcategory_id" tabindex="-1" aria-hidden="true"
                                                required>
                                                <option value="" selected="selected">Please select</option>
                                            </select>
                                        </div>

                                    </div>

                                </div>
                                <div class="row">
                                    <div class="col-12 col-lg-6 form-group">

                                        <label for="Courses" class="control-label">Courses</label>
                                        <div class="form-validation-control" id="dCourses">
                                            <select class="form-control reqfield selectpicker"
                                                name="trainingcourses_id[]" id="trainingcourses_id" multiple = "multiple" data-action-box="true" data-live-search="true">
                                                
                                            </select>
                                        </div>


                                    </div>

                                     <div class="col-12 col-lg-6 form-group">

                                        <label for="Courses" class="control-label">iGOT Courses</label>
                                        <div class="form-validation-control" id="dCourses">
                                            <select class="form-control reqfield selectpicker"
                                                name="igotcourses_id[]" id="igotcourses_id" multiple = "multiple" data-action-box="true" data-live-search="true">
                                                <option value="">Please Select</option>
                                                @foreach ($igotcourses as $igotcoursesall)
                                                    <option value="{{$igotcoursesall->course_id}}">{{$igotcoursesall->course_name}} <b>By - </b>{{$igotcoursesall->course_provider}}</option>
                                                @endforeach
                                                
                                            </select>
                                        </div>


                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-12 col-lg-6 form-group" id="hosting_state_div">
                                        {!! Form::label('z', trans('labels.backend.crts.fields.state_id'), ['class' => 'control-label require']) !!}
                                        <div class="form-validation-control" id="d3"> {!! Form::select('state_id', $states, old('states'), [
                                            'class' => 'form-control reqfield select2 js-example-placeholder-single',
                                            'multiple' => false,
                                            'required',
                                        ]) !!}</div>

                                    </div>
                                    <div class="col-12 col-lg-4 form-group" id="venue_state_div" style="display:none">
                                        {!! Form::label('z', trans('labels.backend.crts.fields.venue_state_id'), ['class' => 'control-label require']) !!}
                                        <div class="form-validation-control" id="d3">
                                            {!! Form::select('venue_state_id', $states, old('venue_state'), [
                                                'class' => 'form-control reqfield select2 js-example-placeholder-single',
                                                'id' => 'venue_state',
                                                'multiple' => false,
                                                'required',
                                            ]) !!}

                                        </div>
                                    </div>
                                    <div class="col-12 col-lg-6 form-group" id="venue_city_div">
                                        {!! Form::label('z', trans('labels.backend.crts.fields.city_id'), ['class' => 'control-label require']) !!}
                                        <div class="form-validation-control" id="d7">
                                            <select class="form-control  reqfield select2 js-example-placeholder-single "
                                                name="city_id" id="city_id" tabindex="-1" aria-hidden="true"
                                                required>
                                                <option value="" selected="selected">Please select</option>
                                            </select>
                                        </div>

                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-12 col-lg-6 form-group">
                                        {!! Form::label('z', trans('labels.backend.crts.fields.venue_id'), ['class' => 'control-label require']) !!}

                                        <div class="form-validation-control" id="d8">
                                            <select
                                                class="form-control select2 js-example-placeholder-single reqfield  venueplaceid"
                                                name="venue_id" id="venue_id" required>
                                                <option value=""> Please Select</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-12 col-lg-6 form-group">
                                        {!! Form::label('z', trans('labels.backend.crts.fields.trainees'), ['class' => 'control-label require']) !!}

                                        <span class="design">
                                            <input class="form-check-input designfunct" type="radio" name="designfunct"
                                                id="showDes" value="1" checked style="margin-left: 1%!important;">
                                            <label class="form-check-label" for="new"
                                                style="margin-left: 5%!important;">
                                                Designation Wise
                                            </label>
                                            <input class="form-check-input designfunct" type="radio" name="designfunct"
                                                id="funRole" value="0" style="margin-left: 1%!important;">
                                            <label class="form-check-label" for="role"
                                                style="margin-left: 5%!important;"> Functional Role Wise
                                            </label>
                                        </span>
                                        <span class="showDes">
                                            <div class="designationtabRepeat"></div>
                                            <div class="form-validation-control designationidnew" >                                              

                                                <!-- <input id="chkalldesignation" type="checkbox" >Select All -->
                                                {!! Form::select('designation_id[]', $designations, old('designations'), [
                                                'Placeholder' => 'Please Select',
                                                'class' => 'form-control reqfield selectpicker designationtab designationidshow',
                                                'multiple' => 'multiple',
                                                'data-action-box' => 'true',
                                                'required',
                                            ]) !!}
                                            </div>
                                        </span>
                                        <span class="funRole" style=" display:none">

                                            <div class="form-validation-control">{!! Form::select('fn_role_id[]', $functional_role, old('functional_role'), [
                                                'Placeholder' => 'Please Select',
                                                'class' => 'form-control selectpicker functionalroletab fnroleidshow',
                                                'multiple' => 'multiple',
                                                'data-action-box' => 'true',
                                                'required',
                                            ]) !!}</div>
                                        </span>
                                    </div>

                                </div>
                                <div class="row">
                                    <div class="col-12 col-lg-3 form-group">
                                        {!! Form::label('z', trans('labels.backend.crts.fields.training_type'), ['class' => 'control-label require']) !!}
                                        <div class="form-validation-control" id="d7">
                                            <select
                                                class="form-control  reqfield select2 js-example-placeholder-single "
                                                name="training_type" id="training_type" tabindex="-1" aria-hidden="true" required>
                                                <option value="" selected="selected">Please select</option>
                                            </select>
                                        </div>

                                    </div>
                                    <div class="col-2 col-lg-3 form-group">
                                        {!! Form::label('z', trans('labels.backend.crts.fields.mode_training'), ['class' => 'control-label require']) !!}
                                        <div class="form-validation-control" id="d7787">
                                            {!! Form::select('mode_of_training', $modeoftraining, old('mode_of_training'), [
                                            'class' => 'form-control reqfield select2 ',
                                            'id'=>'modeoftraining',
                                            'required',
                                        ]) !!}</div>

                                    </div>
                                    <div class="col-2 col-lg-3 form-group">
                                        {!! Form::label('z', trans('labels.backend.crts.fields.nomination_required'), [
                                            'class' => 'control-label require',
                                        ]) !!}
                                        <div class="form-validation-control" id="d7777"><select name="nomination_required"
                                                class="form-control reqfield" required>
                                                <option value="">Please Select</option>
                                                <option value="0">Not required</option>
                                                <option value="1">Required</option>
                                                <option value="2">Required and to be uploaded through csv </option>
                                                
                                            </select></div>
                                    </div>  
                                    <div class="col-2 col-lg-3 form-group">
                                        {!! Form::label('z', trans('labels.backend.crts.fields.training_for'), ['class' => 'control-label require']) !!}
                                        <div class="form-validation-control" id="d11"><select name="training_for"
                                                class="form-control reqfield select2 js-example-placeholder-single"
                                                required>
                                                <!-- <option value ="">Please Select</option> -->
                                            </select>
                                        </div>
                                    </div>
                                    
                                </div>
                                <div class="row">
                                    <div class="col-12 col-lg-6 form-group">

                                        {!! Form::label('z', trans('labels.backend.crts.fields.title'), ['class' => 'control-label require ']) !!}

                                        <div class="form-validation-control">
                                            {!! Form::text('title', old('title'), [
                                                'class' => 'form-control restrictInput',
                                                'placeholder' => trans('Enter Title'),
                                                'id' => 'title_training',
                                                'required',
                                            ]) !!}
                                            <span style="color:red;font-size:12px">Alphanumeric and special characters ():-
                                                are allowed.</span>

                                        </div>
                                    </div>

                                    <div class="col-12 col-lg-6 form-group">

                                        {!! Form::label('z', trans('labels.backend.crts.fields.titlehindi'), ['class' => 'control-label require ']) !!}

                                        <div class="form-validation-control">
                                            {!! Form::text('title_hindi', old('title_hindi'), [
                                                'class' => 'form-control',
                                                'placeholder' => trans('Enter Title Hindi'),
                                                'required',
                                            ]) !!}
                                            {{-- <span style="color:red;font-size:12px">Alphanumeric and special characters ():-
                                                are allowed.</span> --}}

                                        </div>
                                    </div>

                                    <div class="col-12 col-lg-3 form-group">

                                        {!! Form::label('z', trans('labels.backend.crts.fields.training_short_title'), ['class' => 'control-label']) !!}

                                        <div class="form-validation-control">
                                            {!! Form::text('training_short_title', old('training_short_title'), [
                                                'class' => 'form-control restrictInput',
                                                'placeholder' => trans('Enter Short Title'),
                                                'id' => 'training_short_title',                                                
                                            ]) !!}
                                            <span style="color:red;font-size:12px" class="check-msg"> </span>

                                        </div>
                                    </div>
                                    <div class="col-12 col-lg-3 form-group">

                                        {!! Form::label('z', trans('labels.backend.crts.fields.training_short_title_hindi'), ['class' => 'control-label']) !!}

                                        <div class="form-validation-control">
                                            {!! Form::text('training_short_title_hindi', old('training_short_title_hindi'), [
                                                'class' => 'form-control',
                                                'id' => 'training_short_title_hindi',
                                                'placeholder' => trans('Enter Short Title Hindi'),                                               
                                            ]) !!}
                                            <span style="color:red;font-size:12px" class="check-msg-hindi"> </span>
                                        </div>
                                    </div>
                                    <div class="col-2 col-lg-2 form-group" id="training_competency_level_div" >
                                        {!! Form::label('z', trans('labels.backend.crts.fields.training_competency_level'), ['class' => 'control-label require']) !!}
                                        <div class="form-validation-control" id="d12">{!! Form::select('competency_level', $training_competency_level, old('competency_level'), [
                                            'class' => 'form-control reqfield select2 js-example-placeholder-single',
                                            'multiple' => false,    
                                            'required',             
                                            'id' => 'competency_level'                           
                                        ]) !!}</div>
                                    </div>

                                    <div class="col-2 col-lg-2 form-group" id="tier_type_div" >
                                        {!! Form::label('z', trans('labels.backend.crts.fields.tier_type'), ['class' => 'control-label require']) !!}
                                        <div class="form-validation-control" id="d12">{!! Form::select('tier', $tiertype, old('tier'), [
                                            'class' => 'form-control reqfield select2 js-example-placeholder-single',
                                            'multiple' => false,    
                                            'required',                                        
                                        ]) !!}</div>
                                    </div>

                                    <div class="col-2 col-lg-2 form-group" id="batch_type_div" >
                                        {!! Form::label('z', trans('labels.backend.crts.fields.batch_type'), ['class' => 'control-label require']) !!}
                                        <div class="form-validation-control" id="d12">{!! Form::select('batch', $batchtype, old('batch'), [
                                            'class' => 'form-control reqfield select2 js-example-placeholder-single',
                                            'multiple' => false,    
                                            'required',
                                            'id'=>'batchtype',
                                            'disabled',                                                                                  
                                        ]) !!}</div>
                                    </div>
                                   
                                    
                                </div>
                                <?php $description_length = 500; ?>
                                <div class="row">
                                    <div class="col-12 col-lg-12 form-group">
                                        {!! Form::label('z', trans('labels.backend.crts.fields.description'), ['class' => 'control-label require ']) !!}
                                        <div class="form-validation-control" id="d10">{!! Form::textarea('description', old('description'), [
                                            'class' => 'form-control restrictText txtarea CounterDescription',
                                            'rows' => 1,                                           
                                            'placeholder' => trans('Enter Description'),
                                            'id' => 'description_training',
                                            'required',
                                        ]) !!}</div>
                                        <div class="text-right"> <span id="descriptionlength" class="counter">500</span>
                                            Letters Left </div>
                                    </div>
                                </div>
                                <div class="row">
                                   
                                    <div class="col-12 col-lg-6 form-group fielddomainexperience">
                                        {!! Form::label('z', 'Job Responsbility Assigned', ['class' => 'control-label']) !!}
                                        <div class="form-group float-right mb-0">
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input work-ex-toggle" type="radio"
                                                    name="workex_text" id="work-ex-toggle1" value="0" checked
                                                    autocomplete="off">
                                                <label class="form-check-label" for="work-ex-toggle1">Not Required</label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input work-ex-toggle" type="radio"
                                                    name="workex_text" id="work-ex-toggle2" value="1"
                                                    autocomplete="off">
                                                <label class="form-check-label" for="work-ex-toggle2">Required</label>
                                            </div>
                                        </div>
                                        <div class="form-validation-control">
                                            <input type="text" class="form-control workex_title" name="workex_title"
                                                placeholder="Job Responsbility Assigned" disabled='disabled' >
                                        </div>
                                    </div>
                                    <div class="col-2 col-lg-3 form-group">
                                        {!! Form::label('z', trans('labels.backend.crts.fields.feedback'), ['class' => 'control-label require']) !!}
                                        <div class="form-validation-control"><select name="feedback" class="form-control"
                                                required="required">
                                                <option value="Yes">Yes</option>
                                                <option value="No">No</option>
                                            </select>
                                        
                                        </div>
                                    </div>

                                    <div class="col-2 col-lg-3 form-group">
                                    {!! Form::label('z', 'Is test Part of Training', ['class' => 'control-label require']) !!}
                                    <div class="form-validation-control">
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input test_of_training" type="radio"
                                                    name="test_of_training" id="test_of_training1" required value="0" 
                                                    autocomplete="off" checked>
                                                <label class="form-check-label" for="test_of_training1">No </label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input test_of_training" type="radio"
                                                    name="test_of_training" id="test_of_training2" required value="1"
                                                    autocomplete="off">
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

                                <h5>Step 2/4</h5>
                                <div class="row">                                 
                                    <div class="col-12 col-lg-6 form-group">
                                        <fieldset class="scheduler-border">
                                            <legend class="scheduler-border">Internal Coordinator</legend>
                                            <div class="employee_code">

                                                <label for="z" class="control-label require">Select User by Name /
                                                    Emp.Code / Email</label>
                                                <div class="containerSelect" style="display: flex;margin-bottom: 15px;">
                                                    <div class="selectContainer" style="flex: 1;margin-right: 15px;">
                                                        <select
                                                            class="form-control reqfield select2 js-example-placeholder-single "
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
                                                                    {{ $user->last_name }} | {{ $user->emp_code }} | {{ $user->email }} </option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                    <button
                                                        class="btn btn-success pull-right verify verifyCoo"id="cooVerify"
                                                        type="button" style="margin: 0px;">Add</button>
                                                </div>                                               
                                            </div>
                                            <table id="employeetblcoo" class="table table-bordered d-none">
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
                                                <div class="col-12 col-md-3 col-lg-3 ">
                                                    <button type="button" class="btn btn-primary" data-toggle="modal"
                                                        data-title="Coordinator" id="Modalcoordinator"
                                                        data-target="#exampleModalfaculty">
                                                        Add Coordinator
                                                    </button><br />
                                                    <span style="color:red;font-size:12px">(If not exists in list)</span>
                                                </div>
                                            </div>

                                            <div class="coordinatorSelect" style="display: flex;margin-bottom: 15px;">

                                                <div class="employee_inst_faculty">
                                                    <label for="z" class="control-label require">Institute /
                                                        Industry</label>
                                                    <select class="form-control js-example-placeholder-single"
                                                        id="Institute_Cooexternal"
                                                        name="cooExternal[instituteIndustry][]">
                                                        <option value="" selected>Select Institute / Industry
                                                        </option>
                                                        @foreach ($instituteIndustry as $institute)
                                                            <option value="{{ $institute->venue_id }}"
                                                                data-institute="{{ $institute->name }}"
                                                                data-instituteId="{{ $institute->venue_id }}">
                                                                {{ $institute->name }}</option>
                                                        @endforeach
                                                    </select>


                                                    <label for="z" class="control-label">Coordinator</label>
                                                    <select class="form-control js-example-placeholder-single faculty_co"
                                                        id="Faculty_Cooexternal" name="cooExternal[faculty][]"
                                                        required="">
                                                        <option value="" selected>Select Coordinator</option>

                                                    </select>

                                                    <button class="btn btn-success pull-right verify verifyCooexternal"
                                                        id="cooexternalVerify" type="button"
                                                        style="margin: 6px;">Add</button>

                                                </div>
                                            </div>

                                            <table id="employeetblcooexternal" class="table table-bordered d-none">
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
                                <h5>Step 3/4</h5>
                                <div class="row">                                    
                                    <div class="col-12 col-lg-6 form-group">
                                        <fieldset class="scheduler-border">
                                            <legend class="scheduler-border">Internal Resource Person</legend>


                                            <div class="employee_code_resource employee_code">

                                                <label for="z" class="control-label require">Select User by Name /
                                                    Emp.Code / Email</label>
                                                <div class="containerSelect" style="display: flex;margin-bottom: 15px;">
                                                    <div class="selectContainer" style="flex: 1;margin-right: 15px;">
                                                        <select
                                                            class="form-control reqfield select2 js-example-placeholder-single"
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
                                                                    {{ $user->last_name }} | {{ $user->emp_code }} |
                                                                    {{ $user->email }} </option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                    <button class="btn btn-success pull-right verify verifyRes"
                                                        id="resVerify" type="button" style="margin: 0px;">Add</button>
                                                </div>                                                
                                            </div>
                                            <table id="employeetbl" class="table table-bordered d-none">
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

                                                </tbody>
                                            </table>
                                        </fieldset>
                                    </div>
                                    <div class="col-12 col-lg-6 form-group external-resource-persons">
                                        <fieldset class="scheduler-border">
                                            <legend class="scheduler-border">External Resource Person</legend>
                                            <div class="row">
                                                <div class="col-12 col-md-8 col-lg-8">
                                                </div>
                                                <div class="col-12 col-md-3 col-lg-3">
                                                    <button type="button" class="btn btn-primary" data-toggle="modal"
                                                        data-title="Faculty" id="Modalfaculty"
                                                        data-target="#exampleModalfaculty">
                                                        Add New Faculty
                                                    </button><br />
                                                    <span style="color:red;font-size:12px">(If not exists in list)</span>

                                                </div>
                                            </div>
                                            <div class="externalSelect" style="display: flex;margin-bottom: 15px;">

                                                <div class="employee_inst_faculty_resource">
                                                    <label for="z" class="control-label require">Institute /
                                                        Industry</label>
                                                    <select class="form-control js-example-placeholder-single"
                                                        id="Institute_Resource"
                                                        name="resourceExternal[instituteIndustry][]">
                                                        <option value="" selected>Select Institute / Industry
                                                        </option>
                                                        @foreach ($instituteIndustry as $institute)
                                                            <option value="{{ $institute->venue_id }}"
                                                                data-institute="{{ $institute->name }}"
                                                                data-instituteId="{{ $institute->venue_id }}">
                                                                {{ $institute->name }}</option>
                                                        @endforeach
                                                    </select>

                                                    <label for="z" class="control-label">Faculty</label>
                                                    <select
                                                        class="form-control js-example-placeholder-single faculty_co_external"
                                                        id="Faculty_Resource" name="resourceExternal[faculty][]">
                                                        <option value="" selected="selected">Select Faculty</option>
                                                    </select>


                                                    <button class="btn btn-success pull-right verify verifyResource"
                                                        id="resourceFaculty" type="button"
                                                        style="margin: 6px;">Add</button>

                                                </div>
                                            </div>
                                            <table id="employeetblexternal" class="table table-bordered d-none">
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
                                <div class="row nomDiv">
                                    <div class="col-12 col-lg-3 form-group">
                                        {!! Form::label('z', trans('labels.backend.crts.fields.lastnominne'), ['class' => 'control-label require']) !!}
                                        <div class="form-validation-control" id="d121">{!! Form::text('lastnominne', '', [
                                            'class' => 'form-control date last_nomination',
                                            'placeholder' => trans('Last date of submission') . ' (Ex . 2019-01-01)',
                                            'autocomplete' => 'off',
                                            'required',
                                        ]) !!}</div>
                                    </div>

                                    <div class="col-12 col-lg-3 form-group">
                                        {!! Form::label('z', trans('labels.backend.crts.fields.lastapproval'), ['class' => 'control-label require']) !!}
                                        <div class="form-validation-control">{!! Form::text('last_approval', '', [
                                            'class' => 'form-control date last_nomination last_approval',
                                            'placeholder' => trans('Last date of Approval') . ' (Ex . 2019-01-01)',
                                            'autocomplete' => 'off',
                                            'required',
                                        ]) !!}
                                            <span style="color:red;font-size:12px">(for Training coordinator after
                                                consultation with SIO)</span>
                                        </div>
                                    </div>

                                </div>
                                <div class="row">
                                    <div class="col-12 col-lg-6 form-group">
                                        {!! Form::label('z', trans('labels.backend.crts.fields.timing'), ['class' => 'control-label require']) !!}
                                        <select name="timing"
                                            class="form-control reqfield select2 js-example-placeholder-single" required>
                                            <option value="Full Day">Full Day</option>
                                            <option value="Half Day">Half Day</option>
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
                                        <div class="form-validation-control" id="d13">{!! Form::text('start_date', old('start_date'), [
                                            'class' => 'form-control date startDate',
                                            'id' => 'sdate',
                                            'placeholder' => trans('labels.backend.courses.fields.start_date') . ' (Ex . 2019-01-01 00:00)',
                                            'autocomplete' => 'off',
                                            'required',
                                            'disabled',
                                        ]) !!}</div>
                                    </div>

                                    <div class="col-12 col-lg-6 form-group">
                                        {!! Form::label('z', trans('labels.backend.crts.fields.enddate'), ['class' => 'control-label require']) !!}
                                        <div class="form-validation-control" id="d14">{!! Form::text('end_date', old('start_date'), [
                                            'class' => 'form-control date endDate',
                                            'id' => 'edate',
                                            'placeholder' => trans('labels.backend.courses.fields.end_date') . ' (Ex . 2019-01-01 00:00)',
                                            'autocomplete' => 'off',
                                            'required',
                                            'disabled',
                                        ]) !!}
                                        </div>
                                    </div>
                                </div>



                                <div class="row">

                                    <div class="col-6 col-lg-6 form-group">
                                        <label class="control-label">Status</label>
                                        <select class="form-control reqfield select2" name="status">
                                            <option value="0">Unpublish</option>
                                            <option value="1">Publish</option>
                                            <option value="2">Tentative</option>
                                        </select>
                                    </div>


                                    <div class="col-12 col-lg-12">
                                        {{ form_cancel(route('admin.crt.index'), __('buttons.general.cancel')) }}
                                        <input type="button" id="crdcrt" class="btn btn-success nextBtn pull-right"
                                            value="create">
                                      

                                    </div>
                                </div>
                            </div>
                        </div>
                        <!------- modal start---------------------->
                        <div id="getmodal" class="modal fade">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h4 class="modal-title">Employee Details</h4>
                                    </div>
                                    <div class="modal-body">
                                        <table id="employeetb" class="table table-bordered">
                                            <thead>
                                                <tr>
                                                    <th>Emp code</th>
                                                    <th>Name</th>
                                                    <th>Email</th>
                                                    <th>State</th>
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
                        <!------- modal start---------------------->
                        <div id="titlemodal" class="modal fade" data-backdrop="static" data-keyboard="false">
                            <div class="modal-dialog modal-lg">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h4 class="modal-title">Existing Trainings/Events</h4>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                    <div class="modal-body">
                                        {!! Form::label('z', trans('labels.backend.crts.fields.select_training'), ['class' => 'control-label require']) !!}
                                        <div class="form-validation-control" id="d12">
                                            <select class="form-control reqfield select2 js-example-placeholder-single"
                                                name="existing_trainings">
                                                <option value="0">Please select</option>
                                                @foreach ($existing_trainings as $existingtrainings)
                                                    <option value="{{ $existingtrainings->id }}">
                                                        {{ $existingtrainings->title }} |
                                                        {{ date('d-m-Y', strtotime($existingtrainings->start_date)) }} to
                                                        {{ date('d-m-Y', strtotime($existingtrainings->end_date)) }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>                                        

                                    </div>
                                </div>
                            </div>

                            <!------- modal end---------------------->
                            {{ html()->form()->close() }}

                        </div>
                        <!-------------------------------------------------------------------------------Wizard end--------------------------->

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
                                                                        {{ $subject->name }}</option>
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




                        <!--col-->
                    </div>
                </div>
            </div>
        </div>
    </div>





@endsection
@push('after-scripts')
    <script src="{{ asset('plugins/jqueryui-datetimepicker/jquery.datetimepicker.full.min.js') }}"></script>
    <script type="text/javascript">
    

    $(".selectpicker").selectpicker({
        noneSelectedText : 'Please select'
    });
  

    $("#title_training").keyup(function() {
  var Text = $(this).val();
  $("#description_training").val(Text);        
});


        $('.CounterDescription').on('input', function() {
            var cntfield = $(this).closest('.form-group').find('.counter').eq(0);
            var maxlimit = 500;
            if ($(this).val().length > maxlimit)
                $(this).val($(this).val().substring(0, maxlimit));
            else
                $(cntfield).text(maxlimit - $(this).val().length);

        });
        $(document).ready(function() {
            var APP_URL = {!! json_encode(url('/')) !!};
            /* ------------------------------ Rishabh Modified 28-Apr-2022 ------------------------------------*/

            /* DateTimePicker Input restrictions */
            $('input.last_nomination:eq(0)').on('change', function() {
              
                if (new Date(jQuery('.last_nomination:eq(1)').val()) < new Date($(this).val())) {

                    $(this).val("");

                }

            });

            $('input.last_approval:eq(0)').on('change', function() {
                
                if (new Date(jQuery('.last_nomination:eq(0)').val()) > new Date($(this).val()) ||
                    new Date(jQuery('.last_approval').val()) < new Date($(this).val())) {

                    $(this).val("");

                }

            });

            $('input.startDate:eq(0)').on('change', function() {
                /* If date is less than approval date or greater than start date*/
                if (new Date(jQuery('input.last_nomination:eq(1)').val()) > new Date($(this).val()) ||
                    new Date(jQuery('#edate').val()) < new Date($(this).val())) {

                    $(this).val("");

                }
            });

            $('input.endDate:eq(0)').on('change', function() {
                /* If date is less than approval date or less than start date  */
                if (new Date(jQuery('input.last_nomination:eq(1)').val()) > new Date($(this).val()) ||
                    new Date(jQuery('#sdate').val()) > new Date($(this).val())) {

                    $(this).val("");

                }
            });

            /* Disable Start and End dates if nomination and approval dates are not entered */
            $(document).on('change', '.last_nomination', function() {
                var flag = 1;
                $('input.last_nomination').each(function(key, value) {
                    $(value).val() == "" ? flag = 0 : false;
                });
                if (flag == 0) {
                    $('.startDate').prop('disabled', true).val("");
                    $('.endDate').prop('disabled', true).val("");
                } else {
                    $('.startDate').prop('disabled', false);
                    $('.endDate').prop('disabled', false);
                }
            });


            
            /* Initialize Datepickers */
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

            $('.last_approval').datetimepicker({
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

            // $('#ui-datepicker-div').css('visibility', 'visible');


            $(".crt_form").submit(function() {
                
                var title = $("input[name='title']").val();               
                var designation = $("input[name='designation_id[]']").val();                
                var description = $("textarea[name='description']").val();                 /*For Coordinator Validation*/
                var cooInternal = $("input[name='cooInternal[]']").map(function() {
                    return $(this).val();
                }).get();
                var cooInternalLength = cooInternal.length;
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
                
                if (cooIntCnt != 0 && cooInstCnt != 0 && cooFacCnt != 0 ) {
                    
                    jQuery('.alertrow').before(
                        '<div class="alert alert-danger" role="alert"><button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">X</span></button>Internal or External Coordinator must be require.<br></div>'
                    );
                    return false;
                }
                
                if(cooInternalLength == 0){
                    jQuery('.alertrow').before(
                        '<div class="alert alert-danger" role="alert"><button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">X</span></button>Internal Coordinator must be require.<br></div>'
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
                    jQuery('.alertrow').before(
                        '<div class="alert alert-danger" role="alert"><button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">X</span></button>Internal or External Resource Person must be require.<br></div>'
                    );
                    return true;
                }
                /*Coordinator*/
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
                    jQuery('.alertrow').before(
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
                    jQuery('.alertrow').before(
                        '<div class="alert alert-danger" role="alert"><button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true"> </span></button>The Employee Code must be unique.<br></div>'
                    );
                    return false;
                }
            });

            $("input[name='cooInternal[]']").keyup(function() {
                //$(':input[type="submit"]').prop('disabled', false);
            });
            $("input[name='resourceInternal[]']").keyup(function() {
                //$(':input[type="submit"]').prop('disabled', false);
            });
            $("input[name='title']").keyup(function() {
                //$(':input[type="submit"]').prop('disabled', false);
            });
            $("textarea[name='description']").keyup(function() {
                //$(':input[type="submit"]').prop('disabled', false);
            });         

        });
    </script>
    <script type="text/javascript">
        $(document).ready(function() {


        $("#training_short_title").on("focusout", function(e){
            var training_short_title = $("#training_short_title").val();
            checkShortTitle('training_short_title',training_short_title)
        });
        $("#training_short_title_hindi").on("focusout", function(e){
            var training_short_title_hindi =  $("#training_short_title_hindi").val();
            checkShortTitle('training_short_title_hindi',training_short_title_hindi)
        });

                function checkShortTitle(type, short_title) {
                    $.ajax({
                        url: '{{ route('admin.crt.check-short-title') }}',
                        type: "POST",
                        data: {
                            'type': type,
                            'short_title': short_title,
                            '_token': '{{ csrf_token() }}'
                        },
                        success: function(res) {
                            if (res.count == 1) {
                                if (res.type == 'Hindi') {
                                    $('.check-msg-hindi').html(res.msg);
                                    $('.check-msg').html('');
                                    $("#training_short_title_hindi").val('');
                                    return false;
                                }

                        if (res.type == 'Title') {
                            $('.check-msg').html(res.msg);
                            $('.check-msg-hindi').html('');
                            $("#training_short_title").val('');
                            return false;
                        }
                        
                    } else {
                        $('.check-msg').html('');
                        $('.check-msg-hindi').html('');
                        
                    }
                }
            });
        }


                var trackID = $(".track_id").val();
                if (trackID) {
                    $.ajax({
                        url: 'category-ajax/' + trackID,
                        type: "GET",
                        dataType: "json",
                        success: function(data) {
                            var categoryHtml = '<option value="">Please select</option>';
                            $.each(data, function(key, val) {
                                categoryHtml += '<option value="' + val.id + '">' + val.name +
                                    '</option>';
                            });
                            $('select[name="category_id"]').html(categoryHtml);
                        }
                    });
                } else {
                    $('select[name="category_id"]').empty().append('<option value="">Please Select</option>');
                }
                var departmentID = $(".department_id").val();
                
                if (departmentID) {
                    $.ajax({
                        url: 'office-ajax/' + departmentID,
                        type: "GET",
                        dataType: "json",
                        success: function(data) {

                            var yearHtml = '<option value="">Please select</option>';
                            var levelHtml = '';
                            var institute_industryHtml = '<option value="">Please select</option>';
                            var training_typesHtml = '<option value="">Please select</option>';
                            var office_locationHtml = '<option value="">Please select</option>';

                            $.each(data, function(stdkey, stdValue) {
                                $.each(stdValue, function(key, val) {


                                    if (stdkey == "years") {
                                        yearHtml += '<option value="' + key + '">' + val +
                                            '</option>';
                                    }
                                    
                                    if (stdkey == "level") {
                                        levelHtml += '<option value="' + key + '">' + val +
                                            '</option>';
                                    }
                                    if (stdkey == "institute_industry") {
                                        institute_industryHtml += '<option value="' + key +
                                            '">' + val + '</option>';
                                    }
                                    if (stdkey == "faculty") {
                                        //                     
                                    }
                                    if (stdkey == "training_types") {
                                        training_typesHtml += '<option value="' + key +
                                            '">' + val + '</option>';
                                    }

                                });

                            });
                            
                            $('select[name="year_id"]').html(yearHtml);
                            
                            $('select[name="designation_id[]"]').html(levelHtml);
                            $('select[name="cooExternal[\'instituteIndustry\'][]"]').html(
                                institute_industryHtml);
                            $('select[name="resourceExternal[\'instituteIndustry\'][]"]').html(
                                institute_industryHtml);
                            $('select[name="training_type"]').html(training_typesHtml);
                            
                        }
                    });
                } else {
                    $('select[name="office_id"]').empty().append('<option value="">Please Select</option>');               

                    $('select[name="year_id"]').empty().append('<option value="">Please Select</option>');
                    $('select[name="category_id"]').empty().append('<option value="">Please Select</option>');
                    
                }


            });
        </script>

        <script type="text/javascript">
            $(document).ready(function() {
                /*For Coordinator*/
                $('select[name="cooExternal[instituteIndustry][]"]').on('change', function() {
                    $(':input[type="submit"]').prop('disabled', false);
                    var insIndId = $(this).val();
                    var test = $(this).next().next();
                    if (insIndId) {
                        $.ajax({
                            url: 'faculty-ajax/' + insIndId,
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
                                test.prop('required', true);
                            }
                        });
                    }
                });
                /*For Resource Person*/
                $('select[name="resourceExternal[instituteIndustry][]"]').on('change', function() {
                    var insIndId = $(this).val();
                    $(':input[type="submit"]').prop('disabled', false);
                    var test = $(this).next().next();
                    if (insIndId) {
                        $.ajax({
                            url: 'faculty-ajax/' + insIndId,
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
                                test.prop('required', true);
                            }
                        });
                    }
                });

                $('select[name="year_id"]').on('change', function() {
                    $("#d6").removeClass("has-error");
                });
                $('select[name="city_id"]').on('change', function() {
                    $("#d7").removeClass("has-error");
                });

                $('select[name="mode_of_training"]').on('change', function() {
                    $("#d7787").removeClass("has-error");
                });

                $('select[name="nomination_required"]').on('change', function() {
                    $("#d7777").removeClass("has-error");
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
                $('select[name="track_id"]').on('change', function() {
                    $("#d2").removeClass("has-error");
                    var trackID = $(this).val();
                    if (trackID) {
                        $.ajax({
                            url: 'category-ajax/' + trackID,
                            type: "GET",
                            dataType: "json",
                            success: function(data) {
                                if (trackID == '3') {
                                    $.each(data, function(key, val) {

                                        categoryHtml = '<option value="' + val.id + '">' +
                                            val.name +
                                            '</option>';
                                    });
                                } else {
                                    var categoryHtml = '<option value="">Please select</option>';
                                    $.each(data, function(key, val) {

                                        categoryHtml += '<option value="' + val.id + '">' +
                                            val.name +
                                            '</option>';
                                    });

                                }
                                $('select[name="category_id"]').html(categoryHtml);
                            }
                        });
                    } else {
                        $('select[name="category_id"]').empty().append(
                            '<option value="">Please Select</option>');
                    }

                    if (trackID == '3') {
                       
                        var categoryid = '23';
                        var APP_URL = {!! json_encode(url('/')) !!};
                        if (categoryid) {
                            $.ajax({
                                url: APP_URL + '/user/crt/sub-category-ajax/' + categoryid,
                                type: "GET",
                                dataType: "json",
                                success: function(data) {                                    
                                    $.each(data, function(key, val) {
                                        categoryHtml = '<option value="' + val.id + '">' +
                                            val.name +
                                            '</option>';
                                    });
                                    $('select[name="subcategory_id"]').html(categoryHtml);
                                }
                            });
                        } else {
                            $('select[name="subcategory_id"]').empty().append(
                                '<option value="">Please Select</option>');
                        }
                    } else {

                        $('select[name="category_id"]').on('change', function() {
                            var categoryid = $(this).val();
                            var APP_URL = {!! json_encode(url('/')) !!};

                            // Subcategory handling
                            if (categoryid) {
                                $.ajax({
                                    url: APP_URL + '/user/crt/sub-category-ajax/' + categoryid,
                                    type: "GET",
                                    dataType: "json",
                                    success: function(data) {
                                        var subCategoryHtml =
                                            '<option value="">Please select</option>';
                                        $.each(data, function(key, val) {
                                            subCategoryHtml += '<option value="' +
                                                val.id + '">' + val.name +
                                                '</option>';
                                        });
                                        $('select[name="subcategory_id"]').html(
                                            subCategoryHtml);
                                    }
                                });

                                // Training course handling
                                $.ajax({
                                    url: APP_URL + '/user/crt/training-courses-ajax/' +
                                        categoryid,
                                    type: "GET",
                                    dataType: "json",
                                    success: function(data) {
                                        var trainingCourseHtml = '';
                                        $.each(data, function(key, val) {
                                            trainingCourseHtml +=
                                                '<option value="' + val.id + '">' +
                                                val.title + '</option>';
                                        });
                                        console.log(trainingCourseHtml);
                                        
                                        $('#trainingcourses_id').html(trainingCourseHtml);
                                        $('#trainingcourses_id').selectpicker('refresh');
                                    }
                                });

                            } else {
                                $('select[name="subcategory_id"]').html(
                                    '<option value="">Please select</option>');
                                $('#trainingcourses_id').html(
                                    '<option value="" disabled>Please select</option>').trigger(
                                    'change');
                            }
                        });
                    }

                });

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
                                            val.title +
                                            '</option>';
                                    });
                                } else {
                                    var categoryHtml = '<option value="">Please select</option>';
                                    $.each(data, function(key, val) {
                                        categoryHtml += '<option value="' + val.id + '">' +
                                            val.title +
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

                $(document).on('change', 'select[name="state_id"]', function() {
                    $("#d3").removeClass("has-error");
                    if ($(this).val() == 44) {
                        $("#venue_state").val('').trigger('change');
                        $("#venue_id").val('').trigger('change');
                        $("#venue_state_div").show();
                        $("#venue_state_div").attr('class', 'col-12 col-lg-4 form-group');
                        $("#hosting_state_div").attr('class', 'col-12 col-lg-4 form-group');
                        $("#venue_city_div").attr('class', 'col-12 col-lg-4 form-group');

                    } else {
                        $("#venue_state_div").hide();
                        $("#hosting_state_div").attr('class', 'col-12 col-lg-6 form-group');
                        $("#venue_city_div").attr('class', 'col-12 col-lg-6 form-group');
                        $("#venue_id").val('').trigger('change');
                        $("#venue_state").val($(this).val()).trigger('change');
                    }

                    var stateID = $(this).val();

                    if (stateID) {
                        $.ajax({
                            url: 'city-ajax/' + stateID,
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



                $("#venue_state").on('change', function() {
                    var stateID = $("#venue_state").val()

                    if (stateID) {
                        $.ajax({
                            url: 'city-ajax/' + stateID,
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
                    var APP_URL = {!! json_encode(url('/')) !!};
                    var cityid = $('#city_id').val();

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
                    $(":submit").removeAttr("disabled");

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
                    $(":submit").removeAttr("disabled");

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

                var login_user_id = $("#login_user_id").val();
                if (login_user_id) {
                    $.ajax({
                        url: 'training_for-ajax/' + login_user_id,
                        type: "GET",
                        dataType: "json",
                        success: function(data) {                           
                            var typeForHtml = '<option value="">Please select</option>';
                            $.each(data, function(key, val) {
                                typeForHtml += '<option value="' + val + '">' + val + '</option>';
                            });
                            $('select[name="training_for"]').html(typeForHtml);
                        }
                    });
                }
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
            });
        </script>
        <script>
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
        <!-- js for wizard ------------------------------------------------------------------>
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
                            "input[type='text'],input[type='url'],input[type='date'],select.reqfield,textarea.txtarea"
                        ),
                        isValid = true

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
            $('.external-coordinator').hide();
            $('.external-resource-person').hide();
            $('.workex_title').val("").attr('disabled', true);
            $('.new-training').click(function() {
                var inputs = $('#crtform').find(':input:not([type=hidden])');
                $.each(inputs, function(key, value) {
                    
                    $(value).val("").change();
                    

                });
            });
            $(".work-ex-toggle").on('change', function() {

                if ($(this).val() == 0) {
                    $(this).closest('.row').find('.workex_title').attr('disabled', true);
                } else {
                    $(this).closest('.row').find('.workex_title').attr('disabled', false);
                }
            });
            $("input[name=coordinator_type]").on('change', function() {

                if ($(this).val() == 0) {
                    $('.external-coordinator').hide();
                } else {
                    $('.external-coordinator').show();
                }
            });
            $("input[name=resource_person_type]").on('change', function() {

                if ($(this).val() == 0) {
                    $('.external-resource-person').hide();
                } else {
                    $('.external-resource-person').show();
                }
            });

                $('.alltitle').click(function() {
                    $('#batchtype').removeAttr('disabled');
                    var department_id = $('.department_id').val();
                    var track_id = $('.track_id').val();
                    var category_id = $('.category_id').val();
                    var subcategory_id = $('.subcategory_id').val();
                    var state_id = $('.state_id').val();
                    var city_id = $('.city_id').val();
                    var designation_id = $('.designation_id').val();
                    var venue_state_id = $('.venue_state_id').val();
                    var batch_type = $('.batch_type').val();
                    var tier_type = $('.tier_type').val();
                    var venue_id = $('.venue_id').val();
                    var competency_level = $('.competency_level').val();
                    var data = department_id + ',' + track_id;
                    var APP_URL = {!! json_encode(url('/')) !!};
                    $.ajax({
                        url: 'titlefilter/' + data,
                        type: "get",
                        dataType: "json",
                        success: function(data) {

                            $("#employeetb tbody").empty();
                            if (data == "") {} else {

                                $('select[name="existing_trainings"]').on('change', function() {
                                    var id = $(this).val();
                                    $('.designationidnew').hide();
                                    var APP_URL = {!! json_encode(url('/')) !!};
                                    $.ajax({
                                        url: 'copytitle/' + id,
                                        type: "get",
                                        dataType: "json",
                                        success: function(detail) {

                                            var data = detail.crttrainings;
                                            var category = detail.category;

                                            var categoryHtml =
                                                '<option value="">Please select</option>';
                                            $.each(category, function(key,
                                                val) {
                                                categoryHtml +=
                                                    '<option value="' +
                                                    val.category_id +
                                                    '">' + val.name +
                                                    '</option>';
                                            });
                                            $('select[name="category_id"]')
                                                .html(categoryHtml);

                                            var subcategory = detail
                                                .subcategory;
                                            var subcategoryHtml =
                                                '<option value="">Please select</option>';
                                            $.each(subcategory, function(key,
                                                val) {
                                                subcategoryHtml +=
                                                    '<option value="' +
                                                    val.subcategory_id +
                                                    '">' + val.name +
                                                    '</option>';
                                            });
                                            $('select[name="subcategory_id"]')
                                                .html(subcategoryHtml);

                                        var years = detail.years;
                                        var yearsHtml = '';
                                        $.each(years, function(key, val) {
                                            yearsHtml +=
                                                '<option value="' +
                                                key + '">' + val +
                                                '</option>';
                                        });
                                        $('select[name="year_id"]').html(
                                            yearsHtml);

                                            var competency_level = detail
                                                .competency_level;
                                            var competency_levelHtml =
                                                '<option value="">Please select</option>';
                                            $.each(competency_level, function(
                                                key, val) {
                                                competency_levelHtml +=
                                                    '<option value="' +
                                                    key + '">' + val +
                                                    '</option>';
                                            });
                                            $('select[name="competency_level"]')
                                                .html(
                                                    competency_levelHtml);

                                        var batch = detail.batch;
                                        var batchHtml = '';
                                        $.each(batch, function(key, val) {
                                            batchHtml +=
                                                '<option value="' +
                                                key + '">' + val +
                                                '</option>';
                                        });
                                        $('select[name="batch"]').html(
                                            batchHtml);
                                         
                                            var tier = detail.tier;
                                            var tierHtml = '';
                                            $.each(tier, function(key, val) {
                                                tierHtml +=
                                                    '<option value="' +
                                                    key + '">' + val +
                                                    '</option>';
                                            });
                                            $('select[name="tier"]').html(
                                                tierHtml);

                                            var states = detail.states;
                                            var statesHtml =
                                                '<option value="">Please select</option>';
                                            $.each(states, function(key, val) {
                                                statesHtml +=
                                                    '<option value="' +
                                                    val.state_id +
                                                    '">' + val.state +
                                                    '</option>';
                                            });
                                            $('select[name="state_id"]').html(
                                                statesHtml);

                                            var cities = detail.cities;
                                            var citiesHtml =
                                                '<option value="">Please select</option>';
                                            $.each(cities, function(key, val) {
                                                citiesHtml +=
                                                    '<option value="' +
                                                    key + '">' + val +
                                                    '</option>';
                                            });

                                            var venue_state_id = detail
                                                .venue_state_id;
                                            $('select[name="venue_state_id"]')
                                                .html(
                                                    venuestateidHtml);
                                            var venuestateidHtml = '';
                                            $.each(venue_state_id, function(key,
                                                val) {
                                                venuestateidHtml +=
                                                    '<option value="' +
                                                    key + '">' + val +
                                                    '</option>';
                                            });
                                            $('select[name="city_id"]').html(
                                                citiesHtml);

                                            var venues = detail.venues;
                                            var venuesHtml =
                                                '<option value="">Please select</option>';
                                            $.each(venues, function(key, val) {
                                                venuesHtml +=
                                                    '<option value="' +
                                                    key + '">' + val +
                                                    '</option>';
                                            });
                                            $('select[name="venue_id"]').html(
                                                venuesHtml);

                                            var training_types = detail
                                                .training_types;
                                            var ttypeHtml =
                                                '<option value="">Please select</option>';
                                            $.each(training_types, function(key,
                                                val) {
                                                ttypeHtml +=
                                                    '<option value="' +
                                                    key + '">' + val +
                                                    '</option>';
                                            });
                                            $('select[name="training_type"]')
                                                .html(ttypeHtml);
                                            var training_for = detail
                                                .training_for;
                                            var trainingHtml = '';
                                            $.each(training_for, function(key,
                                                val) {
                                                if (trainingHtml ==
                                                    '') {
                                                    trainingHtml +=
                                                        '<option value="' +
                                                        val + '">' +
                                                        val +
                                                        '</option>';
                                                } else {
                                                    trainingHtml +=
                                                        '<option value="' +
                                                        val + '">' +
                                                        val +
                                                        '</option>';
                                                }
                                            });

                                        $('select[name="training_for"]')
                                            .html(trainingHtml);

                                            var office_location = detail
                                                .office_location;
                                            var locationHtml = '';
                                            $.each(office_location, function(
                                                key, val) {
                                                if (locationHtml ==
                                                    '') {
                                                    locationHtml +=
                                                        '<option value="' +
                                                        key +
                                                        '" selected>' +
                                                        val +
                                                        '</option>';
                                                }
                                            });

                                            var resourceint = detail
                                                .resourceint;
                                            var resHtml = '';
                                            $.each(resourceint, function(key,
                                                val) {
                                                resHtml +=
                                                    "<tr class='resInt'>" +
                                                    "<td><input type='hidden' class='resource' name='resourceInternal[]'  value='" +
                                                    val['emp_code'] +
                                                    "'/>" + val[
                                                        'emp_code'] +
                                                    "</td>" +
                                                    " <td>" + val[
                                                        'first_name'] +
                                                    "</td>" +
                                                    " <td>" + val[
                                                        'email'] +
                                                    "</td>" +
                                                    " <td>" + val[
                                                        'state'] +
                                                    "</td>" +
                                                    " <td><span class='btn btn-danger removeIntRes' empcode='" +
                                                    val['emp_code'] +
                                                    "'>Remove</span></td>" +
                                                    " </tr>";
                                            });
                                            if (resHtml != "") {
                                                $("#employeetbl").removeClass(
                                                    'd-none');
                                                $('#employeetbl tbody').html(
                                                    resHtml);
                                            } else {
                                                $('#employeetbl tbody').html(
                                                    resHtml);

                                            }
                                            var coordinatorint = detail
                                                .coordinatorint;
                                            var resHtml = '';
                                            $.each(coordinatorint, function(key,
                                                val) {
                                                resHtml +=
                                                    "<tr  class='cooInt'>" +
                                                    "<td><input type='hidden' class='coordinator' name='cooInternal[]' value='" +
                                                    val['emp_code'] +
                                                    "'/>" + val[
                                                        'emp_code'] +
                                                    "</td>" +
                                                    " <td>" + val[
                                                        'first_name'] +
                                                    "</td>" +
                                                    " <td>" + val[
                                                        'email'] +
                                                    "</td>" +
                                                    " <td>" + val[
                                                        'state'] +
                                                    "</td>" +
                                                    " <td><span class='btn btn-danger  removeIntCoo' empcode='" +
                                                    val['emp_code'] +
                                                    "'>Remove</span></td>" +
                                                    " </tr>";
                                            });
                                            if (resHtml != "") {
                                                $("#employeetblcoo ")
                                                    .removeClass('d-none');
                                                $('#employeetblcoo tbody').html(
                                                    resHtml);
                                            } else {
                                                $('#employeetblcoo tbody').html(
                                                    resHtml);

                                        }

                                            var cooFacultyArr = detail
                                                .cooFacultyArr;
                                            var resHtml = '';
                                            $.each(cooFacultyArr, function(key,
                                                val) {
                                                resHtml +=
                                                    "<tr  class='cooInt'>" +
                                                    "<td><input type='hidden' class='coordinator' name='cooExternal[instituteIndustry][]' value='" +
                                                    val['industry_id'] +
                                                    "'/>" + val[
                                                        'industryname'
                                                    ] +
                                                    "</td>" +
                                                    " <td><input type='hidden' class='coordinator' name='cooExternal[faculty][]' value='" +
                                                    val['faculty_id'] +
                                                    "'/>" + val[
                                                        'facultyname'] +
                                                    "</td>" +
                                                    " <td>" + val[
                                                        'email'] +
                                                    "</td>" +
                                                    " <td>" + val[
                                                        'mobile'] +
                                                    "</td>" +
                                                    " <td><span class='btn btn-danger removeIntcooexternal' empid='" +
                                                    val['faculty_id'] +
                                                    "'>Remove</span></td>" +
                                                    " </tr>";
                                            });
                                            if (resHtml != "") {
                                                $("#employeetblcooexternal ")
                                                    .removeClass('d-none');
                                                $('#employeetblcooexternal tbody')
                                                    .html(
                                                        resHtml);
                                            } else {
                                                $('#employeetblcooexternal tbody')
                                                    .html(
                                                        resHtml);

                                            }

                                            var recFacultyArr = detail
                                                .recFacultyArr;
                                            var resHtml = '';
                                            $.each(recFacultyArr, function(key,
                                                val) {
                                                resHtml +=
                                                    "<tr  class='cooInt'>" +
                                                    "<td><input type='hidden' class='coordinator' name='resourceExternal[instituteIndustry][]' value='" +
                                                    val['industry_id'] +
                                                    "'/>" + val[
                                                        'industryname'
                                                    ] +
                                                    "</td>" +
                                                    " <td><input type='hidden' class='coordinator' name='resourceExternal[faculty][]' value='" +
                                                    val['faculty_id'] +
                                                    "'/>" + val[
                                                        'facultyname'] +
                                                    "</td>" +
                                                    " <td>" + val[
                                                        'email'] +
                                                    "</td>" +
                                                    " <td>" + val[
                                                        'mobile'] +
                                                    "</td>" +
                                                    " <td><span class='btn btn-danger removeIntexternal' empid='" +
                                                    val['faculty_id'] +
                                                    "'>Remove</span></td>" +
                                                    " </tr>";
                                            });
                                            if (resHtml != "") {
                                                $("#employeetblexternal ")
                                                    .removeClass('d-none');
                                                $('#employeetblexternal tbody')
                                                    .html(
                                                        resHtml);
                                            } else {
                                                $('#employeetblexternal tbody')
                                                    .html(
                                                        resHtml);

                                        }

                                            var designation = detail.desgn;
                                            var locationHtlm = "";
                                            locationHtlm +=
                                                '<select name="designation_id[]" class="form-control selectpicker designationtab" multiple>';
                                            $.each(designation, function(key,
                                                val) {
                                                if (val['selected']) {
                                                    locationHtlm +=
                                                        '<option value="' +
                                                        val['id'] +
                                                        '" selected>' +
                                                        val['value'] +
                                                        '</option>';
                                                } else {
                                                    locationHtlm +=
                                                        '<option value="' +
                                                        val['id'] +
                                                        '" >' + val[
                                                            'value'] +
                                                        '</option>';
                                                }

                                        });
                                        locationHtlm += '</select>';

                                            var role = detail.role;

                                            var locationroleHtlm = "";
                                            locationroleHtlm +=
                                                '<select name="fn_role_id[]" class="form-control selectpicker functionalroletab " multiple>';
                                            $.each(role, function(key,
                                                val) {
                                                if (val['selected']) {
                                                    locationroleHtlm +=
                                                        '<option value="' +
                                                        val['id'] +
                                                        '" selected>' +
                                                        val['value'] +
                                                        '</option>';
                                                } else {

                                                    locationroleHtlm +=
                                                        '<option value="' +
                                                        val['id'] +
                                                        '" >' + val[
                                                            'value'] +
                                                        '</option>';
                                                }

                                            });
                                            locationroleHtlm += '</select>';

                                            if (data.designationid == 0) {
                                                $(".designationtabRepeat").html(
                                                    locationHtlm);
                                                $(".functionalroletab").html(
                                                    locationroleHtlm);
                                                $("#showDes").prop('checked',
                                                    false);
                                                $("#funRole").prop('checked',
                                                    true);
                                                $('.funRole').show();
                                                $('.showDes').hide();
                                            } else {
                                                $(".designationtabRepeat").html(
                                                    locationHtlm);
                                                $(".functionalroletab").html(
                                                    locationroleHtlm);
                                                $("#showDes").prop('checked',
                                                    true);
                                                $("#funRole").prop('checked',
                                                    false);
                                                $('.funRole').hide();
                                                $('.showDes').show();
                                            }

                                        $('select[name="training_for"]')
                                            .html(trainingHtml);

                                            $('select[name="department_id"]')
                                                .val(data.deptId);
                                            $('select[name="track_id"]').val(
                                                data.trackid);
                                            $('select[name="category_id"]').val(
                                                data.categoryId);
                                            $('select[name="subcategory_id"]')
                                                .val(
                                                    data.subcategoryId);
                                            $('select[name="state_id"]').val(
                                                data.stateid);
                                            $('select[name="venue_state_id"]')
                                                .val(
                                                    data.venue_state_id);
                                            $('select[name="city_id"]').val(data
                                                .cityid);
                                            $('select[name="year_id"]').val(data
                                                .yearid);
                                            $('select[name="competency_level"]')
                                                .val(data
                                                    .competency_level);
                                            $('select[name="batch"]').val(data
                                                .batch_id);
                                            $('select[name="tier"]').val(data
                                                .tier_id);
                                            $('select[name="venue_id"]').val(
                                                data.venuid);
                                            $('select[name="training_type"]')
                                                .val(data.training_type);
                                            $('select[name="mode_of_training"]')
                                                .val(data.mode_of_training);
                                            $('select[name="training_for"]')
                                                .val(data.training_for);
                                            $('select[name="nomination_required"]')
                                                .val(data.nomination_required);
                                            $('select[name="timing"]').val(data
                                                .timing);
                                            $('.time_slot option[value="' + data
                                                .slot + '"]').attr(
                                                "selected", "selected");
                                            $('select[name="feedback"]').val(
                                                data.feedback);
                                            $('input[name="title"]').val(data
                                                .title);
                                            $('input[name="title_hindi"]').val(
                                                data
                                                .title_hindi);
                                            $('.track_id').select2();
                                            $('#venue_state').select2();
                                            $('#modeoftraining').select2();
                                            $('.designationtab').select2({
                                                data: data,
                                                multiple: true
                                            });
                                            $('.functionalroletab').select2({
                                                data: data,
                                                multiple: true
                                            });
                                            $("#mulselect").select2({
                                                closeOnSelect: false
                                            });
                                            $("#mulselect1").select2({
                                                closeOnSelect: false
                                            });
                                            $('[name="description"]').val(data
                                                .description);

                                            if (data.timing == "Half Day") {
                                                $(".time_slot").attr("required",
                                                    "true");
                                                $("#slot").removeClass(
                                                    'd-none');
                                            } else {
                                                $(".time_slot").removeAttr(
                                                    "required");
                                                $("#slot").addClass('d-none');
                                            }

                                        if (data.nomination_required ==
                                            "0") {

                                                $('.nomDiv').hide();
                                                $('.startDate').removeAttr(
                                                    'disabled');
                                                $('.endDate').removeAttr(
                                                    'disabled');

                                            } else if (data
                                                .nomination_required ==
                                                "2") {

                                            $('.nomDiv').hide();
                                            $('.startDate').removeAttr(
                                                'disabled');
                                            $('.endDate').removeAttr(
                                                'disabled');

                                        } else {
                                            $('select[name="lastnominne"]')
                                                .attr('required', true);
                                            $('select[name="nomintation_from_office[]"]')
                                                .attr('required', true);
                                            $('.nomDiv').show();
                                        }


                                            if (data.trackid == '2' || data
                                                .trackid == '3') {
                                                $(".fielddomainexperience")
                                                    .hide();
                                            } else {
                                                $(".fielddomainexperience")
                                                    .show();
                                            }
                                            if (data.stateid == 44) {
                                                $("#venue_state_div").show();
                                                $("#venue_state_id").val('')
                                                    .trigger('change');
                                                $("#venue_state_div").attr(
                                                    'class',
                                                    'col-12 col-lg-4 form-group'
                                                );
                                                $("#hosting_state_div").attr(
                                                    'class',
                                                    'col-12 col-lg-4 form-group'
                                                );
                                                $("#venue_city_div").attr(
                                                    'class',
                                                    'col-12 col-lg-4 form-group'
                                                );

                                            } else {
                                                $("#venue_state_div").hide();
                                                $("#hosting_state_div").attr(
                                                    'class',
                                                    'col-12 col-lg-6 form-group'
                                                );
                                                $("#venue_city_div").attr(
                                                    'class',
                                                    'col-12 col-lg-6 form-group'
                                                );
                                                $("#venue_id").val('').trigger(
                                                    'change');
                                            }

                                            data.test_of_training == '1' ? $(
                                                'input[name="test_of_training"][value="1"]'
                                            ).prop('checked', true) : $(
                                                'input[name="test_of_training"][value="0"]'
                                            ).prop('checked', true);

                                            data.workex_title != null ? $(
                                                'input[name="work-ex-toggle"][value="1"]'
                                            ).prop('checked', true) : $(
                                                'input[name="work-ex-toggle"][value="0"]'
                                            ).prop('checked', true);

                                        $('input[name="workex_title"]').val(
                                            data.workex_title);


                                            $(".removeIntCoo").click(
                                                function() {
                                                    if ($(this).parent()
                                                        .parent()) {
                                                        $(this).parent()
                                                            .parent()
                                                            .remove();
                                                        if ($(
                                                                ".removeIntCoo"
                                                            )
                                                            .length == 0) {
                                                            $("#employeetblcoo ")
                                                                .addClass(
                                                                    'd-none'
                                                                );
                                                        }
                                                    }

                                            });

                                            $(".removeIntRes").click(
                                                function() {
                                                    if ($(this).parent()
                                                        .parent()) {
                                                        $(this).parent()
                                                            .parent()
                                                            .remove();
                                                        if ($(
                                                                ".removeIntRes"
                                                            )
                                                            .length == 0) {
                                                            $("#employeetbl ")
                                                                .addClass(
                                                                    'd-none'
                                                                );
                                                        }
                                                    }
                                                });

                                            $(".removeIntcooexternal").click(
                                                function() {
                                                    if ($(this).parent()
                                                        .parent()) {
                                                        $(this).parent()
                                                            .parent()
                                                            .remove();
                                                        if ($(
                                                                ".removeIntcooexternal"
                                                            )
                                                            .length == 0) {
                                                            $("#employeetblcooexternal ")
                                                                .addClass(
                                                                    'd-none'
                                                                );
                                                        }
                                                    }
                                                });

                                            $(".removeIntexternal").click(
                                                function() {
                                                    if ($(this).parent()
                                                        .parent()) {
                                                        $(this).parent()
                                                            .parent()
                                                            .remove();
                                                        if ($(
                                                                ".removeIntexternal"
                                                            )
                                                            .length == 0) {
                                                            $("#employeetblexternal ")
                                                                .addClass(
                                                                    'd-none'
                                                                );
                                                        }
                                                    }
                                                });


                                        $('#main_title').val(id);

                                    },
                                    error: function(a, b, c) {
                                        
                                    }

                                });
                                $("#titlemodal").modal('hide');
                            });
                        }
                        $("#titlemodal").modal('show');

                    },
                    error: function(a, b, c) {
                        
                    }
                });

            });
            $(".removeIntCoo").click(function() {
                if ($(this).parent().parent()) {
                    $(this).parent().parent().remove();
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
                    var faculty_id;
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
                    alert('please select a Coordinator');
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
                        alert('coordinator already added')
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
                    //$('select[name="lastnominne"]').val("<?php echo date('Y-m-d H:i:s'); ?>");
                    $('.nomDiv').hide();
                    $('.startDate').removeAttr('disabled');
                    $('.endDate').removeAttr('disabled');
                    // $('#ui-datepicker-div').css('visibility', 'visible');
                    //$(".startDate").datepicker("option","minDate","<?php echo date('d-m-Y'); ?>")

                } else {
                    var endDate = $(".endDate").val();
                    //$('.last_nomination').datepicker("option","maxDate",endDate) 
                    $('select[name="lastnominne"]').attr('required', true);
                    //$('select[name="nomintation_from_office[]"]').attr('required', true);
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

            $("#crdcrt").click(function() {
                var sdate = $("#sdate").val();
                var edate = $("#edate").val();
                var venueid = $("#venueid").val();
                if ($('.restrictInput').val() == "") {
                    jQuery('.alertrow').before(
                        '<div class="alert alert-danger" role="alert"><button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">X</span></button>Training Title must be require.<br></div>'
                    );
                } else if ($('.cooInt').length == 0) {
                    jQuery('.alertrow').before(
                        '<div class="alert alert-danger" role="alert"><button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">X</span></button>Internal or External Coordinator must be require.<br></div>'
                    );

                } else if ($('.resInt').length == 0) {

                    jQuery('.alertrow').before(
                        '<div class="alert alert-danger" role="alert"><button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">X</span></button>Internal or External Resource Person must be require.<br></div>'
                    );

                } else {
                    if (edate && sdate) {
                        $.ajax({
                            url: 'trainingsubmit/' + sdate + '/' + edate + '/' + venueid,
                            type: "GET",
                            dataType: "json",
                            success: function(data) {
                                if (data == "0") {

                                    $('#crtform').submit();

                                } else {
                                    alert('This Venue already Book on this date');
                                }
                            }
                        });
                    }

                }
            });
             

            $('.designfunct').click(function() {
                if ($(this).attr('id') == 'funRole') {
                    
                    $(".functionalroletab").prop('required', true);
                    $(".designationtab").attr('required', false).val('');

                    $('.funRole').show();
                    $('.showDes').hide();
                } else {
                    
                    $(".designationtab").prop('required', true);
                    $(".functionalroletab").attr('required', false).val('');

                    $('.funRole').hide();
                    $('.showDes').show();

                }
            });

            // $('.designfunct').click(function() {
            //     if ($(this).attr('id') == 'funRole') {

            //         $(".designationtab option").each(function() {
            //             $(this).attr('selected', 'selected')

            //         });

            //         $(".functionalroletab").val('');

            //         $('.funRole').show();
            //         $('.showDes').hide();
            //     } else {
            //         $(".designationtab").val('');
            //         $(".functionalroletab option").each(function() {
            //             $(this).attr('selected', 'selected')

            //         });
            //         $('.funRole').hide();
            //         $('.showDes').show();

            //     }
            // });
        });
    </script>
    <script>
        $(document).ready(function() {

            $("button").click(function() {
                $("p").slideToggle();
            });
            $("#mulselect").select2({
                closeOnSelect: false
            });
            $("#mulselect1").select2({
                closeOnSelect: false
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
                // $('.email').on('input', function() {
                //     this.value = this.value.replace(/[^a-zA-Z0-9-@.\s]/g, ''); //<-- replace all other than given set of values
                //   });

});



        $("#new-faculty").click(function(){  
            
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
                        '' && name != '' && designation != '' && mobile != '' && email != '' && address != '') {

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
                                    alert(data.txt);
                                    document.getElementById("cform").reset();
                                    $("#error_email").text("");
                                } else {
                                    alert(data.txt);
                                    document.getElementById("cform").reset();
                                    $("#error_email").text("");
                                }

                    },
                    error: function(e) {
                        alert('Something Went Wrong');
                    }
                });
            }else{

                $('.errormsg').html('All fields are required');
                
            }

        }

            });

            $("#Modalfaculty").click(function(){ 
                       var title = $('#Modalfaculty').attr('data-title');
                       $('.modeltitle').html(title);
                       
                    })
                    $("#Modalcoordinator").click(function(){ 
                       var title = $('#Modalcoordinator').attr('data-title');
                       $('.modeltitle').html(title);
                       
                    })
    
            $("#chkalldesignation").click(function(){
            if($("#chkalldesignation").is(':checked')){
            $(".designationtab > option").prop("selected", "selected");
            $(".designationtab").trigger("change");
            } else {
            $(".designationtab").val(null).trigger("change");
            //$(".designationtab").trigger("change");
            }
            })
    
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
