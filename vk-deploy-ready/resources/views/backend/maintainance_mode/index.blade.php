@extends('backend.layouts.app')
@section('title', __('Maintenance Settings') . ' | ' . app_name())
@push('after-styles')
    <style>
        .form-control:disabled,
        .form-control[readonly] {
            background-color: #e9ecef;
            opacity: 1;
        }
    </style>
@endpush
@section('content')
    <div class="card">
        <div class="card-header">
            <h3 class="page-title d-inline">Toggle Maintainance Mode</h3>
            @isset($maintainance_mode)
            @endisset
        </div>
        <div class="card-body">
            @if (session('message'))
                <div class="alert alert-warning" role="alert">
                    {{session('message')}}
                </div>   
            @endif
            <form action="{{ route('admin.maintainance.toggle') }}" id="maintainanceForm" method="post">
                @csrf
                @if (!Cache::get('maintainance_mode'))
                    <div class="row mt-3">
                        <div class="col-4 col-md-4 col-lg-2">
                            <div class="form-group">
                                <h6>Enable Marquee ?&nbsp;</h6>
                                <label class="switch switch-label switch-pill switch-primary">
                                    <input class="switch-input" type="checkbox" id="active" checked>
                                    <span class="switch-slider"></span>
                                </label>
                            </div>
                        </div>
                        <div class="col-8 col-md-8 col-lg-10">
                            <div class="form-group">
                                <label for="marquee_message">Enter Marquee Message</label>
                                <input type="text" class="form-control" id="marquee_message" name="marquee_message"
                                    placeholder="Vidyakosh will undergo maintainance xyz onwards...">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-6">
                            <div class="form-group">
                                <h6>Select Delay&nbsp;</h6>
                                <div class="dropdown dropright">
                                    <button class="btn btn-primary dropdown-toggle" type="button" id="dropdownButton"
                                        data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"
                                        style="font-size: large;">
                                        10 Mins
                                    </button>
                                    <div class="dropdown-menu" aria-labelledby="dropdownButton">
                                        <button class="dropdown-item" type="button" value="0">No Delay</button>
                                        <button class="dropdown-item" type="button" value="5">5 mins</button>
                                        <button class="dropdown-item" type="button" value="10">10 mins</button>
                                        <button class="dropdown-item" type="button" value="15">15 mins</button>
                                    </div>
                                </div>
                                <input type="text" hidden name="delay" id="delay" value="10">
                            </div>
                        </div>
                        <div class="col-12">
                                <button type="button" class="btn btn-danger float-left" data-toggle="modal"
                                    data-target="#exampleModalCenter">Confirm</button>
                        </div>
                    </div>
                @else
                    <div class="row text-center">
                        <div class="col-12">
                            <h4 class="text-danger">* Application Currently in Maintainance Mode *</h4>
                        </div>
                    </div>
                    <div class="row justify-content-center mt-2">
                        <button type="submit" class="btn btn-success float-left">Disable Maintainance Mode</button>
                    </div>
                @endif
            </form>
        </div>
    </div>
    <!-- Modal -->
    <div class="modal fade" id="exampleModalCenter" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title text-body font-weight-bold" id="exampleModalLongTitle">Warning !</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body text-dark">
                    <h6>This will put the Application in maintainance mode</h6>
                    <ul>
                        <li>No routes will be accessible</li>
                        <li>Queue worker will be paused</li>
                        <li>Only administrator can login using the guest login feature to disable maintainance mode</li>
                        <li>Currently logged in users will receive a popup notice informing them of upcoming maintainance</li>
                    </ul>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="submit" form="maintainanceForm" class="btn btn-danger">Enable Maintainance Mode</button>
                </div>
            </div>
        </div>
    </div>
@endsection
@push('after-scripts')
    <script>
        $('#active').on('click', function() {
            $('#marquee_message').attr('disabled', !$('#active').prop('checked'));
        });
    </script>
    <script>
        $('.dropdown-item').on('click', function() {
            $('#delay').val($(this).attr('value'));
            $('#dropdownButton').html($(this).html());
        });
    </script>
@endpush
