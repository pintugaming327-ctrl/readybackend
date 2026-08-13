@extends('backend.layouts.app')

@section('title', __('labels.backend.submitsuggestion.title').' | '.app_name())

@push('after-styles')
<!-- <link rel="stylesheet" href="{{asset('assets/css/style.css')}}" /> -->
<link rel="stylesheet" href="{{asset('assets/plugins/YearPicker/yearpicker.css')}}" />

<link rel="stylesheet" type="text/css" href="{{asset('plugins/bootstrap-tagsinput/bootstrap-tagsinput.css')}}">

<script src="{{asset('assets/js/jquery.min.js')}}"></script>

<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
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
{{ html()->form('POST', route('admin.resources.store'))->acceptsFiles()->class('form-horizontal')->open() }}
<div class="card">
	<div class="card-header">
		<h3 class="page-title ">@lang('labels.backend.submitsuggestion.title')</h3>
	</div>
	<div class="card-body">
		<div class="row">
            <div class="col-12">

                <div class="form-group row">

                   
                   <div class="col-12 col-lg-6 form-group">
                    {!! Form::label('resourcetrack', trans('labels.backend.resourcelist.fields.resourcetrack'), ['class' => 'control-label require']) !!}
                    
                    <select name="resourcetrack" class="form-control select2 js-example-placeholder-single require" required>
                        @foreach ($resourcetrack as $key => $value)
                        <option value="{{ base64_encode($key) }}">{{ $value }}</option>
                        @endforeach
                    </select>
                </div>

                
                <div class="col-12 col-lg-6 form-group">
                    {!! Form::label('resourcecat',trans('labels.backend.resourcelist.fields.resourcecat'), ['class' => 'control-label require']) !!}
                    {!! Form::select('resourcecat', $resourcecat, old('resourcecat'), ['class' => 'form-control select2 js-example-placeholder-single require', 'multiple' => false, 'required']) !!}
                </div>
                <div class="col-12 col-lg-6 form-group">
                    <label class="control-label require">Sub Category</label>
                        <select class="form-control" id="subresourcetype" name="subresourcetype">
                        <option value="">Please select</option>
                        </select>
                </div>

                <div class="col-12 col-lg-6 form-group">
                  <label class="control-label require">Resource Type</label>
                  <select class="form-control" id="resourcetype" name="resourcetype">
                    <option value="">Please select</option>
                    <option value="1">Video</option>
                    <option value="2">Document</option>
                </select>
            </div>
            <div class="col-12 col-lg-6 form-group year_1">
              {{ html()->label(__('labels.backend.resourcelist.fields.resourcetitle'))->class('form-control-label require')->for('resourcetitle') }}
              {{ html()->text('resourcetitle')
              ->class('form-control restrict')
              ->placeholder(__('labels.backend.resourcelist.fields.resourcetitle'))
              ->attribute('maxlength', 500)
              ->required()
              ->autofocus() }} 

          </div>
          <div class="col-12 col-lg-6 form-group year_1">
              {{ html()->label(__('labels.backend.resourcelist.fields.resourcesuggested_link'))->class('form-control-label require')->for('resourcesuggested_link') }}
              {{-- html()->text('resourcesuggested_link')
              ->class('form-control')
              ->placeholder(__('labels.backend.resourcelist.fields.resourcesuggested_place'))
              ->attribute('maxlength', 1000)
              ->required()
              ->autofocus() --}}
              <input type="url" name="resourcesuggested_link" class="form-control" maxlength="1000" required placeholder="{{__('labels.backend.resourcelist.fields.resourcesuggested_place')}}"> 

          </div>
      </div><!--form-group-->	


      <div class="form-group row justify-content-center">
       <div class="col-12">
          {{ form_cancel(route('admin.resources.index'), __('buttons.general.cancel')) }}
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
        $('select[name="resourcetrack"]').on('change', function() {
            
            var trackID = $(this).val();
            var res_cat = '<option value="">Please select</option>';
            $('select[name="resourcetype"]').empty();
            var res_type = '<option value="">Please select</option>';
            var data_res_type = {1:'Video', 2:'Document'};
            $.each(data_res_type, function(keytype, valuetype) {
                res_type += '<option value="'+ keytype +'">'+ valuetype +'</option>';
                //$('select[name="resourcecat"]').append('<option value="'+ key +'">'+ value +'</option>');
            });
            $('select[name="resourcetype"]').html(res_type);
            if(trackID) {
                $.ajax({
                    url: 'category-ajax/'+trackID,
                    type: "GET",
                    dataType: "json",
                    success:function(data) {
                        
                        $('select[name="resourcecat"]').empty();
                        $.each(data, function(key, value) {
                            res_cat += '<option value="'+ key +'">'+ value +'</option>';
                        });
                        
                        $('select[name="resourcecat"]').html(res_cat);
                    }
                });
            }else{
                $('select[name="resourcecat"]').html(res_cat);
            }
        });	

// 05aug

 $('select[name="resourcecat"]').on('change', function() {
            
            var resourcecat = $(this).val();

            var sub_res_cat = '<option value="">Please select</option>';
            $('select[name="subresourcetype"]').empty();
            var subresourcetype = '<option value="">Please select</option>';
            // var data_res_type = {1:'Video', 2:'Document'};
            // $.each(data_res_type, function(keytype, valuetype) {
            //     res_type += '<option value="'+ keytype +'">'+ valuetype +'</option>';
            //     //$('select[name="resourcecat"]').append('<option value="'+ key +'">'+ value +'</option>');
            // });
            // $('select[name="resourcetype"]').html(res_type);
            if(resourcecat) {
                $.ajax({
                    url: 'subcategory-ajax/'+resourcecat,
                    type: "GET",
                    dataType: "json",
                    success:function(data) {
                        $('select[name="subresourcetype"]').empty();
                        $.each(data, function(key, value) {
                            sub_res_cat += '<option value="'+ key +'">'+ value +'</option>';
                        });
                        
                        $('select[name="subresourcetype"]').html(sub_res_cat);
                    }
                });
            }else{
                $('select[name="subresourcetype"]').html(sub_res_cat);
            }
        }); 


 //end 05 aug










        $('select[name="resourcecat"]').on('change', function() {
            $('select[name="resourcetype"]').empty();
            var res_type = '<option value="">Please select</option>';
            var data_res_type = {1:'Video', 2:'Document'};
            $.each(data_res_type, function(keytype, valuetype) {
                res_type += '<option value="'+ keytype +'">'+ valuetype +'</option>';
                //$('select[name="resourcecat"]').append('<option value="'+ key +'">'+ value +'</option>');
            });
            $('select[name="resourcetype"]').html(res_type);
        });
    });
</script>
@push('after-scripts')
<script>
$(function() {//<-- wrapped here
  $('.restrict').on('input', function() {
    this.value = this.value.replace(/[^a-zA-Z\s]/g, ''); //<-- replace all other than given set of values
});
});
</script>
@endpush
@endsection

