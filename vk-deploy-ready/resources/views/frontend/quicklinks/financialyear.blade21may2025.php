@extends('frontend.layouts.app'.config('theme_layout'))
@section('title', 'Training/Event Calendar | '. app_name() )
@section('content')
<link rel="stylesheet" href="{{asset('css/select2.min.css')}}">
<link rel="stylesheet" href="{{asset('assets/eventcalender/css/eventcalender.css')}}">

<link rel='stylesheet' href='https://cdn.jsdelivr.net/npm/fullcalendar@3.10.5/dist/fullcalendar.min.css'>
<link rel='stylesheet' href='https://code.jquery.com/ui/1.12.1/themes/cupertino/jquery-ui.css'>

<section class="container-fluid pb-0 pt-5 contactpage">
    <div class="container">
    <div class="row">
        <div class="col-lg-12">
            <div id='calendarFull'></div>
        </div>
        <!-- <div class="col-lg-12">
            <button class="btn btn-warning btn-sm csv-btn" id="exportCSV">Export CSV</button>
        </div> -->
    </div>

    </div>

    <div class="modal fade" id="event-modal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
        aria-hidden="true">
        <div class="modal-dialog mod2 modal-xl" role="document">
            <div class="modal-content">
                <div class="modal-header mod2">
                    <h5 class="modal-title" id="traningViewLabel">Trainings/Events Details</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                            aria-hidden="true">&times;</span> </button>
                </div>
                <div class="modal-body" style="overflow-y: auto; max-height: calc(100vh - 120px);">
                    <table class="table table-bordered table-sm">
                        <thead>
                            <tr>
                                <th>Sr.No</th>
                                <th>Trainings/Events</th>
                                <th>Start/End Date</th>
                                <th>Type</th>
                                <th>Venue</th>
                                <th>Target Group</th>
                                <th>Training for</th>
                                <th>Mode of Training</th>
                                <th>Last Date of Nomination</th>
                                @if(auth()->check())
                                <th>Curriculum</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody id="tabledata"> </tbody>
                    </table>
                </div>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
    </div>
    <!-- /.modal -->

</section>

@include('frontend.layouts.partials.footer')
<script src="https://cdnjs.cloudflare.com/ajax/libs/PapaParse/5.4.1/papaparse.min.js"></script>
<script src="{{asset('js/select2.full.min.js')}}" type="text/javascript"></script>

<script>
$('.select2').select2({
    selectOnClose: true
});
</script>
<!-- partial -->
<script src='https://cdn.jsdelivr.net/npm/moment@2/min/moment.min.js'></script>
<script src='https://cdn.jsdelivr.net/npm/jquery@3/dist/jquery.min.js'></script>
<script src='https://cdn.jsdelivr.net/npm/fullcalendar@3.10.5/dist/fullcalendar.min.js'></script>

<script src="{{asset('assets/eventcalender/js/eventcalender.js')}}"></script>



@endsection