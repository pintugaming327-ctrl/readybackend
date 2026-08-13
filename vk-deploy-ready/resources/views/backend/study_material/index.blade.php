@extends('backend.layouts.app')
@section('title', __('labels.backend.studyMaterial.title').' | '.app_name())
@section('content')
<style>
    .doc-width{
        width: 30%;
    }
    .action-width{
        width: 14%;
    }
    .sr-width{
        width: 30px;
    }
    div#loader-img {
        margin-left: 48%;
        margin-top: 2%;
    }
    .view-del-btn{
        width: 23%;
        padding: 3px 35px 10px 1px;
        margin-top: 7px;
    }
    .view-del-icon{
        background: white;
        border-radius: 50% 10% 20%;
        border: 1px solid white;
        padding: 0px 3px 0px 3px;
        cursor: pointer; 
        position: absolute;
        margin-left: -22px;
        margin-top: 7px;

    }
    
    a.btn-danger.view-del-icon {
        color: red !important;
        font-weight: bold;
    &:hover {
        color: white !important; 
        
    } 
}

span.select2.select2-container.select2-container--default {
    width: 100% !important;
}


</style>

    <div class="card">
        <div class="card-header">
                <h3 class="page-title d-inline">@lang('labels.backend.studyMaterial.title')</h3>
            @if(auth()->user()->isAdmin() || (auth()->user()->is_admin == 1 ) || auth()->user()->is_admin == 1 )
                <div class="float-right">
                    <a href="{{ route('admin.study_material.create') }}"
                       class="btn btn-success">@lang('strings.backend.general.app_add_new')</a>
                </div>
            @endif
        </div>
        <div class="card-body">
            <div class="row"> 
                <div class="col-12">
                    <div class="table-responsive">
                        <div class="d-block">
                            <ul class="list-inline">
                                <li class="list-inline-item">
                                    <a href="{{ route('admin.masterTrainingWithdrawType.index') }}"
                                       style="{{ request('show_deleted') == 1 ? '' : 'font-weight: 700' }}">{{trans('labels.general.all')}}</a>
                                </li>
                                |
                                <li class="list-inline-item">
                                    <a href="{{ route('admin.masterTrainingWithdrawType.index') }}?show_deleted=1"
                                       style="{{ request('show_deleted') == 1 ? 'font-weight: 700' : '' }}">{{trans('labels.general.trash')}}</a>
                                </li>
                            </ul>
                        </div>

                        <table id="myTable"
                               class="table table-bordered table-striped @if(auth()->user()->isAdmin()) @if ( request('show_deleted') != 1 ) dt-select @endif @endcan">
                            <thead>
                            <tr>
                            <th>@lang('labels.general.sr_no')</th>
                                <th>Title</th>
                                <th>Title in Hindi</th>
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

     <!-- PDF Edit Modal -->
     <div class="modal fade " id="study_material_upload" tabindex="-1" role="dialog"
        aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header text-center btn-primary">
                    <h4 class="modal-title white-text w-100 font-weight-bold py-2">Study Material Update</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                
                <div class="alert" id="responseMsg"></div>
                <div id="loader-img">
                    <img src="/assets/images/loader.gif" alt="Loading...">
                </div>

                <form action="" method="POST" id="study_materialupdate">
                    <input type="hidden" class="studyId" name="studyId" id="studyId" value="">
                    <div class="modal-body">
                    <div class="row">
                        <div class="col-12 col-lg-12 form-group">
                            {!! Form::label('z', trans('labels.backend.studyMaterial.fields.title'), ['class' => 'control-label require ']) !!}
                            <div class="form-validation-control">
                                {!! Form::text('title', old('title'), [
                                    'class' => 'form-control title',
                                    'placeholder' => trans('Enter Title'),
                                    'required',
                                ]) !!}
                            </div>
                        </div>


                        <div class="col-12 col-lg-12 form-group">
                            {!! Form::label('z', trans('labels.backend.studyMaterial.fields.title_hindi'), ['class' => 'control-label require ']) !!}
                            <div class="form-validation-control">
                                {!! Form::text('title_hindi', old('title_hindi'), [
                                    'class' => 'form-control title_hindi',
                                    'placeholder' => trans('Enter Title Hindi'),
                                    'required',
                                ]) !!}
                            </div>
                        </div>

                        <div class="col-12 col-lg-12 form-group">
                            <label class="control-label">Status</label>
                            <select class="form-control select2 status"  name="status">
                                <option value="0">Save</option>
                                <option value="1">Save & Publish</option>
                            </select>
                
                        </div>
                
                        
                        
                    </div>
                    </div>
                    <div class="modal-footer justify-content-center">
                        <button type="submit" class="btn btn-primary study_material-submit">Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection

