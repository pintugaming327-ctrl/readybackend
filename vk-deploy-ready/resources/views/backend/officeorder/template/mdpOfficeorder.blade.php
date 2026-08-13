@foreach ($officeordersdetails as $officeordersdata1)
@endforeach
@php
    $s_date = new DateTime($officeordersdata1->sdate);
    $e_date = new DateTime($officeordersdata1->edate);
    
    $interval = $s_date->diff($e_date);
    
    $diff1 = $interval->format('%R%a');
    $diff2 = trim(str_replace('+', ' ', $diff1));
    if ($diff2 > 9) {
        $diff = $diff2 + 1;
    } else {
        $diff = '0' . $diff2 + 1;
    }
@endphp
<div class="container" id="tblCustomers">
    <div class="row text-center" style="text-align:center;">
        <div class="col" style="font-size:14px;">
            <strong>File No.
                {{-- {{ $officeordersdata1->track_name }}- --}}
                {{ $officeordersdata1->file_no }}</strong><br>
            <strong>भारत सरकार / Government of India</strong><br>
            <strong>इलेक्ट्रॉनिकी और सूचना प्रौद्योगिकी मंत्रालय</strong><br>
            <strong>Ministry of Electronics and Information Technology</strong><br>
            <strong>राष्ट्रीय सूचना-विज्ञान केंद्र / National Informatics Centre</strong><br>
            <strong>प्रशिक्षण प्रभाग / Training Division </strong><br>
            <strong>प्रबंधन विकास कार्यक्रम / Management Development Program</strong> <br>
            <strong>ए-ब्लॉक, केंद्रीय सरकार कार्यालय परिसर, लोधी रोड, नई दिल्ली-110003</strong><br>
            <strong>A-Block, Central Government Office Complex, Lodi Road, New Delhi-110003</strong><br>
        </div>
    </div>
    <div class="row">
        <div class="col text-right" style="text-align:right;font-size: 13px; font-weight: bold;">
            <p>दिनांक/ Dated: {{ date('d/m/Y', strtotime($officeordersdata1->created_at)) }}</p>
        </div>
    </div>
    <div class="row">
        <div class="col text-center" style="text-align:center;font-size: 14px; font-weight: bold;">
            <span style="text-align:center; font-size: 12px;font-weight: 700;">कार्यालय आदेश / Office Order </span>
        </div>
    </div>
    &nbsp;&nbsp;
    <div class="row mt-2" style="text-align:justify;">
        <div class="col">
            <span style=" font-size: 11px;text-align: justify;">एनआईसी के निम्नलिखित अधिकारियों
                को&nbsp;<b>{{ date('d-m-Y', strtotime($officeordersdata1->sdate)) }}</b>&nbsp;से
                <b>&nbsp;{{ date('d-m-Y', strtotime($officeordersdata1->edate)) }}</b>
                के दौरान, @if(!empty($officeordersdata1->venue_name_hindi)){{$officeordersdata1->venue_name_hindi}} @else {{$officeordersdata1->address }} @endif, {{ $officeordersdata1->city }},
                {{ $officeordersdata1->state }}, में प्रशिक्षण प्रभाग,एनआईसी मुख्यालय द्वारा आयोजित,
                {{ $diff }}-दिवसीय आवासीय प्रशिक्षण कार्यक्रम में भाग लेने के लिए नामित किया गया है
                :</span><br>
                <span style=" font-size: 12px;text-align: justify;">The following officers of NIC are hereby nominated to attend the
                {{ $diff }}-day(s) Residential Training Programme on "{{ $officeordersdata1->title }}" to be
                organized by the
                Training Division, NIC HQ at {{ $officeordersdata1->address }}, {{ $officeordersdata1->city }},
                {{ $officeordersdata1->state }},
                during&nbsp;<strong>{{ date('d-m-Y', strtotime($officeordersdata1->sdate)) }} to
                    {{ date('d-m-Y', strtotime($officeordersdata1->edate)) }}:</strong></span>
        </div>
    </div>
    &nbsp;
    &nbsp;

    <div class="row">
        <div class="col" style="display:flex;justify-content:center;">
            <table class=" table table-bordered" style="border: 1px solid black;width:100%">
                <thead style="border: 1px solid black;">
                    <tr style="border: 1px solid black;">
                        <th style="border: 1px solid black;width:20px;"><span style=" font-size: 11px;">क्र.सं / S.NO.</span></th>
                        <th style="border: 1px solid black;width:25px;"><span style=" font-size: 11px;">कर्मचारी कोड / E.Code</span></th>
                        <th style="border: 1px solid black;"><span style=" font-size: 11px;">नाम / Name(Mr./Ms.)</span></th>
                        <th style="border: 1px solid black;"><span style=" font-size: 11px;">पदनाम / Designation</span></th>
                        <th style="border: 1px solid black;"><span style=" font-size: 11px;">ईमेल पता / Email Address</span></th>
                        <th style="border: 1px solid black;"><span style=" font-size: 11px;">तैनाती का स्थान / Place of Posting</span></th>
                    </tr>
                </thead>
                <tbody style="border: 1px solid black;" class="userdetails">
                    <tr >

                        @foreach ($officeorderCandidate as $candidate)
                            <td style="text-align:center;"><span style="font-size: 10px;">{{ $loop->iteration }}</span></td>
                            <td style="text-align:center;"><span style="font-size: 10px;">{{ $candidate->empcode }}</span></td>
                            <td><span style="font-size: 10px;">&nbsp;&nbsp;{{ $candidate->fullname_hindi }}
                                <br>&nbsp;&nbsp;{{ $candidate->fname }} {{ $candidate->lname }}</span>
                            </td>
                            <td><span style=" font-size: 10px;">&nbsp;&nbsp;{{ $candidate->designation_hindi }}
                                <br>&nbsp;&nbsp;{{ $candidate->designation }}</span>
                            </td>
                            <td ><span style="font-size: 10px;">&nbsp;&nbsp;{{ $candidate->email }}</span></td>
                            <td ><span style=" font-size: 10px;">&nbsp;&nbsp;@if($candidate->state_id==44 || $candidate->state_id==1){{$candidate->div_name}}<br>&nbsp;@endif {{ $candidate->statename }}/{{ $candidate->state_hindi }}</span>
                            </td>
                    </tr>
                    @endforeach

                </tbody>
            </table>
        </div>
    </div>
    <p></p>
    <p></p>
    <p></p>
    <br>
    <div class="row" style="margin-top:10px;">
        <div class="col" > 
            
            <table style="border: none;">
                <tr> 
                <td style="vertical-align: top;border: none;"><span style=" font-size: 11px;text-align: center;">2.</span></td>
                    <td style="border:none;">
            <span style=" font-size: 11px;text-align: justify;">यह कार्यक्रम एनआईसी द्वारा प्रायोजित है और इस आवासीय प्रशिक्षण के दौरान
                    ठहरने, खाने की सारी व्यवस्था "@if(!empty($officeordersdata1->venue_name_hindi)){{$officeordersdata1->venue_name_hindi}} @else {{$officeordersdata1->address }} @endif, {{ $officeordersdata1->city }}" द्वारा की जाएगी। सभी प्रतिभागी {{date('j F, Y', strtotime('-1 day', strtotime($officeordersdata1->sdate)))}}
                    की शाम से लेकर {{date('j F, Y', strtotime('+1 day', strtotime($officeordersdata1->edate)))}} पूर्वाहन/कार्यक्रम के अंत तक, "{{ $officeordersdata1->address }}"
                    परिसर (अतिथि गृह)" में ठहरेंगे |</span>
                    <br>
                    <span style=" font-size: 12px;text-align: justify;">This programme is sponsored by NIC and all the boarding/lodging during this residental
                training shall be provided by "{{ $officeordersdata1->address }}, {{ $officeordersdata1->city }}".The participants will stay at {{ $officeordersdata1->address }} (Guest
                House) from the Evening of {{date('j F, Y', strtotime('-1 day', strtotime($officeordersdata1->sdate)))}} / {{date('j F, Y', strtotime('+1 day', strtotime($officeordersdata1->edate)))}} Forenoon/till the end of this programme.
