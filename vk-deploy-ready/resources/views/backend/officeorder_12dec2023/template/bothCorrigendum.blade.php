@foreach ($officeordersdetails as $officeordersdata1)
@endforeach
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

    <div class="row mt-2">
        <div class="col">
            <span style=" font-size: 13px;">दिनांक
                    {{ date('d.m.Y', strtotime($officeordersdata1->created_at)) }} के समसंख्यक कार्यालय आदेश संख्या
                    <b>{{ $officeordersdata1->file_no }}</b> में आंशिक संशोधन करते हुए निम्नलिखित को इस प्रकार पढ़ा जाए: </span><br>
            <span style=" font-size: 13px;">In partial modification of Office Order No. <b>{{ $officeordersdata1->file_no }}</b> of even number dated {{ date('d.m.Y', strtotime($officeordersdata1->created_at)) }}, following should be read as:</span>
        </div>
    </div>
    &nbsp;
    &nbsp;

    <div class="row">

        <div class="col" style="display:flex;justify-content:center;">
            <table class=" table table-bordered" style="border: 1px solid black;border-spacing:0px">
                <thead >
                    <tr style="border: 1px solid black;">
                        <th style="border: 1px solid black; font-size: 8px;"><span style=" font-size: 13px;">Name of Officer withdrawn</span></th>
                        <th style="border: 1px solid black; font-size: 8px;"><span style=" font-size: 13px;">Email Address</span></th>
                    </tr>
                </thead>
                <tbody class="userdetails" >
                    <tr>
                        @foreach ($corrigendum_candidate['delete'] as $candidate)
                           
                            <td style="font-size: 6px;"><span
                                    style=" font-size: 13px;border: 1px solid black;">{{ $candidate->fullname_hindi }} <br>{{ $candidate->designation_hindi }}, {{ $candidate->state_hindi }}</span>
                                <hr>{{ $candidate->fname }}.{{ $candidate->lname }} [{{ $candidate->empcode }}],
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
                                <hr>{{ $candidate->fname }}.{{ $candidate->lname }} [{{ $candidate->empcode }}],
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
                <span style=" font-size: 13px;">This is issued with the approval of the Competent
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
                <span style="font-weight:700;">{{ $usersign->lname }}</span><br>
                <span style=" font-size: 11px;">{{$usersign->designation_hindi}} ( {{!empty($usersign->place_of_posting_hindi)?$usersign->place_of_posting_hindi:$usersign->place_of_posting}} )</span> /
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
            <div class="col" style="font-size: 13px;font-weight: bold;">
                <strong>प्रतिलिपि / Copy to:</strong><br>
                <strong>1. महानिदेशक कार्यालय एनआईसी को,सूचना हेतु </strong> /, O/o DG, NIC for kind information<br>
                <strong>2. {{$copyto->title_hindi}}, </strong> / {{$copyto->title}}<br>
                
                <strong>3. समूहाध्यक्ष ( प्रशिक्षण ) </strong> / HoG ( Training ) <br>
                <strong>4. प्रभागाध्यक्ष (प्रशिक्षण) </strong>/ HoD (Training) <br>
                <strong>5. सभी नामित पदाधिकारी -&nbsp; डिजिटल एनआईसी और ईमेल के माध्यम से | </strong> / All the
                nominated
                officers through Digital NIC and eMail <br>
                <strong>6. कार्यालय प्रति </strong>/ Office Copy<br>
            </div>
        </div>
