@extends('backend.layouts.app')

@section('title', __('labels.backend.officeorder.title') . ' | ' . app_name())
@push('after-styles')
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/plugins/YearPicker/yearpicker.css') }}" />

    <link rel="stylesheet" type="text/css" href="{{ asset('plugins/bootstrap-tagsinput/bootstrap-tagsinput.css') }}">
    <script src="{{ asset('assets/js/jquery.min.js') }}"></script>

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

        .search_btn {
            margin: 0px;
            padding: 28px 18px;
        }
    </style>
@endpush

@section('content')

 

    <div id="container">
        <div id="editor"></div>
        {{-- <div id="sidebar"></div> --}}
    </div>
@endsection


@push('after-scripts')
    {{-- <script src="//cdn.ckeditor.com/4.5.4/full/ckeditor.js"></script> --}}
    <script src="{{ asset('assets/plugins/ckeditor/ckeditor.js') }}"></script>
    <script src="{{ asset('plugins/bootstrap-tagsinput/bootstrap-tagsinput.js') }}"></script>
    
<script type="text/javascript">
	$(document).ready(function(){
		 $_token = "{{ csrf_token() }}";
		 $.ajax({
		 //	headers: { 'X-CSRF-Token' : $('meta[name=_token]').attr('content') },
	        url: "{{ route('admin.officeorder.editor') }}",
	        type: 'POST',
	        cache: false,
	        data: {'_token': "{{csrf_token()}}",'template_id':"{{$template_id}}",'office_orderid':"{{$office_orderid}}"},
	        datatype: 'html',
	        beforeSend: function() {
	            //something before send
	        },
	        success: function(data) {
	             console.log(data.html);
                // alert(data.html);
	            $('#editor').html(data.html);
                CKEDITOR.replace('editor');
                
	        }
	    });
    });
    </script>
@endpush
