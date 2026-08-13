@extends('backend.layouts.app')
@section('title','Add/'. __('labels.backend.agenda.title').' | '.app_name())

@push('after-styles')
<link rel="stylesheet" type="text/css" href="{{asset('plugins/bootstrap-tagsinput/bootstrap-tagsinput.css')}}">

<style>
    .select2-container--default .select2-selection--single {
        height: 35px;
    }

    .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: 35px;
    }

    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 35px;
    }

    .bootstrap-tagsinput {
        width: 100% !important;
        display: inline-block;
    }

    .bootstrap-tagsinput .tag {
        line-height: 1;
        margin-right: 2px;
        background-color: #2f353a;
        color: white;
        padding: 3px;
        border-radius: 3px;
    }
</style>

@endpush

@section('content')
{{ html()->modelForm($agenda, 'PATCH', route('admin.agenda.update', $agendaDate))->class('form-horizontal')->acceptsFiles()->open() }}
<?php
$crt = 0;

if (isset($_GET['crt'])) {
    $crt = htmlentities($_GET['crt']);
}
?>
<input type="hidden" name="crt_id" value="<?php echo htmlentities($_GET['crt']); ?>" id="crtId">


<div class="card">
    <div class="card-header">
        <h3 class="page-title d-inline"> {{$crtTitle}} | {{$agendaDate}}</h3>
        <div class="float-right">
            <?php if ($officeLocation == 0 && $crts->training_for == "State") {
            } else { ?>
                <button class="btn btn-info  addMore" type="button">+ Add More</button>&nbsp;&nbsp;<?php } ?>
                <a href="{{ route('admin.agenda.index',['crt'=>$_GET['crt'],'date' => $agendaDate])}}" class="btn btn-danger  pull-right ">Back</a>

        </div>
    </div>
    <div class="card-body">
        @if ($message = Session::get('emperror'))
        <div class="alert alert-danger alert-block">
            <button type="button" class="close" data-dismiss="alert">�</button>
            <strong>{{ $message }}</strong>
        </div>
        @endif
        <div class="row">
            <div class="col-12">

                <div class="table-responsive">
                    <div class="d-block">
                        <ul class="list-inline">
                            <li class="list-inline-item">
                                <a href="{{ route('admin.trainings.index') }}" style="{{ request('show_deleted') == 1 ? '' : 'font-weight: 700' }}">{{trans('labels.general.all')}}</a>
                            </li>
                            |
                            <li class="list-inline-item">
                                <a href="{{ route('admin.trainings.index') }}?show_deleted=1" style="{{ request('show_deleted') == 1 ? 'font-weight: 700' : '' }}">{{trans('labels.general.trash')}}</a>
                            </li>
                        </ul>
                    </div>

                    <table id="myTable" class="table table-bordered table-striped  dt-select newmytable">
                        <thead>
                            <tr class="start">
                                <th>@lang('labels.general.sr_no')</th>
                                <th>Title</th>
                                <th>Date</th>
                                <th>From</th>
                                <th>To</th>
                                <th>Resource Type</th>
                                <th>Resource Person</th>
                                <th>Training Material</th>
                                <th>Course</th>
                                <th style="width:12%!important">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr class="rowstart" style="display:none">
                                <td>
                                    <input type="hidden" class="agendaId" name="agendaId" value="">
                                </td>
                                <td>
                                    {!! Form::text('title', old('title'), ['class' => 'form-control title restrict','placeholder' => trans('Enter Title'), 'required']) !!}
                                </td>
                                <td>
                                    {!! Form::text('agenda_date', old('agenda_date'), ['class' => 'form-control date agenda_date', 'placeholder' => trans('Agenda Date'), 'autocomplete' => 'off', 'required']) !!}
                                </td>
                                <td>
                                    {!! Form::text('session_duration_from', old('session_duration_from'), ['class' => 'form-control date session_duration_from', 'placeholder' => trans('Start Time'), 'autocomplete' => 'off', 'required']) !!}
                                </td>
                                <td>
                                    {!! Form::text('session_duration_to', old('session_duration_to'), ['class' => 'form-control date session_duration_to timepicker', 'placeholder' => trans('End Time'), 'autocomplete' => 'off', 'required']) !!}
                                </td>

                                <td>
                                    <select class="form-control speaker" name="speaker">
                                        <option value="">Please Select</option>
                                        <option value="0">Internal</option>
                                        <option value="1">External</option>
                                    </select>
                                </td>
                                <td>
                                    <select class="form-control resource_person" name="resource_person">
                                        <option value="">Please Select</option>
                                    </select>
                                </td>
                                <td>

                                    <span>
                                        <input class="form-control docsFile" name="files[]" type="file" accept="application/pdf" no="0" multiple="true">
                                        <div style="color:red;">* Upload pdf only
                                            @if(!empty($arrTraining))
                                            <div class="float-right">
                                                <h5><span class="badge badge-primary " onclick="createMail();">Add Existing</span></h5>
                                            </div>
                                            @endif
                                        </div>
                                    </span>
                                    <div class="output">
                                    </div>
                                    <div class="exAgenda">
                                    </div>
                                </td>
                                <td>
                                    <div class="myCourse">
                                    </div>
                                    <div class="xcourse">
                                    </div>
                                    <div class="float-right">
                                        <h5><span class="badge badge-primary " onclick="chooseCourse();">Add Course</span></h5>
                                    </div>
                                </td>
                                <td>
                                    <button class="btn btn-success update" type="submit">Add/Update</button>
                                    <button class="btn btn-danger text-white cancel" type="button"><i class="fa fa-trash"></i></button>
                                </td>
                            </tr>
                            @foreach ($agenda as $k=>$agd)
                            <tr class="row_{{$agd->id}}">
                                <td class="agentid"><?php echo ($k + 1); ?></td>
                                <td class="a_title"><?php echo $agd->title; ?></td>
                                <td class="a_date"><?php echo $agd->agenda_date; ?></td>
                                <td class="a_from"><?php echo $agd->session_duration_from; ?></td>
                                <td class="a_to"><?php echo $agd->session_duration_to; ?></td>
                                <td class="a_speaker" vl="{{$agd->speaker}}"><?php if ($agd->speaker == '0') {
                                                                                    echo "Internal";
                                                                                } elseif ($agd->speaker == '1') {
                                                                                    echo "External";
                                                                                } ?></td>
                                <td class="a_respr" vl="{{$agd->resourse_person}}"><?php
                                                                                    $resourse_person = "";
                                                                                    if ($agd->speaker == 0) {
                                                                                        $rps = $agd->resourse_person;
                                                                                        $resource_person = DB::table('resource_person')
                                                                                            ->join('users', 'resource_person.emp_code', 'users.emp_code')
                                                                                            ->where('resource_person.crt_training_id', $crtId)
                                                                                            ->where('resource_person.internalexternal', 0)
                                                                                            ->where('users.id', $rps)
                                                                                            ->value(DB::raw("CONCAT(users.first_name,' ',users.last_name) AS first_name"));
                                                                                    } elseif ($agd->speaker == 1) {
                                                                                        $rps = $agd->resourse_person;

                                                                                        $resource_person = DB::table('resource_person')
                                                                                            ->join('faculty', 'resource_person.faculty_id', 'faculty.id')
                                                                                            ->where('resource_person.crt_training_id', $crtId)
                                                                                            ->where('resource_person.internalexternal', 1)
                                                                                            ->where('faculty.id', $rps)
                                                                                            ->value('faculty.name');
                                                                                    }
                                                                                    echo $resource_person;
                                                                                    ?></td>
                                <td class="a_files"><?php
                                                    if ($agd->files != "") {
                                                        $files = unserialize($agd->files);
                                                        if (is_array($files)) {
                                                            foreach ($files as $file) {
                                                    ?>
                                                <span class="labelfile">
                                                    <a href="{{url('/storage/uploads/'.$file)}}" target="_BLANK" class="spanfile">{{$file}}</a>
                                                    &nbsp;
                                                    <span class="remove" title="remove" style="display:none;cursor:pointer">x</span>
                                                </span>
                                                <br />
                                    <?php
                                                            }
                                                        }
                                                    }
                                    ?>
                                </td>
                                <td>
                                    <?php

                                    if ($agd->courses != "") {
                                        $courses = unserialize($agd->courses);
                                        if (is_array($courses)) {
                                            foreach ($courses as $course) {
                                                $coursedet=DB::table('courses')->where('id',$course)->select('id','slug','title')->first();
                                    ?>
                                        <span>
                                            <a href="{{url('/course/'.$coursedet->slug)}}" class="spancourse" courseid="{{$coursedet->id}}" target="_BLANK">{{$coursedet->title}}</a>
                                                &nbsp;
                                            <span class="remove" title="remove" style="display:none;cursor:pointer">x</span>
                                        </span>
                                        <br/>
                                    <?php
                                            }
                                        }
                                    }
                                    ?>
                                </td>
                                <td class="edit_{{$agd->id}}">
                                    <?php if ($officeLocation == 0 && $crts->training_for == "State") {
                                    } else { ?>
                                        <button class="btn btn-info edit" type="button" title="Edit Agenda"><i class="icon-pencil"></i></button>
                                        <button class="btn  btn-danger text-white removeAgenda" type="button" agid="{{$agd->id}}" title="Delete Agenda"><i class="fa fa-trash"></i></button>
                                    <?php } ?>
                                    <?php ?>
                                </td>
                            </tr>
                            @endforeach

                        </tbody>
                    </table>

                </div>
            </div>
        </div>
    </div>
    <!--form-group-->

