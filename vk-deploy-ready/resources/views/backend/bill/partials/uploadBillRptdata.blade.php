@if (!empty($data))
@foreach ($data as $val)
    @if ($action_only == 'action_only')
        @if ($val['status'] != 0)
            @if ($val['sponsored_by'] == 'NIC')
                <span class="uploadedData">All Documents Uploaded</span>
            @else
                <b><span class="sponsored_by"> Sponsored by Other Institute</span></b>
            @endif
        @endif
        @if ($val['status'] == 0)
        <span class="uploadedData">Documents Upload Pending</span>
        @endif
    @endif
@endforeach
@else
@endif