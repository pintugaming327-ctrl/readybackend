@extends('backend.internship.internship-dashboard')
@push('after-styles')
<style>
.name {
    text-transform: capitalize;
}
.ui-datepicker { 
  margin-top: -50px !important;
}
</style>
@endpush


@section('content')

<div class="container-fluid p-0" id="grad1" style="margin-top:calc(var(--header-height))">
    <div class="row justify-content-center mt-0 me-2">
        <div class="col-11 col-sm-6 col-md-12 col-lg-12 text-center p-0 mt-3 mb-2 maindiv">
            <div class="card px-0 pt-4 pb-0 mt-3 mb-3">
                <h2 style="text-align:center">
                    <strong class="fs-4">Application for Digital India Internship (Summer 2022)</strong>                
                </h2>                
                <p>Fill all form field to go to next step</p>
                <div class="row">
                    <div class="col-md-12 mx-0">
                        <form id="msform" method="POST" action="{{ route('alldetails') }}"
                            enctype="multipart/form-data">
                            @csrf
                            <div class="container">
                                @if (count($errors) > 0)
                                <div id="controlererror" style="display:none">
                                    @foreach($errors->all() as $error)
                                    {{$error}}<br />
                                    @endforeach
                                </div>

                                @endif
                                <?php
                                $academic = DB::table('internship_academic_details')->where('user_id',auth('internship_users')->user()->id)->get()->count();

                                $preferences=DB::table('internship_prferences')->where('internship_u_id',auth('internship_users')->user()->id)->get()->count();
                               
                                ?>
                            

                            </div>
                            
                            <div class="container mt-2 d-flex justify-content-between flex-nowrap form-step-buttons">
                                <a href="{{ route('internship.dashboard') }}" class="d-inline flex-grow-1" style="padding-left: 13%;">
                                        <button class="btn btn-primary btn-floating float-start" type="button">
                                            1
                                        </button>
                                    <hr class="px-2 text-muted">
                                </a>
                                <a <?php if($academic>=1){ ?>href="{{  route('internship.step2') }}" <?php }else{ ?> href=""<?php } ?> class="d-inline-flex justify-content-center flex-grow-1">
                                    <hr class="px-2 flex-grow-1 text-muted">
                                    <button class="btn btn-outline-primary btn-floating float-start" type="button">
                                        2
                                    </button>    
                                    <hr class="px-2 flex-grow-1">
                                </a>
                                <a <?php if($preferences>=1){ ?>href="{{  route('internship.step3') }}" <?php }else{ ?> href=""<?php } ?> class="d-inline-flex justify-content-center flex-grow-1">
                                    <hr class="px-2 flex-grow-1 text-muted">
                                    <button class="btn btn-outline-primary btn-floating float-start" type="button">
                                        3
                                    </button>
                                    <hr class="px-2 flex-grow-1 text-muted">
                                </a>
                                <a <?php if($preferences>=1 && $academic>=1 && auth('internship_users')->user()->state_id !=0  ){ ?>href="{{  route('internship.step4') }}" <?php }else{ ?> href=""<?php } ?> class="d-inline-flex flex-grow-1" style="padding-right: 15%;">
                                    <hr class="px-2 flex-grow-1 text-muted">
                                    <button class="btn btn-outline-primary btn-floating float-start" type="button">
                                        4
                                    </button>
                                </a>
                            </div>
                            <div class="container mt-2 d-flex justify-content-between flex-nowrap">
                                <div class="d-inline-flex justify-content-center flex-grow-1">
                                    <label class="text-dark" style="padding-left: 4vw;">Personal Details</label>
                                </div>
                                <div class="d-inline-flex justify-content-center flex-grow-1">
                                    <label class="text-muted" style="padding-left: 3vw;">Academic Details</label>
                                </div>
                                <div class="d-inline-flex justify-content-center flex-grow-1">
                                    <label class="text-muted" style="padding-right: 3vw;">Project Preferences</label>

                                </div>
                                <div class="d-inline-flex justify-content-center flex-grow-1">
                                    <label class="text-muted" style="padding-right: 5vw;">Self Declaration</label>
                                </div>
                            </div>
                            <br />
                            <!-- fieldsets -->




                            <fieldset>

                                <div class="form-card">
                                    <div class="card text-start">
                                        <div class="card-header">
                                            <div class="headerdiv">
                                                <h2 class="fs-title">Personal Details</h2>
                                            </div>
                                        </div>
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-12 col-lg-6 form-group py-2">
                                                    <div id="sessiondiv" class="sessiondiv">Session 
                                                        {{-- <span class="text-danger">*</span> --}}
                                                    </div>
                                                    <select id="session" name="session"
                                                        class="form-control inpt form-select" placeholder="" value=""
                                                        disabled>
                                                        <option value="1" selected>Summer</option>
                                                        <option value="2">Winter</option>
                                                    </select>
                                                </div>

                                                <div class="col-12 col-lg-6 form-group py-2">
                                                    <div id="sessionyeardiv" class="sessionyeardiv">Session Year 
                                                        {{-- <span class="text-danger">*</span> --}}
                                                    </div>
                                                    <select id="sessionyear" name="sessionyear" class="form-control inpt form-select
                            txt_box" placeholder="*" value="" disabled>
                                                        <option value="2022" selected>2022</option>
                                                    </select>
                                                </div>

                                                <div class="col-12 col-lg-6 form-group py-2">
                                                    <div id="nationalitydiv" class="nationalitydiv">
                                                        Nationality 
                                                        {{-- <span class="text-danger">*</span> --}}
                                                    </div>
                                                    <input type="text" id="nationality" name="nationality" class="form-control inpt" placeholder="" value="Indian" disabled />
                                                </div>
                                                <div class="d-none d-lg-block col-6"></div>
                                            {{-- </div> --}}
                                            {{-- <div class="row"> --}}
                                                <input type="hidden" id="userid" name="userid" value="{{base64_encode(auth('internship_users')->user()->id)}}" />


                                                <div class="col-12 col-lg-6 form-group py-2">
                                                    <div id="applicantnamediv" class="applicantnamediv">Applicant
                                                        Name 
                                                        {{-- <span class="text-danger">*</span> --}}
                                                    </div>
                                                    <input type="text" id="applicantname" name="applicantname" class="form-control inpt
                            txt_box" placeholder="*" value="{{auth('internship_users')->user()->fname}}" disabled />
                                                </div>

                                                <div class="col-12 col-lg-6 form-group py-2">
                                                    <div id="dobdiv" class="dobdiv">Date Of Birth <span
                                                            class="text-danger">*</span></div>


                                                    <input type="text" id="dob" name="dob" class="form-control inpt"
                                                        placeholder="yyyy-mm-dd"
                                                        value="{{auth('internship_users')->user()->dob != '0000-00-00' ? auth('internship_users')->user()->dob : '' }}" />

                                                </div>

                                                <div class="col-12 col-lg-6 form-group py-2">
                                                    <div id="mobnumdiv" class="mobnumdiv">Mobile
                                                        Number 
                                                        {{-- <span class="text-danger">*</span> --}}
                                                    </div>
                                                    <input type="text" id="mobnum" name="mobnum" class="form-control inpt
                            txt_box" placeholder="*" value="{{auth('internship_users')->user()->mobile}}" disabled />
                                                </div>
                                                <div class="col-12 col-lg-6 form-group py-2">
                                                    <div id="emaildiv" class="emaildiv">Email 
                                                        {{-- <span class="text-danger">*</span> --}}
                                                        </div>
                                                    <input type="text" id="emailid" name="emailid"
                                                        class="form-control inpt" placeholder=""
                                                        value="{{auth('internship_users')->user()->email}}" disabled />
                                                </div>


                                            {{-- </div> --}}

                                            {{-- <div class="row"> --}}




                                             
                                                <div class="col-12 col-lg-4 form-group">
                                                    <div id="genderdiv" class="genderdiv">Gender 
                                                        {{-- <span class="text-danger">*</span> --}}
                                                        </div>
                                                    <select id="gender" name="gender" class="form-control inpt"
                                                        placeholder="" value="" disabled>
                                                        <option value="1"
                                                            {{ auth('internship_users')->user()->gender == '1' ? 'selected' : '' }}>
                                                            Male</option>
                                                        <option value="2"
                                                            {{ auth('internship_users')->user()->gender == '2' ? 'selected' : '' }}>
                                                            Female</option>
                                                        <option value="40"
                                                            {{ auth('internship_users')->user()->gender == '3' ? 'selected' : '' }}>
                                                            Other</option>


                                                    </select>
                                                </div>



                                            </div>

                                            <div class="row mt-4">

                                            <div id="motherdiv" class="motherdiv">Parent name (atleast one parent name required) <span class="text-danger">*</span></div>
                                            <div class="col-12 col-lg-4 form-group">

                                            <input type="text" id="fathername" name="fathername"
                                                class="form-control inpt txt_box name"
                                                placeholder="Enter Father name*" maxlength="100"
                                                value="{{auth('internship_users')->user()->father_name}}" />
                                            </div>
                                            <div class="col-12 col-lg-4 form-group">

                                            <input type="text" id="mothername" name="mothername" maxlength="100"
                                                class="form-control inpt txt_box name"
                                                placeholder="Enter Mother name*"
                                                value="{{ auth('internship_users')->user()->mother_name }}" />
                                            </div>
                                               
                                            </div>
											


