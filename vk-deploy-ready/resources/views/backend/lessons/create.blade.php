@extends('backend.layouts.app')
@section('title', __('labels.backend.lessons.title').' | '.app_name())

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
		div#upload-status {
            color: red;
            font-size: 17px;
            font-weight: 900;
        }

        .progress-wrapper {
            position: relative;
            width: 100%;
        }

        #progress-bar {
            width: 100%;
        }

        #progress-label {
            font-weight: 700;
            font-size: 13px;
            position: absolute;
            left: 50%;
            top: 45%;
            transform: translate(-50%, -50%);
        }
        progress#progress-bar {
            padding: 18px;
        }


    </style>

@endpush

@section('content')

    {!! Form::open(['method' => 'POST', 'route' => ['admin.lessons.store'], 'files' => true,]) !!}
    {!! Form::hidden('model_id',0,['id'=>'lesson_id']) !!}
@php
    $title = '';
    if($type == 1){
        $title = 'Course';
    }

    if($type == 2){
        $title = 'Aspire Journey';
    }
    
@endphp
    <div class="card">
        <div class="card-header">
            <h3 class="page-title float-left mb-0">@lang('labels.backend.lessons.create')</h3>
            <div class="float-right">
                <a href="{{ route('admin.lessons.index' , ['course_id' => request('course_id')]) }}"
                    class="btn btn-success">@lang('labels.backend.lessons.view')</a>
            </div>
        </div>

        <div class="card-body">
            <div class="row">
                <div class="col-12 col-lg-6 form-group">
                    {!! Form::label('course_id', $title .' Title', ['class' => 'control-label']) !!}
                    <select name="course_id" class="form-control js-example-placeholder-single select2" required>
                        @forelse ($courses as $key => $value)
                            @if ($key == base64_decode(old('course_id')) || $key == base64_decode(request('course_id')) )
                                <option value="{{ $key }}" selected>{{ $value }} </option>
                            @else
                                <option value="{{ $key }}">{{ $value }} </option>
                            @endif 
                        @empty
                            <option value="" selected>Please Select</option>    
                        @endforelse                       
                    </select>
                </div>
                <div class="col-12 col-lg-6 form-group">
                    {!! Form::label('title', trans('labels.backend.lessons.fields.title'), ['class' => 'control-label require']) !!}
                    {!! Form::text('title', old('title'), ['class' => 'form-control restrictss', 'placeholder' => trans('labels.backend.lessons.fields.title'), 'required' => '']) !!}
                </div>
            </div>

            <div class="row">
                <!-- <div class="col-12 col-lg-6 form-group">
                    {!! Form::label('slug',trans('labels.backend.lessons.fields.slug'), ['class' => 'control-label']) !!}
                    {!! Form::text('slug', old('slug'), ['class' => 'form-control slug', 'placeholder' => trans('labels.backend.lessons.slug_placeholder')]) !!}

                </div> -->
                <div class="col-12 col-lg-6 form-group">
                    {!! Form::label('lesson_image', trans('labels.backend.lessons.fields.lesson_image').' '.trans('labels.backend.lessons.max_file_size'), ['class' => 'control-label']) !!}
                    {!! Form::file('lesson_image', ['class' => 'form-control limg' , 'accept' => 'image/jpeg,image/gif,image/png']) !!}
                    {!! Form::hidden('lesson_image_max_size', 8) !!}
                    {!! Form::hidden('lesson_image_max_width', 4000) !!}
                    {!! Form::hidden('lesson_image_max_height', 4000) !!}

                </div>
                <div class="col-12 col-lg-6 form-group">
                    {!! Form::label('slug','Is Lab Part Of ' . $title, ['class' => 'control-label require']) !!}
                    <select name="practice_type" class="form-control">
                        <option value="">Please Select</option>
                        <option value="0">Yes</option>
                        <option value="1" selected>No</option>
                    </select>
                </div>
            </div>
            <div class="row">
                    
            </div>
            <div class="row">
                <div class="col-12 form-group">
                    {!! Form::label('full_text', trans('labels.backend.lessons.fields.description'), ['class' => 'control-label']) !!}
                    {!! Form::textarea('full_text', old('full_text'), ['class' => 'form-control editor', 'placeholder' => '', 'onKeyDown' => 'textCounter(this,$description_length)', 'onKeyUp' => "textCounter(this,'descriptionlengthfull' ,500)"]) !!}
					
                </div>
            </div>
			
			 <div class="row">
                <div class="col-2 form-group">
                    {!! Form::label('lesson_type', trans('labels.backend.lessons.fields.lesson_type'), ['class' => 'control-label']) !!}
                  <select name="lesson_type" id="lesson_type" class="form-control">
					  <option value="1">Other</option>
					  <option value="2">Scorm</option>
					  <option value="3" selected="selected">AICC HACP</option>
					  </select>
                </div>
                <div class="col-2 form-group" id="videominutes">
                    {!! Form::label('lesson_type', trans('labels.backend.lessons.fields.lesson_video_min'), ['class' => 'control-label']) !!}
                  <input type="text" name="videominutes"  class="form-control number" placeholder="Total Video Time (minutes)">
                </div>
                <div id="lesson_score">
					<div class="row">
                        <div class="col-12 form-group" >
                            <label>Lesson Video With Test</label>
                            <select name="scrom_test" id="scrom_test" class="form-control">
                                <option value="0">No</option>
                                <option value="1" selected>Yes</option>
                            </select>
                        </div>
                    </div>
				</div>
                <div id="lesson_score1">
                    <div class="row">
                        <div class="col-1 form-group" ></div>
                        <div class="col-5 form-group" >
                            {!! Form::label('lesson_type', trans('labels.backend.lessons.fields.lesson_score'), ['class' => 'control-label']) !!}
                          <input type="text" name="lesson_score" value="60"  class="form-control number" placeholder="Passing Score">
                        </div>
                            <div class="col-5 form-group" >
                            {!! Form::label('lesson_type', trans('labels.backend.lessons.fields.lesson_attempt'), ['class' => 'control-label']) !!}
                          <input type="text" name="lesson_attempt"  class="form-control number" placeholder="Attempt">
                        </div>
                       
                    </div>
                </div>    
            </div>
			   
            <div class="row" style="display:none;" id="downloadfile">
                <div class="col-12 form-group">
                    {!! Form::label('downloadable_files', trans('labels.backend.lessons.fields.downloadable_files').' '.trans('labels.backend.lessons.max_file_size'), ['class' => 'control-label']) !!}
                    {!! Form::file('downloadable_files[]', [
                        'multiple',
                        'class' => 'form-control file-upload',
                        'id' => 'downloadable_files',
                        'accept' => "image/jpeg,image/gif,image/png,application/msword,audio/mpeg,application/vnd.ms-excel,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet,application,application/vnd.openxmlformats-officedocument.presentationml.presentation,application/vnd.ms-powerpoint,application/pdf,video/mp4"
                        ]) !!}
                    <div class="photo-block">
                        <div class="files-list"></div>
                    </div>

                </div>
            </div>
            <div class="row" style="display:none;" id="addfile">
                <div class="col-12 form-group">
                    {!! Form::label('pdf_files', trans('labels.backend.lessons.fields.add_pdf'), ['class' => 'control-label']) !!}
                    {!! Form::file('add_pdf', [
                        'class' => 'form-control file-upload pdf1',
                         'id' => 'add_pdf',
                        'accept' => "application/pdf"

                        ]) !!}
		<p style="color:green"><strong>Upload : </strong>Upload pdf  file in file input</p>
                </div>
            </div>

            <div class="row" style="display:none;" id="addaudio">
                <div class="col-12 form-group">
                    {!! Form::label('audio_files', trans('labels.backend.lessons.fields.add_audio'), ['class' => 'control-label']) !!}
                    {!! Form::file('add_audio', [
                        'class' => 'form-control file-upload audio1',
                         'id' => 'add_audio',
                        'accept' => "audio/mpeg3"

                        ]) !!}
		<p style="color:green"><strong>Upload : </strong>Upload .mp3 file in file input</p>
                </div>
		
            </div>

            <div class="row" id="sromfile">
                <div class="col-12 col-lg-12 form-group">
                    {!! Form::label('lesson_scrom_file',  $title." Package .zip (Scorm/AICC)", ['class' => 'control-label']) !!}
                    {!! Form::file('lesson_scrom_file',  ['class' => 'form-control zip', 'accept' => "zip"]) !!}
                    {!! Form::hidden('lesson_scrom_file_max_size', 8) !!}
                    {!! Form::hidden('lesson_scrom_file_max_width', 4000) !!}
                    {!! Form::hidden('lesson_scrom_file_max_height', 4000) !!}
		    <p style="color:green"><strong>Upload : </strong>Upload zip(Scrom zip and AICC zip) file in file input</p>
                </div>
            </div>

            <div class="row">
                <div class="col-md-12 form-group">
                    {!! Form::label('add_video', trans('labels.backend.lessons.fields.add_video'), ['class' => 'control-label']) !!}

                    {!! Form::select('media_type', ['youtube' => 'Youtube','vimeo' => 'Vimeo','upload' => 'Upload','embed' => 'Embed'],null,['class' => 'form-control', 'placeholder' => 'Select One','id'=>'media_type' ]) !!}

                    {!! Form::text('video', old('video'), ['class' => 'form-control mt-3 d-none', 'placeholder' => trans('labels.backend.lessons.enter_video_url'),'id'=>'video'  ]) !!}

                    {!! Form::file('', ['class' => 'form-control mt-3 d-none fvideo', 'placeholder' => trans('labels.backend.lessons.enter_video_url'),'id'=>'video_file'  ]) !!}
                    <div id="upload-status"></div>
                    <div class="progress-wrapper">
                        <progress id="progress-bar" value="0" max="100"></progress>
                        <span id="progress-label">0%</span>
                    </div>

                    @lang('labels.backend.lessons.video_guide')

                </div>
            </div>
            <div class="row">
                <div class="col-12 col-lg-4 form-group">
                    <label class="control-label require">Status</label>
                    <select class="form-control select2"  name="statuss" required>
                        <option value="1" selected>Activate</option>
                        <option value="0" >Deactivate</option>
                    </select>
                </div>
            </div>
            <div class="row">

                <div class="col-12 col-lg-3 form-group">
                    <div class="checkbox">
                        {!! Form::hidden('published', 0) !!}
                        {!! Form::checkbox('published', 1, false, []) !!}
                        {!! Form::label('published', trans('labels.backend.lessons.fields.published'), ['class' => 'checkbox control-label font-weight-bold','required']) !!}
                    </div>
                </div>
                <div class="col-12  text-left form-group">
                    {!! Form::submit(trans('strings.backend.general.app_save'), ['class' => 'btn  btn-danger']) !!}
                </div>
            </div>
        </div>
    </div>
    <input type="hidden" name="chunk_video_name" id="chunk_video_name">
    <input type="hidden" name="fileSize" id="fileSize">

    {!! Form::close() !!}
