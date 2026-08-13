

  @extends('frontend.layouts.app'.config('theme_layout'))
  @section('title', 'Training/Apply | '. app_name() )
  @section('content')
    <link rel="stylesheet" href="{{asset('new_calendar/cdn_jsdelivr_net_npm_bootstrap@4_6_2_dist_css_bootstrap_min.css')}}">


	<title>Register in Training</title>
	  
    <style>
       /* Hide spinners in Chrome, Safari, Edge */
        input[type=number]::-webkit-inner-spin-button,
        input[type=number]::-webkit-outer-spin-button {
        -webkit-appearance: none;
        margin: 0;
        }

        /* Hide spinners in Firefox */
        input[type=number] {
        -moz-appearance: textfield;
        }

        .modal-header {
            background-image: none !important;
            background-color: #da2d29 !important;
        }


        #message {
            font-weight: bold;
        }
        .valid {
            color: green;
        }
        .invalid {
            color: red;
        }     
    </style>

    @if($error)
    <!-- Else Modal -->
        <div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="staticBackdropLabel" style="color: white !important;">Register in Training</h5>
                        <button type="button" class="close" id="closeModalBtn" aria-label="Close" style="color: white !important;">
                            <span aria-hidden="true" title="Close">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        Invalid Training.
                    </div>
                    <div class="modal-footer">  
                    </div>
                </div>
            </div>
        </div>
 @endif

    @if(isset($data))
        <!-- Modal -->
        <div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="staticBackdropLabel" style="color: white !important;">Register in Training</h5>
                        <button type="button" class="close" id="closeModalBtn" aria-label="Close" style="color: white !important;">
                            <span aria-hidden="true" title="Close">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        Are you sure you want to register in this training?
                    </div>
                    <div class="modal-footer">
                        <button type="button" id="applyModalBtn" class="btn btn-primary">Apply</button>
                    </div>
                </div>
            </div>
        </div>
    @else
        <!-- Else Modal -->
        <div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="staticBackdropLabel" style="color: white !important;">Register in Training</h5>
                        <button type="button" class="close" id="closeModalBtn" aria-label="Close" style="color: white !important;">
                            <span aria-hidden="true" title="Close">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        Invalid Training.
                    </div>
                    <div class="modal-footer">  
                    </div>
                </div>
            </div>
        </div>    
    @endif
	<section class="content">
        <div class="container" id="mainDiv" style="display: none;">
            <div class="row">
                <div class="col-md-3"></div>
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-body">
                                <div class="justify-content-center">
                                    @if(isset($data))       
                                        <p>Register</p>
                                        <hr>
                                        <div class="form-check">
                                        </div>
                                        <div class="card">
                                            <div class="card-body">
                                                <form>
                                                    <input type="hidden" class="form-control" id="training_id" name="training_id" value="{{ $crt_idd }}">
                                                    <div class="mb-3 mt-3" id="emailDiv">
                                                        <label for="email" class="form-label">Email :</label>
                                                        <input type="email" class="form-control" id="email" placeholder="Enter Your email" name="email">
                                                        <div id="message"></div>
                                                    </div>
                                                    <div class="mb-3" id="otpDiv" style="display: none;">
                                                        <label for="otp" class="form-label">OTP:</label>
                                                        <input type="number" class="form-control" id="otp" placeholder="Enter your otp" name="otp">
                                                        <div id="otp_message"></div>
                                                    </div>

                                                    <div class="mb-3" id="radioDiv" style="display: none;">
                                                        <label>Have you completed pre-requisite courses?</label>
                                                        <br>
                                                        <input type="radio" id="radioButton" name="radioButton" value="1"> Yes
                                                        <input type="radio" id="radioButton" name="radioButton" value="0" checked> No
                                                        <div id="radio_message"></div>
                                                    </div>
                                                   
                                                    <div style="display: grid;">
                                                        <button type="submit" id="request-otp-btn" class="btn btn-primary">Request for OTP</button>
                                                        <button type="submit" id="submitId" class="btn btn-primary" style="display: none;">Submit</button>
                                                        <button type="button" id="resend-otp" class="btn btn-primary" style="display: none;margin-top: 12px;">Resend OTP</button>
                                                    </div> 
                                                </form>
                                            </div>
                                        </div>    
                                    @endif
                                </div>  
                            </div>
                        </div>
                    </div>
                <div class="col-md-3"></div>
            </div>
        </div>
	</section>









    @include('frontend.layouts.partials.footer')

    
    @endsection


