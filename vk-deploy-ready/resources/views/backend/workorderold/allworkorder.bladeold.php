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
    max-width: 300px; /* or any reasonable width */
}

</style>
<div class="card">
    <div class="card-header">
        <h3 class="page-title float-left mb-0">Work Orders</h3>
        <br>
        <span class="text-danger">* Kindly final submit Work Order/ Corrigendum to enable upload option</span>
        {{-- @can('course_create')
                <div class="float-right">
                    <a href="{{ route('admin.officeorder.create') }}" class="btn btn-success">Office Order Create</a>

    </div>
    @endcan --}}
    <div class="card-body">
        <div class="table-responsive">
            <div class="d-block">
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


<!-- Corrigendum upload Modal -->
<div class="modal fade " id="corrigendum_upload" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header text-center btn-primary">
                <h4 class="modal-title white-text w-100 font-weight-bold py-2">Corrigendum Upload</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="alert " id="cResponseMsg"></div>
            <form action="" method="POST" enctype="multipart/form-data" id="corrigendumupload">
                @csrf
                <input type="hidden" name="officeorder_upload_id" id="officeorder_upload_id">
                <input type="hidden" name="officeorder_id" id="officeorder_id">
                <div class="modal-body">
                    <div class="row">
                        <div class="col-12">
                            <!--<div class="form-group ">
                                    <label class="control-label require">Office Order No.</label>
                                    <input type="text" name="office_order_id"
                                        placeholder="Please Enter Office Order no:- Ex. 44/2023-2024"
                                        class="form-control" required>
                                </div>-->
                            <div class="form-group ">

                                <label class="control-label require">Corrigendum Upload File <span class="text-danger">(file size must be maximum 300 kb)</span></label>
                                <input type="file" name="file" id="file" placeholder="Please select pdf file only" class="form-control-file" accept="application/pdf" required>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer justify-content-center">
                    <button type="submit" class="btn btn-primary corrigendum-submit">Submit</button>
                </div>

                <div class="form-group">
                    <div class="progress">
                        <div class="progress-bar progress-bar-striped progress-bar-animated bg-danger" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100" style="width: 0%"></div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>



<!-- Work Order upload Modal -->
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
                <form action="" method="POST" enctype="multipart/form-data" id="workorderupload">
                    @csrf
                    <input type="hidden" name="institute_id" id="workorder_institute_id">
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

<!--   Send mail Model  -->
<div class="modal " id="mailModal">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">

            <!-- Modal Header -->
            <div class="modal-header">
                <h4 class="modal-title">Office Order Mail</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>

            <!-- Modal body -->
            <div class="modal-body col-12">
                <form action="{{url('user/officeorder/mail/sendmail')}}" method="POST" id="mailform" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="office_order_id" id="officeOrder">
                    <input type="hidden" name="office_order_doc_id" id="officeOrderDoc">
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
                    <div class="alert " id="responseMsgOfficeMail"></div>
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
                    <p id="attchedOfficerOrder"></p>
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


