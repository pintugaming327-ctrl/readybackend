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
        <br /> @endforeach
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
                                        {{-- </div> --}}
                                    {{-- </div> --}}
                                </div>
                            </div>
                        </div>
                        <div class="col-md-9 register-right px-3">
                            <div class="row p-4">
                             <!--   <div class="col-12 d-flex justify-content-end">
                                    <a target="_blank"
                                    href="{{asset('DII/guideline/Internship-Scheme-NIC-2022.pdf')}}" style="background-color: #D7D36A;color: #391D0C;font-size: 20px;font-weight: bold;">Digital India Internship Guidelines</a>
                                </div>-->
                                @if (Session::has('message'))
                                    <div class="col-12 mt-4">
                                        <div class="alert alert-success">
                                            {{Session::get('message')}}
                                        </div>
                                    </div>         
                                @endif
                                <div class="col-9 col-xl-9 offset-xl-3 mt-4">
                                    <h4>Enter Your Registered Email</h4>
                                </div>
                                <div class="col-12">
                                    <div class="row">
                                        <form class="contact_form" id="intloginForm" name="intloginForm" action="{{ route('forget.password.post') }}" method="POST" autocomplete="off">
                                            @csrf
                                            <?php $randomString = 0; ?>
                                            <input type="hidden" name="enckey" id="enckey" value="<?php echo $randomString; ?>">
                                            <div class="row">
                                                <div class="col-12 row">
                                                    <div class="col-8 col-xl-6 offset-xl-3 ">
                                                        <div class="contact-info my-4">
                                                            <div class="form-outline">
                                                                {{html()->email('email')->class('form-control mb-0 email')->placeholder(__('validation.attributes.frontend.email'))->attribute('maxlength', 191)->id('currentemail')->required()}}
                                                                <label class="form-label" for="fullname">@lang('validation.attributes.frontend.email')</label>
                                                            </div>
                                                            <span id="login-email-error" class="text-danger"></span>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="container-login100-form-btn pt-3 col-8 col-xl-6 offset-xl-3">
                                                    <div class="wrap-login100-form-btn mt-4">
                                                        <a href="{{route('internship')}}">Login</a>

                                                        {{-- <div class="login100-form-bgbtn"></div> --}}
                                                        <button class="login100-form-btn btn btn-primary float-end" type="submit" id="btnSubmit" value="Submit"> Send Reset Link To Email </button>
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


</script>
@endpush
