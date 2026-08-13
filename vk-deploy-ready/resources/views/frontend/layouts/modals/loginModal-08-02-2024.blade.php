<?php
//session_start();
use Session as session;

    date_default_timezone_set("Asia/Kolkata");

    $characters = '=';
    $charactersLength = strlen($characters);
    $randomString = '';
    for ($i = 0; $i < 32; $i++)
    {
      $randomString .= $characters[rand(0, $charactersLength - 1)];
    }
?>
<script src="{{asset('js/encryption/crypto-js-4.0.0/crypto-js.js')}}"></script>
<script src="{{asset('js/encryption/Encryption.js')}}"></script>
<style>
canvas {
  display: none;
}

.captcha {
  height: 50px;
  margin-top: 20px;
}

.captcha_audio {
  height: 40px;
  margin-top: 30px;
  display: none;
}

.login100-form-btn:disabled {
    background: #ccc !important;
    color: #999; 
    cursor: not-allowed;
}

.block {
  display: block;
}
    .modal-dialog {
        margin: 1.75em auto;
        min-height: calc(100vh - 60px);
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    #myModal .close {
        position: absolute;
        right: 0.3rem;
    }

    .g-recaptcha div {
        margin: auto;
    }

    .modal-body .contact_form input[type='radio'] {
        width: auto;
        height: auto;
    }
    .modal-body .contact_form textarea{
        background-color: #eeeeee;
        padding: 15px;
        border-radius: 4px;
        margin-bottom: 10px;
        width: 100%;
        border: none
    }
    .otp_button{
        padding-left: 15px;
        border-radius: 15px !important;
        height: fit-content;
        margin-right: 15px;
        width: 15rem;
    }
    .otp_button:disabled{
        background-color: #3f4a56b3;
        border-color: #3f4a56b3;
    cursor: not-allowed;
    }
    @media (max-width: 768px) {
        .modal-dialog {
            min-height: calc(100vh - 20px);
        }

        #myModal .modal-body {
            padding: 15px;
        }
    }
.btn-info:hover {
    color: #fff;
    background-color: #0069d9;
    border-color: #0062cc;
}
.btn-info {
    color: #fff;
    background-color: #007bff;
    border-color: #007bff;
}
</style>
@if(!auth()->check())
<div class="modal fade" id="DoubleModal" tabindex="-1" role="dialog" aria-hidden="true" style="margin-top:2px!important;">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header backgroud-style">
                    <div class="gradient-bg"></div>
                        <div class="popup-logo">
                            <img src="{{asset('assets/images/nic1.png')}}" alt="">
                        </div>
                    <div class="popup-text text-center">
                        @if(isset($logo))
                        <p><img src="{{asset('assets/images/'.$logo)}}"></p>
                        @else
                        <p><img src="{{asset('assets/images/nic.png')}}"></p>
                        @endif
                    </div>
                   

                </div>

                <div class="modal-body">
                <h5>Login Notice</h5>   
                <hr> 
                            <ul style="list-style-type: disc!important;">
                                <li style="list-style-type: disc!important;padding-left: 15px;">
                                General users can login through NIC Single Sign-On Platform (Parichay).
                                
                                </li>
                                <li style="list-style-type: disc!important;padding-left: 15px;">
                                    If you are a Guest user, login as Guest Login.
                                </li>
                            </ul>
                            <hr>
                            <div class="float-right">
                            <a class="btn btn-success"  href="{{route('parichay-login')}}" style="padding: 10px;">Login with Parichay</a>
                            @php
                            $ip = Request::ip();                                                    
                            $whiteIps = ['10.1.39.117', '10.1.39.111','10.1.39.110','10.1.39.115','10.1.39.116','10.1.39.113','10.1.39.114'];
       
                            if(in_array($ip, $whiteIps)){
                            @endphp
                            <a class="btn btn-info text-white" data-dismiss="modal" id="openLoginModal" style="padding: 10px;">Guest Login</a>
                           @php } @endphp

                            </div> 
                </div>
            </div>
        </div>
