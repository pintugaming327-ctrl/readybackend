@inject('request', 'Illuminate\Http\Request')
@extends('backend.layouts.app')
@section('title', __('labels.backend.officeorder.title') . ' | ' . app_name())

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
</style>
<div class="card">
    <div class="card-header">
        <div class="row align-items-center">
            <!-- Left: Heading & Dropdown -->
            <div class="col-md-8 d-flex align-items-center flex-wrap mb-3">
                <h3 class="page-title mb-0 mr-3">Office Orders Management</h3>
                {{-- <div class="form-group mb-0">
                    <!-- <label for="financial_year" class="form-label mb-0">Select Financial Year</label> -->
                    <select name="financial_year" id="financial_year" class="form-control ms-2 ml-1">
                        @foreach($financialYear as $financialyear)
                        <option value="{{ $financialyear->id }}" {{ ($financialyear->is_current === 1) ? 'selected' : '' }}>
                            {{ $financialyear->name }}
                        </option>
                        @endforeach
                    </select>
                </div> --}}
            </div>


            <!-- Right: Button -->
            {{-- @can('course_create')
        <div class="col-md-4 text-md-end mt-3 mt-md-0">
            <a href="{{ route('admin.officeorder.create') }}" class="btn btn-success">
            Create Office Order
            </a>
        </div>
        @endcan --}}
    </div>

    <!-- Info Note -->
    <div class="mt-2">
        <span class="text-danger">
            * Kindly final submit Office Order/ Corrigendum to enable upload option
        </span>
    </div>
</div>
<div class="card-body">
      <!-- Financial Year -->
         <div class="row">
                <div class="form-group col-md-3 align-items-center ml-3 mr-3 mb-2">
                    <label for="financial_year" class="form-label mb-0 mr-2 require" style="white-space: nowrap; font-weight:600;">
                        Financial Year
                    </label>
                    <select name="financial_year"
                        id="financial_year"
                        class="form-control selectpicker"
                        multiple
                        data-live-search="true"
                        data-actions-box="true"
                        style="min-width:200px;">
                        @foreach($financialYear as $financialyear)
                        <option value="{{ $financialyear->id }}" {{ ($financialyear->is_current === 1) ? 'selected' : '' }}>
                            {{ $financialyear->name }}
                        </option>
                        @endforeach
                    </select>
                </div>

                <!-- Track -->
                <div class="form-group col-md-3 align-items-center mb-2">
                    <label for="track_id" class="form-label mb-0 mr-2 require" style="white-space: nowrap; font-weight:600;">
                        Track
                    </label>
                    <select name="track"
                        id="track_id"
                        class="form-control selectpicker"
                        multiple
                        data-live-search="true"
                        data-actions-box="true">
                        @foreach($tracks as $track)
                        <option value="{{ $track->id }}" selected>
                            {{ $track->name }}
                        </option>
                        @endforeach
                    </select>
                </div>
         </div>
    <div class="table-responsive mt-3">
        <div class="d-block">
        </div>
        <table id="myTable" class="table table-bordered table-striped  @can('course_delete') @if (request('show_deleted') != 1) dt-select @endif @endcan">
            <thead>
                <tr>
                    <th>S. No.</th>
                    <th>Training Name</th>
                    <th>Mode of Training </th>
                    <th>Hosting State</th>
                    <th>Training for</th>
                    <th>Duration</th>
                    <th>Venue Name- City,State</th>
                    <th>Office Order</th>
                    <th>Corrigendum</th>
                </tr>
            </thead>
            <tbody>
            </tbody>
        </table>
    </div>
</div>
</div>




<!-- Traing upload Modal --
<div class="modal fade " id="officeorder_upload" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header text-center btn-primary">
                <h4 class="modal-title white-text w-100 font-weight-bold py-2">Office Order Upload</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-12">
                        <div class="form-group ">
                            <div class="alert" id="responseMsg"></div>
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
                    <div class="modal-body">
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
                        <div class="progress">
                            <div class="progress-bar progress-bar-striped progress-bar-animated bg-danger" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100" style="width: 0%"></div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div> -->