@stop

@push('after-scripts')
    <script src="{{asset('assets/plugins/ckeditor/ckeditor.js')}}"></script>
    <script src="{{asset('plugins/bootstrap-tagsinput/bootstrap-tagsinput.js')}}"></script>
    <script>
        $( document ).ready(function() {
            var checkType = {{ $type }};
            if (checkType == 2) {
                $("#lesson_score").hide();
                $("#lesson_score1").hide();
            }
        });
        $(".progress-wrapper").hide();
		function textCounter(field,cnt, maxlimit) {         
			var cntfield = document.getElementById(cnt)	
			 if (field.value.length > maxlimit) // if too long...trim it!
				field.value = field.value.substring(0, maxlimit);
				// otherwise, update 'characters left' counter
				else
				cntfield.value = maxlimit - field.value.length;
		}
        $('.editor').each(function () {
            CKEDITOR.replace($(this).attr('id'), {
                toolbarGroups: [{
                    "name": "basicstyles",
                    "groups": ["basicstyles"]
                },
                    {
                        "name": "links",
                        "groups": ["links"]
                    },
                    {
                        "name": "paragraph",
                        "groups": ["list", "blocks"]
                    },
                    {
                        "name": "document",
                        "groups": ["mode"]
                    },
                    {
                        "name": "insert",
                        "groups": ["insert"]
                    },
                    {
                        "name": "styles",
                        "groups": ["styles"]
                    },
                    {
                        "name": "about",
                        "groups": ["about"]
                    }
                ],
                // Remove the redundant buttons from toolbar groups defined above.
                removeButtons: 'Underline,Strike,Subscript,Superscript,Anchor,Styles,Specialchar'
            });
        });

        var uploadField = $('input[type="file"]');

        $(document).on('change', 'input[name="lesson_image"]', function () {
            var $this = $(this);
            $(this.files).each(function (key, value) {
                if (value.size > 5000000) {
                    alert('"' + value.name + '"' + 'exceeds limit of maximum file upload size')
                    $this.val("");
                }
            })
        });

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
		
		 $("#lesson_type").change(function () {
        var lesson_type = this.value;
        
			if(lesson_type==2)
			{
				$("#downloadfile").hide();
				$("#addfile").hide();
				$("#addaudio").hide();
				$("#sromfile").show();
				$("#lesson_score").show();
				$("#lesson_score1").show();
                $('#scrom_test').val('1');
                $("#videominutes").show();
			}
            if(lesson_type==1)
            {
				$("#downloadfile").show();
				$("#addfile").show();
				$("#addaudio").show();
				$("#sromfile").hide();
				$("#lesson_score").hide();
                $("#lesson_score1").hide();
                $("#videominutes").hide();
            }
            if(lesson_type==3)
            {
				$("#downloadfile").hide();
				$("#addfile").hide();
				$("#addaudio").hide();
				$("#sromfile").show();
				$("#lesson_score").show();
                $("#lesson_score1").show();
                $("#videominutes").show();
                $('#scrom_test').val('1');
            }
			 
        
    });
         $("#scrom_test").change(function () {
        var scrom_test = this.value;
            if(scrom_test==1)
            {
                $("#lesson_score1").show();
                
                
            }
             if(scrom_test==0)
             {
                $("#lesson_score1").hide();
                $('#lesson_score1').find('input').val('');
             }
             
        
    });
		

    </script>
