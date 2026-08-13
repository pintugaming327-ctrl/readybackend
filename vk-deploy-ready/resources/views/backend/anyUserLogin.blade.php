@extends('backend.layouts.app')
@section('title', __('Login Any User').' | '.app_name())
@push('after-styles')



<style>

    .gradient-bg {
        background: #da2d29;
        background: -webkit-gradient(left top, right top, color-stop(0%, #ef2b6a), color-stop(51%, #f7acbe), color-stop(100%, #ff436f));
        background: -webkit-gradient(linear, left top, right top, from(#ef2b6a), color-stop(51%, #f7acbe), to(#ff436f));
        background: linear-gradient(to right, #ef2b6a 0%, #f7acbe 55%, #ff436f 100%);
        background-size: 200% auto;
        -webkit-transition: background 1s ease-out;
        transition: background 1s ease-out;
    }
    .modal-header .gradient-bg {
        position: absolute;
        top: 0;
        border-radius: 4px;
        height: 100%;
        width: 100%;
        opacity: .9;
    }
    #howItWorkModal .popup-text img {
        width: 170px;
    }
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
        padding: 61px 0px 12px 0px;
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
    margin-bottom:0;
    }
    #myModal .modal-body {
        padding: 20px 20px;
    }
    #myModal .tab-content {
        padding: unset;
        border: none;
    }
    #myModal .modal-body .contact_form {
        margin-bottom: 20px;
    }
    .modal-body .contact_form input, .modal-body .contact_form .register-form-area select, .register-form-area .modal-body .contact_form select, .modal-body .contact_form .register-form-area textarea, .register-form-area .modal-body .contact_form textarea {
        height: 50px;
        background-color: #eeeeee;
        padding: 15px;
        border-radius: 4px;
        margin-bottom: 10px;
        width: 100%;
        border: none;
    }
    #myModal button#btnSubmit {
        background: blue;
        border: none;
        width: 100%;
        border-radius: 30px;
        padding: 10px;
        color: #fff;
        background: linear-gradient(45deg, #0288d1, #26c6da) !important;
    }
    #myModal a#thispwd {
        font-size: 15px;
    }
    div#myModal {
        overflow: hidden;
    }




    .column {
        flex: 1;
        padding: 15px;
    }
    .loader,
    .loader:before,
    .loader:after {
    border-radius: 50%;
    }
    .loader {
    color: #ea6b6b;
    font-size: 11px;
    text-indent: -99999em;
    margin: 0px;
    position: relative;
    width: 10em;
    height: 10em;
    box-shadow: inset 0 0 0 1em;
    -webkit-transform: translateZ(0);
    -ms-transform: translateZ(0);
    transform: translateZ(0);
    }
    .loader:before,
    .loader:after {
    position: absolute;
    content: '';
    }
    .loader:before {
    width: 5.2em;
    height: 10.2em;
    background: #fff;
    border-radius: 10.2em 0 0 10.2em;
    top: -0.1em;
    left: -0.1em;
    -webkit-transform-origin: 5.1em 5.1em;
    transform-origin: 5.1em 5.1em;
    -webkit-animation: load2 2s infinite ease 1.5s;
    animation: load2 2s infinite ease 1.5s;
    }
    .loader:after {
    width: 5.2em;
    height: 10.2em;
    background: #fff;
    border-radius: 0 10.2em 10.2em 0;
    top: -0.1em;
    left: 4.9em;
    -webkit-transform-origin: 0.1em 5.1em;
    transform-origin: 0.1em 5.1em;
    -webkit-animation: load2 2s infinite ease;
    animation: load2 2s infinite ease;
    }
    @-webkit-keyframes load2 {
    0% {
        -webkit-transform: rotate(0deg);
        transform: rotate(0deg);
    }
    100% {
        -webkit-transform: rotate(360deg);
        transform: rotate(360deg);
    }
    }
    @keyframes load2 {
    0% {
        -webkit-transform: rotate(0deg);
        transform: rotate(0deg);
    }
    100% {
        -webkit-transform: rotate(360deg);
        transform: rotate(360deg);
    }
    }
    .card-header .nav-tabs .nav-link {
        padding: 0.75rem 0.625rem;
        color: #73818f;

    }
    .nav-tabs .nav-link.active {
        color: #2f353a;
        background: #fff;
        border-color: #c8ced3;
        border-bottom-color: #fff;
        border-top-style: solid;
        border-top-width: 1px;
    }
    .tab-content {
        margin-top: -1px;
        background: #fff;
        border: none;
    }
