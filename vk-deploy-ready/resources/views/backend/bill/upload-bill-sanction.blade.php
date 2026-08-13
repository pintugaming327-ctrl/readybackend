

@extends('backend.layouts.app')

@section('title', __('labels.backend.billsanction.title').' | '.app_name())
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

    .title {
        color: #da2d29;
    }
</style>

@endpush

@section('content')
{{ html()->form('POST')->acceptsFiles()->class('form-horizontal')->open() }}
<div class="card">
    <div class="card-header">
        <!-- <h3 class="page-title d-inline">@lang('labels.backend.studyMaterial.create')</h3> -->
        <h3 class="page-title d-inline"><u>Bill & Sanction Order</u></h3><br>
        <div class="title">
            <h6 class="page-title d-inline">Title:- {{$training_name}}</h6></br>
            <h6 class="page-title d-inline">Duration:- {{$duration}}</h6>
        </div>
        <div class="float-right">
            <a href="{{ route('admin.bill-sanction-record') }}"
                class="btn btn-success">View All</a>
        </div>

        <h4><u><b>Sponsored by</b></u></h4>
        <input type="radio" id="nic" name="sponsored_by" value="NIC" checked>
        <label for="nic"><b>NIC</b></label>

        <input type="radio" class="sponsored" id="other_inst" name="sponsored_by" value="Other Inst." style=" margin-left: 10px;">
        <label for="other_inst"><b>Other Institutes</b></label>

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

        @if($SectionId == 1)
        <div class="show-div">
            <div class="row">
                <div class="col-12 inputsContainer">
                    <h5 style="color:gray">1. <u>Bill Details</u></h5>
                    <input name="section_id" id="section_id" type="hidden" value="{{ $SectionId }}">
                    <div class="row first">
                        <div class="col-6 col-sm-3 form-group">
                            <label class="control-label require ">Bill No.</label>
                            <div class="form-validation-control">
                                <input class="form-control" placeholder="Enter Bill No." name="bill_no" id="bill_no" type="text" value="{{ isset($data['bill_no']) ? $data['bill_no'] : '' }}">
                            </div>
                        </div>

                        <div class="col-6 col-sm-2 form-group">
                            <label class="control-label require ">Bill Date</label>
                            <div class="form-validation-control">
                                <input class="form-control" placeholder="Enter Bill Date" name="bill_date" id="bill_date" type="date" value="{{ isset($data['bill_date']) ? $data['bill_date'] : '' }}">
                            </div>
                        </div>
                         <div class="col-6 col-sm-2 form-group">
                            <label class="control-label ">GST Amount </label>
                            <div class="form-validation-control">
                                <input class="form-control numeric" placeholder="Enter Only GST Amount" name="gst_bill_amount" id="gst_bill_amount" type="text" value="{{ isset($data['gst_bill_amount']) ? $data['gst_bill_amount'] : '' }}">
                            </div>
                        </div>

                        <div class="col-6 col-sm-2 form-group">
                            <label class="control-label require ">Amount</label>
                            <span style="font-size:12px">(Including GST)</span>
                            <div class="form-validation-control">
                                <input class="form-control numeric" placeholder="Enter Amount (Including GST)" name="bill_amount" id="bill_amount" type="text" value="{{ isset($data['bill_amount']) ? $data['bill_amount'] : '' }}">
                            </div>
                        </div>

                        @if (isset($data['bill_file']))
                        <div class="col-6 col-sm-2 form-group">
                            @else
                            <div class="col-6 col-sm-3 form-group">
                                @endif
                                <label class="control-label require ">Upload Bill</label>
                                <div class="form-validation-control"
                                    style="border: 1px solid #aaa;border-radius: 5px;padding: 3px;">
                                    <input type="file" name="bill_file" id="bill_file" placeholder="Please select pdf file only" class="form-control-file filemaxcheck" accept="application/pdf">
                                    <input type="hidden" name="old_image" value="{{ isset($data['bill_file']) ? $data['bill_file'] : '' }}" id="oldBillFile">
                                </div>
                            </div>

                            @if (isset($data['bill_file']))
                            <div class="col-6 col-sm-1 form-group">
                                <a href="{{ route('admin.bill-view', ['billDoc' => $data['bill_file'] ?? '#']) }}" style="font-size: 25px" target="_blank" data-toggle="tooltip" data-placement="top" title="View Document">
                                    <img src="{{ url('/assets/img/PDF_file_icon.svg.webp') }}" width="50" height="65">
                                </a>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12 inputsContainer">
                        <h5 style="color:gray">2. <u>Sanction Order Details</u></h5>
                        <div class="row first">
                            <div class="col-6 col-sm-3 form-group">
                                <label class="control-label require ">Sanction Order No.</label>
                                <div class="form-validation-control">
                                    <input class="form-control" placeholder="Enter Sanction Order No." name="sanction_order_no" id="sanction_order_no" type="text" value="{{ isset($data['sanction_order_no']) ? $data['sanction_order_no'] : '' }}">
                                </div>
                            </div>

                            <div class="col-6 col-sm-3 form-group">
                                <label class="control-label require ">Sanction Order Date</label>
                                <div class="form-validation-control">
                                    <input class="form-control" placeholder="Enter Sanction Order Date" name="sanction_order_date" id="sanction_order_date" type="date" value="{{ isset($data['sanction_order_date']) ? $data['sanction_order_date'] : '' }}">
                                </div>
                            </div>
                            <div class="col-6 col-sm-3 form-group">
                                <label class="control-label require ">Amount</label>
                                <div class="form-validation-control">
                                    <input class="form-control numeric" placeholder="Enter Amount" name="sanction_order_amount" id="sanction_order_amount" type="text" value="{{ isset($data['sanction_order_amount']) ? $data['sanction_order_amount'] : '' }}">
                                </div>
                            </div>

                            @if (isset($data['sanction_order_file']))
                            <div class="col-6 col-sm-2 form-group">
                                @else
                                <div class="col-6 col-sm-3 form-group">
                                    @endif
                                    <label class="control-label require ">Upload Sanction Order</label>
                                    <div class="form-validation-control"
                                        style="border: 1px solid #aaa;border-radius: 5px;padding: 3px;">
                                        <input type="file" name="sanction_order_file" id="sanction_order_file" placeholder="Please select pdf file only" class="form-control-file filemaxcheck" accept="application/pdf">
                                        <input type="hidden" value="{{ isset($data['sanction_order_file']) ? $data['sanction_order_file'] : '' }}" id="oldSanctionFile">
                                    </div>
                                </div>
                                @if (isset($data['sanction_order_file']))
                                <div class="col-6 col-sm-1 form-group">
                                    <a href="{{ route('admin.sanction-view', ['sanctionDoc' => $data['sanction_order_file'] ?? '#']) }}" style="font-size: 25px" target="_blank" data-toggle="tooltip" data-placement="top" title="View Document">
                                        <img src="{{ url('/assets/img/PDF_file_icon.svg.webp') }}" width="50" height="65">
                                    </a>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>


                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary draft-submit">Save as Draft</button>
                    <button type="submit" class="btn btn-success finall-submit" hidden  disabled>Final Submit</button>
                </div>
            </div>
        </div>
        @endif

        
        @if($SectionId == 2)
        <div class="show-div">
            <div class="row">
                <div class="col-12 inputsContainer">
                    <h5 style="color:gray">1. <u>Bill Details</u></h5>
                    <input name="section_idd" id="section_idd" type="hidden" value="{{ $SectionId }}">
                    <div class="row first">
                        <div class="col-6 col-sm-3 form-group">
                            <label class="control-label require ">Bill No.</label>
                            <div class="form-validation-control">
                                <input class="form-control" placeholder="Enter Bill No." name="bill_no" id="bill_no" type="text" value="{{ isset($data['bill_no']) ? $data['bill_no'] : '' }}" >
                            </div>
                        </div>
                        <div class="col-6 col-sm-2 form-group">
                            <label class="control-label require ">Bill Date</label>
                            <div class="form-validation-control">
                                <input class="form-control" placeholder="Enter Bill Date" name="bill_date" id="bill_date" type="date" value="{{ isset($data['bill_date']) ? $data['bill_date'] : '' }}" >
                            </div>
                        </div>
                        <div class="col-6 col-sm-2 form-group">
                            <label class="control-label require ">GST Amount</label>
                            <div class="form-validation-control">
                                <input class="form-control numeric" placeholder="Enter Only GST Amount" name="gst_bill_amount" id="gst_bill_amount" type="text" value="{{ isset($data['gst_bill_amount']) ? $data['gst_bill_amount'] : '' }}" >
                            </div>
                        </div>
                        <div class="col-6 col-sm-2 form-group">
                            <label class="control-label require ">Amount</label>
                            <span style="font-size:12px">(Including GST)</span>
                            <div class="form-validation-control">
                                <input class="form-control numeric" placeholder="Enter Amount (Including GST)" name="bill_amount" id="bill_amount" type="text" value="{{ isset($data['bill_amount']) ? $data['bill_amount'] : '' }}" >
                            </div>
                        </div>
                        @if (isset($data['bill_file']))
                        <div class="col-6 col-sm-2 form-group">
                            @else
                            <div class="col-6 col-sm-3 form-group">
                                @endif
                                <label class="control-label require ">Upload Bill</label>
                                <div class="form-validation-control"
                                    style="border: 1px solid #aaa;border-radius: 5px;padding: 3px;">
                                    <input type="file" name="bill_file" id="bill_file" placeholder="Please select pdf file only" class="form-control-file filemaxcheck" accept="application/pdf" >
                                    <input type="hidden" name="old_image" value="{{ isset($data['bill_file']) ? $data['bill_file'] : '' }}" id="oldBillFile">
                                </div>
                            </div>
                            @if (isset($data['bill_file']))
                            <div class="col-6 col-sm-1 form-group">
                                <a href="{{ route('admin.bill-view', ['billDoc' => $data['bill_file'] ?? '#']) }}" style="font-size: 25px" target="_blank" data-toggle="tooltip" data-placement="top" title="View Document">
                                    <img src="{{ url('/assets/img/PDF_file_icon.svg.webp') }}" width="50" height="65">
                                </a>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12 inputsContainer">
                        <h5 style="color:gray">2. <u>Sanction Order Details</u></h5>
                        <div class="row first">
                            <div class="col-6 col-sm-3 form-group">
                                <label class="control-label require ">Sanction Order No.</label>
                                <div class="form-validation-control">
                                    <input class="form-control" placeholder="Enter Sanction Order No." name="sanction_order_no" id="sanction_order_no" type="text" value="{{ isset($data['sanction_order_no']) ? $data['sanction_order_no'] : '' }}" >
                                </div>
                            </div>
                            <div class="col-6 col-sm-3 form-group">
                                <label class="control-label require ">Sanction Order Date</label>
                                <div class="form-validation-control">
                                    <input class="form-control" placeholder="Enter Sanction Order Date" name="sanction_order_date" id="sanction_order_date" type="date" value="{{ isset($data['sanction_order_date']) ? $data['sanction_order_date'] : '' }}" >
                                </div>
                            </div>
                            <div class="col-6 col-sm-3 form-group">
                                <label class="control-label require ">Amount</label>
                                <div class="form-validation-control">
                                    <input class="form-control numeric" placeholder="Enter Amount" name="sanction_order_amount" id="sanction_order_amount" type="text" value="{{ isset($data['sanction_order_amount']) ? $data['sanction_order_amount'] : '' }}">
                                </div>
                            </div>
                            @if (isset($data['sanction_order_file']))
                            <div class="col-6 col-sm-2 form-group">
                                @else
                                <div class="col-6 col-sm-3 form-group">
                                    @endif
                                    <label class="control-label require ">Upload Sanction Order</label>
                                    <div class="form-validation-control"
                                        style="border: 1px solid #aaa;border-radius: 5px;padding: 3px;">
                                        <input type="file" name="sanction_order_file" id="sanction_order_file" placeholder="Please select pdf file only" class="form-control-file filemaxcheck" accept="application/pdf" >
                                        <input type="hidden" value="{{ isset($data['sanction_order_file']) ? $data['sanction_order_file'] : '' }}" id="oldSanctionFile">
                                    </div>
                                </div>
                                @if (isset($data['sanction_order_file']))
                                <div class="col-6 col-sm-1 form-group">
                                    <a href="{{ route('admin.sanction-view', ['sanctionDoc' => $data['sanction_order_file'] ?? '#']) }}" style="font-size: 25px" target="_blank" data-toggle="tooltip" data-placement="top" title="View Document">
                                        <img src="{{ url('/assets/img/PDF_file_icon.svg.webp') }}" width="50" height="65">
                                    </a>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12 inputsContainer">
                            <h5 style="color:gray">3. <u>Payment Details</u></h5>
                            <div class="row first">
                                <div class="col-6 col-sm-4 form-group">
                                    <label class="control-label require ">UTR No.</label>
                                    <div class="form-validation-control">
                                        <input class="form-control" placeholder="Enter UTR No." name="utr_no" id="utr_no" type="text" value="{{ isset($data['utr_no']) ? $data['utr_no'] : '' }}" >
                                    </div>
                                </div>

                                <div class="col-6 col-sm-4 form-group">
                                    <label class="control-label require ">UTR Date</label>
                                    <div class="form-validation-control">
                                        <input class="form-control" placeholder="Enter Utr Date" name="utr_date" id="utr_date" type="date" value="{{ isset($data['utr_date']) ? $data['utr_date'] : '' }}">
                                    </div>
                                </div>

                                <div class="col-6 col-sm-4 form-group">
                                    <label class="control-label require ">Amount</label>
                                    <div class="form-validation-control">
                                        <input class="form-control numeric" placeholder="Enter Amount" name="amount" id="amount" type="text" value="{{ isset($data['amount']) ? $data['amount'] : '' }}">
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary draftt-submit">Save as Draft</button>
                    <button type="submit" class="btn btn-success final-submit">Final Submit</button>
                    <button type="submit" class="btn btn-success finall-submit" hidden  disabled>Final Submit</button>
                </div>
            </div>
        </div>
        @endif

        
    </div>
    <input name="training_id" id="training_id" type="hidden" value="{{$training_id}}">
    {{ html()->form()->close() }}


    <script>
        document.addEventListener("DOMContentLoaded", function() {
            var nic = document.getElementById("nic");
            var other_inst = document.getElementById("other_inst");
            var showDiv = document.querySelector(".show-div");


            nic.addEventListener("change", function() {
                showDiv.style.display = "block"; // Show the div
                $(".draft-submit").removeAttr('disabled');
                $(".draft-submit").removeAttr('hidden');
                $(".draftt-submit").removeAttr('disabled');
                $(".draftt-submit").removeAttr('hidden');
                $(".finall-submit").attr("disabled", true);
                $(".finall-submit").attr("hidden", true);
                $(".final-submit").removeAttr('disabled');
                $(".final-submit").removeAttr('hidden');
            });

            

            other_inst.addEventListener("change", function() {
                showDiv.style.display = "none"; // Hide the div
                $(".draft-submit").attr("disabled", true);
                $(".draft-submit").attr("hidden", true);
                $(".draftt-submit").attr("disabled", true);
                $(".draftt-submit").attr("hidden", true);
                $(".final-submit").attr("disabled", true);
                $(".final-submit").attr("hidden", true);
                $(".finall-submit").removeAttr('disabled');
                $(".finall-submit").removeAttr('hidden');
                

            });

        });

        $(document).ready(function() {
            let fileMaxSize={{$fileMaxSize ?? "3000"}};
            var back_url = "{{ route('admin.bill-sanction-record') }}";
            $(document).on('change', '.filemaxcheck', function() {
                var $this = $(this);
                // $.each(this.files, function(key, value) {
                //     if (value.size > 300000) {
                //         alert('Maximum file upload size limit 300 KB');
                //         $this.val("");
                //     }
                // });

                $.each(this.files, function(key, value) {
                    if (value.size/1024 > fileMaxSize) {
                alert('Maximum file upload size limit '+fileMaxSize/1000+' KB');
                $this.val("");
                }
            });
            });

            jQuery('.numeric').keyup(function() {
                this.value = this.value.replace(/[^0-9\.]/g, '');
            });

            $('.msg-info').hide();
            $('.msg-error').hide();

            $('.close-btn').click(function() {
                location.reload();
            })


            $("#bill_amount").keyup(function() {
                var bill_amount = $('#bill_amount').val();
                $('#sanction_order_amount').val(bill_amount);
                $('#amount').val(bill_amount);
            });

            $("#sanction_order_amount").keyup(function() {
                var sanction_order_amount = $('#sanction_order_amount').val();
                $('#amount').val(sanction_order_amount);
            });

             // Save AS Draft
        $('.draft-submit').on('click', function(e) {
            e.preventDefault();
            var sponsored_by = $('input[type="radio"]:checked').val();           

            var section_id = $('#section_id').val();
            var training_id = $('#training_id').val();
            // Bill Data
            var bill_no = $('#bill_no').val();
            var bill_date = $('#bill_date').val();
            var gst_bill_amount = $('#gst_bill_amount').val();
            var bill_amount = $('#bill_amount').val();
            var bill_file = $('#bill_file').prop('files')[0];

            // Sanction Data
            var sanction_order_no = $('#sanction_order_no').val();
            var sanction_order_date = $('#sanction_order_date').val();
            var sanction_order_amount = $('#sanction_order_amount').val();
            var sanction_order_file = $('#sanction_order_file').prop('files')[0];           

             // Hidden
             var oldBillFile = $('#oldBillFile').val();
            var oldSanctionFile = $('#oldSanctionFile').val();

            if (bill_file == undefined) {
                bill_file = '';
            }
            if (sanction_order_file == undefined) {
                sanction_order_file = '';
            }

            if(oldBillFile == '' && bill_file == ''){
                alert("Please Upload Bill File!");
                return false;
            }

            if(oldSanctionFile == '' && sanction_order_file == ''){
                alert("Please Upload Sanction Order File!");
                return false;
            }

            //    && utr_no =='' && utr_date == '' && amount ==''

            if (bill_no == '' || bill_date == '' || bill_amount == '' || sanction_order_no == '' || sanction_order_date == '' || sanction_order_amount == '') {
                alert("Please Fill Details");
                return false;
            }


            var formData = new FormData();
            formData.append('_token', '{{ csrf_token() }}');
            formData.append('training_id', training_id);
            formData.append('section_id', section_id);
            formData.append('bill_no', bill_no);
            formData.append('bill_date', bill_date);
            formData.append('gst_bill_amount', gst_bill_amount);
            formData.append('bill_amount', bill_amount);
            formData.append('bill_file', bill_file);
            formData.append('sanction_order_no', sanction_order_no);
            formData.append('sanction_order_date', sanction_order_date);
            formData.append('sanction_order_amount', sanction_order_amount);
            formData.append('sanction_order_file', sanction_order_file);
            formData.append('sponsored_by', sponsored_by);
            formData.append('status', 0); // For Draft

            formData.append('oldBillFile', oldBillFile);
            formData.append('oldSanctionFile', oldSanctionFile);

            $.ajax({
                url: "{{ route('admin.upload-bill-sanction-data') }}",
                data: formData,
                method: 'POST',
                contentType: false,
                processData: false,
                dataType: 'json',
                success: function(res) {
                    if (res.type == 'success') {
                        $('.msg-info').show();
                        $('.msg-info-show').text(res.msg);
                        return;
                    }

                },
                error: function(xhr) {

                }
            });
        });

        // Save AS Draftt
        $('.draftt-submit').on('click', function(e) {
            e.preventDefault();
            var sponsored_by = $('input[type="radio"]:checked').val();

            var section_idd = $('#section_idd').val();
            var training_id = $('#training_id').val();           

            // Bill Data
            var bill_no = $('#bill_no').val();
            var bill_date = $('#bill_date').val();
            var gst_bill_amount = $('#gst_bill_amount').val();
            var bill_amount = $('#bill_amount').val();
            var bill_file = $('#bill_file').prop('files')[0];

            //Sanction Data
            var sanction_order_no = $('#sanction_order_no').val();
            var sanction_order_date = $('#sanction_order_date').val();
            var sanction_order_amount = $('#sanction_order_amount').val();
            var sanction_order_file = $('#sanction_order_file').prop('files')[0];

            // Sanction Data
            var utr_no = $('#utr_no').val();
            var utr_date = $('#utr_date').val();
            var amount = $('#amount').val();

            // Hidden
            var oldBillFile = $('#oldBillFile').val();
            var oldSanctionFile = $('#oldSanctionFile').val();

            if(bill_file == undefined){
                bill_file = '';
            }

            if(sanction_order_file == undefined){
                sanction_order_file = '';
            }

            if(utr_no =='' && utr_date == '' && amount ==''){
                alert("Please Fill Details");
                return false;
            }

            if (utr_no == '' && utr_date == '') {
                alert("Please Fill Details");
                return false;
            }


            if(oldBillFile == '' && bill_file == ''){
                alert("Please Upload Bill File!");
                return false;
            }

            if(oldSanctionFile == '' && sanction_order_file == ''){
                alert("Please Upload Sanction Order File!");
                return false;
            }

            if (bill_no == '' || bill_date == '' || bill_amount == '' || sanction_order_no == '' || sanction_order_date == '' || sanction_order_amount == '' || utr_no == '' || utr_date == '' || amount =='') {
                alert("Please Fill Details");
                return false;
            }

            var formData = new FormData();
            formData.append('_token', '{{ csrf_token() }}');
            formData.append('section_idd', section_idd);
            formData.append('training_id', training_id);
            formData.append('bill_no', bill_no);
            formData.append('bill_date', bill_date);
            formData.append('gst_bill_amount', gst_bill_amount);
            formData.append('bill_amount', bill_amount);
            formData.append('bill_file', bill_file);
            formData.append('sanction_order_no', sanction_order_no);
            formData.append('sanction_order_date', sanction_order_date);
            formData.append('sanction_order_amount', sanction_order_amount);
            formData.append('sanction_order_file', sanction_order_file);
            formData.append('utr_no', utr_no);
            formData.append('utr_date', utr_date);
            formData.append('amount', amount);
            formData.append('sponsored_by', sponsored_by);

            formData.append('status', 0); // For Draftt

            formData.append('oldBillFile', oldBillFile);
            formData.append('oldSanctionFile', oldSanctionFile);

            $.ajax({
                url: "{{ route('admin.upload-bill-sanction-data') }}",
                data: formData,
                method: 'POST',
                contentType: false,
                processData: false,
                dataType: 'json',
                success: function(res) {
                    if (res.type == 'success') {
                        $('.msg-info').show();
                        $('.msg-info-show').text(res.msg);
                        return;
                    }

                },
                error: function(xhr) {

                }
            });
        });


        //for NIC code start
        // Save Data
        $('.final-submit').on('click', function(e) {
            e.preventDefault();
            var sponsored_by = $('input[type="radio"]:checked').val();           

            var section_idd = $('#section_idd').val();
            var training_id = $('#training_id').val();

            // Bill Data
            var bill_no = $('#bill_no').val();
            var bill_date = $('#bill_date').val();
            var gst_bill_amount = $('#gst_bill_amount').val();
            var bill_amount = $('#bill_amount').val();
            var bill_file = $('#bill_file').prop('files')[0];

            // Sanction Data
            var sanction_order_no = $('#sanction_order_no').val();
            var sanction_order_date = $('#sanction_order_date').val();
            var sanction_order_amount = $('#sanction_order_amount').val();
            var sanction_order_file = $('#sanction_order_file').prop('files')[0];

            // Payment Data
            var utr_no = $('#utr_no').val();
            var utr_date = $('#utr_date').val();
            var amount = $('#amount').val();

            // Hidden
            var oldBillFile = $('#oldBillFile').val();
            var oldSanctionFile = $('#oldSanctionFile').val();

               if(bill_file == undefined){
                bill_file = '';
               }
               if(sanction_order_file == undefined){
                sanction_order_file = '';
               }


            if (sponsored_by == 'NIC') {
                //Validation
                if(bill_no == ''){
                    alert("Please Enter Bill Number!");
                    return false;
                }
                if(bill_date == ''){
                    alert("Please select Bill Date!");
                    return false;
                }
                if(bill_amount == ''){
                    alert("Please Enter Amount!");
                    return false;
                }
                if(oldBillFile == '' && bill_file == ''){
                    alert("Please Upload Bill File!");
                    return false;
                }

                if(sanction_order_no == ''){
                    alert("Please Enter Sanction Order Number!");
                    return false;
                }
                if(sanction_order_date == ''){
                    alert("Please Select Sanction Order Date!");
                    return false;
                }
                if(sanction_order_amount == ''){
                    alert("Please Enter Amount!");
                    return false;
                }
                if(oldSanctionFile == '' && sanction_order_file == ''){
                    alert("Please Upload Sanction Order File!");
                    return false;
                }


                if (utr_no == '') {
                    alert("Please Enter UTR Number!");
                    return false;
                }
                if (utr_date == '') {
                    alert("Please Select UTR Date!");
                    return false;
                }
                if(amount == ''){
                    alert("Please Enter Amount!");
                    return false;
                }
            }


            var formData = new FormData();
            formData.append('_token', '{{ csrf_token() }}');
            formData.append('section_idd', section_idd);
            formData.append('training_id', training_id);
            formData.append('bill_no', bill_no);
            formData.append('bill_date', bill_date);
            formData.append('gst_bill_amount', gst_bill_amount);
            formData.append('bill_amount', bill_amount);
            formData.append('bill_file', bill_file);
            formData.append('sanction_order_no', sanction_order_no);
            formData.append('sanction_order_date', sanction_order_date);
            formData.append('sanction_order_amount', sanction_order_amount);
            formData.append('sanction_order_file', sanction_order_file);
            formData.append('utr_no', utr_no);
            formData.append('utr_date', utr_date);
            formData.append('amount', amount);
            formData.append('oldBillFile', oldBillFile);
            formData.append('oldSanctionFile', oldSanctionFile);
            formData.append('status', 1); // For Final 
            formData.append('sponsored_by', sponsored_by);

            $.ajax({
                url: "{{ route('admin.upload-bill-sanction-data') }}",
                data: formData,
                method: 'POST',
                contentType: false,
                processData: false,
                dataType: 'json',
                success: function(res) {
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
                        $.each(errors, function(key, value) {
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
        //for NIC code end
         //for Other Institutes code start
         $('.finall-submit').on('click', function(e) {
            e.preventDefault();
            var sponsored_by = $('input[type="radio"]:checked').val();

            var training_id = $('#training_id').val();         

            var formData = new FormData();
            formData.append('_token', '{{ csrf_token() }}');
            formData.append('training_id', training_id);
            formData.append('status', 1); // For Final 
            formData.append('sponsored_by', sponsored_by);

            $.ajax({
                url: "{{ route('admin.upload-bill-sanction-data') }}",
                data: formData,
                method: 'POST',
                contentType: false,
                processData: false,
                dataType: 'json',
                success: function(res) {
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
                        $.each(errors, function(key, value) {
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
         //for Other Institutes code end

        });
    </script>
    @endsection