<br/>
											<div class="row">
												<div class="col-12 col-lg-12 form-group">
                                                    <div id="stattementofpurposediv" class="stattementofpurposediv">
                                                        Statement
                                                        of Purpose<span
                                                            class="text-danger">*</span></div>
                                                            <div class="form-outline">
                                                            <textarea id="stattementofpurpose"
                                                        name="stattementofpurpose" class="form-control inpt"
                                                        placeholder=""   data-mdb-showcounter="true" maxlength="2000" minlength="400" >{{auth('internship_users')->user()->statement_purpose}}</textarea>
                                                        <div class="form-helper"></div>
                                                </div>
                                                </div>

											</div>





                                        </div>
                                    </div>

                                    <br />
                                    <div class="card">
                                        <div class="card-header">
                                            <h2 class="fs-title text3d">Address For Communication </h2>
                                        </div>
                                        <div class="card-body">
                                            <div class="row">




                                                <div class="col-12 col-lg-4 form-group">
                                                    <div id="statediv" class="statediv">State <span
                                                            class="text-danger">*</span></div>
                                                    <select id="state" name="state" class="form-control inpt
                            txt_box" placeholder="*" value="">

                                                        <option value="0" style="border-botom:1px solid red">Please
                                                            Select</option>
                                                        @foreach($state as $statedata)

                                                        <option style="" value="{{$statedata->state_id}}"
                                                            {{ auth('internship_users')->user()->state_id == $statedata->state_id ? 'selected' : '' }}>
                                                            {{$statedata->state_title}}</option>

                                                        @endforeach

                                                    </select>
                                                </div>


                                                <div class="col-12 col-lg-4 form-group">
                                                    <div id="districtdiv" class="districtdiv">District <span
                                                            class="text-danger">*</span></div>
                                                    <select id="district" name="district" class="form-control inpt
                            txt_box" placeholder="*" value="">
                                                        @if(!empty($district)){
                                                        @foreach($district as $districtdata)

                                                        <option style="" value="{{$districtdata->districtid}}"
                                                            {{ auth('internship_users')->user()->dist_id == $districtdata->districtid ? 'selected' : '' }}>
                                                            {{$districtdata->district_title}}</option>

                                                        @endforeach
                                                        }else{
                                                        <option value="0">Please
                                                            Select</option>
                                                        }
                                                        @endif
                                                    </select>
                                                </div>

                                                <div class="col-12 col-lg-4 form-group">
                                                    <div id="adress1div" class="adress1div">Address
                                                        line 1 <span class="text-danger">*</span></div>
                                                    <input type="text" id="adress1" name="adress1"
                                                        class="form-control inpt adress" placeholder="Enter Address *"
                                                        value="{{auth('internship_users')->user()->adress1}}"
                                                        maxlength="255" />
                                                </div>
                                            </div>



                                            <div class="row">
                                                <div class="col-12 col-lg-4 form-group">
                                                    <div id="adress2div" class="adress2div">Address
                                                        line 2 </div>
                                                    <input type="text" id="address2" name="address2" class="form-control inpt
                            adress" placeholder="Enter Address" value="{{auth('internship_users')->user()->adress2}}"
                                                        maxlength="255" />
                                                </div>
                                                <div class="col-12 col-lg-4 form-group">
                                                    <div id="pincodediv" class="pincodediv">Pin Code <span
                                                            class="text-danger">*</span></div>
                                                    <input type="text" id="pincode" name="pincode" class="form-control inpt
                            numOnly" placeholder="Enter Pincode*" maxlength="6" minlength="6" onchange="checkPostalCode(this.value)"
                                                        value="{{auth('internship_users')->user()->pin !=0 ? auth('internship_users')->user()->pin:'' }}" />






                                                </div>

                                              
                                            </div>
                                        </div>
                                    </div>


                                    <br />




                                    <div class="card">
                                        <div class="card-header">

                                            <h2 class="fs-title text3d">Upload Images</h2>

                                        </div>
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-12 col-lg-4 form-group">
                                                    <div id="photographdiv" class="photographdiv">Applicant's
                                                        photograph <span class="text-danger">*</span> <span class="text-danger" style="font-size:smaller">(jpg/jpeg/png-Size 5 to 30 KB)</span>
                                                    </div>
                                                    <input type="file" id="photograph" name="photograph" class="form-control inpt
                            " onChange="img_pathUrl(this),Filevalidation1()"
                                                        value="{{auth('internship_users')->user()->photo}}" />


                                                </div>
                                                <div class="col-12 col-lg-2 form-group">



                                                    <?php   if(auth('internship_users')->user()->photo !="")  { 
                                         $photo=base64_encode(auth('internship_users')->user()->photo);
                                       
                     ?>
                                                    <img src="{{route('viewimage')}}?id={{$photo}}"
                                                        id="img_url" alt="your image" style="display:block">
                                                    <input type="hidden" name="hidphotograph" id="hidphotograph"
                                                        value="{{$photo}}" />
                                                    <?php    }else{   ?>
                                                    <img src="" id="img_url" alt="your image">

                                                    <?php      }   ?>


                                                </div>

                                                <div class="col-12 col-lg-4 form-group">
                                                    <div id="signdiv" class="signdiv">Applicant's
                                                        Scanned Signature<span class="text-danger">*</span> <span class="text-danger" style="font-size:smaller">(jpg/jpeg/png-Size 5 to 30 KB)</span> </div>
                                                    <input type="file" id="sign" name="sign" class="form-control inpt"
                                                        onChange="img_signUrl(this),Filevalidationsign()"
                                                        value="{{auth('internship_users')->user()->sign}}" />



                                                </div>
                                                <div class="col-12 col-lg-2 form-group">

                                                    <?php   if(auth('internship_users')->user()->sign !="")  {   
                          $sign=base64_encode(auth('internship_users')->user()->sign);
                        ?>

                                                    <img src="{{route('viewimage')}}?id={{$sign}}"
                                                        id="sign_url" alt="your image" style="display:block">
                                                    <input type="hidden" name="hidsign" id="hidsign"
                                                        value="{{$sign}}" />
                                                    <?php  
                                              
                                                
                                                }else{   ?>
                                                    <img src="" id="sign_url" alt="your image">

                                                    <?php      }   ?>
                                                </div>

                                            </div>
                                        </div>
                                    </div>



                                </div>
                                <button type="submit" class="btn btn-primary" id="step1">Save & Continue</button>
                            </fieldset>

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal CustomModal internshipguideline" id="internshipguideline" data-backdrop="static"
    data-keyboard="false">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content" id="internshipguidelinecontent">
            <div class="modal-header">
                <h4 class="modal-title text-3d">Digital India Internship Guideline </h4>
                {{-- <button type="button" class="btn-close" data-mdb-dismiss="modal" aria-label="Close"></button> --}}
            </div>

            <div class="modal-body"> @csrf 
                {{-- <div class="card" style="border 1px solid blue"> --}}
                    <p style="padding-top:10;color:green">
                        ** Please Download and read carefully the Internship Guideline before filling up form.
                    </p>
                    <div class="row">
                        {{-- <div class="col col-md-8">
                        </div> --}}
                        <div class="col-12 col-md-12">

                            <div class="form-group d-flex justify-content-center" style="padding-bottom:10"> <a target="_blank"
                                    href="{{asset('DII/guideline/Students-Internship-Guidelines.pdf')}}"><button type="button"
                                        class="btn btn-primary internshipguideline guidelineclose"
                                        data-type='email'>Guideline</button></a> </div>
                        </div>
                    </div>

                {{-- </div> --}}
            </div>
        </div>
    </div>
