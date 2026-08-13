@extends('backend.layouts.app')
@section('title', 'Training Participation | '.app_name())
@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="page-title d-inline">State Designation Training Participation Report</h3>
    </div>

    <div class="card-body">
        <div class="row">
            <div class="col-12">

                <div class="table-responsive">

                    <table id="myTable" class="table table-bordered table-striped  dt-select newmytable">
                        <thead>
                            <tr><?php $counter=0; ?>
                                <th>State</th>
                                @foreach($design as $desig=>$dval)
                                <th colspan="3">{{$dval}}</th>
				<?php $counter= $counter+1;?>
                                @endforeach

                            </tr>
                            <tr>
                                <td></td>
                                @for($i=0;$i<$counter;$i++)
                                <td>Trainings*</td>
                                <td>Employees*</td>
                                <td>Participants*</td>
                                @endfor
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($statedisg as $stat)
                            <tr>
                                <td><?php echo $stat['state'] ?></td>
                                <?php
                                $des = $stat['designations'];
                                foreach ($des as $ran) {
                                ?>
                                    <td><?php echo $ran['rank']; ?></td>
                                    <td><?php echo $ran['totalno']; ?></td>
                                    <td><?php echo $ran['attended']; ?></td>
                                <?php }

                                ?>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
<p>
Note: <br>
Trainings*: Number of trainings conducted for given state and designation.</br>
Employees*: Total number of employees with given designation and from given state.</br>
Participants*: Total number of employees participated in any training of given designation and from given state.</br>

</p>

                </div>
            </div>
        </div>
    </div>
</div>


@endsection
@push('after-scripts')
<script>
    $(document).ready(function() {
        var APP_URL = {!!json_encode(url('/')) !!};
        var state = [];
        var state = <?php echo json_encode($state) ?>;


        $('#myTable').DataTable({
            processing: true,
            serverSide: false,
            retrieve: true,
            dom: 'lfBrtip<"actions">',
            scrollY: false,
            scrollX: true,
            scrollCollapse: true,
            // paging:         false,
            buttons: [{
                    extend: 'csv',
                    exportOptions: {
                        columns: 'visible'
                    }
                },
                {
                    extend: 'pdf',
                    extend: 'print',
                    exportOptions: {
                        columns: ':visible'
                    }
                },
                'colvis'
            ],
            fixedColumns: {
                leftColumns: 1,
            }

        });
    });
</script>
@endpush