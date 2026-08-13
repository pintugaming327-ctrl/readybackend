@extends('frontend.layouts.app'.config('theme_layout'))
@section('title', 'Training/Event Calendar | '. app_name() )
@section('content')

<div style="display:flex; justify-content:center; align-items:center; width:99vw; height: 98vh">
        <iframe
                src="https://vidyakosh-v2.nic.in/vias/shared/trainingdashboardv3"
                width="100%"
                height="100%"
                frameborder="0"
                allowfullscreen>
        </iframe>
</div>
<!-- <div class="card">
                <div class="card-header">
                    <!-- <h3 class="page-title d-inline">Super Admin Dashboard</h3> --
                    <div id="frameDiv" style="height:700px"> </div>
                </div> 
        </div>	 -->

<!-- @include('frontend.layouts.partials.footer') -->
@endsection
<!-- @push('after-scripts') -->
<!-- <script src="https://tejasvi.gov.in/staging/assets/js/bitoolJS.js"></script>
    <script>
    window.addEventListener('load', function() {
            doFrameBI("https://tejasvi.gov.in/staging/public-page-view/trainingdashboardv3", 'frameDiv');    
            });
    </script> -->
<!-- @endpush -->