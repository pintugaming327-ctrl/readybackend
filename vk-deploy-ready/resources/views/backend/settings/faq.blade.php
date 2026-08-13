@extends('backend.layouts.app')
@section('title', ' FAQs | '.app_name())

@section('content')
   
    <div class="card">
        <div class="card-header">
            <div class="row">
                <div class="col-sm-5">
                    <h3 class="page-title d-inline">FAQs</h3>
                </div>
            </div>
        </div>

        <div class="card-body" id="faqs">
        <iframe src="{{asset('course_list/FAQ.pdf')}}" title="FAQs" width="100%" height="600px">
        </iframe>
        </div>
    </div>

@endsection



