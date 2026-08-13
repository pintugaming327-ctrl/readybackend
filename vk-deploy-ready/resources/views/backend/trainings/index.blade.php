@inject('request', 'Illuminate\Http\Request')
@extends('backend.layouts.app')
@section('title', __('Trainings').' | '.app_name())

@push('after-styles')
<link rel="stylesheet" href="{{asset('assets/css/main.css')}}">
<link rel="stylesheet" href="{{asset('assets/css/jquery-ui.css')}}">
@endpush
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
        body,li,a,h6,span,h4,p,table,tr,button,select,div,label,input{
          font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, "Noto Sans", sans-serif, "Apple Color Emoji", "Segoe UI Emoji", "Segoe UI Symbol", "Noto Color Emoji";
        }
        input{
            border: 1px solid #eee;
        }
        .ui-tabs .ui-tabs-panel {
            padding: 15px 0px 0px 0px !important;
        }

        .ui-tabs-collapsible .ui-tabs-nav li.ui-tabs-active .ui-tabs-anchor {
            font-size: 16px;
            font-weight: 600;
        }
        .ui-tabs .ui-tabs-nav .ui-tabs-anchor {
            font-size: 16px;
            font-weight: 600;
        }
        .workex-textarea:focus {
	        border: 1px solid #c8ced3 !important;
        }

        .tooltip-container {
        color: white;
        padding: 0.25rem;
        font-weight: 600;
        text-transform: uppercase;
        background-color: #5c5b5b;
        font-size: 12px;
    }
    </style>
