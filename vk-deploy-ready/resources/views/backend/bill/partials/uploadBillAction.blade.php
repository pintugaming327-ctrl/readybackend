

<style>
    tbody {
        border: 1px solid #c8ced3 !important;
    }

    a.btn.btn-xs.btn-info.mb-1 {
        margin-top: 5px !important;
    }

    td.view_action-width {
        text-align: center;
    }

    .center {
        margin-left: auto;
        margin-right: auto;
    }

    a.btn.btn-primary.mb-1 {
        margin-top: 5px !important;
    }

    td.action-width {
        vertical-align: middle !important;
    }

    .uploadedData {
        color: cadetblue;
    }

    .amountData {
        vertical-align: middle !important;
    }

    .th-tableD {
        background: antiquewhite;
    }

    th {
        vertical-align: middle !important;
    }

    .vl {
        border-left: 2px solid green;
        height: 35px;
        margin-top: -8%;
        margin-left: 15%;
    }

    .vl2 {
        border-left: 2px solid green;
        height: 35px;
        margin-top: -8%;
        margin-left: 15%;
    }

    .amount-span {
        display: flex;
        margin-top: -7%;
        margin-left: 20%;
    }

    .amount-span2 {
        display: flex;
        margin-top: -7%;
        margin-left: 20%;
    }
</style>



@if (!empty($data))
    @foreach ($data as $val)
        @if ($action_only == 'action_only')
            @if ($val['status'] != 0)
                @if ($val['sponsored_by'] == 'NIC')
                    <b><span class="uploadedData">All Documents Uploaded</span></b>
                @else
                    <b><span class="sponsored_by"> Sponsored by Other Institute</span></b>
                @endif
            @endif
            @if ($val['status'] == 0)
            {{-- Upload Bill Details Pending --}}
                <a href="{{ route('admin.upload-bill-sanction', ['id' => $documentId,'SectionId' => 2]) }}" class="btn btn-warning mb-1">Payment Details Pending</a>
            @endif
        @endif
        @if ($val['status'] == 0)
            @if ($action_only == 'bill_action')
                @if ($val['bill_file'] != '')
                    <a href="{{ route('admin.bill-view', ['billDoc' => $val['bill_file'] ?? '#']) }}" style="font-size: 25px" target="_blank" data-toggle="tooltip" data-placement="top" title="View Document">
                        <img src="{{ url('/assets/img/PDF_file_icon.svg.webp') }}" style="width: 8%">
                    </a>
                @else
                    <a href="#" style="font-size: 25px" target="_blank" data-toggle="tooltip" data-placement="top"><img src="" style="width: 8%"></a>
                @endif
                @if(isset($val['bill_amount']))
                    <div class="vl"></div><b><span class="amount-span highlight-cell-1">₹ {{$numberAsString = number_format($val['bill_amount'], 2);}}/-</span></b>
                @else
                    <div class="vl"></div><b><span class="amount-span"></span></b>
                @endif
            @endif
            @if ($action_only == 'sanction_action')
                @if ($val['sanction_order_file'] != '')
                    <a href="{{ route('admin.sanction-view', ['sanctionDoc' => $val['sanction_order_file'] ?? '#']) }}" style="font-size: 25px" target="_blank" data-toggle="tooltip" data-placement="top" title="View Document">
                        <img src="{{ url('/assets/img/PDF_file_icon.svg.webp') }}" style="width: 8%">
                    </a>
                @else
                   <a href="#" style="font-size: 25px" target="_blank" data-toggle="tooltip" data-placement="top"><img src="" style="width: 8%"></a>
                @endif
                @if(isset($val['bill_amount']))
                    <div class="vl2"></div><b><span class="amount-span2 highlight-cell-2">₹ {{$numberAsString = number_format($val['sanction_order_amount'], 2);}}/-</span></b>
                @else
                    <div class="vl"></div><b><span class="amount-span"></span></b>
                @endif
            @endif
        @endif
        @if ($val['status'] == 1)
            @if ($action_only == 'bill_action')
                @if ($val['bill_file'] != '')
                    <a href="{{ route('admin.bill-view', ['billDoc' => $val['bill_file'] ?? '#']) }}" style="font-size: 25px" target="_blank" data-toggle="tooltip" data-placement="top" title="View Document">
                        <img src="{{ url('/assets/img/PDF_file_icon.svg.webp') }}" style="width: 8%">
                    </a>
                @endif
                @if(isset($val['bill_amount']))
                    <div class="vl"></div><b><span class="amount-span highlight-cell-1">₹ {{$numberAsString = number_format($val['bill_amount'], 2);}}/-</span></b>
                @endif
            @endif
            @if ($action_only == 'sanction_action')
                @if ($val['sanction_order_file'] != '')
                    <a href="{{ route('admin.sanction-view', ['sanctionDoc' => $val['sanction_order_file'] ?? '#']) }}" style="font-size: 25px" target="_blank" data-toggle="tooltip" data-placement="top" title="View Document">
                        <img src="{{ url('/assets/img/PDF_file_icon.svg.webp') }}" style="width: 8%">
                    </a>
                @endif
                @if(isset($val['bill_amount']))
                    <div class="vl2"></div><b><span class="amount-span2 highlight-cell-2">₹ {{$numberAsString = number_format($val['sanction_order_amount'], 2);}}/-</span></b>
                @endif
            @endif
            @if ($action_only == 'amount')
                @if ($val['sponsored_by'] == 'NIC')
                    <td class="amountData"><b><span class="highlight-cell-3">₹ {{$numberAsString = number_format($val['amount'], 2);}}/-</span></b></td>
                @endif
            @endif
        @endif
    @endforeach
@else
    @if ($action_only == 'action_only')
        <a href="{{ route('admin.upload-bill-sanction', ['id' => $documentId , 'SectionId' => 1]) }}" class="btn btn-info mb-1 mt-2">Upload Sanction Details</a>
    @endif
@endif


