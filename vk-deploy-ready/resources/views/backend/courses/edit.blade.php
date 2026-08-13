@extends('backend.layouts.app')
@section('title', __('labels.backend.courses.title').' | '.app_name())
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
	input#descriptionlength {
		border: none;
		width: auto;
		background: #fff;
		text-align: right;
	}
</style>

@endpush
@section('content')

{!! Form::model($course, ['method' => 'PUT', 'route' => ['admin.courses.update', $course->id], 'files' => true,]) !!}

<div class="card">
    <div class="card-header">
        <h3 class="page-title float-left mb-0">@lang('labels.backend.courses.edit')</h3>
        <div class="float-right">
            <a href="{{ route('admin.courses.index') }}"
               class="btn btn-success">@lang('labels.backend.courses.view')</a>
        </div>
    </div>

   {{-- <div class="card-header">
        @foreach($c_type as $id => $name)
            @php
                $checked = $course->course_mod_type == $id ? 'checked' : '';
            @endphp
            <input type="radio" id="course_mod_type_{{$id}}" name="course_mod_type" {{ $checked }} value="{{$id}}">
            <label for="course_mod_type_{{$id}}">{{$name}}</label>
        @endforeach
    </div> --}}

    <div class="card-body">

        <div class="form-group row">
                 <div class="col-12 col-lg-6 form-group">
                        <label class="control-label require">Course Type</label>
                        <select name="course_mod_type" class="form-control select2 course_mod_type  required"  readonly id="course_mod_type">

                     @foreach($c_type as $id => $name)
                         <option value="{{$id}}" @selected($course->course_mod_type == $id)>{{$name}}</option>
                    @endforeach
                    </select>
                    </div>
                    </div>
        
        <div class="row">
            <div class="col-12">
                <div class="form-group row"> 
                <input type="hidden" id="ministry_id" name="ministry_id" value="MQ==">
                 <input type="hidden" id="department_id" name="department_id" value="MQ==">
                    <div class="col-12 col-lg-6 form-group">
                        {!! Form::label('track_id',trans('labels.backend.tracks.fields.name'), ['class' => 'control-label require ']) !!}
                        <select name="track_id" class="form-control select2 track_id"  readonly required>
                     @foreach ($track as $key => $value)
                         <option value="{{ base64_encode($key) }}" @selected(base64_encode($course->track_id) == base64_encode($key))>{{ $value }}</option>
                    @endforeach
                    </select>
                    </div>

                    <div class="col-12 col-lg-6 form-group">
                        {!! Form::label('category_id',trans('labels.backend.courses.fields.category'), ['class' => 'control-label require']) !!}
                        <!--{!! Form::select('category_id', $categories, old('category_id'), ['class' => 'form-control select2', 'multiple' => false, 'required']) !!}-->
                        <select name="category_id" id="category_id" class="form-control select2 category_id" required >
                        @foreach ($categories as $key => $value)
                            <option value="{{ base64_encode($key) }}"
                            @if ($key == $course->category_id)
                                selected="selected"
                            @endif
                            >{{ $value }}</option>
                        @endforeach
                        </select>
                    </div>

                    <div class="col-12 col-lg-6 form-group">
                        <label class="control-label require">@lang('labels.backend.courses.fields.subcategory')</label>
                        <select name="sub_cat_id" id="sub_cat_id" class="form-control select2 category_id" required>
                        @foreach ($subcategories as $key => $value)
                            <option value="{{ base64_encode($key) }}"
                            @if ($key == $course->sub_cat_id)
                                selected="selected"
                            @endif
                            >{{ $value }}</option>
                        @endforeach
                        </select>
                    </div>

                    <div class="col-12 col-lg-6 form-group">
                        <label class="control-label require course-expertise"></label>
                        
                        <select name="difficulty_id" class="form-control select2 category_id" required>
                        @foreach ($difficulty as $key => $value)
                            <option value="{{ base64_encode($key) }}"
                            @if ($key == $course->difficulty_id)
                                selected="selected"
                            @endif
                            >{{ $value }}</option>
                        @endforeach
                        </select>
                    </div>
                    
                    <div class="col-12 col-lg-12 form-group">
                        {!! Form::label('title', trans('labels.backend.courses.fields.title'), ['class' => 'control-label require']) !!}
                        {!! Form::text('title', old('title'), ['class' => 'form-control', 'placeholder' => '', 'required' => '']) !!}
                    </div>

					<input type="hidden" name="course_type_id" value="2"/>
                    <!-- <div class="col-12 col-lg-6 form-group">
                        <label class="control-label require">Course Enrollment Type</label>
                        {!! Form::select('course_enrollment_type_id', $course_enrollment_type, $course->course_enrollment_type_id, ['class' => 'form-control select2 js-example-placeholder-single', 'multiple' => false, 'required']) !!}
                    </div> -->

                </div><!--form-group--> 

            </div>
        </div>
        
       
        <div class="row">
			<div class="col-12 col-lg-6 form-group">
                {!! Form::label('sort_name', trans('labels.backend.courses.fields.sort_name'), ['class' => 'control-label require']) !!}
                {!! Form::text('short_name', old('title'), ['class' => 'form-control ', 'id'=> 'short_name', 'placeholder' => '', 'required' => '']) !!}
            </div>

            <div class="col-12 col-lg-6 form-group">
                <label class="control-label require course-type"></label>
                <select class="form-control select2"  name="course_type" required>
                    <option value="0" @if ($course->course_type == 0) selected="selected" @endif >Third Party</option>
                    <option value="1" @if ($course->course_type == 1) selected="selected" @endif>In-House</option>
                </select>
            </div>
        </div>
		<?php $description_length = config('self.assigned.course.description');?>
        <div class="row">
            <div class="col-12 form-group">
                {!! Form::label('description',trans('labels.backend.courses.fields.description'), ['class' => 'control-label require']) !!}
                {!! Form::textarea('description', old('description'), ['id' => 'cdescription', 'class' => 'form-control restrict required', 'placeholder' => trans('labels.backend.courses.fields.description'), 'onKeyDown' => 'textCounter(this,$description_length)', 'onKeyUp' => "textCounter(this,'descriptionlength' ,$description_length)"]) !!}
				<div class="text-right"> <input id="descriptionlength" value="{{ config('self.assigned.course.description') }}" disabled="disabled"> Letters Left </div>
            </div>
        </div>
        <div class="row">
            
            <div class="col-12 col-lg-4 form-group">

                {!! Form::label('course_image', trans('labels.backend.courses.fields.course_image'), ['class' => 'control-label cimg']) !!}
                {!! Form::file('course_image', ['class' => 'form-control cimg']) !!}
                {!! Form::hidden('course_image_max_size', 8) !!}
                {!! Form::hidden('course_image_max_width', 4000) !!}
                {!! Form::hidden('course_image_max_height', 4000) !!}
                @if ($course->course_image)
                <a href="{{ asset('storage/uploads/'.$course->course_image) }}" target="_blank"><img
                        height="50px" src="{{ asset('storage/uploads/'.$course->course_image) }}"
                        class="mt-1"></a>
                @endif
            </div>
            <div class="col-12 col-lg-6 form-group">
                {!! Form::label('start_date', trans('labels.backend.courses.fields.start_date').' (dd-mm-yyyy)', ['class' => 'control-label require']) !!}
                <input type="text" name="start_date" class="form-control date required" id="start_date" value="{{date('d-m-Y', strtotime($course->start_date))}}" autocomplete="off" placeholder="{{trans('labels.backend.courses.fields.start_date').' (Ex . 01-01-2019)'}}">
				{{-- {!! Form::text('start_date', date('d-m-Y', strtotime($course->start_date)), ['class' => 'form-control date', 'pattern' => '(?:19|20)[0-9]{2}-(?:(?:0[1-9]|1[0-2])-(?:0[1-9]|1[0-9]|2[0-9])|(?:(?!02)(?:0[1-9]|1[0-2])-(?:30))|(?:(?:0[13578]|1[02])-31))', 'placeholder' => trans('labels.backend.courses.fields.start_date').' (Ex . 01-01-2019)']) !!} --}}
                <p class="help-block"></p>
                @if($errors->has('start_date'))
                <p class="help-block">
                    {{ $errors->first('start_date') }}
                </p>
                @endif
            </div>
        </div>
        <div class="row">
            <div class="col-12 col-lg-12 form-group">
                        <label class="control-label require">To be Assigned To</label>
                        <?//php print_r($coursedesignation);?>
                        <!--
                    {!! Form::select('crt_designation_id[]', $designation,  ['class' => 'form-control select2 js-example-placeholder-single', 'id'=>'crt_designation_id', 'multiple' =>true, 'required']) !!}-->
                        
                        <select class="form-control select2"  name="crt_designation_id[]" id="crt_designation_id" multiple="true" required>
                            
                           {{--  @foreach($coursedesignation as $coursedesignationdata)
                                <option selected value="{{base64_encode($coursedesignationdata->id)}}">{{$coursedesignationdata->designation}}</option>
                            @endforeach  
                            --}}
                        </select>
                    </div>
        </div>    
         <div class="row" id="igotcourseurl">
        <div class="col-12 col-lg-6 form-group">
                <label for="igot_course_url" class="control-label">iGOT Course URL</label>
                <input class="form-control required" id="igot_course_url" placeholder="iGOT Course URL" value="{{$course->igot_course_url}}" name="igot_course_url" type="text">
            </div>
        </div> 
        <div class="row">
            <div class="col-md-12 form-group">
                {!! Form::label('add_video', trans('labels.backend.lessons.fields.add_video'), ['class' => 'control-label']) !!}
                {!! Form::select('media_type', ['youtube' => 'Youtube','vimeo' => 'Vimeo','upload' => 'Upload','embed' => 'Embed'],($course->mediavideo) ? $course->mediavideo->type : null,['class' => 'form-control', 'placeholder' => 'Select One','id'=>'media_type' ]) !!}


                {!! Form::text('video', ($course->mediavideo) ? $course->mediavideo->url : null, ['class' => 'form-control mt-3 d-none', 'placeholder' => trans('labels.backend.lessons.enter_video_url'),'id'=>'video'  ]) !!}

                {!! Form::file('video_file', ['class' => 'form-control mt-3 d-none fvideo', 'placeholder' => trans('labels.backend.lessons.enter_video_url'),'id'=>'video_file','accept' =>'video/mp4'  ]) !!}
                <input type="hidden" name="old_video_file"
                       value="{{($course->mediavideo && $course->mediavideo->type == 'upload') ? $course->mediavideo->url  : ""}}">
                       @if($course->mediavideo != null)
                       <div class="form-group">
                    <a href="#" data-media-id="{{$course->mediaVideo->id}}"
                       class="btn btn-xs btn-danger my-3 delete remove-file">@lang('labels.backend.lessons.remove')</a>
                </div>
                @endif



                @if($course->mediavideo && ($course->mediavideo->type == 'upload'))
                <video width="300" class="mt-2 d-none video-player" controls>
                    <source src="{{($course->mediavideo && $course->mediavideo->type == 'upload') ? $course->mediavideo->url  : ""}}"
                            type="video/mp4">
                            Your browser does not support HTML5 video.
                </video>

                @endif

                @lang('labels.backend.lessons.video_guide')
            </div>
        </div>
        <div class="row">
            <div class="col-12 col-lg-6 form-group">
                <label class="control-label require">Status</label>
                <select class="form-control select2"  name="statuss" required>
                    <option value="1"  @if ($course->statuss == 1) selected="selected" @endif>Activate</option>
                    <option value="0" @if ($course->statuss == 0) selected="selected" @endif>Deactivate</option>
                </select>
            </div>
        </div>
        <div class="row">
            <div class="col-12 form-group">
                <div class="checkbox d-inline mr-4">
                    {!! Form::hidden('published', 0) !!}
                    {!! Form::checkbox('published', 1, old('published'), []) !!}
                    {!! Form::label('published', trans('labels.backend.courses.fields.published'), ['class' => 'checkbox control-label font-weight-bold']) !!}
                </div>
                <div class="checkbox d-inline mr-4">
                    {!! Form::hidden('featured', 0) !!}
                    {!! Form::checkbox('featured', 1, old('featured'), []) !!}
                    {!! Form::label('featured',  trans('labels.backend.courses.fields.featured'), ['class' => 'checkbox control-label font-weight-bold']) !!}
                </div>

                <div class="checkbox d-inline mr-4">
                    {!! Form::hidden('trending', 0) !!}
                    {!! Form::checkbox('trending', 1, old('trending'), []) !!}
                    {!! Form::label('trending',  trans('labels.backend.courses.fields.trending'), ['class' => 'checkbox control-label font-weight-bold']) !!}
                </div>

                <div class="checkbox d-inline mr-4">
                    {!! Form::hidden('popular', 0) !!}
                    {!! Form::checkbox('popular', 1, old('popular'), []) !!}
                    {!! Form::label('popular',  trans('labels.backend.courses.fields.popular'), ['class' => 'checkbox control-label font-weight-bold']) !!}
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12  text-center form-group">
                {{ form_cancel(route('admin.courses.index'), __('buttons.general.cancel')) }}
                {!! Form::submit(trans('strings.backend.general.app_update'), ['class' => 'btn btn-success']) !!}
            </div>
        </div>
    </div>
