@extends('backend.layouts.app')
@section('title', __('labels.backend.attendance.title').' | '.app_name())
@push('after-styles')
    <link rel="stylesheet" type="text/css" href="{{asset('plugins/bootstrap-tagsinput/bootstrap-tagsinput.css')}}">
     
    <style>
        .select2-container--default .select2-selection--single {
            height: 35px;
        }

        .select2-container--default .select2-selection--single .select2-selection__rendered {
            line-height: 35px;
        }

        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 35px;
        }

        .bootstrap-tagsinput {
            width: 100% !important;
            display: inline-block;
        }

        .bootstrap-tagsinput .tag {
            line-height: 1;
            margin-right: 2px;
            background-color: #2f353a;
            color: white;
            padding: 3px;
            border-radius: 3px;  
        }
		.star-rating {
		  line-height:32px;
		  font-size:1.25em;
		  display: inline-block;
		}
		.star-rating .fa-star{color: yellow;}
        .table tr.header {
            font-weight: bold;
            background-color: #376390;
            color: #ffff;
            cursor: pointer;
            -webkit-user-select: none;
            -moz-user-select: none;
            -ms-user-select: none;
            user-select: none;
        }
        .CustomModal div.dataTables_filter input[type="search"], .Alert-Dash div.dataTables_filter input[type="search"], .most-engagement-dash div.dataTables_filter input[type="search"] {
   
            color:#000;
}
        #dttable_filter {
                margin-right:50%;
                color:#000;
            }
    </style>

@endpush

@section('content')
    {{ html()->form('get', route('admin.trainings.feedbacksave'))->acceptsFiles()->class('form-horizontal')->open() }}
    <div class="card">
        <div class="card-header">
            <h3 class="page-title d-inline">@lang('labels.backend.attendance.title')</h3>
            @if (Session::has('message'))
                <div class="alert alert-success">{{ Session::get('message') }}</div>
            @endif
            <div class="float-right">
                @foreach($year as $y)
                        <p style="color:#000"><b>@lang('labels.backend.dashboard.current_year_label') :</b> {{$y->year}}</p>
                @endforeach
                <!--<a href="{{ route('admin.crt.index') }}"
                   class="btn btn-success">@lang('labels.backend.crts.view')</a>-->
            </div>
            <!-- <div class="float-right">
                <a href="{{ route('admin.crt.index') }}"
                   class="btn btn-success">@lang('labels.backend.crts.view')</a>
            </div> -->
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-12">
                    <div class="form-group row">   
                       <div class="col-12 col-lg-6 form-group">
                            <input type="hidden" name="login_user_id" id="login_user_id" value="{{$logged_in_user->id}}">
                            @foreach($attendance as $attendancedata)
                            <input type="hidden" name="department_id" value="{{$attendancedata->department_id}}">
                            @endforeach
                    <div class="row">    
                        <div class="col-md-6">
                            {!! Form::label('z',trans('Year'), ['class' => 'control-label']) !!}
                            <select class="form-control select2 year_id" name= "year_id" id= "year_id">
                                <option value="">Select Year</option>
                                @foreach($years as $y)
                                <option value="{{$y->id}}">{{$y->year}}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            {!! Form::label('z',trans('labels.backend.feedbacks.fields.training_id'), ['class' => 'control-label']) !!}
                            <select class="form-control select2 training_id" name= "training_id" id= "training_id">
                            	<option value="">Select Training</option>
                            </select>
                        </div>
                    </div>        
                        </div>
                    </div>
                <div id="trainingfeedback">
                    <div class="form-group row">
                        <div class="col-12 col-lg-12 form-group">   
                            <table class="table table-bordered table-striped  dt-select  activeuser">
                                <thead>
                                    <tr>
                                        <th>S.No.</th>
                                        <th>Date</th>
                                        <th>Attendance File</th>
                                        <th>Attendance</th>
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
        </div>
    </div>
<!-- Feedback Modal Popup -->
  <div class="modal CustomModal" id="feedbacksuser">
    <div class="modal-dialog modal-lg">
      <div class="modal-content"> 
        <div class="modal-header">
          <h4 class="modal-title">List of Officers who have Attended Training : <span id="trainingname"></span> on <span id="time"></span></h4>
          <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>        
        <div class="modal-body" style="height: 800px;overflow: scroll;">

              <table class="table" id="dttable" >
                <thead>

                <tr>
                    <th>S.No.</th>
                    <th>Emp Code</th>
                    <th>Name</th>
                    <th>Email</th>
                    
                    <th>State</th>
                    <th>Attendance</th>
                </tr>
                </thead>
                <tbody>
               </tbody>
               </table>
        </div>        
      </div>
    </div>
  </div>

{{ html()->form()->close() }}


