@extends('backend.layouts.app')

@section('title', __('labels.backend.crttier.title').' | '.app_name())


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
    {{ html()->form('POST', route('admin.curriculum.upload_curriculum_file'))->acceptsFiles()->class('form-horizontal')->open() }}
    <div class="card">
        <div class="card-header">
            <h3 class="page-title d-inline">Flyer</h3>
            <div class="float-right">
                <a href="{{ route('admin.crt.index') }}"
                   class="btn btn-success">Back Training/Event</a>
            </div>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-12">
			<div class="form-group row"> 
                <div class="col-12 col-lg-4 form-group">
                    <input type="hidden" name="crt_id" value="{{$training->id}}">
                    <label class="col-md form-control-label require" for="curriculum_file">Flyer File</label>
                   <input class="form-control" type="file" name="curriculum_file" id="curriculum_file"  required="" autofocus="">
                </div>

                @if(isset($trainingcurriculum) && $trainingcurriculum->curriculum_file)
                
                    <a href="{{ route('admin.curriculumView', ['curriculumDoc' => $trainingcurriculum->curriculum_file ?? '#']) }}" style="font-size: 25px" target="_blank" data-toggle="tooltip" data-placement="top" title="View Document">
                        <img src="{{ asset('assets/img/PDF_file_icon.svg.webp') }}" width="80" height="80">
                    </a>
                @endif
         
                
				
				</div><!--form-group-->

                    <div class="form-group row ">
                        <div class="col-4">
                            {{ form_cancel(route('admin.crt.index'), __('buttons.general.cancel')) }}
                            <button class="btn btn-success pull-right" type="submit">Upload</button>
                        </div>
                    </div><!--col-->
                </div>
            </div>
        </div>
    </div>
    {{ html()->form()->close() }}


<script>
	$(function() {//<-- wrapped here
  $('.restrict').on('input', function() {
    this.value = this.value.replace(/[^a-zA-Z\s]/g, ''); //<-- replace all other than given set of values
  });
});
	</script>
@endsection
