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
{{ html()->form('POST', route('admin.technical.store'))->acceptsFiles()->class('form-horizontal')->open() }}
<div class="card">
    <div class="card-header">
        <h3 class="page-title ">Kindly fill your professional details</h3>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-12">

                <div class="form-container">
                    <div class="form-group row ">
                        <div class="col-12 col-lg-3 form-group year_1">
                        <label class="control-label require" data-bs-toggle="tooltip" data-bs-placement="top"
                                title="eg. Vidyakosh/Training Management">
                                Title of Project/ Activity (involved)
                            </label>
                            <input class="form-control restrict resource_title" type="text" name="resource_title[]" id="resource_title" placeholder="Title of Project/ Activity (involved)" maxlength="500" required="" autofocus="">

                        </div>

                        <div class="col-12 col-lg-3 form-group">
                            <label class="control-label require" data-bs-toggle="tooltip" data-bs-placement="top"
                                title="Select your role in the project">
                                Role in Project
                            </label>

                            <select class="form-control select2 js-example-placeholder-single require" id="roletype"
                                name="roletype[]">
                                <option value="">Please select</option>
                                <option value="Project Manager">Project Manager</option>
                                <option value="Developer">Developer</option>
                                <option value="Database administrator">Database administrator</option>
                                <option value="UI/UX Designer">UI/UX Designer</option>
                                <option value="Cloud Architect">Cloud Architect</option>
                                <option value="Network administrator">Network administrator</option>
                                <option value="Deputy CISO">Deputy CISO</option>
                                <option value="Security Analyst">Security Analyst</option>                                
                                <option value="Cloud Operations and Management">Cloud Operations & Management</option>
                                <option value="DC Network Admin Operations and Management">DC Network Admin, Operations & Management</option>
                                <option value="Enterprise Storage SAN/NAS Admin and Management">Enterprise Storage (SAN/NAS) Admin, Management</option>
                                <option value="Backup and Restoration Services Admin Operations">Backup and Restoration Services Admin, Operations</option>
                                <option value="Messaging Services Operations">Messaging Services Operations</option>
                                <option value="DR Project Support and Management">DR Project Support & Management</option>
                                <option value="Security Administration">Security Administration</option>
                                <option value="Firewall Rules Implantation">Firewall Rules Implantation</option>
                                <option value="BMS Operations">BMS Operations</option>
                                <option value="UPS Management">UPS Management</option>
                                <option value="ICT infrastructure Management">ICT infrastructure Management</option>
                                <option value="Network Management">Network Management</option>
                                <option value="AV Services Management">AV Services Management</option>
                                <option value="Firewall Administration">Firewall Administration</option>
                                <option value="Cloud Support Operations">Cloud Support Operations</option>
                                <option value="Windows Linux System Administration">Windows , Linux System Administration</option>
                                <option value="EMAN/ESAM implantation">EMAN/ESAM implantation</option>
                                <option value="LOG Analysis">LOG Analysis</option>
                                <option value="Facility Engineer">Facility Engineer</option>
                                <option value="Systems Administrator">Systems Administrator</option>
                                <option value="Network Engineer">Network Engineer</option>
                                <option value="Security Analyst Engineer">Security Analyst/Engineer</option>
                                <option value="DevOps Cloud Operations">DevOps / Cloud Operations</option>
                                <option value="SOC Analyst Cybersecurity Management">SOC Analyst / Cybersecurity Management</option>
                            </select>
                        </div>


                        <div class="col-12 col-lg-6 form-group">
                            <label class="control-label ">Frontend Technologies used in Project</label>
                            <select class="form-control select2" name="frontendproject[]" 
                                ata-live-search="true"
                                data-actions-box="true" data-placeholder="Please select">
                                <option value="">Please select</option>
                                <option value="HTML, CSS, JavaScript, Bootstrap">HTML, CSS, JavaScript, Bootstrap</option>
                                <option value="HTML, CSS, JavaScript, Bootstrap, React.js">HTML, CSS, JavaScript, Bootstrap, React.js</option>
                                <option value="HTML, CSS, JavaScript, Bootstrap,Angular">HTML, CSS, JavaScript, Bootstrap, Angular</option>
                                <option value="HTML, CSS, JavaScript, Bootstrap, Vue.js">HTML, CSS, JavaScript, Bootstrap, Vue.js</option>
                                <option value="HTML, CSS, JavaScript, Bootstrap, React Native">HTML, CSS, JavaScript, Bootstrap, React Native</option>
                                <option value="HTML, CSS, JavaScript, Bootstrap, Flutter">HTML, CSS, JavaScript, Bootstrap, Flutter</option>
                            </select>
                        </div>

                        <div class="col-12 col-lg-4 form-group">
                            <label class="control-label ">Backend Technologies used in Project</label>
                            <select class="form-control select2" name="backendproject[]" 
                                data-live-search="true"
                                data-actions-box="true" data-placeholder="Please select">
                                <option value="">Please select</option>
                                <option value="Node.js">Node.js</option>
                                <option value="Express.js">Express.js</option>
                                <option value="Python">Python</option>
                                <option value="Java">Java</option>
                                <option value=".NET">.NET</option>
                                <option value="PHP">PHP</option>
                            </select>
                        </div>


                        <div class="col-12 col-lg-4 form-group">
                            <label class="control-label ">Databases & Storage used in project</label>
                            <select class="form-control select2" name="databaseproject[]" 
                                data-live-search="true"
                                data-actions-box="true" data-placeholder="Please select">
                                <option value="">Please select</option>
                                <option value="MySQL">MySQL</option>
                                <option value="PostgreSQL">PostgreSQL</option>
                                <option value="Microsoft SQL">Microsoft SQL</option>
                                <option value="Oracle">Oracle</option>
                                <option value="MongoDB">MongoDB</option>
                            </select>
                        </div>
                    </div>

                    <div class=" form-group">
                        <button class="btn btn-success pull-right addMoreProject" type="button" style="margin-left: 15px" id="addMoreProject">Add more projects</button>
                    </div>
                </div>
                    
                <hr style="border-top: 2px solid rgb(0 0 0 / 48%);margin-top: 55px;">
                <div class="form-container2">
                    <div class="form-group row form-group-clone2">
                        <div class="col-12 col-lg-4 form-group">
                            <label for="resourcecat" class="control-label require">Domain for which training is required</label>
                            <select class="form-control " name="resourcecat[]"  data-live-search="true" data-actions-box="true">
                                <option value="">Please select</option>
                                @foreach ($categorytrack as $categorytrack_val)
                                    <option value="{{base64_encode($categorytrack_val->id)}}">{{$categorytrack_val->name}}</option>
                                @endforeach  
                            <option value="Other">Other</option>
                            </select>                            
                        </div>
                
                        <div class="col-12 col-lg-4 form-group">
                            <label class="control-label ">Sub domains</label>
                            <select class="form-control subresourcetype" name="subresourcetype[]">
                                <option value="">Please select</option>
                            </select>
                        </div>
                        <div class="col-12 col-lg-6 form-group " style="display: none">
                        <label class="control-label " data-bs-toggle="tooltip" data-bs-placement="top">
                                Other Domain training is required
                            </label>
                            <input class="form-control restrict other_domain_training" type="text" name="other_domain_training[]" id="other_domain_training" placeholder="Other Domain training is required" maxlength="500"  autofocus="">

                        </div>
                
                    </div>
                    <div class="form-group" style="margin-top: 17px;">
                        <button class="btn btn-success pull-right addMoreDomain" type="button" style="margin-left: 15px" id="addMoreDomain">Add more domains</button>
                    </div>
                </div>
                
                
                <hr style="border-top: 2px solid rgb(0 0 0 / 48%);margin-top: 55px;">
                <div class="form-group row">
                    <div class="col-12 col-lg-3 form-group">
                        <label class="control-label require">Are you interested as faculty in training(s)</label>
                        <select class="form-control" id="resourceperson" name="resourceperson">
                            <option value="">Please select</option>
                            <option value="1">Yes</option>
                            <option value="2">No</option>
                        </select>
                    </div>
                </div>

                <div class="form-container3">
                    <div class="form-group row form-group-clone3" id="resourceDetails" style="display: none;">
                        <div class="col-12 col-lg-3 form-group">
                            <label class="control-label require">Domains of expertise</label>
                            <select class="form-control" name="faculty_domains[]" 
                                title="Please select" data-live-search="true"
                                data-actions-box="true">
                                <option value="">Please select</option>
                                @foreach ($categorytrack as $categorytrack_val )
                                <option value="{{base64_encode($categorytrack_val->id)}}">{{$categorytrack_val->name}}</option>
                                @endforeach
                            </select>
                           
                        </div>
                        <div class="col-12 col-lg-3 form-group">
                            <label class="control-label require">Sub domain of expertise</label>
                            <select class="form-control" id="faculty_subresourcetype" name="faculty_subresourcetype[]">
                                <option value="">Please select</option>
                            </select>

                        </div>
                     <div class="col-12 col-lg-3 form-group">
                            <label class="control-label">Remarks</label>
                        <input type="text" class="form-control" id="expertise" name="expertise[]"
                            placeholder="Enter your expertise">
                        </div>
                    </div>
                
                    <div class="form-group" id="resourceDetailsmore3" style="margin-top: 17px; display: none;">
                        <button class="btn btn-success pull-right" type="button" style="margin-left: 15px"
                            id="addMoreFaculty">Add more area of expertise</button>
                    </div>
                </div>
                <hr style="border-top: 2px solid rgb(0 0 0 / 48%);margin-top: 55px;">
                <!--form-group-->
                <div class="form-group row justify-content-center">
                    <div class="col-12">
                        {{ form_cancel(route('admin.technical.submitexpertise'), __('buttons.general.cancel')) }}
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


    $(document).ready(function() {
        // Handle domain change to populate subdomains via AJAX
        $('select[name="faculty_domains[]"]').on('change', function() {
            var resourcecat = $(this).val(); // Get the selected domain value
            getSubdomin(resourcecat); // Call the function to get subdomains
        });
    });

    $(document).on('change', 'select[name="faculty_domains[]"]', function() {
    var resourcecat = $(this).val(); // Get the selected domain value
    getSubdomin(resourcecat); // Call the function to get subdomains
});

    // Function to fetch subdomains based on the selected domain
    function getSubdomin(resourcecat) {
        if (resourcecat) {
        $.ajax({
            url: 'subcategory-ajax/' + resourcecat,
            type: "GET",
            dataType: "json",
            success: function(data) {
                var sub_res_cat = '<option value="">Please select</option>';
                $.each(data, function(key, value) {
                    sub_res_cat += '<option value="' + key + '">' + value + '</option>';
                });

                // Ensure you target the correct subresourcetype select box in the newly added row
                $('select[name="faculty_subresourcetype[]"]:last').html(sub_res_cat);
            },
            error: function() {
                alert('Error loading subdomains. Please try again.');
            }
        });
        } else {
            $('select[name="faculty_subresourcetype[]"]:last').html('<option value="">Please select</option>');
        }
    }


    $("#resourceperson").change(function () {
        var resourceperson = this.value;
        if(resourceperson==1)
			{
                $("#resourceDetails").show();
                $("#resourceDetailsmore3").show();
                
            }else{
                $("#resourceDetails").hide();
                $("#resourceDetailsmore3").hide();
            }
    });





