@extends('backend.layouts.app')

@section('Submit Request for Nomination')

@push('after-styles')
<link rel="stylesheet" type="text/css" href="{{ asset('plugins/bootstrap-tagsinput/bootstrap-tagsinput.css') }}">

<script src="{{ asset('assets/js/jquery.min.js') }}"></script>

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
.row {
    margin-left: 0px !important;
}


</style>
@endpush


@section('content')
{{ html()->form('POST', route('admin.trainings.storeothertraining'))->acceptsFiles()->class('form-horizontal')->id('myForm')->open() }}
<input type="hidden" name="training_id" value="{{base64_encode($training_id)}}">
<div class="card">
    <div class="card-header">
        <h3 class="page-title ">Submit Request for Nomination</h3>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-12">

                <div class="form-container">
                    <div class="form-group row ">
                        <div class="col-12 col-lg-3 form-group year_1">
                        <label class="control-label require" data-bs-toggle="tooltip" data-bs-placement="top"
                                title="eg. Vidyakosh/Training Management">
                                Title of Project/ Activity 
                            </label>
                            <input class="form-control restrict project_title" type="text" name="project_title[]" id="project_title" placeholder="Title of Project/ Activity" maxlength="500" required="" autofocus="">

                        </div>
                        <div class="col-12 col-lg-4 form-group">
                            <label class="control-label require" data-bs-toggle="tooltip" data-bs-placement="top"
                                title="Select your Responsibility">
                                Responsibilities <small>(select multiple)</small>
                            </label>

                            <select class="form-control select2 js-example-placeholder-single require" required="" multiple id="responsibilitytype"
                                name="responsibilitytype[0][]">
                                <option value="">Please select</option>
                                <option value="Project Planning">Project Planning</option>
                                <option value="Project Monitoring">Project Monitoring</option>
                                <option value="Project Executing">Project Executing</option>
                                <option value="Project Coordinator">Project Coordinator</option>
                                <option value="Task Coordinator">Task Coordinator</option>
                                <option value="Team Member">Team Member</option>
                                <option value="Project Manager">Project Manager</option>
                                <option value="IT Management / Digital Infrastructure">IT Management / Digital Infrastructure</option>                                
                                <option value="Cybersecurity / Data Privacy">Cybersecurity / Data Privacy</option>
                                <option value="Digital Policy & Governance">Digital Policy & Governance</option>
                                <option value="E-Governance / Digital Service Delivery">E-Governance / Digital Service Delivery</option>
                                <option value="Data Analytics & Data Governance">Data Analytics & Data Governance</option>
                                <option value="Project / Change Management">Project / Change Management</option>
                                <option value="Innovation & Emerging Technologies">Innovation & Emerging Technologies</option>
                                <option value="Citizen Engagement / Public Services">Citizen Engagement / Public Services</option>
                                <option value="Other">Other</option>
                             </select>
                        </div>
                        <div class="col-12 col-lg-4 form-group">
                            <label for="briefly_describe" class="control-label require">Briefly describe your current responsibilities</label><br/>
                            <textarea class="briefly_describe" name="briefly_describe[]" rows="4" cols="50" style="width: 100%;"></textarea>
                            <p class="wordCountMsg">Words: 0 / 200</p>
                    </div>
                    <div class="form-group" style="margin-top: 27px;">
                        <button class="btn btn-success pull-right addMoreProject" type="button" style="margin-left: 15px" id="addMoreProject">Add more</button>
                    </div>
                    </div>

                    
                </div>                
                    
                </div>
            </div>                    
                <hr style="border-top: 2px solid rgb(0 0 0 / 48%);margin-top: 55px;"> 
                <!--form-group-->
                <div class="form-group row justify-content-center">
                    <div class="col-12">
                        {{ form_cancel(route('admin.mycourse.index'), __('buttons.general.cancel')) }}
                        <button class="btn btn-success pull-right" type="submit">Submit</button>
                    </div>
                </div>
                <!--col-->
            </div>

        </div>
    </div>
</div>
{{ html()->form()->close() }}

