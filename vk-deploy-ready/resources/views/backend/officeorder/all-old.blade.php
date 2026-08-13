@inject('request', 'Illuminate\Http\Request')
@extends('backend.layouts.app')
@section('title', __('labels.backend.officeorder.title') . ' | ' . app_name())

@section('content')

    <div class="card">
        <div class="card-header">
            <h3 class="page-title float-left mb-0">Office Orders</h3>
            {{-- @can('course_create')
                <div class="float-right">
                    <a href="{{ route('admin.officeorder.create') }}" class="btn btn-success">Office Order Create</a>
                </div>
            @endcan --}}
            <div class="card-body">
                <div class="table-responsive">
                    <div class="d-block">
                    </div>
                    <table id="myTable"
                        class="table table-bordered table-striped  @can('course_delete') @if (request('show_deleted') != 1) dt-select @endif @endcan">
                        <thead>
                            <tr>
                                <th>S. No.</th>
                                <th>Training Name</th>
                                <th>Mode of Training </th>
                                <th>Hosting State</th>
                                <th>Training for</th>
                                <th>Duration</th>
                                <th>Venue Name- City,State</th>
                                <th>Office Order</th>
                                <th>Corrigendum</th>
                            </tr>
                        </thead>
                        <tbody>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @stop



    <!-- Traing upload Modal -->
    <div class="modal fade " id="officeorder_upload" tabindex="-1" role="dialog"
        aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header text-center btn-primary">
                    <h4 class="modal-title white-text w-100 font-weight-bold py-2">Office Order Upload</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="alert " id="responseMsg"></div>
                <form action="" method="POST" enctype="multipart/form-data" id="officeorderupload">
                    @csrf
                    <input type="hidden" name="training_id" id="training_id">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-12">
                                <div class="form-group ">
                                    <label class="control-label require">Office Order Upload File <span
                                            class="text-danger">(file size must be maximum 300 kb)</span></label>
                                    <input type="file" name="office_order_file" id="office_order_file"
                                        placeholder="Please select pdf file only" class="form-control-file"
                                        accept="application/pdf" required>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer justify-content-center">
                        <button type="submit" class="btn btn-primary officeoreder-submit">Submit</button>
                    </div>

                    <div class="form-group">
                        <div class="progress">
                            <div class="progress-bar progress-bar-striped progress-bar-animated bg-danger"
                                role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"
                                style="width: 0%"></div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>


    <!-- Corrigendum upload Modal -->
    <div class="modal fade " id="corrigendum_upload" tabindex="-1" role="dialog"
        aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header text-center btn-primary">
                    <h4 class="modal-title white-text w-100 font-weight-bold py-2">Corrigendum Upload</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="alert " id="cResponseMsg"></div>
                <form action="" method="POST" enctype="multipart/form-data" id="corrigendumupload">
                    @csrf
                    <input type="hidden" name="officeorder_upload_id" id="officeorder_upload_id">
                    <input type="hidden" name="officeorder_id" id="officeorder_id">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-12">
                                <!--<div class="form-group ">
                                    <label class="control-label require">Office Order No.</label>
                                    <input type="text" name="office_order_id"
                                        placeholder="Please Enter Office Order no:- Ex. 44/2023-2024"
                                        class="form-control" required>
                                </div>-->
                                <div class="form-group ">

                                    <label class="control-label require">Corrigendum Upload File <span
                                            class="text-danger">(file size must be maximum 300 kb)</span></label>
                                    <input type="file" name="file" id="file"
                                        placeholder="Please select pdf file only" class="form-control-file"
                                        accept="application/pdf" required>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer justify-content-center">
                        <button type="submit" class="btn btn-primary corrigendum-submit">Submit</button>
                    </div>

                    <div class="form-group">
                        <div class="progress">
                            <div class="progress-bar progress-bar-striped progress-bar-animated bg-danger"
                                role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"
                                style="width: 0%"></div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @push('after-scripts')
        <script>
            $(document).ready(function() {

                var i = 0;

                $('.addc').click(function() {
                    // ++i;

                    // $("#dynamicAddRemove").append('<tr><td><input type="text" name="addMoreInputFields[' + i +
                    //     '][subject]" placeholder="Enter subject" class="form-control" /></td><td><i class="<i fa-solid fa-minus remove-input-field"></i></td></tr>'
                    // );
                });


                // $('.remove').on('click', '.remove-input-field', function() {
                //     $(this).parents('tr').remove();
                // });
                var table = $('#myTable').DataTable({
                    processing: true,
                    serverSide: true,
                    ajax: "{{ route('admin.officeorder.get_training_data') }}",
                    columns: [{
                            data: 'DT_RowIndex',
                            name: 'DT_RowIndex'
                        },
                        {
                            data: 'title',
                            name: 'title'
                        },
                        {
                            data: 'mode_of_training',
                            name: 'mode_of_training'
                        },
                        {
                            data: 'statename',
                            name: 'statename'
                        },
                        {
                            data: 'training_for',
                            name: 'training_for'
                        },
                        {
                            data: 'duration',
                            name: 'duration'
                        },
                        //{data:'year', name:'year'},
                        {
                            data: 'venuname',
                            name: 'venuname'
                        },
                        {
                            data: 'officerorder',
                            name: 'officerorder'
                        },
                        {
                            data: 'corrigendum',
                            name: 'corrigendum',
                            className: 'p-0 '
                        }
                        //{data: 'action', name: 'action', orderable: false, searchable: false},
                    ]
                });


                $('#officeorder_upload').on('show.bs.modal', function(event) {
                    var filtre = $(event.relatedTarget).attr('data-trainid');
                    $("#training_id").val(filtre);
                });
                $('#officeorder_upload').on('hidden.bs.modal', function(event) {
                    $('#officeorderupload')[0].reset();
                    $('#responseMsg').hide();
                });



                /***** upload office order file  */
                $("#officeorderupload").on('submit', function(e) {
                    e.preventDefault();
                    var eventButton = $(this);
                    var files = $('#office_order_file')[0].files;
                    var formStaticData = $(this).serializeArray();
                    var data = new FormData();
                    $.each(formStaticData, function(key, input) {
                        data.append(input.name, input.value);
                    });
                    data.append('office_order_file', files[0]);
                    $.ajax({
                        url: "{{ route('admin.officeorder.upload_officeorder_file') }}",
                        data: data,
                        method: 'post',
                        dataType: 'json',
                        processData: false,
                        contentType: false,
                        beforeSend: function() {
                            var percentage = '0';
                        },
                        uploadProgress: function(event, position, total, percentComplete) {
                            var percentage = percentComplete;
                            $('.progress .progress-bar').css("width", percentage + '%', function() {
                                return $(this).attr("aria-valuenow", percentage) + "%";
                            })
                        },
                        complete: function(xhr) {

                            $('.officeoreder-submit').prop("disabled", false);
                            table.ajax.reload(null, false);
                        },
                        success: function(response) {
                            if (response.success == 1) {
                                $('#responseMsg').removeClass("alert-danger");
                                $('#responseMsg').addClass("alert-success");
                                $('#responseMsg').html(response.message);
                                $('#responseMsg').show();
                            }
                            $('#responseMsg').show();
                            $('#officeorderupload')[0].reset();
                        },


                        error: function(xhr) {
                            console.log(xhr.responseJSON.errors);
                            $('#responseMsg').removeClass("alert-success");
                            $('#responseMsg').addClass("alert-danger");
                            const responses = xhr.responseJSON.errors;
                            $.each(responses, function(i, v) {

                                $('#responseMsg').html(v);

                            });
                            $('#responseMsg').show();


                        }
                    });

                });

                $('.officeo').click(function() {
                    $('#officeorderupload')[0].reset();
                })


                /**  Corrigendum File upload **/

                $('#corrigendum_upload').on('show.bs.modal', function(event) {
                    var officeorderid = $(event.relatedTarget).attr('data-officeorderuploadid');
                    var office_order_id = $(event.relatedTarget).attr('data-officeorderid');
                    $("#officeorder_upload_id").val(officeorderid);
                    $("#officeorder_id").val(office_order_id);
                });
                $('#corrigendum_upload').on('hidden.bs.modal', function(event) {
                    $('#corrigendumupload')[0].reset();
                    $('#responseMsg').hide();
                });

                $("#corrigendumupload").on('submit', function(e) {
                    e.preventDefault();
                    var eventButton = $(this);
                    var files = $('#file')[0].files;
                    var formStaticData = $(this).serializeArray();
                    var data = new FormData();
                    $.each(formStaticData, function(key, input) {
                        data.append(input.name, input.value);
                    });
                    data.append('file', files[0]);
                    $.ajax({
                        url: "{{ route('admin.officeorder.upload_corrigendum_file') }}",
                        data: data,
                        method: 'post',
                        dataType: 'json',
                        processData: false,
                        contentType: false,
                        beforeSend: function() {
                            var percentage = '0';
                        },
                        uploadProgress: function(event, position, total, percentComplete) {
                            var percentage = percentComplete;
                            $('.progress .progress-bar').css("width", percentage + '%', function() {
                                return $(this).attr("aria-valuenow", percentage) + "%";
                            })
                        },
                        complete: function(xhr) {

                            $('.corrigendum-submit').prop("disabled", false);
                            table.ajax.reload(null, false);
                        },
                        success: function(response) {
                            if (response.success == 1) {
                                $('#cResponseMsg').removeClass("alert-danger");
                                $('#cResponseMsg').addClass("alert-success");
                                $('#cResponseMsg').html(response.message);
                                $('#cResponseMsg').show();
                            }
                            $('#responseMsg').show();
                            $('#officeorderupload')[0].reset();
                        },


                        error: function(xhr) {
                            console.log(xhr.responseJSON.errors);
                            $('#cResponseMsg').removeClass("alert-success");
                            $('#cResponseMsg').addClass("alert-danger");
                            const responses = xhr.responseJSON.errors;
                            $.each(responses, function(i, v) {

                                $('#cResponseMsg').empty().append(v);

                            });
                            $('#cResponseMsg').show();


                        }
                    });

                });

                $('.officeo').click(function() {
                    $('#corrigendumupload')[0].reset();
                })



            });
        </script>
        {{-- <script>
            var i = 0,
                c = 1;
            $(document).on('click', '.add', function() {
                ++i;

                $(".dynamicAddRemove").append('<p>' + c +
                    '. <a href="" class="btn btn-success" >Generate</a> <a class="btn btn-primary" data-toggle="modal" data-target="#corrigendum_upload" >Upload</a><a class="remove-input-field"><i class="fa fa-trash" aria-hidden="true"></i></a></p>'
                );
                c++;
            });
            $(document).on('click', '.remove-input-field', function() {
            $(this).parents('p').remove();
            });
    
        </script> --}}
    @endpush
