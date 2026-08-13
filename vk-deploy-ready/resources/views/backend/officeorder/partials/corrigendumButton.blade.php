@php
$TrainingstartDate = \Carbon\Carbon::parse($training->start_date);
$canGenerateCorrigendum = $training?->track_id === 3;
// $canGenerateCorrigendum = false; /// if revert

@endphp
@if (!empty($training->officeOrderDocument) && $training->officeOrder->mail_status==1)
<table>
    @if(isset($training->officeOrder->corrigendum ))
    @forelse ($training->officeOrder->corrigendum as $corrigendum)

    @php
    $finalSubmit= $corrigendum->corrigendumlog()->where('corrigendum_id', $corrigendum->id)->latest()->first()->final_submit ?? 0;
    @endphp

    @if (empty($corrigendum->corrigendumUpload) && $finalSubmit==0)
    @if(($officeLocation == 0 && $training->training_for == 3) || ($officeLocation == 1 && $training->training_for == 1 || ($officeLocation == 1 && $training->training_for === 2)))
    @else

    @if($canGenerateCorrigendum)
    <tr>
        <td>{{ $loop->iteration }}</td>
        <td>
            <div class="d-flex pt-3 dynamicAddRemove" style="gap: 0.5rem">
                <a href="{{ route('admin.officeorder.generate_corrigendum', ['training' => $training]) }}"
                    class="btn btn-success">Generate</a>
            </div>
        </td>
    </tr>
    @endif


    @if(\Carbon\Carbon::now()->gt($TrainingstartDate))
    @else
    <tr>
        <td>{{ $loop->iteration }}</td>
        <td>
            <div class="d-flex pt-3 dynamicAddRemove" style="gap: 0.5rem">
                <a href="{{ route('admin.officeorder.generate_corrigendum', ['training' => $training]) }}"
                    class="btn btn-success">Generate</a>

            </div>
        </td>
    </tr>
    @endif
    @endif
    @endif
    @if ($corrigendum->corrigendumUpload )
    <tr>
        <td>{{ $loop->iteration }}</td>
        <td>
            <a href="{{ route('admin.corrigendumdocument.document', ['corrigendumDoc' => $corrigendum->corrigendumUpload ?? '#']) }}"
                class="btn btn-warning mb-1" target="_blank">View</a>

            @if($corrigendum->mail_status ==0)
            @if(\Carbon\Carbon::now()->gt($TrainingstartDate))
            @else
            <a href="#" data-trainid="{{ $training->id }}" data-corrigendumid="{{$corrigendum->id}}"
                class="btn btn-primary mailCorrigendum" data-toggle="modal"
                data-target="#CorrigendumMailModal" data-mailurl="{{ route('admin.officeorder.mail.get-corrigendum', ['corrigendum' => $corrigendum->id]) }}">Send Mail</a>
            @endif

            @else
            <a href="#" class="btn  btn-success ">Mail Sent</a>
            @endif
            </div>
        </td>
    </tr>
    @else
    @if(($officeLocation == 0 && $training->training_for == 3) || ($officeLocation == 1 && $training->training_for == 1 || ($officeLocation == 1 && $training->training_for == 2)) )
    @elseif($finalSubmit==1)
    <tr>
        <td>{{ $loop->iteration }}</td>

        <td><a href="#" data-officeorderid="{{ $training->officeOrder->id }}"
                data-officeorderuploadid="{{ $training->officeOrderDocument->id }}" data-corrigendum="{{$corrigendum->id}}"
                class="btn btn-primary" data-toggle="modal" data-target="#corrigendum_upload">Upload</a>
        </td>
    </tr>
    @endif
    @endif
    </div>
    </td>
    </tr>

    @empty
    @if (empty($corrigendum->corrigendumUpload))
    @if(($officeLocation == 0 && $training->training_for == 3) || ($officeLocation == 1 && $training->training_for == 1 || ($officeLocation == 1 && $training->training_for == 2) ))
    @else
     @if($canGenerateCorrigendum)
       <a href="{{ route('admin.officeorder.generate_corrigendum', ['training' => $training]) }}" class="btn btn-success">Generate</a>
       @endif
    @if(\Carbon\Carbon::now()->gt($TrainingstartDate))
    @else
    <a href="{{ route('admin.officeorder.generate_corrigendum', ['training' => $training]) }}" class="btn btn-success">Generate</a>
    @endif
    @endif
    @endif

    @endforelse
    @if ($training->officeOrder->corrigendum_count >= 1 && !empty($corrigendum->corrigendumUpload))

        @if($canGenerateCorrigendum)
          <tr>
        <td><i class="fa fa-plus" aria-hidden="true"></i></td>
        <td>
            @if(($officeLocation == 0 && $training->training_for == 3) || ($officeLocation == 1 && $training->training_for == 1 || ($officeLocation == 1 && $training->training_for == 2 )))
            @else

            <a href="{{ route('admin.officeorder.generate_corrigendum', ['training' => $training]) }}"
                class="btn btn-success">Generate New</a>
            @endif
        </td>
    </tr>
    @endif

    @if(\Carbon\Carbon::now()->gt($TrainingstartDate))
    @else
    <tr>
        <td><i class="fa fa-plus" aria-hidden="true"></i></td>
        <td>
            @if(($officeLocation == 0 && $training->training_for == 3) || ($officeLocation == 1 && $training->training_for == 1 || ($officeLocation == 1 && $training->training_for == 2 )))
            @else

            <a href="{{ route('admin.officeorder.generate_corrigendum', ['training' => $training]) }}"
                class="btn btn-success">Generate New</a>
            @endif
        </td>
    </tr>
    @endif
    @endif
    @endif
</table>
@endif