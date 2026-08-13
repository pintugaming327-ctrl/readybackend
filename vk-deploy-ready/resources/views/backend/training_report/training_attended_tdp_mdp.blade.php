@extends('backend.layouts.app')
@section('title', __('labels.backend.attended.title').' | '.app_name())
@section('content')
<style>
	.select2-container--default .select2-selection--multiple:before {
    content: ' ';
    display: block;
    position: absolute;
    border-color: #888 transparent transparent transparent;
    border-style: solid;
    border-width: 5px 4px 0 4px;
    height: 0;
    right: 6px;
    margin-left: -4px;
    margin-top: -2px;top: 50%;
    width: 0;
	
}

.select2-container--open .select2-selection--multiple:before {
    content: ' ';
    display: block;
    position: absolute;
    border-color: transparent transparent #888 transparent;
    border-width: 0 4px 5px 4px;
    height: 0;
    right: 6px;
    margin-left: -4px;
    margin-top: -2px;top: 50%;
    width: 0;
	
}
</style>
<div class="card">
    <div class="card-header">
        <h3 class="page-title d-inline">E-learning Course Completion Status of Officers from {{$state_name ?? ''}}</h3>
    </div>
    <div class="filterPanel f-box">
       @if($state_id==44)
	   <div class="row">
					<div class="col-md-3">
                        <p><strong>Year</strong><span class="recontrol-label require"></span></p>                
                        <select class="form-control select2"  name="training_year" id="training_year">
                            @foreach($year as $y)
                            <option value="{{$y->mandatory_year}}">{{$y->mandatory_year}}</option>
                            @endforeach
                        </select>
                    </div>
					
         <div class="col-md-3">
       <p><strong>State</strong><span class="recontrol-label require"></span></p>
        
		<select class="form-control selectpicker" required="true" name="state" data-toggle="dropdown" id="state" title="Select State" multiple="multiple" data-live-search="true" data-actions-box="true">
		 
		 @foreach($states as $st)
           <option value="{{$st->id}}">{{$st->state}}</option>
           @endforeach
          </select>
            </div>
            <div class="col-md-3">
                <p style="padding-top:15px;"></p>
                 <input type="button" name="b1" id="b1" value="Search" class="btn btn-success" >
            </div>
        </div>
	@endif	
	</div>

    <div class="card-body">
        <div class="row">
            <div class="col-12">
                <div class="table-responsive">
                    <table id="myTable" class="table table-bordered table-striped  dt-select newmytable">
                        <thead>
                            <tr>
                                <th rowspan="3" class="sorting">S.No</th>
                                <th rowspan="3">Emp Code</th>
                                <th rowspan="3">Emp Name</th>
                                <th rowspan="3">Designation</th>
                                <th rowspan="3">Email</th>
                                <th rowspan="3">Place of Posting</th>
                                <th colspan="4" class="sorting" style="padding-left:130px;">Mandatory Courses Completed</th>
                                <th rowspan="3">Other Courses Completed</th>
                                <th rowspan="3">Total No. of Courses Completed</th>
                            </tr>
                            <tr>
                                <th colspan="2" class="sorting" style="padding-left:90px;">TDP</th>
                                <th colspan="2" class="sorting" style="padding-left:120px;">MDP</th>
                            </tr>
                            <tr>
                                <th>General</th>
                                <th>As per Work Area</th>
                                <th>Part I. Mandatory Courses</th>
                                <th>Part II. Courses for Selection</th>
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
@endsection
@push('after-scripts')


<script>

document.addEventListener('DOMContentLoaded', function() {
    // Training Year
    var select_state = document.getElementById('state');
    $(select_state).selectpicker('selectAll');
 

});

$(document).ready(function() {
    getData();
});
 $(document).on("click",'#b1', function(){
	 var state = $('#state').val();
	 if(state == '' ){
	alert("Please Select State to Search Data!");
	return false;
	}

	var training_year = $('#training_year').val();
	 getData(state,training_year);
	}); 
	
	
function getData(state = '', training_year = '') {
        var trainingTitle = "TDP and MDP";
        $('#myTable').DataTable().clear();
        $('#myTable').DataTable().destroy();
        var route = '{{route('admin.attendees-search-tdp-mdp-getdata')}}';
        var columnsButton = [0, 1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11];
   
   // DataTable initialization
		var dataTable = $('#myTable').DataTable({
		"bDestroy":true,
             dom: 'l<"clear">Bfrtip',
                scrollY:460,
                    scroller:{
                        rowHeight:460,
                    },
                    scrollX:true,
                    fixedHeader:true,
                    scrollCollapse:true,
                    paging:true,
                    serverSide: false,
                    iDisplayLength: 50,  
                    lengthMenu: [[50,100,500, -1], [50,100,500, "All"]],
                    searching: true,
                    filter: true,
				buttons: [
				{
                extend: 'excel',
                title: trainingTitle,
                exportOptions: {
                columns: columnsButton,
				page: 'all',
                }
				},
				{
                extend: 'csv',
                title: trainingTitle,
                exportOptions: {
				columns: columnsButton,
                },
				
				},
				{
                extend: 'pdf',
                orientation: 'landscape',
                exportOptions: {
                columns: columnsButton,
                },

				},
				{
                extend: 'print',
                exportOptions: {
                columns: columnsButton
                }
				},
            
        ],
        ajax: {
            url: route,
            type: "GET",
            data: {
                'state': state,
				'training_year' : training_year,
                '_token': "{{ csrf_token() }}"
            },
        },
        columns: [
        {data: "DT_RowIndex", name: 'DT_RowIndex'},
        {data: "empcode", name: 'empcode'},
        {data: "name", name: 'name'},
        {data: "designationname", name: 'designationname'},
        {data: "email", name: 'email'},
        {data: "place_of_posting", name: 'place_of_posting'},
        {data: "tdp_mandatory_courses_compl", name: 'tdp_mandatory_courses_compl'},
        {data: "tdp_mandatory_courses_asperworkarea_compl", name: 'tdp_mandatory_courses_asperworkarea_compl'},
        {data: "mdp_mandatory_courses_compl", name: 'mdp_mandatory_courses_compl'},
        {data: "mdp_mandatory_sel_courses_compl", name: 'mdp_mandatory_sel_courses_compl'},
        {data: "other_courses_completed", name: 'other_courses_completed'},
        {data: "totalcourses", name: 'totalcourses'},
    ],
    });
}

$('select[name="state"]').on('change', function() {
			$('#myTable').DataTable().clear();
			$('#myTable').DataTable().destroy();
        }); 
$('select[name="training_year"]').on('change', function() {
			$('#myTable').DataTable().clear();
			$('#myTable').DataTable().destroy();
			$('select[name="state"]').selectpicker('deselectAll');
			
        });	
</script>
@endpush