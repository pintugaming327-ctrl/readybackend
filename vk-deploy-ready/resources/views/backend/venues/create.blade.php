@extends('backend.layouts.app')

@section('title', __('labels.backend.venues.title').' | '.app_name())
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
    {{ html()->form('POST', route('admin.venue.store'))->acceptsFiles()->class('form-horizontal')->open() }}
    <div class="card">
        <div class="card-header">
            <h3 class="page-title d-inline">@lang('labels.backend.venues.create')</h3>
            <div class="float-right">
                <a href="{{ route('admin.venue.index') }}"
                   class="btn btn-success">@lang('labels.backend.venues.view')</a>
            </div>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-12">
				
			  <div class="form-group row">  
               <div class="col-12 col-lg-6 form-group">
                    {!! Form::label('z',trans('labels.backend.venues.fields.department_id'), ['class' => 'control-label require']) !!}
                    {!! Form::select('department_id', $department, old('department'), ['class' => 'form-control select2 js-example-placeholder-single', 'multiple' => false, 'required']) !!}
                    
                </div>
                <div class="col-12 col-lg-6 form-group">
                    {{ html()->label(__('labels.backend.venues.fields.state'))->class('form-control-label require')->for('state') }}
                    {!! Form::select('state', $state, old('state'), ['class' => 'form-control select2 js-example-placeholder-single', 'multiple' => false, 'required']) !!}				
                
                 </div> 

                <div class="col-12 col-lg-6 form-group">
                  
                        <label class="form-control-label">@lang('labels.backend.venues.fields.city')</label>
                        <select class="form-control select2 js-example-placeholder-single"  name="city" required>
                            <option value="">Please Select</option>
                        </select>  
				
                </div>
                </div><!--form-group-->	
                  <div class="form-group row">  
                <div class="col-12 col-lg-6 form-group">
                    {{ html()->label(__('Venue'))->class('form-control-label require')->for('Venue') }}
                    {{ html()->text('address')
                        ->class('form-control restrict')
                        ->placeholder(__('Venue'))
                        ->attribute('maxlength', 500)
                        ->required()
                        ->autofocus() }} 
                
                </div> 
                
                 <div class="col-12 col-lg-6 form-group">
                    {{ html()->label(__('Venue Name in Hindi'))->class('form-control-label require')->for('Venue Name in Hindi') }}
                    {{ html()->text('venue_address_hindi')
                        ->class('form-control ')
                        ->placeholder(__('Venue Name in Hindi'))
                        ->attribute('maxlength', 500)
                        ->required()
                        ->autofocus() }} 
                
                </div>
                <div class="col-12 col-lg-6 form-group">
                    {{ html()->label(__('Venue Short Name '))->class('form-control-label require')->for('Venue Short Name') }}
                    {{ html()->text('venue_short_name')
                        ->class('form-control ')
                        ->placeholder(__('Venue Short Name'))
                        ->attribute('maxlength', 500)
                        ->required()
                        ->autofocus() }} 
                
                </div>

                <div class="col-12 col-lg-6 form-group">
                    {{ html()->label(__('Venue Short Name in Hindi'))->class('form-control-label require')->for('Venue Short Name in Hindi') }}
                    {{ html()->text('venue_short_name_hindi')
                        ->class('form-control ')
                        ->placeholder(__('Venue Short Name in Hindi'))
                        ->attribute('maxlength', 500)
                        ->required()
                        ->autofocus() }} 
                
                </div>
				 
                <div class="col-12 col-lg-6 form-group">
                    <label class="control-label">Status</label>
                    <select class="form-control select2"  name="status">
                        <option value="0" selected>Save</option>
                        <option value="1">Save & Publish</option>
                    </select>
           
                </div>
            </div><!--form-group-->	


                    <div class="form-group row justify-content-center">
                        <div class="col-12">
                            {{ form_cancel(route('admin.venue.index'), __('buttons.general.cancel')) }}
                            {{ form_submit(__('buttons.general.crud.create')) }}
                        </div>
                    </div><!--col-->
                </div>
            </div>
        </div>
    </div>
    {{ html()->form()->close() }}
	
	    <script type="text/javascript">
    $(document).ready(function() {
       		
		
		$('select[name="state"]').on('change', function() {
            var stateID = $(this).val();
			
			if(stateID != '')
			{
				if(stateID) {
                $.ajax({
                    url: 'statecity-ajax/'+stateID,
                    type: "GET",
                    dataType: "json",
                    success:function(data) {
                       
                        $('select[name="city"]').empty();
						 $('select[name="city"]').append('<option value="">Please Select</option>');
                        $.each(data, function(key, value) {
                            $('select[name="city"]').append('<option value="'+ key +'">'+ value +'</option>');
                        });


                    }
                });
            }else{
                $('select[name="city_id').empty();
            }
			}
			else
			{
				//Please Select Has been Selected
			}
			
            
        });
		
			
		
    });
</script>
<script>
	$(function() {//<-- wrapped here
  $('.restrict').on('input', function() {
    this.value =  this.value.replace(/[^a-zA-Z0-9,-\s]/g, ''); //<-- replace all other than given set of values
  });
});
	</script>
@endsection