@push('after-scripts')
<script type="text/javascript">
	$(function() {
		$('#trainingfeedback').hide();
		$('#training_id').change(function(){
			if($('#training_id').val()!=''){
				$('#trainingfeedback').show();
			}else{
				$('#trainingfeedback').hide();
			}
		});
	});

    $(".training_id").change(function () {
        
            var trainingid = $('#training_id').val();

            var APP_URL = {!! json_encode(url('/')) !!};
            var url_route=APP_URL+'/user/get-trainings-attendance-data';
            $('.activeuser').DataTable().destroy();

        $('.activeuser').DataTable({
            processing: true,
					serverSide: true,
					iDisplayLength: 10,
					retrieve: true,
					dom: 'lfBrtip<"actions">',
					//lengthMenu: [[10,25,50,100, -1], [10,25,50,100, "All"]],
					buttons: [
						{
							extend: 'csv',
							exportOptions: {
								columns: [ 1, 2, 3 ]

							}
						},
						{
							extend: 'pdf',
							exportOptions: {
								columns: [ 1, 2, 3]
							}
						},
						'colvis'
					],
            "ajax":{
                "url": url_route,
                "dataType": "json",
                "type": "POST",
                data:{ training_id:trainingid,_token: "{{csrf_token()}}"}
            },
            "columns": [
                { data: "sno" },
                { data: "date" },
                { data: "filename" },
                { data: "attendance" },
                
            ]  ,
					columnDefs: [
                        {"width": "auto", "targets": 'All'},
						{"width": "15%", "targets": 0},
					],
            
					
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
    function user_attendance(element) {
        var APP_URL = {!! json_encode(url('/')) !!};
        var course="";
        var interaction="";
        var venue="";
        var val=element.getAttribute("data_id");
        var url_route = APP_URL+"/user/get-attendance-data/"+val;
           var table = $("#dttable");
           var trainingtitle=$('.training_id option:selected').text();
         $("#trainingname").text(trainingtitle);
         var schdate=element.getAttribute('date');
         $("#time").text(schdate);

         $('#dttable_filter').css('margin-right: 50%;');

    $('#dttable').DataTable().destroy();
         $('#formfilter').remove();
         
        $("#feedbacksuser").modal('show');
        $('#dttable').DataTable({
            processing: true,
					serverSide: true,
					iDisplayLength: 20,
					retrieve: true,
					dom: 'lfBrtip<"actions">',
                    initComplete: function () {
                        this.api().columns(5).every( function () {
                        var column = this;
                      //  $('#dttable .head .head_hide').html('');

                        var select = $('<select id="formfilter" class="filterdropdown form-control"><option value="">'+$(column.header()).text()+'</option></select>')
                            .appendTo( $(column.header()).empty())
                            .on( 'change', function () {
                                var val = $.fn.dataTable.util.escapeRegex(
                                    $(this).val()
                                );
                                column
                                    .search( val ? '^'+val+'$' : '', true, false )
                                    .draw();
                            });

                        //column.data().unique().sort().each( function ( d, j ) {
                            select.append( '<option value="Present">Present</option><option value="Absent">Absent</option>' );
                     //   })
                    })},
                    ajax:{
                        url: url_route,
                        type: "GET",
                        dataType: "json",
                         contentType: "json"
                        },
                        "columns": [
    						{data: "DT_RowIndex", name: 'DT_RowIndex'},
                        { data: "empcode" ,name: "empcode"},
                            { data: "fname",name: "fname" },
                            { data: "email",name: "email" },
                            { data: "sname" ,name: "empcode"},
                            { data: "attendence",name: "attendence" },
                            
                        ] ,
					buttons: [
						{
							extend: 'csv',
							exportOptions: {
								columns: [ 1, 2, 3,4,5 ]

							}
						},
						{
							extend: 'pdf',
							exportOptions: {
                                columns: [ 1, 2, 3,4,5 ]							
                            }
						},
						'colvis'
					],
					columnDefs: [
                        {"width": "auto", "targets": 'All'},
						{"width": "5%", "targets": 0},
                        { targets:[ 1, 2, 3,4,5 ], className: 'dt-body-left' }
					],
            
					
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
$(document).ready(function() {
   $('select[name="year_id"]').on('change', function() {
        var yearid = $(this).val();
        if(yearid) {
                $.ajax({
                    url: 'get-trainings-data/'+yearid,
                    type: "GET",
                    dataType: "json",
                    success:function(data) {
                        //  alert(data); exit;
                        var categoryHtml = '<option value="">Please select</option>';
                            $.each(data, function(stdkey, stdValue) {
                            $.each(stdValue, function(key, val) {
                                categoryHtml += '<option value="'+ key +'">'+ val +'</option>';
                            });
                            });
                        $('select[name="training_id"]').html(categoryHtml);
                        $("#trainingfeedback").hide();
                    }
                });
            }else{
                $('select[name="training_id"]').empty().append('<option value="">Please Select</option>');
                $("#trainingfeedback").hide();
            }
        
    });
});   
</script>
@endpush
@endsection