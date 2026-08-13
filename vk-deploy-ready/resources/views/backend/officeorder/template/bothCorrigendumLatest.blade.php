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
          {{--  @if ($officeordersdetails->track_id == 1)
                <strong>प्रौद्योगिकी विकास कार्यक्रम / Technology Development Program</strong><br>
            @elseif($officeordersdetails->track_id == 2)
                <strong>प्रबंधन विकास कार्यक्रम / Management Development Program</strong> <br>
            @endif --}}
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
    <div class="row mt-2" style="text-align:justify;">
        <div class="col">
            <span style=" font-size: 13px;">कार्यालय आदेश संख्या
                <b>{{ $officeordersdetails->file_no }}</b> दिनांक <b>{{ date('d.m.Y', strtotime($officeordersdetails->createdat)) }} </b> की निरंतरता में निम्नलिखित अधिकारियो को <b>{{$todateHindi}}</b>&nbsp;से <b>&nbsp;{{$endDateHindi}}</b>
                के दौरान, @if(!empty($officeordersdetails->venue_name_hindi)){{$officeordersdetails->venue_name_hindi}} @else {{ $officeordersdetails->address }}@endif, {{ $officeordersdetails->city }},
                {{ $officeordersdetails->state }} में, "{{$officeordersdetails->title}}" पर {{ $diff }} दिवसीय आवासीय प्रशिक्षण कार्यक्रम में भाग लेने के लिए, निम्नानुसार परिवर्तित / नामांकित किया गया है: </span><br>
            <span style=" font-size: 13px;">In continuation of Office Order No. <b>{{ $officeordersdetails->file_no }}</b> dated {{ date('d.m.Y', strtotime($officeordersdetails->createdat)) }}, names of the following officers are replaced / nominated to attend {{ $diff }} days residential training program on <b>"{{$officeordersdetails->title}}"</b> at {{$officeordersdetails->address }} ,w.e.f. <b>{{$todate}}</b>&nbsp;to <b>{{$enddate}}</b>, as under:</span>
        </div>
    </div>
    &nbsp;
    &nbsp;

    <div class="row">

        <div class="col" style="display:flex;justify-content:center;">
            <!-- <table class=" table table-bordered" style="border: 1px solid black;border-spacing:0px">
                <thead >
                    <tr style="border: 1px solid black;">
                        <th style="border: 1px solid black; font-size: 8px;"><span style=" font-size: 13px;">Name of Officer Withdrawn</span></th>
                        <th style="border: 1px solid black; font-size: 8px;"><span style=" font-size: 13px;">Email Address</span></th>
                    </tr>
                </thead>
                <tbody class="userdetails" >
                    <tr>
                    @php 
                                
                                $groupedDataDelete = $corrigendum_candidate['delete']->groupBy('statename');
                                $i=1;
                                @endphp
                                @foreach($groupedDataDelete as $state => $users)
            <tr>              
                <td colspan="2" style="background-color: #f2f2f2; font-weight: bold;text-align: center;">@if($users->pluck('office_id')->first() ===3){{'Delhi HQ'}}@else{{ $state }}/{{$users->pluck('state_hindi')->first()}}@endif</td>
            </tr>
        
            @foreach($users as $user)

            <tr>
            <td style="font-size: 6px;"><span
                                    style=" font-size: 13px;border: 1px solid black;">{{ $user->fullname_hindi }} <br>{{ $user->designation_hindi }}</span>
                                <hr>{{ $user->fname }} {{ $user->lname }} [{{ $user->empcode }}],
                                <br>
                                {{ $user->designation }},
                                <br>
                                {{$user->place_of_posting}}
                            </td>
                            <td style="font-size: 6px;border: 1px solid black;">{{ $user->email }}</td>
            
            
            </tr>
            @php  $i++;@endphp
            @endforeach
        @endforeach

                     {{--    @foreach ($corrigendum_candidate['delete'] as $candidate)
                           
                        <td style="font-size: 6px;"><span
                                    style=" font-size: 13px;border: 1px solid black;">{{ $candidate->fullname_hindi }} <br>{{ $candidate->designation_hindi }}, {{ $candidate->state_hindi }}</span>
                                <hr>{{ $candidate->fname }} {{ $candidate->lname }} [{{ $candidate->empcode }}],
                                <br>
                                {{ $candidate->designation }}, {{ $candidate->statename }}
                            </td>
                            <td style="font-size: 6px;border: 1px solid black;">{{ $candidate->email }}</td>
                    </tr>
                    @endforeach  --}}

                </tbody>
            </table>

            <table class="table table-bordered" style="border: 1px solid black;border-spacing:0px">
                <thead >
                    <tr>
                        <th style=" border: 1px solid black;font-size: 8px;"><span style=" font-size: 13px;">Name of Officer Nominated </span></th>
                        <th style="border: 1px solid black; font-size: 8px;"><span style=" font-size: 13px;">Email Address</span></th>
                       
                    </tr>
                </thead>
                <tbody class="userdetails">
                    <tr>
                    @php 
                                
                                $groupedDataAdd = $corrigendum_candidate['add']->groupBy('statename');
                                $i=1;
                                @endphp
                                @foreach($groupedDataAdd as $state => $users)
            <tr>              
                <td colspan="2" style="background-color: #f2f2f2; font-weight: bold;text-align: center;">@if($users->pluck('office_id')->first() ===3){{'Delhi HQ'}}@else{{ $state }}/{{$users->pluck('state_hindi')->first()}}@endif</td>
            </tr>
        
            @foreach($users as $user)

            <tr>
            <td style="font-size: 6px;"><span
                                    style=" font-size: 13px;border: 1px solid black;">{{ $user->fullname_hindi }} <br>{{ $user->designation_hindi }}</span>
                                <hr>{{ $user->fname }} {{ $user->lname }} [{{ $user->empcode }}],
                                <br>
                                {{ $user->designation }}
                                <br>
                                {{$user->place_of_posting}}
                            </td>
                            <td style="font-size: 6px;border: 1px solid black;">{{ $user->email }}</td>
            
            
            </tr>
            @php  $i++;@endphp
            @endforeach
           
        @endforeach
                       {{--  @foreach ($corrigendum_candidate['add'] as $candidate)
                           
                            <td style="font-size: 6px;"><span
                                    style=" font-size: 13px;border: 1px solid black;">{{ $candidate->fullname_hindi }},<br>{{ $candidate->designation_hindi }}, {{ $candidate->state_hindi }}</span>
                                <hr>{{ $candidate->fname }} {{ $candidate->lname }} [{{ $candidate->empcode }}],
                                <br>
                                {{ $candidate->designation }}, {{ $candidate->statename }}
                            </td>
                            <td style="font-size: 6px;border: 1px solid black;">{{ $candidate->email }}</td>
                    </tr>
                    @endforeach  --}}
                    
                    
                </tbody>
            </table> -->
              <div style="width:100%; display:block;">
            <!-- ==========================================
     TABLE 1 – OFFICERS WITHDRAWN
