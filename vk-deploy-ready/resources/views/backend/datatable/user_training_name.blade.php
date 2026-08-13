@php
$countdata=count($traininguser);
@endphp

@if( $countdata != '0')
@if(isset($type) !='')
<strong style="color: black;border-bottom: 1px solid;">{{$type}}</strong>
@endif
@endif
@foreach ($traininguser as $key => $traininguserVal)
<li style="color:{{($countdata>=2)?'blue':''}}"><strong>{{$loop->iteration}}.</strong>{{$traininguserVal->title}} ({{date('d-m-Y', strtotime($traininguserVal->start_date)) }} to {{date('d-m-Y', strtotime($traininguserVal->end_date)) }})</li>
@endforeach
