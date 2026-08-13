@extends('backend.layouts.app')

@section('title', 'User Upload Certificates '.' | '.app_name())
@push('after-styles')
<style>
    textarea:disabled{
        height: 35px;
    }
    .tab-content
    {
        border: none !important;
    }
   
</style>
@endpush
@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="page-title d-inline">Upload Certificates</h3>
    </div>
    <ul class="nav nav-tabs" id="myTab" role="tablist">
        <li class="nav-item">
          <a class="nav-link active" id="nic-tab" data-toggle="tab" href="#nic" role="tab" aria-controls="nic" aria-selected="true">Nic Certificates</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" id="nonnic-tab" data-toggle="tab" href="#nonnic" role="tab" aria-controls="non" aria-selected="false">Non Nic Certificates</a>
        </li>
    </ul>
    <div class="card-body">
        <div class="tab-content" id="myTabContentNIC">
            <div class="tab-pane fade show active" id="nic" role="tabpanel" aria-labelledby="nic-tab">
                <div class="row">
                    <div class="col-auto d-flex justify-content-end align-items-end">
                        <div><button class="btn btn-success" id="addUser" type="button">Add New Certificate</button></div>
                    </div>
                </div>
                <div class="alert alert-danger mt-4 pb-0 updateErrors" style="display: none;">
                    <ul></ul>
                </div>
                <div class = "tableSection2 mt-4 table-responsive">
                    <table class ="table table-bordered table-striped" id="usersTable1">
                        <thead>
                            <tr>
                                <th>Sno.</th>
                                <th>Domain</th>
                                <th>Certificate Title</th>
                                <th>Description(optional)</th>
                                <th>Year</th>
                                <th>Date(optional)</th>
                                <th>Uploaded Certificate(Max. 600KB)</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($certificatesNic as $certificate)
                            <tr>
                                <td data-id="{{$certificate->id}}">{{$loop->index + 1}}</td>
                                <td data-initial="{{$certificate->domain}}">
                                    <select class="form-control domain" name="domain" autocomplete="off" disabled>
                                        @foreach ($categories as $category)
                                            @if ($category->id == $certificate->domain)
                                                <option value="{{$category->id}}" selected>{{$category->name}}</option>
                                            @else
                                            <option value="{{$category->id}}">{{$category->name}}</option>
                                            @endif
                                        @endforeach
                                    </select>                                
                                </td>
                                <td data-initial="{{$certificate->certificate_title}}"><input type="text" class="form-control title noDoubleSpace" value="{{$certificate->certificate_title}}" name="title" autocomplete="off" disabled></td>
                                <td data-initial="{{$certificate->description}}"><textarea  type="text" class="form-control description noDoubleSpace" name="description" style="resize: none;" autocomplete="off" disabled>{{$certificate->description}}</textarea></td>
                                <td data-initial="{{$certificate->year}}"><select class="form-control year" name="year" autocomplete="off" disabled>
                                    @foreach ($years as $year)
                                        @if ($year->year == $certificate->year)
                                            <option value="{{$year->year}}" selected>{{$year->year}}</option>
                                        @else
                                            <option value="{{$year->year}}">{{$year->year}}</option>
                                        @endif
                                    @endforeach
                                    </select>
                                </td>
                                <td data-initial="{{$certificate->date}}"><input type="text" class="form-control date-picker" value="{{$certificate->date}}" name="date" disabled /></td>
                                <td>
                                    <a href="{{route('admin.certificates.viewNicCertificate',['id' => $certificate->id])}}" target="_blank" class="btn btn-success uploadButton" type="button">View</a>
                                    <div class="custom-file uploadButton" style="display:none;">
                                        <input type="file" class="custom-file-input" name="file" id="customFile" accept=".pdf" required>
                                        <label class="custom-file-label" for="customFile">Choose PDF file</label>
                                    </div>
                                </td>
                                <td>
                                    <button data-state="false" class="btn btn-warning m-1 editRow"><i class="fa fa-pencil-square-o" aria-hidden="true"></i></button>
                                    <button class="btn btn-success m-1 updateButton" style="display:none;" data-url="{{route('admin.certificates.updateNicCertificate')}}">Update</button>
                                    <button class="btn btn-danger m-1 deleteRow2" data-url="{{route('admin.certificates.deleteNicCertificate')}}"><i class="fa fa-trash" aria-hidden="true"></i></button>
                                </td>
                            </tr>
                            @empty
                                <tr class="text-center emptyRow"><td colspan="8">Add Certificates</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div> 
            </div>
            <div class="tab-pane fade" id="nonnic" role="tabpanel" aria-labelledby="nonnic-tab">
                <div class="row">
                    <div class="col-auto d-flex justify-content-end align-items-end">
                        <div><button class="btn btn-success" id="addUserNon" type="button">Add New Certificate</button></div>
                    </div>
                </div>
                <div class="alert alert-danger mt-4 pb-0 updateErrors" style="display: none;">
                    <ul></ul>
                </div>
                <div class = "tableSection2 mt-4 table-responsive">
                    <table class ="table table-bordered table-striped" id="usersTable2">
                        <thead>
                            <tr>
                                <th>Sno.</th>
                                <th>Organization Name</th>
                                <th>Certificate Title</th>
                                <th>Description(optional)</th>
                                <th>Year</th>
                                <th>Date(optional)</th>
                                <th>Uploaded Certificate(Max. 600KB)</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($certificates as $certificate)
                            <tr>
                                <td data-id="{{$certificate->id}}">{{$loop->index + 1}}</td>
                                <td data-initial="{{$certificate->organization_name}}"><input type="text" class="form-control organization noDoubleSpace" value="{{$certificate->organization_name}}" name="organization" autocomplete="off" disabled></td>
                                <td data-initial="{{$certificate->certificate_title}}"><input type="text" class="form-control title noDoubleSpace" value="{{$certificate->certificate_title}}" name="title" autocomplete="off" disabled></td>
                                <td data-initial="{{$certificate->description}}"><textarea  type="text" class="form-control description noDoubleSpace" name="description" style="resize: none;" autocomplete="off" disabled>{{$certificate->description}}</textarea></td>
                                <td data-initial="{{$certificate->year}}"><select class="form-control year" name="year" autocomplete="off" disabled>
                                    @foreach ($years as $year)
                                        @if ($year->year == $certificate->year)
                                            <option value="{{$year->year}}" selected>{{$year->year}}</option>
                                        @else
                                            <option value="{{$year->year}}">{{$year->year}}</option>
                                        @endif
                                    @endforeach
                                    </select>
                                </td>
                                <td data-initial="{{$certificate->date}}"><input type="text" class="form-control date-picker" value="{{$certificate->date}}" name="date" disabled /></td>
                                <td>
                                    <a href="{{route('admin.certificates.viewNonNicCertificate',['id' => $certificate->id])}}" target="_blank" class="btn btn-success uploadButton" type="button">View</a>
                                    <div class="custom-file uploadButton" style="display:none;">
                                        <input type="file" class="custom-file-input" name="file" id="customFile" accept=".pdf" required>
                                        <label class="custom-file-label" for="customFile">Choose PDF file</label>
                                    </div>
                                </td>
                                <td>
                                    <button data-state="false" class="btn btn-warning m-1 editRow"><i class="fa fa-pencil-square-o" aria-hidden="true"></i></button>
                                    <button class="btn btn-success m-1 updateButton" data-url="{{route('admin.certificates.updateNonNicCertificate')}}" style="display:none;">Update</button>
                                    <button class="btn btn-danger m-1 deleteRow2" data-url="{{route('admin.certificates.deleteNonNicCertificate')}}"><i class="fa fa-trash" aria-hidden="true"></i></button>
                                </td>
                            </tr>
                            @empty
                                <tr class="text-center emptyRow"><td colspan="8">Add Certificates</td></tr>
                            @endforelse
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
    function rowOrder(table){
        var sno = 1;
        table.find('.emptyRow').remove();
        table.find('tbody tr').each(function(){
            $(this).find('td').first().html(sno);
            sno++;
        });
        if(table.find('tbody tr').length === 0){

            var emptyRow = `<tr class="text-center emptyRow"><td colspan="8">Add Certificates</td></tr>`;
            table.append(emptyRow);
        }
    }
    function resetAndToggleDisable(row){
        row.children('td').each(function(){
            if($(this).find('.uploadButton').length == 0){
                var field = $(this).find('input[name],select[name],textarea[name]');
                field.prop('disabled',function(i, v) { return !v;});
                field.val($(this).data('initial'));
            }else{
                $(this).find('.uploadButton').toggle();
                $(this).find('.uploadButton').find('input').val($(this).data('initial')).trigger('change');
            }
        });

        if(row.find('.editRow').attr('data-state') == 'false'){
            row.find('.editRow').html('<i class="fa fa-pencil-square-o" aria-hidden="true"></i>');
            row.find('.btn-danger').show();
            row.find('.updateButton').hide();
        }else{
            row.find('.editRow').html('Back');
            row.find('.btn-danger').hide();
            row.find('.updateButton').attr('disabled',false).html('Submit').show();
        }
    }
    /* Fix for Bug with Jquery UI Datepicker which forgets disabled fields upon reload */
    $('#myTabContentNIC').find('.date-picker').attr('disabled',true);
