@extends('backend.layouts.app')
@section('title', __('labels.backend.courses-status.title').' | '.app_name())
@section('content')


<div class="card">
    <div class="card-header">
        <h3 class="page-title d-inline">@lang('labels.backend.courses-status.title')</h3>
    </div>
    <div class="card-body">
        <div class="row" style="margin-bottom: 1%;"> 
            <div class="col-md-3">
                <label for="Year" class="control-label require">Year</label>
                <select class="form-control"  name="training_year" data-toggle="dropdown" id="training_year" class="chosen-select select2 placeholder" aria-hidden="true">
                    <option value="">Select Year</option>
                    @foreach($year as $y)
                        @if ($y->year > 2023) 
                            <option value="{{$y->id}}">{{$y->year}}</option>
                        @endif
                    @endforeach
                </select>
            </div>
            <div class="col-md-9">
                <label for="Year" class="control-label require">Training</label>
                <select class="form-control select2" name="training" id="training" aria-hidden="true">
                </select>
            </div>
        </div>


        <div class="row" id="training_heading">
            <div class="col-md-12">
                <br>
                <h6> Training Title : <span id="trainingT">  </span></h6>
                <h6> Training Duration : <span id="duration">  </span></h6>
                <h6> Mode Of Training : <span id="crt_mode">  </span></h6>
            </div>	
        </div>
        
        <div class="row">
            <div class="col-12">
                <div class="table-responsive">
                    <table id="myTable" class="table table-bordered table-striped  dt-select newmytable">
                        <thead>
                            <tr>
                                <th>@lang('labels.general.sr_no')</th>
                                <th>Employee Code</th>
                                <th>Name</th>
                                <th>Designation</th>
                                <th>Email</th>                                
                                <th>Place of Posting</th>
                                <th>Total Assigned Courses</th>
                                <th>Total Completed Courses</th>
                                <th>Total Inprogress Courses</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('after-scripts')


<script>
    var APP_URL = {!! json_encode(url('/')) !!};
    var header = '';
    $("#training_heading").hide();
    $('select[name="training_year"]').on('change', function() {
        $("#training_heading").hide();
        var trainingYear = $(this).val();
        if(trainingYear == '' || trainingYear == 'undefine'){
            $('select[name="training"]').empty();
            $('#myTable').dataTable().fnClearTable();
            return false;
        }
        getTraining(trainingYear);
    }); 

    $(document).ready(function() {
        // Check Year Selected
        $('#training_year').on('select2:select', function (e) {
            var selectedValue = e.params.data.id;
            if (selectedValue === '0') {
                $('#training_year').val(['0']).trigger('change');
            } else {
                if ($('#training_year').val().includes('0')) {
                    $('#training_year').val([selectedValue]).trigger('change');
                }
            }
        });

		// Check Training Selected
        $('#training').on('select2:select', function (e) {
            var selectedValue = e.params.data.id;
            if (selectedValue === '0') {
                $('#training').val(['0']).trigger('change');
            } else {
                if ($('#training').val().includes('0')) {
                    $('#training').val([selectedValue]).trigger('change');
                }
            }
        });
    
        $("#training_year").select2({
            placeholder: "Select Year",
            closeOnSelect: true
        });

        $("#training").select2({
            placeholder: "Select Training",
            closeOnSelect: true
        });
            
    }); // END Document Ready

    // on change search data of training
    $(document).on("change",'#training', function(){
        $('#myTable').DataTable().clear();
        $('#myTable').DataTable().destroy();
        $("#training_heading").hide();
        $("#training_heading").show();
        $("#trainingT").text('');
        $("#duration").text('');
        $("#crt_mode").text('');
        var trainingT= $('#training option:selected').attr('datatitle');
        var duration= $('#training option:selected').attr('datadate');
        var crt_mode= $('#training option:selected').attr('datamode');
        $("#trainingT").append(trainingT);
        $("#duration").append(duration);
        $("#crt_mode").append(crt_mode);


        var trainingId = $('#training').val();
        var trainingYear = $('#training_year').val(); 
        let length = trainingId.length;

        getData(trainingId, trainingYear);

    }); // End on change search data of training


    function getTraining(trainingYear) {
        $.ajax({
            url: APP_URL +'/user/get-training/'+trainingYear,
            type: "GET",
            dataType: "json",
            success:function(data) {
                $('select[name="training"]').empty();
                $('#myTable').DataTable().clear();
                $('#myTable').DataTable().destroy();
                if(data.crtdetails.length > 0){
                    $("<option value='0' data='List of Training/Event Attendance'>Select Training Name</option>").appendTo('select[name="training"]');
                }
                $.each(data, function(stdkey1, stdValue1) {
                    $.each(stdValue1, function(key, val1) {
                        $('select[name="training"]').append('<option value="'+ val1.id +'" datatitle="'+ val1.datatitle +'" datadate="'+ val1.datadate +'" datamode="'+ val1.datamode +'">'+ val1.title +'</option>');
                        
                    });
                    
                });
            }
        });
    }

    function getData(trainingId, trainingYear) {
        if(trainingYear == '' ){
            alert("Please Select Year to Search Data!");
            return false;
        }

        //In case of blank training OR Remove training from dropdown
        if(trainingId == '' || trainingYear == '' || trainingId == 'undefine'){
            $('#myTable').DataTable().clear();
            $('#myTable').DataTable().destroy();
            $("#training_heading").hide();
            return false;
        }
     
        var columnsData = '';
        var columnsButton = '';
        columnsData = [
            {data: "DT_RowIndex", name: 'DT_RowIndex'},
            {data: "empcode", name: 'empcode'},
            {data: "fullname", name: 'fullname'},
            {data: "designation", name: 'designation'},
            {data: "email", name: 'email'},               
            {data: "place_of_posting", name: 'place_of_posting'},
            {data: "total", name: 'total'},
            {data: "completed", name: 'completed'},
            {data: "inprogress", name: 'iprogress'},
            ];

        columnsButton = [ 0, 1, 2, 3, 4, 5, 6, 7, 8];
    

        var table = $('#myTable').DataTable({
        "bDestroy":true,
            dom: 'l<"clear">Bfrtip',
                    processing: true,
                    serverSide: false,
                    iDisplayLength: 50,  
                    lengthMenu: [[50,100,500, -1], [50,100,500, "All"]],
                    retrieve: true,

                ajax: {
                        url: APP_URL +'/user/courses-status-ajax/'+trainingId+'/'+trainingYear,
                        type: 'GET',
                        data: function (d) {

                        }
                    },

                columns: columnsData,
                buttons: [{
                    extend: 'excel',
                    exportOptions: {
                        columns: columnsButton
                    }
                },
                {
                    extend: 'csv',
                    exportOptions: {
                        columns: columnsButton
                    }
                },
                {
                    extend: 'pdf',
                    exportOptions: {
                        columns: columnsButton,
                    }
                },
                {
                    extend: 'print',
                    exportOptions: {
                    columns: columnsButton
                    }
                },      
                'colvis'
            ],
        });
        
    }
</script>

@endpush