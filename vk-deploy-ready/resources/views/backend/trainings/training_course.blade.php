@extends('backend.layouts.app')
@section('title', __('Training Report').' | '.app_name())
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
                color:#000;
            }
            .CustomModal div.dataTables_filter, .Alert-Dash div.dataTables_filter, .most-engagement-dash div.dataTables_filter {
	position:unset !important; 
	top: 0;
	right: 0;
	color: #555;
	font-size: 15px;
}
    </style>

@endpush

@section('content')
    <div class="card">
        <div class="card-header">
            <h3 class="page-title d-inline">Training Course Report</h3>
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
                    <div class="row">    
                        
                        <div class="col-md-6">
                            {!! Form::label('z',trans('labels.backend.feedbacks.fields.training_id'), ['class' => 'control-label']) !!}
                            <select class="form-control select2 training_id" name= "training_id" id= "training_id" autocomplete="off">
                            	<option value="">Select Training</option>
                                @foreach($trainings as $tr)
                                    <option value="{{$tr->id}}">{{$tr->title}}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class='btnGroupClm' style="display:flex; flex-direction: column; justify-content:center; display:none; ">
                            <div>
                                <button class="btn btn-success" onClick="Usertable()" data-target='#userReport' data-toggle='modal' style="margin-top: 1.7rem;">User Wise Completion Status</button>
                            </div>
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
                                        <th>Topic</th>
                                        <th>Course Name</th>
                                        <th>Action</th>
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
    <div class="modal-dialog modal-lg modal-dialog-centered" style="max-width: 50%;">
      <div class="modal-content"> 
        <div class="modal-header">
          <h4 class="modal-title" id="attModalTitle">Completion Status of Training Course:</h4>
          <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>        
        <div class="modal-body" style="height: 800px;overflow: scroll;">
              <table class="table table-striped table-bordered completedUsr" id="dttable" >
                <thead>

                <tr>
                    <th>S.No.</th>
                    <th>Emp Code</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Completion Status</th>
                </tr>
                </thead>
                <tbody>
               </tbody>
               </table>
        </div>        
      </div>
    </div>
  </div>
<!-- Feedback Modal Popup -->
  <div class="modal CustomModal" id="userReport">
    <div class="modal-dialog modal-lg modal-dialog-centered" style="max-width: 50%;">
      <div class="modal-content"> 
        <div class="modal-header">
          <h4 class="modal-title" id="userReportModalTitle">User-wise Completion Report</h4>
          <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>        
        <div class="modal-body" style="height: 800px;overflow: scroll;">
        <table class="table table-striped table-bordered completedUsrWise" id="dttableUsr" >
                <thead>

                <tr>
                    <th>S.No.</th>
                    <th>State</th>
                    <th>Emp Code</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Courses Completed </th>
                    <th>Courses Inprogress</th>
                    <th>Courses Remaining</th>
                </tr>
                </thead>
                <tbody>
               </tbody>
               </table> 
        </div>        
      </div>
    </div>
  </div>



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

            var APP_URL = "{{url('/')}}";
            var url_route=APP_URL+'/user/view-agenda-course';
            $('.activeuser').DataTable().destroy();
            $('.btnGroupClm').hide();
        if($('#training_id').val() != ''){

            $('.btnGroupClm').show();

            $('.activeuser').DataTable({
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
                    { data: "topic" },
                    { data: "course",
                        'createdCell':  function (td, cellData, rowData, row, col) {
                        $(td).addClass('course_name');
                        }, 
                    },
                    { data: "action" },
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
        }
    });       
</script>
<script>
function modalTable(cCode,tCode){
    //$('.chk-attendance').off().on('click',function(){
        //var cCode = $(this).attr('data-course');

        var APP_URL = "{{url('/')}}";
        var url_route=APP_URL+'/user/view-agenda-att';
        var cname = $('#course_'+cCode).closest('tr').find('.course_name').text();
        $('.completedUsr').DataTable().clear().destroy();
        $('#attModalTitle').text('');
        $('#attModalTitle').append('Completion Status of Training Course:  '+cname);
        $('.completedUsr').DataTable({
                    processing: true,
                    lengthMenu: [[10, 25, 50, -1], [10, 25, 50, "All"]],
                            serverSide: false,
                            iDisplayLength: 10,
                            retrieve: true,
                            dom: 'lfBrtip<"actions">',
                            //lengthMenu: [[10,25,50,100, -1], [10,25,50,100, "All"]],
                            buttons: [
                                {
                                    extend: 'csv',
                                    exportOptions: {
                                        columns: [ 1, 2, 3 , 4 , 5]

                                    }
                                },
                                {
                                    extend: 'pdf',
                                    exportOptions: {
                                        columns: [ 1, 2, 3,4,5]
                                    }
                                },
                                'colvis'
                            ],
                    "ajax":{
                        "url": url_route,
                        "dataType": "json",
                        "type": "POST",
                        data:{ cCode:cCode,tcode:tCode,_token: "{{csrf_token()}}"}
                    },
                    "columns": [
                        { data: "sno" },
                        { data: "empcode" },
                        { data: "name" },
                        { data: "email" },
                        { data: "status" },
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
        // $.ajax({
        //     url: 'view-agenda-att',
        //     type: "POST",
        //     dataType: "json",
        //     data:{ cCode:cCode,_token:"{{csrf_token()}}"},
        //     success:function(response) {
        //         alert('hello')
        //         }
        //     }
        // });
    //});
}        
function Usertable(){
        //$('.chk-attendance').off().on('click',function(){
        //var cCode = $(this).attr('data-course');
        trCode = $('#training_id').val();
        console.log(trCode);
        var APP_URL = "{{url('/')}}";
        var url_route=APP_URL+'/user/view-agenda-att-usr';
        // var cname = $('#course_'+cCode).closest('tr').find('.course_name').text();
        // console.log(cname);
        $('.completedUsrWise').DataTable().clear().destroy();
        $('.completedUsrWise').DataTable({
                    processing: true,
                    lengthMenu: [[10, 25, 50, -1], [10, 25, 50, "All"]],
                            serverSide: false,
                            iDisplayLength: 10,
                            retrieve: true,
                            dom: 'lfBrtip<"actions">',
                            //lengthMenu: [[10,25,50,100, -1], [10,25,50,100, "All"]],
                            buttons: [
                                {
                                    extend: 'csv',
                                    exportOptions: {
                                        columns: [ 0, 1, 2, 3 , 4 , 5]

                                    }
                                },
                                {
                                    extend: 'pdf',
                                    exportOptions: {
                                        columns: [ 0, 1, 2, 3,4,5]
                                    }
                                },
                                'colvis'
                            ],
                    "ajax":{
                        "url": url_route,
                        "dataType": "json",
                        "type": "POST",
                        data:{ trCode:trCode, _token: "{{csrf_token()}}"}
                    },
                    "columns": [
                        { data: "sno" },
                        { data: "state" },
                        { data: "empcode" },
                        { data: "name" },
                        { data: "email" },
                        { data: "completed" },
                        { data: "inprogress" },
                        { data: "remaining" },
                    ]  ,
                    columnDefs: [
                        {"width": "auto", "targets": 'All'},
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

@endpush
@endsection