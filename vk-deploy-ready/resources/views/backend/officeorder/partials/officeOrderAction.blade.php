@php
 $finalSubmit= $training?->officeOrder?->officeorderlog->first()->final_submit ?? 0;  
 $TrainingstartDate = \Carbon\Carbon::parse($training->start_date);
 $ed=0;
 if(\Carbon\Carbon::now()->gt($TrainingstartDate)){
    $ed=1;
 }

@endphp
 {{--  for php 7
  @if(!empty($training->officeOrder->officeorderlog))
@php 
$finalSubmit= $training->officeOrder->officeorderlog->first()->final_submit ?? 0;
@endphp
@else
@php
$finalSubmit= 0;
@endphp
@endif 
 --}}

 
 

<div class="d-flex pt-3" style="gap: 0.5rem">
    @if (empty($training->officeOrderDocument ?? array()) || empty($training->officeOrder ))
        @if(($officeLocation  == 0 && $training->training_for_id == 3) || ($officeLocation  == 1 && $training->training_for_id == 1 || ($officeLocation  == 1 && $training->training_for_id == 2)))
        @elseif($finalSubmit==0) 
    {{-- @if(\Carbon\Carbon::now()->gt($TrainingstartDate))  --}}
      {{-- @else  --}}
        <a href="{{ route('admin.officeorder.generate', ['training' => $training]) }}" data-trainid="{{ $training->id }}"
        class="btn btn-success">Generate</a>  
       {{--   @endif  --}}
        @endif
    @endif
    @if (!empty($training->officeOrder))
        @php
            $officeOrderLog = $training->officeOrder->officeorderlog ?? array();
            $officeOrderLogCount=count($officeOrderLog);
        @endphp
        @if (empty($training->officeOrderDocument ?? array()) && $officeOrderLogCount > 0)
        @if(($officeLocation  == 0 && $training->training_for_id == 3) || ($officeLocation  == 1 && $training->training_for_id == 1 || ($officeLocation  == 1 && $training->training_for_id == 2)))
        @else
        <a href="#" data-trainid="{{ $training->id }}" class="btn btn-primary officeo" data-toggle="modal"
            data-target="#officeorder_upload">Upload
        </a>
        @endif
        @elseif (!empty($training->officeOrderDocument ?? array()))
            <a href="{{ route('admin.officeorderdocument.document', ['document' => $training->officeOrderDocument]) }}"
            class="btn btn-warning" target="_blank">View</a>
         
            @if(($officeLocation===1 && $training->training_for_id===3) || ($officeLocation  != 0 && $training->training_for_id != 3) || ($officeLocation  != 1 && $training->training_for_id != 1 || ($officeLocation  != 1  && $training->training_for_id != 2)))
            @if($training->officeOrder->mail_status ==0)
             @if(\Carbon\Carbon::now()->gt($TrainingstartDate))
             @else
             <a href="#" data-trainid="{{ $training->id }}" data-officeorderid="{{$training->officeOrder->id}}"
        class="btn btn-primary mailOffice" data-toggle="modal"
            data-target="#mailModal" data-mailurl="{{ route('admin.officeorder.mail.get-officeorder', ['officeOrder' => $training->officeOrder->id]) }}">Send Mail</a> 
            @endif    
          
            @else
             <a href="#" class="btn  btn-success ">Mail Sent</a><br>
             @if($training->officeOrder->coordinator_mail_status===1)
    <a href="#" class="btn  btn-success ">External Co-ordinator Mail Sent</a>
    @else
    @if($ed==0)
    <a href="#" data-trainid="{{ $training->id }}" data-officeorderid="{{$training->officeOrder->id}}"
        class="btn btn-primary mailInterExter" data-toggle="modal"
        data-target="#mailInterExteroModal" data-mailurl="{{ route('admin.officeorder.mail.officeorder.internalexternal.get_details', ['training' => $training->id]) }}">Send Mail to External Co-ordinator </a>
   
        @endif
        @endif

             @endif
        @endif
        @endif
    @endif
</div>
