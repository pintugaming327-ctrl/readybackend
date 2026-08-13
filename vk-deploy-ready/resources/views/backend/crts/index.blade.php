@extends('backend.layouts.app')
@section('title', __('labels.backend.crts.title').' | '.app_name())
@section('content')

<div class="card">
    <div class="card-header">
        <h3 class="page-title d-inline">@lang('labels.backend.crts.title')</h3>
        <div class="float-right">
            <a href="{{ route('admin.crt.create') }}"
               class="btn btn-success">@lang('strings.backend.general.app_add_new')</a>&nbsp;&nbsp;
               @if ($logged_in_user->isAdmin() || $logged_in_user->can('user-is-hq-admin'))
            <button class="btn btn-primary float-right ml-auto">
                <a href="{{asset('course_list/Training-Calendar-2025-26-FINAL.pdf')}}" style="color:white;" target="_blank"  class="dnldbtn">
            <i class="fas fa-download"></i>Training Calendar 2025-26
                </a></button>
                @endif

        </div>
    </div>
    <div class="card-body">
        <div class="row"> 
            <div class="col-12"> 
                <div class="table-responsive">
                    

                    <table id="myTable"
                           class="table table-bordered table-striped  dt-select ">
                        <thead>
                            <tr>

                               

                                <th>@lang('labels.general.sr_no')</th>
                                <th>Financial Year</th>
                                <th>@lang('labels.backend.crts.fields.categoryname')</th>                                
                                <th>@lang('labels.backend.crts.fields.statename')/@lang('labels.backend.crts.fields.cityname')/@lang('labels.backend.crts.fields.venu')</th>
                                <th>@lang('labels.backend.crts.fields.title')</th>
                                <th>@lang('labels.backend.crts.fields.timing')</th>
                                <th>@lang('labels.backend.crts.fields.duration')</th>
  				<th>@lang('labels.backend.crts.fields.last_date_nomination')</th>
                                <th>@lang('labels.backend.crts.fields.training_for')</th>
                                <th>@lang('labels.backend.crts.fields.nomination_required')</th>

                               
                                <th>@lang('strings.backend.general.actions')</th>
                                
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
<!-- Modal -->
<div id="resourceModal" class="modal fade " role="dialog">
  <div class="modal-dialog modal-lg">

    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title">Details</h4>
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        
      </div>
      <div class="modal-body">
        <h5>Resource Person Details</h5>
        <table class='table table-bordered'>
            <thead>
                <tr>
                    <th>Internal Resource Person</th>
                    <th>External Resource Person(Institute / Industry)</th>
                    <th>External Resource Person(Faculty)</th>
                </tr>   
            </thead>    
            <tbody class="resourceperson">
            </tbody>
        </table>

        <h5>Coordinators Details</h5>
        <table class='table table-bordered'>
            <thead>
                <tr>
                    <th>Internal Resource Person</th>
                    <th>External Resource Person(Institute / Industry)</th>
                    <th>External Resource Person(Faculty)</th>
                </tr>

            </thead>
            <tbody class="coordinatos">
            </tbody>
        </table>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
      </div>
    </div>

  </div>
</div>

<!-- Modal -->
<div id="designationModal" class="modal fade " role="dialog">
  <div class="modal-dialog">

    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title">Designation Details</h4>
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        
      </div>
      <div class="modal-body">
        <ul class="designation">
        </ul>    
       </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
      </div>
    </div>

    </div>
</div>
<div id="roleModal" class="modal fade " role="dialog">
  <div class="modal-dialog">

    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title">Functional Role Details</h4>
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        
      </div>
      <div class="modal-body">
        <ul class="role">
        </ul>    
       </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
      </div>
    </div>

</div>
</div>

<!-- Traning upload Modal -->
<div class="modal fade"  id="group_photo_upload" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header text-center btn-primary">
                <h4 class="modal-title white-text w-100 font-weight-bold py-2">Training Group Photo Upload</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="alert " id="responseMsg"></div>
            <form action="" method="POST" enctype="multipart/form-data" id="groupPhotoupload">
                @csrf
                <input type="hidden" name="training_id" id="training_id">
                <div class="modal-body">
                    <div class="row">
                        <div class="col-12">
                            <div class="form-group ">
                                <label class="control-label require">Upload File <span class="text-danger">(file size must be maximum 300 kb)</span></label>
                                <input type="file" name="file" id="file" placeholder="Please select jpeg or jpg file only" class="form-control-file" accept="image/jpeg,image/jpg" required>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer justify-content-center">
                    <button type="submit" class="btn btn-primary officeoreder-submit">Submit</button>
                </div>

                <div class="form-group">
                    <div class="progress">
                        <div class="progress-bar progress-bar-striped progress-bar-animated bg-danger" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100" style="width: 0%"></div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>  
@endsection

@push('after-scripts')
<script type="text/javascript">
function resourceval(id){
  var base_url = '{{url('')}}';
  $.ajax({
            url: base_url+'/user/crt/resource-details/'+id,
            type: "GET",
            dataType: "json",
            success:function(response) {              
              $(".resourceperson").empty();
              $(".coordinatos").empty();
              $.each(response, function(stdkey, stdValue) {
                $.each(stdValue, function(key, val) {
                if(stdkey=="resourceperson"){
                    var data = "<tr><td>"+val.first_name+" "+val.last_name+" <br>"+val.emp_code+"</td><td>"+val.iname+"<br>"+val.phone+"<br>"+val.email+"<br>"+val.address+"</td><td>"+val.name+"<br>"+val.role+"<br>"+val.designation+"</td></tr>";
                    $(".resourceperson").append(data);
                }else{
                    var datas = "<tr><td>"+val.fname+" "+val.lname+" <br>"+val.ecode+"</td><td>"+val.iiname+"<br>"+val.iphone+"<br>"+val.iemail+"<br>"+val.iaddress+"</td><td>"+val.faname+"<br>"+val.frole+"<br>"+val.fdesignations+"</td></tr>";
                    $(".coordinatos").append(datas);
                }
                
                });  
              });
              $('#resourceModal').modal('show');
            }      
    });
}
</script>


