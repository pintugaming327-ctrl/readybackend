@extends('backend.layouts.app')
@section('title', __('labels.backend.agenda.title').' | '.app_name())


@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="page-title d-inline">Create sessions for agenda</h3>
        <div class="float-right">
            <a href="{{ route('admin.agenda.index') }}" class="btn btn-primary ">Back</a>
            
        </div>
        <div>
            <p class="text-dark lh-1"><strong>Training Name:</strong> {{ $training->title }}, ({{ $training->track->name }})<br>
                <strong>Training Duration:</strong> {{ date('d-m-Y', strtotime($training->start_date)) }} to
                {{ date('d-m-Y', strtotime($training->end_date)) }}<br>
                <strong>Training Venue:</strong> {{ $training->venue->address }}
            </p>
        </div>
    </div>
    <div class="card-body ">

      
                <form action="{{ url('') }}" method="POST">
                    @csrf
                    @if ($errors->any())
                    <div class="alert alert-danger" role="alert">
                        <ul>
                            @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    @endif
                    @if (Session::has('success'))
                    <div class="alert alert-success text-center">
                        <p>{{ Session::get('success') }}</p>
                    </div>
                    @endif
                    @php
                     $startDate= \Carbon\Carbon::parse($training->start_date)->format('d-m-Y');
                     $endDate= \Carbon\Carbon::parse($training->end_date)->format('d-m-Y');
                    
                    // $startDate = \Carbon\Carbon::createFromFormat('Y-m-d',);
                    //$endDate = \Carbon\Carbon::createFromFormat('Y-m-d', $training->end_date);
                    $dateRange = \Carbon\CarbonPeriod::create($startDate, $endDate);
                   // $allDate=$dateRange->toArray();
                   
                    @endphp

<div class="row">
    <div class="col-12">
    <div class="accordion" id="accordionExample">

        @foreach ($dateRange as $date) 
        <div class="card">
          <div class="card-header" id="heading{{$loop->index}}">
            <h2 class="mb-0">
              <button class="btn btn-link btn-block text-left" type="button" data-toggle="collapse" data-target="#collapse{{$loop->index}}" aria-expanded="true" aria-controls="collapse{{$loop->index}}">
                {{ $date->format('d-m-Y')}}
              </button>
            </h2>
          </div>
      
          <div id="collapse{{$loop->index}}" class="collapse show" aria-labelledby="heading{{$loop->index}}" data-parent="#accordionExample">
            <div class="card-body">
                <div class="col-6 col-lg-6 form-group">
                    <label>Day Off</label>
                    <select class="form-control dayOff" name="dayOff">
                     <option value="">Please Select</Section></option>
                     <option value="0">Yes</option>
                     <option value="1">No</option></select>
                     </div>
                    
                        {{-- DayOff Remark  --}}
                   <div class="offSession">
                    <div class="col-12 col-md-6 form-group">
                    <label for="remark">Reason for Day Off</label>
                    <textarea class="form-control" name="dayOff_remark"></textarea>
                 </div>
                    <div class="col-2 text-center">
                     <button type="submit" class="btn btn-outline-success btn-block text-center">Save</button>
                 </div>
                    
                     </div>
                     <div class="session">
                     {{--  introductory & concluding session --}}
                        <div id="introCsession">
                                <h3>Introductory & concluding Session</h3>
                                <table class="table table-bordered " id="iCSAddRemove">
                                    <tr>
                                        <th style="width:10px;">Sr.No.</th>   
                                       <th>From</th>
                                       <th>To</th>
                                       <th>Resourse Person</th>
                                       <th>Session Title</th>
                                       <th>Action</th>
                                   </tr>
                                   <tr>
                                    <td>1</td>
                                    <td><input class="form-control date session_duration_from" placeholder="Start Time" autocomplete="off" required="" name="session_duration_from" type="text"></td>
                                    <td><input class="form-control date session_duration_to timepicker" placeholder="End Time" autocomplete="off" required="" name="session_duration_to" type="text"></td>
                                    <td><input type="text" class="form-control speaker" name="speaker"></td>
                                    <td><input type="text" name="addMoreInputFields[1][subject]" placeholder="Enter Session Title" class="form-control" />
                                    </td>
                                    <td><button type="button" name="add"  class="btn btn-outline-primary dynamic-ics">+</button></td>
                                </tr>
                                </table>
                            </div>


                     {{-- Session  --}}
                     <div id="sessionAddRemove">
                        <h3>Training Session</h3>
                     <table class="table table-bordered " id="dynamicAddRemove">
                         <tr>
                          
                              <th style="width:10px;">Sr.No.</th>   
                             <th >From</th>
                             <th >To</th>
                             <th>Resourse Type</th>
                             <th>Resourse Person</th>
                             <th>Session Title</th>
                             <th>Action</th>
                         </tr>
                         <tr>
                             <td>1</td>
                             <td><input class="form-control date session_duration_from" placeholder="Start Time" autocomplete="off" required="" name="session_duration_from" type="text"></td>
                             <td><input class="form-control date session_duration_to timepicker" placeholder="End Time" autocomplete="off" required="" name="session_duration_to" type="text"></td>
                             <td><select class="form-control speaker" name="speaker">
                                 <option value="">Please Select</option>
                                 <option value="0">Internal</option>
                                 <option value="1">External</option>
                             </select></td>
                             <td><select class="form-control resource_person" name="resource_person">
                                 <option value="">Please Select</option>
                             </select></td>
                             <td><input type="text" name="addMoreInputFields[1][subject]" placeholder="Enter Session Title" class="form-control" />
                             </td>
                             <td><button type="button" name="add"  class="btn btn-outline-primary dynamic-ar">+</button></td>
                         </tr>
 
                     </table>
                     <div class="col-2 ">
                         <button type="submit" class="btn btn-outline-success btn-block text-center">Save</button>
                     </div>
                     </div>
            </div>

            </div>
          </div>
        </div>
        @endforeach
      </div>
    </div>
   