</div>
@endsection

@push('custom-scripts')
<script>
$(document).ready(function() {


    $("#step1").click(function(e) {
        debugger;

        if ($("#fathername").val() == "" && $("#mothername").val() == "") {
            swal("Enter Father Name Or Mother Name", "", "warning");

            return false;
        }

        if ($("#dob").val() == "") {
            swal("Select Date Of Birth", "", "warning");

            return false;
        }

        if ($("#state").val() == 0) {
            swal("Select State", "", "warning");

            return false;
        }

        if ($("#district").val() == 0) {
            swal("select District", "", "warning");

            return false;
        }

        if ($("#adress1").val() == "") {
            swal("Enter Address", "", "warning");

            return false;
        }


     //   if ($("#address2").val() == "") {
     //       swal("Enter Adress", "", "warning");

      //      return false;
     //   }
        if ($("#pincode").val() == "") {
            swal("Enter Pincode", "", "warning");

            return false;
        }
		if ($("#stattementofpurpose").val() == "") {
            swal("Enter statement of purpose", "", "warning");

            return false;
        }
        if (typeof $("#hidphotograph").val() == "undefined") {
            if ($("#photograph").val() === "") {
                swal("Please Choose Photo", "", "warning");
                return false;
            }

        }
        if (typeof $("#hidsign").val() === "undefined") {
            if ($("#sign").val() == "") {
                swal("Please Choose Signature", "", "warning");
                return false;
            }
        }


    });
});
</script>
<script src="//cdnjs.cloudflare.com/ajax/libs/jquery-cookie/1.4.0/jquery.cookie.min.js">
</script>
<script type="text/javascript">
$(document).ready(function() {
    $('#state').on('change', function() {
        $("#district").empty();
        stateID = btoa($(this).val());

        $.ajax({

            url: 'districtwrtstate/' + stateID,
            type: "GET",
            dataType: "json",
            success: function(data) {

                $.each(data, function(stdkey, stdValue) {
                    $.each(stdValue, function(key, val) {
                        if (stdkey == "district") {
                            $('select[name="district"]').append(
                                '<option value="' + val.districtid +'" {{ auth('internship_users')->user()->dist_id == "' +val.districtid + '" ? ' selected ' : '' }}>' + val.district_title +
                                '</option>');

                        }

                    });
                });

            }
        });



    });



$('#dob').change(function() {
debugger;
    var inputText = $('#dob').val();
    const re =
        /^[0-9]{4}-(0[1-9]|1[0-2])-(0[1-9]|[1-2][0-9]|3[0-1])$/i;
    var isSplChar = re.test(inputText);
    if (isSplChar == false) {
        swal( "","Enter Date in yyyy-mm-dd format only.", "warning");
        $(this).val("");
    }
});

});
</script>
<script>
function img_pathUrl(input) {
    $('#img_url')[0].src = (window.URL ? URL : webkitURL).createObjectURL(input.files[0]);
    $('#img_url').css('display', 'block');
}

