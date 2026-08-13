@extends('backend.layouts.app')
@section('title', __('labels.backend.agenda.title') . ' | ' . app_name())
<style>
    .error {
        color: red;
    }

    .nav-tabs .nav-link.active {
        border: 1px solid #da2d29 !important;
        border-bottom-width: 1px !important;
        background: #da2d29 !important;
        font-weight: normal !important;
        color: #ffffff !important;
    }
</style>

@section('content')
    <div class="card">
        <div class="card-header">
            <h3 class="page-title d-inline">Training/Event Feedback </h3>

            <div class="float-right mt-15">
                <a href="{{ route('admin.trainings.feedback') }}" class="btn btn-primary ">Back</a>
            </div>
            <div>
                <p class="text-dark lh-1"><strong>Training Name:</strong> {{ $training->title }},
                    ({{ $training->track->name }})<br>
                    <strong>Training Duration:</strong> {{ date('d-m-Y', strtotime($training->start_date)) }} to
                    {{ date('d-m-Y', strtotime($training->end_date)) }}<br>
                    <strong>Training Venue:</strong> {{ $training->venue->address }}
                </p>
            </div>
        </div>
        <div class="card-body ">

            <ul class="nav nav-tabs" id="myTab" role="tablist">
                <li class="nav-item">
                    <a class="nav-link active" id="home-tab" data-toggle="tab" href="#generalfeedback" role="tab"
                        aria-controls="home" aria-selected="true">General Feedback</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" id="profile-tab" data-toggle="tab" href="#speakerfeedback" role="tab"
                        aria-controls="profile" aria-selected="false">Speaker Wise Feedback</a>
                </li>

            </ul>
            <div class="tab-content" id="myTabContent">
                <!----    General Feedback -->
                <div class="tab-pane fade show active" id="generalfeedback" role="tabpanel" aria-labelledby="home-tab">

                    @if ($message = Session::get('emperror'))
                        <div class="alert alert-danger alert-block">
                            <button type="button" class="close" data-dismiss="alert"> </button>
                            <strong>{{ $message }}</strong>
                        </div>
                    @endif
                    <form action="{{ route('admin.trainings.storefeedback') }}" method="POST" id="geralfeedbackform">
                        @csrf
                        <input type="hidden" name="training_id" value="{{ $training->id }}">
                        <input type="hidden" name="tab" value="generalfeedback">
                        @if ($errors->any())
                            <div class="alert alert-danger" role="alert">
                                <ul>
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                            <div class="alert alert-success text-center">
                            </div>
                        @endif
                        @if (Session::has('success'))
                            <div class="alert alert-success text-center">
                                <p>{{ Session::get('success') }}</p>
                            </div>
                        @endif

                        <div class="row">
                            <div class="col-8">
                                {{--  introductory & concluding session --}}
                                <div id="introCsession">
                                    {{-- <p class="lh-1" style="color:#ca0100 !important"><span>*Please Tick Mark :-</span> 4 =
                                        Excellent, 3 = Very Good, 2 = Good, 1 = Fair <br>
                                    </p> --}}
                                    <table class="table table-bordered table-striped" id="trainingsessions">
                                        <tr>
                                            <th class="text-center" style="width:10px;">@lang('labels.general.sr_no')</th>
                                            <th class="text-center">Details</th>
                                            <th class="sessionTitle text-center">Excellent</th>
                                            <th class="interalExternalTypeHead text-center">Very Good</th>
                                            <th class="interalExternalHead text-center">Good</th>
                                            <th class="text-center">Fair</th>
                                        </tr>
                                        <tr>

                                            <td colspan="5" class="text-dark">Course Administration and Conduct</td>

                                        </tr>
                                        @if (!empty($generalfeedbackmaster))
                                            <tr class="dynamictr">
                                                @foreach ($generalfeedbackmaster as $feedbackmaster)
                                                    <td class="text-center">{{ $loop->iteration }}</td>
                                                    <td>{{ $feedbackmaster->title }}</td>
                                                    <td class="text-center"><input type="radio"
                                                            name="mark[{{ $feedbackmaster->id }}]" value="4"
                                                            data-fdid="{{ $feedbackmaster->id }}" class="mark4"
                                                            @if (!empty($givenfeedback)) {{ $givenfeedback[$feedbackmaster->id] == 4 ? 'checked' : '' }} @endif
                                                            required></td>
                                                    <td class="text-center"><input type="radio"
                                                            name="mark[{{ $feedbackmaster->id }}]" value="3"
                                                            data-fdid="{{ $feedbackmaster->id }}" class=""
                                                            @if (!empty($givenfeedback)) {{ $givenfeedback[$feedbackmaster->id] == 3 ? 'checked' : '' }} @endif
                                                            required></td>
                                                    <td class="text-center"><input type="radio"
                                                            name="mark[{{ $feedbackmaster->id }}]" value="2"
                                                            data-fdid="{{ $feedbackmaster->id }}" class=""
                                                            @if (!empty($givenfeedback)) {{ $givenfeedback[$feedbackmaster->id] == 2 ? 'checked' : '' }} @endif
                                                            required></td>
                                                    <td class="text-center"><input type="radio"
                                                            name="mark[{{ $feedbackmaster->id }}]" value="1"
                                                            data-fdid="{{ $feedbackmaster->id }}" class=""
                                                            @if (!empty($givenfeedback)) {{ $givenfeedback[$feedbackmaster->id] == 1 ? 'checked' : '' }} @endif
                                                            required></td>

                                            <tr>
                                        @endforeach
                                        @endif
                                        <tr>
                                            <td colspan="5" class="text-dark">Facilities:To what extent are you satisfied
                                                with following</td>
                                        </tr>
                                        @if (!empty($facilitiesfeedbackmaster))
                                            <tr class="dynamictr">
                                                @foreach ($facilitiesfeedbackmaster as $facilities)
                                                    <td class="text-center">{{ $loop->iteration }}</td>
                                                    <td>{{ $facilities->title }}</td>
                                                    <td class="text-center"><input type="radio"
                                                            name="mark[{{ $facilities->id }}]"
                                                            data-fdid="{{ $facilities->id }}" value="4" class="mark4"
                                                            @if (!empty($givenfeedback)) {{ $givenfeedback[$facilities->id] == 4 ? 'checked' : '' }} @endif
                                                            required></td>
                                                    <td class="text-center"><input type="radio"
                                                            name="mark[{{ $facilities->id }}]"
                                                            data-fdid="{{ $facilities->id }}" value="3"
                                                            class=""
                                                            @if (!empty($givenfeedback)) {{ $givenfeedback[$facilities->id] == 3 ? 'checked' : '' }} @endif
                                                            required></td>
                                                    <td class="text-center"><input type="radio"
                                                            name="mark[{{ $facilities->id }}]"
                                                            data-fdid="{{ $facilities->id }}" value="2"
                                                            class=""
                                                            @if (!empty($givenfeedback)) {{ $givenfeedback[$facilities->id] == 2 ? 'checked' : '' }} @endif
                                                            required></td>
                                                    <td class="text-center"><input type="radio"
                                                            name="mark[{{ $facilities->id }}]"
                                                            data-fdid="{{ $facilities->id }}" value="1"
                                                            class=""
                                                            @if (!empty($givenfeedback)) {{ $givenfeedback[$facilities->id] == 1 ? 'checked' : '' }} @endif
                                                            required></td>
                                            <tr>
                                        @endforeach
                                        @endif
                                    </table>
                                           

                                    @if (empty($givenfeedback))
                                        <div class="text-center">
                                            <button id="final_submit_general" class="btn btn-primary">Submit</button>
                                        </div>
                                        <p class="lh-1" style="color:#942104 !important"><span>*Note :-</span> After submitting general feedback , Speaker wise feedback option will be enable

                                        </p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </form>

                </div>
                <!----   Speaker Feedback --->
                <div class="tab-pane fade" id="speakerfeedback" role="tabpanel" aria-labelledby="profile-tab">
                    <div class="table-responsive">
                        <div class="d-block">
                            <form action="{{ route('admin.trainings.storeSpeakerfeedback') }}" method="POST"
                                id="speakerfeedbackform">
                                @csrf
                                <input type="hidden" name="tab" value="speakerfeedback">
                                <input type="hidden" name="training_id" value="{{ $training->id }}">
                                @if (Session::has('success'))
                                    <div class="alert alert-success text-center">
                                        <p>{{ Session::get('success') }}</p>
                                    </div>
                                @endif

                                <div class="row">
                                    
                                    <div class="col-12">
                                        @if($allsessionspeaker!=$allgivenSpeakerfeedback || $allsessionspeaker==0)
                                        <div class="col-6">
                                            <div class="form-group ">
                                            <label>Speakers of Training Session </label>
                                            <select class="form-control select2" name="speaker_id" id="speaker_id" required>
                                                {{-- <option value="0">Please Select</option> --}}
                                              
                                                @forelse($trainingSpeker as $speaker)
                                                    @forelse($speaker as $id => $name)
                                                        <option value="{{ $id }}"
                                                            @if (!empty($givenSpeakerfeedback)) {{ in_array($id, $givenSpeakerfeedback) == true ? 'disabled' : '' }} @endif>
                                                            {{ $name }}</option>
                                                    @empty
                                                        <option value="">No Speaker</option>
                                                    @endforelse
                                                @empty
                                                    <option value="">No Speaker</option>
                                                @endforelse
                                            </select>

                                            @if (empty($trainingSpeker))
                                                <p class="lh-1" style="color:#ca0100 !important"><span>*Note :-</span>
                                                    Speaker name will be reflected in dropdown after create of training
                                                    sessions. <br>
                                                </p>
                                            @endif
                                            </div>

                                        </div>
                                            @if(!empty($trainingSpeker))
                                        <div class="col-8" id="speakerfeedbackform">
                                            {{-- <p class="lh-1 mt-1" style="color:#ca0100 !important"><span>*Please Tick Mark
                                                    :-</span> 4 = Excellent, 3 = Very Good, 2 = Good, 1 = Fair <br>
                                            </p> --}}
                                            <table class="table table-bordered table-striped" id="trainingsessions">
                                                <tr>
                                                    <th class="text-center" style="width:10px;">@lang('labels.general.sr_no')</th>
                                                    <th class="text-center">Details</th>
                                                    <th class="sessionTitle text-center">Excellent</th>
                                                    <th class="interalExternalTypeHead text-center">Very Good</th>
                                                    <th class="interalExternalHead text-center">Good</th>
                                                    <th class="text-center">Fair</th>
                                                </tr>

                                                @if(!empty($speakerfeedbackmaster))
                                                    <tr class="dynamictr">
                                                        @foreach ($speakerfeedbackmaster as $feedbackmaster)
                                                            <td class="text-center">{{ $loop->iteration }}</td>
                                                            <td>{{ $feedbackmaster->title }}</td>
                                                            <td class="text-center"><input type="radio"
                                                                    name="mark[{{ $feedbackmaster->id }}]" value="4"
                                                                    data-fdid="{{ $feedbackmaster->id }}" class="marks4"
                                                                    required></td>
                                                            <td class="text-center"><input type="radio"
                                                                    name="mark[{{ $feedbackmaster->id }}]" value="3"
                                                                    data-fdid="{{ $feedbackmaster->id }}" class=""
                                                                    required></td>
                                                            <td class="text-center"><input type="radio"
                                                                    name="mark[{{ $feedbackmaster->id }}]" value="2"
                                                                    data-fdid="{{ $feedbackmaster->id }}" class=""
                                                                    required></td>
                                                            <td class="text-center"><input type="radio"
                                                                    name="mark[{{ $feedbackmaster->id }}]" value="1"
                                                                    data-fdid="{{ $feedbackmaster->id }}" class=""
                                                                    required></td>
                                                    <tr>
                                                @endforeach
                                                @endif
                                            </table>
                                                
                                            <div class="text-center">
                                                <button id="speaker_submit" class="btn btn-primary">Submit</button>

                                            </div>
                                              <p class="lh-1 mt-1" style="color:#ca0100 !important" id="final_button_note"><span>*Note
                                           :- Kindly submit feedback for all speakers to complate speaker wise feedback</span> 
                                        </p> 
                                        </div>
                                        @endif
                                        @endif

                                   
                                   
                                    </div>
                                </div>
                            </form>
                        </div>

                        <br>
                        @if(!empty($trainingSpeker ))
                        <div class="row">
                            <div class="col-10">
                            
                                <div class="table-responsive">
                                  
                                    @if($finalSpekaerFeedback == 0 && $allsessionspeaker==$allgivenSpeakerfeedback  && $allsessionspeaker!=0)
                                    <div class="text-right" id="final_button">
                                       <button id="speaker_final_submit" class="btn btn-primary">Final Submit</button>
                                   </div>
                                   
                                   {{-- @if($finalSpekaerFeedback == 0 && $allsessionspeaker!=0 ) --}}
                                   <p class="lh-1 mt-1 text-right" style="color:#ca0100 !important" id="final_button_note"><span>*Note
                                       :- Kindly click on final submit button to complete feedback process</span> 
                               </p> 
                               @endif
                                    <table id="myTable" class="table table-bordered table-striped ">
                                        <thead>
                                            <tr>
                                                <th class="text-center" style="width:10px;">S. No.</th>
                                                <th class="text-center">Speaker Name</th>
                                                <th class="text-center">Details</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        @endif

                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
