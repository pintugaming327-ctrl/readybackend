@extends('backend.layouts.app')
@section('title', __('labels.backend.masterFeedback.title').' | '.app_name())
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
 {{  html()->modelForm($MasterFeedback, 'PATCH', route('admin.masterFeedback.update', $MasterFeedback->id))->class('form-horizontal')->acceptsFiles()->open() }}

<div class="card">
    <div class="card-header">
        <h3 class="page-title d-inline">@lang('labels.backend.masterFeedback.edit')</h3>
        <div class="float-right">
            <a href="{{ route('admin.masterFeedback.index') }}"
               class="btn btn-success">@lang('labels.backend.masterFeedback.view')</a>
        </div>
    </div>
    
    <div class="card-body">
        <div class="row">
            <div class="col-12">
                <div class="form-group row">
                    <div class="col-12 col-lg-6 form-group">
                        <label class="control-label require">Feedback Type</label>
                        <select class="form-control select2"  name="feedback_type_id"  id="feedback_type_id">
                            <option value="" selected>Please select</option>
                            @foreach($feedback_types as $type_id=>$type_title)
                            <option value="{{$type_id}}" @selected($type_id == $master_feedback_type_id[0]) >{{$type_title}}</option>
                            @endforeach
                        </select>
                    </div>
    
                    <div class="col-12 col-lg-6 form-group" id="feedback_sub_type_t">
                        <label class="control-label require">Feedback Sub Type</label>
                        <select class="form-control select2"  name="feedback_sub_type" id="feedback_sub_type">
                            <option value="">Please select</option>
                        </select>
                    </div>
                  
                    <div class="col-12 col-lg-6 form-group">
                        {{ html()->label(__('title'))->class('form-control-label require')->for('Title') }}

                        {{ html()->text('title')
                        ->class('form-control title')
                        ->placeholder(__('Title'))
                        ->attribute('maxlength', 500)
                        ->autofocus() }}

                    </div>
                                     
                    <div class="col-12 col-lg-6 form-group">
                        <label class="control-label">Status</label>
                        <select class="form-control select2"  name="status">
                            <option value="0" {{old('status',$MasterFeedback->status)=="0"? 'selected':''}}>Save</option>
                            <option value="1" {{old('status',$MasterFeedback->status)=="1"? 'selected':''}}>Save & Publish</option>
                        </select>
                    </div>

                </div>


                <div class="form-group row justify-content-center">
                    <div class="col-12">
                        {{ form_cancel(route('admin.masterFeedback.index'), __('buttons.general.cancel')) }}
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
	
    $(document).ready(function(){
        var feedback = $('#feedback_type_id').val();
        if (feedback != '') {
            getFeedbackSubType(feedback);
        }


        $('#feedback_type_id').on('change',function(){
            let feedback_type_id = this.value;
            getFeedbackSubType(feedback_type_id);
        });

    });

    function getFeedbackSubType(feedback_type_id) {
        let url=APP_URL +'/user/masterFeedback/get-feedback-sub-type/'+feedback_type_id;
        $.ajax({
            url:url,
            type: "GET",
            dataType: "json",   
            success: function(data) {
                var html = '<option value="">Please Select</option>';
                $.each(data, function(key, value) {
                    html += '<option value="' + value.id + '">' + value.title + '</option>';
                });
                $('#feedback_sub_type').html(html);
                var selectedValue = {{$MasterFeedback->feedback_sub_type}};
                console.log(selectedValue);
                // Set the value of the dropdown
                    if(selectedValue != ''){
                    $("#feedback_sub_type").val(selectedValue).change();
                }
            }

        });
    }



</script>
@endpush

