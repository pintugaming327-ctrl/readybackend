@extends('backend.layouts.app')
@section('title', __('labels.backend.officerstrained.title') . ' | ' . app_name())
@section('content')
    

    <div class="card">
        <div class="card-header">
            <h3 class="page-title d-inline">Trainings conducted Financial Year wise</h3>
        </div>
        <div class="card-body">

            <div class="row" style="margin-left: 1px;">
                <div class="col-md-12">
                    <div class="row">
                        <div class="col-md-0">
                            <label class="recontrol-label require"><b>Track</b></label>
                        </div>
                        <div class="col-md-2">
                            <select class="form-control selectpicker" name="track" id="track" multiple="multiple"
                                title="Select Track" data-live-search="true" data-actions-box="true">
                                @foreach ($track as $y)
                                    <option value="{{ $y->id }}">{{ $y->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-0">
                            <label class="recontrol-label require"><b>Mode of Training</b></label>
                        </div>
                        <div class="col-md-2">
                            <select class="form-control selectpicker" name="mode_of_training" id="mode_of_training" multiple="multiple"
                                title="Select Mode of Training" data-live-search="true" data-actions-box="true">
                                @foreach ($modetraining as $m)
                                    <option value="{{ $m->id }}">{{ $m->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-0">
                            <label class="recontrol-label require"><b>Cetegory</b></label>
                        </div>
                        <div class="col-md-4">
                      <select class="form-control selectpicker" name="category_id" id="category_id" title="Select Category" multiple="multiple" data-live-search="true" data-actions-box="true">
                        </select>
                            
                        </div>
                        <div class="col-md-2">

                            <input type="button" name="search_btn" id="trainingfilter" value="Search"
                                class="btn btn-success">
                        </div>
                    </div>

                </div>

            </div> <br />

            <div class="row">
                <div class="col-12">
                    <div class="table-responsive">
                        <table id="myTable" class="table table-bordered table-striped dt-select">
                            <thead>
                                <tr>
                                    <th>@lang('labels.general.sr_no')</th>
                                    <th>Year </th>
                                    <th>Total Training</th>
                                    <th>Officers Trained</th>
                                </tr>
                            </thead>
                            <tbody>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>


@endsection

@push('after-scripts')
    <script>
        $(document).ready(function() {

            $(document).on("click", '#trainingfilter', function() {
                var route = '{{ route('admin.officerstrained.get_officerstrained_data') }}';
                var track_id = $('#track').val();
                var category_id = $('#category_id').val();
                var mode_of_training = $('#mode_of_training').val();

                if (!track_id || track_id.length === 0) {
                    alert("Please Select Track to Search Data!");
                    return false;
                }

                if (!category_id || category_id.length === 0) {
                    alert("Please Select Category to Search Data!");
                    return false;
                }

                // Destroy previous table before re-initialization
                if ($.fn.DataTable.isDataTable('#myTable')) {
                    $('#myTable').DataTable().clear().destroy();
                }

                $('#myTable').DataTable({
                    processing: true,
                    serverSide: false,
                    iDisplayLength: 50,
                    lengthMenu: [
                        [50, 100, 500, -1],
                        [50, 100, 500, "All"]
                    ],
                    retrieve: true,
                    dom: 'lfBrtip<"actions">',
                    buttons: [{
                            extend: 'csv',
                            title: 'Trainings conducted Financial Year wise',
                            filename: 'Trainings_conducted_Financial_Year_wise_' + new Date()
                                .toISOString().slice(0, 10),
                            exportOptions: {
                                columns: [0, 1, 2,3]

                            }
                        },
                        {
                            extend: 'pdf',
                            title: 'Trainings conducted Financial Year wise',
                            filename: 'Trainings_conducted_Financial_Year_wise' + new Date()
                                .toISOString().slice(0, 10),
                            orientation: 'landscape',
                            exportOptions: {
                                columns: [0, 1, 2,3]
                            }
                        },
                        'colvis'
                    ],
                    ajax: {
                        url: route,
                        type: "POST",
                        data: {
                            'track_id': track_id,
                            'category_id': category_id,
                            'mode_of_training': mode_of_training,
                            '_token': "{{ csrf_token() }}"
                        },
                    },
                    columns: [{
                            data: "DT_RowIndex",
                            name: 'DT_RowIndex'
                        },
                        {
                            data: "financial_year",
                            name: 'financial_year'
                        },
                        {
                            data: "total_training",
                            name: 'total_training'
                        },
                        {
                            data: "officers_trained",
                            name: 'officers_trained'
                        },
                    ],

                    createdRow: function(row, data, dataIndex) {
                        $(row).attr('data-entry-id', data.id);
                    }
                });


            });
        });


        $('select[name="track"]').on('change', function() {
            var track_id = $('#track').val();
            $('select[name="category_id"]').empty();
            if (track_id != '') {
                $.ajax({
                    url: '{{ route('admin.officerstrained.all-conducted-category') }}',
                    type: "GET",
                    data: {
                        'track_id': track_id
                    },
                    success: function(data) {
                        $('select[name="category_id"]').empty();
                        var $domainSelect = $('#category_id');
                        $domainSelect.empty();
                        $.each(data, function(k, v) {
                            $domainSelect.append('select[name="category_id"]').append(
                                '<option value="' + v.id + '" data="' + v.name + '">' + v
                                .name + '</option>');
                        });
                        $domainSelect.selectpicker('refresh');
                    }
                });
            }
        });
    </script>
@endpush
