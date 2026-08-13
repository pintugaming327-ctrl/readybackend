@extends('backend.layouts.app')
@section('title', __('labels.backend.institute-industry.title').' | '.app_name())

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
{{ html()->modelForm($instituteindustries, 'PATCH', route('admin.institutes-industries.update', $instituteindustries->id))->class('form-horizontal')->acceptsFiles()->open() }}

<div class="card">
    <div class="card-header">
        <h3 class="page-title d-inline">@lang('labels.backend.institute-industry.edit')</h3>
        <div class="float-right">
            <a href="{{ route('admin.institutes-industries.index') }}"
               class="btn btn-success">@lang('labels.backend.institute-industry.view')</a>
        </div>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-12">
                <div class="form-group row">   

                    <div class="col-12 col-lg-6 form-group">

                        {!! Form::label('department_id', trans('labels.backend.departments.fields.department_name'), ['class' => 'control-label require']) !!}
                        {!! Form::select('department_id', $departments, $instituteindustries->department_id, ['class' => 'form-control select2 js-example-placeholder-single', 'multiple' => false, 'required']) !!}
                    </div>
                    <div class="col-12 col-lg-6 form-group">
                        <label class="control-label">Entity Type</label>
                        <div class="radio">
                            <label><input type="radio" name="type_id" value="1" {{old('type_id',$instituteindustries->type_id)=="1"? 'checked':''}}> Institute</label>
                            <label><input type="radio" name="type_id" value="2" {{old('type_id',$instituteindustries->type_id)=="2"? 'checked':''}}> Industry</label>
                        </div>                        
                    </div>

                    <div class="col-12 col-lg-6 form-group">
                        {{ html()->label(__('labels.backend.institute-industry.fields.name'))->class('form-control-label require')->for('name') }}
                        {{ html()->text('name')
                        ->class('form-control')
                        ->placeholder(__('labels.backend.institute-industry.fields.name'))
                        ->attribute('maxlength', 191)
                        ->required()
                        ->autofocus() }}       
                    </div>

                    <div class="col-12 col-lg-6 form-group">
                        {{ html()->label(__('labels.backend.institute-industry.fields.phone'))->class('form-control-label require')->for('phone') }}
                        {{ html()->text('phone')
                        ->class('form-control number')
                        ->placeholder(__('labels.backend.institute-industry.fields.phone'))
                        ->attribute('maxlength', 10)
                        ->required()
                        ->autofocus() }}       
                    </div>


                    <div class="col-12 col-lg-6 form-group">
                        {{ html()->label(__('labels.backend.institute-industry.fields.email'))->class('form-control-label require')->for('email') }}
                        {{ html()->text('email')
                        ->class('form-control email')
                        ->placeholder(__('labels.backend.institute-industry.fields.email'))
                        ->attribute('maxlength',30)
                        ->required()
                        ->autofocus() }}     

                    </div>

                    <div class="col-12 col-lg-6 form-group">
                        {{ html()->label(__('labels.backend.institute-industry.fields.address'))->class('form-control-label require')->for('address') }}
                        {{ html()->text('address')
                        ->class('form-control address')
                        ->placeholder(__('labels.backend.institute-industry.fields.address'))
                        ->attribute('maxlength',500)
                        ->required()
                        ->autofocus() }}     

                    </div> 
                    <div class="col-12 col-lg-6 form-group">
                        {{ html()->label(__('labels.backend.institute-industry.fields.address_hindi'))->class('form-control-label require')->for('address') }}
                        {{ html()->text('address_hindi')
                        ->class('form-control address_hindi')
                        ->placeholder(__('labels.backend.institute-industry.fields.address_hindi'))
                        ->attribute('maxlength',500)
                        ->required()
                        ->autofocus() }}     
                    </div> 
                    <div class="col-12 col-lg-6 form-group">
                        <label class="control-label">Status</label>
                        <select class="form-control select2"  name="status">
                            <option value="0" {{old('status',$instituteindustries->status)=="0"? 'selected':''}}>Save</option>
                            <option value="1" {{old('status',$instituteindustries->status)=="1"? 'selected':''}}>Save & Publish</option>
                        </select>
                    </div>

                </div><!--form-group-->	
                <div class="form-group row justify-content-center">
                    <div class="col-12">
                        {{ form_cancel(route('admin.institutes-industries.index'), __('buttons.general.cancel')) }}
                        {{ form_submit(__('buttons.general.crud.update')) }}
                    </div>
                </div><!--col-->
            </div>
        </div>
    </div>

</div>
{{ html()->closeModelForm() }}


@push('after-scripts')

<script>
	$(function() {//<-- wrapped here
  $('.restrict').on('input', function() {
    this.value = this.value.replace(/[^a-zA-Z\s]/g, ''); //<-- replace all other than given set of values
  });
 $('.number').on('input', function() {
    this.value = this.value.replace(/[^0-9]/g, ''); //<-- replace all other than given set of values
  });
			$('.address').on('input', function() {
    this.value = this.value.replace(/[^a-zA-Z0-9,-\s]/g, ''); //<-- replace all other than given set of values
  });
		
			//	$('.email').on('input', function() {
    //this.value = this.value.replace(/[^a-zA-Z0-9@]/g, ''); //<-- replace all other than given set of values
  //});
  $('.email').on('input', function () {
            this.value = this.value.replace(/[^a-zA-Z0-9@\[\]\s._+-]/g, '');
        });
  $('.address_hindi').on('input', function() {
    this.value = this.value.replace(/[^a-zA-Z0-9,\-\s\u0900-\u097F]/g, ''); 
});
	

		
});
	</script>
@endpush	
@endsection
