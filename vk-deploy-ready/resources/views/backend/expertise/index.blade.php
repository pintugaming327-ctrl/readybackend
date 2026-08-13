@extends('backend.layouts.app')
@section('title', __('labels.backend.ministry.title').' | '.app_name())


@section('content')

    <div class="card">
        <div class="card-header">
            <h3 class="page-title d-inline">Professional Details</h3>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-12">
                    <div class="table-responsive">
                        <table id="myTable" class="table table-bordered table-striped">
                               <thead>
                                <tr>
                                <th></th>
                                <th colspan="7" style="text-align: center;"> Project/ Activity</th>
                                <th colspan="3" style="text-align: center;">Training is required</th>
                                <th colspan="4" style="text-align: center;">Interested as faculty</th>
                                </tr>
                                <tr>
                                <th>@lang('labels.general.sr_no')</th>
                                <th>Employee Code</th>
                                <th>Designation</th>
                                <th>Title of Project/ Activity</th>
                                <th>Role in Project</th>
                                <th>Frontend Technologies used in Project</th>
                                <th>Backend Technologies used in Project</th>
                                <th>Databases & Storage used in project</th>
                                <th>Domain for which training is required</th>
                                <th>Sub domains</th>
                                <th>Other</th>
                                <th>Are you interested</th>
                                <th>Domains of expertise</th>
                                <th>Sub domain of expertise</th>
                                <th>Remarks</th>
                                </tr>
                                </thead>
                        
                            <tbody>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection

@push('after-scripts')
    <script>

        $(document).ready(function () {
            var route = '{{route('admin.technical.get_data')}}';

           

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
                        title: 'Technical Expertise Report',
                        filename: 'Technical_Expertise_Report_' + new Date().toISOString().slice(0, 10),
                        exportOptions: {
                            columns: [0, 1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13,14 ]

                        }
                    },
                    {
                        extend: 'pdf',
                        title: 'Technical Expertise Report',
                        filename: 'Technical_Expertise_Report_' + new Date().toISOString().slice(0, 10),
                        orientation: 'landscape',
                        exportOptions: {
                            columns: [0,  1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13,14 ]
                        }
                    },
                    'colvis'
                ],
                ajax: route,
                columns: [
                    {data: "DT_RowIndex", name: 'DT_RowIndex'},
                    {data: "user", name: 'user'},  
                    {data: "designation", name: 'designation'},  
                    {data: "title", name: 'title'},  
                    {data: "role", name: 'role'},  
                    {data: "frontend", name: 'frontend'},  
                    {data: "backend", name: 'backend'},  
                    {data: "database", name: 'database'},  
                    {data: "domain", name: 'domain'},  
                    {data: "subdomain", name: 'subdomain'}, 
                    {data: "other_training", name: 'other_training'}, 
                    {data: "interested", name: 'interested'},  
                    {data: "domain_expertise", name: 'domain_expertise'},  
                    {data: "subdomain_expertise", name: 'subdomain_expertise'},  
                    {data: "remarks", name: 'remarks'},  
                ],
                @if(request('show_deleted') != 1)
                columnDefs: [
                    {"width": "5%", "targets": 0},
                    {"className": "text-center", "targets": [0]}
                ],
                @endif

                createdRow: function (row, data, dataIndex) {
                    $(row).attr('data-entry-id', data.id);
                }
            });
            
           
        });

    </script>

@endpush