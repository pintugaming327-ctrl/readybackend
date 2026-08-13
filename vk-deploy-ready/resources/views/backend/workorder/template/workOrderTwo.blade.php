@php
use Carbon\Carbon;
$trainingt = $trainings->first();
$start = Carbon::parse($trainingt->start_date);
$end = Carbon::parse($trainingt->end_date);
$totalDays = $start->diffInDays($end) + 1; // Include both start and end dates
$subDay = $start->subDay()->format('d-m-Y');
$addDay = $end->addDay()->format('d-m-Y');
$costItems = collect([
[
'type' => 'fixed',
'description' => 'Hall/Conference Room',
'cost_per_day' => $hall_conference_room_cost,
'quantity' => $qty_hall,
'days' => $days_hall,
'gst' => $gst_hall,
],
[
'type' => 'fixed',
'description' => 'Executive Rooms',
'cost_per_day' => $excutive_rooms_cost,
'quantity' => $qty_exec,
'days' => $days_exec,
'gst' => $gst_exec,
],
[
'type' => 'variable',
'description' => 'Room (Single Occupancy)',
'cost_per_day' => $single_room_cost,
'quantity' => $qty_single,
'days' => $days_single,
'gst' => $gst_single,
],
[
'type' => 'variable',
'description' => 'Room (Double Occupancy)',
'cost_per_day' => $double_room_cost,
'quantity' => $qty_double,
'days' => $days_double,
'gst' => $gst_double,
],
[
'type' => 'variable',
'description' => 'Food',
'cost_per_day' => $food_cost,
'quantity' => $qty_food,
'days' => $days_food,
'gst' => $gst_food,
],
[
'type' => 'variable',
'description' => 'High Tea',
'cost_per_day' => $high_tea_cost,
'quantity' => $qty_high_tea,
'days' => $days_high_tea,
'gst' => $gst_high_tea,
],
[
'type' => 'variable',
'description' => 'Water Bottle @ Rs. 20',
'cost_per_day' => $water_bottle_cost,
'quantity' => $qty_water,
'days' => $days_water,
'gst' => $gst_water,
],
]);
$fixedItems = $costItems->where('type', 'fixed')->values();
$variableItems = $costItems->where('type', 'variable')->values();
$subTotal = 0;
foreach ($fixedItems as $item) {
$gstRate = ($item['gst'] ?? 0) / 100;
$gstWithTotal=$item['cost_per_day'] * $item['days'] * ($item['quantity'] ?? 1) * $gstRate;
$itemTotal = $item['cost_per_day'] * $item['days'] * ($item['quantity'] ?? 1) + $gstWithTotal;
$subTotal += $itemTotal;
}
foreach ($variableItems as $item) {
$gstRate = ($item['gst'] ?? 0) / 100;
$gstWithTotal=$item['cost_per_day'] * $item['days'] * ($item['quantity'] ?? 1) * $gstRate;
$itemTotal = $item['cost_per_day'] * $item['days'] * ($item['quantity'] ?? 1) + $gstWithTotal;
$subTotal += $itemTotal;
}
$grandTotal = $subTotal;
@endphp
<div class="container" id="tblCustomers">
    <div class="row text-center" style="text-align:center;">
        <div class="col" style="font-size:14px;"><strong>No.
                {{$file_no ?? ''}}</strong><br>
            <strong>भारत सरकार / Government of India</strong><br>
            <strong>इलेक्ट्रॉनिक्स और सूचना प्रौद्योगिकी मंत्रालय / Ministry of Electronics and Information Technology</strong><br>
            <strong>राष्ट्रीय सूचना-विज्ञान केंद्र / National Informatics Centre</strong><br>
            <strong>प्रशिक्षण प्रभाग / Training Division</strong><br>
            <strong>ए-ब्लॉक, सीजीओ कॉम्प्लेक्स, लोधी रोड, नई दिल्ली-110003<br>A-Block, CGO Complex, Lodhi Road, New Delhi-110003</strong><br>
        </div>
    </div>
    <div class="row">
        <div class="col text-right" style="text-align:right;font-size: 13px; font-weight: bold;">
            <p>Dated: {{ \Carbon\Carbon::now()->format('d/m/Y') }}</p>
        </div>
    </div>
    <div class="row">
        <div class="col text-center">
            <span style="font-size: 11px;font-weight: 700;">सेवा में / To,</span><br />
            &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span style="font-size: 12px;">&nbsp;&nbsp;&nbsp;&nbsp;{{ $addressto ?? 'Dean/Director/Chairman'}}</span><br />
            &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span style="font-size: 12px;">&nbsp;&nbsp;&nbsp;&nbsp;{{$institute->name ?? ''}}</span><br />
            &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span style="font-size: 12px;font-weight: 500;text-decoration:underline;">{{$institute->address ?? ''}}</span><br />
        </div>
    </div>
    &nbsp;&nbsp;
    <div class="row">
        <div class="col text-center" style="text-align:center;">
            <span style="font-size: 12px;font-weight: 700;">
                कार्य आदेश संख्या / Work Order No.: {{$workOrderNumber}}
            </span>
        </div>
    </div>
    &nbsp;&nbsp;
    <div class="row">
        <div class="col">
            <span style="font-size: 11px; text-align: justify;">
                <strong>विषय/Subject:</strong> {{$institute->name ?? ''}} में @if($trainings->count() === 1)
                <b>{{ \Carbon\Carbon::parse($trainingt->start_date)->format('d-m-Y') }} से {{ \Carbon\Carbon::parse($trainingt->end_date)->format('d-m-Y') }}</b>
                @else
                <br>
                @foreach($trainings as $training)
                <b>{{ $loop->iteration }}. {{ \Carbon\Carbon::parse($training->start_date)->format('d-m-Y') }} से {{ \Carbon\Carbon::parse($training->end_date)->format('d-m-Y') }}</b><br>
                @endforeach
                @endif
                दौरान आयोजित होने वाले {{$trainingt->title_hindi ?? ''}} पर {{ $totalDays ?? '' }} दिवसीय आवासीय प्रशिक्षण के लिए कार्य आदेश /</span><br>
            &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span style="font-size: 12px; text-align: justify;font-weight:700;text-decoration:underline;">Work Order for {{ $totalDays ?? '' }}-day <b>{{$trainingt->title ?? ''}}</b> training program{{$trainings->count()>1?' (in '.$trainings->count().' batches)':''}}, to be conducted at <b>{{$institute->name ?? ''}}</b>
                @if($trainings->count() === 1)
                <b>from {{ \Carbon\Carbon::parse($trainingt->start_date)->format('d-m-Y') }} to {{ \Carbon\Carbon::parse($trainingt->end_date)->format('d-m-Y') }}</b>
                @else
                <br>
                @foreach($trainings as $training)
                <b>{{ $loop->iteration }}. {{ \Carbon\Carbon::parse($training->start_date)->format('d-m-Y') }} to {{ \Carbon\Carbon::parse($training->end_date)->format('d-m-Y') }}</b><br>
                @endforeach
                @endif
            </span>
            <br><br>
            <span style="font-size: 11px; text-align: justify;">
                <strong>संदर्भ / Ref.:</strong> आपका प्रस्ताव / Your proposal through
                <strong>{{ $reference_type===1 ? 'पत्र संख्या / letter No. '.$reference_letter : 'ईमेल दिनांक / eMail dated '.\Carbon\Carbon::parse($reference_email_dated)->format('d-m-Y') }}</strong>
            </span>
            <br><br>
            <span style="font-size: 11px; text-align: justify;">
                <strong>कृपया ध्यान दें / Kindly Attention:</strong> {{ $faculty->name ?? ''}}, मोबाइल / Mobile: {{$faculty->mobile ?? ''}}, ईमेल / Email: {{$faculty->email ?? ''}}
            </span>
        </div>
    </div>
    <br><br>
    <div class="row">
        <div class="col">
            <span style="font-size: 11px;">महोदय/महोदया,</span><br>
            <span style="font-size: 11px;">Sir/Madam,</span><br>
            <span style="font-size: 11px;">
                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;मुझे निम्‍नलिखित विवरण तथा नियमों व शर्तो के अनुसार {{ $totalDays ?? '' }} दिवसीय "{{$trainingt->title_hindi ?? ''}}" आयोजित करने के लिए कार्य आदेश देने का निर्देश दिया गया है: - </span><br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span style="font-size: 12px; text-align: justify;"> I am directed to place a work order for conducting <b>{{ $totalDays ?? '' }}</b>-day <b>{{$trainingt->title ?? ''}}</b> as per the following details and terms & conditions given hereunder:-
            </span>
        </div>
    </div>
    <br /><br />
    <!-- Cost Table Section -->
    {{-- Table Section --}}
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
                            <th>Quantity</th>
                            {{-- <th>GST (%)</th> --}}
                            <th>Total GST Amount (₹)</th>
                        </tr>
                    </thead>
                    <tbody>
                        {{-- Fixed Items --}}
                        @php $sl = 1; @endphp
                        @foreach($fixedItems as $index => $item)
                        @php
                        $gstRate = ($item['gst'] ?? 0) / 100;
                        $gsttotal=$item['cost_per_day'] * $item['days'] * ($item['quantity'] ?? 1) * $gstRate;
                        $totalGst = $item['cost_per_day'] * $item['days'] * ($item['quantity'] ?? 1) + $gsttotal;
                        @endphp
                        <tr>
                            <td class="text-center" style="text-align: center;">{{ $sl++ }}</td>
                            <td>
                                @if ($index === 0) <strong>Fixed items:</strong><br> @endif
                                {{ $index + 1 }}. {{ $item['description'] }}
                            </td>
                            <td style="text-align: center;">₹ {{ number_format($item['cost_per_day'], 2) }}/day</td>
                            <td class="text-center" style="text-align: center;">{{ $item['days'] }}</td>
                            <td class="text-center" style="text-align: center;">{{ $item['quantity'] }}</td>
                          {{-- <td class="text-center" style="text-align: center;">{{ $item['gst'] }}</td> --}}
                            <td class="text-center" style="text-align: center;">₹ {{ number_format($totalGst, 2) }}</td>
                        </tr>
                        @endforeach
                        {{-- Variable Items --}}
                        @foreach($variableItems as $index => $item)

                        @php
                        $gstRate = ($item['gst'] ?? 0) / 100;
                        $gsttotal=$item['cost_per_day'] * $item['days'] * ($item['quantity'] ?? 1) * $gstRate;
                        $totalGst = $item['cost_per_day'] * $item['days'] * ($item['quantity'] ?? 1) + $gsttotal;
                        @endphp
                        <tr>
                            <td class="text-center" style="text-align: center;">{{ $sl++ }}</td>
                            <td>
                                @if ($index === 0) <strong>Variable items:</strong><br> @endif
                                {{ $index + 1 }}. {{ $item['description'] }}
                            </td>
                            <td style="text-align: center;">₹ {{ number_format($item['cost_per_day'], 2) }}/day</td>
                            <td class="text-center" style="text-align: center;">{{ $item['days'] }}</td>
                            <td class="text-center" style="text-align: center;">{{ $item['quantity'] }}</td>
                            {{-- <td class="text-center" style="text-align: center;">{{ $item['gst'] }}</td> --}}
                            <td class="text-center" style="text-align: center;">₹ {{ number_format($totalGst, 2) }}</td>
                        </tr>
                        @endforeach
                        {{-- Total --}}
                        <tr>
                            <td colspan="5" style="text-align: right;"><strong>{{ $trainings->count() > 1 ? '' : 'Grand ' }}Total:</strong></td>
                            <td style="text-align: center;"><strong>₹ {{ number_format($grandTotal, 2) }} plus GST as
