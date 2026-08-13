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
    .error{
        color: red;
    }
</style>

@endpush


@section('content')

{!! Form::open(['method' => 'POST', 'id' => 'registerform' , 'route' => ['admin.courses.store'], 'files' => true]) !!}

<div class="card">
    <div class="card-header">
        <h3 class="page-title float-left">@lang('labels.backend.courses.create')</h3>
        <div class="float-right">
            <a href="{{ route('admin.courses.index') }}"
               class="btn btn-success view-course"></a>
        </div>   
    </div>
    <div class="card-header">
        {{-- @foreach($c_type as $id => $name)
            <input type="radio" id="course_mod_type_{{$id}}" name="course_mod_type" {{ $id == 1 ? 'checked' : '' }} value="{{$id}}">
            <label for="course_mod_type_{{$id}}">{{$name}}</label>
        @endforeach --}}
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-12">
                 <input type="hidden" id="ministry_id" name="ministry_id" value="MQ==">
                 <input type="hidden" id="department_id" name="department_id" value="MQ==">
                <div class="form-group row">
                 <div class="col-12 col-lg-6 form-group">
                        <label class="control-label require">Course Type</label>
                        <select name="course_mod_type" class="form-control select2 course_mod_type  required"  readonly id="course_mod_type">

                     @foreach($c_type as $id => $name)
                         <option value="{{$id}}" >{{$name}}</option>
                    @endforeach
                    </select>
                    </div>
                    </div>
                 <div class="form-group row"> 
                  

                    <div class="col-12 col-lg-6 form-group">
                        <label class="control-label require">@lang('labels.backend.tracks.fields.name')</label>
                        <select name="track_id" class="form-control select2 track_id  required"  readonly >

                     @foreach ($tracksc as $key => $value)
                         <option value="{{ base64_encode($key) }}" @selected(old('track_id') == base64_encode($key))>{{ $value }}</option>
                    @endforeach
                    </select>
                    </div>

                    <div class="col-12 col-lg-6 form-group">
                        <label class="control-label require">@lang('labels.backend.courses.fields.category')</label>
                        <select class="form-control select2"  name="category_id" id="category_id" required >
                            <option value="">Please Select</option>  
                        </select>
                    </div>

                    <div class="col-12 col-lg-6 form-group">
                        <label class="control-label require">@lang('labels.backend.courses.fields.subcategory')</label>
                        <select class="form-control select2"  name="sub_cat_id" id="sub_cat_id" required>
                            <option value="">Please Select</option>

                        </select>
                    </div>
					

                    <div class="col-12 col-lg-6 form-group">
                        <label class="control-label require course-expertise"></label>
                        <select class="form-control select2"  name="difficulty_id" required>
                            <option value="">Please Select</option>
                            @foreach($difficulty as $difficulty => $value)
                            <option value=<?= base64_encode($value->id); ?> @selected(old('difficulty_id') == base64_encode($value->id)) ><?= ucwords($value->name); ?></option>
                            @endforeach
                        </select>
                    </div>

                    <!-- <div class="col-12 col-lg-6 form-group">
                        <label class="control-label require">Course Enrollment Type</label>
                        <select class="form-control select2"  name="course_enrollment_type_id" required>
                            <option value="">Please Select</option>
                            @foreach($course_enrollment_type as $course_enrollment_type => $value)
                            <option value=<?= $value->id; ?> @selected(old('course_enrollment_type_id') == $value->id) ><?= ucwords($value->name); ?></option>
                            @endforeach
                        </select>
					</div> -->

                    <div class="col-12 col-lg-12 form-group">
                        {!! Form::label('title', trans('labels.backend.courses.fields.title'), ['class' => 'control-label require']) !!}
                        {!! Form::text('title', old('title'), ['class' => 'form-control required', 'placeholder' => trans('labels.backend.courses.fields.title'), 'required']) !!}
                    </div>

					<input type="hidden" name="course_type_id" value="2"/>
                </div><!--form-group--> 

            </div>
        </div>
        
        <div class="row">
            <div class="col-12 col-lg-6 form-group">
                {!! Form::label('sort_name', trans('labels.backend.courses.fields.sort_name'), ['class' => 'control-label require']) !!}
                {!! Form::text('short_name', old('short_name'), ['class' => 'form-control required',  'id'=> 'short_name', 'placeholder' => trans('labels.backend.courses.fields.sort_name'), 'required']) !!}
            </div>

            <div class="col-12 col-lg-6 form-group">
                <label class="control-label require course-type"></label>
                <select class="form-control select2"  name="course_type" required>
                    <option value="0" @selected(old('course_type') == 0)>Third Party</option>
                    <option value="1" @selected(old('course_type') == 1)>In-House</option>
                </select>
            </div>

			
        </div>
		<?php 
        $description_length = config('self.assigned.course.description');?>
        <div class="row">
			
            <div class="col-12 form-group">
                {!! Form::label('description',  trans('labels.backend.courses.fields.description'), ['class' => 'control-label require']) !!}
				{!! Form::textarea('description', old('description'), ['class' => 'form-control restrict required', 'placeholder' => trans('labels.backend.courses.fields.description')]) !!}
            </div>
        </div>
        <div class="row">
            <div class="col-12 col-lg-6 form-group">
                {!! Form::label('course_image', '' , ['class' => 'control-label course-image']) !!}
                {!! Form::file('course_image',  ['class' => 'form-control cimg']) !!}
                {!! Form::hidden('course_image_max_size', 8) !!}
                {!! Form::hidden('course_image_max_width', 4000) !!}
                {!! Form::hidden('course_image_max_height', 4000) !!}

            </div>
            <div class="col-12 col-lg-6  form-group">
                {!! Form::label('start_date', trans('labels.backend.courses.fields.start_date').' (dd-mm-yyyy)', ['class' => 'control-label require']) !!}
				<input type="text" name="start_date" class="form-control date required startdate" id="start_date" value="" autocomplete="off" placeholder="{{trans('labels.backend.courses.fields.start_date').' (Ex . 01-01-2019)'}}">
				

            </div>
        </div>
        <div class="row">
        	<div class="col-12 col-lg-12 form-group">
                <label class="control-label require">To be Assigned To</label>
                <select class="form-control select2 required"  name="crt_designation_id[]" id="crt_designation_id" multiple="true" required>
                    <option value="">Select Designation</option>
                </select> 
            </div>
       	</div> 	
        <div class="row" id="igotcourseurl">
        <div class="col-12 col-lg-6 form-group">
                <label for="igot_course_url" class="control-label">iGOT Course URL</label>
                <input class="form-control required" id="igot_course_url" placeholder="iGOT Course URL" name="igot_course_url" type="text">
            </div>
        </div>
        <div class="row">
            <div class="col-md-12 form-group">
                {!! Form::label('add_video', trans('labels.backend.lessons.fields.add_video'), ['class' => 'control-label']) !!}

                {!! Form::select('media_type', ['youtube' => 'Youtube','vimeo' => 'Vimeo','upload' => 'Upload','embed' => 'Embed'],null,['class' => 'form-control', 'placeholder' => 'Select One','id'=>'media_type' ]) !!}

                {!! Form::text('video', old('video'), ['class' => 'form-control mt-3 d-none', 'placeholder' => trans('labels.backend.lessons.enter_video_url'),'id'=>'video'  ]) !!}


                {!! Form::file('video_file', ['class' => 'form-control mt-3 d-none fvideo', 'placeholder' => trans('labels.backend.lessons.enter_video_url'),'id'=>'video_file'  ]) !!}

                @lang('labels.backend.lessons.video_guide')

            </div>
        </div>
        <div class="row">
            <div class="col-12 col-lg-6 form-group">
                <label class="control-label require">Status</label>
                <select class="form-control select2"  name="statuss" required>
                    <option value="1" selected>Activate</option>
                    <option value="0" >Deactivate</option>
                </select>
            </div>
        </div>

        <div class="row">
            <div class="col-12 form-group">
                <div class="checkbox d-inline mr-3">
                    {!! Form::hidden('published', 0) !!}
                    {!! Form::checkbox('published', 1, false, []) !!}
                    {!! Form::label('published',  trans('labels.backend.courses.fields.published'), ['class' => 'checkbox control-label font-weight-bold']) !!}
                </div>

                <div class="checkbox d-inline mr-3">
                    {!! Form::hidden('featured', 0) !!}
                    {!! Form::checkbox('featured', 1, false, []) !!}
                    {!! Form::label('featured',  trans('labels.backend.courses.fields.featured'), ['class' => 'checkbox control-label font-weight-bold']) !!}
                </div>

                <div class="checkbox d-inline mr-3">
                    {!! Form::hidden('trending', 0) !!}
                    {!! Form::checkbox('trending', 1, false, []) !!}
                    {!! Form::label('trending',  trans('labels.backend.courses.fields.trending'), ['class' => 'checkbox control-label font-weight-bold']) !!}
                </div>

                <div class="checkbox d-inline mr-3">
                    {!! Form::hidden('popular', 0) !!}
                    {!! Form::checkbox('popular', 1, false, []) !!}
                    {!! Form::label('popular',  trans('labels.backend.courses.fields.popular'), ['class' => 'checkbox control-label font-weight-bold']) !!}
                </div>
            </div>

        </div>
        <div class="row">
            <div class="col-12  text-center form-group">
                 {{ form_cancel(route('admin.courses.index'), __('buttons.general.cancel')) }}
                <button class="btn btn-success coursesSubmitshow" id="idnext" type="submit">Save</buttons>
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

    $(document).ready(function () {
     $("#igotcourseurl").hide();
        $(".course-expertise").text('Course Expertise');
        $(".course-type").text('Course Type');
        $(".course-image").text('Course Image');
        $(".view-course").text('View Course');

        $('select[name="course_mod_type"]').on('change', function() {
            var course_mod_type = $(this).val();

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
        });

        $('#idnext').prop('disabled', false);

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

    var uploadField = $('input[type="file"]');

    $(document).on('change', 'input[type="file"]', function () {
        var $this = $(this);
        $(this.files).each(function (key, value) {
            if (value.size > 15000000) {
                alert('"' + value.name + '"' + 'exceeds limit of maximum file upload size 150 MB')
                $this.val("");
            }
        })
    })


    $(document).on('change', '#media_type', function () {
        if ($(this).val()) {
            if ($(this).val() != 'upload') {
                $('#video').removeClass('d-none').attr('required', true)
                $('#video_file').addClass('d-none').attr('required', false)
            } else if ($(this).val() == 'upload') {
                $('#video').addClass('d-none').attr('required', false)
                $('#video_file').removeClass('d-none').attr('required', true)
            }
        } else {
            $('#video_file').addClass('d-none').attr('required', false)
            $('#video').addClass('d-none').attr('required', false)
        }
    });
		
    $(document).ready(function() {
        $('select[name="category_id"]').on('change', function() {
            var categoryID = $(this).val();
            $('select[name="sub_cat_id"]').empty();
            $("<option value='-1'>Please select</option>").appendTo('select[name="sub_cat_id"]');
            if(categoryID) {
                $.ajax({
                    url: 'subcat-ajax/'+categoryID,
                    type: "GET",
                    dataType: "json",
                    success:function(data) {
                            $.each(data, function(key, val) {
                                var selectedValue = "{{old('sub_cat_id')}}";
                                var selected = '';
                                if (selectedValue == key) {
                                    selected = 'selected="selected"';
                                }
                                $('select[name="sub_cat_id"]').append('<option value="'+ key +'" '+selected+'>'+ val +'</option>');
                            });
                    }
                });
            }else{
                $('#sub_cat_id').empty().append('<option value="">Please select </option>');
            }
        });
    });
		
    <!-------------------------------------------------------------------------------->filter
    $(document).ready(function() {

        $('select[name="track_id"]').on('change', function() {
            var trackid =  $(this).val();
            $('#category_id').empty().append('<option value="">Select Category</option>');
                $('#sub_cat_id').empty().append('<option value="">Please select </option>');
            if(trackid) {
                $.ajax({
                    url: 'track-ajax/'+trackid,
                    type: "GET",
                    dataType: "json",
                    success:function(data) {
                        $.each(data, function(stdkey, stdValue) {
                            $.each(stdValue, function(key, val) {
                                var selectedValue = "{{old('category_id')}}";
                                var selected = '';
                                if (selectedValue == val.ids) {
                                    selected = 'selected="selected"';
                                }
                                if(stdkey == "category"){
                                    $('#category_id').append('<option value="'+ val.ids +'" '+selected+'>'+ val.name +'</option>');
                                }
                                
                            });
                        });

                        $('#category_id').select2();
                        
                    }
                });
            }else{
                $('#category_id').empty().append('<option value="">Select Category</option>');
                $('#sub_cat_id').empty().append('<option value="">Please select </option>');
            }
                   
        });

        
		});
		
        $(document).ready(function() {



$('select[name="track_id"]').on('change', function() {
    var departmentid = 'MQ==';
    //alert(departmentid);
    // alert(ministryID); exit;
    $('#crt_designation_id').empty();
    if(departmentid) {
        $.ajax({
            url: 'designation-ajax/'+departmentid,
            type: "GET",
            dataType: "json",
            success:function(data) {
                

                $.each(data, function(stdkey, stdValue) {
                    $.each(stdValue, function(key, val) {
                        
                        if(stdkey == "designation"){
                            //designationHtml += '<option value="'+ key +'">'+ val +'</option>';
                            $('#crt_designation_id').append('<option value="'+ val.ids +'">'+ val.desi +'</option>');
                            /*$('#crt_designation_id').html('<option value="'+ val.ids +'">'+ val.desi +'</option>');*/
                        }
                       
                    });
                });

                $('#crt_designation_id').select2();
               
            }
        });
    }else{
        $('#crt_designation_id').select2().empty();
    }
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
@endpush