@extends('backend.layouts.app')
@section('title', __('labels.backend.workorder.title') . ' | ' . app_name())
@push('after-styles')
<link rel="stylesheet" href="{{ asset('assets/css/style.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/plugins/YearPicker/yearpicker.css') }}" />
<link rel="stylesheet" type="text/css" href="{{ asset('plugins/bootstrap-tagsinput/bootstrap-tagsinput.css') }}">
<script src="{{ asset('assets/js/jquery.min.js') }}"></script>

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

    .search_btn {
        margin: 0px;
        padding: 28px 18px;
    }

    #overlay {
        position: fixed;
        top: 0;
        z-index: 100;
        width: 100%;
        height: 100%;
        display: none;
        background: rgba(0, 0, 0, 0.6);
    }

    .cv-spinner {
        height: 100%;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .spinner {
        width: 40px;
        height: 40px;
        border: 4px #ddd solid;
        border-top: 4px #2e93e6 solid;
        border-radius: 50%;
        animation: sp-anime 0.8s infinite linear;
    }

    @keyframes sp-anime {
        100% {
            transform: rotate(360deg);
        }
    }

    .is-hide {
        display: none;
    }

    .btn-info {
        background-color: #17a2b8 !important;
    }
</style>
@endpush

@section('content')
{{ html()->form('POST', route('admin.workorder.saveworkorder', ['workorder' => $latest_work_order]))->class('form-horizontal workorder')->id('workOrder')->open() }}
<div class="card">
    <div class="card-header">
        <h3 class="page-title d-inline">Work Order ({{$financialYear->name}})</h3>
        <div class="float-right">
            <a href="{{ route('admin.workorder.index') }}" class="btn btn-primary ">Back</a>
        </div>
        <div>
            <p class="text-dark lh-1"><strong>Institute/Industry Name:</strong> {{ $institute->name }}<br>
                <strong>Phone No.:</strong> {{ $institute->phone }} <strong>Email Id:</strong> {{ $institute->email }}<br>
                <strong>Address: </strong> {{ $institute->address }}
            </p>
        </div>
    </div>
    @if (session()->has('message'))
    <div class="alert alert-success">
        {{ session()->get('message') }}
    </div>
    @endif
    <div id="successfull"></div>
    <div id="errorMessage"></div>
    {{-- <div id="editor"></div> --}}
    <div class="card-body">
        <div class="row">
            <div class="col-12">
                <input type="hidden" name="institute_id" id="institute_id" value="{{ $institute->id }}">
                <input type="hidden" name="nomination_type" id="nomination_type" value="0">
                <input type="hidden" name="department_id" id="department_id" value="1" data-signing-url="{{ route('admin.officeorder.office-ajax', ['id' => base64_encode(1)]) }}">

                <div class="form-group row">
                    <div class="col-12 col-lg-6 form-group file_no ">
                        {!! Form::label('z', trans('labels.backend.officeorder.fields.fileno'), ['class' => 'control-label require']) !!}
                        {{ html()->text('file_no')
    ->class('form-control require restrictInput')
    ->placeholder(__('labels.backend.officeorder.fields.file_no'))
    ->attribute('maxlength', 500)
    ->required()
    ->autofocus() }}

                        <!-- {{ html()->text('file_no')->class('form-control require restrictInput')->placeholder(__('labels.backend.officeorder.fields.file_no'))->attribute('maxlength', 500)->autofocus() }} -->
                    </div>

                    <div class="col-12 col-lg-6 form-group signing_authority ">
                        {!! Form::label('z', trans('labels.backend.officeorder.fields.signing_authority'), [
                        'class' => 'control-label require',
                        ]) !!}
                        <select class="form-control signing_authority" name="signing_authority" required>
                            <option value="0">Please select</option>
                        </select>
                    </div>

                    <div class="col-12 col-lg-6 form-group faculty ">
                        {!! Form::label('z', trans('labels.backend.faculty.title'), [
                        'class' => 'control-label require',
                        ]) !!}
                        <select class="form-control faculty" name="faculty" required>
                            <option value="">Please select</option>
                            @if(!empty($institute->faculty) && count($institute->faculty) > 0)
                            @foreach($institute->faculty as $faculty)
                            <option value="{{ $faculty->id }}">{{ $faculty->name }}</option>
                            @endforeach
                            @else
                            <option value="" disabled >No faculty available</option>
                            @endif
                        </select>

                    </div>

                    <div class="col-12 col-lg-6 form-group ">
                        {!! Form::label('z', trans('labels.backend.workorder.fields.template'), [
                        'class' => 'control-label require',
                        ]) !!}
                        <select class="form-control template" name="template" required>
                            <option value="">Please select</option>
                            <option value="1">Template for (IIMs/IITs/RRU/HIPA/ASCI)</option>
                            <option value="2">Template for (ATI/GNEC/CEM)</option>
                        </select>
                    </div>
                </div>
                {{-- <div class="form-group row">
                    <div class="col-12 col-lg-4 form-group d-flex align-items-center">
                        <label class="require mb-0 me-2">Estimated Amount with or without GST (A) </label>
                        <input type="text" class="form-control me-2" name="without_gst_amount" value="" id="without_gst_amount" required style="width: auto;">
                    </div>
                    <span class="pt-2">+</span>
                    <div class="col-12 col-lg-3 form-group d-flex align-items-center">
                        <label class=" mb-0 me-2">GST Percentage (B)&nbsp;</label>
                        <input type="text" class="form-control me-2" name="gst_percentage" value="" id="gst_percentage" style="width: auto;">
                        <span>%</span>
                        <!-- <span class="ms-2">=</span> -->
                    </div>
                    <div class="col-12 col-lg-4 form-group d-flex align-items-center">
                        <span class="ms-1">=</span>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                        <label class="require mb-0 me-2">Total Amount (C=A+B) </label>
                        <input type="text" class="form-control" name="total_amount" id="total_amount" value="" required readonly style="width: auto;">
                    </div>
                </div>
                <div class="form-group row">
                    <div class="col-12 col-lg-4 form-group d-flex align-items-center">
                        <span><b>Note:</b> If B is zero it imply that GST is included in A otherwise provide B</span>
                    </div>
                </div> --}}

            </div>
            <p class="id" style="display:none"></p>
            <input type="hidden" name="lastid" value="" class="id">
        </div>
        <div class="form-group row justify-content-center ">
            <div class="col-12 text-center">
                <button class="btn btn-info text-center buttons" type="submit" style="background-color: #17a2b8"
                    id="generate_button">Submit</button>
            </div>
        </div>

        <div class="form-group row justify-content-center " id="showViewBt">
            <!-- @if (!empty($trainingModel->officeOrder) && !$trainingModel->officeOrder->officeorderlog->isEmpty())
            <a href="#" class="btn btn-primary view-draft" id="view-draft"
                data-url="{{ route('admin.officeorder.loaddraft', ['officeOrder' => $trainingModel->officeOrder]) }}"
                data-officeorderid="{{ $trainingModel->officeOrder->id }}"
                data-officeorderLogid="{{ $trainingModel->officeOrder->id }}">Load Previous Draft</a>
            @endif -->
        </div>
    </div>
    {{ html()->form()->close() }}
    <!--  Open editor Model -->
    <!--  Work Order  Model  -->
    <div class="modal workorderModel" id="workorderModel">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <!-- Modal Header -->
                <div class="modal-header">
                    <h4 class="modal-title">Work Order : <span id="training_name"></span> </h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <!-- Modal body -->
                <div class="modal-body col-12">
                    <div class="overlay"></div>
                    <div class="alert " id="responseMsgWorkOrder"></div>
                    <div class="alert " id="validMsgCorrugendumMail"></div>
                    <form action="{{route('admin.workorder.submit.draft')}}" method="POST" id="workOrderForm" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="work_order_id" id="work_order_id">

                        <div id="editor_workorder"></div>

                </div>
                <!-- Modal footer -->
                <!-- <div class="modal-footer d-flex justify-content-center">

                <button type="button" class="btn btn-info" id="workOrderFinal">Final Submit</button>
                <button type="submit" class="btn btn-info" id="workOrderSubmit">Submit</button>
                <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
            </div> -->
                <div class="modal-footer w-100 d-flex justify-content-between align-items-center">
                    <div class="mx-auto">
                        <span id="loadWorkOrderLog"></span>
                        <button type="button" class="btn btn-info final-submit" id="workOrderFinal">Final Submit</button>
                        <button type="submit" class="btn btn-info" id="workOrderSubmit">Submit</button>
                    </div>
                    <div>
                        <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                    </div>
                </div>
                </form>
            </div>
        </div>
    </div>
    <!-- <div class="overlay">
        <div class="cv-spinner">
            <span class="spinner"></span>
        </div>
    </div> -->
    <!-- <div id="progress-bar" style="width: 100%; background-color: #ddd; margin-top: 20px; display: none;">
    <div id="progress" style="width: 0%; height: 30px; background-color: #4CAF50;"></div>
</div> -->
    <div class="progress" style="display: none;">
        <div class="progress-bar" role="progressbar" style="width: 0%;" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>
        <span class="progress-percent" style="position: absolute; right: 10px; font-weight: bold;">0%</span>
    </div>

    @endsection
    @push('after-scripts')
    {{-- <script src="//cdn.ckeditor.com/4.5.4/full/ckeditor.js"></script> --}}
    <script src="{{ asset('assets/plugins/ckeditor/ckeditor.js') }}"></script>
    <script src="{{ asset('plugins/bootstrap-tagsinput/bootstrap-tagsinput.js') }}"></script>
    <script type="text/javascript">
        // document.querySelector('form').addEventListener('submit', function(e) {
        //     var facultySelect = document.querySelector('.faculty');
        //     if (facultySelect.options.length <= 1 || facultySelect.value === "none") {
        //         alert('No faculty available. Cannot proceed.');
        //         e.preventDefault(); // Stop form submission
        //     }
        // });

        $(document).ready(function() {
            var departmentID = 1;
            var sign_html = '<option value="">Please select</option>';
            var training_html = '<option value="">Please select</option>';
            if (departmentID) {
                let url = $("#department_id").data('signing-url');
                $.ajax({
                    url: url,
                    type: "GET",
                    dataType: "json",
                    success: function(data) {
                        $.each(data, function(key, value) {
                            $.each(value, function(id, val) {
                                if (key == "signs") {
                                    sign_html += '<option value="' + id + '" >' + val +
                                        '</option>';
                                }
                                // if (key == "training") {
                                //     training_html += '<option value="' + id + '">' +
                                //         val + '</option>';
                                // }
                            });
                        });
                        $('select[name="signing_authority"]').html(sign_html);
                        //$('select[name="training_id"]').html(training_html);

                    }
                });
            } else {
                $('select[name="office_id"]').empty();
                $('select[name="signing_authority"]').html(sign_html);
                $('select[name="training_id"]').html(training_html);
            }


            $('select[name="department_id"]').on('change', function() {
                var departmentID = $(this).val();

                var sign_html = '<option value="">Please select</option>';
                var training_html = '<option value="">Please select</option>';
                if (departmentID) {
                    $.ajax({
                        url: 'signing-ajax/' + departmentID,
                        type: "GET",
                        dataType: "json",
                        success: function(data) {

                            $.each(data, function(key, value) {
                                $.each(value, function(id, val) {
                                    if (key == "signs") {
                                        sign_html += '<option value="' + id +
                                            '">' + val + '</option>';
                                    }
                                    if (key == "training") {
                                        training_html += '<option value="' +
                                            id + '">' + val + '</option>';
                                    }
                                });
                            });
                            $('select[name="signing_authority"]').html(sign_html);
                            $('select[name="training_id"]').html(training_html);

                        }
                    });
                } else {
                    $('select[name="office_id"]').empty();
                    $('select[name="signing_authority"]').html(sign_html);
                    $('select[name="training_id"]').html(training_html);
                }
            });
        });
        //------------------  training to search----------------------//
        $(document).ready(function() {
            $("#coordinator_id").select2();
            $('#officeorder_editor').on('hidden.bs.modal', function() {
                $("#responseMsg").html("");
                if (CKEDITOR.instances.editor) CKEDITOR.instances.editor.destroy()
            });
        });

        function ckePrint() {
            var i = CKEDITOR.instances.editor_workorder;
            i.execCommand('print');
        }

        $('.budget_head').hide();
        $('#training_copy_id').prop('selectedIndex', 0);
        $('#coordinator_id').prop('selectedIndex', 0);
        $('#budget_head').prop('required', false);

        $(document).ready(function() {
            function formatCurrency(value) {
                return value.replace(/\B(?=(\d{3})+(?!\d))/g, ",");
            }

            function calculateTotal() {
                const withoutGstAmount = parseFloat($('#without_gst_amount').val().replace(/,/g, '')) || 0;
                const gstPercentage = parseInt($('#gst_percentage').val()) || 0;

                const totalAmount = withoutGstAmount + (withoutGstAmount * (gstPercentage / 100));
                $('#total_amount').val(totalAmount.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",")); // Format with commas
            }
            $('#without_gst_amount').on('input', function() {
                const value = $(this).val();
                if (!/^\d*\.?\d*$/.test(value)) {
                    $(this).val(value.replace(/[^0-9.]/g, '')); // Remove non-numeric and non-decimal characters
                } else {

                    $(this).val(formatCurrency(value));
                }
                calculateTotal();
            });
            $('#gst_percentage').on('input', function() {
                const value = $(this).val();
                if (!/^\d*$/.test(value)) {
                    $(this).val(value.replace(/[^\d]/g, '')); // Remove non-digit characters
                }
                calculateTotal();
            });
            $('#total_amount').on('keydown', function(e) {
                e.preventDefault(); // Prevent any key from being pressed
            });
        });


        /*******Word Order Start */
        // $('.workorderModel').on('shown.bs.modal', function(event) {
        $(document).on('submit', '#workOrder', function(e) {
            e.preventDefault();

            $('#institute_name').html('');
            $('#work_order_id').val('');
            $(".overlay").fadeIn(300);

            var institute = '{{$institute->id}}';
            var url = "{{route('admin.workorder.saveworkorder',[':institute']) }}";
            url = url.replace(':institute', institute);

            $.ajax({
                url: $(this).attr("action"),
                data: $(this).serialize(),
                type: 'POST',
                cache: false,
                beforeSend: function() {
                    if (CKEDITOR.instances.editor_workorder) {
                        CKEDITOR.instances.editor_workorder.destroy()
                        $('#editor_workorder').html("");
                    }
                },
                success: function(response) {
                    $('#workorderModel').modal('toggle');
                    $('.saveas-submit').prop("disabled", false);
                    $('#workOrderSubmit').prop("disabled", false);
                    $('.final-submit').prop("disabled", false);
                    $('.print-submit').prop("disabled", true);
                    $('#training_name').html(response.trainingdetails);
                    $('#work_order_id').val(response.work_order_id);
                    $('#editor_workorder').html(response.editor);
                    CKEDITOR.replace('editor_workorder', {
                        removeButtons: 'Source',
                    });
                    if (response.workOrder != null) {
                        var loadUrl = "{{ route('admin.workorder.loaddraft', ['workOrder' => ':workOrder']) }}";
                        loadUrl = loadUrl.replace(':workOrder', response.workOrder);
                        $('#loadWorkOrderLog').html(' <a href="#" class="btn btn-primary view-draft" data-url="' +
                            loadUrl +
                            '">Load Previous Draft</a>'
                        );

                    } else {
                        $('#loadWorkOrderLog').html('');
                    }
                },
                error: function() {}


            }).done(function() {
                setTimeout(function() {
                    $(".overlay").fadeOut(300);
                }, 500);
            });
        });

        $('#workOrderForm').on('submit', function(e) {
            e.preventDefault();
            var editorData = CKEDITOR.instances.editor_workorder.getData();
            var workorder_id = $('#work_order_id').val();
            var data = {
                'editor_details': editorData,
                'work_order_id': workorder_id,
                '_token': "{{csrf_token()}}"
            };
            $.ajax({
                url: $(this).attr('action'),
                type: 'POST',
                data: data,
                success: function(response) {
                    $('#responseMsgWorkOrder').html("<h5 class='alert alert-success'>Work Order has been saved in draft in successfully</h5>");
                    if (response.workOrder != null) {
                        var loadUrl = "{{ route('admin.workorder.loaddraft', ['workOrder' => ':workOrder']) }}";
                        loadUrl = loadUrl.replace(':workOrder', response.workOrder);
                        $('#loadWorkOrderLog').html(' <a href="#" class="btn btn-primary view-draft" data-url="' +
                            loadUrl +
                            '">Load Previous Draft</a>'
                        );

                    } else {
                        $('#loadWorkOrderLog').html('');
                    }
                    fadeOutAlerts();
                },
                error: function(xhr, status, error) {
                    console.error("Error:", status, error);
                }
            });
        });

        $(document).on('click', '.view-draft', function() {
            $(".overlay").fadeIn(300);
            var office_orderid = $("#moffice_orderid").val();
            // alert(office_orderid);
            // console.log(office_orderid);
            $("#moffice_orderid").val(office_orderid)
            $('.final-submit').prop("disabled", false);
            $("#responseMsg").html();
            $.ajax({
                url: $(this).data("url"),
                type: 'POST',
                cache: false,
                data: {
                    '_token': "{{ csrf_token() }}",
                },
                datatype: 'html',
                beforeSend: function() {

                    //something before send
                },
                success: function(data) {
                    data = JSON.parse(data);
                    //console.log(data.html);
                    if (CKEDITOR.instances['editor_workorder']) {
                        CKEDITOR.instances['editor_workorder'].destroy(true);
                    }
                    $('#editor_workorder').html(data.html);
                    //CKEDITOR.replace('editor').resize("100%", "100%",true);
                    CKEDITOR.replace('editor_workorder', {
                        removeButtons: 'Source',
                    });
                    //$('#officeorder_editor').modal('toggle');
                    $('.saveas-submit').prop("disabled", false);

                }
            }).done(function() {
                setTimeout(function() {
                    $(".overlay").fadeOut(300);
                }, 500);
            });
        });

        /*******Word Order End */
        function fadeOutAlerts() {
            setTimeout(function() {
                $('.alert-success, .alert-danger').fadeOut('slow');
            }, 5000);
        }

        $(".final-submit").on("click", function(e) {
            e.preventDefault();
            var desc = CKEDITOR.instances.editor_workorder.getData();
            var work_order_id = $("#work_order_id").val();
            var data = {
                'work_order_id': work_order_id,
                'editor_details': desc,
                '_token': "{{ csrf_token() }}"
            };
            jQuery.getScript('https://cdn.jsdelivr.net/npm/sweetalert2@11', function() {
                swal.fire({
                    title: 'Confirm Submission?',
                    text: "you will not be able to edit it further",
                    showCancelButton: true,
                    confirmButtonText: 'Yes',
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: "{{ route('admin.workorder.savefinal') }}",
                            data: data,
                            type: 'POST',
                            cache: false,
                            success: function(response) {
                                if (typeof response === "object") {
                                    var printfinal = ckePrint();
                                    window.location.replace("{{ route('admin.workorder.index') }}");
                                } else {
                                    try {
                                        response = JSON.parse(response);
                                        var printfinal = ckePrint();
                                        window.location.replace("{{ route('admin.workorder.index') }}");
                                    } catch (e) {
                                        console.error("Invalid JSON response:", response);
                                    }
                                }
                            }
                        });

                    } else if (result.isDenied) {
                        swal.fire('Changes are not saved', '', 'info')
                    }

                });
            });
        });
    </script>
    @endpush