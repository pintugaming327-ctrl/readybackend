@extends('backend.layouts.app')
@section('title', __('labels.backend.approvals.material_details').' | '.app_name())
@section('content')
    <div class="card">
        <div class="card-header">
                <h3 class="page-title d-inline">@lang('labels.backend.approvals.material_details')</h3>

                <ol class="breadcrumb" style="border: none;padding: 0px;">
                    <li><a href="{{ route('admin.archived-training') }}"> Archived Trainings Material</a> > </li>
                    <li><a href=""> Session Wise Training Material </a></li>
                </ol>

                <div>
                    <p class="text-dark lh-1"><strong>Training Name:</strong> {{ $training->title }}, ({{ $training->track->name }})<br>
                        <strong>Training Duration:</strong> {{ date('d-m-Y', strtotime($training->start_date)) }} to
                        {{ date('d-m-Y', strtotime($training->end_date)) }}<br>
                        <strong>Training Venue:</strong> {{ $training->venue->address }}
                    </p>
                </div>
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
                                <th>Date</th>
                                <th>Duration</th>
                                <th>Title</th>
                                <th>Resource Person</th>
                                <th>Training Material</th>
                                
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
            var materialId = "";
            
            
            // var route = '{{route('admin.trainings.material_list_data')}}';
            
            var route = "{{route('admin.trainings.get_material_list',['crt'=>$training])}}";
            
           
            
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
                                columns: [ 1, 2, 3, 4, 5]

                            }
                        },
                        {
                            extend: 'pdf',
                            exportOptions: {
                                columns: [ 1, 2, 3, 4, 5 ]
                            }
                        },
                        'colvis'
                    ],
                    "ajax":{
                        "url": route,
                        "dataType": "json",
                        "type": "GET",
                        //"data":{ materialId:materialId,_token:"{{csrf_token()}}" }
                    },
                    
                    "columns": [
                        {data: "DT_RowIndex", name: 'DT_RowIndex'},
                        {data: "session_date", name: 'session_date'},
                        {data: "duration", name:'duration'},
                        {data: "title", name: 'title'},
                        {data: "resource_person", name: 'resource_person'},
                        // {data: "speaker_state", name: 'speaker_state'},
                        {data: 'action', name: 'action'}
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

<script type="text/javascript">
    $(document).ready(function(){
        $('.button_display').hide();
    });
</script>
<script type="text/javascript">
$(document).ready(function(){
    $('#select_all').on('click',function(){
        if(this.checked){
            $('.checkbox').each(function(){
                this.checked = true;
                $('.button_display').show();
            });
        }else{
             $('.checkbox').each(function(){
                this.checked = false;
                $('.button_display').hide();
            });
        }
    });
    
    $('.checkbox').on('click',function(){
        if($('.checkbox:checked').length == $('.checkbox').length){
            $('#select_all').prop('checked',true);
            
        }else{
            $('#select_all').prop('checked',false);
            
        }
    });

});
</script>

<script>
function checkdata(element) {
    var id=element.getAttribute("data_id2");
        if($(".checkbox").prop('checked') == true){
            $('.button_display').show();
        }else{
            $('.button_display').hide();
        }
}
</script>
@endpush