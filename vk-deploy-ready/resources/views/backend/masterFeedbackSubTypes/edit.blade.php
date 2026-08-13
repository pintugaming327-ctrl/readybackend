@extends('backend.layouts.app')
@section('title', __('labels.backend.masterFeedbackSubTypes.title').' | '.app_name())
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
 {{  html()->modelForm($masterFeedbackSubType, 'PATCH', route('admin.masterFeedbackSubTypes.update', $masterFeedbackSubType->id))->class('form-horizontal')->acceptsFiles()->open() }}

<div class="card">
    <div class="card-header">
        <h3 class="page-title d-inline">@lang('labels.backend.masterFeedbackSubTypes.edit')</h3>
        <div class="float-right">
            <a href="{{ route('admin.masterFeedbackSubTypes.index') }}"
               class="btn btn-success">@lang('labels.backend.masterFeedbackSubTypes.view')</a>
        </div>
    </div>
    
    <div class="card-body">
        <div class="row">
            <div class="col-12">
                <div class="form-group row">
                    <div class="col-12 col-lg-6 form-group">
                        <label class="control-label require">Type</label>
                        <select class="form-control select2"  name="feedback_type_id"  id="feedback_type_id">
                            <option value="" selected>Please select</option>
                            @foreach($feedback_types as $type_id=>$type_title)
                            <option value="{{$type_id}}" @selected($type_id == $master_feedback_type_id) >{{$type_title}}</option>
                            @endforeach
                        </select>
                    </div>
    
                    <div class="col-12 col-lg-6 form-group">
                        {{ html()->label(__('Title'))->class('form-control-label require')->for('Title') }}

                        {{ html()->text('title')
                        ->class('form-control title')
                        ->placeholder(__('Title'))
                        ->attribute('maxlength', 500)
                        ->autofocus() }}

                    </div>
                                     
                    <div class="col-12 col-lg-6 form-group">
                        <label class="control-label">Status</label>
                        <select class="form-control select2"  name="status">
                            <option value="0" {{old('status',$masterFeedbackSubType->status)=="0"? 'selected':''}}>Save</option>
                            <option value="1" {{old('status',$masterFeedbackSubType->status)=="1"? 'selected':''}}>Save & Publish</option>
                        </select>
                    </div>

                </div>


                <div class="form-group row justify-content-center">
                    <div class="col-12">
                        {{ form_cancel(route('admin.masterFeedbackSubTypes.index'), __('buttons.general.cancel')) }}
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