<!--   Send mail details to Internal External coordinator for officer order Model  -->
<div class="modal " id="mailInterExteroModal">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <!-- Modal Header -->
            <div class="modal-header">
                <h4 class="modal-title">Send Mail to External Co-ordinator</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <!-- Modal body -->
            <div class="modal-body col-12">
                <form action="" method="POST" id="oie_mailform" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="office_order_id" id="oie_officeOrder">
                    <input type="hidden" name="office_order_doc_id" id="oie_officeOrderDoc">
                    <input type="hidden" name="oie_attached_attendance_sheet" id="oie_attchedAttendance">
                    <input type="hidden" name="oie_attached_participants_sheet" id="oie_attchedParticipants">
                    <div class="form-group">
                        <label>To</label>
                        <input type="email" name="email" id="oie_email" placeholder="Email" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>CC</label>
                        <input type="text" name="cc" id="oie_cc" placeholder="CC Email" class="form-control" required>
                        <!-- <input type="email" name="cc" id="hogemail" placeholder="CC Email" class="form-control"> -->
                    </div>
                    <div class="form-group">
                        <label>Subject</label>
                        <input type="text" name="subject" id="oie_subject" placeholder="Subject" class="form-control" required>
                    </div>
                    <hr>
                    <!-- "Mail body" -->
                    <label>Mail Body</label>
                    <div class="alert " id="responseMsgOfficeMail"></div>
                    <div id="oie_editor"></div>
                    <hr>
                    <p class="font-weight-bold">3 Attachment(s) .</p>
                    <p id="oie_attchedOfficerOrder"></p>
                    <p id="oie_attchedAttendanceSheet"></p>
                    <p id="oie_attchedParticipantsSheet"></p>
            </div>
            <!-- Modal footer -->
            <div class="modal-footer float-center">
                <button type="button" class="btn btn-info" id="occ_sendmail">Send</button>
                <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
            </div>
            <div class="overlay">
                <div class="cv-spinner">
                    <span class="spinner"></span>
                </div>
            </div>
            </form>
        </div>
    </div>
</div>


<!--   Corrigendum mail Model  -->
<div class="modal " id="CorrigendumMailModal">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <!-- Modal Header -->
            <div class="modal-header">
                <h4 class="modal-title">Corrigendum/Addendum Mail</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>

            <!-- Modal body -->
            <div class="modal-body col-12">
                <div class="alert " id="validMsgCorrugendumMail"></div>
                <form action="{{route('admin.officeorder.mail.sendMailCorrigendum')}}" method="POST" id="corrgendumMailForm" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="corrigendum_id" id="corrigendum">
                    <input type="hidden" name="newfile" id="newFileName">
                    <div class="form-group">
                        <label>To</label>
                        <input type="email" name="email" id="c-email" placeholder="Email" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>CC</label>
                        <input type="text" name="cc" id="c-cc" placeholder="CC Email" class="form-control" required>
                        <!-- <input type="email" name="cc" id="hogemail" placeholder="CC Email" class="form-control"> -->
                    </div>
                    <div class="form-group">
                        <label>Subject</label>
                        <input type="text" name="subject" id="c-subject" placeholder="Subject" class="form-control" required>
                    </div>
                    <hr>
                    <!-- "Mail body" -->
                    <label>Mail Body</label>
                    <div class="alert " id="responseMsgCorrigendumMail"></div>
                    <div id="editor_corrigendum"></div>

                    <hr>
                    <p class="font-weight-bold">1 Attachment(s) .</p>
                    <p id="attchedCorrigendum"></p>
            </div>
            <!-- Modal footer -->
            <div class="modal-footer float-center">
                <button type="button" class="btn btn-info" id="sendCorrigendumMail">Send</button>
                <button type="button" class="btn btn-danger" data-dismiss="modal" id="cancelCorrigendumMail">Close</button>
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
<div class="progress" style="display: none;">
    <div class="progress-bar" role="progressbar" style="width: 0%;" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>
    <span class="progress-percent" style="position: absolute; right: 10px; font-weight: bold;">0%</span>
