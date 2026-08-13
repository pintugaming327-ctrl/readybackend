@extends('backend.layouts.app')
@section('title', __('labels.backend.training_copy.title').' | '.app_name())
@push('after-styles')
<link rel="stylesheet" href="{{ asset('plugins/bootstrap-tagsinput/bootstrap-tagsinput.css') }}">
<style>
    .select2-container--default .select2-selection--single {
        height: 35px;
    }

    .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: 35px;
    }

    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 35px;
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

    .select2-selection.is-invalid {
        border-color: #dc3545 !important;
        box-shadow: 0 0 0 0.2rem rgba(220, 53, 69, 0.25);
    }
</style>
@endpush
@section('content')
{{ html()->form('POST', route('admin.trainingcopy.store'))->acceptsFiles()->class('form-horizontal')->open() }}
<div class="card">
    <div class="card-header">
        <h3 class="page-title d-inline">@lang('labels.backend.training_copy.create')</h3>
        <div class="float-right">
            <a href="{{ route('admin.trainingcopy.index') }}" class="btn btn-success">@lang('labels.backend.training_copy.view')</a>
        </div>
    </div>
    <div class="card-body">
        <div class="row">
            {{-- STATE --}}
            <div class="col-12 col-lg-6 form-group">
                {{ html()->label(__('labels.backend.venues.fields.state'))->class('form-control-label require')->for('state') }}
                {!! Form::select('state', $state, old('state'), [
                'class' => 'form-control select2' . ($errors->has('state') ? ' is-invalid' : ''),
                'id' => 'state', 'required'
                ]) !!}
                @error('state')
                <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>
            {{-- CITY --}}
            <div class="col-12 col-lg-6 form-group city">
                <label class="form-control-label require">@lang('labels.backend.venues.fields.city')</label>
                <select class="form-control select2" name="city" id="city" required>
                    <option value="">Please Select</option>
                </select>
                @error('city')
                <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>
            {{-- VENUE --}}
            <div class="col-12 col-lg-6 form-group venue">
                <label class="form-control-label require">@lang('labels.backend.training_copy.fields.venue')</label>
                <select class="form-control select2" name="venue" id="venue" required>
                    <option value="">Please Select</option>
                </select>
                @error('venue')
                <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>
        </div>
        <div class="row training_copy">
            {{-- TITLE --}}
            <div class="col-12 col-lg-6 form-group">
                {{ html()->label(__('Title'))->class('form-control-label require')->for('title') }}
                {{ html()->text('title', old('title'))
                    ->class('form-control restrictInput' . ($errors->has('title') ? ' is-invalid' : ''))
                    ->placeholder(__('Director (Yashada Pune), / Director (Yashada Pune), Pune District'))
                    ->attribute('maxlength', 500)
                    ->required() }}
                @error('title')
                <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>
            {{-- TITLE HINDI --}}
            <div class="col-12 col-lg-6 form-group">
                {{ html()->label(__('Title in Hindi'))->class('form-control-label require')->for('title_hindi') }}
                {{ html()->text('title_hindi', old('title_hindi'))
                    ->class('form-control' . ($errors->has('title_hindi') ? ' is-invalid' : ''))
                    ->placeholder(__('निदेशक (यशादा पुणे), / निदेशक (यशादा पुणे), पुणे जिला'))
                    ->attribute('maxlength', 500)
                    ->required() }}
                @error('title_hindi')
                <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>
            {{-- STATUS --}}
            <div class="col-12 col-lg-6 form-group">
                <label class="control-label require">Status</label>
                <select class="form-control select2" name="status">
                    <option value="0" {{ old('status') == '0' ? 'selected' : '' }}>Save</option>
                    <option value="1" {{ old('status') == '1' ? 'selected' : '' }}>Save & Publish</option>
                </select>
            </div>
            {{-- ACTION BUTTONS --}}
            <div class="col-12 form-group row justify-content-center">
                <div class="col-12">
                    {{ form_cancel(route('admin.trainingcopy.index'), __('buttons.general.cancel')) }}
                    &nbsp;
                    {{ form_submit(__('buttons.general.crud.create')) }}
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
        $('.city, .venue, .training_copy').hide();

        function loadCities(stateID, selectedCity = '') {
            if (!stateID) return;
            var url = "{{ route('admin.venue.statecity-ajax', ['id' => ':stateId']) }}".replace(':stateId', stateID);
            $.ajax({
                url: url,
                type: "GET",
                dataType: "json",
                success: function(data) {
                    let $city = $('#city');
                    $city.empty().append('<option value="">Please Select</option>');
                    $.each(data, function(key, value) {
                        $city.append('<option value="' + key + '"' + (selectedCity == key ? ' selected' : '') + '>' + value + '</option>');
                    });
                    $('.city').show();
                    if (selectedCity) {
                        loadVenues(stateID, selectedCity, '{{ old("venue") }}');
                    }
                }
            });
        }

        function loadVenues(stateID, cityID, selectedVenue = '') {
            if (!cityID || !stateID) return;
            var url = "{{ route('admin.trainingcopy.venue', ['stateid' => ':stateID', 'cityid' => ':cityID']) }}"
                .replace(':stateID', stateID)
                .replace(':cityID', cityID);
            $.ajax({
                url: url,
                type: "GET",
                dataType: "json",
                success: function(data) {
                    let $venue = $('#venue');
                    $venue.empty().append('<option value="">Please Select</option>');
                    $.each(data, function(key, value) {
                        $venue.append('<option value="' + key + '"' + (selectedVenue == key ? ' selected' : '') + '>' + value + '</option>');
                    });
                    $('.venue').show();
                    if (selectedVenue) {
                        $('.training_copy').show();
                    }
                }
            });
        }
        $('#state').on('change', function() {
            let stateID = $(this).val();
            $('#title, #title_hindi').val('');
            $('.training_copy, .venue').hide();
            loadCities(stateID);
        });
        $('#city').on('change', function() {
            let cityID = $(this).val();
            let stateID = $('#state').val();
            $('#title, #title_hindi').val('');
            $('.training_copy').hide();
            loadVenues(stateID, cityID);
        });
        $('#venue').on('change', function() {
            $('#title, #title_hindi').val('');
            $('.training_copy').show();
        });
        // Restore old values if validation failed
        @if(old('state'))
        loadCities('{{ old("state") }}', '{{ old("city") }}');
        @endif
        // Focus first invalid input
        $('.is-invalid:visible:first').focus();
    });
</script>
@endpush