function img_signUrl(input) {
    $('#sign_url')[0].src = (window.URL ? URL : webkitURL).createObjectURL(input.files[0]);
    $('#sign_url').css('display', 'block');
}
</script>
<script>
Filevalidation1 = () => {
    debugger;
    var fileUpload = document.getElementById("photograph");
    var files = fileUpload.files;
    for (var i = 0; i < files.length; i++) {
        console.log("Filename: " + files[i].name);
        console.log("Type: " + files[i].type);
        console.log("Size: " + files[i].size + " bytes");
        var x = files[i].type;

        if (x == "image/jpeg" || x == "image/png" || x == "image/jpg" || x == "image/JPEG" || x ==
            "image/JPG") {


        } else {
            $('#img_url').css('display', 'none');
            swal("Sorry!", "Pelese select only jpg and jpeg  file.", "error");
            document.getElementById('photograph').value = '';
            return false;
        }

    }
    if (typeof(fileUpload.files) != "undefined") {
        var size = parseFloat(fileUpload.files[0].size / 1024).toFixed(2);

    }
    if (size > 30) {
        $('#img_url').css('display', 'none');
        swal("File too Big", "please select a file less than 30 kb", "error");

        document.getElementById('photograph').value = '';
        return false;
    }
}
</script>

<script>
Filevalidationsign = () => {
    debugger;
    var fileUpload = document.getElementById("sign");
    var files = fileUpload.files;
    for (var i = 0; i < files.length; i++) {
        console.log("Filename: " + files[i].name);
        console.log("Type: " + files[i].type);
        console.log("Size: " + files[i].size + " bytes");
        var x = files[i].type;

        if (x == "image/jpeg" || x == "image/png" || x == "image/jpg" || x == "image/JPEG" || x ==
            "image/JPG") {


        } else {
            $('#sign_url').css('display', 'none');
            swal("Sorry!", "Pelese select only jpg and jpeg  file.", "error");
            document.getElementById('sign').value = '';
            return false;
        }

    }
    if (typeof(fileUpload.files) != "undefined") {
        var size = parseFloat(fileUpload.files[0].size / 1024).toFixed(2);

    }
    if (size > 30) {
        $('#sign_url').css('display', 'none');
        swal("File too Big", "please select a file less than 30 KB", "error");

        document.getElementById('sign').value = '';
        return false;
    }
}
</script>
<script>
$('.txt_box').keyup(function() {
    var yourInput = $(this).val();
    re = /[0123456789`~!@#$%^&*()_|+\-=?;:'",.<>\{\}\[\]\\\/]/gi;
    var isSplChar = re.test(yourInput);
    if (isSplChar) {
        var no_spl_char = yourInput.replace(/[0123456789`~!@#$%^&*()_|+\-=?;:'",.<>\{\}\[\]\\\/]/gi, '');
        $(this).val(no_spl_char);
    }
});


