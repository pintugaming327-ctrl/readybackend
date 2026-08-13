@extends('backend.layouts.app')
@section('title', __('Course List').' | '.app_name())

@push('after-styles')
    <style>
        .progress {
            background-color: #b6b9bb;
            height: 2em;
            font-weight: bold;
            font-size: 0.8rem;
            text-align: center; 
        }

        body,li,a,h6,span,h4{
          font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, "Noto Sans", sans-serif, "Apple Color Emoji", "Segoe UI Emoji", "Segoe UI Symbol", "Noto Color Emoji";
        }
        .notice {
          background-color: #DA2D29;
          color: white;
        }
        .table.lessonTable {
          margin-bottom: 0px;
          background-color: white;
        }
        .modal > .modal-lg {
          max-width: 50%;
          margin-top: 20px;
        }
        .table.lessonTable tr td {
          
	        padding: 0.3rem;

        }
        .table.table-striped.table-bordered.subtab {
            padding: 0px;
            margin-bottom: 0px;
            background-color: white;
            display: inline-table;

        }
        td.subtable {
            padding: 0px;
        }
        .form-check-input.unregMDP {
            position: unset;
        }
        .form-check-input.unregWA {
            position: unset;
        }
        .red {
	    background-color: #FBEEEE !important;
        }
        .white {
	    background-color: #fff !important;
        }
        tr:nth-child(2n+1) td.table-rows{
            background-color: #FBEEEE !important;
        } 
        tr:nth-child(2n) td.table-rows{
            background-color: #fff !important;
        }
        .form-check .unreg:checked{
        background-color:black !important;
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
        .form-check-input {
            height: 25px !important;
            width: 25px !important;
        }
        .ui-widget.ui-widget-content {
	    border: none !important;
        }
        .ui-corner-all, .ui-corner-top, .ui-corner-right, .ui-corner-tr {
	        border-top-right-radius: 0px;
        }
        .ui-corner-all, .ui-corner-top, .ui-corner-left, .ui-corner-tl {
            border-top-left-radius: 0px;
        }
        .ui-corner-all, .ui-corner-bottom, .ui-corner-right, .ui-corner-br {
            border-bottom-right-radius: 0px;
        }
        .ui-corner-all, .ui-corner-bottom, .ui-corner-left, .ui-corner-bl {
            border-bottom-left-radius: 0px;
        }
        ul li.ui-tabs-tab {
	        border-top-right-radius: 3px;
	        border-top-left-radius: 3px;
        }
        select.form-control,select.form-control:focus {
	        color: inherit;
        }

        .ui-tabs .ui-tabs-nav li {
            padding: 1px;
            border-radius: 10px 0px 10px 0px;
            margin: 3px 5px 5px 5px;
        }
        .ui-state-active, .ui-widget-content .ui-state-active, .ui-widget-header .ui-state-active, a.ui-button:active, .ui-button:active, .ui-button.ui-state-active:hover {
            border: 2px solid #2096f3;
            background: #da2d29;
            font-weight: 700;
        }

@keyframes blink {
  0%, 100% {opacity: 1;}
  50% {opacity: 0;}
}
#blinking-text {
  animation: blink 1s linear infinite;

}
    </style>
@endpush
@section('content')
<body>
    @php
      $designation_id = auth()->user()->userDetails->designation_id;
    @endphp
