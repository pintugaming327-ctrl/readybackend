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
{{ html()->form('POST', route('admin.study_material.upload_doc_view.update_study_material_file'))->acceptsFiles()->class('form-horizontal')->open() }}
<div class="card">
    <div class="card-header">
        <!-- <h3 class="page-title d-inline">@lang('labels.backend.studyMaterial.create')</h3> -->
        <h3 class="page-title d-inline">{{$doc_name}}</h3>
        <div class="float-right">
            <a href="{{ route('admin.study_material.index') }}"
                class="btn btn-success">@lang('labels.backend.studyMaterial.view')</a>
        </div>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-12 inputsContainer">
                <div class="row first">
                    <div class="col-6 col-sm-3 form-group">
                        {!! Form::label('title', trans('labels.backend.studyMaterial.fields.title'), ['class' => 'control-label require']) !!}
                        <div class="form-validation-control">
                            {!! Form::text('title', $study_material_details->sub_title, ['class' => 'form-control', 'placeholder' => 'Enter Title', 'required' => true]) !!}
                        </div>
                    </div>

                    <div class="col-6 col-sm-3 form-group">
                        {!! Form::label('title_hindi', trans('labels.backend.studyMaterial.fields.title_hindi'), ['class' => 'control-label require']) !!}
                        <div class="form-validation-control">
                            {!! Form::text('title_hindi', $study_material_details->sub_title_hindi, ['class' => 'form-control', 'placeholder' => 'Enter Title Hindi', 'required' => true]) !!}
                        </div>
                    </div>

                    <div class="col-6 col-sm-3 form-group">
                        {!! Form::label('z', trans('labels.backend.studyMaterial.fields.file'), ['class' =>'control-label require ']) !!}
                        <div class="form-validation-control"
                            style="border: 1px solid #aaa;border-radius: 5px;padding: 3px;">
                            <input type="file" name="file" id="file" placeholder="Please select pdf file only" class="form-control-file" accept="application/pdf">
                        </div>
                    </div>
                    <div class="col-6 col-sm-1 form-group">
                        <label class="control-label">Uploaded File </label>
                        <a href="{{ route('admin.study_material.materialdocView', ['materialDoc' => $study_material_details->document_file ?? '#']) }}" style="font-size: 25px" target="_blank" data-toggle="tooltip" data-placement="top" title="View Document">
                            <img src="{{ url('/assets/img/PDF_file_icon.svg.webp') }}" width="30" height="35">
                        </a>
                    </div>

                    <div class="col-6 col-sm-2 form-group">
                        <label class="control-label">Status</label>
                        <select class="form-control select2"  name="status">
                            <option value="0" {{ $study_material_details->status == 0 ? 'selected' : '' }}>Save</option>
                            <option value="1" {{ $study_material_details->status == 1 ? 'selected' : '' }}>Save & Publish</option>
                        </select>
                    </div>
                    
                </div>
                
                <div class="d-flex mt-4">
                    <button class="btn btn-success">Update</button>
                </div>


            </div>

        </div>

    </div>
</div>
<input name="study_id" type="hidden" value="{{$study_material_details->study_id}}">
<input name="id" type="hidden" value="{{$study_material_details->id}}">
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

$(document).on('change', 'input[type="file"]', function() {
    var $this = $(this);
    $.each(this.files, function(key, value) {
        if (value.size > 5000000) {
            alert('"' + value.name + '" exceeds the maximum file upload size limit 500KB.');
            $this.val("");
        }
    });
});

</script>
@endsection