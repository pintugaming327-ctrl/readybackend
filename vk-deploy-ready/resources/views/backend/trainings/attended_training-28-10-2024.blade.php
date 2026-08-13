@extends('backend.layouts.app')
@push('after-styles')
   <!-- <link rel="stylesheet" type="text/css" href="{{asset('plugins/amigo-sorter/css/theme-default.css')}}">
    <style>
        ul.sorter > span {
            display: inline-block;
            width: 100%;
            height: 100%;
            background: #f5f5f5;
            color: #333333;
            border: 1px solid #cccccc;
            border-radius: 6px;
            padding: 0px;
        }

        ul.sorter li > span .title {
            padding-left: 15px;
        }

        ul.sorter li > span .btn {
            width: 20%;
        }


    </style> -->
@endpush

@section('content')
<style>
    .btn1{
            padding:1% 2%;
        }
    </style>
    <div class="card">
        <div class="card-header">
            <h3 class="page-title d-inline">@lang('labels.backend.attendedtraings.title')</h3>
            <div class="float-right d-none">
                @foreach($year as $y)
                        <p style="color:#000"><b>@lang('labels.backend.dashboard.current_year_label') :</b> {{$y->year}}</p>
                @endforeach
                
            </div>
			<select id="yearFromDb">
				<!--option value="">Please Select</option-->
				@foreach($yearData as $keyyearid => $valueyearvalue)
                    @foreach($year as $y)
                        @if($keyyearid==$y->id)
                        <option value="{{$y->id}}" selected>{{$y->year}}</option>
                        @else
                        <option value="{{$keyyearid}}">{{$valueyearvalue}}</option>
                        @endif
                    @endforeach
				@endforeach
			</select>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-12">
                    <div class="table-responsive">
                        <table id="myTable"
                               class="table table-bordered table-striped ">
                            <thead>
                            <tr>
                                <th>@lang('labels.general.sr_no')</th>
                                <th>Training Category</th>
                                <th>Mode Of Training</th>
                                <th>Training Title</th>
                                <!--<th>Training Description</th>-->
                                <th>Training Venue</th>
                                <th>Organiser</th>
                                <!-- <th>Approved On</th>-->
                                 <!--<th>Approved By</th> -->                                
                                <th>Training Duration (DD-MM-YYYY)</th>
                                <th>Test Score</th>
                                <th>Group Photo</th>
				<!-- <th>Certificate</th> -->
                                <th>Training Material</th>
                             
                            </tr>
                            </thead>
                            <tbody id="attended_tbody">
                                @foreach($attended_training as $key=>$item)
                                    @php $key++ @endphp
                                    <tr>
                                        <td>
                                            {{ $key }}
                                        </td>
                                        
                                        <td>
                                            {{$item->trainingcategory}}
                                        </td>
                                        <td>
                                            {{$item->mode_of_training}}
                                        </td>
                                        <td>
                                            {{$item->title}}
                                        </td>
                                        <!--<td>
                                            {{$item->desc}}
                                        </td>-->
                                        <td>
                                            {{$item->venue}}
                                        </td>
                                        <td>
                                            {{$item->training_for}}
                                        </td>
                                       <!--<td>
                                            {{$item->acton}}
                                        </td> 
                                         <td>
                                            {{$item->fname}} ({{$item->rname}})
                                        </td>-->
                                                      <td>
                                            {{$item->start_date}} to {{$item->end_date}}
                                        </td>

                                        <td>{{$item->testmarks}}</td>

                                          {{-- <td style="display: none"><form class="form-horizontal" method="POST" action="{{ route('admin.trainings.upload_certi')}}" enctype="multipart/form-data">
                                            <input type="hidden" name="_token" value="{{csrf_token()}}">
                   
                                             <div class="cert{{$item->id}}">
                                             <a href="{{url('/storage/uploads/training_certificates/'.$item->id.'/'.$item->certificate)}}" target="_BLANK" class="spanfile">{{$item->certificate}}</a>
                                         <?php if($item->certificate){
                                             ?>
                                            <span class="btn btn1 btn-success" onclick="javascript:$('.certi_<?php echo $item->id;?>').show();$('.cert<?php echo $item->id;?>').hide();">Change</span>
                                             <?php }else{?>
                                            <span class="btn btn1 btn-success" onclick="javascript:$('.certi_<?php echo $item->id;?>').show();$('.cert<?php echo $item->id;?>').hide();">Upload</span>
                                             <?php } ?>  
                                             </div>
                                         <div class="certi_{{$item->id}}" style="display:none">
                                         <input type="hidden" name="attendance_id" value="{{base64_encode($item->attendance_id)}}">
                                         <input type="hidden" name="crt_id" value="{{base64_encode($item->id)}}">
                                         <input  class="form-control docsFile " name="certificate" type="file" tid="{{$item->id}}" accept="application/pdf" >
                                         <span class="text-danger">Format:PDF | MAXSIZE:500KB</span><br>
                                         <button class="btn btn1 btn-success uploadCertificate" name="upload" type="submit">Upload</button>   
                                         <span class="btn btn1 btn-danger text-white" onclick="javascript:$('.certi_<?php echo $item->id;?>').hide();$('.cert<?php echo $item->id;?>').show();" >Back</span>   
                                        </div>
                                        </form>
                                        </td>  --}}
                                        <td>{!! $item->group_photo !!}</td>                                         
                                        <td>