</div>
    <div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-hidden="true" style="margin-top:2px!important;">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header backgroud-style">
                    <div class="gradient-bg"></div>
                        <div class="popup-logo">
                            <img src="{{asset('assets/images/nic1.png')}}" alt="">
                        </div>
                    <div class="popup-text text-center">
                        @if(isset($logo))
                        <p><img src="{{asset('assets/images/'.$logo)}}"></p>
                        @else
                        <p><img src="{{asset('assets/images/nic.png')}}"></p>
                        @endif
                    </div>
                   

                </div>

                <!-- Modal body --> 
                <div class="modal-body">
                    <div class="tab-content">
                        <div class="tab-pane container active" id="login">
                            <div class="text-danger em" id="activeerror"></div>
                            <span class="error-response text-danger em"></span>
                            <span class="success-response text-success"></span>
                            <form class="contact_form" id="loginForm" name="loginForm" action="{{route('frontend.auth.login.post')}}"
                                  method="POST" enctype="multipart/form-data" autocomplete="off">
                                  @csrf
                                <!--onSubmit="return validate2();"-->
                                <!-- {{ html()->email('email')
                                        ->class('form-control mb-0 email')
                                        ->placeholder(__('validation.attributes.frontend.email'))
                                        ->attribute('maxlength', 191)
                                        ->id('currentemail')
                                        ->required()
                                        }} -->

                                <input type="hidden" name="enckey" id="enckey" value="<?php echo $randomString; ?>">
                                <div class="contact-info mb-2">
                                    {{ html()->email('email')
                                        ->class('form-control mb-0 email')
                                        ->placeholder(__('validation.attributes.frontend.email'))
                                        ->attribute('maxlength', 191)
                                        ->id('currentemail')
                                        ->attributes(['onkeyup' => 'convertToLowercase(this)'])
                                        ->required()
                                        }}
                                    <span id="login-email-error" class="text-danger"></span>

                                </div>
                                <div class="contact-info mb-2">
                                    {{ html()->password('password')
                                                    ->class('form-control mb-0 pass')
                                                    ->placeholder(__('validation.attributes.frontend.password'))
                                                    ->required()
                                                    ->attributes(['oncontextmenu' => 'return false'])
                                                    }}
                                    <span id="login-password-error" class="text-danger passw"></span>
                                    <span id="login-captcha-error-message" class="text-danger "></span>
                                </div>
                            <!-- @if(config('access.captcha.registration'))
                                    <div class="form-group">
                                        <label for="mathgroup">Please solve the following math function: {{ app('mathcaptcha')->label() }}</label>
                                        {!! app('mathcaptcha')->input(['class' => 'form-control', 'id' => 'mathgroup']) !!}
                                        <div class="text-danger em" id="activeerror1"></div>
                                        @if ($errors->has('mathcaptcha'))
                                            <span class="help-block">
                                                <strong>{{ $errors->first('mathcaptcha') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                    <span id="login-captcha-error" class="text-danger cap"></span>
                                    
                            @endif -->
                                
                                <div class="form-group" style="display: flex;">
                                    <div id="captcha">
                                    </div>
                                    <img id="captchaImg" class="block" src="" alt="Captcha">  
                                    <span><i class="fa fa-refresh reloadCaptcha" aria-hidden="true"></i></span>
                                    <!-- <button class="reloadCaptcha" onClick="generateCAPTCHA ()"><i class="fa fa-refresh" aria-hidden="true"></i></button>     -->
                                </div>
                                <span id="captcha-errorMsg" class="text-danger cap"></span>
                                <input type="text" id="captchaTextBox" name="captcha_inp" placeholder="Enter Captcha" required/>
                                <span id="captcha-errorMsg" class="text-danger cap"></span>
                            <!-- Captcha img Code End -->

                            <div class="form-group" style="display: flex;">
                                <button class="btn btn-primary otp_button" type="button">
                                    Request OTP
                                </button>

                                    <input class="form-control otp_text" type="text" name="otp" placeholder="Enter OTP" required="">
                                </div>
                                <div class="otp_message" style="color:red;"></div>
                                <!-- <div class="contact-info mb-2">
                                    <a id="" class="text-info p-0 d-block text-right my-2"
                                       href="{{ route('frontend.auth.password.reset') }}">@lang('labels.frontend.passwords.forgot_password')</a>
                                 </div> -->   
                               
                                <div class="container-login100-form-btn">
                        <div class="wrap-login100-form-btn">
                            <div class="login100-form-bgbtn"></div>
                            <button class="login100-form-btn" type="submit" id="btnSubmit" value="Submit">
                                Login
                            </button>
                        </div>
                    </div>
                            </form>

                            
                        </div>
                        
                    </div>
                </div>
            </div>
        </div>
    </div>
    @else

@endif

@push('after-scripts')
    
<script>

// Captcha Code
var code;
var method = 'text';
var captchaMethod = $('[name=captchaMethod]');
createCaptcha();
captchaMethod.on('change', function(){
if ($(this).val() === 'text') {
    $('.captcha_text').show();
    $('.captcha_audio').hide();
    method = 'text';
} else {
    $('.captcha_audio').show();
    $('.captcha_text').hide();
    method = 'audio';
}
createCaptcha();
})



function createCaptcha() {
    if(method === 'text') {
        document.getElementById('captcha').innerHTML = "";
        var charsArray =
        "0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ@!#$%^&*";
        var length = 6;
        var captcha = [];
        for (var i = 0; i < length; i++) {
        var index = Math.floor(Math.random() * charsArray.length + 1);        
        captcha.push(charsArray[index]);
        }

        var canv = document.createElement("canvas");
        canv.id = "captcha";
        canv.width = 120;
        canv.height = 50;
        var ctx = canv.getContext("2d");
        ctx.font = "25px Georgia";
        ctx.strokeText(captcha.join(""), 0, 30);
        code = captcha.join(""); //storing captcha characters        
        document.getElementById("captcha").appendChild(canv);

        createCaptchaImg(canv);
    }
}

$('#captchaTextBox').focusout(function() {
    validateCaptcha();
});

function validateCaptcha() {
    event.preventDefault();
    if (document.getElementById("captchaTextBox").value == code) {
        $("#btnSubmit").removeAttr('disabled');
    } else {
        $('#captcha-errorMsg').html('Invalid Captcha');
        createCaptcha();
        $("#btnSubmit").attr('disabled','disabled');
    }
}

//Refresh Captcha
$(document).on('click', '.reloadCaptcha', function () {
    createCaptcha();
});

function createCaptchaImg(canvas) {
    var captcha = document.getElementById('captcha');
    var dataURL = canvas.toDataURL();
    var captchaImg = document.getElementById('captchaImg');
    captchaImg.setAttribute('src', dataURL);
}
// End Captcha

$("#btnSubmit").attr('disabled','disabled');
$(function () {
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    $(document).on('click', '.go-login', function () {
        $('#register').removeClass('active').addClass('fade')
        $('#login').addClass('active').removeClass('fade')

    });

    $(document).on('click', '.go-register', function () {
        $('#login').removeClass('active').addClass('fade')
        $('#register').addClass('active').removeClass('fade')
    });

    $(document).on('click', '#openLoginModal', function (e) {
        $.ajax({
            type: "GET",
            url: "{{route('frontend.auth.login')}}",
            success: function (response) {
                $('#socialLinks').html(response.socialLinks)
                $('#myModal').modal('show');
            },
        });
    });

    $(document).on('click', '#doubleLoginModal', function (e) {
        $('#DoubleModal').modal('show');
    });

    $('#loginForm').on('submit', function (e) {
        e.preventDefault();
        var $this = $(this);
        var email = $(".email").val();
        var otp = $(".otp_text").val();
        var mathcaptcha = $("#mathcaptcha").val();
        // var enckey = $("#enckey").val();
        let encryption = new Encryption();
        // var nonceValue=   $('#enckey').val();
        var form_data = $('#loginForm').serializeArray().reduce(function(obj, item) {
            if(item.name!="enckey")
            {
                obj[item.name] = encryption.encrypt(item.value,"{{csrf_token()}}");
            }
            else
            {
                obj[item.name] =item.value;
            }
            return obj;
        }, {});

        $.ajax({
            type: $this.attr('method'),
            url: $this.attr('action'),
            data: { "password":form_data.password,"email":form_data.email,"captcha_mst":code,"captcha_inp":form_data.captcha_inp,"otp":form_data.otp,},
            dataType: $this.data('type'),
            success: function (response) {
                $('#login-email-error').empty();
                $('#login-password-error').empty();
                $('#login-captcha-error').empty();
                $('#thispwd').val('');
                if (response.errors) {
                    if (response.errors.email) {
                        
                        $('#login-email-error').html(response.errors.email[0]);
                        $("#password").val('');
                        $("#currentemail").val('');
                        $("#login-captcha-error").val('');
        
                    }
                    if (response.errors.password) {
                        $('#login-password-error').html(response.errors.password[0]);
                        $("#password").val('');
                        $("#login-captcha-error").val('');
                    }
                    if (response.errors.otp) {
                        var url = '{{asset('')}}';
                        var next_page = url+"login"
                        console.log(next_page);
                        $('.otp_message').html(response.errors.otp[0]);
                        $(".otp_text").val('');
                        location.href = next_page;
                        
                    }

                    var captcha = "mathcaptcha";
                    if (response.errors[captcha]) {
                        var url = '{{asset('')}}';
                        var next_page = url+"login";
                        if(response.errors[captcha][0] == 'validation.mathcaptcha'){
                            grecaptcha.reset();
                            $(".em").empty();
                        }else{
                            location.href = next_page;
                        }
                        
                    }
                    
                }
                if (response.success) {
                    $('#loginForm')[0].reset();
                    if (response.redirect == 'back') {
                        
                        location.reload();
                    } else if(response.redirect == '/user/mycourse'){
                        //For Normal User
                        window.location.href = "{{url('user/mycourse')}}"
                    } else if(response.redirect == 'dgdashboard'){
                        //For Normal User
                        window.location.href = "{{url('user/dgdashboard')}}"
                    } else if(response.redirect == 'user/superadmin-dashboard'){
                        //For SuperAdmin
                        window.location.href = "{{url('user/superadmin-dashboard')}}"
                    } else if(response.redirect == 'user/admin-dashboard'){
                        // For Admin
                        window.location.href = "{{url('/user/mycourse')}}"
                    }  else if(response.redirect == 'change-password'){
                        // For Admin
                        window.location.href = "{{url('change-password')}}"
                    } else {
                        window.location.href = response.redirect
                    }
                }
            },
            error: function (jqXHR) {
                    $('#thispwd').val('');
                var response = $.parseJSON(jqXHR.responseText);
                
                if (response.message) {
                    var url = '{{asset('')}}';
                    var next_page = url+"login";
                    if(response.message=="Login failed. Account is not active"){
                        location.href = next_page;
                    }else if(response.message=="You are not allowed to access application on your IP address."){
                        location.href = next_page;
                    }else{
                        location.href = next_page;
                    }
                    $("#password").val('');
                    $("#login-captcha-error").val('');
                }
            }
        });
    });
});



// function validate2()
// {
// var p = $("password").val();   
// if(p!="")
// {   
//     var pwdObj = document.getElementById('password');
//     var hashObj = new jsSHA("SHA-512", "TEXT", {numRounds: 1});
//     hashObj.update(pwdObj.value);
//     var hash = hashObj.getHash("HEX");
//     var hmacObj = new jsSHA("SHA-512", "TEXT");
//     hmacObj.setHMACKey("fz2st3rkd9zvbi7v5q25","TEXT");
//     hmacObj.update(hash);
//     pwdObj.value = hmacObj.getHMAC("HEX");
//     return true;
//     }
// return true;
// }

$(document).ready(function(){
$("#openLoginModal").click(function() {
    $('#activeerror').html('');
    $('#activeerror1').html('');
    $('.error-response').html('');
    $('#login-password-error').html('');
    $("#myModal").modal('show');

}); 
});

$(function() {//<-- wrapped here
$('.email').on('input', function() {
    this.value = this.value.replace(/[^a-zA-Z0-9-@-_\s.]/g, ''); //<-- replace all other than given set of values
});
});

$(document).ready(function(){
$(".pass").keypress(function(){
$(".passw").empty();
$(".em").empty();
$(".cap").empty();
$('#login-password-error').empty();
});
$(".email").keypress(function(){
$(".em").empty();
$(".cap").empty();
$('#login-password-error').empty();
});
$("#mathcaptcha").keypress(function(){
$(".em").empty();
$(".cap").empty();
$('#login-password-error').empty();
});
});

$('.otp_button').on('click',function(){
var captchaTextBox = $('#captchaTextBox').val();
if (captchaTextBox != code) {
        $('#captcha-errorMsg').html('Invalid Captcha');
        createCaptcha();
        return false;
    } else {
        $('#captcha-errorMsg').html('');
    }

// debugger;
var email = $('.email').val();
$(".otp_message").html("");
if(email != ""){
    $.ajax({
        type:"post",
        url:"{{url('email_otp')}}",
        data: { email:email,_token:'{{csrf_token()}}' },
        beforeSend: function(){
                $('.otp_button').attr('disabled',true);
                $('.otp_button').find('.otp_button').html("");
                $('.otp_button').find('.otp_button').html("Sending...");
            },
        complete: function(response){
            if(response.status == 200){
                $(".otp_message").html(response.responseJSON.message)
                if(response.responseJSON.status == 1){
                    var timer2 = "2:00";
                    var interval = setInterval(function() {
                            var timer = timer2.split(':');
                            //by parsing integer, I avoid all extra string processing
                            var minutes = parseInt(timer[0], 10);
                            var seconds = parseInt(timer[1], 10);
                            --seconds;
                            minutes = (seconds < 0) ? --minutes : minutes;
                            seconds = (seconds < 0) ? 59 : seconds;
                            seconds = (seconds < 10) ? '0' + seconds : seconds;
                            //minutes = (minutes < 10) ?  minutes : minutes;
                            $('.otp_button').html(minutes + ':' + seconds);
                            if (minutes < 0) clearInterval(interval);
                            //check if both minutes and seconds are 0
                            if ((seconds <= 0) && (minutes <= 0)){
                                clearInterval(interval);
                                $('.otp_button').attr('disabled',false);
                                $('.otp_button').html("");
                                $('.otp_button').html("Request Again");
                            } 
                            timer2 = minutes + ':' + seconds;
                    }, 1000);
                }else{
                    $('.otp_button').attr('disabled',false);
                }
            }else{
                $(".otp_message").html("Network Error Occurred, Try Again");
                $('.otp_button').html("");
                $('.otp_button').html("Request Again");
                $('.otp_button').attr('disabled',false);
            }
        }

    })
}
});

$('.otp_text').on('input', function() {
this.value = this.value.replace(/[^0-9]/g, ''); //<-- replace all other than given set of values
});

// $(document).ready(function(){
// $('#password').bind("cut copy paste",function(e) {
//     e.preventDefault();
// });
// });

$( document ).ready(function() {
$('input').attr('autocomplete','off');
})

document.getElementById('password').addEventListener('paste', function (e) {
        e.preventDefault(); // Prevent the default paste action
    });


    function convertToLowercase(inputElement) {
    var inputValue = inputElement.value;
    inputElement.value = inputValue.toLowerCase();
}

</script>
@endpush
