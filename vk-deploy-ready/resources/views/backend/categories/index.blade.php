
@extends('backend.layouts.app')

@section('title', __('labels.backend.categories.title').' | '.app_name())
@push('after-styles')
<style>
            .form-check-input{
            height: 20px;
            width: 20px;
        }
        .loader,
        .loader:before,
        .loader:after {
        border-radius: 50%;
        }
        .loader {
        color: #ea6b6b;
        font-size: 11px;
        text-indent: -99999em;
        margin: 0px;
        position: relative;
        width: 10em;
        height: 10em;
        box-shadow: inset 0 0 0 1em;
        -webkit-transform: translateZ(0);
        -ms-transform: translateZ(0);
        transform: translateZ(0);
        }
        .loader:before,
        .loader:after {
        position: absolute;
        content: '';
        }
        .loader:before {
        width: 5.2em;
        height: 10.2em;
        background: #fff;
        border-radius: 10.2em 0 0 10.2em;
        top: -0.1em;
        left: -0.1em;
        -webkit-transform-origin: 5.1em 5.1em;
        transform-origin: 5.1em 5.1em;
        -webkit-animation: load2 2s infinite ease 1.5s;
        animation: load2 2s infinite ease 1.5s;
        }
        .loader:after {
        width: 5.2em;
        height: 10.2em;
        background: #fff;
        border-radius: 0 10.2em 10.2em 0;
        top: -0.1em;
        left: 4.9em;
        -webkit-transform-origin: 0.1em 5.1em;
        transform-origin: 0.1em 5.1em;
        -webkit-animation: load2 2s infinite ease;
        animation: load2 2s infinite ease;
        }
        @-webkit-keyframes load2 {
        0% {
            -webkit-transform: rotate(0deg);
            transform: rotate(0deg);
        }
        100% {
            -webkit-transform: rotate(360deg);
            transform: rotate(360deg);
        }
        }
        @keyframes load2 {
        0% {
            -webkit-transform: rotate(0deg);
            transform: rotate(0deg);
        }
        100% {
            -webkit-transform: rotate(360deg);
            transform: rotate(360deg);
        }
        }
</style>
@endpush
@section('content')

    <div class="card">
        <div class="card-header">

                <h3 class="page-title d-inline">@lang('labels.backend.categories.title')</h3>
                <div class="float-right">
                    <a href="{{ route('admin.categories.create') }}"
                       class="btn btn-success">@lang('strings.backend.general.app_add_new')</a>
                </div>
                <div class="float-right mr-2">
                    <a href="{{ route('admin.categories.bulk_create') }}"
                       class="btn btn-success">Add Multiple</a>
                </div>
                <div class="float-right mx-2">
                    <button type="button"
                       class="btn btn-danger" data-toggle="modal" data-target="#bulkModal" type="button"  onClick="bulkActions()">Bulk Unpublish/Delete</button>
                </div>

        </div>
        <div class="card-body">
            <form id="bulkLessonActions" method="POST" action="{{route('admin.categories.mass-actions')}}">
            @csrf
            <input type='hidden' id='formMethod' name='method' value='1'>
                <div class="row">
                    <div class="col-12">
                        <div class="table-responsive">
                            
                            <table id="myTable"
                                class="table table-bordered table-striped  dt-select ">
                                <thead>
                                <tr>

                                    <th>@lang('labels.general.sr_no')</th>
                                    <th>@lang('labels.backend.categories.fields.name')</th>
                                    <th>@lang('labels.backend.categories.fields.slug')</th>                                    
                                    <th>Published</th>
                                    <th>@lang('strings.backend.general.actions')</th>
                                    
                                    <th>Bulk Actions</th>
                                </tr>
                                </thead>

                                <tbody>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>


    <div class="modal fade bd-example-modal-md" id="bulkModal" tabindex="-1" role="dialog" aria-labelledby="ModalCenterTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-md" role="document" style="max-width: 60%;margin-left: 25%;">
            <div class="modal-content">
            <div class="modal-header" style="background-color: #DA2D29;">
                <h5 class="modal-title" id="exampleModalLongTitle" style="color: white;">Bulk Actions on selected Categories: </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <h5>Do you Wish to Proceed:-</h5>   
                <br>
                <br>
                <table class="table table-striped table-bordered " id="selectedLessonsTable">
                <thead>
                    <tr>
                    <th>S.no</th>
                    <th>Category Name</th>
                    <th>Published</th>
                    </tr>
                </thead>
                <tbody>
                </tbody>
                </table>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            </div>
            </div>
        </div>
    </div>

