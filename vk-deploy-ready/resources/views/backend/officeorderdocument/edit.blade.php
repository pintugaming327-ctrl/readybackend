@extends('backend.layouts.app')
@section('title', __('labels.backend.officeorderdocument.title').' | '.app_name())

@section('content')
{{ html()->modelForm($curds, 'PATCH', route('admin.officeorderdocument.update', $curds->id))->class('form-horizontal')->acceptsFiles()->open() }}
<!-- <link rel="stylesheet" href="{{asset('assets/css/style.css')}}" /> -->
<link rel="stylesheet" href="{{asset('assets/plugins/YearPicker/yearpicker.css')}}" />

<link rel="stylesheet" type="text/css" href="{{asset('plugins/bootstrap-tagsinput/bootstrap-tagsinput.css')}}">
<script src="{{asset('assets/js/jquery.min.js')}}"></script>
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
<div class="card">
    <div class="card-header">
        <h3 class="page-title d-inline">@lang('labels.backend.officeorderdocument.edit')</h3>
        <div class="float-right">
            <a href="{{ route('admin.officeorderdocument.index') }}"
               class="btn btn-success">@lang('labels.backend.officeorderdocument.view')</a>
        </div>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-12">
                <div class="form-group row">
                    <div class="col-12 col-lg-6 form-group">
                        {!! Form::label('z',trans('labels.backend.officeorderdocument.fields.department_id'), ['class' => 'control-label require']) !!}
                        {!! Form::select('department_id', $department, $curds->deptid, ['class' => 'form-control select2 js-example-placeholder-single', 'multiple' => false, 'required']) !!}
                        
                    </div>
                     <div class="col-12 col-lg-6 form-group">
                                              <label class="form-control-label">Title</label>
                                                {{ html()->text('title')
                                                ->class('form-control restrict')
                                                ->value($curds->title)
                                                ->placeholder(__('labels.backend.officeorderdocument.fields.name'))
                                                ->attribute('maxlength', 500)
                                                ->required()
                                                ->autofocus() }} 
                    </div>
                    <div class="col-12 col-lg-6 form-group">
                        {!! Form::label('z',trans('labels.backend.officeorder.fields.action'), ['class' => 'control-label']) !!}
                        <select class="form-control select2 selectaction"  name="corrigendum">
                            <option value="">Select Action</option>
                            <option value="1">Add Corrigendum</option>
                            <option value="2">Remove Corrigendum</option>
                        </select>
                    </div>
                    </div>
                    <div class="form-group row">
                    <div class="col-12 col-lg-12 form-group">
                                              <label class="form-control-label">Title</label>
                                                {{ html()->textarea('description')
                                                ->class('form-control  editor restrict')
                                                ->value($curds->description)
                                                ->placeholder(__('labels.backend.officeorderdocument.fields.name'))
                                                ->attribute('maxlength', 500)
                                                ->required()
                                                ->autofocus() }} 
                    </div>

                    <div class="col-12 col-lg-12 form-group">
                        <label class="control-label">Status</label>
                        <select class="form-control select2"  name="status">
                            <option value="0" {{old('status',$curds->status)=="0"? 'selected':''}}>Save</option>
                            <option value="1" {{old('status',$curds->status)=="1"? 'selected':''}}>Save & Publish</option>
                        </select>
                    </div>

                </div><!--form-group-->


                <div class="form-group row justify-content-center">
                    <div class="col-12">
                        {{ form_cancel(route('admin.officeorderdocument.index'), __('buttons.general.cancel')) }}
                        {{ form_submit(__('buttons.general.crud.update')) }}
                    </div>
                </div><!--col-->
            </div>
        </div>
    </div>

</div>
{{ html()->closeModelForm() }}

@push('after-scripts')
    <script src="{{asset('assets/plugins/ckeditor/ckeditor.js')}}"></script>
    <script src="{{asset('plugins/bootstrap-tagsinput/bootstrap-tagsinput.js')}}"></script>
    <script>
        $('.editor').each(function () {
            CKEDITOR.replace($(this).attr('id'), {
                toolbarGroups: [{
                    "name": "basicstyles",
                    "groups": ["basicstyles"]
                },
                    {
                        "name": "links",
                        "groups": ["links"]
                    },
                    {
                        "name": "paragraph",
                        "groups": ["list", "blocks"]
                    },
                    {
                        "name": "document",
                        "groups": ["mode"]
                    },
                    {
                        "name": "insert",
                        "groups": ["insert"]
                    },
                    {
                        "name": "styles",
                        "groups": ["styles"]
                    },
                    {
                        "name": "about",
                        "groups": ["about"]
                    }
                ],
                // Remove the redundant buttons from toolbar groups defined above.
                removeButtons: 'Underline,Strike,Subscript,Superscript,Anchor,Styles,Specialchar'
            });
        });


    </script>
<script>
    $(function() {//<-- wrapped here
  $('.restrict').on('input', function() {
    this.value = this.value.replace(/[^a-zA-Z@\s]/g, ''); //<-- replace all other than given set of values
  });
});
    </script>
@endpush
@endsection
