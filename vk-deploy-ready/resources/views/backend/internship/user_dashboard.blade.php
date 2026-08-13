@extends('backend.internship.internship-dashboard')
@push('after-styles')
<style>

</style>
@endpush


@section('content')

<?php  auth('internship_users')->user()->form_submit_value ?>


<div class="container-fluid vh-100" id="grad1" style="margin-top:calc(var(--header-height))">
    <div class="row justify-content-center mt-0">
        <div class="col-11 col-sm-6 col-md-12 col-lg-12 text-center p-0 mt-3 mb-2 maindiv">
            <div class="card px-0 pt-4 pb-0 mt-3 mb-3">
                <h2 style="text-align:center">
				 <strong class="fs-4">Digital India Internship (Summer 2022)</strong>  
				</h2>

                <div class="row">
                    <div class="col-md-12 mx-0">

                        <div class="container">
                        <?php if(auth('internship_users')->user()->form_submit_value ==3 && auth('internship_users')->user()->status ==1){ ?>
                            <P>Your Bank details has been submitted successfully with reference number <b style="color:blue">{{auth('internship_users')->user()->arn_no}} </b> . </P>
							<P><span class="text-danger">*</span>You can keep checking the status of your Application in Track Application link.</P>
							<!-- <P>Visit this portal for further information. </P> -->


                            <?php }
                            else if(auth('internship_users')->user()->form_submit_value ==4 && auth('internship_users')->user()->status ==1) {  ?>

                            <P> Your Bank details has been verified with reference number <b style="color:blue">{{auth('internship_users')->user()->arn_no}} </b> . </P>
                            <P>You can keep checking the status of your Application in Track Application link.</P>
							<!-- <P>Visit this portal for further information. </P> -->

                        
                          <?php  }
                           else if(auth('internship_users')->user()->status ==0 ) {  ?>

                          <!--  <P> We are sorry to inform you that application  <b style="color:blue">{{auth('internship_users')->user()->arn_no}} </b> has been rejected . </P>
							<p>  -->
							Thank  you for your interest in DII summer 2022 of NIC . Sorry to inform  that your Application for DII Summer 2022 could not be accepted. There will be no further communication on this. Wish you best of luck.</p>
                          
						  <?php  }
                           else if(auth('internship_users')->user()->form_submit_value ==1 && auth('internship_users')->user()->status ==1 ) {  ?>

                      
							Thank you for your interest in DII summer 2022 of NIC . Sorry to inform  that your Application for DII Summer 2022 could not be accepted. There will be no further communication on this. Wish you best of luck.</p>

                        
                          <?php  }
                           else if(auth('internship_users')->user()->form_submit_value ==5 && auth('internship_users')->user()->status ==1) {   ?>

                            <P> Your candidature for Digital India Internship 2022 with reference number <b style="color:blue">{{auth('internship_users')->user()->arn_no}}  </b> is confirmed. </P>

                            <?php if(auth('internship_users')->user()->pfms_status ==0 || auth('internship_users')->user()->pfms_status ==2 ) { ?>



                          

                           
                                        <div class="card-header">

                                            <p class="fs-title " style="font-size:18px;text-align:center">Download PFMS form here (sent to your email account also) and upload the form below after filling it up and duly signed by you. </p>

                                        </div>
                                        <div class="card-body">
                                            <div class="row"> <div class="col-12 col-lg-12 form-group" style="float:right">  <a target="_blank" href="{{asset('DII/pfms.pdf')}}" class="btn btn-primary" style="float:right"> <span class="nav_logo-name">Download PFMS Form</span> </a> </div></div>
                                        <form id="pfmsform" method="POST" action="{{ route('pfmsform') }}"
                            enctype="multipart/form-data">
                            @csrf
                        
                                            <div class="row">
                                            <div class="col-12 col-lg-4 form-group">
                                                  
                                            <input type="hidden" id="userid" name="userid"
                                                    value="{{base64_encode(auth('internship_users')->user()->id)}}" />
                                                </div>
                                                <div class="col-12 col-lg-4 form-group">
                                                    <div id="" class="">PFMS scanned copy <span class="text-danger">*</span> <span class="text-danger" style="font-size:smaller">(pdf-Size less than 250 KB)</span>
                                                    </div>
                                                    <input type="file" id="pfms" name="pfms" class="form-control inpt
                                                         "onChange="Filevalidationpdf(this.id)"
                                                        value="" />


                                                </div>
                                            
                                            </div>
                                            <br/>
                                            <button type="submit" class="btn btn-primary" id="pfmssubmit">Submit</button>
                          

                        </form>
                                        </div>
                                  








						
                            <P>You can keep checking the status of your Application in Track Application link.</P>
							<!-- <P>Visit this portal for further information. </P> -->
                            <?php  } else { ?>


                           <p style="color:#07e7be">We wish you good luck for a successful Internship program.</p> 

<?php } ?>


                          <?php  }
                            
                            
                            
                            
                            else{ ?>
                            <P>Your application with reference number id <b style="color:blue">{{auth('internship_users')->user()->arn_no}} </b> has been submitted successfully.  </P>
							<P>You can keep checking the status of your Application in Track Application link. </P>
							<!-- <P>Visit this portal for further information. </P> -->
                            <?php }?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('custom-scripts')
<script>
       $(document).ready(function() {

        $("#pfmssubmit").click(function(e) {
            debugger;
        if ($("#pfms").val() == "") {
                    swal("Please Upload Pfms", "",
                                                "warning");

                                            return false;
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
@endpush