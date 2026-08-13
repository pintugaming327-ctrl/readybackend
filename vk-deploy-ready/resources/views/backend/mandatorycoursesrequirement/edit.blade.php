@extends('backend.layouts.app')
@section('title', __('labels.backend.mandatorycourserequirement.title').' | '.app_name())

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
 {{  html()->modelForm($mandatorycourserequirement, 'PATCH', route('admin.mandatorycourserequirement.update', $mandatorycourserequirement->id))->class('form-horizontal')->acceptsFiles()->open() }}

<div class="card">
    <div class="card-header">
        <h3 class="page-title d-inline">@lang('labels.backend.mandatorycourserequirement.edit')</h3>
        <div class="float-right">
            <a href="{{ route('admin.mandatorycourserequirement.index') }}"
               class="btn btn-success">@lang('labels.backend.mandatorycourserequirement.view')</a>
        </div>
    </div>
    
    <div class="card-body">
        <div class="row">
            <div class="col-12">
                <div class="form-group row">
                    
                    <div class="col-12 col-lg-4 form-group">
                        <label class="control-label require">Year</label>
                            <select name="year" class="form-control select2  required"  >
                                <option value="">Please Select Year</option>
                         @foreach ($year as $yearval)
                             <option value="{{ $yearval->year }}" @if ($mandatorycourserequirement->year == $yearval->year) {{ 'selected' }} @endif>{{ $yearval->year }}</option>
                        @endforeach
                        </select>
                    </div>
                   
                    <div class="col-12 col-lg-4 form-group">
                        <label class="control-label require">Track</label>
                            <select name="track_id" class="form-control select2  required"  >
                                <option value="">Please Select Track</option>
                         @foreach ($tracks as $tracksval)
                             <option value="{{ $tracksval->id }}" @if ($mandatorycourserequirement->track_id == $tracksval->id) {{ 'selected' }} @endif>{{ $tracksval->name }}</option>
                        @endforeach
                        </select>
                    </div>
    
                    
                    
                    <div class="col-12 col-lg-4 form-group">
                        {{ html()->label(__('Requirement Number'))->class('form-control-label require')->for('requirement_count') }}
                        
                        {!! Form::text('requirement_count', $mandatorycourserequirement->requirement_count, [
                                                'class' => 'form-control number',
                                                'placeholder' => trans('Requirement Number'),
                                                'maxlength' => '50',
                                                'required',
                                            ]) !!}                        
                        <p class="msgValidate"></p>
                    </div>
                    
                    <div class="col-12 col-lg-4 form-group">
                        <label class="control-label require"> Type</label>
                            <select name="type" class="form-control select2  required"  >
                                <option value="">Please Select Type</option>
                         @foreach ($mandatorytype as $mandatorytypeval)
                             <option value="{{ $mandatorytypeval->id }}" @if ($mandatorycourserequirement->type == $mandatorytypeval->id) {{ 'selected' }} @endif >{{ $mandatorytypeval->name }}</option>
                        @endforeach
                        </select>
                    </div>
                  
                    <div class="col-12 col-lg-4 form-group">
                        <label class="control-label require">Designation</label>
                        
                        <select name="designations_id" class="form-control select2  required"  >
                            <option value="">Please Select Designation</option>
                     @foreach ($designations as $designationsval)
                         <option value="{{ $designationsval->id }}" @if ($mandatorycourserequirement->designations_id == $designationsval->id) {{ 'selected' }} @endif >{{ $designationsval->designation }}</option>
                    @endforeach
                    </select>
                   
                </div>
                                     
                   

                </div>


                <div class="form-group row justify-content-center">
                    <div class="col-12">
                        {{ form_cancel(route('admin.mandatorycourserequirement.index'), __('buttons.general.cancel')) }}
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
{{-- <script src="{{asset('plugins/bootstrap-iconpicker/js/bootstrap-iconpicker.bundle.min.js')}}"></script> --}}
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

