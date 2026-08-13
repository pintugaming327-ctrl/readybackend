@extends('backend.layouts.app')
@section('title', __('labels.backend.training_copy.title').' | '.app_name())
@push('after-styles')
<link rel="stylesheet" href="{{ asset('plugins/bootstrap-tagsinput/bootstrap-tagsinput.css') }}">
<style>
    .select2-container--default .select2-selection--single {
        height: 35px;
    }

    .select2-selection__rendered {
        line-height: 35px !important;
    }

    .select2-selection__arrow {
        height: 35px !important;
    }

    .is-invalid {
        border-color: #dc3545 !important;
    }

    .invalid-feedback {
        display: block;
        font-size: 0.875em;
        color: #dc3545;
    }

    .bootstrap-tagsinput {
        width: 100% !important;
        display: inline-block;
    }

    .bootstrap-tagsinput .tag {
        line-height: 1;
        margin-right: 2px;
        background-color: #2f353a;
        color: white;
        padding: 3px;
        border-radius: 3px;
    }
</style>
@endpush
@section('content')
{{ html()->modelForm($trainingcopy, 'PATCH', route('admin.trainingcopy.update', $trainingcopy->id))->class('form-horizontal')->acceptsFiles()->open() }}
<div class="card">
    <div class="card-header">
        <h3 class="page-title d-inline">@lang('labels.backend.training_copy.create')</h3>
        <div class="float-right">
            <a href="{{ route('admin.trainingcopy.index') }}" class="btn btn-success">@lang('labels.backend.training_copy.view')</a>
        </div>
    </div>
    <div class="card-body">
        <div class="row">
            {{-- State --}}
            <div class="col-12 col-lg-6 form-group">
                {{ html()->label(__('labels.backend.venues.fields.state'))->class('form-control-label require')->for('state') }}
                {!! Form::select('state', $state, old('state', $venue->state), [
                'class' => 'form-control select2 js-example-placeholder-single ' . ($errors->has('state') ? 'is-invalid' : ''),
                'id' => 'state',
                'required' => true
                ]) !!}
                @error('state') <span class="invalid-feedback">{{ $message }}</span> @enderror
            </div>
            {{-- City --}}
            <div class="col-12 col-lg-6 form-group">
                <label class="form-control-label require">@lang('labels.backend.venues.fields.city')</label>
                <select name="city" class="form-control select2 js-example-placeholder-single {{ $errors->has('city') ? 'is-invalid' : '' }}" required>
                    <option value="">Please Select</option>
                    @foreach ($city as $id => $c)
                    <option value="{{ $id }}" {{ old('city', $venue->city) == $id ? 'selected' : '' }}>{{ $c }}</option>
                    @endforeach
                </select>
                @error('city') <span class="invalid-feedback">{{ $message }}</span> @enderror
            </div>
            {{-- Venue --}}
            <div class="col-12 col-lg-6 form-group">
                <label class="form-control-label require">@lang('labels.backend.training_copy.fields.venue')</label>
                <select name="venue" class="form-control select2 js-example-placeholder-single {{ $errors->has('venue') ? 'is-invalid' : '' }}" required>
                    <option value="{{ $venue->id }}" selected>{{ $venue->address }}</option>
                </select>
                @error('venue') <span class="invalid-feedback">{{ $message }}</span> @enderror
            </div>
        </div>
        {{-- Training Copy Details --}}
        <div class="row training_copy">
            <div class="col-12 col-lg-6 form-group">
                {{ html()->label(__('Title'))->class('form-control-label require')->for('title') }}
                {{ html()->text('title', old('title', $trainingcopy->title))
                    ->class('form-control ' . ($errors->has('title') ? 'is-invalid' : ''))
                    ->placeholder('Director (Yashada Pune), ...')
                    ->attribute('maxlength', 500)
                    ->required() }}
                @error('title') <span class="invalid-feedback">{{ $message }}</span> @enderror
            </div>
            <div class="col-12 col-lg-6 form-group">
                {{ html()->label(__('Title in Hindi'))->class('form-control-label require')->for('title_hindi') }}
                {{ html()->text('title_hindi', old('title_hindi', $trainingcopy->title_hindi))
                    ->class('form-control ' . ($errors->has('title_hindi') ? 'is-invalid' : ''))
                    ->placeholder('निदेशक (यशादा पुणे), ...')
                    ->attribute('maxlength', 500)
                    ->required() }}
                @error('title_hindi') <span class="invalid-feedback">{{ $message }}</span> @enderror
            </div>
            {{-- Status --}}
            <div class="col-12 col-lg-6 form-group">
                <label class="control-label require">Status</label>
                <select name="status" class="form-control select2 {{ $errors->has('status') ? 'is-invalid' : '' }}">
                    <option value="0" {{ old('status', $trainingcopy->status) == 0 ? 'selected' : '' }}>Save</option>
                    <option value="1" {{ old('status', $trainingcopy->status) == 1 ? 'selected' : '' }}>Save & Publish</option>
                </select>
                @error('status') <span class="invalid-feedback">{{ $message }}</span> @enderror
            </div>
            {{-- Submit --}}
            <div class="col-12 form-group row justify-content-center">
                <div class="col-12">
                    {{ form_cancel(route('admin.trainingcopy.index'), __('buttons.general.cancel')) }}
                    &nbsp;
                    {{ form_submit(__('buttons.general.crud.update')) }}
                </div>
            </div>
        </div>
    </div>