</span>
    <br>
    <br>
    <td>
</tr>
    @foreach ($coordinatorDetails as $coordinator)

                @php    
                $coordinator_fullname_hindi= !(empty($coordinator->coordinator_fullname_hindi))?$coordinator->coordinator_fullname_hindi:$coordinator->coordinator_fullname;
                $coordinator_designation_hindi= !(empty($coordinator->coordinator_designation_hindi))?$coordinator->coordinator_designation_hindi:$coordinator->coordinator_designation;
                $coordinator_place_of_posting_hindi= !(empty($coordinator->coordinator_place_of_posting_hindi))?$coordinator->coordinator_place_of_posting_hindi:$coordinator->coordinator_place_of_posting;
                $coordinator_coordinator_emp_title=(!empty($coordinator->coordinator_emp_title))?$coordinator->coordinator_emp_title:'';
                $coordinator_mobile=(!empty($coordinator->coordinator_mobile))?$coordinator->coordinator_mobile:'';
                @endphp   
        
        @if ($loop->count == 1)
            @php
                $corrdinator_details = $coordinator_fullname_hindi . ', ' . $coordinator_designation_hindi .', '. $coordinator_place_of_posting_hindi. ' (मोबाइल नंबर: ' . $coordinator_mobile . ')';
                $corrdinator_details_english = $coordinator_coordinator_emp_title.' '.$coordinator->coordinator_fullname . ', ' . $coordinator->coordinator_designation . ' (Mobile No.: ' . $coordinator->coordinator_place_of_posting . ')';
            @endphp
        @else
        
            @if($loop->iteration==1)
          @php  
          $corrdinator_details = $coordinator_fullname_hindi . ', ' . $coordinator_designation_hindi . ', '. $coordinator_place_of_posting_hindi. ' (मोबाइल नंबर: ' . $coordinator_mobile . ')';
          $corrdinator_details_english = $coordinator_coordinator_emp_title.' '.$coordinator->coordinator_fullname . ', ' . $coordinator->coordinator_designation .', '. $coordinator->coordinator_place_of_posting.' (Mobile No.: ' . $coordinator_mobile. ')';
          @endphp
            @else
            @php
                $corrdinator_details = $coordinator_fullname_hindi . ', ' . $coordinator_designation_hindi . ', '. $coordinator_place_of_posting_hindi. ' (मोबाइल नंबर: ' . $coordinator_mobile . ')' . ' और ' . $corrdinator_details;
                $corrdinator_details_english= $coordinator_coordinator_emp_title.' '.$coordinator->coordinator_fullname . ', ' . $coordinator->coordinator_designation . ', '. $coordinator->coordinator_place_of_posting.' (Mobile No.: ' . $coordinator_mobile. ')' . ' & ' . $corrdinator_details_english;
           @endphp
            @endif
        @endif
    @endforeach

    <tr>
        <td style="vertical-align: top;border: none;"><span style=" font-size: 11px;text-align: center;">3.</span></td>
        <td style="border:none;">
    
            <span style=" font-size: 11px;text-align: justify;">इस कार्यक्रम को <b> {{ $corrdinator_details }}
                </b> द्वारा
                समन्यवित किया जाएगा। |</span><br>
                <span style=" font-size: 12px;text-align: justify;">This programme shall be coordinated by <b>
                    {{ $corrdinator_details_english }}</b>.</span>
                    <br>
                    <br>
