@extends('backend.layouts.app')
@section('title', __('labels.backend.attended.title') . ' | ' . app_name())
@section('content')
    <style>
        .inner.show {
            max-height: 250px !important;
        }
    </style>
    <div class="card">
        <div class="card-header">
            <h3 class="page-title d-inline">@lang('labels.backend.attended.title')</h3>
        </div>
        <div class="filterPanel f-box">
            <div class="row">
                <div class="col-md-5">
                    <div class="row">
                        <h6>&nbsp; <b><u>Duration:</u></b></h6>
                        <div class="col-md-12">
                        </div>
                        <div class="col-md-0" style="margin-left: 2%;">
                            <label class="recontrol-label require"><b>From</b></label>
                        </div>
                        <div class="col-md-5">
                            <input class="form-control" id="from_date" name="from_date" type="date">
                        </div>

                        <div class="col-md-0">
                            <label class="recontrol-label require"><b>To</b></label>
                        </div>
                        <div class="col-md-5">
                            <input class="form-control" id="to_date" name="to_date" type="date">
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <p><strong>Track</strong><span class="recontrol-label require"></span></p>
                    <select class="form-control selectpicker" name="track_id" id="track_id" title="Select Track"
                        data-live-search="true" data-actions-box="true">
                        @foreach ($trackList as $y)
                            <option value="{{ $y->id }}">{{ $y->name }}</option>
                        @endforeach

                    </select>

                </div>

                <div class="col-md-8">
                    <p><strong>Training</strong><span class="recontrol-label require"></span></p>
                    <select class="form-control selectpicker" name="training" id="training" title="Select Training"
                        data-live-search="true" data-actions-box="true">


                    </select>
                </div>
                <div class="col-md-2">
                    <p style="padding-top:15px;"></p>
                    <input type="button" name="b1" id="b1" value="Search" class="btn btn-success">
                </div>

            </div>

        </div>

        <div class="card-body">
            <div class="row">
                <div class="col-12">

                    <div class="table-responsive">

                        <table id="myTable" class="table table-bordered table-striped  dt-select newmytable">
                            <thead>
                                <tr id="training_data">
                                    <th>@lang('labels.general.sr_no')</th>
                                    <th>Employee Code</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Designation</th>
                                    <th>Mobile</th>
                                    <th>Gender</th>
                                    <th>Superannuation Date</th>
                                    <th>Place of Posting</th>
                                    <th>State</th>

                                </tr>
                            </thead>

                            <tbody>

                            </tbody>

                        </table>
                        <a href="#" data-trainid="" class="btn btn-primary mailInterExter sendemail"
                            data-toggle="modal" data-target="#mailInterExteroModal"
                            data-mailurl="{{ route('admin.trainingfeedback.mail.trainingfeedbackofficer.get_details') }}">Send
                            Mail to Feedback </a>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal " id="mailInterExteroModal">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <!-- Modal Header -->
            <div class="modal-header">
                <h4 class="modal-title">Send Mail to Feedback</h4>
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
@endsection
@push('after-scripts')
    <script>
        var APP_URL = {!! json_encode(url('/')) !!};
        document.addEventListener("DOMContentLoaded", function() {
            const today = new Date().toISOString().split('T')[0]; // Get the current date in YYYY-MM-DD format
            const toDateInput = document.getElementById('to_date');
            // toDateInput.value = today; // Set the default date value to today
            toDateInput.setAttribute('max', today); // Disable any date after today        

        });
        document.addEventListener("DOMContentLoaded", function() {
            const today = new Date().toISOString().split('T')[0];
            const toDateInput = document.getElementById('from_date');
            toDateInput.setAttribute('max', today); // Disable any date after today
        });

        $(document).ready(function() {
            // Get the current date
            var currentDate = new Date();
            // Get the current year
            var currentYear = currentDate.getFullYear();
            // Financial year starts from April 1st
            var financialYearStart = new Date(currentYear, 3, 1); // April 1st of the current year
            // If the current month is before April (January, February, March), use the previous year's financial start date
            if (currentDate.getMonth() < 3) {
                financialYearStart = new Date(currentYear - 1, 3, 1); // April 1st of the previous year
            }
            // Manually format the start date and current date as YYYY-MM-DD
            var startDate = financialYearStart.getFullYear() + '-' +
                ('0' + (financialYearStart.getMonth() + 1)).slice(-2) + '-' +
                ('0' + financialYearStart.getDate()).slice(-2);

            var currentDateFormatted = currentDate.getFullYear() + '-' +
                ('0' + (currentDate.getMonth() + 1)).slice(-2) + '-' +
                ('0' + currentDate.getDate()).slice(-2);

            // Set the values in the date fields
            $('#from_date').val(startDate);
            $('#to_date').val(currentDateFormatted);
        });
        $(document).ready(function() {
            $("#training_data").hide();
            $(".sendemail").hide();
            var trainingTitle = '';
            var trainingId = '';

            //********On click of button show training data***********************
            $("#b1").click(function() {
                $("#training_data").show();
                $(".sendemail").show();

                var trainingId = $('#training').val();
                var from_date = $('#from_date').val();
                var to_date = $('#to_date').val();
                var track_id = $('#track_id').val();
                // let length = trainingId.length;
                // var all = '';
                // all = $("#training option:selected").val();


                if (from_date == '' && to_date == '' && trainingId == '' && track_id == '') {
                    alert("Please Select Track, Category, Duration and Training to Search Data!");
                    return false;
                }
                if (from_date == '') {
                    alert("Please Select From Date!");
                    return false;
                }
                if (to_date == '') {
                    alert("Please Select To Date!");
                    return false;
                }
                if (track_id == '') {
                    alert("Please Select Track to Search Data!");
                    return false;
                }
                if (trainingId == '') {
                    alert("Please Select Training to Search Data!");
                    return false;
                }
                //In case of blank training OR Remove training from dropdown
                if (trainingId == '' || trainingId == 'undefine') {
                    $('#myTable').DataTable().clear();
                    $('#myTable').DataTable().destroy();
                    return false;
                }


                var mainText = '';
                var columnsData = '';
                var columnsButton = '';
                var columnsPercentage = '';

                mainText = 'List of Training/Event Attendees \n';
                // if (length == 1) { // single Training search           
                columnsData = [{
                        data: "DT_RowIndex",
                        name: 'DT_RowIndex'
                    },
                    {
                        data: "empcode",
                        name: 'empcode'
                    },
                    {
                        data: "fullname",
                        name: 'fullname'
                    },
                    {
                        data: "email",
                        name: 'email'
                    },
                    {
                        data: "designation",
                        name: 'designation'
                    },
                    {
                        data: "mobile",
                        name: 'mobile'
                    },
                    {
                        data: "gender",
                        name: 'gender'
                    },
                    {
                        data: "superannuation_date",
                        name: 'superannuation_date'
                    },
                    {
                        data: "place_of_posting",
                        name: 'place_of_posting'
                    },
                    {
                        data: "state",
                        name: 'state'
                    },
                ];
                // columnsPercentage = ['3%', '4%', '10%', '10%', '10%', '6%', '10%', '9%', '8%', '8%'];
                columnsButton = [0, 1, 2, 3, 4, 5, 6, 7, 8, 9];
                // }
                var table = $('#myTable').DataTable({
                    "bDestroy": true,
                    dom: 'l<"clear">Bfrtip',
                    scrollY: 460,
                    scroller: {
                        rowHeight: 460,
                    },
                    scrollX: true,
                    fixedHeader: true,
                    scrollCollapse: true,
                    paging: true,
                    serverSide: false,
                    iDisplayLength: 50,
                    lengthMenu: [
                        [50, 100, 500, -1],
                        [50, 100, 500, "All"]
                    ],
                    searching: true,
                    filter: true,

                    ajax: {
                        url: APP_URL + '/user/training-feedback-listajax/' + trainingId + '/' +
                            from_date + '/' + to_date + '/' + track_id,
                        type: 'GET',
                        data: function(d) {

                        }
                    },

                    columns: columnsData,
                    buttons: [{
                            extend: 'excel',
                            exportOptions: {
                                columns: columnsButton
                            }
                        },
                        {
                            extend: 'csv',
                            exportOptions: {
                                columns: columnsButton
                            }
                        },
                        {
                            extend: 'pdfHtml5',
                            orientation: 'landscape',
                            pageSize: 'A4',
                            exportOptions: {
                                columns: columnsButton,
                            },

                        },

                    ],

                });

            });
            //********End On click of button show training data***********************

        });
    </script>


    <!------ Show category on change of Track------>
    <script type="text/javascript">
        //******Start On change other relevant dropdown reset************
        $('select[name="track_id"]').on('change', function() {
            $('select[name="training"]').empty();
            $("#training").selectpicker("refresh");
            $('#myTable').DataTable().clear();
            $('#myTable').DataTable().destroy();
        });


        $('input[type=date]').change(function() {
            $('select[name="track_id"], select[name="training"]').val('').trigger('change');
            $("#track_id, #training").selectpicker("refresh");

            $('#myTable').DataTable().clear();
            $('#myTable').DataTable().destroy();
        });

        //******End On change other relevant dropdown reset************

        $('select[name="track_id"]').on('change', function() {
            var track_id = $('#track_id').val();
            var from_date = $('#from_date').val();
            var to_date = $('#to_date').val();

            $('#myTable').DataTable().clear();
            $('#myTable').DataTable().destroy();

            if (track_id) {
                $.ajax({
                    url: APP_URL + '/user/feedbacktrainingTrack/' + from_date + '/' + to_date + '/' +
                        track_id,
                    type: "GET",
                    dataType: "json",
                    success: function(data) {
                        var $domainSelect = $('#training');
                        $domainSelect.empty();
                        $('#myTable').DataTable().clear();
                        $('#myTable').DataTable().destroy();
                        $.each(data, function(stdkey1, stdValue1) {
                            $.each(stdValue1, function(key, val1) {
                                $domainSelect.append('select[name="training"]').append(
                                    '<option value="' + val1.id + '" crt_title="' +
                                    val1.crt_title + '"  crt_venues="' + val1
                                    .crt_venues + '">' + val1.title + '</option>');
                            });

                        });
                        $domainSelect.selectpicker('refresh');
                    }
                });
            } else {
                $('select[name="training"]').empty();
            }
        });
        $('select[name="training"]').on('change', function() {
            var training_id = $('#training').val();

            $('.sendemail').attr('data-trainid', training_id);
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
    </script>
@endpush
