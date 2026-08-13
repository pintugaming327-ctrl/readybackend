
@extends('backend.layouts.app')
@section('title', __('Digital Data Sync') . ' | ' . app_name())
@push('after-styles')
    <style>
        .form-control:disabled,
        .form-control[readonly] {
            background-color: #e9ecef;
            opacity: 1;
        }
    </style>
@endpush
@section('content')
    <div class="card">
        <div class="card-header">
            <h3 class="page-title d-inline">@lang('menus.backend.sidebar.digitaldata.title')</h3>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="row col-12 mb-4">
                    <h4 class="col-auto" class="px-4">Status:</h4>
                    <div class="col">
                        <div class="spinner-border spinner-border-sm font-weight-normal" id="processingSpinner" role="status"
                            style="display:{{ Cache::get('digital-data-sync-processing-status') ? 'block' : 'none' }};">
                        </div>
                    </div>
                </div>
                <div class="row col-12 d-flex justify-content-between px-6 mb-4">
                    <h5 class="px-3">
                        Current Api Provider: <span id="providertext">{{config('datasync.provider')}}</span>
                    </h5>
                    <div class="col-auto pr-0">
                        <div class="btn-group">
                            <button type="button" class="btn btn-secondary dropdown-toggle" id="providerSwitchButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                Change Api Provider
                            </button>
                            <div class="dropdown-menu">
                              <a class="dropdown-item provider-switch" data-value="napix" href="#">Napix</a>
                              <a class="dropdown-item provider-switch" data-value="bharatapi" href="#">BharatAPI</a>
                            </div>
                          </div>
                        {{-- <button class="btn btn-warning" id="providerButton" type="button">Switch Provider</button> --}}
                    </div>
                </div>
                <div class="col-12">
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th class="w-20">Table(s)</th>
                                <th class="w-50">Task Status</th>
                                <th>Last Updated On</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Digital User Details</td>
                                <td id="digitalDataStatus">-</td>
                                <td id="digitalCompletedOn">{{ Cache::get('digital-user-data-update-date') }}</td>
                            </tr>
                            <tr>
                                <td>Locations</td>
                                <td id="locationStatus">-</td>
                                <td id="locationCompletedOn">{{ Cache::get('location-data-update-date') }}</td>
                            </tr>
                            <tr>
                                <td>Users, model_has_roles, user_details</td>
                                <td id="userStatus">-</td>
                                <td id="userCompletedOn">{{ Cache::get('user-update-date') }}</td>
                            </tr>
                            <tr>
                                <td>Emp User Function</td>
                                <td id="empFnStatus">-</td>
                                <td id="empFnCompletedOn">{{ Cache::get('emp-user-function-update-date') }}</td>
                            </tr>
                            <tr>
                                <td>Organization Departments (Divisions)</td>
                                <td id="divisionStatus">-</td>
                                <td id="divisionCompletedOn">{{ Cache::get('organization-departments-data-update-date') }}</td>
                            </tr>
                            <tr>
                                <td>Organization Departments User (Pivot Table)</td>
                                <td id="divisionPivotStatus">-</td>
                                <td id="divisionPivotCompletedOn">{{ Cache::get('organization-departments-user-data-update-date') }}</td>
                            </tr>
                            <tr>
                                <td>Department Role and Functional Role</td>
                                <td id="departmentRoleStatus">-</td>
                                <td id="departmentRoleCompletedOn">{{ Cache::get('department-role-data-update-date') }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="row">
                <div class="col-6 offset-5">
                    @if (Cache::get('digital-data-sync-processing-status'))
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
                                Sync Data From Digital
                            </span>
                        </button>
                    @endif
                </div>
            </div>
        </div>
    </div>

@endsection
@push('after-scripts')
    <script>
        $(document).ready(function() {
            Echo.private('admin').listen('.App\\Events\\Backend\\DataSync\\DigitalUserDataSyncStatus', (e) => {
                $('#digitalDataStatus').html(e.message);
                if (e.message.search("completed_on:") != -1) {
                    $("#digitalCompletedOn").html(e.message.substring(e.message.indexOf("completed_on:") +
                        13));
                }
            })
            
            .listen('.App\\Events\\Backend\\DataSync\\EmpUserfunctionSyncStatus', (e) => {
                $('#empFnStatus').html(e.message);
                if (e.message.search("completed_on:") != -1) {
                    $("#empFnCompletedOn").html(e.message.substring(e.message.indexOf("completed_on:") +
                        13));
                }
            })
            .listen('.App\\Events\\Backend\\DataSync\\LocationTableSyncStatus', (e) => {
                $('#locationStatus').html(e.message);
                if (e.message.search("completed_on:") != -1) {
                    $("#locationCompletedOn").html(e.message.substring(e.message.indexOf("completed_on:") +
                        13));
                }
            })
            .listen('.App\\Events\\Backend\\DataSync\\UsersTableSyncStatus', (e) => {
                $('#userStatus').html(e.message);
                if (e.message.search("completed_on:") != -1) {
                    $("#userCompletedOn").html(e.message.substring(e.message.indexOf("completed_on:") +
                        13));

                }
            })
            .listen('.App\\Events\\Backend\\DataSync\\OrgDepTableSyncStatus', (e) => {
                $('#divisionStatus').html(e.message);
                if (e.message.search("completed_on:") != -1) {
                    $("#divisionCompletedOn").html(e.message.substring(e.message.indexOf("completed_on:") +
                        13));

                }
            })
            .listen('.App\\Events\\Backend\\DataSync\\OrgDepUserTableSyncStatus', (e) => {
                $('#divisionPivotStatus').html(e.message);
                if (e.message.search("completed_on:") != -1) {
                    $("#divisionPivotCompletedOn").html(e.message.substring(e.message.indexOf("completed_on:") +
                        13));

                }
            })
            .listen('.App\\Events\\Backend\\DataSync\\DepartmentRoleSyncStatus', (e) => {
                $('#departmentRoleStatus').html(e.message);
                if (e.message.search("completed_on:") != -1) {
                    $("#departmentRoleCompletedOn").html(e.message.substring(e.message.indexOf("completed_on:") +
                        13));

                }
            })
            .listen('JobStatusGeneric', (e) => {
                if (e.job == 'digital_data_sync' && e.message == 'job_completed:') {
                    swal("Job Completed", "", "success");
                } else if (e.job == 'digital_data_sync') {
                    swal("Job Failed to execute properly", e.message, "error");
                }
                // Disable the button and spinner
                $('#syncData').attr('disabled', false).html(
                    `<i class="fas fa-sync"></i>&nbsp;&nbsp;<span id="button-text">Sync Data From Digital</span>`
                );
                $('#processingSpinner').hide();
            });

            $('#syncData').on('click', function() {
                let jqXhr = $.post("{{ route('admin.digitaldata.sync') }}", {
                    _token: "{{ csrf_token() }}"
                });
                jqXhr.done(() => {
                    $('#syncData').attr('disabled', true);
                    $('#button-text').html('Processing');
                    $('#processingSpinner').show();
                });
                jqXhr.fail((e) => {
                    swal('Sync request to server failed', e.statusText, 'error');
                });
            });

            // Switch Api Provider
            $('.provider-switch').click(function(){
                $('#providerSwitchButton').attr('disabled', true);
                $('#providerSwitchButton').html('Processing');
                $('#processingSpinner').show();
                let value = $(this).data('value');
                let jqXhr = $.post("{{ route('admin.digitaldata.setProvider') }}", {
                    provider: value,
                    _token: "{{ csrf_token() }}"
                });
                jqXhr.done((r) => {
                    $("#providertext").text(r);
                });
                jqXhr.fail((e) => {
                    swal('Failed to change provider', e.statusText, 'error');
                });
                jqXhr.always(() => {
                    $('#providerSwitchButton').html('Change Api Provider');
                    $('#providerSwitchButton').attr('disabled', false);
                    $('#processingSpinner').hide();
                });
            });
        })
    </script>
@endpush
