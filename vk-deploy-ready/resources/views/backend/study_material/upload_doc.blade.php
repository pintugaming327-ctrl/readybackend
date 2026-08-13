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

.row.first {
    button.btn.btn-danger.removeRow {
        display: none;
    }
}

label.control-label.view-div {
    font-size: 0.875rem;
    color: #000;
}

</style>

@endpush

@section('content')
{{ html()->form('POST', route('admin.study_material.upload_study_material_file'))->acceptsFiles()->class('form-horizontal')->open() }}
<div class="card">
    <div class="card-header">
        <!-- <h3 class="page-title d-inline">@lang('labels.backend.studyMaterial.create')</h3> -->
        <h3 class="page-title d-inline">{{$doc_name}}</h3>
        <div class="float-right">
            <a href="{{ route('admin.study_material.index') }}"
                class="btn btn-success">@lang('labels.backend.studyMaterial.view')</a>
        </div>
        <div class="float-right mx-2">
            <button type="button" class="btn btn-primary addMore">Add more</button>
        </div>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-12 inputsContainer">
                <div class="row first">
                    <div class="col-6 col-sm-3 form-group">
                        {!! Form::label('z', trans('labels.backend.studyMaterial.fields.title'), ['class' =>
                            'control-label require ']) !!}
                            <div class="form-validation-control">
                                <input class="form-control" placeholder="Enter Title" required="" name="title[]" type="text">
                            </div>
                        </div>

                    <div class="col-6 col-sm-3 form-group">
                        {!! Form::label('z', trans('labels.backend.studyMaterial.fields.title_hindi'), ['class' =>
                        'control-label require ']) !!}
                        <div class="form-validation-control">
                            <input class="form-control" placeholder="Enter Title Hindi" required="" name="title_hindi[]" type="text">
                        </div>
                    </div>

                    <div class="col-6 col-sm-2 form-group">
                        {!! Form::label('z', trans('labels.backend.studyMaterial.fields.file'), ['class' =>
                        'control-label require ']) !!}
                        <div class="form-validation-control"
                            style="border: 1px solid #aaa;border-radius: 5px;padding: 3px;">
                            <input type="file" name="file[]" id="file" placeholder="Please select pdf file only" class="form-control-file pdfFile" accept="application/pdf" required>
                        </div>
                    </div>
                    <div class="col-6 col-sm-1 form-group">
                       <a style="font-size: 20px; display: none;" target="_blank" data-toggle="tooltip" data-placement="top" title="View Document" class="pdfLink" id="pdfLink"><label class="control-label view-div">View Uploaded</label> <img src="{{ url('/assets/img/PDF_file_icon.svg.webp') }}" width="30" height="35"></a>
                    </div>

                    <div class="col-6 col-sm-2 form-group">
                        <label class="control-label">Status</label>
                        <select class="form-control select2"  name="status[]">
                            <option value="0">Save</option>
                            <option value="1">Save & Publish</option>
                        </select>
                    </div>
                    <div class="col-3 col-sm-1 form-group d-flex flex-column justify-content-end align-items-center">
                        <div>
                            <button type="button" class="btn btn-danger removeRow" style="width:69px;"><i
                                    class="fa fa-trash"></i></button>
                        </div>
                    </div>
                </div>
                
                <div class="d-flex mt-4">
                    <button class="btn btn-success">Submit</button>
                </div>


            </div>

        </div>

    </div>
</div>
<input name="study_id" type="hidden" value="{{$document_id}}">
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

    const pdfInputs = document.querySelectorAll('.pdfFile');
    const pdfLinks = document.querySelectorAll('.pdfLink');

    function handleFileUpload(input, link) {
    input.addEventListener('change', function() {
        const file = this.files[0];
        if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            const pdfBlob = new Blob([e.target.result], { type: 'application/pdf' });
            const pdfUrl = URL.createObjectURL(pdfBlob);
            link.href = pdfUrl;
            link.style.display = 'inline';
        }
        reader.readAsArrayBuffer(file);
        } else {
        link.style.display = 'none';
        }
    });
    }

    pdfInputs.forEach((input, index) => {
        handleFileUpload(input, pdfLinks[index]);
    });

$(document).on('change', 'input[type="file"]', function() {
    var $this = $(this);
    $.each(this.files, function(key, value) {
        if (value.size > 5000000) {
            alert('"' + value.name + '" exceeds the maximum file upload size limit');
            $this.val("");
        }
    });
});



$('.addMore').on('click', function() {
    const rowTemplate = `<div class="row">
                    <div class="col-6 col-sm-3 form-group">
                        {!! Form::label('z', trans('labels.backend.studyMaterial.fields.title'), ['class' =>
                        'control-label require ']) !!}
                        <div class="form-validation-control">
                            <input class="form-control" placeholder="Enter Title" required="" name="title[]" type="text">
                        </div>
                    </div>
                    <div class="col-6 col-sm-3 form-group">
                        {!! Form::label('z', trans('labels.backend.studyMaterial.fields.title_hindi'), ['class' =>
                        'control-label require ']) !!}
                        <div class="form-validation-control">
                            <input class="form-control" placeholder="Enter Title Hindi" required="" name="title_hindi[]" type="text">
                        </div>
                    </div>
                    <div class="col-6 col-sm-2 form-group">
                        {!! Form::label('z', trans('labels.backend.studyMaterial.fields.file'), ['class' =>
                        'control-label require ']) !!}
                        <div class="form-validation-control"
                            style="border: 1px solid #aaa;border-radius: 5px;padding: 3px;">
                            <input type="file" name="file[]" id="file" placeholder="Please select pdf file only" class="form-control-file pdfFile" accept="application/pdf" required>
                        </div>
                    </div>

                    <div class="col-6 col-sm-1 form-group">
                       <a style="font-size: 20px; display: none;" target="_blank" data-toggle="tooltip" data-placement="top" title="View Document" class="pdfLink" id="pdfLink"> <label class="control-label view-div">View Uploaded</label><img src="{{ url('/assets/img/PDF_file_icon.svg.webp') }}" width="30" height="35"></a>
                    </div>
                    <div class="col-6 col-sm-2 form-group">
                        <label class="control-label">Status</label>
                        <select class="form-control select2"  name="status[]">
                            <option value="0">Save</option>
                            <option value="1">Save & Publish</option>
                        </select>
                    </div>

                    <div class="col-3 col-sm-1 form-group d-flex flex-column justify-content-end align-items-center">
                        <div>
                            <button type="button" class="btn btn-danger removeRow" style="width:69px;"><i class="fa fa-trash"></i></button>
                        </div>
                    </div>
                </div>`;
    $('.inputsContainer').prepend(rowTemplate);
    const newPdfInput = document.querySelector('.pdfFile');
    const newPdfLink = document.querySelector('.pdfLink:last-of-type');
    handleFileUpload(newPdfInput, newPdfLink);
});


$(document).on('click','.removeRow',function(){
    $(this).closest('.row').remove();
});

</script>
@endsection