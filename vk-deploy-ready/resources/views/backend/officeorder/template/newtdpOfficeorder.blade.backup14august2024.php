@php
    $s_date = new DateTime($officeordersdetails->sdate);
    $e_date = new DateTime($officeordersdetails->edate);
    $interval = $s_date->diff($e_date);
    $diff1 = $interval->format('%R%a');
    $diff2 = trim(str_replace('+', ' ', $diff1));
    if ($diff2 > 9) {
        $diff = $diff2 + 1;
    } else {
        $diff =  $diff2 + 1;
    }
@endphp
<div class="container" id="tblCustomers">
    <div class="row text-center" style="text-align:center;">
        <div class="col" style="font-size:14px;"><strong>File No.
                {{-- {{ $officeordersdetails->track_name }}- --}}{{ $officeordersdetails->file_no }}</strong><br>
            <strong>भारत सरकार / Government of India</strong><br>
            <strong>इलेक्ट्रॉनिकी और सूचना प्रौद्योगिकी मंत्रालय</strong><br>
            <strong>Ministry of Electronics and Information Technology</strong><br>
            <strong>राष्ट्रीय सूचना-विज्ञान केंद्र / National Informatics Centre</strong><br>
            <strong>प्रशिक्षण प्रभाग / Training Division </strong><br>
            @if ($officeordersdetails->track_id == 1)
            <strong>प्रौद्योगिकी विकास कार्यक्रम / Technology Development Program</strong><br>
        @elseif($officeordersdetails->track_id == 2)
            <strong>प्रबंधन विकास कार्यक्रम / Management Development Program</strong> <br>
        @endif
            <strong>ए-ब्लॉक, केंद्रीय सरकार कार्यालय परिसर, लोधी रोड, नई दिल्ली-110003</strong><br>
            <strong>A-Block, Central Government Office Complex, Lodi Road, New Delhi-110003</strong><br>
        </div>
    </div>
    <div class="row">
        <div class="col text-right" style="text-align:right;font-size: 13px; font-weight: bold;">
            <p>दिनांक/ Dated: {{ date('d/m/Y', strtotime($officeordersdetails->created_at)) }}</p>
        </div>
    </div>
    <div class="row">
        <div class="col text-center" style="text-align:center;" >
            <span style="text-align:center; font-size: 12px;font-weight: 700;">कार्यालय आदेश / Office Order </span>
        </div>
    </div>
    &nbsp;&nbsp;
    <div class="row">
        <div class="col" >
           
            <span style=" font-size: 11px; text-align: justify;">एनआईसी के निम्नलिखित अधिकारियों
                    को&nbsp;<b>{{ date('d-m-Y', strtotime($officeordersdetails->sdate)) }}</b>&nbsp;से <b>&nbsp;{{ date('d-m-Y', strtotime($officeordersdetails->edate)) }}</b>
                    के दौरान, @if(!empty ($officeordersdetails->venue_name_hindi)) {{$officeordersdetails->venue_name_hindi}} @else {{$officeordersdetails->address }}@endif, {{ $officeordersdetails->city }},
                    {{ $officeordersdetails->state }}, में प्रशिक्षण प्रभाग,एनआईसी मुख्यालय द्वारा आयोजित किये जाने वाले {{ $diff }}-दिवसीय आवासीय प्रशिक्षण कार्यक्रम, "@if(!empty($officeordersdetails->title_hindi)){{$officeordersdetails->title_hindi}} @else {{$officeordersdetails->title}} @endif", में भाग लेने के लिए नामित किया जाता है:</span>
                    <br>
            <span  style="font-size: 12px;text-align: justify;">The following officers of NIC are hereby nominated to attend the
                {{ $diff }}-day(s) Residential Training Programme on "{{$officeordersdetails->title}}" to be organized by the
                Training Division, NIC HQ at {{ $officeordersdetails->address }}, {{ $officeordersdetails->city }},
                {{ $officeordersdetails->state }},
                during&nbsp;<strong>{{ date('d-m-Y', strtotime($officeordersdetails->sdate)) }} to
                    {{ date('d-m-Y', strtotime($officeordersdetails->edate)) }}:</strong></span>
               
        </div>
    </div>
    &nbsp;
			<div class="col text-center" style="text-align:center;" >
    @if(!empty($training_batch))
    <span  style="text-align:center; font-size: 12px;font-weight: 700;">बैच {{ $training_batch }}/Batch {{ $training_batch }} </span> 
	@endif    
