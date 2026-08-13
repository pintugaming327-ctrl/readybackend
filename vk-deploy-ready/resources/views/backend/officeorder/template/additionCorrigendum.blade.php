@php
    $s_date = new DateTime($officeordersdetails->sdate);
    $e_date = new DateTime($officeordersdetails->edate);

    $interval = $s_date->diff($e_date);
    $diff1 = $interval->format('%R%a');
    $diff2 = trim(str_replace('+', ' ', $diff1));
    if ($diff2 > 9) {
        $diff = $diff2 + 1;
    } else {
        $diff = $diff2 + 1;
    }
    $todate=date('dS',strtotime($officeordersdetails->sdate));
    $todateHindi=date('d',strtotime($officeordersdetails->sdate));
    $enddate=date('jS F, Y',strtotime($officeordersdetails->edate));
    $enddateHindi=date('d',strtotime($officeordersdetails->edate));
    $yearHindi=date('Y',strtotime($officeordersdetails->edate));
    $monthname=date('F',strtotime($officeordersdetails->edate));
    $monthNameHindi=$monthsName[$monthname];
    $endDateHindi= $enddateHindi.' '.$monthNameHindi.', '.$yearHindi;

@endphp
<div class="container" id="tblCustomers">
    <div class="row" style="text-align:center;">
        <div class="col" style="font-size:14px;">File No.
                {{-- {{ $officeordersdetails->track_name }}- --}}{{ $officeordersdetails->file_no }}</strong><br>
            <strong>भारत सरकार / Government of India</strong><br>
            <strong>इलेक्ट्रॉनिकी और सूचना प्रौद्योगिकी मंत्रालय</strong><br>
            <strong>Ministry of Electronics and Information Technology</strong><br>
            <strong>राष्ट्रीय सूचना-विज्ञान केंद्र / National Informatics Centre</strong><br>
            <strong>प्रशिक्षण प्रभाग / Training Division </strong><br>
            {{-- @if ($officeordersdetails->track_id == 1)
                <strong>प्रौद्योगिकी विकास कार्यक्रम / Technology Development Program</strong><br>
            @elseif($officeordersdetails->track_id == 2)
                <strong>प्रबंधन विकास कार्यक्रम / Management Development Program</strong> <br>
            @endif 
            --}}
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
            <span style="text-align:center; font-size: 12px;font-weight: 700;">परिशिष्ट / ADDENDUM {{!empty($corrigendumCountRoman)?"- $corrigendumCountRoman":''}}</span>
        </div>
    </div>
