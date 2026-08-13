@extends('backend.layouts.app')

@section('title', __('labels.backend.faculty.title').' | '.app_name())
@push('after-styles')
<link rel="stylesheet" type="text/css" href="{{asset('plugins/jqueryui-datetimepicker/jquery.datetimepicker.css')}}">
<script src="{{asset('plugins/jqueryui-datetimepicker/jquery.datetimepicker.full.min.js')}}"></script>
<link rel="stylesheet" type="text/css" href="{{asset('plugins/bootstrap-tagsinput/bootstrap-tagsinput.css')}}">
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.inputmask/3.2.6/jquery.inputmask.bundle.min.js"></script>

<style>
 
    input.form-control {
        background: #fff;
    }

    .select2-container--default .select2-selection--single {
        height: 35px;
    }

    .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: 35px;
    }

    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 35px;
    }

    .bootstrap-tagsinput {
        width: 100% !important;
        display: inline-block;
    }

    .bootstrap-tagsinput .tag {
        line-height: 1;
        margin-right: 2px;
        background-color: #2f353a;
        color: white;
        padding: 3px;
        border-radius: 3px;
    }

    .intResource {
        padding: 0 1.4em 1.4em 1.4em !important;
        margin: 1.05em !important;
        -webkit-box-shadow: 0px 0px 0px 0px #000;
        box-shadow: 1px 5px 5px 5px #ddd;
    }
	
	.radiobutton {
        padding: 0 1.4em 1.4em 1.4em !important;
        margin: 1.05em !important;
        -webkit-box-shadow: 0px 0px 0px 0px #000;
       
    }

    .extResource {
        padding: 0 1.4em 1.4em 1.4em !important;
        margin: 1.05em !important;
        -webkit-box-shadow: 0px 0px 0px 0px #000;
        box-shadow: 1px 5px 5px 5px #ddd;
    }

    /* fieldset.scheduler-border {
        border: 1px groove #ddd !important;
        padding: 0 1.4em 1.4em 1.4em !important;
        margin: 0 !important;
        -webkit-box-shadow:  0px 0px 0px 0px #000;
        box-shadow:  0px 0px 0px 0px #000;
    } */

    label.scheduler-border {
        font-size: 1.2em !important;
        font-weight: bold !important;
        text-align: left !important;
        width: auto;
        border-bottom: none;
    }

    label.scheduler-border {
        font-size: 16px !important;
    }
    .table td, .table th {
     padding: 0.35rem!important;
    }
	
	
        .input-icons i {
            position: absolute;
			right:6%;
        }
          
        .input-icons {
            width: 100%;
            margin-bottom: 10px;
        }
          
        .icon1 {
            padding: 10px;
            color: green;
            min-width: 50px;
            text-align: center;
			float:right;
        }
          
        .input-field {
            width: 100%;
            padding: 10px;
            text-align: left;
        }
          
        h2 {
            color: green;
        }

        .select2-container {
    display: block;
}
   
</style>

@endpush

