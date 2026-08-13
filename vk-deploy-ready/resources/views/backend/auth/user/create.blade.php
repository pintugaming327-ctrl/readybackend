@extends('backend.layouts.app')

@section('title', __('labels.backend.access.users.management') . ' | ' . __('labels.backend.access.users.create'))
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

@section('breadcrumb-links')
    @include('backend.auth.user.includes.breadcrumb-links')
@endsection

@section('content')
    {{ html()->form('POST', route('admin.auth.user.store'))->class('form-horizontal')->open() }}
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-sm-5">
                        <h4 class="card-title mb-0">
                            @lang('labels.backend.access.users.management')
                            <small class="text-muted">@lang('labels.backend.access.users.create')</small>
                        </h4>
                    </div><!--col-->
                </div><!--row-->

                <hr>

                <div class="row mt-4 mb-4">
                <div class="col">
				<div class="form-group row">  
                <div class="col-12 col-lg-6 form-group">
                    {!! Form::label('ministry_id',trans('labels.backend.designations.fields.ministry_id'), ['class' => 'control-label require']) !!}
                    {!! Form::select('ministry_id', $ministry, old('ministry'), ['class' => 'form-control select2 js-example-placeholder-single ministry_id', 'multiple' => false]) !!}
                </div>
    				<div class="col-12 col-lg-6 form-group">
    				    <label class="control-label require">@lang('labels.backend.designations.fields.department_id')</label>
                        <select class="form-control select2 department_id"  name="department_id" >
                            
                        </select>
                    </div>
        			<div class="col-12 col-lg-6 form-group ">
        				<label class="control-label require">@lang('labels.backend.designations.fields.office_id')</label>
                        <select class="form-control select2" name="office_id">
                            <option value="">Please Select</option>  
                        </select>
        				
        		    </div>
            		 <div class="col-12 col-lg-6 form-group">
            				<label class="control-label require">@lang('labels.backend.designations.fields.designation')</label>
                            <select class="form-control select2"  name="designation_id">
                                <option value="">Please Select</option>  
                            </select>
            		 </div> 
            		 <div class="col-12 col-lg-6 form-group">
            				<label class="control-label require">Registration Type</label>
                            <select class="form-control select2"  name="registration_type">
                                <option value="">Please Select</option> 
            			         <option value="1">LDAP</option> 
            				    <option value="2">Manual</option> 
                            </select>
            		 </div> 
                   
                     <div class="col-12 col-lg-6 form-group rep">
                        {!! Form::label('reportingmanager_id',trans('labels.backend.designations.fields.reportingmanager_id'), ['class' => 'control-label']) !!}
                        <select class="form-control select2"  name="reportingmanager_id">
                            <option value="">Please Select</option>  
                        </select>
                        
                    </div>
                    <!-- Add ded by sudhir 18/02/2020  start-->
                    <div class="col-12 col-lg-6 form-group rep">
                        {!! Form::label('hog',trans('labels.backend.designations.fields.hog'), ['class' => 'control-label']) !!}
                        <select class="form-control select2"  name="hog">
                            <option value="">Please Select</option>  
                        </select>
                        
                    </div>

                    <div class="col-12 col-lg-6 form-group rep">
                        {!! Form::label('hod',trans('labels.backend.designations.fields.hod'), ['class' => 'control-label']) !!}
                        <select class="form-control select2"  name="hod">
                            <option value="">Please Select</option>  
                        </select>
                        
                    </div>
                
                    	 <!-- Add ded by sudhir 18/02/2020 close -->
                    <div class="col-12 col-lg-6 form-group">
                        {!! Form::label('organisationaldept_id',trans('labels.backend.designations.fields.organisationaldept_id'), ['class' => 'control-label require']) !!}
                        <select class="form-control select2"  name="organisationaldept_id">
                            <option value="">Please Select</option>  
                        </select>
                        
                    </div>	
                    <div class="col-12 col-lg-6 form-group">
                        {!! Form::label('organisationaldept_role',trans('labels.backend.designations.fields.organisationaldept_role'), ['class' => 'control-label require']) !!}
                        <select class="form-control select2"  name="organisationaldept_role">
                            <option value="">Please Select</option>  
                        </select>
                        
                    </div>
                    
				</div><!--form-group-->	
					
                        <div class="form-group row">
                            {{ html()->label(__('validation.attributes.backend.access.users.first_name'))->class('col-md-2 form-control-label require')->for('first_name') }}

                            <div class="col-md-10">
                                {{ html()->text('first_name')
                                    ->class('form-control restrict ')
                                    ->placeholder(__('validation.attributes.backend.access.users.first_name'))
                                    ->attribute('maxlength', 191)
                                    ->required()
                                    ->autofocus() }}
                            </div><!--col-->
                        </div><!--form-group-->

                        <div class="form-group row">
                        {{ html()->label(__('validation.attributes.backend.access.users.last_name'))->class('col-md-2 form-control-label require')->for('last_name') }}

                            <div class="col-md-10">
                                {{ html()->text('last_name')
                                    ->class('form-control restrict ')
                                    ->placeholder(__('validation.attributes.backend.access.users.last_name'))
                                    ->attribute('maxlength', 191)
                                    ->required() }}
                            </div><!--col-->
                        </div><!--form-group-->

                        <div class="form-group row">
                            {{ html()->label(__('validation.attributes.backend.access.users.email'))->class('col-md-2 form-control-label require')->for('email') }}

                            <div class="col-md-10">
                                {{ html()->email('email')
                                    ->class('form-control email ')
                                    ->placeholder(__('validation.attributes.backend.access.users.email'))
                                    ->attribute('maxlength', 191)
                                    ->required() }}
                            </div><!--col-->
                        </div><!--form-group-->

                        <div class="form-group row">
                            {{ html()->label(__('Phone Number'))->class('col-md-2 form-control-label require')->for('email') }}

                            <div class="col-md-10">
                                {{ html()->text('phone')
                                    ->class('form-control number ')
                                    ->placeholder(__('Phone Number'))
                                    ->attribute('maxlength', 12)
                                    ->required() }}
                            </div><!--col-->
                        </div><!--form-group-->


                        <div class="form-group row">
                            {{ html()->label(__('validation.attributes.backend.access.users.password'))->class('col-md-2 form-control-label require')->for('password') }}

                            <div class="col-md-10">
                                {{ html()->password('password')
                                    ->class('form-control ')
                                    ->placeholder(__('validation.attributes.backend.access.users.password'))
                                    ->required() }}
                            </div><!--col-->
                        </div><!--form-group-->

                        <div class="form-group row">
                            {{ html()->label(__('validation.attributes.backend.access.users.password_confirmation'))->class('col-md-2 form-control-label require')->for('password_confirmation') }}

                            <div class="col-md-10">
                                {{ html()->password('password_confirmation')
                                    ->class('form-control')
                                    ->placeholder(__('validation.attributes.backend.access.users.password_confirmation'))
                                    ->required() }}
                            </div><!--col-->
                        </div><!--form-group-->
                        
                        <div class="form-group row">
                        {{ html()->label(__('validation.attributes.backend.access.users.employee_code'))->class('col-md-2 form-control-label require')->for('last_name') }}

                            <div class="col-md-10">
                                {{ html()->text('emp_code')
                                    ->class('form-control empcode')
                                    ->placeholder(__('validation.attributes.backend.access.users.employee_code'))
                                    ->attribute('maxlength', 191)
                                    ->required() }}
                            </div><!--col-->
                        </div><!--form-group-->

                        <!-- <div class="form-group row">
                        {{ html()->label(__('validation.attributes.backend.access.users.moodle_id'))->class('col-md-2 form-control-label')->for('last_name') }}
                            <div class="col-md-10">
                                {{ html()->text('moodle')
                                    ->class('form-control')
                                    ->placeholder(__('validation.attributes.backend.access.users.moodle_id'))
                                    ->attribute('maxlength', 191)
                                    ->required() }}
                            </div>
                        </div> -->

                        <!--form-group-->

                        <div class="form-group row" >
                            {{ html()->label(__('validation.attributes.backend.access.users.isadmin'))->class('col-md-2 form-control-label require')->for('active') }}

                            <div class="col-md-4">
                                <select class="form-control select2"  name="is_admin">
                                    <option value="">Please Select</option> 
                                    <option value="1">Yes</option> 
                                    <option value="0">No</option> 
                                </select>
                                
                            </div><!--col-->

                        </div>

              

                        <!--form-group-->
                        <div class="form-group row" id="TrackDiv" style="display: none;">
                            {!! Form::label('track_id',trans('labels.backend.crts.fields.track_id'), ['class' => 'col-md-2 form-control-label']) !!}
                            <div class="col-md-4">
                                <select class="form-control select2" id="track_id" name="track_id[]" multiple="multiple">
                                      
                                </select>
                            
                            </div><!--col-->
                        </div>


                        <div class="form-group row">
                            {{ html()->label(__('validation.attributes.backend.access.users.active'))->class('col-md-2 form-control-label')->for('active') }}

                            <div class="col-md-10">
                                <label class="switch switch-label switch-pill switch-primary">
                                    {{ html()->checkbox('active', true, '1')->class('switch-input') }}
                                    <span class="switch-slider" data-checked="yes" data-unchecked="no"></span>
                                </label>
                            </div><!--col-->
                        </div><!--form-group-->

                        <div class="form-group row">
                            {{ html()->label(__('validation.attributes.backend.access.users.confirmed'))->class('col-md-2 form-control-label')->for('confirmed') }}

                            <div class="col-md-10">
                                <label class="switch switch-label switch-pill switch-primary">
                                    {{ html()->checkbox('confirmed', true, '1')->class('switch-input') }}
                                    <span class="switch-slider" data-checked="yes" data-unchecked="no"></span>
                                </label>
                            </div><!--col-->
                        </div><!--form-group-->

                        @if(! config('access.users.requires_approval'))
                            <div class="form-group row">
                                {{ html()->label(__('validation.attributes.backend.access.users.send_confirmation_email') . '<br/>' . '<small>' .  __('strings.backend.access.users.if_confirmed_off') . '</small>')->class('col-md-2 form-control-label')->for('confirmation_email') }}

                                <div class="col-md-10">
                                    <label class="switch switch-label switch-pill switch-primary">
                                        {{ html()->checkbox('confirmation_email', true, '1')->class('switch-input') }}
                                        <span class="switch-slider" data-checked="yes" data-unchecked="no"></span>
                                    </label>
                                </div><!--col-->
                            </div><!--form-group-->
                        @endif

                        <!--<div class="form-group row">
                            {{ html()->label(__('labels.backend.access.users.table.abilities'))->class('col-md-2 form-control-label') }}

                            <div class="col-md-10">
                                <div class="table-responsive">
                                    <table class="table">
                                        <thead>
                                        <tr>
                                            <th>@lang('labels.backend.access.users.table.roles')</th>
                                            <th>@lang('labels.backend.access.users.table.permissions')</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr>
                                            <td>
                                                @if($roles->count())
                                                    @foreach($roles as $role)
                                                        <div class="card">
                                                            <div class="card-header">
                                                                <div class="checkbox d-flex align-items-center">
                                                                    {{ html()->label(
                                                                            html()->checkbox('roles[]', old('roles') && in_array($role->name, old('roles')) ? true : false, $role->name)
                                                                                  ->class('switch-input')
                                                                                  ->id('role-'.$role->id)
                                                                            . '<span class="switch-slider" data-checked="on" data-unchecked="off"></span>')
                                                                        ->class('switch switch-label switch-pill switch-primary mr-2')
                                                                        ->for('role-'.$role->id) }}
                                                                    {{ html()->label(ucwords($role->name))->for('role-'.$role->id) }}
                                                                </div>
                                                            </div>
                                                            <div class="card-body">
                                                                @if($role->id != 1)
                                                                    @if($role->permissions->count())
                                                                        @foreach($role->permissions as $permission)
                                                                            <i class="fas fa-dot-circle"></i> {{ ucwords($permission->name) }}
                                                                        @endforeach
                                                                    @else
                                                                        @lang('labels.general.none')
                                                                    @endif
                                                                @else
                                                                    @lang('labels.backend.access.users.all_permissions')
                                                                @endif
                                                            </div>
                                                        </div><!--card--
                                                    @endforeach
                                                @endif
                                            </td>
                                            <td>
                                                @if($permissions->count())
                                                    @foreach($permissions as $permission)
                                                        <div class="checkbox d-flex align-items-center">
                                                            {{ html()->label(
                                                                    html()->checkbox('permissions[]', old('permissions') && in_array($permission->name, old('permissions')) ? true : false, $permission->name)
                                                                          ->class('switch-input')
                                                                          ->id('permission-'.$permission->id)
                                                                        . '<span class="switch-slider" data-checked="on" data-unchecked="off"></span>')
                                                                    ->class('switch switch-label switch-pill switch-primary mr-2')
                                                                ->for('permission-'.$permission->id) }}
                                                            {{ html()->label(ucwords($permission->name))->for('permission-'.$permission->id) }}
                                                        </div>
                                                    @endforeach
                                                @endif
                                            </td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div><!--col--
                        </div><!--form-group-->
                    </div><!--col-->
                </div><!--row-->
            </div><!--card-body-->

            <div class="card-footer clearfix">
                <div class="row">
                    <div class="col">
                        {{ form_cancel(route('admin.auth.user.index'), __('buttons.general.cancel')) }}
                    </div><!--col-->

                    <div class="col text-right">
                        {{ form_submit(__('buttons.general.crud.create')) }}
                    </div><!--col-->
                </div><!--row-->
            </div><!--card-footer-->
        </div><!--card-->
    {{ html()->form()->close() }}
	    <script type="text/javascript">
    $(document).ready(function() {

        var ministryID = $(".ministry_id").val();

            //alert(ministryID); exit;
            if(ministryID) {
                $.ajax({
                    url: 'department-ajax/'+ministryID,
                    type: "GET",
                    dataType: "json",
                    success:function(data) {
                          
                        $.each(data, function(key, value) {
                            $('select[name="department_id"]').append('<option value="'+ key +'">'+ value +'</option>');
                        });

                        var departmentID = $('select[name="department_id"]').val();
                        $.ajax({
                    url: 'office-ajax/'+departmentID,
                    type: "GET",
                    dataType: "json",
                    success:function(data) {
                        
                        var trackHtml = '<option value="">Please select</option>';
                        var locationsHtml = '<option value="">Please select</option>';
                        var orgdeptHtml = '<option value="">Please select</option>';
                        var orgroleHtml = '<option value="">Please select</option>';
                        var designationHtml = '<option value="">Please select</option>';
                        var hogHtml = '<option value="">Please select</option>';
                        var hodHtml = '<option value="">Please select</option>';
                        $('select[name="office_id"]').empty();
                        $('select[name="track_id[]"]').empty();
                        $('select[name="organisationaldept_id"]').empty();
                        $('select[name="organisationaldept_id"]').empty();
                        $('select[name="designation_id"]').empty();
                        $('select[name="hog"]').empty();
                        $('select[name="hod"]').empty();
                        $.each(data, function(stdkey, stdValue) {
                            $.each(stdValue, function(key, val) {
                                
                                if(stdkey == "locations"){
                                    locationsHtml += '<option value="'+ key +'">'+ val +'</option>';
                                }
                                if(stdkey == "tracks"){
                                    trackHtml += '<option value="'+ key +'">'+ val +'</option>';
                                }
                                 if(stdkey == "deptorg"){
                                    orgdeptHtml += '<option value="'+ key +'">'+ val +'</option>';
                                }
                                if(stdkey == "deptrole"){
                                    orgroleHtml += '<option value="'+ key +'">'+ val +'</option>';
                                }
                                if(stdkey == "designation"){
                                    designationHtml += '<option value="'+ key +'">'+ val +'</option>';
                                }
                                if(stdkey == "hog"){
                                    hogHtml += '<option value="'+ val.id +'">'+val.emp_code+'&nbsp;&nbsp; | &nbsp;&nbsp;'+val.first_name+'&nbsp;&nbsp; | &nbsp;&nbsp;'+val.desi+'</option>';
                                }
                                if(stdkey == "hod"){
                                    hodHtml += '<option value="'+ val.id +'">'+val.emp_code+'&nbsp;&nbsp; | &nbsp;&nbsp;'+val.first_name+'&nbsp;&nbsp; | &nbsp;&nbsp;'+val.desi+'</option>';
                                }
                            });
                        });
                        
                        $('select[name="office_id"]').html(locationsHtml);
                        $('select[name="track_id[]"]').html(trackHtml);
                        $('select[name="organisationaldept_id"]').html(orgdeptHtml);
                        $('select[name="organisationaldept_role"]').html(orgroleHtml);
                        $('select[name="designation_id"]').html(designationHtml);
                        $('select[name="hog"]').html(hogHtml);
                        $('select[name="hod"]').html(hodHtml);

                    }
                });
                    }
                });
            }else{
                        $("<option value='-1'>Please select</option>").appendTo('select[name="department_id"]');
                    }


            

        $('select[name="ministry_id"]').on('change', function() {
            var ministryID = $(this).val();
            //alert(ministryID); exit;
            if(ministryID) {
                $.ajax({
                    url: 'department-ajax/'+ministryID,
                    type: "GET",
                    dataType: "json",
                    success:function(data) {
                          
                        $('select[name="department_id"]').empty();
                        $("<option value='-1'>Please select</option>").appendTo('select[name="department_id"]');
                        $.each(data, function(key, value) {
                            $('select[name="department_id"]').append('<option value="'+ key +'">'+ value +'</option>');
                        });


                    }
                });
            }else{
                $('select[name="department_id"]').empty();
            }
        });
				
	   $('select[name="designation_id"]').on('change', function() {
            var designationids = $(this).val();
            if(designationids) {
                $.ajax({
                    url: 'designation-ajax-dg/'+designationids,
                    type: "GET",
                    dataType: "json",
                    success:function(data) {
                        if(data=="1"){
                            $(".rep").hide();
                        }else{
                            $(".rep").show();
                        }
                    }
                });
            }else{
                $(".rep").show();
            }

        });
	  $('select[name="department_id"]').on('change', function() {
            var departmentID = $(this).val();
            //alert(departmentID); exit;
            if(departmentID) {
                $.ajax({
                    url: 'office-ajax/'+departmentID,
                    type: "GET",
                    dataType: "json",
                    success:function(data) {
                        
                        var trackHtml = '<option value="">Please select</option>';
                        var locationsHtml = '<option value="">Please select</option>';
                        var orgdeptHtml = '<option value="">Please select</option>';
                        var orgroleHtml = '<option value="">Please select</option>';
                        var designationHtml = '<option value="">Please select</option>';
                        var hogHtml = '<option value="">Please select</option>';
                        var hodHtml = '<option value="">Please select</option>';
                        $('select[name="office_id"]').empty();
                        $('select[name="track_id[]"]').empty();
                        $('select[name="organisationaldept_id"]').empty();
                        $('select[name="organisationaldept_id"]').empty();
                        $('select[name="designation_id"]').empty();
                        $('select[name="hog"]').empty();
                        $('select[name="hod"]').empty();
                        $.each(data, function(stdkey, stdValue) {
                            $.each(stdValue, function(key, val) {
                                
                                if(stdkey == "locations"){
                                    locationsHtml += '<option value="'+ key +'">'+ val +'</option>';
                                }
                                if(stdkey == "tracks"){
                                    trackHtml += '<option value="'+ key +'">'+ val +'</option>';
                                }
                                 if(stdkey == "deptorg"){
                                    orgdeptHtml += '<option value="'+ key +'">'+ val +'</option>';
                                }
                                if(stdkey == "deptrole"){
                                    orgroleHtml += '<option value="'+ key +'">'+ val +'</option>';
                                }
                                if(stdkey == "designation"){
                                    designationHtml += '<option value="'+ key +'">'+ val +'</option>';
                                }
                                if(stdkey == "hog"){
                                    hogHtml += '<option value="'+ val.id +'">'+val.emp_code+'&nbsp;&nbsp; | &nbsp;&nbsp;'+val.first_name+'&nbsp;&nbsp; | &nbsp;&nbsp;'+val.desi+'</option>';
                                }
                                if(stdkey == "hod"){
                                    hodHtml += '<option value="'+ val.id +'">'+val.emp_code+'&nbsp;&nbsp; | &nbsp;&nbsp;'+val.first_name+'&nbsp;&nbsp; | &nbsp;&nbsp;'+val.desi+'</option>';
                                }
                            });
                        });
                        
                        $('select[name="office_id"]').html(locationsHtml);
                        $('select[name="track_id[]"]').html(trackHtml);
                        $('select[name="organisationaldept_id"]').html(orgdeptHtml);
                        $('select[name="organisationaldept_role"]').html(orgroleHtml);
                        $('select[name="designation_id"]').html(designationHtml);
                        $('select[name="hog"]').html(hogHtml);
                        $('select[name="hod"]').html(hodHtml);

                    }
                });
            }else{
                $('select[name="office_id"]').empty();
                $('select[name="track_id[]"]').empty();
                $('select[name="organisationaldept_id"]').empty();
                $('select[name="organisationaldept_role"]').empty();
                $('select[name="designation_id"]').empty();
                $('select[name="hog"]').empty();
                $('select[name="hod"]').empty();
            }
        });	
		
		
		  $('select[name="office_id"]').on('change', function() {
            var officeID = $(this).val();
			var departmentID = $('select[name="department_id"]').val();
            //alert(departmentID); exit;
            if(officeID) {
                $.ajax({
                    url: 'designation-ajax/'+officeID+"/"+departmentID,
                    type: "GET",
                    dataType: "json",
                    success:function(data) {
                        //  alert(data); exit;
                        var designationHtml = '<option value="">Please select</option>';
                        var userHtml = '<option value="">Please select</option>';
                        //$('select[name="designation_id"]').empty();
                        $('select[name="reportingmanager_id"]').empty();
                        $('select[name="designation_id"]').empty();
                        $.each(data, function(stdkey, stdValue) {
                            $.each(stdValue, function(key, val) {
                                
                                if(stdkey == "designation"){
                                    designationHtml += '<option value="'+ key +'">'+ val +'</option>';
                                }
                                if(stdkey == "user"){
                                    userHtml += '<option value="'+ val.id +'">'+val.emp_code+'&nbsp;&nbsp; | &nbsp;&nbsp;'+val.first_name+'&nbsp;&nbsp; | &nbsp;&nbsp;'+val.desi+'</option>';
                                }
                            });
                        });
                        
                        $('select[name="designation_id"]').html(designationHtml);
                        $('select[name="reportingmanager_id"]').html(userHtml);

                    }
                });
            }else{
                $('select[name="designation_id"]').empty();
                $('select[name="reportingmanager_id"]').empty();
            }
        });	
	       
           $('select[name="is_admin"]').on('change', function() {
                var isAdmin = $(this).val();

                if(isAdmin == 1){
                    $('#TrackDiv').css( "display", "block" );
                }else{
                    $('#TrackDiv').css( "display", "none" );
                }
           });
		
    });
</script>	


	<script>
	$(function() {//<-- wrapped here
  $('.restrict').on('input', function() {
    this.value = this.value.replace(/[^a-zA-Z0-9,-\s]/g, ''); //<-- replace all other than given set of values
  });

 $('.empcode').on('input', function() {
    this.value = this.value.replace(/[^a-zA-Z0-9]/g, ''); //<-- replace all other than given set of values
  });
 $('.number').on('input', function() {
    this.value = this.value.replace(/[^0-9]/g, ''); //<-- replace all other than given set of values
  });

$('.email').on('input', function() {
    this.value = this.value.replace(/[^a-zA-Z0-9-@-_.\s]/g, ''); //<-- replace all other than given set of values
  });

});
	</script>

@endsection
