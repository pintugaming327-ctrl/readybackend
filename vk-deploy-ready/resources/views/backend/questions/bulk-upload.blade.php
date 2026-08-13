@inject('request', 'Illuminate\Http\Request')
@extends('backend.layouts.app')
@section('title', __('labels.backend.questions.title').' | '.app_name())

@section('content')

    <div class="card">
		
		
        <div class="card-header">
		@if(session('success'))
			<div class="alert alert-success">
				{{ session('success') }}
			</div>
		@endif
		@if(session('error'))
			<div class="alert alert-danger">
				{{ session('error') }}
			</div>
		@endif
            <h3 class="page-title float-left mb-0">Bulk Upload</h3>
            {{-- @can('question_create') --}}
                <div class="float-right">
                    <a href="{{ asset('bulk_upload/question sample file.csv') }}"
                       class="btn btn-success" download>Download Sample File</a>

                </div>
			{{-- @endcan --}}
        </div>
        <div class="card-body table-responsive">
            	{!! Form::open(['method' => 'POST', 'route' => ['admin.questions.bulk-upload-file'], 'files' => true,]) !!}
				
					<div class="row">
						<div class="col-12 form-group">
							{!! Form::label('file', trans('Questions'), ['class' => 'control-label']) !!}
							{!! Form::file('file', ['class' => 'form-control my_file_field', 'style' => 'margin-top: 4px;']) !!}
							<p class="help-block"></p>
							@if($errors->has('file'))
								<p class="help-block">
									{{ $errors->first('file') }}
								</p>
							@endif
							<p style="color:green"><strong>Upload : </strong>Upload .csv file in file input</p>
						</div>
					</div>
					<div class="row">
						<div class="col-12 form-group">
							{!! Form::label('tests', trans('labels.backend.questions.fields.tests'), ['class' => 'control-label']) !!}
							{!! Form::select('tests[]', $tests, old('tests'), ['class' => 'form-control select2', 'multiple' => 'multiple', 'required' => 'required']) !!}
							<p class="help-block"></p>
							@if($errors->has('tests'))
								<p class="help-block">
									{{ $errors->first('tests') }}
								</p>
							@endif
						</div>
					</div>
					<div class="col-12 text-center">
						{!! Form::submit(trans('Upload'), ['class' => 'btn btn-danger mb-4 form-group']) !!}
					</div>
				 {!! Form::close() !!}
            </div>
            
        </div>
    
@stop
@push('after-scripts')
<script>
$('.my_file_field').change(
                function () {
                    var fileExtension = ['csv'];
                    if ($.inArray($(this).val().split('.').pop().toLowerCase(), fileExtension) == -1) {
                        alert("Only '.csv' formats are allowed.");
						$(".my_file_field").val('');
                        return false; 
					}
						
});
</script>
@endpush