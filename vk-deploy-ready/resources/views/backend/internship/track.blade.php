@extends('backend.internship.internship-dashboard')
@push('after-styles')
<style>
.tooltip {
  position: relative;
  display: inline-block;
  border-bottom: 1px dotted black;
}

.tooltip .tooltiptext {
  visibility: hidden;
  width: 120px;
  background-color: black;
  color: #fff;
  text-align: center;
  border-radius: 6px;
  padding: 5px 0;
  
  
  position: absolute;
  z-index: 1;
  bottom: 100%;
  left: 50%;
  margin-left: -60px;
}

.tooltip:hover .tooltiptext {
  visibility: visible;
}
.btnmargin{
	margin-left:4px;
	margin-top:4px;
}
</style>
@endpush


@section('content')

<div class="container-fluid vh-100" id="grad1" style="margin-top:calc(var(--header-height))">
    <div class="row justify-content-center mt-0">
        <div class="col-11 col-sm-6 col-md-12 col-lg-12 text-center p-0 mt-3 mb-2 maindiv">
            <div class="card px-0 pt-4 pb-0 mt-3 mb-3">
                <h2 style="text-align:center"><strong class="fs-4">Application for Digital India Internship (Summer 2022)</strong></h2>
				
				  <div class="row">
                    <div class="col-md-12 mx-0">

                        <div class="container table-responsive">

                            <table class="table table-striped table-bordered mt-4" id="lessonInfo">
                    <thead>
                        <tr>
						   <td>Name </td>
							<td>Email </td>
							<td>Mobile </td>
                            <td>Reference Number</td>
							<td>Application Submitted </td>
							<td>Status </td>
							
                        </tr>
                    </thead>
                    <tbody>
					
					 <tr>
					   <td>{{auth('internship_users')->user()->fname}} </td>
							<td>{{auth('internship_users')->user()->email}} </td>
							<td>{{auth('internship_users')->user()->mobile}} </td>
                            <td>{{auth('internship_users')->user()->arn_no}}</td> 
							<td><a href="#" id="view"><button class="btn btn-primary"  title="View Application">View</button></a><a style="margin-left:1%" href="{{route('viewpdffile')}}?id={{base64_encode(auth('internship_users')->user()->id)}}" target="_blank" id="view" style="padding-left:2%"><button class="btn btn-info btnmargin"  title="Download Acknowledgement">Acknowledgement</button></a>@if(auth('internship_users')->user()->bank_ac_no!=0)<a href="#" id="viewbankdetails"><button class="btn btn-warning btnmargin"  title="View Application">View Bank Details</button></a>@endif @if(auth('internship_users')->user()->form_submit_value>=2)<a href="{{route('viewofferletter')}}?id={{base64_encode(auth('internship_users')->user()->offerletter)}}" target="_blank" id=""><button class="btn btn-secondary btnmargin"  title="View Application">Offer letter</button></a>@endif  @if(auth('internship_users')->user()->form_submit_value==5)<a href="{{route('viewconfirmation')}}?id={{base64_encode(auth('internship_users')->user()->confirmationletter)}}" target="_blank" id=""><button class="btn btn-success btnmargin"  title="View Application">Confirmation letter</button></a>@endif</td>
							
							
							<td>@if(auth('internship_users')->user()->form_submit_value==5 && auth('internship_users')->user()->status==1)<p>Confirmed</p>@elseif(auth('internship_users')->user()->status==0)<p style="color:red">Rejected</p>@elseif(auth('internship_users')->user()->form_submit_value==1 && auth('internship_users')->user()->status==1)<p style="color:red">Not Selected</p>@else<p style="color:green">Under Process</p>@endif</td>
							
							

                        </tr>

                    </tbody>
                </table>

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
                <h4 class="modal-title text-3d">Your Submitted Details</h4> 
           
                <button type="button" class="btn-close" data-mdb-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body"> @csrf 
                <div class="container-fluid mb-4">
                    <h2 class="fs-title text-start">Personal Details                             
                       
                    </h2>
                </div>
                <hr>
                <div class="row lastModalRows">
                    <div class="col-12 col-lg-6 form-group">
                        <div id="sessiondiv" class="sessiondiv fw-bold">Applying
                            for Session </div>
                     
                        Summer
                    </div>
                    <div class="col-12 col-lg-6 form-group">
                        <div id="sessionyeardiv" class="sessionyeardiv fw-bold">Session Year </div>
                   
                        2022
                    </div>
                    <div class="col-12 col-lg-6 form-group">
                        <div id="nationalitydiv" class="nationalitydiv fw-bold">Nationality </div>
                       
                        Indian
                    </div>
                    <div class="col-12 col-lg-6 d-none d-md-block"></div>
                    <div class="col-12 col-lg-6 form-group">
                        <div id="applicantnamediv" class="applicantnamediv fw-bold">Applicant Name 
                           
                        </div>
                       
                        {{auth('internship_users')->user()->fname}}
                    </div>
                    <div class="col-12 col-lg-6 form-group">
                        <div id="dobdiv" class="dobdiv fw-bold">Date Of Birth</div>
                        {{-- <input type="text" id="dob" name="dob" class="form-control inpt" disabled placeholder="yyyy-mm-dd" value="{{auth('internship_users')->user()->dob}}" /> --}}
                        {{auth('internship_users')->user()->dob}}
                    </div>
                    <div class="col-12 col-lg-6 form-group">
                        <div id="mobnumdiv" class="mobnumdiv fw-bold">Mobile Number </div>
                        {{-- <input type="text" id="mobnum" name="mobnum" class="form-control inpt txt_box" value="{{auth('internship_users')->user()->mobile}}" disabled /> --}}
                        {{auth('internship_users')->user()->mobile}}
                    </div>
                    <div class="col-12 col-lg-6 form-group">
                        <div id="emaildiv" class="emaildiv fw-bold">Email </div>
                        {{-- <input type="text" id="emailid" name="emailid" class="form-control inpt" placeholder="" value="{{auth('internship_users')->user()->email}}" disabled /> --}}
                        {{auth('internship_users')->user()->email}}
                    </div>
                    <div class="col-12 col-lg-6 form-group">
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
                       
                    </div>
                    <div class="col-12 col-lg-6 d-none d-md-block"></div>
                    <div class="col-12 col-lg-6 form-group">
                        <div id="dobdiv" class="dobdiv fw-bold">Father Name </div>
               
                        {{auth('internship_users')->user()->father_name}}
                    </div>
                    <div class="col-12 col-lg-6 form-group">
                        <div id="dobdiv" class="dobdiv fw-bold">Mother Name </div>
                 
                        {{auth('internship_users')->user()->mother_name}}
                    </div>
                    <?php
                    $state = DB::table('state')->select('state_id', 'state_title')->where('state_id',auth('internship_users')->user()->state_id)->first();
                    //put state from this query here
                    $district = DB::table('district')->select('districtid', 'district_title')->where('districtid',auth('internship_users')->user()->dist_id)->first();

                    ?>
                    <div class="col-12 col-lg-6 form-group">
                        <div id="statediv" class="statediv fw-bold">State 
                            {{-- <span class="text-danger">*</span> --}}
                        </div>
                        {{$state->state_title}}
                    
                    </div>
                    <div class="col-12 col-lg-6 form-group">
                        <div id="" class="fw-bold">District 
                            {{-- <span class="text-danger">*</span> --}}
                        </div>
                            {{$district->district_title}}

                    
                    </div>
                    <div class="col-12 col-lg-6 form-group">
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
                    <div class="col-12 col-lg-6 form-group text-truncate">
                        <div id="" class="fw-bold">
                            Statement
                            of Purpose
                           
                        </div>
                   
                        {{auth('internship_users')->user()->statement_purpose}}
                    </div>
                   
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
                            <div id="dobdiv" class="dobdiv fw-bold">Institute Category</div>
            
                            {{$institute_category}}
                        </div>

                        <div class="col-12 col-lg-6 form-group my-1">
                            <div id="dobdiv" class="dobdiv fw-bold">Name Of the Institute/University</div>
           
                            {{auth('internship_users')->user()->institute_name}}
                        </div>
                        <div class="col-12 col-lg-6 form-group my-1">
                            <div id="dobdiv" class="dobdiv fw-bold">Institute Address</div>
                      
                            {{auth('internship_users')->user()->institute_adress}}
                        </div>

                        <div class="col-12 col-lg-6 form-group my-1">
                            <div id="dobdiv" class="dobdiv fw-bold">Institute
                                                                                Telephone</div>
                  
                            {{auth('internship_users')->user()->institue_telephone}}
                        </div>
                    </div>
                </div>
                <div class="container-fluid my-4">
                    <h2 class="fs-title text-start">Reference Details                             
                      
                    </h2>
                </div>
                <hr>
                {{-- <div class="row"> --}}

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
                    <div class="col-12  col-lg-3 form-group">
                        <div id="" class="fw-bold">Name </div>
                    
                        {{$referencedetailsval->ref_name}}
                    </div>
                    <div class="col-12  col-lg-3 form-group">
                        <div id="" class="fw-bold">Designation</div>
                    
                        {{$referencedetailsval->ref_designation}}
                    </div>
                    <div class="col-12  col-lg-3 form-group">
                        <div id="" class="fw-bold">Mobile </div>
                       
                        {{$referencedetailsval->ref_mobile}}
                    </div>
                    <div class="col-12  col-lg-3 form-group">
                        <div id="" class="fw-bold">Email </div>
                       
                        {{$referencedetailsval->ref_email}}
                    </div>

                </div>
              @endforeach

               
                <div class="container-fluid my-4">
                    <h2 class="fs-title text-start">Project Preferences                             
                       
                    </h2>
                </div>
                <hr>
              
                    <?php
					
                    $prefdetails   = DB::table('internship_prferences')
                        ->join('internship_pref_details', 'internship_prferences.preference_head_id', '=', 'internship_pref_details.pref_id')
                        ->join('internship_pref_state','internship_prferences.preference_head_id', '=', 'internship_pref_state.pref_id')
                        ->where('internship_prferences.internship_u_id', auth('internship_users')->user()->id)->groupBy('preference_head_id')
                        ->get();
                    
                   
                    
                    
                        
                        foreach ($prefdetails as $prefdetailsval) {
                        
                        ?>
                            <br />
                            <br />
                            <div class="row mb-3 ">
                        
                        
                        
                                <div class="col-12 col-lg-6 form-group ">
                                    <div id="" class="fw-bold">Area of Project </div>
                        
                                    {{$prefdetailsval->pref_name}}
                                </div>
                                <div class="col-12 col-lg-6 form-group ">
                                    <div id="" class="fw-bold">location</div>
                                
                                    {{$prefdetailsval->state_name}}
                                </div>
                            </div>
                        
                        
                        <?php } ?>
                

                 <div class="row my-4">
                    <div class="col-4 offset-8 d-flex justify-content-center">
                       <button type="button" class="btn-primary" data-mdb-dismiss="modal" aria-label="Close">Close</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>







