@extends('backend.layouts.app')
@section('title',' Digital Inda Internship'.' | '.app_name())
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
#selectid
{
  margin-top:12px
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
          <li tab="pending"><a class="pending" href="#pending">Accepted Candidate List</a></li>
	    	<li tab="approved2"><a class="approved2" href="#approved2">Candidates offered Internship</a></li>
	    	<li tab="approved3"><a class="approved3" href="#approved3">Accepted By Candidate (Bank details sent)</a></li>
	  	  <li tab="approved4"><a class="approved4" href="#approved4">Forwarded to Project Head</a></li> 
	    	<li tab="approved5"><a class="approved5" href="#approved5">Final list (Confirmation Sent) </a></li>
	    </ul>


        <div class="col-lg-8"><div id="selectid">


                                            <span class="button_display">
                                                    <button type="button" class="btn btn-success viewSelected" stat="1" id="approvebtn" >Send offer letter</button>
                                                    <button type="button" class="btn btn-danger viewSelected" stat="0" id="rejectbtn" >Reject</button>
                                                    <br>
                                                </span></div></div>


        <div class="card-body">
            <div class="row">
                <div class="col-12">
                    <?php
date_default_timezone_set('Asia/Kolkata');
$today = date('d/m/Y');
?>
                    <div class="table-responsive">

                     <table id="myTable" class="table table-bordered table-striped  dt-select newmytable">
                            <thead>
                            	<tr><th colspan="10" class="text-center"> Digital Inda Internship </th></tr>
                            <tr>
							              	<th>Select</th>
                              <th>Division head</th>
                              <th>ARN No.</th>
                              <th>Project Preference</th>
                                <th>Preference State</th>

                               <th>Name</th>
                                <th>Email</th>
                                <th>Mobile</th>

                                <th>State</th>
                                <th>District</th>
                                <th>Institute Details</th>
                                <th>pursuing Year</th>
                                <th class="bank_name">Bank Name </th>
                                <th class="branch_name">Branch Name </th>
                                <th class="ac_number">Account Number </th>
                                <th class="ifsccode">Ifsc Code</th>
                                <th class="bankpdf">Bank Pdf</th>

                            </thead>
                            <tbody></tbody>
                        </table>
					</div>

          <div class="table-responsive" id="approved2">
             </div>
             <div class="table-responsive" id="approved3">
             </div>
             <div class="table-responsive" id="approved4">
             </div>
             <div class="table-responsive" id="approved5">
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
                <h5 class="modal-title" id="exampleModalLongTitle">View List</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body training-view-modal">
            <div class="container-fluid">
                       <p>Please confirm/reject Internship list by clicking the button below</p>
                        <div class="row mb-2">
                            <div class="col-md-2 m-0 p-0"><b><label>Employee Details :</label></b></div>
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
	  <div class="modal-content">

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





<div class="modal" id="rejectModal">
	<div class="modal-dialog">
	  <div class="modal-content">
    <form method="POST" action="{{ route('admin.rejectlist')}}"> 
		<!-- Modal Header -->
    @csrf
		<div class="modal-header">
		  <h4 class="modal-title">Reject Reason</h4>
		  <button type="button" class="close" data-dismiss="modal">&times;</button>
		</div>

		<!-- Modal body -->
		<div class="reject-modal-body">

  <div class="row"><div class="col-md-1"> </div><div class="col-md-10 py-4"> 
  <input type="hidden" id="userid" name="userid" value="" />

          <textarea id="rejectreason"
                           name="rejectreason" class="form-control inpt"
                                                        placeholder="Enter reason for reject"   data-mdb-showcounter="true" maxlength="200" minlength="10" ></textarea>
   </div></div>                                              


		</div>

		<!-- Modal footer -->
		<div class="modal-footer">
    <button type="submit" class="btn btn-primary" id="step1">Submit</button>
		</div>
    </form>
	  </div>
	</div>
</div>


@endsection

@push('after-scripts')
	<script>
        $(document).ready(function () {

          $(".bank_name").html('');
          $(".branch_name").html('');
          $(".ac_number").html('');
          $(".ifsccode").html('');
          $(".bankpdf").html('');


				var route = '{{route('admin.internship_admin_approval-list')}}';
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
								columns: [0, 1, 2, 3, 4, 5, 6, 7, 8, 9,10,11 ]

							}
						},
						{
							extend: 'pdf',
							title: 'Internship',
							exportOptions: {
								columns: [0, 1, 2, 3, 4, 5, 6, 7, 8, 9,10,11 ]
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


                {data: "crt_checkbox", name: 'crt_checkbox'},
                {data: "div_head", name: 'div_head'},
                {data: "arn_no", name: 'arn_no'},
                {data: "prefname", name: 'prefname'},
                {data: "prefstate", name: 'prefstate'},
                {data: "name", name:'name'},
                {data: "email", name: 'email'},
                {data: "mobile", name: 'mobile'},
                {data: "state_title", name: 'state_title'},
                {data: "district_title", name: 'district_title'},
                {data: "institutedetails", name: 'institutedetails'},
                {data: "pursuing_year", name: 'pursuing_year'},

                {data: "bank_name", name: 'bank_name'},
                {data: "branch_name", name: 'branch_name'},
                {data: "bank_ac_no", name: 'bank_ac_no'},
                {data: "ifsc_code", name: 'ifsc_code'},
                {data: "bankpdf", name: 'bankpdf'},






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




        });

</script>
<script>
function checkdata(element) {
   // var id=element.getAttribute("data_id2");
    if($('.checkbox:checked').length >30){
      swal("You Can Approved maximum Thirty", "", "error");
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
    swal("You have already approved the maximum number of nomination", "", "error");
   }
    $('.button_display').hide();



    $('#approvedTable').DataTable({
                    processing: true,
                serverSide: false,
                    iDisplayLength: 10,
                    retrieve: true,
                    dom: 'lfBrtip<"actions">',
					//lengthMenu: [[10,25,50,100, -1], [10,25,50,100, "All"]],
					buttons: [
						{
							extend: 'csv',
							exportOptions: {
								columns: [  2, 3,4,5,6,7,8,9,10,11]

							}
						},
						{
							extend: 'pdf',
							exportOptions: {
								columns: [  2, 3,4,5,6,7,8 ]
							}
						},
						'colvis'
					],columnDefs: [
                    {"width": "10%", "targets": 0},
                    ],


                    drawCallback: function(){
                            $('.paginate_button').on('click', function(){
                                            $('#select_all').prop('checked',false);
                                });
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
         $('#pendingTable').DataTable({

                    processing: true,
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
                    retrieve: true,
                    dom: 'lfBrtip<"actions">',
					//lengthMenu: [[10,25,50,100, -1], [10,25,50,100, "All"]],
					buttons: [
						{
							extend: 'csv',
							exportOptions: {
								columns: [ 1, 2, 3,4,5,6,7,8 ,9,10,11]

							}
						},
						{
							extend: 'pdf',
							exportOptions: {
								columns: [ 1, 2, 3,4,5,6,7,8]
							}
						},
						'colvis'
					],columnDefs: [
                    {"width":"5%", "targets": 0},
                    ],
                    drawCallback: function(){
                            $('.paginate_button').on('click', function(){
                                            $('#select_all').prop('checked',false);

                                            $('.button_display').hide();
                                });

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


         $('input[type=file]').change(function() {
            var t = $(this).val();
            var labelText = 'File : ' + t.substr(12, t.length);
            $(this).prev('label').text(labelText);
        })




});


function viewIframe(url)
{


   $("#iframecode").attr("src",url);

}



</script>



<script>
$(document).ready(function () {

  var returnval= $('#returnval').val();
   if(returnval=='No'){
    swal("You have already approved the maximum number of nomination", "", "error");
   }
    $('.button_display').hide();

$('.viewSelected').on('click',function(){
  debugger;
  var divheadnotselected=0; 
            var stat= $(this).attr('stat');
        if(stat==1){
            $('.apstatus').html('<button  class="btn btn-success approve" onclick="allapproved()" data-id="" id="appreq">Send offer letter</button>');
        }
        else if(stat==3){
            $('.apstatus').html('<button  class="btn btn-success approve" onclick="allforwardtodivhead()" data-id="" id="appreq">Forward to division head</button>');
        }
        else if(stat==4){
            $('.apstatus').html('<button  class="btn btn-success approve" onclick="allapproved()" data-id="" id="appreq">Send Confirmation letter</button>');
        }
        else{
            $('.apstatus').html('<button class="btn btn-danger reject" onclick="allreject()" data-id="">Reject Request</button>');
        }
       var detHtml = "";
        detHtml += '<table class="table table-bordered table-striped">'+
                    '<thead>'+
                    ' <td>ARN No.</td>'+
                    ' <td>project Preference</td>'+
                    ' <td>Preference State</td>'+
                        '<td>Name</td>'+
                        '<td>Email</td>'+
                        '<td>Mobile</td>'+

                        ' <td>State</td>'+





                    '</thead>';
                    detHtml+='<tbody>';
                   // var checkboxes = document.getElementsByName('crtid[]');
                    var checkboxtr = $('input[name="crtid[]"]').parents("tr");

                    var val = "";
                    var countCheck=0;
                    $.each(checkboxtr, function (index, value) {
                            var userid=value.children[0].children[0].attributes.data_id2.value;
                        if(value.children[0].children[0].checked){

                          if(stat==3){
                          
                          if(value.children[1].children[0].options[value.children[1].children[0].options.selectedIndex].value=="" && stat==3){
                            divheadnotselected=1; 
                            swal("Please select division head name for",value.children[2].innerText, "error");
                           
                           
                          }else{




                        detHtml += '<tr>'+
                                        '<td>'+
                                        value.children[2].innerText+
                                        '</td>'+
                                        '<td>'+
                                        value.children[3].innerText+
                                        '</td>'+
                                        '<td>'+
                                        value.children[4].innerText+
                                        '</td>'+
                                        '<td>'+
                                        value.children[5].innerText+
                                        '</td>'+
                                        '<td>'+
                                        value.children[6].innerText+
                                        '</td>'+
                                        '<td>'+
                                        value.children[7].innerText+
                                        '</td>'+ '<td>'+
                                        value.children[8].innerText+
                                        '</td>'+




                                    '</tr>';



                                    countCheck++;
                        }

                      }else{
                        detHtml += '<tr>'+
                                        '<td>'+
                                        value.children[2].innerText+
                                        '</td>'+
                                        '<td>'+
                                        value.children[3].innerText+
                                        '</td>'+
                                        '<td>'+
                                        value.children[4].innerText+
                                        '</td>'+
                                        '<td>'+
                                        value.children[5].innerText+
                                        '</td>'+
                                        '<td>'+
                                        value.children[6].innerText+
                                        '</td>'+
                                        '<td>'+
                                        value.children[7].innerText+
                                        '</td>'+ '<td>'+
                                        value.children[8].innerText+
                                        '</td>'+




                                    '</tr>';



                                    countCheck++;


                      }




                      }
                    });


                    detHtml+='</tbody>';
                    detHtml +='</table>';
                    if(countCheck>0){
                       $('.apstatus').show();
                    }else{
                        $('.apstatus').hide();

                    }
                    if(divheadnotselected!=1){
                      $('.viewTable').html(detHtml);
                    $(".sel-training").modal('show');
                    }
                  
    });

    });


    function allapproved(){
      debugger;
      var checkboxes = document.getElementsByName('crtid[]');
      var status = "";
      var val = "";
      for (var i=0, n=checkboxes.length;i<n;i++)
      {
          if (checkboxes[i].checked)
          {
              val += ","+checkboxes[i].value + "-" + checkboxes[i].attributes.data_id2.value;
              status =checkboxes[i].attributes.data_id3.value;

          }
      }

      val = val.substring(1);

      var APP_URL = {!! json_encode(url('/')) !!};

      $.ajax({
              url:"{{ route('admin.approvedbyadmin') }}",


               data: {
                   val: val,
                   status:status,
                    _token: '{{ csrf_token() }}'
                },

              type: "POST",
              dataType: "json",
              success:function(data) {
                  if(data == "true"){
                      location.reload();
                  }else{
                      location.reload();
                  }

              }
          });

  }

  function allforwardtodivhead(){
      debugger;
      var checkboxes = document.getElementsByName('crtid[]');
      var status = "";
      var val = "";
      for (var i=0, n=checkboxes.length;i<n;i++)
      {
          if (checkboxes[i].checked)
          {
              // val += ","+checkboxes[i].value + "-" + checkboxes[i].attributes.data_id2.value;
              val += "," + checkboxes[i].value + "-" + checkboxes[i].attributes.data_id2.value + "-" + checkboxes[i]
                .attributes.data_id3.value + "-" + checkboxes[i].attributes.data_id1.value;
             

          }
      }

      val = val.substring(1);

      var APP_URL = {!! json_encode(url('/')) !!};

      $.ajax({
              url:"{{ route('admin.forwardtodivisionhead') }}",


               data: {
                   val: val,
                 
                    _token: '{{ csrf_token() }}'
                },

              type: "POST",
              dataType: "json",
              success:function(data) {
                  if(data == "true"){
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
      var status = "";
      var val = "";
      for (var i=0, n=checkboxes.length;i<n;i++)
      {
          if (checkboxes[i].checked)
          {
              val += ","+checkboxes[i].value + "-" + checkboxes[i].attributes.data_id2.value;
              status =checkboxes[i].attributes.data_id3.value;

          }
      }

      val = val.substring(1);

      var APP_URL = {!! json_encode(url('/')) !!};

      $.ajax({
              url:"{{ route('admin.rejectdbyadmin') }}",


               data: {
                   val: val,
                   status:status,
                    _token: '{{ csrf_token() }}'
                },

              type: "POST",
              dataType: "json",
              success:function(data) {
                  if(data == "true"){
                      location.reload();
                  }else{
                      location.reload();
                  }

              }
          });
  }


function revertforbankdetails(id){
	debugger
     var userid=id;



      $.ajax({
              url:"{{ route('admin.revertforbankdetails') }}",


               data: {
                   val: userid,
                    _token: '{{ csrf_token() }}'
                },

              type: "POST",
              dataType: "json",
              success:function(data) {
                  if(data == "true"){
                      location.reload();
                  }else{
                      location.reload();
                  }

              }
          });
  }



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

        filterTable('pending','1');
    });

    $('.approved2').click(function(){
      debugger;
        filterTable('approved2','2');
    });
    $('.approved3').click(function(){
        filterTable('approved3','3');
    });
    $('.approved4').click(function(){
        filterTable('approved4','4');
    });
    $('.approved5').click(function(){
        filterTable('approved5','5');
    });


    function filterTable(approvedbtn,approvedval){
    debugger;
    $('.button_display').hide();
    if(approvedval=='2'){
      $("#approvebtn").css('display','none');
	  	 $("#rejectbtn").css('display','block');
       $(".bank_name").html('');
          $(".branch_name").html('');
          $(".ac_number").html(' ');
          $(".ifsccode").html('');
          $(".bankpdf").html('');
    }
   else if(approvedval=='3'){
   $("#approvebtn").text('forward to division head');
   $('#approvebtn').attr('stat',3);
    $("#approvebtn").css('display','block');
	 $("#rejectbtn").css('display','block');


          $(".bank_name").html('Bank Name');
          $(".branch_name").html('Branch Name ');
          $(".ac_number").html('Account Number ');
          $(".ifsccode").html('Ifsc Code');
          $(".bankpdf").html('Bank Pdf');


   }
   else if(approvedval=='4'){
   $("#approvebtn").text('Send Confirmation letter');
   $('#approvebtn').attr('stat',4);
    $("#approvebtn").css('display','block');
	 $("#rejectbtn").css('display','none');


          $(".bank_name").html('Bank Name');
          $(".branch_name").html('Branch Name ');
          $(".ac_number").html('Account Number ');
          $(".ifsccode").html('Ifsc Code');
          $(".bankpdf").html('Bank Pdf');


   }
   else if(approvedval=='1'){
   $("#approvebtn").text('Send offer letter');
   $('#approvebtn').attr('stat', 1);
   $("#approvebtn").css('display','block');
   $("#rejectbtn").css('display','none');
   $(".bank_name").html('');
          $(".branch_name").html('');
          $(".ac_number").html(' ');
          $(".ifsccode").html('');
          $(".bankpdf").html('');
   }

    else if(approvedval=='5'){
      $(".bank_name").html('Bank Name');
          $(".branch_name").html('Branch Name ');
          $(".ac_number").html('Account Number ');
          $(".ifsccode").html('Ifsc Code');
          $(".bankpdf").html('Bank Pdf');
   }
   else{
    $('#approvebtn').attr('stat', 1);
    $("#approvebtn").text('Approve');
   }
      var route = '{{route('admin.internship_admin_approval-list')}}';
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
								columns: [0, 1, 2, 3, 4, 5, 6, 7, 8,10, 11 ]

							}
						},
						{
							extend: 'pdf',
							title: 'Internship',
							exportOptions: {
								columns: [0, 1, 2, 3, 4, 5, 6, 7, 8,10, 11 ]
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
                {data: "div_head", name: 'div_head'},

                {data: "arn_no", name: 'arn_no'},
                {data: "prefname", name: 'prefname'},
                {data: "prefstate", name: 'prefstate'},
                {data: "name", name:'name'},
                {data: "email", name: 'email'},
                {data: "mobile", name: 'mobile'},


                {data: "state_title", name: 'state_title'},
                {data: "district_title", name: 'district_title'},
                {data: "institutedetails", name: 'institutedetails'},
                {data: "pursuing_year", name: 'pursuing_year'},

                {data: "bank_name", name: 'bank_name'},
                {data: "branch_name", name: 'branch_name'},
                {data: "bank_ac_no", name: 'bank_ac_no'},
                {data: "ifsc_code", name: 'ifsc_code'},
                {data: "bankpdf", name: 'bankpdf'},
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


            $(document).ready(function () {
             rejectlist = function(element) {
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
                table.append( '<tr><th>S.No</th><th>Name</th></tr>' );
                var i = 1;
                  if(data.length ==0) {
                    table.append('<tr data-no-results-found><td colspan="2" style="text-align:center">No Record Found</td></tr>');
                    }
                $.each( data, function( key, value ) {
                  table.append( '<tr><td>' + i + '</td><td>' + value['ref_name'] +'</td></tr>' );
                  i++;

                });
                $('.reject-modal-body').html(table);
              }
            });
              }
            });



            $(document).on('change', '.divhead', function() {
    debugger;
    var value = $(this).find('option:selected').val();
    $(this).closest('tr').find('.checkbox').attr('data_id1', value);

});
$(document).on('click', '#rejectbtnafterconformation', function() {
  debugger;
  var userid=$(this).attr('data_id2');
    $('#userid').val(userid);
    $('#rejectModal').modal('show');
});

    </script>

@endpush