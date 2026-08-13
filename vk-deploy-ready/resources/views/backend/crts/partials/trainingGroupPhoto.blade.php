@php
$dateOfNomination = \Carbon\Carbon::parse($training->end_date);
@endphp
@if($dateOfNomination->isPast())
@if(!empty($groupphoto))
<a href="{{ route('admin.traininggroupphoto.document', ['groupphoto' => $groupphoto]) }}" class="btn btn-warning" target="_blank">View Training Group Photo</a>
@else

<a href="#" data-trainid="{{ $training->id }}" class="btn btn-primary group_photo_upload" data-toggle="modal" data-target="#group_photo_upload">Upload Training Group Photo
</a>
@endif
@endif