@inject('request', 'Illuminate\Http\Request')
@extends('backend.layouts.app')
@section('title', __('labels.backend.faqs.title').' | '.app_name())

@section('content')

    <div class="card">
        <div class="card-header">
            <h3 class="page-title float-left mb-0">@lang('labels.backend.faqs.title')</h3>
                <div class="float-right">
                    <a href="{{ route('admin.faqs.create') }}"
                       class="btn btn-success">@lang('strings.backend.general.app_add_new')</a>

                </div>
        </div>
        <div class="card-body table-responsive">

            <table id="myTable"
                   class="table table-bordered table-striped">
                <thead>
                <tr>
                    
                        <th>@lang('labels.general.sr_no')</th>
                        <th>@lang('labels.backend.faqs.fields.category')</th>
                    <th>@lang('labels.backend.faqs.fields.question')</th>
                    <th>@lang('labels.backend.faqs.fields.answer')</th>
                    <th>@lang('labels.backend.faqs.fields.status')</th>
                    
                        <th>@lang('strings.backend.general.actions')</th>
                    
                </tr>
                </thead>

                <tbody>

                </tbody>
            </table>
        </div>
    </div>
@stop

@push('after-scripts')
    <script>

        $(document).ready(function () {
            var route = '{{route('admin.faqs.get_data')}}';

            $('#myTable').DataTable({
                processing: true,
                serverSide: true,
                iDisplayLength: 10,
                retrieve: true,
                dom: 'lfBrtip<"actions">',
                buttons: [
                    {
                        extend: 'csv',
                        exportOptions: {
                            columns: [ 1, 2, 3, 4]
                        }
                    },
                    {
                        extend: 'pdf',
                        exportOptions: {
                            columns: [ 1, 2, 3, 4]
                        }
                    },
                    'colvis'
                ],
                ajax: route,
                columns: [
                       
                    {data: "DT_RowIndex", name: 'DT_RowIndex'},
                    {data: "category", name: 'category'},
                    {data: "question", name: 'question'},
                    {data: "answer", name: 'answer'},
                    {data: "status", name: 'status'},
                    {data: "actions", name: "actions"}
                ],
                @if(request('show_deleted') != 1)
                columnDefs: [
                    {"width": "5%", "targets": 0},
                    {"className": "text-center", "targets": [0]}
                ],
                @endif

                createdRow: function (row, data, dataIndex) {
                    $(row).attr('data-entry-id', data.id);
                }
            });
           

        });

    </script>
@endpush