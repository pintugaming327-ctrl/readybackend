@extends('backend.layouts.app')
@section('title', __('labels.backend.elearningstatus.title').' | '.app_name())
@section('content')

<div class="card">
    <div class="card-header">
        <h3 class="page-title d-inline">@lang('labels.backend.elearningstatus.fields.title')</h3>
        
    </div>
    <div class="card-body">
        <div class="row"> 
            <div class="col-12">
                <div class="table-responsive">
                   <table class="table table-bordered table-stripe" id="myTable">
                        <thead>
                            <tr>
								<th>S.No.</th>
                                <th>Full Name</th>
								<th>Emp. Code</th>
                                <th>Email ID</th>
								<th>Action</th>
                            </tr>
                        </thead>
					   
					</table>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection


@push('after-scripts')
<script>
$(document).ready(function() {
	var APP_URL = {!! json_encode(url('/')) !!};
	var url_route = APP_URL+"/user/elarningstatus-list";
    var table = $('#myTable').DataTable( {
		"scrollX": true,
		"processing": true,
        
	    dom: 'lBfrtip',
        buttons: [
            'excel', 'pdf'
        ],
		"ajax":{
                     "url": url_route,
                     "dataType": "json",
                     "type": "get",
					},
        
        	"columns": [
            	{ "data": "sno" },
				{ "data": "name" },
            	{ "data": "empcode" },
				{ "data": "email" },
				{ "data": "action" },
			
				
			],
			"order": [[1, 'asc']]
		
	});	
} );
</script>	

@endpush