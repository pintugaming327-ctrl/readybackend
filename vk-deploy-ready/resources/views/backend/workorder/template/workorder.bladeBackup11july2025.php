 @php $trainingt = $trainings->first();
 use Carbon\Carbon;
 $start = Carbon::parse($trainingt->start_date);
 $end = Carbon::parse($trainingt->end_date);
 $totalDays = $start->diffInDays($end) + 1; // +1 to include both start and end dates
 $subDay=$start->subDay()->format('d-m-Y');
 $addDay=$end->addDay()->format('d-m-Y');
 @endphp
 <style>
     .work-order-document {
         font-family: 'Arial', sans-serif;
         font-size: 11px;
     }

     body,
     div,
     span,
     p,
     td,
     th {
         font-family: 'Arial', sans-serif;
         font-size: 11px;
     }

     table {
         border-collapse: collapse;
     }

     table td,
     table th {
         border: 1px solid black;
         padding: 4px;
         font-size: 10px;
     }
 </style>
 <div class="container work-order-document" id="tblCustomers">
     <div class="row text-center" style="text-align:center;">
         <div class="col" style="font-size:14px;"><strong>No.
                 {{$file_no ?? ''}}</strong><br>
             <strong>Government of India</strong><br>
             <strong>Ministry of Electronics and Information Technology</strong><br>
             <strong>National Informatics Centre</strong><br>
             <strong>Training Division</strong><br>
             <strong>A-Block, CGO Complex, Lodhi Road, New Delhi-110003</strong><br>
         </div>
     </div>
     <div class="row">
         <div class="col text-right" style="text-align:right;font-size: 13px; font-weight: bold;">
             <p>Dated: {{ \Carbon\Carbon::now()->format('d/m/Y') }}</p>
         </div>
     </div>
     <div class="row">
         <div class="col text-center">
             <span style="text-align:center; font-size: 12px;font-weight: 700;">To,</span><br />
             <span style="text-align:center; font-size: 12px;font-weight: 700;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;{{ $addressto ?? 'Dean/Director/Chairman'}}</span><br />
             <span style="text-align:center; font-size: 12px;font-weight: 700;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;{{$institute->name ?? ''}} </span><br />
             <span style="text-align:center; font-size: 12px;font-weight: 700;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;{{$institute->address ?? ''}} </span><br />
         </div>
     </div>
     &nbsp;&nbsp;
     <div class="row">
         <div class="col text-center" style="text-align:center;">
             <span style="text-align:center; font-size: 12px;font-weight: 700;">Work Order No: NIC/Trg/{{$financialYear}}/{{$workOrderNumber}}</span>
         </div>
     </div>
     &nbsp;&nbsp;
     <div class="row">
         <div class="col">
             <span style=" font-size: 11px; text-align: justify;"><strong>Subject: Work Order for </strong>{{ $totalDays ?? ''}}-day <b>{{$trainingt->title ?? ''}}</b> {{$trainings->count()>1?' in '.$trainings->count().' batches':''}}, to be conducted at <b>{{$institute->name ?? ''}}</b> during
                 @if($trainings->count() === 1)
                 @php $training = $trainings->first(); @endphp
                 <b>{{ \Carbon\Carbon::parse($training->start_date)->format('d-m-Y') }} to {{ \Carbon\Carbon::parse($training->end_date)->format('d-m-Y') }}.</b>
                 @else
                 <br>
                 @foreach($trainings as $training)
                 <b>{{ $loop->iteration }}. {{ \Carbon\Carbon::parse($training->start_date)->format('d-m-Y') }} to {{ \Carbon\Carbon::parse($training->end_date)->format('d-m-Y') }}</b><br>
                 @endforeach
                 @endif
             </span>
             <br />
             <br />
             <span style=" font-size: 11px; text-align: justify;"><strong>Ref.:</strong> Your proposal through <strong>{{$reference_type===1?'letter No. '.$reference_letter:'eMail dated '.\Carbon\Carbon::parse($reference_email_dated)->format('d-m-Y')}}</strong></span>
             <br />
             <br />
             <span style=" font-size: 11px; text-align: justify;"><strong>Kindly Attention: </strong>{{ $faculty->name ?? ''}} , Mobile No. {{$faculty->mobile ?? ''}}, Email Id- {{$faculty->email ?? ''}}</span>
         </div>
     </div>
     <div class="row">
         <div class="col">
             <br />
             <span style=" font-size: 11px; text-align: justify;">Sir,</span>
             <br />
             <span style=" font-size: 11px; text-align: justify;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;I am directed to place a work order for conducting a <b> {{$totalDays ?? ''}}-day {{$trainingt->title ?? ''}}</b> as per the following details and terms & conditions given hereunder:-</span>
             <br />
         </div>
     </div><br /><br />
     <div class="row" style="margin-bottom:20px;">
         <div class="col" style="display: flex; justify-content: center;">
             <div style="overflow-x: auto; width: 100%;">
                 @php
                 $subtotal = 0;
                 $ratePerParticipant = $rate_per_participant ?? 0;
                 $participantsPerBatch = $maxParticipants ?? 0;
                 @endphp
                 <table class="table table-bordered" style="border: 1px solid black; width: 100%; border-collapse: collapse; font-size: 11px;">
                     <thead>
                         <tr>
                             <th style="border: 1px solid black;">Sl. No.</th>
                             <th style="border: 1px solid black;">Training Program</th>
                             <th style="border: 1px solid black;">Program Duration</th>
                             <th style="border: 1px solid black;">No. of Participants</th>
                             <th style="border: 1px solid black;">Rate/Participant (₹)</th>
                             <th style="border: 1px solid black;">Total (₹)</th>
                         </tr>
                     </thead>
                     <tbody class="userdetails">
                         @php $subtotal = 0; @endphp
                         @foreach ($trainings as $index => $training)
                         @php
                         $programTotal = $participantsPerBatch * $ratePerParticipant;
                         $subtotal += $programTotal;
                         @endphp
                         <tr>
                             <td style="text-align: center;">{{ $index + 1 }}</td>
                             <td style="text-align: center;">{{ $training->title ?? '' }}</td>
                             <td style="text-align: center;">
                                 {{ \Carbon\Carbon::parse($training->start_date)->format('d-m-Y') }} to {{ \Carbon\Carbon::parse($training->end_date)->format('d-m-Y') }}
                             </td>
                             <td style="text-align: center;">{{ $participantsPerBatch }}</td>
                             <td style="text-align: center;">₹ {{ number_format($ratePerParticipant, 2) }}</td>
                             <td style="text-align: center;">₹ {{ number_format($programTotal, 2) }}</td>
                         </tr>
                         @endforeach
                         @php
                         $gst = round($subtotal * 0.18, 2); // 18% GST
                         $grandTotal = $subtotal + $gst;
                         @endphp
                         <tr>
                             <td colspan="5" style="text-align: end;">GST @ 18%</td>
                             <td style="text-align: center;">₹ {{ number_format($gst, 2) }}</td>
                         </tr>
                         <tr>
                             <td colspan="5" style="text-align: end;"><strong>Total including GST</strong></td>
                             <td style="text-align: center;"><strong>₹ {{ number_format($grandTotal, 2) }}</strong></td>
                         </tr>
                     </tbody>
                 </table>

             </div>
         </div>
     </div>
     {{-- <div class="row" style="margin-bottom:20px;">
         <div class="col" style="display: flex; justify-content: center;">
             <div style="overflow-x: auto; width: 100%;">
                 @php
                 $programs = $trainings->count(); // Number of programs
                 $participantsPerBatch = $maxParticipants; // example value, update as needed
                 $ratePerParticipant = $rate_per_participant ?? 0; // example rate
                 $subtotal = $programs * $participantsPerBatch * $ratePerParticipant;
                 $gst = round($subtotal * 0.18, 2); // 18% GST
                 $grandTotal = $subtotal + $gst;
                 @endphp
                 <table class="table table-bordered" style="border: 1px solid black; width: 100%; border-collapse: collapse;">
                     <thead>
                         <tr>
                             <th style="border: 1px solid black;"><span style="font-size: 11px;">Sl. No.</span></th>
                             <th style="border: 1px solid black;"><span style="font-size: 11px;">Subject of Training Program</span></th>
                             <th style="border: 1px solid black;"><span style="font-size: 11px;">Program Duration</span></th>
                             <th style="border: 1px solid black;"><span style="font-size: 11px;">No. of participants/batch</span></th>
                             <th style="border: 1px solid black;"><span style="font-size: 11px;">Rate/participant (₹)</span></th>
                             <th style="border: 1px solid black;"><span style="font-size: 11px;">Total (₹)</span></th>
                         </tr>
                     </thead>
                     <tbody class="userdetails">
                         <tr>
                             <td style="text-align: center; font-size: 11px;">1</td>
                             <td style="text-align: center;">{{ $trainingt->title ?? '' }}</td>
     <td style="text-align: center; font-size: 11px;"> @if($trainings->count() === 1)
         @php $training = $trainings->first(); @endphp
         <b>{{ \Carbon\Carbon::parse($training->start_date)->format('d-m-Y') }} to {{ \Carbon\Carbon::parse($training->end_date)->format('d-m-Y') }}.</b>
         @else
         <br>
         @foreach($trainings as $training)
         <b>{{ $loop->iteration }}. {{ \Carbon\Carbon::parse($training->start_date)->format('d-m-Y') }} to {{ \Carbon\Carbon::parse($training->end_date)->format('d-m-Y') }}</b><br>
         @endforeach
         @endif
     </td>
     <td style="text-align: center; font-size: 11px;">{{ $participantsPerBatch }}</td>
     <td style="text-align: center; font-size: 11px;">₹ {{ number_format($ratePerParticipant, 2) }}</td>
     <td style="text-align: center; font-size: 11px;">₹ {{ number_format($subtotal, 2) }}</td>
     </tr>
     <tr>
         <td colspan="5" style="text-align: end; font-size: 11px;">IGST@ 18%</td>
         <td style="text-align: center; font-size: 11px;">₹ {{ number_format($gst, 2) }}</td>
     </tr>
     <tr>
         <td colspan="5" style="text-align: end; font-size: 11px;">Total including IGST</td>
         <td style="text-align: center; font-size: 11px;">₹ {{ number_format($grandTotal, 2) }}</td>
     </tr>
     </tbody>
     </table>
 </div>
 </div>
 </div>
 --}}
 <br /><br />
 <div class="row">
     <div class="col">
         <span style="text-align:center; font-size: 11px;font-weight: 700;">Terms and Conditions:</span><br>
         <span style="font-size: 11px;text-align: justify;">1. The Boarding, Lodging and Transportation (if any) during this residential training shall be provided by {{$institute->name ?? ''}}. The participants will stay at the accommodation to be provided by {{$institute->name ?? ''}} from the afternoon of {{$subDay}} till forenoon of {{$addDay}}</span>.<br>
         <span style="text-align: justify; font-size: 11px;">2. All the training material along with the training schedule etc. should be shared with the NIC Training Coordinator well before the commencement of the Training Program.</span><br>
         <span style="text-align: justify; font-size: 11px;">3. Batch-size may vary.</span><br>
         <!-- <span style="text-align: justify; font-size: 11px;">4. If boarding, lodging, or faculty arrangements are reported to be 'not satisfactory', and no sufficient justification is provided, a penalty may be imposed @ 1% of the total work order value.</span> <br> -->
         <span style="text-align: justify; font-size: 11px;">4. If boarding, lodging, or faculty arrangements are reported to be 'not satisfactory', and no sufficient justification is provided, a penalty may be imposed @1% of the total work order value.</span> <br>
         <span style="text-align: justify; font-size: 11px;">5. Pre-receipted bill (revenue stamped) in triplicate along with relevant documents like attendance sheet, feedback, etc. should be submitted in the name of Training Division, National Informatics Centre, A Block, CGO Complex, Lodhi Road, New Delhi 110003 for processing, immediately after the conclusion of training program.</span><br>
         <span style="text-align: justify; font-size: 11px;">6. The institute should ensure to provide the bank account no., IFSC Code, Bank name, Bank address on the invoice/letter head of the institute or a cancelled cheque.</span> <br>
         <span style="text-align: justify; font-size: 11px;">7. Payment will be released as per actual number of participants<span>.<br>
                 <span style="text-align: justify; font-size: 11px;">8. Please acknowledge the receipt of this work order.</span><br>
     </div>
 </div><br /><br />
 <div class="col offset-8 text-right" style="text-align: right;">
     <span style="font-size: 11px;">Yours Sincerely,</span>
 </div>
 <br /><br />
 <div class="col offset-8 text-right" style="text-align: right;">
     <span style="font-size: 11px;">({{$sectionOfficer->fullname ?? ''}})</span><br />
     <span style="font-size: 11px;">{{$sectionOfficer->designation ?? ''}}</span>
 </div>
 </div>
 <div class="row">
     <div class="col">
         <span style="text-align:center; font-size: 11px;font-weight: 700;">Copy to:</span><br>
         <span style="text-align:center; font-size: 11px;">1. HoG(Training)/HoD(Training)<br>
             <span style="text-align:center; font-size: 11px;">2. Guard File/Office File<br>
     </div>
 </div>