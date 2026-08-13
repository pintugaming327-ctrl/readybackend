@extends('backend.layouts.app')
@section('title', __('labels.backend.notattended.title').' | '.app_name())
@section('content')

<style>
    
    .select2-container--default .select2-selection--multiple:before {
    content: ' ';
    display: block;
    position: absolute;
    border-color: #888 transparent transparent transparent;
    border-style: solid;
    border-width: 5px 4px 0 4px;
    height: 0;
    right: 6px;
    margin-left: -4px;
    margin-top: -2px;top: 50%;
    width: 0;cursor: pointer
}

.select2-container--open .select2-selection--multiple:before {
    content: ' ';
    display: block;
    position: absolute;
    border-color: transparent transparent #888 transparent;
    border-width: 0 4px 5px 4px;
    height: 0;
    right: 6px;
    margin-left: -4px;
    margin-top: -2px;top: 50%;
    width: 0;cursor: pointer
}
.select2-container {
    display: flow;
    width: 100% !important;
}
input.select2-search__field {
    width: 100% !important;
}
</style>
    <div class="card">
        <div class="card-header">
            <h3 class="page-title d-inline">@lang('labels.backend.notattended.title')</h3>
		</div>
         <div class="filterPanel f-box">
            {{-- <div class="row">
                <div class="col-md-6">
                <span class="design">
                    <input class="form-check-input designfunct" type="radio" name="designfunct"
                        id="showDes" value="1" checked style="margin-left: 1%!important;">
                    <label class="form-check-label" for="new"
                        style="margin-left: 5%!important;">
                        Designation Wise
                    </label>                    
                </span>
            </div>
            </div> --}}
                <div class="row"> 
                    
                    
                    <div class="col-md-6">
                        <div class="row" style="margin:0%; margin-bottom:2%"> 
                            <h6><b><u>Duration:</u></b></h6>
                            <div class="col-md-12">
                            </div>
                            <div class="col-md-0" style="margin-left: 2%;">
                                <label class="recontrol-label require"><b>From</b></label>
                            </div>
                            <div class="col-md-5">
                                <input class="form-control" id="from_date" name="from_date" type="date">
                            </div>
        
                            <div class="col-md-0">
                                <label class="recontrol-label require"><b>To</b></label>
                            </div>
                            <div class="col-md-5">
                                <input class="form-control" id="to_date" name="to_date" type="date">
                            </div>
                        </div>  

                    </div>     
                    <div class="col-md-3">
                        <label class="recontrol-label require"><b>State</b></label>
                    <select class="form-control selectpicker" name="state[]" id="state" multiple="multiple" title="Select State" data-live-search="true" data-actions-box="true">
                       @foreach($states as $st)
                       <option value="{{$st->id}}">{{$st->state}}</option>
                       @endforeach
                      </select>
                        </div>               
                  
					<div class="col-md-3">
                        <label class="recontrol-label require"><b>Track</b></label>
                         <select class="form-control selectpicker" name="track_id" id="track_id" title="Select Track" multiple="multiple" data-live-search="true" data-actions-box="true"> 
                            @foreach($trackList as $dval)                           
                            <option value="{{$dval->id}}">{{$dval->name}}</option>
                     
                            @endforeach
                        </select>   
                       
                    </div>
                    <div class="col-md-3 showDes">
                        <p><b>Designation</b><span class="recontrol-label require"></span></p>                
                        <select class="form-control selectpicker designationtab"  name="designation_id" title="Select Designation" id="designation_id" multiple="multiple" data-live-search="true" data-actions-box="true" >                            
                           
                           
                        </select>
                    </div>
					
					<div class="col-md-3">
                        <p><b>Cetegory</b><span class="recontrol-label require"></span></p>                
                      <select class="form-control selectpicker" name="category_id" id="category_id" title="Select Category" multiple="multiple" data-live-search="true" data-actions-box="true">
					  
                    </select>
                    </div>
					
                    <div class="col-md-6">
                        <p><b>Training</b><span class="recontrol-label require"></span></p>   
                        <select class="form-control selectpicker" name="training" id="training" title="Select Training" multiple="multiple" data-live-search="true" data-actions-box="true">
                         
                           
                        </select>
                    </div>
                   <div class="col-md-2">
                        <p style="padding-top:15px;"></p>   
                        <input type="button" name="b1" id="trainingfilter" value="Search" class="btn btn-success" >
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
                                <th>Employee Code</th>
                                <th>Name</th>                                
                                <th>Email</th>
                                <th>Mobile</th>
                                <th>Designation</th> 
                                <th>Superannuation Date</th>                               
                                <th>Place of Posting</th>
                                <th>State</th>
                                <th>Reporting Officer Emp Code</th>
                                <th>Reporting Officer Name</th>
                                <th>Reporting Officer Email</th>
                                <th>Training Attended in Last Six Month</th>
                                <th>Previous Training Attended/Nomination Approved</th>
                                <th>Status of Nomination in Upcoming/Ongoing Trainings</th>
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
     var APP_URL = {!! json_encode(url('/')) !!};
     document.addEventListener("DOMContentLoaded", function() {
        const today = new Date().toISOString().split('T')[0]; // Get the current date in YYYY-MM-DD format
        const toDateInput = document.getElementById('to_date');
        // toDateInput.value = today; // Set the default date value to today
        toDateInput.setAttribute('max', today); // Disable any date after today        

    });
    document.addEventListener("DOMContentLoaded", function() {
        const today = new Date().toISOString().split('T')[0];
    const toDateInput = document.getElementById('from_date');
        toDateInput.setAttribute('max', today); // Disable any date after today
    });

    $(document).ready(function() {
    // Get the current date
    var currentDate = new Date();
    // Get the current year
    var currentYear = currentDate.getFullYear();
    // Financial year starts from April 1st
    var financialYearStart = new Date(currentYear, 3, 1); // April 1st of the current year
    // If the current month is before April (January, February, March), use the previous year's financial start date
    if (currentDate.getMonth() < 3) {
        financialYearStart = new Date(currentYear - 1, 3, 1); // April 1st of the previous year
    }
    // Manually format the start date and current date as YYYY-MM-DD
    var startDate = financialYearStart.getFullYear() + '-' +
                    ('0' + (financialYearStart.getMonth() + 1)).slice(-2) + '-' + 
                    ('0' + financialYearStart.getDate()).slice(-2);

    var currentDateFormatted = currentDate.getFullYear() + '-' +
                               ('0' + (currentDate.getMonth() + 1)).slice(-2) + '-' + 
                               ('0' + currentDate.getDate()).slice(-2);     

    // Set the values in the date fields
    $('#from_date').val(startDate);
    $('#to_date').val(currentDateFormatted);
});



