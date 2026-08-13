@extends('backend.layouts.app')

@section('title', __('labels.backend.masterFeedbackSubTypes.title').' | '.app_name())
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
    {{ html()->form('POST', route('admin.masterFeedbackSubTypes.store'))->acceptsFiles()->class('form-horizontal')->open() }}
    <div class="card">
        <div class="card-header">
            <h3 class="page-title d-inline">@lang('labels.backend.masterFeedbackSubTypes.create')</h3>
            <div class="float-right">
                <a href="{{ route('admin.masterFeedbackSubTypes.index') }}"
                   class="btn btn-success">@lang('labels.backend.masterFeedbackSubTypes.view')</a>
            </div>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-12 col-lg-6 form-group">
                    <label class="control-label require">Feedback Type</label>
                    <select class="form-control select2"  name="master_feedback_type_id"  id="master_feedback_type_id" >
                        <option value="" selected>Please select</option>
                        @foreach($feedback_types as $type_id=>$type_title)
                        <option value="{{$type_id}}" @selected(old('feedback_type_id') == $type_id)>{{$type_title}}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-12 col-lg-6 form-group">
                    {{ html()->label(__('Title'))->class('form-control-label require')->for('Title') }}

                    {{ html()
                    ->text('title')
                    ->class('form-control title')
                    ->name('title')
                    ->placeholder(__('Title'))
                    ->attribute('maxlength', 500)
                    ->autofocus()
                    ->value(old('title')) }} 
                    <p class="msgValidate"></p>
                </div>

                <div class="col-12 col-lg-6 form-group">
                    <label class="control-label">Status</label>
                    <select class="form-control select2"  name="status">
                        <option value="0" selected>Save</option>
                        <option value="1">Save & Publish</option>
                    </select>
           
                </div>
        
                    <div class="col-12 form-group row justify-content-center">
                        <div class="col-12">
                            {{ form_cancel(route('admin.masterFeedbackSubTypes.index'), __('buttons.general.cancel')) }}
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
@endsection
