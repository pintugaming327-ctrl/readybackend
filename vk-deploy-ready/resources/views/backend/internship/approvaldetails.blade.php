@extends('backend.layouts.app')
@section('title',' Digital India Internship'.' | '.app_name())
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
table.dataTable tbody > tr.selected > td > table thead tr,tr.selected > td > table tbody > tr {
	background-color: #B0BED9 !important;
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


                        <h3 class="page-title d-inline">Digital India Internship</h3>
                    </div> 
	
  
	       
		</div>

		</div>
    <div class="lsitbutton" style="margin: 10px;">
    <ul>
          <li tab="pending"><a class="pending" href="#pending">Approved Application (Merit List)</a></li>
	    
	    </ul>
	
  
        <div class="card-body">
        <div class="row" style="margin-bottom:15px">


            <div class="col-md-2">

            <select class="form-control select2 js-example-placeholder-single" id="ddprefname" required="" autocomplete="off" name="ddprefname" tabindex="-1" aria-hidden="true">
                                <option value="" selected>Select Name</option>
                                @foreach($prefname as $prefnamedata)
                                    <option class="traDet" value="{{$prefnamedata->pref_id}}" > {{$prefnamedata->pref_name}} </option>
                                @endforeach
                            </select>
            </div>

          

		</div>
            <div class="row">
                <div class="col-12">
                    <?php
                    date_default_timezone_set('Asia/Kolkata');
					$today =  date('d/m/Y');
                    ?>
                    <div class="table-responsive">
                  <!--	<input type="button" onclick="tableToExcel('myTable', 'W3C Example Table')" value="Export to Excel" class="float-right">  -->
                        <table id="myTable" class="table table-bordered table-striped  dt-select newmytable">
                            <thead>
                            	<tr><th colspan="13" class="text-center">Digital India Internship </th></tr>
                            <tr>
						
                               <th>Project Preference </th>
                               <th>Preference State</th>
                               <th>Name</th>
                                <th>Email</th>
                                <th>Mobile</th>
                                <th>ARN No.</th>
                                <th>State</th>
                                <th>District</th>
                                <th>Institute Details</th>
                                <th>Pursuing Year</th>
                                <th>Avg Marks</th>
                              

                            </thead>
                            <tbody></tbody>
                        </table>
					</div>

            <div class="table-responsive" id="approved2">
             </div>
             <div class="table-responsive" id="approved3">
             </div>
         
             <div class="table-responsive" id="pending">
             </div>
             <div class="table-responsive" id="allapplication">
             </div>


                </div>
            </div>
        </div>
    </div>
    </div>
<!-- The Modal -->

<div class="modal fade bd-example-modal-lg" id="viewpdf" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">View Attachment</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
      <iframe id="iframecode" width="100%" height="450" >
      <p>Your browser does not support iframes.</p>
     </iframe>
      </div>
      
    </div>
  </div>
</div>



<div class="modal fade bd-example-modal-lg sel-training" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLongTitle">View List</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body training-view-modal">
            <div class="container-fluid">
                       <p>Please confirm/reject  Internship list by clicking the button below</p>
                        <div class="row mb-2">
                            <div class="col-md-2 m-0 p-0"><b><label>Details of Interns  :</label></b></div>
                    </div>
                        <div class="row mb-2 viewTable">
                        </div>
                        <div class="row mb-2 apstatus">
                        </div>
                   </div>
            </div>
        </div>
    </div>
</div>



<div class="modal" id="myModal">
	<div class="modal-dialog">
	  <div class="modal-content" style="width: fit-content">
	  
		<!-- Modal Header -->
		<div class="modal-header">
		  <h4 class="modal-title">Reference Details</h4>
		  <button type="button" class="close" data-dismiss="modal">&times;</button>
		</div>
		
		<!-- Modal body -->
		<div class="modal-body1">
		  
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
				var route = '{{route('admin.internshipuserdetails_data')}}';
        $('#myTable').DataTable().destroy();
				$('#myTable').DataTable({
					processing: true,
					iDisplayLength: 10,
					retrieve: true,
					dom: 'lfBrtip<"actions">',
					lengthMenu: [[10,25,50,100, -1], [10,25,50,100, "All"]],
					buttons: [
					{
							extend: 'excel',
							title: 'Internship',
							exportOptions: {
								columns: [0, 1, 2, 3, 4, 5, 6, 7, 8,9,10 ]

							}
						},
						{
							extend: 'pdf',
							title: 'Internship',
							exportOptions: {
								columns: [0, 1, 2, 3, 4, 5, 6, 7 ]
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
                        "data":{_token:"{{csrf_token()}}" }
                    },
					
					"columns": [


             
                {data: "preference", name:'preference'},
                {data: "preference_state", name:'preference_state'},
                {data: "name", name:'name'},
                {data: "email", name: 'email'},
                {data: "mobile", name: 'mobile'},
                {data: "arn_no", name: 'arn_no'},
                {data: "state_title", name: 'state_title'},
                {data: "district_title", name: 'district_title'},
                {data: "institutedetails", name: 'institutedetails'},
                {data: "pursuing_year", name: 'pursuing_year'},
                {data: "avg_marks", name: 'avg_marks'},
              
          
       




					
					],
					columnDefs: [
						{"className": "p-0", "targets": [5]}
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


        $(document).on('change','.divhead',function(){
          debugger;
          var value = $(this).find('option:selected').val();
          $(this).closest('tr').find('.checkbox').attr('data_id2',value);
         
        });




        
        function divhead(id) {
          console.log('Hello');
        }

</script>
<script>
function checkdata(element) {
        if($('.checkbox:checked').length>0){
            $('.button_display').show();         
        }else{
            $('.button_display').hide();          

        }
}



$(document).ready(function () {

  
  
  var returnval= $('#returnval').val();
   if(returnval=='No'){
    swal("You have already approved the maximum number", "", "error");
   }
    $('.button_display').hide();
      


     
     



        $( function() {
    	$( ".lsitbutton" ).tabs({
      		collapsible: true
    	});
    	openParentTab();

  	});

    function openParentTab() {
  		locationHash = location.hash.substring( 1 );
		// Check if we have an location Hash
        

	  	if (locationHash) {
	    // Check if the location hash exsist.
	    var hash = jQuery('#'+locationHash);
      
			if (hash.length) {
		      	// Check of the location Hash is inside a tab.
		      	if (hash.closest(".tabContent").length) {
		        	// Grab the index number of the parent tab so we can activate it

		        	var tabNumber = hash.closest(".tabContent").index();

		        	jQuery(".tabs.fix").tabs({ active: tabNumber });
                  
		        	// Not need but this puts the focus on the selected hash
		        	hash.get(0).scrollIntoView();
		        	setTimeout(function() {
		          		hash.get(0).scrollIntoView();
		        	},0);
		      	}
		    }
	  	}
	}
   
    

   



         
});


function viewIframe(url)
{   
  

   $("#iframecode").attr("src",url);
      
}


		
</script>







<script type="text/javascript" src="https://unpkg.com/xlsx@0.15.1/dist/xlsx.full.min.js"></script>
	{{-- <script type="text/javascript">
var tableToExcel = (function() {
  var uri = 'data:application/vnd.ms-excel;base64,'
    , template = '<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel" xmlns="http://www.w3.org/TR/REC-html40"><head><!--[if gte mso 9]><xml><x:ExcelWorkbook><x:ExcelWorksheets><x:ExcelWorksheet><x:Name>{worksheet}</x:Name><x:WorksheetOptions><x:DisplayGridlines/></x:WorksheetOptions></x:ExcelWorksheet></x:ExcelWorksheets></x:ExcelWorkbook></xml><![endif]--></head><body><table>{table}</table></body></html>'
    , base64 = function(s) { return window.btoa(unescape(encodeURIComponent(s))) }
    , format = function(s, c) { return s.replace(/{(\w+)}/g, function(m, p) { return c[p]; }) }
  return function(table, name) {
    if (!table.nodeType) table = document.getElementById(table)
    var ctx = {worksheet: name || 'Worksheet', table: table.innerHTML}
    window.location.href = uri + base64(format(template, ctx))
  }
})()
</script> --}}
<script>
  $("#ddprefname").change(function(){
    
    var prefid=$('#ddprefname').val();
		var route = '{{route('admin.internshipuserdetails_data')}}';
        $('#myTable').DataTable().destroy();
				$('#myTable').DataTable({
					processing: true,
					iDisplayLength: 10,
					retrieve: true,
					dom: 'lfBrtip<"actions">',
					lengthMenu: [[10,25,50,100, -1], [10,25,50,100, "All"]],
					buttons: [
					{
							extend: 'excel',
							title: 'Internship',
							exportOptions: {
								columns: [0, 1, 2, 3, 4, 5, 6, 7, 8,9,10 ]

							}
						},
						{
							extend: 'pdf',
							title: 'Internship',
							exportOptions: {
								columns: [0, 1, 2, 3, 4, 5, 6, 7 ]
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
                        "data":{prefid:prefid,_token:"{{csrf_token()}}" }
                    },

					"columns": [



                {data: "preference", name:'preference'},
                {data: "preference_state", name:'preference_state'},
                {data: "name", name:'name'},
                {data: "email", name: 'email'},
                {data: "mobile", name: 'mobile'},
                {data: "arn_no", name: 'arn_no'},
                {data: "state_title", name: 'state_title'},
                {data: "district_title", name: 'district_title'},
                {data: "institutedetails", name: 'institutedetails'},
                {data: "pursuing_year", name: 'pursuing_year'},
                 {data: "avg_marks", name: 'avg_marks'},

					],
					columnDefs: [
						{"className": "p-0", "targets": [5]}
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
</script>






@endpush
