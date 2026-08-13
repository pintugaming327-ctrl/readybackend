@php
$total = $reimbursement->reimbursementCourse->sum('course_fee');
$percent = min(($total / 50000) * 100, 100);
@endphp

<div style="font-family:'Times New Roman', serif; font-size:11px; margin:10px; color:#333;">
    <!-- HEADER -->
    <div style="text-align:center; line-height:1.4; margin-bottom:20px; font-family:'Mangal',sans-serif; font-size:12px;">
        <strong>भारत सरकार / Government of India</strong><br>
        <strong>इलेक्ट्रॉनिक्स और सूचना प्रौद्योगिकी मंत्रालय / Ministry of Electronics and IT</strong><br>
        <strong>राष्ट्रीय सूचना-विज्ञान केंद्र / National Informatics Centre</strong><br>
        <strong>प्रशिक्षण प्रभाग / Training Division</strong><br>
        <strong>ए-ब्लॉक, सीजीओ कॉम्प्लेक्स, लोधी रोड, नई दिल्ली-110003/A-Block, CGO Complex, Lodhi Road, New Delhi - 110003</strong>
    </div>
    <!-- MAIN CARD -->
    <div style="border:1px solid #d0d7de; border-radius:6px; padding:0;">
        <!-- CARD HEADER -->
        <div style="padding:10px; text-align:center; font-size:12px; font-weight:bold;">
            Reimbursement Summary
        </div>
        <!-- SUMMARY -->
        <!-- EMPLOYEE + COURSE SUMMARY IN ONE LINE -->
        <!-- EMPLOYEE + COURSE SUMMARY IN ONE LINE (TABLE LAYOUT) -->
        <table style="width:100%; margin-bottom:15px; border-collapse:collapse;font-family:'Times New Roman',serif; font-size:12px; text-align:justify;">
            <tr>
                <!-- LEFT SIDE -->
                <td style="width:60%; vertical-align:top; background:#f8f9fa; padding:10px; border-radius:4px;">
                    <strong>{{ $userDigital->emp_title }} {{ $userDigital->fullname }}</strong>
                    [{{ $userDigital->empcode }}], {{ $userDigital->designation }}<br><br>
                    <strong>Place of Posting & State:</strong>
                    {{ $userDigital->place_of_posting }}, {{ $userDigital->state }}
                </td>
                <!-- RIGHT SIDE -->
                <td style="width:40%; vertical-align:top; text-align:right; background:#f8f9fa; padding:10px; border-radius:4px;">
                    <div>
                        <strong>Selected Courses:</strong>
                        <span style="border:1px solid #ccc; padding:2px 5px;">
                            {{ $reimbursement->reimbursementCourse->count() }}
                        </span>
                    </div>
                    <div style="margin-top:5px;">
                        <strong>Maximum Allowed:</strong>
                        <span style="border:1px solid #ccc; padding:2px 5px;">₹50,000</span>
                    </div>
                    <div style="margin-top:5px;">
                        <strong>Remaining:</strong>
                        <span style="border:1px solid #ccc; padding:2px 5px; color:{{ (50000 - $total) < 0 ? 'red' : 'black' }};">
                            ₹{{ 50000 - $total }}
                        </span>
                    </div>
                    <div style="margin-top:5px;">
                        <strong>Total Expense:</strong><span style="border:1px solid #ccc; padding:2px 5px;"> ₹{{ $total }}</span>
                    </div>
                </td>
            </tr>
        </table>
        <!-- TABLE -->
        <table style="width:100%; border-collapse:collapse; margin-top:5px;font-size:12px;font-family:'Times New Roman',serif; font-size:12px; text-align:justify;">
            <thead>
                <tr>
                    <th style="border:1px solid #cbd5e1; background:#e7f1ff; padding:7px; width:50px;">Sl.No</th>
                    <th style="border:1px solid #cbd5e1; background:#e7f1ff; padding:7px;">Course Name</th>
                    <th style="border:1px solid #cbd5e1; background:#e7f1ff; padding:7px;">Platform Name</th>
                    <th style="border:1px solid #cbd5e1; background:#e7f1ff; padding:7px; width:100px; text-align:right;">Fees (₹)</th>
                </tr>
            </thead>
            <tbody>
                @foreach($reimbursement->reimbursementCourse as $course)
                <tr>
                    <td style="border:1px solid #d0d7de; padding:6px;text-align:center;">{{ $loop->iteration }}</td>
                    <td style="border:1px solid #d0d7de; padding:6px;">{{ $course->course_name }}</td>
                    <td style="border:1px solid #d0d7de; padding:6px;">{{ $course->platform }}</td>
                    <td style="border:1px solid #d0d7de; padding:6px; text-align:center;">₹{{ $course->course_fee }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <!-- FOOTER -->
        <div style="padding:10px; background:#f8f9fa; border-top:1px solid #ccc; text-align:right; font-size:12px; font-weight:bold;">
            Total Fees: ₹{{ $total }}
        </div>
    </div>
</div>