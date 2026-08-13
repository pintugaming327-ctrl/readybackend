@extends('backend.layouts.app')

@section('title', __('labels.backend.studyMaterial.title').' | '.app_name())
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
    {{ html()->form('POST', route('admin.study_material.store'))->acceptsFiles()->class('form-horizontal')->open() }}
    <div class="card">
        <div class="card-header">
            <h3 class="page-title d-inline">@lang('labels.backend.studyMaterial.create')</h3>
            <div class="float-right">
                <a href="{{ route('admin.study_material.index') }}"
                   class="btn btn-success">@lang('labels.backend.studyMaterial.view')</a>
            </div>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-12 col-lg-5 form-group">
                    {!! Form::label('z', trans('labels.backend.studyMaterial.fields.title'), ['class' => 'control-label require ']) !!}
                    <div class="form-validation-control">
                        {!! Form::text('title', old('title'), [
                            'class' => 'form-control',
                            'placeholder' => trans('Enter Title'),
                            'required',
                        ]) !!}
                    </div>
                </div>


                <div class="col-12 col-lg-5 form-group">
                    {!! Form::label('z', trans('labels.backend.studyMaterial.fields.title_hindi'), ['class' => 'control-label require ']) !!}
                    <div class="form-validation-control">
                        {!! Form::text('title_hindi', old('title_hindi'), [
                            'class' => 'form-control',
                            'placeholder' => trans('Enter Title Hindi'),
                            'required',
                        ]) !!}
                    </div>
                </div>

                <!-- <div class="col-12 col-lg-6 form-group">
                    {!! Form::label('file',  trans('labels.backend.studyMaterial.fields.file'), ['class' => 'control-label']) !!}
                    {!! Form::file('file',  ['class' => 'form-control', 'accept' => 'application/pdf','required']) !!}
                    <span style="color:red;font-size:12px">Limit of maximum file upload size 500MB.</span>
                </div> -->



                <div class="col-12 col-lg-2 form-group">
                    <label class="control-label">Status</label>
                    <select class="form-control select2"  name="status">
                        <option value="0" selected>Save</option>
                        <option value="1">Save & Publish</option>
                    </select>
           
                </div>
        
                
                
            </div>
            <div class="d-flex mt-4">
                <button class="btn btn-success">Create</button>
            </div>
            </div>
        </div>
    </div>
    {{ html()->form()->close() }}
	
	
<script>

    $('.title').keyup(function() {
        var $th = $(this);
        var inputValue = $th.val();
        var regex = /^[a-zA-Z.,()-\s]+$/;
        if (!regex.test(inputValue)) {
            $th.val(inputValue.replace(/[^a-zA-Z.,()-\s]/g, ''));
        } 
    });

    $(document).on('change', 'input[type="file"]', function () {
        var $this = $(this);
        $(this.files).each(function (key, value) {
            if (value.size > 5000000) {
                alert('"' + value.name + '"' + 'exceeds limit of maximum file upload size')
                $this.val("");
            }
        })
    })


</script>
@endsection
