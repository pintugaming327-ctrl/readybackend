@php
    $logCount = $institute?->workOrder?->workOrderLog()?->latest()->where('final_submit', 1)->count();
    @endphp
@if($logCount == 0)
    <a href="{{ route('admin.workorder.generate', ['institute' => $institute]) }}" data-worrkorderUrl="{{ route('admin.workorder.generate', ['institute' => $institute]) }}" data-trainid="{{ $institute->id }}"
       class="btn btn-success">Generate</a>
       {{--  <a href="#" data-worrkorderUrl="{{ route('admin.workorder.generate', ['institute' => $institute]) }}" data-trainid="{{ $institute->id }}"
       class="btn btn-success" data-toggle="modal" data-target=".workorderModel" >Generate</a> --}}
@elseif(!filled($institute?->workOrderDocument))
    <a href="#" data-trainid="{{ $institute->id }}" class="btn btn-primary worko" data-toggle="modal"
       data-target="#workorder_upload">Upload</a>
@endif
@if(filled($institute?->workOrderDocument))
    <a href="{{ route('admin.workorderdocument.document', ['document' => $institute?->workOrderDocument]) }}"
       class="btn btn-warning" target="_blank">View</a>
@endif
    