$('.alfa_num').on("keyup change", function() {
    var yourInput = $(this).val();
    re = /[`~!@#$%^&*()_|+\-=?;:'",<>\{\}\[\]\\\/]/gi;
    var isSplChar = re.test(yourInput);
    if (isSplChar) {
        var no_spl_char = yourInput.replace(/[`~!@#$%^&*()_|+\-=?;:'",<>\{\}\[\]\\\/]/gi, '');
        $(this).val(no_spl_char);
    }
});
$('.adress').on("keyup change", function() {
    var yourInput = $(this).val();
    re = /[`~!@#$%^&*()_|+\=?;:'"<>\{\}\[\]\\]/gi;
    var isSplChar = re.test(yourInput);
    if (isSplChar) {
        var no_spl_char = yourInput.replace(/[`~!@#$%^&*()_|+\=?;:'"<>\{\}\[\]\\]/gi, '');
        $(this).val(no_spl_char);
    }
});

function checkMobile(value) {
    var NumberRegex = /^[0-9]*$/;
    if (value.length < 10 || value.length > 10) {
        if (NumberRegex.test(value)) {
            swal("Oops!!", "Invalid Mobile Number.", "error");
            $(".mobileNum").val('');
        }
    }
}


$('.numOnly').on("keyup change", function() {
    var yourInput = $(this).val();
    re = /[0123456789]/gi;
    var isSplChar = re.test(yourInput);
    if (!isSplChar || isNaN(yourInput)) {
        swal("Oops!!", "Invalid  Number.", "error");
        $(this).val("");
    }
});

