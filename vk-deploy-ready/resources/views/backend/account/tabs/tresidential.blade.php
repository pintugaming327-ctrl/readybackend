<?php
use Carbon\Carbon;
?>
<div class="table-responsive">
    <table class="table table-striped table-hover table-bordered">

        <?php $id = Auth::user()->id;
        $trainings = DB::table('attendances')
        ->join('crttrainings', 'attendances.training_id', '=', 'crttrainings.id')
        ->join('attendances_history', 'attendances.id', '=', 'attendances_history.attendance_id')
        ->where('attendances_history.user_id', $id)
        ->where('attendances_history.present', 1)
        ->orderBy('attendances.attendence_date', 'desc')
        ->select(
            'crttrainings.title',
            DB::raw("DATE_FORMAT(attendances.attendence_date, '%d-%m-%Y') as attendance_date")
            )
        ->get()
        ->groupBy('title');
        ?>
        <thead>
            <tr>
                <th>S.NO</th><th>Trainings</th><th>Attended On</th>
            </tr>
        </thead>
        <tbody>
            @forelse($trainings as $title => $records)
               <tr>
                <td>{{$loop->iteration}}</td><td>{{$title}}</td>
                <td>
                    @php
                    $dates = $records->pluck('attendance_date')->sort();
                    $from = $dates->first();
                    $to = $dates->last();
                    @endphp
                    <span>{{ $from }} to {{ $to }}</span>
                </td>
            </tr>
            @empty
            <tr>
                <td>1</td><td>None</td><td>-</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
