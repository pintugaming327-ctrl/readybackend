@extends('backend.layouts.app')
@section('title', __('labels.backend.workorder.title') . ' | ' . app_name())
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

    .btn-info {
        background-color: #17a2b8 !important;
    }

    .btn-block {
        display: inline-flex;
    }
</style>
@endpush

@section('content')
{{ html()->form('POST', route('admin.workorder.saveworkorder', ['workorder' => $latest_work_order]))->class('form-horizontal workorder')->id('workOrder')->open() }}
<div class="card">
    <div class="card-header">
        <h3 class="page-title d-inline">Work Order ({{$financialYear->name}})</h3>
        <div class="float-right">
            <a href="{{ route('admin.workorder.index') }}" class="btn btn-primary ">Back</a>
        </div>
        <div>
            <p class="text-dark lh-1"><strong>Institute/Industry Name:</strong> {{ $institute->name }}<br>
                <strong>Address: </strong> {{ $institute->address }}<br>
                <strong>Phone No.:</strong> {{ $institute->phone }} <strong>Email Id:</strong> {{ $institute->email }}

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
    <div id="errorMessages" class="alert alert-danger d-none">
        <ul id="error-list" class="mb-0"></ul>
    </div>
    @if ($errors->any())
    <div class="alert alert-danger">
        <strong>Whoops! Something went wrong.</strong>
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    {{-- <div id="editor"></div> --}}
    <div class="card-body">
        <div class="row">
            <div class="col-12">
                <input type="hidden" name="institute_id" id="institute_id" value="{{ $institute->id }}">
                <input type="hidden" name="nomination_type" id="nomination_type" value="0">
                <input type="hidden" name="department_id" id="department_id" value="1" data-signing-url="{{ route('admin.officeorder.office-ajax', ['id' => base64_encode(1)]) }}">

                <div class="form-group row">
                    <div class="col-12 col-lg-6 form-group file_no ">
                        {!! Form::label('z', trans('labels.backend.officeorder.fields.fileno'), ['class' => 'control-label require']) !!}
                        {{ html()->text('file_no')
    ->class('form-control require restrictInput')
    ->placeholder(__('labels.backend.officeorder.fields.file_no'))
    ->attribute('maxlength', 500)
    ->required()
    ->autofocus() }}

                        <!-- {{ html()->text('file_no')->class('form-control require restrictInput')->placeholder(__('labels.backend.officeorder.fields.file_no'))->attribute('maxlength', 500)->autofocus() }} -->
                    </div>

                    <div class="col-12 col-lg-6 form-group selectpicker ">
                        <label for="training_id" class="require">Training(s)</label>
                        <select class="form-control training" id="training_id" name="training_ids[]" data-toggle="dropdown" multiple="multiple" title="Select Training" data-live-search="true" data-actions-box="true" required>
                            @forelse($crtTrainings as $training)
                            <option value="{{ $training->id }}" {{ in_array($training->id, $disabledTrainingIds->toArray()) ? 'disabled' : '' }}>{{ $training->title }} ({{ \Carbon\Carbon::parse($training->start_date)->format('d-m-Y') }} to {{ \Carbon\Carbon::parse($training->end_date)->format('d-m-Y') }})</option>
                            @empty
                            <option disabled>No training option available</option>
                            @endforelse
                        </select>
                    </div>
                    <div class="col-12 col-lg-6 form-group  ">
                        <label for="training_copy_id" class="require ">Address to</label>
                        <select class="form-control training_copy_id" id="training_copy_id" name="training_copy_id" required>
                            <option value="">Select address to</option>
                            @forelse($trainingCopies as $trainingCopy)
                            <option value="{{ $trainingCopy->id }}">{{ $trainingCopy->title }}</option>
                            @empty
                            <option disabled>No option available</option>
                            @endforelse
                        </select>
                    </div>
                    <div class="col-12 col-lg-6 form-group">
                        <label for="no_of_participants" class="require">No. of Participants</label>
                        <input class="form-control" type="number" min="1" step="1"
                            name="no_of_participants" id="no_of_participants" required>
                    </div>

                    <div class="col-12 col-lg-6 form-group signing_authority ">
                        {!! Form::label('z', trans('labels.backend.officeorder.fields.signing_authority'), [
                        'class' => 'control-label require',
                        ]) !!}
                        <select class="form-control signing_authority" name="signing_authority" required>
                            <option value="0">Please select</option>
                        </select>
                    </div>

                    <div class="col-12 col-lg-6 form-group faculty ">
                        {!! Form::label('z', trans('labels.backend.workorder.fields.external_coordinator'), [
                        'class' => 'control-label require',
                        ]) !!}
                        <select class="form-control faculty" name="faculty" required>
                            <option value="">Please select</option>
                            @if(!empty($institute->faculty) && count($institute->faculty) > 0)
                            @foreach($institute->faculty as $faculty)
                            <option value="{{ $faculty->id }}">{{ $faculty->name }} ({{$faculty->designation}})</option>
                            @endforeach
                            @else
                            <option value="" disabled>No faculty available</option>
                            @endif
                        </select>
                    </div>
                    <div class="col-12 col-lg-6 form-group ">
                        {!! Form::label('z', trans('labels.backend.workorder.fields.reference'), [
                        'class' => 'control-label require',
                        ]) !!}
                        <select class="form-control" name="reference_type" id="reference" required>
                            <option value="">Please select</option>
                            <option value="1">Letter No.</option>
                            <option value="2">Email Dated</option>
                        </select>
                    </div>
                    <div class="col-12 col-lg-6 form-group " id="reference_show">
                        <div id="reference_letter">
                            {!! Form::label('z', trans('labels.backend.workorder.fields.reference_letter'), [
                            'class' => 'control-label require',
                            ]) !!}
                            <input type="text" name="reference_letter" class="form-control" required>
                        </div>

                        <div id="reference_email_dated">
                            {!! Form::label('z', trans('labels.backend.workorder.fields.reference_email_dated'), [
                            'class' => 'control-label require',
                            ]) !!}
                            <input type="date" name="reference_email_dated" class="form-control" required>
                        </div>
                    </div>
                    <div class="col-12 col-lg-6 form-group ">
                        {!! Form::label('z', trans('labels.backend.workorder.fields.template'), [
                        'class' => 'control-label require',
                        ]) !!}
                        <select class="form-control template" name="template" id="template" required>
                            <option value="">Please select</option>
                            <option value="1">Template for (IIMs/IITs/RRU/HIPA/ASCI)</option>
                            <option value="2">Template for (ATI/GNEC/CEM)</option>
                        </select>
                    </div>



                    <div class="col-12" id="show_template">
                        {{-- Template First Table --}}
                        <div class="template_first" style="display:none;">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th colspan="2">Per Participant Rate</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>{!! Form::label('rate_per_participant', 'Rate per Participant', ['class' => 'control-label require']) !!}</td>
                                        <td><input class="form-control" min="1" step="1" name="rate_per_participant" id="rate_per_participant" type="number" required></td>
                                    </tr>
                                    {{-- GST Option --}}
                                    <tr>
                                        <td class="control-label require">GST Option</td>
                                        <td>
                                            <label>
                                                <input type="radio" class="gst_option gow_gst" name="gst_option" value="0"> Without GST
                                            </label>
                                            <label style="margin-left: 15px;">
                                                <input type="radio" class="gst_option go_gst" name="gst_option" value="1"> With GST
                                            </label>
                                        </td>
                                    </tr>

                                    {{-- GST Percentage (shown only if "With GST" is selected) --}}
                                    <tr id="gst_row" style="display: none;">
                                        <td>{!! Form::label('gst_percentage', 'GST (%)', ['class' => 'control-label require']) !!}</td>
                                        <td>
                                            <input class="form-control" name="gst_percentagef" id="gst_percentagef" type="number" min="0" max="100" step="0.01" placeholder="Enter GST %">
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        {{-- Template 2: Fixed and Variable Items --}}
                        <div class="template_second" style="display:none; padding:20px;">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th colspan="6">Fixed Items</th>
                                    </tr>
                                    <tr>
                                        <th>Item</th>
                                        <th>Rate/day</th>
                                        <th>Quantity</th>
                                        <th>Days</th>
                                        {{-- <th>GST (%)</th> 
                                        <th>Total Amt + GST</th> --}}
                                        <th>Total Amt</th> 
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>Hall/Conference Room</td>
                                        <td><input type="number" class="form-control calc" name="hall_conference_room_cost" id="hall_conference_room_cost"></td>
                                        <td><input type="number" class="form-control qty" name="qty_hall" id="qty_hall" value="1" min="0"></td>
                                        <td><input type="number" class="form-control days" name="days_hall" id="days_hall" value="1" min="1"></td>
                                        {{--<td><input type="number" class="form-control gst" name="gst_hall" id="gst_hall" value="18" min="0"></td>--}}
                                        <td><input type="text" class="form-control total" id="total_hall" readonly></td>
                                    </tr>
                                    <tr>
                                        <td>Executive Rooms</td>
                                        <td><input type="number" class="form-control calc" name="executive_rooms_cost" id="executive_rooms_cost"></td>
                                        <td><input type="number" class="form-control qty" name="qty_exec" id="qty_exec" value="1" min="0"></td>
                                        <td><input type="number" class="form-control days" name="days_exec" id="days_exec" value="1" min="1"></td>
                                        {{--<td><input type="number" class="form-control gst" name="gst_exec" id="gst_exec" value="18" min="0"></td> --}}
                                        <td><input type="text" class="form-control total" id="total_exec" readonly></td>
                                    </tr>
                                </tbody>

                                <thead>
                                    <tr>
                                        <th colspan="6">Variable Items</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>Single Room</td>
                                        <td><input type="number" class="form-control calc" name="single_room_cost" id="single_room_cost"></td>
                                        <td><input type="number" class="form-control qty" name="qty_single" id="qty_single" value="1" min="0"></td>
                                        <td><input type="number" class="form-control days" name="days_single" id="days_single" value="1" min="1"></td>
                                     {{--  <td><input type="number" class="form-control gst" name="gst_single" id="gst_single" value="18" min="0"></td> --}}
                                        <td><input type="text" class="form-control total" id="total_single" readonly></td>
                                    </tr>
                                    <tr>
                                        <td>Double Room</td>
                                        <td><input type="number" class="form-control calc" name="double_room_cost" id="double_room_cost"></td>
                                        <td><input type="number" class="form-control qty" name="qty_double" id="qty_double" value="1" min="0"></td>
                                        <td><input type="number" class="form-control days" name="days_double" id="days_double" value="1" min="1"></td>
                                       {{-- <td><input type="number" class="form-control gst" name="gst_double" id="gst_double" value="18" min="0"></td> --}}
                                        <td><input type="text" class="form-control total" id="total_double" readonly></td>
                                    </tr>
                                    <tr>
                                        <td>Food</td>
                                        <td><input type="number" class="form-control calc" name="food_cost" id="food_cost"></td>
                                        <td><input type="number" class="form-control qty" name="qty_food" id="qty_food" value="1" min="0"></td>
                                        <td><input type="number" class="form-control days" name="days_food" id="days_food" value="1" min="1"></td>
                                       {{-- <td><input type="number" class="form-control gst" name="gst_food" id="gst_food" value="9" min="0"></td> --}}
                                        <td><input type="text" class="form-control total" id="total_food" readonly></td>
                                    </tr>
                                    <tr>
                                        <td>High Tea</td>
                                        <td><input type="number" class="form-control calc" name="high_tea_cost" id="high_tea_cost"></td>
                                        <td><input type="number" class="form-control qty" name="qty_high_tea" id="qty_high_tea" value="1" min="0"></td>
                                        <td><input type="number" class="form-control days" name="days_high_tea" id="days_high_tea" value="1" min="1"></td>
                                       {{-- <td><input type="number" class="form-control gst" name="gst_high_tea" id="gst_high_tea" value="9" min="0"></td> --}}
                                        <td><input type="text" class="form-control total" id="total_high_tea" readonly></td>
                                    </tr>
                                    <tr>
                                        <td>Water Bottle @ Rs. 20</td>
                                        <td><input type="number" class="form-control calc" name="water_bottle_cost" id="water_bottle_cost" value="20" min="15"></td>
                                        <td><input type="number" class="form-control qty" name="qty_water" id="qty_water" value="1" min="0"></td>
                                        <td><input type="number" class="form-control days" name="days_water" id="days_water" value="1" min="1"></td>
                                        {{-- <td><input type="number" class="form-control gst" name="gst_water" id="gst_water" value="9" min="0"></td> --}}
                                        <td><input type="text" class="form-control total" id="total_water" readonly></td>
                                    </tr>
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th colspan="4" class="text-right">Grand Total</th>
                                        <td><input type="text" class="form-control" id="grand_total" name="grand_total" readonly> plus GST as
