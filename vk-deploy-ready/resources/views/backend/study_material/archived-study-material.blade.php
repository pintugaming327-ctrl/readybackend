@extends('backend.layouts.app')
@section('title', __('labels.backend.studyMaterial.title').' | '.app_name())
@section('content')
<style>
    .doc-width{
        width: 30%;
    }
    .action-width{
        width: 14%;
    }
    .sr-width{
        width: 30px;
    }
    div#loader-img {
        margin-left: 48%;
        margin-top: 2%;
    }
    .view-del-btn{
        width: 23%;
        padding: 3px 35px 10px 1px;
        margin-top: 7px;
    }
    .view-del-icon{
        background: white;
        border-radius: 50% 10% 20%;
        border: 1px solid white;
        padding: 0px 3px 0px 3px;
        cursor: pointer; 
        position: absolute;
        margin-left: -22px;
        margin-top: 7px;

    }
    
    a.btn-danger.view-del-icon {
        color: red !important;
        font-weight: bold;
    &:hover {
        color: white !important; 
        
    } 
}



</style>

    <div class="card">
        <div class="card-header">
                <h3 class="page-title d-inline">@lang('labels.backend.studyMaterial.title')</h3>
           
        </div>
        <div class="card-body">
            <div class="row"> 
                <div class="col-12">
                    <div class="table-responsive">
                        

                        <table id="myTable"
                               class="table table-bordered table-striped @if(auth()->user()->isAdmin()) @if ( request('show_deleted') != 1 ) dt-select @endif @endcan">
                            <thead>
                            <tr>
                            <th>@lang('labels.general.sr_no')</th>
                                <th>Title</th>
                                <th>Title in Hindi</th>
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


@endsection

@push('after-scripts')
    <script>


var table; // Declare table globally

$(document).ready(function () {
    // DataTable initialization
    table = $('#myTable').DataTable({
        processing: true,
        serverSide: false,
        iDisplayLength: 10,
        retrieve: true,
        dom: 'lfBrtip<"actions">',
        buttons: [],
        ajax: '{{ route('admin.study_material.archived-study-material-data') }}',
        columns: [
            {data: 'DT_RowIndex', name: 'DT_RowIndex',class: 'sr-width'},
            {data: 'title', name: 'title'},
            {data: 'title_hindi', name: 'title_hindi'},
            {data: 'action', name: 'action', class: 'action-width'}
        ],
    });

   
});
    </script>

@endpush