</div>


</div>

<!--col-->
</div>
</div>

</div>

<div id="sendModal" class="modal fade">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Training Materials from Previous Training</h4>
            </div>
            <div class="modal-body">
                <table id="matTable" class="table table-bordered">
                    <thead>
                        <th>Title</th>
                        <th>Materials</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if(isset($exTraining))
                        @foreach($exTraining as $exk=>$exv)
                        <tr>
                            <td>{{$exv->title}}</td>
                            <td>
                                <table>
                                    @if(isset($exv->files))
                                    @if(unserialize($exv->files))
                                    <?php
                                    
                                    $filee = unserialize($exv->files);

                                    ?>
                                    @foreach($filee as $fKey=>$fVal)

                                    <tr>
                                        <td><input type="checkbox" class="checkBox check_{{$fKey}}_{{$exv->id}}" fill="{{$fVal}}" value="{{$fVal}}"> <a href="{{url('/storage/uploads/'.$fVal)}}" target="_BLANK">{{$fVal}}</a></td>
                                    </tr>

                                    @endforeach
                                    @endif
                                    @endif
                                </table>
                            </td>
                        </tr>
                        @endforeach
                        @endif

                    </tbody>
                </table>
            </div>
            <div class="modal-footer">
                <input type="hidden" id="agendaid" val="">
                <button type="button" class="btn btn-success addFile" data-dismiss="modal">Add Files</button>
                <button type="button" class="btn btn-danger clbutton" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>



