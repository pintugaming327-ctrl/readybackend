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
                                    
                                <?php
                            $param = array();
                        if (isset($_GET['p']) && strip_tags($_GET['p']) != "") {
                                $param = explode(",", strip_tags($_GET['p']));
                            }
                            
                            $id = Auth::user()->id;
                            $officeLocation = 1;
                        if (isset($id)) {
                            $user = DB::table('user_details')->where('user_id', $id)->select('office_id')->get();
                            if (count($user) > 0) {
                                $location = DB::table('locations')->where('id', $user[0]->office_id)->select('parent_office_id', 'state_id')->get();
                                    $officeLocation = $location[0]->parent_office_id;
                                    $stateId = $location[0]->state_id;
                                }
                            }
                        ?>
                                <div class="filterPanel f-box">
                                    <div class="row">
                                        <div class="col-md-4">
                                            <p>Training Filter</p>                
                                            <select class="form-control"  name="uptraining_filter">
                                            <option value="0" <?php echo isset($param[0]) && $param[0] != "" && $param[0] == 0 ? 'selected' : ''; ?>>All</option>

                                                <!-- <option value="3" <?php echo isset($param[0]) && $param[0] != "" && $param[0] == 3 ? 'selected' : ''; ?>>Current Quarter</option> -->
                                                <option value="1" <?php echo isset($param[0]) && $param[0] != "" && $param[0] == 1 ? 'selected' : ''; ?> >Next Week</option>
                                                <option value="2" <?php echo isset($param[0]) && $param[0] != "" && $param[0] == 2 ? 'selected' : ''; ?>>Next Month</option>
                                                <option value="5" <?php echo isset($param[0]) && $param[0] != "" && $param[0] == 5 ? 'selected' : ''; ?>>Next Quarter</option>
                                                <!-- <option value="6" <?php echo isset($param[0]) && $param[0] != "" && $param[0] == 6 ? 'selected' : ''; ?>>Previous Quarter</option>
                                                <option value="4" <?php echo isset($param[0]) && $param[0] != "" && $param[0] == 4 ? 'selected' : ''; ?>>Full Year</option> -->
                                            </select>
                                        </div>
                                            <div class="col-md-4">
                                                <p>&nbsp;</p>
                                                <select class="form-control" name="uptraining_filter_2">
                                                    <option value="0" <?php echo isset($param[1]) && $param[1] != "" && $param[1] == 0 ? 'selected' : ''; ?>>All</option>
                                                    <option value="1" <?php echo isset($param[1]) && $param[1] != "" && $param[1] == 1 ? 'selected' : ''; ?>>National Training</option>
                                                    @if($officeLocation == 0)
                                                    <option value="2" <?php echo isset($param[1]) && $param[1] != "" && $param[1] == 2 ? 'selected' : ''; ?>>HQ Training</option>                           
                                                    @endif
                                                    @if($officeLocation != 0)
                                                    <option value="2" <?php echo isset($param[1]) && $param[1] != "" && $param[1] == 2 ? 'selected' : ''; ?>>State Training</option>    
                                                    @endif
                                                </select>
                                            </div>
                                            <div class="col-md-4">
                                            <p>&nbsp;</p>
                                    <button type="button" class="btn btn-success uptraining_filter_btn">Submit</button>
                                        </div>
                                    </div>
                                </div>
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
                                                <th>Training Category</th>
                                                <th>@lang('labels.backend.trainings.fields.title')</th>                                                
                                                <th>Training Venue</th>
                                                <th>Organiser</th>  
                                                <th>Training Duration (DD-MM-YYYY)</th>
                                                <th>@lang('labels.backend.trainings.fields.last_nominee') (DD-MM-YYYY)</th>  
                                                <th>Mode Of Training</th>
                                                <th>@lang('labels.backend.trainings.fields.nomination_form')</th> 
                                                <th>Request Sought From</th>  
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
            <?php
                            $param = array();
                        if (isset($_GET['p']) && strip_tags($_GET['p']) != "") {
                                $param = explode(",", strip_tags($_GET['p']));
                            }
                            
                            $id = Auth::user()->id;
                            $officeLocation = 1;
                        if (isset($id)) {
                            $user = DB::table('user_details')->where('user_id', $id)->select('office_id')->get();
                            if (count($user) > 0) {
                                $location = DB::table('locations')->where('id', $user[0]->office_id)->select('parent_office_id', 'state_id')->get();
                                    $officeLocation = $location[0]->parent_office_id;
                                    $stateId = $location[0]->state_id;
                                }
                            }
                        ?>
                                <div class="filterPanel f-box">
                                    <div class="row">
                                        <div class="col-md-4" hidden>
                                            <p>Training Filter</p>                
                                             <select class="form-control"  name="cutraining_filter">
                                            <option value="0" selected >All</option>

                                                <option value="3" <?php echo isset($param[0]) && $param[0] != "" && $param[0] == 3 ? 'selected' : ''; ?>>Current Quarter</option>
                                                <option value="1" <?php echo isset($param[0]) && $param[0] != "" && $param[0] == 1 ? 'selected' : ''; ?> >Next Week</option>
                                                <option value="2" <?php echo isset($param[0]) && $param[0] != "" && $param[0] == 2 ? 'selected' : ''; ?>>Next Month</option>
                                                <option value="5" <?php echo isset($param[0]) && $param[0] != "" && $param[0] == 5 ? 'selected' : ''; ?>>Next Quarter</option>
                                                <option value="6" <?php echo isset($param[0]) && $param[0] != "" && $param[0] == 6 ? 'selected' : ''; ?>>Previous Quarter</option>
                                                <option value="4" <?php echo isset($param[0]) && $param[0] != "" && $param[0] == 4 ? 'selected' : ''; ?>>Full Year</option>
                                            </select> 
                                        </div>
                                            <div class="col-md-4">
                                                <p>&nbsp;</p>
                                                <select class="form-control" name="cutraining_filter_2">
                                                    <option value="0" <?php echo isset($param[1]) && $param[1] != "" && $param[1] == 0 ? 'selected' : ''; ?>>All</option>
                                                    <option value="1" <?php echo isset($param[1]) && $param[1] != "" && $param[1] == 1 ? 'selected' : ''; ?>>National Training</option>
                                                    @if($officeLocation == 0)
                                                    <option value="2" <?php echo isset($param[1]) && $param[1] != "" && $param[1] == 2 ? 'selected' : ''; ?>>HQ Training</option>                           
                                                    @endif
                                                    @if($officeLocation != 0)
                                                    <option value="2" <?php echo isset($param[1]) && $param[1] != "" && $param[1] == 2 ? 'selected' : ''; ?>>State Training</option>    
                                                    @endif
                                                </select>
                                            </div>
                                            <div class="col-md-4">
                                            <p>&nbsp;</p>
                                    <button type="button" class="btn btn-success cutraining_filter_btn">Submit</button>
                                        </div>
                                    </div>
                                </div>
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
                                                <th>Training Category</th>
                                                <th>@lang('labels.backend.trainings.fields.title')</th>                                                
                                                <th>Training Venue</th>
                                                <th>Organiser</th>  
                                                <th>Training Duration (DD-MM-YYYY)</th>
                                                <th>@lang('labels.backend.trainings.fields.last_nominee') (DD-MM-YYYY)</th>  
                                                <th>Mode Of Training</th>
                                                <th>@lang('labels.backend.trainings.fields.nomination_form')</th> 
                                                <th>Request Sought From</th>  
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
                                    <?php
                            $param = array();
                        if (isset($_GET['p']) && strip_tags($_GET['p']) != "") {
                                $param = explode(",", strip_tags($_GET['p']));
                            }
                            
                            $id = Auth::user()->id;
                            $officeLocation = 1;
                        if (isset($id)) {
                            $user = DB::table('user_details')->where('user_id', $id)->select('office_id')->get();
                            if (count($user) > 0) {
                                $location = DB::table('locations')->where('id', $user[0]->office_id)->select('parent_office_id', 'state_id')->get();
                                    $officeLocation = $location[0]->parent_office_id;
                                    $stateId = $location[0]->state_id;
                                }
                            }
                        ?>
                                <div class="filterPanel f-box">
                                    <div class="row">
                                        <div class="col-md-4">
                                            <p>Training Filter</p>                
                                            <select class="form-control"  name="prtraining_filter">
                                            <option value="0" <?php echo isset($param[0]) && $param[0] != "" && $param[0] == 0 ? 'selected' : ''; ?>>All</option>

                                            <!--     <option value="3" <?php echo isset($param[0]) && $param[0] != "" && $param[0] == 3 ? 'selected' : ''; ?>>Current Quarter</option>
                                                <option value="1" <?php echo isset($param[0]) && $param[0] != "" && $param[0] == 1 ? 'selected' : ''; ?> >Next Week</option>
                                                <option value="2" <?php echo isset($param[0]) && $param[0] != "" && $param[0] == 2 ? 'selected' : ''; ?>>Next Month</option>
                                                <option value="5" <?php echo isset($param[0]) && $param[0] != "" && $param[0] == 5 ? 'selected' : ''; ?>>Next Quarter</option> -->
                                                <option value="6" <?php echo isset($param[0]) && $param[0] != "" && $param[0] == 6 ? 'selected' : ''; ?>>Previous Quarter</option>
                                                <!-- <option value="4" <?php echo isset($param[0]) && $param[0] != "" && $param[0] == 4 ? 'selected' : ''; ?>>Full Year</option> -->
                                            </select>
                                        </div>
                                            <div class="col-md-4">
                                                <p>&nbsp;</p>
                                                <select class="form-control" name="prtraining_filter_2">
                                                    <option value="0" <?php echo isset($param[1]) && $param[1] != "" && $param[1] == 0 ? 'selected' : ''; ?>>All</option>
                                                    <option value="1" <?php echo isset($param[1]) && $param[1] != "" && $param[1] == 1 ? 'selected' : ''; ?>>National Training</option>
                                                    @if($officeLocation == 0)
                                                    <option value="2" <?php echo isset($param[1]) && $param[1] != "" && $param[1] == 2 ? 'selected' : ''; ?>>HQ Training</option>                           
                                                    @endif
                                                    @if($officeLocation != 0)
                                                    <option value="2" <?php echo isset($param[1]) && $param[1] != "" && $param[1] == 2 ? 'selected' : ''; ?>>State Training</option>    
                                                    @endif
                                                </select>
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
                                                <th>Training Category</th>
                                                <th>@lang('labels.backend.trainings.fields.title')</th>                                                
                                                <th>Training Venue</th>
                                                <th>Organiser</th>  
                                                <th>Training Duration (DD-MM-YYYY)</th>
                                                <th>@lang('labels.backend.trainings.fields.last_nominee') (DD-MM-YYYY)</th>  
                                                <th>Mode Of Training</th>
                                                <th>@lang('labels.backend.trainings.fields.nomination_form')</th> 
                                                <th>Request Sought From</th>  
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
            <div class="modal-header" style="background-color: #DA2D29; color:#fff">
                <h5 class="modal-title">Job Description</h5>
                <h5 class="modal-title workExtitle" id="workExtitle" style="display: none"></h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="row">
                    {{-- <div class="col-12">
                        <h6>Breifly Describe Work Experience</h6>
                    </div> --}}
                    <div class="col-12 p-4">
                        <textarea name="workex_text_content" class="w-100 rounded border workex-textarea" id="workex_text_content" autocomplete="on" minlength="50" maxlength="250"></textarea>
                        <small>*between 50 to 250 characters</small>
                        <small class="float-right character-counter">0/250</small>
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
</div>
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


