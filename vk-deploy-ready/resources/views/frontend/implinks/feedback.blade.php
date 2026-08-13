@extends('frontend.layouts.app'.config('theme_layout'))
@section('title', 'Feedback | '. app_name() )
@push('after-styles')
<style>
	msg-error {
  color: #c65848;
}
.g-recaptcha.error {
  border: solid 2px #c64848;
  padding: .2em;
  width: 19em;
}
	</style>
@endpush
@section('content')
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
                    <h2 class="breadcrumb__title">Feedback</h2> 
                </div>
					
            </div>
        </div>
    </div>
</section>
<!-- Inner Page Content -->
<section class="container-fluid pb-0 pt-5 feebackFormPage">
 <div class="container">
        <div class="row">
            <div class="col-md-12">
				  <div class="feedback_form">				 
					  <h3 class="pb-4 text-center">Feedback Form</h3>
					    @if(Session::has('message'))
						    <div class="alert alert-success">
						        {{session('message')}}
						    </div>
						@endif
						 @if ($errors->any())
							<div class="alert alert-danger">
								<ul>
									@foreach ($errors->all() as $error)
										<li>{{ $error }}</li>
									@endforeach
								</ul>
							</div>
						 @endif 
					  <form method ="get" action="{{route('UserFeedbacksave')}}">
						  @csrf
					  <div class="row">
						  	<div class="col-md-6">
							  <div class="form-group">
								  	<label>Your Name <span class="red">*</span></label>
						  			<input type="text" name="name" placeholder="Your name here" class="form-control restrict" required="">
							  </div>
							  @if ($errors->has('name'))
								<div class="danger" style="color: #721c24;">
									{{ $errors->first('name') }}
								</div>
							  @endif
						  	</div>
						   <div class="col-md-6">
							  <div class="form-group">
								  <label>Your Email <span class="red">*</span></label>
						  <input type="email" name="email" name placeholder="Your email here" class="form-control email" required="">
							  </div>
							  @if ($errors->has('email'))
								<div class="danger" style="color: #721c24;">
									{{ $errors->first('email') }}
								</div>
							  @endif
						  </div>
					  </div>
					    <div class="row">
						  <div class="col-md-12">
							  <div class="form-group">
								  <label>Subject <span class="red">*</span></label>
								  <select class="form-control" name="subject" required="">
									  <option disabled selected>Select</option>
									  <option value="1">E-Learnings</option>
									  <option value="2">CRT's</option>
									  <option value="3">Webinars</option>
									  <option value="4">Executive Briefings</option>
									  <option value="5">Seminars</option>
								  </select>
							  </div>
							  @if ($errors->has('subject'))
								<div class="danger" style="color: #721c24;">
									{{ $errors->first('subject') }}
								</div>
							  @endif
						  </div>
					</div>
					      <div class="row">
						  <div class="col-md-12">
							  <div class="form-group">
								  <label>Your Feedback<span class="red">*</span> (Max character limit 200)</label>
								  <textarea class="form-control" name="feedback" placeholder="Your feedback here" required=""></textarea>
							  </div>
							  @if ($errors->has('feedback'))
								<div class="danger" style="color: #721c24;">
									{{ $errors->first('feedback') }}
								</div>
							  @endif
						  </div>
					</div>
					  	<div class="row">
							
						</div>
						@if(config('access.captcha.registration'))
                        <div class="form-group">
                                        <label for="mathgroup">Please solve the following math function: {{ app('mathcaptcha')->label() }}</label>
                                        {!! app('mathcaptcha')->input(['class' => 'form-control numeric', 'id' => 'mathgroup']) !!}
                                        @if ($errors->has('mathcaptcha'))
                                            <span class="danger errors" style="color: #721c24;">
                                                {{ $errors->first('mathcaptcha') }}
                                            </span>
                                        @endif
                                    </div>
        
                    @endif
				      <div class="row">
						  <div class="col-md-12 text-center">
							<div class="form-check mt-2">
								<input type="checkbox" name="agree" class="form-check-input" value="1"  required="">
		<span class="form-check-label agree-lable" for="yours_agree">I agree to the <a href="{{url('terms')}}" class="termtxt">terms of service</a></span>
						</div>
						@if ($errors->has('agree'))
								<div class="danger" style="color: #721c24;">
									{{ $errors->first('agree') }}
								</div>
							  @endif
						</div>
						
					</div>
					
					

					  <div class="bst-row">
						<div class="col-md-12 text-center">
							<div class="form-group">
								<button id="btn_submit" class="btn btn-primary btn-feedback"  type="submit" >Submit</button>
							</div>
						</div>
					</div>
					  </form>
				</div>
			</div>
			</div>
	 </div>
</section>
<script src="https://www.google.com/recaptcha/api.js?onload=onloadCallback&render=explicit"
    async defer>
</script>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
<script>
$(document).ready(function(){
    $("#mathcaptcha").keypress(function(){
            $('.errors').empty();
          });
});
</script>
<script type="text/javascript">
$('#btn_validate').click(function(){
  var $captcha = $('#google_recaptcha' ),
      response = grecaptcha.getResponse();
  
  if (response.length === 0) {
    $('.msg-error').text("reCAPTCHA is mandatory");
    if( !$captcha.hasClass("error") ){
      $captcha.addClass("error");
    }
  } else {
    $('.msg-error').text('');
    $captcha.removeClass("error");
	$('#btn_submit').show();
	$('#btn_validate').hide();  
    //alert('reCAPTCHA marked');
  }
})

</script>
<script>
    $(function() {//<-- wrapped here
 $('.email').on('input', function() {
    this.value = this.value.replace(/[^a-zA-Z0-9-@\s.]/g, ''); //<-- replace all other than given set of values
  });
 $('.restrict').on('input', function() {
    this.value =  this.value.replace(/[^a-zA-Z0-9,-\s]/g, ''); //<-- replace all other than given set of values
  });
 $('.numeric').on('input', function() {
    this.value =  this.value.replace(/[^0-9,\s]/g, ''); //<-- replace all other than given set of values
  });

});
    </script>
@include('frontend.layouts.partials.footer')
@endsection
