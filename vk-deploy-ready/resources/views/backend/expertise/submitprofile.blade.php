@extends('backend.layouts.app')

@section('Professional details')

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
{{ html()->form('POST', route('admin.profile.storeprofile'))->acceptsFiles()->class('form-horizontal')->open() }}
<div class="card">
    <div class="card-header">
        <h3 class="page-title ">Kindly fill your professional details</h3>
    </div>
    @if (session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif
    <div class="card-body">
        <div class="row">
            <div class="col-12">
                <h5 class="page-title ">1. Academic Details (last Degree)</h5>
                <div class="form-container">
                    <div class="form-group row ">
                        <div class="col-12 col-lg-4 form-group">
                            <label class="control-label require" data-bs-toggle="tooltip" data-bs-placement="top"
                                title="Select your Degree">
                               Degree
                            </label>

                            <select class="form-control select2 js-example-placeholder-single require" id="degree_type"
                                name="degree_type" require>
                                <option value="">Please select</option>
                                <option value="Bachelor Degree in Engineering /Technology (BE /B.Tech)">Bachelor Degree in Engineering /Technology (BE /B.Tech)</option>
                                <option value="Master Degree in Engineering /Technology (ME /M.Tech)">Master Degree in Engineering /Technology (ME /M.Tech)</option>
                                 <option value="Master of Computer Applications">Master of Computer Applications </option>
                                <option value="Master Degree in Science (MSc)">Master Degree in Science (MSc)</option>
                                <option value="Master Degree in Computer Application">Master Degree in Computer Application</option>
                                <option value="Master Degree in Philosophy (M Phil)">Master Degree in Philosophy (M Phil) </option>
                                <option value="Department of Electronics and Accreditation of Computer Courses">Department of Electronics and Accreditation of Computer Courses</option>
                                <option value="Associate Member of Institute of Engineers">Associate Member of Institute of Engineers </option>
                                <option value="Graduate Institute of Electronics and Telecommunication Engineers">Graduate Institute of Electronics and Telecommunication Engineers</option>
                                
                            </select>
                        </div>
                        <div class="col-12 col-lg-4 form-group">
                            <label class="control-label require" data-bs-toggle="tooltip" data-bs-placement="top"
                                title="Select your Branch">
                               Branch
                            </label>

                            <select class="form-control select2 js-example-placeholder-single require" id="branch_type"
                                name="branch_type" require>
                                <option value="">Please select</option>
                                <option value="Electronics">Electronics</option>
                                <option value="Electronics and Communication">Electronics and Communication</option>
                                 <option value="Computer Sciences">Computer Sciences </option>
                                <option value="Communication">Communication</option>
                                <option value="Computer and Networking Security">Computer and Networking Security</option>
                                <option value="Computer Application">Computer Application</option>
                                <option value="Software System">Software System</option>
                                <option value="Information Technology">Information Technology </option>
                                <option value="Information Technology Management">Information Technology Management</option>
                                <option value="Informatics">Informatics</option>
                                <option value="Computer Management">Computer Management</option>
                                <option value="Cyber law">Cyber law</option>
                                <option value="Electronics and Instrumentation">Electronics and Instrumentation</option>
                                <option value="Electronics and telecommunications"> Electronics and telecommunications</option>
                                
                            </select>
                        </div>
                         <div class="col-12 col-lg-4 form-group">
                        <label class="control-label require" data-bs-toggle="tooltip" data-bs-placement="top"
                                >
                                Year of Passing
                            </label>
                           <select class="form-control select2 js-example-placeholder-single require" id="year_passing"
                                name="year_passing" require>
                                <option value="">Please select</option>
                                <option value="2024">2024</option>
                                <option value="2023">2023</option>
                                 <option value="2022">2022</option>
                                <option value="2021">2021</option>
                                <option value="2020">2020</option>
                                <option value="2019">2019</option>
                                <option value="2018">2018</option>
                                <option value="2017">2017 </option>
                                <option value="2016">2016</option>
                                <option value="2015">2015</option>
                                <option value="2014">2014</option>
                                <option value="2013">2013</option>
                                <option value="2012">2012</option>
                                <option value="2011"> 2011</option>
                                <option value="2010">2010</option>
                                <option value="2009">2009</option>
                                <option value="2008">2008</option>
                                <option value="2007">2007 </option>
                                <option value="2006">2006</option>
                                <option value="2005">2005</option>
                                <option value="2004">2004</option>
                                <option value="2003">2003</option>
                                <option value="2002">2002</option>
                                <option value="2001"> 2001</option>
                                <option value="2000"> 2000</option>
                                
                            </select>

                        </div>
                        <div class="col-12 col-lg-6 form-group">
                        <label class="control-label require" data-bs-toggle="tooltip" data-bs-placement="top">
                                Name of University
                            </label>
                            <input class="form-control restrict" type="text" name="name_university" id="name_university" placeholder="Name of University"  required="" autofocus="">

                        </div>
                        <div class="col-12 col-lg-4 form-group">
                        <label class="control-label require" data-bs-toggle="tooltip" data-bs-placement="top"
                                >
                                Marks %
                            </label>
                            <input class="form-control number" type="text" name="marks" id="marks" placeholder="Marks %"  required="" max="3" autofocus="">

                        </div>
                       
                    </div>
                </div>
                <hr style="border-top: 2px solid rgb(0 0 0 / 48%);margin-top: 25px;">
                <h5 class="page-title ">2. Experience</h5>
                <div class="form-container">
                    <div class="form-group row ">
                        <div class="col-12 col-lg-3 form-group">
                            <label class="control-label require">Frontend Technologies <small>(select multiple)</small></label>
                            <select class="form-control select2" name="frontendproject[]" 
                                ata-live-search="true"
                                data-actions-box="true" data-placeholder="Please select" require multiple>
                                <option value="">Please select</option>
                                <option value="HTML">HTML</option>
                                <option value="CSS">CSS</option>
                                <option value="JavaScript">JavaScript</option>
                                <option value="Bootstrap">Bootstrap</option>
                                <option value="React.js">React.js</option>
                                <option value="Angular">Angular</option>
                                <option value="Vue.js">Vue.js</option>
                                <option value="React Native">React Native</option>
                                <option value="Flutter">Flutter</option>
                                <option value="N/A">N/A</option>
                            </select>
                        </div>

                        <div class="col-12 col-lg-3 form-group">
                            <label class="control-label require">Backend Technologies <small>(select multiple)</small></label>
                            <select class="form-control select2" name="backendproject[]" 
                                data-live-search="true"
                                data-actions-box="true" data-placeholder="Please select" require multiple>
                                <option value="">Please select</option>
                                <option value="Node.js">Node.js</option>
                                <option value="Express.js">Express.js</option>
                                <option value="Python">Python</option>
                                <option value="Java">Java</option>
                                <option value=".NET">.NET</option>
                                <option value="PHP">PHP</option>
                                <option value="Ruby on Rails">Ruby on Rails</option>
                                <option value="Go (Golang)">Go (Golang)</option>
                                <option value="N/A">N/A</option>
                            </select>
                        </div>


                        <div class="col-12 col-lg-3 form-group">
                            <label class="control-label require">Databases & Storage <small>(select multiple)</small></label>
                            <select class="form-control select2" name="databaseproject[]" 
                                data-live-search="true"
                                data-actions-box="true" data-placeholder="Please select" require multiple>
                                <option value="">Please select</option>
                                <option value="MySQL">MySQL</option>
                                <option value="PostgreSQL">PostgreSQL</option>
                                <option value="Microsoft SQL">Microsoft SQL</option>
                                <option value="Oracle">Oracle</option>
                                <option value="MongoDB">MongoDB</option>
                                <option value="MariaDB">MariaDB</option>
                                <option value="N/A">N/A</option>
                            </select>
                        </div>

                         <div class="col-12 col-lg-3 form-group">
                            <label class="control-label require">Other Technologies <small>(select multiple)</small></label>
                            <select class="form-control select2" name="othertechnologies[]" 
                                data-live-search="true"
                                data-actions-box="true" data-placeholder="Please select" require multiple>
                                <option value="">Please select</option>
                                <option value="Artificial Intelligence and Machine Learning">Artificial Intelligence and Machine Learning</option>
                                <option value="Data Analytics">Data Analytics</option>
                                <option value="Blockchain">Blockchain</option>
                                <option value="Metaverse">Metaverse</option>
                                <option value="DevOps Platform">DevOps Platform</option>
                                <option value="cloud-based platforms">cloud-based platforms</option>
                                <option value="N/A">N/A</option>
                            </select>
                        </div>
                    </div>
                 </div>
                 <hr style="border-top: 2px solid rgb(0 0 0 / 48%);margin-top: 55px;">
                 <h5 class="page-title ">3. Area of Interest</h5>
                     <div class="col-12 col-lg-12 form-group">
                            {{-- <label for="area_of_interest" class="control-label require">Area of Interest</label><br/> --}}
                            <textarea class="area_of_interest" name="area_of_interest" rows="4" cols="50" style="width: 100%;"></textarea>
                            <p class="wordCountMsg">Words: 0 / 100</p>
                    </div>
                <hr style="border-top: 2px solid rgb(0 0 0 / 48%);margin-top: 25px;">
                <h5 class="page-title ">4. Experience (before NIC)</h5>
                <div class="form-container form-container-experience">
                    <div class="form-group row ">
                        <div class="col-12 col-lg-3 form-group year_1">
                        <label class="control-label " data-bs-toggle="tooltip" data-bs-placement="top"
                                >
                                Project/ Company Name
                            </label>
                            <input class="form-control restrict project_company_title" type="text" name="project_company_title[]" id="project_company_title" placeholder="Project/ Company Name" maxlength="500"  autofocus="">

                        </div>
                        <div class="col-12 col-lg-3 form-group">
                            <label class="control-label " data-bs-toggle="tooltip" data-bs-placement="top"
                                >
                                Duration <small>(in months)</small>
                            </label>
                            <input class="form-control number duration" type="text" name="duration[]" id="duration" max="4" placeholder="Duration (eg- 13)"  autofocus="">

                          
                        </div>
                        <div class="col-12 col-lg-5 form-group">
                            <label for="responsibilities_describe" class="control-label ">Roles / Responsibilities</label><br/>
                            <textarea class="briefly_describe" name="responsibilities_describe[]" rows="4" cols="50" style="width: 100%;"></textarea>
                            <p class="wordCountMsg">Words: 0 / 100</p>
                    </div>
                    <div class="form-group" style="margin-top: 27px;">
                        <button class="btn btn-success pull-right addMoreProject" type="button" style="margin-left: 15px" id="addMoreProject">Add more</button>
                    </div>
                    </div>
                    
                </div>  
                <hr style="border-top: 2px solid rgb(0 0 0 / 48%);margin-top: 25px;">
                <h5 class="page-title ">5. Experience (in NIC)</h5>
                <div class="form-container form-container-experience-NIC">
                    <div class="form-group row ">
                        <div class="col-12 col-lg-3 form-group year_1">
                        <label class="control-label " data-bs-toggle="tooltip" data-bs-placement="top"
                                >
                                Project Name
                            </label>
                            <input class="form-control restrict project_title" type="text" name="project_title[]" id="project_title" placeholder="Project" maxlength="500"  autofocus="">

                        </div>
                        <div class="col-12 col-lg-3 form-group">
                            <label class="control-label " data-bs-toggle="tooltip" data-bs-placement="top"
                                title="Select your Responsibility">
                                Duration <small>(in months)</small>
                            </label>
                            <input class="form-control number duration_nic" type="text" name="duration_nic[]" max="4" id="duration_nic" placeholder="Duration (eg- 13)"  autofocus="">

                          
                        </div>
                        <div class="col-12 col-lg-5 form-group">
                            <label for="briefly_describe" class="control-label ">Roles / Responsibilities</label><br/>
                            <textarea class="briefly_describe" name="responsibilities_describe_nic[]" rows="4" cols="50" style="width: 100%;"></textarea>
                            <p class="wordCountMsg">Words: 0 / 100</p>
                    </div>
                    <div class="form-group" style="margin-top: 27px;">
                        <button class="btn btn-success pull-right addMoreProjectNIC" type="button" style="margin-left: 15px" id="addMoreProject">Add more</button>
                    </div>
                    </div>
                    
                </div>  
                
               
                <hr style="border-top: 2px solid rgb(0 0 0 / 48%);margin-top: 55px;">
                <!--form-group-->
                <div class="form-group row justify-content-center">
                    <div class="col-12">
                        {{ form_cancel(route('admin.profile.submitprofile'), __('buttons.general.cancel')) }}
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
 $('.number').on('input', function() {
  // Remove all characters except digits and dot
  this.value = this.value.replace(/[^0-9.]/g, '');
  // Allow only one dot
  this.value = this.value.replace(/(\..*)\./g, '$1');
  // Limit to 3 total characters (including dot)
  this.value = this.value.substring(0, 4);
});
         $('.restrict').on('input', function() {
            this.value =  this.value.replace(/[^a-zA-Z0-9,-\s]/g, ''); //<-- replace all other than given set of values
        });
 
    let projectIndex = 1; // Start from 1 because 0 is already in HTML
$('.addMoreProject').on('click', function() {
    const rowTemplate = `
        <div class="form-group row project-block" data-index="${projectIndex}">
            <div class="col-12 col-lg-3 form-group year_1">
                <label class="control-label " data-bs-toggle="tooltip" data-bs-placement="top" >
                    Project/ Company Name
                </label>
                <input class="form-control restrict project_company_title" type="text" name="project_company_title[]" placeholder="Project/ Company Name" maxlength="500"  autofocus="">
                </div> 
                <div class="col-12 col-lg-3 form-group">
                            <label class="control-label " data-bs-toggle="tooltip" data-bs-placement="top"
                                >
                                Duration <small>(in months)</small>
                            </label>

                        <input class="form-control restrict duration" type="text" name="duration[]"  max="4" placeholder="Duration (eg- 13)"  autofocus="">

                        </div>
                        <div class="col-12 col-lg-5 form-group">
                            <label for="responsibilities_describe" class="control-label ">Role/responsibilities</label><br/>
                            <textarea class="responsibilities_describe" name="responsibilities_describe[]" rows="4" cols="50" style="width: 100%;"></textarea>
                            <p class="wordCountMsg">Words: 0 / 200</p>
                    </div>
                <div class="form-group" style="margin-top: 20px;">
                <button type="button" class="btn btn-danger removeRowproject" style="margin-top: 10px;">Remove</button>
            </div>
                </div>
           
        </div>`;

    // Append the new row to the form container
    $('.form-container-experience').append(rowTemplate);
    // Re-initialize the select2 plugin for the new select elements
   
 attachWordCounter();
    // Attach the remove button functionality
    $('.removeRowproject').last().on('click', function() {
        $(this).closest('.form-group.row').remove();  // Removes the entire row
        $(this).closest('.project-block').remove();
    });
    projectIndex++;
});

   let projectNICIndex = 1; // Start from 1 because 0 is already in HTML
$('.addMoreProjectNIC').on('click', function() {
    const rowTemplate = `
        <div class="form-group row project-block-NIC" data-index="${projectNICIndex}">
            <div class="col-12 col-lg-3 form-group year_1">
                <label class="control-label " data-bs-toggle="tooltip" data-bs-placement="top" >
                    Project
                </label>
                <input class="form-control restrict project_title" type="text" name="project_title[]" placeholder="Project" maxlength="500"  autofocus="">
                </div> 
                <div class="col-12 col-lg-3 form-group">
                            <label class="control-label " data-bs-toggle="tooltip" data-bs-placement="top"
                                >
                                Duration <small>(in months)</small>
                            </label>

                        <input class="form-control restrict duration_nic" type="text" name="duration_nic[]" max="4" placeholder="Duration (eg- 13)"  autofocus="">

                        </div>
                        <div class="col-12 col-lg-5 form-group">
                            <label for="briefly_describe" class="control-label ">Role/responsibilities</label><br/>
                            <textarea class="briefly_describe" name="responsibilities_describe_nic[]" rows="4" cols="50" style="width: 100%;"></textarea>
                            <p class="wordCountMsg">Words: 0 / 200</p>
                    </div>
                <div class="form-group" style="margin-top: 20px;">
                <button type="button" class="btn btn-danger removeRowprojectNIC" style="margin-top: 10px;">Remove</button>
            </div>
                </div>
           
        </div>`;

    // Append the new row to the form container
    $('.form-container-experience-NIC').append(rowTemplate);

    // Re-initialize the select2 plugin for the new select elements
   
 attachWordCounter();
    // Attach the remove button functionality
    $('.removeRowprojectNIC').last().on('click', function() {
        $(this).closest('.form-group.row').remove();  // Removes the entire row
        $(this).closest('.project-block-NIC').remove();
    });
    projectNICIndex++;
});


function countWords(str) {
    return str.trim().split(/\s+/).filter(word => word.length > 0).length;
}

function attachWordCounter() {
    $('.briefly_describe').off('input').on('input', function () {
        const text = $(this).val();
        const wordCount = countWords(text);
        const wordMsg = $(this).siblings('.wordCountMsg');

        wordMsg.text(`Words: ${wordCount} / 100`);
        wordMsg.css('color', wordCount > 100 ? 'red' : 'green');
    });
}

$(document).ready(function () {
    attachWordCounter();

    $('#myForm').on('submit', function (e) {
        let isValid = true;
        $('.briefly_describe').each(function () {
            if (countWords($(this).val()) > 100) {
                alert('⚠️ One or more textareas exceed 100 words.');
                isValid = false;
                return false;
            }
        });
        if (!isValid) e.preventDefault();
    });
});

</script>
@endsection