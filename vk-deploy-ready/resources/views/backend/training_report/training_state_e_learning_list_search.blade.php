@extends('backend.layouts.app')
@section('title', __('labels.backend.state-eLearning.title').' | '.app_name())
@section('content')
<style>
.inner.show {
    max-height: 250px !important;
}
.text-center {
    text-align: center;
}
</style>
<div class="card">
    <div class="card-header">
        <h3 class="page-title d-inline">@lang('labels.backend.state-eLearning.title')</h3>
    </div>
    <div class="filterPanel f-box">
        <div class="row">
             <div class="col-md-5">
                <div class="row">
                    <h6>&nbsp; <b><u>Duration:</u></b></h6>
                    <div class="col-md-12">
                    </div>
                    <div class="col-md-0" style="margin-left: 2%;">
                        <label class="recontrol-label require"><b>From</b></label>
                    </div>
                    <div class="col-md-5">
                        <input class="form-control" id="from_date" name="from_date" type="date">
                    </div>

                    <div class="col-md-0">
                        <label class="recontrol-label require"><b>To</b></label>
                    </div>
                    <div class="col-md-5">
                        <input class="form-control" id="to_date" name="to_date" type="date">
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <p><strong>Track</strong><span class="recontrol-label require"></span></p>
                <select class="form-control selectpicker" name="track_id" id="track_id" multiple="multiple"
                    title="Select Track" data-live-search="true" data-actions-box="true">
                    @foreach($trackList as $y)
                    <option value="{{$y->id}}">{{$y->name}}</option>
                    @endforeach

                </select>

            </div>
            <div class="col-md-3">
                <p><strong>State</strong><span class="recontrol-label require"></span></p>
              
                <select class="form-control selectpicker" name="state_id" id="state_id" multiple="multiple"
                    title="Select State" data-live-search="true" data-actions-box="true">
                    @foreach($states as $s)
                    @if(auth()->user()->is_admin == 1 && $loginStateId == 44)
                    <option value="{{$s->id}}">{{$s->state}}</option>
                    @else
                    <option value="{{$s->id}}"  {{ $s->id == $loginStateId ? 'selected' : '' }}>{{$s->state}}</option>
                    @endif
                    @endforeach

                </select>

            </div>
           
            <div class="col-md-4">
                <p><strong>Cetegory</strong><span class="recontrol-label require"></span></p>
                <select class="form-control selectpicker" name="category_id" id="category_id" multiple="multiple"
                    title="Select Category" data-live-search="true" data-actions-box="true">

                </select>
            </div>

            <div class="col-md-6">
                <p><strong>Sub-Category</strong><span class="recontrol-label require"></span></p>
                <select class="form-control selectpicker" name="sub_category_id" id="sub_category_id"
                    multiple="multiple" title="Select sub-category" data-live-search="true" data-actions-box="true">


                </select>
            </div>
            <div class="col-md-2">
                <p style="padding-top:15px;"></p>
                <input type="button" name="b1" id="b1" value="Search" class="btn btn-success">
            </div>

        </div>

    </div>

    <div class="card-body">
        <div class="row">
            <div class="col-12">
                <div class="table-responsive">
                    <table id="myTable" class="table table-bordered table-striped  dt-select newmytable">
                        <thead>
                            <tr id="training_data">
                                <th>@lang('labels.general.sr_no')</th>
                                <th>EmpCode</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Designation</th>
                                <th>Superannuation Date</th>
                                <th>Place Of Posting</th>
                                <th>State</th>
                                <th>Course Name</th>
                                <th>Domain Name</th>
                                <th>Sub Domain Name</th>
                                <th>Completion Date</th>
                                <th>Course Id</th>
                                <th>Financial Year</th>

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

