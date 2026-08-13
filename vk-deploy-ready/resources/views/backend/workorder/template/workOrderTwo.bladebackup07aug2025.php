 @php $trainingt = $trainings->first();
 use Carbon\Carbon;
 $start = Carbon::parse($trainingt->start_date);
 $end = Carbon::parse($trainingt->end_date);
 $totalDays = $start->diffInDays($end) + 1; // +1 to include both start and end dates

 // Sample data for demonstration
 $costItems = collect([
 [
 'type' => 'fixed',
 'description' => 'Hall/Conference Room',
 'cost_per_day' => $hall_conference_room_cost,
 'days' => $totalDays,
 'quantity' => $qty_hall,
 ],
 [
 'type' => 'fixed',
 'description' => '2 Executive Rooms',
 'cost_per_day' => $excutive_rooms_cost,
 'days' => $totalDays,
 'participants' => $maxParticipants,
 'quantity' => $qty_exec,
 ],
 [
 'type' => 'variable',
 'description' => 'Room (Single Occupancy)',
 'cost_per_day' => $single_room_cost,
 'days' => $totalDays,
 'participants' => $maxParticipants,
 'quantity' => $qty_single,
 ],
 [
 'type' => 'variable',
 'description' => 'Room (Double Occupancy)',
 'cost_per_day' => $double_room_cost,
 'days' => $totalDays,
 'participants' => $maxParticipants,
 'quantity' => $qty_double,
 ],
 [
 'type' => 'variable',
 'description' => 'Food',
 'cost_per_day' => $food_cost,
 'days' => $totalDays,
 'participants' => $maxParticipants,
 'quantity' => $qty_food,
 ],
 ]);

 $fixedItems = $costItems->where('type', 'fixed')->values();
 $variableItems = $costItems->where('type', 'variable')->values();
 $subTotal = 0;

 foreach ($fixedItems as $item) {
 $itemTotal = $item['cost_per_day'] * $item['days'] * ($item['quantity'] ?? 1);
 $subTotal += $itemTotal;
 }

 foreach ($variableItems as $item) {
 $itemTotal = $item['cost_per_day'] * $item['days'] * $item['participants'] * ($item['quantity'] ?? 1);
 $subTotal += $itemTotal;
 }

 $gst = $subTotal * 0.18;
 $grandTotal = $subTotal + $gst;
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
             <span style="text-align:center; font-size: 12px;font-weight: 700;">{{ $addressto ?? 'Dean/Director/Chairman'}} </span><br />
             <span style="text-align:center; font-size: 12px;font-weight: 700;">{{$institute->name ?? ''}} </span><br />
             <span style="text-align:center; font-size: 12px;font-weight: 700;">{{$institute->address ?? ''}} </span> <br />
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
             <div style="width: 100%; overflow-x: auto;">
                 <table class="table table-bordered" style="width: 100%; border-collapse: collapse; border: 1px solid black;">
                     <thead>
                         <tr style="text-align: center;">
                             <th>Sl. No.</th>
                             <th>Description</th>
                             <th>Cost</th>
                             <th>No. of Days</th>
                             <th>No. of Participants</th>
                             <th>Cost/Participant(₹)</th>
                             <th>Total Amount (₹)</th>
                         </tr>
                     </thead>
                     <tbody>
                         {{-- Fixed Items --}}
                         @php $sl = 1; @endphp
                         @foreach($fixedItems as $index => $item)
                         <tr>
                             <td class="text-center" style="text-align: center;">
                                 @if ($index === 0) {{ $sl }} @endif
                             </td>
                             <td>
                                 @if ($index === 0) <strong>Fixed items:</strong><br> @endif
                                 {{ $index + 1 }}. {{ $item['description'] }}
                             </td>
                             <td>Rs.{{ number_format($item['cost_per_day']) }}/day</td>
                             <td class="text-center" style="text-align: center;">{{ $item['days'] }}</td>
                             <td class="text-center" style="text-align: center;">{{ $item['quantity'] }}</td>
                             <td class="text-center" style="text-align: center;"> ₹ {{ number_format($item['cost_per_day'] * $item['days']) }}</td>
                             <td class="text-center" style="text-align: center;">
                                 ₹ {{ number_format($item['cost_per_day'] * $item['days'] * ($item['quantity'] ?? 1)) }}
                             </td>
                         </tr>
                         @endforeach

                         {{-- Variable Items --}}
                         @php $sl++; @endphp
                         @foreach($variableItems as $index => $item)
                         <tr>
                             <td class="text-center" style="text-align: center;">
                                 @if ($index === 0) {{ $sl }} @endif
                             </td>
                             <td>
                                 @if ($index === 0) <strong>Variable items:</strong><br> @endif
                                 {{ $index + 1 }}. {{ $item['description'] }}
                             </td>
                             <td>₹ {{ number_format($item['cost_per_day'],2) }}/day</td>
                             <td class="text-center" style="text-align: center;">{{ $item['days'] }}</td>
                             <td class="text-center" style="text-align: center;">{{ $item['participants'] }}</td>
                             <td class="text-center" style="text-align: center;">
                                 ₹ {{ number_format($item['cost_per_day'] * $item['days'],2) }}
                             </td>
                             <td class="text-center" style="text-align: center;">
                                 ₹ {{ number_format($item['cost_per_day'] * $item['days'] * $item['participants'] * ($item['quantity'] ?? 1),2) }}
                             </td>
                         </tr>
                         @endforeach

                         {{-- Subtotal --}}
                         <tr>
                             <td colspan="6" style="text-align: right;"><strong>Sub Total:</strong></td>
                             <td style="text-align: center;"><strong>₹ {{ number_format($subTotal,2) }}</strong></td>
                         </tr>

                         {{-- GST 18% --}}
                         <tr>
                             <td colspan="6" style="text-align: right;"><strong>GST (18%):</strong></td>
                             <td style="text-align: center;"><strong>₹ {{ number_format($gst) }}</strong></td>
                         </tr>

                         {{-- Total --}}
                         <tr>
                             <td colspan="6" style="text-align: right;"><strong>{{$trainings->count()>1?'':'Grand '}}Total:</strong></td>
                             <td style="text-align: center;"><strong>₹ {{ number_format($grandTotal,2) }}</strong></td>
                         </tr>
                         {{-- Grand Total --}}
                         @if($trainings->count() > 1)
                         <tr>
                             <td colspan="6" style="text-align: right;"><strong>Grand Total: ₹ {{number_format($grandTotal,2)}} X {{ $trainings->count()}} (No. of Training) </strong></td>
                             <td style="text-align: center;"><strong>₹ {{ number_format($grandTotal*$trainings->count(),2) }}</strong></td>
                         </tr>
                         @endif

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
                                 <span style="text-align:center; font-size: 11px;">6. Pre-receipted bill (revenue stamped) in triplicate along with relevant documents like attendance sheet, feedback, etc. should be submitted in the name of National Informatics Centre, A Block, CGO Complex, Lodhi Road, New Delhi 110003 for processing, immediately after the conclusion of training program.<br>
                                     <span style="text-align:center; font-size: 11px;">7. The institute should ensure to provide the bank account no., IFSC Code, Bank name, Bank address on the invoice/letter head of the institute or a cancelled cheque. <br>
                                         <span style="text-align:center; font-size: 11px;">8. The Institute should ensure that the transport facility provided, if any, should be fully sanitized.<br>
                                             <span style="text-align:center; font-size: 11px;">9. Please acknowledge the receipt of this work order.<br>
         </div>
     </div><br /><br />

     <div class="col offset-8 text-right" style="text-align: right;">
         <span style="font-size: 11px;">Yours Sincerely,</span>
     </div>
 </div>
 <br />
<br/>
 <div class="col offset-8 text-right" style="text-align: right;">
     <span style="font-size: 11px;">({{$sectionOfficer->fullname ?? ''}})</span><br />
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