@section('content')
{{ html()->form('POST', route('admin.faculty.saveNICFaculty'))->acceptsFiles()->class('form-horizontal')->open() }}
<div class="card">
    <div class="card-header">
  <!-- <h3 class="page-title d-inline">Add New Resource Person</h3>
        <div class="float-right addView">            
            <a onclick="viewResource()" class="viewResource btn btn-success">View Resource Person</a>
        </div>  -->
		
		
		
		<div class="tracks ui-tabs ui-corner-all ui-widget ui-widget-content">   
        <ul role="tablist" class="ui-tabs-nav ui-corner-all ui-helper-reset ui-helper-clearfix ui-widget-header">
         
			<li id="anrp" role="tab" tabindex="-1" class="ui-tabs-tab ui-corner-top ui-state-default ui-tab ui-tabs-active ui-state-active" aria-controls="" aria-labelledby="ui-id-2" aria-selected="false" aria-expanded="false">
                <a  onclick="addResource()"  class="viewResource btn">Add New Resource Person </a>
            </li>
            <li role="tab" tabindex="-1" id="vrp" class="ui-tabs-tab ui-corner-top ui-state-default ui-tab" aria-controls="" aria-labelledby="ui-id-2" aria-selected="false" aria-expanded="false">
                <a onclick="viewResource()" class="viewResource btn ">View Resource Person List</a>
            </li>
			
			
        </ul>
    </div>
		


    </div>
    <div class="card-body addResourceBody" >
        <div class="row">
            <div class="col-12">

                <div class="form-group row radiobutton">
                   
                    <div class="col-12 col-lg-6 form-group">
                        <label for="z" class="control-label require ml-3">Faculty/Resource Person From:</label><br>
                        <span class="design ml-3">
                            <input onclick="resourceSelect(event, 'fromnic')" class="form-check-input from_nic" type="radio" name="from_nic" id="showDes" value="1" checked="checked" style="margin-left: 1%!important;" required >
                            <label class="form-check-label" for="nic" style="margin-left: 4%!important;">
                                With-in NIC (Internal)
                            </label>
                            <input onclick="resourceSelect(event, 'othernic')" class="form-check-input from_nic" type="radio" name="from_nic" id="funRole" value="0" style="margin-left: 4%!important;" required>
                            <label class="form-check-label" for="nonic" style="margin-left: 8%!important;">
                                Outside NIC (External)
                            </label>
                        </span>
                    </div>
                    <!------------- Internal Resource Person ------------>
                </div>
                <div class="form-group  row intResource">
                    <div class="col-12 col-lg-12 rsperson" id="fromnic">
                        <div class="col-12 col-lg-12 form-group" style="padding: 1.4em 0em 0em 1.4em;">
                            <label class="scheduler-border">INTERNAL RESOURCE PERSON</label>
                        </div>

                        <div class="col-12 col-lg-12 form-group">
                            <div class="employee_code">
                                <label for="z" class="control-label require">Select Officer by Name / Emp.Code / Email</label>
                                <div class="containerSelect" style="display: flex;margin-bottom: 15px;">
                                    <div class="selectContainer" style="flex: 1;margin-right: 15px;">
                                        <select class="form-control select2 js-example-placeholder-single userdet" id="userID" name="userID" tabindex="-1" aria-hidden="true">
                                            <option value="" selected>Select Internal Resource Person</option>
                                            @foreach($usersList as $user)
                                            <option class="traDet" value="{{$user->id}}" data-empcode="{{$user->emp_code}}" data-name="{{$user->first_name}} {{$user->last_name}}" data-email="{{$user->email}}" data-state="{{$user->state}}" data-mobile="{{$user->mobile}}" ip_number="{{$user->ip_number}}"> {{$user->emp_code}} | {{$user->first_name}} {{$user->last_name}} | {{$user->email}} </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                
                    <div class="col-12 col-lg-12 rsperson" id="othernic" style="display:none">

                        <div class="row">
                            <div class="col-12 col-lg-12 form-group" style="padding: 1.4em 0em 0em 1.4em;">
                                <label class="scheduler-border">EXTERNAL RESOURCE PERSON</label>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12 col-lg-3 form-group  ">
                                <label for="z" class="control-label require">Name</label>
                                <div class="form-validation-control" id="d9">{!! Form::text('name','', ['class' => 'form-control name enterdetails ','placeholder' =>'Name of Resource Person']) !!}</div>

                            </div>
                            <div class="col-12 col-lg-3 form-group  ">
                                <label for="z" class="control-label require">Serving/Retired</label>
                                <div class="form-validation-control" id="d9">
                                    <select class="form-control select2 js-example-placeholder-single serving enterdetails userdet" name="serving">
                                    <option value="">Please Select</option>
                                    <option value="1" >Serving</option>
                                        <option value="0">Retired</option>
                                    </select>
                                </div>

                            </div>
                            <div class="col-12 col-lg-3 form-group  ">
                                <label for="z" class="control-label require">Institute/Industry Name <span class="badge badge-success text-white "  data-toggle="modal" data-target="#newCompany">ADD NEW</span></label>
                                <div class="form-validation-control" id="d9">
                                    <select class="form-control company  select2 js-example-placeholder-single enterdetails userdet" name="company">
                                        @foreach($institute_industry as $k=>$v)
                                        <option value="<?php echo $k; ?>"><?php echo $v; ?>
                                            @endforeach
                                    </select>
                                </div>

                            </div>
                            <div class="col-12 col-lg-3 form-group  ">
                                <label for="z" class="control-label require">Designation</label>
                                <div class="form-validation-control" id="d9">{!! Form::text('post','', ['class' => 'form-control post enterdetails','placeholder' =>'']) !!}</div>
                            </div>
                            <div class="col-12 col-lg-3 form-group ">
                                <label for="z" class="control-label require">Email</label>
                                <div class="form-validation-control" id="d9">{!! Form::email('email','', ['class' => 'form-control email enterdetails','placeholder' =>'']) !!}</div>

                            </div>
                            <div class="col-12 col-lg-3 form-group ">
                                <label for="z" class="control-label require">Mobile</label>
                                <div class="form-validation-control" id="d9">{!! Form::text('mobile','', ['class' => 'form-control mobile enterdetails','placeholder' =>'','maxlength'=>'10','minlength'=>'10']) !!}</div>

                            </div>
                            <div class="col-12 col-lg-3 form-group ">
                                <label for="z" class="control-label require">Address</label>
                                <div class="form-validation-control" id="d9">{!! Form::text('address','', ['class' => 'form-control address enterdetails','placeholder' =>'']) !!}</div>

                            </div>
                            <div class="col-12 col-lg-3 form-group ">
                                <label for="z" class="control-label require">State</label>
                                <div class="form-validation-control" id="d9">
                                    <select class="form-control select2 js-example-placeholder-single state " name="state">
                                        @foreach($state as $k=>$v)
                                        <option value="<?php echo $k; ?>"><?php echo $v; ?>
                                            @endforeach
                                    </select>
                                </div>
                            </div>
							
							
							
                            <div class="col-12 col-lg-6 ">
                          
                            
                           
                                <label class="scheduler-border">NOT AVAILABLE</label>

                                <div class="row">

                                    <div class="col-12 col-lg-6">
                                     
                                        <div class="form-group">
                                        <label for="z" class="control-label ">From</label>
                                        <div class="form-validation-control input-icons" id="d9"><i id="uf" class="fa fa-calendar form-control-feedback icon1"></i> {!! Form::text('unavailable_from','', ['class' => 'form-control input-field  unavailable_from date userdettxt','placeholder' =>'','autocomplete'=>'off']) !!} </div>
                                        </div>
                                    </div>
                                    <div class="col-12 col-lg-6">
                                        
                                        <div class="form-group ">
                                        <label  class="scheduler-border"></label>
                                        <label for="z" class="control-label ">To</label>
                                        <div class="form-validation-control input-icons" id="d9"><i id="ut" class="fa fa-calendar form-control-feedback icon1"></i>{!! Form::text('unavailable_to','', ['class' => 'form-control input-field unavailable_to date userdettxt ','placeholder' =>'','autocomplete'=>'off']) !!}</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
							
							
							
							
                            
                            <div class="col-12 col-lg-6 form-group ">
                                <label for="z" class="control-label ">Remarks</label>
                                <div class="form-validation-control" id="d9">{!! Form::textarea('remark','', ['class' => 'form-control alphanum remarks userdettxt','rows' => 3, 'cols' => 27, 'placeholder' => '']) !!}</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-lg-12 ">
                        <div class="col-12 col-lg-12 form-group">
                            <label class="scheduler-border">EXPERTISE OF RESOURCE PERSON</label>
                            <div class="row">
                                <div class="col-12 col-lg-3 form-group">
                                    {!! Form::label('z',trans('labels.backend.crts.fields.track_name'), ['class' => 'control-label require ']) !!}
                                    <div class="form-validation-control" id="d2"> {!! Form::select('track', $tracks, old('tracks'), ['class' => 'form-control select2 js-example-placeholder-single track userdet', 'multiple' => false]) !!} </div>

                                </div>

                                <div class="col-12 col-lg-3 form-group">
                                    <label for="z" class="control-label require">Domain</label>
                                    <div class="form-validation-control" id="d5">
                                        <select class="form-control select2 js-example-placeholder-single category userdet" id="category" name="category" placeholder="Enter Domain">
                                        </select>
                                    </div>

                                </div>
                                <div class="col-12 col-lg-3 form-group">
                                    <label for="z" class="control-label require">Sub Domain</label>
                                    <div class="form-validation-control" id="d2">
                                        <select class="form-control select2 js-example-placeholder-single subcategory userdet" id="subcategory" name="subcategory" placeholder="Enter Sub Domain">
                                        </select>
                                    </div>

                                </div>
                                <div class="col-12 col-lg-3 form-group  newDomDiv">
                                    <label for="z" class="control-label ">Suggested Domain</label>
                                    <div class="form-validation-control" id="d9">{!! Form::text('suggested_domain','', ['class' => 'form-control suggested_domain userdettxt ','placeholder' =>'Suggested Domain']) !!}</div>

                                </div>

                            </div>

                        </div>
                        <div class="col-12 col-lg-12 form-group">
                            {!! Form::label('z','Topic', ['class' => 'control-label require']) !!}
                            <div class="form-validation-control" id="d9">{!! Form::text('topic','', ['class' => 'form-control topic alphanum userdettxt','placeholder' =>'Enter the title']) !!}</div>
                        </div>

                        <div class="col-12 col-lg-12 form-group">
                            {!! Form::label('z',trans('labels.backend.crts.fields.description'), ['class' => 'control-label ']) !!}
                            <div class="form-validation-control" id="d10">{!! Form::textarea('description', old('description'), ['class' => 'form-control alphanum description userdettxt','rows' => 2, 'placeholder' => trans('Enter Description')]) !!}
                            </div>
                        </div>
						
						<div class="row" style="padding-left: 1%">
                        <div class="col-6 col-lg-6 form-group">
                          <label class="require">No. of Years of Experience as Faculty/Trainer/Presenter </label>
                          <input type="text" id="expyears" name="expyears" class="form-control expyears expyearinpt numonly" minlength="1" maxlength="5" placeholder="00.00">
                        </div>
                        <div class="col-6 col-lg-6 form-group">
                        <label for="z" class="control-label require">Recommended By:</label>
                        <div class="containerSelect1" style="display: flex;margin-bottom: 15px;">
                            <div class="selectContainer" style="flex: 1;margin-right: 15px;">
                                <select class="form-control select2 js-example-placeholder-single  ddnicofficer" id="recom_by" name="recom_by" tabindex="-1" aria-hidden="true" required>
                                    <option value="" selected>Name of NIC Officer</option>
                                    @foreach($usersList as $user)
                                    <option class="traDet" value="{{$user->id}}" data-empcode="{{$user->emp_code}}" data-name="{{$user->first_name}} {{$user->last_name}}" data-email="{{$user->email}}" data-state="{{$user->state}}"> {{$user->emp_code}} | {{$user->first_name}} {{$user->last_name}} | {{$user->email}} </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
					    </div>

                        <div class="col-12 col-lg-1 ">
                            <button class="btn btn-success btn-md   verify verifyfrom" id="fromVerify" type="button">ADD</button>
                        </div>
                        <div class="col-12 col-lg-12 form-group " style="padding: 1.4em; overflow-x:auto;">
                        <hr>

                            <table id="employeetblfrom" class="table table-bordered d-none" style="text-align: center;white-space: nowrap;">
                                <thead>
                                    <tr>
                                        <th>Emp code</th>
                                        <th>Resource Person<br> Name</th>
                                        <th>Email</th>
                                        <th>Mobile</th>
                                        <th>IP</th>
                                        <th>State</th>
                                        <th>Track<br>/Domain<br>/Sub-Domain</th>
                                        <th>Suggested Domain</th>
                                        <th>Topic</th>
										 <th>Experiance <br/>(Years)</th> 
                                        <th>Description</th>
                                        <th>Action</th>

                                    </tr>
                                </thead>
                                <tbody>

                                </tbody>
                            </table>
                            <table id="employeetblout" class="table table-bordered d-none" style="text-align: center;white-space: nowrap;">
                                <thead>
                                    <tr>
                                        <th>Resource Person<br> Details</th>
                                        <th>Email/Mobile</th>
                                        <th>Address</th>
                                    
                                        <th>Unavailability<br> Period</th>
                                        <th>Remarks</th>
                                        <th>Track<br>/Domain<br>/Sub-Domain</th>
                                        <th>Suggested Domain</th>
                                        <th>Topic</th>
										 <th>Experiance <br/> (Years)</th> 
                                        <th>Description</th>
                                        <th>Action</th>

                                    </tr>
                                </thead>
                                <tbody>

                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>




                <div class="form-group row submitForm justify-content-center d-none" >
                    <div class="col-12">
                      <!-- {{ form_cancel(route('admin.faculty.index'), __('buttons.general.cancel')) }}  -->
                        {{ form_submit(__('buttons.general.crud.submit')) }}
                    </div>
                </div>
                <!--col-->
            </div>
        </div>
    </div>
    <div class="card-body viewResourceBody" style="display:none">
        <div class="row">
            <div class="col-12">

                <div class="facultyDet" style="margin: 10px;">
                    <ul>
                        <li><a class="intRe" href="#intRe">Internal Resource Person</a></li>
                        <li><a class="extRe" href="#extRe">External Resource Person</a></li>
                    </ul>
                    <div class="tabContainer">
                        <div id="intRe"  class="tabtrackContent">
                                    <div class="row">
                                        <div class="col-12">
                                            <div class="table-responsive">
                                                <table id="intReTable"
                                                    class="table table-bordered table-striped ">
                                                    <thead>
                                                    <tr> 
                                                        <th>@lang('labels.general.sr_no')</th>
                                                        <th>Tracks</th>
                                                        <th>Category</th>
                                                        <th>Subcategory</th>
														<th>Lecture Topic</th>
                                                        <th>Resource Person<br>Name</th>
                                                        <th>Designation</th>
                                                        <th>Email</th>
														 <th>Contact Info</th>
														 <th>Experiance<br/> (Years)</th>  
                                                        <th> State</th>
                                                    </tr>
                                                    </thead>
                                                    <tbody> 
                                            
                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                        </div>
                                                    </div>
                                        
                        </div>
                        <div id="extRe"  class="tabtrackContent">
                                    <div class="row">
                                        <div class="col-12">
                                            <div class="table-responsive">
                                                <table id="extReTable"
                                                    class="table table-bordered table-striped ">
                                                    <thead> 
                                                    <tr>
                                                    <th>Sr. No.</th>
                                                    <th>Tracks</th>
                                                        <th>Category</th>
                                                        <th>Subcategory</th>
                                                        <th>Resource Person<br>Name</th>
                                                        <th>Job Description</th>
                                                        <th>Address</th>
                                                        <th>Contact Info</th>
                                                        <th>Experiance <br/>(Years)</th>  
                                                        <th>Not Available</th>
                                                        <th>Lecture Topic</th>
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
    </div>
