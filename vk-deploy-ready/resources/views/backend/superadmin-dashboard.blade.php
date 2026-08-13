@extends('backend.layouts.app')

@section('title', __('strings.backend.dashboard.title').' | '.app_name())

@push('after-styles')

<style>
    .trend-badge-2 {
        top: -10px;
        left: -52px;
        color: #fff;
        font-size: 12px;
        font-weight: 700;
        position: absolute;
        padding: 40px 40px 12px;
        -webkit-transform: rotate(-45deg);
        transform: rotate(-45deg);
        background-color: #ff5a00;
    }

    .progress {
        background-color: #b6b9bb;
        height: 2em;
        font-weight: bold;
        font-size: 0.8rem;
        text-align: center;
    }

    .best-course-pic {
        background-color: #333333;
        background-position: center;
        background-size: cover;
        height: 150px;
        width: 100%;
        background-repeat: no-repeat;
    }


</style>
@endpush

@section('content')
<div class="card">
         <div class="card-header">
         {{-- <h3 class="page-title d-inline">Super Admin Dashboard</h3> --}}
         </div>
         <!-- <div id="frameDiv" style="height:700px"> </div>
        </div>  -->

        <div style="display:flex; justify-content:center; align-items:center; width:99vw; height: 98vh">
        <iframe
            src="https://vidyakosh-v2.nic.in/vias/shared/trainingdashboardv3"
            width="100%"
            height="100%"
            frameborder="0"
            allowfullscreen>
        </iframe>
    </div>
</div>	
    
@endsection 
@push('after-scripts')
<!-- <script src="https://vidyakosh-v2.nic.in/vias/manage/assets/js/bitoolJS.js"></script>
<script>
  window.onload =  function(){
    doFrameBI("https://vidyakosh-v2.nic.in/vias/public-page-view/trainingdashboardv3", 'frameDiv');
  }
</script> -->
<!-- <script src="https://tejasvi.gov.in/staging/assets/js/bitoolJS.js"></script>
<script>
  window.onload =  function(){
   doFrameBI("https://tejasvi.gov.in/staging/public-page-view/trainingdashboardv3", 'frameDiv');    
  }
</script> -->
@endpush

