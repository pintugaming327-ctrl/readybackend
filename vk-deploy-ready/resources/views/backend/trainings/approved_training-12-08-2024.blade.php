@extends('backend.layouts.app')
@section('title', __('labels.backend.nomination_status.title').' | '.app_name())
@section('content')
    <div class="card">
        <div class="card-header">
                <h3 class="page-title d-inline">@lang('labels.backend.nomination_status.title')</h3>
            <!--<button type="button" class="btn btn-primary" data-toggle="modal" data-target="#CustomModal1">
  Open modal
</button>-->
            <div class="float-right">
                @foreach($year as $y)
                        <p style="color:#000"><b>@lang('labels.backend.dashboard.current_year_label') :</b> {{$y->year}}</p>
                @endforeach
            </div>
           
            <select id="yearFromDb" class="yearFromDb">
                <!--option value="">Please Select</option-->
                @foreach($yearData as $keyyearid => $valueyearvalue)
                    @foreach($year as $y)
                        @if($keyyearid==$y->id)
                        <option value="{{$y->id}}" selected>{{$y->year}}</option>
                        @else
                        <option value="{{$keyyearid}}">{{$valueyearvalue}}</option>
                        @endif
                    @endforeach
                @endforeach
            </select>
        </div>
        <div class="card-body">
            <div class="row"> 
                <div class="col-12">
                  
                    <div class="table-responsive">
                        <div class="d-block">
                            <ul class="list-inline">
                                <li class="list-inline-item">
                                    <a href="{{ route('admin.trainings.index') }}"
                                       style="{{ request('show_deleted') == 1 ? '' : 'font-weight: 700' }}">{{trans('labels.general.all')}}</a>
                                </li>
                                |
                                <li class="list-inline-item">
                                    <a href="{{ route('admin.trainings.index') }}?show_deleted=1"
                                       style="{{ request('show_deleted') == 1 ? 'font-weight: 700' : '' }}">{{trans('labels.general.trash')}}</a>
                                </li>
                            </ul>
                        </div>


                        <table id="myTable"
                               class="table table-bordered table-striped  dt-select newmytable">
                            <thead>
                            <tr>

                              
                                <th>@lang('labels.general.sr_no')</th>
                                <th>Training Category</th>
                                <th>Mode Of Training</th>
                                <th>Training Name</th>
                                <th>Venue</th>
                                <th>Last Date Of Nomination (DD-MM-YYYY) </th>
                                <th>Duration (DD-MM-YYYY) </th>
                                <th>Designation For</th>
                                <th>@lang('strings.backend.general.actions')</th>
                                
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
<div class="modal fade bd-example-modal-lg crt_details" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLongTitle">Training View</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body training-view-modal">

            </div>
        </div>
    </div>
</div>
@endsection

@push('after-scripts')


    <script>
           
        $(document).ready(function () {

            <?php foreach($year as $y){ ?>
                       var y = '{{$y->id}}';
             <?php } ?>
            runTrainingList(y);


                $('.yearFromDb').change(function(){
                    
                    var yearId=$('#yearFromDb').val();
                //     alert(yearId);
                    runTrainingList(yearId);
                });

            function runTrainingList(yearId) {
            
           var route = '{{route('admin.trainings.approved_training_ajax')}}';
            
            
            
           
            $('#myTable').DataTable().destroy();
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
                        "data":{ year_id:yearId,_token:"{{csrf_token()}}" }
                    },
                    
                    "columns": [
                        
                        {data: "DT_RowIndex", name: 'DT_RowIndex'},
                        {data: "trainingcategory", name: 'trainingcategory'},
                        {data: "mode_of_training", name: 'mode_of_training'},
                        {data: "title", name: 'title'},
                        {data: "address", name: 'address'},
                        {data: "date_of_nomination", name: 'date_of_nomination'},
                        {data: "duration", name: 'duration'}, 
                        {data: "design", name: 'design'}, 
                        {data: "nomination", name: 'nomination'}, 
                        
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
            
           
        }
    });

    </script>


<script>
$(document).ready(function(){
$("#accordion").on("hide.bs.collapse show.bs.collapse", e => {
  $(e.target)
    .prev()
    .find("i:last-child")
    .toggleClass("fa-minus fa-plus");
});
});
</script>

@endpush