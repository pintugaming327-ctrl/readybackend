@php
$TrainingstartDate = \Carbon\Carbon::parse($training->start_date);
@endphp
@if (!empty($training->officeOrderDocument))
    <table>
        @if(isset($training->officeOrder->corrigendum))
            @forelse ($training->officeOrder->corrigendum as $corrigendum)
              
                @php
              $finalSubmit=  $corrigendum->corrigendumlog()->where('corrigendum_id', $corrigendum->id)->latest()->first()->final_submit ?? 0;
              @endphp
                
                            @if (empty($corrigendum->corrigendumUpload)  && $finalSubmit==0)
                            @if(($officeLocation  == 0 && $training->training_for == 3) || ($officeLocation  == 1 && $training->training_for == 1  || ($officeLocation  == 1 && $training->training_for === 2)))
                             @else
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
                            @if ($corrigendum->corrigendumUpload)
                            <tr>
                             <td>{{ $loop->iteration }}</td>
                    <td>
                                <a href="{{ route('admin.corrigendumdocument.document', ['corrigendumDoc' => $corrigendum->corrigendumUpload ?? '#']) }}"
                                    class="btn btn-warning" target="_blank">View</a>
                                    </td>
                </tr>
                            @else
                            
                                @if(($officeLocation  == 0 && $training->training_for == 3) || ($officeLocation  == 1 && $training->training_for == 1  || ($officeLocation  == 1 && $training->training_for == 2)))
                                @elseif($finalSubmit==1)
                                <tr>
                             <td>{{ $loop->iteration }}</td>
                    <td>
                                <a href="#" data-officeorderid="{{ $training->officeOrder->id }}"
                                    data-officeorderuploadid="{{ $training->officeOrderDocument->id }}"
                                    class="btn btn-primary" data-toggle="modal" data-target="#corrigendum_upload">Upload</a>
                                    </td>
                </tr>
                                @endif
                            @endif

                        @empty
                            @if (empty($corrigendum->corrigendumUpload))
                            @if(($officeLocation  == 0 && $training->training_for == 3) || ($officeLocation  == 1 && $training->training_for == 1  || ($officeLocation  == 1  && $training->training_for == 2) ))
                                @else
                                @if(\Carbon\Carbon::now()->gt($TrainingstartDate))
                             @else 
                                <a
                                    href="{{ route('admin.officeorder.generate_corrigendum', ['training' => $training]) }}"class="btn btn-success">Generate</a>
                            @endif
                            @endif
                            @endif
                     
            @endforelse
            @if ($training->officeOrder->corrigendum_count >= 1 && !empty($corrigendum->corrigendumUpload))
            @if(\Carbon\Carbon::now()->gt($TrainingstartDate))
                             @else     
            <tr>
                    <td><i class="fa fa-plus" aria-hidden="true"></i></td>
                    <td>
                    @if(($officeLocation  == 0 && $training->training_for == 3) || ($officeLocation  == 1 && $training->training_for == 1 || ($officeLocation  == 1 && $training->training_for == 2 )))
                                @else
                         <a href="{{ route('admin.officeorder.generate_corrigendum', ['training' => $training]) }}"
                            class="btn btn-success">Generate New</a></td>
                            @endif
                </tr>
                @endif
            @endif
        @endif
    </table>
@endif