<br>
    <div class="row mt-2" style="text-align:justify;">
        <div class="col">
        <span style=" font-size: 11px;text-align: justify;">कार्यालय आदेश संख्या {{ $officeordersdetails->file_no }}
                समसंख्यक दिनांक
                {{ date('d.m.Y', strtotime($officeordersdetails->createdat)) }} में सक्षम प्राधिकारी के अनुमोदन एवं
                आंशिक संशोधन के क्रम में, निम्नलिखित अधिकारियों के नाम <b>{{$todateHindi}}</b>&nbsp;से <b>&nbsp;{{$endDateHindi}}</b>
                के दौरान,@if(!empty($officeordersdetails->venue_address_hindi)){{$officeordersdetails->venue_address_hindi}} @else {{ $officeordersdetails->address }}@endif, {{ $officeordersdetails->city }},
                {{ $officeordersdetails->state_hi }} में, "{{$officeordersdetails->title_hindi}}"  पर {{ $diff }} दिवसीय आवासीय प्रशिक्षण कार्यक्रम में भाग लेने के लिए निम्नानुसार जोड़ दिये गये हैं :</span><br>
            <span style=" font-size: 12px;text-align: justify;">In continuation of approval of the competent authority and partial modification of Office Order No.
                {{ $officeordersdetails->file_no }} of even number dated
                {{ date('d.m.Y', strtotime($officeordersdetails->createdat)) }}, names of the following officers have
                been added  to attend {{ $diff }} days residential training program on <b>"{{$officeordersdetails->title}}"</b> at {{$officeordersdetails->address }}, w.e.f. <b>{{$todate}}</b>&nbsp;to <b>{{$enddate}}</b>,as under:
            </span>
        </div>
    </div>

    &nbsp;
    &nbsp;

    <div class="row">
        <div class="col" style="display:flex;justify-content:center;">

            <table class=" table table-bordered" style="border: 1px solid black;">
                <thead style="border: 1px solid black;">
                    <tr style="border: 1px solid black;">
                        <th style="border: 1px solid black; font-size: 8px;text-align:center;"><span style=" font-size: 13px;">क्र.सं / S.NO.</span></th>
                        <th style="border: 1px solid black; font-size: 8px;text-align:center;"><span style=" font-size: 13px;">कर्मचारी कोड / E.Code</span></th>
                        <th style="border: 1px solid black; font-size: 8px;"><span style=" font-size: 13px;">नाम / Name(Mr./Ms.)</span></th>
                        <th style="border: 1px solid black; font-size: 8px;"><span style=" font-size: 13px;">पदनाम / Designation</span></th>
                        <th style="border: 1px solid black; font-size: 8px;"><span style=" font-size: 13px;">ईमेल पता / Email Address</span></th>
                        <th style="border: 1px solid black; font-size: 8px;"><span style=" font-size: 13px;">तैतैनाती का स्थान / Place of Posting</span></th>
                    </tr>
                </thead>
                <tbody class="userdetails" style="border: 1px solid black;">
                    <tr>
                    @php 
                                
                                $groupedData = $corrigendum_candidate->groupBy('statename');
                                $i=1;
                                @endphp
                                @foreach($groupedData as $state => $users)
            <tr>              
                <td colspan="6" class="text-center" style="background-color: #f2f2f2; font-weight: bold;text-align: center;">@if($users->pluck('office_id')->first() ===3){{'Delhi HQ'}}@else{{ $state }}/{{$users->pluck('state_hindi')->first()}}@endif</td>
            </tr>
        
            @foreach($users as $user)

            <tr>
                <td style="text-align: center;" class="text-center">{{$i}}</td>
                <td  style="text-align: center;" class="text-center">{{ $user->empcode }}</td>
                <td><span style="font-size: 10px;">&nbsp;&nbsp;{{ $user->fullname_hindi }}
                <br>&nbsp;{{ $user->fname }} {{ $user->lname }}</span></td>
                <td><span style=" font-size: 10px;">&nbsp;&nbsp;{{ $user->designation_hindi }}
                <br>&nbsp;&nbsp;{{ $user->designation }}</span></td>
                <td>{{ $user->email }}</td>
                <td>{{ $user->place_of_posting }}</td>
            
            </tr>
            @php  $i++;@endphp
            @endforeach
           
        @endforeach
                      {{--    @foreach ($corrigendum_candidate as $candidate)
                            <td style="font-size: 6px;">{{ $loop->iteration }}</td>
                            <td style="font-size: 6px;text-align:center;">{{ $candidate->empcode }}</td>
                            <td style="font-size: 6px;"><span style=" font-size: 13px;">{{ $candidate->fullname_hindi }}</span>
                                <hr>{{ $candidate->fname }} {{ $candidate->lname }}
                            </td>
                            <td style="font-size: 6px;"><span style=" font-size: 13px;">{{ $candidate->designation_hindi }}</span>
                                <hr>{{ $candidate->designation }}
                            </td>
                            <td style="font-size: 6px;">{{ $candidate->email }}</td>
                            <td style="font-size: 6px;"><span style=" font-size: 13px;">{{ $candidate->state_hindi }}</span>
                                <hr>{{ $candidate->statename }}
                            </td>
                    </tr>
                    @endforeach  --}}
                </tbody>
            </table>
        </div>
        <br>
        <br>
        <div class="row mt-3">
            <div class="col">
                <span style=" font-size: 11px;">कार्यालय आदेश की अन्य अंतर्वस्तु अपरिवर्तित रहेगी।</span><br>
                <span style=" font-size: 12px;">The other contents of the Office Order remain unchanged.</span>
            </div>
        </div>
<br>
        <div class="row mt-3">
            <div class="col">
                <span style=" font-size: 11px;">इसे सक्षम&nbsp;अधिकारी&nbsp;की अनुमति से
                    जारी किया जा रहा है |</span> <br>
                <span style=" font-size: 12px;">This issues with the approval of the Competent Authority.</span>
            </div>
        </div>
        
        <div class="row signature">
           <div class="col offset-8 text-right" style="text-align: right;">
            <span style="font-size: 11px;">{{App\Helpers\General\HtmlHelper::removeTitleFromName($usersign->fullname_hindi)}}</span> /
            <span style="font-weight:500;font-size: 12px;">{{ $usersign->lname }}</span><br>
            {{--  <span style=" font-size: 11px;">{{$usersign->designation_hindi}} ({{!empty($usersign->place_of_posting_hindi)?$usersign->place_of_posting_hindi:$usersign->place_of_posting}})</span> /
            <span style="font-weight:500;font-size: 12px;">{{ $usersign->designation }}({{$usersign->place_of_posting}})</span> --}}
		<span style=" font-size: 11px;">{{ $usersign->designation_division_hindi }}</span> /
            <span style="font-weight:500;font-size: 12px;">{{ $usersign->designation_division_eng }}</span>
<br>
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
