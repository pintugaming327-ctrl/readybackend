@extends('backend.layouts.app')

@section('title', 'iGOT Certificates Report '.' | '.app_name())
@push('after-styles')
<style>
    textarea:disabled{
        height: 35px;
    }
    .tab-content
    {
        border: none !important;
    }
   
</style>
@endpush
@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="page-title d-inline">iGOT Certificates Report</h3>
    </div>
   
    <div class="card-body">
        <div class="tab-content" > 
            @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
@endif
            
                <div class = "tableSection2 mt-4 table-responsive">
                    <table class ="table table-bordered table-striped" id="myTable">
                        <thead>
                            <tr>
                                <th>Sno.</th>
                                <th>Employee Code</th>
                                <th>Name </th>
                                 <th>Email </th>
                                <th>Designation</th>
                                <th>Upload Certificate Date</th>
                                <th>Undertaking</th>
                                <th>Certificate</th>
                                
                            </tr>
                        </thead>
                        <tbody>
                             
                        </tbody>
                    </table>                     
                </div> 
            
                
        </div>
    </div>
</div>

@stop

@push('after-scripts')

<script>
 $(document).ready(function () {
            var route = '{{route('admin.igotcertificates.get_certificates_data_report')}}';           

            $('#myTable').DataTable({
                processing: true,
                serverSide: false,
                iDisplayLength: 50,  
                lengthMenu: [[50,100,500, -1], [50,100,500, "All"]],
                retrieve: true,
                dom: 'lfBrtip<"actions">',
                buttons: [
                    {
                        extend: 'csv',
                        exportOptions: {
                            columns: [ 0, 1, 2,3,4,5,6  ]

                        }
                    },
                    {
                        extend: 'pdf',
                        exportOptions: {
                            columns: [ 0, 1, 2,3,4,5,6  ]
                        }
                    },
                    'colvis'
                ],
                ajax: route,
                columns: [
					
                    {data: "DT_RowIndex", name: 'DT_RowIndex'},
                    {data: "emp_code", name: 'emp_code'}, 
                    {data: "name", name: 'name'},
                    {data: "email", name: 'email'},
                    {data: "designation", name: 'designation'},   
                    {data: "certificatedate", name: 'certificatedate'}, 
                    {data: "undertaking", name: 'undertaking'}, 
                    {data: "actions", name: 'actions'}
                ],
               
                createdRow: function (row, data, dataIndex) {
                    $(row).attr('data-entry-id', data.id);
                }
            });
           
        });
</script>
@endpush