@inject('request', 'Illuminate\Http\Request')
@extends('backend.layouts.app')
@section('Nomination List | ' . app_name())
@push('after-styles')
@endpush
@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="page-title d-inline">Reimbursement Requests to be Approved </h3>
        <div class="float-right">
            <a href="{{ route('admin.onlinecourse.report.courseapproved') }}"
               class="btn btn-success">Back</a>
     </div>
    </div>
   
    <div class="card-body">
        @if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

        <b> Emp Code:</b> {{$empdata->empcode}}<br/>
        <b> Name:</b> {{$empdata->emp_title}} {{$empdata->fullname}}<br/>
        <b> Designation:</b> {{$empdata->designation}}
        <div class="row col-12 table-responsive mt-3">
            <div class="d-block">
            </div>
            <table id="myTable" class="table table-bordered table-striped   dt-select ">
                <thead>
                    <tr>
                        <th>S. No.</th>
                        <th>Course Name</th>
                         <th>Approved Amount (Rupees)</th>
                        <th>Claimed Amount (Rupees)</th>
                        <th>Receipt</th>
                        <th>Certificate</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($allcoursera as $key => $allcoursera)
                        <tr>
                        <td >{{$loop->iteration}}</td>
                        <td>{{$allcoursera->course_name}}</td>
                        <td>₹ {{$allcoursera->course_fee}}.00</td>
                        <td>₹ {{$allcoursera->fee_paid}}</td>
                        <td>
        <a href="{{ route('admin.receiptfile-view', ['receiptfile_id' => base64_encode($allcoursera->id)]) }}" 
           style="font-size: 25px" 
           target="_blank"
           data-toggle="tooltip" 
           data-placement="top" 
           title="View Document">
            <img src="{{ url('/assets/img/PDF_file_icon.svg.webp') }}" style="width: 20px">
        </a>
    </td>

                       <td>
        <a href="{{ route('admin.certificatefile-view', ['certificatefile_id' => base64_encode($allcoursera->id)]) }}" 
           style="font-size: 25px" 
           target="_blank"
           data-toggle="tooltip" 
           data-placement="top" 
           title="View Document">
            <img src="{{ url('/assets/img/PDF_file_icon.svg.webp') }}" style="width: 20px">
        </a>
    </td>
                      
    <td>
        @if ($allcoursera->certificate_approved_status == 1 )
            <button type="button" class="btn btn-warning">
            Approved
        </button>
        @else
             <a href="{{ route('admin.reimburse.reimburse_approve', ['approve_id' => base64_encode($allcoursera->id)]) }}"            
          class="btn btn-xs btn-success mb-1" 
           >
            Approve
        </a>

        <a href="{{ route('admin.reimburse.reimburse_reject', ['reject_id' => base64_encode($allcoursera->id)]) }}"           
          class="btn btn-xs btn-info mb-1" style="background-color: #2096f3;border-color: #2096f3;"
           >
            Reject
        </a>
        @endif
       
        {{-- <button type="button" 
                class="btn btn-success viewSelected" 
                data-id="{{ base64_encode($allcoursera->id) }}" 
                data-stat="1">
            Approve
        </button>

        <button type="button" 
                class="btn btn-info viewSelected" 
                data-id="{{ base64_encode($allcoursera->id) }}" 
                data-stat="0"
                style="background-color: #2096f3;border-color: #2096f3;">
            Reject
        </button> --}}
    </td>
                    </tr>
                    @endforeach
                    
                </tbody>
            </table>
            {{-- <div class="float-right">
            <button type="button" class="btn btn-success viewSelected" stat="1" >Approve</button>
                        <button type="button" class="btn btn-info viewSelected" stat="0" style="background-color: #2096f3;border-color: #2096f3;">Reject</button>
            </div> --}}
        </div>
    </div>

    @endsection
    @push('after-scripts')
    <script>
   
         </script>
    @endpush