<script>
let projectIndex = 1; // Start from 1 because 0 is already in HTML
$('.addMoreProject').on('click', function() {
    const rowTemplate = `
        <div class="form-group row project-block" data-index="${projectIndex}">
            <div class="col-12 col-lg-3 form-group year_1">
                <label class="control-label require" data-bs-toggle="tooltip" data-bs-placement="top" title="eg. Vidyakosh/Training Management">
                    Title of Project/ Activity
                </label>
                <input class="form-control restrict project_title" type="text" name="project_title[]" placeholder="Title of Project/ Activity" maxlength="500" required="" autofocus="">
                </div> 
                <div class="col-12 col-lg-4 form-group">
                            <label class="control-label require" data-bs-toggle="tooltip" data-bs-placement="top"
                                title="Select your Responsibility">
                                Responsibilities
                            </label>

                            <select class="form-control select2 js-example-placeholder-single require" multiple id="responsibilitytype"
                                name="responsibilitytype[${projectIndex}][]">
                                <option value="">Please select</option>
                                <option value="Project Planning">Project Planning</option>
                                <option value="Project Monitoring">Project Monitoring</option>
                                <option value="Project Executing">Project Executing</option>
                                <option value="Project Coordinator">Project Coordinator</option>
                                <option value="Task Coordinator">Task Coordinator</option>
                                <option value="Team Member">Team Member</option>
                                <option value="Project Manager">Project Manager</option>
                                <option value="IT Management / Digital Infrastructure">IT Management / Digital Infrastructure</option>                                
                                <option value="Cybersecurity / Data Privacy">Cybersecurity / Data Privacy</option>
                                <option value="Digital Policy & Governance">Digital Policy & Governance</option>
                                <option value="E-Governance / Digital Service Delivery">E-Governance / Digital Service Delivery</option>
                                <option value="Data Analytics & Data Governance">Data Analytics & Data Governance</option>
                                <option value="Project / Change Management">Project / Change Management</option>
                                <option value="Innovation & Emerging Technologies">Innovation & Emerging Technologies</option>
                                <option value="Citizen Engagement / Public Services">Citizen Engagement / Public Services</option>
                             </select>
                        </div>
                        <div class="col-12 col-lg-4 form-group">
                            <label for="briefly_describe" class="control-label require">Briefly describe your current responsibilities</label><br/>
                            <textarea class="briefly_describe" name="briefly_describe[]" rows="4" cols="50" style="width: 100%;"></textarea>
                            <p class="wordCountMsg">Words: 0 / 200</p>
                    </div>
                <div class="form-group" style="margin-top: 20px;">
                <button type="button" class="btn btn-danger removeRowproject" style="margin-top: 10px;">Remove Project</button>
            </div>
                </div>
           
        </div>`;

    // Append the new row to the form container
    $('.form-container').append(rowTemplate);

    // Re-initialize the select2 plugin for the new select elements
    $('.select2').select2({
        width: '100%',
        // allowClear: true
    });
    attachWordCounter();
    // Attach the remove button functionality
    $('.removeRowproject').last().on('click', function() {
        $(this).closest('.form-group.row').remove();  // Removes the entire row
        $(this).closest('.project-block').remove();
    });
    projectIndex++;
});

function countWords(str) {
    return str.trim().split(/\s+/).filter(word => word.length > 0).length;
}

function attachWordCounter() {
    $('.briefly_describe').off('input').on('input', function () {
        const text = $(this).val();
        const wordCount = countWords(text);
        const wordMsg = $(this).siblings('.wordCountMsg');

        wordMsg.text(`Words: ${wordCount} / 200`);
        wordMsg.css('color', wordCount > 200 ? 'red' : 'green');
    });
}

$(document).ready(function () {
    attachWordCounter();

    $('#myForm').on('submit', function (e) {
        let isValid = true;
        $('.briefly_describe').each(function () {
            if (countWords($(this).val()) > 200) {
                alert('⚠️ One or more textareas exceed 200 words.');
                isValid = false;
                return false;
            }
        });
        if (!isValid) e.preventDefault();
    });
});

</script>
@endsection