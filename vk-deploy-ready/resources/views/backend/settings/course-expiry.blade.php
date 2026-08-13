@extends('backend.layouts.app')
@section('title', __('labels.backend.default_website_page.expiry_title').' | '.app_name())

@push('after-styles')
    <link rel="stylesheet" type="text/css" href="{{asset('plugins/bootstrap-tagsinput/bootstrap-tagsinput.css')}}">
    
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

    </style>

@endpush


@section('content')
    
    <div class="card">
        <div class="card-body">
            <div class="row">
                <div class="col-sm-5">
                    <h4 class="card-title mb-0">
                        Course Expiry Status
                    </h4>
                </div><!--col-->
            </div><!--row-->

            <hr/>
                <div class="col-12">
               	<div class="form-group row"> 
                	<div class="col-12 form-group">
						<form method="post" action="expiry-day-course" >
							<div class="col-8 form-group">
							<label>Enter Expiry Days</label>
							<input type="test" name="day" class="form-control" placeholder="Enter Expiry Days" value="{{$day}}"/>
							</div>
							<div class="col-6 form-group">
							{{csrf_field()}}
							<input type="submit" value="Submit" class="btn btn-success">
							</div>
						</form>
					</div>
				</div><!--form-group-->	
				 </div><!--col-->
           
        </div><!--card-body-->

    </div><!--card-->
    {{ html()->form()->close() }}
@endsection