applicable</strong></td>
                        </tr>
                        {{-- Grand Total for Multiple Trainings --}}
                        @if($trainings->count() > 1)
                        <tr>
                            <td colspan="5" style="text-align: right;">
                                <strong>Grand Total: ₹ {{ number_format($grandTotal, 2) }} × {{ $trainings->count() }} Trainings</strong>
                            </td>
                            <td style="text-align: center;"><strong>₹ {{ number_format($grandTotal * $trainings->count(), 2) }} plus GST as
applicable</strong></td>
                        </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <br /><br />
    <div class="row">
        <div class="col">
            <span style="font-weight: 700; font-size: 11px;">नियम और शर्तें / Terms and Conditions (T&C):</span><br><br>
            <span style="font-size: 11px; text-align: justify; display: block;">
                1. इस आवासीय प्रशिक्षण के दौरान भोजन, आवास और परिवहन (यदि कोई हो) {{$institute->name ?? ''}} द्वारा प्रदान किया जाएगा। प्रतिभागी {{$subDay}} की दोपहर से {{$addDay}} की पूर्वाह्न तक {{$institute->name ?? ''}} द्वारा प्रदान किए जाने वाले आवास में रहेंगे।<br></span><span style="font-size: 12px; text-align: justify;">
                &nbsp;&nbsp;&nbsp;&nbsp;The Boarding, lodging, and transportation (if any) during this residential training shall be provided by {{$institute->name ?? ''}}. The participants will stay at the accommodation to be provided by {{$institute->name ?? ''}} from afternoon of {{$subDay}} till forenoon of {{$addDay}}.
            </span><br>
            <br>
            <span style="font-size: 11px; text-align: justify; display: block;">
                2. प्रशिक्षण से संबन्धित सभी प्रशिक्षण सामग्री, प्रशिक्षण कार्यक्रम शुरू होने से पहले,एनआईसी प्रशिक्षण समन्वयक के साथ साझा किया जाना चाहिए।<br></span><span style="font-size: 12px; text-align: justify;">
                &nbsp;&nbsp;&nbsp;&nbsp;All the training material along with the training schedule etc. should be shared with the NIC Training Coordinator well before the commencement of the Training Program.
            </span><br>
            <br>
            <span style="font-size: 11px; text-align: justify;">
                3. बैच का आकार भिन्न हो सकता है।<br>
                &nbsp;&nbsp;&nbsp;&nbsp;Batch size may vary.
            </span><br>
            <br>
            <span style="font-size: 11px; text-align: justify;">
                4. यदि बोर्डिंग, लॉजिंग या संकाय व्यवस्था को 'संतोषजनक नहीं' बताया जाता है, और कोई पर्याप्त औचित्य प्रदान नहीं किया जाता है, तो कुल कार्य आदेश मूल्य का 1% की दर से जुर्माना लगाया जा सकता है।<br></span><span style="font-size: 12px; text-align: justify;">
                &nbsp;&nbsp;&nbsp;&nbsp;If boarding, lodging, or faculty arrangements are reported to be 'not satisfactory', and no sufficient justification is provided, a penalty may be imposed @1% of the total work order value.
            </span><br>
            <br>
            <span style="font-size: 11px; text-align: justify; display: block;">
                5. उपस्थिति पत्र, फीडबैक आदि जैसे प्रासंगिक दस्तावेजों के साथ तीन प्रतियों में पूर्व-रसीद बिल (राजस्व मुहर साहित) प्रशिक्षण कार्यक्रम के समापन के तुरंत बाद, प्रसंस्करण के लिए प्रशिक्षण प्रभाग, राष्ट्रीय सूचना विज्ञान केंद्र, एक ब्लॉक, सीजीओ कॉम्प्लेक्स, लोधी रोड, नई दिल्ली 110003 के नाम पर प्रस्तुत किया जाना चाहिए।<br></span><span style="font-size: 12px; text-align: justify;">
                &nbsp;&nbsp;&nbsp;&nbsp;Pre-receipted bill (revenue stamped) in triplicate along with relevant documents like attendance sheet, feedback, etc. should be submitted in the name of Training Division, National Informatics Centre, A Block, CGO Complex, Lodhi Road, New Delhi 110003 for processing, immediately after the conclusion of training program.
            </span><br>
            <br>
            <span style="font-size: 11px; text-align: justify;">
                6. संस्थान को बैंक खाता संख्या, आईएफएससी कोड, बैंक का नाम, संस्थान के बिल/लेटर हेड पर बैंक का पता या रद्द चेक प्रदान करना सुनिश्चित करना चाहिए।<br></span><span style="font-size: 12px; text-align: justify;">
                &nbsp;&nbsp;&nbsp;&nbsp;The institute should ensure to provide the bank account no., IFSC Code, Bank name, Bank address on the invoice/letter head of the institute or a cancelled cheque.
            </span><br>
            <br>
            <span style="font-size: 11px; text-align: justify;">
                7. भुगतान वास्तविक प्रतिभागियों की संख्या के अनुसार किया जाएगा।<br></span><span style="font-size: 12px; text-align: justify;">
                &nbsp;&nbsp;&nbsp;&nbsp;Payment will be released as per actual number of participants.
            </span><br>
            <br>
            <span style="font-size: 11px; text-align: justify;">
                8. कृपया इस कार्य आदेश की प्राप्ति की पुष्टि करें।<br></span><span style="font-size: 12px; text-align: justify;">
                &nbsp;&nbsp;&nbsp;&nbsp;Please acknowledge the receipt of this work order.
            </span>
        </div>
    </div>
    <br><br>
    <div class="col offset-8 text-right signature" style="text-align: right;">
        <span style="font-size: 11px;">सादर / Yours sincerely,</span>
    </div>
    <br><br>
    <br>
    <div class="col offset-8 text-right" style="text-align: right;">
        <span style="font-size: 11px;">({{$sectionOfficer->fullname_hindi ?? ''}}/{{$sectionOfficer->fullname ?? ''}})</span><br />
        <span style="font-size: 11px;">{{$sectionOfficer->designation_hindi ?? ''}}/{{$sectionOfficer->designation ?? ''}}</span>
    </div>
    <br><br>
    <div class="row">
        <div class="col">
            <span style="font-weight: 700; font-size: 11px;">प्रतिलिपि / Copy to:</span><br>
            <span style="font-size: 11px;">1. समूहाध्यक्ष (प्रशिक्षण)/समूहाध्यक्ष (प्रशिक्षण) / HoG(Training)/HoD(Training)</span><br>
            <span style="font-size: 11px;">2. गार्ड फ़ाइल / कार्यालय फ़ाइल / Guard File / Office File</span>
        </div>
    </div>
</div>