=========================================== -->
            <table
                style="
        width:100%;
        margin-bottom:25px;
        border-collapse:collapse;
        border: 1px solid black;
        font-size:12px;
    ">
                <thead>
                    <tr>
                        <th
                            style="
                    border:1px solid black;
                    padding:6px;
                    font-size:12px;
                    background:#eaeaea;
                    text-align:center;
                ">
                            Name of Officer Withdrawn
                        </th>
                        <th
                            style="
                    border:1px solid black;
                    padding:6px;
                    font-size:12px;
                    background:#eaeaea;
                    text-align:center;
                ">
                            Email Address
                        </th>
                    </tr>
                </thead>

                <tbody>
                    @php
                    $groupedDataDelete = $corrigendum_candidate['delete']->groupBy('statename');
                    @endphp

                    @foreach($groupedDataDelete as $state => $users)

                    <!-- State header row -->
                    <tr>
                        <td
                            colspan="2"
                            style="
                        border:1px solid black;
                        background-color:#f2f2f2;
                        font-weight:bold;
                        text-align:center;
                        padding:5px;
                    ">
                            @if($users->pluck('office_id')->first() === 3)
                            Delhi HQ
                            @else
                            {{ $state }}/{{ $users->pluck('state_hindi')->first() }}
                            @endif
                        </td>
                    </tr>

                    @foreach($users as $user)

                    <tr>
                        <td style="border:1px solid black; padding:6px; font-size:11px;">
                            <span style="font-size:13px; font-weight:bold;">
                                {{ $user->fullname_hindi }}
                            </span>
                            <br>
                            {{ $user->designation_hindi }}

                            <hr style="margin:5px 0; border-top:1px solid #333;">

                            {{ $user->fname }} {{ $user->lname }} ({{ $user->empcode }})
                            <br>
                            {{ $user->designation }}
                        </td>

                        <td style="border:1px solid black; padding:6px; font-size:11px;">
                            {{ $user->email }}
                        </td>
                    </tr>

                    @endforeach

                    @endforeach
                </tbody>
            </table>



            <!-- ==========================================
     TABLE 2 – OFFICERS NOMINATED
=========================================== -->
            <table
                style="
        width:100%;
        border-collapse:collapse;
        border: 1px solid black;
        font-size:12px;
    ">
                <thead>
                    <tr>
                        <th
                            style="
                    border:1px solid black;
                    padding:6px;
                    font-size:12px;
                    background:#eaeaea;
                    text-align:center;
                ">
                            Name of Officer Nominated
                        </th>
                        <th
                            style="
                    border:1px solid black;
                    padding:6px;
                    font-size:12px;
                    background:#eaeaea;
                    text-align:center;
                ">
                            Email Address
                        </th>
                    </tr>
                </thead>

                <tbody>
                    @php
                    $groupedDataAdd = $corrigendum_candidate['add']->groupBy('statename');
                    @endphp

                    @foreach($groupedDataAdd as $state => $users)

                    <!-- State header row -->
                    <tr>
                        <td
                            colspan="2"
                            style="
                        border:1px solid black;
                        background-color:#f2f2f2;
                        font-weight:bold;
                        text-align:center;
                        padding:5px;
                    ">
                            @if($users->pluck('office_id')->first() === 3)
                            Delhi HQ
                            @else
                            {{ $state }}/{{ $users->pluck('state_hindi')->first() }}
                            @endif
                        </td>
                    </tr>

                    @foreach($users as $user)

                    <tr>
                        <td style="border:1px solid black; padding:6px; font-size:11px;">
                            <span style="font-size:13px; font-weight:bold;">
                                {{ $user->fullname_hindi }}
                            </span>
                            <br>
                            {{ $user->designation_hindi }}

                            <hr style="margin:5px 0; border-top:1px solid #333;">

                            {{ $user->fname }} {{ $user->lname }} ({{ $user->empcode }})
                            <br>
                            {{ $user->designation }}
                        </td>

                        <td style="border:1px solid black; padding:6px; font-size:11px;">
                            {{ $user->email }}
                        </td>
                    </tr>

                    @endforeach

                    @endforeach
                </tbody>
            </table>
        </div>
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
     $signing_authority_fullname_hindi= App\Helpers\General\HtmlHelper::removeTitleFromName($usersign->fullname_hindi);
     @endphp
        <div class="row signature">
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
            <span style="text-align:center; font-size: 11px;">2. {{$copyto->title_hindi ?? ''}},  / {{$copyto->title ?? ''}}<br>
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