applicable</td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>

                </div>
                <p class="id" style="display:none"></p>
                <input type="hidden" name="lastid" value="" class="id">

                <div class="form-group row justify-content-center">
                    @if($latest_work_order->workorderlog()->count() > 0)
                    <a href="#"
                        class="btn btn-primary view-draft"
                        style="margin-right: 10px;"
                        data-url="{{ route('admin.workorder.loaddraft', ['workOrder' => $latest_work_order]) }}">
                        Load Previous Draft
                    </a>
                    @endif

                    <input class="btn btn-info text-center buttons"
                        type="submit"
                        style="background-color: #17a2b8"
                        id="generate_button"
                        value="Submit">
                </div>



                <div class="form-group row justify-content-center " id="showViewBt">
                    <!-- @if (!empty($trainingModel->officeOrder) && !$trainingModel->officeOrder->officeorderlog->isEmpty())
            <a href="#" class="btn btn-primary view-draft" id="view-draft"
                data-url="{{ route('admin.officeorder.loaddraft', ['officeOrder' => $trainingModel->officeOrder]) }}"
                data-officeorderid="{{ $trainingModel->officeOrder->id }}"
                data-officeorderLogid="{{ $trainingModel->officeOrder->id }}">Load Previous Draft</a>
            @endif -->
                </div>
            </div>
            {{ html()->form()->close() }}
            <!--  Open editor Model -->
            <!--  Work Order  Model  -->
            <div class="modal workorderModel" id="workorderModel">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <!-- Modal Header -->
                        <div class="modal-header">
                            <h4 class="modal-title">Work Order : <span id="training_name"></span> </h4>
                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                        </div>
                        <!-- Modal body -->
                        <div class="modal-body col-12">
                            <div class="overlay"></div>
                            <div class="alert " id="responseMsgWorkOrder"></div>
                            <div class="alert " id="validMsgCorrugendumMail"></div>
                            <form action="{{route('admin.workorder.submit.draft')}}" method="POST" id="workOrderForm" enctype="multipart/form-data">
                                @csrf
                                <input type="hidden" name="work_order_id" id="work_order_id" value="{{$latest_work_order->id}}">

                                <div id="editor_workorder"></div>

                        </div>
                        <!-- Modal footer -->
                        <!-- <div class="modal-footer d-flex justify-content-center">

                <button type="button" class="btn btn-info" id="workOrderFinal">Final Submit</button>
                <button type="submit" class="btn btn-info" id="workOrderSubmit">Submit</button>
                <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
            </div> -->
                        <div class="modal-footer w-100 d-flex justify-content-between align-items-center">
                            <div class="mx-auto">
                                <span id="loadWorkOrderLog"></span>
                                <button type="button" class="btn btn-info final-submit" id="workOrderFinal">Final Submit</button>
                                <button type="submit" class="btn btn-info" id="workOrderSubmit">Submit</button>
                            </div>
                            <div>
                                <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                            </div>
                        </div>
                        </form>
                    </div>
                </div>
            </div>
            <!-- <div class="overlay">
        <div class="cv-spinner">
            <span class="spinner"></span>
        </div>
    </div> -->
            <!-- <div id="progress-bar" style="width: 100%; background-color: #ddd; margin-top: 20px; display: none;">
    <div id="progress" style="width: 0%; height: 30px; background-color: #4CAF50;"></div>
