@extends('backend.layouts.app')
@section('title','State Rangewise Details'.' | '.app_name())
@section('content')
<style type="text/css">
	div.dataTables_wrapper div.dataTables_processing {
  top: 50%;
  color: blue !important;
  font-size: xx-large !important;
  opacity: 1 !important;
  text-decoration: none;
}
.dataTables_wrapper{
	min-height:400px;
}

</style>
<link rel="stylesheet" href="//code.jquery.com/ui/1.13.0/themes/base/jquery-ui.css">
  <link rel="stylesheet" href="/resources/demos/style.css">
  <script src="https://code.jquery.com/jquery-3.6.0.js"></script>
  <script src="https://code.jquery.com/ui/1.13.0/jquery-ui.js"></script>
  <script>
  $( function() {
    var dateFormat = "mm/dd/yy",
      from = $( "#from" )
        .datepicker({
          maxDate: 0,
          defaultDate: "-1w",
          changeMonth: true,
          numberOfMonths: 1
        })
        .on( "change", function() {
          to.datepicker( "option", "minDate", getDate( this ) );
        }),
      to = $( "#to" ).datepicker({
		  maxDate: 0,
        defaultDate: "+1w",
        changeMonth: true,
        numberOfMonths: 1
      })
      .on( "change", function() {
        from.datepicker( "option", "maxDate", getDate( this ) );
      });
 
    function getDate( element ) {
      var date;
      try {
        date = $.datepicker.parseDate( dateFormat, element.value );
      } catch( error ) {
        date = null;
      }
 
      return date;
    }
  } );
  </script>
    <div class="card">
        <div class="card-header">
		
		
		
		
		 <div class="row">
                    <div class="col-md-7">


                        <h3 class="page-title d-inline">State Rangewise Details</h3>
                    </div> 
	
     
        <!--    <div class="col-md-2"> 
              @csrf
                     <input type="text" class="form-control" id="from" name="from" placeholder="from">
            </div>
            <div class="col-md-2"> 
          
            <input type="text" class="form-control" id="to" name="to" placeholder="To">  
            </div>
            
            <div class="col-md-1"> 
            <button type="button" class="btn btn-danger toptenperformer" action="javascript:void(0);" id="toptenperformer">Go</button>  
        </div> -->
	       
		</div>
		
		
		
		
		
		
		
		
		
		
		
		
		
           
			
			
			
			
			
			
			
		</div>

		
        <div class="card-body">
            <div class="row"> 
                <div class="col-12">
                    <?php
                    date_default_timezone_set('Asia/Kolkata');
					$today =  date('d/m/Y');
                    ?>
                    <div class="table-responsive">
                        
                        <table id="myTable" class="table table-bordered table-striped  dt-select newmytable">
                            <thead>
                            	<tr><th colspan="10" class="text-center"> State Rangewise Details <span id="stdate"></span> to <span id="enddate"></span>) </th></tr>
                            <tr>
								<th>State Name</th>
								<th>Active Users</th>
                                <th>=1(NOS)</th>
                                <th>2-5(NOS)</th>
                                <th>6-9(NOS) </th>
                                <th>>9(NOS) </th>                               
                            </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
					</div>
                </div>
            </div>
        </div>
    </div>
<!-- The Modal -->
<div class="modal" id="myModal">
	<div class="modal-dialog">
	  <div class="modal-content">
	  
		<!-- Modal Header -->
		<div class="modal-header">
		  <h4 class="modal-title">COURSE COMPLETED</h4>
		  <button type="button" class="close" data-dismiss="modal">&times;</button>
		</div>
		
		<!-- Modal body -->
		<div class="modal-body">
		  
		</div>
		
		<!-- Modal footer -->
		<div class="modal-footer">
		  <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
		</div>
		
	  </div>
	</div>
</div>
@endsection

