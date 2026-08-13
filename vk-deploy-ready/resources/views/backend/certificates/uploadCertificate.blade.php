@extends('backend.layouts.app')

@section('title', __('labels.backend.certificates.title').' | '.app_name())
@push('after-styles')
<style>
    .tab-content{
        border: none !important;
    }
    .nav-pills .nav-link.active, .nav-pills .show > .nav-link {
        color: #fff;
        background-color: #da2d29;
    }
    .nav-item a{
        color: #da2d29;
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
    .select2-container {
    display: inline;
}
.select2-dropdown.select2-dropdown--below{
    width: max-content;
}
</style>
@endpush
@section('content')
@if(session()->has('success_message'))
<div class="alert alert-success"  role="alert">
    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
        <span aria-hidden="true">×</span>
    </button>
    Uploaded Succesfully
    <br>
</div>
@endif
<div class="card">
    <div class="card-header">
        <ul class="nav nav-pills">
            <li class="nav-item">
              <a class="nav-link active" href="#upload" data-toggle="tab" role="tab" aria-controls="upload" aria-selected="true">
                  <h3 class="page-title d-inline">Upload @lang('labels.backend.certificates.title')</h3>
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#edit" data-toggle="tab" role="tab" aria-controls="upload" aria-selected="false">                  
                  <h3 class="page-title d-inline">Edit/Delete @lang('labels.backend.certificates.title')</h3>
              </a>
            </li>
          </ul>
    </div>
    <div class="card-body">
        <div class="tab-content" id="TabContent">
            <div class="tab-pane fade show active" id="upload" role="tabpanel" aria-labelledby="home-tab">
                <div class="row">
                    <div class="col-4">
                        <label for="z" class="control-label require">Select User by Name / Emp.Code / Email</label>
                        <div class="form-validation-control" id="d9">
                            <select class="form-control select2 js-example-placeholder-single " id="userID" required="" autocomplete="off" name="userID" tabindex="-1" aria-hidden="true">
                                <option value="" selected>Select User</option>
                                @foreach($users as $user)
                                    <option class="traDet" value="{{$user->id}}" data-empcode="{{$user->emp_code}}" data-name="{{$user->first_name}} {{$user->last_name}}" data-email="{{$user->email}}" data-state="{{$user->city}}"> {{$user->emp_code}} | {{$user->first_name}} {{$user->last_name}} | {{$user->email}} </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-auto d-flex justify-content-end align-items-end">
                        <div><button class="btn btn-success" id="addUser" type="button">Add User</button></div>
                    </div>
                </div>
                <hr>
                <form method="POST" action="{{route('admin.certificates.uploadFelicitationCertificate')}}" id="certificate_form" enctype="multipart/form-data">
                    @csrf
                    <div class = "tableSection2" style="display: none;">
                            <table class ="table table-bordered table-striped" id="usersTable2">
                                <thead>
                                    <tr>
                                        <th>Sno.</th>
                                        <th>Emp. Code</th>
                                        <th>Name</th>
                                        <th>State</th>
                                        <th>Title</th>
                                        <th>Year</th>
                                        <th>Date(optional)</th>
                                        <th>Upload Certificate</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                </tbody>
                            </table>
                    </div>
                    <button type="submit" id="loginButton" class="btn btn-primary" disabled>Upload All</button>
                </form>
            </div>
            <div class="tab-pane fade" id="edit" role="tabpanel" aria-labelledby="edit-tab">
                <div class="row">
                    <div class="col-4">
                        <label for="z" class="control-label require">Select User by Name / Emp.Code / Email</label>
                        <div class="form-validation-control" id="d10">
                            <select class="form-control select2 js-example-placeholder-single" id="userIdEdit" required="" autocomplete="off" name="userIdEdit" tabindex="-1" aria-hidden="true">
                                <option value="" selected>Select User</option>
                                @foreach($users as $user)
                                    <option class="traDet" value="{{$user->id}}" data-empcode="{{$user->emp_code}}" data-name="{{$user->first_name}} {{$user->last_name}}" data-email="{{$user->email}}" data-state="{{$user->city}}"> {{$user->emp_code}} | {{$user->first_name}} {{$user->last_name}} | {{$user->email}} </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
                <hr>
                <div class="alert alert-danger updateErrors" style="display: none;">
                    <ul></ul>
                </div>
                <div class = "tableSection3" style="display: none;">
                    <table class ="table table-bordered table-striped" id="usersTable3">
                        <thead>
                            <tr>
                                <th>Sno.</th>
                                <th>Emp. Code</th>
                                <th>Name</th>
                                <th>State</th>
                                <th>Title</th>
                                <th>Year</th>
                                <th>Date(optional)</th>
                                <th>Uploaded Certificate</th>
                                <th>Action</th>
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

@stop

@push('after-scripts')
<script>
    $(document).ready(function(){
      $('body').prepend('<div class="processing_bg" style="background-color: rgba(0, 0, 0, 0.3); height: 100%; width: 100%; position: fixed; z-index: 2000; display: flex; justify-content: center; align-items: center;"><div class="card loading" style="align-items: center;justify-content: center;display: flex;flex-direction: column;max-width: fit-content;"><div class="card-body" style="text-align: center;display: flex;flex-direction: column;justify-content: center;"><div class="loaderContainer" style="display: flex;justify-content: center;"><div class="loader" style="/*! padding-left: 10%; */"></div></div><div class="loaderText"></div></div></div></div>');
      $('.processing_bg').hide();
    });
</script>
<script>
    function processingLoader(){
        $('body').find('.loaderText').html('Uploading');
        $('.processing_bg').show();
    }
</script>
<script>
    function rowOrder(){
        var sno = 1;
        var inputAttributes = ['date','file','user'];
        var selectAttributes = ['title','year'];
        $("#usersTable2 tbody").find('.emptyRow').remove();
        if($("#usersTable2 tbody").find('tr').length == 0){
            var emptyRow = `<tr class="text-center emptyRow"><td colspan="9">Add Employees</td></tr>`;
            $("#usersTable2 tbody").append(emptyRow);
            $("#loginButton").attr('disabled',true);
        }else{
            $("#usersTable2 tbody").find('tr').each(function(){
                var user = $(this).data('id');
                $(this).find('td').first().html(sno);
                $(this).find('input').each(function(key){
                    $(this).attr('name','certificates['+sno+']['+inputAttributes[key]+']');
                });
                $(this).find('select').each(function(key){
                    console.log($(this));
                    $(this).attr('name','certificates['+sno+']['+selectAttributes[key]+']');
                });
                sno++;
            });
            $("#loginButton").attr('disabled',false);
        }
    }
</script>
<script>
/* Dynamic Form Components */
    $(document).on('change', '.custom-file-input', function() {
        /* file name to appear on select */
        if($(this).val() == ""){
            $(this).siblings(".custom-file-label").removeClass("selected").html("Choose PDF File");
        }else{
            if(Math.ceil((this.files[0].size)/1024) > 600){
                alert( "Max upload size is 600KB this file is "+Math.ceil((this.files[0].size)/1024)+" KB" );
                $(this).val("");
            }
            else{
                var fileName = $(this).val().split("\\").pop();
                if(fileName.length > 38){
                    $(this).siblings(".custom-file-label").addClass("selected").html( fileName.substring(0,35)+"... "+fileName.substring(fileName.length,fileName.length - 4) );
                }else{
                    $(this).siblings(".custom-file-label").addClass("selected").html( fileName );
                }
            }
        }
    });
    $(document).on('click', '.deleteRow', function() {
        $(this).closest('tr').remove();
        rowOrder();
    });
    $(document).on('click', '.editRow', function() {
        $(this).closest('td').each(function(){
            $(this).find('.editRow').toggle();
            $(this).find('.deleteRow2').toggle();
            $(this).find('.submitButton').toggle().attr('disabled',false).html("Submit");
        });
        $(this).closest('tr').children('td').each(function(){
            $(this).find('.uploadButton').toggle();
            $(this).find('.uploadButton').find('input').val($(this).data('initial')).trigger('change');


            $(this).find('.year').prop('disabled',function(i, v) { return !v;});
            $(this).find('.year').val($(this).data('initial'));

            $(this).find('.type').prop('disabled',function(i, v) { return !v;});
            $(this).find('.type').val($(this).data('initial'));
            
            $(this).find('.date-picker').prop('disabled',function(i, v) { return !v;});
            $(this).find('.date-picker').val($(this).data('initial'));
        });
    });
    $(document).on('change', '.year', function() {
        $(this).closest('tr').find('.date-picker').val("");
        $(this).closest('tr').find('.date-picker').datepicker('destroy');
    });
    $(document).on('focus', '.date-picker', function() {
        var minimumDate = $(this).closest('tr').find('.year').val()+'-01-01';
        var maximumDate = $(this).closest('tr').find('.year').val()+'-12-31';
        $(this).datepicker({
            dateFormat: 'yy-mm-dd',
            minDate: minimumDate,
            maxDate: maximumDate,
        });
    });
    $(document).on('keydown', '.date-picker', function() {
        return false;
    });
    $('#certificate_form').on('submit',function(){
        processingLoader();
    });
</script>
<script>
$('#addUser').off().on('click',function(){
    var userSel = $('#userID');
    $("#usersTable2 tbody").find('.emptyRow').remove();
    if(userSel.val() != ""){

        var id = userSel.val();
        var empCode = userSel.find(':selected').attr('data-empcode');
        var userName = userSel.find(':selected').attr('data-name');
        var email = userSel.find(':selected').attr('data-email');
        var state = userSel.find(':selected').attr('data-state');
        var uploadButton = `<div class="custom-file">
                                <input type="file" class="custom-file-input" name="certificates[sno][file]" id="customFile" accept=".pdf" required>
                                <label class="custom-file-label" for="customFile">Choose PDF file</label>
                            </div>
                            <input type="text" class="custom-file-input" name="certificates[sno][user]" value="`+id+`" hidden>`;
        var datePicker = `<input type="text" class="form-control date-picker" name="">`;
        var year = `<select class="form-control year" name="" required>
                        @foreach ($years as $year)
                            @if ($year->current_year == 1)
                                <option value="{{$year->year}}" selected>{{$year->year}}</option>
                            @else
                                <option value="{{$year->year}}">{{$year->year}}</option>
                            @endif
                        @endforeach
                        </select>`;
        var type = `<select class="form-control" name="" required>
                        <option value="" selected>Select Title</option>
                        @foreach ($types as $type)
                            <option value="{{$type->id}}">{{$type->title}}</option>
                        @endforeach
                        </select>`;
        var deleteButton = `<button class="btn btn-danger deleteRow"><i class="fa fa-trash" aria-hidden="true"></i></button>`;
        var tbody = '<tr data-id="'+id+'""><td></td><td class="Empcode">'+empCode+'</td><td class="UserName">'+userName+'</td><td class="State">'+state+'</td><td>'+type+'</td><td>'+year+'</td><td>'+datePicker+'</td><td>'+uploadButton+'</td><td>'+deleteButton+'</td></tr>';
        $(tbody).appendTo($("#usersTable2"));
        $('.tableSection2').show();
        rowOrder();
    }
});
</script>
<script>
$('#userIdEdit').on('change',function(){
    $('.updateErrors').hide().find('ul').html("");
    var id = $(this).val();
    var jqXhr = $.post("{{route('admin.certificates.getFelicitationCertificates')}}",{ _token:"{{csrf_token()}}",id:id});
    jqXhr.done(function(response){
        $('#usersTable3 tbody').html("");
        response = JSON.parse(response);
        var deleteButton = `<button class="btn btn-danger deleteRow2" type="button"><i class="fa fa-trash" aria-hidden="true"></i></button>`;
        var editButton = `<button class="btn btn-warning editRow mr-2" type="button"><i class="fa fa-pencil-square-o" aria-hidden="true"></i></button>`;
        var canceEditButton = `<button class="btn btn-warning editRow mr-2" type="button" style="display:none;">Back</button>`;
        var submitButton = `<button class="btn btn-success submitButton" type="button"  style="display:none;">Submit</button>`;

        var uploadButton = `<div class="custom-file uploadButton" style="display:none;">
                                <input type="file" class="custom-file-input" name="file" id="customFile" accept=".pdf" required>
                                <label class="custom-file-label" for="customFile">Choose PDF file</label>
                            </div>`;

        
        if(response.length > 0){
            Object.keys(response).forEach(element => {
            var item = response[element];

            var idInput = `<input name="id" value="`+item.id+`" hidden>`;

            var datePicker = `<input type="text" class="form-control date-picker" name="date">`;

            var year = `<select class="form-control year" name="year" required>
                        @foreach ($years as $year)
                            @if ($year->current_year == 1)
                                <option value="{{$year->year}}">{{$year->year}}</option>
                            @else
                                <option value="{{$year->year}}">{{$year->year}}</option>
                            @endif
                        @endforeach
                        </select>`;

            var type = `<select class="form-control type" name="type" required>
                            <option value="" selected>Select Title</option>
                            @foreach ($types as $type)
                                <option value="{{$type->id}}">{{$type->title}}</option>
                            @endforeach
                            </select>`;

            var row = '<tr class="row_'+item.sno+'" data-id="'+item.id+'""><td>'+item.sno+'</td><td class="Empcode">'+item.emp_code+idInput+'</td><td class="UserName">'+item.name+'</td><td class="State">'+item.state+'</td><td data-initial="'+item.type+'">'+type+'</td><td data-initial="'+item.year+'">'+year+'</td><td data-initial="'+item.date+'">'+datePicker+'</td><td data-initial="">'+item.link+uploadButton+'</td><td>'+editButton+deleteButton+canceEditButton+submitButton+'</td></tr>';
            $('#usersTable3 tbody').append(row);
            /* Select attributes */
            $('#usersTable3 tbody').find('.row_'+item.sno).children('td').each(function(){
                $(this).find('.year').val(item.year).attr('disabled',true);
                $(this).find('.type').val(item.type).attr('disabled',true);
                $(this).find('.date-picker').val(item.date).attr('disabled',true);
            });
        });
        }else{
            var emptyRow = `<tr class="text-center emptyRow"><td colspan="9">No Felicitation Certificates Awarded</td></tr>`;
            $('#usersTable3 tbody').append(emptyRow);
        }
        $('.tableSection3').show();
    });
});
</script>
<script>
    $(document).on('click','.submitButton',function(){
            $('.updateErrors').hide().find('ul').html("");
            var eventButton = $(this);
            var fileData = $(this).closest('tr').find('input[name="file"]').first().prop('files');
            var formStaticData = $(this).closest('tr').find('input[name],select[name],textarea[name]').serializeArray();

            var data = new FormData();
            data.append("_token", "{{csrf_token()}}");

            $.each(formStaticData, function (key, input) {
                data.append(input.name, input.value);
            });
            if(fileData.length > 0){
                data.append("file", fileData[0]);
            }else{
                data.append("file", "");
            }

            var spinner = `<div class="spinner-border spinner-border-sm" role="status"></div>`;

            $.ajax({
                url: "{{route('admin.certificates.updateFelicitationCertificates')}}",
                method: "POST",
                processData: false,
                contentType: false,
                data: data,
                beforeSend: function(){
                    eventButton.html(spinner);
                },
                success: function (data) {
                    var row = eventButton.closest('tr');
                    row.children('td').each(function(){
                        var val = $(this).find('input[name],select[name],textarea[name]').val();
                        if($(this).find('input').attr('type') == 'file'){
                            $(this).data('initial','');
                        }else{
                            $(this).data('initial',val);
                        }
                    });
                    eventButton.html("Updated").attr('disabled',true);
                },
                error: function (e) {
                    console.log(e);
                    if(e.status > 500){
                        alert('A Network Error Occoured, Please Refresh the Page and Try Again');
                    }else{
                        var errors = e.responseJSON.errors;
                        $.each(errors,function(key,value){
                            $.each(value,function(key2,message){
                                var listItem = `<li>`+message+`</li>`;
                                $('.updateErrors').find('ul').append(listItem);
                                $('.updateErrors').show();
                                console.log(message);
                            });
                        });
                        eventButton.html("Submit").attr('disabled',false);
                    }
                },
            });
    });
    $(document).on('click','.deleteRow2',function(){
        $('.updateErrors').hide().find('ul').html("");
        var id = $(this).closest('tr').find('input[name="id"]').val();
        var eventButton = $(this);
        var spinner = `<div class="spinner-border spinner-border-sm" role="status"></div>`;
        var html = "User: "+eventButton.closest('tr').find('.UserName').text() +"<br>Title: "+eventButton.closest('tr').find('.type :selected').text()+"<br>Year: "+eventButton.closest('tr').find('.year :selected').text();
        swal({
            title: 'Are you sure you want to delete this item?',
            showCancelButton: true,
            html: html,
            confirmButtonText: 'Yes, delete',
            cancelButtonText: 'Cancel',
            type: 'warning'
          }).then(function (result) {
              if(result.value){
                  console.log(result.value);
                $.ajax({
                    url: "{{route('admin.certificates.deleteFelicitationCertificates')}}",
                    method: "POST",
                    data: { _token:"{{csrf_token()}}",id:id },
                    beforeSend: function(){
                        eventButton.html(spinner);
                    },
                    success: function (data) {
                        eventButton.closest('tr').remove();
                    },
                    error: function (e) {
                        console.log(e);
                        if(e.status > 500){
                            alert('A Network Error Occoured, Please Refresh the Page and Try Again');
                        }else{
                            var errors = e.responseJSON.errors;
                            $.each(errors,function(key,value){
                                $.each(value,function(key2,message){
                                    var listItem = `<li>`+message+`</li>`;
                                    $('.updateErrors').find('ul').append(listItem);
                                    $('.updateErrors').show();
                                    console.log(message);
                                });
                            });
                            eventButton.html("Submit").attr('disabled',false);
                        }
                    },
                }); 
              }         
        });
   });
</script>
@endpush