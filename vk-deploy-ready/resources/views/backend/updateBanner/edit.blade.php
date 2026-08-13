@extends('backend.layouts.app')
@section('title', __('labels.backend.mandatoryCourseExpireDate.title').' | '.app_name())
<meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
@push('after-styles')
<link rel="stylesheet" type="text/css" href="{{asset('plugins/bootstrap-tagsinput/bootstrap-tagsinput.css')}}">
<style>


</style>
<link rel="stylesheet" type="text/css" href="{{ asset('plugins/jqueryui-datetimepicker/jquery.datetimepicker.css') }}">
@endpush

@section('content')

<div class="card">
    <div class="card-header">
        <h3 class="page-title d-inline">Update Banner</h3>
    </div>
    <div class="card-body">
        @if(!empty($banners))
            <div class="row">
                @foreach($banners as $key => $val)
                    <div class="col-lg-3 text-center mb-3">
                        <label>Banner {{ $key + 1 }}</label>

                        <!-- Clickable Image -->
                        <img src="{{ asset('assets/newimg/images/bg/'.$val['banner']) }}" style="width:100%; height:200px; cursor:pointer; border:2px dashed #ccc;" onclick="openBannerModal({{ $val['id'] }}, '{{ asset('assets/newimg/images/bg/'.$val['banner']) }}', '{{ $val['start_date'] }}', '{{ $val['end_date'] }}','{{ $val['img_url'] }}')">
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-center text-muted">No banners available</p>
        @endif
    </div>

</div>


<div class="modal fade" id="bannerModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
       <form method="POST"
            id="bannerUpdateForm"
            enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <input type="hidden" name="banner_id" id="banner_id">

            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Update Banner</h5>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>

                <div class="modal-body">
                    <div class="row">
                        <!-- Image Preview -->
                        <div class="col-md-6 text-center">
                            <img id="modalPreview"
                                 src=""
                                 class="img-fluid mb-2"
                                 style="border:2px dashed #ccc; cursor:pointer;"
                                 onclick="$('#modalImage').click();">

                            <input type="file"
                                   name="banner"
                                   id="modalImage"
                                   class="d-none"
                                   accept="image/*"
                                   onchange="previewModalImage(this)">
                            <small class="text-muted">Click image to change</small>
                        </div>

                        <!-- Dates -->
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label>Start Date</label>
                                <input type="date" name="start_date" id="start_date" class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <label>End Date</label>
                                <input type="date" name="end_date" id="end_date" class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <label>URL</label>
                                <input type="text" name="img_url" id="img_url" class="form-control" placeholder="https://vidyakosh.nic.in/">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Update Banner</button>
                </div>
            </div>
        </form>
    </div>
</div>



@endsection

@push('after-scripts')
<script src="{{ asset('plugins/jqueryui-datetimepicker/jquery.datetimepicker.full.min.js') }}"></script>
<script>
    $(".expireDate").datetimepicker({
        autoclose: true,
        format: "Y-m-d H:i",
        timepicker: true,
        timePickerSeconds: true,
        timePickerIncrement: 30
    });

   
    function previewModalImage(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = e => $('#modalPreview').attr('src', e.target.result);
            reader.readAsDataURL(input.files[0]);
        }
    }

    function openBannerModal(id, image, startDate, endDate, url) {
       
        $('#bannerUpdateForm').attr('action','{{ route("admin.updateBanner.update", ":id") }}'.replace(':id', id));
        $('#modalPreview').attr('src', image);
        $('#start_date').val(startDate);
        $('#end_date').val(endDate);
        $('#img_url').val(url);
        $('#bannerModal').modal('show');
    }


           


</script>
@endpush