@push('after-scripts')
	<script>
        $(document).ready(function () {
        	
			var d = new Date();
				var month = d.getMonth()+1;
				var day = d.getDate();
				var year = d.getFullYear();
				const date = day+"/"+month+"/"+year;

				var route = '{{route('admin.state-rangewise-details-list')}}';
				yearId = $("#yearFromDb").val();
				
                $('#myTable').DataTable().destroy();
				$('#myTable').DataTable({

					processing: true,
					serverSide: true,
					iDisplayLength: 10,
					retrieve: true,
					dom: 'lfBrtip<"actions">',
					buttons: [
						{
							extend: 'excel',
							title: 'Top 10 Performers of Vidyakosh (As on '+date+')',
							exportOptions: {
								columns: [0, 1, 2, 3, 4, 5, 6, 7, 8, 9 ]

							}
						},
						{
							extend: 'pdf',
							title: 'Top 10 Performers of Vidyakosh (As on '+date+')',
							exportOptions: {
								columns: [0, 1, 2, 3, 4, 5, 6, 7, 8, 9 ]
							},
							customize: function(doc) {
						     	doc.defaultStyle.alignment = 'center';
						     	doc.styles.tableHeader.alignment = 'center';
						    },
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
					
					
						
						
						{data: "state_name", name: 'state_name'},
						{data: "activeusers", name:'activeusers'},
						{data: "compone", name: 'compone'},
						{data: "bettwofive", name: 'bettwofive'},
                        {data: "betsixandnine", name: 'betsixandnine'},
						{data: "grtnine", name: 'grtnine'}
						
					],
					@if(request('show_deleted') != 1)
					columnDefs: [
						{"width": "5%", "targets": 0},
						{"className": "text-center", "targets": [0]}
					],
					@endif
					
					createdRow: function (row, data, dataIndex) {
						$(row).attr('data-entry-id', data.id);
						
					
					},
					
					language:{
						url : "//cdn.datatables.net/plug-ins/9dcbecd42ad/i18n/{{$locale_full_name}}.json",
						buttons :{
							colvis : '{{trans("datatable.colvis")}}',
							pdf : '{{trans("datatable.pdf")}}',
							csv : '{{trans("datatable.csv")}}',
						}
					}
				
				});
			
			var yearId = '';
			$("#yearFromDb").on("change", function(){
				yearId = $(this).val();

				var route = '{{route('admin.trainings.top-ten-performers')}}';
				
                $('#myTable').DataTable().destroy();
				$('#myTable').DataTable({
					processing: true,
					serverSide: true,
					iDisplayLength: 10,
					retrieve: true,
					dom: 'lfBrtip<"actions">',
					buttons: [
						{
							extend: 'excel',
							title: 'State Rangewise Detaisl',
							exportOptions: {
								columns: [0, 1, 2, 3, 4, 5, 6, 7, 8, 9 ]

							},
							customize: function(doc) {
						     	doc.defaultStyle.alignment = 'center';
						     	doc.styles.tableHeader.alignment = 'center';
						    },

						},
						{
							extend: 'pdf',
							title: 'State Rangewise Detaisl',
							exportOptions: {
								columns: [0, 1, 2, 3, 4, 5, 6, 7, 8, 9 ]
							},
							customize: function(doc) {
						     	doc.defaultStyle.alignment = 'center';
						     	doc.styles.tableHeader.alignment = 'center';
						    },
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
						
					{data: "state_name", name: 'state_name'},
						{data: "activeusers", name:'activeusers'},
						{data: "compone", name: 'compone'},
						{data: "bettwofive", name: 'bettwofive'},
                        {data: "betsixandnine", name: 'betsixandnine'},
						{data: "grtnine", name: 'grtnine'}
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
						
					
					},
					
					language:{
						url : "//cdn.datatables.net/plug-ins/9dcbecd42ad/i18n/{{$locale_full_name}}.json",
						buttons :{
							colvis : '{{trans("datatable.colvis")}}',
							pdf : '{{trans("datatable.pdf")}}',
							csv : '{{trans("datatable.csv")}}',
						}
					}
                
				});
			});

			oncourse_count_click = function(element) {
				var user_id = $(element).attr('data-element');
				var years = $(element).attr('data-element2');
				var track_id = $(element).attr('data-element3');
				
				$.ajax({
					url: 'top-ten/course-ajax/'+user_id+'/'+years+'/'+track_id,
					type: "GET",
					dataType: "json",
					before_send: function (){
						$('.modal-body').html('Please wait...');
					},
					success:function(data) {
						var table = $('<table class="table table-bordered table-striped " />');
						table.append( '<tr><th>S.No</th><th>Course Name</th></tr>' );
						var i = 1;
						$.each( data, function( key, value ) {
							table.append( '<tr><td>' + i + '</td><td>' + value['title'] + '</td></tr>' );
							i++;
						});
						$('.modal-body').html(table);
					}
				});
	        }	
        });

</script>
<script>
	(function($) {
  function compareDates(startDate, endDate, format) {
    var temp, dateStart, dateEnd;
    try {
      dateStart = $.datepicker.parseDate(format, startDate);
      dateEnd = $.datepicker.parseDate(format, endDate);
      if (dateEnd < dateStart) {
        temp = startDate;
        startDate = endDate;
        endDate = temp;
      }
    } catch (ex) {}
    return { start: startDate, end: endDate };
  }

  $.fn.dateRangePicker = function (options) {
    options = $.extend({
      "changeMonth": false,
      "changeYear": false,
      "numberOfMonths": 2,
      "rangeSeparator": " - ",
			"useHiddenAltFields": false
    }, options || {});

		var myDateRangeTarget = $(this);
    var onSelect = options.onSelect || $.noop;
    var onClose = options.onClose || $.noop;
    var beforeShow = options.beforeShow || $.noop;
    var beforeShowDay = options.beforeShowDay;
    var lastDateRange;

    function storePreviousDateRange(dateText, dateFormat) {
      var start, end;
      dateText = dateText.split(options.rangeSeparator);
      if (dateText.length > 0) {
        start = $.datepicker.parseDate(dateFormat, dateText[0]);
        if (dateText.length > 1) {
          end = $.datepicker.parseDate(dateFormat, dateText[1]);
        }
        lastDateRange = {start: start, end: end};
      } else {
        lastDateRange = none;
      }
    }
		
    options.beforeShow = function(input, inst) {
      var dateFormat = myDateRangeTarget.datepicker("option", "dateFormat");
      storePreviousDateRange($(input).val(), dateFormat);
      beforeShow.apply(myDateRangeTarget, arguments);
    };
		
    options.beforeShowDay = function(date) {
      var out = [true, ""], extraOut;
      if (lastDateRange && lastDateRange.start <= date) {
        if (lastDateRange.end && date <= lastDateRange.end) {
          out[1] = "ui-datepicker-range";
        }
      }

      if (beforeShowDay) {
        extraOut = beforeShowDay.apply(myDateRangeTarget, arguments);
        out[0] = out[0] && extraOut[0];
        out[1] = out[1] + " " + extraOut[1];
        out[2] = extraOut[2];
      }
      return out;
    };

    options.onSelect = function(dateText, inst) {
      var textStart;
      if (!inst.rangeStart) {
        inst.inline = true;
        inst.rangeStart = dateText;
      } else {
        inst.inline = false;
        textStart = inst.rangeStart;
        if (textStart !== dateText) {
		
          var dateFormat = myDateRangeTarget.datepicker("option", "dateFormat");
          var dateRange = compareDates(textStart, dateText, dateFormat);
          myDateRangeTarget.val(dateRange.start + options.rangeSeparator + dateRange.end);
          inst.rangeStart = null;
					if (options.useHiddenAltFields){
						var myToField = myDateRangeTarget.attr("data-to-field");
						var myFromField = myDateRangeTarget.attr("data-from-field");
						$("#"+myFromField).val(dateRange.start);
						$("#"+myToField).val(dateRange.end);
					}
        }
      }
      onSelect.apply(myDateRangeTarget, arguments);
    };

    options.onClose = function(dateText, inst) {
      inst.rangeStart = null;
      inst.inline = false;
      onClose.apply(myDateRangeTarget, arguments);
    };

    return this.each(function() {
      if (myDateRangeTarget.is("input")) {
        myDateRangeTarget.datepicker(options);
      }
			myDateRangeTarget.wrap("<div class=\"dateRangeWrapper\"></div>");
    });
  };
}(jQuery));

$(document).ready(function(){
	$("#txtDateRange").dateRangePicker({
		showOn: "focus",
		rangeSeparator: " to ",
		dateFormat: "yy-mm-dd",
		useHiddenAltFields: true,
		constrainInput: true,
		maxDate: 0,
		
		
		
	});
});


</script>

<script>

// $(".toptenperformer").click(function(){

// 	var startdate=jQuery('#txtDateFrom').val();	
// 	var enddate=jQuery('#txtDateTo').val();
// 	if(startdate=='' && enddate==''){
// 		startdate=enddate='2021-12-20';
// 	}
// 	alert(startdate);
// 	alert(enddate);


//   });

	</script>

		<script>
    
	$(".toptenperformer").click(function(){
		
		var d = new Date();
				var month = d.getMonth()+1;
				var day = d.getDate();
				var year = d.getFullYear();
			
			var startdate=jQuery('#from').val();	
			var enddate=jQuery('#to').val();
			
			
			if(startdate=='' && enddate==''){
			alert("select start Date and end date");
			return false;
		}

			var route = '{{route('admin.state-rangewise-details-list')}}';
				yearId = $("#yearFromDb").val();
				const date = day+"/"+month+"/"+year;
                $('#myTable').DataTable().destroy();
				$('#myTable').DataTable({

					processing: true,
					serverSide: true,
					iDisplayLength: 10,
					retrieve: true,
					dom: 'lfBrtip<"actions">',
					buttons: [
						{
							extend: 'excel',
							title: 'State Rangewise Detaisl',
							exportOptions: {
								columns: [0, 1, 2, 3, 4, 5, 6, 7, 8, 9 ]

							}
						},
						{
							extend: 'pdf',
							title: 'State Rangewise Detaisl',
							exportOptions: {
								columns: [0, 1, 2, 3, 4, 5, 6, 7, 8, 9 ]
							},
							customize: function(doc) {
						     	doc.defaultStyle.alignment = 'center';
						     	doc.styles.tableHeader.alignment = 'center';
						    },
						},
						'colvis'
					],
                    "ajax":{
                        "url": route,
                        "dataType": "json",
                        "type": "POST",
                        "data":{ year_id:yearId,startdate:startdate,enddate:enddate,_token:"{{csrf_token()}}" }
                    },
					
					"columns": [
						
					{data: "state_name", name: 'state_name'},
						{data: "activeusers", name:'activeusers'},
						{data: "compone", name: 'compone'},
						{data: "bettwofive", name: 'bettwofive'},
                        {data: "betsixandnine", name: 'betsixandnine'},
						{data: "grtnine", name: 'grtnine'}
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
						
					
					},
					
					language:{
						url : "//cdn.datatables.net/plug-ins/9dcbecd42ad/i18n/{{$locale_full_name}}.json",
						buttons :{
							colvis : '{{trans("datatable.colvis")}}',
							pdf : '{{trans("datatable.pdf")}}',
							csv : '{{trans("datatable.csv")}}',
						}
					}
                
				});
		   
			 // Add event listener for opening and closing details
			 //=====================================================================================
			 $('.hqnichecourseexample12 tbody').off().on('click', 'td.details-control', function () {
				 var tr = $(this).closest('tr');
				 var row = table.row(tr);
				 var val=$(this).attr("data_id");
	 
				 if (row.child.isShown()) {
					 // This row is already open - close it
					 row.child.hide();
					 tr.removeClass('shown');
				 } else {
	 
			 formatnicheareafilterhqcourse(row.child, val,functionalid,divisionid,stateid,designationid,userid,startdate);
					 tr.addClass('shown');
				 }
			 });
			 
			 $(".hqtotalnicheareacourse").modal('show');
			 //==========================================================================
			 function formatnicheareafilterhqcourse(callback,valued,functionalid,divisionid,stateid,designationid,userid,startdate) {
			   
				 
					 
			 var APP_URL = {!! json_encode(url('/')) !!};
			 var url_route = APP_URL+"/user/get-dashboard-niche-courses-hquser";
			 $.ajax({
			   url:url_route,
			   dataType: "json",
			   type: "POST",
						 data:{ track_id:track_id,functionalrole_id:functionalid,division_id:divisionid,state_id:stateid,designation_id:designationid,user_id:userid,id:valued,startdate:startdate,_token:"{{csrf_token()}}" },
			   complete: function (response) {
				 var data = JSON.parse(response.responseText);
				 var thead = '',  tbody = '';
				   //for (var key in data[0]) {
					thead += '<tr><th>S.No.</th><th>Name</th><th>Designation</th><th>State</th><th>Division / State Centre / District </th><tr>';
				   //}
				   if(data.recordsTotal>0){
				   $.each(data.data, function (i, d) {
					tbody += '<tr><td>' + d.sno + '</td><td>' + d.fullname + '</td><td>' + d.designation + '</td><td>' + d.office_name + '</td><td>' + d.division + '</td></tr>';
					 
				   });
				   }else{
					 tbody += '<tr><td colspan="6" style="text-align:center;">No Record Found</td></tr>';
				   } 
				 callback($('<table class="table table-hover table-bordered table-striped no-footer dataTable table2">' + thead + tbody + '</table>')).show();  
			   },
			   error: function () {
				 $('#output').html('Bummer: there was an error!');
			   }
			 });
	 
	 
	 
					 }
		 });
	</script>
	

@endpush