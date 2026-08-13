@inject('request', 'Illuminate\Http\Request')
@extends('backend.layouts.app')
@section('title', __('labels.backend.officeorder.title').' | '.app_name())

@section('content')


    <div class="card">
        <div class="card-header">
            <h3 class="page-title float-left mb-0">Office Orders</h3>
            {{-- @can('course_create')
                <div class="float-right">
                    <a href="{{ route('admin.officeorder.create') }}"
                       class="btn btn-success">Office Order Create</a>
					                </div>
            @endcan --}}
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <div class="d-block">
                    </div>

                
                <table id="myTable" class="table table-bordered table-striped @can('course_delete') @if ( request('show_deleted') != 1 ) dt-select @endif @endcan">
                    <thead>
                        <tr>
                            <th>Serial Number</th>
                            <th>Signing Authority</th>
                            <th>File Number</th>
                            <th>Office Order Number</th>
                            <th>Training Name</th>
                            <th>Generate Date</th>                   
                            <th>Download</th>
                            
						</tr>
                    </thead>
                    <tbody>
                        <?php $i=1;?>
                        @foreach($signauthority as $signauthoritydata)
				        <tr>
                            <td>{{$i++}}</td>
                            <td>{{$signauthoritydata->fname}} {{$signauthoritydata->lname}}</td>
                            <td>{{$signauthoritydata->filenumber}}</td>
                            <td>{{$signauthoritydata->office_orderno}}</td>
                            <td>{{$signauthoritydata->title}}</td>
                            <td>{{$signauthoritydata->generationdate}}</td>
                            @if($signauthoritydata->nomination_type=="1")
                                <td> <a href="{{url('user/download1',['prisw'=>base64_encode($signauthoritydata->id),'officeid'=>base64_encode('8')])}}"
                                 class="btn btn-success" target="_blank">Corrigendum  </a></td>
                                 
                            @else
                                <td>
                                     <!-- a href="{{url('user/download',['prisw'=>base64_encode($signauthoritydata->id),'officeid'=>base64_encode('4')])}}"
                                     class="btn btn-success" target="_blank">Office Order Download </a><br><br> -->
                                      <a href="{{url('user/download',['prisw'=>base64_encode($signauthoritydata->id),'officeid'=>base64_encode('19')])}}"
                                     class="btn btn-success" target="_blank">Office Order View & Print </a><br><br>
                                    <!--  <a href="{{url('user/download',['prisw'=>base64_encode($signauthoritydata->id),'officeid'=>base64_encode('6')])}}"
                                     class="btn btn-success" target="_blank">Office Order Download 2 </a><br><br>
                                     <a href="{{url('user/download',['prisw'=>base64_encode($signauthoritydata->id),'officeid'=>base64_encode('7')])}}"
                                     class="btn btn-success" target="_blank">Office Order Download 3 </a> -->
                                </td>
                                   
                            @endif
                             
					    </tr>
                        @endforeach
					</tbody>
                </table>
                



            </div>
        </div>
    </div>
@stop

@push('after-scripts')

@endpush
