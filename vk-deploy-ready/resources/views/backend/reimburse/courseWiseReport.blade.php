@inject('request', 'Illuminate\Http\Request')
@extends('backend.layouts.app')
@section('Nomination List | ' . app_name())
@push('after-styles')
@endpush
@section('content')
<div class="card">
    <div class="card-header">
        <div class="row align-items-center mb-3">
            <!-- Page Title -->
            <div class="col-md-4 d-flex ">
                <h3 class="page-title mb-0" style="font-weight:700; color:#2b3e58;">
                    Course-wise Report
                </h3>
            </div>
        </div>
    </div>
    <div class="card-body">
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
        </div>
        <div class="row col-12 table-responsive mt-3">
            <div class="d-block">
            </div>
            <table id="myTable" class="table table-bordered table-striped  @can('course_delete') @if (request('show_deleted') != 1) dt-select @endif @endcan">
                <thead>
                    <tr>
                        <th>S. No.</th>
                        <th>Online Course Name</th>
                        <th>Domain</th>
                        <th>Plateform </th>
                        <th>Number of Requests Submitted</th>
                    </tr>
                </thead>
                <tbody>
                </tbody>
            </table>
        </div>
    </div>

    @endsection
    @push('after-scripts')
    <script>
      var table;
    var financialyear = $('#financial_year').val();
    $(document).ready(function() {
        var i = 0;
        var url = "{{ route('admin.onlinecourse.report.coursedate',['financialyear'=>':financialyear']) }}";
        url = url.replace(':financialyear', financialyear);
        table = $('#myTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: url,
             dom: 'Blfrtip',
             lengthMenu: [
                [10, 25, 50, 100, 200, 500, -1],
                [10, 25, 50, 100, 200, 500, "All"]
            ],
            buttons: [{
                    extend: 'csvHtml5',
                    text: 'Export CSV',
                    title: 'course_wise_report',
                    exportOptions: {
                        columns: [1,2,3,4 ] // exclude checkbox & actions
                    }
                },
                 {
                    extend: 'excelHtml5',
                    text: 'Export Excel',
                    title: 'Pending_Reimbursement',
                    exportOptions: {
                        columns: [1, 2,3,4]
                    }
                },
                {
                    extend: 'pdfHtml5',
                    text: 'Export PDF',
                    title: 'course_wise_report',
                    orientation: 'landscape',
                    pageSize: 'A4',
                    exportOptions: {
                        columns: [1,2,3,4 ]
                    }
                },
                {
                    extend: 'colvis',
                    text: 'Column Visibility'
                }
            ],
            columns: [{
                    data: 'DT_RowIndex',
                    name: 'DT_RowIndex',
                },
                {
                    data: 'course_name',
                    name: 'course_name'
                },
                
                {
                    data: 'course_domain',
                    name: 'course_domain'
                },
                {
                    data: 'course_plateform',
                    name: 'course_plateform'
                },
                {
                    data: 'no_request',
                    name: 'no_request'
                },
              
                //{data: 'action', name: 'action', orderable: false, searchable: false},
            ],
            'columnDefs': [{
                "targets": 0, // your case first column
                "className": "text-center",
                "width": "1%"
            }, ]
        
        });
        });
         </script>
    @endpush