</div>

<div id="newCompany" class="modal fade" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Add Industry/Institute</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
            <div class="form-group row"> 

                <div class="col-12 col-lg-6 form-group">
                    
                    <label for="department_id" class="control-label require">Department Name</label>
                    <select class="form-control  required select2" id="cdepartment_id" name="cdepartment_id" tabindex="-1" aria-hidden="true">
                        @foreach($department as $k=>$v)
                            <option value="{{$k}}">{{$v}}</option>
                            @endforeach
                    </select>

                </div>
                <div class="col-12 col-lg-6 form-group">
                    <label class="control-label require">Entity Type</label>
                    <div class="radio">
                        <label><input class="ctype_id required" type="radio" name="ctype_id" value="1" checked=""> Institute</label>
                        <label><input class="ctype_id required" type="radio" name="ctype_id" value="2"> Industry</label>
                    </div>                    
                </div>
                <div class="col-12 col-lg-6 form-group">
                    <label class="form-control-label require" for="name">Name</label>
                    <input class="form-control required alphanum" type="text" name="cname" id="cname" placeholder="Name" maxlength="191"  autofocus="">       
                </div>	

                <div class="col-12 col-lg-6 form-group">
                    <label class="form-control-label require" for="phone">Phone</label>
                    <input class="form-control required mobile number" type="text" name="cphone" id="cphone" placeholder="Phone" maxlength="10"  autofocus="">       
                </div>	

                <div class="col-12 col-lg-6 form-group">
                    <label class="form-control-label require" for="email">Email</label>
                    <input class="form-control required email" type="text" name="cemail" id="cemail" placeholder="Email" maxlength="30"  autofocus="">     

                </div>

                <div class="col-12 col-lg-6 form-group">
                    <label class="form-control-label require" for="address">Address</label>
                    <input class="form-control required caddress" type="text" name="caddress" id="caddress" placeholder="Address" maxlength="500"  autofocus="">     
                </div> 
                <div class="col-12 col-lg-6 form-group">
                    <a onclick="addIndustry()" class="btn btn-success pull-right">ADD</a>      
                </div>

                    
            </div>
            </div> 
                                        
        </div>
    </div>