</script>
<script>
/* Dynamic Form Components */
    $(document).on('click', '.deleteRow', function() {
        var table = $(this).closest('table');
        $(this).closest('tr').remove();
        rowOrder(table);
    });
    $(document).on('click', '.editRow', function() {
        var button = $(this);
        button.attr('data-state',function(i, v) { return v == 'true' ? 'false' : 'true';});
        resetAndToggleDisable(button.closest('tr'));
    });
    /* input Restrictions */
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
    $(document).on('input', '.noDoubleSpace', function() {
        // if(this.value.length == 0 &&)
        this.value = this.value.replace(/\s\s+/g, ' ');
        this.value = this.value.replace(/^\s+/g, '');
    });
</script>
<script>
/* Add Components to Tables */
$('#addUser').off().on('click',function(){
    $("#usersTable1 tbody").find('.emptyRow').remove();

    var uploadButton = `<div class="custom-file uploadButton">
                            <input type="file" class="custom-file-input" name="file" id="customFile" accept=".pdf" autocomplete="off">
                            <label class="custom-file-label" for="customFile">Choose PDF file</label>
                        </div>`;
    var datePicker = `<input type="text" class="form-control date-picker" name="date" autocomplete="off">`;

    var year = `<select class="form-control year" name="year" required>
                    @foreach ($years as $year)
                        @if ($year->current_year == 1)
                            <option value="{{$year->year}}" selected>{{$year->year}}</option>
                        @else
                            <option value="{{$year->year}}">{{$year->year}}</option>
                        @endif
                    @endforeach
                    </select>`;
    var domain = `<select class="form-control domain" name="domain" autocomplete="off">
                        @foreach ($categories as $category)
                            <option value="{{$category->id}}">{{$category->name}}</option>
                        @endforeach
                        </select>`;

    var title = `<input type="text" class="form-control title noDoubleSpace" name="title" autocomplete="off">`;

    var description = `<textarea  type="text" class="form-control noDoubleSpace" name="description" style="resize: none;" autocomplete="off"></textarea>`;

    var deleteButton = `<button class="btn btn-danger m-1 deleteRow" data-url="{{route('admin.certificates.deleteNicCertificate')}}"><i class="fa fa-trash" aria-hidden="true"></i></button>`;

    var submitButton = `<button class="btn btn-success m-1 submitRow" data-url="{{route('admin.certificates.uploadNicCertificate')}}">Submit</button>`;

    var updateButton = `<button class="btn btn-success m-1 updateButton" style="display:none;" data-url="{{route('admin.certificates.updateNicCertificate')}}">Update</button>`;

    var editButton = `<button class="btn btn-warning editRow m-1" type="button"><i class="fa fa-pencil-square-o" aria-hidden="true"></i></button>`;

    var tbody = '<tr><td></td><td>'+domain+'</td><td>'+title+'</td><td>'+description+'</td><td>'+year+'</td><td>'+datePicker+'</td><td>'+uploadButton+'</td><td>'+submitButton+updateButton+deleteButton+'</td></tr>';

    $("#usersTable1 tbody").prepend(tbody);
    rowOrder($("#usersTable1"));
});
$('#addUserNon').off().on('click',function(){
    $("#usersTable2 tbody").find('.emptyRow').remove();

    var uploadButton = `<div class="custom-file uploadButton">
                            <input type="file" class="custom-file-input" name="file" id="customFile" accept=".pdf" autocomplete="off">
                            <label class="custom-file-label" for="customFile">Choose PDF file</label>
                        </div>`;
    var datePicker = `<input type="text" class="form-control date-picker" name="date" autocomplete="off">`;

    var year = `<select class="form-control year" name="year" required>
                    @foreach ($years as $year)
                        @if ($year->current_year == 1)
                            <option value="{{$year->year}}" selected>{{$year->year}}</option>
                        @else
                            <option value="{{$year->year}}">{{$year->year}}</option>
                        @endif
                    @endforeach
                    </select>`;
    var organization = `<input type="text" class="form-control organization noDoubleSpace" name="organization" autocomplete="off">`;

    var title = `<input type="text" class="form-control title noDoubleSpace" name="title" autocomplete="off">`;

    var description = `<textarea  type="text" class="form-control noDoubleSpace" name="description" style="resize: none;" autocomplete="off"></textarea>`;

    var deleteButton = `<button class="btn btn-danger m-1 deleteRow" data-url="{{route('admin.certificates.deleteNonNicCertificate')}}"><i class="fa fa-trash" aria-hidden="true"></i></button>`;

    var submitButton = `<button class="btn btn-success m-1 submitRow" data-url="{{route('admin.certificates.uploadNonNicCertificate')}}">Submit</button>`;

    var updateButton = `<button class="btn btn-success m-1 updateButton" style="display:none;" data-url="{{route('admin.certificates.updateNonNicCertificate')}}">Update</button>`;

    var editButton = `<button class="btn btn-warning editRow m-1" type="button"><i class="fa fa-pencil-square-o" aria-hidden="true"></i></button>`;

    var tbody = '<tr><td></td><td>'+organization+'</td><td>'+title+'</td><td>'+description+'</td><td>'+year+'</td><td>'+datePicker+'</td><td>'+uploadButton+'</td><td>'+submitButton+updateButton+deleteButton+'</td></tr>';
    $("#usersTable2 tbody").prepend(tbody);
    rowOrder($("#usersTable2"));
});
/* Submit New Certificates Button Update Script */
$(document).on('click','.submitRow',function(){

    var spinner = `<div class="spinner-border spinner-border-sm" role="status"></div>`;
    $('.updateErrors').hide().find('ul').html("");
    var eventButton = $(this);

    /* Input Processing */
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

    var url = $(this).attr('data-url');
    $.ajax({
            url: url,
            method: "POST",
            processData: false,
            contentType: false,
            data: data,
            beforeSend: function(){
                eventButton.html(spinner);
            },
            success: function (data) {
                if(data.error == true){
					alert(data.message);
					location.reload();
				}
                data = JSON.parse(data);
                var row = eventButton.closest('tr');
                row.children('td').each(function(){
                    var val = $(this).find('input[name],select[name],textarea[name]').val();
                    if($(this).find('input').attr('type') == 'file'){
                        $(this).attr('data-initial','');
                    }else{
                        $(this).attr('data-initial',val);
                    }
                });
                td = eventButton.closest('td');
                td.find('.deleteRow').removeClass('deleteRow').addClass('deleteRow2');
                td.closest('tr').find('td').first().attr('data-id',data.added)
                var viewLink = `<a href="`+data.link+`" target="_blank" class="btn btn-success uploadButton" type="button" style="display: none;">View</a>`;
                td.closest('tr').find('.uploadButton').closest('td').prepend(viewLink);
                var editButton = `<button data-state="false" class="btn btn-warning editRow m-1" type="button">Back</button>`;
                td.prepend(editButton);
                resetAndToggleDisable(td.closest('tr'));
                eventButton.remove();
            },
            error: function (e) {
                if(e.status > 500){
                    alert('A Network Error Occoured, Please Refresh the Page and Try Again');
                }else{
                    var errors = e.responseJSON.errors;
                    $.each(errors,function(key,value){
                        $.each(value,function(key2,message){
                            var listItem = `<li>`+message+`</li>`;
                            $('.updateErrors').find('ul').append(listItem);
                            $('.updateErrors').show();
                            eventButton.html("Submit");
                        });
                    });
                }
            },
        });

});
/*Update Script */
$(document).on('click','.updateButton',function(){

        var spinner = `<div class="spinner-border spinner-border-sm" role="status"></div>`;
        $('.updateErrors').hide().find('ul').html("");
        var eventButton = $(this);

        /* Input Processing */
        var fileData = $(this).closest('tr').find('input[name="file"]').first().prop('files');
        var formStaticData = $(this).closest('tr').find('input[name],select[name],textarea[name]').serializeArray();

        var data = new FormData();
        data.append("_token", "{{csrf_token()}}");
        data.append("id", $(this).closest('tr').find('td').first().attr('data-id'));
        $.each(formStaticData, function (key, input) {
            data.append(input.name, input.value);
        });
        if(fileData.length > 0){
            data.append("file", fileData[0]);
        }else{
            data.append("file", "");
        }

        var url = $(this).attr('data-url');

        $.ajax({
            url: url,
            method: "POST",
            processData: false,
            contentType: false,
            data: data,
            beforeSend: function(){
                eventButton.html(spinner);
            },
            success: function (data) {
                if(data.error == true){
					alert(data.message);
					location.reload();
				}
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
                if(e.status > 500){
                    alert('A Network Error Occoured, Please Refresh the Page and Try Again');
                }else{
                    var errors = e.responseJSON.errors;
                    $.each(errors,function(key,value){
                        $.each(value,function(key2,message){
                            var listItem = `<li>`+message+`</li>`;
                            $('.updateErrors').find('ul').append(listItem);
                            $('.updateErrors').show();
                        });
                    });
                    eventButton.html("Submit").attr('disabled',false);
                }
            },
        });
});
/* Delete Existing Record Script */
$(document).on('click','.deleteRow2',function(){
    $('.updateErrors').hide().find('ul').html("");
    var id = $(this).closest('tr').find('td').first().data('id');
    var eventButton = $(this);
    var spinner = `<div class="spinner-border spinner-border-sm" role="status"></div>`;
    var html = "Title: "+eventButton.closest('tr').find('.title').val()+"<br>Year: "+eventButton.closest('tr').find('.year :selected').text();
    var url = $(this).attr('data-url');

    swal({
        title: 'Are you sure you want to delete this Certificate?',
        showCancelButton: true,
        html: html,
        confirmButtonText: 'Yes, delete',
        cancelButtonText: 'Cancel',
        type: 'warning'
        }).then(function (result) {
            if(result.value){
            $.ajax({
                url: url,
                method: "POST",
                data: { _token:"{{csrf_token()}}",id:id },
                beforeSend: function(){
                    eventButton.html(spinner);
                },
                success: function (data) {
                    if(data.error == true){
					alert(data.message);
					location.reload();
				}
                    var table = eventButton.closest('table');
                    eventButton.closest('tr').remove();
                    rowOrder(table);
                },
                error: function (e) {
                    if(e.status > 500){
                        alert('A Network Error Occoured, Please Refresh the Page and Try Again');
                    }else{
                        var errors = e.responseJSON.errors;
                        $.each(errors,function(key,value){
                            $.each(value,function(key2,message){
                                var listItem = `<li>`+message+`</li>`;
                                $('.updateErrors').find('ul').append(listItem);
                                $('.updateErrors').show();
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