@endpush
@section('content')
<body>
<div class="card">
    <div class="card-header">
        <h3 class="page-title d-inline">Trainings</h3>
    </div>
    <div class="tracks" style="margin: 10px;">
        <ul>
            <li><a class="upcoming" href="#upcoming">Upcoming Trainings</a></li>
            <li><a class="current" href="#current">Ongoing Trainings</a></li>
            <li><a class="previous" href="#previous">Previous Trainings</a></li>
        </ul>
        <div class="tabContainer">
            <div id="upcoming"  class="tabtrackContent">
                                
                                    <!--filter Box-->
                            <div class="card-body">           
                            
                            <div class="row">  
                                <div class="col-12 p-0"> 
                                    
                                    <div class="table-responsive">
                                        
                                        <table id="upcomingTable"
                                                class="table table-bordered table-striped  dt-select ">
                                            <thead>
                                            <tr>

                                                
                                                <th>@lang('labels.general.sr_no')</th>
                                                <th>@lang('labels.backend.trainings.fields.title')</th>                                                
                                                <th>Training Venue</th>                                                 
                                                <th>Training Duration (DD-MM-YYYY)</th>
                                                <th>Sponsored By</th> 
                                                <th>@lang('labels.backend.trainings.fields.last_nominee') (DD-MM-YYYY)</th>  
                                                <th>Mode Of Training</th>
                                                <th>Training for</th> 
                                                <th>Level of participants</th> 
                                                <th>Pre-requisite courses</th>   
                                                <th>@lang('strings.backend.general.actions') / Status</th>
                                                
                                            </tr>
                                            </thead>

                                            <tbody>
                                          
                                            </tbody>
                                        </table>
                                        
                                    </div>
                                </div>
                            </div>
                        </div>
                   
            </div>
            <div id="current"  class="tabtrackContent">
                               
                                    <!--filter Box-->
                            <div class="card-body">           
                            
                            <div class="row">  
                                <div class="col-12 p-0"> 
                                    
                                    <div class="table-responsive">                                        

                                        <table id="currentTable"
                                                class="table table-bordered table-striped  dt-select ">
                                            <thead>
                                            <tr>

                                               
                                                <th>@lang('labels.general.sr_no')</th>
                                                <th>@lang('labels.backend.trainings.fields.title')</th>                                                
                                                <th>Training Venue</th>                                                 
                                                <th>Training Duration (DD-MM-YYYY)</th>
                                                <th>Sponsored By</th> 
                                                <th>@lang('labels.backend.trainings.fields.last_nominee') (DD-MM-YYYY)</th>  
                                                <th>Mode Of Training</th>
                                                <th>Training for</th> 
                                                <th>Level of participants</th>  
                                                <th>Pre-requisite courses</th> 
                                                <th>Actions</th>
                                                
                                            </tr>
                                            </thead>

                                            <tbody>
                                         
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
              
            
            </div>
            <div id="previous"  class="tabtrackContent">
                                   
                                <div class="filterPanel f-box">
                                    <div class="row">
                                        <div class="col-md-8">
                                            <div class="row" style="margin:0%; margin-bottom:2%"> 
                                                <h6><b><u>Duration:</u></b></h6>
                                                <div class="col-md-12">
                                                </div>
                                                <div class="col-md-0" style="margin-left: 2%;">
                                                    <label class="recontrol-label require"><b>From</b></label>
                                                </div>
                                                <div class="col-md-4">
                                                    <input class="form-control" id="from_date" name="from_date" type="date">
                                                </div>
                            
                                                <div class="col-md-0">
                                                    <label class="recontrol-label require"><b>To</b></label>
                                                </div>
                                                <div class="col-md-4">
                                                    <input class="form-control" id="to_date" name="to_date" type="date">
                                                </div>
                                            </div>               
                                            
                                        </div>
                                            
                                            <div class="col-md-4">
                                            <p>&nbsp;</p>
                                    <button type="button" class="btn btn-success prtraining_filter_btn">Submit</button>
                                        </div>
                                    </div>
                                </div>
                                    <!--filter Box-->
                            <div class="card-body">           
                            
                            <div class="row">  
                                <div class="col-12 p-0"> 
                                    
                                    <div class="table-responsive">                                        

                                        <table id="previousTable"
                                                class="table table-bordered table-striped  dt-select ">
                                            <thead>
                                            <tr>
                                                <th>@lang('labels.general.sr_no')</th>
                                                <th>@lang('labels.backend.trainings.fields.title')</th>                                                
                                                <th>Training Venue</th>                                                 
                                                <th>Training Duration (DD-MM-YYYY)</th>
                                                <th>Sponsored By</th> 
                                                <th>@lang('labels.backend.trainings.fields.last_nominee') (DD-MM-YYYY)</th>  
                                                <th>Mode Of Training</th>
                                                <th>Training for</th> 
                                                <th>Level of participants</th>  
                                                <th>Pre-requisite courses</th> 
                                                <th>Training Material</th>
                                                
                                            </tr>
                                            </thead>

                                            <tbody>
                                        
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


<div class="modal fade bd-example-modal-lg crt_details" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLongTitle">Training View</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body training-view-modal">

            </div>

            {{-- Training Material --}}
                
              <div class="modal-body">
                
                <label class="text-center"><b>Training Material</b></label>
              <table id="materialTable" class="table table-bordered table-striped  dt-select newmytable">
                <thead>
                    <tr>
                        <th>@lang('labels.general.sr_no')</th>
                        <th>Date</th>
                        <th>Duration</th>
                        <th>Title</th>
                        <th>Resource Person</th>
                        <th>Training Material</th>
                    </tr>
                </thead>
                <tbody>

                </tbody>
            </table>
              </div>
        </div>
    </div>
</div>
<div class="modal fade workExModal" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg w-50">
        <div class="modal-content">
            <!-- Modal Header -->
            <div class="modal-header" style="background-color: #DA2D29; color:#fff">
                <h5 class="modal-title"></h5>
                <h5 class="modal-title workExtitle" id="workExtitle" style="display: none"></h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <!-- Modal Body -->
            <div class="modal-body training-view-modal">
                <div class="row">
                    <!-- Section 2: Upload Pre-requisite Course Certificates -->
                    <div class="col-12 mb-4">
                        <h6><strong>1. Upload Pre-requisite Course Certificates</strong></h6>
                        <input type="file" id="imageUpload" name="workex_images[]" accept=".jpg, .jpeg, .png" multiple class="form-control-file">
                        <small>You can upload multiple images (JPG, PNG)</small>
                    </div>

                    <!-- Section 1: Current Project/Activities -->
                    <div class="col-12 mb-3">
                        <h6 style="display: flex; align-items: center; gap: 8px;">
    <strong>2. Brief description of duties / Area of activities assigned / Projects assigned / Technologies Used</strong>
    <span class="tooltip-container">
        <i class="fas fa-info-circle"></i>
        <div class="tooltip-box">Please describe the following:
            1. Brief description of duties: e.g.,Management of Training
            2. Area of activities assigned: e.g.,Webinar
            3. Projects assigned: e.g., Vidyakosh 
            4. Technologies Used: e.g., PHP, MySQL
        </div>
    </span>
