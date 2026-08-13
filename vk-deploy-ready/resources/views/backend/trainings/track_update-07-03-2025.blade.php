@extends('backend.layouts.app')
@section('title', __('labels.backend.approvals.title').' | '.app_name())
@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="page-title d-inline">Other Pending Nominations</h3>
        <div>
            <p style="color:#000">
                <?php if (!empty($crt_details->title) && !empty($crt_details->start_date)  && !empty($crt_details->end_date)) { ?>
                    <b>Training Name :</b> {{$crt_details->title}}<br />
                    <?php $duration = date("d-m-Y", strtotime($crt_details->start_date)) . ' to ' . date("d-m-Y", strtotime($crt_details->end_date)); ?>
                    <b>Training Duration :</b> {{$duration}}<br />
                    <b>Last Date of Approval :</b> {{date("d-m-Y", strtotime($crt_details->last_approval))}}
                <?php } ?>
            </p>
        </div>
        <div class="float-right">
                    <a href="{{ route('admin.trainings.training_list') }}" class="btn btn-success">@lang('labels.backend.crts.view')</a>
                </div>
    </div>
    
    <div class="card-body">
        <div class="row">
            <div class="col-12">
                <div class="col-lg-8">
                    @if(count($approval))
                    <div id="selectid">
                        <button type="button" class="btn btn-info"><input type="checkbox" id="select_all" /> Select all</button>
                        <span class="button_display">
                            <button type="button" class="btn btn-success viewSelected" stat="1">Approve</button>
                        </span>
                        <br>
                            <br>
                    </div>
                    @endif
                </div>
                <div class="table-responsive">
                   

                    <table id="myTable" class="table table-bordered table-striped  dt-select newmytable">
                        <thead>
                            <tr>
                                <th>Select</th>
                                <th>@lang('labels.general.sr_no')</th>
                                <th>Emp Code</th>
                                <th>Employee Name</th>
                                <th>Email</th>
                                <!-- <th>Phone</th> -->
                                <th>Designation</th>
                                <th>Date of Last Promotion</th>
                                <th>Superannuation Date</th>    
                                <th>Place Of Posting</th>
                                <th>State</th>
                                <th>Pending At</th>
                                <th>Pending At Email</th>
                                <th>Recieved Date & Time</th>
                                <th>Work Experience</th>


                            </tr>
                        </thead>
                        <tbody>
                            @foreach($approval as $k=>$v)
                            <tr>
                                <td><input type='checkbox' name='crtid[]' class='checkbox' onclick='javascript: checkdata(this);' data_id2='{{ $v->id}}' value='{{$v->id}}' /></td>
                                <td>{{$k+1}}</td>
                                <td>{{$v->emp_code}}</td>
                                <td>{{$v->first_name.' '.$v->last_name}}</td>
                                <td>{{$v->email}}</td>
                                <td>{{$v->designation}}</td>
                                <td>{{date('d-m-Y',strtotime($v->designation_from))}}</td>
                                <td>{{ \Carbon\Carbon::parse($v->superannuation_date)->format('d-m-Y') }}</td>
                                <td>{{$v->place_of_posting}}</td>
                                <td>{{$v->state}}</td>
                                <td>{{$v->rep_first_name.' '.$v->rep_last_name}}<br>@if($v->role_id==4) (Reporting Officer) @elseif($v->role_id==3) (State Training Coordinator) @endif</td>
                                <td>{{$v->rep_email}}</td>
                                <td>{{date('d-m-Y H:i:s',strtotime($v->action_on))}}</td>
                                <td>
                                    @if (!empty($v->workex_text_content))
                                        <span class="d-inline-block popover2" data-trigger="hover" data-toggle="popover" data-content="{{$v->workex_text_content}}">
                                            <button class="btn btn-primary" style="pointer-events: none;" type="button" disabled>Details</button>
                                        </span>
                                    @endif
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
                <div class="errorBox">

                </div>
            <div class="container-fluid">
                        <div class="row md-2">
                            <div class="col-md-2 m-0 p-0"><b><label>Employee Details :</label></b></div>
                    </div>
                        <div class="row md-2 viewTable">
                        </div>
                        <div class="row md-2 form-group ">
                 	<b><label class ="control-label">Supporting Document</b>
                        <span class="form-text text-muted">Only .pdf files max: 1024KB</span>
                 <input class="form-control  " id="letterofappr" name="letterofappr" type="file" accept="application/pdf" >
                        </div>
                        <div class="row md-2 apstatus">
                        </div>
                   </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('after-scripts')

<script type="text/javascript">
   
$(function () {
  $('[data-toggle="popover"]').popover()
});
       