$('.addMoreProject').on('click', function() {
    const rowTemplate = `
        <div class="form-group row">
            <div class="col-12 col-lg-3 form-group year_1">
                <label class="control-label require" data-bs-toggle="tooltip" data-bs-placement="top" title="eg. Vidyakosh/Training Management">
                    Title of Project/ Activity (involved)
                </label>
                <input class="form-control restrict resource_title" type="text" name="resource_title[]" placeholder="Title of Project/ Activity (involved)" maxlength="500" required="" autofocus="">
            </div>

            <div class="col-12 col-lg-3 form-group">
                <label class="control-label require" data-bs-toggle="tooltip" data-bs-placement="top" title="Select your role in the project">
                    Role in Project
                </label>
                <select class="form-control select2 js-example-placeholder-single require" name="roletype[]">
                    <option value="">Please select</option>
                    <option value="Project Manager">Project Manager</option>
                    <option value="Developer">Developer</option>
                    <option value="Database administrator">Database administrator</option>
                    <option value="UI/UX Designer">UI/UX Designer</option>
                    <option value="Cloud Architect">Cloud Architect</option>
                    <option value="Network administrator">Network administrator</option>
                    <option value="CISO">CISO</option>
                    <option value="Security Analyst">Security Analyst</option>
                    <option value="Cloud Operations and Management">Cloud Operations & Management</option>
                    <option value="DC Network Admin Operations and Management">DC Network Admin, Operations & Management</option>
                    <option value="Enterprise Storage SAN/NAS Admin and Management">Enterprise Storage (SAN/NAS) Admin, Management</option>
                    <option value="Backup and Restoration Services Admin Operations">Backup and Restoration Services Admin, Operations</option>
                    <option value="Messaging Services Operations">Messaging Services Operations</option>
                    <option value="DR Project Support and Management">DR Project Support & Management</option>
                    <option value="Security Administration">Security Administration</option>
                    <option value="Firewall Rules Implantation">Firewall Rules Implantation</option>
                    <option value="BMS Operations">BMS Operations</option>
                    <option value="UPS Management">UPS Management</option>
                    <option value="ICT infrastructure Management">ICT infrastructure Management</option>
                    <option value="Network Management">Network Management</option>
                    <option value="AV Services Management">AV Services Management</option>
                    <option value="Firewall Administration">Firewall Administration</option>
                    <option value="Cloud Support Operations">Cloud Support Operations</option>
                    <option value="Windows Linux System Administration">Windows , Linux System Administration</option>
                    <option value="EMAN/ESAM implantation">EMAN/ESAM implantation</option>
                    <option value="LOG Analysis">LOG Analysis</option>
                    <option value="Facility Engineer">Facility Engineer</option>
                    <option value="Systems Administrator">Systems Administrator</option>
                    <option value="Network Engineer">Network Engineer</option>
                    <option value="Security Analyst Engineer">Security Analyst/Engineer</option>
                    <option value="DevOps Cloud Operations">DevOps / Cloud Operations</option>
                    <option value="SOC Analyst Cybersecurity Management">SOC Analyst / Cybersecurity Management</option>
                </select>
            </div>

            <div class="col-12 col-lg-6 form-group">
                <label class="control-label ">Frontend Technologies used in Project</label>
                <select class="form-control select2" name="frontendproject[]" ata-live-search="true" data-actions-box="true" data-placeholder="Please select">
                    <option value="">Please select</option>
                    <option value="HTML, CSS, JavaScript, Bootstrap">HTML, CSS, JavaScript, Bootstrap</option>
                    <option value="HTML, CSS, JavaScript, Bootstrap, React.js">HTML, CSS, JavaScript, Bootstrap, React.js</option>
                    <option value="HTML, CSS, JavaScript, Bootstrap,Angular">HTML, CSS, JavaScript, Bootstrap, Angular</option>
                    <option value="HTML, CSS, JavaScript, Bootstrap, Vue.js">HTML, CSS, JavaScript, Bootstrap, Vue.js</option>
                    <option value="HTML, CSS, JavaScript, Bootstrap, React Native">HTML, CSS, JavaScript, Bootstrap, React Native</option>
                    <option value="HTML, CSS, JavaScript, Bootstrap, Flutter">HTML, CSS, JavaScript, Bootstrap, Flutter</option>
                </select>
            </div>

            <div class="col-12 col-lg-4 form-group">
                <label class="control-label ">Backend Technologies used in Project</label>
                <select class="form-control select2" name="backendproject[]" ata-live-search="true" data-actions-box="true" data-placeholder="Please select">
                    <option value="">Please select</option>
                    <option value="Node.js">Node.js</option>
                    <option value="Express.js">Express.js</option>
                    <option value="Python">Python</option>
                    <option value="Java">Java</option>
                    <option value=".NET">.NET</option>
                    <option value="PHP">PHP</option>
                </select>
            </div>

            <div class="col-12 col-lg-4 form-group">
                <label class="control-label ">Databases & Storage used in project</label>
                <select class="form-control select2" name="databaseproject[]" ata-live-search="true" data-actions-box="true" data-placeholder="Please select">
                    <option value="">Please select</option>
                    <option value="MySQL">MySQL</option>
                    <option value="PostgreSQL">PostgreSQL</option>
                    <option value="Microsoft SQL">Microsoft SQL</option>
                    <option value="Oracle">Oracle</option>
                    <option value="MongoDB">MongoDB</option>
                </select>
            </div>

            <div class="col-12 form-group">
                <button type="button" class="btn btn-danger removeRowproject" style="margin-top: 10px;">Remove Project</button>
            </div>
        </div>`;

    // Append the new row to the form container
    $('.form-container').append(rowTemplate);

    // Re-initialize the select2 plugin for the new select elements
    $('.select2').select2({
        width: '100%',
        // allowClear: true
    });

    // Attach the remove button functionality
    $('.removeRowproject').last().on('click', function() {
        $(this).closest('.form-group.row').remove();  // Removes the entire row
    });
});