</h6>
                        <textarea name="workex_text_content" class="w-100 rounded border workex-textarea" id="workex_text_content"
                            autocomplete="on" rows="9" minlength="50" maxlength="500" placeholder="
                                     1. Brief description of duties: e.g.,Management of Training
                                     2. Area of activities assigned: e.g.,Webinar
                                     3. Projects assigned: e.g., Vidyakosh 
                                     4. Technologies Used: e.g., PHP, MySQL" oninput="sanitizeTextarea(this)" required></textarea>
                        <small>*between 50 to 500 characters</small>
                        <small class="float-right character-counter">0/500</small>
                    </div>

                    
                    
                    <!-- Submit Button -->
                    <div class="col-12 d-flex justify-content-center">
                        <button class="btn btn-success" id="submitNominationWithText">Submit Request for Nomination</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- <div class="modal fade workExModal" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg w-50">
        <div class="modal-content">
            <div class="modal-header" style="background-color: #DA2D29; color:#fff">
                <h5 class="modal-title">Job Description</h5>
                <h5 class="modal-title workExtitle" id="workExtitle" style="display: none"></h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-12 p-4">
                        <textarea name="workex_text_content" class="w-100 rounded border workex-textarea" id="workex_text_content" autocomplete="on" minlength="50" maxlength="500"></textarea>
                        <small>*between 50 to 500 characters</small>
                        <small class="float-right character-counter">0/500</small>
                    </div>
                    <div class="col-12 row d-flex justify-content-center">
                        <div class="col-auto">
                            <button class="btn btn-success" id="submitNominationWithText">Submit Request for Nomination</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div> -->
<div class="modal fade bd-example-modal-sm nomination_msg" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-sm">
        <div class="modal-content text-center">
            <div class="modal-body">
                <div class="swal2-icon swal2-warning swal2-animate-warning-icon" style="display: flex;"><span class="swal2-icon-text">!</span></div>
                <h6>Your Nomination is Already Approved in This Date Range.</h6>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="prerequisiteModal" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Pre-requisite Required</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <p id="prerequisiteModalMsg">Loading message...</p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" id="modalNoBtn">No</button>
        {{-- <button type="button" class="btn btn-secondary" data-dismiss="modal">No</button> --}}
        <button type="button" class="btn btn-primary" id="modalYesBtn">Yes</button>
      </div>
    </div>
  </div>
</div>

<div class="modal fade iGOTKarmayogi_msg" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
    <div class="modal-dialog ">
        <div class="modal-content text-center">
            <div class="modal-body">
                <h6 style="font-size: 15px;">You have been registered successfully.</h6>
                <!-- <h6 style="font-size: 15px;">You have been registered provisionally. However, you will be considered for final selection subject to verification of completion of the pre-requisite courses.</h6> -->
            </div>
        </div>
    </div>
</div>


