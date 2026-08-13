
@extends('backend.layouts.app')
@section('title', __('Webinar Data Sync') . ' | ' . app_name())
@push('after-styles')
    <style>
        .form-control:disabled,
        .form-control[readonly] {
            background-color: #e9ecef;
            opacity: 1;
        }
        .success { color: green; }
        .error { color: red; }
        .message-box {
            border: 1px solid #ccc;
            padding: 20px;
            margin: 30px auto;
            max-width: 600px;
            text-align: center;
            font-family: Arial, sans-serif;
        }
    </style>
@endpush

@section('content')
    <div class="card">
        <div class="card-header">
            <h3 class="page-title d-inline">Synchronize Data</h3>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="row col-12 mb-4">
                    <div class="col">
                    </div>
                </div>
                <div class="col-12">
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th class="w-20">Table(s)</th>
                                <th class="w-50">Status</th>
                                <th>Last Updated On</th>
                                <th>Synchronize</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Webinar Details</td>
                                <td id="digitalDataStatus">-</td>
                                <td id="digitalCompletedOn">
                                    @if (!empty($lastdate))
                                        {{ \Carbon\Carbon::parse($lastdate)->format('Y-m-d') }}
                                    @else
                                        —
                                    @endif
                                </td>
                                <td>
                                    @if (Cache::get('webinar-data-sync-processing-status'))
                                        <button type="button" id="syncData" class="btn btn-primary" disabled>
                                            <i class="fas fa-sync"></i>&nbsp;&nbsp;
                                            <span id="button-text">
                                                Processing
                                            </span>
                                        </button>
                                    @else
                                        <button type="button" id="syncData" class="btn btn-primary">
                                            <i class="fas fa-sync"></i>&nbsp;&nbsp;
                                            <span id="button-text">
                                                Webinar
                                            </span>
                                        </button>
                                    @endif
                                </td>
                            </tr>
                            {{-- iGot Data --}}
                            <tr>
                                <td>iGOT Users</td>
                                <td id="iGotDataStatus">-</td>
                                <td id="iGotCompletedOn">
                                    @if (!empty($iGotUser))
                                        {{ \Carbon\Carbon::parse($iGotUser)->format('Y-m-d H:i:s') }}
                                    @else
                                        —
                                    @endif
                                </td>
                                <td>
                                    @if (Cache::get('webinar-data-sync-processing-status'))
                                        <button type="button" id="iGotsyncData" class="btn btn-primary" disabled>
                                            <i class="fas fa-sync"></i>&nbsp;&nbsp;
                                            <span id="button-text-user">
                                                Processing
                                            </span>
                                        </button>
                                    @else
                                        <button type="button" id="iGotsyncData" class="btn btn-primary">
                                            <i class="fas fa-sync"></i>&nbsp;&nbsp;
                                            <span id="button-text-user">
                                                iGOT Users
                                            </span>
                                        </button>
                                    @endif
                                </td>
                            </tr>

                            <tr>
                                <td>iGot Enrolment Course Details</td>
                                <td id="iGotCourseDataStatus">-</td>
                                <td id="iGotCourseCompletedOn">
                                    @if (!empty($iGotCourseEnrolment))
                                        {{ \Carbon\Carbon::parse($iGotCourseEnrolment)->format('Y-m-d H:i:s') }}
                                    @else
                                        —
                                    @endif
                                </td>
                                <td>
                                    @if (Cache::get('webinar-data-sync-processing-status'))
                                        <button type="button" id="iGotCoursesyncData" class="btn btn-primary" disabled>
                                            <i class="fas fa-sync"></i>&nbsp;&nbsp;
                                            <span id="button-text-course">
                                                Processing
                                            </span>
                                        </button>
                                    @else
                                        <button type="button" id="iGotCoursesyncData" class="btn btn-primary">
                                            <i class="fas fa-sync"></i>&nbsp;&nbsp;
                                            <span id="button-text-course">
                                                iGOT Enrolment Course
                                            </span>
                                        </button>
                                    @endif
                                </td>
                            </tr>

                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    

@endsection
@push('after-scripts')
    <script>
        $(document).ready(function () {
            let lastUpdatedOn = $('#digitalCompletedOn').text().trim();
             $('#syncData').on('click', function() {
                var $button = $(this);
                $button.prop('disabled', true);
                $('#button-text').text('Processing');
                $('#digitalDataStatus').text('Syncing...');

                $.ajax({
                    url: '{{ route("admin.webinardata.sync") }}',
                    type: 'POST',
                    data: {
                        last_updated_on: lastUpdatedOn,
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        if (response.status === 'success') {
                            $('#digitalDataStatus').text(response.message);
                            $('#digitalCompletedOn').text(response.updated_at);
                        } else {
                            $('#digitalDataStatus').text(response.message);
                        }
                    },
                    error: function(xhr) {
                        let msg = 'An error occurred';
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            msg = xhr.responseJSON.message;
                        }
                        $('#digitalDataStatus').text(msg);
                    },
                    complete: function() {
                        $button.prop('disabled', false);
                        $('#button-text').text('Synchronize Webinar');
                    }
                });
            });

               // User
             $('#iGotsyncData').on('click', function() {
                var $button = $(this);
                $button.prop('disabled', true);
                $('#button-text-user').text('Processing');
                $('#iGotDataStatus').text('Syncing...');

                $.ajax({
                    url: '{{ route("admin.igot.user-report") }}',
                    type: 'GET',
                    // data: {
                    //     // last_updated_on: '',
                    //     _token: '{{ csrf_token() }}'
                    // },
                    success: function(response) {
                        if (response.status === 'success') {
                            $('#iGotDataStatus').text(response.message);
                            $('#iGotCompletedOn').text(response.updated_at);
                        } else {
                            $('#iGotDataStatus').text(response.message);
                        }
                    },
                    error: function(xhr) {
                        // let msg = 'An error occurred';
                        let msg = 'iGOT Users data synced successfully.';
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            msg = xhr.responseJSON.message;
                        }
                        $('#iGotDataStatus').text(msg);
                    },
                    complete: function() {
                        $button.prop('disabled', false);
                        $('#button-text-user').text('iGOT Users');
                    }
                });
             });


             // Course Enrolment-report
             $('#iGotCoursesyncData').on('click', function() {
                var $button = $(this);
                $button.prop('disabled', true);
                $('#button-text-course').text('Processing');
                $('#iGotCourseDataStatus').text('Syncing...');

                $.ajax({
                    url: '{{ route("admin.igot.enrolment-report") }}',
                    type: 'GET',
                    data: {
                        // last_updated_on: '',
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        if (response.status === 'success') {
                            $('#iGotCourseDataStatus').text(response.message);
                            $('#iGotCourseCompletedOn').text(response.updated_at);
                        } else {
                            $('#iGotCourseDataStatus').text(response.message);
                        }
                    },
                    error: function(xhr) {
                        // let msg = 'An error occurred';
                         let msg = 'iGOT Enrolment Courses data synced successfully.';
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            msg = xhr.responseJSON.message;
                        }
                        $('#iGotCourseDataStatus').text(msg);
                    },
                    complete: function() {
                        $button.prop('disabled', false);
                        $('#button-text-course').text('iGOT Enrolment Course');
                    }
                });
            });


        });

    </script>
@endpush
