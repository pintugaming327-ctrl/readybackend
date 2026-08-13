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
        $diff = $diff2 + 1;
    }
    $todate=date('dS',strtotime($officeordersdata1->sdate));
    $todateHindi=date('d',strtotime($officeordersdata1->sdate));
    $enddate=date('jS F, Y',strtotime($officeordersdata1->edate));
    $enddateHindi=date('d',strtotime($officeordersdata1->edate));
    $yearHindi=date('Y',strtotime($officeordersdata1->edate));
    $monthname=date('F',strtotime($officeordersdata1->edate));
    $monthNameHindi=$monthsName[$monthname];
    $endDateHindi= $enddateHindi.' '.$monthNameHindi.', '.$yearHindi;
@endphp
<div class="container" id="tblCustomers">
    <div class="row" style="text-align:center;">
        <div class="col" style="font-size:14px;">
            <strong>File No.{{ $officeordersdata1->track_name }}-{{ $officeordersdata1->file_no }}</strong><br>
            <strong>भारत सरकार / Government of India</strong><br>
            <strong>इलेक्ट्रॉनिकी और सूचना प्रौद्योगिकी मंत्रालय</strong><br>
            <strong>Ministry of Electronics and Information Technology</strong><br>
            <strong>राष्ट्रीय सूचना-विज्ञान केंद्र / National Informatics Centre</strong><br>
            <strong>प्रशिक्षण प्रभाग / Training Division </strong><br>
            @if ($officeordersdata1->track_id == 1)
                <strong>प्रौद्योगिकी विकास कार्यक्रम / Technology Development Program</strong><br>
            @elseif($officeordersdata1->track_id == 2)
                <strong>प्रबंधन विकास कार्यक्रम / Management Development Program</strong> <br>
            @endif
            <strong>ए-ब्लॉक, केंद्रीय सरकार कार्यालय परिसर, लोधी रोड, नई दिल्ली-110003</strong><br>
            <strong>A-Block, Central Government Office Complex, Lodi Road, New Delhi-110003</strong><br>
        </div>
    </div>
    <div class="row">
        <div class="col text-right" style="text-align:right;font-size: 13px; font-weight: bold;">
            <p>दिनांक/ Dated: {{ \Carbon\Carbon::now()->format('d/m/Y') }}</p>
        </div>
    </div>

    <div class="row">
        <div class="col text-center" style="text-align:center;font-size: 14px; font-weight: bold;">
            <span style="text-align:center; font-size: 12px;font-weight: 400;">शुद्धिपत्र / CORRIGENDUM {{!empty($corrigendumCountRoman)?"- $corrigendumCountRoman":''}}</span>
        </div>
    </div>
