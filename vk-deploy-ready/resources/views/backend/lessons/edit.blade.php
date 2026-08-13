@extends('backend.layouts.app')
@section('title', __('labels.backend.lessons.title') . ' | ' . app_name())

@push('after-styles')
    <link rel="stylesheet" type="text/css" href="{{ asset('plugins/bootstrap-tagsinput/bootstrap-tagsinput.css') }}">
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

@php
    $title = '';
    if($type == 1){
        $title = 'Course';
    }

    if($type == 2){
        $title = 'Aspire Journey';
    }
    
@endphp
@section('content')
    {!! Form::model($lesson, ['method' => 'PUT', 'route' => ['admin.lessons.update', $lesson->id], 'files' => true]) !!}

    <div class="card">
        <div class="card-header">
            <h3 class="page-title float-left mb-0">@lang('labels.backend.lessons.edit')</h3>
            <div class="float-right">
                <a href="{{ route('admin.lessons.index', ['course_id' => base64_encode($lesson->course_id)]) }}"
                    class="btn btn-success">@lang('labels.backend.lessons.view')</a>
            </div>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-12 col-lg-6 form-group">
                    {!! Form::label('course_id', $title .' Title', ['class' => 'control-label']) !!}
                    <select name="course_id" class="form-control js-example-placeholder-single select2" required>
                        @foreach ($courses as $key => $value)
                            <option value="{{ $key }}"
                                @if ($key == $lesson->course_id) selected @endif>{{ $value }} </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-lg-6 form-group">
                    {!! Form::label('title', trans('labels.backend.lessons.fields.title'), ['class' => 'control-label require']) !!}
                    {!! Form::text('title', old('title'), [
                        'class' => 'form-control',
                        'placeholder' => trans('labels.backend.lessons.fields.title'),
                        'required' => '',
                    ]) !!}

                </div>
            </div>

            <div class="row">
               
                @if ($lesson->lesson_image)
                    <div class="col-12 col-lg-5 form-group">

                        {!! Form::label(
                            'lesson_image',
                            trans('labels.backend.lessons.fields.lesson_image') . ' ' . trans('labels.backend.lessons.max_file_size'),
                            ['class' => 'control-label'],
                        ) !!}
                        {!! Form::file('lesson_image', [
                            'class' => 'form-control limg',
                            'accept' => 'image/jpeg,image/gif,image/png',
                            'style' => 'margin-top: 4px;',
                        ]) !!}
                        {!! Form::hidden('lesson_image_max_size', 8) !!}
                        {!! Form::hidden('lesson_image_max_width', 4000) !!}
                        {!! Form::hidden('lesson_image_max_height', 4000) !!}
                    </div>
                    <div class="col-lg-1 col-12 form-group">
                        <a href="{{ asset('storage/uploads/' . $lesson->lesson_image) }}" target="_blank"><img
                                src="{{ asset('storage/uploads/' . $lesson->lesson_image) }}" height="65px"
                                width="65px"></a>
                    </div>
                @else
                    <div class="col-12 col-lg-6 form-group">

                        {!! Form::label(
                            'lesson_image',
                            trans('labels.backend.lessons.fields.lesson_image') . ' ' . trans('labels.backend.lessons.max_file_size'),
                            ['class' => 'control-label'],
                        ) !!}
                        {!! Form::file('lesson_image', ['class' => 'form-control']) !!}
                        {!! Form::hidden('lesson_image_max_size', 8) !!}
                        {!! Form::hidden('lesson_image_max_width', 4000) !!}
                        {!! Form::hidden('lesson_image_max_height', 4000) !!}
                    </div>
                @endif
                <div class="col-12 col-lg-6 form-group">
                    {!! Form::label('slug', 'Is Lab Part Of ' . $title, ['class' => 'control-label require']) !!}
                    <select name="practice_type" class="form-control">
                        <option value="">Please Select</option>
                        @if ($lesson->practice_type == 1)
                            <option value="0">Yes</option>
                            <option value="1" selected>No</option>
                        @else
                            <option value="0" selected>Yes</option>
                            <option value="1">No</option>
                        @endif

                    </select>
                </div>
            </div>
            <div class="row">

            </div>
            <div class="row">
                <div class="col-12 form-group">
                    {!! Form::label('full_text', trans('labels.backend.lessons.fields.description'), ['class' => 'control-label']) !!}
                    {!! Form::textarea('full_text', old('full_text'), ['class' => 'form-control editor', 'placeholder' => '']) !!}
                </div>
            </div>
            <div class="row">
                <div class="col-2 form-group">
                    {!! Form::label('lesson_type', trans('labels.backend.lessons.fields.lesson_type'), ['class' => 'control-label']) !!}
                  <select name="lesson_types" id="lesson_type" class="form-control">
					  <option value="1" @if($lesson->lesson_type =='1') selected="selected" @endif>Other</option>
					  <option value="2" @if($lesson->lesson_type =='2') selected="selected" @endif>Scorm</option>
					  <option value="3" @if($lesson->lesson_type =='3') selected="selected" @endif >AICC HACP</option>
					  </select>
                </div>     
                <div class="col-2 form-group" id="videominutes" @if($lesson->lesson_type =='1' ) style="display:none;" @endif>
                    {!! Form::label('lesson_type', trans('labels.backend.lessons.fields.lesson_video_min'), [
                        'class' => 'control-label number',
                    ]) !!}
                    {!! Form::text('videominutes', old('videominutes'), [
                        'class' => 'form-control number',
                        'placeholder' => trans('labels.backend.lessons.fields.lesson_video_min'),
                    ]) !!}
                </div>           
                <div id="lesson_score" @if($lesson->lesson_type =='1' ) style="display:none;" @endif>
                    <div class="row">
                        <div class="col-12 form-group">
                            <label>Lesson Video With Test</label>
                            <select name="scrom_test" id="scrom_test" class="form-control">
                                @if ($lesson->scrom_test == 1)
                                    <option value="0">No</option>
                                    <option value="1" selected>Yes</option>
                                @else
                                    <option value="0" selected>No</option>
                                    <option value="1">Yes</option>
                                @endif
                            </select>
                        </div>
                    </div>
                </div>
                
                <div id="lesson_score1" @if($lesson->scrom_test =='0' || $lesson->lesson_type =='1' ) style="display:none;" @endif>
                    <div class="row">
                        <div class="col-1 form-group" ></div>
                        <div class="col-5 form-group">
                            {!! Form::label('lesson_score', trans('labels.backend.lessons.fields.lesson_score'), [
                                'class' => 'control-label',
                            ]) !!}
                            {!! Form::text('lesson_score', old('lesson_score'), [
                                'class' => 'form-control number',
                                'placeholder' => trans('labels.backend.lessons.fields.lesson_score'),
                            ]) !!}
                        </div>
                        <div class="col-5 form-group">
                            {!! Form::label('lesson_type', trans('labels.backend.lessons.fields.lesson_attempt'), [
                                'class' => 'control-label',
                            ]) !!}
                            {!! Form::text('lesson_attempt', old('lesson_attempt'), [
                                'class' => 'form-control number',
                                'placeholder' => trans('labels.backend.lessons.fields.lesson_attempt'),
                            ]) !!}
                        </div>
                       
                    </div>    
                </div>
            </div>

            {{-- <input type="hidden" name="lesson_types" value="{{$lesson->lesson_type}}"> --}}
                    <div class="row" id="sromfile" @if($lesson->lesson_type =='1') style="display:none;" @endif>
                        <div class="col-12 col-lg-12 form-group">
                            {!! Form::label('lesson_scrom_file', $title." Package .zip (Scorm/AICC)", [
                                'class' => 'control-label',
                            ]) !!}
                            {!! Form::file('lesson_scrom_file', ['class' => 'form-control zip', 'accept' => 'zip']) !!}
                            {!! Form::hidden('lesson_scrom_file_max_size', 8) !!}
                            {!! Form::hidden('lesson_scrom_file_max_width', 4000) !!}
                            {!! Form::hidden('lesson_scrom_file_max_height', 4000) !!}
                            <p style="color:green"><strong>Upload : </strong>Upload zip(Scrom zip and AICC) file in file input
                            </p>
                            <p style="color:green"><strong>Old File : </strong>{{ $lesson->lesson_id }}</p>
                        </div>
                    </div>

            {{-- @if ($lesson->lesson_type != 1)
                <div class="row">
                    <div class="col-md-12 form-group">
                        {!! Form::label('add_video', trans('labels.backend.lessons.fields.add_video'), ['class' => 'control-label']) !!}
                        {!! Form::select(
                            'media_type',
                            ['youtube' => 'Youtube', 'vimeo' => 'Vimeo', 'upload' => 'Upload', 'embed' => 'Embed'],
                            $lesson->mediavideo ? $lesson->mediavideo->type : null,
                            ['class' => 'form-control', 'placeholder' => 'Select One', 'id' => 'media_type'],
                        ) !!}


                        {!! Form::text('video', $lesson->mediavideo ? $lesson->mediavideo->url : null, [
                            'class' => 'form-control mt-3 d-none',
                            'placeholder' => trans('labels.backend.lessons.enter_video_url'),
                            'id' => 'video',
                        ]) !!}

                        {!! Form::file('video_file', [
                            'class' => 'form-control mt-3 d-none fvideo',
                            'placeholder' => trans('labels.backend.lessons.enter_video_url'),
                            'id' => 'video_file',
                            'accept' => 'video/mp4',
                        ]) !!}
                        <input type="hidden" name="old_video_file"
                            value="{{ $lesson->mediavideo && $lesson->mediavideo->type == 'upload' ? $lesson->mediavideo->url : '' }}">


                        @if ($lesson->mediavideo && $lesson->mediavideo->type == 'upload')
                            <video width="300" class="mt-2 d-none video-player" controls>
                                <source
                                    src="{{ $lesson->mediavideo && $lesson->mediavideo->type == 'upload' ? $lesson->mediavideo->url : '' }}"
                                    type="video/mp4">
                                Your browser does not support HTML5 video.
                            </video>
                        @endif

                        @lang('labels.backend.lessons.video_guide')
                    </div>
                </div>
            @else
                <input type="hidden" name="lesson_types" value="1"> --}}
                <div class="row" @if($lesson->lesson_type =='2' || $lesson->lesson_type =='3' ) style="display:none;" @endif id="downloadfile">
                    <div class="col-12 form-group">
                        {!! Form::label(
                            'downloadable_files',
                            trans('labels.backend.lessons.fields.downloadable_files') . ' ' . trans('labels.backend.lessons.max_file_size'),
                            ['class' => 'control-label'],
                        ) !!}
                        {!! Form::file('downloadable_files[]', [
                            'multiple',
                            'class' => 'form-control file-upload',
                            'id' => 'downloadable_files',
                            'accept' =>
                                'image/jpeg,image/gif,image/png,application/msword,audio/mpeg,application/vnd.ms-excel,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet,application,application/vnd.openxmlformats-officedocument.presentationml.presentation,application/vnd.ms-powerpoint,application/pdf,video/mp4',
                        ]) !!}
                        <div class="photo-block mt-3">
                            <div class="files-list">
                                @if (count($lesson->downloadableMedia) > 0)
                                    @foreach ($lesson->downloadableMedia as $media)
                                        <p class="form-group">
                                            <a href="{{ asset('storage/uploads/' . $media->name) }}"
                                                target="_blank">{{ $media->name }}
                                                ({{ $media->size }} KB)
                                            </a>
                                            <a href="#" data-media-id="{{ $media->id }}"
                                                class="btn btn-xs btn-danger delete remove-file">@lang('labels.backend.lessons.remove')</a>
                                        </p>
                                    @endforeach
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row" @if($lesson->lesson_type =='2' || $lesson->lesson_type =='3' ) style="display:none;" @endif id="addfile">
                    <div class="col-12 form-group">
                        {!! Form::label('pdf_files', trans('labels.backend.lessons.fields.add_pdf'), ['class' => 'control-label']) !!}
                        {!! Form::file('add_pdf', [
                            'class' => 'form-control file-upload pdf1',
                            'id' => 'add_pdf',
                            'accept' => 'application/pdf',
                        ]) !!}
                        <p style="color:green"><strong>Upload : </strong>Upload .pdf file in file input</p>
                        <div class="photo-block mt-3">
                            <div class="files-list">
                                @if ($lesson->mediaPDF)
                                    <p class="form-group">
                                        <a href="{{ asset('storage/uploads/' . $lesson->mediaPDF->name) }}"
                                            target="_blank">{{ $lesson->mediaPDF->name }}
                                            ({{ $lesson->mediaPDF->size }} KB)</a>
                                        <a href="#" data-media-id="{{ $lesson->mediaPDF->id }}"
                                            class="btn btn-xs btn-danger delete remove-file">@lang('labels.backend.lessons.remove')</a>
                                        <iframe src="{{ asset('storage/uploads/' . $lesson->mediaPDF->name) }}"
                                            width="100%" height="500px">
                                        </iframe>
                                    </p>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row" @if($lesson->lesson_type =='2' || $lesson->lesson_type =='3' ) style="display:none;" @endif id="addaudio">
                    <div class="col-12 form-group">
                        {!! Form::label('pdf_files', trans('labels.backend.lessons.fields.add_audio'), ['class' => 'control-label']) !!}
                        {!! Form::file('add_audio', [
                            'class' => 'form-control file-upload audio',
                            'id' => 'add_audio',
                            'accept' => 'audio/mpeg3',
                        ]) !!}
                        <p style="color:green"><strong>Upload : </strong>Upload .mp3 file in file input</p>
                        <div class="photo-block mt-3">
                            <div class="files-list">
                                @if ($lesson->mediaAudio)
                                    <p class="form-group">
                                        <a href="{{ asset('storage/uploads/' . $lesson->mediaAudio->name) }}"
                                            target="_blank">{{ $lesson->mediaAudio->name }}
                                            ({{ $lesson->mediaAudio->size }} KB)</a>
                                        <a href="#" data-media-id="{{ $lesson->mediaAudio->id }}"
                                            class="btn btn-xs btn-danger delete remove-file">@lang('labels.backend.lessons.remove')</a>
                                        <audio id="player" controls>
                                            <source src="{{ $lesson->mediaAudio->url }}" type="audio/mp3" />
                                        </audio>
                                    </p>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12 form-group">
                        {!! Form::label('add_video', trans('labels.backend.lessons.fields.add_video'), ['class' => 'control-label']) !!}
                        {!! Form::select(
                            'media_type',
                            ['youtube' => 'Youtube', 'vimeo' => 'Vimeo', 'upload' => 'Upload', 'embed' => 'Embed'],
                            $lesson->mediavideo ? $lesson->mediavideo->type : null,
                            ['class' => 'form-control', 'placeholder' => 'Select One', 'id' => 'media_type'],
                        ) !!}


                        {!! Form::text('video', $lesson->mediavideo ? $lesson->mediavideo->url : null, [
                            'class' => 'form-control mt-3 d-none',
                            'placeholder' => trans('labels.backend.lessons.enter_video_url'),
                            'id' => 'video',
                        ]) !!}

                {!! Form::file('', [
                    'class' => 'form-control mt-3 d-none fvideo',
                    'placeholder' => trans('labels.backend.lessons.enter_video_url'),
                    'id' => 'video_file',
                    'accept' => 'video/mp4',
                ]) !!}
                <input type="hidden" name="old_video_file"
                    value="{{ $lesson->mediavideo && $lesson->mediavideo->type == 'upload' ? $lesson->mediavideo->url : '' }}">


                @if ($lesson->mediavideo && $lesson->mediavideo->type == 'upload')
                    <video width="300" class="mt-2 d-none video-player" controls>
                        <source
                            src="{{ $lesson->mediavideo && $lesson->mediavideo->type == 'upload' ? $lesson->mediavideo->url : '' }}"
                            type="video/mp4">
                        Your browser does not support HTML5 video.
                    </video>
                @endif
                <div id="upload-status"></div>
                <div class="progress-wrapper">
                    <progress id="progress-bar" value="0" max="100"></progress>
                    <span id="progress-label">0%</span>
                </div>

                        @lang('labels.backend.lessons.video_guide')
                    </div>
                </div>
            {{-- @endif --}}
            <div class="row">
                <div class="col-12 col-lg-4 form-group">
                    <label class="control-label require">Status</label>
                    <select class="form-control select2"  name="statuss" required>
                        <option value="1"  @if ($lesson->statuss == 1) selected="selected" @endif>Activate</option>
                        <option value="0" @if ($lesson->statuss == 0) selected="selected" @endif>Deactivate</option>
                    </select>
                </div>
            </div>
            <div class="row">
                <div class="col-12 col-lg-3  form-group">
                    {!! Form::hidden('published', 0) !!}
                    {!! Form::checkbox('published', 1, old('published'), []) !!}
                    {!! Form::label('published', trans('labels.backend.lessons.fields.published'), [
                        'class' => 'control-label control-label font-weight-bold',
                    ]) !!}
                </div>
            </div>
            <div class="col-12  text-left form-group">
                {!! Form::submit(trans('strings.backend.general.app_update'), ['class' => 'btn  btn-primary']) !!}
            </div>
        </div>
    </div>
