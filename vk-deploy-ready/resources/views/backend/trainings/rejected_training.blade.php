@extends('backend.layouts.app')
@push('after-styles')
   <!-- <link rel="stylesheet" type="text/css" href="{{asset('plugins/amigo-sorter/css/theme-default.css')}}">
    <style>
        ul.sorter > span {
            display: inline-block;
            width: 100%;
            height: 100%;
            background: #f5f5f5;
            color: #333333;
            border: 1px solid #cccccc;
            border-radius: 6px;
            padding: 0px;
        }

        ul.sorter li > span .title {
            padding-left: 15px;
        }

        ul.sorter li > span .btn {
            width: 20%;
        }


    </style> -->
@endpush

@section('content')
    <div class="card">
        <div class="card-header">
            <h3 class="page-title d-inline">@lang('labels.backend.rejects.title')</h3>
           <div>
                <?php  if ( !empty($reject->title) && !empty($reject->start_date)  && !empty($reject->end_date) ) { ?> 
                <p style="color:#000"><b>Training Name  :</b> {{$reject->title}}</p>
                <?php $duration=date("d-m-Y", strtotime($reject->start_date)) . ' - ' . date("d-m-Y", strtotime($reject->end_date)); ?>
                <p style="color:#000"><b>Training Duration  :</b> {{$duration}}</p>

            <?php }?>
            </div>  
            
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-12">
                    <div class="table-responsive">
                          <table id="myTable"
                               class="table table-bordered table-striped  dt-select newmytable">
                            <thead>
                            <tr>

                              
                                <th>@lang('labels.general.sr_no')</th>
                                <th>Empcode</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Designation</th>    
                                <th>State </th>
                                <th>Place of posting </th>
                        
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
   <!-- <script src="{{asset('plugins/amigo-sorter/js/amigo-sorter.min.js')}}"></script> -->
   <script>
           
        $(document).ready(function () {
         
            var reject_id= '{{$_GET["reject"]}}';
            var route = '{{route('admin.trainings.rejected_training_ajax')}}';
            //alert(route);
            
            
            
           
            
            $('#myTable').DataTable({
                    processing: true,
                    serverSide: true,
                    iDisplayLength: 10,
                    retrieve: true,
                    dom: 'lfBrtip<"actions">',
                    buttons: [
                        {
                            extend: 'csv',
                            exportOptions: {
                                columns: [ 1, 2, 3, 4, 5, 6, 7 ]

                            }
                        },
                        {
                            extend: 'pdf',
                            exportOptions: {
                                columns: [ 1, 2, 3, 4, 5, 6, 7 ]
                            }
                        },
                        'colvis'
                    ],
                    "ajax":{
                        "url": route,
                        "dataType": "json",
                        "type": "POST",
                        "data":{reject_id:reject_id,_token:"{{csrf_token()}}" }
                    },
                    
                    "columns": [
                        
                        {data: "DT_RowIndex", name: 'DT_RowIndex'},
                        {data: "empcode", name: 'empcode'},
                        {data: "fullname", name: 'fullname'},
                        {data: "email", name: 'email'},
                        {data: "designation", name: 'designation'},
                        {data: "state", name: 'state'}, 
                        {data: "place_of_posting", name: 'place_of_posting'}, 
                        
                    ],
                    @if(request('show_deleted') != 1)
                    columnDefs: [
                        {"width": "5%", "targets": 0},
                        {"className": "text-center", "targets": [0]}
                    ],
                    @endif
                    columnDefs: [
                        {"width": "auto", "targets": 1},
                        {"className": "dg_dashboard_second_crt_user newuser", "targets": [1]}
                    ],
                    createdRow: function (row, data, dataIndex) {
                        $(row).attr('data-entry-id', data.id);
                        
                    
                    }
                
                });
            
           
        });

    </script>
  
@endpush

