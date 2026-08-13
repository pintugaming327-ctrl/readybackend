@inject('request', 'Illuminate\Http\Request')
@extends('backend.layouts.app')
@section('title', __('labels.backend.lessons.title').' | '.app_name())
@push('after-styles')
<style>
        .heading-title {
	        font-weight: 500;
        }
        .subtit-container {
            display: flex;
            justify-content: flex-start;
            font-size: 22px;
        }
        .subtitle-textClass {
            font-weight: 500;
        }
        .red-text {
            color: #8c1711;
            font-weight: 600;
            flex: 1;
        }
        .course-text{
            flex: 1;
            font-weight: 500;
        }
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
            <h3 class="page-title d-inline">@lang('labels.backend.lessons.title')</h3>
            
                <div class="float-right">
                    <a href="{{ route('admin.lessons.create') }}@if(request('course_id')){{'?course_id='.request('course_id')}}@endif"
                       class="btn btn-success">@lang('strings.backend.general.app_add_new')</a>

                </div>
            
        </div>
        <div class="card-body">
        <form id="bulkLessonActions" method="POST" action="{{route('admin.lessons.bulk_actions')}}">
            @csrf
            <input type='hidden' id='formMethod' name='method' value='1'>
            <div class="row" style="display:flex; align-items:center;">
                <div class="col-12 col-lg-6 form-group">
                    {!! Form::label('course_id', trans('labels.backend.lessons.fields.course'), ['class' => 'control-label']) !!}
                    <!--
                    {!! Form::select('course_id', $courses,  (request('course_id')) ? request('course_id') : old('course_id'), ['class' => 'form-control js-example-placeholder-single select2 ', 'id' => 'course_id']) !!} -->
                    <select name="course_id" id="course_id" class="form-control js-example-placeholder-single select2" required>
                        @foreach ($courses as $key => $value)
                            <option value="{{ base64_encode($key) }}"
                            @if ($key == (base64_decode(request('course_id'))) ? base64_decode(request('course_id')) : old('course_id'))
                                selected="selected"
                            @endif
                            >{{ $value }}</option>
                        @endforeach
                    </select>
                </div>
                <button class="btn btn-warning float-right" style="height:min-content; margin-top:1em;margin-right: 15px;" data-toggle="modal" data-target="#bulkModal" type="button"  onClick="bulkActions()" >Bulk Actions</button>
                <!-- <button class="btn btn-danger float-right" style="height:min-content; margin-top:1em;margin-right: 15px;" type="submit" data-type='2' form="bulkLessonActions" disabled>Bulk Delete</button> -->

            </div>
            <div class="d-block">
                <ul class="list-inline">
                    <li class="list-inline-item">
                        <a href="{{ route('admin.lessons.index',['course_id'=>request('course_id')]) }}"
                           style="{{ request('show_deleted') == 1 ? '' : 'font-weight: 700' }}">{{trans('labels.general.all')}}</a>
                    </li>
                    |
                    <li class="list-inline-item">
                        <a href="{{trashUrl(request()) }}"
                           style="{{ request('show_deleted') == 1 ? 'font-weight: 700' : '' }}">{{trans('labels.general.trash')}}</a>
                    </li>
                </ul>
            </div>

            @if(request('course_id') != "" || request('show_deleted') != "")
                <div class="table-responsive">
                    <table id="myTable"
                           class="table table-bordered table-striped @can('lesson_delete') @if ( request('show_deleted') != 1 ) dt-select @endif @endcan">
                        <thead>
                        <tr>
                           
                            <th>@lang('labels.general.sr_no')</th>
                            <th>@lang('labels.backend.lessons.fields.title')</th>
                            <th>@lang('labels.backend.lessons.fields.published')</th>
                            <th>@lang('labels.backend.courses.fields.scormstatus')</th>
                            <th>@lang('labels.backend.courses.fields.coursemode')</th>
                           
                                <th>@lang('strings.backend.general.actions')</th>
                            
                            <th>Bulk-Actions</th>

                        </tr>
                        </thead>
                        <tbody>
                        </tbody>
                    </table>

                </div>
            @endif
        </form>
        </div>
    </div>


        <div class="modal fade bd-example-modal-md" id="bulkModal" tabindex="-1" role="dialog" aria-labelledby="ModalCenterTitle" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-md" role="document" style="max-width: 60%;margin-left: 25%;">
                <div class="modal-content">
                <div class="modal-header" style="background-color: #DA2D29;">
                    <h5 class="modal-title" id="exampleModalLongTitle" style="color: white;">Bulk Actions on selected Lessons: </h5>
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
                        <th>Lesson Name</th>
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
                var lessonName = $(this).children('td').eq('1').text();
                var lessonPublishedStatus = $(this).children('td').eq('2').text();
                (lessonPublishedStatus == 'No') ? unpublishCount++ : null;
                var row = "<tr><td>"+sno+"</td><td>"+lessonName+"</td><td>"+lessonPublishedStatus+"</td></tr>";
                $('#selectedLessonsTable tbody').append(row);
                sno++;
            }
        });
        $('.modal-footer').find('.btn-danger').remove();
        $('.modal-footer').find('.btn-warning').remove();
        if(unpublishCount != sno-1){
            displayMessage = 'Not All Selected Lessons are Unpublished, you must unpublish all selected lessons before deleting';
            var ButtonHtml = '<button type="Submit" id="bulkSubBtn" class="btn btn-warning" form="bulkLessonActions" onClick="processingLoader()">Unpublish Lessons</button>'
            $('.modal-footer').append(ButtonHtml);
            $('.modal-body').children('h5').eq('0').html(displayMessage);
            $('#formMethod').val('1');
        }else{
            displayMessage = 'Ready to Delete Selected Lessons';
            if(unpublishCount != 0){
                var ButtonHtml = '<button type="Submit" id="bulkSubBtn" class="btn btn-danger" form="bulkLessonActions" onClick="processingLoader()">Delete Lessons</button>'
            }
            $('.modal-body').children('h5').eq('0').html(displayMessage);
            $('.modal-footer').append(ButtonHtml);
            $('#formMethod').val('2');
        }
    }