</div>

                   <div class="row"> 
                   <div class="col-6 col-lg-6  form-group">
                    <label>Training Date</label>
                    <select class="form-control" name="training_date" required>
                        <option value="">Please select date</option>
                        @foreach ($dateRange as $date) 
                        <option value="{{ $date->format('d-m-Y')}}">{{ $date->format('d-m-Y')}}</option>
                        @endforeach
                    </select>
                   </div>
                   <div class="col-6 col-lg-6 form-group">
                   <label>Day Off</label>
                   <select class="form-control dayOff" name="dayOff">
                    <option value="">Please Select</Section></option>
                    <option value="0">Yes</option>
                    <option value="1">No</option></select>
                    </div>
               
                   </div>
                   <div class="row" > 
                    <div class="col-12">
                   <div class="col-12 col-md-6 col-lg-12 form-group">

                        {{-- DayOff Remark  --}}
                   <div id="offSession">
                   <div class="col-12 col-md-6 form-group">
                   <label for="remark">Reason for Day Off</label>
                   <textarea class="form-control" name="dayOff_remark"></textarea>
                </div>
                   <div class="col-2 text-center">
                    <button type="submit" class="btn btn-outline-success btn-block text-center">Save</button>
                </div>
                   
                    </div>
                    
                    {{-- Session  --}}
                    <div id="sessionAddRemove">
                    <table class="table table-bordered " id="dynamicAddRemove">
                        <tr>
                         
                             <th style="width:10px;">Sr.No.</th>   
                            <th >From</th>
                            <th >To</th>
                            <th>Resourse Type</th>
                            <th>Resourse Person</th>
                            <th>Session Title</th>
                            <th>Action</th>
                        </tr>
                        <tr>
                            <td>1</td>
                            <td><input class="form-control date session_duration_from" placeholder="Start Time" autocomplete="off" required="" name="session_duration_from" type="text"></td>
                            <td><input class="form-control date session_duration_to timepicker" placeholder="End Time" autocomplete="off" required="" name="session_duration_to" type="text"></td>
                            <td><select class="form-control speaker" name="speaker">
                                <option value="">Please Select</option>
                                <option value="0">Internal</option>
                                <option value="1">External</option>
                            </select></td>
                            <td><select class="form-control resource_person" name="resource_person">
                                <option value="">Please Select</option>
                            </select></td>
                            <td><input type="text" name="addMoreInputFields[1][subject]" placeholder="Enter Session Title" class="form-control" />
                            </td>
                            <td><button type="button" name="add" id="dynamic-ar" class="btn btn-outline-primary dynamic-ar">+</button></td>
                        </tr>

                    </table>
                    <div class="col-2 ">
                        <button type="submit" class="btn btn-outline-success btn-block text-center">Save</button>
                    </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection


