 @php $trainingt = $trainings->first();
 use Carbon\Carbon;
 $start = Carbon::parse($trainingt->start_date);
 $end = Carbon::parse($trainingt->end_date);
 $totalDays = $start->diffInDays($end) + 1; // +1 to include both start and end dates
 @endphp
 <div class="container" id="tblCustomers">
     <div class="row text-center" style="text-align:center;">
         <div class="col" style="font-size:14px;"><strong>No.
                 {{$file_no ?? ''}}</strong><br>
             <strong>Government of India</strong><br>
             <strong>Ministry of Electronics and Information Technology</strong><br>
             <strong>National Informatics Centre</strong><br>
             <strong>A-Block, Central Government Office Complex, Lodi Road, New Delhi-110003</strong><br>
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
             <span style="text-align:center; font-size: 12px;font-weight: 700;">Dean/Director/Chairman </span><br />
             <span style="text-align:center; font-size: 12px;font-weight: 700;">{{$institute->name ?? ''}} </span><br />
             <span style="text-align:center; font-size: 12px;font-weight: 700;">{{$institute->address ?? ''}} </span><br />
             <span style="text-align:center; font-size: 12px;font-weight: 700;">{{$institute->phone ?? ''}}, {{$institute->email ?? ''}}</span>
         </div>
     </div>
     &nbsp;&nbsp;
     <div class="row">
         <div class="col text-center" style="text-align:center;">
             <span style="text-align:center; font-size: 12px;font-weight: 700;">Work Order No: NIC/Training/{{$financialYear}}/{{$workOrderNumber}}</span>
         </div>
     </div>
     &nbsp;&nbsp;
     <div class="row">
         <div class="col">

             <span style=" font-size: 11px; text-align: justify;"><strong>Subject: Work Order for </strong>{{ $totalDays ?? ''}}-day residential training program on <b>{{$trainingt->title ?? ''}}</b> {{$trainings->count()>1?' in '.$trainings->count().' batches':''}}, to be conducted at <b>{{$institute->address ?? ''}}</b> during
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
             <span style=" font-size: 11px; text-align: justify;"><strong>Kindly Attention: </strong>Shri {{ $faculty->name ?? ''}} , Mobile No. {{$faculty->mobile ?? ''}}, Email Id- {{$faculty->email ?? ''}}</span>
         </div>
     </div>
     <div class="row">
         <div class="col">
             <br />
             <span style=" font-size: 11px; text-align: justify;">Dear Sir,</span>
             <br />
             <span style=" font-size: 11px; text-align: justify;">I am directed to invite the reference of your {{$reference_type===1?'letter No. '.$reference_letter:'eMail dated '.\Carbon\Carbon::parse($reference_email_dated)->format('d-m-Y')}} -
                 wherein you have quoted the rate for {{$totalDays ?? ''}} days residential training program on <b>{{$trainingt->title ?? ''}}</b> {{$trainings->count()>1?' in '.$trainings->count().' batches':''}}, to be conducted at <b>{{$institute->address ?? ''}}</b> during @if($trainings->count() === 1)
                 @php $training = $trainings->first(); @endphp
                 <b>{{ \Carbon\Carbon::parse($training->start_date)->format('d-m-Y') }} to {{ \Carbon\Carbon::parse($training->end_date)->format('d-m-Y') }}.</b>
                 @else
                 <br>
                 @foreach($trainings as $training)
                 <b>{{ $loop->iteration }}. {{ \Carbon\Carbon::parse($training->start_date)->format('d-m-Y') }} to {{ \Carbon\Carbon::parse($training->end_date)->format('d-m-Y') }}</b><br>
                 @endforeach
                 @endif</span>
             <br />
             <span style=" font-size: 11px; text-align: justify;">We are pleased to inform that the Competent Authority has accepted your rates as per specifications and the terms and conditions as under:-</span>
         </div>

     </div><br /><br />
     <div class="row" style="margin-bottom:20px;">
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
                             <th style="border: 1px solid black;"><span style="font-size: 11px;">No. of Programs</span></th>
                             <th style="border: 1px solid black;"><span style="font-size: 11px;">No. of participants/batch</span></th>
                             <th style="border: 1px solid black;"><span style="font-size: 11px;">Rate/participant (₹)</span></th>
                             <th style="border: 1px solid black;"><span style="font-size: 11px;">Total (₹)</span></th>
                         </tr>
                     </thead>
                     <tbody class="userdetails">
                         <tr>
                             <td style="text-align: center; font-size: 11px;">1</td>
                             <td style="text-align: center; font-size: 11px;">{{ $trainingt->title ?? '' }}</td>
                             <td style="text-align: center; font-size: 11px;">{{ $programs }}</td>
                             <td style="text-align: center; font-size: 11px;">{{ $participantsPerBatch }}</td>
                             <td style="text-align: center; font-size: 11px;">₹ {{ number_format($ratePerParticipant, 2) }}</td>
                             <td style="text-align: center; font-size: 11px;">₹ {{ number_format($subtotal, 2) }}</td>
                         </tr>
                         <tr>
                             <td colspan="5" style="text-align: end; font-size: 11px;">GST@ 18%</td>
                             <td style="text-align: center; font-size: 11px;">₹ {{ number_format($gst, 2) }}</td>
                         </tr>
                         <tr>
                             <td colspan="5" style="text-align: end; font-size: 11px;">Total including GST</td>
                             <td style="text-align: center; font-size: 11px;">₹ {{ number_format($grandTotal, 2) }}</td>
                         </tr>
                     </tbody>
                 </table>
             </div>
         </div>
     </div><br /><br />
     <div class="row">
         <div class="col">
             <span style="text-align:center; font-size: 11px;font-weight: 700;">Terms and Conditions:</span><br>
             <span style="text-align:center; font-size: 11px;">1. The Boarding, Lodging and Transportation (if any) during this residential training shall be provided by the {{$institute->name ?? ''}}. The participants will stay at {{$institute->name ?? ''}} from the afternoon of the day before the commencement of the training till forenoon of the day following the last day of training programme.<br>
                 <span style="text-align:center; font-size: 11px;">2. Payment will be released as per actual number of participants.<br>
                     <span style="text-align:center; font-size: 11px;"><strong>3. Batch Size may vary between {{$participantRange ?? ''}} participants. </strong><br>
                         <span style="text-align:center; font-size: 11px;">4. The number of training programs may vary under unforeseen circumstances. However the institute will be informed in advance in such a case. <br>
                             <span style="text-align:center; font-size: 11px;">5. NIC may suspend future batches, if any service is not found up to the mark and/or not conforming to the approved specifications.<br>
                                 <span style="text-align:center; font-size: 11px;"><strong>6. All the training material along with the training schedule etc. should be shared with the NIC Training Coordinator well before the commencement of the Training Program. </strong><br>
                                     <span style="text-align:center; font-size: 11px;">7. Pre-receipted bill (revenue stamped) in triplicate along with relevant documents like attendance sheet, feedback, etc. should be submitted in the name of National Informatics Centre, A Block, CGO Complex, Lodhi Road, New Delhi 110003 for processing, immediately after the conclusion of training program.<br>
                                         <span style="text-align:center; font-size: 11px;">8. The institute should ensure to provide the bank account no., IFSC Code, Bank name, Bank address on the invoice/letter head of the institute or a cancelled cheque. <br>
                                             <span style="text-align:center; font-size: 11px;">9. The Institute should ensure that the transport facility provided, if any, should be fully sanitized.<br>
                                                 <span style="text-align:center; font-size: 11px;">10. Please acknowledge the receipt of this work order.<br>
         </div>
     </div><br /><br />

     <div class="col offset-8 text-right" style="text-align: right;">
         <span style="font-size: 11px;">Yours faithfully,</span>
     </div>
 </div>
 <br />

 <div class="col offset-8 text-right" style="text-align: right;">
     <span style="font-size: 11px;">( {{$sectionOfficer->fullname ?? ''}})</span><br />
     <span style="font-size: 11px;">{{$sectionOfficer->designation ?? ''}}, Training</span>
 </div>
 </div>
 <div class="row">
     <div class="col">
         <span style="text-align:center; font-size: 11px;font-weight: 700;">Copy to:</span><br>
         <span style="text-align:center; font-size: 11px;">1. HoG(Training)/HoD(Training)<br>
             <span style="text-align:center; font-size: 11px;">2. Guard File/Office File<br>
     </div>
 </div>