<br>
    <div class="row mt-2">
        <div class="col">
            <span style=" font-size: 13px;">कार्यालय आदेश संख्या
                <b>{{ $officeordersdata1->file_no }}</b> दिनांक <b>{{ date('d.m.Y', strtotime($officeordersdata1->createdat)) }} </b> की निरंतरता में निम्नलिखित अधिकारियो को <b>{{$todateHindi}}</b>&nbsp;से <b>&nbsp;{{$endDateHindi}}</b>
                के दौरान, {{$officeordersdata1->venue_name_hindi ?? $officeordersdata1->address }}, {{ $officeordersdata1->city }},
                {{ $officeordersdata1->state }} द्वारा आयोजित, "{{$officeordersdata1->title}}" पर {{ $diff }} दिवसीय आवासीय प्रशिक्षण कार्यक्रम में भाग लेने के लिए, निम्नानुसार परिवर्तित/नामांकित किया गया है: </span><br>
            <span style=" font-size: 13px;">In continuation of Office Order No. <b>{{ $officeordersdata1->file_no }}</b> dated {{ date('d.m.Y', strtotime($officeordersdata1->createdat)) }}, names of the following officers  have been replaced/nominated to attend {{ $diff }} days residential training program on <b>"{{$officeordersdata1->title}}"</b> at {{$officeordersdata1->address }} ,w.e.f. <b>{{$todate}}</b>&nbsp;to <b>{{$enddate}}</b>, as under:</span>
        </div>
    </div>
    &nbsp;
    &nbsp;

    <div class="row">

        <div class="col" style="display:flex;justify-content:center;">
            <table class=" table table-bordered" style="border: 1px solid black;border-spacing:0px">
                <thead >
                    <tr >
                        <th style=" font-size: 8px;"><span style=" font-size: 13px;">Name of Officer withdrawn</span></th>
                        <th style=" font-size: 8px;"><span style=" font-size: 13px;">Email Address</span></th>
                    </tr>
                </thead>
                <tbody class="userdetails" >
                    <tr>
                        @foreach ($corrigendum_candidate['delete'] as $candidate)
                           
                            <td style="font-size: 6px;"><span
                                    style=" font-size: 13px;border: 1px solid black;">{{ $candidate->fullname_hindi }} <br>{{ $candidate->designation_hindi }}, {{ $candidate->state_hindi }}</span>
                                <hr>{{ $candidate->fname }} {{ $candidate->lname }} [{{ $candidate->empcode }}],
                                <br>
                                {{ $candidate->designation }}, {{ $candidate->statename }}
                            </td>
                            <td style="font-size: 6px;border: 1px solid black;">{{ $candidate->email }}</td>
                    </tr>
                    @endforeach

                </tbody>
            </table>

            <table class="table table-bordered" style="border: 1px solid black;border-spacing:0px">
                <thead >
                    <tr style="border: 1px solid black;">
                        <th style="border: 1px solid black; font-size: 8px;"><span style=" font-size: 13px;">Name of Officer nominated / State Unit</span></th>
                        <th style="border: 1px solid black; font-size: 8px;"><span style=" font-size: 13px;">Email Address</span></th>
                       
                    </tr>
                </thead>
                <tbody class="userdetails">
                    <tr>
                        @foreach ($corrigendum_candidate['add'] as $candidate)
                           
                            <td style="font-size: 6px;"><span
                                    style=" font-size: 13px;border: 1px solid black;">{{ $candidate->fullname_hindi }},<br>{{ $candidate->designation_hindi }}, {{ $candidate->state_hindi }}</span>
                                <hr>{{ $candidate->fname }} {{ $candidate->lname }} [{{ $candidate->empcode }}],
                                <br>
                                {{ $candidate->designation }}, {{ $candidate->statename }}
                            </td>
                            <td style="font-size: 6px;border: 1px solid black;">{{ $candidate->email }}</td>
                    </tr>
                    @endforeach
                    
                </tbody>
            </table>
        </div>
        <br>
        <br>
        <div class="row mt-3">
            <div class="col">
                <span style=" font-size: 13px;">कार्यालय आदेश की अन्य अंतर्वस्तु अपरिवर्तित
                    रहेगी।</span><br>
                <span style=" font-size: 13px;">The other contents of the Office Order remain
                    unchanged.</span>
            </div>
        </div>
        <br>
        <div class="row mt-3">
            <div class="col">
                <span style=" font-size: 13px;">इसे सक्षम&nbsp;अधिकारी&nbsp;की अनुमति से
                    जारी किया जा रहा है |</span> <br>
                <span style=" font-size: 13px;">This issues with the approval of the Competent
                    Authority.</span>
            </div>
        </div>
        @php 
     $string=$usersign->signing_authority_fullname_hindi;
     $string_arr=explode(' ',$string);
     $signing_authority_fullname_hindi=ltrim($string,$string_arr[0]);
     @endphp
        <div class="row">
            <div class="col offset-8 text-right" style="text-align: right;">
                <span style="font-size: 11px;">{{$signing_authority_fullname_hindi }}</span> /
                <span style="font-weight:500;font-size: 12px">{{ $usersign->lname }}</span><br>
                <span style=" font-size: 11px;">{{$usersign->designation_hindi}} ( {{!empty($usersign->place_of_posting_hindi)?$usersign->place_of_posting_hindi:$usersign->place_of_posting}} )</span> /
                <span style="font-weight:500;font-size: 12px">{{ $usersign->designation }}({{$usersign->place_of_posting}})</span><br>
                <span style=" font-size: 11px;">दूरभाष </span>/ <span style="font-size:12px">Telephone:
                    {{ $usersign->stdcode }}
                    {{ $usersign->telephone }}</span> <br>
                <span style=" font-size: 11px;">ई-मेल </span>/ <span style="font-size:12px">e-Mail:
                    <u>{{ $usersign->email }}</u></span>
                <br>
            </div>
        </div>
        
        <div class="row">
            <div class="col" style="font-size: 13px;font-weight: bold;">
 <span  style="text-align:center; font-size: 11px;font-weight: 700;">प्रतिलिपि / Copy to:</span><br>
               <span style="text-align:center; font-size: 11px;">1. महानिदेशक कार्यालय, एनआईसी, को सूचना हेतु  / O/o DG, NIC, for kind information<br>
            <span style="text-align:center; font-size: 11px;">2. {{$copyto->title_hindi}},  / {{$copyto->title}}<br>
            <span style="text-align:center; font-size: 11px;">3. समूहाध्यक्ष (प्रशिक्षण) / HoG (Training) <br>
	    <span style="text-align:center; font-size: 11px;">4. सभी राज्य सूचना-विज्ञान अधिकारी, को सूचना हेतु  / All State Informatics Officer, for kind information<br>
            <span style="text-align:center; font-size: 11px;">5. प्रभागाध्यक्ष (प्रशिक्षण) / HoD (Training) <br>
            <span style="text-align:center; font-size: 11px;">6. सभी आहरण एवं संवितरण अधिकारी, को सूचना हेतु  /  All Drawing and Disbursing Officer, for kind information <br>
            <span style="text-align:center; font-size: 11px;">7. सभी नामित पदाधिकारी -&nbsp; डिजिटल एनआईसी और ईमेल के माध्यम से  / All the nominated
            officers through Digital NIC and eMail <br>
            <span style="text-align:center; font-size: 11px;">8. कार्यालय प्रति / Office Copy<br>
            </div>
        </div>
