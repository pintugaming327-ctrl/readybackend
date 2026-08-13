@extends('backend.layouts.app')
@section('title', 'Training Participation | '.app_name())
@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="page-title d-inline">Training Participation Report<?php if ($stateid == 'PAN') echo " (PAN INDIA)";
                                                                        else echo " State(" . $statename . ")"; ?></h3>
        <div class="float-right">
        <p style="color:#000"><b>@lang('labels.backend.dashboard.current_year_label') :</b>
            <select id="yearFromDb">
                <!--option value="">Please Select</option-->
                @foreach($yearData as $keyyearid => $valueyearvalue)
                @if($year->id==$keyyearid)
                <option value="{{$keyyearid}}" selected>{{$valueyearvalue}}</option>
                @else
                <option value="{{$keyyearid}}">{{$valueyearvalue}}</option>
                @endif
                @endforeach
            </select>
        </p>

        </div>
    </div>

    <div class="card-body">
        <div class="row">
            <div class="col-12">

                <div class="table-responsive">

                    <table id="myTable" class="table table-bordered table-striped  dt-select newmytable">
                        <thead>
                            <tr>
                                <th>@lang('labels.general.sr_no')</th>
                                <th>Training</th>
                                <th>Duration</th>
                                <th>Total <br />Participation</th>
                                @if(count($state)>1)
                                @foreach($state as $sk=>$st)
                                <th title="{{$sk}}">{{$st}}</th>
                                @endforeach
                                @else
                                @endif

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
    function getPanTraining(yearId){
    
    var APP_URL = {!!json_encode(url('/')) !!};
    var state = [];
    var state = <?php echo json_encode($state) ?>;
    
    
    $.ajax({

        url: APP_URL + '/user/getPanTraining/<?php echo $stateid; ?>/'+yearId,
        type: "get",
        dataType: "json",
        success: function(data) {
            var tableHtml = '';
            var myTable = $('#myTable').DataTable();
            myTable.clear();
            var data_id = 0;


            $.each(data, function(key, val) {

                data_id = data_id + 1;
                var rowData = [
                    data_id,
                    val.training_title,
                    val.training_date,
                    val.total
                ];
                stateno = 0;
                $.each(state, function(k, st) {
                    if (val.code[st]) {
                        stateno = val.code[st];
                    } else {
                        stateno = 0;
                    }

                    rowData.push(stateno);
                });


                myTable.row.add(rowData);

            });

            $('#myTable tbody').html('');
            myTable.draw();
        }
    });
    $('#myTable').DataTable({
        processing: true,
        serverSide: false,
        iDisplayLength: 50,  
        lengthMenu: [[50,100,500, -1], [50,100,500, "All"]],
        retrieve: true,
        dom: 'lfBrtip<"actions">',
        scrollY: "550px",
        scrollX: true,
        scrollCollapse: true,
        // paging:         false,
        buttons: [{
                extend: 'csv',
                exportOptions: {
                    columns: [1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15, 16, 17, 18, 19, 20, 21, 22, 23, 24, 25, 26, 27, 28, 29, 30, 31, 32, 33, 34, 35, 36, 37, 38, 39, 40, 41]

                }
            },
            {
                extend: 'pdf',
                extend: 'print',
                exportOptions: {
                    columns: ':visible'
                }
            },
            'colvis'
        ],
        fixedColumns: {
            leftColumns: 1,
        }

    });
}
    $(document).ready(function() {


    $('#yearFromDb').change(function(){
        var yearId=$(this).val();

        getPanTraining(yearId);
    
    });
    var yearId=$('#yearFromDb').val();
    getPanTraining(yearId);
    
    });
</script>
@endpush