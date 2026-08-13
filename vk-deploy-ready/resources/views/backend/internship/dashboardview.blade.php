@extends('backend.internship.internship-dashboard')
@push('after-styles')
<style>
.col-lg-6 {
    flex: 0 0 auto;
    width: 50%;
    border: 1px solid #6d8de3;
    text-align: left;
    padding-left: 5%;
}
</style>
@endpush

@section('content')


<div class="container-fluid vh-100" id="grad1" style="margin-top:calc(var(--header-height))">
    <div class="row justify-content-center mt-0">
        <div class="col-11 col-sm-6 col-md-12 col-lg-12 text-center p-0 mt-3 mb-2 maindiv">
            <div class="card px-0 pt-4 pb-0 mt-3 mb-3">
                <h2 style="text-align:center"><strong>Digital India Internship Summer (2022)</strong></h2>
               
                 <div class="modal-body"> @csrf 
                <div class="container-fluid mb-4">
                    <h2 class="fs-title text-start">Personal Details                             
                      
                    </h2>
                </div>
                <hr>
                <div class="row lastModalRows">
                    <div class="col-12 col-lg-6 form-group">
                        <div id="sessiondiv" class="sessiondiv fw-bold">Applying
                            for Session:- &nbsp  Summer</div>
                       
                       
                    </div>
                    <div class="col-12 col-lg-6 form-group">
                        <div id="sessionyeardiv" class="sessionyeardiv fw-bold">Session Year:- &nbsp
                        2022 </div>
                       
                    </div>
                    <div class="col-12 col-lg-6 form-group">
                        <div id="nationalitydiv" class="nationalitydiv fw-bold">Nationality:- Indian </div>
                       
                        
                    </div>
                    <div class="col-12 col-lg-6 d-none d-md-block"></div>
                    <div class="col-12 col-lg-6 form-group">
                        <div id="applicantnamediv" class="applicantnamediv fw-bold">Applicant Name:- {{auth('internship_users')->user()->fname}} 
                          
                        </div>
                       
                        
                    </div>
                    <div class="col-12 col-lg-6 form-group">
                        <div id="dobdiv" class="dobdiv fw-bold">Date Of Birth:-{{auth('internship_users')->user()->dob}}</div>
  
                        
                    </div>
                    <div class="col-12 col-lg-6 form-group">
                        <div id="mobnumdiv" class="mobnumdiv fw-bold">Mobile Number:-   *******{{substr(auth('internship_users')->user()->mobile,-4)}} </div>
                       
                      
                    </div>
                    <div class="col-12 col-lg-6 form-group">
                        <div id="emaildiv" class="emaildiv fw-bold">Email :- {{auth('internship_users')->user()->email}} </div>
                    
                        
                    </div>
                    <div class="col-12 col-lg-6 form-group">
                        <div id="genderdiv" class="genderdiv fw-bold">Gender:- @switch(auth('internship_users')->user()->gender)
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
                            @endswitch</div>
                            
                        
                    </div>
                    <div class="col-12 col-lg-6 d-none d-md-block"></div>
                    <div class="col-12 col-lg-6 form-group">
                        <div id="dobdiv" class="dobdiv fw-bold">Father Name:-  {{auth('internship_users')->user()->father_name}} </div>
                       
                       
                    </div>
                    <div class="col-12 col-lg-6 form-group">
                        <div id="dobdiv" class="dobdiv fw-bold">Mother Name:-  {{auth('internship_users')->user()->mother_name}} </div>
                      
                       
                    </div>
                    <?php
                    $state = DB::table('state')->select('state_id', 'state_title')->where('state_id',auth('internship_users')->user()->state_id)->first();
                    //put state from this query here
                    $district = DB::table('district')->select('districtid', 'district_title')->where('districtid',auth('internship_users')->user()->dist_id)->first();

                    ?>
                    <div class="col-12 col-lg-6 form-group">
                        <div id="statediv" class="statediv fw-bold">State:-{{$state->state_title}}
                           
                        </div>
                        
                       
                    </div>
                    <div class="col-12 col-lg-6 form-group">
                        <div id="" class="fw-bold">District:-  {{$district->district_title}} 
                          
                        </div>
                           

                       
                    </div>
                    <div class="col-12 col-lg-6 form-group">
                        <div id="adress1div" class="adress1div fw-bold">Address:- {{auth('internship_users')->user()->adress1}}
                        <br>
                        {{auth('internship_users')->user()->adress2}}
                        <br>
                        Pincode:&nbsp;{{auth('internship_users')->user()->pin}}
                         
                        </div>
                       
                       
                    </div>
                    <div class="col-12 col-lg-6 form-group">
                        <div id="" class="fw-bold">
                            Statement
                            of Purpose:-  {{auth('internship_users')->user()->statement_purpose}}
                           
                        </div>
                    
                       
                    </div>
                    <div class="col-12 col-lg-6 d-flex flex-column align-content-center form-group"><div class="fw-bold">Photo</div><img src="{{route('viewimage')}}?id={{auth('internship_users')->user()->photo}}" id="img_url" alt="your image" style="display:block"></div>
                    <div class="col-12 col-lg-6 d-flex flex-column align-content-center form-group"><div class="fw-bold">Sign</div><img src="{{route('viewimage')}}?id={{auth('internship_users')->user()->sign}}" id="sign_url" alt="your image" style="display:block"></div>
                </div>
                <div class="container-fluid my-4">
                    <h2 class="fs-title text-start">Academic Details                             
                        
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
                        <div class="col-12 col-lg-6 form-group">
                            <div id="dobdiv" class="dobdiv fs-title fs-5 text-start">Education Pattern:-  {{$edupattern[0]->name}}</div>
                          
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
                                    <div class="col-2 col-lg-2 form-group">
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
                                    
                                     <div class="col-2 col-lg-2 form-group">
                                         <a target="_blank" class="btn btn-warning mt-2 mx-1" href="{{route('viewfile')}}?id={{$administrationval->certificates}}">view certificate</a>
                                         <?php
                                         if($administrationval->cgpatopercent !=""){ ?>
                                          {{-- <div class="col-2 col-lg-2 form-group"> --}}
                                              <a target="_blank" class="btn btn-warning mt-2 mx-1" href="{{route('viewfile')}}?id={{$administrationval->cgpatopercent}}">view cgpa certificate</a>
                                         
                                          {{-- </div> --}}
                                          <?php } ?>
                                     </div>
                                </div>
                            </div>
                        </div>
                        {{-- <div class="col-12 d-flex justify-content-center">
                            <hr class="w-50">
                        </div> --}}
                    <?php } ?>

                </div>
                <div class="container-fluid my-4">
                    <h2 class="fs-title text-start">Current University Details                             
                        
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
                        <div class="col-12 col-lg-6 form-group my-1">
                            <div id="dobdiv" class="dobdiv fw-bold">Institute Category:- {{$institute_category}}</div>
                      
                           
                        </div>

                        <div class="col-12 col-lg-6 form-group my-1">
                            <div id="dobdiv" class="dobdiv fw-bold">Name Of the Institute/University:-  {{auth('internship_users')->user()->institute_name}}</div>
                       
                           
                        </div>
                        <div class="col-12 col-lg-6 form-group my-1">
                            <div id="dobdiv" class="dobdiv fw-bold">Institute Address:-  {{auth('internship_users')->user()->institute_adress}}</div>
                      
                           
                        </div>

                        <div class="col-12 col-lg-6 form-group my-1">
                            <div id="dobdiv" class="dobdiv fw-bold">Institute Telephone:-  {{auth('internship_users')->user()->institue_telephone}}</div>
                       
                           
                        </div>
                    </div>
                </div>
                <div class="container-fluid my-4">
                    <h2 class="fs-title text-start">Reference Details                             
                       
                    </h2>
                </div>
                <hr>
                <div class="row">

                    <?php

                    $referencedetails   = DB::table('internship_refrences')
                        ->where('user_id', auth('internship_users')->user()->id)
                        ->get();
                    ?>


              @foreach ($referencedetails as $referencedetailsval)
                <br />
                <div class="row p-0 mb-4">
                    <div class="col-12 px-0">
                        <div class="fs-title fs-5 text-start">Reference {{$loop->index+1}}</div>
                    </div>
                    <div class="col-12 px-0 col-lg-3 form-group">
                        <div id="" class="fw-bold">Name:- {{$referencedetailsval->ref_name}} </div>
                       
                       
                    </div>
                    <div class="col-12 px-0 col-lg-3 form-group">
                        <div id="" class="fw-bold">Designation:- {{$referencedetailsval->ref_designation}}</div>
                       
                        
                    </div>
                    <div class="col-12 px-0 col-lg-3 form-group">
                        <div id="" class="fw-bold">Mobile:-{{$referencedetailsval->ref_mobile}} </div>
                      
                        
                    </div>
                    <div class="col-12 px-0 col-lg-3 form-group">
                        <div id="" class="fw-bold">Email:-  {{$referencedetailsval->ref_email}} </div>
                     
                       
                    </div>

                </div>
              @endforeach

                </div>
                <div class="container-fluid my-4">
                    <h2 class="fs-title text-start">Project Preferences                             
                        
                    </h2>
                </div>
                <hr>
                <div class="row">
                    <?php
                    $prefdetails   = DB::table('internship_prferences')
                        ->join('internship_pref_details', 'internship_prferences.preference_head_id', '=', 'internship_pref_details.pref_id')
                        ->join("internship_pref_state", function ($join) {
                            $join->on("internship_prferences.pref_state_id", "=", "internship_pref_state.state_id")
                                ->on("internship_prferences.preference_head_id", "=", "internship_pref_state.pref_id");
                        })
                        ->where('internship_prferences.internship_u_id', auth('internship_users')->user()->id)
                        ->get();
                    
                    
                    
                    
                        
                        foreach ($prefdetails as $prefdetailsval) {
                        
                        ?>
                            <br />
                            <br />
                            <div class="row mb-3 px-0">
                        
                        
                        
                                <div class="col-12 col-lg-6 form-group px-0">
                                    <div id="" class="fw-bold">Area of Project </div>
                                    {{-- <input type="text" id="" name="" class="form-control inpt" disabled value="{{$prefdetailsval->pref_name}}" /> --}}
                                    {{$prefdetailsval->pref_name}}
                                </div>
                                <div class="col-12 col-lg-6 form-group px-0">
                                    <div id="" class="fw-bold">location</div>
                                    {{-- <input type="text" id="" name="" class="form-control inpt" disabled value="{{$prefdetailsval->state_name}}" /> --}}
                                    {{$prefdetailsval->state_name}}
                                </div>
                            </div>
                        
                        
                        <?php } ?>
                </div>

                 <div class="row my-4">
                    <div class="col-4 offset-8 d-flex justify-content-center">
                        {{-- <div class="form-group" style="padding-bottom:10">  --}}
                            <button class="btn btn-primary" id="finalsubmit">Save</button>
                        {{-- </div> --}}
                    </div>
                </div>
            </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('custom-scripts')



@endpush