</script>
    <script>

        $(document).ready(function () {
            var route = '{{route('admin.lessons.get_data')}}';


            @php
                
                $course_id = (request('course_id') != "") ? request('course_id') : 0;
            $route = route('admin.lessons.get_data',['course_id' => $course_id]);
            @endphp

            route = '{{$route}}';
            route = route.replace(/&amp;/g, '&');


            @if(request('course_id') != "")

            $('#myTable').DataTable({
                processing: true,
                serverSide: true,
                iDisplayLength: 10,
                retrieve: true,
                dom: 'lfBrtip<"actions">',
                buttons: [
                    {
                        extend: 'csv',
                        exportOptions: {
                            columns: [ 1, 2, 3, 4]
                        }
                    },
                    {
                        extend: 'pdf',
                        exportOptions: {
                            columns: [ 1, 2, 3, 4]
                        }
                    },
                    'colvis'
                ],
                ajax: route,
                columns: [
                        
                    {
                        data: "DT_RowIndex", name: 'DT_RowIndex'
                    },
                    {data: "title", name: 'title'},
                    {data: "published", name: "published"},
                    {data: "scormstatus", name: "scormstatus"},
                    {data: "coursemode", name: "coursemode"},
                    {data: "actions", name: "actions"},
                    {data: "bulkActions", name: "checkboxes"},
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

            @endif

           


            $(".js-example-placeholder-single").select2({
                placeholder: "{{trans('labels.backend.lessons.select_course')}}",
            });
            $(document).on('change', '#course_id', function (e) {
                var course_id = $(this).val();
                window.location.href = "{{route('admin.lessons.index')}}" + "?course_id=" + course_id
            });
        });


    </script>
@endpush