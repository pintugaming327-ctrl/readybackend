@if(!empty($training_session->trainingSessionDocument))       
    <table>  
            @forelse ($training_session->trainingSessionDocument as $materials)
            <tr>
            {{-- <td>{{ $loop->iteration }}</td>--}}
                    <td>
                        <div class="d-flex pt-3 dynamicAddRemove" style="gap: 0.5rem">
                           
                           
                                <a href="{{ route('admin.agenda.session.training.materialView', ['materialDoc' => $materials->id ?? '#']) }}"
                                    class="btn btn-warning" target="_blank">View</a>
                                   
                        @empty
                            @if (empty($materials))
                            @endif
                        </div>
                    </td>
                </tr>
            @endforelse
    </table>
@endif
