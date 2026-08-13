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
        <div class="col text-center" >
            <span style="text-align:center; font-size: 12px;font-weight: 700;">To,</span>
            <span style="text-align:center; font-size: 12px;font-weight: 700;">Dean/Director/Chairman </span><br/>
            <span style="text-align:center; font-size: 12px;font-weight: 700;">{{$institute->name ?? ''}} </span><br/>
            <span style="text-align:center; font-size: 12px;font-weight: 700;">{{$institute->phone ?? ''}}, {{$institute->email ?? ''}}</span><br/>
            <span style="text-align:center; font-size: 12px;font-weight: 700;">{{$institute->address ?? ''}} </span>
        </div>
    </div>
    &nbsp;&nbsp;
    <div class="row">
        <div class="col text-center" style="text-align:center;" >
            <span style="text-align:center; font-size: 12px;font-weight: 700;">Work Order No: NIC/Training/{{$financialYear}}/{{$workOrderNumber}}</span>
        </div>
    </div>
    &nbsp;&nbsp;
    <div class="row">
        <div class="col" >
           
            <span style=" font-size: 11px; text-align: justify;"><strong>Subject:   Work Order for </strong>{{ $days ?? ''}} days residential training program on <b>.....</b>, to be conducted at <b>{{$institute->address ?? ''}}</b> during <b>...........</b>.</span>
            <br/> 
            <br/>   
            <span style=" font-size: 11px; text-align: justify;"><strong>Attention: </strong>Shri {{ $faculty->name ?? ''}}  , Mobile No. {{$faculty->mobile ?? ''}}, Email- {{$faculty->email ?? ''}}</span>
        </div>
    </div>
    <div class="row">
        <div class="col" >
           
            <span style=" font-size: 11px; text-align: justify;">Dear Sir,</span>
            <br/> <br/>   
            <span style=" font-size: 11px; text-align: justify;">I am directed to invite the reference of your letter No. ------- / eMail dated  ……………………………………..- 
                wherein you have quoted the rate for .......... days residential training program on <b>.......</b>, to be conducted at <b>{{$institute->address ?? ''}}</b> during <b>...............</b>.</span>
            <br/> <br/>   
            <span style=" font-size: 11px; text-align: justify;">We are pleased to inform that the Competent Authority has accepted your rates as per specifications and the terms and conditions as under:-</span>
        </div>
    </div><br/><br/>
    <div class="row" style="margin-bottom:20px;">
    <div class="col" style="display: flex; justify-content: center;">
    <div style="width: 100%; overflow-x: auto;">
    <table class="table table-bordered" style="width: 100%; border-collapse: collapse; border: 1px solid black;">
    <thead>
        <tr>
            <td colspan="7" style="text-align: center; font-weight: bold; padding: 10px;">
            <strong> Training Program on .............. during .............. </strong>
            </td>
        </tr>
        <tr style="border: 1px solid black; text-align: center;">
            <th style="border: 1px solid black;">Sl. No.</th>
            <th style="border: 1px solid black;">Description</th>
            <th style="border: 1px solid black;">Cost</th>
            <th style="border: 1px solid black;">No. of Days</th>
            <th style="border: 1px solid black;">No. of participants</th>
            <th style="border: 1px solid black;">Cost/participant</th>
            <th style="border: 1px solid black;">Total Amount (₹)</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td style="text-align: center;"><span style="font-size: 11px;">1.</span></td>
            <td><span style="font-size: 11px;"><strong>Fixed items:</strong><br>1. Hall/Conference Room<br>2. 2 executive rooms</span></td>
            <td><span style="font-size: 11px;">Rs.8000/day<br>Rs.1500/day</span></td>
            <td style="text-align: center;"><span style="font-size: 11px;">5</span></td>
            <td style="text-align: center;"><span style="font-size: 11px;">-</span></td>
            <td style="text-align: center;"><span style="font-size: 11px;">-</span></td>
            <td style="text-align: center;"><span style="font-size: 11px;">8000 x no. of days</span></td>
        </tr>
        <tr>
            <td style="text-align: center;"><span style="font-size: 11px;">2.</span></td>
            <td><span style="font-size: 11px;"><strong>Variable items:</strong><br>1. Room (Single Occupancy)<br>2. Food</span></td>
            <td></td>
            <td style="text-align: center;"><span style="font-size: 11px;">6</span></td>
            <td style="text-align: center;"><span style="font-size: 11px;">30</span></td>
            <td style="text-align: center;"><span style="font-size: 11px;">-</span></td>
            <td style="text-align: center;"><span style="font-size: 11px;">Rs. ------- /-</span></td>
        </tr>
        <tr>
            <td style="text-align: center;"><span style="font-size: 11px;">3.</span></td>
            <td><span style="font-size: 11px;"><strong>Variable items (Training Coordinator / Faculty + support staff):</strong><br>1. Food</span></td>
            <td></td>
            <td style="text-align: center;"><span style="font-size: 11px;">5</span></td>
            <td style="text-align: center;"><span style="font-size: 11px;">10</span></td>
            <td style="text-align: center;"><span style="font-size: 11px;">-</span></td>
            <td style="text-align: center;"><span style="font-size: 11px;">-</span></td>
        </tr>
        <tr>
            <td colspan="6" style="text-align: end;"><span style="font-size: 11px;"><strong>GST@ - %</strong></span></td>
            <td style="text-align: center;"><span style="font-size: 11px;">Rs. ------- /-</span></td>
        </tr>
        <tr>
            <td colspan="6" style="text-align: end;"><span style="font-size: 11px;"><strong>Total including GST</strong></span></td>
            <td style="text-align: center;"><span style="font-size: 11px;">Rs. ------- /-</span></td>
        </tr>
    </tbody>
