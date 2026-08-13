@inject('request', 'Illuminate\Http\Request')
@extends('backend.layouts.app')
@section('title', __('labels.backend.workorder.title') . ' | ' . app_name())
@section('content')
<style>
    p {
        color: black;
    }

    .form-control {
        color: black;
    }

    /**.Loader**/
    .overlay {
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

    .progress {
        /* display: none; */
        position: relative;
        height: 25px;
        background-color: #e9ecef;
        border-radius: 5px;
        overflow: hidden;
        margin-top: 15px;
    }

    .progress-bar {
        height: 100%;
        background-color: #007bff;
        transition: width 0.4s ease;
    }

    .progress-percent {
        position: absolute;
        right: 10px;
        top: 0;
        line-height: 25px;
        /* Matches progress height */
        font-weight: bold;
        color: #fff;
        font-size: 14px;
    }

    .wrap-text {
        white-space: normal !important;
        word-break: break-word;
        max-width: 300px;
        /* or any reasonable width */
    }
</style>
<div class="card">
    <div class="card-header">
        <div class="d-flex align-items-center flex-wrap mb-3">
            <h3 class="page-title mb-0 mr-3">Work Orders for Financial Year:</h3>
            <div class="form-group mb-0">
                <select name="financial_year" id="financial_year" class="form-control">
                    @foreach($financialYear as $financialyear)
                    <option value="{{ $financialyear->id }}" {{ ($financialyear->is_current === 1) ? 'selected' : '' }}>
                        {{ $financialyear->name }}
                    </option>
                    @endforeach
                </select>
            </div>
        </div>
        <br>
        <span class="text-danger">* Kindly final submit Work Order to enable upload option</span>

        <div class="card-body">
            <div class="table-responsive">
                <div class="d-block ">
                </div>
                <table id="myTable" class="table table-bordered table-striped  @can('course_delete') @if (request('show_deleted') != 1) dt-select @endif @endcan">
                    <thead>
                        <tr>
                            <th>S. No.</th>
                            <th>Institute/Industry Details</th>
                            <th>Work Order</th>
                            <!-- <th>Corrigendum</th> -->
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Traing upload Modal -->
<div class="modal fade " id="officeorder_upload" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header text-center btn-primary">
                <h4 class="modal-title white-text w-100 font-weight-bold py-2">Office Order Esign / Upload</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-12">
                        <div class="form-group ">
                            <div class="alert " id="responseMsg"></div>
                            <form action="{{ route('admin.esign.submit') }}" method="POST">
                                @csrf
                                <input type="hidden" name="training_id" id="eSignTraining_id">
                                <div class="text-center">
                                    <button type="submit" class="btn btn-primary ">Submit for eSign</button>
                                </div>
                        </div>
                    </div>
                </div>
                </form>
                <b>Or</b>
                <form action="" method="POST" enctype="multipart/form-data" id="officeorderupload">
                    @csrf
                    <input type="hidden" name="training_id" id="training_id">
                    <div class="row">
                        <div class="col-12">
                            <div class="form-group ">
                                <label class="control-label require">Office Order Upload File <span class="text-danger">(file size must be maximum 300 kb)</span></label>
                                <input type="file" name="office_order_file" id="office_order_file" placeholder="Please select pdf file only" class="form-control-file" accept="application/pdf" required>
                            </div>
                        </div>
                    </div>
            </div>
            <div class="modal-footer justify-content-center">
                <button type="submit" class="btn btn-primary officeoreder-submit">Submit</button>
            </div>
            <div class="form-group">
                <!-- <div class="progress">
                    <div class="progress-bar progress-bar-striped progress-bar-animated bg-danger" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100" style="width: 0%"></div>
                </div> -->
                <!-- Progress Bar -->
                <div class="progress">
                    <div class="progress-bar"
                        role="progressbar"
                        style="width: 0%; background-color: #007bff;"
                        aria-valuenow="0"
                        aria-valuemin="0"
                        aria-valuemax="100">
                    </div>
                    <span class="progress-percent"
                        style="position: absolute; right: 10px; top: 0; line-height: 25px; font-weight: bold; color: #fff;">
                        0%
                    </span>
                </div>
            </div>
            </form>
        </div>
    </div>
</div>
<!-- Work Order / eSign Modal -->
<div class="modal fade" id="workorder_upload" tabindex="-1" role="dialog" aria-labelledby="workorderUploadTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content shadow-lg border-0 rounded-3">

            <!-- Modal Header -->
            <div class="modal-header bg-primary text-white">
                <h4 class="modal-title fw-bold" id="workorderUploadTitle">
                    Work Order: eSign or Upload Document
                </h4>
                <button type="button" class="btn-close btn-close-white" data-dismiss="modal" aria-label="Close"></button>
            </div>

            <!-- Response Message -->
            <div class="alert mb-0 d-none" id="responseMsgWork"></div>

            <div class="modal-body">
                <div class="row g-3">

                    <!-- eSign Form -->
                    <div class="col-12">
                        <form action="{{ route('admin.workorder.esign.submit') }}" method="POST" class="text-center border rounded-3 p-3 bg-light">
                            @csrf
                            <input type="hidden" name="esign_workorder_id" id="esign_workorder_id">
                            <h6 class="fw-semibold text-secondary mb-3">Option 1: Submit for eSign</h6>
                            <button type="submit" class="btn btn-success px-4 esignSubmit">
                                <i class="fas fa-pen-nib me-2"></i> Submit for eSign
                            </button>
                        </form>
                    </div>

                    <div class="col-12 text-center my-2">
                        <span class="fw-bold text-muted">OR</span>
                    </div>

                    <!-- Upload Form -->
                    <div class="col-12">
                        <form action="" method="POST" enctype="multipart/form-data" id="workorderupload" class="border rounded-3 p-3 bg-light">
                            @csrf
                            <input type="hidden" name="work_order_id" id="workorder_institute_id">

                            <h6 class="fw-semibold text-secondary mb-3">Option 2: Upload Work Order File</h6>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Choose PDF File <span class="text-danger">(Max 300 KB)</span></label>
                                <input type="file" name="work_order_file" id="work_order_file" class="form-control" accept="application/pdf" required>
                            </div>

                            <div class="text-center">
                                <button type="submit" class="btn btn-primary px-4 workoreder-submit">
                                    <i class="fas fa-upload me-2"></i> Upload File
                                </button>
                            </div>

                            <!-- Progress Bar -->
                            <div class="progress mt-3 d-none" id="uploadProgress">
                                <div class="progress-bar progress-bar-striped progress-bar-animated bg-primary"
                                    role="progressbar" style="width: 0%"
                                    aria-valuenow="0" aria-valuemin="0" aria-valuemax="100">
                                </div>
                            </div>
                        </form>
                    </div>

                </div>
            </div>

            <!-- Modal Footer -->
            <div class="modal-footer bg-light border-0 justify-content-center">
                <small class="text-muted">Ensure your Work Order file is correct before submission.</small>
            </div>
        </div>
    </div>
</div>


<!-- Revise / eSign  Modal -->
<div class="modal fade" id="workorder_revise_upload" tabindex="-1" role="dialog" aria-labelledby="workorderUploadTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content shadow-lg border-0 rounded-3">

            <!-- Modal Header -->
            <div class="modal-header bg-primary text-white">
                <h4 class="modal-title fw-bold" id="workorderReviseUploadTitle">
                    Work Order Revise : eSign or Upload Document
                </h4>
                <button type="button" class="btn-close btn-close-white" data-dismiss="modal" aria-label="Close"></button>
            </div>

            <!-- Response Message -->
            <div class="alert mb-0 d-none" id="responseReviseMsgWork"></div>

            <div class="modal-body">
                <div class="row g-3">

                    <!-- eSign Form -->
                    <div class="col-12">
                        <form action="{{ route('admin.workorder.revise.esign.submit') }}" method="POST" class="text-center border rounded-3 p-3 bg-light">
                            @csrf
                            <input type="hidden" name="esign_revise_id" id="esign_revise_id">
                            <h6 class="fw-semibold text-secondary mb-3">Option 1: Submit for eSign</h6>
                            <button type="submit" class="btn btn-success px-4 esignSubmit">
                                <i class="fas fa-pen-nib me-2"></i> Submit for eSign
                            </button>
                        </form>
                    </div>

                    <div class="col-12 text-center my-2">
                        <span class="fw-bold text-muted">OR</span>
                    </div>

                    <!-- Upload Form -->
                    <div class="col-12">
                        <form action="" method="POST" enctype="multipart/form-data" id="reviseupload" class="border rounded-3 p-3 bg-light">
                            @csrf
                            <input type="hidden" name="revise_id" id="revise_id">

                            <h6 class="fw-semibold text-secondary mb-3">Option 2: Upload Work Order Revise File</h6>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Choose PDF File <span class="text-danger">(Max 300 KB)</span></label>
                                <input type="file" name="revise_file" id="revise_file" class="form-control" accept="application/pdf" required>
                            </div>

                            <div class="text-center">
                                <button type="submit" class="btn btn-primary px-4 revise-submit">
                                    <i class="fas fa-upload me-2"></i> Upload File
                                </button>
                            </div>

                            <!-- Progress Bar -->
                            <div class="progress mt-3 d-none" id="uploadProgress">
                                <div class="progress-bar progress-bar-striped progress-bar-animated bg-primary"
                                    role="progressbar" style="width: 0%"
                                    aria-valuenow="0" aria-valuemin="0" aria-valuemax="100">
                                </div>
                            </div>
                        </form>
                    </div>

                </div>
            </div>

            <!-- Modal Footer -->
            <div class="modal-footer bg-light border-0 justify-content-center">
                <small class="text-muted">Ensure your Work Order Revise file is correct before submission.</small>
            </div>
        </div>
    </div>
</div>

<!-- Work Order upload Modal --
    <div class="modal fade " id="workorder_upload" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header text-center btn-primary">
                    <h4 class="modal-title white-text w-100 font-weight-bold py-2">Work Order Esign / Upload</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-12">
                            <div class="form-group ">
                                <div class="alert " id="responseMsgWork"></div>
                                <form action="{{ route('admin.workorder.esign.submit') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="esign_workorder_id" id="esign_workorder_id">
                                    <div class="text-center">
                                        <button type="submit" class="btn btn-primary ">Submit for eSign</button>
                                    </div>
                            </div>
                        </div>
                    </div>
                    </form>
                    <b>Or</b>
                    <form action="" method="POST" enctype="multipart/form-data" id="workorderupload">
                        @csrf
                        <input type="hidden" name="work_order_id" id="workorder_institute_id">
                        <div class="row">
                            <div class="col-12">
                                <div class="form-group ">
                                    <label class="control-label require">Work Order Upload File <span class="text-danger">(file size must be maximum 300 kb)</span></label>
                                    <input type="file" name="work_order_file" id="work_order_file" placeholder="Please select pdf file only" class="form-control-file" accept="application/pdf" required>
                                </div>
                            </div>
                        </div>
                </div>
                <div class="modal-footer justify-content-center">
                    <button type="submit" class="btn btn-primary workoreder-submit">Submit</button>
                </div>
                <div class="form-group">
                    <!-- <div class="progress">
                    <div class="progress-bar progress-bar-striped progress-bar-animated bg-danger" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100" style="width: 0%"></div>
                </div> -->
<!-- Progress Bar --
                <div class="progress">
                    <div class="progress-bar"
                        role="progressbar"
                        style="width: 0%; background-color: #007bff;"
                        aria-valuenow="0"
                        aria-valuemin="0"
                        aria-valuemax="100">
                    </div>
                    <span class="progress-percent"
                        style="position: absolute; right: 10px; top: 0; line-height: 25px; font-weight: bold; color: #fff;">
                        0%
                    </span>
                </div>
            </div>
            </form>
        </div>
    </div>
</div> -->
<!--   Send mail Work Order  Model  -->
<div class="modal " id="mailModal">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <!-- Modal Header -->
            <div class="modal-header">
                <h4 class="modal-title">Work Order Mail for <span id="instituteName"></span></h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <!-- Modal body -->
            <div class="modal-body col-12">
                <form action="{{route('admin.workorder.mail.send')}}" method="POST" id="mailform" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="work_order_id" id="workOrder">
                    <input type="hidden" name="work_order_doc_id" id="workOrderDoc">
                    <div class="form-group">
                        <label>To</label>
                        <input type="email" name="email" id="email" placeholder="Email" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>CC</label>
                        <input type="text" name="cc" id="cc" placeholder="CC Email" class="form-control" required>
                        <!-- <input type="email" name="cc" id="hogemail" placeholder="CC Email" class="form-control"> -->
                    </div>
                    <div class="form-group">
                        <label>Subject</label>
                        <input type="text" name="subject" id="subject" placeholder="Subject" class="form-control" required>
                    </div>
                    <hr>
                    <!-- "Mail body" -->
                    <label>Mail Body</label>
                    <div class="alert " id="responseMsgWorkMail"></div>
                    <div id="editor"></div>
                    <!-- <div>
                        <p>यह ईमेल HoG (प्रशिक्षण) के अनुमोदन से भेजा गया है<br>This mail is being sent with the approval of HOG(Training).</p>
                        <h4>महोदय/महोदया,</h4>
                        <p>Sir/Madam,</p>
                        <h4>मुझे उपर्युक्त विषय पर इसके साथ कार्यालय आदेश (संलग्न) अग्रेषित करने का निर्देश दिया गया है |</h4>
                        <p>I am directed to forward herewith attached office order on the subject mentioned above</p>
                        <hr>
                        <p>सादर / Regards,</p><br>
            <p id="trackcopy"></p>
            <p>राष्ट्रीय सूचना-विज्ञान केंद्र / National Informatics Centre</p>
            <p>इलेक्ट्रॉनिकी और सूचना प्रौद्योगिकी मंत्रालय / Ministry of Electronics and Information Technology</p>
            <p>ए-ब्लॉक, केंद्रीय सरकार कार्यालय परिसर, लोधी रोड, नई दिल्ली-110003 भारत</p>
            <p>A-Block, Central Government Office Complex, Lodi Road, New Delhi-110003 India</p><br>
                    </div> -->
                    <hr>
                    <p class="font-weight-bold">1 Attachment(s) .</p>
                    <p id="attchedWorkOrder"></p>
            </div>
            <!-- Modal footer -->
            <div class="modal-footer float-center">
                <button type="button" class="btn btn-info" id="sendmail">Send</button>
                <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
            </div>
            </form>
        </div>
    </div>
</div>
<!--  Send Revise Work Order Mail -->
<div class="modal " id="mailReviseModal">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <!-- Modal Header -->
            <div class="modal-header">
                <h4 class="modal-title">Revise Work Order Mail for <span id="instituteName"></span></h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <!-- Response Message -->
            <div class="alert mb-0 d-none" id="rResponseMsg"></div>
            <!-- Modal body -->
            <form action="{{route('admin.workorder.revise.mail.send')}}" method="POST" id="mailReviseform" enctype="multipart/form-data">
                <div class="modal-body col-12">
                    @csrf
                    <input type="hidden" name="work_order_id" id="workOrder">
                    <input type="hidden" name="work_order_doc_id" id="workOrderDoc">
                    <input type="hidden" name="revise_id" id="mail_revise_id">
                    <div class="form-group">
                        <label>To</label>
                        <input type="email" name="email" id="remail" placeholder="Email" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>CC</label>
                        <input type="text" name="cc" id="rcc" placeholder="CC Email" class="form-control" required>
                        <!-- <input type="email" name="cc" id="hogemail" placeholder="CC Email" class="form-control"> -->
                    </div>
                    <div class="form-group">
                        <label>Subject</label>
                        <input type="text" name="subject" id="rsubject" placeholder="Subject" class="form-control" required>
                    </div>
                    <hr>
                    <!-- "Mail body" -->
                    <label>Mail Body</label>
                    <div class="alert " id="responseMsgReviseMail"></div>
                    <div id="reditor"></div>
                    <hr>
                    <p class="font-weight-bold">1 Attachment(s) .</p>
                    <p id="attchedRevise"></p>
                </div>
                <!-- Modal footer -->
                <div class="modal-footer float-center">
                    <button type="button" class="btn btn-info" id="sendRevisemail">Send</button>
                    <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!--  Work Order  Model  -->
<div class="modal workorderModel" id="#workorderModel">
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
<div class="overlay">
    <div class="cv-spinner">
        <span class="spinner"></span>
    </div>
</div>
<!-- <div id="progress-bar" style="width: 100%; background-color: #ddd; margin-top: 20px; display: none;">
    <div id="progress" style="width: 0%; height: 30px; background-color: #4CAF50;"></div>
</div> -->
<!-- <div class="progress" style="display: none;">
    <div class="progress-bar" role="progressbar" style="width: 0%;" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>
    <span class="progress-percent" style="position: absolute; right: 10px; font-weight: bold;">0%</span>
</div> -->
@endsection
@push('after-scripts')
<script src="{{ asset('assets/plugins/ckeditor/ckeditor.js') }}" charset="utf-8"></script>
<script src="{{ asset('plugins/bootstrap-tagsinput/bootstrap-tagsinput.js') }}"></script>
<script>
    var table;
    $(document).ready(function() {
        var i = 0;
        //////   financial year start ///
        var financialyear = $('#financial_year').val();
        var url = "{{ route('admin.workorder.get_institute_data',['financialyear'=>':financialyear']) }}";
        url = url.replace(':financialyear', financialyear);
        table = $('#myTable').DataTable({
            processing: true,
            serverSide: true,
            responsive: true,
            autoWidth: false,
            ajax: url,
            columns: [{
                    data: 'DT_RowIndex',
                    name: 'DT_RowIndex',
                },
                {
                    data: 'details',
                    name: 'details'
                },
                {
                    data: 'workorder',
                    name: 'workorder'
                },
                // {
                //     data: 'corrigendum',
                //     name: 'corrigendum',
                //     className: 'p-0 '
                // }
                //{data: 'action', name: 'action', orderable: false, searchable: false},
            ],
            'columnDefs': [{
                    "targets": 0, // your case first column
                    "className": "text-center",
                    "width": "1%"
                },
                {
                    targets: [1],
                    className: 'wrap-text'
                }
            ]
        });
        //  financial year Update DataTable URL when dropdown changes
        $('#financial_year').on('change', function() {
            financialyear = $(this).val();
            var newUrl = "{{ route('admin.workorder.get_institute_data', ['financialyear' => ':financialyear']) }}".replace(':financialyear', financialyear);
            table.ajax.url(newUrl).load(); // Reload DataTable with new URL
        });



        ///  send  Workorder mail  
        $("#sendRevisemail").on("click", function(e) {
            e.preventDefault();
            $(".overlay").fadeIn(300);
            $('#rResponseMsg').removeClass("d-none");
            var desc = CKEDITOR.instances.reditor.getData();
            $.ajax({
                url: "{{route('admin.workorder.revise.mail.send')}}",
                type: 'POST',
                data: $("#mailReviseform").serialize() + "&editor_details=" + desc,
                dataType: 'json',
                beforeSend: function() {
                    if (CKEDITOR.instances.reditor) {
                        CKEDITOR.instances.reditor.destroy()
                        $('#reditor').html("");
                    }
                },
                complete: function(xhr) {
                    // $('.corrigendum-submit').prop("disabled", false);
                    table.ajax.reload(null, false);
                },
                success: function(data) {
                    if (data.status == true) {
                        alert("Mail Sent");
                        $('#mailReviseModal').modal('toggle');
                    }
                },
                error: function(xhr) {
                    $('#rResponseMsg').removeClass("alert-success").addClass("alert-danger");
                    $('#rResponseMsg').empty(); // clear previous messages
                    if (xhr.responseJSON && xhr.responseJSON.errors) {
                        // If Laravel-style validation errors
                        $.each(xhr.responseJSON.errors, function(key, value) {
                            $('#rResponseMsg').append('<p>' + value + '</p>');
                        });
                    } else if (xhr.responseJSON && xhr.responseJSON.message) {
                        // Single error message
                        $('#rResponseMsg').append('<p>' + xhr.responseJSON.message + '</p>');
                    } else {
                        // Fallback for other errors
                        $('#rResponseMsg').append('<p>Something went wrong. Please try again.</p>');
                    }
                    $('#rResponseMsg').show();
                    fadeOutAlerts();
                }
            }).done(function() {
                setTimeout(function() {
                    $(".overlay").fadeOut(300);
                }, 500);
            });
        });
    });
    $('.officeo').click(function() {
        $('#officeorderupload')[0].reset();
    })
    /**  Corrigendum File upload **/
    $('#corrigendum_upload').on('show.bs.modal', function(event) {
        var officeorderid = $(event.relatedTarget).attr('data-officeorderuploadid');
        var office_order_id = $(event.relatedTarget).attr('data-officeorderid');
        $("#officeorder_upload_id").val(officeorderid);
        $("#officeorder_id").val(office_order_id);
    });
    $('#corrigendum_upload').on('hidden.bs.modal', function(event) {
        $('#corrigendumupload')[0].reset();
        $('#cResponseMsg').hide();
    });
    $('.officeo').click(function() {
        $('#corrigendumupload')[0].reset();
    })
    /*******Word Order Start */
    $('.workorderModel').on('shown.bs.modal', function(event) {
        $('#training_name').html('');
        $('#work_order_id').val('');
        $(".overlay").fadeIn(300);
        var trainingId = $(event.relatedTarget).attr('data-trainid');
        var url = "{{route('admin.workorder.generate',[':trainingid']) }}";
        url = url.replace(':trainingid', trainingId);
        $.ajax({
            url: url,
            type: 'get',
            dataType: 'json',
            processData: false,
            contentType: false,
            beforeSend: function() {
                if (CKEDITOR.instances.editor_workorder) {
                    CKEDITOR.instances.editor_workorder.destroy()
                    $('#editor_workorder').html("");
                }
            },
            success: function(response) {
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
                                window.location.replace("{{ route('admin.officeorder.index') }}");
                            } else {
                                try {
                                    response = JSON.parse(response);
                                    var printfinal = ckePrint();
                                    window.location.replace("{{ route('admin.officeorder.index') }}");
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
    $('#workorder_upload').on('show.bs.modal', function(event) {
        var filtre = $(event.relatedTarget).attr('data-trainid');
        $("#workorder_institute_id").val(filtre);
        $("#esign_workorder_id").val(filtre);
    });
    $('#workorder_upload').on('hidden.bs.modal', function(event) {
        $('#workorderupload')[0].reset();
        $('#responseMsgWork').hide();
        $('#responseMsgWork').addClass('d-none');
    });
    //// Revise Work Upload
    $('#workorder_revise_upload').on('show.bs.modal', function(event) {
        var filtre = $(event.relatedTarget).attr('data-trainid');
        $("#revise_id").val(filtre);
        $("#esign_revise_id").val(filtre);
    });
    $('#workorder_revise_upload').on('hidden.bs.modal', function(event) {
        $('#reviseupload')[0].reset();
        $('#responseReviseMsgWork').hide();
        $('#responseReviseMsgWork').addClass('d-none');
    });
    $('.worko').click(function() {
        $('#workorderupload')[0].reset();
    })
    /***** Upload Work Order File Start *****/
    $("#workorderupload").on('submit', function(event) {
        event.preventDefault();
        $('#responseMsg').html('').hide();
        $('#responseMsgWork').hide();
        $('#responseMsgWork').addClass('d-none');
        var files = $('#work_order_file')[0].files;
        var formStaticData = $(this).serializeArray();
        var data = new FormData();
        // Append form fields to FormData
        $.each(formStaticData, function(key, input) {
            data.append(input.name, input.value);
        });
        // Append file
        if (files.length > 0) {
            data.append('work_order_file', files[0]);
        }
        $.ajax({
            url: "{{ route('admin.workorder.upload_workorder_file') }}",
            method: 'POST',
            data: data,
            dataType: 'json',
            processData: false,
            contentType: false,
            beforeSend: function() {
                $('.progress').show();
                $('.progress-bar').css("width", '0%').attr("aria-valuenow", 0);
                $('.progress-percent').text('0%');
                $('.workoreder-submit').prop("disabled", true);
                $('.esignSubmit').prop("disabled", true);
            },
            xhr: function() {
                var xhr = new window.XMLHttpRequest();
                xhr.upload.addEventListener("progress", function(event) {
                    if (event.lengthComputable) {
                        var percentage = Math.round((event.loaded / event.total) * 100);
                        // Update the progress bar and percent
                        $('.progress .progress-bar')
                            .css("width", percentage + '%')
                            .attr("aria-valuenow", percentage);
                        $('.progress .progress-percent').text(percentage + '%');
                    }
                }, false);
                return xhr;
            },
            success: function(response) {
                if (response.success == 1) {
                    $('#responseReviseMsgWork')
                        .removeClass("alert-danger")
                        .addClass("alert-success")
                        .html(response.message)
                        .show();
                    // Reset the form
                    $('#workorderupload')[0].reset();
                } else {
                    $('#responseReviseMsgWork')
                        .removeClass("alert-success")
                        .addClass("alert-danger")
                        .html(response.message)
                        .show();
                    $('.progress-bar').css("width", '0%').attr("aria-valuenow", 0);
                    $('.progress-percent').text('0%');
                }
            },
            error: function(xhr) {
                console.log(xhr);
                $('#responseReviseMsgWork')
                    .removeClass("alert-success")
                    .addClass("alert-danger");
                const responses = xhr.responseJSON?.errors;
                if (responses) {
                    let errorMessages = '';
                    $.each(responses, function(i, v) {
                        errorMessages += `<p>${v}</p>`;
                    });
                    $('#responseReviseMsgWork').html(errorMessages).show();
                } else {
                    $('#responseReviseMsgWork').html("An unexpected error occurred.").show();
                }
            },
            complete: function() {
                $('.workoreder-submit').prop("disabled", false);
                // $('.esignSubmit').prop("disabled", false);
                // ✅ Reload the DataTable
                if (typeof table !== 'undefined') {
                    table.ajax.reload(null, false);
                }
            }
        });
    });

    /***** Upload Revise File Start *****/
    $("#reviseupload").on('submit', function(event) {
        event.preventDefault();
        $('#responseReviseMsg').html('').hide();
        $('#responseReviseMsgWork').hide();
        $('#responseReviseMsgWork').addClass('d-none');
        var files = $('#revise_file')[0].files;
        var formStaticData = $(this).serializeArray();
        var data = new FormData();
        // Append form fields to FormData
        $.each(formStaticData, function(key, input) {
            data.append(input.name, input.value);
        });
        // Append file
        if (files.length > 0) {
            data.append('revise_file', files[0]);
        }
        $.ajax({
            url: "{{ route('admin.workorder.upload_revise_file') }}",
            method: 'POST',
            data: data,
            dataType: 'json',
            processData: false,
            contentType: false,
            beforeSend: function() {
                $('.progress').show();
                $('.progress-bar').css("width", '0%').attr("aria-valuenow", 0);
                $('.progress-percent').text('0%');
                $('.workoreder-submit').prop("disabled", true);
                $('.esignSubmit').prop("disabled", true);
            },
            xhr: function() {
                var xhr = new window.XMLHttpRequest();
                xhr.upload.addEventListener("progress", function(event) {
                    if (event.lengthComputable) {
                        var percentage = Math.round((event.loaded / event.total) * 100);
                        // Update the progress bar and percent
                        $('.progress .progress-bar')
                            .css("width", percentage + '%')
                            .attr("aria-valuenow", percentage);
                        $('.progress .progress-percent').text(percentage + '%');
                    }
                }, false);
                return xhr;
            },
            success: function(response) {
                if (response.success == 1) {
                    $('#responseReviseMsgWork')
                        .removeClass("alert-danger")
                        .addClass("alert-success")
                        .html(response.message)
                        .show();
                    // Reset the form
                    $('#reviseupload')[0].reset();
                } else {
                    $('#responseReviseMsgWork')
                        .removeClass("alert-success")
                        .addClass("alert-danger")
                        .html(response.message)
                        .show();
                    $('.progress-bar').css("width", '0%').attr("aria-valuenow", 0);
                    $('.progress-percent').text('0%');
                }
            },
            error: function(xhr) {
                console.log(xhr);
                $('#responseReviseMsgWork')
                    .removeClass("alert-success")
                    .addClass("alert-danger");
                const responses = xhr.responseJSON?.errors;
                if (responses) {
                    let errorMessages = '';
                    $.each(responses, function(i, v) {
                        errorMessages += `<p>${v}</p>`;
                    });
                    $('#responseReviseMsgWork').html(errorMessages).show();
                } else {
                    $('#responseReviseMsgWork').html("An unexpected error occurred.").show();
                }
            },
            complete: function() {
                $('.revise-submit').prop("disabled", false);
                // $('.esignSubmit').prop("disabled", false);
                // ✅ Reload the DataTable
                if (typeof table !== 'undefined') {
                    table.ajax.reload(null, false);
                }
            }
        });
    })

    function ckePrint() {
        var i = CKEDITOR.instances.editor_workorder;
        i.execCommand('print');
    }
    ///   get  mail details from Work Order
    $(document).on('click', '.mailWorkOrder', function(event) {
        $(".overlay").fadeIn(300);
        var workorderid = $(this).attr('data-workorderid');
        $.ajax({
            url: $(this).attr('data-mailurl'),
            type: 'get',
            dataType: 'json',
            processData: false,
            contentType: false,
            complete: function(xhr) {},
            beforeSend: function() {
                if (CKEDITOR.instances.editor) {
                    CKEDITOR.instances.editor.destroy()
                    $('#editor').html("");
                }
            },
            success: function(response) {
                var to = '';
                var cc = '';
                // $.each(response.officeorderCandidate, function(id, user_email) {
                //     to += user_email + ';';
                // });
                $('#email').val(response.to);
                $.each(response.cc, function(id, user_email) {
                    cc += user_email + ';';
                });
                $('#cc').val(cc);
                let subject = response.subject;
                $('#subject').val(subject);
                $('#trackcopy').html(response.trackcopy);
                $('#workOrder').val(response.work_order_id);
                $('#attchedWorkOrder').html(response.attchedWorkOrder);
                $('#editor').html(response.editor);
                CKEDITOR.replace('editor', {
                    removeButtons: 'Source',
                });
            },
            error: function(xhr) {
                $('#cResponseMsg').removeClass("alert-success");
                $('#cResponseMsg').addClass("alert-danger");
                $.each(responses, function(i, v) {
                    $('#cResponseMsg').empty().append(v);
                });
                $('#cResponseMsg').show();
            }
        }).done(function() {
            setTimeout(function() {
                $(".overlay").fadeOut(300);
            }, 500);
        });
    });
    ///  send  Workorder mail  
    $("#sendmail").on("click", function(e) {
        e.preventDefault();
        $(".overlay").fadeIn(300);
        var desc = CKEDITOR.instances.editor.getData();
        $.ajax({
            url: "{{route('admin.workorder.mail.send')}}",
            type: 'POST',
            data: $("#mailform").serialize() + "&editor_details=" + desc,
            dataType: 'json',
            beforeSend: function() {
                if (CKEDITOR.instances.editor) {
                    CKEDITOR.instances.editor.destroy()
                    $('#editor').html("");
                }
            },
            complete: function(xhr) {
                // $('.corrigendum-submit').prop("disabled", false);
                table.ajax.reload(null, false);
            },
            success: function(data) {
                if (data.status == true) {
                    alert("Mail Sent");
                    $('#mailModal').modal('toggle');
                }
            },
            error: function(xhr) {}
        }).done(function() {
            setTimeout(function() {
                $(".overlay").fadeOut(300);
            }, 500);
        });
    });



    //// get Revise Mail
    $(document).on('click', '.mailRevise', function(event) {
        $(".overlay").fadeIn(300);
        var workorderid = $(this).attr('data-workorderid');
        $.ajax({
            url: $(this).attr('data-mailurl'),
            type: 'get',
            dataType: 'json',
            processData: false,
            contentType: false,
            complete: function(xhr) {},
            beforeSend: function() {
                if (CKEDITOR.instances.reditor) {
                    CKEDITOR.instances.reditor.destroy()
                    $('#reditor').html("");
                }
            },
            success: function(response) {
                var to = '';
                var cc = '';
                // $.each(response.officeorderCandidate, function(id, user_email) {
                //     to += user_email + ';';
                // });
                $('#remail').val(response.to);
                $.each(response.cc, function(id, user_email) {
                    cc += user_email + ';';
                });
                $('#rcc').val(cc);
                let subject = response.subject;
                $('#rsubject').val(subject);
                $('#trackcopy').html(response.trackcopy);
                $('#workOrder').val(response.work_order_id);
                $('#mail_revise_id').val(response.revise_id);
                $('#attchedRevise').html(response.attchedWorkOrder);
                $('#reditor').html(response.editor);
                CKEDITOR.replace('reditor', {
                    removeButtons: 'Source',
                });
            },
            error: function(xhr) {
                $('#cResponseMsg').removeClass("alert-success");
                $('#cResponseMsg').addClass("alert-danger");
                $.each(responses, function(i, v) {
                    $('#cResponseMsg').empty().append(v);
                });
                $('#cResponseMsg').show();
            }
        }).done(function() {
            setTimeout(function() {
                $(".overlay").fadeOut(300);
            }, 500);
        });
    });
</script>
@endpush