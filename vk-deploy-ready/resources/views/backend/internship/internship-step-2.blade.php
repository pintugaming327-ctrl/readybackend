@extends('backend.internship.internship-dashboard')
@push('after-styles')
<style>
/* .text3d {
    text-shadow: 2px 8px 6px rgba(0, 0, 0, 0.2), 0px -5px 35px rgba(255, 255, 255, 0.3);
} */

</style>
@endpush

@section('content')



<div class="container-fluid" id="grad1" style="margin-top:calc(var(--header-height))">
    <div class="row justify-content-center mt-0">
        <div class="col-11 col-sm-6 col-md-12 col-lg-12 text-center p-0 mt-3 mb-2 maindiv">
            <div class="card px-0 pt-4 pb-0 mt-3 mb-3">
                <h2 style="text-align:center">
                    <strong class="fs-4">Application for Digital India Internship (Summer 2022)</strong>                
                </h2>
                </h2>
                <p>Fill all form field to go to next step</p>
                <div class="row">
                    <div class="col-md-12 mx-0">
                        <form id="msform" method="POST" action="{{ route('alldetailsstep2') }}"
                            enctype="multipart/form-data">
                            @csrf

                            <div class="container-fluid p-0">


                                @if (count($errors) > 0){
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
                             

                            <div class="container mt-2 d-flex justify-content-between flex-nowrap form-step-buttons">
                                <a href="{{ route('internship.dashboard') }}" class="d-inline flex-grow-1" style="padding-left: 13%;">
                                        <button class="btn btn-primary btn-floating float-start" type="button">
                                            1
                                        </button>
                                    <hr class="px-2">
                                </a>
                                <a <?php if($academic>=1){ ?>href="{{  route('internship.step2') }}" <?php }else{ ?> href=""<?php } ?> class="d-inline-flex justify-content-center flex-grow-1">
                                    <hr class="px-2 flex-grow-1">
                                    <button class="btn btn-primary btn-floating float-start" type="button">
                                        2
                                    </button>    
                                    <hr class="px-2 flex-grow-1 text-muted">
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
                                    <label class="text-muted" style="padding-left: 4vw;">Personal Details</label>
                                </div>
                                <div class="d-inline-flex justify-content-center flex-grow-1">
                                    <label class="text-dark" style="padding-left: 3vw;">Academic Details</label>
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
                                    <div class="card">
                                        <div class="card-header">

                                            <h2 class="fs-title text3d">Academic Details</h2>
                                        </div>

                                        <div class="card-body">
                                            <?php  
             $userid= base64_encode(auth('internship_users')->user()->id);
             $academydetails = DB::table('internship_academic_details')->where('user_id',base64_decode($userid))->get();
             
             $internshiprefrences = DB::table('internship_refrences')->where('user_id',base64_decode($userid))->get();
             if($internshiprefrences->count()>0){
$ref_name1=$internshiprefrences[0]->ref_name;
$ref_email1=$internshiprefrences[0]->ref_email;
$ref_mobile1=$internshiprefrences[0]->ref_mobile;
$ref_designation1=$internshiprefrences[0]->ref_designation;
$ref_name2=$internshiprefrences[1]->ref_name;
$ref_email2=$internshiprefrences[1]->ref_email;
$ref_mobile2=$internshiprefrences[1]->ref_mobile;
$ref_designation2=$internshiprefrences[1]->ref_designation;
             }else{
                $ref_name1="";
                $ref_email1="";
                $ref_mobile1="";
                $ref_designation1="";
                $ref_name2="";
                $ref_email2="";
                $ref_mobile2="";
                $ref_designation2="";

             }


              
                ?>

                                            @foreach ($academydetails as $academicval)
                                            @endforeach


                                            <?php 
                  
          if($academydetails->count()==0){
              $academicval = (object)array();
              $academicval->edu_pattern =0;
          }
        
              
                  ?>

                                            <div class="row text-start mt-2">

                                                <input type="hidden" id="userid" name="userid"
                                                    value="{{base64_encode(auth('internship_users')->user()->id)}}" />
                                                <div class="col-12 col-lg-3 form-group offset-lg-2">
                                                    <input type="radio" name="academic" value="1" id="edupattern"
                                                        class="edupattern"
                                                        {{ $academicval->edu_pattern == '1' ? 'checked' : '' }}>
                                                    BE/BTech 
                                                </div>
                                                <div class="col-12 col-lg-3 form-group">
                                                    <input type="radio" id="edupattern" class="edupattern"
                                                        name="academic" value="2"
                                                        {{ $academicval->edu_pattern == '2' ? 'checked' : '' }}>
                                                    BE/BTech(lateral) 
                                                </div>
                                                <div class="col-12 col-lg-3 form-group">
                                                    <input type="radio" id="edupattern" class="edupattern"
                                                        name="academic" value="3"
                                                        {{ $academicval->edu_pattern == '3' ? 'checked' : '' }}>
                                                    Dual Degree 
                                                </div>


                                            </div>
                                            <div class="row text-start">


                                                <div class="col-12 col-lg-3 form-group offset-lg-2">
                                                    <input type="radio" id="edupattern" class="edupattern"
                                                        name="academic" value="4"
                                                        {{ $academicval->edu_pattern == '4' ? 'checked' : '' }}>
                                                    ME/MTech 
                                                </div>
                                                <div class="col-12 col-lg-3 form-group">
                                                    <input type="radio" id="edupattern" class="edupattern"
                                                        name="academic" value="5"
                                                        {{ $academicval->edu_pattern == '5' ? 'checked' : '' }}>
                                                    MCA 
                                                </div>
                                                <div class="col-12 col-lg-3 form-group">
                                                    <input type="radio" id="edupattern" class="edupattern"
                                                        name="academic" value="6"
                                                        {{ $academicval->edu_pattern == '6' ? 'checked' : '' }}>
                                                    DOEACC"B" 
                                                </div>


                                            </div>


                                            <div class="row text-start">


                                                <div class="col-12 col-lg-3 form-group offset-lg-2">
                                                    <input type="radio" id="edupattern" class="edupattern"
                                                        name="academic" value="7"
                                                        {{ $academicval->edu_pattern == '7' ? 'checked' : '' }}>
                                                    M.Sc (Electronics)/ M.Sc(CS)/M.Sc(IT) 
                                                </div>
                                                <!-- <div class="col-12 col-lg-4 form-group">
                                                      <input type="radio" id="edupattern" class="edupattern" name="academic" value="8">
                                                      <span>LLB </span> 
                                        </div>
                                          <div class="col-12 col-lg-4 form-group">
                                                      <input type="radio" id="edupattern" class="edupattern" name="academic" value="9">
                                                      <span>Integrated BA +LLB </span> 
                                      </div> -->


                                            </div>





                                            <!-- <div class="row">
                                      <div class="col-12 col-lg-4 form-group">
                                                      <input type="radio" id="edupattern" class="edupattern" name="academic" value="10">
                                                      <span>BDes </span> 
                                      </div>
                                          <div class="col-12 col-lg-4 form-group">
                                                      <input type="radio" id="edupattern" class="edupattern" name="academic" value="11">
                                                      <span>MDes </span> 
                                      </div>      
                                      </div> -->
                                        </div>
                                        <hr class="mt-4">
                                        <div class="card-body pt-0">
                                            <div class="row" id="current_yeardiv">
                                                <div id="current_year d-none" class="col-12 col-lg-3 form-group"
                                                    style="display:none">
                                                    {{-- <select class="form-control  inpt form-select" name="" id=""
                                                        required>
                                                        <option value="1" selected> --}}
                                                            {{-- Current Pursuing Year --}}
                                                        {{-- </option>
                                                    </select> --}}
                                                </div>
                                                <div class="col-12 col-lg-9 form-group mt-4" id="currentpuryear"> </div>
                                            </div>
<br/>

                                            <div id="edudetails" style="overflow-x:scroll;display:none">
                                            <div style="background:#f0eded;display:inline;padding-top:25">
                                                <div class="row" style="flex-wrap:unset !important">
                                                    <div class="col-12 col-lg-1 col-md-1 col-sm-1 form-group">
                                                        <div id="" class="">Year</div>
                                                    </div>
                                                    <div class="col-12 col-lg-2 col-md-2 col-sm-2  form-group">
                                                        <div id="" class="">Degree</div>
                                                    </div>
                                                    <div class="col-12 col-lg-2 col-md-2 col-sm-2  form-group">
                                                        <div id="" class="">Stream</div>
                                                    </div>
                                                    <div class="col-12 col-lg-3 col-md-3 col-sm-3 form-group">
                                                        <div id="" class="">Name of The Board/Institute/University</div>
                                                    </div>
                                                    <div class="col-12 col-lg-1 col-md-1 col-sm-1  form-group">
                                                        <div id="" class="">Year of passing </div>
                                                    </div>
                                                    <div class="col-12 col-lg-1 col-md-1 col-sm-1 form-group">
                                                        <div id="" class="">Marks category</div>
                                                    </div>
                                                    <div class="col-12 col-lg-1  col-md-1 col-sm-1form-group">
                                                        <div id="" class="">Percentage/CGPA</div>
                                                    </div>
                                                    <div class="col-12 col-lg-3  col-md-3 col-sm-3 form-group">
                                                        <div id="" class="">Upload Certificate <span class="text-danger" style="font-size:smaller">(pdf-max size 250 KB)</span></div>
                                                    </div>
                                                    <div class="col-12 col-lg-3 col-md-3 col-sm-3  form-group" >
                                                        <div id="uploadcgpa" class="">Upload CGPA Formula<span class="text-danger" style="font-size:smaller">(pdf-max size 250 KB)</span></div>
                                                    </div>
                                                </div>
                                                </div>
                                                <br/>
                                            </div>




                                        </div>
                                    </div>

                                    <br />

                                    <div class="card">
                                        <div class="card-header">

                                            <h2 class="fs-title text3d">Current University Details</h2>

                                        </div>
                                        <div class="card-body pb-0">
                                            <div class="row mt-2 mb-4">
                                                <div class="col-12 col-lg-4 form-group">
                                                    <input class="" type="radio" name="techdetails" value="1"
                                                        {{ auth('internship_users')->user()->institute_category == '1' ? 'checked' : '' }}>
                                                    <span>Institute of National Importance </span>
                                                </div>
                                                <div class="col-12 col-lg-4 form-group">
                                                    <input type="radio" name="techdetails" value="2"
                                                        {{ auth('internship_users')->user()->institute_category == '2' ? 'checked' : '' }}>
                                                    <span>Central/State Universities </span>
                                                </div>
                                                <div class="col-12 col-lg-4 form-group">
                                                    <input type="radio" name="techdetails" value="3"
                                                        {{ auth('internship_users')->user()->institute_category == '3' ? 'checked' : '' }}>
                                                    <span>Private Universities </span>
                                                </div>
                                            </div>
                                            <div class="row my-4" style="margin-top: 5% !important;">
                                                <div class="col-12 col-lg-3 form-group">
                                                    {{-- <div id="institutenamediv" class="institutennamediv text-start">Name Of the
                                                        Institute/University</div> --}}
                                                    <div class="form-outline">
                                                        <input type="text" id="institutename" name="institutename" class="form-control inpt
                                                                                    instname" placeholder="" value="{{auth('internship_users')->user()->institute_name}}"
                                                                                    maxlength="255" required />
                                                                                <label class="form-label" for="institutename">Name Of the Institute/University</label>

                                                    </div>
                                                </div>
                                                <div class="col-12 col-lg-3 form-group">
                                                    {{-- <div id="instituteaddressdiv" class="instituteaddressdiv text-start">Institute
                                                        Address</div> --}}
                                                    <div class="form-outline">
                                                        <input type="text" id="instituteaddress" name="instituteaddress"
                                                            class="form-control inpt
                                                                                    address" maxlength="255" placeholder="" value="{{auth('internship_users')->user()->institute_adress}}"
                                                            required />
                                                            <label class="form-label" for="instituteaddress">Institute Address</label>
                                                            
                                                    </div>
                                                </div>
                                                <div class="col-12 col-lg-3 form-group">
                                                    {{-- <div id="instteldiv" class="instteldiv text-start">Institute
                                                        Telephone(Including STD Code)</div> --}}
                                                    <div class="form-outline">
                                                        <input type="text" id="insttel" name="insttel" class="form-control inpt numOnly
                                                                                    " placeholder="Telephone" value="{{auth('internship_users')->user()->institue_telephone}}"
                                                            onchange="telephoneCheck(this.value)"  maxlength="12" minlength="7"
                                                             />
                                                            <label class="form-label" for="insttel">Institute Telephone(Including STD Code)</label>
                                                    </div>
                                                </div>
                                            {{-- </div> --}}

                                            {{-- <div class="row"> --}}
                                                <div class="col-12 col-lg-3 form-group">
                                                    {{-- <div id="instemaildiv" class="instemaildiv text-start">Institute E-Mail ID
                                                    </div> --}}
                                                    <div class="form-outline">
                                                        <input type="text" id="instemail" name="instemail" class="form-control inpt
                                                                                    emailvalid" placeholder="" value="{{auth('internship_users')->user()->institute_email}}"
                                                            required />
                                                            <label class="form-label" for="instemail">Institute E-Mail ID</label>
                                                    </div>
                                                </div>

                                            </div>
                                        </div>
                                    </div>

                                    <br />
                                    <div class="card">
                                        <div class="card-header">

                                            <h2 class="fs-title text3d">Reference Details</h2>
                                        </div>

                                        <div class="card-body">



                                            <div class="row mb-3">
                                                <div class="col-12">
                                                    <h5 class="fs-title text-start fs-5">Reference 1</h5>
                                                </div>
                                                <div class="col-12 col-lg-3 form-group">
                                                    {{-- <div id="ref1namediv" class="ref1namediv text-start">Name</div> --}}
                                                    <div class="form-outline">
                                                        <input class="form-control inpt txt_box" type="text" id="ref1name" name="refname[]"  placeholder="Name" value="{{$ref_name1}}"  required />
                                                                <label class="form-label" for="ref1name">Name</label>
                                                        </div>
                                                </div>
                                                <div class="col-12 col-lg-3 form-group">
                                                    {{-- <div id="ref1desigdiv" class="ref1desigdiv text-start">Designation</div> --}}
                                                    <div class="form-outline">
                                                        <input type="text" id="ref1desig" name="refdesig[]" class="form-control inpt designation"  placeholder="Designation" value="{{$ref_designation1}}" required />
                                                        <label class="form-label" for="ref1desig">Designation</label>
                                                    </div>
                                                </div>
                                                <div class="col-12 col-lg-3 form-group">
                                                    {{-- <div id="ref1mobdiv" class="ref1mobdiv text-start">Contact Mobile Number</div> --}}
                                                    <div class="form-outline">
                                                        <input type="text" id="ref1mob"  name="refmob[]" class="form-control inpt checkMobileref1
                                                                                    numOnly" placeholder="Enter Mobile*" onchange="checkMobileref1(this.value);checkrefmobile('ref1mob')" minlength="10"
                                                            maxlength="10" value="{{$ref_mobile1}}" required />
                                                            <label class="form-label" for="ref1mob">Contact Number</label>
                                                    </div>
                                                </div>
                                                <div class="col-12 col-lg-3 form-group">
                                                    {{-- <div id="ref1emaildiv" class="ref1emaildiv text-start">E-Mail for Communication
                                                    </div> --}}
                                                    <div class="form-outline">
                                                        <input type="text" id="ref1email" name="refemail[]" class="form-control inpt
                                                                                    emailvalid" onchange="checkrefemail('ref1email')" placeholder="Enter Email*" value="{{$ref_email1}}" required />
                                                                                    <label class="form-label" for="ref1email">E-Mail</label>
                                                    </div>
                                                </div>
                                            </div>


                                            <div class="row mt-4">
                                                <div class="col-12">
                                                    <h5 class="fs-title text-start fs-5">Reference 2</h5>
                                                </div>
                                                <div class="col-12 col-lg-3 form-group">
                                                    {{-- <div id="ref2namediv" class="ref2namediv text-start">Name</div> --}}
                                                    <div class="form-outline">
                                                        <input type="text" id="ref2name" name="refname[]" class="form-control inpt
                                                                                    txt_box" placeholder="Enter Name*" value="{{$ref_name2}}"  required />
                                                                                    <label class="form-label" for="ref2name">Name</label>
                                                    </div>
                                                </div>
                                                <div class="col-12 col-lg-3 form-group">
                                                    {{-- <div id="ref2desigdiv" class="ref2desigdiv text-start">Designation</div> --}}
                                                    <div class="form-outline">
                                                        <input type="text" id="ref2desig" name="refdesig[]" class="form-control inpt
                                                                                    designation" placeholder="Enter Designation*" value="{{$ref_designation2}}" required />
                                                                                    <label class="form-label" for="ref2desig">Designation</label>
                                                                                </div>
                                                </div>
                                                <div class="col-12 col-lg-3 form-group">
                                                    {{-- <div id="ref2mobdiv" class="ref2mobdiv text-start">Contact Mobile Number</div> --}}
                                                    <div class="form-outline">
                                                        <input type="text" id="ref2mob" name="refmob[]" class="form-control inpt checkMobileref2
                                                                                    numOnly"   placeholder="Enter Mobile*" value="{{$ref_mobile2}}"
                                                            onchange="checkMobileref2(this.value);checkrefmobile('ref2mob')" minlength="10" maxlength="10"
                                                            required />
                                                            <label class="form-label" for="ref2mob">Contact Number</label>
                                                    </div>
                                                </div>
                                                <div class="col-12 col-lg-3 form-group">
                                                    {{-- <div id="ref2emaildiv" class="ref2emaildiv text-start">E-Mail for Communication
                                                    </div> --}}
                                                    <div class="form-outline">
                                                        <input type="text" id="ref2email" name="refemail[]" class="form-control inpt
                                                                                    emailvalid" onchange="checkrefemail('ref2email')" placeholder="Enter Email*" value="{{$ref_email2}}" required />
                                                                                    <label class="form-label" for="ref2email">E-Mail</label>
                                                                                </div>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                                <div class="row">

                                    <div class="col-md-6 text-left">

                                        <a href="{{ route('internship.dashboard') }}"
                                            class="btn btn-danger pull-right">Previous</a>

                                    </div>

                                    <div class="col-md-6 text-right">

                                        <button type="submit" class="btn btn-primary" id="step2">Save & Continue</button>

                                    </div>

                                </div>

                                <div class="modal fade bd-example-modal-lg" id="viewpdf" tabindex="-1" role="dialog"
                                    aria-labelledby="exampleModalLabel" aria-hidden="true">
                                    <div class="modal-dialog modal-lg" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="exampleModalLabel">View Attachment</h5>
                                                <button type="button" class="close" data-dismiss="modal"
                                                    aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                            </div>
                                            <div class="modal-body">
                                                <iframe id="iframecode" width="100%" height="450">
                                                    <p>Your browser does not support iframes.</p>
                                                </iframe>
                                            </div>

                                        </div>
                                    </div>
                                </div>

                                @endsection

                                @push('custom-scripts')
                                <script>
                                $(document).ready(function() {

                                    $("#step2").click(function(e) {

                                        debugger;
                                        var edupattern = $("input[name='academic']:checked").val();
                                        if (!$("input[name='academic']:checked").val()) {
                                            swal("Please Select Education Pattern ", "", "warning");
                                            return false;
                                        }
                                        if (edupattern == 1 || edupattern == 2 || edupattern == 3 ||
                                            edupattern == 4 || edupattern == 5 || edupattern == 6 ||
                                            edupattern == 7) {
                                            if ($("#nameofinst0").val() == "") {
                                                swal("Enter High School Name", "", "warning");
                                                return false;
                                            }
                                            if ($("#passyear0").val() == "") {
                                                swal("Please select Paasing Year of High School", "",
                                                    "warning");
                                                return false;
                                            }
                                            if ($("#cgpa0").val() == "") {
                                                swal("Please select Obtained Marks Category ", "",
                                                    "warning");
                                                return false;
                                            }

                                            if ($("#marks0").val() == "") {
                                                swal("Enter High School Marks ", "", "warning");
                                                return false;
                                            }
                                            if ($("#certpdf0").val() == "") {
                                                swal("Please upload High School Certificate", "",
                                                    "warning");

                                                return false;
                                            }
                                        }



                                        if (edupattern == 1 || edupattern == 3 || edupattern == 4 ||
                                            edupattern == 5 || edupattern == 6 || edupattern == 7) {
                                            if ($("#nameofinst1").val() == "") {
                                                swal("Enter Senior Secondary (Xll) School Name", "",
                                                    "warning");
                                                return false;
                                            }
                                            if ($("#passyear1").val() == "") {
                                                swal("Please select Paasing Year of Senior Secondary (Xll)",
                                                    "", "warning");
                                                return false;
                                            }
                                            if ($("#cgpa1").val() == "") {
                                                swal("Please select Obtained Marks Category ", "",
                                                    "warning");
                                                return false;
                                            }

                                            if ($("#marks1").val() == "") {
                                                swal("Enter Senior Secondary (Xll) Marks ", "",
                                                    "warning");
                                                return false;
                                            }
                                            if ($("#certpdf1").val() == "") {
                                                swal("Please upload Senior Secondary (Xll) Certificate",
                                                    "", "warning");

                                                return false;
                                            }
                                        }


                                        if (edupattern == 1) {
                                            if ($("#nameofinst9").val() == "") {
                                                swal("Enter BE/B.Tech Institute Name", "", "warning");
                                                return false;
                                            }
                                            if ($("#passyear9").val() == "") {
                                                swal("Please select Paasing Year of BE/B.Tech(1st Year)",
                                                    "", "warning");
                                                return false;
                                            }
                                            if ($("#cgpa9").val() == "") {
                                                swal("Please select Obtained Marks Category ", "",
                                                    "warning");
                                                return false;
                                            }

                                            if ($("#marks9").val() == "") {
                                                swal("Enter BE/B.Tech(1st Year) Marks ", "", "warning");
                                                return false;
                                            }
                                            if ($("#certpdf9").val() == "") {
                                                swal("Please upload BE/B.Tech(1st Year) Certificate",
                                                    "", "warning");

                                                return false;
                                            }
                                        }

                                        if (edupattern == 1 || edupattern == 2) {
                                            if ($("#nameofinst10").val() == "") {
                                                swal("Enter BE/B.Tech Institute Name", "", "warning");
                                                return false;
                                            }
                                            if ($("#passyear10").val() == "") {
                                                swal("Please select Paasing Year of BE/B.Tech(2nd Year)",
                                                    "", "warning");
                                                return false;
                                            }
                                            if ($("#cgpa10").val() == "") {
                                                swal("Please select Obtained Marks Category ", "",
                                                    "warning");
                                                return false;
                                            }

                                            if ($("#marks10").val() == "") {
                                                swal("Enter BE/B.Tech(2nd Year) Marks ", "", "warning");
                                                return false;
                                            }
                                            if ($("#certpdf10").val() == "") {
                                                swal("Please upload BE/B.Tech(2nd Year) Certificate",
                                                    "", "warning");

                                                return false;
                                            }
                                        }

                                        if (edupattern == 3) {
                                            if ($("#nameofinst12").val() == "") {
                                                swal("Enter  Institute Name", "", "warning");
                                                return false;
                                            }
                                            if ($("#passyear12").val() == "") {
                                                swal("Please select Paasing Year of 1st Year", "",
                                                    "warning");
                                                return false;
                                            }
                                            if ($("#cgpa12").val() == "") {
                                                swal("Please select Obtained Marks 1st Year ", "",
                                                    "warning");
                                                return false;
                                            }

                                            if ($("#marks12").val() == "") {
                                                swal("Enter 1st Year Marks ", "", "warning");
                                                return false;
                                            }
                                            if ($("#certpdf12").val() == "") {
                                                swal("Please upload 1st Year Certificate", "",
                                                    "warning");

                                                return false;
                                            }
                                            if ($("#nameofinst13").val() == "") {
                                                swal("Enter Institute Name", "", "warning");
                                                return false;
                                            }
                                            if ($("#passyear13").val() == "") {
                                                swal("Please select Paasing Year of 2nd Year", "",
                                                    "warning");
                                                return false;
                                            }
                                            if ($("#cgpa13").val() == "") {
                                                swal("Please select Obtained Marks Category ", "",
                                                    "warning");
                                                return false;
                                            }

                                            if ($("#marks13").val() == "") {
                                                swal("Enter 2nd Year Marks ", "", "warning");
                                                return false;
                                            }
                                            if ($("#certpdf13").val() == "") {
                                                swal("Please upload 2nd year Certificate", "",
                                                    "warning");

                                                return false;
                                            }
                                            if ($("#nameofinst14").val() == "") {
                                                swal("Enter  Institute Name", "", "warning");
                                                return false;
                                            }
                                            if ($("#passyear14").val() == "") {
                                                swal("Please select Paasing Year of 3rd year", "",
                                                    "warning");
                                                return false;
                                            }
                                            if ($("#cgpa14").val() == "") {
                                                swal("Please select Obtained Marks Category ", "",
                                                    "warning");
                                                return false;
                                            }

                                            if ($("#marks14").val() == "") {
                                                swal("Enter 3rd year Marks ", "", "warning");
                                                return false;
                                            }
                                            if ($("#certpdf14").val() == "") {
                                                swal("Please upload 3rd year Certificate", "",
                                                    "warning");

                                                return false;
                                            }
                                        }


                                        if (edupattern == 4 || edupattern == 5) {
                                            if ($("#nameofinst2").val() == "") {
                                                swal("Enter BE/B.Tech Institute Name", "", "warning");
                                                return false;
                                            }
                                            if ($("#passyear2").val() == "") {
                                                swal("Please select Paasing Year of BE/B.Tech", "",
                                                    "warning");
                                                return false;
                                            }
                                            if ($("#cgpa2").val() == "") {
                                                swal("Please select Obtained Marks Category ", "",
                                                    "warning");
                                                return false;
                                            }

                                            if ($("#marks2").val() == "") {
                                                swal("Enter BE/B.Tech Marks ", "", "warning");
                                                return false;
                                            }
                                            if ($("#certpdf2").val() == "") {
                                                swal("Please upload BE/B.Tech Certificate", "",
                                                    "warning");

                                                return false;
                                            }
                                        }


                                        if (edupattern == 5 || edupattern == 6 || edupattern == 7) {
                                            if ($("#nameofinst4").val() == "") {
                                                swal("Enter graduation Institute Name", "", "warning");
                                                return false;
                                            }
                                            if ($("#passyear4").val() == "") {
                                                swal("Please select Paasing Year of graduation", "",
                                                    "warning");
                                                return false;
                                            }
                                            if ($("#cgpa4").val() == "") {
                                                swal("Please select Obtained Marks Category ", "",
                                                    "warning");
                                                return false;
                                            }

                                            if ($("#marks4").val() == "") {
                                                swal("Enter graduation Marks ", "", "warning");
                                                return false;
                                            }
                                            if ($("#certpdf4").val() == "") {
                                                swal("Please upload graduation Certificate", "",
                                                    "warning");

                                                return false;
                                            }
                                        }


                                        if (edupattern == 5) {
                                            if ($("#nameofinst8").val() == "") {
                                                swal("Enter Mca Institute Name", "", "warning");
                                                return false;
                                            }
                                            if ($("#passyear8").val() == "") {
                                                swal("Please select Paasing Year of Mca", "",
                                                "warning");
                                                return false;
                                            }
                                            if ($("#cgpa8").val() == "") {
                                                swal("Please select Obtained Marks Category ", "",
                                                    "warning");
                                                return false;
                                            }

                                            if ($("#marks8").val() == "") {
                                                swal("Enter Mca Marks ", "", "warning");
                                                return false;
                                            }
                                            if ($("#certpdf48").val() == "") {
                                                swal("Please upload Mca Certificate", "", "warning");

                                                return false;
                                            }
                                        }



                                        if ($("#sponsringinstitutefile").val() == "") {
                                            swal("Please Upload Sponsring Institute File", "",
                                                "warning");

                                            return false;
                                        }


                                        if (!$("input[name='techdetails']:checked").val()) {
                                            swal("Please Select institute Category", "", "warning");

                                            return false;
                                        }



                                        if ($("#institutename").val() == "") {
                                            swal("Name Of the Institute/University", "", "warning");

                                            return false;
                                        }

                                        if ($("#instituteaddress").val() == "") {
                                            swal("institute Address", "", "warning");

                                            return false;
                                        }

                                     

                                        if ($("#instemail").val() == "") {
                                            swal("Institute E-Mail ID", "", "warning");

                                            return false;
                                        }


                                        if ($("#ref1name").val() == "") {
                                            swal("Enter First Reference Name", "", "warning");

                                            return false;
                                        }
                                        if ($("#ref1desig").val() == "") {
                                            swal("Enter First Reference Designation", "", "warning");

                                            return false;
                                        }
                                        if ($("#ref1mob").val() == "") {
                                            swal("Enter First Reference Mobile", "", "warning");

                                            return false;
                                        }
                                        if ($("#ref1email").val() == "") {
                                            swal("Enter First Reference Mobile", "", "warning");

                                            return false;
                                        }
                                        if ($("#ref2name").val() == "") {
                                            swal("Enter Second Reference Name", "", "warning");

                                            return false;
                                        }
                                        if ($("#ref2desig").val() == "") {
                                            swal("Enter Second Reference Designation", "", "warning");

                                            return false;
                                        }
                                        if ($("#ref2mob").val() == "") {
                                            swal("Enter Second Reference Mobile", "", "warning");

                                            return false;
                                        }
                                        if ($("#ref2email").val() == "") {
                                            swal("Enter Second Reference Mobile", "", "warning");

                                            return false;
                                        }




                                      


                                        for(i=0;i<=20;i++){
                                            
                                        if ($("#cgpa"+i).val() =="2") {

                                            if ($("#filecgpa"+i).val() == "") {
                                            swal("Please Upload Cgpa to Percentage convrsion formula", "",
                                                "warning");

                                            return false;
                                        }
                                        }

                                    }   






                                    });
                                });
                                </script>
                                <script>
                                Filevalidationpdf = (name) => {
                                    debugger;
                                    var fileUpload = document.getElementById(name);
                                    var files = fileUpload.files;
                                    for (var i = 0; i < files.length; i++) {
                                        console.log("Filename: " + files[i].name);
                                        console.log("Type: " + files[i].type);
                                        console.log("Size: " + files[i].size + " bytes");
                                        var x = files[i].type;

                                        if (x == "application/pdf") {

                                        } else {

                                            swal("Sorry!", "Pelese select  pdf file.", "error");
                                            document.getElementById(name).value = '';
                                            return false;
                                        }

                                    }
                                    if (typeof(fileUpload.files) != "undefined") {
                                        var size = parseFloat(fileUpload.files[0].size / 1024).toFixed(2);

                                    }
                                    if (size > 250) {
                                        swal("Sorry!", "File too Big, please select a file less than 250 KB.",
                                            "error");

                                        document.getElementById(name).value = '';
                                        return false;
                                    }
                                }
                                </script>
                                <script>
                                $(document).ready(function() {
                                    // debugger;
                                    // $('.edupattern').trigger('click');
                                    var js_variable = <?php echo json_encode($academydetails); ?>;
                               
                                    $(".jquerydiv").remove();
                                    $(".current_yearval").remove();
                                    var edupattern = $('input[name="academic"]:checked').val();
                                       if(edupattern!=undefined){
   
                                    $('#edudetails').css("display", "block");
                                    $('#current_year').css("display", "block");
                                    if (edupattern == 1) {
                                        var e_pattern = [0,1, 9, 10];
                                        var current_year =
                                            `<div class="col-12 col-lg-4 form-group current_yearval">
                                                <label class="form-label float-start" style="margin-left: 0px;">Current Pursuing Year:-</label>
                                                <select class="form-control inpt form-select" name="current_year" id="current_year" selected>
                                                    <option value="3rd Year">3rd Year</option>
                                                </select>
                                            </div>`;


                                    }
                                    if (edupattern == 2) {
                                        var e_pattern = [0, 3,10];
                                        var current_year =
                                            `<div class="col-12 col-lg-4 form-group current_yearval">
                                                <label class="form-label float-start" style="margin-left: 0px;">Current Pursuing Year:-</label>
                                                <select class="form-control inpt form-select" name="current_year" id="current_year" selected>
                                                    <option value="3rd Year">3rd Year</option>
                                                </select>
                                            </div>`;

                                    }
                                    if (edupattern == 3) {
                                        var e_pattern = [0, 1, 12,13,14];
                                        var current_year =
                                            `<div class="col-12 col-lg-4 form-group current_yearval">
                                                <label class="form-label float-start" style="margin-left: 0px;">Current Pursuing Year:-</label>
                                                <select class="form-control inpt form-select" name="current_year" id="current_year" selected><option value="4th Year">4th Year</option></select></div>`;
                                    }
                                    if (edupattern == 4) {
                                        var e_pattern = [0, 1, 2];
                                        var current_year =
                                            `<div class="col-12 col-lg-4 form-group current_yearval">
                                                <label class="form-label float-start" style="margin-left: 0px;">Current Pursuing Year:-</label>
                                                <select class="form-control inpt form-select" name="current_year" id="current_year" selected>
                                                    <option value="1st Year">1st Year</option>
                                                </select>
                                            </div>`;
                                    }
                                    if (edupattern == 5) {
                                        var e_pattern = [0, 1, 4, 8];
                                        var current_year =
                                            `<div class="col-12 col-lg-4 form-group current_yearval">
                                                <label class="form-label float-start" style="margin-left: 0px;">Current Pursuing Year:-</label>
                                                <select class="form-control inpt form-select" name="current_year" id="current_year" selected><option value="2nd Year">2nd Year</option></select></div>`;
                                    }
                                    if (edupattern == 6) {
                                        var e_pattern = [0, 1, 4];
                                        var current_year =
                                            `<div class="col-12 col-lg-4 form-group current_yearval" 
                                            style="display:none">
                                            <label class="form-label float-start" style="margin-left: 0px;">Current Pursuing Year:-</label>
                                            <select class="form-control inpt form-select" name="current_year" id="current_year" selected><option value="NA">NA</option></select></div>`;
                                    }
                                    if (edupattern == 7) {
                                        var e_pattern = [0, 1, 4];

                                        var current_year =
                                            `<div class="col-12 col-lg-4 form-group current_yearval">
                                                <label class="form-label float-start" style="margin-left: 0px;">Current Pursuing Year:-</label>
                                                <select class="form-control inpt form-select" name="current_year" id="current_year" selected>
                                                    <option value="1st Year">1st Year</option>
                                                </select>
                                            </div>`;

                                    }
                                    $(current_year).appendTo($("#currentpuryear"));
                                    for (var i = 0; i < e_pattern.length; i++) {
                                        if (typeof js_variable[i] === "undefined") {
                                            var instname = "";
                                            var cert_year = "NA";
                                            var degree = "";
                                            var stream = "NA";
                                            var passing_year = "";
                                            var marks_category = "1";
                                            var marks = "";
                                            var certificates = "";
                                            var cgpatopercent = "";
                                            var edu_pattern = "";
                                            var current_pursuing_year = "";
                                        } else {

                                            if (js_variable[i]['degree'] == e_pattern[i] + 1) {
                                                var instname = js_variable[i]['institute_name'];
                                                var cert_year = js_variable[i]['cert_year'];
                                                var degree = js_variable[i]['degree'];
                                                var stream = js_variable[i]['stream'];
                                                var passing_year = js_variable[i]['passing_year'];
                                                var marks_category = js_variable[i]['marks_category'];
                                                var marks = js_variable[i]['marks'];
                                                var certificates = js_variable[i]['certificates'];
                                                var cgpatopercent = js_variable[i]['cgpatopercent'];
                                                var edu_pattern = js_variable[i]['edu_pattern'];
                                                var current_pursuing_year = js_variable[i][
                                                    'current_pursuing_year'
                                                ];

                                              
                                            } else {
                                                var instname = "";
                                                var cert_year = "NA";
                                                var degree = "";
                                                var stream = "NA";
                                                var passing_year = "";
                                                var marks_category = "1";
                                                var marks = "";
                                                var certificates = "";
                                                var cgpatopercent = "";
                                                var edu_pattern = "";

                                                var current_pursuing_year = "";

                                            }

                                        }
                                        var tbody =
                                            '<div class="row jquerydiv" style="flex-wrap:unset !important"><div class="col-12 col-lg-1 col-md-1 col-sm-1 form-group my-1"><select class="form-control year' +
                                            e_pattern[i] + ' inpt form-select" name="year[]" id="year' +
                                            e_pattern[i] +
                                            '" required><option value="NA"  >NA</option></select></div><div class="col-12 col-lg-2 col-md-2 col-sm-2 form-group my-1"><select class="form-control degree' +
                                            e_pattern[i] + ' inpt form-select" name="degree[]" id="degree' +
                                            e_pattern[i] +
                                            '" required></select></div><div class="col-12 col-lg-2 col-md-2 col-sm-2 form-group my-1"><select class="form-control stream' +
                                            e_pattern[i] + ' inpt form-select" name="stream[]" id="stream' +
                                            e_pattern[i] +
                                            '" required><option value="NA">NA</option></select></div><div class="col-12 col-lg-3  col-md-3 col-sm-3 form-group my-1"><input type="text" id="nameofinst' +
                                            e_pattern[i] +
                                            '" name="nameofinst[]" class="form-control inpt nameofinst alfa_num" maxlength="255" placeholder="Enter Name" value="' +
                                            instname +
                                            '" required maxlength="255" /></div><div class="col-12 col-lg-1 col-md-1 col-sm-1 form-group my-1"><select class="form-control inpt form-select passyearcls passyear' +
                                            e_pattern[i] + '" name="passyear[]" id="passyear' + e_pattern[i] +
                                            '" required>@foreach( range( $latest_year, $earliest_year ) as $i ) {<option value="{{$i}}">{{$i}}</option>@endforeach</select></div><div class="col-12 col-lg-1  col-md-1 col-sm-1 form-group my-1"><select class="form-control cgpacheck cgpa' +
                                            e_pattern[i] + ' inpt form-select" name="cgpa[]" id="cgpa' +
                                            e_pattern[i] +
                                            '" required><option value="1">Percentage</option><option value="2">CGPA</option></select></div><div class="col-12 col-lg-1 col-md-1 col-sm-1 form-group my-1"><input type="text" id="marks' +
                                            e_pattern[i] +
                                            '" name="marks[]" class="form-control inpt marks marksnumOnly" maxlength="5" placeholder="Enter Marks" value="' +
                                            marks +
                                            '" required /></div><div class="col-12 col-lg-2 col-md-2 col-sm-2 form-group my-1"><input type="file" id="certpdf' +
                                            e_pattern[i] +
                                            '" name="certpdf'+e_pattern[i]+'" class="form-control inpt certpdf" placeholder="" value="" onChange="Filevalidationpdf(this.id)" required/></div><div style="display:none" id="viewcertpdf' +
                                            e_pattern[i] +
                                            '" class="col-12 col-lg-1 col-md-1 col-sm-1   form-group my-1"><a target="_blank" href="{{route('viewfile')}}?id='+btoa(certificates)+'">view</a></div><div class="col-12 col-lg-2 col-md-2 col-sm-2 form-group my-1"><input style="display:none" type="file" id="filecgpa' +
                                            e_pattern[i] +
                                            '" name="cgpafile'+e_pattern[i]+'" class="form-control inpt cgpafile" placeholder="" value="" onChange="Filevalidationpdf(this.id)" disabled /></div><div style="display:none" id="viewcgpapdf' +
                                            e_pattern[i] +
                                            '" class="col-12 col-lg-1 col-md-1 col-sm-1  viewcgpapdf form-group my-1"><a target="_blank" href="{{route('viewfile')}}?id='+btoa(cgpatopercent)+'">view</a></div></div>';



                                        $(tbody).appendTo($("#edudetails"));
                                        $("#year" + e_pattern[i]).val(cert_year).attr("selected", "selected");
                                        $("#degree" + e_pattern[i]).val(degree).attr("selected", "selected");
                                        $("#stream" + e_pattern[i]).val(stream).attr("selected", "selected");
                                        $("#passyear" + e_pattern[i]).val(passing_year).attr("selected",
                                            "selected");
                                        $("#cgpa" + e_pattern[i]).val(marks_category).attr("selected",
                                            "selected");
                                            if(certificates !=""){
												$("#viewcertpdf"+e_pattern[i]).css("display","Block");
										}
										
										if(cgpatopercent !=""){
												$("#viewcgpapdf"+e_pattern[i]).css("display","Block");
												 $("#filecgpa" + e_pattern[i]).prop('disabled',false);
												$("#filecgpa" + e_pattern[i]).css("display", "block");
										}

                                    }

                                    var tbody =
                                        `<div class="row jquerydiv my-4" style="flex-wrap:unset !important">
                                    {{--       <div class="col-12 col-lg-5 form-group">
                                                <input type="text" id="sponsringinstitute" name="sponsringinstitute" class="form-control inpt sponsringinstitute"  value="Recommendation of the Sponsoring Institute" required />
                                            </div> --}}
                                            <div class="col-12 col-lg-3 form-group">
                                                <label class="form-label float-start" for="sponsringinstitutefile">Recommendation of the Sponsoring Institute</label>
                                                <input type="file" id="sponsringinstitutefile" name="sponsringinstitutefile" class="form-control inpt sponsringinstitutefile" placeholder="" value="" onChange="Filevalidationpdf(this.id)"/>
                                            </div>
                                        </div>`;
                                        

                                    $(tbody).appendTo($("#edudetails"));
                                   
                                    $('#degree0').append(
                                        '<option id="sectotheroption"   value="{{$degree[0]->id}}">{{$degree[0]->name}}</option>'
                                        );
                                    $('#degree1').append(
                                        '<option id="sectotheroption"   value="{{$degree[1]->id}}">{{$degree[1]->name}}</option>'
                                        );
                                    $('#degree2').append(
                                        '<option id="sectotheroption"   value="{{$degree[2]->id}}">{{$degree[2]->name}}</option>'
                                        );
                                    $('#degree3').append(
                                        '<option id="sectotheroption"   value="{{$degree[3]->id}}">{{$degree[3]->name}}</option>'
                                        );
                                    $('#degree4').append(
                                        '<option id="sectotheroption"   value="{{$degree[4]->id}}">{{$degree[4]->name}}</option>'
                                        );
                                    $('#degree5').append(
                                        '<option id="sectotheroption"   value="{{$degree[5]->id}}">{{$degree[5]->name}}</option>'
                                        );
                                    $('#degree6').append(
                                        '<option id="sectotheroption"   value="{{$degree[6]->id}}">{{$degree[6]->name}}</option>'
                                        );
                                    $('#degree7').append(
                                        '<option id="sectotheroption"   value="{{$degree[7]->id}}">{{$degree[7]->name}}</option>'
                                        );
                                    $('#degree8').append(
                                        '<option id="sectotheroption"   value="{{$degree[8]->id}}">{{$degree[8]->name}}</option>'
                                        );

                                    $('#degree9').append(
                                        '<option id="sectotheroption"   value="{{$degree[9]->id}}">{{$degree[9]->name}}</option>'
                                        );

                                    $('#degree10').append(
                                        '<option id="sectotheroption"   value="{{$degree[10]->id}}">{{$degree[10]->name}}</option>'
                                        );
                                    $('#degree11').append(
                                        '<option id="sectotheroption"   value="{{$degree[11]->id}}">{{$degree[11]->name}}</option>'
                                        );


                                    $('#degree12').append(
                                        '<option id="sectotheroption"   value="">Please Select</option>');
                                    $('#degree12').append(
                                        '<option id="sectotheroption"   value="{{$degree[12]->id}}">{{$degree[12]->name}}</option>'
                                        );
                                    $('#degree12').append(
                                        '<option id="sectotheroption"   value="{{$degree[15]->id}}">{{$degree[15]->name}}</option>'
                                        );

                                    $('#degree13').append(
                                        '<option id="sectotheroption"   value="">Please Select</option>');
                                    $('#degree13').append(
                                        '<option id="sectotheroption"   value="{{$degree[13]->id}}">{{$degree[13]->name}}</option>'
                                        );
                                    $('#degree13').append(
                                        '<option id="sectotheroption"   value="{{$degree[16]->id}}">{{$degree[16]->name}}</option>'
                                        );

                                    $('#degree14').append(
                                        '<option id="sectotheroption"   value="">Please Select</option>');
                                    $('#degree14').append(
                                        '<option id="sectotheroption"   value="{{$degree[14]->id}}">{{$degree[14]->name}}</option>'
                                        );
                                    $('#degree14').append(
                                        '<option id="sectotheroption"   value="{{$degree[17]->id}}">{{$degree[17]->name}}</option>'
                                        );



                                    $('#degree15').append(
                                        '<option id="sectotheroption"   value="{{$degree[15]->id}}">{{$degree[15]->name}}</option>'
                                        );

                                    if (edupattern == 6) {
                                        $('#degree4').find('option').remove().end();
                                              $('#degree4').append(
                                            '<option id="sectotheroption"   value="">Please Select</option>'
                                            );
                                            $('#degree4').append(
                                            '<option id="sectotheroption"   value="{{$degree[4]->id}}">{{$degree[4]->name}}</option>'
                                            );
                                        $('#degree4').append(
                                            '<option id="sectotheroption"   value="{{$degree[3]->id}}">{{$degree[3]->name}}</option>'
                                            );
                                        $('#degree4').append(
                                            '<option id="sectotheroption"   value="{{$degree[5]->id}}">{{$degree[5]->name}}</option>'
                                            );
                                    }
                                    $('#year9').append('<option value="2" selected>1St Year</option>');
                                    $("#year9 option[value='NA']").remove();
                                    $('#year10').append('<option value="1" selected>2nd Year</option>');
                                    $("#year10 option[value='NA']").remove();
                                    $('#year12').append('<option value="1" selected>1st Year</option>');
                                    $("#year12 option[value='NA']").remove();
                                    $('#year13').append('<option value="2" selected>2nd Year</option>');
                                    $("#year13 option[value='NA']").remove();
                                    $('#year14').append('<option value="3" selected>3rd Year</option>');
                                    $("#year14 option[value='NA']").remove();
                                    $("#year8 option[value='NA']").remove();
                                    $('#year8').append('<option value="1" selected>1st Year</option>');


									

                                    $('#stream7').append('<option value="E & CE">E & CE</option>');
                                    $('#stream7').append('<option value="IT">IT</option>');
                                    $('#stream7').append('<option value="CS">CS</option>');
                                    $('#stream7').append('<option value="Design">Design</option>');

                                  
                                    $('#stream9').append('<option value="E & CE">E & CE</option>');
                                    $('#stream9').append('<option value="IT">IT</option>');
                                    $('#stream9').append('<option value="CS">CS</option>');
                                    $('#stream9').append('<option value="Design">Design</option>');

                                    $('#stream10').append('<option value="E & CE">E & CE</option>');
                                    $('#stream10').append('<option value="IT">IT</option>');
                                    $('#stream10').append('<option value="CS">CS</option>');
                                    $('#stream10').append('<option value="Design">Design</option>');

                                    $('#stream11').append('<option value="E & CE">E & CE</option>');
                                    $('#stream11').append('<option value="IT">IT</option>');
                                    $('#stream11').append('<option value="CS">CS</option>');
                                    $('#stream11').append('<option value="Design">Design</option>');

									$('#stream12').append('<option value="E & CE">E & CE</option>');
                                    $('#stream12').append('<option value="IT">IT</option>');
                                    $('#stream12').append('<option value="CS">CS</option>');
                                    $('#stream12').append('<option value="Design">Design</option>');

                                    $('#stream13').append('<option value="E & CE">E & CE</option>');
                                    $('#stream13').append('<option value="IT">IT</option>');
                                    $('#stream13').append('<option value="CS">CS</option>');
                                    $('#stream13').append('<option value="Design">Design</option>');

                                    $('#stream14').append('<option value="E & CE">E & CE</option>');
                                    $('#stream14').append('<option value="IT">IT</option>');
                                    $('#stream14').append('<option value="CS">CS</option>');
                                    $('#stream14').append('<option value="Design">Design</option>');

                                    $('#stream15').append('<option value="E & CE">E & CE</option>');
                                    $('#stream15').append('<option value="IT">IT</option>');
                                    $('#stream15').append('<option value="CS">CS</option>');
                                    $('#stream15').append('<option value="Design">Design</option>');

									$('#stream16').append('<option value="E & CE">E & CE</option>');
                                    $('#stream16').append('<option value="IT">IT</option>');
                                    $('#stream16').append('<option value="CS">CS</option>');
                                    $('#stream16').append('<option value="Design">Design</option>');

									$('#stream17').append('<option value="E & CE">E & CE</option>');
                                    $('#stream17').append('<option value="IT">IT</option>');
                                    $('#stream17').append('<option value="Design">Design</option>');
                                    $('#stream17').append('<option value="CS">CS</option>');



                                    for (var i = 0; i < e_pattern.length; i++) {
                                        if (typeof js_variable[i] === "undefined") {
                                            var instname = "";
                                            var cert_year = "NA";
                                            var degree = "";
                                            var stream = "NA";
                                            var passing_year = "";
                                            var marks_category = "1";
                                            var marks = "";
                                            var certificates = "";
                                            var cgpatopercent = "";
                                            var edu_pattern = "";
                                            var current_pursuing_year = "";
                                        } else {

                                            if (js_variable[i]['degree'] == e_pattern[i] + 1) {
                                                var instname = js_variable[i]['institute_name'];
                                                var cert_year = js_variable[i]['cert_year'];
                                                var degree = js_variable[i]['degree'];
                                                var stream = js_variable[i]['stream'];
                                                var passing_year = js_variable[i]['passing_year'];
                                                var marks_category = js_variable[i]['marks_category'];
                                                var marks = js_variable[i]['marks'];
                                                var certificates = js_variable[i]['certificates'];
                                                var cgpatopercent = js_variable[i]['cgpatopercent'];
                                                var edu_pattern = js_variable[i]['edu_pattern'];
                                                var current_pursuing_year = js_variable[i][
                                                    'current_pursuing_year'
                                                ];

                                              
                                            } else {
                                                var instname = "";
                                                var cert_year = "NA";
                                                var degree = "";
                                                var stream = "NA";
                                                var passing_year = "";
                                                var marks_category = "1";
                                                var marks = "";
                                                var certificates = "";
                                                var cgpatopercent = "";
                                                var edu_pattern = "";

                                                var current_pursuing_year = "";

                                            }

                                        }
                                        

        
                                        $("#year" + e_pattern[i]).val(cert_year).attr("selected", "selected");
                                        $("#degree" + e_pattern[i]).val(degree).attr("selected", "selected");
                                        $("#stream" + e_pattern[i]).val(stream).attr("selected", "selected");
                                        $("#passyear" + e_pattern[i]).val(passing_year).attr("selected",
                                            "selected");
                                    
                                    }







                            
                                    $('.cgpacheck').on('change', function() {
                                        debugger;
                                        var a = $(this).val();
                                        var id = $(this).attr("id");
                                        if (a == 2) {
                                            $("#file" + id).prop('disabled',false);
                                            $("#file" + id).css("display", "block");
                                        } else {
                                            $("#file" + id).css("display", "none");
                                            $("#file" + id).prop('disabled',true);
                                        }

                                    });
                                   

                                      
                                    $('.passyearcls').on('change', function() {
                                        debugger;
                                        var a = $(this).val();
                                        var idnum=$(this).attr('id').substr(-1);
                                        $.ajax({
             url: 'passingyear/' + a,
        dataType: "json",
        type: "GET",
        success: function (result) {
            for(var j = idnum+1; j < 20; j++) {
                $('#passyear'+j).find('option').remove().end();
            for(var i = 0; i < result.length; i++) {
             
                    $('#passyear'+j).append('<option value="' + result[i] + '">' +  result[i] + '</option>');
                }
            }
        }
		});
		});


                                    $('.marksnumOnly').on("keyup change", function() {
                                        var yourInput = $(this).val();
                                        if(parseInt(yourInput)>100){
                                            swal("","Obtained Marks Not More than 100","warning");
 						$(this).val("");

                                        }
                                        re = /[0123456789.]/gi;
                                        var isSplChar = re.test(yourInput);
                                        if (!isSplChar || isNaN(yourInput)) {
                                            $(this).val("");
                                        }
                                    });

                                    $('.numOnly').on("keyup change", function() {
                                        var yourInput = $(this).val();
                                                                                re = /[0123456789.]/gi;
                                        var isSplChar = re.test(yourInput);
                                        if (!isSplChar || isNaN(yourInput)) {
                                            $(this).val("");
                                        }
                                    });

                                    $('.alfa_num').on("keyup change", function() {
                                    var yourInput = $(this).val();
                                    re = /[`~!@#$%^&*()|+\=?;:'"<>\{\}\[\]\\\/]/gi;
                                    var isSplChar = re.test(yourInput);
                                    if (isSplChar) {
                                        var no_spl_char = yourInput.replace(
                                            /[`~!@#$%^&*()|+\=?;:'"<>\{\}\[\]\\\/]/gi, '');
                                        $(this).val(no_spl_char);
                                    }
                                });



                                    $('.address').on("keyup change", function() {
                                    var yourInput = $(this).val();
                                    re = /[`~!@#$%^&*()|+\=?;:'"<>\{\}\[\]\\]/gi;
                                    var isSplChar = re.test(yourInput);
                                    if (isSplChar) {
                                        var no_spl_char = yourInput.replace(
                                            /[`~!@#$%^&*()|+\=?;:'"<>\{\}\[\]\\]/gi, '');
                                        $(this).val(no_spl_char);
                                    }
                                });



								
							
						


                                                
                            }         
                                            });
                                </script>

                                <script>
                                $('.txt_box').keyup(function() {
                                    var yourInput = $(this).val();
                                    re = /[0123456789`~!@#$%^&*()_|+\-=?;:'",.<>\{\}\[\]\\\/]/gi;
                                    var isSplChar = re.test(yourInput);
                                    if (isSplChar) {
                                        var no_spl_char = yourInput.replace(
                                            /[0123456789`~!@#$%^&*()_|+\-=?;:'",.<>\{\}\[\]\\\/]/gi, '');
                                        $(this).val(no_spl_char);
                                    }
                                });

								$('.instname').keyup(function() {
                                if (!$("input[name='techdetails']:checked").val()) {
                                            swal( "","Please first Select institute Category ", "warning");
                                            $(".instname").val('');
                                     return false;
                                }
                                    var yourInput = $(this).val();
                                    re = /[0123456789`~!@#$%^&*()_|+\=?;:'"<>\{\}\[\]\\\/]/gi;
                                    var isSplChar = re.test(yourInput);
                                    if (isSplChar) {
                                        var no_spl_char = yourInput.replace(
                                            /[0123456789`~!@#$%^&*()_|+\=?;:'"<>\{\}\[\]\\\/]/gi, '');
                                        $(this).val(no_spl_char);
                                    }
                                });

                                

                                $('#instituteaddress').keyup(function() {
                                if (!$("input[name='techdetails']:checked").val()) {
                                            swal("","Please first Select institute Category ",  "warning");
                                            $("#instituteaddress").val('');
                                     return false;
                                }
                                 });

                                 $('#insttel').keyup(function() {
                                if (!$("input[name='techdetails']:checked").val()) {
                                            swal("","Please first Select institute Category ",  "warning");
                                            $("#insttel").val('');
                                     return false;
                                }
                                 });

                                 $('#instemail').keyup(function() {
                                if (!$("input[name='techdetails']:checked").val()) {
                                            swal("","Please first Select institute Category ", "warning");
                                            $("#instemail").val('');
                                     return false;
                                }
                                 });


                                $('.alfa_num').on("keyup change", function() {
                                    var yourInput = $(this).val();
                                    re = /[`~!@#$%^&*()_|+\-=?;:'"<>\{\}\[\]\\\/]/gi;
                                    var isSplChar = re.test(yourInput);
                                    if (isSplChar) {
                                        var no_spl_char = yourInput.replace(
                                            /[`~!@#$%^&*()_|+\-=?;:'"<>\{\}\[\]\\\/]/gi, '');
                                        $(this).val(no_spl_char);
                                    }
                                });

								$('.designation').on("keyup change", function() {
                                    var yourInput = $(this).val();
                                    re = /[`~!@#$%^&*_|+\=?;:'"<>\{\}\[\]\\]/gi;
                                    var isSplChar = re.test(yourInput);
                                    if (isSplChar) {
                                        var no_spl_char = yourInput.replace(
                                            /[`~!@#$%^&*_|+\=?;:'"<>\{\}\[\]\\]/gi, '');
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
								
								    function checkMobileref1(value) {
                                    var NumberRegex = /^[0-9]*$/;
                                    if (value.length < 10 || value.length > 10) {
                                        if (NumberRegex.test(value)) {
                                            swal("Oops!!", "Invalid Mobile Number.", "error");
                                            $(".checkMobileref1").val('');
                                        }
                                    }
                                }
								    function checkMobileref2(value) {
                                    var NumberRegex = /^[0-9]*$/;
                                    if (value.length < 10 || value.length > 10) {
                                        if (NumberRegex.test(value)) {
                                            swal("Oops!!", "Invalid Mobile Number.", "error");
                                            $(".checkMobileref2").val('');
                                        }
                                    }
                                }

							function telephoneCheck(value) {
                                    var NumberRegex = /^[0-9]*$/;
                                    if (value.length > 12 || value.length < 8) {
                                        if (NumberRegex.test(value)) {
                                            swal("Oops!!", "Invalid Telephone Number.", "error");
                                            $("#insttel").val('');
                                        }
                                    }
                                }
								
								 $('.numOnly').on("keyup change", function() {
                                    var yourInput = $(this).val();
                                    re = /[0123456789]/gi;
                                    var isSplChar = re.test(yourInput);
                                    if (!isSplChar || isNaN(yourInput)) {
                                        $(this).val("");
                                    }
                                });
                            
                       //  function telephoneCheck(input_str) {
						//	 debugger;
  
   // var re = /^[0-9]\d{2,4}-\d{6,8}$/im;
  
   // if(re.test(input_str)==false){
         //    swal("Invalid Telephone Number.", "Enter valid format", "error");
          //   $("#insttel").val('');
            //    }
//}
                  

                               



$('#instemail').change(function() {

    var inputText = $('#instemail').val();
    const re =
        /^(([^<>()[\]\.,;:\s@\"]+(\.[^<>()[\]\.,;:\s@\"]+)*)|(\".+\"))@(([^<>()[\]\.,;:\s@\"]+\.)+[^<>()[\]\.,;:\s@\"]{2,})$/i;
    var isSplChar = re.test(inputText);
    if (isSplChar == false) {
        swal("You have entered an invalid email address.", "", "warning");
        $(this).val("");
    }
});
$('#ref1email').change(function() {

    var inputText = $('#ref1email').val();
    const re =
        /^(([^<>()[\]\.,;:\s@\"]+(\.[^<>()[\]\.,;:\s@\"]+)*)|(\".+\"))@(([^<>()[\]\.,;:\s@\"]+\.)+[^<>()[\]\.,;:\s@\"]{2,})$/i;
    var isSplChar = re.test(inputText);
    if (isSplChar == false) {
        swal("You have entered an invalid email address.", "", "warning");
        $(this).val("");
    }
});

$('#ref2email').change(function() {

    var inputText = $('#ref2email').val();
    const re =
        /^(([^<>()[\]\.,;:\s@\"]+(\.[^<>()[\]\.,;:\s@\"]+)*)|(\".+\"))@(([^<>()[\]\.,;:\s@\"]+\.)+[^<>()[\]\.,;:\s@\"]{2,})$/i;
    var isSplChar = re.test(inputText);
    if (isSplChar == false) {
        swal("You have entered an invalid email address.", "", "warning");
        $(this).val("");
    }
});


 $('.address').on("keyup change", function() {
                                    var yourInput = $(this).val();
                                    re = /[`~!@#$%^&*()|+\=?;:'"<>\{\}\[\]\\]/gi;
                                    var isSplChar = re.test(yourInput);
                                    if (isSplChar) {
                                        var no_spl_char = yourInput.replace(
                                            /[`~!@#$%^&*()|+\=?;:'"<>\{\}\[\]\\]/gi, '');
                                        $(this).val(no_spl_char);
                                    }
                                });

$('.emailvalid').keyup(function() {
    var yourInput = $(this).val();
    re = /[`~!#$%^&*()|+\=?;:'",<>\{\}\[\]\\\/]/gi;
    var isSplChar = re.test(yourInput);
    if (isSplChar) {
        swal("You have entered an invalid email address.", "", "warning");
        var no_spl_char = yourInput.replace(/[`~!#$%^&*()|+\=?;:'",<>\{\}\[\]\\\/]/gi, '');
         $(this).val("");
    }
});
                                $('.numOnly').on("keyup change", function() {
                                    var yourInput = $(this).val();
                                    re = /[0123456789]/gi;
                                    var isSplChar = re.test(yourInput);
                                    if (!isSplChar || isNaN(yourInput)) {
                                        $(this).val("");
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







function checkrefmobile(id) {
	debugger;
var ref1mob = $('#ref1mob').val();
var ref2mob = $('#ref2mob').val();
    if (ref1mob == ref2mob) {
        swal("Enter different Mobile Number.", "", "warning");
         $('#'+id).val('');
		
        return false;
    }
    return true;
}

function checkrefemail(id) {
	
var ref1email = $('#ref1email').val();
var ref2email = $('#ref2email').val();
var ref1email = ref1email.toLowerCase();
var ref2email = ref2email.toLowerCase();
    if (ref1email == ref2email) {
        swal("Enter different Email Number.", "", "warning");
       $('#'+id).val('');
		
        return false;
    }
    return true;
}




                                function viewIframe(url) {
                                    alert(url);

                                    $("#iframecode").attr("src", url);

                                }
                                </script>

                                <script>
                                $('.edupattern').off().on('click', function() {
                                    debugger;
                                    var js_variable = <?php echo json_encode($academydetails); ?>;
                                    $(".jquerydiv").remove();
                                    $(".current_yearval").remove();
                                    var edupattern = $('input[name="academic"]:checked').val();
                                    $('#edudetails').css("display", "block");
                                    $('#current_year').css("display", "block");
                                    if (edupattern == 1) {
                                        var e_pattern = [0,1, 9, 10];
                                        var current_year =
                                            `<div class="col-12 col-lg-4 form-group my-1 current_yearval">
                                                <label class="form-label float-start" style="margin-left: 0px;">Current Pursuing Year:-</label>
                                                <select class="form-control inpt form-select" name="current_year" id="current_year" selected><option value="3rd Year">3rd Year</option></select></div>`;


                                    }
                                    if (edupattern == 2) {
                                        var e_pattern = [0, 3,10];
                                        var current_year =
                                            `<div class="col-12 col-lg-4 form-group my-1 current_yearval">
                                                <label class="form-label float-start" style="margin-left: 0px;">Current Pursuing Year:-</label>
                                                <select class="form-control inpt form-select" name="current_year" id="current_year" selected><option value="3rd Year">3rd Year</option></select></div>`;

                                    }
                                    if (edupattern == 3) {
                                        var e_pattern = [0, 1, 12,13,14];
                                        var current_year =
                                            `<div class="col-12 col-lg-4 form-group my-1 current_yearval">
                                                <label class="form-label float-start" style="margin-left: 0px;">Current Pursuing Year:-</label>
                                                <select class="form-control inpt form-select" name="current_year" id="current_year" selected><option value="4th Year">4th Year</option></select></div>`;
                                    }
                                    if (edupattern == 4) {
                                        var e_pattern = [0, 1, 2];
                                        var current_year =
                                            `<div class="col-12 col-lg-4 form-group my-1 current_yearval">
                                                <label class="form-label float-start" style="margin-left: 0px;">Current Pursuing Year:-</label>
                                                <select class="form-control inpt form-select" name="current_year" id="current_year" selected><option value="1st Year">1st Year</option></select></div>`;
                                    }
                                    if (edupattern == 5) {
                                        var e_pattern = [0, 1, 4, 8];
                                        var current_year =
                                            `<div class="col-12 col-lg-4 form-group my-1 current_yearval">
                                                <label class="form-label float-start" style="margin-left: 0px;">Current Pursuing Year:-</label>
                                                <select class="form-control inpt form-select" name="current_year" id="current_year" selected><option value="2nd Year">2nd Year</option></select></div>`;
                                    }
                                    if (edupattern == 6) {
                                        var e_pattern = [0, 1, 4];
                                        var current_year =
                                            `<div class="col-12 col-lg-4 form-group my-1 current_yearval" style="display:none">
                                                <label class="form-label float-start" style="margin-left: 0px;">Current Pursuing Year:-</label>
                                                <select class="form-control inpt form-select" name="current_year" id="current_year" selected><option value="NA">NA</option></select></div>`;
                                    }
                                    if (edupattern == 7) {
                                        var e_pattern = [0, 1, 4];

                                        var current_year =
                                            `<div class="col-12 col-lg-4 form-group my-1 current_yearval">
                                                <label class="form-label float-start" style="margin-left: 0px;">Current Pursuing Year:-</label>
                                                <select class="form-control inpt form-select" name="current_year" id="current_year" selected><option value="1st Year">1st Year</option></select></div>`;

                                    }
                                    $(current_year).appendTo($("#currentpuryear"));
                                    for (var i = 0; i < e_pattern.length; i++) {
                                        if (typeof js_variable[i] === "undefined") {
                                            var instname = "";
                                            var cert_year = "NA";
                                            var degree = "";
                                            var stream = "NA";
                                            var passing_year = "";
                                            var marks_category = "1";
                                            var marks = "";
                                            var certificates = "";
                                            var cgpatopercent = "";
                                            var edu_pattern = "";
                                            var current_pursuing_year = "";
                                        } else {

                                            if (js_variable[i]['degree'] == e_pattern[i] + 1) {
                                                var instname = js_variable[i]['institute_name'];
                                                var cert_year = js_variable[i]['cert_year'];
                                                var degree = js_variable[i]['degree'];
                                                var stream = js_variable[i]['stream'];
                                                var passing_year = js_variable[i]['passing_year'];
                                                var marks_category = js_variable[i]['marks_category'];
                                                var marks = js_variable[i]['marks'];
                                                var certificates = js_variable[i]['certificates'];
                                                var cgpatopercent = js_variable[i]['cgpatopercent'];
                                                var edu_pattern = js_variable[i]['edu_pattern'];
                                                var current_pursuing_year = js_variable[i][
                                                    'current_pursuing_year'
                                                ];

                                               
                                            } else {
                                                var instname = "";
                                                var cert_year = "NA";
                                                var degree = "";
                                                var stream = "NA";
                                                var passing_year = "";
                                                var marks_category = "1";
                                                var marks = "";
                                                var certificates = "";
                                                var cgpatopercent = "";
                                                var edu_pattern = "";

                                                var current_pursuing_year = "";

                                            }

                                        }
                                        var tbody =
                                            '<div class="row jquerydiv" style="flex-wrap:unset !important"><div class="col-12 col-lg-1 col-md-1 col-sm-1 form-group my-1"><select class="form-control year' +
                                            e_pattern[i] + ' inpt form-select" name="year[]" id="year' +
                                            e_pattern[i] +
                                            '" required><option value="NA"  >NA</option></select></div><div class="col-12 col-lg-2 col-md-2 col-sm-2 form-group my-1"><select class="form-control degree' +
                                            e_pattern[i] + ' inpt form-select" name="degree[]" id="degree' +
                                            e_pattern[i] +
                                            '" required></select></div><div class="col-12 col-lg-2 col-md-2 col-sm-2 form-group my-1"><select class="form-control stream' +
                                            e_pattern[i] + ' inpt form-select" name="stream[]" id="stream' +
                                            e_pattern[i] +
                                            '" required><option value="NA">NA</option></select></div><div class="col-12 col-lg-3  col-md-3 col-sm-3 form-group my-1"><input type="text" id="nameofinst' +
                                            e_pattern[i] +
                                            '" name="nameofinst[]" class="form-control inpt nameofinst alfa_num" maxlength="255" placeholder="Enter Name" value="' +
                                            instname +
                                            '" required maxlength="255" /></div><div class="col-12 col-lg-1 col-md-1 col-sm-1 form-group my-1"><select class="form-control inpt form-select passyearcls passyear' +
                                            e_pattern[i] + '" name="passyear[]" id="passyear' + e_pattern[i] +
                                            '" required>@foreach( range( $latest_year, $earliest_year ) as $i ) {<option value="{{$i}}">{{$i}}</option>@endforeach</select></div><div class="col-12 col-lg-1  col-md-1 col-sm-1 form-group my-1"><select class="form-control cgpacheck cgpa' +
                                            e_pattern[i] + ' inpt form-select" name="cgpa[]" id="cgpa' +
                                            e_pattern[i] +
                                            '" required><option value="1">Percentage</option><option value="2">CGPA</option></select></div><div class="col-12 col-lg-1 col-md-1 col-sm-1 form-group my-1"><input type="text" id="marks' +
                                            e_pattern[i] +
                                            '" name="marks[]" class="form-control inpt marks marksnumOnly" maxlength="5" placeholder="Enter Marks" value="' +
                                            marks +
                                            '" required /></div><div class="col-12 col-lg-2 col-md-2 col-sm-2 form-group my-1"><input type="file" id="certpdf' +
                                            e_pattern[i] +
                                            '" name="certpdf'+e_pattern[i]+'" class="form-control inpt certpdf" placeholder="" value="" onChange="Filevalidationpdf(this.id)" required/></div><div style="display:none" id="viewcertpdf' +
                                            e_pattern[i] +
                                            '" class="col-12 col-lg-1 col-md-1 col-sm-1  viewcertpdf form-group"><a target="_blank" href="{{route('viewfile')}}?id='+btoa(certificates)+'">view</a></div><div class="col-12 col-lg-2 col-md-2 col-sm-2 form-group my-1"><input style="display:none" type="file" id="filecgpa' +
                                            e_pattern[i] +
                                            '" name="cgpafile'+e_pattern[i]+'" class="form-control inpt cgpafile" placeholder="" value="" onChange="Filevalidationpdf(this.id)" disabled /></div><div style="display:none" id="viewcgpapdf' +
                                            e_pattern[i] +
                                            '" class="col-12 col-lg-1 col-md-1 col-sm-1  viewcgpapdf form-group"><a target="_blank" href="{{route('viewfile')}}?id='+btoa(cgpatopercent)+'">view</a></div></div>';



                                        $(tbody).appendTo($("#edudetails"));
                                        $("#year" + e_pattern[i]).val(cert_year).attr("selected", "selected");
                                        $("#degree" + e_pattern[i]).val(degree).attr("selected", "selected");
                                        $("#stream" + e_pattern[i]).val(stream).attr("selected", "selected");
                                        $("#passyear" + e_pattern[i]).val(passing_year).attr("selected",
                                            "selected");
                                        $("#cgpa" + e_pattern[i]).val(marks_category).attr("selected",
                                            "selected");

                                            if(certificates !=""){
			$("#viewcertpdf"+e_pattern[i]).css("display","Block");
	}
		if(cgpatopercent !=""){
			$("#viewcgpapdf"+e_pattern[i]).css("display","Block");
			 $("#filecgpa" + e_pattern[i]).prop('disabled',false);
			$("#filecgpa" + e_pattern[i]).css("display", "block");
	}
                                    }

                                    var tbody =
                                        `<div class="row jquerydiv my-4" style="flex-wrap:unset !important">
                                           {{-- <div class="col-12 col-lg-5 form-group">
                                                <input type="text" id="sponsringinstitute" name="sponsringinstitute" class="form-control inpt sponsringinstitute"  value="Recommendation of the Sponsoring Institute" required />
                                            </div> --}}
                                            <div class="col-12 col-lg-5 form-group">
                                                <label class="form-label float-start" for="sponsringinstitutefile">Recommendation of the Sponsoring Institute</label>
                                                <input type="file" id="sponsringinstitutefile" name="sponsringinstitutefile" class="form-control inpt sponsringinstitutefile" placeholder="" value="" onChange="Filevalidationpdf(this.id)"/>
                                            </div>
                                        </div>`;

                                    $(tbody).appendTo($("#edudetails"));
                                   
                                    $('#degree0').append(
                                        '<option id="sectotheroption"   value="{{$degree[0]->id}}">{{$degree[0]->name}}</option>'
                                        );
                                    $('#degree1').append(
                                        '<option id="sectotheroption"   value="{{$degree[1]->id}}">{{$degree[1]->name}}</option>'
                                        );
                                    $('#degree2').append(
                                        '<option id="sectotheroption"   value="{{$degree[2]->id}}">{{$degree[2]->name}}</option>'
                                        );
                                    $('#degree3').append(
                                        '<option id="sectotheroption"   value="{{$degree[3]->id}}">{{$degree[3]->name}}</option>'
                                        );
                                    $('#degree4').append(
                                        '<option id="sectotheroption"   value="{{$degree[4]->id}}">{{$degree[4]->name}}</option>'
                                        );
                                    $('#degree5').append(
                                        '<option id="sectotheroption"   value="{{$degree[5]->id}}">{{$degree[5]->name}}</option>'
                                        );
                                    $('#degree6').append(
                                        '<option id="sectotheroption"   value="{{$degree[6]->id}}">{{$degree[6]->name}}</option>'
                                        );
                                    $('#degree7').append(
                                        '<option id="sectotheroption"   value="{{$degree[7]->id}}">{{$degree[7]->name}}</option>'
                                        );
                                    $('#degree8').append(
                                        '<option id="sectotheroption"   value="{{$degree[8]->id}}">{{$degree[8]->name}}</option>'
                                        );

                                    $('#degree9').append(
                                        '<option id="sectotheroption"   value="{{$degree[9]->id}}">{{$degree[9]->name}}</option>'
                                        );

                                    $('#degree10').append(
                                        '<option id="sectotheroption"   value="{{$degree[10]->id}}">{{$degree[10]->name}}</option>'
                                        );
                                    $('#degree11').append(
                                        '<option id="sectotheroption"   value="{{$degree[11]->id}}">{{$degree[11]->name}}</option>'
                                        );


                                    $('#degree12').append(
                                        '<option id="sectotheroption"   value="">Please Select</option>');
                                    $('#degree12').append(
                                        '<option id="sectotheroption"   value="{{$degree[12]->id}}">{{$degree[12]->name}}</option>'
                                        );
                                    $('#degree12').append(
                                        '<option id="sectotheroption"   value="{{$degree[15]->id}}">{{$degree[15]->name}}</option>'
                                        );

                                    $('#degree13').append(
                                        '<option id="sectotheroption"   value="">Please Select</option>');
                                    $('#degree13').append(
                                        '<option id="sectotheroption"   value="{{$degree[13]->id}}">{{$degree[13]->name}}</option>'
                                        );
                                    $('#degree13').append(
                                        '<option id="sectotheroption"   value="{{$degree[16]->id}}">{{$degree[16]->name}}</option>'
                                        );

                                    $('#degree14').append(
                                        '<option id="sectotheroption"   value="">Please Select</option>');
                                    $('#degree14').append(
                                        '<option id="sectotheroption"   value="{{$degree[14]->id}}">{{$degree[14]->name}}</option>'
                                        );
                                    $('#degree14').append(
                                        '<option id="sectotheroption"   value="{{$degree[17]->id}}">{{$degree[17]->name}}</option>'
                                        );



                                    $('#degree15').append(
                                        '<option id="sectotheroption"   value="{{$degree[15]->id}}">{{$degree[15]->name}}</option>'
                                        );

                                    if (edupattern == 6) {
                                        $('#degree4').find('option').remove().end();
                                              $('#degree4').append(
                                            '<option id="sectotheroption"   value="">Please Select</option>'
                                            );
                                            $('#degree4').append(
                                            '<option id="sectotheroption"   value="{{$degree[4]->id}}">{{$degree[4]->name}}</option>'
                                            );
                                        $('#degree4').append(
                                            '<option id="sectotheroption"   value="{{$degree[3]->id}}">{{$degree[3]->name}}</option>'
                                            );
                                        $('#degree4').append(
                                            '<option id="sectotheroption"   value="{{$degree[5]->id}}">{{$degree[5]->name}}</option>'
                                            );
                                    }
                                    $('#year9').append('<option value="2" selected>1St Year</option>');
                                    $("#year9 option[value='NA']").remove();
                                    $('#year10').append('<option value="1" selected>2nd Year</option>');
                                    $("#year10 option[value='NA']").remove();
                                    $('#year12').append('<option value="1" selected>1st Year</option>');
                                    $("#year12 option[value='NA']").remove();
                                    $('#year13').append('<option value="2" selected>2nd Year</option>');
                                    $("#year13 option[value='NA']").remove();
                                    $('#year14').append('<option value="3" selected>3rd Year</option>');
                                    $("#year14 option[value='NA']").remove();
                                    $("#year8 option[value='NA']").remove();
                                    $('#year8').append('<option value="1" selected>1st Year</option>');


									

                                    $('#stream7').append('<option value="E & CE">E & CE</option>');
                                    $('#stream7').append('<option value="IT">IT</option>');
                                    $('#stream7').append('<option value="CS">CS</option>');
                                    $('#stream7').append('<option value="Design">Design</option>');

                                  
                                    $('#stream9').append('<option value="E & CE">E & CE</option>');
                                    $('#stream9').append('<option value="IT">IT</option>');
                                    $('#stream9').append('<option value="CS">CS</option>');
                                    $('#stream9').append('<option value="Design">Design</option>');

                                    $('#stream10').append('<option value="E & CE">E & CE</option>');
                                    $('#stream10').append('<option value="IT">IT</option>');
                                    $('#stream10').append('<option value="CS">CS</option>');
                                    $('#stream10').append('<option value="Design">Design</option>');

                                    $('#stream11').append('<option value="E & CE">E & CE</option>');
                                    $('#stream11').append('<option value="IT">IT</option>');
                                    $('#stream11').append('<option value="CS">CS</option>');
                                    $('#stream11').append('<option value="Design">Design</option>');

									$('#stream12').append('<option value="E & CE">E & CE</option>');
                                    $('#stream12').append('<option value="IT">IT</option>');
                                    $('#stream12').append('<option value="CS">CS</option>');
                                    $('#stream12').append('<option value="Design">Design</option>');

                                    $('#stream13').append('<option value="E & CE">E & CE</option>');
                                    $('#stream13').append('<option value="IT">IT</option>');
                                    $('#stream13').append('<option value="CS">CS</option>');
                                    $('#stream13').append('<option value="Design">Design</option>');

                                    $('#stream14').append('<option value="E & CE">E & CE</option>');
                                    $('#stream14').append('<option value="IT">IT</option>');
                                    $('#stream14').append('<option value="CS">CS</option>');
                                    $('#stream14').append('<option value="Design">Design</option>');

                                    $('#stream15').append('<option value="E & CE">E & CE</option>');
                                    $('#stream15').append('<option value="IT">IT</option>');
                                    $('#stream15').append('<option value="CS">CS</option>');
                                    $('#stream15').append('<option value="Design">Design</option>');

									$('#stream16').append('<option value="E & CE">E & CE</option>');
                                    $('#stream16').append('<option value="IT">IT</option>');
                                    $('#stream16').append('<option value="CS">CS</option>');
                                    $('#stream16').append('<option value="Design">Design</option>');

									$('#stream17').append('<option value="E & CE">E & CE</option>');
                                    $('#stream17').append('<option value="IT">IT</option>');
                                    $('#stream17').append('<option value="Design">Design</option>');
                                    $('#stream17').append('<option value="CS">CS</option>');



                                    
                                    for (var i = 0; i < e_pattern.length; i++) {
                                        if (typeof js_variable[i] === "undefined") {
                                            var instname = "";
                                            var cert_year = "NA";
                                            var degree = "";
                                            var stream = "NA";
                                            var passing_year = "";
                                            var marks_category = "1";
                                            var marks = "";
                                            var certificates = "";
                                            var cgpatopercent = "";
                                            var edu_pattern = "";
                                            var current_pursuing_year = "";
                                        } else {

                                            if (js_variable[i]['degree'] == e_pattern[i] + 1) {
                                                var instname = js_variable[i]['institute_name'];
                                                var cert_year = js_variable[i]['cert_year'];
                                                var degree = js_variable[i]['degree'];
                                                var stream = js_variable[i]['stream'];
                                                var passing_year = js_variable[i]['passing_year'];
                                                var marks_category = js_variable[i]['marks_category'];
                                                var marks = js_variable[i]['marks'];
                                                var certificates = js_variable[i]['certificates'];
                                                var cgpatopercent = js_variable[i]['cgpatopercent'];
                                                var edu_pattern = js_variable[i]['edu_pattern'];
                                                var current_pursuing_year = js_variable[i][
                                                    'current_pursuing_year'
                                                ];

                                              
                                            } else {
                                                var instname = "";
                                                var cert_year = "NA";
                                                var degree = "";
                                                var stream = "NA";
                                                var passing_year = "";
                                                var marks_category = "1";
                                                var marks = "";
                                                var certificates = "";
                                                var cgpatopercent = "";
                                                var edu_pattern = "";

                                                var current_pursuing_year = "";

                                            }

                                        }
                                        

        
                                        $("#year" + e_pattern[i]).val(cert_year).attr("selected", "selected");
                                        $("#degree" + e_pattern[i]).val(degree).attr("selected", "selected");
                                        $("#stream" + e_pattern[i]).val(stream).attr("selected", "selected");
                                        $("#passyear" + e_pattern[i]).val(passing_year).attr("selected",
                                            "selected");
                                    
                                    }

                            
                                    $('.cgpacheck').on('change', function() {
                                        debugger;
                                        var a = $(this).val();
                                        var id = $(this).attr("id");
                                        if (a == 2) {
                                            $("#file" + id).prop('disabled',false);
                                            $("#file" + id).css("display", "block");
                                        } else {
                                            $("#file" + id).css("display", "none");
                                            $("#file" + id).prop('disabled',true);
                                        }

                                    });
                                   
                                
                                    $('.passyearcls').on('change', function() {
                                        debugger;
                                        var a = $(this).val();
                                        var idnum=$(this).attr('id').substr(8,2);
                                        $.ajax({
                                       url: 'passingyear/' + a,
                                       dataType: "json",
                                         type: "GET",
                                      success: function (result) {
                                       for(var j = parseInt(idnum)+1; j < 20; j++) {
                                            $('#passyear'+j).find('option').remove().end();
                                        for(var i = 0; i < result.length; i++) {
                                        
                                                $('#passyear'+j).append('<option value="' + result[i] + '">' +  result[i] + '</option>');
                                            }
                                        }
                                        }
                                        });
                                        });






                                    $('.marksnumOnly').on("keyup change", function() {
                                        var yourInput = $(this).val();
                                        if(parseInt(yourInput)>100){
                                            swal("","Obtained Marks Not More than 100","warning");
						 $(this).val("");

                                        }
                                        re = /[0123456789.]/gi;
                                        var isSplChar = re.test(yourInput);
                                        if (!isSplChar || isNaN(yourInput)) {
                                            $(this).val("");
                                        }
                                    });


  					$('.numOnly').on("keyup change", function() {
                                        var yourInput = $(this).val();
                                         re = /[0123456789.]/gi;
                                        var isSplChar = re.test(yourInput);
                                        if (!isSplChar || isNaN(yourInput)) {
                                            $(this).val("");
                                        }
                                    });


                                    $('.alfa_num').on("keyup change", function() {
                                    var yourInput = $(this).val();
                                    re = /[`~!@#$%^&*()|+\=?;:'"<>\{\}\[\]\\\/]/gi;
                                    var isSplChar = re.test(yourInput);
                                    if (isSplChar) {
                                        var no_spl_char = yourInput.replace(
                                            /[`~!@#$%^&*()|+\=?;:'"<>\{\}\[\]\\\/]/gi, '');
                                        $(this).val(no_spl_char);
                                    }
                                });
								
							


                                });
                                </script>
                                @endpush