</body>
<script src="{{asset('assets/js/jquery-ui.js')}}"></script>
<script src="{{asset('assets/js/jquery-1.12.4.js')}}"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const today = new Date().toISOString().split('T')[0]; // Get the current date in YYYY-MM-DD format
        const toDateInput = document.getElementById('to_date');
        toDateInput.value = today; // Set the default date value to today
        toDateInput.setAttribute('max', today); // Disable any date after today        

    });
    document.addEventListener("DOMContentLoaded", function() {
        const today = new Date().toISOString().split('T')[0]; // Get the current date in YYYY-MM-DD format
        const toDateInput = document.getElementById('from_date');
        // toDateInput.value = today; // Set the default date value to today
        toDateInput.setAttribute('max', today); // Disable any date after today        

    });
    $( function() {
        $( ".tracks" ).tabs({
            collapsible: true
        });
        openParentTab();

    });
    function openParentTab() {
        locationHash = location.hash.substring( 1 );
        // Check if we have an location Hash
        

        if (locationHash) {
        // Check if the location hash exsist.
        var hash = jQuery('#'+locationHash);
      
            if (hash.length) {
                // Check of the location Hash is inside a tab.
                if (hash.closest(".tabContent").length) {
                    // Grab the index number of the parent tab so we can activate it

                    var tabNumber = hash.closest(".tabContent").index();

                    jQuery(".tabs.fix").tabs({ active: tabNumber });
                  
                    // Not need but this puts the focus on the selected hash
                    hash.get(0).scrollIntoView();
                    setTimeout(function() {
                        hash.get(0).scrollIntoView();
                    },0);
                }
            }
        }
    } 
    var currenttoday = new Date().toISOString().split('T')[0];        
    $('.upcoming').click(function(){            
        $("#from_date").val(null);
        filterTable('upcoming');
        
        
    });
    $('.current').click(function(){   
        $("#from_date").val(null);    
        filterTable('current');
        
    });
    $('.previous').click(function(){
        filterTable('previous');

    });
    function filterTable(fTable){
        var APP_URL = {!! json_encode(url('/')) !!};
        var tab;
        if(fTable=='upcoming'){
            tab=1;
        }
        else if(fTable=='current'){
            tab=2;
        }
        else if(fTable=='previous'){
            tab=3;
        }
       
        $.ajax({
                url: APP_URL+'/user/get-trainings-data?filter=0,0,'+tab,
                        type: "GET",
                        dataType: "json",
                        success:function(data) {
                            var tableHtml = '';
                            var newtbl='#'+fTable+'Table';
                    var myTable = $(newtbl).DataTable();
                    myTable.clear();
                            $.each(data.data, function(key, val) {
                        
                        myTable.row.add( [(key + 1),val.title, val.address, val.start_date+" to "+val.end_date, val.parent_office_id, val.lastnominne,val.mode_of_training, val.training_for,val.design, val.prerequisite,val.actions] );

                            });
                    $(newtbl+' tbody').html('');
                    myTable.draw();
                        }
                    });        
           
    }
       
    $(document).on('mouseover','.popover2',function(){
        $(this).popover('show');
    }); 

    $(document).ready(function () {
        
        $( window ).on( "load", filterTable('upcoming'));
    
    $(".prtraining_filter_btn").click(function(){
             var APP_URL = {!! json_encode(url('/')) !!};
             var myTable = $(this).closest('.tabContainer').find('table').DataTable();
             var newtbl = $(this).closest('.tabContainer').find('table').attr('id');
             var tab;
             var from_date = $('#from_date').val();
            var to_date = $('#to_date').val();
                tab=3;

            if(from_date == '' || to_date == ''){
                alert("Please Select From Date and End Date!");
                return false;
            }else{
                $.ajax({
                url: APP_URL+'/user/get-trainings-data?filter='+from_date+','+to_date+','+tab,
                        type: "GET",
                        dataType: "json",
                        success:function(data) {
                            var tableHtml = '';                   
                    myTable.clear();
                            $.each(data.data, function(key, val) {
                        
                        myTable.row.add( [(key + 1), val.title,  val.address, val.start_date+" to "+val.end_date, val.parent_office_id, val.lastnominne,val.mode_of_training, val.training_for, val.design, val.prerequisite,val.actions] );

                            });
                    $(newtbl+' tbody').html('');
                    myTable.draw();
                        }
                    });
                }
            });

           
        });
   
</script>  
@endsection