$(document).ready(function() {
if ($.cookie('pop') == null) {
          $('#internshipguideline').modal('show');
         $.cookie('pop', '1');
     }
});




var closeButtonClicked = false;

$('.close').on('click', function() {
    closeButtonClicked = true;
});
$('.guidelineclose').on('click', function() {
    closeButtonClicked = true;
});


$('#internshipguideline').on('hide.bs.modal', function(e) {
    debugger;
    if (!closeButtonClicked) {
        e.preventDefault();
        e.stopPropagation();
        return false;
    }
    closeButtonClicked = false;

});




// $(document).ready(function() {
//     debugger;
//      if ($.cookie('pop') == null) {
//          $('#internshipguideline').modal('show');
//          $.cookie('pop', '1');
//      }
//  });



$('.close').click(function() {
    $('#internshipguideline').modal('hide');
});
$('.internshipguideline').click(function() {
    $('#internshipguideline').modal('hide');
});
</script>
<script>
//   $( function() {
//     var dateFormat = "yy-mm-dd",
//       from = $( "#dob" )
//         .datepicker({

//             yearRange: '1990:2013',
//           maxDate:-80,
//           defaultDate: "-1w",
//           changeMonth: true,
// 		  changeYear: true,
//           numberOfMonths: 1
//         })