@push('after-scripts')
    <script type="text/javascript" src="{{asset('new_calendar/cdn_jsdelivr_net_npm_bootstrap@4_6_2_dist_js_bootstrap_bundle_min.js')}}"></script>
    <script type="text/javascript" src="{{asset('new_calendar/cdn_jsdelivr_net_npm_sweetalert2@11.js')}}"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var myModalEl = document.getElementById('staticBackdrop');
            var myModal = new bootstrap.Modal(myModalEl, {
                backdrop: 'static',
                keyboard: false
            });
            myModal.show();
            // Redirect when either close button is clicked
            document.getElementById('closeModalBtn').addEventListener('click', function () {
                window.location.href = "{{ url('training-calendar') }}";
            });
            document.getElementById('applyModalBtn').addEventListener('click', function () {
                myModal.hide();
                document.getElementById('mainDiv').style.display = 'block';
            });
        });
    </script>
    <script>
        $(document).ready(function () {
            function validateNICEmail(email) {
                // const pattern = /^[a-zA-Z0-9._%+-]+@nic\.in$/;
                const pattern = /^[a-zA-Z0-9._%+-]+@(nic|gov)\.in$/;
                return pattern.test(email);
            }

            var selectedradioButton = null;
            $('input[name="radioButton"]').on('change', function() {
                selectedradioButton = $('input[name="radioButton"]:checked').val();
                // alert(selectedradioButton);
            });

            $('#request-otp-btn, #resend-otp').on('click', function (e) {
                e.preventDefault();
                const email = $('#email').val();
                const training_id = $('#training_id').val();
                 if(email == null || email == ""){
                    $('#message').text("Email is required.").addClass("invalid");
                    return false;
                }
                if (!validateNICEmail(email)) {
                    $('#message').text("Invalid email. Must be @nic.in or @gov.in").addClass("invalid");
                    return false;
                }else{
                    $.ajaxSetup({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        }
                    });
                    $.ajax({
                        url: '/user/crt_otp_apply',
                        method: 'POST',
                        dataType: 'json',
                        data: { 
                            email: email,
                            crt_id: training_id
                        },
                        success: function (response) {
                            if (response && response.status_1 == false) {
						         $('#message').text(response.message_1).addClass("invalid");
                                 return false;
					        }
                            if (response && response.status_2 == false) {
                                $('#message').text("").removeClass("invalid");
                                Swal.fire('<div><br><b style="color:coral;font-size:35px;">' + response.message_2 + '</b></div>');
                                return false;
					        }
                            if (response && response.status_3 == true) {
                                $('#message').text("").removeClass("invalid");
                                // document.getElementById('email').readOnly = true;
                                document.getElementById('otpDiv').style.display = 'block';
                                document.getElementById('request-otp-btn').style.display = 'none';
                                document.getElementById('submitId').style.display = 'block';
                                document.getElementById('resend-otp').style.display = 'block';
                                document.getElementById('radioDiv').style.display = 'block';
                                Swal.fire('<div><br><b style="color:green;font-size:35px;">' + response.message_3 + '</b></div>');
					        }  
                        },
                        error: function (xhr) {
                            if (xhr.status === 500) {
                                const response = xhr.responseJSON;
                                Swal.fire('<div><br><b style="color:coral;font-size:35px;">' + response.message + '</b></div>');
                                console.error(response.message + ': ' + response.error);
                            }
                            console.error("An error occurred: ", xhr.status, xhr.responseText);
                        }
                    });
                }
            });
            $('#submitId').on('click', function (e) {
                e.preventDefault();
                const email = $('#email').val();
                const training_id = $('#training_id').val();
                const otp = $('#otp').val();
                selectedradioButton = $('input[name="radioButton"]:checked').val();

                if(email == null || email == ""){
                    $('#message').text("Email is required.").addClass("invalid");
                    return false;
                }
                if(otp == null || otp == ""){
                    $('#otp_message').text("OTP is required.").addClass("invalid");
                    return false;
                }

                if(selectedradioButton == null || selectedradioButton == ""){                     
                   $('#radio_message').text("Radio button is required.").addClass("invalid");                   
                    return false;
                }

                if(selectedradioButton == 0){
                     Swal.fire({
                        html: '<div><br><b style="color:red;font-size:35px;">Not registered, Please complete pre-requisite courses.</b></div>',
                        }).then((result) => {
                        if (result.isConfirmed) {
                            location.reload();
                        }
                    });
                    return false;
                }

                // Optional: Validate email before sending request
                if (!validateNICEmail(email)) {
                    $('#message').text("Invalid email. Must be @nic.in or @gov.in").addClass("invalid");
                    return false;
                }else{
                    $.ajaxSetup({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        }
                    });
                    $.ajax({
                        url: '/user/crt_apply',
                        method: 'POST',
                        dataType: 'json',
                        data: { 
                            email: email,
                            crt_id: training_id,
                            otp: otp,
                            pre_requisite : selectedradioButton
                        },
                        success: function (response) {
                            if (response && response.status == false) {
                                Swal.fire('<div><br><b style="color:coral;font-size:35px;">' + response.message + '</b></div>');
					        }
                            if (response && response.status == true) {
                                Swal.fire({
                                    html: '<div><br><b style="color:green;font-size:35px;">' + response.message + '</b></div>',
                                    }).then((result) => {
                                    if (result.isConfirmed) {
                                        window.location.href = "{{ url('training-calendar') }}";
                                    }
                                });
					        }
                        },
                        error: function (xhr) {
                            if (xhr.status === 500) {
                                const response = xhr.responseJSON;
                                Swal.fire('<div><br><b style="color:coral;font-size:35px;">' + response.message + '</b></div>');
                                console.error(response.message + ': ' + response.error);
                            }
                            console.error("An error occurred: ", xhr.status, xhr.responseText); 
                        }
                    });
                }
            });

        });
    </script>
@endpush