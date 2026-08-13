@extends('backend.layouts.app')
@section('title', __('Live Users').' | '.app_name())


@section('content')

<div class="card">
    <div class="card-header">
        <h3 class="page-title d-inline">Live users</h3>
       
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-12">
                <div><button class="btn btn-primary float-right" id="refreshTable">Refresh</button></div>
                <div class="table-responsive">
                   

                    <table
                           class="table table-bordered table-striped @if(auth()->user()->isAdmin()) @if ( request('show_deleted') != 1 ) dt-select @endif @endcan" id="livedata" >
                        <thead>
                            
                        <th>S.no</th>
                        <th>Full name</th>
                        <th>Email</th>
                        <th>State</th>
                        <th>Designation</th>
                        <th>Status</th>
                              
                        </thead>
                        <tbody>
                        <?php 
                        $sr_no=1;
                      foreach ($users as $user ) {     
                             $name=$user->first_name.' '.$user->last_name;
                             $email=$user->email;
                             $city=$user->city;
                             $designation=$user->designation;
                        ?>

                        <tr>
                         <td><?=$sr_no;?></td>
                         <td><?=$name;?></td>
                         <td><?=$email;?></td>
                         <td><?=$city;?></td>
                         <td><?=$designation;?></td>
                         <td style="color:green;">Online</td>
                        </tr>
                         
                      <?php $sr_no++; } ?>

                        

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

    $(document).ready(function () {
       $('#livedata').DataTable({
        "scrollX":false,
       });
        $('#refreshTable').off().on('click',function(){
            $(this).attr('disabled',true);
            $('#livedata').DataTable().clear();
            $('#livedata').DataTable().destroy();
            var table = $('#livedata').DataTable({
            "processing": true,
            "scrollX":false,
            lengthMenu: [[10,25,50,100, -1], [10,25,50,100, "All"]],
            "ajax":{
                "url": "{{route('admin.liveAjax')}}",
                "dataType": "json",
                "type": "POST",
                "data":{ _token: "{{csrf_token()}}"}
                },
                
            "columns": [
          
                    { "data": "sno" },
                    { "data": "full_name" },
                    { "data": "email" },
                    { "data": "state" },
                    { "data": "designation" },
                    { "data": "status",
                      'createdCell':  function (td, cellData, rowData, row, col) {
                            $(td).css('color', 'green');  
                        }, 
                    },
                    
            ],
            "order": [[3, 'asc']],
            "drawCallback": function( settings ) {
                $('#refreshTable').attr('disabled',false);
            }
            });
        
        });
    });
        
</script>

@endpush