<script type="text/javascript">
function designations(id){
  var base_url = '{{url('')}}';
  $.ajax({
            url: base_url+'/user/crt/designations-details/'+id,
            type: "GET",
            dataType: "json",
            success:function(response) {              
              $(".designation").empty();
              $.each(response, function(stdkey, stdValue) {
                var datas = "<li>"+stdValue.designation+" </li>";
                    $(".designation").append(datas);
              });
              $('#designationModal').modal('show');
            }      
    });
}
function roles(id){
  var base_url = '{{url('')}}';
  $.ajax({
            url: base_url+'/user/crt/roles-details/'+id,
            type: "GET",
            dataType: "json",
            success:function(response) {              
              $(".role").empty();
              $.each(response, function(stdkey, stdValue) {
                var datas = "<li>"+stdValue.role_name+" </li>";
                    $(".role").append(datas);
              });
              $('#roleModal').modal('show');
            }      
    });
}
</script>

<script>

    $(document).ready(function () {
        var route = '{{route('admin.crt.get_data')}}';       

        $('#myTable').DataTable({
            processing: true,
            serverSide: false,
            iDisplayLength: 50,
            lengthMenu: [[50,100,500, -1], [50,100,500, "All"]],
            retrieve: true,
            dom: 'lfBrtip<"actions">',
            buttons: [
                {
                    extend: 'csv',
                    exportOptions: {
                        columns: [ 1, 2, 3, 4, 5, 6, 7,8,9 ]

                    }
                },
                {
                    extend: 'pdf',
                    exportOptions: {
                        columns: [ 1, 2, 3, 4, 5, 6, 7,8,9 ]
                    }
                },
                'colvis'
            ],
            ajax: route,
            columns: [
               
                {data: "DT_RowIndex", name: 'DT_RowIndex'},
                {data: "yearname", name: 'yearname'},   
                {data: "categoryname", name: 'categoryname'},  
                {data: "state_city_venue", name: 'state_city_venue'},  

                {data: "title", name: 'title'},                  
                {data: "timing", name: 'timing'},
                {data: "duration", name: 'duration'},
		{data: "last_date_nomination", name: 'last_date_nomination'},
                {data: "training_for", name: 'training_for'},
                {data: "nomination_required", name: 'nomination_required'},
                {data: "actions", name: 'actions'}
            ],
            @if(request('show_deleted') != 1)
                columnDefs: [
                    {"width": "5%", "targets": 0},
                    {"className": "text-center", "targets": [0]}
                ],
            @endif

            createdRow: function (row, data, dataIndex) {
                $(row).attr('data-entry-id', data.id);
            }
        });
       
    });


    $('#group_photo_upload').on('show.bs.modal', function(event) {
            var filtre = $(event.relatedTarget).attr('data-trainid');
            $("#training_id").val(filtre);
        });
        $('#group_photo_upload').on('hidden.bs.modal', function(event) {
            $('#groupPhotoupload')[0].reset();
            $('#responseMsg').hide();
        });



        /***** upload Training group Photo file  */
        $(document).on('submit',"#groupPhotoupload", function(e) {
          var table= $('#myTable').DataTable();
            e.preventDefault();
            var choice = confirm('Confirm Submission? you will not be able to edit it further');
            if (choice === true) {
            var eventButton = $(this);
            var files = $('#file')[0].files;
            var formStaticData = $(this).serializeArray();
            var data = new FormData();
            $.each(formStaticData, function(key, input) {
                data.append(input.name, input.value);
            });
            data.append('file', files[0]);
            $.ajax({
                url: "{{ route('admin.traininggroupphoto.store') }}",
                data: data,
                method: 'post',
                dataType: 'json',
                processData: false,
                contentType: false,
                beforeSend: function() {
                    var percentage = '0';
                },
                uploadProgress: function(event, position, total, percentComplete) {
                    var percentage = percentComplete;
                    $('.progress .progress-bar').css("width", percentage + '%', function() {
                        return $(this).attr("aria-valuenow", percentage) + "%";
                    })
                },
                complete: function(xhr) {

                    $('.officeoreder-submit').prop("disabled", false);
                    table.ajax.reload(null, false);
                    
                },
                success: function(response) {
                    if (response.success == 1) {
                        $('#responseMsg').removeClass("alert-danger");
                        $('#responseMsg').addClass("alert-success");
                        $('#responseMsg').html(response.message);
                        $('#responseMsg').show();
                        $('.officeoreder-submit').prop("disabled", true);
                        
                    }
                    $('#responseMsg').show();
                    $('#groupPhotoupload')[0].reset();
                },


                error: function(xhr) {
                    $('#responseMsg').removeClass("alert-success");
                    $('#responseMsg').addClass("alert-danger");
                    const responses = xhr.responseJSON.errors;
                    $.each(responses, function(i, v) {

                        $('#responseMsg').html(v);

                    });
                    $('#responseMsg').show();


                }
            });
          }
          $('.officeoreder-submit').prop("disabled", false);
          $('.officeoreder-submit').removeAttr("disabled")
        });


</script>

@endpush