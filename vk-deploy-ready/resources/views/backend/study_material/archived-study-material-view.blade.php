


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
            <h3 class="page-title d-inline">{{$doc_name}}</h3>
            <div class="float-right">
                <a href="{{ route('admin.study_material.archived-study-material') }}"
                    class="btn btn-success" style="margin-left:5px">@lang('labels.backend.studyMaterial.view')</a>
            </div>
        </div>
        <div class="card-body">
            <div class="row"> 
                <div class="col-12">
                    <div class="table-responsive">
                        <div class="d-block">
                            <ul class="list-inline">
                                <li class="list-inline-item">
                                    <a href="{{ route('admin.masterTrainingWithdrawType.index') }}"
                                       style="{{ request('show_deleted') == 1 ? '' : 'font-weight: 700' }}">{{trans('labels.general.all')}}</a>
                                </li>
                                |
                                <li class="list-inline-item">
                                    <a href="{{ route('admin.masterTrainingWithdrawType.index') }}?show_deleted=1"
                                       style="{{ request('show_deleted') == 1 ? 'font-weight: 700' : '' }}">{{trans('labels.general.trash')}}</a>
                                </li>
                            </ul>
                        </div>

                        <table id="myTable"
                               class="table table-bordered table-striped ">
                            <thead>
                            <tr>
                            <th>@lang('labels.general.sr_no')</th>
                                <th>Title</th>
                                <th>Title in Hindi</th>
                                <th>File</th>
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
    $('#responseMsg').hide();
    table = $('#myTable').DataTable({
        processing: true,
        serverSide: false,
        iDisplayLength: 10,
        retrieve: true,
        dom: 'lfBrtip<"actions">',
        buttons: [],
        ajax: "{{ route('admin.study_material.archived-study-material-doc',['study'=>$document_id]) }}",
        columns: [
            {data: 'DT_RowIndex', name: 'DT_RowIndex', class: 'sr-width'},
            {data: 'sub_title', name: 'sub_title'},
            {data: 'sub_title_hindi', name: 'sub_title_hindi'},
            {data: 'view_doc', name: 'view_doc'},
        ]
    });
});     

    </script>

@endpush