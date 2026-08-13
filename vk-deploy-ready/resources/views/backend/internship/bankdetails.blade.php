@extends('backend.internship.internship-dashboard')
@section('content')
@if (count($errors) > 0){

<div id="controlererror" style="margin-top:200px;display:none;">  
@foreach($errors->all() as $error)
{{$error}}<br/>
@endforeach 
</div>

@endif
<div class="container-fluid vh-100" id="grad1" style="margin-top:calc(var(--header-height))">
    <div class="row justify-content-center mt-0">
        <div class="col-11 col-sm-6 col-md-12 col-lg-12 text-center p-0 mt-3 mb-2 maindiv">
            <div class="card px-0 pt-4 pb-0 mt-3 mb-3">
                <h2 style="text-align:center">
                    <strong class="fs-4">Application for Digital India Internship (Summer 2022)</strong>                
                </h2>
                <br/>
                <div class="row">
                     <div class="col-12 col-lg-12 form-group">
                         <?php
                         if($preferencestate=="Delhi"){
                             $nic="NIC HQ";
                              }else{ 
                            $nic="NIC";
                             }
                         ?>
                     <p style="color:#8213a7;font-size:21px">  You are shortlisted for  internship program on <b>{{$division_name}} </b> at <b>{{$nic}} {{$preferencestate}} </b> </p>
                    </div>
                </div>

<?php  if(auth('internship_users')->user()->bank_details_flag==1){ ?>
                    <p style="color:red"><b>Information Provided below is not found correct. Kindly submit correct information immediately. </b></p>
                <?php }   ?>
                <br/>
                <form id="msform" method="POST" action="{{ route('bankdetails') }}" enctype="multipart/form-data" >
                            @csrf
                <div class="card-header">
                    <div style="  width: 100%;
  background: linear-gradient(to bottom left, #5692ee 0%, #b58aea 100%);
  border-radius: 15px;
}">  <h2 class="fs-title">Applicant Confirmation </h2>  </div>
                       
</div>
                <div class="card-body" style="text-align:center">
               
               <div class="row" >
              <div class="col-12 col-lg-12 form-group ">
                I,Confirm that I will be available & complete my Internship program as alloted to me by National Informatics Centre.
             </div>
         </div>
                                      <div class="row">
                                         <div class="col-12 col-lg-12 form-group " >
                                             <input style="width:25;height:25" type="checkbox"
                                                 id="declaration" name="declaration" value="1"> I Agree <span class="text-danger ">*</span>
                                         </div>
                                     </div>
         </div>
         

         <br/>
              
                <div class="card-header">
                    <div style="  width: 100%;
  background: linear-gradient(to bottom left, #5692ee 0%, #b58aea 100%);
  border-radius: 15px;
}">  <h2 class="fs-title">Kindly provide your Bank Details below (ensure correct inputs)</h2>  </div>
                       
</div>

                <div class="row">
                    <div class="col-md-12 mx-0">
                      
                      
                       
                          
                            <div class="container">

                             
@if (count($errors) > 0){
<div id="controlererror" style="display:none">  
@foreach($errors->all() as $error)
{{$error}}<br/>
@endforeach 
</div>
@endif




</div>
                         
                            
             <fieldset>
             <div class="form-card">
             <div class="card">
           
       
        <div class="card-body">
                      

               
  


<div id="dynamic_field">

<div class="row">

</div>
<br/>
<div class="row">
<input type="hidden" id="userid"  name="userid" value="{{base64_encode(auth('internship_users')->user()->id)}}"  />
<div class="col-12 col-lg-6 form-group py-2">
<div id="" class="text-start">Bank Account No. <span class="text-danger">*</span></div>
                        <input type="text" id="bankaccno" name="bankaccno"
                            class="form-control inpt numonly" placeholder="Enter Account No.*" value="{{auth('internship_users')->user()->bank_ac_no}}"  maxlength="25" required  />
                                                </div>


                                                <div class="col-12 col-lg-6 form-group py-2">
                                                <div id="" class="text-start">Re Enter Bank Account No. <span class="text-danger">*</span></div>
                        <input type="text" id="rebankaccno" name="rebankaccno"  onchange="checkrebankaccno()"
                            class="form-control inpt numonly " placeholder="Enter Account No.*" value="{{auth('internship_users')->user()->bank_ac_no}}"  maxlength="25"  required />
                                                </div>
                                            



</div>

<div class="row">
<input type="hidden" id="userid"  name="userid" value="{{base64_encode(auth('internship_users')->user()->id)}}"  />
<div class="col-12 col-lg-6 form-group py-2">
<div id="" class="text-start">Bank Name. <span class="text-danger">*</span></div>
                        <input type="text" id="bankname" name="bankname"
                            class="form-control inpt txt_box" placeholder="Enter Bank Name.*" maxlength="100" value="{{auth('internship_users')->user()->bank_name}}"  required />
                                                </div>


                                                <div class="col-12 col-lg-6 form-group py-2">
                                                <div id="" class="text-start">IFSC Code. <span class="text-danger">*</span></div>
                        <input type="text" id="ifsc_code" class="form-control inpt  alfa_num" name="ifsc_code" maxlength="25" placeholder="Enter IFSC Code.*" value="{{auth('internship_users')->user()->ifsc_code}}" required>
                                                </div>
                                            



</div>
<div class="row">
<input type="hidden" id="userid"  name="userid" value="{{base64_encode(auth('internship_users')->user()->id)}}"  />

<div class="col-12 col-lg-6 form-group py-2">
                        <div id="" class="text-start">Branch Name. <span class="text-danger">*</span></div>
                        <input type="text" id="branchname" name="branchname"
                            class="form-control inpt alfa_num" placeholder="Enter Branch Name.*" maxlength="100" value="{{auth('internship_users')->user()->branch_name}}" required />
                                                </div>


                                                <div class="col-12 col-lg-6 form-group py-2">
                                                <div id="bankbookdib" class="bankbookdiv text-start">Proof of Bank Account No. (passbook front page / cancelled cheque) <span class="text-danger">*</span> <span class="text-danger" style="font-size:smaller">(jpg/jpeg/png-Size 5 to 30 KB)</span>
                                                    </div>
                                                    
                                                    <input type="file" id="bankbook" name="bankbook" class="form-control inpt
                            " onChange="Filevalidation1()"
                                                        value="{{auth('internship_users')->user()->photo}}" />
                                                </div>
                                            



</div>



</div>
                


                                </div>
                                </div>
                                <br/>
                               
                              
                                <div class="row mt-4">


<div class="col-md-12 text-right">
    <button type="submit" class="btn btn-primary text-center"  id="bankdetails">Submit</button>
</div>
</div>                
             </fieldset>                           
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('custom-scripts')

<script>
Filevalidation1 = () => {
    debugger;
    var fileUpload = document.getElementById("bankbook");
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
            document.getElementById('bankbook').value = '';
            return false;
        }

    }
    if (typeof(fileUpload.files) != "undefined") {
        var size = parseFloat(fileUpload.files[0].size / 1024).toFixed(2);

    }
    if (size > 30) {
        $('#img_url').css('display', 'none');
        swal("File too Big", "please select a file less than 30 kb", "error");

        document.getElementById('bankbook').value = '';
        return false;
    }
}
</script>

