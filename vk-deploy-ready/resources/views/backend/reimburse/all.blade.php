@inject('request', 'Illuminate\Http\Request')
@extends('backend.layouts.app')
@section('Nomination List | ' . app_name())
@push('after-styles')
<link rel="stylesheet" href="{{ asset('assets/css/main.css') }}">
<!-- <link rel="stylesheet" href="{{ asset('assets/css/jquery-ui.css') }}"> -->
@endpush
@push('after-styles')
<style>
    #loader {
        border: 12px solid #f3f3f3;
        border-radius: 50%;
        border-top: 12px solid #444444;
        width: 70px;
        height: 70px;
        animation: spin 1s linear infinite;
    }

    @keyframes spin {
        100% {
            transform: rotate(360deg);
        }
    }

    .center {
        position: absolute;
        top: 0;
        bottom: 0;
        left: 0;
        right: 0;
        margin: auto;
    }

    .trend-badge-2 {
        top: -10px;
        left: -52px;
        color: #fff;
        font-size: 12px;
        font-weight: 700;
        position: absolute;
        padding: 40px 40px 12px;
        -webkit-transform: rotate(-45deg);
        transform: rotate(-45deg);
        background-color: #ff5a00;
    }

    .progress {
        background-color: #b6b9bb;
        height: 2em;
        font-weight: bold;
        font-size: 0.8rem;
        text-align: center;
    }

    .best-course-pic {
        background-color: #333333;
        background-position: center;
        background-size: cover;
        height: 150px;
        width: 100%;
        background-repeat: no-repeat;
    }

    body,
    li,
    a,
    h6,
    span,
    h4 {
        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, "Noto Sans", sans-serif, "Apple Color Emoji", "Segoe UI Emoji", "Segoe UI Symbol", "Noto Color Emoji";
    }

    .accordion-button:before {
        font-family: "Glyphicons Halflings";
        content: "\2212";
    }

    /* Icon when the collapsible content is hidden */
    .accordion-button.collapsed:before {
        content: "\2b";
    }

    .loadhide {
        display: none;
    }

    span.loadhide.button_display {
        margin-left: 120px;
        margin-top: -34px;
    }

    .performance_ul {
        list-style-type: none;
        margin: 0;
        padding: 0;
        overflow: hidden;
        background-color: #e9e9e9;
    }

    .trainings-nav.nav-item.active {
        background-color: red;
    }

    .trainings-link.nav-link.active {
        color: white !important;
    }

    .trainings-link.nav-link {
        color: black !important;
        border: 1px solid #c5c5c5;
    }

    .nav-link-test {
        color: black !important;
    }

    .attenddedsame {
        background-color: #913047 !important;
        color: #ffffff !important;
    }

    .attenddedsame td {
        /* background-color: #913047 !important; */
        color: #ffffff !important;
    }

    .retired_officers {
        color: red;
        margin-top: 15px;
        font-size: medium;
    }

    div.dataTables_wrapper div.dataTables_filter input {
        border: 1px solid #aaa;
        border-radius: 3px;
        padding: 5px;
        background-color: transparent;
        color: inherit;
        margin-left: 3px;
    }

    .colorcodenomination {
        background-color: blue;
        color: blue;
        width: 10px;
        height: 10px;
        border: 1px solid blue;
    }

    .colorcodenominationdifferent {
        background-color: red;
        color: red;
        width: 10px;
        height: 10px;
        border: 1px solid red;
    }
</style>
<style>
    .tab-nav {
        border-bottom: 2px solid #dee2e6;
        margin-bottom: 5px;
    }

    .tab-nav .nav-link {
        font-weight: 500;
        padding: 10px 22px;
        border-radius: 0;
        color: #444;
        cursor: pointer;
    }

    .tab-nav .nav-link.active {
        border-bottom: 3px solid #007bff;
        color: #007bff !important;
        font-weight: 600;
    }

    .tabtrackContent {
        display: none;
    }

    .tabtrackContent.active {
        display: block;
    }
</style>
@endpush
@section('content')
@if (\Session::has('message'))
<input type="hidden" onclick='onclick' id="returnval" value={!! \Session::get('message') !!}>
@endif
<div class="alert alert-success" role="alert" style="display:none">
    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
        <span aria-hidden="true">&times;</span>
    </button>
    <span class="successText"></span>
</div>
<div class="alert alert-danger" role="alert" style="display:none">
    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
        <span aria-hidden="true">&times;</span>
    </button>
    <span class="errorText"></span>