@push('after-scripts')
    <script>


var table; // Declare table globally

$(document).ready(function () {
    $('#responseMsg').hide();
    $('#loader-img').hide();

    // $('#study_material_upload').on('show.bs.modal', function(event) {
    //     var study_id = $(event.relatedTarget).attr('data-study_id');
    //     $("#study_id").val(study_id);
    // });

    // $('#study_material_upload').on('hidden.bs.modal', function (event) {
    //     // Reset the form when the modal is hidden
    //     $("#file").val('');
    //     $('#responseMsg').html("");
    //     $('#responseMsg').removeClass("alert-success");
    //     $('#responseMsg').removeClass("alert-danger");
    //     $(".study_material-submit").prop("disabled", false);

    // });

    // DataTable initialization
    table = $('#myTable').DataTable({
        processing: true,
        serverSide: false,
        iDisplayLength: 50,  
        lengthMenu: [[50,100,500, -1], [50,100,500, "All"]],
        retrieve: true,
        dom: 'lfBrtip<"actions">',
        buttons: [],
        ajax: "{{ route('admin.study_material.get_data') }}",
        columns: [
            {data: 'DT_RowIndex', name: 'DT_RowIndex',class: 'sr-width'},
            {data: 'title', name: 'title'},
            {data: 'title_hindi', name: 'title_hindi'},
            {data: 'action', name: 'action', class: 'action-width'}
        ],
    });

    // Upload study material file
    $("#study_materialupdate").on('submit', function (e) {
                e.preventDefault();
        var studyId = $('.studyId').val();
        var title = $('.title').val();
        var status = $('.status').val();
        var title_hindi = $('.title_hindi').val();
        var data = {
                'studyId': studyId,
                'title': title,
                'title_hindi': title_hindi,
                'status': status,
                '_token': '{{csrf_token()}}'
            };
        $.ajax({
            url: "{{ route('admin.study_material.update_ajax') }}",
            data: data,
            method: 'post',
            dataType: 'json',
            beforeSend: function() {
                $('#loader-img').show();
            },
            complete: function(xhr) {
                $('#loader-img').hide();
                table.ajax.reload(null, false);
                $('.study_material-submit').prop("disabled", false);
            },

            success: function (response) {
                if (response.msg != '') {
                    $('#responseMsg').removeClass("alert-danger");
                    $('#responseMsg').addClass("alert-success");
                    $('#responseMsg').html(response.msg);
                    $('#responseMsg').show();
                    $("#file").val('');
                }

                // Reload the DataTable after successful file upload
                table.ajax.reload(null, false);

                $('#responseMsg').show();

                setTimeout(function () {
                    $('#study_material_upload').modal('hide');
                    $('#responseMsg').hide();
                    $("#file").val('');
                 }, 1000);
            },
            error: function(xhr) {
                $('#responseMsg').removeClass("alert-success");
                $('#responseMsg').addClass("alert-danger");
                const responses = xhr.responseJSON.errors;
                $.each(responses, function(i, v) {
                    $('#responseMsg').empty().append(v);
                });
                $('#responseMsg').show();
            }
        });
    });

    // Other existing code...
});

    function confirmDelete() {
        var result = confirm("Are you sure you want to delete?");
        return result;
    }
      


    $(document).on("click", ".edit_modal_dialog", function () {
        var studyId = $(this).data('id');
        $.ajax({
            url: "{{ route('admin.study_material.edit', ':studyId') }}".replace(':studyId', studyId),
            method: 'GET',
            dataType: 'json',
            success: function (response) {
                $('.studyId').val(response.id);
                $('.title').val(response.title);
                $('.title_hindi').val(response.title_hindi);
                $('.status').val(response.status).trigger('change');
            },
            error: function(xhr, status, error) {
               
            }
        });
    });



    </script>

@endpush