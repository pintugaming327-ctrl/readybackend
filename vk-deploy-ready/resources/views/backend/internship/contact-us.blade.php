@extends('backend.internship.internship-dashboard')
@push('after-styles')
    <style>
        .contact-block {
            background-color: #a2b3f51c;
            padding: 1.5em 1em;
            text-align: center;
            border-radius: 4px;
            box-shadow: 0 0px 0px 0 #2a292996, 0 0px 3px 0 #2a292996;
            height: 220px;
        }

        .contact-block h3 {
            font-size: 16px;
            font-weight: 500;
            letter-spacing: 1px;
            margin-bottom: 10px;
            color: #222;
        }

        .contact-block h4 {
            font-size: 15px;
            font-weight: 400;
            color: #555;
        }

        .contact-icon {
            background-color: #fff;
            width: 60px;
            border-radius: 50%;
            height: 60px;
            margin: auto;
            line-height: 60px;
            font-size: 25px;
            color: #222;
            border: 1px solid #d3d3d3;
        }

    </style>
@endpush
@section('content')
    <div class="container-fluid pt-4 vh-100" id="grad1" style="margin-top:calc(var(--header-height))">
        <div class="container mt-4 pt-2">
            <div class="row my-4">
                <div class="col-12">
                    <div class="fs-title ">Contact Us</div>
                </div>
                <div class="col">
                    <div class="card">
                        <div class="contact-block">
                            <div class="contact-icon">
                                <i class="fa fa-envelope"></i>
                            </div>
                            <h3>Email</h3>
                            <h4>internship-nic@nic.in</h4>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="card">
                        <div class="contact-block">
                            <div class="contact-icon">
                                <i class="fa fa-map-marker"></i>
                            </div>
                            <h3>Office Address</h3>
                            <h4>A-Block, CGO Complex, Lodhi Road,New Delhi - 110 003 India</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@push('after-scripts')
@endpush
