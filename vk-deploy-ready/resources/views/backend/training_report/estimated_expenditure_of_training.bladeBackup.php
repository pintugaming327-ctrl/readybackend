@extends('backend.layouts.app')
@section('title', __('labels.backend.attended.title').' | '.app_name())
@section('content')
<style>
 .inner.show{
        max-height: 250px !important;
    }
</style>
    <div class="card">
        <div class="card-header">
            <h3 class="page-title d-inline">@lang('labels.backend.estimate_expenditure_training.title')</h3>
		</div>
         <div class="filterPanel f-box">
                <div class="row">
                    <div class="col-md-2">
                        <p>Year<span class="recontrol-label require"></span></p>                
                        <select class="form-control selectpicker"  name="training_year" data-toggle="dropdown" id="training_year" title="Select Year" multiple ata-live-search="true" data-actions-box="true">
                            <!-- <option value="0">All</option> -->
                            @foreach($year as $y)
                           
                            <option value="{{$y->id}}">{{$y->year}}</option>
                     
                            @endforeach
                        </select>
                    </div>
					<div class="col-md-2">
                        <p>Track<span class="recontrol-label require"></span></p>                
                        <select class="form-control selectpicker" name="track_id" data-toggle="dropdown" multiple="multiple" title="Select Track" id="track_id"  data-live-search="true" data-actions-box="true">
                        @foreach($track as $y)
                            <option value="{{$y->id}}">{{$y->name}}</option>
                        @endforeach
                    </select>
                    </div>
					
					
					
                    <div class="col-md-6">
                        <p>Training<span class="recontrol-label require"></span></p>   
                        <select class="form-control selectpicker" name="training" id="training" data-toggle="dropdown" multiple="multiple" title="Select Training" id="track_id"  data-live-search="true" data-actions-box="true">   
                        </select>
                    </div>
                   <div class="col-md-2">
                        <p style="padding-top:15px;"></p>   
                        <input type="button" name="b1" id="b1" value="Search" class="btn btn-success" >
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

            </div>

        <div class="card-body">
            <div class="row"> 
                <div class="col-12">
                  
                    <div class="table-responsive">
                    
        <table id="myTable" class="table table-bordered table-striped  dt-select newmytable">
                     <thead>
                            <tr id="training_data">
                                <th>@lang('labels.general.sr_no')</th>
                                <th>Training</th>
                                <th>Duratrion</th>
                                <th>Venue</th>
                                <th>Estimated Amount</th>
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



   $('select[name="training_year"]').on('change', function() {
            var trainingYear = $(this).val();
            if(trainingYear == '' || trainingYear == 'undefine'){
                $('select[name="training"]').empty();
             return false;
             }
			// $('select[name="track_id"]').val('').trigger('change');
			// $('select[name="training"]').empty();
			// $('select[name="category_id"]').empty();
        
			
        }); 
