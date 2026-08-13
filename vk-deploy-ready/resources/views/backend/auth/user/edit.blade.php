@extends('backend.layouts.app')

@section('title', __('labels.backend.access.users.management') . ' | ' . __('labels.backend.access.users.edit'))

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
{{ html()->modelForm($user, 'PATCH', route('admin.auth.user.update', $user->id))->class('form-horizontal')->open() }}
    <div class="card">
		<div class="card-header">
        <h3 class="page-title d-inline"> @lang('labels.backend.access.users.management')
                         <small class="text-muted">@lang('labels.backend.access.users.edit')</small></h3>
                <div class="float-right">
            
</div><!--btn-toolbar-->
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col">
                    <div class="form-group row">  
						
					
                       
                </div><!--form-group--> 
                    <div class="form-group row">
                    {{ html()->label(__('validation.attributes.backend.access.users.first_name'))->class('col-md-2 form-control-label')->for('first_name') }}

                        <div class="col-md-10">
                            {{ html()->text('first_name')
                                ->class('form-control restrict')
                                ->placeholder(__('validation.attributes.backend.access.users.first_name'))
                                ->attribute('maxlength', 191)
                                ->required() }}
                        </div><!--col-->
                    </div><!--form-group-->

                    <div class="form-group row">
                        {{ html()->label(__('validation.attributes.backend.access.users.last_name'))->class('col-md-2 form-control-label')->for('last_name') }}

                        <div class="col-md-10">
                            {{ html()->text('last_name')
                                ->class('form-control restrict')
                                ->placeholder(__('validation.attributes.backend.access.users.last_name'))
                                ->attribute('maxlength', 191)
                                ->required() }}
                        </div><!--col-->
                    </div><!--form-group-->

                    <div class="form-group row">
                        {{ html()->label(__('validation.attributes.backend.access.users.email'))->class('col-md-2 form-control-label')->for('email') }}
						
                        <div class="col-md-10">
                            {{ html()->email('email')
                                ->class('form-control email')
                                ->placeholder(__('validation.attributes.backend.access.users.email'))
                                ->attributes(['maxlength'=> 191,'readonly'=>true])
                                ->required() }}
                        </div><!--col-->
                    </div><!--form-group-->

                    <div class="form-group row">
                        {{ html()->label(__('Phone'))->class('col-md-2 form-control-label')->for('email') }}
                        
                        <div class="col-md-10">
                            {{ html()->text('phone')
                                ->class('form-control number')
                                ->placeholder(__('phone'))
                                ->attributes(['maxlength'=> 12])
                                ->required() }}
                        </div><!--col-->
                    </div><!--form-group-->


                    <div class="form-group row">
                    {{ html()->label(__('validation.attributes.backend.access.users.employee_code'))->class('col-md-2 form-control-label')->for('last_name') }}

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
                            {{ html()->text('moodle_id')
                                ->class('form-control')
                                ->placeholder(__('validation.attributes.backend.access.users.moodle_id'))
                                ->attribute('maxlength', 191)
                                ->required() }}
                        </div>
                    </div> -->
                    <div class="form-group row">
                        {{ html()->label(__('validation.attributes.backend.access.users.isadmin'))->class('col-md-2 form-control-label')->for('active') }}

                        <div class="col-md-2">
                            <select class="form-control select2"  name="is_admin">
                                <option value="">Please Select</option> 
                                <option value="1" <?php echo ($user->is_admin == 1 ? 'selected' : '') ?>>Yes</option> 
                                <option value="0" <?php echo ($user->is_admin == 1 ? '' : 'selected') ?>>No</option> 
                            </select>
                            
                        </div><!--col-->
                    </div>
                     <div class="form-group row" id="TrackDiv" style="display: none;">
                            {!! Form::label('track_id',trans('labels.backend.crts.fields.track_id'), ['class' => 'col-md-2 form-control-label']) !!}
                            <div class="col-md-4">
								{!! Form::select('track_id', $track, old('track'), ['class' => 'form-control select2 js-example-placeholder-single', 'multiple' => false ]) !!}
                                <!--<select class="form-control select2" id="track_id" name="track_id[]" multiple="multiple">
                                      
                                </select>-->
                            
                            </div><!--col-->
                        </div>
						
                    <!--form-group--

                    <div class="form-group row">
                        {{ html()->label('Abilities')->class('col-md-2 form-control-label') }}

                        <div class="table-responsive col-md-10">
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
                                                                        html()->checkbox('roles[]', in_array($role->name, $userRoles), $role->name)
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
                                                                html()->checkbox('permissions[]', in_array($permission->name, $userPermissions), $permission->name)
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
                        </div><!--col--
                    </div><!--form-group-->
                </div><!--col-->
            </div><!--row-->
        </div><!--card-body-->

        <div class="card-footer">
            <div class="row">
                <div class="col">
                    {{ form_cancel(route('admin.auth.user.index'), __('buttons.general.cancel')) }}
                </div><!--col-->

                <div class="col text-right">
                    {{ form_submit(__('buttons.general.crud.update')) }}
                </div><!--row-->
            </div><!--row-->
        </div><!--card-footer-->
    </div><!--card-->
{{ html()->closeModelForm() }}

<script type="text/javascript">
      $(document).ready(function() {
		 
    $('select[name="is_admin"]').on('change', function() {
                var isAdmin = $(this).val();
				
                if(isAdmin == 1){
					$.ajax({
                    url: 'track-ajax/',
                    type: "GET",
                    dataType: "json",
                    success:function(data) {
                        
                        var track_id = '<option value="">Please Select</option>';
                        $.each(data, function(key, value) {
                            
                            track_html += '<option value="'+ value.id +'">'+ value.name +'</option>';
                        });
                        $('select[name="track_id"]').html(track_id);
                    }
                });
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