$('.viewSelected').on('click',function(){
            var stat= $(this).attr('stat');
        if(stat==1){
            $('.apstatus').html('<button  class="btn btn-success approve" onclick="allapproved()" data-id="">Approve Request</button>');
        }else{
            $('.apstatus').html('<button class="btn btn-danger reject" onclick="allreject()" data-id="">Reject Request</button>');
        }  
       var detHtml = "";
        detHtml += '<table class="table table-bordered table-striped">'+
                    '<thead>'+
                        '<td>Emp Code</td>'+
                        ' <td>Employee Name</td>'+
                        ' <td>Email</td>'+
                        ' <td>Designation</td>'+
                        ' <td>Place of Posting</td>'+ 
                        ' <td>State</td>'+ 
                        ' <td>Pending At</td>'+
                        ' <td>Pending At Email</td>'+
                        ' <td>Recieved Date</td>'+                        
                    '</thead>';
                    detHtml+='<tbody>';                   
                    var checkboxtr = $('input[name="crtid[]"]').parents("tr");
                    var val = "";
                    var countCheck=0;
                    $.each(checkboxtr, function (index, value) {
                        if(value.children[0].children[0].checked){
                        detHtml += '<tr>'+ '<td>'+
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
                                        '</td>'+
                                        '<td>'+
                                        value.children[8].innerText+
                                        '</td>'+
                                        '<td>'+
                                        value.children[9].innerText+
                                        '</td>'+
                                        '<td>'+
                                        value.children[10].innerText+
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

</script>

<script type="text/javascript">
    function allapproved() {
        var checkboxes = document.getElementsByName('crtid[]');

        var val = "";
        for (var i = 0, n = checkboxes.length; i < n; i++) {
            if (checkboxes[i].checked) {
                val += "," + checkboxes[i].value;
            }
        }

        val = val.substring(1);

        var APP_URL = '{!!json_encode(url("/")) !!}';        
        var formData = new FormData();
        if( document.getElementById("letterofappr").files.length == 1 ){
            formData.append( 'letterofappr',document.getElementById('letterofappr').files[0]);
        }
        formData.append('val',val);
        formData.append('crt_id',<?php echo $_REQUEST['crt']?>);

        $.ajax({
            url: 'partialapprove-ajax',
            headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            type: 'POST',
            data: formData,
            async: false,
            cache: false,
            contentType: false,
            enctype: 'multipart/form-data',
            processData: false, 
            dataType: "json",           
            success: function (response) {
                if(response.status==false){
                    alert(response.emperror);
                }else{
                    location.reload();
                }        
               
            },
            error: function (response) {
                response = response.responseJSON;
                let alertbox = `<div class="alert alert-danger"><ul>`;
                let errorList = ``;
                console.log(response);
                Object.keys(response?.errors).forEach(key => {
                    response?.errors[key].forEach(message => {
                        console.log(message);
                        errorList += `<li>${message}</li>`;
                    });
                });
                alertbox += errorList + `</ul></div>`;
                $('.errorBox').html(alertbox);
            },
        });
      

    }

</script>

<script>
    function viewDetails(id) {
        $.ajax({
            url: 'crt-details-ajax/' + id,
            type: "GET",
            dataType: "json",
            success: function(data) {
                var html = "";
                html += '<div class="container-fluid">';
                html += '<div class="row mb-2">';
                html += '<div class="col-md-2 m-0 p-0"><b><label>Training Title :</label></b></div>';
                html += '<div class="col-md-4 m-0 p-0"><p>' + data.title + '</p></div>';
                html += '<div class="col-md-2 m-0 p-0"><b><label>Department : </label></b></div>';
                html += '<div class="col-md-4 m-0 p-0"><p>' + data.department_name + '</p></div>';
                html += '</div>';
                html += '<div class="row mb-2">';
                html += '<div class="col-md-2 m-0 p-0"><b><label>Description :</label></b></div>';
                html += '<div class="col-md-10 m-0 p-0"><p>' + data.description + '</p></div>';
                html += '</div>';
                html += '<div class="row mb-2">';
                html += '<div class="col-md-2 m-0 p-0"><b><label>Track :</label></b></div>';
                html += '<div class="col-md-4 m-0 p-0"><p>' + data.track + '</p></div>';
                html += '<div class="col-md-2 m-0 p-0"><b><label>Category Name : </label></b></div>';
                html += '<div class="col-md-4 m-0 p-0"><p>' + data.category + '</p></div>';
                html += '</div>';
                html += '<div class="row mb-2">';
                html += '<div class="col-md-2 m-0 p-0"><b><label>Year :</label></b></div>';
                html += '<div class="col-md-4 m-0 p-0"><p>' + data.year + '</p></div>';
                html += '<div class="col-md-2 m-0 p-0"><b><label>State : </label></b></div>';
                html += '<div class="col-md-4 m-0 p-0"><p>' + data.state + '</p></div>';
                html += '</div>';
                html += '<div class="row mb-2">';
                html += '<div class="col-md-2 m-0 p-0"><b><label>City :</label></b></div>';
                html += '<div class="col-md-4 m-0 p-0"><p>' + data.city + '</p></div>';
                html += '<div class="col-md-2 m-0 p-0"><b><label>Venue : </label></b></div>';
                html += '<div class="col-md-4 m-0 p-0"><p>' + data.venue + '</p></div>';
                html += '</div>';
                html += '<div class="row mb-2">';
                if (data.designfun == 1) {
                    html += '<div class="col-md-2 m-0 p-0"><b><label>Designation :</label></b></div>';
                    html += '<div class="col-md-4 m-0 p-0"><p>' + data.designation + '</p></div>';
                } else {
                    html += '<div class="col-md-2 m-0 p-0"><b><label>Functional Role :</label></b></div>';
                    html += '<div class="col-md-4 m-0 p-0"><p>' + data.fn_role + '</p></div>';
                }
                html += '<div class="col-md-2 m-0 p-0"><b><label>Timing : </label></b></div>';
                html += '<div class="col-md-4 m-0 p-0"><p>' + data.timing + '</p></div>';
                html += '</div>';
                html += '<div class="row mb-2">';
                html += '<div class="col-md-2 m-0 p-0"><b><label>Training For :</label></b></div>';
                html += '<div class="col-md-4 m-0 p-0"><p>' + data.training_for + '</p></div>';
                html += '<div class="col-md-2 m-0 p-0"><b><label>Training Type : </label></b></div>';
                html += '<div class="col-md-4 m-0 p-0"><p>' + data.training_type + '</p></div>';
                html += '</div>';
                html += '<div class="row mb-2">';
                html += '<div class="col-md-2 m-0 p-0"><b><label>Nomination From Office : </label></b></div>';
                html += '<div class="col-md-4 m-0 p-0"><p>' + data.nomination_office + '</p></div>';
                html += '<div class="col-md-2 m-0 p-0"><b><label>Last Nomination :</label></b></div>';
                html += '<div class="col-md-4 m-0 p-0"><p>' + data.lastnominne + '</p></div>';
                html += '</div>';
                html += '<div class="row mb-2">';
                html += '<div class="col-md-2 m-0 p-0"><b><label>Start Date : </label></b></div>';
                html += '<div class="col-md-4 m-0 p-0"><p>' + data.start_date + '</p></div>';
                html += '<div class="col-md-2 m-0 p-0"><b><label>End Date :</label></b></div>';
                html += '<div class="col-md-4 m-0 p-0"><p>' + data.end_date + '</p></div>';
                html += '</div>';
                html += '<div class="row mb-2">';
                html += '<div class="col-md-2 m-0 p-0"><b><label>Feedback :</label></b></div>';
                html += '<div class="col-md-4 m-0 p-0"><p>' + data.feedback + '</p></div>';
                html += '</div>';
                html += '<div class="row mb-2">';
                html += '<div class="col-md-2 m-0 p-0"><b><label>Agenda :</label></b></div>';
                html += '<div class="col-md-4 m-0 p-0"><p>' + data.agendaPDF + '</p></div>';
                html += '</div>';
                html += '<div class="row mb-2">';
                html += data.agenda;
                html += '</div>';
                html += '<div class="row mb-2">';
                html += '<a href="{{URL::to(' / ')}}/user/agendaPDF?crt=' + data.id + '" class="btn btn-xs btn-success mb-1 viewDetails" data-id="">Download PDF</a>';
                html += '</div>';
                html += '</div>';

                $(".training-view-modal").html(html);
                $(".crt_details").modal('show');
            }
        });
    }

    $(document).ready(function() {
        $('.button_display').hide();
        $('#select_all').on('click', function() {
            $('.checkbox').prop('checked', $(this).prop('checked'));
            if (this.checked) {
                $('.button_display').show();
            } else {
                $('.button_display').hide();
            }
        });

        $('#myTable').DataTable({
            processing: true,
            serverSide: false,
            iDisplayLength: 50,  
            lengthMenu: [[50,100,500, -1], [50,100,500, "All"]],
            retrieve: true,


            columnDefs: [{
                "width": "10%",
                "targets": 0
            }, ],
            drawCallback: function(){
                            $('.paginate_button').on('click', function(){
                                            $('#select_all').prop('checked',false);
                                });  
                            }
            

        });
        

    });
    function checkdata(element) {  
    if($('.checkbox:checked').length == $('.checkbox').length){
            $('#select_all').prop('checked',true);   
        }else{
            $('#select_all').prop('checked',false);
        }
        if($('.checkbox:checked').length>0){
            $('.button_display').show();         
        }else{
            $('.button_display').hide();          

        }
}
  
</script>



@endpush