</div>

    &nbsp;

    <div class="row" style="margin-bottom:20px;">
        <div class="col" style="display:flex;justify-content:center;">
            <table class=" table table-bordered" style="border: 1px solid black;">
                <thead style="border: 1px solid black;">
                    <tr style="border: 1px solid black;">
                        <th style="border: 1px solid black;width:20px;"><span style=" font-size: 11px;">क्र.सं / S.NO.</span></th>
                        <th style="border: 1px solid black;width:25px;"><span style=" font-size: 11px;">कर्मचारी कोड / E.Code</span></th>
                        <th style="border: 1px solid black;font-size: 6px;"><span style=" font-size: 11px;">नाम / Name(Mr./Ms.)</span></th>
                        <th style="border: 1px solid black;font-size: 6px;"><span style=" font-size: 11px;">पदनाम / Designation</span></th>
                        <th style="border: 1px solid black;font-size: 6px;width:15px;"><span style=" font-size: 11px;">ईमेल पता / Email Address</span></th>
                        <th style="border: 1px solid black;font-size: 6px;width:20px;"><span style=" font-size: 11px;">तैनाती का स्थान / Place of Posting</span></th>
                    </tr>
                </thead>
                <tbody style="border: 1px solid black;" class="userdetails">
                    <tr>
                      
                    @php 
                                
                                $groupedData = $officeorderCandidate->groupBy('statename');
                                $i=1;
                                @endphp
                                @foreach($groupedData as $state => $users)
            <tr>              
                <td colspan="6" style="background-color: #f2f2f2; font-weight: bold;text-align: center;">@if($users->pluck('office_id')->first() ===3){{'Delhi HQ'}}@else{{ $state }}/{{$users->pluck('state_hindi')->first()}}@endif</td>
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
                <td >
                @php 
                   $place_of_posting= App\Helpers\General\HtmlHelper::addEtcAfterThirdComma($user->place_of_posting);
                        @endphp     
                {{ $place_of_posting }}</td>
            </tr>
            @php  $i++;@endphp
            @endforeach
           
        @endforeach
                    
                </tbody>
            </table>
        </div>
    </div>
    <p></p>
    <p></p>
    <br>
    <br>
    <p></p>
    <br>
    <div class="row" style="margin-top:10px;">
        <div class="col" > 
            <table style="border: none;">
                <tr>    
                    <td style="vertical-align: top;border: none;"><span style=" font-size: 11px;text-align: center;">2.</span></td>
                    <td style="border:none;"><span style=" font-size: 11px;text-align: justify;">यह कार्यक्रम एनआईसी द्वारा प्रायोजित है और इस आवासीय प्रशिक्षण के दौरान
                        {{$logistics_hindi}} की सारी व्यवस्था एनआईसी द्वारा "@if(!empty ($officeordersdetails->venue_name_hindi)){{$officeordersdetails->venue_name_hindi}} @else {{$officeordersdetails->address }}@endif, {{ $officeordersdetails->city }}" में की जाएगी। सभी प्रतिभागी <strong>{{date('j F, Y', strtotime('-1 day', strtotime($officeordersdetails->sdate)))}}
                        की शाम से लेकर {{date('j F, Y', strtotime('+1 day', strtotime($officeordersdetails->edate)))}} पूर्वाहन / कार्यक्रम के अंत तक, "{{ $officeordersdetails->address }}"
                        परिसर (अतिथि गृह)" में ठहरेंगे |</strong></span>
                            <br>
                <span style=" font-size: 12px;text-align: justify;">This programme is sponsored by NIC and all the {{$logistics_eng}} arrangements during this residental
                    training shall be provided by NIC at "{{ $officeordersdetails->address }}, {{ $officeordersdetails->city }}".The participants will stay at {{ $officeordersdetails->address }} (Guest
                    House) from the evening of {{date('j F, Y', strtotime('-1 day', strtotime($officeordersdetails->sdate)))}} to {{date('j F, Y', strtotime('+1 day', strtotime($officeordersdetails->edate)))}} Forenoon / till the end of this programme.
                </span>
                <br>
                <br>
            </td>
                </tr>
   

    <tr>
        <td style="vertical-align: top;border: none;"><span style=" font-size: 11px;text-align: center;">3.</span></td>
        <td style="border:none;">
 <span style=" font-size: 11px;text-align: justify;">इस कार्यक्रम को {{$coordinator_external_hindi ?? ''}}
            {{$coordinator_internal_hindi ?? ''}}
                 । </span><br>
                <span style=" font-size: 12px;text-align: justify;">This programme shall be coordinated by {{$coordinator_external_english ?? ''}}
                    {{ $coordinator_internal_english ?? '' }}
                .</span>
         
                    <br>
                    <br>
        </td>
                </tr>
    @if ($officeordersdetails->expense == 1)
            <tr>
                <td style="vertical-align: top;border: none;"><span style=" font-size: 11px;text-align: center;">4.</span></td> 
                <td style="border:none;">
                <span style="font-size: 11px;text-align: justify;">नामित अधिकारी/पदाधिकारी टीए / डीए के लिए,
                मौजूदा नियम के
                अनुसार, हकदार हैं। टीए / डीए को बजट शीर्ष '{{$officeordersdetails->budget_title_hindi}}' के तहत दर्ज किया
                जा सकता है। </span><br><span style=" font-size: 12px;text-align: justify;">Nominated Officers are entitled for TA/DA, as per extant rules. TA/DA may be
                booked under Budget Head '{{$officeordersdetails->budget_title}}'.</span>
                <br>
                <br>
                <td>
                </tr>

    @endif
    <tr>
        <td style="vertical-align: top;border: none;"> <span  style=" font-size: 11px;text-align: center;">{{ $officeordersdetails->expense == 1 ? '5' : '4' }}.</span></td>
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
            <span style="font-size: 11px;text-align: justify;"> इसे सक्षम&nbsp;अधिकारी&nbsp;की अनुमति से
                जारी किया जा रहा है |</span><br>
                <span style=" font-size: 12px;text-align: justify;">This issues with the approval of the Competent Authority.</span> <br>
                <br>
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
    <div class="row">
        <div class="col offset-8 text-right" style="text-align: right;">
            <span style="font-size: 11px;">{{$signing_authority_fullname_hindi}}</span> /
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