</div> -->
            <div class="progress" style="display: none;">
                <div class="progress-bar" role="progressbar" style="width: 0%;" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>
                <span class="progress-percent" style="position: absolute; right: 10px; font-weight: bold;">0%</span>
            </div>

            @endsection
            @push('after-scripts')
            {{-- <script src="//cdn.ckeditor.com/4.5.4/full/ckeditor.js"></script> --}}
            <script src="{{ asset('assets/plugins/ckeditor/ckeditor.js') }}"></script>
            <script src="{{ asset('plugins/bootstrap-tagsinput/bootstrap-tagsinput.js') }}"></script>
            <script type="text/javascript">
                // document.querySelector('form').addEventListener('submit', function(e) {
                //     var facultySelect = document.querySelector('.faculty');
                //     if (facultySelect.options.length <= 1 || facultySelect.value === "none") {
                //         alert('No faculty available. Cannot proceed.');
                //         e.preventDefault(); // Stop form submission
                //     }
                // });

                ////  Gst option for template  one 
                $(function() {
                    const $gstRow = $('#gst_row');
                    const $gstOption = $('.gst_option');
                    const $gstInput = $('#gst_percentagef');

                    function toggleGstField() {
                        const selected = $gstOption.filter(':checked').val();
                        if (selected === '1') {
                            $gstRow.stop(true, true).slideDown(150);
                        } else {
                            $gstRow.stop(true, true).slideUp(150);
                            $gstInput.val('');
                            $gstInput.prop('required', false);
                        }
                    }

                    // Initial call
                    toggleGstField();

                    // Event binding using delegation in case loaded later
                    $(document).on('change', '.gst_option', toggleGstField);
                });

                $(document).on("input", "input[type=number]", function() {
                    this.value = this.value.replace(/[^0-9]/g, '');
                });
                $(document).ready(function() {
                    // Initially hide both fields and remove 'required'
                    $('#reference_letter').hide().find('input').prop('required', false).val('');
                    $('#reference_email_dated').hide().find('input').prop('required', false).val('');

                    $('#reference').on('change', function() {
                        const selected = $(this).val();

                        if (selected === '1') {
                            // Show Letter No., hide and clear Email Dated
                            $('#reference_letter').show().find('input').prop('required', true);
                            $('#reference_email_dated')
                                .hide()
                                .find('input')
                                .prop('required', false)
                                .val('');
                        } else if (selected === '2') {
                            // Show Email Dated, hide and clear Letter No.
                            $('#reference_email_dated').show().find('input').prop('required', true);
                            $('#reference_letter')
                                .hide()
                                .find('input')
                                .prop('required', false)
                                .val('');
                        } else {
                            // Hide and clear both
                            $('#reference_letter').hide().find('input').prop('required', false).val('');
                            $('#reference_email_dated').hide().find('input').prop('required', false).val('');
                        }
                    });
                    //////   code for template
                    function toggleTemplates() {
                        const selected = $('#template').val();
                        if (selected === '1') {
                            $('.template_first').show().find('input').prop('required', true);
                            $('.template_second').hide().find('input').prop('required', false).val('');
                            // Ensure values are set correctly
                            $('input[name="gst_option"]').each(function(index, elem) {
                                if ($(elem).hasClass('gow_gst')) {
                                    $(elem).attr('value', '0');
                                } else if ($(elem).hasClass('go_gst')) {
                                    $(elem).attr('value', '1');
                                }
                            });
                        } else if (selected === '2') {
                            $('.template_second').show().find('input').prop('required', true);
                            $('.template_first').hide().find('input').prop('required', false).val('');
                            /// Ensure values are set correctly
                            $('input[name="gst_option"]').each(function(index, elem) {
                                if ($(elem).hasClass('gow_gst')) {
                                    $(elem).attr('value', '0');
                                } else if ($(elem).hasClass('go_gst')) {
                                    $(elem).attr('value', '1');
                                }
                            });
                        } else {
                            $('.template_first, .template_second').hide().find('input').prop('required', false).val('');
                        }
                    }

                    function updateTotals() {
                        let grandTotal = 0;

                        $('table.table-bordered tbody tr').each(function() {
                            const $row = $(this);
                            const rate = parseFloat($row.find('.calc').val());
                            const qty = parseFloat($row.find('.qty').val());
                            const days = parseFloat($row.find('.days').val());
                             const gstPercent = parseFloat($row.find('.gst').val());

                            // if (isNaN(rate) || isNaN(qty) || isNaN(days) || isNaN(gstPercent)) {
                            if (isNaN(rate) || isNaN(qty) || isNaN(days)) {
                                $row.find('.total').val('');
                                return; // skip this row if any value is invalid
                            }

                            const baseAmount = rate * qty * days;
                            const gstAmount = (gstPercent / 100) * baseAmount;
                            // const totalWithGst = baseAmount + gstAmount;
                            const totalWithGst = baseAmount;

                            $row.find('.total').val(totalWithGst.toFixed(2));

                            grandTotal += totalWithGst;
                        });

                        $('#grand_total').val(grandTotal.toFixed(2));
                    }

                    $(document).ready(function() {
                        // Trigger calculation on input changes (rate, qty, days, gst)
                       // $('table.table-bordered').on('input', '.calc, .qty, .days, .gst', updateTotals);
                        $('table.table-bordered').on('input', '.calc, .qty, .days', updateTotals);

                        // Initial calculation on page load
                        updateTotals();
                    });


                    // Event bindings
                    $('#template').on('change', toggleTemplates);
                    $(document).on('input', '.calc, .qty', updateTotals);

                    toggleTemplates();




                    $('#generate_button').prop("disabled", false);
                    $("#no_of_participants").on("input", function() {
                        this.value = this.value.replace(/[^0-9]/g, '');
                    });

                    $("#training_id").selectpicker("refresh");
                    var departmentID = 1;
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
                });
                //------------------  training to search----------------------//
                $(document).ready(function() {
                    $("#coordinator_id").select2();
                    $('#officeorder_editor').on('hidden.bs.modal', function() {
                        $("#responseMsg").html("");
                        if (CKEDITOR.instances.editor) CKEDITOR.instances.editor.destroy()
                    });
                });

                function ckePrint() {
                    var i = CKEDITOR.instances.editor_workorder;
                    i.execCommand('print');
                }

                $('.budget_head').hide();
                $('#training_copy_id').prop('selectedIndex', 0);
                $('#coordinator_id').prop('selectedIndex', 0);
                $('#budget_head').prop('required', false);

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
                            $(this).val(value.replace(/[^0-9.]/g, '')); // Remove non-numeric and non-decimal characters
                        } else {

                            $(this).val(formatCurrency(value));
                        }
                        calculateTotal();
                    });
                    $('#gst_percentage').on('input', function() {
                        const value = $(this).val();
                        if (!/^\d*$/.test(value)) {
                            $(this).val(value.replace(/[^\d]/g, '')); // Remove non-digit characters
                        }
                        calculateTotal();
                    });
                    $('#total_amount').on('keydown', function(e) {
                        e.preventDefault(); // Prevent any key from being pressed
                    });
                });


                /*******Word Order Start */
                $('#workorderModel').on('shown.bs.modal', function(event) {
                    $('#generate_button').prop("disabled", false);
                });
                $(document).on('submit', '#workOrder', function(e) {
                    e.preventDefault();

                    $('#institute_name').html('');
                    $('#work_order_id').val('');
                    $(".overlay").fadeIn(300);

                    var institute = '{{$institute->id}}';
                    var url = "{{route('admin.workorder.saveworkorder',[':institute']) }}";
                    url = url.replace(':institute', institute);

                    // Clear previous validation feedback
                    $('.invalid-feedback').remove();
                    $('.is-invalid').removeClass('is-invalid');

                    $.ajax({
                        url: $(this).attr("action"),
                        data: $(this).serialize(),
                        type: 'POST',
                        cache: false,
                        beforeSend: function() {
                            if (CKEDITOR.instances.editor_workorder) {
                                CKEDITOR.instances.editor_workorder.destroy()
                                $('#editor_workorder').html("");
                            }
                        },
                        success: function(response) {
                            $('#workorderModel').modal('toggle');
                            $('.saveas-submit').prop("disabled", false);
                            $('#workOrderSubmit').prop("disabled", false);
                            $('.final-submit').prop("disabled", false);
                            $('.print-submit').prop("disabled", true);
                            $('#training_name').html(response.trainingdetails);
                            $('#work_order_id').val(response.work_order_id);
                            $('#editor_workorder').html(response.editor);
                            CKEDITOR.replace('editor_workorder', {
                                removeButtons: 'Source',
                            });
                            if (response.workOrder != null) {
                                var loadUrl = "{{ route('admin.workorder.loaddraft', ['workOrder' => ':workOrder']) }}";
                                loadUrl = loadUrl.replace(':workOrder', response.workOrder);
                                $('#loadWorkOrderLog').html(' <a href="#" class="btn btn-primary view-draft" data-url="' +
                                    loadUrl +
                                    '">Load Previous Draft</a>'
                                );

                            } else {
                                $('#loadWorkOrderLog').html('');
                            }
                        },
                        // error: function(xhr) {
                        //     if (xhr.status === 422) {
                        //         let errors = xhr.responseJSON.errors;
                        //         let $errorList = $('#error-list');
                        //         $errorList.empty();
                        //         console.log(errors);
                        //         $.each(errors, function(field, messages) {
                        //             $.each(messages, function(index, message) {
                        //                 $errorList.append('<li>' + message + '</li>');
                        //             });
                        //         });

                        //         $('#errorMessages').removeClass('d-none');
                        //     }
                        // }
                        error: function(xhr) {
                            if (xhr.status === 422) {
                                let old = xhr.responseJSON.old;
                                let errors = xhr.responseJSON.errors;
                                let response = xhr.responseJSON;

                                if (response && response.old) {
                                    let old = response.old;

                                    if (old.file_no !== undefined) {
                                        $('[name="file_no"]').val(old.file_no);
                                    }

                                    // Similarly for others
                                    if (old.template !== undefined) {
                                        $('[name="template"]').val(old.template);
                                    }

                                    if (old.reference_type !== undefined) {
                                        $('[name="reference_type"]').val(old.reference_type).trigger('change');
                                    }

                                    if (old.training_ids !== undefined) {
                                        $('[name="training_ids[]"]').val(old.training_ids).trigger('change');
                                    }

                                    // etc...
                                }

                                // Show validation messages if errors exist
                                if (response.errors) {
                                    $.each(response.errors, function(key, val) {
                                        let field = $(`[name="${key}"]`);
                                        field.addClass('is-invalid');
                                        if (field.next('.invalid-feedback').length === 0) {
                                            field.after(`<div class="invalid-feedback">${val[0]}</div>`);
                                        }
                                    });
                                }
                            }
                        }


                    }).done(function() {
                        setTimeout(function() {
                            $(".overlay").fadeOut(300);
                        }, 500);
                    });
                });

                $('#workOrderForm').on('submit', function(e) {
                    e.preventDefault();

                    $('#generate_button').prop("disabled", false);
                    var editorData = CKEDITOR.instances.editor_workorder.getData();
                    var workorder_id = $('#work_order_id').val();
                    var data = {
                        'editor_details': editorData,
                        'work_order_id': workorder_id,
                        '_token': "{{csrf_token()}}"
                    };
                    $.ajax({
                        url: $(this).attr('action'),
                        type: 'POST',
                        data: data,
                        success: function(response) {
                            $('#generate_button').prop("disabled", false);
                            $('#responseMsgWorkOrder').html("<h5 class='alert alert-success'>Work Order has been saved in draft in successfully</h5>");
                            if (response.workOrder != null) {
                                var loadUrl = "{{ route('admin.workorder.loaddraft', ['workOrder' => ':workOrder']) }}";
                                loadUrl = loadUrl.replace(':workOrder', response.workOrder);
                                $('#loadWorkOrderLog').html(' <a href="#" class="btn btn-primary view-draft" data-url="' +
                                    loadUrl +
                                    '">Load Previous Draft</a>'
                                );

                            } else {
                                $('#loadWorkOrderLog').html('');
                            }
                            fadeOutAlerts();
                        },
                        error: function(xhr, status, error) {

                            $('#generate_button').prop("disabled", false);
                        }

                    });
                });

                $(document).on('click', '.view-draft', function() {
                    $(".overlay").fadeIn(300);
                    var office_orderid = $("#moffice_orderid").val();
                    console.log(office_orderid);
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

                            if ($('#workorderModel').hasClass('show')) {
                                console.log("Modal is open");
                                // $('#workorderModel').modal('hide'); // optionally hide it
                            } else {

                                $('#workorderModel').modal('show');

                            }
                            data = JSON.parse(data);
                            //console.log(data.html);
                            if (CKEDITOR.instances['editor_workorder']) {
                                CKEDITOR.instances['editor_workorder'].destroy(true);
                            }
                            $('#editor_workorder').html(data.html);
                            //CKEDITOR.replace('editor').resize("100%", "100%",true);
                            CKEDITOR.replace('editor_workorder', {
                                removeButtons: 'Source',
                            });
                            //$('#officeorder_editor').modal('toggle');
                            $('.saveas-submit').prop("disabled", false);

                        }
                    }).done(function() {
                        setTimeout(function() {
                            $(".overlay").fadeOut(300);
                        }, 500);
                    });
                });

                /*******Word Order End */
                function fadeOutAlerts() {
                    setTimeout(function() {
                        $('.alert-success, .alert-danger').fadeOut('slow');
                    }, 5000);
                }

                $(".final-submit").on("click", function(e) {
                    e.preventDefault();
                    var desc = CKEDITOR.instances.editor_workorder.getData();
                    var work_order_id = $("#work_order_id").val();
                    var data = {
                        'work_order_id': work_order_id,
                        'editor_details': desc,
                        '_token': "{{ csrf_token() }}"
                    };
                    jQuery.getScript('https://cdn.jsdelivr.net/npm/sweetalert2@11', function() {
                        swal.fire({
                            title: 'Confirm Submission?',
                            text: "you will not be able to edit it further",
                            showCancelButton: true,
                            confirmButtonText: 'Yes',
                        }).then((result) => {
                            if (result.isConfirmed) {
                                $.ajax({
                                    url: "{{ route('admin.workorder.savefinal') }}",
                                    data: data,
                                    type: 'POST',
                                    cache: false,
                                    success: function(response) {
                                        if (typeof response === "object") {
                                            var printfinal = ckePrint();
                                            window.location.replace("{{ route('admin.workorder.index') }}");
                                        } else {
                                            try {
                                                response = JSON.parse(response);
                                                var printfinal = ckePrint();
                                                window.location.replace("{{ route('admin.workorder.index') }}");
                                            } catch (e) {
                                                console.error("Invalid JSON response:", response);
                                            }
                                        }
                                    }
                                });

                            } else if (result.isDenied) {
                                swal.fire('Changes are not saved', '', 'info')
                            }

                        });
                    });
                });
            </script>
            @endpush