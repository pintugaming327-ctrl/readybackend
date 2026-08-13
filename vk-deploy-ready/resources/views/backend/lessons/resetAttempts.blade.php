@extends('backend.layouts.app')
@section('title', __('Reset User Lesson').' | '.app_name())
@push('after-styles')
<style>
.column {
	flex: 1;
	padding: 15px;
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
.card-header .nav-tabs .nav-link {
	padding: 0.75rem 0.625rem;
	color: #73818f;

}
.nav-tabs .nav-link.active {
	color: #2f353a;
	background: #fff;
	border-color: #c8ced3;
	border-bottom-color: #fff;
    border-top-style: solid;
    border-top-width: 1px;
}
.tab-content {
	margin-top: -1px;
	background: #fff;
	border: none;
}
.select2-container {
    display: inline;
}
</style>
@endpush
@section('content')
<div class="card">
  <div class="card-header">
    <!-- <h3>Reset Test Attempts</h3> -->
    <ul class="nav nav-tabs card-header-tabs" id="headingList" role="tablist">
        <li class="nav-item">
            <a class="nav-link active" href="#perCourse" role="tab" aria-controls="perCourse" aria-selected="true">Reset Attempts as per Course</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="#indi" role="tab" aria-controls="indi">Reset Individual Attempts</a>
        </li>
    </ul>
  </div>
  <div class="card-body">
  <div class="tab-content">
  <div class="tab-pane active" id="perCourse" role="tabpanel">
    <div class="container-elements">
    <form autocomplete="off">
        <div class="row">
            <div class="column">
                <label for="z" class="control-label require">Select Track</label>
                <div class="form-validation-control" id="d6">
                    <select class="form-control select2 js-example-placeholder-single" id="tCode" required="" name="tCode" tabindex="-1" aria-hidden="true">
                        <option value="">Select Track</option>
                        @foreach($tracks as $track)
                            <option class="traDet" value="{{$track->id}}">{{$track->name}} | {{$track->full_name}}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="column">
                <label for="z" class="control-label require">Select Course</label>
                <div class="form-validation-control" id="d7">
                    <select class="form-control select2 js-example-placeholder-single " id="cCode" required="" name="cCode" tabindex="-1" aria-hidden="true">
                        <option value="">Select Course</option>
                    </select>
                </div>
            </div>
            <div class="column">
                <label for="z" class="control-label require">Select Lesson</label>
                <div class="form-validation-control" id="d8">
                    <select class="form-control select2 js-example-placeholder-single" id="lCode" required="" name="lCode" tabindex="-1" aria-hidden="true">
                        <option value="">Select Lesson</option>
                    </select>
                </div>
            </div>
        </div>
    </form>
    @if(Session::has('message'))
    <div class="doneMsg">
        <div class="alert {{ Session::get('alert-class', 'alert-info') }}" role="alert">
                {{ Session::get('message') }}
        </div>
    </div>
    @endif
        <hr>
        <div class = "tableSection" style="display: none;">
            <form autocomplete="off" method="POST" id="resetForm" action="{{route('admin.resetAttemptsController')}}">
                @csrf
                <input id="lessonCodeID" type="text" name="lessonCode" value="" hidden></input>
                <table class ="table table-bordered table-striped" id="usersTable">
                    <thead>
                        <tr>
                            <th>S.no</th>
                            <th>Name</th>
                            <th>Employee Code</th>
                            <th>Reset Attempts</th>
                        </tr>
                    </thead>
                    <tbody>    
                    </tbody>
                </table>
            </form>
        </div>
        <div class="loadingSection" style="display: none;">
        </div>
        <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#bulkModal" onClick="selectedCourses()">Reset Attempts</button>
    </div>

        <div class="modal fade bd-example-modal-md" id="bulkModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-md" role="document" style="max-width: 60%;margin-left: 25%;">
                <div class="modal-content">
                <div class="modal-header" style="background-color: #DA2D29;">
                    <h5 class="modal-title" id="exampleModalLongTitle" style="color: white;"> Selected Users for Lesson: </h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <h5>Do you Wish to Proceed:-</h5>   
                    <br>
                    <br>
                    <table class="table table-striped table-bordered " id="selectedUsersTable">
                    <thead>
                        <tr>
                        <th>S.no</th>
                        <th>Name</th>
                        <th>Employee Code</th>
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                    </table>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="Submit" id="bulkSubBtn" class="btn btn-primary" form="resetForm" onClick="processingLoader()">Reset Attempts</button>
                </div>
                </div>
            </div>
        </div>

    </div>
    <div class="tab-pane" id="indi" role="tabpanel" aria-labelledby="indi-tab">

        <div class="modal fade bd-example-modal-md" id="indiModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-md" role="document" style="max-width: 60%;margin-left: 25%;">
                <div class="modal-content">
                <div class="modal-header" style="background-color: #DA2D29;">
                    <h5 class="modal-title" id="exampleModalLongTitle2" style="color: white;"> Details for Lesson Attempts Reset </h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <h5>Do you Wish to Proceed:-</h5>   
                    <br>
                    <br>
                    <table class="table table-striped table-bordered " id="selectedUsersTable2">
                    <thead>
                        <tr>
                            <th>S.no</th>
                            <th>Name</th>
                            <th>Employee Code</th>
                            <th>Email</th>
                            <th>Course</th>
                            <th>Lesson</th>
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                    </table>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="Submit" id="bulkSubBtn2" class="btn btn-primary" form="resetForm2" onClick="processingLoader()">Reset Attempts</button>
                </div>
                </div>
            </div>
        </div>


        <form autocomplete="off">
            <div class="row">
                <div class="column">
                    <label for="z" class="control-label require">Select User by Name / Emp.Code / Email</label>
                    <div class="form-validation-control" id="d9">
                        <select class="form-control select2 js-example-placeholder-single" id="userID" required="" name="userID" tabindex="-1" aria-hidden="true">
                            <option value="">Select User</option>
                            @foreach($users as $user)
                                <option class="traDet" value="{{$user->id}}"> {{$user->emp_code}} | {{$user->first_name}} {{$user->last_name}} | {{$user->email}} </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="column">
                    <label for="z" class="control-label require">Select Course</label>
                    <div class="form-validation-control" id="d10">
                        <select class="form-control select2 js-example-placeholder-single " id="cCode2" required="" name="cCode" tabindex="-1" aria-hidden="true">
                            <option value="">Select Course</option>
                        </select>
                    </div>
                </div>
                <div class="column">
                    <label for="z" class="control-label require">Select Lesson</label>
                    <div class="form-validation-control" id="d11">
                        <select class="form-control select2 js-example-placeholder-single " id="lCode2" required="" name="lCode" tabindex="-1" aria-hidden="true">
                            <option value="">Select Lesson</option>
                        </select>
                    </div>
                </div>
                <div class="btn-container" style="display: flex;flex-direction: column;justify-content: center;">
                    <button class="btn btn-success" id="addUser" style="margin-top: 1.7rem;">Add User</button>
                </div>
            </div>
        </form>
        @if(Session::has('message'))
        <div class="doneMsg2">
            <div class="alert {{ Session::get('alert-class', 'alert-info') }}" role="alert">
                    {{ Session::get('message') }}
            </div>
        </div>
        @endif
        <hr>
        <div class = "tableSection2" style="display: none;">
            <form autocomplete="off" method="POST" id="resetForm2" action="{{route('admin.resetLessonAttemptsUser')}}">
                @csrf
                <table class ="table table-bordered table-striped" id="usersTable2">
                    <thead>
                        <tr>
                            <th>S.no</th>
                            <th>Name</th>
                            <th>Employee Code</th>
                            <th>Email</th>
                            <th>Course</th>
                            <th>Lesson</th>
                            <th>Reset Attempts</th>
                        </tr>
                    </thead>
                    <tbody>    
                    </tbody>
                </table>
            </form>
        </div>
        <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#indiModal" onClick="selectedUsers()">Reset Attempts</button>


    </div>
    </div>
    </div>
</div>
@stop
@push('after-scripts')
<script>
$(document).ready(function(){
  $('.loadingSection').append('<div class="processing_table" style="justify-content: center;display: flex;"><div class="loader"></div></div>');
  $('body').prepend('<div class="processing_bg" style="background-color: #0000004d;height: 100%;width: 100%;position: fixed;z-index: 2000;display: flex;justify-content: center;align-items: center;"><div class="card loading" style="align-items: center;justify-content: center;display: flex;flex-direction: column;max-width: min-content;"><div class="card-body" style="text-align: center;"><div class="loader"></div>Processing ...</div></div></div>');
  $('.processing_bg').hide();
});
</script>
<script>
$('#headingList a').on('click', function (e) {
  e.preventDefault()
  $(this).tab('show')
})
</script>
<script>
function processingLoader(){
    $('.processing_bg').show();
}
</script>
<script>
function selectedCourses(){
    $("#selectedUsersTable > tbody").html("");
    $("#bulkSubBtn").attr('disabled',false);

    var userName;
    var empCode;
    var sno = 1;
    var tbody = "";
    var checkStatus = 0;
  $("#usersTable > tbody > tr").each(function(){

    if($(this).find("input").attr("data-chk")){
        checkStatus = 1;
        userName = $(this).find(".uName").html();
        empCode = $(this).find(".uCode").html();
        tbody = '<tr><td>'+sno+'</td><td>'+userName+'</td><td>'+empCode+'</td></tr>';

        $(tbody).appendTo($("#selectedUsersTable"));
        sno++;
    }   
  });
  if(checkStatus == 0){
        $("#selectedUsersTable > tbody").html("");
        tbody = '<tr><td colspan="3" style="text-align: center;"> No Users Selected</td></tr>';
        $(tbody).appendTo($("#selectedUsersTable"));
        $("#bulkSubBtn").attr('disabled',true);
    }
}
</script>
<script>
    $('#tCode').off().on('change',function(){
        $(".doneMsg").hide();
        $(".doneMsg2").hide();
        var tCode = $('#tCode').val();
        $('.couDet').remove();
        $('.lesDet').remove();
        if(tCode == ""){
         
        }else{
            $.ajax({
                    url: 'getCourses',
                    type: "POST",
                    dataType: "json",
                    data:{ tCode:tCode,_token:"{{csrf_token()}}"},
                    success:function(response) {
                        if(response != 0){
                            $(response).each(function(key,value){
                            var option = '<option value='+value.id+' class="couDet">'+value.title+'</option>';
                            $(option).appendTo('#cCode');
                            });
                        }
                    }
                });
        }
    });
    $('#cCode').off().on('change',function(){
        var cCode = $('#cCode').val();
        $('.lesDet').remove();
        if(cCode == ""){
        
        }else{
            $.ajax({
                    url: 'getLessons',
                    type: "POST",
                    dataType: "json",
                    data:{ cCode:cCode,_token:"{{csrf_token()}}"},
                    success:function(response) {
                        if(response != 0){
                            $(response).each(function(key,value){
                            var option = '<option value='+value.id+' class="lesDet">'+value.title+'</option>';
                            $(option).appendTo('#lCode');
                            });
                        }
                    }
                });
        }
    });
    $('#lCode').off().on('change',function(){
        var sno = 1;
        var lCode = $('#lCode').val();
        $('#lessonCodeID').attr('value',lCode);
        $('.tabRow').remove();
        var modalTitle =  'Reset Attempts fo Lesson: '+$('#lCode :selected').html();
        $('#exampleModalLongTitle').html(modalTitle);
        if(lCode == ""){
            $('.tableSection').hide();
            $('.loadingSection').hide();
        }else{
            $.ajax({
                    url: "{{route('admin.getResetUsers')}}",
                    type: "POST",
                    dataType: "json",
                    data:{ lCode:lCode,_token:"{{csrf_token()}}"},
                    beforeSend: function(){
                        $('.loadingSection').show();
                    },
                    complete:function(response) {
                        if(response.status == 200){
                            $('.loadingSection').hide();
                            $('.tableSection').show();
                            if(response.responseJSON.length == 0){
                                var row = '<tr class="tabRow" style="text-align: center;"><td colspan="4">No Users under the Passing Marks </td></tr>';
                                $(row).appendTo('#usersTable > tbody');
                            }else{
                            $(response.responseJSON).each(function(key,value){
                                var checkbox = '<div class="form-check"><input class="form-check-input userCheckBox" name="userList[]" type="checkbox" style="width: 20px;height: 20px;position: unset;" value="'+value.emp_code+'" ></div>'
                                var row = '<tr class="tabRow"><td>'+sno+'</td><td class="uName">'+value.first_name+' '+value.last_name+'</td><td class="uCode">'+value.emp_code+'</td><td>'+checkbox+'</td></tr>';
                                $(row).appendTo('#usersTable > tbody');
                                sno++;
                            });}
                        }else{
                            $('.loadingSection').hide();
                            $('.tableSection').show();
                            var row = '<tr class="tabRow" style="text-align: center;"><td colspan="4">An Error Occoured while Fetching Data <br style="margin-bottom: 5px;"><button id="retryBtn" class="btn btn-primary" onClick="retryRequest()">Try Again</button></td></tr>';
                            $(row).appendTo('#usersTable > tbody');

                        }
                        $(".userCheckBox").click(function(){
                        if($(this).is(':checked')){
                            $(this).attr("data-chk",true);
                        }else{
                            $(this).removeAttr("data-chk");
                        }
                        });
                    }
                });
        }
    });
    function retryRequest() {
        var sno = 1;
        var lCode = $('#lCode').val();
        $('.tabRow').remove();
        var modalTitle =  'Reset Attempts fo Lesson: '+$('#lCode :selected').html();
        $('#exampleModalLongTitle').html(modalTitle);
        if(lCode == ""){
            $('.tableSection').hide();
            $('.loadingSection').hide();
        }else{
            $.ajax({
                    url: "{{route('admin.getResetUsers')}}",
                    type: "POST",
                    dataType: "json",
                    data:{ lCode:lCode,_token:"{{csrf_token()}}"},
                    beforeSend: function(){
                        $('.loadingSection').show();
                    },
                    complete:function(response) {
                        if(response.status == 200){
                            $('.loadingSection').hide();
                            $('.tableSection').show();
                            if(response.responseJSON.length == 0){
                                var row = '<tr class="tabRow" style="text-align: center;"><td colspan="4">No Users under the Passing Marks </td></tr>';
                                $(row).appendTo('#usersTable > tbody');
                            }else{
                            $(response.responseJSON).each(function(key,value){
                                var checkbox = '<div class="form-check"><input class="form-check-input userCheckBox" name="userList[]" type="checkbox" style="width: 20px;height: 20px;position: unset;" value="'+value.emp_code+'" ></div>'
                                var row = '<tr class="tabRow"><td>'+sno+'</td><td class="uName">'+value.first_name+' '+value.last_name+'</td><td class="uCode">'+value.emp_code+'</td><td>'+checkbox+'</td></tr>';
                                $(row).appendTo('#usersTable > tbody');
                                sno++;
                            });}
                        }else{
                            $('.loadingSection').hide();
                            $('.tableSection').show();
                            var row = '<tr class="tabRow" style="text-align: center;"><td colspan="4">An Error Occoured while Fetching Data <br style="margin-bottom: 5px;"><button id="retryBtn" class="btn btn-primary" onClick="retryRequest()">Try Again</button></td></tr>';
                            $(row).appendTo('#usersTable > tbody');

                        }
                        $(".userCheckBox").click(function(){
                        if($(this).is(':checked')){
                            $(this).attr("data-chk",true);
                        }else{
                            $(this).removeAttr("data-chk");
                        }
                        });
                    }
                });
        }
        
    }
</script>
<script>
$("#addUser").click(function(e){
    if($('#lCode2 :selected').val() == '' || $('#cCode2 :selected').val() == '' || $('#userID :selected').val() == ''){
        
    }else{
        e.preventDefault()
        $(".tableSection2").show();
        var sno;
        var str;
        var uname;
        var ecode;
        var email;
        var course;
        var lesson;
        var ucode;
        var check = 0;
        if($("#usersTable2 tbody tr").length != 0){
            sno = $("#usersTable2 tbody tr").length;
            sno = sno+1;
        }else{
            sno = 1;
        }
        str = $('#userID :selected').text();
        const strArr = str.split('|');
        ucode = $('#userID :selected').val();
        ecode = strArr[0];
        uname = strArr[1];
        email = strArr[2];
        course = $('#cCode2 :selected').text();
        lesson = $('#lCode2 :selected').text();
        lessonVal = $('#lCode2 :selected').val();
   
        value = {'user':ucode,'lesson':lessonVal};
        value = JSON.stringify(value);

        var checkbox = '<div class="form-check"><input class="form-check-input userCheckBox" name="userList[]" type="checkbox" style="width: 20px;height: 20px;position: unset;" value=\''+value+'\' ></div>';
        var row = '<tr class="tabRow2"><td>'+sno+'</td><td class="uName2">'+uname+'</td><td class="uCode2">'+ecode+'</td><td class="uMail2">'+email+'</td><td class="uCourse2">'+course+'</td><td class="uLesson2">'+lesson+'</td><td>'+checkbox+'</td></tr>';


        $('#userID').val('');
        $('#userID').trigger('change');
        $('#cCode2').val('');
        $('#cCode2').trigger('change');
        $('#lCode2').val('');
        $('#lCode2').trigger('change');

        if($("#usersTable2 tbody tr").length != 0){
            $('#usersTable2 > tbody > tr').each(function(){
                console.log(check);
                if($(this).find('.uCode2').text() == ecode && $(this).find('.uCourse2').text() == course && $(this).find('.uLesson2').text() == lesson){
                    check = 1;
                }
            });
            if(check == 1){
                alert('This Entry has already been Inserted in Table');

            }else{
                $(row).appendTo('#usersTable2 > tbody');
                }
        }else{
            $(row).appendTo('#usersTable2 > tbody');
        }
    }
});
$('#userID').off().on('change',function(){
        $(".doneMsg").hide();
        $(".doneMsg2").hide();
        var userID = $('#userID').val();
        $('.couDet2').remove();
        $('.lesDet2').remove();
        if(userID == ""){
  
        }else{
            $.ajax({
                    url: 'getCoursesByUsers',
                    type: "POST",
                    dataType: "json",
                    data:{ userID:userID,_token:"{{csrf_token()}}"},
                    success:function(response) {
                        if(response != 0){
                            $(response).each(function(key,value){
                            var option = '<option value='+value.id+' class="couDet2">'+value.title+'</option>';
                            $(option).appendTo('#cCode2');
                            });
                        }
                    }
                });
        }
});
$('#cCode2').off().on('change',function(){
        var cCode = $('#cCode2').val();
        var userID = $('#userID').val();
        $('.lesDet2').remove();
        if(cCode == ""){
         
        }else{
            $.ajax({
                    url: 'getLessonsByUsers',
                    type: "POST",
                    dataType: "json",
                    data:{ userID:userID,cCode:cCode,_token:"{{csrf_token()}}"},
                    success:function(response) {
                        if(response != 0){
                            $(response).each(function(key,value){
                            var option = '<option value='+value.model_id+' class="lesDet2">'+value.title+'</option>';
                            $(option).appendTo('#lCode2');
                            });
                        }
                    }
                });
        }
});
</script>
<script>
function selectedUsers(){
    $("#selectedUsersTable2 > tbody").html("");
    $("#bulkSubBtn2").attr('disabled',false);

    var userName;
    var empCode;
    var email;
    var course;
    var lesson;
    var sno = 1;
    var tbody = "";
    var checkStatus = 0;
  $("#usersTable2 > tbody > tr").each(function(){

    if($(this).find("input").is(":checked")){
        checkStatus = 1;
        userName = $(this).find(".uName2").html();
        empCode = $(this).find(".uCode2").html();
        email = $(this).find(".uMail2").html();
        course = $(this).find(".uCourse2").html();
        lesson = $(this).find(".uLesson2").html();
        tbody = '<tr><td>'+sno+'</td><td>'+userName+'</td><td>'+empCode+'</td><td>'+email+'</td><td>'+course+'</td><td>'+lesson+'</td></tr>';

        $(tbody).appendTo($("#selectedUsersTable2"));
        sno++;
    }   
  });
  if(checkStatus == 0){
        $("#selectedUsersTable > tbody").html("");
        tbody = '<tr><td colspan="6" style="text-align: center;"> No Users Selected</td></tr>';
        $(tbody).appendTo($("#selectedUsersTable2"));
        $("#bulkSubBtn2").attr('disabled',true);
    }
}
</script>
@endpush