@push('after-scripts')
<script>

    $(document).ready(function () {

        /*********  Day off and On **************/
        $('#dayOff').prop('selectedIndex',0);
        $('.session').hide();
            $('.offSession').hide();
        $(document).on('change','.dayOff',function(){
           
            if($(this).val()==0)
            {
                 $('.session').hide();
                 $('.offSession').show();
            }else{
                $('.session').show();
            $('.offSession').hide();
            }
        });
        

        $('.session_duration_from').timepicker({
				timeFormat: 'h:mm p',
				interval: 15,
				minTime: '10',
				maxTime: '6:00pm',
				defaultTime: '11',
				startTime: '10:00',
				dynamic: false,
				dropdown: true,
				scrollbar: true
			});
			$('.session_duration_to').timepicker({
				timeFormat: 'h:mm p',
				interval: 15,
				minTime: '10',
				maxTime: '6:00pm',
				defaultTime: '11',
				startTime: '10:00',
				dynamic: false,
				dropdown: true,
				scrollbar: true
			});
      
    var i = 1;
    $(document).on('click','.dynamic-ar',function () {
        ++i;
        $("#dynamicAddRemove").append('<tr><td>'+ i +'</td><td><input class="form-control date session_duration_from" placeholder="Start Time" autocomplete="off" required="" name="session_duration_from" type="text"></td>  <td><input class="form-control date session_duration_to timepicker" placeholder="End Time" autocomplete="off" required="" name="session_duration_to" type="text"></td><td><select class="form-control speaker" name="speaker"><option value="">Please Select</option><option value="0">Internal</option><option value="1">External</option></select></td> <td><select class="form-control resource_person" name="resource_person"><option value="">Please Select</option></select></td><td><input type="text" name="addMoreInputFields[' + i +
            '][subject]" placeholder="Enter Session Title" class="form-control" /></td><td><button type="button" class="btn btn-outline-success remove-input-field"><i class="fa fa-pencil" aria-hidden="true"></i></button>&nbsp;<button type="button" name="delete"  class="btn btn-outline-danger remove-input-field">-</button></td></tr>'
            );

            $('.session_duration_from').timepicker({
				timeFormat: 'h:mm p',
				interval: 15,
				minTime: '10',
				maxTime: '6:00pm',
				defaultTime: '11',
				startTime: '10:00',
				dynamic: false,
				dropdown: true,
				scrollbar: true
			});
			$('.session_duration_to').timepicker({
				timeFormat: 'h:mm p',
				interval: 15,
				minTime: '10',
				maxTime: '6:00pm',
				defaultTime: '11',
				startTime: '10:00',
				dynamic: false,
				dropdown: true,
				scrollbar: true
			});
    });
    $(document).on('click', '.remove-input-field', function () {
        $(this).parents('tr').remove();
    });


            /////////////////////  iCSAddRemove      /////////////////////

            $(document).on('click','.dynamic-ics',function () {
        ++i;
        $("#iCSAddRemove").append('<tr><td>'+ i +'</td><td><input class="form-control date session_duration_from" placeholder="Start Time" autocomplete="off" required="" name="session_duration_from" type="text"></td>  <td><input class="form-control date session_duration_to timepicker" placeholder="End Time" autocomplete="off" required="" name="session_duration_to" type="text"></td><td><input type="text" class="form-control speaker" name="speaker"></td><td><input type="text" name="addMoreInputFields[' + i +
            '][subject]" placeholder="Enter Session Title" class="form-control" /></td><td><button type="button" class="btn btn-outline-success remove-input-field"><i class="fa fa-pencil" aria-hidden="true"></i></button>&nbsp;<button type="button" name="delete"  class="btn btn-outline-danger remove-input-field">-</button></td></tr>'
            );

            $('.session_duration_from').timepicker({
				timeFormat: 'h:mm p',
				interval: 15,
				minTime: '10',
				maxTime: '6:00pm',
				defaultTime: '11',
				startTime: '10:00',
				dynamic: false,
				dropdown: true,
				scrollbar: true
			});
			$('.session_duration_to').timepicker({
				timeFormat: 'h:mm p',
				interval: 15,
				minTime: '10',
				maxTime: '6:00pm',
				defaultTime: '11',
				startTime: '10:00',
				dynamic: false,
				dropdown: true,
				scrollbar: true
			});
    });


    });

</script>

@endpush