// Add More Domain
$(document).on('click', '#addMoreDomain', function() {
    const rowTemplate = `
        <div class="form-group row form-group-clone2">
            <div class="col-12 col-lg-4 form-group">
                <label for="resourcecat" class="control-label require">Domain for which training is required</label>
                <select class="form-control" name="resourcecat[]" data-live-search="true" data-actions-box="true">
                    <option value="">Please select</option>
                    @foreach ($categorytrack as $categorytrack_val)
                        <option value="{{base64_encode($categorytrack_val->id)}}">{{$categorytrack_val->name}}</option>
                    @endforeach  
                </select>                            
            </div>

            <div class="col-12 col-lg-4 form-group">
                <label class="control-label require">Sub domains</label>
                <select class="form-control subresourcetype" name="subresourcetype[]">
                    <option value="">Please select</option>
                </select>
            </div>

            <div class="col-12 form-group">
                <button type="button" class="btn btn-danger removeDomain" style="margin-top: 10px;">Remove Domain</button>
            </div>
        </div>`;

    // Append the new row to the form container
    $('.form-container2').append(rowTemplate);

    $('.removeDomain').last().on('click', function() {
        $(this).closest('.form-group.row').remove();  // Removes the entire row
    });

});


$(document).ready(function() {
        // Handle domain change to populate subdomains via AJAX
        $('select[name="resourcecat[]"]').on('change', function() {
            var resourcecat = $(this).val(); // Get the selected domain value
            getSubdominRes(resourcecat); // Call the function to get subdomains
        });
    });