</body>
<script src="{{asset('assets/js/jquery-ui.js')}}"></script>
<script src="{{asset('assets/js/jquery-1.12.4.js')}}"></script>
<script>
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
    $('.upcoming').click(function(){
        filterTable('upcoming');
    });
    $('.current').click(function(){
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
                        
                        myTable.row.add( [(key + 1), val.trainingcategory,val.title, val.address, val.parent_office_id, val.start_date+" to "+val.end_date, val.lastnominne,val.mode_of_training, val.training_for,val.design, val.actions] );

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
    $(".uptraining_filter_btn").click(function(){
             var APP_URL = {!! json_encode(url('/')) !!};
             var myTable = $(this).closest('.tabContainer').find('table').DataTable();
             var newtbl = $(this).closest('.tabContainer').find('table').attr('id');
             var tab;
                
             var trainingFilter = $('select[name="uptraining_filter"]').val();
             var training_filter_2 = $('select[name="uptraining_filter_2"]').val();
                tab=1;
                $.ajax({
                url: APP_URL+'/user/get-trainings-data?filter='+trainingFilter+','+training_filter_2+','+tab,
                        type: "GET",
                        dataType: "json",
                        success:function(data) {
                            var tableHtml = '';
                   
                    myTable.clear();
                            $.each(data.data, function(key, val) {
                        
                        myTable.row.add( [(key + 1), val.trainingcategory,val.title,  val.address, val.parent_office_id, val.start_date+" to "+val.end_date, val.lastnominne,val.mode_of_training, val.training_for, val.design, val.actions] );

                            });
                    $(newtbl+' tbody').html('');
                    myTable.draw();
                        }
                    });
            });
    $(".cutraining_filter_btn").click(function(){
             var APP_URL = {!! json_encode(url('/')) !!};
             var myTable = $(this).closest('.tabContainer').find('table').DataTable();
             var newtbl = $(this).closest('.tabContainer').find('table').attr('id');
             var tab;
             var trainingFilter = $('select[name="cutraining_filter"]').val();
             var training_filter_2 = $('select[name="cutraining_filter_2"]').val();
                tab=2;
                $.ajax({
                url: APP_URL+'/user/get-trainings-data?filter='+trainingFilter+','+training_filter_2+','+tab,
                        type: "GET",
                        dataType: "json",
                        success:function(data) {
                            var tableHtml = '';
                   
                    myTable.clear();
                            $.each(data.data, function(key, val) {
                        
                        myTable.row.add( [(key + 1), val.trainingcategory,val.title,  val.address, val.parent_office_id, val.start_date+" to "+val.end_date, val.lastnominne,val.mode_of_training, val.training_for, val.design, val.actions] );

                            });
                    $(newtbl+' tbody').html('');
                    myTable.draw();
                        }
                    });
            });
    $(".prtraining_filter_btn").click(function(){
             var APP_URL = {!! json_encode(url('/')) !!};
             var myTable = $(this).closest('.tabContainer').find('table').DataTable();
             var newtbl = $(this).closest('.tabContainer').find('table').attr('id');
             var tab;
             var trainingFilter = $('select[name="prtraining_filter"]').val();
             var training_filter_2 = $('select[name="prtraining_filter_2"]').val();
                tab=3;
                $.ajax({
                url: APP_URL+'/user/get-trainings-data?filter='+trainingFilter+','+training_filter_2+','+tab,
                        type: "GET",
                        dataType: "json",
                        success:function(data) {
                            var tableHtml = '';
                   
                    myTable.clear();
                            $.each(data.data, function(key, val) {
                        
                        myTable.row.add( [(key + 1), val.trainingcategory,val.title,  val.address, val.parent_office_id, val.start_date+" to "+val.end_date, val.lastnominne,val.mode_of_training, val.training_for, val.design, val.actions] );

                            });
                    $(newtbl+' tbody').html('');
                    myTable.draw();
                        }
                    });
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
        var maxlimit = 250;
        var minlimit = 50;
        var val = $(this).val().length;
        $(this).closest('.col-12').find('.character-counter').html(val+'/'+maxlimit);
    });
    $('#submitNominationWithText').on('click',function(){
        var maxlimit = 250;
        var minlimit = 50;
        var val = $('#workex_text_content').val().length;
        var text = $.param({'experience': $('#workex_text_content').val() });

        var APP_URL = {!! json_encode(url('/')) !!};
        var id = $("#workExtitle").attr('data-id');
        var url = APP_URL+'/user/nominate?trainings='+id+'&'+text;

        if(val < minlimit || val > maxlimit){
            alert("Experience Needs to be Between 50 - 250 Characters");
        }else{
            $.ajax({
                    url: 'check-nomination-ajax/'+id,
                    type: "GET",
                    dataType: "json",
                    success:function(data) {
                        if(parseInt(data) > 0){
                            $(".nomination_msg").modal('show');
                        }else{
                            window.location.href = url;
                        }
                        
                    }
            });
        }
    });

    function checkNomination(id,ar){
        var title=$(ar).attr('title');        
        if(confirm('Request Nomination for Training: '+title+'.')){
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
                                window.location.href = url;
                            }
                            
                        }
                });
            }else{
                $('.workExtitle').html(title);
                $('.workExtitle').attr("data-id",id);
                $('.workExModal').modal('show');
                
            }
        }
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
                    // {data: "speaker_state", name: 'speaker_state'},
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

   </script>

@endpush