<!-- Office Order upload Modal -->
<div class="modal fade" id="officeorder_upload" tabindex="-1" role="dialog" aria-labelledby="officeOrderUploadTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content shadow-lg border-0 rounded-3">
            <!-- Modal Header -->
            <div class="modal-header bg-primary text-white">
                <h4 class="modal-title fw-bold" id="officeorderUploadTitle">
                    Office Order: eSign or Upload Document
                </h4>
                <button type="button" class="btn-close btn-close-white" data-dismiss="modal" aria-label="Close"></button>
            </div>
            <!-- Response Message -->
            <div class="alert mb-0 d-none" id="responseMsg"></div>
            <div class="modal-body">
                <div class="row g-3">
                    <!-- eSign Form -->
                    <div class="col-12">
                        <form action="{{ route('admin.officeorder.esign.submit') }}" method="POST" class="text-center border rounded-3 p-3 bg-light">
                            @csrf
                            <input type="hidden" name="training_id" id="eSignTraining_id">
                            <h6 class="fw-semibold text-secondary mb-3">Option 1: Submit for eSign</h6>
                            <button type="submit" class="btn btn-success px-4">
                                <i class="fas fa-pen-nib me-2"></i> Submit for eSign
                            </button>
                        </form>
                    </div>
                    <div class="col-12 text-center my-2">
                        <span class="fw-bold text-muted">OR</span>
                    </div>
                    <!-- Upload Form -->
                    <div class="col-12">
                        <form action="" method="POST" enctype="multipart/form-data" id="officeorderupload" class="border rounded-3 p-3 bg-light">
                            @csrf
                            <input type="hidden" name="training_id" id="training_id">
                            <h6 class="fw-semibold text-secondary mb-3">Option 2: Upload Corrigendum File</h6>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Choose PDF File <span class="text-danger">(Max 300 KB)</span></label>
                                <input type="file" name="office_order_file" id="office_order_file" class="form-control" accept="application/pdf" required>
                            </div>
                            <div class="text-center">
                                <button type="submit" class="btn btn-primary px-4 corrigendum-submit">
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
                <small class="text-muted">Ensure your office order file is correct before submission.</small>
            </div>
        </div>
    </div>
</div>
<!-- Corrigendum Upload / eSign Modal -->
<div class="modal fade" id="corrigendum_upload" tabindex="-1" role="dialog" aria-labelledby="corrigendumUploadTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content shadow-lg border-0 rounded-3">
            <!-- Modal Header -->
            <div class="modal-header bg-primary text-white">
                <h4 class="modal-title fw-bold" id="corrigendumUploadTitle">
                    Corrigendum: eSign or Upload Document
                </h4>
                <button type="button" class="btn-close btn-close-white" data-dismiss="modal" aria-label="Close"></button>
            </div>
            <!-- Response Message -->
            <div class="alert mb-0 d-none" id="cuResponseMsg"></div>
            <div class="modal-body">
                <div class="row g-3">
                    <!-- eSign Form -->
                    <div class="col-12">
                        <form action="{{ route('admin.corrigendum.esign.submit') }}" method="POST" class="text-center border rounded-3 p-3 bg-light">
                            @csrf
                            <input type="hidden" name="esign_corrigendum_id" id="esign_corrigendum_id">
                            <h6 class="fw-semibold text-secondary mb-3">Option 1: Submit for eSign</h6>
                            <button type="submit" class="btn btn-success px-4">
                                <i class="fas fa-pen-nib me-2"></i> Submit for eSign
                            </button>
                        </form>
                    </div>
                    <div class="col-12 text-center my-2">
                        <span class="fw-bold text-muted">OR</span>
                    </div>
                    <!-- Upload Form -->
                    <div class="col-12">
                        <form action="" method="POST" enctype="multipart/form-data" id="corrigendumupload" class="border rounded-3 p-3 bg-light">
                            @csrf
                            <input type="hidden" name="officeorder_upload_id" id="officeorder_upload_id">
                            <input type="hidden" name="officeorder_id" id="officeorder_id">
                            <h6 class="fw-semibold text-secondary mb-3">Option 2: Upload Corrigendum File</h6>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Choose PDF File <span class="text-danger">(Max 300 KB)</span></label>
                                <input type="file" name="file" id="file" class="form-control" accept="application/pdf" required>
                            </div>
                            <div class="text-center">
                                <button type="submit" class="btn btn-primary px-4 corrigendum-submit">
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
                <small class="text-muted">Ensure your corrigendum file is correct before submission.</small>
            </div>
        </div>
    </div>
