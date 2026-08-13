@inject('request', 'Illuminate\Http\Request')
@extends('backend.layouts.app')
@section('Nomination List | ' . app_name())
@push('after-styles')
@endpush
@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="page-title d-inline">Reimbursement Approved Requests  </h3>
        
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
            <table id="myTable" class="table table-bordered table-striped   dt-select ">
                <thead>
                    <tr>
                        <th>S. No.</th>
                        <th>Emp Code</th>
                        <th>Employee Name</th>
                        <th>Designation </th>
                        <th>Email</th>
                        <th>Mobile</th>
                        <th>State</th>
                        {{-- <th>Total Courses</th> --}}
                        <th>Total Approved Courses</th>
                        <th>Total Approved Amount (Rupees)</th>
                        {{-- <th>Actions</th> --}}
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
        var url = "{{ route('admin.onlinecourse.get-reimbursement-approved-requests',['financialyear'=>':financialyear']) }}";
        url = url.replace(':financialyear', financialyear);
        table = $('#myTable').DataTable({
            processing: true,
            serverSide: false,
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
                        columns: [0,1,2,3,4,5,6,7,8] // exclude checkbox & actions
                    }
                },
                 {
                    extend: 'excelHtml5',
                    text: 'Export Excel',
                    title: 'Pending_Reimbursement',
                    exportOptions: {
                        columns: [0,1,2,3,4,5,6,7,8]
                    }
                },
                {
                    extend: 'pdfHtml5',
                    text: 'Export PDF',
                    title: 'course_wise_report',
                    orientation: 'landscape',
                    pageSize: 'A4',
                    exportOptions: {
                        columns: [0,1,2,3,4,5,6,7,8 ]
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
                    data: 'empcode',
                    name: 'empcode'
                },
                
                {
                    data: 'fullname',
                    name: 'fullname'
                },
                {
                    data: 'designation',
                    name: 'designation'
                },
                {
                    data: 'email',
                    name: 'email'
                },
                 {
                    data: 'mobile',
                    name: 'mobile'
                },
                 {
                    data: 'state',
                    name: 'state'
                },
                // {
                //     data: 'total_courses',
                //     name: 'total_courses'
                // },
                {
                    data: 'total_approved_courses',
                    name: 'total_approved_courses'
                },
                {
                    data: 'total_approved_amount',
                    name: 'total_approved_amount'
                },
              
                // {data: 'actions', name: 'actions'},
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