</td>
</tr>
    
    @if ($officeordersdata1->expense == 1)
    <tr>
                <td style="vertical-align: top;border: none;"><span style=" font-size: 11px;text-align: center;">4.</span></td> 
                <td style="border:none;">
            <span style="font-size: 11px;text-align: justify;">नामित अधिकारी/पदाधिकारी टीए / डीए के लिए,
                पात्रता के
                अनुसार, हकदार हैं। टीए / डीए को बजट शीर्ष 'डीटीई - प्रशिक्षण' अथवा 'डीटीई' के तहत दर्ज किया
                जा सकता है। </span><br><span style=" font-size: 12px;text-align: justify;">Nominated Officers are entitled for TA/DA, as per entitlement. TA/DA may be
     
                           booked under Budget Head 'DTE - Training' or 'DTE'.</span>
                           <br>
                           <br>
</td>
</tr>
    @endif
    <tr>
        <td style="vertical-align: top;border: none;"> <span  style=" font-size: 11px;text-align: center;">{{ $officeordersdata1->expense == 1 ? '5' : '4' }}.</span></td>
        <td style="border:none;">
            <span style="font-size: 11px;text-align: justify;">सभी नामित अधिकारियों को उपरोक्त प्रशिक्षण कार्यक्रम में सकारात्मक रूप से भाग लेना जरूरी है और सरकार को
                किसी भी प्रकार के नुकसान से बचाने के लिए इस स्तर पर नाम वापस लेने की अनुमति नहीं है |</span><br>
                <span style=" font-size: 12px;text-align: justify;">All nominated Officers are required to positively attend the above training
                program and no withdrawals are permissible at this stage to avoid any kind of loss to the Government.</span>
                <br>
                <br>