</table>
</div>
</div>
    </div><br/><br/>
    <div class="row">
        <div class="col">
                   <span  style="text-align:center; font-size: 11px;font-weight: 700;">Terms and Conditions:</span><br>
                <span style="text-align:center; font-size: 11px;">1. The Boarding, Lodging and Transportation (if any) during this residential training shall be provided by the [institute name]. The participants will stay at {{$institute->name ?? ''}} from the afternoon of the day before the commencement of the training till forenoon of the day following the last day of training programme.<br>
                <span style="text-align:center; font-size: 11px;">2. Payment will be released as per actual number of participants.<br>
                <span style="text-align:center; font-size: 11px;"><strong>3. Batch Size may vary between 25 to 35 participants. </strong><br>
                <span style="text-align:center; font-size: 11px;">4. The number of training programs may vary under unforeseen circumstances. However the institute will be informed in advance in such a case. <br>
                <span style="text-align:center; font-size: 11px;">5. NIC may suspend future batches, if any service is not found up to the mark and/or not conforming to the approved specifications.<br>
                <span style="text-align:center; font-size: 11px;">6. Pre-receipted bill (revenue stamped) in triplicate along with relevant documents like attendance sheet, feedback, etc. should be submitted in the name of National Informatics Centre, A Block, CGO Complex, Lodhi Road, New Delhi 110003 for processing, immediately after the conclusion of training program.<br>
                <span style="text-align:center; font-size: 11px;">7. The institute should ensure to provide the bank account no., IFSC Code, Bank name, Bank address on the invoice/letter head of the institute or a cancelled cheque. <br>
                <span style="text-align:center; font-size: 11px;">8. The Institute should ensure that the transport facility provided, if any, should be fully sanitized.<br>
                <span style="text-align:center; font-size: 11px;">9. Please acknowledge the receipt of this work order.<br>
                </div>
        </div><br/><br/>

        <div class="col offset-8 text-right" style="text-align: right;">
            <span style="font-size: 11px;">Yours faithfully,</span>
        </div>
    </div>
    <br/>

        <div class="col offset-8 text-right" style="text-align: right;">
            <span style="font-size: 11px;">( {{$sectionOfficer->fullname ?? ''}})</span><br/>
            <span style="font-size: 11px;">{{$sectionOfficer->designation ?? ''}}, Training</span>
        </div>
    </div>
    <div class="row">
        <div class="col">
                <span  style="text-align:center; font-size: 11px;font-weight: 700;">Copy to:</span><br>
                <span style="text-align:center; font-size: 11px;">1. HoG(Training)/HoD(Training)<br>
                <span style="text-align:center; font-size: 11px;">2. Guard File/Office File<br>
                </div>
        </div>