@stop

@push('after-scripts')
<script>
$(document).ready(function(){
  $('body').prepend('<div class="processing_bg" style="background-color: #0000004d;height: 100%;width: 100%;position: fixed;z-index: 2000;display: flex;justify-content: center;align-items: center;"><div class="card loading" style="align-items: center;justify-content: center;display: flex;flex-direction: column;max-width: min-content;"><div class="card-body" style="text-align: center;"><div class="loader"></div>Processing ...</div></div></div>');
  $('.processing_bg').hide();
});
</script>
<script>
function processingLoader(){
    $('.processing_bg').show();
}
</script>
<script>
    function bulkActions(){
        $('#selectedLessonsTable tbody').html("");
        var rows = $('#myTable').find('tr');
        var sno = 1;
        var unpublishCount = 0;
        var totalCount;
        var displayMessage;
        $(rows).each(function (){
            if($(this).find('input').is(':checked')){
                var lessonName = $(this).find('.cat_name').text();
                var lessonPublishedStatus = $(this).find('.cat_status').text();
                (lessonPublishedStatus == 'No') ? unpublishCount++ : null;
                var row = "<tr><td>"+sno+"</td><td>"+lessonName+"</td><td>"+lessonPublishedStatus+"</td></tr>";
                $('#selectedLessonsTable tbody').append(row);
                sno++;
            }
        });
        $('.modal-footer').find('.btn-danger').remove();
        $('.modal-footer').find('.btn-warning').remove();
        if(unpublishCount != sno-1){
            displayMessage = 'Not All Selected Categories are Unpublished, you must unpublish all selected categories before deleting';
            var ButtonHtml = '<button type="Submit" id="bulkSubBtn" class="btn btn-warning" form="bulkLessonActions" onClick="processingLoader()">Unpublish Categories</button>'
            $('.modal-footer').append(ButtonHtml);
            $('.modal-body').children('h5').eq('0').html(displayMessage);
            $('#formMethod').val('1');
        }else{
            displayMessage = 'Ready to Delete Selected Lessons';
            if(unpublishCount != 0){
                var ButtonHtml = '<button type="Submit" id="bulkSubBtn" class="btn btn-danger" form="bulkLessonActions" onClick="processingLoader()">Delete Categories</button>'
            }
            $('.modal-body').children('h5').eq('0').html(displayMessage);
            $('.modal-footer').append(ButtonHtml);
            $('#formMethod').val('2');
        }
    }
</script>
    <script>

        $(document).ready(function () {
            var route = '{{route('admin.categories.get_data')}}';          

            $('#myTable').DataTable({
                processing: true,
                serverSide: false,
                iDisplayLength: 10,
                retrieve: true,
                dom: 'lfBrtip<"actions">',
                buttons: [
                    {
                        extend: 'csv',
                        exportOptions: {
                            columns: [ 1, 2, 3, 5 ]

                        }
                    },
                    {
                        extend: 'pdf',
                        exportOptions: {
                            columns: [ 1, 2, 3, 5 ]
                        }
                    },
                    'colvis'
                ],
                ajax: route,
                columns: [
                       
                    {
                        data: "DT_RowIndex", name: 'DT_RowIndex'
                    },
                    {data: "name", name: 'name', class: 'cat_name'},
                    {data: "slug", name: 'slug'},
                    //{data: "icon", name: 'icon'},
                    {data: "status", name: 'status', class: 'cat_status'},
                    {data: "actions", name: "actions"},
                    {data: "bulkActions", name: "checkboxes"}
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

    </script>

@endpush