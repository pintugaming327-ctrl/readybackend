<br>
@if(isset($training->curriculum))
<a href="{{ route('admin.curriculum.view', ['curriculum' => $training->curriculum->id]) }}"
 target="_blank"><i class="fa fa-file-pdf-o" style="font-size:28px;color:red" aria-hidden="true"></i></a>
@endif