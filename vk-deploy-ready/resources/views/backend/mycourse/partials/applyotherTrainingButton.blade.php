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
         @else
         <a href="{{ route('admin.trainings.other-training-register', ['training' => base64_encode($training->id)]) }}" class="btn btn-success check{{$training->id}}" title="{{$training->id}}">
        Register</a>    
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