$(document).ready(function () {

        
        $("#training_data").hide();
        $("#training_heading").hide();
        var trainingTitle = '';
        var trainingId = '';

// on change search data of training
    $(document).on("click",'#trainingfilter', function(){
        var trainingId = $('#training').val();
        var trainingYear = $('#training_year').val(); 
        var track_id = $('#track_id').val();
		var category_id = $('#category_id').val();      
        var state_id = $('#state').val();  
        var designfunctid = $('#designation_id').val();
        // var designfunct = $('input[type="radio"]:checked').val();
        
		let length = trainingId.length;
        var all = '';
        all = $("#training option:selected").val();
        $('#training_heading').hide();
        $("#trainingT").text('');
        $("#duration").text('');
        $("#crt_mode").text('');
        $("#crt_for").text('');
        $("#crt_by").text('');
        if(length =='1' && all !='0'){
        var trainingT= $('#training option:selected').attr('crt_title');
        var duration= $('#training option:selected').attr('duration');
        var crt_mode= $('#training option:selected').attr('crt_mode');
        var crt_for= $('#training option:selected').attr('crt_for');
        var crt_by= $('#training option:selected').attr('crt_by');
        $("#trainingT").append(trainingT);
        $("#duration").append(duration);
        $("#crt_mode").append(crt_mode);
        $("#crt_for").text(crt_for);
        $("#crt_by").text(crt_by);
    }else{
        $('#training_heading').hide();
    }

    // if(designfunct == '1'){
    //     var designfunctid = $('#designation_id').val();
        
    // }else{        
    //     var designfunctid = $('#fn_role_id').val();
        
    // }
   
if(trainingYear == '' && trainingId == '' && track_id == '' && category_id == ''){
    alert("Please Select Designation, Year, Track, Category and Training Name to Search Data!");
    return false;
}
if(track_id == '' ){
    alert("Please Select Track to Search Data!");
    return false;
}
if(category_id == '' ){
    alert("Please Select Category to Search Data!");
    return false;
}
if(trainingYear == '' ){
    alert("Please Select Year to Search Data!");
    return false;
}
if(state_id == '' ){
	alert("Please Select State to Search Data!");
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
        var Heading ='';
        var mainText ='';
        var columnsData = '';
        var columnsButton = '';
       
        trainingTitle = $("#training option:selected").attr("data");
        mainText = 'List of Training/Event Attendees \n';
       
        if(all!= 0 && length == 1){  // single Training search
            var Heading = mainText + trainingTitle;
            $("#training_heading").show();
            columnsData = [
            {data: "DT_RowIndex", name: 'DT_RowIndex'},
            {data: "empcode", name: 'empcode'},
            {data: "fullname", name: 'fullname'},          
            {data: "email", name: 'email'}, 
            {data: "mobile", name: 'mobile'},      
            {data: "designation", name: 'designation'}, 
            {data: "superannuationdate", name: 'superannuationdate'},      
            {data: "place_of_posting", name: 'place_of_posting'},
            {data: "state", name: 'state'},
            {data: "reporting_off_code",name: 'reporting_off_code'},
            {data: "reporting_off_name",name: 'reporting_off_name'},
            {data: "reporting_off_email",name: 'reporting_off_email'},
            {data: "traininglastsixmonth",name: 'traininglastsixmonth'},
            {data: "attendent",name: 'attendent'},
            {data: "upcoming",name: 'upcoming'}
            ];
            columnsButton = [ 0, 1, 2, 3, 4, 5, 6,7,8,9,10,11,12,13,14  ];
      
        } else {  // multiple training selection
            var Heading = mainText;
            columnsData = [
                {data: "DT_RowIndex", name: 'DT_RowIndex'},
                {data: "empcode", name: 'empcode'},
                {data: "fullname", name: 'fullname'},                
                {data: "email", name: 'email'}, 
                {data: "mobile", name: 'mobile'},  
                {data: "designation", name: 'designation'},
                {data: "superannuationdate", name: 'superannuationdate'},               
                {data: "place_of_posting", name: 'place_of_posting'},
                {data: "state", name: 'state'},
                {data: "reporting_off_code",name: 'reporting_off_code'},
            {data: "reporting_off_name",name: 'reporting_off_name'},
            {data: "reporting_off_email",name: 'reporting_off_email'},
                {data: "traininglastsixmonth",name: 'traininglastsixmonth'},
                {data: "attendent",name: 'attendent'},
                {data: "upcoming",name: 'upcoming'}
                ];
                columnsButton = [ 0, 1, 2, 3, 4, 5, 6,7,8,9,10,11,12,13,14 ];
        }
   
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
                    iDisplayLength: 50,  
                    lengthMenu: [[50,100,500, -1], [50,100,500, "All"]],
                     searching: true,
                    filter: true,

              ajax: {
                 url: APP_URL +'/user/training-not-attended-list',
                 type: "POST",
                 data: {
                'crtid': trainingId,
				'track_id': track_id,
				'category_id': category_id,
                // 'designfunct': designfunct,
                'designfunctid': designfunctid,
                'state_id': state_id,
                '_token': "{{ csrf_token() }}"
            },
            //    data: function (d) {

            // }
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



<!-- Dated 1 December 2023 Show category on change of Track--->
 <script type="text/javascript">
//  $('select[name="designation_id"]').on('change', function() {
//         //  var training_from = $(this).val();
//          $('select[name="track_id"], select[name="training"], select[name="category_id"]').val('').trigger('change');
//          $("#track_id, #training, #category_id").selectpicker("refresh");
//          $('#myTable').DataTable().clear();
// 	    $('#myTable').DataTable().destroy();
        
//             $.ajax({
// 				url: APP_URL +'/user/all-track',
//                 type: "GET",
//                 success:function(data) {                    
//                     var $domainSelect = $('#track_id');
//                     $domainSelect.empty();
//                     $.each(data, function(k, v) {
                        
//                         $domainSelect.append('<option value="'+ v.id +'" data="'+ v.name +'">'+v.name +'</option>');
//                     });
//                     $domainSelect.selectpicker('refresh');
//                 }
//             });
         
//     });

$('input[type=date]').change(function () {
    $('select[name="track_id"], select[name="training"], select[name="category_id"]').val('').trigger('change');
    $("#track_id, #training, #category_id").selectpicker("refresh");
	
	$('#myTable').DataTable().clear();
	$('#myTable').DataTable().destroy();
    $("#training_heading").hide();
    $("#training_data").hide();
	});
    
 $('select[name="track_id"]').on('change', function() {       
        var track_id = $('#track_id').val();
        var training_to = $('#to_date').val();
        var training_from = $('#from_date').val();
        $('select[name="category_id"]').empty();
        $('select[name="training"]').empty();

        if(track_id !='') {
            $.ajax({
				url: APP_URL +'/user/all-designation/'+training_from+'/'+training_to,
                type: "GET",
                data:{'track_id':track_id},
                success:function(data) {
                    $('select[name="designation_id"]').empty();
                    $('select[name="category_id"]').empty();
                    $('select[name="training"]').empty();
                    var $domainSelect = $('#designation_id');
                    $domainSelect.empty();
                    $.each(data, function(k, v) {
                        $domainSelect.append('select[name="designation_id"]').append('<option value="'+ v.id +'" data="'+ v.designation +'">'+v.designation +'</option>');
                    });
                    $domainSelect.selectpicker('refresh');
                    $('select[name="training"]').selectpicker('refresh');
                }
            });
        } 
    });

    $('select[name="designation_id"]').on('change', function() {       
        var track_id = $('#track_id').val();
        var training_to = $('#to_date').val();
        var training_from = $('#from_date').val();
        $('select[name="category_id"]').empty();
        $('select[name="training"]').empty();

	  if(track_id !='') {
            $.ajax({
				url: APP_URL +'/user/all-category/'+training_from+'/'+training_to,
                type: "GET",
                data:{'track_id':track_id},
                success:function(data) {
                    $('select[name="category_id"]').empty();
                    $('select[name="training"]').empty();
                    var $domainSelect = $('#category_id');
                    $domainSelect.empty();
                    $.each(data, function(k, v) {
                        $domainSelect.append('select[name="category_id"]').append('<option value="'+ v.id +'" data="'+ v.name +'">'+v.name +'</option>');
                    });
                    $domainSelect.selectpicker('refresh');
                    $('select[name="training"]').selectpicker('refresh');
                }
            });
        }        
    });


    /*Dated 1 december 2023
	**Show training on change of category and other dropdown
	*/
	$('select[name="category_id"]').on('change', function() {
            var category_id = $('#category_id').val();		
		var training_to = $('#to_date').val();
        var training_from = $('#from_date').val(); 
        var trackid = $('#track_id').val();
        // var designfunct = $('input[type="radio"]:checked').val();
       
            $("#training_heading").hide();
            $("#training_data").hide();
            if(category_id == '' || category_id == 'undefine'){
                $('select[name="training"]').empty();
             return false;
             }
		 $('select[name="training"]').empty();
          if(category_id) {            
                $.ajax({
                    url: APP_URL +'/user/trainingallCategory/'+category_id+'/'+training_from+'/'+training_to+'/'+trackid,
                    type: "GET",
                    dataType: "json",
                    success:function(data) {
                     $('select[name="training"]').empty();
                     var $domainSelect = $('#training');
                     $domainSelect.empty();
                        $('#myTable').DataTable().clear();
                        $('#myTable').DataTable().destroy();                        
                        $.each(data, function(stdkey1, stdValue1) {
							$.each(stdValue1, function(key, val1) {
                            	$domainSelect.append('select[name="training"]').append('<option value="'+ val1.id +'" crt_title="'+ val1.crt_title +'" crt_mode="'+ val1.crt_mode +'" crt_for="'+ val1.crt_for +'" duration="'+ val1.duration +'">'+ val1.title +'</option>');
                            });
                            $domainSelect.selectpicker('refresh');
                        });

                    }
                });
            }else{
             $('select[name="training"]').empty();
            }
        });
    </script>
@endpush