@extends('backend.layouts.app')
@section('title', __('labels.backend.reimbursement.title').' | '.app_name())
@push('after-styles')
<style>
    .color-red {
        color: red;
    }

    .nav-tabs .nav-link.active,
    .nav-tabs .nav-link.active:focus {
        color: #fff;
        background: #da2d29;
    }
</style>
<style>
    /* Hide print header on screen */
    #print-header {
        display: none;
    }

    .new-highlight {
        box-shadow: 0 0 8px rgba(220, 53, 69, 0.6);
        border-width: 2px;
    }

    /* Print styles */
    @media print {
        body * {
            visibility: hidden;
        }

        #print-header,
        #print-header * {
            visibility: visible;
        }

        .row,
        .row * {
            visibility: visible;
        }

        #print-header {
            display: block;
            position: relative;
            margin-bottom: 15px;
        }

        button {
            display: none !important;
        }
    }
</style>
<link rel="stylesheet" type="text/css" href="{{asset('plugins/bootstrap-tagsinput/bootstrap-tagsinput.css')}}">
@endpush
@section('content')
<div class="card">
    <div class="card-header d-inline">
        <!-- <h3 class="page-title d-inline">Select Online Courses ({{$currentFY->name}})-<span class="ts-s">Total 10 courses may be selected from all domains. Total fee should not exceed Rs. 50,000/</span></h3> -->
        <h3 class="page-title d-inline">
            Select Online Courses ({{$currentFY->name}})
        </h3>
        <a href="{{ route('admin.show.dir.file', ['dirname' => 'online_course', 'filename' => 'list_of_courses.pdf']) }}"
            class="btn btn-sm btn-outline-primary float-right mr-2"
            download="list_of_courses.pdf">
            <i class="fa fa-file-pdf-o" style="font-size:12px;color:red"></i>
            Course List
        </a>
        @if($reimbursement->approved_status === 1)
        <a href="{{ route('admin.show.dir.file', ['dirname' => 'online_course', 'filename' => 'office_order_regarding_consumption_of_online_courses_and_reimbursement_of_fees_reg.pdf']) }}"
            class="btn btn-sm btn-outline-danger float-right mr-2"
            download="Office Order regarding consumption of online courses and reimbursement of fees(2025-2026).pdf">
            <i class="fa fa-file-pdf-o" style="font-size:12px;color:red"></i>
            Office Order regarding consumption..
            <span class="badge badge-warning ml-1">NEW</span>
        </a>
        @endif
        <p class="small text-muted mb-2">
            <strong>Note:</strong> Total 10 courses may be selected from all domains. Total fee should not exceed Rs. 50,000/. Please include all the courses in a single request.
            {!! ($reimbursement->final_submit > 0)
            ? '<strong>Procure courses after approval order.</strong>'
            : ''
            !!}
        </p>
    </div>
    <div class="card-body">
        <!-- Message Show  -->
        <div class="card-body">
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
            @if(
            featureEnabled('onlinecourse') &&
            (
            $reimbursement->reimbursementCourse->count() === 0 ||
            $reimbursement->final_submit == 0
            )
            )
            {{-- @if($reimbursement->reimbursementCourse->count() === 0 || $reimbursement->final_submit==0 ) --}}
            {{ html()->form('POST',route('admin.reimburse.store'))->class('form-horizontal reimburse')->id('reimburse')->open() }}
            <div class="row">
                <input type="hidden" value="{{$reimbursement->id }}" name="reimbursement_id">
                <div class="col-4 col-lg-4 form-group selectpicker ">
                    <label for="domin_id" class="require">Select Domain</label>
                    <select class="form-control domain" id="domain_id" name="domain_ids[]" data-toggle="dropdown" multiple="multiple" title="Select Domain" data-live-search="true" data-actions-box="true" required>
                        @forelse($alldomain as $domain)
                        <option value="{{$domain}}">{{$domain}}</option>
                        @empty
                        <option disabled>No available</option>
                        @endforelse
                    </select>
                    <small class="text-danger d-none" id="domain_error">
                        Please select at least one domain
                    </small>
                </div>
                <div class="col-8 col-lg-8 form-group selectpicker d-none" id="course_box">
                    <label for="course_id" class="require">Select up to 10 Courses</label>
                    <select class="form-control course" id="course_id" name="course_ids[]" data-toggle="dropdown" multiple="multiple" title="Select course" data-live-search="true" data-actions-box="true" required>
                        @forelse($alldomain as $domain)
                        <option value="{{$domain}}">{{$domain}}</option>
                        @empty
                        <option disabled>No available</option>
                        @endforelse
                    </select>
                    <small class="text-danger d-none" id="course_error">
                        Please select at least one course
                    </small>
                </div>
            </div>
            <div class="row">
                <div class="col-12 mt-3 d-none" id="fees_box">
                    <div class="shadow-sm border-0">
                        <!-- <div class="card-header bg-primary text-white">
                            <h6 class="mb-0">Selected Courses <span class="badge bg-light text-dark" id="course_count">0</span></h6>
                        </div> -->
                        <div class="card-header bg-primary text-white">
                            <div class="row align-items-center">
                                <!-- Column 1 -->
                                <div class="col-4 d-flex align-items-center gap-2">
                                    <h6 class="mb-0">Selected Courses</h6>
                                    <span class="badge bg-light text-dark ml-1" id="course_count">0</span>
                                </div>
                                <!-- Column 2 -->
                                <!-- <div class="col-4 text-center">
                                    <small class="mb-0">
                                        <strong>Maximum Allowed:</strong> ₹ 50,000
                                    </small>
                                </div> -->
                                <div class="col-4 d-flex align-items-center gap-2">
                                    <h6 class="mb-0">Maximum Allowed:</h6>
                                    <span class="badge bg-light text-dark ml-1">₹ 50,000</span>
                                </div>
                                <!-- Column 3 -->
                                <!-- <div class="col-4 text-right">
                                    <small class="mb-0">
                                       <h6 class="mb-0">Remaining :</h6>
                                    <span class="badge bg-light text-dark ml-1" id="remaining_balance">0</span>
                                    </small>
                                </div> -->
                                <div class="col-4 d-flex align-items-center gap-2">
                                    <h6 class="mb-0">Remaining :</h6>
                                    <span class="badge bg-light text-dark ml-1" id="remaining_balance">0</span>
                                </div>
                            </div>
                        </div>
                        <div class="card-body p-0">
                            <table class="table table-striped table-hover mb-0">
                                <thead class="table-primary">
                                    <tr>
                                        <th style="width: 50px;">#</th>
                                        <th>Course Name</th>
                                        <th>Plateform Name</th>
                                        <th class="text-end">Fees (₹)</th>
                                    </tr>
                                </thead>
                                <tbody id="fees_breakdown"></tbody>
                            </table>
                        </div>
                        <div class="card-footer bg-light text-right">
                            <h6 class="mb-0">
                                Total Fees:
                                <span class="float-end fw-bold text-success" id="total_fee_show">₹ 0</span>
                            </h6>
                        </div>
                    </div>
                    <input type="hidden" name="total_fees" id="total_fees">
                </div>
            </div>
            <div class="form-group row justify-content-center mt-3 d-none" id="submitForm">
                <div class="col-12 text-center">
                    <button class="btn btn-info text-center buttons " type="submit" id="submitBtn" style="background-color: #17a2b8"
                        id="generate_button" onclick="return confirmSubmit();" disabled>Submit</button>
                </div>
            </div>
            {{ html()->form()->close() }}
            @elseif($reimbursement->final_submit === 0)
            {{-- FEATURE DISABLED MESSAGE --}}
            <div class="alert alert-warning text-center mt-4">
                <strong>Form submission is closed now.</strong><br>
                Please contact the administrator for more information.
            </div>
            @endif
            @if($reimbursement->reimbursementCourse->count() > 0 && $reimbursement->final_submit > 0)
            <div class="row">
                <div class="col-12 mt-3 ">
                    <div class="shadow-sm border-0">
                        <!-- <div class="card-header bg-primary text-white">
                            <h6 class="mb-0">Selected Courses <span class="badge bg-light text-dark" id="course_count">0</span></h6>
                        </div> -->
                        <!-- PRINT HEADER (Hidden on screen, visible on print) -->
                        <div id="print-header">
                            <h4 class="text-center mb-2">Online Course Details({{$currentFY->name}})</h4>
                            <table style="width:100%; font-size:14px;">
                                <tr>
                                    <td><strong>Name:</strong> {{ $reimbursement->user->name }}</td>
                                    <td><strong>Employee Code:</strong> {{ $reimbursement->user->emp_code }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Designation:</strong> {{ $reimbursement?->user?->userDigital->designation }}</td>
                                    <td><strong>Place of Posting:</strong> {{ $reimbursement?->user?->userDigital->place_of_posting }}</td>
                                </tr>
                            </table>
                            <hr>
                        </div>
                        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                            <div class="row align-items-center">
                                <!-- Column 1 -->
                                <div class="col-2 d-flex align-items-center gap-2">
                                    <h6 class="mb-0">Selected Courses</h6>
                                    <span class="badge bg-light text-dark ml-1">{{ $reimbursement->reimbursementCourse->count() }}</span>
                                </div>
                                <!-- Column 2 -->
                                <div class="col-3 d-flex align-items-center gap-2">
                                    <h6 class="mb-0">Maximum Allowed:</h6>
                                    <span class="badge bg-light text-dark ml-1">₹ 50,000</span>
                                </div>
                                <!-- Column 3 -->
                                <div class="col-3 d-flex align-items-center gap-2">
                                    <h6 class="mb-0">Remaining :</h6>
                                    <span class="badge bg-light  ml-1 {{ (50000 - $reimbursement->reimbursementCourse->sum('course_fee')) < 0 ? 'text-danger' : 'text-dark' }}">
                                        ₹ {{ 50000 - $reimbursement->reimbursementCourse->sum('course_fee') }}</span>
                                </div>
                                <div class="col-2 d-flex align-items-center gap-2">
                                    <!-- Approved status inline -->
                                    <h6 class="mb-0">
                                        <strong>Status: </strong>
                                        <span class="badge {{ $reimbursement->approved_status == 1 ? 'bg-success' : 'bg-warning text-dark' }} ms-1">
                                            {{ $reimbursement->approved_status == 1 ? 'Approved' : 'Pending at NIC HQ' }}
                                        </span>
                                    </h6>
                                </div>
                                <div class="col-2  align-items-center gap-2 text-right">
                                    <button onclick="window.print()" class="btn btn-light btn-sm ms-3 float-right">
                                        <i class="fa fa-print"></i> Print PDF
                                    </button>
                                </div>
                            </div>
                        </div>
                        <!-- PROGRESS BAR -->
                        @php
                        $total = $reimbursement->reimbursementCourse->sum('course_fee');
                        $percent = min(($total / 50000) * 100, 100);
                        @endphp
                        <div class="px-4 py-3">
                            <label class="fw-bold">Budget Usage</label>
                            <div class="progress" style="height: 12px;">
                                <div class="progress-bar {{ $percent >= 100 ? 'bg-danger' : 'bg-success' }}"
                                    role="progressbar" style="width: {{ $percent }}%;">
                                </div>
                            </div>
                            <small class="text-muted">Used ₹{{ $total }} out of ₹50,000</small>
                        </div>
                        <div class="col-md-4 ms-auto">
                            <div class="card shadow-sm border-0">
                                <div class="card-body p-3">
                                    <h6 class="fw-bold text-primary mb-2">
                                        <i class="fa fa-key"></i> VC Code Entry
                                    </h6>
                                    <p class="text-muted small mb-3">
                                        Please enter the VC Code to enable
                                        <strong>Supporting Documents & Payment Details</strong>.
                                    </p>
                                    {{ html()->form('POST', route('admin.reimburse.vcc.update', $reimbursement->id))
                                    ->class('d-flex flex-column gap-2')
                                    ->open() }}
                                    <div class="input-group input-group-sm">
                                        <span class="input-group-text bg-dark text-white">VC</span>
                                        <input type="text"
                                            name="vc_code"
                                            class="form-control"
                                            placeholder="Enter VC Code"
                                            value="{{ $reimbursement->vc_code }}"
                                            required>
                                    </div>

                                    <button type="submit" class="btn btn-dark btn-sm w-100 mt-2">
                                        <i class="fa fa-save"></i> Save VC Code
                                    </button>
                                    {{ html()->form()->close() }}
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-body p-0">
                        <table class="table table-striped table-hover mb-0">
                            <thead class="table-primary">
                                <tr>
                                    <th style="width: 50px;">#</th>
                                    <th>Course Name</th>
                                    <th>Plateform Name</th>
                                    <th class="text-end">Fee (₹)</th>
                                    <th style="width: 34%;">Fee Receipt & Completion Certificate</th>
                                </tr>
                            </thead>
                            <tbody>

                                @foreach($reimbursement->reimbursementCourse as $course)
                                <tr>
                                    <td>{{$loop->iteration}}</td>
                                    <td>{{$course->course_name}}</td>
                                    <td>{{$course->platform}}</td>
                                    <td>₹ {{$course->course_fee}}</td>
                                    <td>
                                        @if(!empty($reimbursement->vc_code))

                                        @php

                                        $pivot = $course->pivot;
                                        $documentsUploaded = !empty($pivot->fee_receipt)
                                        || !empty($pivot->course_certificate)
                                        || !empty($pivot->fees_paid);

                                        $doc_check = App\Models\ReimbursementDocument::where(
                                        'reimbursement_course_id',
                                        $course->pivot->id
                                        )->first();

                                       
                                            $pivot = $course->pivot;

                                            $document = \App\Models\ReimbursementDocument::where(
                                                'reimbursement_course_id',
                                                $pivot->id
                                            )->first();
                                       

                                        @endphp

                                        {{-- ✅ If Documents Already Uploaded --}}
                                        {{-- ============================= --}}
                                        {{-- IF DOCUMENT ALREADY UPLOADED --}}
                                        {{-- ============================= --}}
                                        @if($document)

                                        <div class="border rounded p-3 bg-light">

                                            <h6 class="text-success mb-3">
                                                <i class="fa fa-check-circle"></i> Uploaded
                                            </h6>

                                            <div class="row">
                                                <div class="col-md-6 mb-2">
                                                    <p class="mb-1"><strong>Bill No:</strong> {{ $document->bill_no }}</p>
                                                </div>
                                                <div class="col-md-6 mb-2">
                                                    <p class="mb-1"><strong>Bill Date:</strong> {{ $document->bill_date }}</p>
                                                </div>
                                                <div class="col-md-6 mb-0">
                                                    <p><strong>Fees Paid:</strong> ₹ {{ number_format($document->fee_paid, 2) }}</p>
                                                </div>

                                                <div class="col-md-6 mb-0">
                                                    <p><strong>Fee Receipt:</strong> @if($document->receipt_file)

                                                        <a href="{{ route('admin.receiptfile-view', ['receiptfile_id' => base64_encode($document->id)]) }}"
                                                            target="_blank"
                                                            class="text-danger me-3">
                                                            <i class="fa fa-file-pdf fa-2x"></i>
                                                        </a>
                                                        @endif
                                                    </p>
                                                </div>

                                                <div class="col-md-6 mb-0">
                                                    <p><strong>Completion Certificate:</strong> @if($document->certificate_file)
                                                        <a href="{{ route('admin.certificatefile-view', ['certificatefile_id' => base64_encode($document->id)]) }}"
                                                            target="_blank"
                                                            class="text-warning">
                                                            <i class="fa fa-file-pdf fa-2x"></i>
                                                        </a>
                                                        @endif
                                                    </p>
                                                </div>
                                            </div>

                                            {{-- View Icons --}}
                                            <div class="mb-2">
                                                <button class="btn btn-sm btn-outline-primary ms-3"
                                                    onclick="toggleEditForm({{ $pivot->id }})">
                                                    Update
                                                </button>
                                            </div>

                                            {{-- UPDATE FORM --}}
                                            <div id="edit-form-{{ $pivot->id }}" class="d-none mt-2">

                                                <form method="POST"
                                                    action="{{ route('admin.reimburse.documents.update', $pivot->id) }}"
                                                    enctype="multipart/form-data">
                                                    @csrf

                                                    <div class="row">

                                                        <div class="col-md-6 mb-2">
                                                            <label>Bill No</label>
                                                            <input type="text"
                                                                name="bill_no"
                                                                value="{{ $document->bill_no }}"
                                                                class="form-control form-control-sm">
                                                        </div>

                                                        <div class="col-md-6 mb-2">
                                                            <label>Bill Date</label>
                                                            <input type="date"
                                                                name="bill_date"
                                                                value="{{ $document->bill_date }}"
                                                                class="form-control form-control-sm">
                                                        </div>

                                                        <div class="col-md-6 mb-2">
                                                            <label>Fee Receipt (PDF)</label>
                                                            <input type="file"
                                                                name="fee_receipt"
                                                                accept="application/pdf"
                                                                class="form-control form-control-sm">
                                                        </div>

                                                        <div class="col-md-6 mb-2">
                                                            <label>Completion Certificate</label>
                                                            <input type="file"
                                                                name="course_certificate"
                                                                accept="application/pdf"
                                                                class="form-control form-control-sm">
                                                        </div>

                                                        <div class="col-md-6 mb-2">
                                                            <label>Fees Paid</label>
                                                            <input type="number"
                                                                name="fees_paid"
                                                                value="{{ $document->fee_paid }}"
                                                                step="0.01"
                                                                class="form-control form-control-sm">
                                                        </div>

                                                        <div class="col-md-6 d-flex align-items-end mb-2">
                                                            <button type="submit"
                                                                class="btn btn-success btn-sm w-100">
                                                                Update Documents
                                                            </button>
                                                        </div>

                                                    </div>
                                                </form>
                                            </div>

                                        </div>

                                        {{-- ============================= --}}
                                        {{-- IF NOT UPLOADED --}}
                                        {{-- ============================= --}}
                                        @else

                                        {{-- ✅ Upload Form (Only If Not Uploaded) --}}
                                        {{ html()->form('POST', route('admin.reimburse.documents.store', $pivot->id))
                                            ->attribute('enctype', 'multipart/form-data')
                                            ->class('upload-form')
                                            ->open() }}

                                        @csrf

                                        <div class="p-3 border rounded bg-light">
                                            <div class="row g-3">
                                                <div class="col-md-6">
                                                    <label class="form-label small">Bill/Receipt No.</label>
                                                    <input type="text" name="bill_no" class="form-control" required>
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label small">Bill Date</label>
                                                    <input type="date" name="bill_date" class="form-control" required>
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label small">Fee Receipt (PDF)</label>
                                                    <input type="file" name="fee_receipt" accept="application/pdf" class="form-control" required>
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label small">Fee Paid (₹)</label>
                                                    <input type="number" name="fees_paid" class="form-control" min="0" max="50000" step="0.01" required>
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label small">Completion Certificate (PDF)</label>
                                                    <input type="file" name="course_certificate" accept="application/pdf" class="form-control">
                                                </div>
                                                <div class="col-md-6 d-flex align-items-end">
                                                    <button type="submit" class="btn btn-success btn-sm w-100" id="upbtn">Upload Documents</button>
                                                </div>
                                            </div>
                                        </div>

                                        {{ html()->form()->close() }}

                                        @endif

                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="card-footer bg-light text-right">
                        <h6 class="mb-0">
                            Total Fees:
                            <span class="float-end fw-bold text-success">₹ {{$reimbursement->reimbursementCourse->sum('course_fee')}}</span>
                        </h6>
                    </div>


                    {{-- Acknowledgement Auto Save Form --}}
                    <form id="acknowledgementForm"
                        action="{{ route('admin.reimburse.acknowledgement.update', $reimbursement->id) }}"
                        method="POST"
                        enctype="multipart/form-data">

                        @csrf

                        {{-- Checkbox --}}
                        <div class="form-check mt-3">
                            <input class="form-check-input"
                                type="checkbox"
                                name="upload_acknowledgement"
                                id="upload_acknowledgement"
                                value="1"
                                {{ $reimbursement->upload_acknowledgement ? 'checked' : '' }}>
                            <label class="form-check-label small" for="upload_acknowledgement">
                                I confirm all supporting documents are uploaded. Select the checkbox to download and upload the signed undertaking.
                            </label>
                        </div>

                        {{-- Upload Field --}}
                        <div class="mt-2 {{ $reimbursement->upload_acknowledgement ? '' : 'd-none' }}"
                            id="acknowledgement_upload_section">

                            <input type="file"
                                name="acknowledgement_file"
                                id="acknowledgement_file"
                                class="form-control form-control-sm mt-2"
                                accept=".pdf,.jpg,.jpeg,.png">
                        </div>

                    </form>

                    <div id="ack_success_msg" class="text-success small mt-1 d-none">
                        ✔ Saved successfully
                    </div>

                </div>
            </div>
            @endif
        </div>
    </div>
</div>
</div>
@endsection
@push('after-scripts')
<script>


function toggleEditForm(id){
    let el = document.getElementById('edit-form-'+id);
    el.classList.toggle('d-none');
}


    $('#submitForm').addClass('d-none');

    document.querySelector('input[name="fees_paid"]').addEventListener('input', function() {
        const maxVal = 50000;
        if (parseFloat(this.value) > maxVal) {
            this.value = maxVal;
        }
    });

    $(document).on('submit', '.upload-form', function(e) {

        let acknowledgementChecked = $('#upload_acknowledgement').is(':checked');

        if (!acknowledgementChecked) {
            e.preventDefault();
            alert("You must select the checkbox to download and upload the signed undertaking before uploading documents.");
            return false;
        }
    });




    function confirmSubmit() {
        // return confirm("Confirm Submission? You will not be able to edit it further.");
        return confirm("Confirm Submission? You will not be able to edit it after final submission. Please ensure all courses are included in a single request.");
    }
    $('#reimburse').on('submit', function(e) {
        let domainIds = $('#domain_id').val();
        let courseIds = $('#course_id').val();
        let isValid = true;
        // DOMAIN validation
        if (!domainIds || domainIds.length === 0) {
            $('#domain_error').removeClass('d-none');
            $('#domain_id').closest('.form-group').addClass('has-error');
            isValid = false;
        } else {
            $('#domain_error').addClass('d-none');
        }
        // COURSE validation (only if course box visible)
        if (!$('#course_box').hasClass('d-none')) {
            if (!courseIds || courseIds.length === 0) {
                $('#course_error').removeClass('d-none');
                isValid = false;
            } else {
                $('#course_error').addClass('d-none');
            }
        }
        if (!isValid) {
            e.preventDefault(); // stop submit
            return false;
        }
    });
    $("#domain_id").selectpicker("refresh");
    // $("#course_id").selectpicker("refresh");
    $(document).ready(function() {
        $('#domain_id').change(function() {
            let domain_ids = $(this).val(); // example: ["Data Analytics","Cybersecurity"]
            if (!domain_ids || domain_ids.length === 0) {
                $('#course_box').addClass('d-none');
                $('#fees_box').addClass('d-none');
                $('#course_id').html('');
                return;
            }
            $.ajax({
                url: "{{ route('admin.reimburse.get.courses') }}",
                type: "POST",
                data: {
                    domain_ids: domain_ids,
                    _token: "{{ csrf_token() }}"
                },
                success: function(response) {
                    $('#course_id').empty();
                    $.each(response, function(index, item) {
                        $('#course_id').append(
                            `<option value="${item.id}" data-plateform="${item.platform}" data-fees="${item.course_fee}">${item.course_name} (${item.platform})- (₹ ${item.course_fee})</option>`
                            // `<option value="${item.id}" data-fees="${item.course_fee}">${item.course_name}</option>`
                        );
                    });
                    $('#course_box').removeClass('d-none');
                    $('.course').selectpicker('refresh');
                }
            });
        });
    });
    let maxCourses = 10;
    let maxFee = 50000;
   
    $(document).on('change', '#course_id', function() {
        let selected = $('#course_id option:selected');
        let count = selected.length;
        // Update course count
        $('#course_count').text(count);
        // 🔴 IF NO COURSE SELECTED → HIDE SUBMIT + FEES
        if (count === 0) {
            $('#fees_box').addClass('d-none');
            $('#submitBtn').prop('disabled', true);
            $('#submitForm').addClass('d-none'); // 👈 HIDE SUBMIT BUTTON
            $('#fees_breakdown').html('');
            $('#total_fee_show').text('₹ 0');
            $('#remaining_balance').text('₹ 50,000');
            return;
        }
        // ✅ SHOW SUBMIT BUTTON WHEN COURSE SELECTED
        $('#submitForm').removeClass('d-none');
        let totalFee = 0;
        $('#fees_breakdown').html('');
        // ---- LIMIT 10 COURSES ----
        if (count > maxCourses) {
            alert("You can select maximum 10 courses.");
            $(this).val([]).trigger('change');
            return;
        }
        let index = 1;
        selected.each(function() {
            let fee = parseFloat($(this).data('fees'));
            let plateform = $(this).data('plateform');
            let name = $(this).text();
            totalFee += fee;
            $('#fees_breakdown').append(`
            <tr>
                <td>${index++}</td>
                <td>${name}</td>
                <td>${plateform}</td>
                <td class="text-end">₹ ${fee.toLocaleString()}</td>
            </tr>
        `);
        });
        // ---- TOTAL FEE ----
        $("#total_fee_show").text("₹ " + totalFee.toLocaleString());
        $("#total_fees").val(totalFee);
        // ---- REMAINING ----
        let remaining = maxFee - totalFee;
        if (remaining < 0) remaining = 0;
        $("#remaining_balance").text("₹ " + remaining.toLocaleString());
        // ---- LIMIT ₹50,000 ----
        if (totalFee > maxFee) {
            alert("Total Course Fee cannot be more than ₹ 50,000");
            $(this).val([]).trigger('change');
            return;
        }
        // ✅ ENABLE SUBMIT
        $('#submitBtn').prop('disabled', false);
        $('#fees_box').removeClass('d-none');
    });




    document.addEventListener("DOMContentLoaded", function() {

        const checkbox = document.getElementById('upload_acknowledgement');
        const uploadSection = document.getElementById('acknowledgement_upload_section');
        const fileInput = document.getElementById('acknowledgement_file');
        const form = document.getElementById('acknowledgementForm');
        const successMsg = document.getElementById('ack_success_msg');

        if (!checkbox || !form) return;

        // Checkbox toggle
        checkbox.addEventListener('change', function() {
            const downloadUrl = "{{ asset('assets/acknowledgement.pdf') }}"; // Replace with your PDF
            const link = document.createElement('a');
            link.href = downloadUrl;
            link.download = 'Acknowledgement_Template.pdf'; // suggested filename
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);


            if (this.checked) {
                uploadSection.classList.remove('d-none');
            } else {
                uploadSection.classList.add('d-none');
                if (fileInput) fileInput.value = '';
                autoSave(false);
            }
        });

        // Auto upload when file selected
        if (fileInput) {
            fileInput.addEventListener('change', function() {

                if (fileInput.files.length > 0) {
                    autoSave(true);
                }
            });
        }

        function autoSave(isFileUpload = false) {

            let formData = new FormData(form);

            fetch(form.action, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: formData
                })
                .then(response => response.json())
                .then(data => {

                    if (data.status) {

                        if (isFileUpload) {

                            // Hide upload section after success
                            uploadSection.classList.add('d-none');

                            // Keep checkbox checked
                            checkbox.checked = true;

                            // Clear file input
                            fileInput.value = '';

                            successMsg.innerHTML = "✔ Upload Successful";
                            // ✅ ENABLE VC BUTTON
                            const upBtn = document.getElementById('upbtn');
                            if (upBtn) {
                                upBtn.disabled = false;
                            }


                        } else {
                            successMsg.innerHTML = "✔ Updated Successfully";
                        }

                        successMsg.classList.remove('d-none');

                        setTimeout(() => {
                            successMsg.classList.add('d-none');
                        }, 3000);
                    }
                })
                .catch(error => {
                    console.error('Upload Error:', error);
                });
        }

    });
</script>
@endpush

