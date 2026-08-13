@extends('backend.internship.internship-dashboard')
@push('after-styles')
<style>
#modaldetail {
  max-width: 90%;
}
.card-body .row p {
    text-align: start;
}
.lastModalRows .col-6 {
    margin: 0.5rem 0 0.2rem 0;
}
</style>
@endpush
@section('content')

@if (count($errors) > 0){

<div id="controlererror" style="margin-top:200px;display:none" >
    @foreach($errors->all() as $error)
    {{$error}}<br />
    @endforeach
</div>


@endif
<div class="container-fluid" id="grad1" style="margin-top:calc(var(--header-height))">
    <div class="row justify-content-center mt-0">
        <div class="col-11 col-sm-6 col-md-12 col-lg-12 text-center p-0 mt-3 mb-2 maindiv">
            <div class="card px-0 pt-4 pb-0 mt-3 mb-3">
                <h2 style="text-align:center">
                <strong class="fs-4">Application for Digital India Internship (Summer 2022)</strong>  
            </h2>
                <p>Fill all form field to go to next step</p>
                <div class="row">
                    <div class="col-md-12 mx-0">
                        <form id="msform" method="POST" action="{{ route('alldetailsstep4') }}"
                            enctype="multipart/form-data">
                            @csrf

                            <div class="container">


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
                                    <hr class="px-2">
                                </a>
                                <a <?php if($academic>=1){ ?>href="{{  route('internship.step2') }}" <?php }else{ ?> href=""<?php } ?> class="d-inline-flex justify-content-center flex-grow-1">
                                    <hr class="px-2 flex-grow-1">
                                    <button class="btn btn-primary btn-floating float-start" type="button">
                                        2
                                    </button>    
                                    <hr class="px-2 flex-grow-1">
                                </a>
                                <a <?php if($preferences>=1){ ?>href="{{  route('internship.step3') }}" <?php }else{ ?> href=""<?php } ?> class="d-inline-flex justify-content-center flex-grow-1">
                                    <hr class="px-2 flex-grow-1">
                                    <button class="btn btn-primary btn-floating float-start" type="button">
                                        3
                                    </button>
                                    <hr class="px-2 flex-grow-1">
                                </a>
                                <a <?php if($preferences>=1 && $academic>=1 && auth('internship_users')->user()->state_id !=0  ){ ?>href="{{  route('internship.step4') }}" <?php }else{ ?> href=""<?php } ?> class="d-inline-flex flex-grow-1" style="padding-right: 15%;">
                                    <hr class="px-2 flex-grow-1">
                                    <button class="btn btn-primary btn-floating float-start" type="button">
                                        4
                                    </button>
                                </a>
                            </div>
                            <div class="container mt-2 d-flex justify-content-between flex-nowrap">
                                <div class="d-inline-flex justify-content-center flex-grow-1">
                                    <label class="text-muted" style="padding-left: 4vw;">Personal Details</label>
                                </div>
                                <div class="d-inline-flex justify-content-center flex-grow-1">
                                    <label class="text-muted" style="padding-left: 3vw;">Academic Details</label>
                                </div>
                                <div class="d-inline-flex justify-content-center flex-grow-1">
                                    <label class="text-muted" style="padding-right: 3vw;">Project Preferences</label>

                                </div>
                                <div class="d-inline-flex justify-content-center flex-grow-1">
                                    <label class="text-dark" style="padding-right: 5vw;">Self Declaration</label>
                                </div>
                            </div>
                            <br />
                        

                            <fieldset class="pb-0">
                                <div class="form-card">
                                    <div class="card">
                                        <div class="card-header">

                                            <h2 class="fs-title">Self Declaration</h2>
                                        </div>
                                        <input type="hidden" id="userid" name="userid"
                                            value="{{base64_encode(auth('internship_users')->user()->id)}}" />
                                        <?php
        $userid= auth('internship_users')->user()->id;
       
        $academydetails = DB::table('internship_prferences')->select('preference_head_id')->where('internship_u_id',$userid)->get()->toArray();
        if(!empty($academydetails)){ 
            if(count($academydetails)>1){
      $p1=$academydetails[0]->preference_head_id;
      $p2=$academydetails[1]->preference_head_id;
            }else{
                $p1=$academydetails[0]->preference_head_id;
                $p2=0;
            }
        }else{
            $p1=0;
            $p2=0;
        }
      $prefencearray=[$p1,$p2];
        ?>
                                        <div class="card-body pb-1">
                                            <div class="row">
                                                <p> I solemnly affirm and declare that the information given by me in
                                                    the
                                                    application is correct and nothing has been concealed by me. I
                                                    undertake
                                                    to abide by NIC norms and if selected will not withdraw my
                                                    candidature.
                                                    Code of Conduct: -
                                                    The Intern appointed by NIC shall observe the following Code of
                                                    Conduct,
                                                    which shall include but not be limited to, the following:</p>
                                                <p>
                                                    1. The Intern shall follow the rules and regulations, which are in
                                                    general applicable to employees of NIC.
                                                </p>
                                                <p>
                                                    2. The Intern shall follow the confidentiality protocol of NIC and
                                                    shall
                                                    not reveal to any person or organization confidential information
                                                    relating to NIC, its work and policies.</p>
                                                <p>
                                                    3. The Intern shall not claim any intellectual property right, of
                                                    work
                                                    done at NIC and has to strictly maintain the confidentiality of
                                                    NIC's
                                                    intellectual property. Any violation/infringement will be viewed
                                                    adversely against the Intern as well as the institution to which
                                                    he/she
                                                    belongs and may invite appropriate action.</p>
                                                <p>
                                                    4. The students and the Sponsoring Institution concerned shall have
                                                    no
                                                    claim whatsoever on the results of the project work. NIC retains all
                                                    intellectual property rights in patents, designs, software copyright
                                                    (source code) and publications, if any, that may be generated during
                                                    the
                                                    course of project work.</p>
                                                <p>
                                                    5. Interns may, with the prior permission of NIC, present their work
                                                    to
                                                    academic bodies and at seminars/conferences. However, even for this
                                                    purpose information that is confidential to NIC cannot be revealed
                                                    under
                                                    any circumstances.</p>
                                                <p>
                                                    6. Any papers and documents written and/or published by the Intern
                                                    should carry the caveat that the views are the personal views of the
                                                    Intern and do not represent or reflect the views of NIC.</p>
                                                <p>
                                                    7. Interns will follow the advice given to them by NIC regarding
                                                    representations to third parties.</p>
                                                <p>
                                                    8. In general, an Intern may not interact with or represent NIC vis-à-vis third parties. However, some Interns may specifically be
                                                    authorized to interact with third parties on behalf of NIC depending
                                                    on
                                                    the nature of their roles and responsibilities.</p>
                                                <p>
                                                    9. No Intern shall interact with or represent NIC to the media
                                                    (print
                                                    and electronic).</p>
                                                <p>
                                                    10. Interns will conduct themselves professionally in their
                                                    relationship
                                                    with NIC and the public in general.</p>
                                                <p>
                                                    11. Interns are required to be present at NIC premises and follow
                                                    the
                                                    Office timings, unless otherwise permitted by the Supervisor/Mentor
                                                    in
                                                    writing.</p>
                                                <p>
                                                    12. The Intern has to make his/ her own accommodation arrangement
                                                    during
                                                    the internship.</p>
                                                <p>
                                                    13. Library facility at NIC is limited to referencing only;
                                                    borrowing of
                                                    books/journals is not extended to the Interns.</p>
                                                <p>
                                                    14. In the event of unsatisfactory performance, the concerned Intern
                                                    may
                                                    be advised by NIC to discontinue the project work, before the
                                                    completion
                                                    of the term of internship.
                                                </p>
                                            </div>
                                            <div class="row mt-4">
                                                <div class="col-6 col-lg-4 form-group" style="margin-left:25px;">
                                                    <input style="width:20px;height:20px" type="checkbox"
                                                        id="selfdeclaration" name="selfdeclaration" value="1"> I Agree 
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    {{-- <br /> --}}


                                 

                     




                        </form>
        
</fieldset>
<div class="row my-4">

<div class="col-md-6 text-left">

    <a href="{{ route('internship.step3') }}"
        class="btn btn-danger pull-right">Previous</a>

</div>


<div class="col-md-6 text-right">

    <button  class="btn btn-primary" id="finalformsubmit">Save and Preview</button>
 

</div>

</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<div class="modal CustomModal userdetails" id="userdetails">
    <div class="modal-dialog modal-lg" id="modaldetail">
        <div class="modal-content" id="userdetailscontent">
            <div class="modal-header">
                <h4 class="modal-title text-3d">Form Details</h4> 
             
                <button type="button" class="btn-close" data-mdb-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body"> @csrf 
                <div class="container-fluid mb-4">
                    <h2 class="fs-title text-start">Personal Details                             
                        <a href="{{ route('internship.dashboard') }}" class="btn btn-success mx-3">
                        Edit
                        </a>
                    </h2>
                </div>
                <hr>
                <div class="row lastModalRows">
                    <div class="col-6 col-lg-6 form-group">
                        <div id="sessiondiv" class="sessiondiv fw-bold">Applying
                            for Session </div>
                      
                        Summer
                    </div>
                    <div class="col-6 col-lg-6 form-group">
                        <div id="sessionyeardiv" class="sessionyeardiv fw-bold">Session Year </div>
                        {{-- <select id="sessionyear" name="sessionyear" class="form-control inpt form-select txt_box" placeholder="*" value="" disabled>
                            <option value="2022" selected>2022</option>
                        </select> --}}
                        2022
                    </div>
                    <div class="col-6 col-lg-6 form-group">
                        <div id="nationalitydiv" class="nationalitydiv fw-bold">Nationality </div>
                   
                        Indian
                    </div>
                    <div class="col-6 col-lg-6 d-none d-md-block"></div>
                    <div class="col-6 col-lg-6 form-group">
                        <div id="applicantnamediv" class="applicantnamediv fw-bold">Applicant Name 
                            {{-- <span class="text-danger">*</span> --}}
                        </div>
                     
                        {{auth('internship_users')->user()->fname}}
                    </div>
                    <div class="col-6 col-lg-6 form-group">
                        <div id="dobdiv" class="dobdiv fw-bold">Date Of Birth</div>
                      
                        {{auth('internship_users')->user()->dob}}
                    </div>
                    <div class="col-6 col-lg-6 form-group">
                        <div id="mobnumdiv" class="mobnumdiv fw-bold">Mobile Number </div>
                       
                        *******{{substr(auth('internship_users')->user()->mobile,-4)}}
                    </div>
                    <div class="col-6 col-lg-6 form-group">
                        <div id="emaildiv" class="emaildiv fw-bold">Email </div>
                      
                       {{auth('internship_users')->user()->email}}
                    </div>
                    <div class="col-6 col-lg-6 form-group">
                        <div id="genderdiv" class="genderdiv fw-bold">Gender</div>
                            @switch(auth('internship_users')->user()->gender)
                                @case(1)
                                    Male
                                    @break
                                @case(2)
                                    Female
                                    @break
                                @case(3)
                                    Other
                                    @break
                            
                                @default 
                            @endswitch
                        {{-- <select id="gender" name="gender" class="form-control inpt" placeholder="" value="" disabled>
                            <option value="1" {{ auth('internship_users')->user()->gender == '1' ? 'selected' : '' }}>
                                Male</option>
                            <option value="2" {{ auth('internship_users')->user()->gender == '2' ? 'selected' : '' }}>
                                Female</option>
                            <option value="40" {{ auth('internship_users')->user()->gender == '3' ? 'selected' : '' }}>
                                Other</option>
                        </select> --}}
                    </div>
                    <div class="col-6 col-lg-6 d-none d-md-block"></div>
                     <div class="col-6 col-lg-6 form-group">
                        <div id="dobdiv" class="dobdiv fw-bold">Father Name </div>
                  
                        {{auth('internship_users')->user()->father_name}}
                    </div>
                    <div class="col-6 col-lg-6 form-group">
                        <div id="dobdiv" class="dobdiv fw-bold">Mother Name </div>
                     
                        {{auth('internship_users')->user()->mother_name}}
                    </div> 
                    <?php
                    $state = DB::table('state')->select('state_id', 'state_title')->where('state_id',auth('internship_users')->user()->state_id)->first();
                    //put state from this query here
                    $district = DB::table('district')->select('districtid', 'district_title')->where('districtid',auth('internship_users')->user()->dist_id)->first();

                    ?>
                    <div class="col-6 col-lg-6 form-group">
                        <div id="statediv" class="statediv fw-bold">State 
                            {{-- <span class="text-danger">*</span> --}}
                        </div>
                        {{$state->state_title}}
                        {{-- <select id="state" name="state" class="form-control inpt txt_box" placeholder="*" value="" disabled>

                            <option value="0" style="border-botom:1px solid red">Please
                                Select</option>
                            @foreach($state as $statedata)

                            <option style="" value="{{$statedata->state_id}}" {{ auth('internship_users')->user()->state_id == $statedata->state_id ? 'selected' : '' }}>
                                {{$statedata->state_title}}
                            </option>

                            @endforeach

                        </select> --}}
                    </div>
                    <div class="col-6 col-lg-6 form-group">
                        <div id="" class="fw-bold">District 
                            {{-- <span class="text-danger">*</span> --}}
                        </div>
                            {{$district->district_title}}

                        {{-- <select id="district" name="district" class="form-control inpt
                                txt_box" placeholder="*" value="" disabled>

                            <option value="0" style="border-botom:1px solid red">Please
                                Select</option>
                            @foreach($district as $districtdata)

                            <option style="" value="{{$districtdata->districtid}}" {{ auth('internship_users')->user()->dist_id == $districtdata->districtid ? 'selected' : '' }}>
                                {{$districtdata->district_title}}
                            </option>

                            @endforeach

                        </select> --}}
                    </div>
                    <div class="col-6 col-lg-6 form-group">
                        <div id="adress1div" class="adress1div fw-bold">Address
                            {{-- <span class="text-danger">*</span> --}}
                        </div>
                        {{auth('internship_users')->user()->adress1}}
                        <br>
                        {{auth('internship_users')->user()->adress2}}
                        <br>
                        Pincode:&nbsp;{{auth('internship_users')->user()->pin}}
                        {{-- <textarea type="text" id="adress1" name="adress1" class="form-control inpt alfa_num" placeholder="Enter Address *" disabled> {{auth('internship_users')->user()->adress1}} {{auth('internship_users')->user()->adress2}} Pincode:-{{auth('internship_users')->user()->pin}}

                        </textarea> --}}
                    </div>
                    <div class="col-6 col-lg-6 form-group text-truncate">
                        <div id="" class="fw-bold">
                            Statement
                            of Purpose
                            {{-- <span class="text-danger">*</span> --}}
                        </div>
                    
                        {{auth('internship_users')->user()->statement_purpose}}
                    </div>
                 
                </div>
                <div class="container-fluid my-4">
                    <h2 class="fs-title text-start">Academic Details                             
                        <a href="{{  route('internship.step2') }}" class="btn btn-success mx-3">
                        Edit
                        </a>
                    </h2>
                </div>
                <hr>
                <div class="row">
                    <?php
                    $administrationdetails   = DB::table('internship_academic_details')
                    
                        ->join('internship_degree', 'internship_degree.id', '=', 'internship_academic_details.degree')
                        ->where('user_id', auth('internship_users')->user()->id)->whereNotIn('internship_degree.id', [19, 20])
                        ->get();
                    
                    $edupattern   = DB::table('internship_edupattern')
                        ->where('id', $administrationdetails[0]->edu_pattern)
                        ->get();
                    
                    ?>
                    <div class="row mb-4">
                        <div class="col-6 col-lg-6 form-group">
                            <div id="dobdiv" class="dobdiv fs-title fs-5 text-start">Education Pattern</div>
                       
                            <div class="fw-bold">{{$edupattern[0]->name}}</div>
                        </div>
                    </div>
                    
                    <?php
                    
                    foreach ($administrationdetails as $administrationval) {
                    
                    ?>
                        <br />
                    
                        <div class="row mt-4">
                            <div class="col-12 col-lg-12 form-group">
                                    <div class="fw-bold my-2">{{$administrationval->name}}</div>
                                <div class="row ">
                                    <div class="col-3 col-lg-3 form-group">
                                        <div id="dobdiv" class="dobdiv fw-light text-decoration-underline">Name of Institute</div>
                                      
                                        {{$administrationval->institute_name}}
                                    </div>
                                    <div class="col-2 col-lg-2 form-group">
                                        <div id="dobdiv" class="dobdiv fw-light text-decoration-underline">Passing Year</div>
                                       
                                        {{$administrationval->passing_year}}
                                    </div>
                             
                                <?php if ($administrationval->marks_category == '2') {
                                    $marks_category = 'CGPA';
                                } else {
                                    $marks_category = 'Percentage';
                                }
                                ?>
                               
                                    <div class="col-2 col-lg-2 form-group">
                                        <div id="dobdiv" class="dobdiv fw-light text-decoration-underline">Marks Category</div>
                                       
                                        {{$marks_category}}
                                    </div>
                                    <div class="col-2 col-lg-2 form-group">
                                        <div id="dobdiv" class="dobdiv fw-light text-decoration-underline">Marks</div>
                                       
                                        {{$administrationval->marks}}
                                    </div>
                                    <div class="col-2 col-lg-2 form-group">
                                        <div id="dobdiv" class="dobdiv fw-light text-decoration-underline">Stream</div>
                                  
                                        {{$administrationval->stream}}
                                     </div>
                                    
                                  
                                </div>
                            </div>
                        </div>
                      
                    <?php } ?>

                </div>
                <div class="container-fluid my-4">
                    <h2 class="fs-title text-start">Current University Details                             
                        <a href="{{  route('internship.step2') }}" class="btn btn-success mx-3">
                        Edit
                        </a>
                    </h2>
                </div>
                <hr>
                <div class="row">

                    <?php 
                        if(auth('internship_users')->user()->institute_category=="1"){
                        $institute_category="Institute of National Importance";
                        }
                        if(auth('internship_users')->user()->institute_category=="2"){
                            $institute_category="Central/State Universities";
                        }
                        if(auth('internship_users')->user()->institute_category=="3"){
                            $institute_category="Private Universities";
                        }
                    
                    ?>
                    <div class="row" >
                        <div class="col-6 col-lg-6 form-group my-1">
                            <div id="dobdiv" class="dobdiv fw-bold">Institute Category</div>
                     
                            {{$institute_category}}
                        </div>

                        <div class="col-6 col-lg-6 form-group my-1">
                            <div id="dobdiv" class="dobdiv fw-bold">Name Of the Institute/University</div>
                      
                            {{auth('internship_users')->user()->institute_name}}
                        </div>
                        <div class="col-6 col-lg-6 form-group my-1">
                            <div id="dobdiv" class="dobdiv fw-bold">Institute Address</div>
                      
                            {{auth('internship_users')->user()->institute_adress}}
                        </div>

                        <div class="col-6 col-lg-6 form-group my-1">
                            <div id="dobdiv" class="dobdiv fw-bold">Institute
                                                                                Telephone</div>
                     
                            {{auth('internship_users')->user()->institue_telephone}}
                        </div>
                    </div>
                </div>
                <div class="container-fluid my-4">
                    <h2 class="fs-title text-start">Reference Details                             
                        <a href="{{  route('internship.step2') }}" class="btn btn-success mx-3">
                        Edit
                        </a>
                    </h2>
                </div>
                <hr>
             

                    <?php

                    $referencedetails   = DB::table('internship_refrences')
                        ->where('user_id', auth('internship_users')->user()->id)
                        ->get();
                    ?>


              @foreach ($referencedetails as $referencedetailsval)
                <br />
                <div class="col-12 row p-0 mb-4">
                    <div class="col-12 ">
                        <div class="fs-title fs-5 text-start">Reference {{$loop->index+1}}</div>
                    </div>
                    <div class="col-6  col-lg-3 form-group">
                        <div id="" class="fw-bold">Name </div>
                       
                        {{$referencedetailsval->ref_name}}
                    </div>
                    <div class="col-6  col-lg-3 form-group">
                        <div id="" class="fw-bold">Designation</div>
                     
                        {{$referencedetailsval->ref_designation}}
                    </div>
                    <div class="col-6  col-lg-3 form-group">
                        <div id="" class="fw-bold">Mobile </div>
                     
                        {{$referencedetailsval->ref_mobile}}
                    </div>
                    <div class="col-6  col-lg-3 form-group">
                        <div id="" class="fw-bold">Email </div>
                       
                        {{$referencedetailsval->ref_email}}
                    </div>

                </div>
              @endforeach

              
                <div class="container-fluid my-4">
                    <h2 class="fs-title text-start">Project Preferences                             
                        <a href="{{  route('internship.step3') }}" class="btn btn-success mx-3">
                        Edit
                        </a>
                    </h2>
                </div>
                <hr>
               
                    <?php
                 $prefences=DB::table('internship_prferences')
    ->join('internship_pref_details', 'internship_prferences.preference_head_id', '=', 'internship_pref_details.pref_id')
    ->select('pref_name','pref_state_id')->where('internship_u_id',auth('internship_users')->user()->id
)->get();
                    
                    
                    $k=0;
                        
                        foreach ($prefences as $prefdetailsval) {
							
							$statename=DB::table('internship_pref_state')
        ->select('state_name')->where('state_id',$prefdetailsval->pref_state_id)
			->get();
	$prefencesname=$prefdetailsval->pref_name;
	$prefencestate=$statename[0]->state_name;
				$k++;	
                        
                        ?>
                            <br />
                            <br />
                            <div class="row mb-3 ">
                        
                  
                        
                                <div class="col-6 col-lg-6 form-group ">
                                    <div id="" class="fw-bold">Area of Project </div>
                                 
                                    {{$prefencesname}}
                                </div>
                                <div class="col-6 col-lg-6 form-group ">
                                    <div id="" class="fw-bold">location</div>
                                 
                                    {{$prefencestate}}
                                </div>
                            </div>
                        
                        
                        <?php } ?>
            

              
                <div class="row my-4">
                    <div class="col-4 d-flex justify-content-center">
                        <button type="button" class="btn btn-danger" id="formDownloadBtn">Download as PDF</button>
                    </div>
                    <div class="col-4 offset-4 d-flex justify-content-center">
                      
                            <button class="btn btn-primary" id="finalsubmit">Submit</button>
                           
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal-body" id="confirmModal" style="display: none; width:1500px;"> @csrf 
    <div class="container-fluid mb-4">
        <h2 class="fs-title text-start">Personal Details                             
            <a href="{{ route('internship.dashboard') }}" data-html2canvas-ignore="true"
 class="btn btn-success mx-3">
            <i class="far fa-edit fs-5"></i>
            </a>
        </h2>
    </div>
    <hr>
    <div class="row lastModalRows">
        <div class="col-6 col-lg-6 form-group">
            <div id="sessiondiv" class="sessiondiv fw-bold">Applying
                for Session </div>
            {{-- <select id="session" name="session" class="form-control inpt form-select" placeholder="" value="" disabled>
                <option value="1" selected>Summer</option>
                <option value="2">Winter</option>
            </select> --}}
            Summer
        </div>
        <div class="col-6 col-lg-6 form-group">
            <div id="sessionyeardiv" class="sessionyeardiv fw-bold">Session Year </div>
            {{-- <select id="sessionyear" name="sessionyear" class="form-control inpt form-select txt_box" placeholder="*" value="" disabled>
                <option value="2022" selected>2022</option>
            </select> --}}
            2022
        </div>
        <div class="col-6 col-lg-6 form-group">
            <div id="nationalitydiv" class="nationalitydiv fw-bold">Nationality </div>
            {{-- <input type="text" id="nationality" name="nationality" class="form-control inpt" placeholder="" value="Indian" Disabled /> --}}
            Indian
        </div>
        <div class="col-6 col-lg-6 d-none d-md-block"></div>
        <div class="col-6 col-lg-6 form-group">
            <div id="applicantnamediv" class="applicantnamediv fw-bold">Applicant Name 
                {{-- <span class="text-danger">*</span> --}}
            </div>
            {{-- <input type="text" id="applicantname" name="applicantname" class="form-control inpt txt_box" placeholder="*" value="{{auth('internship_users')->user()->fname}}" disabled /> --}}
            {{auth('internship_users')->user()->fname}}
        </div>
        <div class="col-6 col-lg-6 form-group">
            <div id="dobdiv" class="dobdiv fw-bold">Date Of Birth</div>
            {{-- <input type="text" id="dob" name="dob" class="form-control inpt" disabled placeholder="yyyy-mm-dd" value="{{auth('internship_users')->user()->dob}}" /> --}}
            {{auth('internship_users')->user()->dob}}
        </div>
        <div class="col-6 col-lg-6 form-group">
            <div id="mobnumdiv" class="mobnumdiv fw-bold">Mobile Number </div>
            {{-- <input type="text" id="mobnum" name="mobnum" class="form-control inpt txt_box" value="{{auth('internship_users')->user()->mobile}}" disabled /> --}}
            *******{{substr(auth('internship_users')->user()->mobile,-4)}}
        </div>
        <div class="col-6 col-lg-6 form-group">
            <div id="emaildiv" class="emaildiv fw-bold">Email </div>
            {{-- <input type="text" id="emailid" name="emailid" class="form-control inpt" placeholder="" value="{{auth('internship_users')->user()->email}}" disabled /> --}}
            {{auth('internship_users')->user()->email}}
        </div>
        <div class="col-6 col-lg-6 form-group">
            <div id="genderdiv" class="genderdiv fw-bold">Gender</div>
                @switch(auth('internship_users')->user()->gender)
                    @case(1)
                        Male
                        @break
                    @case(2)
                        Female
                        @break
                    @case(3)
                        Other
                        @break
                
                    @default 
                @endswitch
            {{-- <select id="gender" name="gender" class="form-control inpt" placeholder="" value="" disabled>
                <option value="1" {{ auth('internship_users')->user()->gender == '1' ? 'selected' : '' }}>
                    Male</option>
                <option value="2" {{ auth('internship_users')->user()->gender == '2' ? 'selected' : '' }}>
                    Female</option>
                <option value="40" {{ auth('internship_users')->user()->gender == '3' ? 'selected' : '' }}>
                    Other</option>
            </select> --}}
        </div>
        <div class="col-6 col-lg-6 d-none d-md-block"></div>
            <div class="col-6 col-lg-6 form-group">
            <div id="dobdiv" class="dobdiv fw-bold">Father Name </div>
            {{-- <input type="text" id="fathername" name="fathername" class="form-control inpt txt_box name" placeholder="Enter Father name*" value="{{auth('internship_users')->user()->father_name}}" disabled /> --}}
            {{auth('internship_users')->user()->father_name}}
        </div>
        <div class="col-6 col-lg-6 form-group">
            <div id="dobdiv" class="dobdiv fw-bold">Mother Name </div>
            {{-- <input type="text" id="mothername" name="mothername" class="form-control inpt txt_box name" placeholder="Enter Mother name*" value="{{auth('internship_users')->user()->mother_name}}" disabled /> --}}
            {{auth('internship_users')->user()->mother_name}}
        </div> 
        <?php


        ?>
        <div class="col-6 col-lg-6 form-group">
            <div id="statediv" class="statediv fw-bold">State 
                {{-- <span class="text-danger">*</span> --}}
            </div>
            {{$state->state_title}}
            {{-- <select id="state" name="state" class="form-control inpt txt_box" placeholder="*" value="" disabled>

                <option value="0" style="border-botom:1px solid red">Please
                    Select</option>
                @foreach($state as $statedata)

                <option style="" value="{{$statedata->state_id}}" {{ auth('internship_users')->user()->state_id == $statedata->state_id ? 'selected' : '' }}>
                    {{$statedata->state_title}}
                </option>

                @endforeach

            </select> --}}
        </div>
        <div class="col-6 col-lg-6 form-group">
            <div id="" class="fw-bold">District 
                {{-- <span class="text-danger">*</span> --}}
            </div>
                {{$district->district_title}}

            {{-- <select id="district" name="district" class="form-control inpt
                    txt_box" placeholder="*" value="" disabled>

                <option value="0" style="border-botom:1px solid red">Please
                    Select</option>
                @foreach($district as $districtdata)

                <option style="" value="{{$districtdata->districtid}}" {{ auth('internship_users')->user()->dist_id == $districtdata->districtid ? 'selected' : '' }}>
                    {{$districtdata->district_title}}
                </option>

                @endforeach

            </select> --}}
        </div>
        <div class="col-6 col-lg-6 form-group">
            <div id="adress1div" class="adress1div fw-bold">Address
                {{-- <span class="text-danger">*</span> --}}
            </div>
            {{auth('internship_users')->user()->adress1}}
            <br>
            {{auth('internship_users')->user()->adress2}}
            <br>
            Pincode:&nbsp;{{auth('internship_users')->user()->pin}}
            {{-- <textarea type="text" id="adress1" name="adress1" class="form-control inpt alfa_num" placeholder="Enter Address *" disabled> {{auth('internship_users')->user()->adress1}} {{auth('internship_users')->user()->adress2}} Pincode:-{{auth('internship_users')->user()->pin}}

            </textarea> --}}
        </div>
        <div class="col-6 col-lg-6 form-group">
            <div id="" class="fw-bold">
                Statement
                of Purpose
                {{-- <span class="text-danger">*</span> --}}
            </div>
            {{-- <textarea type="text" id="" name="" class="form-control inpt" disabled>{{auth('internship_users')->user()->statement_purpose}}</textarea> --}}
            {{auth('internship_users')->user()->statement_purpose}}
        </div>
        <!-- <div class="col-6 col-lg-6 d-flex flex-column align-content-center form-group"><div class="fw-bold">Photo</div><img src="{{route('viewimage')}}?id={{auth('internship_users')->user()->photo}}" id="img_url" alt="your image" style="display:block"></div>
        <div class="col-6 col-lg-6 d-flex flex-column align-content-center form-group"><div class="fw-bold">Sign</div><img src="{{route('viewimage')}}?id={{auth('internship_users')->user()->sign}}" id="sign_url" alt="your image" style="display:block"></div> -->
    </div>
    <div class="container-fluid my-4">
        <h2 class="fs-title text-start">Academic Details                             
            <a href="{{  route('internship.step2') }}" data-html2canvas-ignore="true"
 class="btn btn-success mx-3">
            <i class="far fa-edit fs-5"></i>
            </a>
        </h2>
    </div>
    <hr>
    <div class="row">
        <?php

        
        ?>
        <div class="row mb-4">
            <div class="col-6 col-lg-6 form-group">
                <div id="dobdiv" class="dobdiv fs-title fs-5 text-start">Education Pattern</div>
                {{-- <input type="text" id="dob" name="dob" class="form-control inpt" disabled placeholder="yyyy-mm-dd" value="{{$edupattern[0]->name}}" /> --}}
                <div class="fw-bold">{{$edupattern[0]->name}}</div>
            </div>
        </div>
        
        <?php
        
        foreach ($administrationdetails as $administrationval) {
        
        ?>
            <br />
        
            <div class="row mt-4">
                <div class="col-12 col-lg-12 form-group">
                        <div class="fw-bold my-2">{{$administrationval->name}}</div>
                    <div class="row ">
                        <div class="col-3 col-lg-3 form-group">
                            <div id="dobdiv" class="dobdiv fw-light text-decoration-underline">Name of Institute</div>
                            {{-- <input type="text" id="dob" name="dob" class="form-control inpt" disabled placeholder="yyyy-mm-dd" value="{{$administrationval->institute_name}}" /> --}}
                            {{$administrationval->institute_name}}
                        </div>
                        <div class="col-2 col-lg-2 form-group">
                            <div id="dobdiv" class="dobdiv fw-light text-decoration-underline">Passing Year</div>
                            {{-- <input type="text" id="dob" name="dob" class="form-control inpt" disabled placeholder="yyyy-mm-dd" value="{{$administrationval->passing_year}}" /> --}}
                            {{$administrationval->passing_year}}
                        </div>
                    {{-- </div> --}}
                    <?php if ($administrationval->marks_category == '2') {
                        $marks_category = 'Percentage';
                    } else {
                        $marks_category = 'CGPA';
                    }
                    ?>
                    {{-- <div class="row"> --}}
                        <div class="col-2 col-lg-2 form-group">
                            <div id="dobdiv" class="dobdiv fw-light text-decoration-underline">Marks Category</div>
                            {{-- <input type="text" id="dob" name="dob" class="form-control inpt" disabled placeholder="yyyy-mm-dd" value="{{$marks_category}}" /> --}}
                            {{$marks_category}}
                        </div>
                        <div class="col-2 col-lg-2 form-group">
                            <div id="dobdiv" class="dobdiv fw-light text-decoration-underline">Marks</div>
                            {{-- <input type="text" id="dob" name="dob" class="form-control inpt" disabled placeholder="yyyy-mm-dd" value="{{$administrationval->marks}}" /> --}}
                            {{$administrationval->marks}}
                        </div>
                        <div class="col-2 col-lg-2 form-group">
                            <div id="dobdiv" class="dobdiv fw-light text-decoration-underline">Stream</div>
                        {{-- <input type="text" id="dob" name="dob" class="form-control inpt" disabled placeholder="yyyy-mm-dd" value="{{$administrationval->stream}}" /> --}}
                            {{$administrationval->stream}}
                            </div>
                        
                            <!-- <div class="col-2 col-lg-2 form-group">
                                <a target="_blank" class="btn btn-warning mt-2 mx-1" href="{{route('viewfile')}}?id={{$administrationval->certificates}}">view certificate</a>
                                <?php
                                if($administrationval->cgpatopercent !=""){ ?>
                                <a target="_blank" class="btn btn-warning mt-2 mx-1" href="{{route('viewfile')}}?id={{$administrationval->cgpatopercent}}">view CGPA certificate</a>
                                
                                <?php } ?>
                            </div> -->
                    </div>
                </div>
            </div>
            {{-- <div class="col-6 d-flex justify-content-center">
                <hr class="w-50">
            </div> --}}
        <?php } ?>

    </div>
    <div class="container-fluid my-4">
        <h2 class="fs-title text-start">Current University Details                             
            <a href="{{  route('internship.step2') }}" data-html2canvas-ignore="true"
 class="btn btn-success mx-3">
            <i class="far fa-edit fs-5"></i>
            </a>
        </h2>
    </div>
    <hr>
    <div class="row">

        <?php 
            if(auth('internship_users')->user()->institute_category=="1"){
            $institute_category="Institute of National Importance";
            }
            if(auth('internship_users')->user()->institute_category=="2"){
                $institute_category="Central/State Universities";
            }
            if(auth('internship_users')->user()->institute_category=="3"){
                $institute_category="Private Universities";
            }
        
        ?>
        <div class="row" >
            <div class="col-6 col-lg-6 form-group my-1">
                <div id="dobdiv" class="dobdiv fw-bold">Institute Category</div>
            {{-- <input type="text" id="dob" name="dob" class="form-control inpt" disabled
                placeholder="yyyy-mm-dd"
                value="{{$institute_category}}" /> --}}
                {{$institute_category}}
            </div>

            <div class="col-6 col-lg-6 form-group my-1">
                <div id="dobdiv" class="dobdiv fw-bold">Name Of the Institute/University</div>
            {{-- <input type="text" id="dob" name="dob" class="form-control inpt" disabled
                placeholder="yyyy-mm-dd"
                value="{{auth('internship_users')->user()->institute_name}}" /> --}}
                {{auth('internship_users')->user()->institute_name}}
            </div>
            <div class="col-6 col-lg-6 form-group my-1">
                <div id="dobdiv" class="dobdiv fw-bold">Institute Address</div>
            {{-- <input type="text" id="dob" name="dob" class="form-control inpt" disabled
                placeholder="yyyy-mm-dd"
                value="{{auth('internship_users')->user()->institute_adress}}" /> --}}
                {{auth('internship_users')->user()->institute_adress}}
            </div>

            <div class="col-6 col-lg-6 form-group my-1">
                <div id="dobdiv" class="dobdiv fw-bold">Institute
                                                                    Telephone</div>
            {{-- <input type="text" id="dob" name="dob" class="form-control inpt" disabled
                placeholder="yyyy-mm-dd"
                value="{{auth('internship_users')->user()->institue_telephone}}" /> --}}
                {{auth('internship_users')->user()->institue_telephone}}
            </div>
        </div>
    </div>
    <div class="container-fluid my-4">
        <h2 class="fs-title text-start">Reference Details                             
            <a href="{{  route('internship.step2') }}" data-html2canvas-ignore="true"
 class="btn btn-success mx-3">
            <i class="far fa-edit fs-5"></i>
            </a>
        </h2>
    </div>
    <hr>
    {{-- <div class="row"> --}}

        <?php

   
        ?>


    @foreach ($referencedetails as $referencedetailsval)
    <br />
    <div class="col-12 row p-0 mb-4">
        <div class="col-12 ">
            <div class="fs-title fs-5 text-start">Reference {{$loop->index+1}}</div>
        </div>
        <div class="col-6  col-lg-3 form-group">
            <div id="" class="fw-bold">Name </div>
            {{-- <input type="text" id="" name="" class="form-control inpt" disabled value="{{$referencedetailsval->ref_name}}" /> --}}
            {{$referencedetailsval->ref_name}}
        </div>
        <div class="col-6  col-lg-3 form-group">
            <div id="" class="fw-bold">Designation</div>
            {{-- <input type="text" id="" name="" class="form-control inpt" disabled value="{{$referencedetailsval->ref_designation}}" /> --}}
            {{$referencedetailsval->ref_designation}}
        </div>
        <div class="col-6  col-lg-3 form-group">
            <div id="" class="fw-bold">Mobile </div>
            {{-- <input type="text" id="" name="" class="form-control inpt" disabled value="{{$referencedetailsval->ref_mobile}}" /> --}}
            {{$referencedetailsval->ref_mobile}}
        </div>
        <div class="col-6  col-lg-3 form-group">
            <div id="" class="fw-bold">Email </div>
            {{-- <input type="text" id="" name="" class="form-control inpt" disabled value="{{$referencedetailsval->ref_email}}" /> --}}
            {{$referencedetailsval->ref_email}}
        </div>

    </div>
    @endforeach

    {{-- </div> --}}
    <div class="container-fluid my-4">
        <h2 class="fs-title text-start">Project Preferences                             
            <a href="{{  route('internship.step3') }}" data-html2canvas-ignore="true"
 class="btn btn-success mx-3">
            <i class="far fa-edit fs-5"></i>
            </a>
        </h2>
    </div>
    <hr>
    {{-- <div class="row"> --}}
        <?php

        
        
        
        
            
            foreach ($prefences as $prefdetailsval) {
            	$statename=DB::table('internship_pref_state')
        ->select('state_name')->where('state_id',$prefdetailsval->pref_state_id)
			->get();
	$prefencesname=$prefdetailsval->pref_name;
	$prefencestate=$statename[0]->state_name;
				$k++;	
            ?>
 
                <div class="row mb-3 ">
            
            
            
                    <div class="col-6 col-lg-6 form-group ">
                        <div id="" class="fw-bold">Area of Project </div>
                        {{-- <input type="text" id="" name="" class="form-control inpt" disabled value="{{$prefdetailsval->pref_name}}" /> --}}
                        {{$prefencesname}}
                    </div>
                    <div class="col-6 col-lg-6 form-group ">
                        <div id="" class="fw-bold">location</div>
                        {{-- <input type="text" id="" name="" class="form-control inpt" disabled value="{{$prefdetailsval->state_name}}" /> --}}
                        {{$prefencestate}}
                    </div>
                </div>
                <br />
            <?php } ?>
    {{-- </div> --}}

        <div class="row my-4" data-html2canvas-ignore="true"
>
        <div class="col-4 offset-8 d-flex justify-content-center">
            {{-- <div class="form-group" style="padding-bottom:10">  --}}
                <button class="btn btn-primary" id="finalsubmit">Submit</button>
            {{-- </div> --}}
        </div>
    </div>
</div>
@endsection

@push('custom-scripts')
<script>

$('#formDownloadBtn').on('click',function(){
    $('#confirmModal').toggle();
    html2canvas($('#confirmModal'), {
        onrendered: function (canvas) {
            var data = canvas.toDataURL();
            var docDefinition = {
                
                pageSize: {
                    width: 1500,
                    height: 2800,
                },                
                pageMargins: [ 0, 0, 0, 0 ],
                content: [{
                    image: data,
                    width: 1500,
                    
                }]
            };
            pdfMake.createPdf(docDefinition).open("form.pdf");
            $('#confirmModal').toggle();
        }
    });
});

$(document).ready(function() {
    
    $("#finalformsubmit").click(function(e) {
      
        var userid=$('#userid').val();
		
        if ($("input[name='selfdeclaration']:checked").val()) {
            var url_route = "{{route('internship.userdetails')}}";
            $.ajax({
            url: url_route,
            data: {
                userid: userid,
                _token: "{{csrf_token()}}"
            },
            dataType: 'json',
            type: 'post',

            success: function(data) {
                if (data.message) {
                    $("#applicantname").val(data.message[0]['fname']);
                } else {
                    swal("something Went wrong", "", "warning");
                }

            },
            error: function() {
                swal("something Went wrong", "", "warning");
            }
        });




            $('#userdetails').modal('show');
         
           

        } else {
            swal("Please check Self declaration", "", "warning");
        }

    });
    });

   
$("#finalsubmit").click(function(e) {
   
        var userid = $("#userid").val();
		
        var redirect_url = "{{route('internship.dashboard')}}";
        var url_route = "{{route('internship.finalsubmit')}}";
        debugger;
        e.preventDefault();
        swal({		
	title: "Are you sure?",		
	text: "Your application will be submitted and you can not make further change.",		
	type: "warning",		
	showCancelButton: true,		
	confirmButtonColor: "#DD6B55",		
	confirmButtonText: "Yes",		
	cancelButtonText: "No"	}).then(function(result) {
	  if (result.value) {
	
        $.ajax({
            url: url_route,
            data: {
                userid: userid,
                _token: "{{csrf_token()}}"
            },
            dataType: 'json',
            type: 'post',

            success: function(data) {
                if (data.message == 'success') {
                    window.location = redirect_url;
                } else {
                    swal("something Went wrong", "", "warning");
                }

            },
            error: function() {
                swal("something Went wrong", "", "warning");
            }
        });
    
        
			
	  } else {
		swal("", "Your filled up application is available for edit", "");
	  }
	



});
});



$('.close').click(function() {
    $('#userdetails').modal('hide');
});

</script>
<script type="text/javascript">




var has_error = {{  $errors -> count() > 0 ? 'true' : 'false'}}
if (has_error) {
    swal({
        title: 'Errors',
        type: 'error',
        html: $("#controlererror").html(),
        showClosebutton: true,

    })
}
</script>

@endpush