<div id="courseModal" class="modal fade bd-example-modal-lg " tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Choose Courses</h4>
            </div>
            <div class="modal-body">
                <table id="matTable" class="table table-bordered">
                    <thead>
                        <th>S.No.</th>
                        <th>Category</th>
                        <th>Course</th>
                        <th>Lessons</th>
                        <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if(isset($courseModal))
                        @foreach($courseModal as $exk=>$exv)
                        <tr>
                            <td>{{$exk+1}}</td>
                            <td>{{$exv->subcategory}}</td>
                            <td><a href="{{url('/course/'.$exv->slug)}}" target="_BLANK">{{$exv->title}}</a></td>
                            <td>
                                <table class="table-borderless">
                                    @if(isset($exv->lessons))

                                    @foreach($exv->lessons as $fKey=>$fVal)

                                    <tr>
                                        <td>{{$fVal->title}}</td>
                                    </tr>

                                    @endforeach
                                    @endif
                                </table>
                            </td>
                            <td>
                                <input type="checkbox" class="checkCourse check_{{$exv->id}}" fill="{{$exv->title}}" slug="{{url('/course/'.$exv->slug)}}" value="{{$exv->id}}">
                            </td>
                        </tr>
                        @endforeach
                        @endif

                    </tbody>
                </table>
            </div>
            <div class="modal-footer">
                <input type="hidden" id="agendaid" val="">
                <button type="button" class="btn btn-success addCourse" data-dismiss="modal">Add Courses</button>
                <button type="button" class="btn btn-danger clbutton" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
{{ html()->closeModelForm() }}


