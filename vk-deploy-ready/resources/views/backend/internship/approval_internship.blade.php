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
          <li tab="pending"><a class="pending" href="#pending">All Application</a></li>
	    	<!-- <li tab="approved2"><a class="approved2" href="#approved2">Accepted Application</a></li> -->
	    	<!-- <li tab="approved3"><a class="approved3" href="#approved3">Rejected Application</a></li> -->
			<!-- <li tab="approved3"><a class="approved3" href="#approved3">Confirmed interns</a></li> -->
	   
	    </ul>
      <div class="row"> 
      <div class="col-lg-2"></div>
        <div class="col-lg-8 py-2 ">
        <p style="text-align: center;font-weight:700">Following is the details of the interns selected for your State/Division as per your chosen project area.</p>  
      
     </div></div>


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
                            	<tr><th colspan="13" class="text-center">Digital India Internship </th></tr>
                            <tr>
								
                               <th>Name</th>
                                 <th>Email</th>
                                <th>Mobile</th>
                                <th>ARN No.</th>
                                <th>Project Preference</th>
                                <th>Preference State</th>
                                <th>State</th>
                                <th>District</th>
                                <th>Institute Details</th>
                                <th>Pursuing Year</th>

                                <th>Institute Details </th>
                                <th>References</th> 
                                <th>Status </th>           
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
                <h5 class="modal-title" id="exampleModalLongTitle">Interns List</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body training-view-modal">
            <div class="container-fluid">
                       <p>You can accept application by clicking the button below</p>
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
        var route = '{{route('admin.internship_request_approval-list')}}';
				yearId = $("#yearFromDb").val();
				
        $('#myTable').DataTable().destroy();
				$('#myTable').DataTable({

				
					
					iDisplayLength: 10,
					retrieve: true,
					dom: 'lfBrtip<"actions">',
					buttons: [
					
					{
							extend: 'excel',
							title: 'Internship',
							exportOptions: {
								columns: [0, 1, 2, 3, 4, 5, 6, 7, 8 ]

							}
						},
						{
							extend: 'pdf',
							title: 'Internship',
							exportOptions: {
								columns: [0, 1, 2, 3, 4, 5, 6 ]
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

            
                {data: "name", name:'name'},
                {data: "email", name: 'email'},
                {data: "mobile", name: 'mobile'},
                {data: "arn_no", name: 'arn_no'},
				{data: "preference", name: 'preference'},
				{data: "preference_state", name: 'preference_state'},
                {data: "state_title", name: 'state_title'},
                {data: "district_title", name: 'district_title'},
                {data: "institutedetails", name: 'institutedetails'},
                {data: "pursuing_year", name: 'pursuing_year'},
                {data: "viewinmodal", name: 'compone'},
                {data: "viewreference", name: 'viewreference'},
				{data: "status", name: 'status'},




					
					],
					columnDefs: [
						{"className": "p-0", "targets": [9]}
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
<script>


$(document).ready(function () {

  
  
  var returnval= $('#returnval').val();
   if(returnval=='No'){
    swal("","You have already approved the maximum number",  "warning");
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
    $('.pending').click(function(){
      
        filterTable('pending','');
    });
   
    $('.approved2').click(function(){
      debugger;
        filterTable('approved2','1');
    });
    $('.approved3').click(function(){
        filterTable('approved3','3');
    });
 
    

    function filterTable(approvedbtn,approvedval){
    debugger;
    if(approvedval=='1'){
        $("#select").html('Sr No.');
      }
    var route = '{{route('admin.internship_request_approval-list')}}';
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
							title: 'Internship',
							exportOptions: {
								columns: [0, 1, 2, 3, 4, 5, 6, 7, 8 ]

							}
						},
						{
							extend: 'pdf',
							title: 'Internship',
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
                        "data":{ approvedval:approvedval,_token:"{{csrf_token()}}" }
                    },
					
					"columns": [


                {data: "crt_checkbox", name: 'crt_checkbox'},
		
                {data: "preference", name:'preference', id:'preference'},
                {data: "preference_state", name:'preference_state'},
                {data: "name", name:'name'},
                {data: "email", name: 'email'},
                {data: "mobile", name: 'mobile'},
                {data: "arn_no", name: 'arn_no'},

                {data: "preference", name: 'preference'},
				      {data: "preference_state", name: 'preference_state'},

                {data: "state_title", name: 'state_title'},
                {data: "district_title", name: 'district_title'},
                {data: "institutedetails", name: 'institutedetails'},
                {data: "pursuing_year", name: 'pursuing_year'},
                {data: "viewinmodal", name: 'compone'},
                {data: "viewreference", name: 'viewreference'},




					
					],
					columnDefs: [
						{"className": "p-0", "targets": [12]}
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
    }



         
});


function viewIframe(url)
{   
  

   $("#iframecode").attr("src",url);
      
}


		
</script>



<script>

function checkdata(element) {
debugger;
   var id=element.getAttribute("data_id2");
   var maxinterns=element.getAttribute("data_id5");
   var approvedinterns=element.getAttribute("data_id6");
   var remaininterns=maxinterns-approvedinterns;
   
    if($('.checkbox:checked').length >remaininterns){
      swal({
                       
                        title: "",
                        text: "You can accept maximum "  + maxinterns + " intern(s). You have already accepted " + approvedinterns + " intern(s). ",
                       // footer: "You have already approved " + approvedinterns + " interns "
                    });
      $("#checkbox"+id).prop('checked', false); 
      return false;

        }


        if($('.checkbox:checked').length>0){
            $('.button_display').show();         
        }else{
            $('.button_display').hide();          

        }
}


$(document).ready(function () {
  
  var returnval= $('#returnval').val();
   if(returnval=='No'){
    swal("","You have already approved the maximum number",  "warning");
   }
    $('.button_display').hide();
      
$('.viewSelected').on('click',function(){
  debugger;
  
            var stat= $(this).attr('stat');
        if(stat==1){
            $('.apstatus').html('<button  class="btn btn-success approve" onclick="allapproved()" data-id="">Accept Applicant</button>');
        }else{
            $('.apstatus').html('<button class="btn btn-danger reject" onclick="allreject()" data-id="">Reject Request</button>');
        }  
       var detHtml = "";
        detHtml += '<table class="table table-bordered table-striped">'+
                    '<thead>'+
                    ' <td>ARN No.</td>'+
                        '<td>Name</td>'+
                        '<td>Email</td>'+
                        '<td>Mobile</td>'+
                        ' <td>State</td>'+
                        ' <td>District</td>'+
                        ' <td>Project Preference</td>'+ 
                      
                      
                    '</thead>';
                    detHtml+='<tbody>';
                   // var checkboxes = document.getElementsByName('crtid[]');
                    var checkboxtr = $('input[name="crtid[]"]').parents("tr");
                    
                    var val = "";
                    var countCheck=0;
                    $.each(checkboxtr, function (index, value) {
                            var userid=value.children[0].children[0].attributes.data_id2.value;
                        if(value.children[0].children[0].checked){
                          
                        detHtml += '<tr>'+
                        '<td>'+
                                        value.children[6].innerText+
                                        '</td>'+
                                        '<td>'+
                                        value.children[3].innerText+
                                        '</td>'+ '<td>'+
                                        value.children[4].innerText+
                                        '</td>'+
                                        '<td>'+
                                        value.children[5].innerText+
                                        '</td>'+
                                       
                                      
                                        '<td>'+
                                        value.children[7].innerText+
                                        '</td>'+
                                        '<td>'+
                                        value.children[8].innerText+
                                        '</td>'+
                                        
                                        '<td>'+
                                        value.children[1].innerText+
                                        '</td>'+
                                    
                                     
                                       
                                       
                                     
                                    '</tr>';


                                    
                                    countCheck++;
                        
                      }
                    });
             

                    detHtml+='</tbody>';
                    detHtml +='</table>';
                    if(countCheck>0){
                       $('.apstatus').show();
                    }else{
                        $('.apstatus').hide();

                    }
                    $('.viewTable').html(detHtml);
                    $(".sel-training").modal('show');
              
    });

    });


    function allapproved(){
      debugger;
      var checkboxes = document.getElementsByName('crtid[]');
     
      var val = "";
      for (var i=0, n=checkboxes.length;i<n;i++) 
      {
          if (checkboxes[i].checked) 
          {
              val += ","+checkboxes[i].value + "-" + checkboxes[i].attributes.data_id2.value  + "-" + checkboxes[i].attributes.data_id3.value  + "-" + checkboxes[i].attributes.data_id4.value ;
            
          }
      }
      
      val = val.substring(1);

     
     
      $.ajax({
              url:"{{ route('admin.approvedbydivhead') }}",

             
               data: {
                   val: val,
                    _token: '{{ csrf_token() }}'
                },

              type: "POST",
              dataType: "json",
              success:function(data) { 

                  if(data == 3){
                  swal("","You have already approved the maximum number",  "warning");
                  location.reload();
                  }else{
                      location.reload();
                  }

                     
              }
          });
      
  }
    


  
  function allreject(){
      debugger;
      var checkboxes = document.getElementsByName('crtid[]');
      var prefid=$("#prefid").val();
      var val = "";
      for (var i=0, n=checkboxes.length;i<n;i++) 
      {
          if (checkboxes[i].checked) 
          {
            val += ","+checkboxes[i].value + "-" + checkboxes[i].attributes.data_id2.value  + "-" + checkboxes[i].attributes.data_id3.value  + "-" + checkboxes[i].attributes.data_id4.value ;
          }
      }
      
      val = val.substring(1);

     
     
      $.ajax({
              url:"{{ route('admin.notforwarded') }}",

             
               data: {
                   val: val,
                    _token: '{{ csrf_token() }}'
                },

              type: "POST",
              dataType: "json",
              success:function(data) { 
                      location.reload();   
              }
          });
      
  }
    </script> 


<script type="text/javascript">  
         
     $(document).ready(function () {
      reference = function(element) {
        debugger
				var user_id = element;
			
				
				$.ajax({
					url: 'reference-details/'+user_id,
					type: "GET",
					dataType: "json",
					before_send: function (){
						$('.modal-body').html('Please wait...');
					},
					success:function(data) {
						var table = $('<table id="refdetails" class="table table-bordered table-striped " />');
						table.append( '<tr><th>S.No</th><th>Name</th><th>email</th><th>Mobile</th><th>Designation</th></tr>' );
						var i = 1;
                        if(data.length ==0) {
								table.append('<tr data-no-results-found><td colspan="2" style="text-align:center">No Record Found</td></tr>');
						    }
						$.each( data, function( key, value ) {
                        

							table.append( '<tr><td>' + i + '</td><td>' + value['ref_name'] + '</td><td>' + value['ref_email'] + '</td><td>' + value['ref_mobile'] + '</td><td>' + value['ref_designation'] + '</td></tr>' );
							i++;
                        
						});
						$('.modal-body1').html(table);
					}
				});
	        }	
        });     
</script> 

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


@endpush