<script>
	$(function() {//<-- wrapped here
  $('.restrict').on('input', function() {
    this.value = this.value.replace(/[^a-zA-Z\s]/g, ''); //<-- replace all other than given set of values
  });
 // $('.restrictss').on('input', function() {
            //     this.value = this.value.replace(/[^0-9a-zA-Z\s]/g,
            //     ''); //<-- replace all other than given set of values
            // });
$('.slug').on('input', function() {
    this.value = this.value.replace(/[^a-zA-Z-\s]/g, ''); //<-- replace all other than given set of values
  });
  $('.number').on('input', function() {
    this.value = this.value.replace(/[^0-9]/g, ''); //<-- replace all other than given set of values
  });

});
	</script>
<script>
$('.zip').change(
   function () {
     var fileExtension = ['zip'];
         if ($.inArray($(this).val().split('.').pop().toLowerCase(), fileExtension) == -1) {
                alert("Only '.zip' formats are allowed.");
		$(".zip").val('');
                return false; 
	}
});
</script>
<script>
$('.pdf1').change(
   function () {
     var fileExtension = ['pdf'];
         if ($.inArray($(this).val().split('.').pop().toLowerCase(), fileExtension) == -1) {
                alert("Only '.pdf' formats are allowed.");
		$(".pdf1").val('');
                return false; 
	}
});
</script>
<script>
$('.audio').change(
   function () {
     var fileExtension = ['mp3'];
         if ($.inArray($(this).val().split('.').pop().toLowerCase(), fileExtension) == -1) {
                alert("Only '.mp3' formats are allowed.");
		$(".audio").val('');
                return false; 
	}
});
</script>