</div>
{{ html()->form()->close() }}
@endsection
@push('after-scripts')
<script>
    $(document).ready(function() {
        function loadCities(stateID, selectedCity = '') {
            if (!stateID) return;
            const url = "{{ route('admin.venue.statecity-ajax', ['id' => ':stateId']) }}".replace(':stateId', stateID);
            $.ajax({
                url: url,
                type: "GET",
                dataType: "json",
                success: function(data) {
                    const $city = $('select[name="city"]');
                    $city.empty().append('<option value="">Please Select</option>');
                    $.each(data, function(key, value) {
                        $city.append(`<option value="${key}" ${selectedCity == key ? 'selected' : ''}>${value}</option>`);
                    });
                    $('.city').show();
                    // If a city is selected, load venues too
                    if (selectedCity) {
                        loadVenues(stateID, selectedCity, '{{ old("venue") }}');
                    }
                }
            });
        }

        function loadVenues(stateID, cityID, selectedVenue = '') {
            if (!stateID || !cityID) return;
            const url = "{{ route('admin.trainingcopy.venue',['cityid'=>':cityID','stateid'=>':stateID'])}}".replace(':cityID', cityID).replace(':stateID', stateID);
            $.ajax({
                url: url,
                type: "GET",
                dataType: "json",
                success: function(data) {
                    const $venue = $('select[name="venue"]');
                    $venue.empty().append('<option value="">Please Select</option>');
                    $.each(data, function(key, value) {
                        $venue.append(`<option value="${key}" ${selectedVenue == key ? 'selected' : ''}>${value}</option>`);
                    });
                }
            });
        }
        // On state change
        $('#state').on('change', function() {
            const stateID = $(this).val();
            $('select[name="city"]').html('<option value="">Loading...</option>');
            $('select[name="venue"]').html('<option value="">Please Select</option>');
            loadCities(stateID);
        });
        // On city change
        $('select[name="city"]').on('change', function() {
            const cityID = $(this).val();
            const stateID = $('#state').val();
            $('select[name="venue"]').html('<option value="">Loading...</option>');
            loadVenues(stateID, cityID);
        });
        // Restore previous inputs on validation fail
        @if(old('state'))
        loadCities('{{ old("state") }}', '{{ old("city") }}');
        @endif
    });
</script>
@endpush