//     function getDate( element ) {
//       var date;
//       try {
//         date = $.datepicker.parseDate( dateFormat, element.value );
//       } catch( error ) {
//         date = null;
//       }

//       return date;
//     }
//   } );


//$("#dob").datepicker({
//    autoclose: true,
//    dateFormat: "yy-mm-dd",
//    yearRange: '1998:2010',
//    changeMonth: true,
//    changeYear: true,
//    numberOfMonths: 1,
//    maxDate: "-12y",

//});

function checkPostalCode(value) {
	var NumberRegex = /^[0-9]*$/;
	if (value.length < 6 || value.length > 6) {
		if (NumberRegex.test(value)) {
            swal("Invalid Pin Code.", "", "warning");
            $("#pincode").val('');
		}
	}
}

   $("#dob").attr("placeholder", "yyyy-mm-dd").datepicker({
    dateFormat: "yy-mm-dd", 
   
    maxDate: "-18y",
    changeMonth: true,
    changeYear: true,
    numberOfMonths: 1,

        }).on("change", function(e) {
            debugger;
    var curDate = $(this).datepicker("getDate");
    var maxDate = new Date();
   
     maxDate.setFullYear(maxDate.getFullYear() -  18);
    maxDate.setDate(maxDate.getDate() + 1); // add one day
    maxDate.setHours(0, 0, 0, 0);           // clear time portion for correct results
    if (curDate > maxDate) {
         swal("Invalid date", "", "warning");
        $(this).datepicker("setDate", maxDate);
    }
	});



var has_error={{$errors->count() > 0 ? 'true' : 'false'}}
if (has_error) {
    debugger;
    swal({
        title: 'Errors',
        type: 'error',
        html: $("#controlererror").html(),
        showClosebutton: true,

    })
}
</script>



@endpush