</td>
</tr>
    
<tr>
        <td style="vertical-align: top;border: none;"><span style=" font-size: 11px;text-align: center;"></span></td>
        <td style="border:none;">
            <span style="font-size: 11px;text-align: justify;">इसे सक्षम&nbsp;अधिकारी&nbsp;की अनुमति से
                जारी किया जा रहा है |</span><br>
                <span style=" font-size: 12px;text-align: justify;">This is issued with the approval of the Competent Authority.</span>
</td>
</tr>
</table>
</div>
</div>
{{-- {{ remove title }} --}}
     @php 
     $signing_name=$usersign->fullname_hindi ?? $usersign->lname;
     $signing_authority_fullname_hindi= App\Helpers\General\HtmlHelper::removeTitleFromName($signing_name);
     @endphp
<div class="row signature">
        <div class="col offset-8 text-right" style="text-align: right;">
            <span style="font-size: 11px;">{{ $signing_authority_fullname_hindi }}</span> /
            <span style="font-weight:700;">{{ $usersign->lname }}</span><br>
            <span style=" font-size: 11px;"> {{$usersign->designation_hindi}} ( {{!empty($usersign->place_of_posting_hindi)?$usersign->place_of_posting_hindi:$usersign->place_of_posting}} )</span> /
            <span style="font-weight:700;">{{ $usersign->designation }}({{$usersign->place_of_posting}})</span><br>
            <span style=" font-size: 11px;">दूरभाष </span>/ <span style="font-size:12px">Telephone:
                {{ $usersign->stdcode }}
                {{ $usersign->telephone }}</span> <br>
            <span style=" font-size: 11px;">ई-मेल </span>/ <span style="font-size:12px">e-Mail:
                <u>{{ $usersign->email }}</u></span>
            <br>
        </div>
</div>
    <div class="row">
    <div class="col">
               <span  style="text-align:center; font-size: 11px;font-weight: 700;">प्रतिलिपि / Copy to:</span><br>
            <span style="text-align:center; font-size: 11px;">1. महानिदेशक कार्यालय, एनआईसी, को सूचना हेतु  / O/o DG, NIC, for kind information<br>
            <span style="text-align:center; font-size: 11px;">2. {{$copyto->title_hindi}},  / {{$copyto->title}}<br>
            <span style="text-align:center; font-size: 11px;">3. समूहाध्यक्ष (प्रशिक्षण) / प्रभागाध्यक्ष (प्रशिक्षण) / HoG (Training) / HoD (Training) <br>
            <span style="text-align:center; font-size: 11px;">4. सभी समूहाध्यक्ष, को सूचना हेतु / All HoG, for kind information <br>
            <span style="text-align:center; font-size: 11px;">5. सभी राज्य सूचना-विज्ञान अधिकारी, को सूचना हेतु  / All State Informatics Officer, for kind information<br>
            <span style="text-align:center; font-size: 11px;">6. सामान्य प्रशासन अनुभाग, को सूचना हेतु  /  General Administration Section, for kind information <br> 
            <!--<span style="text-align:center; font-size: 11px;">5. प्रभागाध्यक्ष (प्रशिक्षण) / HoD (Training) <br>-->
            <span style="text-align:center; font-size: 11px;">7. सभी आहरण एवं संवितरण अधिकारी, को सूचना हेतु  /  All Drawing and Disbursing Officer, for kind information <br>
            <span style="text-align:center; font-size: 11px;">8. सभी नामित पदाधिकारी -&nbsp; डिजिटल एनआईसी और ईमेल के माध्यम से  / All the nominated
            officers through Digital NIC and eMail <br>
            <span style="text-align:center; font-size: 11px;">9. कार्यालय प्रति / Office Copy<br>
            </div>
    </div>