</div>
@endsection
@push('after-scripts')
<script src="{{ asset('assets/plugins/ckeditor/ckeditor.js') }}" charset="utf-8"></script>
<script src="{{ asset('plugins/bootstrap-tagsinput/bootstrap-tagsinput.js') }}"></script>
<script>
    var table;
    $(document).ready(function() {
        var i = 0;
        // $('.remove').on('click', '.remove-input-field', function() {
        //     $(this).parents('tr').remove();
        // });
        table = $('#myTable').DataTable({
            processing: true,
            serverSide: true,
            responsive: true,
            autoWidth: false,
            ajax: "{{ route('admin.workorder.get_institute_data') }}",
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
                 { targets: [1], className: 'wrap-text' }
        ]

        });


        $('#officeorder_upload').on('show.bs.modal', function(event) {
            var filtre = $(event.relatedTarget).attr('data-trainid');
            $("#training_id").val(filtre);
            $("#eSignTraining_id").val(filtre);
        });

        $('#officeorder_upload').on('hidden.bs.modal', function(event) {
            $('#officeorderupload')[0].reset();
            $('#responseMsg').hide();
        });



        /***** upload office order file  */
        $("#officeorderupload").on('submit', function(e) {
            e.preventDefault();
            $('#responseMsg').html('');
            var eventButton = $(this);
            var files = $('#office_order_file')[0].files;
            var formStaticData = $(this).serializeArray();
            var data = new FormData();
            $.each(formStaticData, function(key, input) {
                data.append(input.name, input.value);
            });
            data.append('office_order_file', files[0]);
            $.ajax({
                url: "{{ route('admin.officeorder.upload_officeorder_file') }}",
                data: data,
                method: 'post',
                dataType: 'json',
                processData: false,
                contentType: false,
                beforeSend: function() {
                    var percentage = '0';
                },
                xhr: function() {
                    var xhr = new window.XMLHttpRequest();
                    xhr.upload.addEventListener("progress", function(event) {
                        if (event.lengthComputable) {
                            var percentage = Math.round((event.loaded / event.total) * 100);

                            // Update the progress bar
                            $('.progress .progress-bar')
                                .css("width", percentage + '%')
                                .attr("aria-valuenow", percentage);

                            // Update the percentage count text
                            $('.progress .progress-percent').text(percentage + '%');
                        }
                    }, false);
                    return xhr;
                },
                // xhr: function() {
                //     var xhr = new window.XMLHttpRequest();
                //     xhr.upload.addEventListener("progress", function(event) {
                //         if (event.lengthComputable) {
                //             var percentage = Math.round((event.loaded / event.total) * 100);
                //             $('.progress .progress-bar')
                //                 .css("width", percentage + '%')
                //                 .attr("aria-valuenow", percentage);
                //         }
                //     }, false);
                //     return xhr;
                // },
                // uploadProgress: function(event, position, total, percentComplete) {
                //     var percentage = percentComplete;
                //     // $('.progress .progress-bar').css("width", percentage + '%', function() {
                //     //     return $(this).attr("aria-valuenow", percentage) + "%";
                //     // })
                //     $('.progress').show();
                //     $('.progress-bar').css("width", '0%').attr("aria-valuenow", 0);
                //     $('.progress-percent').text('0%');
                // },
                complete: function(xhr) {

                    $('.officeoreder-submit').prop("disabled", false);
                    table.ajax.reload(null, false);
                },
                success: function(response) {
                    console.log(response);
                    if (response.success == 1) {
                        $('#responseMsg').removeClass("alert-danger");
                        $('#responseMsg').addClass("alert-success");
                        $('#responseMsg').html(response.message);
                        $('#responseMsg').show();
                    }
                    if (response.success == false) {
                        $('#responseMsg').removeClass("alert-success");
                        $('#responseMsg').addClass("alert-danger");
                        $('#responseMsg').html(response.message);
                        $('#responseMsg').show();
                    }
                    $('#responseMsg').show();
                    $('#officeorderupload')[0].reset();
                },
                error: function(xhr) {
                    console.log(xhr);
                    $('#responseMsg').removeClass("alert-danger");
                    $('#responseMsg').removeClass("alert-success");
                    $('#responseMsg').addClass("alert-danger");
                    const responses = xhr.responseJSON.errors;
                    // $.each(responses, function(i, v) {

                    //     $('#responseMsg').html(v);

                    // });
                    // $('#responseMsg').show();

                    let errorMessages = '';

                    // Loop through each error and append to the errorMessages variable
                    $.each(responses, function(i, v) {
                        errorMessages += `<p>${v}</p>`;
                    });

                    // Set the content of the response message div and show it
                    $('#responseMsg').html(errorMessages).show();
                }
            });

            /***** upload Work order file start  */
            // $("#workorderupload").on('submit', function(event) {
            //     event.preventDefault();
            //     $('#responseMsg').html('');
            //     var eventButton = $(this);
            //     var files = $('#work_order_file')[0].files;
            //     var formStaticData = $(this).serializeArray();
            //     var data = new FormData();
            //     $.each(formStaticData, function(key, input) {
            //         data.append(input.name, input.value);
            //     });
            //     data.append('work_order_file', files[0]);
            //    console.log(data);
            //    exit();
            //     $.ajax({
            //         url: "{{ route('admin.workorder.upload_workorder_file') }}",
            //         data: data,
            //         method: 'post',
            //         dataType: 'json',
            //         processData: false,
            //         contentType: false,
            //         beforeSend: function() {
            //             var percentage = '0';
            //         },
            //         xhr: function() {
            //             var xhr = new window.XMLHttpRequest();
            //             xhr.upload.addEventListener("progress", function(event) {
            //                 if (event.lengthComputable) {
            //                     var percentage = Math.round((event.loaded / event.total) * 100);

            //                     // Update the progress bar
            //                     $('.progress .progress-bar')
            //                         .css("width", percentage + '%')
            //                         .attr("aria-valuenow", percentage);

            //                     // Update the percentage count text
            //                     $('.progress .progress-percent').text(percentage + '%');
            //                 }
            //             }, false);
            //             return xhr;
            //         },
            //         // xhr: function() {
            //         //     var xhr = new window.XMLHttpRequest();
            //         //     xhr.upload.addEventListener("progress", function(event) {
            //         //         if (event.lengthComputable) {
            //         //             var percentage = Math.round((event.loaded / event.total) * 100);
            //         //             $('.progress .progress-bar')
            //         //                 .css("width", percentage + '%')
            //         //                 .attr("aria-valuenow", percentage);
            //         //         }
            //         //     }, false);
            //         //     return xhr;
            //         // },
            //         // uploadProgress: function(event, position, total, percentComplete) {
            //         //     var percentage = percentComplete;
            //         //     // $('.progress .progress-bar').css("width", percentage + '%', function() {
            //         //     //     return $(this).attr("aria-valuenow", percentage) + "%";
            //         //     // })
            //         //     $('.progress').show();
            //         //     $('.progress-bar').css("width", '0%').attr("aria-valuenow", 0);
            //         //     $('.progress-percent').text('0%');
            //         // },
            //         complete: function(xhr) {

            //             $('.workoreder-submit').prop("disabled", false);
            //             table.ajax.reload(null, false);
            //         },
            //         success: function(response) {
            //             console.log(response);
            //             if (response.success == 1) {
            //                 $('#responseMsgWork').removeClass("alert-danger");
            //                 $('#responseMsgWork').addClass("alert-success");
            //                 $('#responseMsgWork').html(response.message);
            //                 $('#responseMsgWork').show();
            //             }
            //             if (response.success == false) {
            //                 $('#responseMsgWork').removeClass("alert-success");
            //                 $('#responseMsgWork').addClass("alert-danger");
            //                 $('#responseMsgWork').html(response.message);
            //                 $('#responseMsgWork').show();
            //             }
            //             $('#responseMsg').show();
            //             $('#workorderupload')[0].reset();
            //         },
            //         error: function(xhr) {
            //             console.log(xhr);
            //             $('#responseMsgWork').removeClass("alert-danger");
            //             $('#responseMsgWork').removeClass("alert-success");
            //             $('#responseMsgWork').addClass("alert-danger");
            //             const responses = xhr.responseJSON.errors;
            //             // $.each(responses, function(i, v) {

            //             //     $('#responseMsg').html(v);

            //             // });
            //             // $('#responseMsg').show();
            //             let errorMessages = '';
            //             $.each(responses, function(i, v) {
            //                 errorMessages += `<p>${v}</p>`;
            //             });
            //             $('#responseMsgWork').html(errorMessages).show();
            //         }
            //     });
            // });
            /****** Work Order Upload End*/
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

        $("#corrigendumupload").on('submit', function(e) {
            e.preventDefault();
            var eventButton = $(this);
            var files = $('#file')[0].files;
            var formStaticData = $(this).serializeArray();
            var data = new FormData();
            $.each(formStaticData, function(key, input) {
                data.append(input.name, input.value);
            });
            data.append('file', files[0]);
            $.ajax({
                url: "{{ route('admin.officeorder.upload_corrigendum_file') }}",
                data: data,
                type: 'post',
                dataType: 'json',
                processData: false,
                contentType: false,
                beforeSend: function() {
                    $('.officeoreder-submit').prop("disabled", true);
                    var percentage = '0';
                    $('.progress').show();
                    $('.progress-bar').css("width", '0%').attr("aria-valuenow", 0);
                    $('.progress-percent').text('0%');
                },
                xhr: function() {
                    var xhr = new window.XMLHttpRequest();
                    xhr.upload.addEventListener("progress", function(event) {
                        if (event.lengthComputable) {
                            var percentage = Math.round((event.loaded / event.total) * 100);
                            $('.progress .progress-bar')
                                .css("width", percentage + '%')
                                .attr("aria-valuenow", percentage);
                        }
                    }, false);
                    return xhr;
                },
                // uploadProgress: function(event, position, total, percentComplete) {
                //     var percentage = percentComplete;
                //     $('.progress .progress-bar').css("width", percentage + '%', function() {
                //         return $(this).attr("aria-valuenow", percentage) + "%";
                //     })
                // },
                complete: function(xhr) {

                    $('.corrigendum-submit').prop("disabled", false);
                    table.ajax.reload(null, false);
                },
                success: function(response) {
                    if (response.success == 1) {
                        $('#cResponseMsg').removeClass("alert-danger");
                        $('#cResponseMsg').addClass("alert-success");
                        $('#cResponseMsg').html(response.message);
                        $('#cResponseMsg').show();
                    }

                    if (response.success == false) {
                        $('#cResponseMsg').removeClass("alert-success");
                        $('#cResponseMsg').addClass("alert-danger");
                        $('#cResponseMsg').html(response.message);
                        $('#cResponseMsg').show();
                    }
                    $('#responseMsg').show();
                    $('#corrigendumupload')[0].reset();
                },


                //                 error: function(xhr) {
                //                     $('#cResponseMsg').removeClass("alert-success");
                //                     $('#cResponseMsg').addClass("alert-danger");
                //                     const responses = xhr.responseJSON.errors;
                //                     consol.log(responses);
                //                     $.each(responses, function(i, v) {
                //     errorMessages += `<p>${v}</p>`;
                // });
                //                     $.each(responses, function(i, v) {

                //                         $('#cResponseMsg').empty().append(v);

                //                     });
                //                     $('#cResponseMsg').show();


                //                 }
                error: function(xhr) {
                    $('#cResponseMsg').removeClass("alert-success").addClass("alert-danger");
                    // Safely check if responseJSON and errors exist
                    if (xhr.responseJSON && xhr.responseJSON.errors) {
                        const responses = xhr.responseJSON.errors;
                        console.log(responses); // Corrected console log statement

                        let errorMessages = ''; // Initialize error messages
                        $.each(responses, function(i, v) {
                            errorMessages += `<p>${v}</p>`; // Accumulate error messages
                        });
                        $('#cResponseMsg').empty().append(errorMessages); // Add all error messages to the DOM
                    } else {
                        // Fallback in case there's no responseJSON or errors
                        $('#cResponseMsg').empty().append('An unexpected error occurred. Please try again later.');
                    }
                    $('#cResponseMsg').show();
                }
            });

        });

        $('.officeo').click(function() {
            $('#corrigendumupload')[0].reset();
        })



        ///  send  officeorder mail  
        $("#sendmail").on("click", function(e) {
            e.preventDefault();
            $(".overlay").fadeIn(300);
            var desc = CKEDITOR.instances.editor.getData();
            $.ajax({
                url: "{{route('admin.officeorder.mail.send')}}",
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

        ///  send  Corrigendum mail 
        $("#sendCorrigendumMail").on("click", function(e) {
            e.preventDefault();
            $(".overlay").fadeIn(300);
            let emailInput = $('#c-email').val();
            // Split the input by commas and trim whitespace
            let emailArray = emailInput.split(';').map(email => email.trim()).filter(email => email.length > 0);
            // Count the number of email addresses
            let emailCount = emailArray.length;
            var desc = CKEDITOR.instances.editor_corrigendum.getData();
            $.ajax({
                url: "{{route('admin.officeorder.mail.sendMailCorrigendum')}}",
                type: 'POST',
                data: $("#corrgendumMailForm").serialize() + "&editor_details=" + desc,
                dataType: 'json',
                beforeSend: function() {
                    if (CKEDITOR.instances.editor) {
                        CKEDITOR.instances.editor.destroy()
                        $('#editor_corrigendum').html("");
                    }
                },
                complete: function(xhr) {
                    // $('.corrigendum-submit').prop("disabled", false);
                    table.ajax.reload(null, false);
                },
                success: function(data) {

                    let batchId = data.batchId;
                    $('#progress-bar').show();
                    let totalEmails = emailCount; // Total number of emails you are sending
                    let emailsSent = 0;
                    Echo.channel('progress.' + batchId)
                        .listen('.progress-event', (e) => {
                            emailsSent += 1; // Increment the count of emails sent
                            let progressPercentage = (emailsSent / totalEmails) * 100;
                            $('#progress').css('width', progressPercentage + '%');
                        });
                    if (data.status == true) {
                        // alert("Mail Sent");
                        $('#CorrigendumMailModal').modal('toggle');
                    }


                },
                error: function(xhr) {
                    $('#validMsgCorrugendumMail').removeClass("alert-success");
                    $('#validMsgCorrugendumMail').addClass("alert-danger");
                    $.each(responses, function(i, v) {
                        $('#validMsgCorrugendumMail').empty().append(v);
                    });
                    $('#validMsgCorrugendumMail').show();
                }

            }).done(function() {
                setTimeout(function() {
                    $(".overlay").fadeOut(300);
                }, 500);
            });
        });

        // send mail to internal external
        $("#occ_sendmail").on("click", function(e) {
            e.preventDefault();
            $(".overlay").fadeIn(300);
            var desc = CKEDITOR.instances.oie_editor.getData();
            $.ajax({
                url: "{{route('admin.officeorder.mail.officeorder.internalexternal.send')}}",
                type: 'POST',
                data: $("#oie_mailform").serialize() + "&editor_details=" + desc,
                dataType: 'json',
                beforeSend: function() {
                    if (CKEDITOR.instances.oie_editor) {
                        CKEDITOR.instances.oie_editor.destroy()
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
                        $('#mailInterExteroModal').modal('toggle');
                    }
                },
                error: function(xhr) {}
            }).done(function() {
                setTimeout(function() {
                    $(".overlay").fadeOut(300);
                }, 500);
            });
        });
    });
    ///   get  mail details from officeorder
    $(document).on('click', '.mailOffice', function(event) {
        $(".overlay").fadeIn(300);
        var officeorderid = $(this).attr('data-officeorderid');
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
                $.each(response.officeorderCandidate, function(id, user_email) {
                    to += user_email + ';';
                });
                $('#email').val(to);
                $.each(response.cc, function(id, user_email) {
                    cc += user_email + ';';
                });
                $('#cc').val(cc);
                let subject = response.subject;
                $('#subject').val(subject);
                $('#trackcopy').html(response.trackcopy);
                $('#officeOrder').val(response.officeOrder);
                $('#attchedOfficerOrder').html(response.attchedOfficerOrder);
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


    ///   get Corrigendum mail details from Corrigendum
    $(document).on('click', '.mailCorrigendum', function(event) {
        var corrigendumid = $(this).attr('data-corrigendumid');
        $.ajax({
            url: $(this).attr('data-mailurl'),
            type: 'get',
            dataType: 'json',
            processData: false,
            contentType: false,
            complete: function(xhr) {},
            beforeSend: function() {
                if (CKEDITOR.instances.editor_corrigendum) {
                    CKEDITOR.instances.editor_corrigendum.destroy()
                    $('#editor_corrigendum').html("");
                }
            },
            success: function(response) {
                var to = '';
                var cc = '';
                $.each(response.officeorderCandidate, function(id, user_email) {
                    to += user_email + ';';
                });
                $('#c-email').val(to);
                $.each(response.cc, function(id, user_email) {
                    cc += user_email + ';';
                });
                $('#c-cc').val(cc);
                let subject = response.subject;
                $('#c-subject').val(subject);
                $('#c-trackcopy').html(response.trackcopy);
                $('#corrigendum').val(response.corrigendum);
                $('#attchedCorrigendum').html(response.attchedOfficerOrder);
                $('#editor_corrigendum').html(response.editor);
                $('#newFileName').val(response.newFileName);
                CKEDITOR.replace('editor_corrigendum', {
                    removeButtons: 'Source',
                });
            },
            // error: function(xhr) {
            //     $('#validMsgCorrugendumMail').removeClass("alert-success");
            //     $('#validMsgCorrugendumMail').addClass("alert-danger");
            //     $.each(responses, function(i, v) {
            //     console.log(v);
            //         $('#validMsgCorrugendumMail').empty().append(v);
            //     });
            //     $('#validMsgCorrugendumMail').show();
            // }
            error: function(xhr) {
                $('#validMsgCorrugendumMail').removeClass("alert-success");
                $('#validMsgCorrugendumMail').addClass("alert-danger");
                // Parse the JSON response, if applicable
                var responses = xhr.responseJSON ? xhr.responseJSON : xhr.responseText;
                // Check if the response is an array or object
                if (typeof responses === 'object') {
                    $.each(responses, function(i, v) {
                        $('#validMsgCorrugendumMail').append(v + "<br>");
                    });
                } else {
                    // If it's a string or simple message, append it directly
                    $('#validMsgCorrugendumMail').empty().append(responses);
                }
                $('#validMsgCorrugendumMail').show();
            }
        });
    });

    $('#CorrigendumMailModal').on('hidden.bs.modal', function(event) {
        $('#validMsgCorrugendumMail').empty();
        $('#validMsgCorrugendumMail').hide();
        var deletefilename = $("#newFileName").val();
        url = "{{route('admin.officeorder.delete.mergedoc',':docname')}}";
        url = url.replace(':docname', deletefilename);
        $.ajax({
            url: url,
            type: 'get',
            dataType: 'json',
            processData: false,
            contentType: false,
            success: function(response) {}
        });
    });



    ///   get  mail details from officeorder
    $(document).on('click', '.mailOffice', function(event) {
        $(".overlay").fadeIn(300);
        var officeorderid = $(this).attr('data-officeorderid');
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
                $.each(response.officeorderCandidate, function(id, user_email) {
                    to += user_email + ';';
                });
                $('#email').val(to);
                $.each(response.cc, function(id, user_email) {
                    cc += user_email + ';';
                });
                $('#cc').val(cc);
                let subject = response.subject;
                $('#subject').val(subject);
                $('#trackcopy').html(response.trackcopy);
                $('#officeOrder').val(response.officeOrder);
                $('#attchedOfficerOrder').html(response.attchedOfficerOrder);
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

    ///   get  mail details from officeorder  for Internal and Exrternal Coordinators
    $(document).on('click', '.mailInterExter', function(event) {
        $(".overlay").fadeIn(300);
        var officeorderid = $(this).attr('data-officeorderid');
        var trainingid = $(this).attr('data-trainid');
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
                    $('#oie_editor').html("");
                }
            },
            success: function(response) {
                var to = '';
                var cc = '';
                $.each(response.officeorderCandidate, function(id, user_email) {
                    to += user_email + ';';
                });
                $('#oie_email').val(to);
                $.each(response.cc, function(id, user_email) {
                    cc += user_email + ';';
                });
                $('#oie_cc').val(cc);
                let subject = response.subject;
                $('#oie_subject').val(subject);
                $('#oie_trackcopy').html(response.trackcopy);
                $('#oie_officeOrder').val(response.officeOrder);
                $('#oie_attchedOfficerOrder').html(response.attchedOfficerOrder);
                $('#oie_attchedAttendanceSheet').html(response.attendanceFile);
                $('#oie_attchedParticipantsSheet').html(response.attachedParticipants);
                $('#oie_attchedParticipants').val(response.participantsName);
                $('#oie_attchedAttendance').val(response.attendanceFileName);
                $('#oie_editor').html(response.editor);
                CKEDITOR.replace('oie_editor', {
                    removeButtons: 'Source',
                });

                // Delay CKEditor initialization to avoid loading issues
                // setTimeout(function() {
                //     CKEDITOR.replace('oie_editor', {
                //         removeButtons: 'Source',
                //     });
                // }, 500); // Small delay ensures content is available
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

    $('#mailInterExteroModal').on('hidden.bs.modal', function(event) {
        $('#validMsgCorrugendumMail').empty();
        $('#validMsgCorrugendumMail').hide();
        var attendacefilename = $("#oie_attchedAttendance").val();
        var participantsfilename = $("#oie_attchedParticipants").val();

        var url = "{{ route('admin.officeorder.delete.tempFile', [':attendacefile', ':participantsfile']) }}";

        // // Replace placeholders
        url = url.replace(':attendacefile', encodeURIComponent(attendacefilename))
            .replace(':participantsfile', encodeURIComponent(participantsfilename));
        $.ajax({
            url: url,
            type: 'get',
            dataType: 'json',
            processData: false,
            contentType: false,
            success: function(response) {}
        });
    });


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
        $("#eSignTraining_id").val(filtre);
    });

    $('#workorder_upload').on('hidden.bs.modal', function(event) {
        $('#workorderupload')[0].reset();
        $('#responseMsgWork').hide();
    });

    $('.worko').click(function() {
        $('#workorderupload')[0].reset();
    })

    /***** Upload Work Order File Start *****/
    $("#workorderupload").on('submit', function(event) {
        event.preventDefault();
        $('#responseMsg').html('').hide();
        $('#responseMsgWork').hide();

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
                    $('#responseMsgWork')
                        .removeClass("alert-danger")
                        .addClass("alert-success")
                        .html(response.message)
                        .show();

                    // Reset the form
                    $('#workorderupload')[0].reset();
                    
                } else {
                    $('#responseMsgWork')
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
                $('#responseMsgWork')
                    .removeClass("alert-success")
                    .addClass("alert-danger");

                const responses = xhr.responseJSON?.errors;
                if (responses) {
                    let errorMessages = '';
                    $.each(responses, function(i, v) {
                        errorMessages += `<p>${v}</p>`;
                    });
                    $('#responseMsgWork').html(errorMessages).show();
                } else {
                    $('#responseMsgWork').html("An unexpected error occurred.").show();
                }
            },
            complete: function() {
                $('.workoreder-submit').prop("disabled", false);

                // ✅ Reload the DataTable
                if (typeof table !== 'undefined') {
                    table.ajax.reload(null, false);
                }
            }
        });
    });

    function ckePrint() {
        var i = CKEDITOR.instances.editor_workorder;
        i.execCommand('print');
    }
</script>
@endpush