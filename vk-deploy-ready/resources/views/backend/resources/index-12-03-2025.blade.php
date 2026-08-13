@extends('backend.layouts.app')

@section('title', __('labels.backend.resourcelist.title').' | '.app_name())

@section('content')

<div class="card">
    <div class="card-header">
        <h3 class="page-title ">@lang('labels.backend.resourcelist.title')</h3>
    </div>
    <?php
    $officeLocation = 1;
    if (isset($logged_in_user->id)) {
        $user = DB::table('user_details')->where('user_id', $logged_in_user->id)->select('office_id')->get();
        if (count($user) > 0) {
            $location = DB::table('locations')->where('id', $user[0]->office_id)->select('parent_office_id')->get();
            $officeLocation = $location[0]->parent_office_id;
        }
    }
    ?>
    <div class="card-body">
        <div class="row">
            <div class="col-12">
                <div class="table-responsive">
                    <?php
                    $repcount = DB::table('user_details')->where('reportingmanager_id', $logged_in_user->id)->count();
                    ?>
                    <table id="myTable"
                    class="table table-bordered table-striped ">
                    <thead>
                        <tr>
                            <th>@lang('labels.general.sr_no')</th>
                            <th>@lang('labels.backend.resourcelist.fields.resourcetrack')</th>
                            <th>@lang('labels.backend.resourcelist.fields.resourcecat')</th>
                            <th>@lang('labels.backend.resourcelist.fields.resourcetitle')</th>
                            <th>@lang('labels.backend.resourcelist.fields.suggestedby')</th>
                            <th>@lang('labels.backend.resourcelist.fields.resourcetype') * </th>
                        </tr>
                    </thead>

                    <tbody>

                    </tbody>

                </table>
                <p>* Click on resource type for viewing resource.</p>
            </div>
        </div>
    </div>
</div>
</div>

@endsection



@push('after-scripts')
<script>

    $(document).ready(function () {
        var route = '{{route('admin.resources.get_data')}}';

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
                    columns: [ 1, 2, 3, 4, 5 ]

                }
            },
            {
                extend: 'pdf',
                exportOptions: {
                    columns: [ 1, 2, 3, 4, 5 ]
                }
            },
            'colvis'
            ],
            ajax: route,
            columns: [
            {data: "DT_RowIndex", name: 'DT_RowIndex'},
            {data: "track", name: 'track'}, 
            {data: "category", name: 'category'}, 
            {data: "resource_title", name: 'resource_title'}, 
            {data: "first_name", name: 'first_name'},     
            {data: "resourcetype", name: 'resourcetype'},
            
            ],
            @if(request('show_deleted') != 1)
            columnDefs: [
            {"width": "5%", "targets": 0},
            {"className": "text-center", "targets": [0]}
            ],
            @endif

            createdRow: function (row, data, dataIndex) {
                $(row).attr('data-entry-id', data.id);
            },
            language:{
                url : "//cdn.datatables.net/plug-ins/9dcbecd42ad/i18n/{{$locale_full_name}}.json",
                buttons :{
                    colvis : '{{trans("datatable.colvis")}}',
                    pdf : '{{trans("datatable.pdf")}}',
                    csv : '{{trans("datatable.csv")}}',
                }
            }
        });
        @if(auth()->user()->isAdmin() || auth()->user()->is_admin == 1)
        $('.actions').html('<a href="' + '{{ route('admin.teachers.mass_destroy') }}' + '" class="btn btn-xs btn-danger js-delete-selected" style="margin-top:0.755em;margin-left: 20px;">Delete selected</a>');
        @endif
    });

</script>
<script>
    function publish_unpublish(id){
            // alert(id);
            $.ajax({
                url: 'get_resources_data_publish/'+id,
                type: "GET",
                dataType: "json",
                success:function(data) {
                    window.location.href="";
                },
            });
        }        
        function unpublish_publish(id){
            // alert(id);
            $.ajax({
                url: 'get-resources-data-unpublish/'+id,
                type: "GET",
                dataType: "json",
                success:function(data) {
                    window.location.href="";
                },
            });
        }
    </script>

    @endpush

