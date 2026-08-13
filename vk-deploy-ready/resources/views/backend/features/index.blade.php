@extends('backend.layouts.app')
@section('title', __('labels.backend.features.title').' | '.app_name())
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
@push('after-styles')
@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="page-title d-inline">@lang('labels.backend.features.edit')</h3>
    </div>
</div> 
<div class="row">
@foreach($features as $feature)
    <div class="col-md-6 col-lg-4">
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-body">

                <!-- Header -->
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="mb-0 text-capitalize">
                        {{ str_replace('_',' ', $feature->key) }}
                    </h5>

                    @if($feature->enabled && (!$feature->expiry || now()->lte($feature->expiry)))
                        <span class="badge badge-success">Active</span>
                    @else
                        <span class="badge badge-danger">Expired</span>
                    @endif
                </div>

                <!-- Form -->
                <form method="POST" action="{{ route('admin.features.update', $feature) }}">
                    @csrf
                    @method('PUT')

                    <!-- Enable Toggle -->
                    <div class="form-group d-flex justify-content-between align-items-center">
                        <label class="mb-0 font-weight-bold">Enable Feature</label>
                        <div class="custom-control custom-switch">
                            <input type="checkbox"
                                   class="custom-control-input"
                                   id="feature_{{ $feature->id }}"
                                   name="enabled"
                                   {{ $feature->enabled ? 'checked' : '' }}>
                            <label class="custom-control-label" for="feature_{{ $feature->id }}"></label>
                        </div>
                    </div>

                    <!-- Expiry -->
                    <div class="form-group">
                        <label class="font-weight-bold">Expiry Date & Time</label>
                        <input type="datetime-local"
                               class="form-control"
                               name="expiry"
                               value="{{ optional($feature->expiry)->format('Y-m-d\TH:i') }}">
                    </div>

                    <!-- Save -->
                    <button type="submit" class="btn btn-success btn-block">
                        <i class="fas fa-save"></i> Update Feature
                    </button>
                </form>

            </div>
        </div>
    </div>
@endforeach
</div>


@endsection

@push('after-scripts')