@extends('backend.layouts.app')
@section('title', __('labels.backend.tests.title').' | '.app_name())

@section('content')

    <div class="card">
        <div class="card-header">
            <h3 class="page-title float-left mb-0">@lang('labels.backend.tests.title')</h3>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-12">
                    <table class="table table-bordered table-striped">
                        <tr>
                            <th>@lang('labels.backend.tests.fields.course')</th>
                            <td>{{ ($test->course) ? $test->course->title : 'N/A' }}</td>
                        </tr>

                        <tr>
                            <th>@lang('labels.backend.tests.fields.title')</th>
                            <td>{{ $test->title }}</td>
                        </tr>
                        <tr>
                            <th>@lang('labels.backend.tests.fields.description')</th>
                            <td>{!! $test->description !!}</td>
                        </tr>
                        <tr>
                            <th>@lang('labels.backend.tests.fields.questions')</th>
                            <td>
                                <ul class="pl-3 mb-0 " style="list-style: none;">
                                    <?php $i=1; ?>
                                @foreach ($test->questions as $singleQuestions)
                                    <li class="label label-info label-many"><b>{{$i}}.</b> {{ $singleQuestions->question }}</li>
                                    <ol>
                                        <?php
                                        $option = DB::table('questions_options')->where('question_id',$singleQuestions->id)->get();
                                        ?>
                                        @foreach ($option as $option_texts)

                                            <li class="label label-info label-many">{{ $option_texts->option_text }} @if($option_texts->correct == "1") <span style="color:green"><b>Correct </b></span>@endif</li>
                                        @endforeach
                                    </ol>
                                    <?php $i++; ?>
                                @endforeach
                                </ul>
                            </td>
                        </tr>
                        <tr>
                            <th>@lang('labels.backend.tests.fields.published')</th>
                            <td>{{ Form::checkbox("published", 1, $test->published == 1 ? true : false, ["disabled"]) }}</td>
                        </tr>
                    </table>
                </div>
            </div>

            <a href="{{ route('admin.tests.index') }}" class="btn btn-default border">@lang('strings.backend.general.app_back_to_list')</a>
        </div>
    </div>
@stop