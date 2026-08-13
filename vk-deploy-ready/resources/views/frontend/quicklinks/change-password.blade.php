<?php
use Session as session;

    date_default_timezone_set("Asia/Kolkata");

    $characters = '0123456789abcdefghijklmnhgdopqrstuvwxyz';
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
@section('title', 'Change Password | '. app_name() )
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
.welcomePanel{
	display: none !important;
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
                    <h2 class="breadcrumb__title">Change Password</h2> 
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
					  <h3 class="pb-4 text-center" style="padding-bottom:0px !important;">Change Password</h3>
					   <h6 class="text-center" style="color:red;">Password must contain at least 8 characters,including UPPER/lowercase and numbers and special characters </h6>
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

<form class="form-horizontal" action="{{route('admin.account1.post')}}"method="POST" autocomplete="off">
    <input type="hidden" name="_method" id="_method" value="PATCH">
    {{csrf_field()}}
    <div class="row">
        <div class="col">
            <div class="form-group">
                {{ html()->label(__('validation.attributes.frontend.old_password'))->for('old_password') }}

                {{ html()->password('old_password')
                    ->class('form-control opassword')
                    ->placeholder(__('validation.attributes.frontend.old_password'))
                    ->autofocus()

                    ->required() }}
            </div><!--form-group-->
        </div><!--col-->
    </div><!--row-->
    <input type="hidden" name="enckey" id="enckey" value="<?php echo $randomString; ?>">
    <div class="row">
        <div class="col">
            <div class="form-group">
                {{ html()->label(__('validation.attributes.frontend.my_new_password'))->for('my_new_password') }}

                {{ html()->password('password')
                    ->class('form-control npassword')
                    ->placeholder(__('validation.attributes.frontend.my_new_password'))
                    ->required() }}
            </div><!--form-group-->
        </div><!--col-->
    </div><!--row-->

    <div class="row">
        <div class="col">
            <div class="form-group">
                {{ html()->label(__('validation.attributes.frontend.new_password_confirmation'))->for('new_password_confirmation') }}

                {{ html()->password('password_confirmation')
                    ->class('form-control cpassword')
                    ->placeholder(__('validation.attributes.frontend.new_password_confirmation'))
                    ->required() }}
            </div><!--form-group-->
        </div><!--col-->
    </div><!--row-->

    <div class="row">
        <div class="col">
            <div class="form-group mb-0 clearfix">
                <button class="btn btn-success pull-right" type="submit" id="btnSubmit" value="Submit">
                    Update Password
                </button>
                {{-- form_submit(__('labels.general.buttons.update') . ' ' . __('validation.attributes.frontend.password'))  --}}
            </div><!--form-group-->
        </div><!--col-->
    </div><!--row-->
</form>
				</div>
			</div>
			</div>
	 </div>
</section>

<script type="text/javascript">
	
    $('#btnSubmit').click(function (e) {
        var opassword = $(".opassword").val();
        var npassword = $(".npassword").val();
        var cpassword = $(".cpassword").val();
        let encryption = new Encryption();
        var nonceValue=   $('#enckey').val();

        var oldpassword = encryption.encrypt(opassword,nonceValue);
        var newpassword = encryption.encrypt(npassword,nonceValue);
        var conpassword = encryption.encrypt(cpassword,nonceValue);
        $(".opassword").val(oldpassword);
        $(".npassword").val(newpassword);
        $(".cpassword").val(conpassword);
        
    });                  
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
