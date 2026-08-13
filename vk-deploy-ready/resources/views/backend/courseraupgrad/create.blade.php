@extends('backend.layouts.app')

@section('title', __('Course upGrad').' | '.app_name())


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
    {{ html()->form('POST', route('admin.courseraupgrad.store'))->acceptsFiles()->class('form-horizontal')->open() }}
    <div class="card">
        <div class="card-header">
            <h3 class="page-title d-inline">Addd Course upGrad</h3>
            <div class="float-right">
                <a href="{{ route('admin.courseraupgrad.index') }}"
                   class="btn btn-success">View Course upGrad </a>
            </div>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-12">
			<div class="form-group row"> 
                <div class="col-12 col-lg-6 form-group">
                        <label class="form-control-label require" for="course_name">Course Name</label>

                           <input class="form-control restrict" type="text" name="course_name" id="course_name" value="" placeholder="Course Name" required="" autofocus="">
                        </div><!--col-->
                        <div class="col-12 col-lg-6 form-group">
                        <label class="form-control-label require" for="provider">Provider</label>

                           <input class="form-control restrict" type="text" name="provider" id="provider" value="" placeholder="Provider"  autofocus="">
                        </div><!--col-->
                        <div class="col-12 col-lg-6 form-group">
                        <label class="form-control-label require" for="theme">Theme</label>

                           <input class="form-control restrict" type="text" name="theme" id="theme" value="" placeholder="Theme"  autofocus="">
                        </div><!--col-->
                         <div class="col-12 col-lg-6 form-group">
                        <label class="form-control-label require" for="mapped_roles">Mapped Roles</label>

                           <input class="form-control restrict" type="text" name="mapped_roles" id="mapped_roles" value="" placeholder="Mapped Roles"  autofocus="">
                        </div><!--col-->
                        <div class="col-12 col-lg-6 form-group">
                        <label class="form-control-label require" for="platform">Platform</label>

                           <input class="form-control restrict" type="text" name="platform" id="platform" value="" placeholder="Platform"  autofocus="">
                        </div><!--col-->
                        <div class="col-12 col-lg-6 form-group">
                        <label class="form-control-label require" for="duration">Duration</label>

                           <input class="form-control restrict" type="text" name="duration" id="duration" value="" placeholder="Duration"  autofocus="">
                        </div><!--col-->
                         <div class="col-12 col-lg-6 form-group">
                        <label class="form-control-label require" for="course_fee">Course Fee</label>

                           <input class="form-control" type="text" name="course_fee" id="course_fee" value="" placeholder="Course Fee"  autofocus="">
                        </div><!--col-->
                          <div class="col-12 col-lg-6 form-group">
                        <label class="form-control-label require" for="competency_area">Competency area</label>

                           <input class="form-control restrict" type="text" name="competency_area" id="competency_area" value="" placeholder="Competency area"  autofocus="">
                        </div><!--col-->
                        <div class="col-12 col-lg-6 form-group">
                        <label class="form-control-label require" for="competency_theme">Competency theme</label>

                           <input class="form-control restrict" type="text" name="competency_theme" id="competency_theme" value="" placeholder="Competency theme"  autofocus="">
                        </div><!--col-->
			 <div class="col-12 col-lg-6 form-group">
              <label class="control-label">Status</label>
              <select class="form-control select2"  name="status">
              <option value="0">Save</option>
			  <option value="1">Save & Publish</option>
            </select>
            </select>
                </div>
				
				</div><!--form-group-->

                    <div class="form-group row justify-content-center">
                        <div class="col-4">
                            {{ form_cancel(route('admin.courseraupgrad.index'), __('buttons.general.cancel')) }}
                            {{ form_submit(__('buttons.general.crud.create')) }}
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
