@extends('backend.layouts.app')

@section('title', __('preferences').' | '.app_name())
@push('after-styles')
<style>
.tab-content {
    border: none !important;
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
</style>
@endpush
@section('content')
@if(session()->has('success_message'))
<div class="alert alert-success" role="alert">
    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
        <span aria-hidden="true">×</span>
    </button>
    Added Succesfully
    <br>
</div>
@endif
<div class="card">
    <div class="card-header">
        <p style="font-size:22px"> Add More Preferences for interns</p>
    </div>
    <div class="card-body">
        <div class="tab-content" id="TabContent">
            <div class="tab-pane fade show active" id="upload" role="tabpanel" aria-labelledby="home-tab">
                <div class="row">
                    <div class="col-4">
                        <label for="z" class="control-label require">Select Interns</label>
                        <div class="form-validation-control" id="d9">
                            <select class="form-control select2 js-example-placeholder-single "
                                id="userID" required="" autocomplete="off" name="userID" tabindex="-1"
                                aria-hidden="true">
                                <option value="" selected>Select User</option>
                                @foreach($users as $user)
                                <option class="traDet" value="{{$user->id}}" data-empcode="{{$user->fname}}"
                                    data-name="{{$user->arn_no}}" data-email="{{$user->email}}"> {{$user->fname}} |
                                    {{$user->arn_no}} | {{$user->email}} </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-auto d-flex justify-content-end align-items-end">
                        <div><button class="btn btn-success" id="addUser" type="button">Add Selected  Interns </button></div>
                    </div>
                </div>
                <hr>
                <form method="POST" action="{{route('admin.internship.addmoreprefences')}}" id="addprefform"
                    enctype="multipart/form-data">
                    @csrf
                    <div class="tablediv" style="display: none;">
                        <table class="table table-bordered table-striped" id="usersTable2">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Arn No.</th>
                                    <th>Preference Name</th>
                                    <th>Preference State</th </tr>
                            </thead>
                            <tbody>
                            </tbody>
                        </table>
                    </div>
                    <button type="submit" id="addbtn" class="btn btn-primary" disabled>Add</button>
                </form>
            </div>

        </div>
    </div>
</div>

@stop

@push('after-scripts')

<script>
function processingLoader() {
    $('body').find('.loaderText').html('Uploading');
    $('.processing_bg').show();
}
</script>
<script>
function rowOrder() {
    $("#addbtn").attr('disabled', false);
}
</script>







<script>
$('#addUser').off().on('click', function() {
    debugger;
    var userSel = $('#userID');
    $("#usersTable2 tbody").find('.emptyRow').remove();
    if (userSel.val() != "") {
        var id = userSel.val();
    if($("#usersTable2 tbody").find('.id'+id).val()!==undefined){
    swal("Already added", "", "warning");
    return false;
}else{

        var empCode = userSel.find(':selected').attr('data-empcode');
        var userName = userSel.find(':selected').attr('data-name');
        var userid = `<input type="hidden" class="form-control id`+id+`" name="userid[]" id="user_id" value="` + id +
            `">`;
        var state = `<select class="form-control prefstate" name="Prefstate[]"  id="Prefstate` + id + `" required>
                                <option value="" selected>Select State</option>
                        </select>`;
        var prefname = `<select class="form-control prefname" name="prefname[]"  id="prefname` + id + `"  required>
                        <option value="" selected>Select Title</option>
                        @foreach ($preferences as $preferencesval)
                            <option value="{{$preferencesval->pref_id}}">{{$preferencesval->pref_name}}</option>
                        @endforeach
                        </select>`;

        var tbody = '<tr data-id="' + id + '""><td class="Empcode">' + empCode +
            '</td><td class="UserName">' + userName + '</td><td class="userid" style="display:none">' + userid +
            '</td><td class="State">' + prefname + '</td><td>' + state + '</td></tr>';
        $(tbody).appendTo($("#usersTable2"));
        $('.tablediv').show();
      
    }
    rowOrder();
}
});
</script>




<script>
$(document).on('change', '.prefname', function() {
    var arn_no = $(this).closest('tr').find('.UserName').text();
    var userid = $(this).closest('tr').attr('data-id');
    var prefid = $('#prefname' + userid).val();
    $("#Prefstate" + userid).empty();
    $.ajax({
        url: "{{route('admin.prefstateajax')}}",
        method: "GET",
        data: {
            _token: "{{csrf_token()}}",
            id: prefid,
            arn_no: arn_no
        },
        success: function(data) {
            $("#Prefstate" + userid).append(
                '<option value="">Select State</option>');

            $.each(JSON.parse(data), function(stdkey, stdValue) {

                $.each(stdValue, function(key, val) {
                    if (stdkey == "statename") {
                        $("#Prefstate" + userid).append(
                            '<option value="' + val.state_id + '">' + val
                            .state_name +
                            '</option>');

                    }
                });
            });
        }
    });
});
</script>
<script>

    //  $("#addbtn").click(function(e) {
         
    //      if ($(".prefname").val() =='') {
    //      swal("Select Preference Name", "", "warning");
    //      return false;
    //  }
    //  if ($(".prefstate").val() =='') {
    //      swal("Select Preference State", "", "warning");
    //      return false;
    //  }

         
     
    //  });

</script>
@endpush