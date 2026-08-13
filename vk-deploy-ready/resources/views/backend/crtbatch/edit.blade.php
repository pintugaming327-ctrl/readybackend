@extends('backend.layouts.app')
@section('title', __('labels.backend.crtbatch.title').' | '.app_name())

@section('content')
    {{ html()->modelForm($crtbatch, 'PATCH', route('admin.crtbatch.update', $crtbatch->id))->class('form-horizontal')->acceptsFiles()->open() }}

    <div class="card">
        <div class="card-header">
            <h3 class="page-title d-inline">@lang('labels.backend.crtbatch.edit')</h3>
            <div class="float-right">
                <a href="{{ route('admin.crtbatch.index') }}"
                   class="btn btn-success">@lang('labels.backend.crtbatch.view')</a>
            </div>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-12">
					<div class="form-group row">
                    	<div class="col-12 col-lg-6 form-group">
                        {{ html()->label(__('labels.backend.crtbatch.fields.batch_name'))->class('form-control-label require')->for('batch_name') }}

                            {{ html()->text('batch_name')
                                ->class('form-control')
                                ->placeholder(__('labels.backend.crtbatch.fields.batch_name'))
                                ->attribute('maxlength', 50)
                                ->required()
                                ->autofocus() }}
                        </div><!--col-->
						<div class="col-12 col-lg-6 form-group">
                        <label class="control-label">Status</label>
                        <select class="form-control select2"  name="status">
                            <option value="0" {{old('status',$crtbatch->status)=="0"? 'selected':''}}>Save</option>
                            <option value="1" {{old('status',$crtbatch->status)=="1"? 'selected':''}}>Save & Publish</option>
                        </select>
                    </div>
                    </div><!--form-group-->

  
                    <div class="form-group row justify-content-center">
                        <div class="col-4">
                            {{ form_cancel(route('admin.crtbatch.index'), __('buttons.general.cancel')) }}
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
