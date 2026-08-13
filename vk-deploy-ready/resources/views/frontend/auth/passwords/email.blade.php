@extends('frontend.layouts.app'.config('theme_layout'))

@section('title', app_name() . ' | ' . __('labels.frontend.passwords.reset_password_box_title'))
@push('after-styles')
<style>
.resetsinglepassword .contact-block input[type="email"] {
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

@section('content')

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
                    <h2 class="breadcrumb__title">{{__('labels.frontend.passwords.reset_password_box_title')}}</h2>
                   
                </div><!-- end breadcrumb-content -->
            </div><!-- end col-lg-12 -->
        </div><!-- end row -->
    </div><!-- end container -->
</section><!-- end breadcrumb-area -->


    <section class="container-fluid pb-5 pt-5 resetsinglepassword">
        <div class="row">
            <div class="col-md-12">
                <div class="contact-block">
					<img src="{{asset('assets/newimg/images/icon/tools-and-utensils.svg')}}">
					<h3>Reset Password</h3>
                        @if(session('status'))
                            <div class="alert alert-success">
                                {{ session('status') }}
                            </div>
                        @endif

                        {{ html()->form('POST', route('frontend.auth.password.email.post'))->open() }}
                        <div class="row">
                            <div class="col">
                                <div class="form-group">
                                    {{ html()->email('email')
                                        ->class('form-control')
                                        ->placeholder('Enter email address')
                                        ->attribute('maxlength', 191)
									    ->value('')
                                        ->autofocus() }}
                                </div><!--form-group-->
                                @if(session('emailVal'))
                                    <span class="text text-danger">
                                        {{ session('emailVal') }}
                                    </span>
                                @endif
                            </div><!--col-->
                        </div><!--row-->

                        @if(config('access.captcha.registration'))
                            <div class="form-group">
                                        <label for="mathgroup">Please solve the following math function: {{ app('mathcaptcha')->label() }}</label>
                                        {!! app('mathcaptcha')->input(['class' => 'form-control', 'id' => 'mathgroup','autocomplete'=>'off']) !!}
                                        
                                    </div>
                                    @if(session('mathcaptcha'))
                                    <span class="text text-danger error">
                                        {{ session('captchaVal') }}
                                    </span>
                                    @endif
                            
                        @endif
                        
                        <div class="row">
                            <div class="col">
                                <div class="form-group mb-0 clearfix">
                                    <div class="text-center  text-capitalize">
                                        <button type="submit" class="nws-button btn-danger btn "
                                                value="Submit">{{__('labels.frontend.passwords.send_password_reset_link_button')}}</button>
                                    </div>
                                </div><!--form-group-->
                            </div><!--col-->
                        </div><!--row-->
                        {{ html()->form()->close() }}
                        
                </div><!-- card -->
            </div><!-- col-6 -->
        </div><!-- row -->
    </section>
@include('frontend.layouts.partials.footer')
@if(session('validation_status'))
@php
$variable = session('validation_status');
print_r($variable);
@endphp
<script type="text/javascript">
    $(document).ready(function(){
        var session_validation = "{{session('validation_status')}}";
        //console.log(session_validation);
        //alert(session_validation);
        
    });
</script>
@endif      

@endsection
@push('after-scripts')
<script>
	$(document).ready(function(){
        
		$('#fsearch').attr('action', '../search');
        $("#mathcaptcha").keypress(function(){
            $('.error').empty();
          });
	});	
</script>
@endpush