$(document).on('change', 'select[name="resourcecat[]"]', function() {
    var resourcecat = $(this).val(); // Get the selected domain value
    getSubdominRes(resourcecat); // Call the function to get subdomains
});

// Function to fetch subdomains based on the selected domain
function getSubdominRes(resourcecat) {
    if (resourcecat) {
        $.ajax({
            url: 'subcategory-ajax/' + resourcecat,
            type: "GET",
            dataType: "json",
            success: function(data) {
                var sub_res_cat = '<option value="">Please select</option>';
                $.each(data, function(key, value) {
                    sub_res_cat += '<option value="' + key + '">' + value + '</option>';
                });

                // Ensure you target the correct subresourcetype select box in the newly added row
                $('select[name="subresourcetype[]"]:last').html(sub_res_cat);
            },
            error: function() {
                alert('Error loading subdomains. Please try again.');
            }
        });
    } else {
        // Reset the subdomain dropdown when no domain is selected
        $('select[name="subresourcetype[]"]:last').html('<option value="">Please select</option>');
    }
}



// Add More addMoreFaculty
$(document).on('click', '#addMoreFaculty', function() {
    const rowTemplate = `
        <div class="form-group row form-group-clone3">
            <div class="col-12 col-lg-3 form-group">
                <label class="control-label require">Domains of expertise</label>
                <select class="form-control" name="faculty_domains[]" data-live-search="true" data-actions-box="true">
                    <option value="">Please select</option>
                    @foreach ($categorytrack as $categorytrack_val)
                    <option value="{{base64_encode($categorytrack_val->id)}}">{{$categorytrack_val->name}}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12 col-lg-3 form-group">
                <label class="control-label require">Sub domain of expertise</label>
                <select class="form-control faculty_subresourcetype" name="faculty_subresourcetype[]">
                    <option value="">Please select</option>
                </select>
            </div>
            <div class="col-12 col-lg-3 form-group">
                <label class="control-label">Remarks</label>
                <input type="text" class="form-control" name="expertise[]" placeholder="Enter your expertise">
            </div>
            <div class="col-12 form-group">
                <button type="button" class="btn btn-danger removeFaculty" style="margin-top: 10px;">Remove Area of Expertise</button>
            </div>
        </div>`;

    // Append the new row to the form container
    $('.form-container3').append(rowTemplate);

    // Re-initialize select2 for the new select elements (for both Domain and Subdomain dropdowns)
    $('.select2').select2({
        width: '100%',
    });

    // Attach the remove button functionality
    $('.removeFaculty').last().on('click', function() {
        $(this).closest('.form-group.row').remove();  // Removes the entire row
    });
});



$(document).ready(function () {
    $('select[name="resourcecat[]"]').on('change', function () {
        var selectedVal = $(this).val();
        var subdomainDiv = $(this).closest('.form-group-clone2').find('.subresourcetype').closest('.form-group');
        var titleDiv = $(this).closest('.form-group-clone2').find('.other_domain_training').closest('.form-group');

        if (selectedVal === 'Other') {
            subdomainDiv.hide();
            titleDiv.show();
             $("#addMoreDomain").hide();
        } else {
            subdomainDiv.show();
            titleDiv.hide();
            $("#addMoreDomain").show();
        }
    });
});

</script>
@endsection