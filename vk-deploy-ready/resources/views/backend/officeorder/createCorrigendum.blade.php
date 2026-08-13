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

        .some-class {
            float: left;
            clear: none;
        }

        label {
            float: left;
            clear: none;
            display: block;
            padding: 0px 1em 0px 8px;
        }

        input[type=radio],
        input.radio {
            float: left;
            clear: none;
            margin: 2px 0 0 2px;
        }

         /**.Loader**/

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
    {{ html()->form('POST', route('admin.officeorder.savecorrigendum', ['corrigendum' => $latestCorrigendum]))->acceptsFiles()->class('form-horizontal corrigendum')->id('corrigendum')->open() }}
    <div class="card">
        <div class="card-header">
            <h3 class="page-title d-inline">Corrigendum For Nomination</h3>
             <div class="float-right">
                <a href="{{ route('admin.officeorder.index') }}" class="btn btn-primary " >Back</a>
            </div>
            <div>
                <p class="text-dark lh-1"><strong>Training Name:</strong> {{ $training->title }}<br>
                    <strong>Training Duration:</strong> {{ date('d-m-Y', strtotime($training->start_date)) }} to
                    {{ date('d-m-Y', strtotime($training->end_date)) }}<br>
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
                <div class="col-6">
                    <span id="output"></span>
                    <div class="some-class">
                    <label for="addition" class="font-weight-bold corrigendumType " data-action="addition">Addition
                            &nbsp;<input type="radio" name="corrigendumTemplate" id="addition" value="1" checked />
                        </label>

                        <label for="deletion" class="font-weight-bold corrigendumType" data-action="deletion">Deletion
                            &nbsp;<input type="radio" name="corrigendumTemplate" id="deletion" value="2" />

                        </label>
                        <label for="both" class="font-weight-bold corrigendumType"
                            data-action="both">Both(Replacement/Addition)
                            &nbsp;<input type="radio" name="corrigendumTemplate" id="both" value="3" required>
                        </label>
                    </div>
                </div>

                <div class="col-6 col-lg-6 form-group signing_authority ">
                    {!! Form::label('z', trans('labels.backend.officeorder.fields.signing_authority'), [
                        'class' => 'control-label require',
                    ]) !!}
                    <select class="form-control signing_authority" name="signing_user_id" required>
                        <option value="">Please select</option>
                        @foreach($signing_authority as $signing)
                            <option value="{{$signing->user_id}}">{{$signing->emp_code}} || {{$signing->first_name}} {{$signing->last_name}} || {{$signing->designation}}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12">
                    <div class="some-class">
                        <br>
                        <p class="text-dark lh-1"><strong>Instruction</strong></p>
                        <p class="text-dark lh-1"><span>*Addition:-</span> Please check checkbox to add new candidate. <br>
                            <span>*Deletion:-</span> Please uncheck checkbox to withdrawal candidate. <br>
                            <span>*Addition & Withdrawal:-</span> Please check checkbox for addition & uncheck checkbox for
                            withdrawal .
                        </p>
                    </div>

                </div>

                <div class="col-12">
                    <input type="hidden" name="training_id" id="training_id" value="{{ $training->id }}">
                    <input type="hidden" name="nomination_type" id="nomination_type" value="0">
                    <div class="form-group row">
                        <div class="col-12 col-lg-12 empTable">
                            <table id="myTable" class="table table-bordered table-striped ">
                                <thead>
                                    <tr>
                                        <th>@lang('labels.general.sr_no')</th>
                                        <th>@lang('labels.backend.officeorder.fields.empcode')</th>
                                        <th>@lang('labels.backend.officeorder.fields.name')</th>
                                        <th>@lang('labels.backend.officeorder.fields.designation')</th>
                                        <th>@lang('labels.backend.officeorder.fields.mobile')</th>
                                        <th>@lang('labels.backend.officeorder.fields.email')</th>
                                        <th>@lang('labels.backend.officeorder.fields.place_of_posting')</th>
                                        <!--<th>@lang('labels.backend.officeorder.fields.state')</th>-->
                                        <th>@lang('labels.backend.officeorder.fields.action')
                                            {{-- <div class="float-right " style="">
                                                <button type="button" class="btn btn-success"><input type="checkbox"
                                                        id="select_all"> Select all</button>
                                            </div> --}}
                                            <input name="officeorderid" type="hidden"
                                                value="{{ $training->officeOrder->id }}">
                                        </th>

                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                    @php 
                                    $groupedData = $officeOrderTabUser->groupBy('state');
                                    $i=1;
                                    @endphp
                                    @foreach($groupedData as $state => $users)
                <tr>              
                    <td colspan="7" class="text-center" style="background-color: #f2f2f2; font-weight: bold;">{{ $state }}</td>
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
                                                    value="{{ $user->user_id }}"
                                                    @if (in_array($user->user_id, $officeOrderUsers ) ) checked disabled @endif></td>
                </tr>
                @php  $i++;@endphp
                @endforeach
               
            @endforeach
                                   {{--  @foreach ($officeOrderTabUser as $allusers) 
                                    <td>{{ $loop->iteration }}</td>
                                            <td class="text-center">{{ $allusers->emp_code }}</td>
                                            <td>{{ $allusers->first_name }} {{ $allusers->last_name }}</td>
                                            <td>{{ $allusers->designation }}</td>
                                            <td class="text-center">{{ $allusers->mobile }}</td>
                                            <td>{{ $allusers->email }}</td>
                                            <td><input type="checkbox" name="userid[]" class="checkbox usercheck"
                                                    value="{{ $allusers->user_id }}"
                                                    @if (in_array($allusers->user_id, $officeOrderUsers ) ) checked disabled @endif></td>
                                    </tr>
                                    @endforeach  --}}

					{{--      @foreach ($training->tabtrainingstatus as $allusers) 
                                        
                                            <td>{{ $loop->iteration }}</td>
                                            <td class="text-center">{{ $allusers->emp_code }}</td>
                                            <td>{{ $allusers->first_name }} {{ $allusers->last_name }}</td>
                                            <td>{{ $allusers->designation }}</td>
                                            <td class="text-center">{{ $allusers->mobile }}</td>
                                            <td>{{ $allusers->email }}</td>
                                            <td><input type="checkbox" name="userid[]" class="checkbox usercheck"
                                                    value="{{ $allusers->user_id }}"
                                                    @if (in_array($allusers->user_id, $officeOrderUsers ) ) checked disabled @endif></td>
                                    </tr>
                                    @endforeach
                                --}}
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
                @if (!empty($training->officeOrder->corrigendum) && !empty($corrigendumDraft))
                    <a href="#" class="btn btn-primary view-draft" id="view-draft"
                        data-url="{{ route('admin.officeorder.loadcorrigendumdraft', ['corrigendum' => $latestCorrigendum]) }}"
                        data-officeorderid="{{ $training->officeOrder->id }}"
                        data-officeorderLogid="{{ $training->officeOrder->id }}"> Load Previous draft </a>
                @endif
            </div>
            {{ html()->form()->close() }}

            <!--  Open editor Model -->
            <div class="modal fade " id="officeorder_editor"  role="dialog"
                aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
                <div class="modal-dialog  modal-lg"  role="document">
                    <div class="modal-content" >
                        <div class="modal-header text-center btn-primary">
                            <h4 class="modal-title white-text w-100 font-weight-bold py-2">Corrigendum Editor </h4>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <div class="alert " id="responseMsg"></div>
                            <form
                                action="{{ route('admin.officeorder.savecorrigendumdraft', ['corrigendum' => $latestCorrigendum]) }}"
                                method="POST" enctype="multipart/form-data" id="saveasdraft">
                                @csrf
                                <input type="hidden" name="training_id" id="mtraining_id" value="{{ $training->id }}">
                                <input type="hidden" name="office_order_id" id="moffice_orderid"
                                    value="{{ $training->officeOrder->id }}">
                                    <input type="hidden"  id="template_id" name="template_id" value="{{$latestCorrigendum->template_action_status}}">
                                <div id="editor"></div>
                                <div class="modal-footer justify-content-center">
                                    <button type="submit" class="btn btn-primary saveas-submit">Save as Draft
                                    </button>
                                   
                                    <button type="button"  class="btn btn-success @if($latestCorrigendum->template_action_status==1)final-submit @else final-submit-withdraw @endif  "   id="finalsubmit">Final Submit</button>
                                    
                                    <button type="button" onclick="ckePrint()"
                                        class="btn btn-primary print-submit">Print
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

                                                     <!--  Open User Withdraw Model -->
            <div class="modal fade " id="user_withdrawn"  role="dialog"
                aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
                <div class="modal-dialog  modal-lg" style="height:90vh" role="document">
                <div class="modal-content" style="height:90vh">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLongTitle">List of participants withdraw from Training</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body training-view-modal ">
                    <span class="text-danger mb-1">*Kindly Provide Reason</span>
                    <div id="errorMessageWithdraw"></div>
                    <div class="card">
                    <div class="row">
                    <div class="col-12">
                    
                    <form action="{{route('admin.officeorder.saveWithdrawnUser')}}" method="post" id="withdraw-final">
                <input type="hidden"  name="training_id" value="{{$training->id}}">
                <input type="hidden"  name="corrigendum_id" value="{{$latestCorrigendum->id}}">
                <input type="hidden"  id="template_id_withdraw" name="template_id" value="{{$latestCorrigendum->template_action_status}}">
                    @csrf
                <div class="table-responsive">
              <div class="d-block">
             </div>
            <table id="withdrawnTable" class="table table-bordered table-striped  @can('course_delete') @if (request('show_deleted') != 1) dt-select @endif @endcan">
                <thead>
                    <tr>
                                        <th>@lang('labels.general.sr_no')</th>
                                        <th>@lang('labels.backend.officeorder.fields.empcode')</th>
                                        <th>@lang('labels.backend.officeorder.fields.name')</th>
                                        <th>@lang('labels.backend.officeorder.fields.designation')</th>
                                        <th>@lang('labels.backend.officeorder.fields.mobile')</th>
                                        <th>@lang('labels.backend.officeorder.fields.email')</th>
                                        <th class="text-center">Reason</th>
                                        <th>Request<br> Forwarded by | Mode | Date</th>
                    </tr>
                </thead>
                <tbody>
                </tbody>
            </table>
        </div>
        <div class="text-center">
                    <button class="btn btn-success selecte withdraw-final ">submit </button>
        </div>
        </form>
            </div>
        </div>
    </div>
                </div>
            </div>
            <div id="overlay">
                <div class="cv-spinner">
                    <span class="spinner"></span>
                </div>
            </div>
        @endsection

        @push('after-scripts')
            <script src="{{ asset('assets/plugins/ckeditor/ckeditor.js') }}"></script>
            <script src="{{ asset('plugins/bootstrap-tagsinput/bootstrap-tagsinput.js') }}"></script>
            <script type="text/javascript">
                    let approvedUsers = [{{ implode(',', $officeOrderUsers) }}];
                $(".usercheck").attr("autocomplete", "off");
                $('.corrigendumType').on('click', function() {
                    $('.usercheck').each(function() {
                        $(this).prop('checked', false);
                        if (approvedUsers.includes(Number($(this).val()))) {
                            $(this).prop('checked', true);
                        }
                    });
                    $(".usercheck:checkbox").removeAttr('disabled');
                    if ($(this).data('action') == 'addition') {
                        $(".usercheck:checkbox:checked").attr('disabled', 'true');
                        $(".usercheck:checkbox:unchecked").removeAttr('disabled');
                    } else if ($(this).data('action') == 'deletion') {
                        $(".usercheck:checkbox:checked").removeAttr('disabled');
                        $(".usercheck:checkbox:unchecked").attr('disabled', 'true'); 
                    } else {
                        $(".usercheck:checkbox").removeAttr('disabled');
                    }
                });
              
               
                $(document).ready(function() {
                    $('#generate_button').prop("disabled", false);
                    $('#select_all').on('click', function() {
                        $('.checkbox').prop('checked', $(this).prop('checked'));
                        
                    });
                    $('#officeorder_editor').on('hidden.bs.modal', function(e) {
                        $("#responseMsg").html("");
                       $ ('.signing_authority').prop('selectedIndex',0);
                        if (CKEDITOR.instances.editor) CKEDITOR.instances.editor.destroy()
                    });

                    $('#generate_button').on('click',function(){
                        // CKEDITOR.instances.editor.setData('hello');
                        if (CKEDITOR.instances.editor)
                        CKEDITOR.instances.editor.setData( '<p>Some other editor data.</p>', {
                             callback: function() {
                             this.checkDirty(); // true
                            }
                        });
                    });
                
                    // on submit data save in store
                    $(document).on('submit', '#corrigendum', function(e) {
                        if (CKEDITOR.instances.editor)
                        CKEDITOR.instances.editor.setData( '<p>Some other editor data.</p>', {
                             callback: function() {
                             this.checkDirty(); // true
                            }
                        });
                        e.preventDefault();
                        $("#overlay").fadeIn(300);
                        var myform = $(this);
                        var buttonAction = $("input[type='radio']:checked").val();
                        var disabled = myform.find(':input:checked:disabled');
                        var formStaticData = $(this).serializeArray();
                        var data = new FormData();
                        $.each(formStaticData, function(key, input) {
                            data.append(input.name, input.value);
                        });
                     
                        if (buttonAction == 1){
                            $('#finalsubmit').removeClass('final-submit-withdraw');
                            $('#finalsubmit').addClass('final-submit');
                            
                        }else{
                            $('#finalsubmit').removeClass('final-submit');
                            $('#finalsubmit').addClass('final-submit-withdraw');
                        }
                        if (buttonAction == 1 || buttonAction == 3) {
                            $.each(disabled, function(key, input) {
                                data.append(input.name, input.value);
                            });
                            
                        }
                        $.ajax({
                            url: $(this).attr("action"),
                            data: data,
                            type: 'POST',
                            cache: false,
                             processData: false,
                            contentType: false,
                            success: function(data) {

                                $('#editor').html(data.html);
                                //CKEDITOR.replace('editor').resize("100%", "100%",true);
                                CKEDITOR.replace('editor', {
                                    removeButtons: 'Source',
                                });
                                $('#generate_button').prop("disabled", false);
                                var office_orderid = data.office_orderid;
                                ///$("#mtraining_id").val(training_id);
                                $("#moffice_orderid").val(office_orderid);
                                $('#officeorder_editor').modal('toggle');
                                $('.saveas-submit').prop("disabled", false);
                                $('.final-submit').prop("disabled", false);
                                $('.final-submit-withdraw').prop("disabled", false);
                                $('.print-submit').prop("disabled", true);
                                $('#template_id').val(buttonAction);
                            },
                            error: function(xhr, status, error) {

                               /* $('#errorMessage').html('<span class="alert alert-danger">' + xhr
                                    .responseJSON.message + '</span>');*/

					 $("#overlay").fadeOut(300);
                                /*$('#errorMessage').html('<span class="alert alert-danger">' + xhr
                                    .responseJSON.errors + '</span>');
				*/
				$.each(xhr.responseJSON.errors,function(key,value){
					$('#errorMessage').append('<span class="alert alert-danger">'+value+'</span>')
					});
                                $('#generate_button').prop("disabled", false);
                                $('#generate_button').prop("disabled", false);
                            },

                        }).done(function() {
                            setTimeout(function() {
                                $("#overlay").fadeOut(300);
                            }, 500);

                    });
                
                });
                    // $('#officeorder_editor').on('hidden.bs.modal', function() {
                    //     if(CKEDITOR.instances.editor) CKEDITOR.instances.editor.destroy()
                    // })
                });
                
                $("#saveasdraft").on('submit', {
                        officeorderid: '{{ $training->officeOrder->id }}'
                    }, function(e) {
                        e.preventDefault();
                        var desc = CKEDITOR.instances.editor.getData();
                        var office_orderidp = $("#moffice_orderid").val();
                        var office_orderidd = $("#view-draft").attr('data-officeorderid');
                        var office_orderid = (office_orderidd == 'undefined') ? office_orderidd : office_orderidp;
                        var data = {
                            'office_order_id': e.data.officeorderid,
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
                                $('.final-submit-withdraw').prop("disabled", false);

                                $("#responseMsg").html(
                                    "<h5 class='alert alert-success'>Corrigendum has been saved in draft successfully</h5>"
                                );
                                var url =
                                    "{{ route('admin.officeorder.loadcorrigendumdraft', ['corrigendum' => $latestCorrigendum->id]) }}";
                                $("#showViewBt").html(
                                    ' <a href="#" class="btn btn-primary view-draft" data-url="' +
                                    url +
                                    '"  data-officeorderid="' +
                                    office_orderid + '" >Load Previous draft</a>');
                            }

                        });
                    });

                $(document).on("click",'.view-draft', function() {

                    var office_orderid = $("#view-draft").attr('data-officeorderid');
                    $("#moffice_orderid").val(office_orderid)
                    $('.final-submit').prop("disabled", false);
                    $('.final-submit-withdraw').prop("disabled", false);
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

               
                $(document).on("click",'.final-submit-withdraw',function(e){
                e.preventDefault();
                    var template_id="{{ $latestCorrigendum->template_action_status}}";
                    if(template_id === null || template_id === ""){
                        template_id=$('#template_id').val();
                    }
                    if(template_id == 2 || template_id == 3){
                        $('#user_withdrawn').modal('toggle');

                        
                       var withUrl="{{route('admin.officeorder.getWithdrawnUser',['training'=>$training->id])}}";
                        var table = $('#withdrawnTable').DataTable({
                                    "processing": true,
                                        "serverSide": true,
                                        "bDestroy": true,
                                        'ajax': { type: 'GET', url:withUrl},
            columns: [{
                    data: 'DT_RowIndex',
                    name: 'DT_RowIndex',
                    className: 'text-center'

                },
                {
                    data: 'emp_code',
                    name: 'emp_code',
                    className: 'text-center'
                },
                {
                    data: 'last_name',
                    name: 'last_name'
                },
                {
                    data: 'designation',
                    name: 'designation'
                },
                {
                    data: 'mobile',
                    name: 'mobile',
                    className: 'text-center'
                },
                {
                    data: 'email',
                    name: 'email'
                },
                {
                    data: 'reasons',
                    name: 'reasons',
                    className: ''
                },
                {
                    data: 'withdrawn',
                    name: 'withdrawn',
                    
                }
                //{data: 'action', name: 'action', orderable: false, searchable: false},
            ],
            "columnDefs": [
    { "targets": 0,"width": "5%",  },
    { "targets": 7,"width": "40%",  }
  ]
        });
          
    }
    $('#template_id_withdraw').val(template_id);
  
            });

            $('#user_withdrawn').on('shown.bs.modal', function () {
                $(".training-view-modal .withdraw-date").datepicker({
        dateFormat: 'dd-mm-yy', 
        beforeShowDay: function (date) {
          var currentDate = new Date();
          return [date <= currentDate];
        }, 

      });
            });
            
            $('#withdraw-final').on('submit',function(e){        
                e.preventDefault();
                var desc=CKEDITOR.instances.editor.getData();
                
                 if (confirm("Confirm Submission? you will not be able to edit it further")) { 
                    $.ajax({
                        url: $(this).attr('action'),
                         data: $(this).serializeArray().concat({ name: "editor_details", value: desc }),
                       // data : $(this).serialize() + "&editor_details="+desc,
                        type: 'POST',
                        cache: false,
                        success: function(data) {
                            data = JSON.parse(data);
                            //window.location.replace("{{ route('admin.officeorder.index') }}");
                            var printfinal = ckePrint();
                            window.location.replace("{{ route('admin.officeorder.index') }}");
                        },
                            error: function(xhr, status, error){
                                $("#errorMessageWithdraw").fadeIn(300);
                                if (xhr.status === 422) {
                                var errorMessage = xhr.responseJSON && xhr.responseJSON.message ? xhr.responseJSON.message : 'Unknown Error';
                                $('#errorMessageWithdraw').append('<span class="alert alert-danger ">'+errorMessage+'</span>')      
                            }else{
				// $.each(xhr.responseJSON.error,function(key,value){
				// 	$('#errorMessageWithdraw').append('<span class="alert alert-danger ">'+value+'</span>')
				// 	});

                }
    
                    setTimeout(function() {
                                $(".alert").fadeOut(300);
                            }, 2000);
                
                            },
                    });
             
                    }
            });
                
    
                $(document).on("click",'.final-submit', {
                    officeorderid: '{{ $training->officeOrder->id }}'
                }, function(e) {
                    e.preventDefault();
                    var desc = CKEDITOR.instances.editor.getData();
                    var office_orderidp = $("#moffice_orderid").val();
                    var office_orderidd = $(".view-draft").attr('data-officeorderid');
                    var office_orderid = (office_orderidd == 'undefined') ? office_orderidd : office_orderidp;
                    var data = {
                        'office_order_id': e.data.officeorderid,
                        'editor_details': desc,
                        '_token': "{{ csrf_token() }}"
                    };
                
                        if (confirm("Confirm Submission? you will not be able to edit it further")) { 
                    $.ajax({
                        url: '{{ route('admin.officeorder.savefinalcorrigendum')}}',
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
                }
              
            });

                //   for print 
                function ckePrint() {
                    var i = CKEDITOR.instances.editor;
                    i.execCommand('print');

                    // CKEDITOR.plugins.print = {
                    //     exec: function(editor) {
                    //         editor.execCommand('exportPdf');
                    //     }
                    // };
                }

                ///  for editor clear data
                function CKupdate(){
                            for ( instance in CKEDITOR.instances ){
                                CKEDITOR.instances.editor.updateElement();
                            }
                            CKEDITOR.instances.editor.setData('hello');
                        }            
            </script>
        @endpush
