@extends('backend.layouts.app')
@section('title', __('labels.backend.ministry.title').' | '.app_name())

@section('content')
    {{ html()->modelForm($courseraupgrad, 'PATCH', route('admin.courseraupgrad.update', $courseraupgrad->id))->class('form-horizontal')->acceptsFiles()->open() }}

    <div class="card">
        <div class="card-header">
            <h3 class="page-title d-inline">Edit Course upGrad</h3>
            <div class="float-right">
                <a href="{{ route('admin.courseraupgrad.index') }}"
                   class="btn btn-success">View Course upGrad</a>
            </div>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-12">
					<div class="form-group row">
                    	<div class="col-12 col-lg-6 form-group">
                        <label class="form-control-label require" for="course_name">Course Name</label>

                           <input class="form-control restrict" type="text" name="course_name" id="course_name" value="{{$courseraupgrad->course_name}}" placeholder="Course Name" required="" autofocus="">
                        </div><!--col-->
                        <div class="col-12 col-lg-6 form-group">
                        <label class="form-control-label require" for="provider">Provider</label>

                           <input class="form-control restrict" type="text" name="provider" id="provider" value="{{$courseraupgrad->provider}}" placeholder="Provider"  autofocus="">
                        </div><!--col-->
                        <div class="col-12 col-lg-6 form-group">
                        <label class="form-control-label require" for="theme">Theme</label>

                           <input class="form-control restrict" type="text" name="theme" id="theme" value="{{$courseraupgrad->theme}}" placeholder="Theme"  autofocus="">
                        </div><!--col-->
                         <div class="col-12 col-lg-6 form-group">
                        <label class="form-control-label require" for="mapped_roles">Mapped Roles</label>

                           <input class="form-control restrict" type="text" name="mapped_roles" id="mapped_roles" value="{{$courseraupgrad->mapped_roles}}" placeholder="Mapped Roles"  autofocus="">
                        </div><!--col-->
                        <div class="col-12 col-lg-6 form-group">
                        <label class="form-control-label require" for="platform">Platform</label>

                           <input class="form-control restrict" type="text" name="platform" id="platform" value="{{$courseraupgrad->platform}}" placeholder="Platform"  autofocus="">
                        </div><!--col-->
                        <div class="col-12 col-lg-6 form-group">
                        <label class="form-control-label require" for="duration">Duration</label>

                           <input class="form-control restrict" type="text" name="duration" id="duration" value="{{$courseraupgrad->duration}}" placeholder="Duration"  autofocus="">
                        </div><!--col-->
                         <div class="col-12 col-lg-6 form-group">
                        <label class="form-control-label require" for="course_fee">Course Fee</label>

                           <input class="form-control" type="text" name="course_fee" id="course_fee" value="{{$courseraupgrad->course_fee}}" placeholder="Course Fee"  autofocus="">
                        </div><!--col-->
                          <div class="col-12 col-lg-6 form-group">
                        <label class="form-control-label require" for="competency_area">Competency area</label>

                           <input class="form-control restrict" type="text" name="competency_area" id="competency_area" value="{{$courseraupgrad->competency_area}}" placeholder="Competency area"  autofocus="">
                        </div><!--col-->
                        <div class="col-12 col-lg-6 form-group">
                        <label class="form-control-label require" for="competency_theme">Competency theme</label>

                           <input class="form-control restrict" type="text" name="competency_theme" id="competency_theme" value="{{$courseraupgrad->competency_theme}}" placeholder="Competency theme"  autofocus="">
                        </div><!--col-->
						<div class="col-12 col-lg-6 form-group">
                        <label class="control-label">Status</label>
                        <select class="form-control select2"  name="status">
                            <option value="0" {{old('status',$courseraupgrad->status)=="0"? 'selected':''}}>Save</option>
                            <option value="1" {{old('status',$courseraupgrad->status)=="1"? 'selected':''}}>Save & Publish</option>
                        </select>
                    </div>
                    </div><!--form-group-->

  
                    <div class="form-group row justify-content-center">
                        <div class="col-4">
                            {{ form_cancel(route('admin.courseraupgrad.index'), __('buttons.general.cancel')) }}
                            {{ form_submit(__('buttons.general.crud.update')) }}
                        </div>
                    </div><!--col-->
                </div>
            </div>
        </div>

    </div>
    {{ html()->closeModelForm() }}
<script>
	$(function() {//<-- wrapped here
  $('.restrict').on('input', function() {
    this.value = this.value.replace(/[^a-zA-Z\s]/g, ''); //<-- replace all other than given set of values
  });
});
	</script>
@endsection
