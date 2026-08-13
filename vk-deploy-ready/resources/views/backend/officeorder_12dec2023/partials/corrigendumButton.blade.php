@if (!empty($training->officeOrderDocument))
    <table>
        @if(isset($training->officeOrder?->corrigendum))
            @forelse ($training->officeOrder?->corrigendum as $corrigendum)
                <tr>

                    <td>{{ $loop->iteration }}</td>
                    <td>
                        <div class="d-flex pt-3 dynamicAddRemove" style="gap: 0.5rem">
                            @if (empty($corrigendum->corrigendumUpload))
                                <a href="{{ route('admin.officeorder.generate_corrigendum', ['training' => $training]) }}"
                                    class="btn btn-success">Generate</a>
                            @endif
                            @if ($corrigendum->corrigendumUpload)
                                <a href="{{ route('admin.corrigendumdocument.document', ['corrigendumDoc' => $corrigendum->corrigendumUpload ?? '#']) }}"
                                    class="btn btn-warning" target="_blank">View</a>
                            @else
                                <a href="#" data-officeorderid="{{ $training->officeOrder->id }}"
                                    data-officeorderuploadid="{{ $training->officeOrderDocument->id }}"
                                    class="btn btn-primary" data-toggle="modal" data-target="#corrigendum_upload">Upload</a>
                            @endif

                        @empty
                            @if (empty($corrigendum->corrigendumUpload))
                                <a
                                    href="{{ route('admin.officeorder.generate_corrigendum', ['training' => $training]) }}"class="btn btn-success">Generate</a>
                            @endif
                        </div>
                    </td>
                </tr>
            @endforelse
            @if ($training->officeOrder->corrigendum_count >= 1 && !empty($corrigendum->corrigendumUpload))
                <tr>
                    <td><i class="fa fa-plus" aria-hidden="true"></i></td>
                    <td> <a href="{{ route('admin.officeorder.generate_corrigendum', ['training' => $training]) }}"
                            class="btn btn-success">Generate New</a></td>
                </tr>
            @endif
        @endif
    </table>
@endif