<!--                                            <a href="{{url('user/view')}}?trainings={{$item->id}}" class="btn btn-xs btn-warning mb-1">View Detail</a>-->
                                            <!-- <a onclick="javascript:viewDetails('{{$item->id}}');"  class="btn btn-xs btn-warning mb-1 viewDetails" data-id="{{$item->id}}">View Detail</a>
                                            -->
                                            <a onclick="javascript:viewDetails('{{ $item->id }}');" class="btn btn-xs btn-warning mb-1 viewDetails" data-id="{{ $item->id }}">View Details</a>             
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
<div class="modal fade bd-example-modal-lg crt_details" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLongTitle">Training View</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body training-view-modal">
                
            </div>

            {{-- Training Material --}}
                <div class="modal-body ">
                    <label class="text-center"><b>Training Material</b></label>
                <table id="materialTable" class="table table-bordered table-striped  dt-select newmytable">
                    <thead>
                        <tr>
                            <th style="width: 10px;" class="text-center">@lang('labels.general.sr_no')</th>
                            <th>Date</th>
                            <th>Duration</th>
                            <th>Title</th>
                            <th>Resource Person</th>
                            <th>Training Material</th>
                        </tr>
                    </thead>
                    <tbody>

                    </tbody>
                </table>
                </div>
        </div>
    </div>
</div>

@endsection

