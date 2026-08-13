<?php
use Carbon\Carbon;
?>
<div class="table-responsive">
    <table class="table table-striped table-hover table-bordered">
        
        <?php $id = Auth::user()->id;
        $achievements = DB::table('courses')
        ->join('certificates', 'courses.id', '=', 'certificates.course_id')
        ->where('certificates.user_id', $id)
        ->orderBy('certificates.created_at', 'desc')
        ->select(
            'courses.title',
            'certificates.id as certificate_id',
            DB::raw("DATE_FORMAT(certificates.created_at, '%d-%m-%Y') as created_at")
            )
        ->paginate(10);
        ?>
        
        <thead>
            <tr>
                <th>S.NO</th><th>Certificates</th><th>Received On</th>
            </tr>
        </thead>
        <tbody>
            @forelse($achievements as $achievement)
            <tr>
                <td>{{($achievements->currentPage()-1)*$achievements->perPage()+$loop->iteration}}</td>
                <td>{{$achievement->title}}</td>
                <td>{{$achievement->created_at}} &nbsp;
                    <a href="{{route('admin.certificates.view',['certificate_id'=>base64_encode($achievement->certificate_id)])}}" class="fa fa-eye" target="_blank">
                    </a>
                </td>
            </tr>
            @empty
            <tr>
                <td>1</td><td>None</td><td>-</td>
            </tr>
            @endforelse
        </tbody>
        {{ $achievements->links() }}
        <p style="color:black !important;">Showing {{$achievements->firstItem()}} to {{$achievements->lastItem()}} out of {{$achievements->total()}}</p>
    </table>
</div>