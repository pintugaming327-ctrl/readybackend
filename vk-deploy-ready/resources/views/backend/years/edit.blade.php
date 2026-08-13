@extends('backend.layouts.app')
@section('title', __('labels.backend.years.title').' | '.app_name())

@section('content')
{{ html()->modelForm($years, 'PATCH', route('admin.year.update', $years->id))->class('form-horizontal')->acceptsFiles()->open() }}

<link rel="stylesheet" href="{{asset('assets/plugins/YearPicker/yearpicker.css')}}" />

<link rel="stylesheet" type="text/css" href="{{asset('plugins/bootstrap-tagsinput/bootstrap-tagsinput.css')}}">
<script src="{{asset('assets/js/jquery.min.js')}}"></script>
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
<div class="card">
    <div class="card-header">
        <h3 class="page-title d-inline">@lang('labels.backend.years.edit')</h3>
        <div class="float-right">
            <a href="{{ route('admin.year.index') }}"
               class="btn btn-success">@lang('labels.backend.years.view')</a>
        </div>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-12">
                <div class="form-group row">
                    <div class="col-12 col-lg-6 form-group">
                        {!! Form::label('z',trans('labels.backend.years.fields.department_id'), ['class' => 'control-label require']) !!}
                        {!! Form::select('department_id', $department, $years->deptid, ['class' => 'form-control select2 js-example-placeholder-single', 'multiple' => false, 'required']) !!}
                        
                    </div>
                    <div class="col-12 col-lg-6 form-group">
                        {{ html()->label(__('labels.backend.years.fields.name'))->class('form-control-label require')->for('name') }}
                        <select class="form-control select2 js-example-placeholder-single year" name="name" id="year_select" tabindex="-1" aria-hidden="true" required>
							@if($years->yearname=="Financial year")
                            <option value="Financial year" selected="selected">Financial year</option>
							<option value="Calendar year">Calendar year</option>
							@else
							<option value="Calendar year" selected="selected">Calendar year</option>
							<option value="Financial year">Financial year</option>
							@endif
                            
                        </select>

                    </div>
                    <?php
                    
                        $year = explode("-", $years->year);
                        $year1 = $year[0];
                        
                    ?>
                    <input type="hidden" id="year_hidden" value="<?php echo $years->year; ?>">
                    <div class="col-12 col-lg-6 form-group year_1">
                        {{ html()->label(__('labels.backend.years.fields.year'))->class('form-control-label require')->for('year') }}
                        {{ html()->text('year')
                        ->class('form-control years')
                        ->placeholder(__('labels.backend.years.fields.year'))
                        ->attributes(['maxlength'=> 500,'readonly'=>true])
                        ->required()
						->autofocus() }} 
                        
                        

                    </div> 
                    <div class="col-12 col-lg-6 form-group year_2 d-none"> 
                        <label class="form-control-label require" for="year2">Year</label>
                        <input class="form-control" type="text" name="year2" id="year2" placeholder="Year" maxlength="500" required value=""  autofocus="" readonly>
                    </div> 
                    <div class="col-12 col-lg-6 form-group">
                        <label class="control-label">Current Year</label>
                        <select class="form-control select2"  name="current_year">
                            <option value=" ">Please Select</option>
                            <option value="1" {{old('status',$years->current_year)=="1"? 'selected':''}}>Yes</option>
                            <option value="0" {{old('status',$years->current_year)=="0"? 'selected':''}}>No</option>
                        </select>
                    </div>
                    <div class="col-12 col-lg-6 form-group">
                        <label class="control-label">Status</label>
                        <select class="form-control select2"  name="status">
                            <option value="0" {{old('status',$years->status)=="0"? 'selected':''}}>Save</option>
                            <option value="1" {{old('status',$years->status)=="1"? 'selected':''}}>Save & Publish</option>
                        </select>
                    </div>

                </div><!--form-group-->


                <div class="form-group row justify-content-center">
                    <div class="col-12">
                        {{ form_cancel(route('admin.year.index'), __('buttons.general.cancel')) }}
                        {{ form_submit(__('buttons.general.crud.update')) }}
                    </div>
                </div><!--col-->
            </div>
        </div>
    </div>

</div>
{{ html()->closeModelForm() }}
<script src="{{asset('assets/plugins/YearPicker/yearpicker.js')}}"></script>
<script>
    var jq = jQuery.noConflict();
      jq(document).ready(function() {
		  var d = new Date();
  			var n = d.getFullYear();
        jq("#year").yearpicker({
          year: n,
          startYear: n,
          endYear: 2030
        });
        
        jq("#year2").yearpicker({
          year: n+1,
          startYear: n,
          endYear: 2030
        });
        
      });
</script>
<script type="text/javascript">
    jq(document).ready(function() {
        var yr = jq("#year_hidden").val().split('-');
        
        if(jq("#year_select").val() == "Financial year"){
            jq(".year_2").removeClass('d-none');
            jq("#year2").val(yr[1]);
            jq("#year").val(yr[0]);
        }else{
            jq(".year_2").addClass('d-none');
            jq("#year").val(yr[0]);
        }
        $('#year_select').on('change', function() {
            var year = $(this).val();
            if(year == "Financial year"){
                $(".year_2").removeClass('d-none');
            }else{
                $(".year_2").addClass('d-none');
                $("#year2").val('0000');
            }
        });
    });
</script>
@endsection