</style>
@endpush
@section('content')
<div class="card">
  <div class="card-header">
    <h3>Login As Any User</h3>
  </div>
  <div class="card-body">
        <form id='loginForm' action='{{url("user/loginAs")}}' method="POST" autocomplete="off">
            @csrf
            <div class="row">
                <div class="column">
                    <label for="z" class="control-label require">Select User by Name / Emp.Code / Email</label>
                    <div class="form-validation-control" id="d9">
                        <select class="form-control select2 js-example-placeholder-single" id="userID" required="" name="userID" tabindex="-1" aria-hidden="true">
                            <option value="">Select User</option>
                            @foreach($users as $user)
                                <option class="traDet" value="{{base64_encode($user->id)}}" data-empcode="{{$user->emp_code}}" data-name="{{$user->first_name}} {{$user->last_name}}" data-email="{{$user->email}}" data-state="{{$user->city}}"> {{$user->emp_code}} | {{$user->first_name}} {{$user->last_name}} | {{$user->email}} </option>
                            @endforeach
                        </select>
                    </div>
                </div>
              
            </div>
        </form>
        <hr>
        <div class = "tableSection2" style="display: none;">
                <table class ="table table-bordered table-striped" id="usersTable2">
                    <thead>
                        <tr>
                            <th>Employee Code</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>State</th>
                        </tr>
                    </thead>
                    <tbody>    
                    </tbody>
                </table>
        </div>
        <button type="submit" onClick="processingLoader()" form="loginForm" id="loginButton" class="btn btn-primary" data-toggle="modal" data-target="#indiModal" disabled>Login using Selected User</button>

    </div>
</div>
@include('frontend.layouts.modals.loginModalAdmin')
@stop
@push('after-scripts')
<script>
$(document).ready(function(){
  $('body').prepend('<div class="processing_bg" style="background-color: rgba(0, 0, 0, 0.3); height: 100%; width: 100%; position: fixed; z-index: 2000; display: flex; justify-content: center; align-items: center;"><div class="card loading" style="align-items: center;justify-content: center;display: flex;flex-direction: column;max-width: fit-content;"><div class="card-body" style="text-align: center;display: flex;flex-direction: column;justify-content: center;"><div class="loaderContainer" style="display: flex;justify-content: center;"><div class="loader" style="/*! padding-left: 10%; */"></div></div><div class="loaderText"></div></div></div></div>');
  $('.processing_bg').hide();
});
</script>
<script>
function processingLoader(){
    var userName = $('#userID').find(':selected').attr('data-name');
    $('body').find('.loaderText').html('Logging in as <br>'+userName);
    $('.processing_bg').show();
}
</script>
<script>
$('#userID').off().on('change',function(){
    $("#usersTable2").find('tbody').html('');
    if($(this).val() != ""){

        var empCode = $(this).find(':selected').attr('data-empcode');
        var userName = $(this).find(':selected').attr('data-name');
        var email = $(this).find(':selected').attr('data-email');
        var state = $(this).find(':selected').attr('data-state');

        var tbody = '<tr><td class="Empcode">'+empCode+'</td><td class="UserName">'+userName+'</td><td class="Email">'+email+'</td><td class="State">'+state+'</td></tr>';
        $(tbody).appendTo($("#usersTable2"));
        $("#loginButton").attr('disabled',false);
        $('.tableSection2').show();

    }else{
        $('.tableSection2').hide();
        $("#loginButton").attr('disabled',true);
    }
});
</script>
@endpush