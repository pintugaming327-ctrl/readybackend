@php
$currentYear = \App\Models\FinancialYear::where('is_current', 1)->first();
$workOrder = $institute?->workorders()?->where('financial_year_id', $financialyear->id)->first();
$logCount = $workOrder?->workOrderLog()?->latest()->where('final_submit', 1)->count();
$document = $workOrder?->workOrderDocument;
@endphp

@if($logCount == 0 && $financialyear->is_current==1)
<a href="{{ route('admin.workorder.generate', ['institute' => $institute, 'financial_year' => $currentYear?->id]) }}"
    data-worrkorderUrl="{{ route('admin.workorder.generate', ['institute' => $institute, 'financial_year' => $currentYear?->id]) }}"
    data-trainid="{{ $institute->id }}"
    class="btn btn-success">Generate</a>
@elseif(!filled($document) && $logCount == 1)
<a href="#"
    data-trainid="{{ $workOrder->id }}"
    class="btn btn-primary worko"
    data-toggle="modal"
    data-target="#workorder_upload">Upload</a>
@endif

@if(filled($document))
<a href="{{ route('admin.workorderdocument.document', ['document' => $document]) }}"
    class="btn btn-warning" target="_blank">View</a>
@if($workOrder->mail ==1)
<a href="#" class="btn  btn-success ">Mail Sent</a>
@else
<a href="#" data-workid="{{$workOrder->id}}" class="btn btn-primary mailWorkOrder" data-mailurl="{{ route('admin.workorder.mail.getdetails',['workorder'=>$workOrder->id])}}" data-toggle="modal" data-target="#mailModal">Send Mail</a>
@endif

@endif