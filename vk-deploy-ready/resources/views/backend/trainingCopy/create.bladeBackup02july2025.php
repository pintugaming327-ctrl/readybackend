@extends('backend.layouts.app')
@section('title', __('labels.backend.training_copy.title').' | '.app_name())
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

    .select2-container {
        display: flow;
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
            <div class="col-12 col-lg-6 form-group">
                {{ html()->label(__('labels.backend.venues.fields.state'))->class('form-control-label require')->for('state') }}
                {!! Form::select('state', $state, old('state'), ['class' => 'form-control select2 js-example-placeholder-single','id'=>'state', 'multiple' => false, 'required']) !!}
                
            </div>

            <div class="col-12 col-lg-6 form-group city">

                <label class="form-control-label require">@lang('labels.backend.venues.fields.city')</label>
                <select class="form-control select2 js-example-placeholder-single " name="city" required>
                    <option value="">Please Select</option>
                </select>
            </div>
       

        <div class="col-12 col-lg-6 form-group venue">

            <label class="form-control-label require">@lang('labels.backend.training_copy.fields.venue')</label>
            <select class="form-control select2 js-example-placeholder-single " name="venue" required>
                <option value="">Please Select</option>
            </select>
        </div>
        <!--form-group-->
       
        </div>
        <div class="row training_copy">
            <div class="col-12 col-lg-6 form-group">
                {{ html()->label(__('Title'))->class('form-control-label require ')->for('Title') }}
                {{ html()->text('title')
                        ->class('form-control restrictInput')
                        ->placeholder(__('Director (Yashada Pune), / Director (Yashada Pune), Pune District'))
                        ->attribute('maxlength', 500)
                        ->required()
                        ->autofocus() }}


            </div>

            <div class="col-12 col-lg-6 form-group">
                {{ html()->label(__('Title in Hindi'))->class('form-control-label require ')->for('Title in Hindi') }}
                {{ html()->text('title_hindi')
                        ->class('form-control ')
                        ->placeholder(__('निदेशक (यशादा पुणे), / निदेशक (यशादा पुणे), पुणे जिला'))
                        ->attribute('maxlength', 500)
                        ->required()
                        ->autofocus() }}

            </div>

            <div class="col-12 col-lg-6 form-group">
                <label class="control-label require">Status</label>
                <select class="form-control select2" name="status">
                    <option value="0" selected>Save</option>
                    <option value="1">Save & Publish</option>
                </select>
            </div>
            <div class="col-12 form-group row justify-content-center">
                <div class="col-12">
                    {{ form_cancel(route('admin.trainingcopy.index'), __('buttons.general.cancel')) }}
                    &nbsp;
                    {{ form_submit(__('buttons.general.crud.create')) }}
                </div>
            </div><!--col-->

        </div>
    </div>
</div>
</div>
</div>
{{ html()->form()->close() }}


<script>
    $(function() { //<-- wrapped here
        $('.restrict').on('input', function() {
            this.value = this.value.replace(/[^a-zA-Z0-9,-\s]/g, ''); //<-- replace all other than given set of values
        });
    });
</script>
@endsection

@push('after-scripts')
<script>
      $('.city').hide();
      $('.venue').hide();
    $('#getReport').hide();
    $('#year_id').prop('selectedIndex', 0);
    $('#training_id').change(function() {
        if ($('#training_id').val() != '') {
            $('#reportwise').show();
        } else {
            $('#reportwise').hide();

        }
    });
    $(document).ready(function() {
        var APP_URL = {!! json_encode(url('/')) !!};
        $('select[name="state"]').on('change', function() {

            var stateID = $(this).val();
            $('#title').val('');
            $('#title_hindi').val('');
            $('.city').show();
            $('.training_copy').hide();
            $('.venue').hide();
            if (stateID != '') {
                if (stateID) {
                    $.ajax({
                        url: APP_URL + '/user/venue/statecity-ajax/' + stateID,
                        type: "GET",
                        dataType: "json",
                        success: function(data) {

                            $('select[name="city"]').empty();
                            $('select[name="city"]').append('<option value="">Please Select</option>');
                            $.each(data, function(key, value) {
                                $('select[name="city"]').append('<option value="' + key + '">' + value + '</option>');
                            });


                        }
                    });
                } else {
                    $('select[name="city"]').empty();
                }
            } else {
                //Please Select Has been Selected
            }


        });


        $('select[name="city"]').on('change', function() {
            var cityID = $(this).val();
            var stateID = $('select#state option:selected').val();
            var url = "{{ route('admin.trainingcopy.venue',[':stateID',':cityID'])}}";
            $('#title').val('');
            $('#title_hindi').val('');
            $('.venue').show();
            if (cityID != '') {
                if (cityID) {
                    $.ajax({
                        url: APP_URL + '/user/get-venue/' + cityID + '/' + stateID,
                        type: "GET",
                        dataType: "json",
                        success: function(data) {
                            var keyCount  = Object.keys(data).length;
                            if(keyCount == 0){
                                    $('.training_copy').hide();
                            }
                            $('select[name="venue"]').empty();
                            $('select[name="venue"]').append('<option value="">Please Select</option>');
                            $.each(data, function(key, value) {
                                $('select[name="venue"]').append('<option value="' + key + '">' + value + '</option>');
                            });


                        }
                    });
                } else {
                    $('select[name="venue"]').empty();

                }
            } else {
                //Please Select Has been Selected
            }


        });


        $("#alsuccess").hide();
        $('.category').hide();
        $('.training').hide();
        $('.training_copy').hide();
        $('select[name="year_id"]').on('change', function() {
            $('.category').show();
        });
        // $('select[name="category_id"]').on('change', function() {
        //     $('.training').show();
        //     var yearid = $('select[name="year_id"]').val();
        //     var category_id = $(this).val();
           
        //     $('#getReport').hide();
        //     if (yearid) {
        //         $.ajax({
        //             //url: 'get-parent-trainging/' + yearid,
        //             url: "{{url('user/get-training/')}}/" + yearid + '/' + category_id,
        //             type: "GET",
        //             dataType: "json",
        //             success: function(data) {

        //                 var categoryHtml = '<option value="">Please select</option>';
        //                 $.each(data, function(stdkey, stdValue) {

        //                     categoryHtml += '<option value="' + stdkey + '">' +
        //                         stdValue + '</option>';

        //                 });
        //                 $('select[name="training_id"]').html(categoryHtml);
        //                 $('#report_wise').prop('selectedIndex', 0);

        //             }
        //         });
        //     } else {
        //         $('select[name="training_id"]').empty().append(
        //             '<option value="">Please Select</option>');

        //     }

        // });

        $('select[name="venue"]').on('change', function() {
            $('.training_copy').show();
            $('#title').val('');
            $('#title_hindi').val('');
        });


    });
</script>
@endpush