<br>
@php
$todayDateTime = \Carbon\Carbon::now()->format('Y-m-d H:i:s');


        $lastnominne = \Carbon\Carbon::parse($training->nomination_date);
    $todayDateTime = \Carbon\Carbon::parse($todayDateTime);
    // Compare the two dates and return 'disabled' if the training date has passed
    $disabledButton= $lastnominne->lt($todayDateTime) ? 'disabled' : '';


@endphp
@if($userCount==0 || empty($userCount))
        @if(!empty($disabledButton))
         <button type="button"class="btn btn-success check{{$training->id}}"  disabled>Register</button>
         @elseif($crttrainingssames != 0 || $dateslastmonthss != 0 || $crttrainingMDPss != 0)
         <button class="btn btn-xs btn-success mb-1" disabled>Register </button>
         @else
         @if ($applyRegister)
         @if (date("Y-m-d", strtotime($applyRegister->start_date)) == $trainingdate)
         <button class="btn btn-xs btn-success mb-1" disabled>Register </button>
         @endif
         @else
         <a href="javascript:void(0);" 
   class="btn btn-success check{{$training->id}}" 
   title="{{$training->title}}" 
   data-wexTitle = "{{$training->workex_title}}"
   onclick="prerequisiteCourse({{$training->id}}, this);" 
   data-msg="Have you completed pre-requisite courses?">
   Register
</a>

        {{--<a href="javascript:void(0);" class="btn btn-success check{{$training->id}}" title="{{$training->title}}" onclick="checkNomination({{$training->id}},this);" data-wexTitle = "{{$training->workex_title}}">Register</a>--}}
        @endif
        @endif
        @else
        
        <p><strong> Forwarded to:</strong><br>
         {{$reportingDetails->first_name}} {{$reportingDetails->last_name}} </br> 
        @if($tabStatus->role_id==4) 
         (Reporting Officer)/ 
        @elseif($tabStatus->role_id==2)
         (NIC HQ Training Coordinator)/  
         @elseif($tabStatus->role_id==3)
         (State Training Coordinator)/  
         @endif 
         
         
         @if($tabStatus->status==1)(Approved)
         @elseif($tabStatus->status==2)(Waitlisted)
         @elseif($tabStatus->status==4)(Pending*)
         @elseif($tabStatus->status==5)(Withdrawn)
         @elseif($tabStatus->status==6)(Move to Related Training)
         @else <strong>(Pending)</strong> @endif
</p>
       
        @endif