@extends('backend.internship.internship-dashboard')
@section('content')
@if (count($errors) > 0){

<div id="controlererror" style="margin-top:200px;display:none;">  
@foreach($errors->all() as $error)
{{$error}}<br/>
@endforeach 
</div>

@endif
<div class="container-fluid vh-100" id="grad1" style="margin-top:calc(var(--header-height))">
    <div class="row justify-content-center mt-0">
        <div class="col-11 col-sm-6 col-md-12 col-lg-12 text-center p-0 mt-3 mb-2 maindiv">
            <div class="card px-0 pt-4 pb-0 mt-3 mb-3">
                <h2 style="text-align:center">
                    <strong class="fs-4">Application for Digital India Internship (Summer 2022)</strong>                
                </h2>
                <p>Fill all form field to go to next step</p>
                <div class="row">
                    <div class="col-md-12 mx-0">
                        <form id="msform" method="POST" action="{{ route('alldetailsstep3') }}" enctype="multipart/form-data">
                            @csrf
                       
                             <div class="container">
                                     <?php
                                    $academic = DB::table('internship_academic_details')->where('user_id',auth('internship_users')->user()->id)->get()->count();

                                    $preferences=DB::table('internship_prferences')->where('internship_u_id',auth('internship_users')->user()->id)->get()->count();
                                   
                                    ?>
                         
                            </div>
                            <div class="container mt-2 d-flex justify-content-between flex-nowrap form-step-buttons">
                                <a href="{{ route('internship.dashboard') }}" class="d-inline flex-grow-1" style="padding-left: 13%;">
                                        <button class="btn btn-primary btn-floating float-start" type="button">
                                            1
                                        </button>
                                    <hr class="px-2">
                                </a>
                                <a <?php if($academic>=1){ ?>href="{{  route('internship.step2') }}" <?php }else{ ?> href=""<?php } ?> class="d-inline-flex justify-content-center flex-grow-1">
                                    <hr class="px-2 flex-grow-1">
                                    <button class="btn btn-primary btn-floating float-start" type="button">
                                        2
                                    </button>    
                                    <hr class="px-2 flex-grow-1">
                                </a>
                                <a <?php if($preferences>=1){ ?>href="{{  route('internship.step3') }}" <?php }else{ ?> href=""<?php } ?> class="d-inline-flex justify-content-center flex-grow-1">
                                    <hr class="px-2 flex-grow-1">
                                    <button class="btn btn-primary btn-floating float-start" type="button">
                                        3
                                    </button>
                                    <hr class="px-2 flex-grow-1 text-muted">
                                </a>
                                <a <?php if($preferences>=1 && $academic>=1 && auth('internship_users')->user()->state_id !=0  ){ ?>href="{{  route('internship.step4') }}" <?php }else{ ?> href=""<?php } ?> class="d-inline-flex flex-grow-1" style="padding-right: 15%;">
                                    <hr class="px-2 flex-grow-1 text-muted">
                                    <button class="btn btn-outline-primary btn-floating float-start" type="button">
                                        4
                                    </button>
                                </a>
                            </div>
                            <div class="container mt-2 d-flex justify-content-between flex-nowrap">
                                <div class="d-inline-flex justify-content-center flex-grow-1">
                                    <label class="text-muted" style="padding-left: 4vw;">Personal Details</label>
                                </div>
                                <div class="d-inline-flex justify-content-center flex-grow-1">
                                    <label class="text-muted" style="padding-left: 3vw;">Academic Details</label>
                                </div>
                                <div class="d-inline-flex justify-content-center flex-grow-1">
                                    <label class="text-dark" style="padding-right: 3vw;">Project Preferences</label>

                                </div>
                                <div class="d-inline-flex justify-content-center flex-grow-1">
                                    <label class="text-muted" style="padding-right: 5vw;">Self Declaration</label>
                                </div>
                            </div>
                
  <br/>
                         
                            
             <fieldset>
             <div class="form-card">
             <div class="card">
             <div class="card-header">
 
             <h2 class="fs-title">Project Preferences</h2> 
            
        </div>
        <?php
        $userid= auth('internship_users')->user()->id;
       
        $academydetails = DB::table('internship_prferences')->select('preference_head_id','pref_state_id')->where('internship_u_id',$userid)->get()->toArray();
        if(!empty($academydetails)){ 
            if(count($academydetails)>1){
      $p1=$academydetails[0]->preference_head_id;
      $p2=$academydetails[1]->preference_head_id;
      $s1=$academydetails[0]->pref_state_id;
      $s2=$academydetails[1]->pref_state_id;
            }else{
                $p1=$academydetails[0]->preference_head_id;
                $p2=0;
                $s1=0;
                $s2=0;
            }
        }else{
            $p1=0;
            $p2=0;
            $s1=0;
            $s2=0;
        }
    
        ?>
        <div class="card-body">
                      

               
  

<?php     $internshippreferencesname = DB::table('internship_pref_details')->select('pref_id', 'pref_name')->get();
         
         $prefstate = DB::table('internship_pref_state')->select('state_id', 'state_name')->where('pref_id',$p1)->orderBy('state_name','ASC')->get();
        
      ?>
<div id="dynamic_field">

<div class="row">
<p style="font-weight:bold">You can give two preferences at maximum.</p> 
</div>
<br/>
<div class="row">
<input type="hidden" id="userid"  name="userid" value="{{base64_encode(auth('internship_users')->user()->id)}}"  />
<div class="col-12 col-lg-4 form-group">
    <div id="" class="text-start mb-1">Project Preferences Name <span class="text-danger">*</span></div>
    <select id="prefname" name="prefname[]" class="form-control inpt txt_box" placeholder="*" value="">

        <option value="" style="border-botom:1px solid red">Please
            Select</option>
        @foreach($internshippreferencesname as $prefdata)

        <option style="" value="{{$prefdata->pref_id}}" {{ $prefdata->pref_id== $p1 ? 'selected' : '' }}>
            {{$prefdata->pref_name}}</option>

        @endforeach

    </select>
</div>


    <div class="col-12 col-lg-4 form-group">
    <div id="" class="text-start mb-1">Project Preferences State <span
            class="text-danger">*</span></div>
    <select id="prefstate" name="prefstate[]" class="form-control inpt
txt_box" placeholder="*" value="">
       
                                                         @if(!empty($prefstate)){
                                                        @foreach($prefstate as $prefstatedata)

                                                        <option style="" value="{{$prefstatedata->state_id}}"
                                                        {{ $prefstatedata->state_id== $s1 ? 'selected' : '' }}>
                                                            {{$prefstatedata->state_name}}</option>

                                                        @endforeach
                                                        }else{
                                                            <option style="" value="">
                                                        Please Select</option>
                                                        }
                                                        @endif
      
    </select>
</div>

<div class="col-12 col-lg-4 form-group">
<div id="" class=""> <span
            style="color:#fff !important">*</span></div>
<button type="button" name="add" id="add" class="btn btn-success">Add More</button>
</div>
</div>
</div>
                


                                </div>
                                </div>
                                <br/>
                               
                              
                                <div class="row mt-4">

<div class="col-md-6 text-left">
    <a href="{{ route('internship.step2') }}" class="btn btn-danger pull-right">Previous</a>
</div>
<div class="col-md-6 text-right">
    <button type="submit" class="btn btn-primary"  id="step3">Save & Continue</button>
</div>
</div>                
             </fieldset>                           
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('custom-scripts')
<script type="text/javascript">

    $(document).ready(function(){      
      var i=1;  
      $('#add').click(function(){  
          if(i==2){
            swal("You can apply maximum two.", "", "warning");
                   return false;
          }

           i++;  
           $('#dynamic_field').append("<div class='row mt-4' id='dynamicfldid'><div class='col-12 col-lg-4 form-group'><div id='' class='text-start mb-1'>Project Preferences Name <span class='text-danger'>*</span></div><select id='prefname"+i+"'name='prefname[]' class='form-control inpt'  value=''><option value='' style='border-botom:1px solid red'>Please Select</option>@foreach($internshippreferencesname as $prefdata)<option style='' value='{{$prefdata->pref_id}}'> {{$prefdata->pref_name}}</option>@endforeach</select></div><div class='col-12 col-lg-4 form-group'><div id='districtdiv' class='districtdiv text-start mb-1'>Project Preferences State <span class='text-danger'>*</span></div><select id='prefstate"+i+"' name='prefstate[]' class='form-control inpt txt_box' value=''><option value='' selected>Please  Select</option> </select></div><div class='col-12 col-lg-4 form-group'><div id='districtdiv' class='districtdiv'> <span style='color:#fff !important'>*</span></div><button type='button' name='remove' id="+i+" class='btn btn-danger btn_remove'>X</button></div></div>");

           

           $(document).on('click', '.btn_remove', function(){  
        $('#dynamicfldid').remove(); 
        i=1; 
            });  
           
           
           $('#prefname2').on('change', function() {
        $("#prefstate2").empty();
        debugger;
        var prefname=$('#prefname').val();
        var prefstate=$('#prefstate').val();

        prefidID1 = $(this).val();
        if(prefidID1!='')
		{
		prefidID = btoa($(this).val());
        $.ajax({

            url: 'prefencesstate/' + prefidID,
            type: "GET",
            dataType: "json",
            success: function(data) {
                $('select[id="prefstate2"]').append(
                                '<option value="">Select State</option>');
                $.each(data, function(stdkey, stdValue) {
                    $.each(stdValue, function(key, val) {
                        if (stdkey == "prefstate") {
                            $('select[id="prefstate2"]').append(
                                '<option value="' + val.state_id +'">' + val.state_name +
                                '</option>');

                        }

                    });
                });

                if(prefname==prefidID1){
                    $("#prefstate2 option[value="+prefstate+"]").remove();
                }

            }
        });
		}else{
		$('select[id="prefstate2"]').append(
                                '<option value="">Select State</option>');	
		}
    });

        });  


    

    });  

</script>



<script type="text/javascript">
$(document).ready(function() {
    $('#prefname').on('change', function() {
        $("#prefstate").empty();
        $('select[id="prefname2"]').val('');
        $('select[id="prefstate2"]').val('');

    
      
        prefidID = $(this).val();
		if(prefidID!='')
		{
		prefidID = btoa($(this).val());
        $.ajax({

            url: 'prefencesstate/' + prefidID,
            type: "GET",
            dataType: "json",
            success: function(data) {
                $('select[id="prefstate"]').append(
                                '<option value="">Select State</option>');
                $.each(data, function(stdkey, stdValue) {
                    $.each(stdValue, function(key, val) {
                        if (stdkey == "prefstate") {
                            $('select[id="prefstate"]').append(
                                '<option value="' + val.state_id +'">' + val.state_name +
                                '</option>');

                        }

                    });
                });

            }
        });
		}else{
			$('select[id="prefstate"]').append(
                                '<option value="">Select State</option>');
		}
    });

    


});

</script>





<script>
$(document).ready(function() {
    debugger;
        $("#step3").click(function(e) {
         
            if ($("#prefname").val() =='') {
            swal("Select Preference Name", "", "warning");
            return false;
        }
        if ($("#prefstate").val() =='') {
            swal("Select Preference State", "", "warning");
            return false;
        }

            
        
        });
    });
</script>
<script type="text/javascript">
    function checkboxmax(){
        debugger;
        var a=document.getElementsByName('scales[]');
var newvar=0;
var count;
for(count=0;count <a.length;count++){
    if(a[count].checked==true){
        newvar=newvar + 1;
    }
}
if(newvar>2){
    swal("Sorry!", "Pelese select only Two.", "error");
  return false;
}
    }




    var has_error={{$errors->count() > 0 ? 'true' : 'false'}}
if(has_error){
    swal({
title:'Errors',
type:'error',
html:$("#controlererror").html(),
showClosebutton:true,

})
}

</script>
<script type="text/javascript">

    $(document).ready(function(){    
        debugger;  
      var i=1;  
      var js_variable = <?php echo json_encode($p2); ?>;
      if(js_variable!=0){
        $('#add').css("display","none");
           i++; 
            
           $('#dynamic_field').append("<div class='row mt-4' id='dynamicfldid'><div class='col-12 col-lg-4 form-group'><div id='' class='text-start mb-1'>Project Preferences Name <span class='text-danger'>*</span></div><select id='prefname"+i+"'name='prefname[]' class='form-control inpt'  value=''><option value='' style='border-botom:1px solid red'>Please Select</option>@foreach($internshippreferencesname as $prefdata)<option style='' value='{{$prefdata->pref_id}}' {{ $prefdata->pref_id== $p2 ? 'selected' : '' }}> {{$prefdata->pref_name}}</option>@endforeach</select></div><div class='col-12 col-lg-4 form-group'><div id='districtdiv' class='districtdiv text-start mb-1'>Project Preferences State <span class='text-danger'>*</span></div><select id='prefstate"+i+"' name='prefstate[]' class='form-control inpt txt_box' value=''><option value='' selected>Please  Select</option>@foreach($prefstate as $prefstatedata)<option style='' value='{{$prefstatedata->state_id}}' {{ $prefstatedata->state_id== $s2 ? 'selected' : '' }}> {{$prefstatedata->state_name}}</option>@endforeach </select></div><div class='col-12 col-lg-4 form-group'></div>");

           $(document).on('click', '.btn_remove', function(){  
        $('#dynamicfldid').remove(); 
        i=1; 
         });  
           
           $('#prefname2').on('change', function() {
        $("#prefstate2").empty();
        debugger;
        var prefname=$('#prefname').val();
        var prefstate=$('#prefstate').val();

        prefidID = $(this).val();
        if(prefidID!='')
		{
		prefidID = btoa($(this).val());
        $.ajax({

            url: 'prefencesstate/' + prefidID,
            type: "GET",
            dataType: "json",
            success: function(data) {
                $('select[id="prefstate2"]').append(
                                '<option value="">Select State</option>');
                $.each(data, function(stdkey, stdValue) {
                    $.each(stdValue, function(key, val) {
                        if (stdkey == "prefstate") {
                            $('select[id="prefstate2"]').append(
                                '<option value="' + val.state_id +'">' + val.state_name +
                                '</option>');

                        }

                    });
                });

                if(prefname==atob(prefidID)){
                    $("#prefstate2 option[value="+prefstate+"]").remove();
                }

            }
        });
		}else{
		$('select[id="prefstate2"]').append(
                                '<option value="">Select State</option>');	
		}
    });
      }
        });  


</script>



@endpush