</div>
<div class="card">
    <div class="card-header">
        <h3 class="page-title d-inline">All Requests</h3>
    </div>
    <!-- Attractive Tabs -->
    <ul class="nav nav-tabs tab-nav">
        <li class="nav-item">
            <a class="nav-link active" data-target="#pending">Applied</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" data-target="#approved">Approved</a>
        </li>
    </ul>
    <div class="tabContainer">
        <!-- ---------------------- Pending Tab ------------------------- -->
        <div id="pending" class="tabtrackContent active">
            <div class="card-body">
                <div class="table-responsive">
                    <table id="pendingTable" class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>Select</th>
                                <th>Emp Code</th>
                                <th>Name</th>
                                <th>Designation</th>
                                <th>Place of Posting</th>
                                <th>Course Details</th>
                                <th>Total Amount</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                        <tfoot>
                            <tr>
                                <th colspan="3" class="text-end"><strong>Grand Total:</strong></th>
                                <th id="grandTotal"></th>
                                <th></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
        <!-- ---------------------- Approved Tab ------------------------- -->
        <div id="approved" class="tabtrackContent">
            <div class="card-body">
                <div class="table-responsive">
                    <table id="approvedTable" class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>Sr No</th>
                                <th>Employee Details</th>
                                <!-- <th>Selected Course Details</th> -->
                                <th>Total Amount</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="generateReimbursementModal" tabindex="-1" role="dialog" aria-labelledby="reimburseTitle" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content shadow-lg border-0 rounded-3">
            <!-- Modal Header -->
            <div class="modal-header bg-primary text-white">
                <h6 class="modal-title fw-bold" id="reimburseTitle"></h6>
                <button type="button" class="btn-close btn-close-white" data-dismiss="modal" aria-label="Close"></button>
            </div>
            <!-- Response Message -->
            <div class="alert mb-0 d-none" id="responseMsg"></div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-12 mt-3 ">
                        <div class="shadow-sm border-0">
                            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                                <div class="row align-items-center">
                                    <!-- Column 1 -->
                                    <div class="col-2 d-flex align-items-center gap-2">
                                        <h6 class="mb-0">Selected Courses</h6>
                                        <span class="badge bg-light text-dark ml-1" id="course_count"></span>
                                    </div>
                                    <!-- Column 2 -->
                                    <div class="col-3 d-flex align-items-center gap-2">
                                        <h6 class="mb-0">Maximum Allowed:</h6>
                                        <span class="badge bg-light text-dark ml-1">₹ 50,000</span>
                                    </div>
                                    <!-- Column 3 -->
                                    <div class="col-3 d-flex align-items-center gap-2">
                                        <h6 class="mb-0">Remaining :</h6>
                                        <span class="badge bg-dark  ml-1" id="remaining_balance"></span>
                                    </div>
                                    <div class="col-2 d-flex align-items-center gap-2">
                                        <!-- Approved status inline -->
                                        <h6 class="mb-0">
                                            <strong>Status: </strong>
                                            <span class="badge  ms-1">
                                            </span>
                                        </h6>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-body p-0">
                            <table class="table table-striped table-hover mb-0">
                                <thead class="table-primary">
                                    <tr>
                                        <th style="width: 5px;">Sr. No</th>
                                        <th>Course Name</th>
                                        <th>Plateform Name</th>
                                        <th class="text-end">Fees (₹)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                </tbody>
                            </table>
                        </div>
                        <div class="card-footer bg-light text-right">
                            <h6 class="mb-0">
                                Total Fees:
                                <span class="float-end fw-bold text-success" id="total_fees"><span>
                            </h6>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Modal Footer -->
            <!-- <div class="modal-footer bg-light border-0 justify-content-center">
                <small class="text-muted">Ensure your office order file is correct before submission.</small>
            </div> -->
        </div>
    </div>
</div>

<!--   Send mail details to Internal External coordinator for officer order Model  -->
<div class="modal " id="mailReimbursementModal">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <!-- Modal Header -->
            <div class="modal-header">
                <h4 class="modal-title">Approve and Send mail Reimbursement Summery</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <!-- Modal body -->
            <div class="modal-body col-12">
                <form action="" method="POST" id="oie_mailform" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="reimbursement_id" id="reimbursement_id">
                    <input type="hidden" name="reimbursement_file_name" id="reimbursement_file_name">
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
                    <p class="font-weight-bold">1 Attachment(s) .</p>
                    <p id="oie_attchedAttendanceSheet"></p>
            </div>
            <!-- Modal footer -->
            <div class="modal-footer float-center">
                <button type="button" class="btn btn-info" id="occ_sendmail">Approve and Send Mail</button>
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
@endsection
@push('after-scripts')
<script>
    $(document).on('click', '.nav-link', function() {
        $(".nav-link").removeClass("active");
        $(this).addClass("active");
        $(".tabtrackContent").removeClass("active");
        $($(this).attr("data-target")).addClass("active");
    });
