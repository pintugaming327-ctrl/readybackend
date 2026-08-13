@extends('backend.layouts.app')
@section('title', __('labels.backend.officeorder.title') . ' | ' . app_name())
@push('after-styles')
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/plugins/YearPicker/yearpicker.css') }}" />
    <link rel="stylesheet" type="text/css" href="{{ asset('plugins/bootstrap-tagsinput/bootstrap-tagsinput.css') }}">
    <script src="{{ asset('assets/js/jquery.min.js') }}"></script>

    <style>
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

        .search_btn {
            margin: 0px;
            padding: 28px 18px;
        }
        #overlay {
            position: fixed;
            top: 0;
            z-index: 100;
            width: 100%;
            height: 100%;
            display: none;
            background: rgba(0, 0, 0, 0.6);
        }

        .cv-spinner {
            height: 100%;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .spinner {
            width: 40px;
            height: 40px;
            border: 4px #ddd solid;
            border-top: 4px #2e93e6 solid;
            border-radius: 50%;
            animation: sp-anime 0.8s infinite linear;
        }

        @keyframes sp-anime {
            100% {
                transform: rotate(360deg);
            }
        }

        .is-hide {
            display: none;
        }
    </style>
@endpush

@section('content')
    {{ html()->form('POST', route('admin.officeorder.saveofficeorder', ['officeorder' => $latest_office_order]))->acceptsFiles()->class('form-horizontal officeorder')->id('officeOrder')->open() }}
    <div class="card">
        <div class="card-header">
            <h3 class="page-title d-inline">Office Order For Nominated Officers</h3>
         <div class="float-right">
         <a href="{{ route('admin.officeorder.index') }}" class="btn btn-primary " >Back</a>
                <!-- @if (!empty($trainingModel->officeOrder) && !$trainingModel->officeOrder->officeorderlog->isEmpty())
                    <a href="#" class="btn btn-primary " id="view-draft"
                        data-url="{{ route('admin.officeorder.loaddraft', ['officeOrder' => $trainingModel->officeOrder]) }}"
                        data-officeorderid="{{ $trainingModel->officeOrder->id }}"
                        data-officeorderLogid="{{ $trainingModel->officeOrder->id }}">Draft
                        Office Order</a>
                @endif -->
            </div> 
            <div>
                <p class="text-dark lh-1"><strong>Training Name:</strong> {{ $training->title }}, ({{ $training->track->name }})<br>
                    <strong>Training Duration:</strong> {{ date('d-m-Y', strtotime($training->start_date)) }} to
                    {{ date('d-m-Y', strtotime($trainingModel->end_date)) }}<br>
                    <strong>Training Venue:</strong> {{ $training->venue->address }}
                </p>
            </div>
        </div>
        @if (session()->has('message'))
            <div class="alert alert-success">
                {{ session()->get('message') }}
            </div>
        @endif

        <div id="successfull"></div>
       <div id="errorMessage"></div>
        {{-- <div id="editor"></div> --}}
        <div class="card-body">
            <div class="row">
                <div class="col-12">
                    <input type="hidden" name="training_id" id="training_id" value="{{ $training->id }}">
                    <input type="hidden" name="nomination_type" id="nomination_type" value="0">
                    <input type="hidden" name="department_id" id="department_id" value="{{ $training->department_id }}"
                        data-signing-url="{{ route('admin.officeorder.office-ajax', ['id' => base64_encode($trainingModel->department_id)]) }}">

                    <div class="form-group row">

                        <div class="col-12 col-lg-6 form-group file_no ">
                            {!! Form::label('z', trans('labels.backend.officeorder.fields.fileno'), ['class' => 'control-label require']) !!}
                            {{ html()->text('file_no')->class('form-control require restrictInput')->placeholder(__('labels.backend.officeorder.fields.file_no'))->attribute('maxlength', 500)->autofocus() }}
                        </div>
                        <div class="col-12 col-lg-6 form-group">
                            <label class="control-label require">Whether TA/DA included </label>
                            <select class="form-control"  id="allowance" name="allowance" required="" placeholder="Please Select">
                                <option value="">Please select</option>
                                <option value="1">Yes</option>
                                <option value="0">No</option>
                            </select>
                        </div>
                        <div class="col-12 col-lg-6 form-group budget_head">
                            <label class="require">Budget Head </label>
                            <select class="form-control" id="budget_head" name="budget_head"  placeholder="Please Select " >
                                <option value="">Please select</option>
                                @foreach($budgetheads as $budgethead_id =>$budgethead_title)
                                <option value="{{$budgethead_id}}">{{$budgethead_title}}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12 col-lg-6 form-group signing_authority ">
                            {!! Form::label('z', trans('labels.backend.officeorder.fields.signing_authority'), [
                                'class' => 'control-label require',
                            ]) !!}
                            <select class="form-control signing_authority" name="signing_authority" required>
                                <option value="0">Please select</option>
                            </select>
                        </div>

                        
                        <div class="col-12 col-lg-6 form-group logistics ">
                            {!! Form::label('z', trans('labels.backend.officeorder.fields.logistics'), [
                                'class' => 'control-label require',
                            ]) !!}
                            <p class="form-control">
                                @foreach($logistics as $logisid =>$logis_title)
                                    {{$loop->iteration}}. <input type="checkbox" id="{{$logis_title}}" name="logistics[] "value="{{$logisid}}" @if($loop->last) unchecked @else checked @endif><label for="{{$logis_title}}">&nbsp;{{$logis_title}}</label>
                                @endforeach
                           <p>
                          </div>
                                 
                        <div class="col-12 col-lg-6 form-group ">
                            <label class="require">Coordinator (Internal/External) </label>
                            <select class="form-control " id="coordinator_id" name="coordinator_id[]"  placeholder="Please Select "  multiple="multiple" required>
                                
                                @foreach($coordinators as $coordinator)
                                <option value="{{$coordinator->coordinator_id}}">
                                    @if($coordinator->coordinator_type==0) I - @else E -
                                    @endif
                                    {{$coordinator->coordinator_fullname}}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12 col-lg-6 form-group ">
                            <label class="require">Copy To </label>
                            <select class="form-control" id="training_copy_id" name="training_copy_id"  placeholder="Please Select " required>
                                <option value="">Please select</option>
                                @foreach($training_copies as $copiy_id =>$copy_title)
                                <option value="{{$copiy_id}}">{{$copy_title}}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                   {{-- 
                     <div class="form-group row">
                <div class="col-12 col-lg-4 form-group d-flex align-items-center">
                        <!-- <label class="require mb-0 me-2">Estimated Amount with or without GST (A)</label> -->
                        <label class="require mb-0 me-2"><b>A</b>(Without GST)</label>
                        <input type="text" class="form-control me-2" name="without_gst_amount"  value="{{ $training->estimate->without_gst_amount ?? ''}}" id="without_gst_amount" required style="width: auto;">
                       
                    </div>
                    <span class="pt-2">+</span>
                    <div class="col-12 col-lg-3 form-group d-flex align-items-center">
                        <!-- <label class=" mb-0 me-2">GST Percentage (B)&nbsp;</label> -->
                        <label class=" mb-0 me-2"><b>B</b>(% GST)&nbsp;</label>
                        <input type="text" class="form-control me-2" name="gst_percentage" value="{{ $training->estimate->gst_percentage ?? ''}}" id="gst_percentage"  style="width: auto;">
                        <span>%</span>
                        <!-- <span class="ms-2">=</span> -->
                    </div>               
                    <div class="col-12 col-lg-4 form-group d-flex align-items-center">
                    <span class="ms-1">=</span>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                        <label class="require mb-0 me-2">Total Amount (C=A+B)</label>
                        <input type="text" class="form-control" name="total_amount" id="total_amount" value="{{ $training->estimate->total_amount ?? ''}}" required readonly style="width: auto;">
                    </div>
                </div> --}}
                <div class="form-group row">
                <div class="col-12 col-lg-4 form-group d-flex align-items-center">          
                <!-- <span><b>Note:</b> If B is zero it imply that GST is included in A otherwise provide B</span> -->
                </div>
                </div>
                    <div class="form-group row">
                        <div class="col-12 col-lg-12 empTable">
                            <table id="myTable" class="table table-bordered table-striped ">
                                <thead>
                                    <tr>
                                        <th class="text-center">@lang('labels.general.sr_no')</th>
                                        <th class="text-center">@lang('labels.backend.officeorder.fields.empcode')</th>
                                        <th>@lang('labels.backend.officeorder.fields.name')</th>
                                        <th>@lang('labels.backend.officeorder.fields.designation')</th>
                                        <th class="text-center">@lang('labels.backend.officeorder.fields.mobile')</th>
                                        <th>@lang('labels.backend.officeorder.fields.email')</th>
                                        <!--<th>@lang('labels.backend.officeorder.fields.state')</th>-->
                                        <th>@lang('labels.backend.officeorder.fields.place_of_posting')</th>
                                        <th>@lang('labels.backend.officeorder.fields.action')
                                            <!-- <div class="float-right " style="">
                                                <button type="button" class="btn btn-success"><input type="checkbox"
                                                        id="select_all"> Select all</button>
                                            </div> -->
                                            <input name="officeorderid" type="hidden" value="secret">
                                        </th>

                                    </tr>
                                </thead>
                                <tbody>
                                @php 
                                    $tabTrainingStatus = $training->tabtrainingstatus;
                                    $groupedData = $tabTrainingStatus->groupBy('state');
                                    $i=1;
                                    @endphp
                                    @foreach($groupedData as $state => $users)
                <tr>              
                    <td colspan="7" class="text-center" style="background-color: #f2f2f2; font-weight: bold;">@if($users->pluck('office_id')->first() ===3){{'Delhi HQ'}}@else{{ $state }}@endif</td>
                </tr>
            
                @foreach($users as $user)

                <tr>
                    <td class="text-center">{{$i}}</td>
                    <td class="text-center">{{ $user->emp_code }}</td>
                    <td>{{ $user->first_name }} {{ $user->last_name }}</td>
                    <td>{{ $user->designation }}</td>
                    <td class="text-center">{{ $user->mobile }}</td>
                    <td>{{ $user->email }}</td>
                    <td>{{ $user->place_of_posting }}</td>
                    <td><input type="checkbox" name="userid[]" class="checkbox usercheck"
                    value="{{ $user->user_id }}" checked disabled></td>
                </tr>
                @php  $i++;@endphp
                @endforeach
               
            @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <p class="id" style="display:none"></p>
                <input type="hidden" name="lastid" value="" class="id">
            </div>
            <div class="form-group row justify-content-center ">
                <div class="col-12 text-center">
                    <button class="btn btn-info text-center buttons" type="submit" style="background-color: #17a2b8"
                        id="generate_button">Submit</button>
                </div>
            </div>

            <div class="form-group row justify-content-center " id="showViewBt">
                @if (!empty($trainingModel->officeOrder) && !$trainingModel->officeOrder->officeorderlog->isEmpty())
                    <a href="#" class="btn btn-primary view-draft" id="view-draft"
                        data-url="{{ route('admin.officeorder.loaddraft', ['officeOrder' => $trainingModel->officeOrder]) }}"
                        data-officeorderid="{{ $trainingModel->officeOrder->id }}"
                        data-officeorderLogid="{{ $trainingModel->officeOrder->id }}">Load Previous Draft</a>
                @endif
            </div>
            {{ html()->form()->close() }}
            <!--  Open editor Model -->
            <div class="modal fade " id="officeorder_editor" tabindex="-1" role="dialog"
                aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
                <div class="modal-dialog  modal-lg" style="height:90vh" role="document">
                    <div class="modal-content" style="height:90vh">
                        <div class="modal-header text-center btn-primary">
                            <h4 class="modal-title white-text w-100 font-weight-bold py-2">Office Order Editor </h4>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <div class="alert " id="responseMsg"></div>
                            <form action="{{ route('admin.officeorder.savedraft') }}" method="POST"
                                enctype="multipart/form-data" id="saveasdraft">
                                @csrf
                                <input type="hidden" name="training_id" id="mtraining_id"
                                    value=" {{ $training->id ?? '' }}">
                                <input type="hidden" name="office_order_id" id="moffice_orderid"
                                    value="{{ $latest_office_order->id }}">
                                <div id="editor"></div>
                                <div class="modal-footer justify-content-center">

                                    <button type="submit" class="btn btn-primary saveas-submit">Save as Draft
                                    </button>
                                    <button type="submit" class="btn btn-success final-submit">Final Submit
                                    </button>

                                    <button type="button" onclick="ckePrint()"
                                        class="btn btn-primary print-submit">Print
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <div id="overlay">
                <div class="cv-spinner">
                    <span class="spinner"></span>
                </div>
            </div>
            <?php
            $characters = 'niclogin';
            $charactersLength = strlen($characters);
            $randomString = '';
            for ($i = 0; $i < 32; $i++) {
                $randomString .= $characters[rand(0, $charactersLength - 1)];
            }
            ?>
            <script type="text/javascript">
                $(document).ready(function() {
                    var departmentID = '{{ $trainingModel->department_id }}';
                    var sign_html = '<option value="">Please select</option>';
                    var training_html = '<option value="">Please select</option>';
                    if (departmentID) {
                        let url = $("#department_id").data('signing-url');
                        $.ajax({
                            url: url,
                            type: "GET",
                            dataType: "json",
                            success: function(data) {
                                $.each(data, function(key, value) {
                                    $.each(value, function(id, val) {
                                        if (key == "signs") {
                                            sign_html += '<option value="' + id + '" >' + val +
                                                '</option>';
                                        }
                                        // if (key == "training") {
                                        //     training_html += '<option value="' + id + '">' +
                                        //         val + '</option>';
                                        // }
                                    });
                                });
                                $('select[name="signing_authority"]').html(sign_html);
                                //$('select[name="training_id"]').html(training_html);

                            }
                        });
                    } else {
                        $('select[name="office_id"]').empty();
                        $('select[name="signing_authority"]').html(sign_html);
                        $('select[name="training_id"]').html(training_html);
                    }

                    $(".remove").hide();
                    $(".adduser").hide();
                    $(".institute").hide();


                    $('select[name="department_id"]').on('change', function() {
                        var departmentID = $(this).val();

                        var sign_html = '<option value="">Please select</option>';
                        var training_html = '<option value="">Please select</option>';
                        if (departmentID) {
                            $.ajax({
                                url: 'signing-ajax/' + departmentID,
                                type: "GET",
                                dataType: "json",
                                success: function(data) {

                                    $.each(data, function(key, value) {
                                        $.each(value, function(id, val) {
                                            if (key == "signs") {
                                                sign_html += '<option value="' + id +
                                                    '">' + val + '</option>';
                                            }
                                            if (key == "training") {
                                                training_html += '<option value="' +
                                                    id + '">' + val + '</option>';
                                            }
                                        });
                                    });
                                    $('select[name="signing_authority"]').html(sign_html);
                                    $('select[name="training_id"]').html(training_html);

                                }
                            });
                        } else {
                            $('select[name="office_id"]').empty();
                            $('select[name="signing_authority"]').html(sign_html);
                            $('select[name="training_id"]').html(training_html);
                        }
                    });

                    //------------------  training to search----------------------//
                    //$('select[name="nomination_type"]').on('change', function() {
                    $(document).ready(function() {
                       // $('input:checkbox').prop('checked', true);
                        // $('.checkbox input:checkbox').attr('checked', 'checked');
                        $('#select_all').on('click', function() {
                            $('.checkbox').prop('checked', $(this).prop('checked'));

                        });
                        //  $('#myTable tbody').empty('');

                        var trainingid = {{ $training->id }};
                        var nomination_type = $('select[name="nomination_type"]').find(":selected").val();

                    });

                });
            </script>
            <script>
                $(function() { //<-- wrapped here
                    $('.restrict').on('input', function() {
                        this.value = this.value.replace(/[^0-9a-zA-Z /-]/g,
                            ''); //<-- replace all other than given set of values
                    });
                });
            </script>
            <script>
                $(document).ready(function() {
                    $(".dep").change(function() {
                        $('#nomi').prop('selectedIndex', 0);
                        $('#ac').prop('selectedIndex', 0);
                        // $('.organized_by').prop('selectedIndex', 0);
                        $('.training_id').prop('selectedIndex', 0);
                        $('.signing_authority').prop('selectedIndex', 0);
                        //$('.select2-selection__rendered').html('Please Select');
                        //$('.select2-hidden-accessible').prop('selectedIndex',0);
                        $('#myTable tbody').empty('');
                    });
                    $("#nomi").change(function() {
                        $('#ac').prop('selectedIndex', 0);
                        // $('.organized_by').prop('selectedIndex', 0);
                        $('.signing_authority').prop('selectedIndex', 0);
                        $('.training_id').prop('selectedIndex', 0);
                        //$('.select2-selection__rendered').html('Please Select');
                        //$('.select2-hidden-accessible').prop('selectedIndex',0);
                        $('#myTable tbody').empty('');
                    });
                    $("#ac").change(function() {
                        $('#myTable tbody').empty('');
                        $('.training_id').prop('selectedIndex', 0);
                    });
                });
            </script>
        @endsection

        @push('after-scripts')
            {{-- <script src="//cdn.ckeditor.com/4.5.4/full/ckeditor.js"></script> --}}
            <script src="{{ asset('assets/plugins/ckeditor/ckeditor.js') }}"></script>
            <script src="{{ asset('plugins/bootstrap-tagsinput/bootstrap-tagsinput.js') }}"></script>
         
            <script type="text/javascript">
                $(document).ready(function() {
                    $("#coordinator_id").select2();
                    $('#officeorder_editor').on('hidden.bs.modal', function() {
                        $("#responseMsg").html("");
                        if (CKEDITOR.instances.editor) CKEDITOR.instances.editor.destroy()
                    });
                });
                    // on submit data save in store
                    $(document).on('submit','#officeOrder', function(e) {
                        e.preventDefault();
                        $("#overlay").fadeIn(300);
                        $.ajax({

                            url: $(this).attr("action"),
                            data: $(this).serialize(),
                            type: 'POST',
                            cache: false,
                            beforeSend: function(){
                                if (CKEDITOR.instances.editor){
                                    CKEDITOR.instances.editor.destroy()
                                    $('#editor').html("");
                                }
                            },
                            success: function(response) {

                                $('#officeorder_editor').modal('toggle');
                                $('.saveas-submit').prop("disabled", false);
                                $('.final-submit').prop("disabled", false);
                                $('.print-submit').prop("disabled", true);
                                $('#editor').html(response.html);
                                CKEDITOR.replace('editor', {
                                    removeButtons: 'Source',
                                });
                                $('#generate_button').prop("disabled", false);
                            },
                            error: function(xhr, status, error) {
						 $("#overlay").fadeOut(300);
                                /*$('#errorMessage').html('<span class="alert alert-danger">' + xhr
                                    .responseJSON.errors + '</span>');
				*/
				$.each(xhr.responseJSON.errors,function(key,value){
					$('#errorMessage').append('<span class="alert alert-danger">'+value+'</span>')
					});
                                $('#generate_button').prop("disabled", false);
                            },
                        }).done(function() {
                            setTimeout(function() {
                                $("#overlay").fadeOut(300);
                            }, 500);
                        });
                    });

                    $("#saveasdraft").on('submit', function(e) {
                        e.preventDefault();
                        var desc = CKEDITOR.instances.editor.getData();
                        // var office_orderidp = $("#moffice_orderid").val();
                        // var office_orderidd = $("#view-draft").attr('data-officeorderid');
                        // var office_orderid = (office_orderidd == 'undefined') ? office_orderidd : office_orderidp;
                        var office_orderid = $("#moffice_orderid").val();
                        var data = {
                            'office_order_id': office_orderid,
                            'editor_details': desc,
                            '_token': "{{ csrf_token() }}"
                        };
                        $.ajax({
                            url: $(this).attr("action"),
                            data: data,
                            type: 'POST',
                            cache: false,
                            success: function(response) {
                                $('.print-submit').prop("disabled", false);
                                $('.final-submit').prop("disabled", false);

                                $("#responseMsg").html(
                                    "<h5 class='alert alert-success'>Office Order has been saved in draft successfully</h5>"
                                );


                                var url ="{{ route('admin.officeorder.loaddraft', ['officeOrder' => $latest_office_order->id]) }}";
                                    $("#showViewBt").html(
                                        ' <a href="#" class="btn btn-primary view-draft" data-url="' +
                                        url +
                                        '"  data-officeorderid="{{ $latest_office_order->id }}">Load Previous Draft</a>'
                                    );
                            }

                        });
                    });

                $(document).on('click','.view-draft', function() {

                    var office_orderid = $("#moffice_orderid").val();
                    // alert(office_orderid);
                    // console.log(office_orderid);
                    $("#moffice_orderid").val(office_orderid)
                    $('.final-submit').prop("disabled", false);
                    $("#responseMsg").html();
                    $.ajax({
                        url: $(this).data("url"),
                        type: 'POST',
                        cache: false,
                        data: {
                            '_token': "{{ csrf_token() }}",
                        },
                        datatype: 'html',
                        beforeSend: function() {

                            //something before send
                        },
                        success: function(data) {
                            data = JSON.parse(data);
                            $('#editor').html(data.html);
                            //CKEDITOR.replace('editor').resize("100%", "100%",true);
                            CKEDITOR.replace('editor', {
                                removeButtons: 'Source',
                            });
                            $('#officeorder_editor').modal('toggle');
                            $('.saveas-submit').prop("disabled", false);

                        }
                    });
                });
                $(".final-submit").on("click", function(e) {
                    e.preventDefault();
                    var desc = CKEDITOR.instances.editor.getData();
                    var office_orderid = $("#moffice_orderid").val();

                    var data = {
                        'office_order_id': office_orderid,
                        'editor_details': desc,
                        '_token': "{{ csrf_token() }}"
                    };
                    jQuery.getScript('https://cdn.jsdelivr.net/npm/sweetalert2@11', function(){
                    swal.fire({
                    title: 'Confirm Submission?',
                    text: "you will not be able to edit it further",
                    //showDenyButton: false,
                    showCancelButton: true,
                    confirmButtonText: 'Yes',
                    // denyButtonText: 'No',
                }).then((result) => {
                    /*  isConfirmed, isDenied below */
                    if (result.isConfirmed) {
                    $.ajax({
                        url: '{{ route('admin.officeorder.savefinal') }}',
                        data: data,
                        type: 'POST',
                        cache: false,
                        success: function(data) {
                            data = JSON.parse(data);
                            //window.location.replace("{{ route('admin.officeorder.index') }}");
                            var printfinal = ckePrint();
                            window.location.replace("{{ route('admin.officeorder.index') }}");
                        }
                    });
                } else if (result.isDenied) {
                        swal.fire('Changes are not saved', '', 'info')
                    }

                });
                

                });
                });

                function ckePrint() {
                    var i = CKEDITOR.instances.editor;
                    i.execCommand('print');
                }

                $('.budget_head').hide();

                $('#training_copy_id').prop('selectedIndex',0);
                $('#coordinator_id').prop('selectedIndex',0);
                $('#allowance').prop('selectedIndex',0);
                $('#budget_head').prop('required',false);
                $('#allowance').on('change',function(){
                        const allow=this.value;
                        if(allow ==1){
                            $('.budget_head').show();
                          $('#budget_head').prop('required',true);
                        }else{
                        $('.budget_head').hide();
			$('#budget_head').prop('required',false);
                        }
                });


           
            </script>

        <script>
            $(document).ready(function() {
                function formatCurrency(value) {
                    return value.replace(/\B(?=(\d{3})+(?!\d))/g, ",");
                }

                function calculateTotal() {
                    const withoutGstAmount = parseFloat($('#without_gst_amount').val().replace(/,/g, '')) || 0;
                    const gstPercentage = parseInt($('#gst_percentage').val()) || 0;

                    const totalAmount = withoutGstAmount + (withoutGstAmount * (gstPercentage / 100));
                    $('#total_amount').val(totalAmount.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",")); // Format with commas
                }
                $('#without_gst_amount').on('input', function() {
                    const value = $(this).val();
                    if (!/^\d*\.?\d*$/.test(value)) {
                        $(this).val(value.replace(/[^0-9.]/g, ''));
                    } else {
                      
                        $(this).val(formatCurrency(value));
                    }
                    calculateTotal();
                });
                $('#gst_percentage').on('input', function() {
                    const value = $(this).val();
                    if (!/^\d*$/.test(value)) {
                        $(this).val(value.replace(/[^\d]/g, ''));
                    }
                    calculateTotal();
                });
                $('#total_amount').on('keydown', function(e) {
                    e.preventDefault(); 
                });
            });
         </script>
        @endpush