<div class="card">
    <div class="card-header">
        <h3 class="page-title d-inline mb-4">List of iGOT Mandatory Courses</h3>
        @if(Session::has('message'))
        <div class="alert {{ Session::get('alert-class') }}" role="alert">
            {{ Session::get('message') }}
        </div>
        @endif
    </div>
  
    <div class="years p-0 mx-0 mt-4">
        <ul>
            @foreach ($years as $year)
            <li><a href="#{{$year}}">{{$year}} - {{ $lastTwoDigits = substr($year, -2)+1}}</a></li>
            @endforeach
        </ul>
        @foreach ($years as $year)
        <div class="years p-0 m-0" id="{{$year}}">
            <div class="tracks p-0 m-0">
                <ul class="m-0">
                    
                        <li><a href="#tdp_{{$year}}" style="font-size: 15px;">Mandatory Courses</a></li>
                    
                </ul>
                <div class="tabContainer">
                   
                        <div id="tdp_{{$year}}"  class="tabtrackContent p-0 m-0">
                            <div class="category p-0 m-0">
                               
                                
                                <div id="mandatory"  class="tabtrackContent m-0">
                                    <div class="card">
                                        <div class="card-body px-4 pt-2">
                                            <!-- <div style="display: flex;">
                                                <button class="btn btn-primary float-right ml-auto" >
                                                    <a href="{{asset('course_list/mandatory_courses_'.$year.'.pdf')}}"  style="text-decoration:none; color: white;" download="TDP Mandatory Courses {{$year}}" class="dnldbtn">
                                                        <i class="fas fa-download"></i>  Download Courses List PDF
                                                    </a>
                                                </button>
                                                
                                            </div> -->

                                            <div class="row">
                                                <div class="col-12 col-lg-3 form-group ">
                                                     <p >Comprehensive Assessment Program 
                                                    @if($designation_id == 1 || $designation_id == 2 || $designation_id == 3)
                                                    {{-- designation - STA, STB, SO-SB --}}
                                                       <a id="blinking-text" href="https://portal.igotkarmayogi.gov.in/app/toc/do_11448224176544972811331/overview" target="_blank" style="color:#fff;background:#da2d29;padding:5px 10px;border-radius:4px;">
                                                                          Start Program</a>
                                                        @elseif ($designation_id == 4 || $designation_id == 5 || $designation_id == 6 || $designation_id == 17 || $designation_id == 15)
                                                        {{-- designation - Scientist (B,C,D),Joint Director, Deputy Director --}}
                                                        <a id="blinking-text" href="https://portal.igotkarmayogi.gov.in/app/toc/do_11448231906824192011160/overview" target="_blank" style="color:#fff;background:#da2d29;padding:5px 10px;border-radius:4px;">
                                                                          Start Program</a>
                                                        @elseif ($designation_id == 7 || $designation_id == 8 || $designation_id == 9 || $designation_id == 43 )
                                                        {{-- designation - Scientist (E,F,G),Director --}}
                                                        <a id="blinking-text" href="https://portal.igotkarmayogi.gov.in/app/toc/do_11448173970576998411129/overview" target="_blank" style="color:#fff;background:#da2d29;padding:5px 10px;border-radius:4px;">
                                                                          Start Program</a>
                                                      @elseif ($designation_id == 16 || $designation_id == 18 || $designation_id == 23 || $designation_id == 25 )
                                                      {{-- designation - SO/ASO/SSA/JSA   --}}
                                                      <a id="blinking-text" href="https://portal.igotkarmayogi.gov.in/app/toc/do_1144809806181826561438/overview" target="_blank" style="color:#fff;background:#da2d29;padding:5px 10px;border-radius:4px;">
                                                                          Start Program</a>
                                                    @else
                                                    {{-- designation - MTS and Others --}}
                                                    <a id="blinking-text" href="https://portal.igotkarmayogi.gov.in/app/toc/do_11448229199911321611/overview" target="_blank" style="color:#fff;background:#da2d29;padding:5px 10px;border-radius:4px;">
                                                                          Start Program</a>

                                                        @endif

                                                            
                                                        </p> 
                                                </div>
                                            </div>
                                            
                                            <table class="table table-striped table-bordered mandatoryCourses" id="mandatoryTable" style="margin-top: 20px; font-size:13px;">
                                                <thead>
                                                    <tr>
                                                        <th style="width: 8%;">Sr.no</th>
                                                        <th style="width: 65%;">Course</th>
                                                        <th >Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                   
                                                            @foreach ($coursesmandatory as $coursesmandatory)
                                                            <tr>
                                                                <td>{{$loop->iteration}}.</td>
                                                                <td>{{$coursesmandatory->title}}</td>
                                                                <td >
                                                                    <a href="{{$coursesmandatory->igot_course_url}}" target="_blank" style="color:#fff;background:#da2d29;padding:5px 10px;border-radius:4px;">
                                                                         Get Course</a></td>
                                                                
                                                            </tr>    
                                                            @endforeach
                                                            
                                                            
                                                    </form>
                                                </tbody>
                                            </table>
                                            
                                            
                                        </div>
                                    </div>
                                </div>
                               
                                
                            </div>
                        </div>
                  
                   
                </div>
            </div>
        </div>
        @endforeach
    </div>
    
    <!-- MODALS -->
    
    
</div>  
</body>
<script>
  	$( function() {
    	$( ".years" ).tabs({
            collapsible: true,                     
    	});
    	$( ".tracks" ).tabs({
            collapsible: true,                   
    	});
    	$( ".category" ).tabs({
      		collapsible: true,   
    	});
    	
  	});
	
</script>
@endsection