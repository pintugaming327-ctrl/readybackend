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

<form class="form-horizontal" action="{{route('admin.account.post')}}"method="POST" autocomplete="off">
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
                {{ html()->label(__('validation.attributes.frontend.password'))->for('password') }}

                {{ html()->password('password')
                    ->class('form-control npassword')
                    ->placeholder(__('validation.attributes.frontend.password'))
                    ->required() }}
            </div><!--form-group-->
        </div><!--col-->
    </div><!--row-->

    <div class="row">
        <div class="col">
            <div class="form-group">
                {{ html()->label(__('validation.attributes.frontend.password_confirmation'))->for('password_confirmation') }}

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
                <button class="btn btn-success pull-right" type="submit" id="btnSubmit" value="Submit">
                    Update Password
                </button>
                {{-- form_submit(__('labels.general.buttons.update') . ' ' . __('validation.attributes.frontend.password'))  --}}
            </div><!--form-group-->
        </div><!--col-->
    </div><!--row-->
</form>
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