<script type="text/javascript">
    var APP_URL = {!! json_encode(url('/')) !!};

    $(document).ready(function() {
        $("#training_data").hide();
        $("#b1").click(function() {
            var stateId = $('#state_id').val();
            var subCategoryId = $('#sub_category_id').val();
            var from_date = $('#from_date').val();
            // alert(from_date);
            var to_date = $('#to_date').val();
            var track_id = $('#track_id').val();
            var category_id = $('#category_id').val();


            if (from_date == '' && to_date == '' && subCategoryId == '' && track_id == '' &&
                category_id == '' && stateId == '') {
                alert("Please Select State Track, Category, Duration and Sub-Category to Search Data!");
                return false;
            }
            if (stateId == '') {
                alert("Please Select State to Search Data!");
                return false;
            }
            if (from_date == '') {
                alert("Please Select From Date!");
                return false;
            }
            if (to_date == '') {
                alert("Please Select To Date!");
                return false;
            }
            if (track_id == '') {
                alert("Please Select Track to Search Data!");
                return false;
            }
            if (category_id == '') {
                alert("Please Select Category to Search Data!");
                return false;
            }

            if (subCategoryId == '') {
                alert("Please Select Sub-Category to Search Data!");
                return false;
            }
            if (from_date >= to_date) {
                alert("From Date can not greater than and equal to To Date!");
                return false;
            }
            if (subCategoryId == '' || subCategoryId == 'undefine') {
                $('#myTable').DataTable().clear();
                $('#myTable').DataTable().destroy();
                $("#training_data").hide();
                return false;
            }

            $("#training_data").show();
            var mainText = '';
            var columnsData = '';
            var columnsButton = '';
            var columnsPercentage = '';

            mainText = 'State Wise E-learning Course Completion Status \n';

            var Heading = mainText;

            columnsData = [{
                    data: "DT_RowIndex",
                    name: 'DT_RowIndex',
                    className: 'text-center'
                },
                {
                    data: "empcode",
                    name: 'empcode',
                    className: 'text-center'
                },
                {
                    data: "fullname",
                    name: 'fullname'
                },
                {
                    data: "email",
                    name: 'email'
                },
                {
                    data: "designation",
                    name: 'designation'
                },
                {
                    data: "superannuation_date",
                    name: 'superannuation_date',
                    className: 'text-center'
                },
                // {
                //     data: "mobile",
                //     name: 'mobile',
                //     className: 'text-center'
                // },
                {
                    data: "place_of_posting",
                    name: 'place_of_posting'
                },
                {
                    data: "stateName",
                    name: 'stateName'
                },
                {
                    data: "CourseTitle",
                    name: 'CourseTitle'
                },
                {
                    data: "domain_name",
                    name: 'domain_name'
                },
                {
                    data: "sub_domain_name",
                    name: 'sub_domain_name'
                },
                {
                    data: "completionDate",
                    name: 'completionDate',
                    className: 'text-center'
                },
                {
                    data: "course_id",
                    name: 'course_id',
                
                },

                {
                    data: "financial_year",
                    name: 'financial_year',
                
                },
            ];
            // columnsPercentage = ['3%', '4%', '10%', '10%', '10%', '6%', '10%', '9%', '8%', '8%', '8%',
            //     '8%', '8%', '8%'
            // ];
            columnsButton = [0, 1, 2, 3, 4, 5, 6, 7, 8, 9,10,11,12,13];

            var table = $('#myTable').DataTable({
                "bDestroy": true,
                dom: 'l<"clear">Bfrtip',
                scrollY: 460,
                scroller: {
                    rowHeight: 460,
                },
                scrollX: true,
                fixedHeader: true,
                scrollCollapse: true,
                paging: true,
                serverSide: false,
                iDisplayLength: 50,  
                lengthMenu: [[50,100,500, -1], [50,100,500, "All"]],
                searching: true,
                filter: true,

                ajax: {
                    url: APP_URL +
                        '/user/state-wise-e-learning-course-completion-status-listajax/' +
                        from_date + '/' + to_date + '/' + track_id + '/' + stateId + '/' +
                        category_id + '/' + subCategoryId,
                    type: 'GET',
                    data: function(d) {

                    },

                    error: function(xhr) {
                        // Handle validation errors
                        if (xhr.status === 422) {
                            var errors = xhr.responseJSON.errors;
                            displayErrors(errors);
                        }
                        if (xhr.status === 500) {
                            if (xhr.responseText) {
                                var response = JSON.parse(xhr.responseText);
                                if (response.error) {
                                    errorMessage = response.error;
                                    alert(errorMessage);
                                }
                            }
                            // alert(xhr.responseText);
                            $('#myTable').DataTable().clear();
                            $('#myTable').DataTable().destroy();
                            $("#training_data").hide();
                            return false;
                        }
                    }

                },




                columns: columnsData,
                buttons: [{
                        extend: 'excel',
                        title: Heading,
                        exportOptions: {
                            columns: columnsButton
                        }
                    },
                    {
                        extend: 'csv',
                        title: Heading,
                        exportOptions: {
                            columns: columnsButton
                        }
                    },
                    {
                        extend: 'pdfHtml5',
                        title: Heading,
                        orientation: 'landscape',
                        pageSize: 'A4',
                        customize: function(doc) {
                            doc.defaultStyle.fontSize = 8;
                            doc.content[1].table.widths = columnsPercentage;
                        },
                        exportOptions: {
                            columns: columnsButton,
                        },

                    },

                ],

            });

        });




        function displayErrors(errors) {
            var errorMessages = '';
            $.each(errors, function(key, messages) {
                $.each(messages, function(index, message) {
                    alert(message); // Display each error message as an alert
                });
            });
            $('#myTable').DataTable().clear();
            $('#myTable').DataTable().destroy();
            $("#training_data").hide();
            return false;
        }



        $('select[name="track_id"]').on('change', function() {
            var track_id = $(this).val();

            if (track_id) {
                $.ajax({
                    url: APP_URL + '/user/getCategory',
                    type: "GET",
                    data: {
                        'track_id': track_id
                    },
                    success: function(data) {
                        $('select[name="category_id"]').empty();
                        var $domainSelect = $('#category_id');
                        $domainSelect.empty();
                        $.each(data, function(k, v) {
                            $domainSelect.append('select[name="category_id"]')
                                .append('<option value="' + v.id + '" data="' + v
                                    .name + '">' + v.name + '</option>');
                        });
                        $domainSelect.selectpicker('refresh');
                    }
                });
            }
        });


        $('select[name="category_id"]').on('change', function() {
            var category_id = $('#category_id').val();
            var track_id = $('#track_id').val();

            $('#myTable').DataTable().clear();
            $('#myTable').DataTable().destroy();
            $("#training_data").hide();

            if (track_id != "" && category_id != "") {
                $.ajax({
                    url: APP_URL + '/user/getSubCategory/' + category_id + '/' + track_id,
                    type: "GET",
                    dataType: "json",
                    success: function(data) {
                        var $domainSelect = $('#sub_category_id');
                        $domainSelect.empty();
                        $('#myTable').DataTable().clear();
                        $('#myTable').DataTable().destroy();
                        $.each(data, function(key, val1) {
                            $domainSelect.append('select[name="sub_category_id"]')
                                .append('<option value="' + val1.id + '" data="' +
                                    val1.name + '">' + val1.name + '</option>');
                        });
                        $domainSelect.selectpicker('refresh');
                    }
                });
            }
        });

        $('select[name="state_id"]').on('change', function() {
            $('#myTable').DataTable().clear();
            $('#myTable').DataTable().destroy();
            $("#training_data").hide();
        });


        $('select[name="track_id"]').on('change', function() {
            // alert("aaaa");
            $('select[name="sub_category_id"]').empty();
            $("#sub_category_id").selectpicker("refresh");

            $('select[name="category_id"]').empty();
            $("#category_id").selectpicker("refresh");

            $('#myTable').DataTable().clear();
            $('#myTable').DataTable().destroy();
            $("#training_data").hide();
        });
        $('select[name="category_id"]').on('change', function() {
            $('select[name="sub_category_id"]').empty();
            $("#sub_category_id").selectpicker("refresh");

            $('#myTable').DataTable().clear();
            $('#myTable').DataTable().destroy();
            $("#training_data").hide();
        });
        $('input[type=date]').change(function() {

            // $('select[name="track_id"]').empty();
            // $("#track_id").selectpicker("refresh");

            // $('select[name="sub_category_id"]').empty();
            // $("#sub_category_id").selectpicker("refresh");

            // $('select[name="category_id"]').empty();
            // $("#category_id").selectpicker("refresh");

            $('#myTable').DataTable().clear();
            $('#myTable').DataTable().destroy();
            $("#training_data").hide();
        });

    });
</script>


@endpush