</script>
<script>
$(document).ready(function () {

    $('#training_year').on('changed.bs.select', function() {
        // Clear the track_id select picker
        $('#track_id').val('').selectpicker('refresh');

        // Also clear the training select picker if desired
        $('#training').val('').selectpicker('refresh');
    });

    $('select[name="training_year"]').on('change', function() {
	$('select[name="training"]').empty();
	$("#training").selectpicker("refresh");	
	
                // Reset the training dropdown if no tracks are selected
                $('#training_year').on('changed.bs.select', function() {
        if ($(this).val().length === 0) {
            $('#track_id').val('').selectpicker('refresh');
        }
    });

        // Reset the training dropdown if no tracks are selected
        $('#track_id').on('changed.bs.select', function() {
        if ($(this).val().length === 0) {
            $('#training').val('').selectpicker('refresh');
        }
    });
	$('#myTable').DataTable().clear();
	$('#myTable').DataTable().destroy();
    $("#training_heading").hide();
    $("#training_data").hide();
});
        $("#training_year").selectpicker("refresh");	
        $("#training").selectpicker("refresh");	
        // $('select[name="track_id"]').empty();
        // $("#track_id").selectpicker("refresh");
        $("#training_data").hide();
        $("#training_heading").hide();
        var trainingTitle = '';
        var trainingId = '';

// on click search data of training
        $(document).on("click",'#b1', function(){
        var trainingId = $('#training').val();
        var trainingYear = $('#training_year').val(); 
        var track_id = $('#track_id').val();
		var category_id = $('#category_id').val();
		let length = trainingId.length;
   
if(trainingYear == '' && trainingId == '' && track_id == '' ){
    alert("Please Select Year, Track, Training Name to Search Data!");
    return false;
}
if(track_id == '' ){
    alert("Please Select Track to Search Data!");
    return false;
}
// if(category_id == '' ){
//     alert("Please Select Category to Search Data!");
//     return false;
// }
if(trainingYear == '' ){
    alert("Please Select Year to Search Data!");
    return false;
}
if(trainingId == ''){
    alert("Please Select Training Name to Search Data!");
    return false;
}
//In case of blank training OR Remove training from dropdown
if(trainingId == '' || trainingYear == '' || trainingId == 'undefine'){
            $('#myTable').DataTable().clear();
            $('#myTable').DataTable().destroy();
            $("#training_data").hide();
            $("#training_heading").hide();
            return false;
        }

// In case of signle training selection show name and duration  
    $("#training_data").show();
      if(trainingId) {
        $.ajax({
            url: 'year-wise-training-name-ajax/'+trainingId,
            type: "GET",
            dataType: "json",
            success:function(data) {
                $.each(data, function(stdkey1, stdValue1) {
                    $.each(stdValue1, function(key, val1) {
                        $("#trainingT").text(val1.crt_title);
                        $("#duration").text(val1.duration);
                        $("#crt_mode").text(val1.crt_mode);
                        });
                   
                });

            }
        
        });
    }

        var Heading ='';
        var all = '';
        var mainText ='';
        var columnsData = '';
        var columnsButton = '';
       
        // trainingTitle = $("#training option:selected").attr("data");
        trainingTitle = "Estimated Expenditure for Training(s)";
        mainText = 'Estimated Expenditure for Training(s)';
        all = $("#training option:selected").val();

        if(all == 0 && length == 1){ // All Training search
            var Heading = mainText;
            $("#training_heading").hide();
               columnsData = [
                {data: "DT_RowIndex", name: 'DT_RowIndex'},
                {data: "title", name: 'title'},
                {data: "duration", name: 'duration'},
                {data: "vanue", name: 'vanue'},
                {data: "total", name: 'total'},,
                ];
                columnsButton = [ 0, 1, 2, 3, 4];
      
        }else if(all!= 0 && length == 1){  // single Training search
            var Heading = mainText + trainingTitle;
            $("#training_heading").show();
            columnsData = [
            {data: "DT_RowIndex", name: 'DT_RowIndex'},
                {data: "title", name: 'title'},
                {data: "duration", name: 'duration'},
                {data: "venue", name: 'venue'},
                {data: "total", name: 'total'},
            ];
            columnsButton = [ 0, 1, 2, 3, 4, ];
      
        } else {  // multiple training selection
            var Heading = mainText;
            $("#training_heading").hide();
            columnsData = [
                {data: "DT_RowIndex", name: 'DT_RowIndex'},
                {data: "title", name: 'title'},
                {data: "duration", name: 'duration'},
                {data: "venue", name: 'venue'},
                {data: "total", name: 'total'},
                
                ];
                columnsButton = [ 0, 1, 2, 3, 4,];
        }
   var url="{{route('admin.get.all.estimated.ajax',':training')}}"
            .replace(':training',trainingId);
        var table = $('#myTable').DataTable({
         "bDestroy":true,
             dom: 'l<"clear">Bfrtip',
                scrollY:460,
                    scroller:{
                        rowHeight:460,
                    },
                    scrollX:true,
                    fixedHeader:true,
                    scrollCollapse:true,
                    paging:true,
                    serverSide: false,
                    iDisplayLength: 10,
                     searching: true,
                    filter: true,

              ajax: {
                 url: url,
                 type: 'GET',
                },

        columns: columnsData,
        buttons: [{
                    extend: 'excel',
                    title: trainingTitle,
                    exportOptions: {
                    columns: columnsButton
                    }
                },
                {
                    extend: 'csv',
                    title: trainingTitle,
                    exportOptions: {
                    columns: columnsButton
                    }
                },
                {
                    extend: 'pdf',
                    title: Heading,
                    orientation: 'landscape',
                    exportOptions: {
                    columns: columnsButton,
                    },
                    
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

  });


// on change search data of training
    $(document).on("change",'#training', function(){
        var trainingId = $('#training').val();
        var trainingYear = $('#training_year').val(); 
        var track_id = $('#track_id').val();
		var category_id = $('#category_id').val();
		let length = trainingId.length;
   
if(trainingYear == '' && trainingId == '' && track_id == '' ){
    alert("Please Select Year, Track and Training Name to Search Data!");
    return false;
}
if(track_id == '' ){
    alert("Please Select Track to Search Data!");
    return false;
}
// if(category_id == '' ){
//     alert("Please Select Category to Search Data!");
//     return false;
// }
if(trainingYear == '' ){
    alert("Please Select Year to Search Data!");
    return false;
}

//In case of blank training OR Remove training from dropdown
if(trainingId == '' || trainingYear == '' || trainingId == 'undefine'){
            $('#myTable').DataTable().clear();
            $('#myTable').DataTable().destroy();
            $("#training_data").hide();
            $("#training_heading").hide();
            return false;
        }

// In case of signle training selection show name and duration  
   // $("#training_data").show();
      if(trainingId) {
        $("#training_data").show();
        $.ajax({
            url: 'year-wise-training-name-ajax/'+trainingId,
            type: "GET",
            dataType: "json",
            success:function(data) {
                $.each(data, function(stdkey1, stdValue1) {
                    $.each(stdValue1, function(key, val1) {
                        $("#trainingT").text(val1.crt_title);
                        $("#duration").text(val1.duration);
                        $("#crt_mode").text(val1.crt_mode);
                        });
                   
                });

            }
        
        });
    }

        var Heading ='';
        var all = '';
        var mainText ='';
        var columnsData = '';
        var columnsButton = '';
       
        // trainingTitle = $("#training option:selected").attr("data");
        trainingTitle = "Estimated Expenditure for Training(s)";
        mainText = 'Estimated Expenditure for Training(s)';
        all = $("#training option:selected").val();

        if(all == 0 && length == 1){ // All Training search
            var Heading = mainText;
            $("#training_heading").hide();
               columnsData = [
                {data: "DT_RowIndex", name: 'DT_RowIndex'},
                {data: "title", name: 'title'},
                {data: "duration", name: 'duration'},
                {data: "venue", name: 'venue'},
                {data: "total", name: 'total'},
                ];
                columnsButton = [ 0, 1, 2, 3, 4 ];
      
        }else if(all!= 0 && length == 1){  // single Training search
            var Heading = mainText + trainingTitle;
            $("#training_heading").show();
            columnsData = [
                {data: "DT_RowIndex", name: 'DT_RowIndex'},
                {data: "title", name: 'title'},
                {data: "duration", name: 'duration'},
                {data: "venue", name: 'venue'},
                {data: "total", name: 'total'},
            ];
            columnsButton = [ 0, 1, 2, 3, 4 ];
      
        } else {  // multiple training selection
            var Heading = mainText;
            $("#training_heading").hide();
            columnsData = [
                {data: "DT_RowIndex", name: 'DT_RowIndex'},
                {data: "title", name: 'title'},
                {data: "duration", name: 'duration'},
                {data: "venue", name: 'venue'},
                {data: "total", name: 'total'},
                ];
                columnsButton = [ 0, 1, 2, 3, 4 ];
        }
        var url="{{route('admin.get.all.estimated.ajax',':training')}}"
        .replace(':training',trainingId);
        var table = $('#myTable').DataTable({
         "bDestroy":true,
             dom: 'l<"clear">Bfrtip',
                scrollY:460,
                    scroller:{
                        rowHeight:460,
                    },
                    scrollX:true,
                    fixedHeader:true,
                    scrollCollapse:true,
                    paging:true,
                    serverSide: false,
                    iDisplayLength: 10,
                     searching: true,
                    filter: true,

              ajax: {
                 url: url,
                 type: 'GET',
                },

        columns: columnsData,
        buttons: [{
                    extend: 'excel',
                    title: trainingTitle,
                    exportOptions: {
                    columns: columnsButton
                    }
                },
                {
                    extend: 'csv',
                    title: trainingTitle,
                    exportOptions: {
                    columns: columnsButton
                    }
                },
                {
                    extend: 'pdf',
                    title: Heading,
                    orientation: 'landscape',
                    exportOptions: {
                    columns: columnsButton,
                    },
                    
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

  });
// End on change search data of training

});
</script>

<script>
$(document).ready(function(){
$("button").click(function(){
$("p").slideToggle();
});
});
</script> 


<!-- Dated 1 December 2023 Show category on change of Track--->
 <script type="text/javascript">

	$('select[name="track_id"]').on('change', function() {
            var track_id = $(this).val();
                var year=$('#training_year').val();
		var trainingYear = $('#training_year').val(); 
            $("#training_heading").hide();
            $("#training_data").hide();
            if(track_id == '' || track_id == 'undefine'){
                $('select[name="training"]').empty();
             return false;
             }
		 $('select[name="training"]').empty();
                

                var url = "{{ route('admin.get.training.by.track', ['track' => ':track', 'year' => ':year']) }}"
                .replace(':track', track_id)
                .replace(':year', year);
           
          if(track_id) {
                $.ajax({
                    url:url,
                    type: "GET",
                    dataType: "json",
                    success:function(data) {
              

                     $('select[name="training"]').empty();
                     var $training = $('#training');
                        $('#myTable').DataTable().clear();
                        $('#myTable').DataTable().destroy();
                        // $("<option value='0' data='List of Training/Event Attendance'>All Training</option>").appendTo('select[name="training"]');
                        $.each(data, function(stdkey1, stdValue1) {
							// $.each(stdValue1, function(key, val1) {
                            	$training.append('<option value="'+ stdValue1.id +'" data="'+ stdValue1.title +'">'+ stdValue1.title +'</option>');
                            // });
                          
                        });
                        $training.selectpicker('refresh');
                    }
                });
            }else{
            //  $('select[name="training"]').empty();
             $training.selectpicker('refresh');
            }
        });
    </script>
@endpush