</script>
<!-- ---------------------------------------------------------
                DATATABLE INITIALIZATION
---------------------------------------------------------- -->
<script>
    $(document).ready(function() {

        // ---------- Pending Table ----------
        let pendingTable = $('#pendingTable').DataTable({
            processing: true,
            serverSide: true,
            // ajax: "{{ route('admin.reimbursement.pending') }}",
            ajax: {
                url: "{{ route('admin.reimbursement.pending') }}",
                dataSrc: function(json) {
                    // set grand total
                    $('#grandTotal').html(json.grand_total);
                    return json.data;
                }
            },
            // dom: 'Bfrtip', // <-- IMPORTANT
            dom: 'Blfrtip', // <-- IMPORTANT
            // dom: 'lfrtipB<"actions">', // Correct order (B must be before r/t)
            lengthMenu: [
                [10, 25, 50, 100, 200, 500, -1],
                [10, 25, 50, 100, 200, 500, "All"]
            ],
            buttons: [{
                    extend: 'csvHtml5',
                    text: 'Export CSV',
                    title: 'Pending_Reimbursement',
                    exportOptions: {
                        columns: [1, 2,3,4,5,6] // exclude checkbox & actions
                    }
                },
                {
                    extend: 'excelHtml5',
                    text: 'Export Excel',
                    title: 'Pending_Reimbursement',
                    exportOptions: {
                        columns: [1, 2,3,4,5,6]
                    }
                },
                {
                    extend: 'pdfHtml5',
                    text: 'Export PDF',
                    title: 'Pending_Reimbursement',
                    orientation: 'landscape',
                    pageSize: 'A4',
                    exportOptions: {
                        columns: [1, 2,3,4,5,6 ]
                    }
                },
                {
                    extend: 'colvis',
                    text: 'Column Visibility'
                }
            ],
            columns: [{
                    data: 'select',
                    orderable: false,
                    searchable: false
                },
                {
                    data: 'emp_code'
                },
                {
                    data: 'employee'
                },
                {
                    data: 'designation'
                },
                {
                    data: 'place_of_posting'
                },
                {
                    data:'courses'
                },
                {
                    data: 'amount'
                },
                {
                    data: 'actions',
                    orderable: false,
                    searchable: false
                }
            ]

            // columns: [{
            //         data: 'select',
            //         name: 'select',
            //         orderable: false,
            //         searchable: false
            //     },
            //     {
            //         data: 'employee',
            //         name: 'employee'
            //     },
            //     {
            //         data: 'amount',
            //         name: 'amount'
            //     },
            //     {
            //         data: 'actions',
            //         name: 'actions',
            //         orderable: false,
            //         searchable: false
            //     }
            // ]
        });

        // ---------- Approved Table ----------
        let approvedTable = $('#approvedTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('admin.reimbursement.approved') }}",
            columns: [{
                    data: 'DT_RowIndex',
                    name: 'DT_RowIndex',
                },
                {
                    data: 'employee',
                    name: 'employee'
                },
                {
                    data: 'amount',
                    name: 'amount'
                },
                {
                    data: 'actions',
                    name: 'actions',
                    orderable: false,
                    searchable: false
                }
            ]
        });

    });



    const table = $('#generateReimbursementModal table tbody');
    let dataTable = null;

    // Show loading overlay
    function showLoading() {
        const $modalBody = $('#generateReimbursementModal .modal-body');
        $modalBody.css("position", "relative").prepend(`
        <div id="loadingOverlay" style="
            position: absolute; top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(255,255,255,0.7);
            display: flex; justify-content: center; align-items: center;
            z-index: 1050;
        ">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
        </div>
    `);
    }

    function hideLoading() {
        $('#loadingOverlay').remove();
    }

    $(document).on('click', '.view-reimburse', function(e) {
        e.preventDefault();

        const reimburseId = $(this).data('reimburse-id');

        // Reset modal data
        $('#responseMsg').addClass('d-none').text('');
        $('#course_count').text('');
        $('#remaining_balance').text('');
        $('#status_badge').text('');
        table.html("");

        // Open modal immediately
        $('#generateReimbursementModal').modal('show');

        // showLoading();

        var url = "{{ route('admin.reimbursement.get', ':id') }}";
        url = url.replace(':id', reimburseId);

        $.ajax({
            url: url,
            method: 'GET',
            dataType: 'json',

            success: function(res) {

                /**  
                 * EXPECTED RESPONSE:
                 * {
                 *   "course_count": 4,
                 *   "maximum_allowed": 50000,
                 *   "remaining": 36324,
                 *   "status": "Approved",
                 *   "courses": [
                 *       { "name": "Course A", "platform": "Coursera", "fee": 12000 }
                 *   ]
                 * }
                 */
                console.log(res.user_digital.emp_title);
                $('#course_count').text(res.course_count);
                $('#remaining_balance').text("₹ " + res.remaining.toLocaleString());
                $('#status_badge').text(res.status);
                $('#reimburseTitle').html(`
    <strong>${res.user_digital.emp_title} ${res.user_digital.fullname}</strong><br>
    Emp Code: ${res.user_digital.empcode}<br>
    Designation: ${res.user_digital.designation}
`);
                // Build rows
                const rows = res.courses.map((c, index) => `
                <tr>
                    <td>${index + 1}</td>
                    <td>${c.name}</td>
                    <td>${c.platform}</td>
                    <td class="text-end">₹ ${c.fee.toLocaleString()}</td>
                </tr>
            `).join('');

                table.html(rows);

                // Reinitialize DataTable
                if (dataTable) {
                    dataTable.destroy();
                }

                reimbursementTable = $('#generateReimbursementModal table').DataTable({
                    paging: false,
                    searching: false,
                    info: false,
                    ordering: false,
                });

                hideLoading();
            },
            error: function(xhr, status, error) {
                hideLoading();
                $('#responseMsg')
                    .removeClass('d-none')
                    .addClass('alert-danger')
                    .text("Error: " + (xhr.responseJSON?.message || error));
            }
        });
    });


    $(document).on('click', '.mailReimbursement', function(event) {
        event.preventDefault();
        $(".overlay").fadeIn(300);
        // var officeorderid = $(this).attr('data-officeorderid');
        // var trainingid = $(this).attr('data-reimburse-id');
        $.ajax({
            url: $(this).attr('data-mailurl'),
            type: 'get',
            dataType: 'json',
            processData: false,
            contentType: false,
            complete: function(xhr) {},
            beforeSend: function() {
                // if (CKEDITOR.instances.editor) {
                //     CKEDITOR.instances.editor.destroy()
                //     $('#oie_editor').html("");
                // }
            },
            success: function(response) {
                var to = '';
                var cc = '';
                // $.each(response.officeorderCandidate, function(id, user_email) {
                //     to += user_email + ';';
                // });
                $('#oie_email').val(response.to);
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
                $('#reimbursement_file_name').val(response.reimbursementFileName);
                $('#reimbursement_id').val(response.reimbursement);
                // $('#oie_editor').html(response.editor);
                // CKEDITOR.replace('oie_editor', {
                //     removeButtons: 'Source',
                // });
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



    // send mail Reimbursement Summary
    $(document).ready(function() {
        $("#occ_sendmail").on("click", function(e) {
            e.preventDefault();
            $(".overlay").fadeIn(300);
            // var desc = CKEDITOR.instances.oie_editor.getData();
            $.ajax({
                url: "{{route('admin.reimbursement.mail.send')}}",
                type: 'POST',
                // data: $("#oie_mailform").serialize() + "&editor_details=" + desc,
                data: $("#oie_mailform").serialize(),
                dataType: 'json',
                // beforeSend: function() {
                //     if (CKEDITOR.instances.oie_editor) {
                //         CKEDITOR.instances.oie_editor.destroy()
                //         $('#editor').html("");
                //     }
                // },
                complete: function(xhr) {
                    // $('.corrigendum-submit').prop("disabled", false);
                    reimbursementTable.ajax.reload(null, false);
                },
                success: function(data) {
                    if (data.status == true) {
                        alert("Mail Sent");
                        $('#mailInterExteroModal').modal('toggle');
                        // ✅ Reload datatable here after successful mail
                        if (typeof reimbursementTable !== "undefined") {
                            reimbursementTable.ajax.reload(null, false); // false keeps current pagination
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
</script>
@endpush