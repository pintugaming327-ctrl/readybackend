@php
$currentYear = \App\Models\FinancialYear::where('is_current', 1)->first();
$uploadedOrders = collect();
$notUploadedOrders = collect();
// $allOrders = $institute?->workorders()?->where('financial_year_id', $financialyear->id)->latest()->get();
$allOrders = $institute?->workorders()?->where('financial_year_id', $financialyear->id)->orderBy('id')->get();
foreach ($allOrders as $wo) {
if (filled($wo->workOrderDocument)) {
$uploadedOrders->push($wo);
} else {
$notUploadedOrders->push($wo);
}
}
$workOrders = $uploadedOrders->merge($notUploadedOrders);
$stopLoop = false;
@endphp
<table class="table table-bordered">
    <thead>
        <tr>
            <th>#</th>
            <th>Action</th>
            <th>Document</th>
            <th>Mail</th>
        </tr>
    </thead>
    <tbody>
        @forelse($workOrders as $index => $workOrder)
        @if($stopLoop)
        @break
        @endif
        @php
        $document = $workOrder->workOrderDocument;
        $logCount = $workOrder->workOrderLog()?->where('final_submit', 1)->count();
        $reviseLogCount = $workOrder->revise()
        ->with('workorderreviselog')
        ->get()
        ->pluck('workorderreviselog')
        ->flatten()
        ->where('final_submit', 1)
        ->count();
        $documentRevise=$workOrder->revise()?->first()?->workOrderReviseDocument;
        @endphp
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>
                @if(filled($document))
                <a href="{{ route('admin.workorderdocument.document', ['document' => $document]) }}"
                    class="btn btn-warning btn-sm" target="_blank">View</a>
                @if($reviseLogCount ==0)
                <a href="{{ route('admin.workorder.revise.generate', ['workorder' => $workOrder->id ]) }}"
                    class="btn btn-success btn-sm">Revise</a>
                @elseif(filled($documentRevise))
                <a href="{{ route('admin.revise.document', ['document' => $documentRevise]) }}"
                    class="btn btn-warning btn-sm" target="_blank">View Revise</a>
                @else
                <a href="#"
                    data-trainid="{{ $workOrder->revise?->first()->id }}"
                    class="btn btn-primary btn-sm worko"
                    data-toggle="modal"
                    data-target="#workorder_revise_upload">Revise Upload</a>
                @endif
                @elseif($logCount == 1)
                <a href="#"
                    data-trainid="{{ $workOrder->id }}"
                    class="btn btn-primary btn-sm worko"
                    data-toggle="modal"
                    data-target="#workorder_upload">Upload</a>
                @else
                {{-- First non-uploaded row gets Generate, then we stop --}}
                <a href="{{ route('admin.workorder.generate', ['institute' => $institute, 'financial_year' => $currentYear?->id]) }}"
                    data-worrkorderUrl="{{ route('admin.workorder.generate', ['institute' => $institute, 'financial_year' => $currentYear?->id]) }}"
                    data-trainid="{{ $institute->id }}"
                    class="btn btn-success btn-sm">Generate</a>
                @php $stopLoop = true; @endphp
                @endif
            </td>
            <td>
                @if(filled($document))
                <span class="text-success"><i class="fa fa-check"></i></span> Uploaded
                @else
                <span class="text-danger"><i class="fa fa-times"></i></span> Not Uploaded
                @endif
            </td>
            <td>
                @if(filled($document))
                @if($workOrder->mail == 1)
                <span class="text-success"><i class="fa fa-check"></i></span> Mail Sent
                @else
                <a href="#" data-workid="{{ $workOrder->id }}"
                    class="btn btn-primary btn-sm mailWorkOrder"
                    data-mailurl="{{ route('admin.workorder.mail.getdetails', ['workorder' => $workOrder->id]) }}"
                    data-toggle="modal" data-target="#mailModal">Send Mail</a>

                @endif
                @if(filled($documentRevise))
                @if($workOrder->revise()?->first()->mail_status == 1)
                <span class="text-success"><i class="fa fa-check"></i></span>Revise Mail Sent
                @else
                <a href="#" data-workid="{{ $workOrder->id }}" data-revise="{{$workOrder->revise()?->first()->id}}"
                    class="btn btn-primary btn-sm mailRevise"
                    data-mailurl="{{ route('admin.workorder.revise.mail.getdetails', ['workorder' => $workOrder->id]) }}"
                    data-toggle="modal" data-target="#mailReviseModal">Send Revise Mail</a>

                @endif
                @endif
                @else
                —
                @endif

            </td>
            {{-- <td>  <a href="{{ route('admin.workorder.revise.generate', ['workorder' => $workOrder->id ]) }}"
            class="btn btn-success btn-sm">Generate Addendum</a></td> --}}
        </tr>
        @empty
        <tr>
            <td>1</td>
            <td colspan="3">
                <a href="{{ route('admin.workorder.generate', ['institute' => $institute, 'financial_year' => $currentYear?->id]) }}"
                    data-worrkorderUrl="{{ route('admin.workorder.generate', ['institute' => $institute, 'financial_year' => $currentYear?->id]) }}"
                    data-trainid="{{ $institute->id }}"
                    class="btn btn-success btn-sm">Generate</a>
            </td>
        </tr>
        @endforelse
        @if($workOrders->isNotEmpty() && $notUploadedOrders->isEmpty())
        <tr>
            <td>{{ $workOrders->count() + 1 }}</td>
            <td colspan="3">
                <a href="{{ route('admin.workorder.generate', ['institute' => $institute, 'financial_year' => $currentYear?->id]) }}"
                    data-worrkorderUrl="{{ route('admin.workorder.generate', ['institute' => $institute, 'financial_year' => $currentYear?->id]) }}"
                    data-trainid="{{ $institute->id }}"
                    class="btn btn-success btn-sm">Generate Next</a>
            </td>
        </tr>
        @endif
    </tbody>
</table>