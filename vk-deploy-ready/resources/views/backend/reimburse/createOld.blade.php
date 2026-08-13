@extends('backend.layouts.app')
@section('title', __('labels.backend.reimbursement.title') . ' | ' . app_name())
@push('after-styles')
<link rel="stylesheet" href="{{ asset('assets/css/style.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/plugins/YearPicker/yearpicker.css') }}" />
<link rel="stylesheet" type="text/css" href="{{ asset('plugins/bootstrap-tagsinput/bootstrap-tagsinput.css') }}">
<scrip src="{{ asset('assets/js/jquery.min.js') }}">
    </script>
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

        .gradient-header {
            background: linear-gradient(90deg, #004e92, #000428);
            color: #fff;
        }

        .table-hover tbody tr:hover {
            background-color: #f1f7ff !important;
        }
    </style>
    @endpush
    @section('content')
    <div class="card">
        <div class="card-header">
            <h3 class="page-title d-inline">Select Online Courses ({{$currentFY->name}})</h3>
        </div>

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
            @if($reimbursement->reimbursementCourse->count() === 0)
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
            <div class="form-group row justify-content-center d-none" id="submitForm">
                <div class="col-12 text-center">
                    <button class="btn btn-info text-center buttons" type="submit" id="submitBtn" style="background-color: #17a2b8"
                        id="generate_button" onclick="return confirmSubmit();" disabled>Submit</button>
                </div>
            </div>
            {{ html()->form()->close() }}
            @endif
            @if($reimbursement->reimbursementCourse->count() > 0)
            <div class="row">
                <div class="col-12 mt-3 ">
                    <div class="shadow-sm border-0">
                        <!-- <div class="card-header bg-primary text-white">
                            <h6 class="mb-0">Selected Courses <span class="badge bg-light text-dark" id="course_count">0</span></h6>
                        </div> -->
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
                                        <i class="bi bi-printer-fill"></i> Print PDF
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
                            <tbody>
                                @foreach($reimbursement->reimbursementCourse as $course)
                                <tr>
                                    <td>{{$loop->iteration}}</td>
                                    <td>{{$course->course_name}}</td>
                                    <td>{{$course->platform}}</td>
                                    <td>₹ {{$course->course_fee}}</td>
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
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
    </div>
    <!--  Open editor Model -->
    <div class="progress" style="display: none;">
        <div class="progress-bar" role="progressbar" style="width: 0%;" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>
        <span class="progress-percent" style="position: absolute; right: 10px; font-weight: bold;">0%</span>
    </div>


    
    @endsection
    @push('after-scripts')
    <script>
        function confirmSubmit() {
            return confirm("Confirm Submission? You will not be able to edit it further.");
        }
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
                                `<option value="${item.id}" data-plateform="${item.platform}" data-fees="${item.course_fee}">${item.course_name} - (₹ ${item.course_fee})</option>`
                                // `<option value="${item.id}" data-fees="${item.course_fee}">${item.course_name}</option>`
                            );
                        });
                        $('#course_box').removeClass('d-none');
                        $('#submitForm').removeClass('d-none');
                        $('.course').selectpicker('refresh'); // bootstrap-select refresh
                    }
                });
            });
        });
        let maxCourses = 10;
        let maxFee = 50000;
        $(document).on('change', '#course_id', function() {
            let selected = $('#course_id option:selected');
            let totalFee = 0;
            $('#fees_breakdown').html("");
            // ---- COUNT SELECTED ----
            let count = selected.length;
            $('#course_count').text(count);
            if (count === 0) {
                $('#fees_box').addClass('d-none');
                return;
            }
            // ---- LIMIT 10 COURSES ----
            if (count > maxCourses) {
                alert("You can select maximum 10 courses.");
                $(this).val([]).trigger('change');
                // $('#fees_box').addClass('d-none');
                return;
            }
            // ---- APPEND ROWS IN TABLE ----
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
                <td class="text-end ">₹ ${fee.toLocaleString()}</td>
            </tr>
        `);
            });
            // ---- SHOW TOTAL FEE ----
            $("#total_fee_show").text("₹ " + totalFee.toLocaleString());
            $("#total_fees").val(totalFee);
            // Update Remaining Balance
            let remaining = maxFee - totalFee;
            if (remaining < 0) remaining = 0;
            $("#remaining_balance").text("₹ " + remaining.toLocaleString());
            // ---- FEE LIMIT 50,000 ----
            if (totalFee > maxFee) {
                alert("Total Course Fee cannot be more than ₹ 50,000");
                $(this).val([]).trigger('change');
                // $('#fees_box').addClass('d-none');
                return;
            }
            $('#fees_box').removeClass('d-none');
            $('#submitBtn').removeAttr('disabled');
        });
    </script>
    @endpush