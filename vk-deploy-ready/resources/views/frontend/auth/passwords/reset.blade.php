<?php
use Session as session;

    date_default_timezone_set("Asia/Kolkata");

    $characters = '0123456789abcdefghijklmnopqrstuvwxyz';
    $charactersLength = strlen($characters);
    $randomString = '';
    for ($i = 0; $i < 32; $i++)
    {
      $randomString .= $characters[rand(0, $charactersLength - 1)];
    }
?>
<script src="{{asset('js/encryption/crypto-js-4.0.0/crypto-js.js')}}"></script>
<script src="{{asset('js/encryption/Encryption.js')}}"></script>
@extends('frontend.layouts.app'.config('theme_layout'))

@section('title', app_name() . ' | ' . __('labels.frontend.passwords.reset_password_box_title'))

@section('content')
@push('after-styles')
<style>
.resetsinglepassword .contact-block input[type="email"], .resetsinglepassword .contact-block input[type="password"] {
    height: 50px;
    background-color: #e5e5e5;
    padding: 15px;
    border-radius: 4px;
    width: 100%;
    border: none;
}
.resetsinglepassword button.nws-button.btn-danger.btn {
    border-radius: 30px;
	padding: 10px 20px;
	margin-top: 10px;
}
.resetsinglepassword .contact-block {
    width: 550px;
    margin: auto;
    background-color: #fff;
    padding: 1.7em 2em 2em;
    text-align: center;
    border-radius: 4px;
    box-shadow: 0 0px 0px 0 #2a292996, 0 0px 3px 0 #2a292996;
}
.contact-block img {
    width: 65px;
}
.contact-block h3 {
    font-size: 28px;
}
.resetsinglepassword {
	background: #edf4f6;
}
</style>	
@endpush
 <!-- ================================
    START BREADCRUMB AREA
================================= -->
<section class="breadcrumb-area">
      <div class="inner_home_icon">
                        <a href="{{url('/')}}">
                        <i class="fa fa-home"></i>
                    </a>
                    </div>
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="breadcrumb-content">
                    <h2 class="breadcrumb__title">Change Password</h2>
                   
                </div><!-- end breadcrumb-content -->
            </div><!-- end col-lg-12 -->
        </div><!-- end row -->
    </div><!-- end container -->
</section><!-- end breadcrumb-area -->

<section class="container-fluid pb-5 pt-5 resetsinglepassword">
        <div class="row">
            <div class="col-md-12">
                <div class="contact-block">
					<img src="{{asset('assets/newimg/images/icon/passkey.svg')}}">
					<h3>Change Password</h3>
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="list-inline list-style-none">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        {{ html()->form('POST', route('frontend.auth.password.reset'))->class('form-horizontal')->open() }}
                        {{ html()->hidden('token', $token) }}

                        <div class="row">
                            <div class="col">
                                <div class="form-group">
                                    <!--{{ html()->label(__('validation.attributes.frontend.email'))->for('email') }}-->

                                    {{ html()->email('email')
                                        ->class('form-control')
                                        ->placeholder(__('validation.attributes.frontend.email'))
                                        ->attribute('maxlength', 191)
                                        ->required() }}
                                </div><!--form-group-->
                            </div><!--col-->
                        </div><!--row-->
                        <input type="hidden" name="enckey" id="enckey" value="<?php echo $randomString; ?>">
                        <div class="row">
                            <div class="col">
                                <div class="form-group">
                                    <!--{{ html()->label(__('validation.attributes.frontend.password'))->for('password') }}-->

                                    {{ html()->password('password')
                                        ->class('form-control password')
                                        ->placeholder(__('validation.attributes.frontend.password'))
                                        ->required() }}
                                </div><!--form-group-->
                            </div><!--col-->
                        </div><!--row-->

                        <div class="row">
                            <div class="col">
                                <div class="form-group">
                                    <!--{{ html()->label(__('validation.attributes.frontend.password_confirmation'))->for('password_confirmation') }}-->
                                    {{ html()->password('password_confirmation')
                                        ->class('form-control cpassword')
                                        ->placeholder(__('validation.attributes.frontend.password_confirmation'))
                                        ->required() }}
                                </div><!--form-group-->
                            </div><!--col-->
                        </div><!--row-->

                        <div class="row">
                            <div class="col">
                                <div class="form-group mb-0 clearfix">
                                    <button class="nws-button btn-danger btn" type="submit" id="btnSubmit">{{__('labels.frontend.passwords.reset_password_button')}}</button>
                                </div><!--form-group-->
                            </div><!--col-->
                        </div><!--row-->
                        {{ html()->form()->close() }}
                  
                </div><!-- card -->
            </div><!-- col-6 -->
        </div><!-- row -->
    </section>
@include('frontend.layouts.partials.footer')
@endsection
@push('after-scripts')
<script>
	$(document).ready(function(){	
		$('#fsearch').attr('action', '../../search');
	});	
</script>	

<script type="text/javascript">
    $('#btnSubmit').click(function (e) {
        var password = $(".password").val();
        var cpassword = $(".cpassword").val();
        let encryption = new Encryption();
        var nonceValue=   $('#enckey').val();

        var newpassword = encryption.encrypt(password,nonceValue);
        var conpassword = encryption.encrypt(cpassword,nonceValue);
        $(".password").val(newpassword);
        $(".cpassword").val(conpassword);
        
    });                  
</script>	
@endpush