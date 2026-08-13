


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
            <h3 class="page-title d-inline">{{$doc_name}}</h3>
            <div class="float-right">
                <a href="{{ route('admin.study_material.index') }}"
                    class="btn btn-success" style="margin-left:5px">@lang('labels.backend.studyMaterial.view')</a>
            </div>
            @if(auth()->user()->isAdmin() || auth()->user()->is_admin == 1)
            <div class="float-right">
                <a href="{{ route('admin.study_material.upload_doc', ['id' => $document_id]) }}"
                    class="btn btn-primary mb-1">@lang('strings.backend.general.app_add_new')</a>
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
                               class="table table-bordered table-striped ">
                            <thead>
                            <tr>
                            <th>@lang('labels.general.sr_no')</th>
                                <th>Title</th>
                                <th>Title in Hindi</th>
                                <th>File</th>
                                @if(auth()->user()->isAdmin() || auth()->user()->is_admin == 1)
                                <th>Action</th>
                                @endif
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

    <!-- Edit Modal  -->
    <div class="modal fade " id="study_material_upload" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle">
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
                <form action="" method="POST" id="study_materialupdate" enctype="multipart/form-data">
                    <input type="hidden" class="studyId" name="studyId" id="studyId" value="">
                    <div class="modal-body">
                    <div class="row">
                        <div class="col-12 col-sm-12 form-group">
                            {!! Form::label('title', trans('labels.backend.studyMaterial.fields.title'), ['class' => 'control-label require']) !!}
                            <div class="form-validation-control">
                                {!! Form::text('title', old('title'), ['class' => 'form-control title', 'placeholder' => 'Enter Title', 'required' => true]) !!}
                            </div>
                        </div>

                        <div class="col-12 col-sm-12 form-group">
                            {!! Form::label('title_hindi', trans('labels.backend.studyMaterial.fields.title_hindi'), ['class' => 'control-label require']) !!}
                            <div class="form-validation-control">
                                {!! Form::text('title_hindi', old('title_hindi'), ['class' => 'form-control title_hindi', 'placeholder' => 'Enter Title Hindi', 'required' => true]) !!}
                            </div>
                        </div>

                        <div class="col-12 col-sm-12 form-group">
                            {!! Form::label('z', trans('labels.backend.studyMaterial.fields.file'), ['class' =>'control-label require ']) !!}
                            <div class="form-validation-control"
                                style="border: 1px solid #aaa;border-radius: 5px;padding: 3px;">
                                <input type="file" name="file" id="file" placeholder="Please select pdf file only" class="form-control-file file" accept="application/pdf">
                            </div>
                        </div>
                        <div class="col-12 col-sm-12 form-group">
                            <label class="control-label">Uploaded File </label>
                            <a id="myLink" style="font-size: 25px" target="_blank" data-toggle="tooltip" data-placement="top" title="View Document">
                                <img src="{{ url('/assets/img/PDF_file_icon.svg.webp') }}" width="30" height="35">
                            </a>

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
    $('#responseMsg').hide();
    $('#loader-img').hide();

    var table; // Declare table globally
   
    $(document).ready(function () {
        $('#responseMsg').hide();
        table = $('#myTable').DataTable({
            processing: true,
            serverSide: false,
            iDisplayLength: 10,
            retrieve: true,
            dom: 'lfBrtip<"actions">',
            buttons: [],
            ajax: "{{ route('admin.study_material.get_data_doc',['study'=>$document_id]) }}",
            columns: [
                {data: 'DT_RowIndex', name: 'DT_RowIndex', class: 'sr-width'},
                {data: 'sub_title', name: 'sub_title'},
                {data: 'sub_title_hindi', name: 'sub_title_hindi'},
                {data: 'view_doc', name: 'view_doc'},
                @if(auth()->user()->isAdmin() || auth()->user()->is_admin == 1)
                {data: 'action', name: 'action', class: 'action-width'}
                @endif
            ]
        });

    });

    function confirmDelete() {
        var result = confirm("Are you sure you want to delete?");
        return result;
    }


    $(document).on("click", ".edit_modal_dialog", function () {
        
        var studyId = $(this).data('id');
        $.ajax({
            url: "{{ route('admin.study_material.upload_doc_view.edit', ':studyId') }}".replace(':studyId', studyId),
            method: 'GET',
            dataType: 'json',
            success: function (response) {
                console.log(response);
                $('.studyId').val(response.id);
                $('.title').val(response.sub_title);
                $('.title_hindi').val(response.sub_title_hindi);
                var url = "{{ route('admin.study_material.materialdocView', ['materialDoc' => ':documentFile']) }}".replace(':documentFile', response.document_file || '#');
                $('#myLink').attr('href', url);

                
                $('.status').val(response.status).trigger('change');
            },
            error: function(xhr, status, error) {
               
            }
        });
    });


    // SAVE Data

    $("#study_materialupdate").on('submit', function (e) {
        e.preventDefault();
        
        var studyId = $('.studyId').val();
        var title = $('.title').val();
        var status = $('.status').val();
        var title_hindi = $('.title_hindi').val();
        var file = $('.file').prop('files')[0];
        
        var formData = new FormData();
        formData.append('studyId', studyId);
        formData.append('title', title);
        formData.append('title_hindi', title_hindi);
        formData.append('status', status);
        formData.append('file', file);
        formData.append('_token', '{{ csrf_token() }}');

        $.ajax({
            url: "{{ route('admin.study_material.upload_doc_view.update_study_material_file') }}",
            data: formData,
            method: 'POST',
            contentType: false,
            processData: false,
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
                table.ajax.reload(null, false);
                if (response.msg != '') {
                    $('#responseMsg').removeClass("alert-danger");
                    $('#responseMsg').addClass("alert-success");
                    $('#responseMsg').html(response.msg);
                    $('#responseMsg').show();
                    $("#file").val('');
                }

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

      

    $('.title').keyup(function() {
        var $th = $(this);
        var inputValue = $th.val();
        var regex = /^[a-zA-Z.,()-\s]+$/;
        if (!regex.test(inputValue)) {
            $th.val(inputValue.replace(/[^a-zA-Z.,()-\s]/g, ''));
        }
    });

    $(document).on('change', 'input[type="file"]', function() {
        var $this = $(this);
        $.each(this.files, function(key, value) {
            if (value.size > 5000000) {
                alert('"' + value.name + '" exceeds the maximum file upload size limit 500KB.');
                $this.val("");
            }
        });
    });

    </script>

@endpush