</div>

{!! Form::close() !!}
@stop

@push('after-scripts')
<script>
    $('#title,#short_name').keyup(function() {
        var $th = $(this);
        var inputValue = $th.val();
        var regex = /^[a-zA-Z0-9.,()/#+`:-\s]+$/;
        if (!regex.test(inputValue)) {
            $th.val(inputValue.replace(/[^a-zA-Z0-9.,()/#+`:-\s]/g, ''));
        } 
    });

	function textCounter(field,cnt, maxlimit) {         
		var cntfield = document.getElementById(cnt)	
		 if (field.value.length > maxlimit) // if too long...trim it!
			field.value = field.value.substring(0, maxlimit);
			// otherwise, update 'characters left' counter
			else
			cntfield.value = maxlimit - field.value.length;
	}
	
    $(document).ready(function () {
		var cdescription = $("#cdescription").val();
		var field = cdescription.length;
		var desclength = '{{$description_length}}';
		var lengthdesc = desclength - field;
		$("#descriptionlength").val(lengthdesc);
		 
        $('#start_date').datepicker({
            autoclose: true,
            minDate: 0,
            dateFormat: "{{ config('app.date_format_js') }}"
        });

        $(".js-example-placeholder-single").select2({
            placeholder: "{{trans('labels.backend.courses.select_category')}}",
        });

        $(".js-example-placeholder-multiple").select2({
            placeholder: "{{trans('labels.backend.courses.select_teachers')}}",
        });
    });
    $(document).on('change', 'input[type="file"]', function () {
        var $this = $(this);
        $(this.files).each(function (key, value) {
            if (value.size > 150000000) {
                alert('"' + value.name + '"' + 'exceeds limit of maximum file upload size 150 MB')
                $this.val("");
            }
        })
    });

    $(document).ready(function () {
        $(document).on('click', '.delete', function (e) {
            e.preventDefault();
            var parent = $(this).parent('.form-group');
            var confirmation = confirm('{{trans('strings.backend.general.are_you_sure')}}')
            if (confirmation) {
                var media_id = $(this).data('media-id');
                $.post('{{route('admin.media.destroy')}}', {media_id: media_id, _token: '{{csrf_token()}}'},
                function (data, status) {
                    if (data.success) {
                        parent.remove();
                        $('#video').val('').addClass('d-none').attr('required', false);
                        $('#video_file').attr('required', false);
                        $('#media_type').val('');
                        @if($course->mediavideo && $course->mediavideo->type ==  'upload')
                            $('.video-player').addClass('d-none');
                        $('.video-player').empty();
                        @endif


                    } else {
                        alert('Something Went Wrong')
                    }
                });
            }
        })
    });


    @if($course->mediavideo)
        @if($course->mediavideo->type !=  'upload')
            $('#video').removeClass('d-none').attr('required', true);
    $('#video_file').addClass('d-none').attr('required', false);
    $('.video-player').addClass('d-none');
    @elseif($course->mediavideo->type == 'upload')
    $('#video').addClass('d-none').attr('required', false);
    $('#video_file').removeClass('d-none').attr('required', false);
    $('.video-player').removeClass('d-none');
    @else
        $('.video-player').addClass('d-none');
    $('#video_file').addClass('d-none').attr('required', false);
    $('#video').addClass('d-none').attr('required', false);
    @endif
    @endif

    $(document).on('change', '#media_type', function () {
        if ($(this).val()) {
            if ($(this).val() != 'upload') {
                $('#video').removeClass('d-none').attr('required', true);
                $('#video_file').addClass('d-none').attr('required', false);
                $('.video-player').addClass('d-none')
            } else if ($(this).val() == 'upload') {
                $('#video').addClass('d-none').attr('required', false);
                $('#video_file').removeClass('d-none').attr('required', true);
                $('.video-player').removeClass('d-none')
            }
        } else {
            $('#video_file').addClass('d-none').attr('required', false);
            $('#video').addClass('d-none').attr('required', false)
        }
    })
		
	<!-------------------------------------------------------------------------------->filter
    $(document).ready(function() {

        var checkedValue = '{{ $course->course_mod_type }}';
            getTitle(checkedValue);

        function getTitle(course_mod_type) {
            if (course_mod_type == 1) {
                $(".course-expertise").text('Course Expertise');
                $(".course-type").text('Course Type');
                $(".course-image").text('Course Image');
                $(".view-course").text('View Course');
                $("#igotcourseurl").hide();
            } else if (course_mod_type == 2) {
                $(".course-expertise").text('Aspire Journey Expertise');
                $(".course-type").text('Aspire Journey Type');
                $(".course-image").text('Aspire Journey Image');
                $(".view-course").text('View Aspire Journey');
                $("#igotcourseurl").hide();
            }else if(course_mod_type == 3) { 
                $("#igotcourseurl").show();
            }
        }
        
        $('select[name="course_mod_type"]').on('change', function() {
            var course_mod_type = $(this).val();
            getTitle(course_mod_type);
            
        });
            



        var APP_URL = {!! json_encode(url('/')) !!};
        
        });	


    <!---------------------------------------------------filter for designation-------------------------------->
	$(document).ready(function() {
		var APP_URL = {!! json_encode(url('/')) !!};


        

        // $('select[name="track_id"]').on('change', function() {
            var departmentid = "MQ==";
			
            $('#crt_designation_id').empty();
            if(departmentid) {
                $.ajax({
                    url: APP_URL+'/user/courses/designation-ajax/'+departmentid,
                    type: "GET",
                    dataType: "json",
                    success:function(data) {
                                
                        var valueToCheck =[];
                        var selectedDesination={{ $coursedesignation }};
                             $.each(selectedDesination,function(selKey,selVal){
                                valueToCheck.push(btoa(selVal));
                                    });
                        
                        $.each(data, function(stdkey, stdValue) {
                            $.each(stdValue, function(key, val) {
                                var selectedDesination={{ $coursedesignation }};
                               
                               if(stdkey == "designation"){
                                   
                                           
                                var selected=($.inArray(val.ids,valueToCheck) !== -1)?'selected':'';
   
                                   $('#crt_designation_id').append('<option value="'+ val.ids +'"'+selected+'>'+ val.desi +'</option>');
                            
                               }
                                if(stdkey == "track"){
                                    $('select[name="track_id"]').append('<option value="'+ val.tids +'">'+ val.name +'</option>');
                                }
                            });
                        });

                        $('#crt_designation_id').select2();
                        $('select[name="track_id"]').select2();

                    }
                });
            }else{
                $('#crt_designation_id').select2().empty();
            }
        // });
    });

 <!---------------------------------------------------filter for category-------------------------------->
    $(document).ready(function() {
        var APP_URL = {!! json_encode(url('/')) !!};
        $('select[name="category_id"]').on('change', function() {
            
            var categoryID = $(this).val();
            // alert(categoryID);
            // alert(categoryID);
             $('#sub_cat_id').empty().append('<option value="">Please select </option>');
            if(categoryID) {
                $.ajax({
                    url: APP_URL+'/user/courses/subcat-ajax/'+categoryID,
                    type: "GET",
                    dataType: "json",
                    success:function(data) {
                        //  alert(data); exit;
                        
                        $.each(data, function(key, value) {
                            $('select[name="sub_cat_id"]').append('<option value="'+ key +'">'+ value +'</option>');
                        });


                    }
                });
            }else{
                $('#sub_cat_id').empty().append('<option value="">Please select </option>');
            }
        });
    });

        $(document).ready(function() {
            var APP_URL = {!! json_encode(url('/')) !!};
        $('select[name="track_id"]').on('change', function() {
            var trackid = $(this).val();
        
            // alert(ministryID); exit;
            $('#category_id').empty().append('<option value="">Select Category</option>');
            $('#sub_cat_id').empty().append('<option value="">Please select </option>');
            if(trackid) {
                $.ajax({
                    url: APP_URL+'/user/courses/track-ajax/'+trackid,
                    type: "GET",
                    dataType: "json",
                    success:function(data) {
                        
                        $.each(data, function(stdkey, stdValue) {
                            $.each(stdValue, function(key, val) {
                                
                                if(stdkey == "category"){
                                    $('select[name="category_id"]').append('<option value="'+ val.ids +'">'+ val.name +'</option>');
                                }
                                
                            });
                        });

                        //$('#category_id').select2();
                        
                    }
                });
            }else{
                $('#category_id').empty().append('<option value="">Select Category</option>');
                $('#sub_cat_id').empty().append('<option value="">Please select </option>');
            }
        });
    });
   
</script>
<script>
	$(function() {//<-- wrapped here
  $('.restrict').on('input', function() {
    this.value = this.value.replace(/[^a-zA-Z\s]/g, ''); //<-- replace all other than given set of values
  });

$('.slug').on('input', function() {
    this.value = this.value.replace(/[^a-zA-Z-\s]/g, ''); //<-- replace all other than given set of values
  });

});
	</script>
<script>
$('.cimg').change(
   function () {
     var fileExtension = ['png','jpeg','jpg','gif','PNG','JPEG','JPG','GIF'];
         if ($.inArray($(this).val().split('.').pop().toLowerCase(), fileExtension) == -1) {
                alert("Only '.png,.jpeg,.jpg,.gif,.PNG,.JPEG',.JPG,.GIF' formats are allowed.");
        $(".cimg").val('');
                return false; 
    }
});
</script>
<script>
$('.fvideo').change(
   function () {
     var fileExtension = ['mp4'];
         if ($.inArray($(this).val().split('.').pop().toLowerCase(), fileExtension) == -1) {
                alert("Only '.mp4' formats are allowed.");
        $(".fvideo").val('');
                return false; 
    }
});
</script>
@endpush