<script>
$(document).ready(function() {
    

    


        $("#bankdetails").click(function(e) {
            if($("input[name='declaration']:checked").val()!="1"){
        swal("Please Check Self Declaration.", "", "warning");
           return false;
    }


            if ($("#bankaccno").val() == "") {
            swal("Enter Bank Acc no.", "", "warning");
           
            return false;
        }

        if ($("#rebankaccno").val() == "") {
            swal("Re Enter  Bank Acc no.", "", "warning");

            return false;
        }

        if ($("#bankname").val() == "") {
            swal("Enter Bank Name", "", "warning");
           
            return false;
        }

        if ($("#ifsc_code").val() == "") {
            swal("Enter IFSC Code", "", "warning");
          
            return false;
        }

        if ($("#branchname").val() == "") {
            swal("Enter Branch Name", "", "warning");
           
            return false;
        }
        if ($("#bankbook").val() == "") {
            swal("","Upload Proof of Bank Account", "warning");
           
            return false;
        }

      


        });
    });
</script>


<script>


$('.txt_box').keyup(function ()
{
var yourInput = $(this).val();
re = /[0123456789`~!@#$%^&*()_|+\-=?;:'",.<>\{\}\[\]\\\/]/gi;
var isSplChar = re.test(yourInput);
if (isSplChar)
{
var no_spl_char = yourInput.replace(/[0123456789`~!@#$%^&*()_|+\-=?;:'",.<>\{\}\[\]\\\/]/gi, '');
$(this).val(no_spl_char);
}
});


$('.alfa_num').on("keyup change",function ()
{
var yourInput = $(this).val();
re = /[`~!@#$%^&*()_|+\=?;:'",<>\{\}\[\]\\\/]/gi;
var isSplChar = re.test(yourInput);
if (isSplChar)
{
var no_spl_char = yourInput.replace(/[`~!@#$%^&*()_|+\=?;:'",<>\{\}\[\]\\\/]/gi, '');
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


$('.numonly').keyup(function ()
{
    var yourInput = $(this).val();
    re = /[0123456789]/gi;
    var isSplChar = re.test(yourInput);
    if (!isSplChar || isNaN(yourInput)) {
        swal("", "Invalid  Number.", "warning");
        $(this).val("");
    }
});



window.onload = () => {
 const myInput = document.getElementById('rebankaccno');
 myInput.onpaste = e => e.preventDefault();
}


function checkrebankaccno() {

var bankaccno = $('#bankaccno').val();
var rebankaccno = $('#rebankaccno').val();

if (bankaccno != '' && rebankaccno != '') {
    if (bankaccno != rebankaccno) {
        swal("","Bank Account Number and ConfirmBank Account Number don't match.", "warning");
        $('#rebankaccno').val('');
        return false;
    }
    return true;
}
}
   
</script>
<script>


  

        var has_error={{$errors->count() > 0 ? 'true' : 'false'}}
if(has_error){
    debugger;
    swal({
title:'Errors',
type:'error',
html:$("#controlererror").html(),
showClosebutton:true,

})
}

  </script>

@endpush
