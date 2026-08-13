@extends('backend.layouts.app')

@section('title', __('labels.backend.certificates.title').' | '.app_name())
@push('after-styles')
<style>
#myTable2 th {
	width: unset !important;
}
.card-header .nav-tabs .nav-link {
    padding: 0.75rem 0.625rem;
    color: #73818f;
}
.nav-tabs .nav-link.active {
	color: #2f353a;
	background: #fff;
	border-color: #c8ced3;
	border-bottom-color: #fff;
    border-top-style: solid;
    border-top-width: 1px;
}
.tab-content {
	margin-top: -1px;
	background: #fff;
	border: none;
}
</style>
@endpush
@section('content')

    <div class="card">
        <div class="card-header">
            <ul class="nav nav-tabs card-header-tabs" id="headingList" role="tablist">
                <li class="nav-item">
                    <a class="nav-link show active" data-toggle="tab" href="#perCourse" role="tab" aria-controls="perCourse" aria-selected="true">e-Learning Courses Certificates</a>
                </li>
                {{-- iGot --}}
                <!-- <li class="nav-item">
                    <a class="nav-link" data-toggle="tab" href="#periGot" role="tab" aria-controls="periGot">iGot Certificates</a>
                </li> -->
                <li class="nav-item">
                    <a class="nav-link" data-toggle="tab" href="#perEvent" role="tab" aria-controls="perEvent">Events and Appreciation Certificates</a>
                </li>
            </ul>
            {{-- <h3 class="page-title d-inline">@lang('labels.backend.certificates.title')</h3> --}}
            {{--<div class="float-right">
                @foreach($year as $y)
                        <p style="color:#000"><b>@lang('labels.backend.dashboard.current_year_label') :</b> {{$y->year}}</p>
                @endforeach
                
            </div>--}}
        </div>
        <div class="card-body">
            <div class="tab-content">
                <div class="tab-pane show active" id="perCourse" role="tabpanel">
                    <div class="row">
                        <div class="col-12">
                            <div class="table-responsive">

                                <table id="myTable"
                                    class="table table-bordered table-striped ">
                                    <thead>
                                    <tr>
                                        <th>@lang('labels.general.sr_no')</th>
                                        <th>@lang('labels.backend.certificates.fields.course_name')</th>
                                        <th>Completion Date</th>
                                        <th>@lang('labels.backend.certificates.fields.progress')</th>
                                        <th>@lang('labels.backend.certificates.fields.action')</th> 
                                    </tr> 
                                    </thead>

                                    <tbody>
                                    @if(count($certificates) > 0)
                                        @foreach($certificates as $key=>$certificate)
                                            @php //$key++; @endphp
                                            <tr>
                                                <td>{{$key}}</td>
                                                <td>{{$certificate->course->title}}</td>
                                                <td> @if($certificate->course->progress() >= 100)
                                                    {{ \Carbon\Carbon::parse($certificate->created_at)->format('d-m-Y') }}  @endif</td>
                                                <td>@if($certificate->course->progress()>100) 100% @else{{$certificate->course->progress() }}% @endif</td>
                                                <th>
                                                    @if($certificate->course->progress() >= 100)
                                                        <a href="{{route('admin.certificates.view',['certificate_id'=>base64_encode($certificate->id)])}}" class="btn btn-success" target="_blank">
                                                            @lang('labels.backend.certificates.view') </a>

                                                        <!-- <a class="btn btn-primary" href="{{route('admin.certificates.download',['certificate_id'=>$certificate->id])}}">
                                                            @lang('labels.backend.certificates.download') </a> -->

                                                        
                                                    @endif
                                                </th>
                                                <!-- <th>
                                                    @if($certificate->course->progress() == 100)
                                                        <a href="{{asset('storage/certificates/'.$certificate->url)}}" class="btn btn-success" target="_blank">
                                                            @lang('labels.backend.certificates.view') </a>

                                                        <a class="btn btn-primary" href="{{route('admin.certificates.download',['certificate_id'=>$certificate->id])}}">
                                                            @lang('labels.backend.certificates.download') </a>
                                                    @endif
                                                </th> -->
                                            </tr>
                                        @endforeach 
                                    @endif
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="tab-pane" id="periGot" role="tabpanel" aria-labelledby="periGot-tab">
                    <div class="row">
                        <div class="col-12">
                            <div class="table-responsive">

                                <table id="myTable2"
                                    class="table table-bordered table-striped ">
                                    <thead>
                                    <tr>
                                        <th>@lang('labels.general.sr_no')</th>
                                        <th>Certificate Name</th>
                                        <th>Year</th>
                                        <th>@lang('labels.backend.certificates.fields.action')</th> 
                                    </tr> 
                                    </thead>

                                    <tbody>
                                        @foreach ($igot_certificate_ids as $certificate)
                                            @php //$key++; @endphp
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>{{$certificate['title']}}</td>
                                                <td>{{$certificate['year']}}</td>
                                                <td>
                                                    <a href="{{ route('admin.certificates.iGotCertificatedownload', $certificate['certificate_id']) }}"
                                                        class="btn btn-success"
                                                        target="_blank">
                                                        @lang('labels.backend.certificates.view')
                                                    </a>
                                                    

                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="tab-pane" id="perEvent" role="tabpanel" aria-labelledby="perEvent-tab">
                    <div class="row">
                        <div class="col-12">
                            <div class="table-responsive">

                                <table id="myTable2"
                                    class="table table-bordered table-striped ">
                                    <thead>
                                    <tr>
                                        <th>@lang('labels.general.sr_no')</th>
                                        <th>Certificate Name</th>
                                        <th>Year</th>
                                        <th>@lang('labels.backend.certificates.fields.action')</th> 
                                    </tr> 
                                    </thead>

                                    <tbody>
                                        @foreach ($felicitation_certificates as $certificate)
                                            @php $key++; @endphp
                                            <tr>
                                                <td>{{$key}}</td>
                                                <td>{{$certificate->title}}</td>
                                                <td>{{$certificate->year}}</td>
                                                <td>
                                                        <a href="{{route('admin.certificates.viewFelicitationCertificate',['id' => $certificate->cert])}}" class="btn btn-success" target="_blank">
                                                            @lang('labels.backend.certificates.view') </a>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
        </div>
    </div>
</div>

@stop

@push('after-scripts')
    <script>

        $(document).ready(function () {

            $('#myTable').DataTable({
                dom: 'lfBrtip<"actions">',
                iDisplayLength: 50,  
                lengthMenu: [[50,100,500, -1], [50,100,500, "All"]],
                buttons: [
                    {
                        extend: 'csv',
                        exportOptions: {
                            columns: [0, 1, 2]

                        }
                    },
                    {
                        extend: 'pdf',
                        exportOptions: {
                            columns: [0, 1, 2]
                        }
                    },
                    'colvis'
                ]

            });
            $('#myTable2').DataTable({
                dom: 'lfBrtip<"actions">',
                iDisplayLength: 50,  
                lengthMenu: [[50,100,500, -1], [50,100,500, "All"]],
                buttons: [
                    {
                        extend: 'csv',
                        exportOptions: {
                            columns: [0, 1, 2]

                        }
                    },
                    {
                        extend: 'pdf',
                        exportOptions: {
                            columns: [0, 1, 2]
                        }
                    },
                    'colvis'
                ]

            });
        });

    </script>
    <script>
        $('#headingList a').on('click', function (e) {
          e.preventDefault();
        //   $(this).removeClass('show active');
          $(this).tab('show');
        });
    </script>
@endpush