@push('after-scripts')
    <script>
        var table = $('#myTable').DataTable({
            // processing: true,
            // serverSide: true,
            // ajax: 'data.json',
            ajax: "{{ route('admin.trainings.getSpeakerfeedback', ['crt' => $training->id]) }}",
            columns: [{
                    data: 'DT_RowIndex',
                    name: 'DT_RowIndex'
                },
                {
                    data: 'speaker_name',
                    name: 'speaker_name'
                },
                {
                    data: 'details',
                    name: 'details'
                },

            ],
            "columnDefs": [{
                "width": "10%",
                "targets": 0
            }]
        });

        $(document).ready(function() {
            table.ajax.reload(null, false);

            $('#geralfeedbackform').on('submit', function() {

                var choice = confirm('Confirm Submission?, You will not be able to edit it further');
                if (choice === true) {
                    return true;
                }
                return false;
            });

            $('#speakerfeedbackform').on('submit', function() {

                var choice = confirm('Confirm Submission?, You will not be able to edit it further');
                if (choice === true) {
                    return true;
                }
                return false;
            });

              $('#speaker_final_submit').on('click', function() {

                var choice = confirm('Confirm Final Submission?, You will not be able to edit it further');
                if (choice === true) {
                    var urls="{{route('admin.trainings.userSpeakerFinalfeedback',['crt'=>$training->id])}}";
                    $.ajax({
                            url:urls,
                            type:'GET',
                            cache: false,
                            processData: false,
                            contentType: false,
                            success: function(data) {
                                $('#final_button').hide();
                                $('#final_button_note').hide();
                                location.reload();
                            }
                           
                    });
                }
                return false;
            });

        });
        $(document).ready(function () {
            $('#myTab a[href="#{{ old('tab') }}"]').tab('show')
        });
     
    </script>

@if(empty($givenfeedback))
<script>
$('#speakerfeedback').hide()
</script>
@else
<script>
    $('#speakerfeedback').show()
    </script>
@endif
@endpush