</div>
{{ html()->form()->close() }}

<script>
     

     function viewResource(){
        $('.viewResourceBody').show();
        $('.addResourceBody').hide();
        $('.page-title').html('Resource Person');
        $('.addView').html('<a onclick="addResource()" class="addResource btn btn-success">Add Resource Person</a>');    
         filterTable('intRe');    

    }
    function addResource(){
        $('.addResourceBody').show();
        $('.viewResourceBody').hide();
        $('.page-title').html('Add New Resource Person Details');
        $('.addView').html('<a onclick="viewResource()" class="viewResource btn btn-success">View Resource Person</a>');        

    }
    function filterTable(fTable){
        var tableHtml = '';
        var newtbl='#'+fTable+'Table';                  
        var myTable = $(newtbl).DataTable();          

        var APP_URL = {!! json_encode(url('/')) !!};
        $.ajax({
                url: APP_URL+'/user/resourceList/'+fTable,
                type: "GET",
                dataType: "json",
                success:function(data) {
                    debugger;
                    console.log(data);                    
                    myTable.clear(); 
                    console.log(newtbl);
                    $.each(data, function(key, val) {
                        if(fTable=='intRe'){
                           myTable.row.add( [
                            val.id,
                            val.track,
                            val.domain,
                            val.subdomain,
							  val.topic,
                            val.name,
                            val.designation,
                            val.email,
							val.mobile ,
							val.exp_years,
                            val.state
							
                            
                          
                           ] );

                        }
                        else if(fTable=='extRe'){
                            
                        myTable.row.add( [
                            val.id,
                            val.track,
                            val.domain,
                            val.subdomain,
                            val.name,
                            val.post,
                            val.address,
                            val.email,
                            val.exp_years,
                            val.unavaliability,
                            val.topic,
                           
                           ] );

                        }   
                        $(newtbl+' tbody').html('');
            myTable.draw();    

                            });
                }
            });
            
             
        
    }
    
    $(document).ready(function(){
        
        $('.intRe').click(function(){
            filterTable('intRe');
        });
        $('.extRe').click(function(){
            filterTable('extRe');
        });
	
			setTimeout(function() {
                $('.alert-success').hide();
            },5000);
	

        $("#fromVerify").click(function() {
			debugger;
                var topic = $('.topic').val();
				//var expyears = $('.expyears').val();
				var expyears = $('.expyears').val().replace('_','');
                var description = $('.description').val();
                var track = $('.track option:selected').text();
                var domain = $('.category option:selected').text();
                var subdomain = $('.subcategory option:selected').text();
                var track_id = $('.track option:selected').val();
                var domain_id = $('.category option:selected').val();
                var subdomain_id = $('.subcategory option:selected').val();
                var suggested_domain = $('.suggested_domain').val();
                var checker = 0;
                var description_view;
                var topic_view;
                if(description.length>50){
                 description_view=  "<span data-toggle='tooltip' data-placement='right' title='"+description+"'>"+description.substring(0, 50)+"...</span>";
                }else{
                    description_view=  description;

                } 
                if(topic.length>50){
                    topic_view=  "<span data-toggle='tooltip' data-placement='right' title='"+topic+"'>"+topic.substring(0, 50)+"...</span>";
                }else{
                    topic_view=  topic;

                } 
            
            if(track_id ==''){

                alert('Please Select Track Type');

            }
			if(expyears ==''){

                alert('Please Enter Experience Years');

            }
            else if(domain_id ==""){
                alert('Please select any Domain');
            }
            else if(subdomain_id ==""){
                alert('Please select any Sub Domain');
            }
             else if(topic=='') {
                alert('Please suggest a topic');
             }
           
            else if(!$('.from_nic:checked').val()){

                alert('Please select whether resource person is an NIC Official or from Other Organization');

             }
             
             else if($('.from_nic:checked').val()=='1'){
                var name;
                var empCode;
                var email;
                var state;
                var ip_number;
                var mobile;
             
                name = $(this).parent().parent().parent().find('.containerSelect').find('select :selected').attr('data-name');
                empCode = $(this).parent().parent().parent().find('.containerSelect').find('select :selected').attr('data-empcode');
                user_id = $(this).parent().parent().parent().find('.containerSelect').find('select :selected').val();
                email = $(this).parent().parent().parent().find('.containerSelect').find('select :selected').attr('data-email');
                state = $(this).parent().parent().parent().find('.containerSelect').find('select :selected').attr('data-state');
                ip_number = $(this).parent().parent().parent().find('.containerSelect').find('select :selected').attr('ip_number');
                mobile = $(this).parent().parent().parent().find('.containerSelect').find('select :selected').attr('data-mobile');


                if ($(this).parent().parent().parent().find('.containerSelect').find('select :selected').val() == "") {
                    alert('Please select an officer.');
                } else {
                    if ($("#employeetblfrom").hasClass('d-none')) {
                        $("#employeetblfrom").removeClass('d-none');                        
                    }
                    if ($(".submitForm").hasClass('d-none')) {
                        $(".submitForm").removeClass('d-none');                        
                    }

                    $('#employeetblfrom tbody tr').each(function() {
                        if ($(this).find('.removeIntfrom').attr('empcode') == empCode) {
                            return checker = 1;
                        }
                    });

                    var coClass = $("<tr class='fromInt'>")
                        .append($("<td><input type='hidden' class='user_id' name='user_id[" + user_id + "]'  value='" + user_id + "'/>" + empCode + "</td>"))
                        .append($("<td>" + name + "</td>"))
                        .append($("<td>" + email + "</td>"))
                        .append($("<td>" + mobile + "</td>"))
                        .append($("<td>" + ip_number + "</td>"))
                        .append($("<td>" + state + "</td>"));

                    if (track_id == 'others') {

                        coClass.append($("<td>Others</td>"))
                            .append($("<td>" + suggested_domain + "</td>"))
                            .append($("<input type='hidden' class='track_id_"+user_id+"' name='track_id[" + user_id + "]'  value='0'/><input type='hidden' class='domain_id_"+user_id+"' name='domain_id[" + user_id + "]'  value='0'/><input type='hidden' class='subdomain_id_"+user_id+"' name='subdomain_id[" + user_id + "]'  value='0'/><input type='hidden' class='user' name='suggested_domain[" + user_id + "]'  value='" + suggested_domain + "'/>"))

                    } else if (domain_id == 'others') {
                        coClass.append($("<td>" + track + "<br>/Others</td>"))
                            .append($("<td>" + suggested_domain + "</td>"))
                            .append($("<input type='hidden' class='track_id_"+user_id+"' name='track_id[" + user_id + "]'  value='" + track_id + "'/><input type='hidden' class='domain_id_"+user_id+"' name='domain_id[" + user_id + "]'  value='0'/><input type='hidden' class='subdomain_id_"+user_id+"' name='subdomain_id[" + user_id + "]'  value='0'/><input type='hidden' class='user' name='suggested_domain[" + user_id + "]'  value='" + suggested_domain + "'/>"))

                    } else if (subdomain_id == 'others') {

                        coClass.append($("<td>" + track + "<br>/" + domain + "<br>/Others</td>"))
                            .append($("<td>" + suggested_domain + "</td>"))
                            .append($("<input type='hidden' class='track_id_"+user_id+"' name='track_id[" + user_id + "]'  value='" + track_id + "'/><input type='hidden' class='domain_id_"+user_id+"' name='domain_id[" + user_id + "]'  value='" + domain_id + "'/><input type='hidden' class='subdomain_id_"+user_id+"' name='subdomain_id[" + user_id + "]'  value='0'/><input type='hidden' class='user' name='suggested_domain[" + user_id + "]'  value='" + suggested_domain + "'/>"))

                    } else {
                        coClass.append($("<td>" + track + "<br>/" + domain + "<br>/" + subdomain + "</td>"))
                            .append($("<td>-</td>"))
                            .append($("<input type='hidden' class='track_id_"+user_id+"' name='track_id[" + user_id + "]'  value='" + track_id + "'/><input type='hidden' class='domain_id_"+user_id+"' name='domain_id[" + user_id + "]'  value='" + domain_id + "'/><input type='hidden' class='subdomain_id_"+user_id+"' name='subdomain_id[" + user_id + "]'  value='" + subdomain_id + "'/><input type='hidden' class='user' name='suggested_domain[" + user_id + "]'  value='0'/>"))
                    }
                    coClass.append($("<td><input type='hidden' name='topic[" + user_id + "]'  value='" + topic + "'/>" + topic_view + "</td>"))
					 .append($("<td><input type='hidden' name='expyears[" + user_id + "]'  value='"+expyears+"'/>" + expyears + "</td>"))
                        .append($("<td><input type='hidden' name='description[" + user_id + "]'  value='" + description + "'/>" + description_view + "</td>"))
                        .append($("<td><span class='btn btn-danger removeIntfrom' empcode=" + empCode + ">Remove</span></td>"))


                    if (checker == 0) {
                        $("#employeetblfrom tbody").prepend(coClass);
                        $('.userdet').val('');
                        $('.userdettxt').val('');
                        $('.userdet').select2();
						$('.ddnicofficer').select2();
						
                    } else {
                        alert('Faculty already added.');
                    }

                    $(".removeIntfrom").click(function() {
                        if ($(this).parent().parent()) {
                            $(this).closest('tr').remove();
                            if ($(".removeIntfrom").length == 0) {
                                $("#employeetblfrom ").addClass('d-none');
                                $(".submitForm").addClass('d-none');                        
                            }
                        }

                    });
                    


                }
            }
            
            
            else{

                var name= $('.name').val();
                var serving_id= $('.serving option:selected').val();
                var serving= $('.serving option:selected').text();
                var company_id= $('.company option:selected').val();
                var company= $('.company option:selected').text();
                var post= $('.post').val();
                var email = $('.email').val();
                var mobile= $('.mobile').val();
                var address= $('.address').val();
                var state_id= $('.state option:selected').val();
                var state= $('.state option:selected').text();
               // var available_from = $('.available_from').val();
               // var available_to = $('.available_to').val();
                var unavailable_from = $('.unavailable_from').val();
                var unavailable_to = $('.unavailable_to').val();


              //  var available_from1 = new Date($('.available_from').val().split("-").reverse().join("-"));
               // var available_to1 = new Date($('.available_to').val().split("-").reverse().join("-"));
                var unavailable_from1 = new Date($('.unavailable_from').val().split("-").reverse().join("-"));
                var unavailable_to1 = new Date($('.unavailable_to').val().split("-").reverse().join("-"));
               
               // var available_from2 =$('.available_from').val().split("-").reverse().join("-");
               // var available_to2 = $('.available_to').val().split("-").reverse().join("-");
                var unavailable_from2 = $('.unavailable_from').val().split("-").reverse().join("-");
                var unavailable_to2 = $('.unavailable_to').val().split("-").reverse().join("-");


               // if(available_to!="" || available_from!="")
              //  var available= available_from +   "<br/> to <br/>" + available_to;
				//var available= "-";
               // else
               // var available="-";
                if(unavailable_to!="" || unavailable_from!="")
                var unavailable= unavailable_from +   "<br/> to <br/>" + unavailable_to;
                else
                var unavailable="-";
                var remarks= $('.remarks').val();
                var remarks_view;
                if(remarks.length>50){
                 remarks_view=  "<span data-toggle='tooltip' data-placement='right' title='"+remarks+"'>"+remarks.substring(0, 50)+"...</span>";
                }else{
                    remarks_view=  remarks;

                } 

                var enterdetails = true;

                $(".enterdetails").each( function() {
                    var check = $(this).val();

                    if(check == '') {
                        alert($(this).attr("id"));
                        enterdetails = false;
                    }
                });
                if($('#employeetblout tbody tr:last').attr('id')){
                var count=parseInt($('#employeetblout tbody tr:last').attr('id'));

                }else{
                    var count=0;
                }
                count=count+1;
                if (!enterdetails) {
                    alert('Please enter all details of external resource.');
                } else if(!validateEmail(email)) {
                    alert('Please enter correct email id.');
                }
                else if(serving_id ==""){
                alert('Please select if serving or retired.');
                }
                else if(company_id ==""){
                    alert('Please select any Institute or Industry.');
                }
              //  else if (unavailable_to1 >= available_from1 && unavailable_to1 <= available_to1) {
              //      alert('The unavailability period should not be between the availability period');
              //  }
               // else if (unavailable_from1 >= available_from1 && unavailable_from1 <= available_to1) {
               //     alert('The unavailability period should not be between the availability period');
               // }
               // else if (available_from1 >= unavailable_from1 && available_from1 <= unavailable_to1) {
               //     alert('The availability period should not be between the unavailability period');
              //  }
               // else if (available_to1 >= unavailable_from1 && available_to1 <= unavailable_to1) {
                 //   alert('The availability period should not be between the unavailability period');
               // }
                else {
                    if ($("#employeetblout").hasClass('d-none')) {
                        $("#employeetblout").removeClass('d-none');
                    }
                    if ($(".submitForm").hasClass('d-none')) {
                        $(".submitForm").removeClass('d-none');
                    }
                    

                    $('#employeetblout tbody tr').each(function() {
                        if ($(this).find('.removeIntto').attr('countt') == count) {
                            return checker = 1;
                        }
                    });
                                        
                    

                                      
                    var coClass = $("<tr class='toInt' id='"+count+"'>")
                        .append($("<td><input type='hidden' name='name[" + count + "]'  value='"+name+"'/><input type='hidden' name='serving[" + count + "]'  value='"+serving_id+"'/><input type='hidden' name='company[" + count + "]'  value='"+company_id+"'/><input type='hidden' name='post[" + count + "]'  value='"+post+"'/>" + name +  "<br><span style='color:blue'>"+post+"</span><br><span style='color:green'>("+ serving +")</span>,<br>"+  company  + "</td>"))
                        .append($("<td><input type='hidden' name='email[" + count + "]'  value='"+email+"'/>" + email + "<br><input type='hidden' name='mobile[" + count + "]'  value='"+mobile+"'/>" + mobile + "</td>"))
                        .append($("<td><input type='hidden' name='address[" + count + "]'  value='"+address+"'/><input type='hidden' name='state[" + count + "]'  value='"+state_id+"'/>" + address + ",<br>" + state + "</td>"))
                       // .append($("<td><input type='hidden' name='available_from[" + count + "]'  value='"+available_from2+"'/><input type='hidden' name='available_to[" + count + "]'  value='"+available_to2+"'/>" +available + "</td>"))
					   
                        .append($("<td><input type='hidden' name='unavailable_from[" + count + "]'  value='"+unavailable_from2+"'/><input type='hidden' name='unavailable_to[" + count + "]'  value='"+unavailable_to2+"'/>" + unavailable + "</td>"))
                        .append($("<td><input type='hidden' name='remarks[" + count + "]'  value='"+remarks+"'/>" + remarks_view + "</td>"));

                    if (track_id == 'others') {

                        coClass.append($("<td>Others</td>"))
                            .append($("<td>" + suggested_domain + "</td>"))
                            .append($("<input type='hidden' class='track_id_"+count+"' name='track_id[" + count + "]'  value='0'/><input type='hidden' class='domain_id_"+count+"' name='domain_id[" + count + "]'  value='0'/><input type='hidden' class='subdomain_id_"+count+"' name='subdomain_id[" + count + "]'  value='0'/><input type='hidden' class='user' name='suggested_domain[" + count + "]'  value='" + suggested_domain + "'/>"))

                    } else if (domain_id == 'others') {
                        coClass.append($("<td>" + track + "<br>/Others</td>"))
                            .append($("<td>" + suggested_domain + "</td>"))
                            .append($("<input type='hidden' class='track_id_"+count+"' name='track_id[" + count + "]'  value='" + track_id + "'/><input type='hidden' class='domain_id_"+count+"' name='domain_id[" + count + "]'  value='0'/><input type='hidden' class='subdomain_id_"+count+"' name='subdomain_id[" + count + "]'  value='0'/><input type='hidden' class='user' name='suggested_domain[" + count + "]'  value='" + suggested_domain + "'/>"))

                    } else if (subdomain_id == 'others') {

                        coClass.append($("<td>" + track + "<br>/" + domain + "<br>/Others</td>"))
                            .append($("<td>" + suggested_domain + "</td>"))
                            .append($("<input type='hidden' class='track_id_"+count+"' name='track_id[" + count + "]'  value='" + track_id + "'/><input type='hidden' class='domain_id_"+count+"' name='domain_id[" + count + "]'  value='" + domain_id + "'/><input type='hidden' class='subdomain_id_"+count+"' name='subdomain_id[" + count + "]'  value='0'/><input type='hidden' class='user' name='suggested_domain[" + count + "]'  value='" + suggested_domain + "'/>"))

                    } else {
                        coClass.append($("<td>" + track + "<br>/" + domain + "<br>/" + subdomain + "</td>"))
                            .append($("<td>-</td>"))
                            .append($("<input type='hidden' class='track_id_"+count+"' name='track_id[" + count + "]'  value='" + track_id + "'/><input type='hidden' class='domain_id_"+count+"' name='domain_id[" + count + "]'  value='" + domain_id + "'/><input type='hidden' class='subdomain_id_"+count+"' name='subdomain_id[" + count + "]'  value='" + subdomain_id + "'/><input type='hidden' class='user' name='suggested_domain[" + count + "]'  value='0'/>"))
                    }
                    coClass.append($("<td><input type='hidden' name='topic[" + count + "]'  value='" + topic + "'/>" + topic_view + "</td>"))
					.append($("<td><input type='hidden' name='expyears[" + count + "]'  value='"+expyears+"'/>" + expyears + "</td>"))
                        .append($("<td><input type='hidden' name='description[" + count + "]'  value='" + description + "'/>" + description_view + "</td>"))
                        .append($("<td><span class='btn btn-danger removeIntto' countt=" + count + ">Remove</span></td>"))

                        console.log(coClass);
                    if (checker == 0) {
                        $("#employeetblout tbody").prepend(coClass);
                        $('.userdet').val('');
                        $(".enterdetails").val('');
                        $('.userdettxt').val('');
                        $('.userdet').select2();
						$('.ddnicofficer').select2();
                    } else {
                        alert('Faculty already added.');
                    }

                   
                    $(".removeIntto").click(function() {
                        if ($(this).parent().parent()) {
                            $(this).closest('tr').remove();
                            if ($(".removeIntto").length == 0) {
                                $("#employeetblout ").addClass('d-none');
                                $(".submitForm").addClass('d-none');
                    
                            }
                        }

                    });

                }

            }
			$('#expyears').val('');
        });
    }); 

    $(function() { //<-- wrapped here

        $('.restrict').on('input', function() {
            this.value = this.value.replace(/[^a-zA-Z0-9,-\s]/g, ''); //<-- replace all other than given set of values
        });

        $('.mobile').on('input', function() {
            this.value = this.value.replace(/[^0-9]/g, ''); //<-- replace all other than given set of values
        });
        $('.email').on('input', function() {
            this.value = this.value.replace(/[^a-zA-Z0-9-@.\s]/g, ''); //<-- replace all other than given set of values
        });


        $('select[name="track"]').on('change', function() {
            var trackID = $(this).val();
            trackchange(trackID);
        });


        $('select[name="category"]').on('change', function() {
            var cat_id = $(this).val();
            categorychange(cat_id);
        });



        $('select[name="subcategory"]').on('change', function() {
            var cat_id = $(this).val();
            subcategorychange(cat_id);
        });

        $('.numonly').on('input', function() {
            this.value = this.value.replace(/[^0-9]/g, ''); //<-- replace all other than given set of values
        });


       

    });
    $('.alphanum').on("keyup change", function() {
        debugger;
    var yourInput = $(this).val();
    re = /[`~!@#$%^&*|+\=?;:'"<>\{\}\[\]\\\/]/gi;
    var isSplChar = re.test(yourInput);
    if (isSplChar) {
        var no_spl_char = yourInput.replace(/[`~!@#$%^&*|+\=?;:'"<>\{\}\[\]\\\/]/gi, '');
        $(this).val(no_spl_char);
    }
    });
    function addIndustry(){
        var required = true;
        var cdepartment_id=$('#cdepartment_id').val();
        var ctype_id=$('#ctype_id').val();
        var cname=$('#cname').val();
        var cemail=$('#cemail').val();
        var cphone=$('#cphone').val();
        var caddress=$('#caddress').val();
        $('.required').each(function(){
            var check = $(this).val();

            if(check == '') {
                //alert($(this).attr("id"));
                required = false;
            }
        });
        if(!required){
            alert('Please fill all details on organization');
        }else if(!validateEmail(cemail)){
            alert('Enter correct email address');
        }else{
           
        var APP_URL = {!!json_encode(url('/')) !!};

            $.ajax({
                    url: APP_URL + '/user/saveIndustry',
                    type: 'POST',
                    data: {
                        department_id:cdepartment_id ,
                        type_id:ctype_id ,
                        name:cname ,
                        email:cemail ,
                        phone:cphone ,
                        address:caddress   ,
                        created_by:<?php echo auth()->user()->id;?>,
                        status:0,
                        _token:"{{csrf_token()}}"        
                    },
                    dataType: 'json',
                    success: function(data) {
                        if(data){
                            var company="";
                            company=data.company;
                            $('#newCompany').modal('hide');
                            var companyHtml=$('select[name="company"]').html();
                            var lastkey=0;
                            lastkey=parseInt($('select[name="company"] option:last').val())+1;
                            companyHtml += '<option value="' + lastkey + '" selected>' + company + '</option>';
                            $('select[name="company"]').html(companyHtml)
                        }else{
                            alert('Instiute not added.');
                        }
                        

                    },error(e,er,r){
                        console.log(e);
                        console.log(er);
                        console.log(r);
                    }
                });
        }
        


    }
    function trackchange(trackID) {
                $('select[name="category"]').empty().append('');
                $('select[name="subcategory"]').empty().append('');
            if (trackID == 'others') {
                $('.newDomDiv').removeClass('d-none');
                $('.suggested_domain').removeClass('d-none');

            } else {
                if (!$('.newDomDiv').hasClass('d-none')) {
                    $('.newDomDiv').addClass('d-none');

                }
            }
            
        var APP_URL = {!!json_encode(url('/')) !!};
            if (trackID) {

                $.ajax({
                    url: APP_URL + '/user/faculty/category-ajax/' + trackID,
                    type: "GET",
                    dataType: "json",cache: false,
                    success: function(data) {
                        var categoryHtml = '<option value="">Please select</option>';
                        $.each(data, function(key, val) {
                            categoryHtml += '<option value="' + key + '">' + val + '</option>';
                        });
                        $('select[name="category"]').html(categoryHtml);
                        $('select[name="category"]').append('<option value="others">Others</option>');
                        $('select[name="subcategory"]').empty().append('');


                    }
                });

            } else {
                $('select[name="category"]').empty().append('');
                $('select[name="subcategory"]').empty().append('');

            }
        }
        function categorychange(cat_id) {
        $('select[name="subcategory"]').empty().append('');

            if (cat_id == 'others') {
                $('.newDomDiv').removeClass('d-none');
                $('.suggested_domain').removeClass('d-none');

            } else {
                if (!$('.newDomDiv').hasClass('d-none')) {
                    $('.newDomDiv').addClass('d-none');

                }
            }
            
            var APP_URL = {!!json_encode(url('/')) !!};
            if (cat_id) {

                $.ajax({
                    url: APP_URL + '/user/faculty/subcategory-ajax/' + cat_id,
                    type: "GET",
                    dataType: "json",cache: false,
                    success: function(data) {
                        //  alert(data); exit;
                        var categoryHtml = '<option value="">Please select</option>';
                        $.each(data, function(key, val) {
                            categoryHtml += '<option value="' + key + '">' + val + '</option>';
                        });
                        $('select[name="subcategory"]').html(categoryHtml);
                        $('select[name="subcategory"]').append('<option value="others">Others</option>');
                    }
                });
            } else {
                $('select[name="subcategory"]').empty().append('');

            }
        }
        function subcategorychange(cat_id){
            if (cat_id == 'others') {
                $('.newDomDiv').removeClass('d-none');
                $('.suggested_domain').removeClass('d-none');

            } else {
                if (!$('.newDomDiv').hasClass('d-none')) {
                    $('.newDomDiv').addClass('d-none');

                }
            }
        }
       
        function validateEmail($email) {
            var emailReg = /^([\w-\.]+@([\w-]+\.)+[\w-]{2,4})?$/;
            return emailReg.test( $email );
        }
        
          
		  
		   $(".available_from").datetimepicker({
                autoclose: true,
                format: "d-m-Y",
                onShow:function( ct ){                   
                    this.setOptions({
                        
                        minDate:'today',
                        maxDate:jQuery('.available_to:eq(0)').val() ? Date.parse(jQuery('.available_to:eq(0)').val().split("-").reverse().join("-")): false,
                        defaultDate:jQuery('.available_to:eq(1)').val() ? Date.parse(jQuery('.available_to:eq(1)').val().split("-").reverse().join("-")): false,
                       
                        
                        
                      
                    })
                },
                timepicker: false,
            });

            $(".available_to").datetimepicker({
                autoclose: true,
                format: "d-m-Y",
                onShow:function( ct ){
                    console.log(jQuery('.available_from:eq(0)').val());
                    this.setOptions({
                        minDate:jQuery('.available_from:eq(0)').val() ? Date.parse(jQuery('.available_from:eq(0)').val().split("-").reverse().join("-")) : false,
                        defaultDate:jQuery('.available_from:eq(0)').val() ? Date.parse(jQuery('.available_from:eq(0)').val().split("-").reverse().join("-")) : false,
                      
                    })
                },
                timepicker: false,
            });
			  
		  
            $(".unavailable_from").datetimepicker({
                autoclose: true,
                format: "d-m-Y",         
				onShow:function( ct ){
             
                this.setOptions({
                        
                        minDate:'today',
                        maxDate:jQuery('.unavailable_to:eq(0)').val() ? Date.parse(jQuery('.unavailable_to:eq(0)').val().split("-").reverse().join("-")): false,
                        defaultDate:jQuery('.unavailable_to:eq(1)').val() ? Date.parse(jQuery('.unavailable_to:eq(1)').val().split("-").reverse().join("-")): false,
                       
                    })
                },
                timepicker: false,
            });

            $(".unavailable_to").datetimepicker({
                autoclose: true,
                format: "d-m-Y",
                beforeShowDay: ['2022-08-18'],
                onShow:function( ct ){
                 //   debugger;

                    console.log(jQuery('.unavailable_from:eq(0)').val());
                    this.setOptions({
                        minDate:jQuery('.unavailable_from:eq(0)').val() ? Date.parse(jQuery('.unavailable_from:eq(0)').val().split("-").reverse().join("-")) : false,
                        defaultDate:jQuery('.unavailable_from:eq(0)').val() ? Date.parse(jQuery('.unavailable_from:eq(0)').val().split("-").reverse().join("-")) : false,
                      
                    })
                },
                timepicker: false,
            })
			.on("change", function(e) {
            debugger;
   // var curDate = $(this).datepicker("getDate");
	var curDate = $(this).val(); 
    var mindate = $('.unavailable_from').val();
   
  //   maxDate.setFullYear(maxDate.getFullYear() -  18);
   // maxDate.setDate(maxDate.getDate() + 1); // add one day
   // maxDate.setHours(0, 0, 0, 0);           // clear time portion for correct results
    if (curDate < mindate) {
         swal("Invalid date", "", "warning");
        $(this).datepicker("setDate", mindate);
    }
	});
			
			
		  



            function resourceSelect(evt, res) {
            var i, tabcontent, tablinks;
            tabcontent = document.getElementsByClassName("rsperson");
            for (i = 0; i < tabcontent.length; i++) {
                tabcontent[i].style.display = "none";
            }
            tablinks = document.getElementsByClassName("from_nic");
            for (i = 0; i < tablinks.length; i++) {

                tablinks[i] = tablinks[i].removeAttribute('checked');
            }
            document.getElementById(res).style.display = "block";
            evt.currentTarget.getAttribute('checked', 'checked');
            $('#employeetblfrom tbody').html('');
            $("#employeetblfrom ").addClass('d-none');
            $('#employeetblout tbody').html('');
            $("#employeetblout ").addClass('d-none');
            $(".submitForm").addClass('d-none');                        

        }
        

                            
    $( function() {
        $( ".facultyDet" ).tabs({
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
    $(document).ready(function(){
        $('#intReTable').DataTable({
                        processing: true,
                    serverSide: false,
                        iDisplayLength: 10,
                        retrieve: true,
                        dom: 'lfBrtip<"actions">',
                        //lengthMenu: [[10,25,50,100, -1], [10,25,50,100, "All"]],
                        buttons: [
                            {
                                extend: 'csv',
                                exportOptions: {
                                    columns: [1,2,3,4,5,6,7,8,9]

                                }
                            },
                            {
                                extend: 'pdf',
                                exportOptions: {
                                    columns: [1,2,3,4,5,6,7,8,9]

                                }
                            },
                            'colvis'
                        ],columnDefs: [
                        {"width": "10%", "targets": 0},
                        ],
                        language:{
                            url : "//cdn.datatables.net/plug-ins/9dcbecd42ad/i18n/{{$locale_full_name}}.json",
                            buttons :{
                                colvis : '{{trans("datatable.colvis")}}',
                                pdf : '{{trans("datatable.pdf")}}',
                                csv : '{{trans("datatable.csv")}}',
                            }
                        }

            });  
    $('#extReTable').DataTable({
                    processing: true,
                serverSide: false,
                    iDisplayLength: 10,
                    retrieve: true,
                    dom: 'lfBrtip<"actions">',
					//lengthMenu: [[10,25,50,100, -1], [10,25,50,100, "All"]],
					buttons: [
						{
							extend: 'csv',
							exportOptions: {
								columns: [1,2,3,4,5,6,7,8,9,10]

							}
						},
						{
							extend: 'pdf',
							exportOptions: {
								columns: [1,2,3,4,5,6,7,8,9,10]

							}
						},
						'colvis'
					],columnDefs: [
                    {"width": "10%", "targets": 0},
                    ],
                    language:{
                        url : "//cdn.datatables.net/plug-ins/9dcbecd42ad/i18n/{{$locale_full_name}}.json",
                        buttons :{
                            colvis : '{{trans("datatable.colvis")}}',
                            pdf : '{{trans("datatable.pdf")}}',
                            csv : '{{trans("datatable.csv")}}',
                        }
                    }

         });   
        
    });
	
	 $('#vrp').click(function(){
		 debugger;
         $('#vrp').css('background','#da2d29'); 
		  $('#vrp').css('color','#fff');
		  $('#anrp').css('background','transparent'); 
		  $('#anrp').css('color','#000'); 
		  $('#anrp').removeClass('ui-tabs-active');
		  $('#anrp').removeClass('ui-state-active');
        });
		
		 $('#anrp').click(function(){
		 debugger;
         $('#anrp').css('background','#da2d29'); 
		  $('#anrp').css('color','#fff');
		  $('#vrp').css('background','transparent'); 
		  $('#vrp').css('color','#000'); 
		  $('#vrp').removeClass('ui-tabs-active');
		  $('#vrp').removeClass('ui-state-active');
        });
		
		
		$("#uf").click(function() {
			$('.unavailable_from').focus();
         });
		 $("#ut").click(function() {
			$('.unavailable_to').focus();
         });
		
       
         $('.expyearinpt').keyup(function() {
  var foo = $(this).val().split(".").join(""); // remove hyphens
  if (foo.length > 0) {
    foo = foo.match(new RegExp('.{1,2}', 'g')).join(".");
  }
  $(this).val(foo);
});

   </script>
@endsection