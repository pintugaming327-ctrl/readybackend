@extends('backend.layouts.app')
@section('title', __('labels.backend.attended.title').' | '.app_name())
@section('content')
<style>
    .select2-container--default .select2-selection--multiple:before {
        content: ' ';
        display: block;
        position: absolute;
        border-color: #888 transparent transparent transparent;
        border-style: solid;
        border-width: 5px 4px 0 4px;
        height: 0;
        right: 6px;
        margin-left: -4px;
        margin-top: -2px;
        top: 50%;
        width: 0;
        cursor: pointer
    }
    .select2-container--open .select2-selection--multiple:before {
        content: ' ';
        display: block;
        position: absolute;
        border-color: transparent transparent #888 transparent;
        border-width: 0 4px 5px 4px;
        height: 0;
        right: 6px;
        margin-left: -4px;
        margin-top: -2px;
        top: 50%;
        width: 0;
        cursor: pointer
    }
   .my-table td:not(:first-child),
    .my-table th {
        text-align: center;
    }
</style>
<div class="card">
    <div class="card-header">
        <h3 class="page-title d-inline">@lang('labels.backend.domain-wise.title')</h3>
    </div>
    <div class="filterPanel f-box">
        <form action="{{route('admin.training_report.get.domain_wise_data')}}" method="POST">
            @csrf
            <div class="row">
                <div class="col-md-2 selectpicker">
                    <label>Track<span class="recontrol-label require"></span></label>
                    <select class="form-control" name="track_id[]" id="track_id" data-toggle="dropdown" multiple="multiple" title="Select Track" data-live-search="true" data-actions-box="true" required>
                        @foreach($tracks as $track)
                        <option value="{{ $track->id }}">{{$track->name}}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 selectpicker">
                    <label>Cetegory<span class="recontrol-label require"></span></label>
                    <select class="form-control" name="category_ids[]" id="category_id" data-toggle="dropdown" multiple="multiple" title="Select Category" data-live-search="true" data-actions-box="true" required>
                    </select>
                </div>
                <div class="col-md-3 selectpicker">
                    <label>Mode Of Training <span class="recontrol-label require"></span></label>
                    <select class="form-control" name="mode_of_training[]" id="mode_of_training" data-toggle="dropdown" multiple="multiple" title="Select Mode Of Training " data-live-search="true" data-actions-box="true" required>
                        @if(isset($mode_of_training) && count($mode_of_training) > 0 )
                        @foreach($mode_of_training as $mode)
                        <option value="{{$mode->id}}">{{$mode->name}}</option>
                        @endforeach
                        @endif
                    </select>
                </div>
                <div class="col-md-2 mt-4">
                    <input type="submit" name="b1" id="b1" value="Search" class="btn btn-success">
                </div>
            </div>
        </form>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-12">
                <div class="text-right mb-2">
                    @if(isset($selectedCategoryIds) && count($selectedCategoryIds) > 0)
                    <form action="{{ route('admin.training.report.downloadExcelDomainWiseReport') }}" method="POST" class="d-inline-block mr-2">
                        @csrf
                        @if(isset($selectedModeTraining) && count($selectedModeTraining) > 0 )
                        @foreach($selectedModeTraining as $modeTrainingId)
                         <input type="hidden" name="mode_of_training[]" value="{{ $modeTrainingId }}">
                        @endforeach
                        @endif
                        @foreach($selectedCategoryIds as $categoryId)
                        <input type="hidden" name="category_ids[]" value="{{ $categoryId }}">
                        @endforeach
                        <button type="submit" class="btn btn-success">Download Excel</button>
                    </form>
                    <form action="{{ route('admin.training.report.downloadPdfDomainWiseReport') }}" method="POST" class="d-inline-block mr-4">
                        @csrf
                        @foreach($selectedCategoryIds as $categoryId)
                        <input type="hidden" name="category_ids[]" value="{{ $categoryId }}">
                        @endforeach
                         @if(isset($selectedModeTraining) && count($selectedModeTraining) > 0 )
                        @foreach($selectedModeTraining as $modeTrainingId)
                         <input type="hidden" name="mode_of_training[]" value="{{ $modeTrainingId }}">
                        @endforeach
                        @endif
                        <button type="submit" class="btn btn-success">Download Pdf</button>
                    </form>
                    @endif
                </div>
                @if(isset($financialYears) && count($financialYears) > 0)
                <table class="table table-bordered table-striped my-table">
                    <thead>
                        <tr>
                            <th>Domain Name</th>
                            @foreach ($financialYears as $year)
                            <th>{{ $year }}<br>(T / P)</th>
                            @endforeach
                            <th>Total Trainings</th>
                            <th>Total Participants</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($pivotData as $domainRow)
                        <tr>
                            <td>{{ $domainRow['domain'] }}</td>
                            @foreach ($financialYears as $year)
                            @php
                            $y = $domainRow['years'][$year] ?? ['trainings' => 0, 'participants' => 0];
                            @endphp
                            <td class="text-center">{{ $y['trainings'] }} / {{ $y['participants'] }}</td>
                            @endforeach
                            <td class="text-center">{{ $domainRow['total_trainings'] }}</td>
                            <td class="text-center">{{ $domainRow['total_participants'] }}</td>
                        </tr>
                        @endforeach
                        <!-- Grand Total Row -->
                        <tr class="font-weight-bold table-secondary">
                            <td class="text-center"><strong>Total</strong></td>
                            @foreach ($financialYears as $year)
                            <td class="text-center">
                                {{ $totalsPerYear[$year]['trainings'] ?? 0 }}
                                /
                                {{ $totalsPerYear[$year]['participants'] ?? 0 }}
                            </td>
                            @endforeach
                            <td class="text-center">{{ $grandTotalTrainings }}</td>
                            <td class="text-center">{{ $grandTotalParticipants }}</td>
                        </tr>
                    </tbody>
                </table>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
@push('after-scripts')
<script>
    $(document).ready(function() {
        $("#track_id").selectpicker("refresh");
        $("#category_id").selectpicker("refresh");
        $('#mode_of_training').selectpicker('refresh');
        $('#category_id, #track_id').on('change', function() {
            $('#mode_of_training').val([]); // Deselect all options
            $('#mode_of_training').selectpicker('refresh'); // Refresh the selectpicker
        });
    });
    // $(document).ready(function() {
    //     $("button").click(function() {
    //         $("p").slideToggle();
    //     });
    // });
    $('#track_id').on('change', function() {
        var track_id = $(this).val();
        var year_id = $("#training_year").val();
        $('select[name="category_id"]').empty();
        $('select[name="mode_of_training"]').empty();
        if (track_id) {
            $.ajax({
                url: "{{route('admin.getCategory')}}",
                type: "GET",
                data: {
                    'track_id': track_id
                },
                success: function(data) {
                    $('select[name="category_id"]').empty();
                    $('select[name="mode_of_training"]').empty();
                    var $domainSelect = $('#category_id');
                    $domainSelect.empty();
                    //$("<option value='0' data='List of Category'>All</option>").appendTo('select[name="category_id"]');
                    $.each(data, function(k, v) {
                        $domainSelect.append('<option value="' + v.id + '" data="' + v.name + '">' + v.name + '</option>');
                    });
                    $domainSelect.selectpicker('refresh');
                    $('#mode_of_training').selectpicker('refresh');
                }
            });
        }
    });
</script>
@endpush