</div>
<input type="hidden" name="chunk_video_name" id="chunk_video_name">
<input type="hidden" name="fileSize" id="fileSize">

{!! Form::close() !!}
@stop

@push('after-scripts')
    <script src="{{ asset('plugins/bootstrap-tagsinput/bootstrap-tagsinput.js') }}"></script>

    <script src="{{ asset('assets/plugins/ckeditor/ckeditor.js') }}"></script>
    <script>
        $( document ).ready(function() {
            var checkType = {{ $type }};
            if (checkType == 2) {
                $("#lesson_score").hide();
                $("#lesson_score1").hide();
            }
        });
        
        $(".progress-wrapper").hide();
        function textCounter(field, cnt, maxlimit) {
            var cntfield = document.getElementById(cnt)
            if (field.value.length > maxlimit) // if too long...trim it!
                field.value = field.value.substring(0, maxlimit);
            // otherwise, update 'characters left' counter
            else
                cntfield.value = maxlimit - field.value.length;
        }
        $(document).ready(function() {
            var cdescription = $("#cdescription").val();
            var field = cdescription.length;
            var desclength = 500;
            var lengthdesc = desclength - field;
            $("#descriptionlength").val(lengthdesc);
        });
        $('.editor').each(function() {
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

        $(document).ready(function() {
            $(document).on('click', '.delete', function(e) {
                e.preventDefault();
                var parent = $(this).parent('.form-group');
                var confirmation = confirm('{{ trans('strings.backend.general.are_you_sure') }}')
                if (confirmation) {
                    var media_id = $(this).data('media-id');
                    $.post('{{ route('admin.media.destroy') }}', {
                            media_id: media_id,
                            _token: '{{ csrf_token() }}'
                        },
                        function(data, status) {
                            if (data.success) {
                                parent.remove();
                            } else {
                                alert('Something Went Wrong')
                            }
                        });
                }
            })
        });

        var uploadField = $('input[type="file"]');


        $(document).on('change', 'input[name="lesson_image"]', function() {
            var $this = $(this);
            $(this.files).each(function(key, value) {
                if (value.size > 5000000) {
                    alert('"' + value.name + '"' + 'exceeds limit of maximum file upload size')
                    $this.val("");
                }
            })
        });

        @if ($lesson->mediavideo)
            @if ($lesson->mediavideo->type != 'upload')
                $('#video').removeClass('d-none').attr('required', true);
                $('#video_file').addClass('d-none').attr('required', false);
                $('.video-player').addClass('d-none');
            @elseif ($lesson->mediavideo->type == 'upload')
                $('#video').addClass('d-none').attr('required', false);
                $('#video_file').removeClass('d-none').attr('required', false);
                $('.video-player').removeClass('d-none');
            @else
                $('.video-player').addClass('d-none');
                $('#video_file').addClass('d-none').attr('required', false);
                $('#video').addClass('d-none').attr('required', false);
            @endif
        @endif

        $(document).on('change', '#media_type', function() {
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
        $(function() { //<-- wrapped here
            $('.restrict').on('input', function() {
                this.value = this.value.replace(/[^a-zA-Z\s]/g,
                ''); //<-- replace all other than given set of values
            });
            $('.restrictss').on('input', function() {
                this.value = this.value.replace(/[^0-9a-zA-Z\s]/g,
                ''); //<-- replace all other than given set of values
            });

            $('.slug').on('input', function() {
                this.value = this.value.replace(/[^a-zA-Z-\s]/g,
                ''); //<-- replace all other than given set of values
            });
            $('.number').on('input', function() {
                this.value = this.value.replace(/[^0-9]/g,
                ''); //<-- replace all other than given set of values
            });

        });
    </script>
    <script>
        $('.zip').change(
            function() {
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
            function() {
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
            function() {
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
            function() {
                var fileExtension = ['png', 'jpeg', 'jpg', 'PNG', 'JPEG', 'JPG'];
                if ($.inArray($(this).val().split('.').pop().toLowerCase(), fileExtension) == -1) {
                    alert("Only '.png,.jpeg,.jpg,.PNG,.JPEG',.JPG' formats are allowed.");
                    $(".limg").val('');
                    return false;
                }
            });
    </script>
    <script>
        $('.fvideo').change(
            function() {
                var fileExtension = ['mp4'];
                if ($.inArray($(this).val().split('.').pop().toLowerCase(), fileExtension) == -1) {
                    alert("Only '.mp4' formats are allowed.");
                    $(".fvideo").val('');
                    return false;
                }
            });
            
        <!-- ******************* Start Upload Chunk Video  ****************** -->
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

        <!-- ******************* End Upload Chunk Video  ****************** -->
    </script>
@endpush
