@extends('backend.internship.homeLayout')
@push('after-styles')
<style type="text/css">
    /* body {
                height: 100vh;
                display: flex;
                justify-content: center;
                align-items: center;
                padding: 10px;
                background: linear-gradient(135deg, #71b7e6, #9b59b6);
            } */
        /* .register {
                background: -webkit-linear-gradient(left, #3931af, #00c6ff);
                padding: 3%;
                width: 100%;
            } */
        /* .register-left {
                text-align: center;
                color: #fff;
                margin-top: 4%;
            } */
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
        
        /* .register-right {
            background: #ffffff;
            border-top-left-radius: 10% 50%;
            border-bottom-left-radius: 10% 50%;
            border-top-right-radius: 0.5rem;
            border-bottom-right-radius: 0.5rem;
        } */
        
        /* .register-left img {
            margin-top: 15%;
            margin-bottom: 5%;
            width: 25%;
            -webkit-animation: mover 2s infinite alternate;
            animation: mover 1s infinite alternate;
        } */
        
        @-webkit-keyframes mover {
            0% {
                transform: translateY(0);
            }
            100% {
                transform: translateY(-20px);
            }
        }
        
        @keyframes mover {
            0% {
                transform: translateY(0);
            }
            100% {
                transform: translateY(-20px);
            }
        }
        /* .register-left p {
                font-weight: lighter;
                padding: 12%;
                margin-top: -9%;
            }
            */
        /* .register .register-form {
                padding: 1%;
                /* margin-top: 2%; */

    /* .btnRegister {
        float: right;
        margin-top: 10%;
        border: none;
        border-radius: 1.5rem;
        padding: 2%;
        background: #0062cc;
        color: #fff;
        font-weight: 600;
        width: 50%;
        cursor: pointer;
    } */
    .register .nav-tabs {
        margin-top: 3%;
        border: none;
        background: #0062cc;
        border-radius: 1.5rem;
        width: 28%;
        float: right;
    }
    .register .nav-tabs .nav-link {
        padding: 2%;
        height: 34px;
        font-weight: 600;
        color: #fff;
        border-top-right-radius: 1.5rem;
        border-bottom-right-radius: 1.5rem;
    }
    .register .nav-tabs .nav-link:hover {
        border: none;
    }
    .register .nav-tabs .nav-link.active {
        width: 100px;
        color: #0062cc;
        border: 2px solid #0062cc;
        border-top-left-radius: 1.5rem;
        border-bottom-left-radius: 1.5rem;
    }
    /* .register-heading {
        text-align: center;
        margin-top: 8%;
        margin-bottom: -15%;
        color: #495057;
    } */
    /* .text-3d {
        text-shadow: 2px 8px 6px rgba(0, 0, 0, 0.2), 0px -5px 35px rgba(255, 255, 255, 0.3);
    } */
    /* .inpt {
        border: 1px solid #3043e0 !important;
        border-left: 6px solid #3043e0 !important;
    } */
    .popup-logo {
        left: 0;
        right: 0;
        top: -30px;
        position: absolute;
        text-align: center;
        background: #fff;
        /* display: inline-block; */
        
        width: 80px;
        height: 80px;
        border-radius: 50px;
        margin: auto;
        padding-top: 10px;
    }
    .popup-text {
        width: 100%;
        padding: 38px 0px 0px 0px;
        position: relative;
    }
    .modal-body iframe {
        width: 438px !important;
        height: 245px !important;
    }
    .modal {
        background-color: rgba(0, 0, 0, 0.8);
    }
    .popup-text p {
        margin-bottom: 0;
    }
    /* #myModal .modal-body {
        padding: 20px 20px;
        border: 4px solid #3d70c0;
    } */
    #myModal .tab-content {
        padding: unset;
        border: none;
    }
    #myModal .modal-body .contact_form {
        margin-bottom: 20px;
    }
    .modal-body .contact_form input,
    .modal-body .contact_form .register-form-area select,
    .register-form-area .modal-body .contact_form select,
    .modal-body .contact_form .register-form-area textarea,
    .register-form-area .modal-body .contact_form textarea {
        height: 50px;
        background-color: #eeeeee;
        padding: 15px;
        border-radius: 4px;
        margin-bottom: 10px;
        width: 100%;
        border: none;
    }
    /* #myModal button#btnSubmit {
        background: blue;
        border: none;
        width: 100%;
        border-radius: 30px;
        padding: 10px;
        color: #fff;
        background: linear-gradient(45deg, #0288d1, #26c6da) !important;
    } */
    #myModal a#thispwd {
        font-size: 15px;
    }
    div#myModal {
        overflow: hidden;
    }
    .modal-header {
        /* background: linear-gradient(to right, #ef2b6a 0%, #f7acbe 55%, #ff436f 100%); */
        background-color: #d53e3b;
        color: #fff;
    }
    /* .card {
                    position: relative;
                    display: -ms-flexbox;
                    display: flex;
                    -ms-flex-direction: column;
                    flex-direction: column;
                    min-width: 0;
                    word-wrap: break-word;
                    background-color: #c0ddec73;
                    background-clip: border-box;
                    border: 1px solid rgba(28, 85, 255, 0.56);
                    border-radius: .25rem;
                } */
    *,
    ::after,
    ::before {
        box-sizing: border-box;
    }
    .modal-content {
        pointer-events: auto;
    }
    /* .btnverifyotp {
        float: right;
        border: none;
        border-radius: 1.5rem;
        padding: 2%;
        background: #0062cc;
        color: #fff;
        font-weight: 600;
        width: 20%;
        cursor: pointer;
        margin-bottom: 2%;
        margin-left: 2%
    } */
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
</style>
@endpush
@section('content')
    @if (count($errors) > 0){
    <div id="controlererror" style="display:none">
        @foreach($errors->all() as $error) {{$error}}
        @endforeach
    </div>
    @endif

    <div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-hidden="true" style="margin-top:2px!important;">
        <div class="modal-dialog  modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header backgroud-style gradient-bg">
                    {{-- <div class="gradient-bg"></div> --}}
                    <div class="popup-logo"> <img src="{{asset('assets/images/nic1.png')}}" alt=""> </div>
                    <div class="popup-text text-center">
                        @if (isset($logo))
                        <p><img src="{{asset('assets/images/' . $logo)}}"></p>
                        @else
                        <p><img src="{{asset('assets/images/nic.png')}}"></p>
                        @endif

                        {{-- <p style="font-size: larger;font-weight: bold;color: #1515b0;">Digital India Internship</p> --}}
                    </div>
                </div>
                <div class="modal-body">
                    <div class="tab-content">
                        <div class="tab-pane container active" id="login">
                            <div class="text-danger em" id="activeerror"></div><span class="error-response text-danger em"></span> <span class="success-response text-success"></span>
                            <form class="contact_form" id="intloginForm" name="intloginForm" action="{{route('internshipuserlogin')}}" method="POST" autocomplete="off">
                                @csrf
                                <?php $randomString = 0; ?>
                                <input type="hidden" name="enckey" id="enckey" value="<?php echo $randomString; ?>">
                                <div class="contact-info mb-2">
                                    {{html()->email('email')->class('form-control mb-0 email')->placeholder(__('validation.attributes.frontend.email'))->attribute('maxlength', 191)->id('currentemail')->required()}}<span id="login-email-error" class="text-danger"></span>
                                </div>
                                <div class="contact-info mb-2">
                                    {{html()->password('password')->class('form-control mb-0 pass')->placeholder(__('validation.attributes.frontend.password'))->required()}}<span id="login-password-error" class="text-danger passw"></span> <span id="login-captcha-error-message"
                                        class="text-danger "></span>
                                </div>
                                @if (config('access.captcha.registration'))
                                <div class="form-group">
                                    <label for="mathgroup">Please solve the following math
                                        function:{{app('mathcaptcha')->label()}}</label> {!! app('mathcaptcha')->input(['class'=> 'form-control', 'id'=> 'mathgroup']) !!}
                                    <div class="text-danger em" id="activeerror1"></div>
                                    @if ($errors->has('mathcaptcha'))
                                    <span class="help-block">
                                        <strong>{{$errors->first('mathcaptcha')}}</strong>
                                    </span> @endif
                                </div>
                                <span id="login-captcha-error" class="text-danger cap"></span> @endif
                                <div class="input-group form-group">
                                    <span class="input-group-addon">
                                        <i class="glyphicon glyphicon-user color-blue"></i>
                                    </span>
                                </div>

                                <div class="container-login100-form-btn">
                                    <div class="wrap-login100-form-btn d-flex mt-4 px-1">
                                        {{-- <div class="login100-form-bgbtn"></div> --}}
                                        <button class="login100-form-btn btn btn-success btn-rounded" type="submit" id="btnSubmit" value="Submit" style="flex:1;"> Login </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal CustomModal totalnicheareauser" id="verifymobilemodal">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Validate OTP (One Time Password)</h5> 
                    {{-- <button type="button" class="btn-close" data-mdb-dismiss="modal" aria-label="Close"></button>                 --}}
                </div>
                {{--
                <form method="POST" action="{{route('verifyotp')}}"> --}}
                    <div class="modal-body"> @csrf
                        {{-- <div class="card" style="border 1px solid blue"> --}}

                            <div class="row my-4" style="margin-top:2%;margin-left:2%;">
                                <div class="col col-md-6">
                                    <div class="form-group">
                                        <div style="line-height: 2%;vertical-align: center;margin-top: 4%;">
                                            <p>Enter OTP Received On Email</p><span id="emailotp"> </span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col col-md-4">
                                    <div class="form-group">
                                        <span class="" id="emailspan">
                                        <input type="text" id="otpemail" name="otpemail" class="form-control inpt "
                                            placeholder="Enter Otp *" value="" required />
                                    </span>
                                    </div>
                                </div>
                                <div class="col col-md-2">
                                    <div class="form-group"> <button type="button" class="btn btn-primary resend" data-type='email'>Resend</button> </div>
                                </div>
                            </div>
                            {{--
                            <div class="row" style="margin-top:2%;margin-left:2%;">
                                <div class="col col-md-6">
                                    <div class="form-group imgCpatch" style="background:linear-gradient(135deg, #71b7e6, #9b59b6);font-weight:bold;width:60%;text-align:center">
                                        <label for="mathgroup">{{app('mathcaptcha')->label()}}=?</label>
                                    </div>
                                </div>
                                <div class="col col-md-4">
                                    <div class="form-group"> <input type="password" class="form-control inpt" placeholder="captcha *" value="" /> </div>
                                </div>
                            </div> --}}
                            <div class="row" style="margin-top:2%;margin-left:2%;">
                                <div class="col col-md-12 float-right p-2">
                                    <div class="form-group d-flex justify-content-center mt-4"> <button id="otpverifybtn" type="button" class="btnverifyotp btn btn-success btn-rounded">Submit</button> </div>
                                </div>
                            </div>
                        {{-- </div> --}}
                    </div>
                    {{-- </form> --}}
            </div>
        </div>
    </div>

    <div class="row d-flex justify-content-center align-items-center main-content-area p-4">
        <div class="card col-md-10 col-lg-8">
            <div class="card-body p-0">
                <div class="register">
                    <div class="row pe-3">
                        <div class="d-none d-md-block register-left-image rounded-5 col-sm-5 col-md-3"></div>
                        <div class="d-none d-md-block register-left-filter rounded-5 col-sm-5 col-md-3"></div>
                        <div class="d-none d-md-flex col-12 col-sm-5 col-md-3 register-left text-white rounded-5 d-flex flex-column py-2">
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
                                        {{-- </div> --}}
                                    {{-- </div> --}}
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-md-9 register-right px-3" style="display: none">
                            <!-- <div class="nav nav-tabs nav-justified" id="logintab" role="tablist">
                                <span class="nav-item"> <a class="nav-link" id="home-tab" data-toggle="" href="#" role=""
                                        aria-controls="" aria-selected="true">Click Here For Login </a> </span>
                            </div> -->
                            {{-- <div class="tab-content" id="myTabContent"> --}}
                                {{-- <div class="tab-pane fade show active" id="home" role="tabpanel" aria-labelledby="home-tab"> --}}
                                      <!--    <div class="container-fluid row p-0">
                                            <div class="col d-flex justify-content-end">
                                                <a class="my-4" target="_blank"
                                    href="{{asset('DII/guideline/Internship-Scheme-NIC-2022.pdf')}}" style="background-color: #D7D36A;color: #391D0C;font-size: 20px;font-weight: bold;">Digital India Internship Guidelines</a>
                                        </div>
                                    </div>  -->                                  {{-- <h5 class="mb-2">Register</h5> --}}
                                        <div class="container-fluid row p-0">
                                            <h4 class="register-heading text-3d mb-4 col-9"><b>Register New User</b></h4>
                                    </div>                                    {{-- <h5 class="mb-2">Register</h5> --}}
                                    <form id="registrationForm">
                                        @csrf
                                        {{-- <div style="margin-top:10%;padding: 10%;"> --}}
                                            <div class="row register-form">
                                                <div class="col-12 col-md-6 d-flex flex-column justify-content-end my-2">
                                                    <div class="form-group" style="margin-bottom:0rem !important">
                                                        <!-- <div id="" class="">Name <span class="text-danger">*</span></div> -->
                                                        <div class="form-outline">
                                                            <input type="text" id="fullname" name="fullname" class="form-control inpt nametext name" placeholder="Name" value="" required />
                                                            <label class="form-label" for="fullname">Name</label>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-6 my-2">

                                                    <div class="form-group d-flex flex-column" style="margin-bottom:0rem !important">
                                                        {{-- <div id="" class="">Gender <span class="text-danger">*</span></div> --}}
                                                        <label class="form-label my-0">Gender</label>
                                                        <div class="maxl">
                                                            <label class="radio inline">
                                                                <input type="radio" name="gender" value="1" checked>
                                                                <span> Male </span>
                                                            </label>
                                                            <label class="radio inline">
                                                                <input type="radio" name="gender" value="2">
                                                                <span>Female </span>
                                                            </label>
                                                            <label class="radio inline">
                                                                <input type="radio" name="gender" value="3">
                                                                <span>Other </span>
                                                            </label>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-6 my-2">
                                                    <div class="form-group" style="margin-bottom:0rem !important">
                                                        <!-- <div id="" class="">Email <span class="text-danger">*</span></div> -->
                                                        <div class="form-outline">
                                                            <input type="email" id="useremail" name="useremail" class="form-control inpt inputemail" placeholder="Email" value="" onkeyup="return forceLower(this.value);" required />
                                                            <label class="form-label" for="useremail">Email</label>
                                                        </div>
                                                    </div>
                                                </div>
                                            {{-- </div> --}}
                                            {{-- <div class="row register-form" style="margin-bottom:0rem !important"> --}}
                                                <div class="col-md-6 my-2">
                                                    <div class="form-group">
                                                        <!-- <div id="" class="">Mobile <span class="text-danger">*</span></div> -->
                                                        <div class="form-outline">
                                                            <input type="text" minlength="10" maxlength="10" name="txtEmpPhone" id="txtEmpPhone" class="form-control inpt txtEmpPhone" placeholder="Phone" onchange="checkMobile(this.value)" value="" />
                                                            <label class="form-label" for="txtEmpPhone">Mobile</label>
                                                        </div>
                                                    </div>
                                                </div>
                                            
                                                {{-- <div class="row"> --}}
                                                    <div class="col-md-6 my-2">
                                                        <div class="form-group" style="margin-bottom:0rem !important">
                                                            <!-- <div id="" class="">Password <span class="text-danger">*</span></div> -->
                                                            <div class="form-outline">
                                                                <input type="password" class="form-control inpt pass" data-mdb-showcounter="true" maxlength="20" id="passwordfld" name="password" placeholder="Password"  value="" onchange="checkCpassword(),checkPasswordLength(this.value)" onkeyup="passwordStrength(this.value)" />
                                                                <label class="form-label" for="passwordfld">Password</label>
                                                                <div class="form-helper"></div>
                                                            </div>
                                                            <div id="passwordDescription" class="passwordDescription"></div>
                                                            <div id="passwordStrength" class="strength0 passwordStrength"></div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6 my-2">
                                                        <div class="form-group" style="margin-bottom:0rem !important">
                                                            {{-- <div id="" class="">Confirm Password <span class="text-danger">*</span></div> --}}
                                                            <div class="form-outline">
                                                                <input type="password" class="form-control inpt cpass" data-mdb-showcounter="true" maxlength="20" name="cpassword" id="cpassword" placeholder="Confirm Password" onchange="checkCpassword()" value="" />
                                                                <label class="form-label" for="cpassword">Confirm Password</label>
                                                                <div class="form-helper"></div>
                                                            </div>
                                                        </div>
                                                    </div>
                                            </div>
                                            <div class="row mt-1">
                                                    <div class="col-12">
                                                        <div class="container-fluid p-0">
                                                            <div class="form-text text-danger">*Password must be between 8 and 20 characters.At least one Uppercase, one Lowercase and one Special character.</div>
                                                        </div>
                                                    </div>
                                            </div>
                                            <div class="row register-form">
     
                                                {{-- <div class="col-md-6 my-2">

                                                    <div class="form-group d-flex flex-column" style="margin-bottom:0rem !important">
                                                        <div id="" class="">Gender <span class="text-danger">*</span></div>
                                                        <label class="form-label my-0">Gender</label>
                                                        <div class="maxl">
                                                            <label class="radio inline">
                                                                <input type="radio" name="gender" value="1" checked>
                                                                <span> Male </span>
                                                            </label>
                                                            <label class="radio inline">
                                                                <input type="radio" name="gender" value="2">
                                                                <span>Female </span>
                                                            </label>
                                                            <label class="radio inline">
                                                                <input type="radio" name="gender" value="3">
                                                                <span>Other </span>
                                                            </label>
                                                        </div>
                                                    </div>
                                                </div> --}}
                                            </div>
                                            <div class="col-12 d-flex justify-content-center mt-4">
                                                <div class="row register-form">
                                                    <div class="card col-12" style="background-color: #F6F3ED;">
                                                        <div class="card-body">
                                                            <div class="row">
                                                                <div class="col-12 p-0 rounded">
                                                                    <div class="form-group imgCpatch" id="captcha_image">
                                                                        {{-- <div class="col-md-2"> </div> --}}
                                                                        <div class="col imgCpatch">
                                                                            <p class="text-center">{{app('mathcaptcha')->label()}}=?</p>
                                                                            <input type="hidden" id="hidcapcha" value="{{app('mathcaptcha')->label()}}">
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="col-12">
                                                                    <div class="form-group">
                                                                        <div id="" class="">Please solve the math function:<span class="text-danger">*</span></div>
                                                                        <input type="text" class="form-control inpt" id="captcha" name="mathcaptcha" placeholder="Captcha" value="" />
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row register-form py-2">
                                                {{-- <div class="col-md-6">
                                                </div> --}}
                                                <div class="col-12 my-4">
                                                    <div class="px-4">
                                                        <a href="#" class="toggleForms float-start">Sign In Instead</a>
                                                        <button id="registerbtn" type="button" class="btnRegister btn btn-primary btn-rounded float-end" >Register</button>
                                                    </div>
                                                </div>
                                            </div>
                                            {{-- <div class="row register-form">
                                                <div class="col-md-12">
                                                    <p style="color:green;line-height:1">
                                                        Password must be between 8 and 20 characters.At least one Uppercase, one Lowercaseone and one Special character.
                                                    </p>
                                                </div>
                                            </div> --}}
                                        {{-- </div> --}}
                                    </form>
                                {{-- </div> --}}
                            {{-- </div> --}}
                        </div>
                        <div class="col-md-9 register-right px-3">
                            <div class="row p-4 pe-0">
                               <!-- <div class="col-12 d-flex justify-content-end">
                                    <a target="_blank"
                                    href="{{asset('DII/guideline/Internship-Scheme-NIC-2022.pdf')}}" style="background-color: #D7D36A;color: #391D0C;font-size: 20px;font-weight: bold;">Digital India Internship Guidelines</a>
                                </div> -->
                                <div class="col-9 col-xl-9 offset-xl-3">
                                    <h4>Sign In</h4>
                                </div>
                                <div class="col-12">

                                    <div class="row">
                                        <form class="contact_form" id="intloginForm" name="intloginForm" action="{{route('internshipuserlogin')}}" method="POST" autocomplete="off">
                                            @csrf
                                            <?php $randomString = 0; ?>
											 <input type="hidden" name="active" id="active" value="1">
                                            <input type="hidden" name="enckey" id="enckey" value="<?php echo $randomString; ?>">
                                            <div class="row">
                                                <div class="col-12 row">
                                                    <div class="col-md-8 col-xl-6 offset-xl-3 ">
                                                        <div class="contact-info my-4">
                                                            <div class="form-outline">
                                                                {{html()->email('email')->class('form-control mb-0 email')->placeholder(__('validation.attributes.frontend.email'))->attribute('maxlength', 191)->id('currentemail')->required()}}
                                                                <label class="form-label" for="fullname">@lang('validation.attributes.frontend.email')</label>
                                                            </div>
                                                            <span id="login-email-error" class="text-danger"></span>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-12 row">
                                                    <div class="col-md-8 col-xl-6 offset-xl-3 mb-4">
                                                        <div class="contact-info mb-2">
                                                            <div class="form-outline">
                                                                {{html()->password('password')->class('form-control mb-0 pass')->placeholder(__('validation.attributes.frontend.password'))->required()}}
                                                                <label class="form-label" for="fullname">@lang('validation.attributes.frontend.password')</label>
                                                            </div>
                                                            <span id="login-password-error" class="text-danger passw"></span>
                                                            <span id="login-captcha-error-message" class="text-danger "></span>
                                                        </div>
                                                    </div>
                                                </div>
                                                @if (config('access.captcha.registration'))
                                                <div class="col-12 row">
                                                    <div class="col-md-8 col-xl-6 offset-xl-3 my-4">
                                                        <div class="card col-12" style="background-color: #F6F3ED;">
                                                            <div class="card-body">
                                                                <div class="row">
                                                                    <div class="col-12 p-0 rounded">
                                                                        <div class="form-group imgCpatch" id="captcha_image">
                                                                            {{-- <div class="col-md-2"> </div> --}}
                                                                                <p class="text-center">{{app('mathcaptcha')->label()}}=?</p>
                                                                                <div class="text-danger em" id="activeerror1"></div>
                                                                                @if ($errors->has('mathcaptcha'))
                                                                                <span class="help-block">
                                                                                    <strong>{{$errors->first('mathcaptcha')}}</strong>
                                                                                </span>
                                                                                @endif
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-12">
                                                                        <div class="form-group">
                                                                            <div id="" class="">Please solve the math function:<span class="text-danger">*</span></div>
                                                                            {!! app('mathcaptcha')->input(['class'=> 'form-control', 'id'=> 'mathgroup']) !!}
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                    </div>
                                                </div>
                                                    {{-- <div class="form-group mt-3">
                                                        <label for="mathgroup">Please solve the following math
                                                            function:{{app('mathcaptcha')->label()}}</label> {!! app('mathcaptcha')->input(['class'=> 'form-control', 'id'=> 'mathgroup']) !!}
                                                        <div class="text-danger em" id="activeerror1"></div>
                                                        @if ($errors->has('mathcaptcha'))
                                                        <span class="help-block">
                                                            <strong>{{$errors->first('mathcaptcha')}}</strong>
                                                        </span>
                                                        @endif
                                                    </div>
                                                    <span id="login-captcha-error" class="text-danger cap"></span>  --}}
                                                    @endif
                                                    {{-- <div class="input-group form-group">
                                                        <span class="input-group-addon">
                                                            <i class="glyphicon glyphicon-user color-blue"></i>
                                                        </span>
                                                    </div> --}}
                                                <div class="container-login100-form-btn pt-3 col-md-8 col-xl-6 offset-xl-3">
                                                    <div class="wrap-login100-form-btn mt-4">
                                                        {{-- <div class="login100-form-bgbtn"></div> --}}
                                                        <button class="login100-form-btn btn btn-primary float-end" type="submit" id="btnSubmit" value="Submit"> Login </button>
                                                        <div class="d-flex flex-column">
														   @if(date("Y-m-d H:i:s") < '2022-12-30 23:59:59' )
                                                            <a href="#" class="toggleForms mb-2">New User? Create Account</a>
														  @endif
                                                            <a href="{{route('forget.password.get')}}" >Forgot Password</a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </form>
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
    function passwordStrength(password) {
        var desc = new Array();
        desc[0] = "";
        desc[1] = "Weak";
        desc[2] = "Better";
        desc[3] = "Medium";
        desc[4] = "Strong";
        desc[5] = "Strongest";
        var score = 0;
        if (password.length > 1) score++;

        //if password has both lower and uppercase characters give 1 point
        if ((password.match(/[a-z]/)) && (password.match(/[A-Z]/))) score++;

        //if password has at least one number give 1 point
        if (password.match(/\d+/)) score++;

        //if password has at least one special caracther give 1 point
        if (password.match(/.[!,@,#,$,%,^,&,*,?,_,~,-,(,)]/)) score++;

        //if password bigger than 7 give another 1 point
        if (password.length > 7) score++;

        $("#passwordDescription").html(desc[score]);
        document.getElementById("passwordStrength").className = "strength" + score;

        $("#passwordDescription").show();
    }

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
            $('#passwordStrength').removeAttr('class');
            $("#passwordDescription").hide();
        }
    }

    function checkCpassword() {

        var password = $('#passwordfld').val();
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




    $('.numOnly').on("keyup change", function() {

        var yourInput = $(this).val();
        re = /[0123456789]/gi;
        var isSplChar = re.test(yourInput);
        if (!isSplChar || isNaN(yourInput)) {
            $(this).val("");
        }
    });

    $('.txt_box').keyup(function() {
        var yourInput = $(this).val();
        re = /[0123456789`~!@#$%^&*()_|+\-=?;:'",.<>\{\}\[\]\\\/]/gi;
        var isSplChar = re.test(yourInput);
        if (isSplChar) {
            var no_spl_char = yourInput.replace(/[0123456789`~!@#$%^&*()_|+\-=?;:'",.<>\{\}\[\]\\\/]/gi, '');
            $(this).val(no_spl_char);
        }
    });

    $('.nametext').keyup(function() {
        var yourInput = $(this).val();
        re = /[0123456789`~!@#$%^&*()_|+\-=?;:'",<>\{\}\[\]\\\/]/gi;
        var isSplChar = re.test(yourInput);
        if (isSplChar) {
            var no_spl_char = yourInput.replace(/[0123456789`~!@#$%^&*()_|+\-=?;:'",<>\{\}\[\]\\\/]/gi, '');
            $(this).val(no_spl_char);
        }
    });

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



    $('.txtEmpPhone').on("keyup change", function() {
        var yourInput = $(this).val();
        re = /[0123456789]/gi;
        var isSplChar = re.test(yourInput);
        if (!isSplChar || isNaN(yourInput)) {
            $(this).val("");
        }
    });

    function checkMobile(value) {
        var NumberRegex = /^[0-9]*$/;
        if (value.length < 10 || value.length > 10) {
            if (NumberRegex.test(value)) {
                swal("Invalid Mobile Number.", "", "warning");
                $(".mobileNum").val('');
            }
        }
    }

    var has_error = {{$errors->count() > 0 ? 'true' : 'false'}}
    if (has_error) {
        debugger;
        swal({
			title: '',
			  text: $("#controlererror").html(),
          
            type: 'warning',
            showClosebutton: true,

        })
        $('#myModal').modal('show');
    }
</script>
<script>
    // $(document).on('click', '#DoubleModallogin', function(e) {
    //     $('myModal').css({
    //         top: 0,
    //         left: 0,
    //         transform: 'scale(0.1, 0.1)'
    //     });
    //     $('#myModal').modal('show');
    // });
    $(document).on('click', '.toggleForms', function(e) {
        $('.register-right').toggle();
    });
</script>
<script>
    var emailChk = 0;
    var mobileChk = 0;
    $(document).ready(function() {
        //registration form validation
        $('#registerbtn').click(function(e) {
            debugger;


            var captchaval = eval($('#hidcapcha').val());
            var captcha = $('#captcha').val();
            if ($("#fullname").val() == "") {
                swal("Enter Your Name", "", "warning");
                $("#fullname").focus();
                return false;
            }

            if ($("#useremail").val() == "") {
                swal("Enter Your Email", "", "warning");

                return false;
            }

            if ($("#passwordfld").val() == "") {
                swal("Enter Password", "", "warning");
                $("#passwordfld").focus();
                return false;
            }

            if ($("#txtEmpPhone").val() == "") {
                swal("Enter Your Mobile", "", "warning");
                $("#txtEmpPhone").focus();
                return false;
            }

            if ($("#cpassword").val() == "") {
                swal("Enter Confirm Password", "", "warning");
                $("#cpassword").focus();
                return false;
            }

            if ($("#captcha").val() == "") {
                swal("Enter Captcha", "", "warning");
                $("#cpassword").focus();
                return false;
            }




            if (captchaval != captcha) {
                swal("Wrong Captcha Value", "", "warning");
                $("#fullname").focus();
                return false;
            }

            Promise.all([
                // $.post("{{route('internship.mobile_otp')}}",{_token: "{{csrf_token()}}" ,mobile:$('#txtEmpPhone').val()})
                //     .done(function(){
                //     mobileChk = 1;
                // }).fail(function(){
                //     /* Handle Fails Here */
                // }) ,
                $.post("{{route('internship.email_otp')}}", {
                    _token: "{{csrf_token()}}",
                    email: $('#useremail').val()
                })
                .done(function() {
                    emailChk = 1;
                }).fail(function() {
                    /* Handle Fails Here */
                })
            ]).then(function() {
                if (emailChk == 1) {
                    $('#verifymobilemodal').modal('show');
                }
            });

        });
		
    });

    $('#otpverifybtn').click(function() {
        var data = $('#registrationForm').serializeArray();
        console.log(data);
        // var mobile_otp = {name:'mobile_otp', value:$('#otpmobile').val()}
        var email_otp = {
            name: 'email_otp',
            value: $('#otpemail').val()
        }
        data.push(email_otp)
        var submit = $.post("{{route('internship.register')}}", data);
        submit.done(function(response) {
            response = JSON.parse(response);
            if (response.message == "success") {
                swal('Account Verified and Created', "", 'success');
                $('#verifymobilemodal').modal('hide');
                // $('#myModal').modal('show');
                $('.register-right').toggle();
            } else {
                return false;
            }
        });
        submit.fail(function() {
            /*handle Errors and Validation Errors here*/
        });
    });
    $(document).on('click', '.resend', function() {

        /* Feel free to set timeout function to block requests on resend here */

        type = $(this).data('type');
        if (type == 'email') {
            var jqXhr = $.post("{{route('internship.email_otp')}}", {
                _token: "{{csrf_token()}}",
                email: $('#useremail').val()
            });
        } else {
            var jqXhr = $.post("{{route('internship.mobile_otp')}}", {
                _token: "{{csrf_token()}}",
                mobile: $('#txtEmpPhone').val()
            });
        }
    });
    $(document).on('click', '#logintab', function() {
        $('#myModal').modal('show');
    });

    $(document).on('click', '#logintab', function() {
        $('#myModal').modal('show');
    });




    var closeButtonClicked = false;

    $('.btnverifyotp').on('click', function() {
        closeButtonClicked = true;
    });


    $('#verifymobilemodal').on('hide.bs.modal', function(e) {
        debugger;
        if (!closeButtonClicked) {
            e.preventDefault();
            e.stopPropagation();
            return false;
        }
        closeButtonClicked = false;

    });

    @if(Session::has('message'))
			swal("Success","{{Session::get('message')}}","success");       
    @endif
</script>
<script>
    function forceLower(strInput) 
    {
    strInput.value=strInput.value.toLowerCase();
    }​
</script>
@endpush