<?php
$param1 = 1;
$param2 = 0;
if (isset($_GET['p']) && strip_tags($_GET['p']) != "") {
    $p = explode(",", strip_tags($_GET['p']));
    $param1 = $p[0];
    $param2 = $p[1];
}
$filter = $param1 . "," . $param2;
?>
@push('after-scripts')
    <script>
    $('#workex_text_content').on('input',function(){
        var maxlimit = 500;
        var minlimit = 50;
        var val = $(this).val().length;
        $(this).closest('.col-12').find('.character-counter').html(val+'/'+maxlimit);
    });

    $('#submitNominationWithText').on('click', function () {
    var maxlimit = 500;
    var minlimit = 50;
    var experienceText = $('#workex_text_content').val().trim();
    var val = experienceText.length;

    if (val < minlimit || val > maxlimit) {
      alert("Experience needs to be between 50 - 500 characters.");
      return;
    }

    var imageFiles = $('#imageUpload')[0].files;
    if (imageFiles.length === 0) {
      alert("Please upload at least one Pre-requisite Course Certificates.");
      return;
    }

    var id = $("#workExtitle").attr('data-id');
    var APP_URL = {!! json_encode(url('/')) !!};
    
    // Check if already nominated
    $.ajax({
      url: 'check-nomination-ajax/' + id,
      type: "GET",
      dataType: "json",
      success: function (data) {
        if (parseInt(data) > 0) {
          $(".nomination_msg").modal('show');
        } else {
          var formData = new FormData();
          formData.append('experience', experienceText);
          formData.append('trainings', id);

          for (var i = 0; i < imageFiles.length; i++) {
            formData.append('images[]', imageFiles[i]);
          }
          $.ajax({
            url: APP_URL + '/user/submit-nomination',
            type: "POST",
            data: formData,
            contentType: false,
            processData: false,
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }, // Laravel CSRF token
            success: function (response) {
              $(".iGOTKarmayogi_msg").modal('show');
              setTimeout(function () {
                // window.location.href = url;
                location.reload();
              }, 3000);
            },
            error: function () {
              alert("An error occurred while submitting the nomination.");
            }
          });
        }
      },
      error: function () {
        alert("Error checking nomination status.");
      }
    });
  });
    // $('#submitNominationWithText').on('click',function(){
    //     var maxlimit = 250;
    //     var minlimit = 50;
    //     var val = $('#workex_text_content').val().length;
    //     var text = $.param({'experience': $('#workex_text_content').val() });

    //     var APP_URL = {!! json_encode(url('/')) !!};
    //     var id = $("#workExtitle").attr('data-id');
    //     var url = APP_URL+'/user/nominate?trainings='+id+'&'+text;

    //     if(val < minlimit || val > maxlimit){
    //         alert("Experience Needs to be Between 50 - 500 Characters");
    //     }else{
    //         $.ajax({
    //                 url: 'check-nomination-ajax/'+id,
    //                 type: "GET",
    //                 dataType: "json",
    //                 success:function(data) {
    //                     if(parseInt(data) > 0){
    //                         $(".nomination_msg").modal('show');
    //                     }else{
    //                        $(".iGOTKarmayogi_msg").modal('show');
    //                         setTimeout(function() {
    //                             window.location.href = url;
    //                         }, 3000);
    //                     }
                        
    //                 }
    //         });
    //     }
    // });

     function checkNomination(id,ar){
        var title=$(ar).attr('title');        
        // if(confirm('Request Nomination for Training: '+title+'.')){
            var APP_URL = {!! json_encode(url('/')) !!};
            var url = APP_URL+'/user/nominate?trainings='+id;            
            var title = $(ar).attr('data-wextitle');            
            if(title == ""){
                $(ar).hide();
                $.ajax({
                      url: 'check-nomination-ajax/'+id,
                        type: "GET",
                        dataType: "json",
                        success:function(data) {
                            if(parseInt(data) > 0){
                                $(".crt_details").modal('hide');
                                $(".nomination_msg").modal('show');
                                
                            }else{
                                 $(".iGOTKarmayogi_msg").modal('show');
                            setTimeout(function() {
                                window.location.href = url;
                            }, 3000);
                            }
                            
                        }
                });
            }else{
                $('.workExtitle').html(title);
                $('.workExtitle').attr("data-id",id);
                $('.workExModal').modal('show');
                
            }
        // }
    }


   
    
    function viewDetails(id){
            $.ajax({
                url: 'crt-details-ajax/'+id,
                type: "GET",
                dataType: "json",
                success:function(data) {
                    var html = "";
                    html +='<div class="container-fluid">';
                        html +='<div class="row mb-2">';
                            html +='<div class="col-md-2 m-0 p-0"><b><label>Training Title :</label></b></div>';
                            html +='<div class="col-md-4 m-0 p-0"><p>'+ data.title +'</p></div>';   
                            html +='<div class="col-md-2 m-0 p-0"><b><label>Duration : </label></b></div>';
                            html +='<div class="col-md-4 m-0 p-0"><p>'+ data.start_date +' to '+ data.end_date +'</p></div>';                         
                        html +='</div>';
                        html +='<div class="row mb-2">';
                            html +='<div class="col-md-2 m-0 p-0"><b><label>Description :</label></b></div>';
                            html +='<div class="col-md-10 m-0 p-0"><p>'+ data.description +'</p></div>';
                        html +='</div>';                        
                        html +='<div class="row mb-2">';
                            html +='<div class="col-md-2 m-0 p-0"><b><label>Agenda :</label></b></div>';
                            html +='<div class="col-md-4 m-0 p-0"><p>'+ data.agendaPDF +'</p></div>';
                    html +='</div>';
                    html +='</div>';
                    
                    $(".training-view-modal").html(html);
                    $(".nomination_msg").modal('hide');
                    $(".crt_details").modal('show');
                }
            });
    }

    $('#upcomingTable').DataTable({
                    processing: true,
                serverSide: false,
                iDisplayLength: 50,  
                lengthMenu: [[50,100,500, -1], [50,100,500, "All"]],
                    retrieve: true,
                    dom: 'lfBrtip<"actions">',					
					buttons: [
						{
							extend: 'csv',
							exportOptions: {
								columns: [ 0,1, 2, 3,4,5,6,7,8,9 ]

							}
						},
						{
							extend: 'pdf',
							exportOptions: {
								columns: [ 0,1, 2, 3,4,5,6,7,8,9 ]
							}
						},
						'colvis'
					],columnDefs: [
                    {"width": "10%", "targets": 0},
                    ]

         });  
    $('#currentTable').DataTable({
                    processing: true,
                serverSide: false,
                iDisplayLength: 50,  
                lengthMenu: [[50,100,500, -1], [50,100,500, "All"]],
                    retrieve: true,
                    dom: 'lfBrtip<"actions">',					
					buttons: [
						{
							extend: 'csv',
							exportOptions: {
								columns: [ 1, 2, 3 ]

							}
						},
						{
							extend: 'pdf',
							exportOptions: {
								columns: [ 1, 2, 3]
							}
						},
						'colvis'
					],columnDefs: [
                    {"width": "10%", "targets": 0},
                    ]

         });  
    $('#previousTable').DataTable({
                    processing: true,
                serverSide: false,
                iDisplayLength: 50,  
                lengthMenu: [[50,100,500, -1], [50,100,500, "All"]],
                    retrieve: true,
                    dom: 'lfBrtip<"actions">',					
					buttons: [
						{
							extend: 'csv',
							exportOptions: {
								columns: [ 1, 2, 3 ]

							}
						},
						{
							extend: 'pdf',
							exportOptions: {
								columns: [ 1, 2, 3]
							}
						},
						'colvis'
					],columnDefs: [
                    {"width": "10%", "targets": 0},
                    ]

         });   
           //  Trainign Matrial 

        $(document).on('hidden.bs.modal','.crt_details', function(event) {
            $('#materialTable').DataTable().clear().draw();
              $('#materialTable').DataTable().destroy();
         });
        $(document).on('click', '.viewDetails', function() {
            var APP_URL = {!!json_encode(url('/')) !!};
            var trainignid = $(this).attr('data-id');
            var route =  APP_URL + '/user/get-material/' + trainignid ;
            $('#materialTable').DataTable({
                processing: true,
                serverSide: true,
                iDisplayLength: 10,
                retrieve: true,
                dom: 'lfBrtip<"actions">',
                buttons: [{
                        extend: 'csv',
                        exportOptions: {
                            columns: [0,1, 2, 3, 4, 5]

                        }
                    },
                    {
                        extend: 'pdf',
                        exportOptions: {
                            columns: [0,1, 2, 3, 4, 5]
                        }
                    },
                    'colvis'
                ],
                "ajax": {
                    "url": route,
                    "dataType": "json",
                    "type": "GET",
                   
                },

                "columns": [{
                        data: "DT_RowIndex",
                        name: 'DT_RowIndex'
                    },
                    {
                        data: "session_date",
                        name: 'session_date'
                    },
                    {
                        data: "duration",
                        name: 'duration'
                    },
                    {
                        data: "title",
                        name: 'title'
                    },
                    {
                        data: "resource_person",
                        name: 'resource_person'
                    },
                    {
                        data: 'action',
                        name: 'action'
                    }
                ],
               
                    columnDefs: [{
                            "width": "15px",
                            "targets": 0
                        },
                        {
                            "className": "text-center",
                            "targets": [0]
                        }
                    ],
              
                columnDefs: [{
                        "width": "auto",
                        "targets": 1
                    },
                    {
                        "className": "text-center",
                        "targets": [1]
                    }
                ],
                createdRow: function(row, data, dataIndex) {
                    $(row).attr('data-entry-id', data.id);


                }

            });
        });

  
