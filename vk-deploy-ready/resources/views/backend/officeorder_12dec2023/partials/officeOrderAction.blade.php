<div class="d-flex pt-3" style="gap: 0.5rem">
    @if (empty($training?->officeOrderDocument) || empty($training->officeOrder))
        <a href="{{ route('admin.officeorder.generate', ['training' => $training]) }}" data-trainid="{{ $training->id }}"
        class="btn btn-success">Generate</a>  
    @endif
    @if (!empty($training->officeOrder))
        @if (empty($training?->officeOrderDocument) && !$training?->officeOrder?->officeorderlog->isEmpty())
        <a href="#" data-trainid="{{ $training->id }}" class="btn btn-primary officeo" data-toggle="modal"
            data-target="#officeorder_upload">Upload
        </a>
        @elseif (!empty($training?->officeOrderDocument))
            <a href="{{ route('admin.officeorderdocument.document', ['document' => $training->officeOrderDocument]) }}"
            class="btn btn-warning" target="_blank">View</a>
        @endif
    @endif
</div>