</div>

<!-- Corrigendum upload Modal --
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
                                </div>--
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
            -->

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
@endsection

@push('after-scripts')
<script src="{{ asset('assets/plugins/ckeditor/ckeditor.js') }}"></script>
<script src="{{ asset('plugins/bootstrap-tagsinput/bootstrap-tagsinput.js') }}"></script>
<script>
    var table;
    var financialyear = $('#financial_year').val();
     var track = $('#track_id').val();
    $(document).ready(function() {

        var i = 0;

        $('.addc').click(function() {
            // ++i;

            // $("#dynamicAddRemove").append('<tr><td><input type="text" name="addMoreInputFields[' + i +
            //     '][subject]" placeholder="Enter subject" class="form-control" /></td><td><i class="<i fa-solid fa-minus remove-input-field"></i></td></tr>'
            // );
        });


        // $('.remove').on('click', '.remove-input-field', function() {
        //     $(this).parents('tr').remove();
        // });
        var url = "{{ route('admin.officeorder.get_training_data',['financialyear'=>':financialyear','track'=>':track']) }}";
          url = url.replace(':financialyear', financialyear).replace(':track', track);
        table = $('#myTable').DataTable({
            processing: true,
            serverSide: false,
            iDisplayLength: 50,
            lengthMenu: [
                [50, 100, 500, -1],
                [50, 100, 500, "All"]
            ],
            ajax: url,
            columns: [{
                    data: 'DT_RowIndex',
                    name: 'DT_RowIndex'
                },
                {
                    data: 'title',
                    name: 'title'
                },
                {
                    data: 'mode_of_training',
                    name: 'mode_of_training'
                },
                {
                    data: 'statename',
                    name: 'statename'
                },
                {
                    data: 'training_for',
                    name: 'training_for'
                },
                {
                    data: 'duration',
                    name: 'duration'
                },
                //{data:'year', name:'year'},
                {
                    data: 'venuname',
                    name: 'venuname'
                },
                {
                    data: 'officerorder',
                    name: 'officerorder'
                },
                {
                    data: 'corrigendum',
                    name: 'corrigendum',
                    className: 'p-0 '
                }
                //{data: 'action', name: 'action', orderable: false, searchable: false},
            ]
        });

        $('#financial_year, #track_id').on('change', function() {

            var financialyear = $('#financial_year').val() || [];
            var track = $('#track_id').val() || [];

            // VALIDATION: If empty, do not load table
            if (financialyear.length === 0) {
                alert("Please select at least one financial year");
                return;
            }

            if (track.length === 0) {
                alert("Please select at least one track");
                return;
            }

            // Convert arrays to comma-separated strings
            financialyear = financialyear.join(',');
            track = track.join(',');

            // Build new URL
            var newUrl = "{{ route('admin.officeorder.get_training_data', ['financialyear' => ':financialyear','track'=>':track']) }}"
                .replace(':financialyear', financialyear)
                .replace(':track', track);

            // Reload DataTable
            table.ajax.url(newUrl).load();
        });


      
        $('#officeorder_upload').on('show.bs.modal', function(event) {
            var filtre = $(event.relatedTarget).attr('data-trainid');
            $("#training_id").val(filtre);
            $("#eSignTraining_id").val(filtre);

        });
        $('#officeorder_upload').on('hidden.bs.modal', function(event) {
            $('#officeorderupload')[0].reset();
            $('#responseMsg').hide();
            $('#responseMsg').addClass('d-none');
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
                uploadProgress: function(event, position, total, percentComplete) {
                    var percentage = percentComplete;
                    $('.progress .progress-bar').css("width", percentage + '%', function() {
                        return $(this).attr("aria-valuenow", percentage) + "%";
                    })
                },
                complete: function(xhr) {

                    $('.officeoreder-submit').prop("disabled", false);
                    table.ajax.reload(null, false);
                },
                success: function(response) {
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
                    $('#responseMsg').removeClass('d-none');
                    $('#responseMsg').show();
                    $('#officeorderupload')[0].reset();
                },


                error: function(xhr) {
                    $('#responseMsg').removeClass("alert-danger");
                    $('#responseMsg').removeClass("alert-success");
                    $('#responseMsg').addClass("alert-danger");
                    const responses = xhr.responseJSON.errors;
                    $.each(responses, function(i, v) {

                        $('#responseMsg').html(v);

                    });
                    $('#responseMsg').show();


                }
            });

        });

        $('.officeo').click(function() {
            $('#officeorderupload')[0].reset();
        })


        /**  Corrigendum File upload **/

        $('#corrigendum_upload').on('show.bs.modal', function(event) {
            var officeorderid = $(event.relatedTarget).attr('data-officeorderuploadid');
            var office_order_id = $(event.relatedTarget).attr('data-officeorderid');
            var corrigendum = $(event.relatedTarget).attr('data-corrigendum');
            $("#officeorder_upload_id").val(officeorderid);
            $("#officeorder_id").val(office_order_id);
            $("#esign_corrigendum_id").val(corrigendum);
            $("#cuResponseMsg").show();
        });
        $('#corrigendum_upload').on('hidden.bs.modal', function(event) {
            $('#corrigendumupload')[0].reset();
            $('#cuResponseMsg').addClass('d-none');
            $('#cuResponseMsg').hide();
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
                method: 'post',
                dataType: 'json',
                processData: false,
                contentType: false,
                beforeSend: function() {
                    var percentage = '0';
                },
                uploadProgress: function(event, position, total, percentComplete) {
                    var percentage = percentComplete;
                    $('.progress .progress-bar').css("width", percentage + '%', function() {
                        return $(this).attr("aria-valuenow", percentage) + "%";
                    })
                },
                complete: function(xhr) {

                    $('.corrigendum-submit').prop("disabled", false);
                    table.ajax.reload(null, false);
                },
                success: function(response) {
                    if (response.success == 1) {
                        $('#cuResponseMsg').removeClass("alert-danger");
                        $('#cuResponseMsg').addClass("alert-success");
                        $('#cuResponseMsg').html(response.message);
                        $('#cuResponseMsg').show();
                    }
                    if (response.success == false) {
                        $('#cuResponseMsg').removeClass("alert-success");
                        $('#cuResponseMsg').addClass("alert-danger");
                        $('#cuResponseMsg').html(response.message);
                        $('#cuResponseMsg').show();
                    }
                    $('#cuResponseMsg').removeClass('d-none');
                    $('#cuResponseMsg').show();
                    $('#corrigendumupload')[0].reset();
                },


                error: function(xhr) {
                    $('#cuResponseMsg').removeClass("alert-success");
                    $('#cuResponseMsg').addClass("alert-danger");
                    const responses = xhr.responseJSON.errors;
                    $.each(responses, function(i, v) {

                        $('#cuResponseMsg').empty().append(v);

                    });
                    $('#cuResponseMsg').show();


                }
            });

        });

        $('.officeo').click(function() {
            $('#corrigendumupload')[0].reset();
        });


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
                error: function(xhr) {

                }


            }).done(function() {
                setTimeout(function() {
                    $(".overlay").fadeOut(300);
                }, 500);
            });
        });

        ///  send  Corrigendum mail 
        $("#sendCorrigendumMail").on("click", function(e) {
            e.preventDefault();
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
                    if (data.status == true) {
                        alert("Mail Sent");
                        $('#CorrigendumMailModal').modal('toggle');
                    }
                },
                error: function(xhr) {

                }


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
                        // ✅ Reload datatable here after successful mail
                        if (typeof table !== "undefined") {
                            table.ajax.reload(null, false); // false keeps current pagination
                        } else {
                            console.warn("DataTable 'table' is not defined.");
                        }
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
        var officeorderid = $(this).attr('data-officeorderid');
        $.ajax({
            url: $(this).attr('data-mailurl'),
            type: 'get',
            dataType: 'json',
            processData: false,
            contentType: false,
            complete: function(xhr) {

            },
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
            complete: function(xhr) {

            },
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
            error: function(xhr) {
                $('#cResponseMsg').removeClass("alert-success");
                $('#cResponseMsg').addClass("alert-danger");
                $.each(responses, function(i, v) {
                    $('#cResponseMsg').empty().append(v);
                });
                $('#cResponseMsg').show();
            }
        });
    });

    $('#CorrigendumMailModal').on('hidden.bs.modal', function(event) {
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

    /* $('#mailInterExteroModal').on('hidden.bs.modal', function(event) {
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
     }); */
</script>

@endpush