<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Reimbursement PDF</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 13px;
            margin: 25px;
            color: #333;
        }
        /* PAGE HEADER */
        .gov-header {
            text-align: center;
            line-height: 1.4;
            margin-bottom: 25px;
            border-bottom: 2px solid #0d6efd;
            padding-bottom: 10px;
        }
        .gov-header strong {
            font-size: 14px;
        }
        .employee-box {
            background: #f8f9fa;
            border-left: 5px solid #0d6efd;
            padding: 10px 12px;
            margin-bottom: 18px;
            border-radius: 4px;
        }
        /* CARD */
        .card {
            border: 1px solid #d0d7de;
            border-radius: 6px;
            overflow: hidden;
            margin-top: 10px;
        }
        .card-header {
            background: #0d6efd;
            color: #fff;
            padding: 10px 15px;
            font-size: 14px;
            font-weight: bold;
        }
        .row {
            display: table;
            width: 100%;
        }
        .col {
            display: table-cell;
            padding: 3px 8px;
            vertical-align: middle;
            font-size: 13px;
        }
        .badge {
            background: #fff;
            padding: 4px 6px;
            border-radius: 4px;
            font-size: 12px;
            border: 1px solid #ccc;
        }
        .status-success {
            background: #198754;
            color: #fff !important;
        }
        .status-warning {
            background: #ffc107;
            color: #000 !important;
        }
        /* PROGRESS */
        .progress-container {
            padding: 12px 15px;
            background: #f8f9fa;
        }
        .progress {
            height: 14px;
            background: #e9ecef;
            border-radius: 5px;
            overflow: hidden;
            margin-top: 6px;
        }
        .progress-bar {
            height: 14px;
        }
        /* TABLE */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 5px;
        }
        th {
            padding: 9px;
            background: #e7f1ff;
            border: 1px solid #cbd5e1;
            font-size: 13px;
        }
        td {
            padding: 8px;
            border: 1px solid #d0d7de;
        }
        .text-right {
            text-align: right;
        }
        .footer {
            background: #f8f9fa;
            padding: 10px;
            border-top: 1px solid #ccc;
            text-align: right;
            font-size: 14px;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <!-- GOVERNMENT HEADER -->
    <div class="gov-header">
        <strong>भारत सरकार / Government of India</strong><br>
        <strong>इलेक्ट्रॉनिक्स और सूचना प्रौद्योगिकी मंत्रालय / Ministry of Electronics and IT</strong><br>
        <strong>राष्ट्रीय सूचना-विज्ञान केंद्र / National Informatics Centre</strong><br>
        <strong>प्रशिक्षण प्रभाग / Training Division</strong><br>
        <strong>A-Block, CGO Complex, Lodhi Road, New Delhi - 110003</strong>
    </div>
    <!-- EMPLOYEE DETAILS -->
    <div class="employee-box">
        <div><strong>{{ $userDigital->emp_title }} {{ $userDigital->fullname }}</strong>
            [{{ $userDigital->empcode }}], {{ $userDigital->designation }}</div>
        <div><strong>Place of Posting & State:</strong>
            {{ $userDigital->place_of_posting }}, {{ $userDigital->state }}
        </div>
    </div>
    <!-- MAIN CARD -->
    <div class="card">
        <!-- HEADER SUMMARY -->
        <div class="card-header">Reimbursement Summary</div>
        <div class="row" style="padding: 12px;">
            <div class="col">
                <strong>Selected Courses:</strong>
                <span class="badge">{{ $reimbursement->reimbursementCourse->count() }}</span>
            </div>
            <div class="col">
                <strong>Maximum Allowed:</strong>
                <span class="badge">₹ 50,000</span>
            </div>
            <div class="col">
                <strong>Remaining:</strong>
                <span class="badge"
                    style="color:{{ (50000 - $reimbursement->reimbursementCourse->sum('course_fee')) < 0 ? 'red' : 'black' }}">
                    ₹ {{ 50000 - $reimbursement->reimbursementCourse->sum('course_fee') }}
                </span>
            </div>
            <div class="col">
                <strong>Status:</strong>
                <span class="badge 
                    {{ $reimbursement->approved_status == 1 ? 'status-success' : 'status-warning' }}">
                    {{ $reimbursement->approved_status == 1 ? 'Approved' : 'Pending at NIC HQ' }}
                </span>
            </div>
        </div>
        <!-- PROGRESS BAR SECTION -->
        @php
        $total = $reimbursement->reimbursementCourse->sum('course_fee');
        $percent = min(($total / 50000) * 100, 100);
        @endphp
        <div class="progress-container">
            <strong>Budget Usage</strong>
            <div class="progress">
                <div class="progress-bar"
                    style="width: {{ $percent }}%; 
                            background: {{ $percent >= 100 ? '#dc3545' : '#198754' }};">
                </div>
            </div>
            <small>Used ₹{{ $total }} out of ₹50,000</small>
        </div>
        <!-- TABLE -->
        <table>
            <thead>
                <tr>
                    <th style="width:40px;">#</th>
                    <th>Course Name</th>
                    <th>Platform Name</th>
                    <th class="text-right">Fees (₹)</th>
                </tr>
            </thead>
            <tbody>
                @foreach($reimbursement->reimbursementCourse as $course)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $course->course_name }}</td>
                    <td>{{ $course->platform }}</td>
                    <td class="text-right">₹ {{ $course->course_fee }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <!-- TOTAL FOOTER -->
        <div class="footer">
            Total Fees: ₹ {{ $total }}
        </div>
    </div>
</body>
</html>