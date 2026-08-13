@php
$finalSubmit= $training?->officeOrder?->officeorderlog->first()->final_submit ?? 0; 
$TrainingstartDate = \Carbon\Carbon::parse($training->start_date);
@endphp
<div class="d-flex pt-3" style="gap: 0.5rem">
    @if (empty($training->officeOrderDocument ?? array()) || empty($training->officeOrder ))
        @if(($officeLocation  == 0 && $training->training_for_id == 3) || ($officeLocation  == 1 && $training->training_for_id == 1 || ($officeLocation  == 1 && $training->training_for_id == 2)))
        @elseif($finalSubmit==0)
        @if(\Carbon\Carbon::now()->gt($TrainingstartDate))
            @else
        <a href="{{ route('admin.officeorder.generate', ['training' => $training]) }}" data-trainid="{{ $training->id }}"
        class="btn btn-success">Generate</a>  
        @endif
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
            @if(($officeLocation  != 0 && $training->training_for_id != 3) || ($officeLocation  != 1 && $training->training_for_id != 1 || ($officeLocation  != 1  && $training->training_for_id != 2)))
        
            <a href="#" data-trainid="{{ $training->id }}" data-officeorderid="{{$training->officeOrder->id}}"
        class="btn btn-success mailOffice" data-toggle="modal"
            data-target="#mailModal" data-mailurl="{{ route('admin.officeorder.mail.get-officeorder', ['officeOrder' => $training->officeOrder->id]) }}">Send Mail</a>
        @endif
        @endif
    @endif
</div>
