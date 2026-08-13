
@extends('backend.layouts.app')

@section('title', __('labels.backend.financialamount.title').' | '.app_name())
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

.row.first {
    button.btn.btn-danger.removeRow {
        display: none;
    }
}
.title{
    color: #da2d29;
}
</style>

@endpush

@section('content')
{{ html()->form('POST')->acceptsFiles()->class('form-horizontal')->open() }}
<div class="card">
    <div class="card-header">
        
        <h3 class="page-title d-inline"><u>Financial Approvel Details</u></h3><br>
        <div class="title">
            <h6 class="page-title d-inline">Title:- {{$trainings->title}}</h6></br>
            <h6 class="page-title d-inline">Venue:- {{$trainings->address}}</h6></br>
            <h6 class="page-title d-inline">Duration:- {{$trainings->duration}}</h6>
        </div>
        <div class="float-right">
            <a href="{{ route('admin.financialamount.index') }}"
                class="btn btn-success">Back</a>
        </div>
        
    </div>
    <div class="card-body">
        <!-- Message Show  -->
        <div class="alert alert-info alert-dismissible msg-info" style="margin-top: 1%;">
            <button type="button" class="close close-btn">&times;</button>
            <strong class="msg-info-show color-red"></strong>
        </div>

        <div class="alert alert-danger alert-dismissible msg-error" style="margin-top: 1%;">
            <button type="button" class="close close-btn">&times;</button>
            <strong class="msg-error-show color-red"></strong>
        </div>

        <div class="show-div">
            <div class="row">
                <div class="col-12 inputsContainer">
                    <div class="row first">
                        <div class="col-6 col-sm-3 form-group">
                            <label class="control-label require ">IFD Diary Number</label>
                                <div class="form-validation-control">
                                    <input class="form-control numeric" placeholder="Enter IFD Diary Number" name="ifd_no" id="ifd_no" type="text"  value="{{ isset($trainings->ifd_no) ? $trainings->ifd_no : '' }}">
                                </div>
                            </div>

                        <div class="col-6 col-sm-3 form-group">
                            <label class="control-label require ">IFD Diary Date</label>
                            <div class="form-validation-control">
                                <input class="form-control" placeholder="Enter Diary Date" name="ifd_date" id="ifd_date" type="date" value="{{ isset($trainings->ifd_date) ? $trainings->ifd_date : '' }}">
                            </div>
                        </div>

                        <div class="col-6 col-sm-3 form-group">
                            <label class="control-label require ">Approved Amount (Rupees)</label>
                            <div class="form-validation-control">
                                <input class="form-control numeric" placeholder="Enter Approved Amount (₹)" name="approved_amount"  id="approved_amount" type="text" value="{{ isset($trainings->approved_amount) ? $trainings->approved_amount : '' }}">
                            </div>
                        </div>
                        </div>
                    </div>
                </div>
            </div>
        
         
            <div class="modal-footer">
                    <button type="submit" class="btn btn-success final-submit">Submit</button>
                </div>

        </div>

    </div>
</div>
<input name="training_id" id="training_id" type="hidden" value="{{$trainings->id}}">
{{ html()->form()->close() }}


<script>

$(document).ready(function () {

    var back_url = "{{ route('admin.financialamount.index') }}";
    jQuery('.numeric').keyup(function () {  
        this.value = this.value.replace(/[^0-9\.]/g,''); 
    });

    $('.msg-info').hide();
    $('.msg-error').hide();
    
    $('.close-btn').click(function() {
        location.reload();
    })   

    // Save Data
    $('.final-submit').on('click', function (e) {
        e.preventDefault(); 
     var training_id = $('#training_id').val();
        // Payment Data
        var ifd_no = $('#ifd_no').val();
        var ifd_date = $('#ifd_date').val();
        var approved_amount = $('#approved_amount').val();
           // Validation
           if(ifd_no == ''){
               alert("Please Enter IFD Diary Number");
               return false;
           }
           if(ifd_date == ''){
               alert("Please select IFD Diary Date");
               return false;
           }
           if(approved_amount == ''){
               alert("Please Enter Approved Amount (Rupees)");
               return false;
           }
           
        var formData = new FormData();
        formData.append('_token', '{{ csrf_token() }}');
        formData.append('training_id', training_id);
        formData.append('ifd_no', ifd_no);
        formData.append('ifd_date', ifd_date);
        formData.append('approved_amount', approved_amount);
        $.ajax({
            url: "{{ route('admin.update-financialamount-data') }}",
            data: formData,
            method: 'POST',
            contentType: false,
            processData: false,
            dataType: 'json',
            success: function (res) {
                if (res.type == 'success') {
                    $('.msg-info').show();
                    $('.msg-info-show').text(res.msg);
                    setTimeout(function() { 
                        window.location.replace(back_url);
                    }, 2000);

                    return;
                }
                
            },
            error: function(xhr) {
                if (xhr.responseJSON && xhr.responseJSON.errors) {
                    // If server returns validation errors
                    var errors = xhr.responseJSON.errors;
                    var errorMessage = '';
                    $.each(errors, function (key, value) {
                        errorMessage += value + '<br>'; // Concatenate error messages
                    });
                    // Display error message
                    $('.msg-error').show();
                    $('.msg-error-show').html(errorMessage);
                } else {
                    // For other types of errors
                    console.error('Error:', xhr.responseText);
                }
            }
        });
    
    });


});

</script>
@endsection