<script type="text/javascript">
    $(document).ready(function() {
        /*****
         * Edit Agenda
         */

        $('.edit').on('click', function() {
            var agen = $('.agendaId').val();
            if (agen > 0) {
                $('.row_' + agen).show();
            }
            var tr = $(this).parent().closest('tr');
            $('.title').val(tr.find('td:eq(1)').text());
            $('.agenda_date').val(tr.find('td:eq(2)').text());
            $('.session_duration_from').val(tr.find('td:eq(3)').text());
            $('.session_duration_to').val(tr.find('td:eq(4)').text());
            var agenda = tr.attr('class').split("row_")[1];
            $('.agendaId').val(agenda);
            $(".speaker").val(tr.find('td:eq(5)').attr('vl'));
            var speaker = $(".speaker").val();
            var crtId = '{{$crt}}';
            var APP_URL = {!!json_encode(url('/')) !!};
            var test = $('.resource_person');
            $.ajax({
                url: APP_URL + '/user/agenda/speaker-ajax/' + speaker + ',' + crtId,
                type: "GET",
                dataType: "json",
                success: function(data) {
                    var html = '<option value="">Please Select</option>';
                    $.each(data, function(key, value) {
                        html += '<option value="' + key + '">' + value + '</option>';
                    });
                    $('.resource_person').html(html);
                    $(".resource_person").val(tr.find('td:eq(6)').attr('vl'));
                }
            });
            $('.update').text('Update');
            $('.output').html($(tr.find('td:eq(7)').html()));
            $('.myCourse').html($(tr.find('td:eq(8)').html()));
            $('.output').find('.remove').show();
            $('.myCourse').find('.remove').show();
            $('.rowstart').show();
            tr.hide();
        });
        /****
         * Add Agenda
         * 
         */
        $('.cancel').click(function() {
            var agen = $('.agendaId').val();
            if (agen > 0) {
                $('.row_' + agen).show();
            }
            $('.agendaId').val('');
            $('.title').val('');
            $('.agenda_date').val('');
            $('.session_duration_from').val('');
            $('.session_duration_to').val('');
            $('.speaker').val('');
            $('.resource_person').val('');
            $('.docsFile').val('');
            $('.output').html('');
            $('.myCourse').html('');
            $('.update').text('Add');
            $('.rowstart').hide();

        });

        $('.addMore').on('click', function() {
            var agen = $('.agendaId').val();
            if (agen > 0) {
                $('.row_' + agen).show();
            }
            $('.agendaId').val('');
            $('.title').val('');
            $('.agenda_date').val('');
            $('.session_duration_from').val('');
            $('.session_duration_to').val('');
            $('.speaker').val('');
            $('.resource_person').val('');
            $('.docsFile').val('');
            $('.output').html('');
            $('.update').text('Add');
            $('.rowstart').show();

        });

        if ($('.a_title').length == 0) {
            $('.agendaId').val();
            $('.title').val();
            $('.agenda_date').val();
            $('.session_duration_from').val();
            $('.session_duration_to').val();
            $('.speaker').val();
            $('.resource_person').val();
            $('.docsFile').val();
            $('.output').html();
            $('.update').text('Add');
            $('.rowstart').show();

        }

        $('.myCourse').on('click', '.remove', function() {
            var id = $('.agendaId').val();
            var spancourse = $(this).parent().find('.spancourse').attr('courseid');

            //console.log(spanfile)
            if (id !== undefined) {

                var APP_URL = {!!json_encode(url('/')) !!};

                $.ajax({
                    url: APP_URL + '/user/agenda/removeCourse/' + id + ',' + spancourse,
                    type: "GET",
                    dataType: "json",
                    success: function(data) {
                        console.log(data);

                    }
                });
                $(this).parent().remove();
            }
        });

        $('.output').on('click', '.remove', function() {
            var id = $('.agendaId').val();
            var spanfile = $(this).parent().find('.spanfile').text();

            //console.log(spanfile)
            if (id !== undefined) {
             
                var APP_URL = {!!json_encode(url('/')) !!};

                $.ajax({
                    url: APP_URL + '/user/agenda/removefile/' + id + ',' + spanfile,
                    type: "GET",
                    dataType: "json",
                    success: function(data) {
                        console.log(data);

                    }
                });
                $(this).parent().remove();
            }
        });




        $('.session_duration_from').timepicker({
            timeFormat: 'h:mm p',
            interval: 15,
            minTime: '10',
            maxTime: '6:00pm',
            //defaultTime: '11',
            //startTime: '10:00',
            dynamic: false,
            dropdown: true,
            scrollbar: true
        });



        $('.session_duration_to').timepicker({
            timeFormat: 'h:mm p',
            interval: 15,
            minTime: '10',
            maxTime: '6:00pm',
            // defaultTime: '11',
            //startTime: '10:00',
            dynamic: false,
            dropdown: true,
            scrollbar: true
        });



        $(".agenda_date").datepicker({
            autoclose: true,
            minDate: "{{ date('d-m-Y', strtotime($crts->start_date)) }}",
            maxDate: "{{ date('d-m-Y', strtotime($crts->end_date)) }}",
            dateFormat: "{{ config('app.date_format_js') }}",
            numberOfMonths: 2
        });





        $('.rowstart').on('change', '.speaker', function() {
            var speaker = $(this).val();
            var crtId = '{{$crt}}';

var APP_URL = {!!json_encode(url('/')) !!};

var test = $('.resource_person');
            $.ajax({
                url: APP_URL + '/user/agenda/speaker-ajax/' + speaker + ',' + crtId,
                type: "GET",
                dataType: "json",
                success: function(data) {
                    var html = '<option value="">Please Select</option>';
                    $.each(data, function(key, value) {
                        html += '<option value="' + key + '">' + value + '</option>';
                    });
                    test.html(html);
                }
            });
        });

        $('tr').on('click', '.removeAgenda', function() {
            var choice = confirm('Do you really want to delete this Agenda ?');
            if (choice === true) {
                var id = $(this).attr('agid');

var APP_URL = {!!json_encode(url('/')) !!};


                $(this).parent().parent().remove();

                $.ajax({
                    url: APP_URL + '/user/agenda/removeagenda/' + id,
                    type: "GET",
                    dataType: "json",
                    success: function(data) {
                        if (data == 1) {}
                    }
                });
                return true;
            }
            return false;

        });

        $('tr').on('click', '.publish', function() {
            var id = $(this).attr('agid');

var APP_URL = {!!json_encode(url('/')) !!};



            $.ajax({
                url: APP_URL + '/user/agenda/publish/' + id,
                type: "GET",
                dataType: "json",
                success: function(data) {
                    if (data == 1) {
                        location.reload();
                    }
                }
            });

        });
        $('tr').on('click', '.unpublish', function() {
            var id = $(this).attr('agid');

var APP_URL = {!!json_encode(url('/')) !!};


            $.ajax({
                url: APP_URL + '/user/agenda/unpublish/' + id,
                type: "GET",
                dataType: "json",
                success: function(data) {
                    if (data == 1) {
                        location.reload();

                    }
                }
            });

        });

        //$(".add_more_agenda").on('click', function(){
        //var ele = $(this).closest('.agenda').clone(true);
        //$(this).closest('.agenda').after(ele);
        //});
        /* $('.wrapper1').on('click', '.rem_emp_code_resource', function() {
          
             $('.rem_emp_code_resource').closest('.wrapper1').find('.agenda').not(':first').last().remove();
             if($('.agenda').length<2){
                 $('.rem_emp_code_resource').hide();
             }else{
                 $('.rem_emp_code_resource').show();
             }
             
         });
         $('.wrapper1').on('click', '.removeAgenda', function() {
                 var id=$(this).attr('agid');
             $(this).parent().closest('.agenda').remove();
            var APP_URL = {!! json_encode(url('/')) !!};

            $.ajax({
                 url: APP_URL+'/user/agenda/removeagenda/'+id,
                 type: "GET",
                 dataType: "json",
                 success:function(data) {
                     if(data==1){
                       //  $(this).parent().closest('.agenda').remove();
                     }
                 }
             });
         });*/

        $('.addFile').on('click', function() {
            var checkboxtr = $('.checkBox');
            var oldPDF = "";
            $.each(checkboxtr, function(index, value) {
                if (value.checked) {
                    oldPDF += '<span><input type="hidden" name="oldpdf[]" value="' + value.value + '"/><span>' + value.getAttribute('fill') + '</span></span><br>';
                }
            });
            $('.exAgenda').html(oldPDF);
        });

$('.addCourse').on('click', function() {
    var checkboxtr = $('.checkCourse');
    var myCourse = "";
    $.each(checkboxtr, function(index, value) {
        if (value.checked) {
            myCourse += '<span><input type="hidden" name="addcourse[]" value="' + value.value + '"/><span><a href="'+value.getAttribute('slug')+'" target="_BLANK">'+value.getAttribute('fill')+'</a></span></span><br>';
        }
    });
    $('.xcourse').html(myCourse);
});
});


function createMail() {
$('#sendModal').modal('show');
}

function chooseCourse() {
$('#courseModal').modal('show');
}
</script>
<script>
    $(function() { //<-- wrapped here
        $('.restrict').on('input', function() {
            this.value = this.value.replace(/[^a-zA-Z\s]/g, ''); //<-- replace all other than given set of values
        });

    });
</script>
@endsection