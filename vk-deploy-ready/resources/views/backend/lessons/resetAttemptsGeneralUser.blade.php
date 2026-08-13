
@extends('backend.layouts.app')
@section('title', __('Reset Lesson').' | '.app_name())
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
</style>
@endpush
@section('content')
<div class="card">
  <div class="card-header">
    <h3>Reset Lesson Test Attempts</h3>
 
  </div>
  <div class="card-body">

    <div class="container-elements">
    <form autocomplete="off">
        <div class="row">
            <div class="column">
                <label for="z" class="control-label require">Select Track</label>
                <div class="form-validation-control" id="d6">
                    <select class="form-control select2 js-example-placeholder-single " id="tCode" required="" name="tCode" tabindex="-1" aria-hidden="true">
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
                    <select class="form-control select2 js-example-placeholder-single " id="lCode" required="" name="lCode" tabindex="-1" aria-hidden="true">
                        <option value="">Select Lesson</option>
                    </select>
                </div>
            </div>
            <div class="btn-container" style="display: flex;flex-direction: column;justify-content: center;padding-right: 15px;">
                    <button class="btn btn-success" id="addUser" style="margin-top: 1.7rem;">Add Lesson</button>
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
            <form autocomplete="off" method="POST" id="resetForm" action="{{route('admin.resetLessonAttemptsGeneralUser')}}">
                @csrf
                <table class ="table table-bordered table-striped" id="usersTable">
                    <thead>
                        <tr>
                            <th>S.no</th>
                            <th>Course Name</th>
                            <th>Lesson Name</th>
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
        <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#bulkModal" onClick="selectedUsers()">Reset Attempts</button>
    </div>

        <div class="modal fade bd-example-modal-md" id="bulkModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-md" role="document" style="max-width: 60%;margin-left: 25%;">
                <div class="modal-content">
                <div class="modal-header" style="background-color: #DA2D29;">
                    <h5 class="modal-title" id="exampleModalLongTitle" style="color: white;"> Reset Test Attempts </h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <h5>Warning: this will reset all progress from the selected Courses</h5>   
                    <br>
                    <br>
                    <table class="table table-striped table-bordered " id="selectedUsersTable">
                    <thead>
                        <tr>
                        <th>S.no</th>
                        <th>Course Name</th>
                        <th>Lesson Name</th>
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
    $('#tCode').off().on('change',function(){
        $(".doneMsg").hide();
        var tCode = $('#tCode').val();
        $('.couDet').remove();
        $('.lesDet').remove();
        if(tCode == ""){
         
        }else{
            $.ajax({
                    url: "{{route('admin.getCoursesGeneralUser')}}",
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
                    url: '{{route("admin.getLessonsGeneralUser")}}',
                    type: "POST",
                    dataType: "json",
                    data:{ cCode:cCode,_token:"{{csrf_token()}}"},
                    success:function(response) {
                        if(response != 0){
                            $(response).each(function(key,value){
                            var option = '<option value='+value.model_id+' class="lesDet">'+value.title+'</option>';
                            $(option).appendTo('#lCode');
                            });
                        }
                    }
                });
        }
    });
    $("#addUser").click(function(e){
        if($('#tCode :selected').val() == '' || $('#cCode :selected').val() == '' || $('#lCode :selected').val() == ''){
            
        }else{
            e.preventDefault()
            $(".tableSection").show();
            var sno;
            var str;
            var uname;
            var ecode;
            var email;
            var course;
            var lesson;
            var ucode;
			var statuscode = 0;
            if($("#usersTable tbody tr").length != 0){
                sno = $("#usersTable tbody tr").length;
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
            course = $('#cCode :selected').text();
            lesson = $('#lCode :selected').text();
            lessonVal = $('#lCode :selected').val();
    
            value = lessonVal;

            var checkbox = '<div class="form-check"><input class="form-check-input" name="lessons[]" type="checkbox" style="width: 20px;height: 20px;position: unset;" value=\''+value+'\' ></div>';
            var row = '<tr class="tabRow2"><td>'+sno+'</td><td class="uCourse2">'+course+'</td><td class="uLesson2">'+lesson+'</td><td>'+checkbox+'</td></tr>';

            $('#tCode').val('');
            $('#tCode').trigger('change');
            $('#cCode').val('');
            $('#cCode').trigger('change');
            $('#lCode').val('');
            $('#lCode').trigger('change');

            if($("#usersTable tbody tr").length != 0){
                $('#usersTable > tbody > tr').each(function(){
                    if($(this).find('.uCode2').text() == ecode && $(this).find('.uCourse2').text() == course && $(this).find('.uLesson2').text() == lesson){
                        alert('This Entry has already been Inserted in Table');
						statuscode = 1;
						row = "";
      
                    }
                    // else{
                    //     //$(row).appendTo('#usersTable > tbody');
					// 	statuscode = 0;
					// 	row = "";

                    // }
                });
            }if(statuscode==0){
                $(row).appendTo('#usersTable > tbody');
            }
        }
    });
</script>
<script>
function processingLoader(){
    $('.processing_bg').show();
}
</script>
<script>
function selectedUsers(){
    $("#selectedUsersTable > tbody").html("");
    $("#bulkSubBtn").attr('disabled',false);

    var course;
    var lesson;
    var sno = 1;
    var tbody = "";
    var checkStatus = 0;
  $("#usersTable > tbody > tr").each(function(){

    if($(this).find("input").is(":checked")){
        checkStatus = 1;
       
        course = $(this).find(".uCourse2").html();
        lesson = $(this).find(".uLesson2").html();
        tbody = '<tr><td>'+sno+'</td><td>'+course+'</td><td>'+lesson+'</td></tr>';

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
@endpush