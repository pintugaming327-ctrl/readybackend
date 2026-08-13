@extends('backend.layouts.app')
@section('title', __('labels.backend.approvals.material_title').' | '.app_name())
@section('content')
<?php 
    $currentYear = date("Y");
    $selectYear = '0';
    // foreach($year as $y){
    //     if($y->year == $currentYear){
    //         $selectYear = $y->id;
    //     }
    // }
?>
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
        width: 0;cursor: pointer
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
        width: 0;cursor: pointer
    }
    /* .card {
        height: calc(79vh - -30px);
    }
    .table-responsive{
        height:     calc(77vh - 145px);
    } */
    .inner.show{
        max-height: 250px !important;
    }
</style>

    <div class="card">
        <div class="card-header">
                <h3 class="page-title d-inline">@lang('labels.backend.approvals.material_title')</h3>
           
			
        </div>
        <div class="card-body">
            <div class="row" style="margin-bottom: 1%;"> 
                <div class="col-md-3">
                    <p>Year<span class="recontrol-label require"></span></p>   
                    <select name="training_year[]" id="training_year" class="form-control selectpicker" title="Select Year" multiple="multiple" data-live-search="true" data-actions-box="true">    
                    @foreach($year as $y)
                        <option value="{{$y->id}}">{{$y->year}}</option>
                        @endforeach
                    </select>
                </div>
                
                <div class="col-md-3">
                    <p>Track<span class="recontrol-label require"></span></p>   
                    <select class="form-control selectpicker" name="track[]" id="track" multiple="multiple"  title="Select Track" data-live-search="true" data-actions-box="true">
                        @foreach($track as $y)
                            <option value="{{$y->id}}">{{$y->name}}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3">
                    <p>Domain<span class="recontrol-label require"></span></p>   
                    <select class="form-control selectpicker" name="domain[]" id="domain" multiple="multiple" title="Select Domain" data-live-search="true" data-actions-box="true">
                    </select>
                </div>
                
               <div class="col-md-2">
                    <p style="padding-top:15px;"></p>   
                    <input type="button" name="search_btn" id="search_btn" value="Search" class="btn btn-success" >
                </div>
            </div>
            <div class="row">
                <div class="col-12">
                  
                    <div class="table-responsive">
                        <div class="d-block">
                            <ul class="list-inline">
                                <li class="list-inline-item">
                                    <a href="{{ route('admin.trainings.index') }}"
                                       style="{{ request('show_deleted') == 1 ? '' : 'font-weight: 700' }}">{{trans('labels.general.all')}}</a>
                                </li>
                                |
                                <li class="list-inline-item">
                                    <a href="{{ route('admin.trainings.index') }}?show_deleted=1"
                                       style="{{ request('show_deleted') == 1 ? 'font-weight: 700' : '' }}">{{trans('labels.general.trash')}}</a>
                                </li>
                            </ul>
                        </div>


                        <table id="myTable"
                               class="table table-bordered table-striped  dt-select newmytable">
                            <thead>
                            <tr>
                                <th>@lang('labels.general.sr_no')</th>
                                <th>Training/Event Name</th>
                                <th>Duration</th>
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
        </div>
    </div>
</div>
@endsection

@push('after-scripts')

<script>

    $('#track').on('change', function() {
    var track_id = $(this).val();
    var year_id = $("#training_year").val();
    if (track_id) {
        $.ajax({
            url: '{{ route('admin.trainings.getDomain') }}',
            type: "GET",
            data: { 'track_id': track_id },
            success: function(data) {
                var $domainSelect = $('#domain');
                $domainSelect.empty();
                $.each(data, function(k, v) {
                    $domainSelect.append('<option value="' + v.id + '" data="' + v.name + '">' + v.name + '</option>');
                });
                $domainSelect.selectpicker('refresh');
            },
            error: function(xhr, status, error) {
                console.error('AJAX error:', error);
            }
        });
    }
});



    $(document).on("click",'#search_btn', function(){
        var track_id = $('#track').val();
        var year_id = $('#training_year').val(); 
        var domain = $('#domain').val(); 
        if(year_id == ''){
            alert("Please Select Year!");
            return false;
        }
        if ($('#track').val() == ''){
            alert("Please Select Track!");
            return false;
        }
        if ($('#domain').val() == ''){
            alert("Please Select Domain!");
            return false;
        }
        viewAllData(track_id, year_id, domain);
    });


    function viewAllData(track_id, year_id, domain) {
        $('#myTable').DataTable().clear();
        $('#myTable').DataTable().destroy();
        var route = '{{ route('admin.trainings.full_archived_training') }}';
        var show_deleted = 0;

    // DataTable initialization
    var dataTable = $('#myTable').DataTable({
        processing: true,
        serverSide: true,
        iDisplayLength: 10,
        retrieve: true,
        dom: 'lfBrtip<"actions">',
        buttons: [
            {
                extend: 'csv',
                exportOptions: { columns: [1, 2, 3] }
            },
            {
                extend: 'pdf',
                exportOptions: { columns: [1, 2, 3] }
            },
            'colvis'
        ],
        ajax: {
            url: route,
            type: "POST",
            data: {
                'track_id': track_id,
                'year_id': year_id,
                'domain': domain,
                'show_deleted': show_deleted,
                '_token': "{{ csrf_token() }}"
            },
        },
        columns: [
            { data: "DT_RowIndex", name: 'DT_RowIndex' },
            { data: "title", name: 'title' },
            { data: "duration", name: 'duration' },
            { data: "material", name: 'material' },
        ],
    });
   
}

    </script>


<script>
$(document).ready(function(){
$("#accordion").on("hide.bs.collapse show.bs.collapse", e => {
  $(e.target)
    .prev()
    .find("i:last-child")
    .toggleClass("fa-minus fa-plus");
});
});
</script>

@endpush