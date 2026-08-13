@extends('backend.internship.homeLayout')
@push('after-styles')
<style type="text/css">
    *,
    ::after,
    ::before {
        box-sizing: border-box;
    }
    .modal-content {
        pointer-events: auto;
    }

    /* password css start */
    #passwordStrength {
        height: 6px;
        display: block;
        float: left;
    }
    .strength0 {
        width: 1%;
    }
    .strength1 {
        width: 25%;
        background: #ff0000;
    }
    .strength2 {
        width: 40%;
        background: #ff5f5f;
    }
    .strength3 {
        width: 60%;
        background: #56e500;
    }
    .strength4 {
        background: #4dcd00;
        width: 80%;
    }
    .strength5 {
        background: #399800;
        width: 100%;
    }
    /* password css end */
    span.isvalid:after {
        content: '✓';
        color: green;
        font-weight: bold;
    }
    span.notvalid:after {
        content: '×';
        color: red;
        font-weight: bold;
    }
    .name {
        text-transform: capitalize;
    }
    .inputemail {
        text-transform: lowercase;
    }
    .gradient-bg {
	background: #da2d29;
        background: -webkit-gradient(left top, right top, color-stop(0%, #ef2b6a), color-stop(51%, #f7acbe), color-stop(100%, #ff436f));
        background: -webkit-gradient(linear, left top, right top, from(#ef2b6a), color-stop(51%, #f7acbe), to(#ff436f));
        background: linear-gradient(to right, #ef2b6a 0%, #f7acbe 55%, #ff436f 100%);
        background-size: 200% auto;
        -webkit-transition: background 1s ease-out;
        transition: background 1s ease-out;
    }
    .heading1-wrapper
    {
        font-weight: 800;
        font-style:italic;
        color:#391D0C;
        flex:1;
    }
    .heading1-wrapper h3
    {
        margin-top: 150px;
    }
    .heading3-wrapper
    {
        font-weight: 800;
        font-style:italic;
        flex:1;
    }
    .heading3-wrapper h4 {
        margin-top: 5px;
    }
    .register-left {
            
            /* background-color: #d53e3b; */
            border-top-right-radius:0px !important;
            border-bottom-right-radius:0px !important;
            min-height: 611px;
            z-index: 1;
        }
    .register-left-image,.register-left-filter
    {   position: absolute;
        top: 0;
        left: 0px;
        bottom: 0px;
        right: 0px;
        border-top-right-radius: 0px !important;
        border-bottom-right-radius: 0px !important;
    }
    .register-left-image {
        background-image:url("{{asset('DII/images/banner_2.png')}}");
        /* background-size: 1200px; */
        background-repeat: no-repeat;
        min-height: 611px;
        z-index: 0;
        opacity: 0.85;
    }
    .register-left-filter {
        background-color: #3e92db17;
    }
    .register-left input {
        border: none;
        border-radius: 1.5rem;
        padding: 2%;
        width: 60%;
        background: #faf8f8;
        font-weight: bold;
        color: #383d41;
        margin-top: 30%;
        margin-bottom: 3%;
        cursor: pointer;
    }
</style>
@endpush
@section('content')
    @if (count($errors) > 0){
    <div id="controlererror" style="display:none">
        @foreach($errors->all() as $error) {{$error}}
        <br /> 
        @endforeach
    </div>
    @endif


    <div class="row d-flex justify-content-center align-items-center main-content-area">
        <div class="card col-md-10 col-lg-8">
            <div class="card-body p-0">
                <div class="register">
                    <div class="row pe-3">
                        <div class="register-left-image rounded-5 col-sm-5 col-md-3"></div>
                        <div class="register-left-filter rounded-5 col-sm-5 col-md-3"></div>
                        <div class="col-12 col-sm-5 col-md-3 register-left text-white rounded-5 d-flex flex-column py-2">
                            <div class="row d-flex flex-column" style="flex: 1;">
                                <div class="col-12 d-flex flex-column" style="flex: 1;">
                                    <div class="heading1-wrapper text-center">
                                        <h3 class="">Digital India Internship</h3>
                                    </div>
                                    <div class="heading2-wrapper">
                                        <h4 class="text-center" style="">for NIC</h4>
                                    </div>
                                    <div class="heading3-wrapper">
                                        <h4 class="text-center" style="">(Summer 2022)</h4>
                                    </div>
                                </div>
                                {{-- <div class="col-12">
                                    <p>Digital India Internship </p>
                                </div> --}}
                                <div class="col-12 row mb-1">
                                    {{-- <div class="card"> --}}
                                        {{-- <div class="card-body"> --}}   
                                            {{-- <div class="col-12">
                                                Aleady Registered? Click Here to Login
                                            </div>
                                            <a id="DoubleModallogin" data-dismiss="modal" href="javascript:void(0)" class="col-12 my-4">
                                                <button name="" class="btn btn-warning btn-rounded">Login</button>
                                            </a> --}}
                                            <div class="col-12 row ms-4 p-0">
                                                <div class="col-6 px-0 py-2 d-flex justify-content-center">
                                                    <img class="img-fluid" src="{{asset('DII/images/logo.png')}}" alt="nic">
                                                </div>
                                                <div class="col-6">
                                                    <img class="img-fluid" src="{{asset('DII/images/digital-india-black.svg')}}" alt="digital_india">
                                                </div>
                                            </div>
                                       
                                </div>
                            </div>
                        </div>
                        <div class="col-md-9 register-right px-3">
                            <div class="row p-4">
							<?php  if(!empty($email[0]->email))  { ?> 
                               <!-- <div class="col-12 d-flex justify-content-end">
                                    <a target="_blank"
                                    href="{{asset('DII/guideline/Internship-Scheme-NIC-2022.pdf')}}" style="background-color: #D7D36A;color: #391D0C;font-size: 20px;font-weight: bold;">Digital India Internship Guidelines</a>
                                </div> -->
								<?php  } ?> 
                                @if (Session::has('message'))
                                    <div class="col-12 mt-4">
                                        <div class="alert alert-success">
                                            {{Session::get('message')}}
                                        </div>
                                    </div>         
                                @endif
                                @if (Session::has('error'))
                                    <div class="col-12 mt-4">
                                        <div class="alert alert-danger">
                                            {{Session::get('error')}}
                                        </div>
                                    </div>         
                                @endif
								<?php  if(!empty($email[0]->email))  { ?> 
                                <div class="col-9 col-xl-9 offset-xl-1 mt-4">
                                    <h4>Reset Password</h4>
                                </div>
								<?php  } ?> 
								<?php 
								
								//DB::enableQueryLog();
								$email= DB::table('password_resets')->select('email')->where('token',$token)->orderBy('created_at','desc')->get();
								
//dd(DB::getQueryLog());
								?>
                                <div class="col-12">
                                    <div class="row">
									<?php  if(!empty($email[0]->email))  { ?> 
                                        <form class="contact_form" id="intloginForm" name="intloginForm" action="{{ route('reset.password.post') }}" method="POST" autocomplete="off">
                                            @csrf
                                            <input type="hidden" name="token" value="{{ $token }}">
                                            <div class="row">
                                                <div class="col-12 row">
                                                    <div class="col-8 col-xl-6 offset-xl-1 mt-4">
                                                        <div class="contact-info">
                                                           
                                                                <input type="hidden" id="email_address" class="form-control" name="email" required readonly autofocus value="{{$email[0]->email}}">
                                                               
                                                            
                                                            
                                                        </div>
                                                    </div>
                                                    <div class="col-8 col-xl-6 offset-xl-1 my-4">
                                                        <div class="contact-info">
                                                            <div class="form-outline">
                                                                <input type="password" id="password"  data-mdb-showcounter="true" maxlength="20" class="form-control pass" name="password" required autofocus onchange="checkCpassword(),checkPasswordLength(this.value)"  />
                                                                <label class="form-label" for="password">@lang('validation.attributes.frontend.password')</label>
                                                                <div class="form-helper"></div>
                                                            </div>
                                                            @if ($errors->has('password'))

                                                                <span class="text-danger">{{ $errors->first('password') }}</span>
                      
                                                            @endif                                                        
                                                        </div>
                                                    </div>
                                                    <div class="col-8 col-xl-6 offset-xl-1 mt-2">
                                                        <div class="contact-info">
                                                            <div class="form-outline">
                                                                <input type="password" id="password-confirm" data-mdb-showcounter="true" maxlength="20" class="form-control cpass" name="password_confirmation" required onchange="checkCpassword()" autofocus>
                                                                <label class="form-label" for="password-confirm">Confirm @lang('validation.attributes.frontend.password')</label>
                                                                <div class="form-helper"></div>
                                                            </div>
                                                            @if ($errors->has('password_confirmation'))

                                                                <span class="text-danger">{{ $errors->first('password_confirmation') }}</span>
                      
                                                            @endif                                                      
                                                        </div>
                                                    </div>
                                                    <div class="col-8 col-xl-11 offset-xl-1 mt-3">
                                                        <div class="container-fluid p-0">
                                                            <div class="form-text text-danger">*Password must be between 8 and 20 characters.At least one Uppercase, one Lowercase and one Special character.</div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="container-login100-form-btn pt-3 col-8 col-xl-6 offset-xl-1">
                                                    <div class="wrap-login100-form-btn mt-4">  
                                                        <button class=" btn btn-default"><a href="{{route('internship')}}">Cancel</a></button>
                                                        <button class="login100-form-btn btn btn-primary float-end" type="submit" id="btnSubmit" value="Submit">Submit</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </form>
									<?php  } else {?> 
									
									 <div class="row">
                                                <div class="col-12 row">
                                                    <div class="col-12 col-xl-12 offset-xl-1 mt-4">
                                                        <div class="contact-info">
                                                            <div class="form-outline">
                                                               
                                                                <label class="form-label" for="fullname" style="color:blue">Your Link has been expired.</label>
                                                            </div>
                                                            <span id="login-email-error" class="text-danger"></span>
                                                        </div>
                                                    </div>
									</div>
									</div>
									
										<?php  } ?> 
                                    </div>

                                </div>
                            </div>                    
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@push('after-scripts')
<script>

    $('#useremail').change(function() {

        var inputText = $('#useremail').val();
        const re =
            /^(([^<>()[\]\.,;:\s@\"]+(\.[^<>()[\]\.,;:\s@\"]+)*)|(\".+\"))@(([^<>()[\]\.,;:\s@\"]+\.)+[^<>()[\]\.,;:\s@\"]{2,})$/i;
        var isSplChar = re.test(inputText);
        if (isSplChar == false) {
            swal("You have entered an invalid email address.", "", "warning");
            $(this).val("");
        }
	    $.ajax({
        url: 'dublicateemailcheck/' + inputText,
        dataType: "json",
        type: "GET",
        success: function (result) {
            if (result>= 1) {
                swal("Email Already Exist", "", "warning");
                $("#useremail").val('');
            }
        }
		});
});



    $('.inputemail').keyup(function() {
    var yourInput = $(this).val();
    re = /[`~!#$%^&*()|+\=?;:'",<>\{\}\[\]\\\/]/gi;
    var isSplChar = re.test(yourInput);
    if (isSplChar) {
        swal("You have entered an invalid email address.", "", "warning");
        var no_spl_char = yourInput.replace(/[`~!#$%^&*()|+\=?;:'",<>\{\}\[\]\\\/]/gi, '');
        $(this).val(no_spl_char);
    }
});

  var has_error = {{$errors->count() > 0 ? 'true' : 'false'}}
  if (has_error) {
        debugger;
        swal({
            title: $("#controlererror").html(),
            type: 'warning',
            showClosebutton: true,

        })
    }
</script>
<script>
    function checkPasswordLength(inputtxt) {
    
            var passw = /^(?=.*\d)(?=.*[a-z])(?=.*[A-Z])(?=.*[!@#$%^&*()\-_=+{};:,<.>ยง~]).{8,20}$/;
            if (inputtxt.match(passw)) {
                return true;
            } else {
                swal(
                    " <ul><li>Password must be between 8 and 20 characters.</li><li>At least one Uppercase. (ex: A, B, C etc.)&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</li><li>At least one Lowercase. (ex: a, b, c etc.)&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</li><li>At least one Number. (ex: 0, 1, 2, 3 etc.)&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</li><li>At least one Special character. (ex: $, #, @ etc)&nbsp;&nbsp;&nbsp;&nbsp;</li></ul>",
                    "",
                    "warning");
    
                $(".pass").val('');
              
            }
        }
    
        function checkCpassword() {
    
            var password = $('#password').val();
            var confirmPassword = $('.cpass').val();
    
            if (password != '' && confirmPassword != '') {
                if (password != confirmPassword) {
                    swal("Password and Confirm Password don't match.", "", "warning");
                    $('.cpass').val('');
                    return false;
                }
                return true;
            }
        }
    </script>

@endpush