let selectedTrainingId = null;

function prerequisiteCourse(trainingId, el) {
    selectedTrainingId = trainingId;
    el = el;
    // $('#nominationModal').modal('hide');
    const msg = el.getAttribute('data-msg') || "Have you completed pre-requisite courses?";
    document.getElementById('prerequisiteModalMsg').innerText = msg;

    // Show modal (Bootstrap 4 with jQuery)
    $('#prerequisiteModal').modal('show');
    
    // Detach previous click handler and attach new one
    $('#modalYesBtn').off('click').on('click', function () {
        $('#prerequisiteModal').modal('hide');
        checkNomination(selectedTrainingId,el)
        // submitRegistrationForm(selectedTrainingId);
    });
}

$(document).ready(function () {
  $(document).on('click', '#modalNoBtn', function (event) {
    event.preventDefault();

    $('#modalYesBtn').hide();
    $('#modalNoBtn').hide();

    const msgElem = document.getElementById('prerequisiteModalMsg');
    const oldMessage = msgElem.textContent;
    const oldColor = msgElem.style.color || 'black';

    // const shouldShowMessage = Math.random() < 0.5;
    // if (shouldShowMessage) {
      msgElem.textContent = 'Not registered, Please complete pre-requisite courses and register again.';
      msgElem.style.color = 'blue';
        msgElem.style.fontSize = '15px';

      const $this = $(this);
      $this.prop('disabled', true);

      setTimeout(() => {
        $('#prerequisiteModal').modal('hide');
        $this.prop('disabled', false);

        // Restore original message and color
        msgElem.textContent = oldMessage;
        msgElem.style.color = oldColor;

        $('#modalYesBtn').show();
        $('#modalNoBtn').show();

        document.activeElement.blur();
      }, 5000);

    // } else {
    //   $('#prerequisiteModal').modal('hide');
    //   $('#modalYesBtn').show();
    //   $('#modalNoBtn').show();
    //   document.activeElement.blur();
    // }
  });
});

document.getElementById('imageUpload').addEventListener('change', function(event) {
    const allowedTypes = ['image/jpeg', 'image/png'];
    const files = event.target.files;
    for (let i = 0; i < files.length; i++) {
      if (!allowedTypes.includes(files[i].type)) {
        alert('Only JPG and PNG files are allowed.');
        event.target.value = ''; // Clear the input
        break;
      }
    }
  });
</script>

@endpush