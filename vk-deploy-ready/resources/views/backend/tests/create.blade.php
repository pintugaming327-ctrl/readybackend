@extends('backend.layouts.app')
@section('title', __('labels.backend.tests.title').' | '.app_name())

@push('after-styles')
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
		input#descriptionlength {
			border: none;
			width: auto;
			background: #fff;
			text-align: right;
		}
        .button_left{
            padding-left: 36px;
        }
    </style>
@endpush
@section('content')

    {!! Form::open(['method' => 'POST', 'route' => ['admin.tests.store']]) !!}

    <div class="card">
        <div class="card-header">
            <h3 class="page-title float-left mb-0">@lang('labels.backend.tests.create')</h3>
            <div class="float-right">
                <a href="{{ route('admin.tests.index') }}"
                   class="btn btn-success">@lang('labels.backend.tests.view')</a>
            </div>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-12 col-lg-6 form-group">

                    {!! Form::label('course_id', trans('labels.backend.tests.fields.course'), ['class' => 'control-label']) !!}
                    <select class="form-control select2" name="course_id">
                        @foreach($courses as $c)
                        @if($c->id==base64_decode($cid))
                        <option value="{{base64_encode($c->id)}}" selected> {{$c->title}}</option>
                        @else
                        <option value="{{base64_encode($c->id)}}"> {{$c->title}}</option>
                        @endif
                        @endforeach
                    </select>
                    

                </div>

                <div class="col-12 col-lg-6  form-group">
                    {!! Form::label('title',trans('labels.backend.tests.fields.title'), ['class' => 'control-label']) !!}
                    {!! Form::text('title', old('title'), ['class' => 'form-control restrict', 'placeholder' => trans('labels.backend.tests.fields.title')]) !!}

                </div>
                <div class="col-12 col-lg-6  form-group">
                    {!! Form::label('title',trans('labels.backend.tests.fields.test_score'), ['class' => 'control-label']) !!}
                    {!! Form::text('test_score', old('test_score'), ['class' => 'form-control number', 'placeholder' => trans('labels.backend.tests.fields.test_score')]) !!}

                </div>
				<div class="col-12 col-lg-6  form-group">
                    {!! Form::label('title',trans('labels.backend.tests.fields.test_attempt'), ['class' => 'control-label']) !!}
                    {!! Form::text('test_attempt', old('test_attempt'), ['class' => 'form-control number', 'placeholder' => trans('labels.backend.tests.fields.test_attempt')]) !!}

                </div>
            </div>
			<?php $description_length = config('self.assigned.course.description');?>
            <div class="row">
                <div class="col-12 form-group">
                    {!! Form::label('description',trans('labels.backend.tests.fields.description'), ['class' => 'control-label']) !!}
                    {!! Form::textarea('description', old('description'), ['class' => 'form-control restrict', 'placeholder' => trans('labels.backend.tests.fields.description'), 'onKeyDown' => 'textCounter(this,$description_length)', 'onKeyUp' => "textCounter(this,'descriptionlength' ,$description_length)"]) !!}
					<div class="text-right"> <input id="descriptionlength" value="{{ config('self.assigned.course.description') }}" disabled="disabled"> Letters Left </div>
				</div>
            </div>
            <div class="row">
                <div class="col-12 form-group">
                    {!! Form::hidden('published', 0) !!}
                    {!! Form::checkbox('published', 1, false, []) !!}
                    {!! Form::label('published', trans('labels.backend.tests.fields.published'), ['class' => 'control-label font-weight-bold']) !!}

                </div>
            </div>
        </div>

         <div class="row ">
                    <div class="col-12 form-group button_left">
    {!! Form::submit(trans('strings.backend.general.app_save'), ['class' => 'btn btn-danger']) !!}
    {!! Form::close() !!}
    </div>
     </div>
    </div>

    @stop

@push('after-scripts')
<script>
	function textCounter(field,cnt, maxlimit) {         
		var cntfield = document.getElementById(cnt)	
		 if (field.value.length > maxlimit) // if too long...trim it!
			field.value = field.value.substring(0, maxlimit);
			// otherwise, update 'characters left' counter
			else
			cntfield.value = maxlimit - field.value.length;
	}
	$(function() {//<-- wrapped here
  $('.restrict').on('input', function() {
    this.value = this.value.replace(/[^a-zA-Z\s]/g, ''); //<-- replace all other than given set of values
  });

$('.number').on('input', function() {
    this.value = this.value.replace(/[^0-9]/g, ''); //<-- replace all other than given set of values
  });

});
	</script>
@endpush