<div class="modal CustomModal bankdetails" id="bankdetails">
    <div class="modal-dialog modal-lg" id="modaldetail">
        <div class="modal-content" id="bankdetailscontent">
            <div class="modal-header">
                <h4 class="modal-title text-3d">Your Bank Details</h4> 
           
                <button type="button" class="btn-close" data-mdb-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body"> @csrf 
                <div class="container-fluid mb-4">
                    <h2 class="fs-title text-start">Bank Details                             
                       
                    </h2>
                </div>
                <hr>
              
               
                <div class="row">
                   
                    <div class="row mb-4">
                        <div class="col-12 col-lg-6 form-group">
                            <div id="dobdiv" class="dobdiv fs-title fs-5 text-start">Bank Name</div>
               
                            <div class="fw-bold">{{auth('internship_users')->user()->bank_name}}</div>
                        </div>
                    </div>
                    <div class="row mb-4">
                        <div class="col-12 col-lg-6 form-group">
                            <div id="dobdiv" class="dobdiv fs-title fs-5 text-start">Bank Account Number</div>
               
                            <div class="fw-bold">{{auth('internship_users')->user()->bank_ac_no}}</div>
                        </div>
                    </div>
                    <div class="row mb-4">
                        <div class="col-12 col-lg-6 form-group">
                            <div id="dobdiv" class="dobdiv fs-title fs-5 text-start">Bank Ifsc Code</div>
               
                            <div class="fw-bold">{{auth('internship_users')->user()->ifsc_code}}</div>
                        </div>
                    </div>
                        

                </div>

                <div class="row">
                   
                   <div class="row mb-4">
                       <div class="col-12 col-lg-6 form-group">
                           <div id="dobdiv" class="dobdiv fs-title fs-5 text-start">Branch Name</div>
              
                           <div class="fw-bold">{{auth('internship_users')->user()->branch_name}}</div>
                       </div>
                   </div>
                
                       

               </div>



                 <div class="row my-4">
                    <div class="col-4 offset-8 d-flex justify-content-center">
                       <button type="button" class="btn-primary" data-mdb-dismiss="modal" aria-label="Close">Close</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>















@endsection

@push('custom-scripts')
<script>
   $("#view").click(function(e) {
	   debugger;
  $('#userdetails').modal('show');
   });

   $("#viewbankdetails").click(function(e) {
	  
  $('#bankdetails').modal('show');
   });
   
   $(function () {
  $('[data-toggle="tooltip"]').tooltip()
	})
</script>

@endpush