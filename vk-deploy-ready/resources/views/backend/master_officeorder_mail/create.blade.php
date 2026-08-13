@extends('backend.layouts.app')

@section('title', __('labels.backend.masterofficeordermail.title').' | '.app_name())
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
    {{ html()->form('POST', route('admin.masterofficeordermail.store'))->acceptsFiles()->class('form-horizontal')->open() }}
    <div class="card">
        <div class="card-header">
            <h3 class="page-title d-inline">@lang('labels.backend.masterofficeordermail.create')</h3>
            <div class="float-right">
                <a href="{{ route('admin.masterofficeordermail.index') }}"
                   class="btn btn-success">@lang('labels.backend.masterofficeordermail.view')</a>
            </div>
        </div>
        <div class="card-body">
            <div class="row">
               
                <div class="col-12 col-lg-8 form-group">
                {{ html()->label(__('Select User'))->class('form-control-label require')->for('Title') }}
                <select class="select2" name="emp_code" id="emp_code" required>
                                <option value="">Please Select</option>
                                    @foreach($users as $user)
                                    <option value="{{$user->emp_code}}">{{$user->first_name}} {{$user->last_name}} | {{$user->emp_code}} | {{$user->email}}</option>
                                    @endforeach
                                </select>
                    <!-- {{ html()->label(__('Title'))->class('form-control-label require')->for('Title') }}
                    {{ html()->text('title')
                        ->class('form-control ')
                        ->placeholder(__('Title'))
                        ->attribute('maxlength', 500)
                        ->required()
                        ->autofocus() }} 
                       
                         
                </div>
        
                <div class="col-12 col-lg-6 form-group">
                    {{ html()->label(__('Tile in Hindi'))->class('form-control-label require')->for('Title in Hindi') }}
                    {{ html()->text('title_hindi')
                        ->class('form-control ')
                        ->placeholder(__('Title in Hindi'))
                        ->attribute('maxlength', 500)
                        ->required()
                        ->autofocus() }} -->
                
                </div> 
				 
                <div class="col-12 col-lg-4 form-group">
                    <label class="control-label">Status</label>
                    <select class="form-control select2"  name="status">
                        <option value="0" selected>Save</option>
                        <option value="1">Save & Publish</option>
                    </select>
           
                </div>
        
                    <div class="col-12 form-group row justify-content-center">
                        <div class="col-12">
                            {{ form_cancel(route('admin.masterofficeordermail.index'), __('buttons.general.cancel')) }}
                            &nbsp;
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
    this.value =  this.value.replace(/[^a-zA-Z0-9,-\s]/g, ''); //<-- replace all other than given set of values
  });
});
	</script>
@endsection
