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
    {{ html()->form('POST', route('admin.mandatorycourserequirement.store'))->acceptsFiles()->class('form-horizontal')->open() }}
    <div class="card">
        <div class="card-header">
            <h3 class="page-title d-inline">@lang('labels.backend.mandatorycourserequirement.create')</h3>
            <div class="float-right">
                <a href="{{ route('admin.mandatorycourserequirement.index') }}"
                   class="btn btn-success">@lang('labels.backend.mandatorycourserequirement.view')</a>
            </div>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-12 col-lg-4 form-group">
                    <label class="control-label require">Year</label>
                        <select name="year" class="form-control select2  required"  >
                            <option value="0">Please Select Year</option>
                     @foreach ($year as $yearval)
                         <option value="{{ $yearval->year }}" >{{ $yearval->year }}</option>
                    @endforeach
                    </select>
                </div>

                <div class="col-12 col-lg-4 form-group">
                    <label class="control-label require">Track</label>
                        <select name="track_id" class="form-control select2  required"  >
                            <option value="0">Please Select Track</option>
                     @foreach ($tracks as $tracksval)
                         <option value="{{ $tracksval->id }}" >{{ $tracksval->name }}</option>
                    @endforeach
                    </select>
                </div>
               
                              
               
                <div class="col-12 col-lg-4 form-group">
                    {{ html()->label(__('Requirement Number'))->class('form-control-label require')->for('requirement_count') }}

                    {{ html()
                    ->text('name')
                    ->class('form-control number')
                    ->name('requirement_count')
                    ->placeholder(__('Requirement Number'))
                    ->attribute('maxlength', 50)
                    ->value(old('requirement_count')) }} 
                    <p class="msgValidate"></p>
                </div>
                
                <div class="col-12 col-lg-4 form-group">
                    <label class="control-label require">Type</label>
                        <select name="type" class="form-control select2  required"  >
                            <option value="">Please Select Type</option>
                     @foreach ($mandatorytype as $mandatorytypeval)
                         <option value="{{ $mandatorytypeval->id }}" >{{ $mandatorytypeval->name }}</option>
                    @endforeach
                    </select>
                </div>

                <div class="col-12 col-lg-4 form-group">
                    <label class="control-label require">Designation</label>
                <select class="form-control selectpicker "  name="designations_id" id="designations_id"  data-live-search="true" data-actions-box="true" >                            
                     <option value="">Please Select Designation</option> 
                    @foreach($designations as $dval)                           
                    <option value="{{$dval->id}}">{{$dval->designation}}</option>
             
                    @endforeach
                </select>
            </div>

                    <div class="col-12 form-group row justify-content-center">
                        <div class="col-12">
                            {{ form_cancel(route('admin.mandatorycourserequirement.index'), __('buttons.general.cancel')) }}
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