<script>
$('.limg').change(
   function () {
     var fileExtension = ['png','jpeg','jpg','PNG','JPEG','JPG'];
         if ($.inArray($(this).val().split('.').pop().toLowerCase(), fileExtension) == -1) {
                alert("Only '.png,.jpeg,.jpg,.PNG,.JPEG',.JPG' formats are allowed.");
		$(".limg").val('');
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


// ******************* Start Upload Chunk Video  ****************** 
    var APP_URL = {!! json_encode(url('/')) !!};
    var url_route = APP_URL+"/user/upload_video_chunk";

    const uploadInput = document.getElementById('video_file');
    const uploadStatus = document.getElementById('upload-status');
    const chunkSize = 1024 * 1024 * 2; // 5 MB chunks (adjust as needed)
    let file, chunks, currentChunk, totalChunks;

    uploadInput.addEventListener('change', handleFileSelect);

    // Define handleSuccessResponse function
    function handleSuccessResponse(data) {
        $('#chunk_video_name').val(data.get_videoName);
        $('#fileSize').val(data.get_fileSize);
    }

    function uploadNextChunk() {
        $('.btn-primary').prop('disabled', true);
        const start = currentChunk * chunkSize;
        const end = Math.min(start + chunkSize, file.size);
        const chunk = file.slice(start, end);
        const videoname = $('#video_file').val().replace(/C:\\fakepath\\/i, '');
        const formData = new FormData();
        const fileSize = file.size;

        formData.append('file', chunk);
        formData.append('chunkIndex', currentChunk);
        formData.append('totalChunks', totalChunks);
        formData.append('_token', "{{csrf_token()}}");
        formData.append('fileSize', fileSize);
        formData.append('videoname', videoname);

        const progressBar = document.getElementById('progress-bar');
        const progressLabel = document.getElementById('progress-label');

        // Send the chunks to Laravel endpoint
        fetch(url_route, {
            method: 'POST',
            body: formData
        })
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok');
            }
            return response;
        })
        .then(response => response.json())
        .then(data => {
            currentChunk++;
            const progress = Math.round((currentChunk / totalChunks) * 100);
            progressBar.value = progress;
            progressLabel.innerHTML = `${progress}%`;

            if (currentChunk < totalChunks) {
                // Continue uploading the next chunk
                uploadNextChunk();
            } else {
                // All chunks uploaded
                // uploadStatus.innerHTML = `Upload video completed!`;
                $('.btn-primary').prop('disabled', false);
                handleSuccessResponse(data);
            }
        })
        .catch(error => {
            console.error('Error uploading chunk:', error);
            $(".progress-wrapper").hide();
            uploadStatus.innerHTML = `Error uploading. Please try again.`;
        });
    }

    function handleFileSelect(event) {
        $(".progress-wrapper").show();
        file = event.target.files[0];
        chunks = Math.ceil(file.size / chunkSize);
        currentChunk = 0;
        totalChunks = chunks;
        // uploadStatus.innerHTML = `Uploading ${file.name} in ${chunks} chunks. Please wait...`;

        // Reset progress bar and label
        const progressBar = document.getElementById('progress-bar');
        const progressLabel = document.getElementById('progress-label');
        progressBar.value = 0;
        progressLabel.innerHTML = '0%';

        uploadNextChunk();
    }

// ******************* End Start Upload Chunk Video  ****************** 


</script>


@endpush