@push('after-scripts')
   <!-- <script src="{{asset('plugins/amigo-sorter/js/amigo-sorter.min.js')}}"></script> --><script>
    
    function fileSizeValidate(fdata) {
            var maxSize = '500';
         if (fdata.files && fdata.files[0]) {
                        var fsize = fdata.files[0].size/1024;
                        if(fsize > maxSize) {
                            alert('Maximum file size exceed, This file size is: ' + fsize.toFixed(2) + "KB.\nMax Size: 500KB");
                            fdata.value="";
                        } else {
                            return true;
                        }
            }
        }
        function fileExtValidate(fdata) {
        var filePath = fdata.value;
        var validExt = ".pdf";
        var getFileExt = filePath.substring(filePath.lastIndexOf('.') + 1).toLowerCase();
        var pos = validExt.indexOf(getFileExt);
        if(pos < 0) {
            alert("This file is not allowed, please upload valid file.\nSupported Format: PDF");
            fdata.value="";
        } else {
            return true;
        }
        }
	</script>
    <script>


        $(document).ready(function () {
            
            $(".docsFile").change(function () {
	    if(fileExtValidate(this)) {
	    	 if(fileSizeValidate(this)) {
                return true;
	    	 }else{
                 return false;
             }	 
	    }else{
                 return false;
             }    
    });
		var yearId = '';
		$("#yearFromDb").on("change", function(){
			$('#attended_tbody').empty();
			
			yearId = $(this).val();
			//alert(yearId);
			var route = '{{route('admin.trainings.attended_ajax')}}';
            var APP_URL='{{ url('/')}}';
			$.ajax({
				 url: route,
				 type: "GET",
				 dataType: 'json',
				 data:{ year_id:yearId,_token:"{{csrf_token()}}" },
				 success: function(response){
					 var resultData = response.data;
                    
					 //alert(response)<td>"+row.acton+"</td><td>"+row.fname+" "+row.rname+"</td>;
					 var bodyData = '';
					 var i=1;
                    if(resultData.length>0){  
					$.each(resultData,function(index,row){
                        //console.log(row);
                        var cert='.cert'+row.id;
                        var certi='.certi_'+row.id;
                        var showupload="$('"+certi+"').show();$('"+cert+"').hide();";
                        var backupload="$('"+cert+"').show();$('"+certi+"').hide();";
						bodyData+="<tr>";
						
                        bodyData+="<td>"+ i++ +"</td><td>"+row.trainingcategory+"</td><td>"+row.mode_of_training+"</td><td>"+row.title+"</td><td>"+row.venue+"</td><td>"+row.training_for+"</td><td>"+row.start_date+" to "+row.end_date+"</td>";
                        // bodyData+='<form class="form-horizontal" method="POST" action="'+APP_URL+'/user/upload_certi" enctype="multipart/form-data">'+'<input type="hidden" name="_token" value="{{csrf_token()}}">'+'<div class="cert'+row.id+'">';                                              
                                         
                        //                      if(row.certificate!=""){
                        //                         bodyData+='<a href="'+APP_URL+'/storage/uploads/training_certificates/'+row.id+'/'+row.certificate+'" target="_BLANK" class="spanfile">'+row.certificate+'</a>';
                                                
                        //                         bodyData+='<span class="btn btn1 btn-success" onclick="'+showupload+'">Change</span>';
                        //                      }else{
                        //                         bodyData+='<span class="btn btn1 btn-success" onclick="'+showupload+'">Upload</span>';
                        //                       }
                        //                       bodyData+='</div>'+ '<div class="certi_'+row.id+'" style="display:none">'+'<input type="hidden" name="attendance_id" value="'+window.btoa(row.attendance_id)+'">'+    '<input type="hidden" name="crt_id" value="'+window.btoa(row.id)+'">'+' <input  class="form-control docsFile " name="certificate" type="file" tid="'+row.id+'" accept="application/pdf" >'+  ' <span class="text-danger">Format:PDF | MAXSIZE:500KB</span><br>'+  '<button class="btn btn1 btn-success uploadCertificate" name="upload" type="submit">Upload</button> '+   '<span class="btn btn1 btn-danger text-white" onclick="'+backupload+'" >Back</span> '  +' </div>'+'</form>';

                        
                                        bodyData+="</td><td class='text-center'>"+row.marks+"</td><td class='text-center'>"+row.group_photo+"</td><td><a onclick='javascript:viewDetails("+row.id+");' class='btn btn-xs btn-warning mb-1 viewDetails' data-id="+row.id+">View Detail</a></td>";
                                        
                    	bodyData+="</tr>";
					})
                    }else{
                        bodyData+="<tr>";

                            bodyData+="<td colspan='11' style='text-align:center'>No data available in table</td>";
                            bodyData+="</tr>";
                    }
					$("#attended_tbody").append(bodyData);
				 }
			});
		});

        $('#myTable').DataTable({
                processing: true,
                serverSide: false,
                iDisplayLength: 10,
                retrieve: true,


                columnDefs: [
                    {"width": "10%", "targets": 0},
                ]

            });
	});


    //  Trainign Matrial 
    $(document).on('hidden.bs.modal','.crt_details', function(event) {
            $('#materialTable').DataTable().clear().draw();
              $('#materialTable').DataTable().destroy();
         });
        $(document).on('click', '.viewDetails', function() {
            var APP_URL = {!!json_encode(url('/')) !!};
            var trainignid = $(this).attr('data-id');
            var route =  APP_URL + '/user/get-material/' + trainignid ;
            console.log(route);
            $('#materialTable').DataTable({
                processing: true,
                serverSide: true,
                iDisplayLength: 10,
                retrieve: true,
                dom: 'lfBrtip<"actions">',
                buttons: [{
                        extend: 'csv',
                        exportOptions: {
                            columns: [0,1, 2, 3, 4, 5]

                        }
                    },
                    {
                        extend: 'pdf',
                        exportOptions: {
                            columns: [0,1, 2, 3, 4, 5]
                        }
                    },
                    'colvis'
                ],
                "ajax": {
                    "url": route,
                    "dataType": "json",
                    "type": "GET",
                    // "data":{ materialId:materialId,_token:"{{ csrf_token() }}" }
                },

                "columns": [{
                        data: "DT_RowIndex",
                        name: 'DT_RowIndex'
                    },
                    {
                        data: "session_date",
                        name: 'session_date'
                    },
                    {
                        data: "duration",
                        name: 'duration'
                    },
                    {
                        data: "title",
                        name: 'title'
                    },
                    {
                        data: "resource_person",
                        name: 'resource_person'
                    },
                    // {data: "speaker_state", name: 'speaker_state'},
                    {
                        data: 'action',
                        name: 'action'
                    }
                ],
                @if (request('show_deleted') != 1)
                    columnDefs: [{
                            "width": "5%",
                            "targets": 0
                        },
                        {
                            "className": "text-center",
                            "targets": [0]
                        }
                    ],
                @endif
                columnDefs: [{
                        "width": "auto",
                        "targets": 1
                    },
                    {
                        "className": "dg_dashboard_second_crt_user newuser",
                        "targets": [1]
                    }
                ],
                createdRow: function(row, data, dataIndex) {
                    $(row).attr('data-entry-id', data.id);


                }

            });
        });

            
        function viewDetails(id){
            
            $.ajax({
                url: 'crt-details-ajax/'+id,
                type: "GET",
                dataType: "json",
                success:function(data) {
                    var html = "";
                    html +='<div class="container-fluid">';
                        html +='<div class="row mb-2">';
                            html +='<div class="col-md-2 m-0 p-0"><b><label>Training Title :</label></b></div>';
                            html +='<div class="col-md-4 m-0 p-0"><p>'+ data.title +'</p></div>';
                            html +='<div class="col-md-2 m-0 p-0"><b><label>Department : </label></b></div>';
                            html +='<div class="col-md-4 m-0 p-0"><p>'+ data.department_name +'</p></div>';
                        html +='</div>';
                        html +='<div class="row mb-2">';
                            html +='<div class="col-md-2 m-0 p-0"><b><label>Description :</label></b></div>';
                            html +='<div class="col-md-10 m-0 p-0"><p>'+ data.description +'</p></div>';
                        html +='</div>';
                        html +='<div class="row mb-2">';
                            html +='<div class="col-md-2 m-0 p-0"><b><label>Track :</label></b></div>';
                            html +='<div class="col-md-4 m-0 p-0"><p>'+ data.track +'</p></div>';
                            html +='<div class="col-md-2 m-0 p-0"><b><label>Category Name : </label></b></div>';
                            html +='<div class="col-md-4 m-0 p-0"><p>'+ data.category +'</p></div>';
                        html +='</div>';
                        html +='<div class="row mb-2">';
                            html +='<div class="col-md-2 m-0 p-0"><b><label>Year :</label></b></div>';
                            html +='<div class="col-md-4 m-0 p-0"><p>'+ data.year +'</p></div>';
                            html +='<div class="col-md-2 m-0 p-0"><b><label>State : </label></b></div>';
                            html +='<div class="col-md-4 m-0 p-0"><p>'+ data.state +'</p></div>';
                        html +='</div>';
                        html +='<div class="row mb-2">';
                            html +='<div class="col-md-2 m-0 p-0"><b><label>City :</label></b></div>';
                            html +='<div class="col-md-4 m-0 p-0"><p>'+ data.city +'</p></div>';
                            html +='<div class="col-md-2 m-0 p-0"><b><label>Venue : </label></b></div>';
                            html +='<div class="col-md-4 m-0 p-0"><p>'+ data.venue +'</p></div>';
                        html +='</div>';
                        html +='<div class="row mb-2">';
			if(data.designfun==1){
                            html +='<div class="col-md-2 m-0 p-0"><b><label>Designation :</label></b></div>';
                            html +='<div class="col-md-4 m-0 p-0"><p>'+ data.designation +'</p></div>';
                        }else{
                            html +='<div class="col-md-2 m-0 p-0"><b><label>Functional Role :</label></b></div>';
                            html +='<div class="col-md-4 m-0 p-0"><p>'+ data.fn_role +'</p></div>';                       
                        }
                            html +='<div class="col-md-2 m-0 p-0"><b><label>Timing : </label></b></div>';
                            html +='<div class="col-md-4 m-0 p-0"><p>'+ data.timing +'</p></div>';
                        html +='</div>';
                        html +='<div class="row mb-2">';
                            html +='<div class="col-md-2 m-0 p-0"><b><label>Training For :</label></b></div>';
                            html +='<div class="col-md-4 m-0 p-0"><p>'+ data.training_for +'</p></div>';
                            html +='<div class="col-md-2 m-0 p-0"><b><label>Training Type : </label></b></div>';
                            html +='<div class="col-md-4 m-0 p-0"><p>'+ data.training_type +'</p></div>';
                        html +='</div>';
                        html +='<div class="row mb-2">';
                        html +='<div class="col-md-2 m-0 p-0"><b><label>Nomination From Office : </label></b></div>';
                            html +='<div class="col-md-4 m-0 p-0"><p>'+ data.nomination_office +'</p></div>';
                            html +='<div class="col-md-2 m-0 p-0"><b><label>Last Nomination :</label></b></div>';
                            html +='<div class="col-md-4 m-0 p-0"><p>'+ data.lastnominne +'</p></div>';
                        html +='</div>';
                        html +='<div class="row mb-2">';
                            html +='<div class="col-md-2 m-0 p-0"><b><label>Start Date : </label></b></div>';
                            html +='<div class="col-md-4 m-0 p-0"><p>'+ data.start_date +'</p></div>';
                            html +='<div class="col-md-2 m-0 p-0"><b><label>End Date :</label></b></div>';
                            html +='<div class="col-md-4 m-0 p-0"><p>'+ data.end_date +'</p></div>';
                         html +='</div>';
                        html +='<div class="row mb-2">';
                            html +='<div class="col-md-2 m-0 p-0"><b><label>Feedback :</label></b></div>';
                            html +='<div class="col-md-4 m-0 p-0"><p>'+ data.feedback +'</p></div>';
                        html +='</div>';
                        html +='<div class="row mb-2">';
                            html +='<div class="col-md-2 m-0 p-0"><b><label>Agenda :</label></b></div>';
                    html +='</div>';
                        // html +='<div class="row mb-2">';
                        // html += data.agenda;
                        // html +='</div>';
                        html +='<div class="row mb-2">';
                        //    html += '<a href="{{URL::to('/')}}/user/agendaPDF?crt='+data.id+'" class="btn btn-xs btn-success mb-1 viewDetails" data-id="">Download PDF</a>';
                        html +='</div>';
                    html +='</div>';
                    
                    $(".training-view-modal").html(html);
                    $(".crt_details").modal('show');
                }
            });

        }

        
    </script>
@endpush

