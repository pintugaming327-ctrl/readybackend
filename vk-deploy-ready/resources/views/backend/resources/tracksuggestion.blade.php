@inject('request', 'Illuminate\Http\Request')
@extends('backend.layouts.app')
@section('title', __('Pending Approval').' | '.app_name())

@push('after-styles')
<link rel="stylesheet" href="{{asset('assets/css/main.css')}}">
<link rel="stylesheet" type="text/css" href="{{asset('plugins/bootstrap-tagsinput/bootstrap-tagsinput.css')}}">

<script src="{{asset('assets/js/jquery.min.js')}}"></script>


<style>
    .trend-badge-2 {
        top: -10px;
        left: -52px;
        color: #fff;
        font-size: 12px;
        font-weight: 700;
        position: absolute;
        padding: 40px 40px 12px;
        -webkit-transform: rotate(-45deg);
        transform: rotate(-45deg);
        background-color: #ff5a00;
    }

    .progress {
        background-color: #b6b9bb;
        height: 2em;
        font-weight: bold;
        font-size: 0.8rem;
        text-align: center; 
    }

    .best-course-pic {
        background-color: #333333;
        background-position: center;
        background-size: cover;
        height: 150px;
        width: 100%;
        background-repeat: no-repeat;
    }
    .ui-tabs-collapsible .ui-tabs-nav li.ui-tabs-active .ui-tabs-anchor {
        font-size: 16px;
        font-weight: 600;
    }
    .ui-tabs .ui-tabs-nav .ui-tabs-anchor {
        font-size: 16px;
        font-weight: 600;
    }
    body,li,a,h6,span,h4,p,table,tr,button,select,div,label,input{
      font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, "Noto Sans", sans-serif, "Apple Color Emoji", "Segoe UI Emoji", "Segoe UI Symbol", "Noto Color Emoji";
  }
  .active > td {
      font-weight: 700;
      text-transform: uppercase;
  }
  .ui-tabs .ui-tabs-panel {
    padding: 0px !important;
}
.col-12{
    padding-right: 0px  !important;
    padding-left: 0px  !important;
}
input{
    border: 1px solid !important;
}

.table-striped tbody tr:nth-of-type(2n){
    background-color:#f4e5e5;
}

</style>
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
    .select2-container {
        display: flow;
}
    .bootstrap-tagsinput .tag {
        line-height: 1;
        margin-right: 2px;
        background-color: #2f353a;
        color: white; 
        padding: 3px;
        border-radius: 3px;
    }

    input#resourcetitle {
    border: 1px solid #aaa !important;
    }
    input.form-control.suglink {
    border: 1px solid #aaa !important;
    }
</style>
@endpush


<?php
$department_id = 0;
$resources="";
$userdetail  = DB::table('user_details')->where('user_id', Auth::user()->id)->first();
$resourcetrack = DB::table('tracks')->where('status', '=', '1')->where('department_id', '=', $userdetail->department_id)->pluck('name', 'id')->prepend('Please select', '');
$resourcecat = array("Please Select");

?>



@section('content')
<body>
    <div class="card">
        <div class="card-header">
            <h3 class="page-title d-inline">Track Submit Suggestions</h3>
        </div>
        <div class="tracks" style="margin: 10px;">
            <ul>
                <li><a class="pending" href="#pending">Track Submit Suggestions</a></li>
            </ul>
            <div class="tabContainer">
                <div id="pending"  class="tabtrackContent">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-12">
                                <div class="table-responsive">
                                    <table id="pendingTable"
                                    class="table table-bordered table-striped ">
                                    <thead>
                                        <tr>
                                            <th>S.No.</th>
                                            <th>@lang('labels.backend.resourcelist.fields.resourcetrack')</th>
                                            <th>@lang('labels.backend.resourcelist.fields.resourcecat')</th>
                                            <th>@lang('labels.backend.resourcelist.fields.resourcetitle')</th>
                                            <th>@lang('labels.backend.resourcelist.fields.suggestedby')</th>
                                            <th>@lang('labels.backend.resourcelist.fields.resourcetype')</th>
                                            <th>&nbsp; @lang('strings.backend.general.actions')</th>  
                                        </tr>
                                    </thead>
                                    <tbody> 
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>            
        </div>          
    </div> 


    <!-- Remarks model view -->
    <div class="modal fade edit_details" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <div class="modal-header" style="background: #da2d29; color: white;">
            <h5 class="modal-title" id="exampleModalLabel" >Remarks</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
          </button>
      </div>
      <div class="modal-body extres-view-modal">

      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-danger text-white" data-dismiss="modal">Close</button>
    </div>
</div>
</div>
</div>

<!-- Approved status -->
<div class="modal fade" id="approvedModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header" style="background: #da2d29; color: white;">
                <h5 class="modal-title" id="exampleModalLabel" >Approved Status</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body extres-view-modal">
                <span id="reporting_name">
                    <label for="message-text" class="col-form-label text font-weight-bold "><h5 class='mb-2'>Approved by reporting officer</h5><span class="rep_offi"></span></label><br>
                </span>
            <span class="reportingOfficer">
                <label class="col-form-label text font-weight-bold">Remarks:</label>
                <textarea class="form-control officer" id="message-text" disabled></textarea>
            </span>
            <span id="AdminName">
                <label for="message-text" class="col-form-label text font-weight-bold "><h5>Approved by state admin:</h5><span class="state_admin"></span></label><br>
            </span>
            <span class="stateAdmin">
                <label class="col-form-label text font-weight-bold">Remarks:</label>
                <textarea class="form-control state" id="message-text" disabled></textarea>
            </span>
            <span id="hq_name">
                <label for="message-text" class="col-form-label text font-weight-bold "><h5>Approved by HQ admin:</h5><span class="hq_admin"></span></label><br>
            </span>
            <span class="hqAdmin">
                <label class="col-form-label text font-weight-bold">Remarks:</label>
                <textarea class="form-control hq" id="message-text" disabled></textarea> 
            </span>
               
                <h6 class="font-weight-bold mt-2" style="color: green;">Approved</h6>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger text-white" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>


<!-- panding status reprting officer-->
<div class="modal fade" id="panding_reporting_statusModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header" style="background: #da2d29; color: white;">
                <h5 class="modal-title" id="exampleModalLabel" >Approval Status</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body extres-view-modal">
                    <h6 class="font-weight-bold mt-2" style="color: green;">Pending with reporting officer<h6>
                    <span id="reporting_name">
                        <label for="message-text" class="col-form-label text font-weight-bold ">
                        <span class="rep_offi"></span></label><br>
                    </span>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger text-white" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <!-- panding status state-->
    <div class="modal fade" id="pandingstatusModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header" style="background: #da2d29; color: white;">
                    <h5 class="modal-title" id="exampleModalLabel" >Approval Status</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body extres-view-modal">
                    <span id="reporting_name">
                        <label for="message-text" class="col-form-label text font-weight-bold "><h5 class='mb-2'>Approved by reporting officer</h5><span class="rep_offi"></span></label><br>
                    </span>
                    <span class="reportingOfficer">
                        <label class="col-form-label text font-weight-bold">Remarks:</label>
                        <textarea class="form-control officer" id="message-text" disabled=""></textarea>
                    </span>
                    <p class="font-weight-bold mt-2" style="color: green;">Pending with state admin.....<p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger text-white" data-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- panding status hq -->
        <div class="modal fade" id="panding_status_Modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header" style="background: #da2d29; color: white;">
                        <h5 class="modal-title" id="exampleModalLabel" >Approval Status</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body extres-view-modal">
                    <span id="reporting_name">
                        <label for="message-text" class="col-form-label text font-weight-bold "><h5 class='mb-2'>Approved by reporting officer</h5><span class="rep_name"></span></label><br>
                    </span>
                    <span class="reportingOfficer">
                        <label class="col-form-label text font-weight-bold">Remarks:</label>
                        <textarea class="form-control officer" id="message-text" disabled=""></textarea>  
                    </span>
                    <span id="Adminname">
                        <label for="message-text" class="col-form-label text font-weight-bold "><h5>Approved by state admin:</h5><span class="state_admin"></span></label><br>
                    </span>
                    <span class="stateAdmin">
                        <label class="col-form-label text font-weight-bold">Remarks:</label>
                        <textarea class="form-control state" id="message-text" disabled></textarea>
                    </span>
                        <p class="font-weight-bold mt-2" style="color: green;">Pending with HQ admin.....</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger text-white" data-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- panding status reject-->
        <div class="modal fade" id="panding_status_Modal_reject" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header" style="background: #da2d29; color: white;">
                        <h5 class="modal-title" id="exampleModalLabel" >Rejected Status</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body extres-view-modal">
                        <span id="reporting_name">
                           <label for="message-text" class="col-form-label text font-weight-bold "><h5 class='mb-2 bg ' >Rejected by reporting officer</h5>
                            <span class="rep_name"></span></label><br> 
                        </span>
                        <span class="reportingOfficer">
                            <label class="col-form-label text font-weight-bold">Remarks:</label>
                            <textarea class="form-control officer" id="message-text" disabled=""></textarea>
                        </span>
                            <!-- <h5 class="font-weight-bold mt-2 officer_reject" style="color: red;">Reject</h5> -->
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-danger text-white" data-dismiss="modal">Close</button>
                        </div>
                    </div>
                </div>
            </div>


            <!-- panding status rejected by state admin-->
            <div class="modal fade" id="panding_status_Modal_reject_state_admin" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header" style="background: #da2d29; color: white;">
                            <h5 class="modal-title" id="exampleModalLabel" >Rejected Status</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body extres-view-modal">
                            <span id="reporting_name">
                                <label for="message-text" class="col-form-label text font-weight-bold "><h5 class='mb-2'>Approved by Reporting Officer</h5>
                                <span class="rep_offi"></span></label><br>
                            </span>
                            <span class="reportingOfficer">
                                <label class="col-form-label text font-weight-bold">Remarks:</label>
                                <textarea class="form-control officer" id="message-text" disabled=""></textarea><br>
                            </span>
                            <span id="admin_Name">
                                <label for="message-text" class="col-form-label text font-weight-bold "><h5 class='mb-2' >Rejected  By State Admin</h5><span class="state_admin"></span></label><br>
                            </span>
                            <span class="stateAdmin">
                                <label class="col-form-label text font-weight-bold">Remarks:</label>
                                <textarea class="form-control state" id="message-text" disabled=""></textarea>
                            </span>
                                    <!-- <h5 class="font-weight-bold mt-2 state_reject" style="color: red;">Reject</h5> -->
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-danger text-white" data-dismiss="modal">Close</button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- panding status rejected by HQ admin-->
                    <div class="modal fade" id="panding_status_Modal_reject_hq_admin" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                        <div class="modal-dialog" role="document">
                            <div class="modal-content">
                                <div class="modal-header" style="background: #da2d29; color: white;">
                                    <h5 class="modal-title" id="exampleModalLabel" >Rejected Status</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body extres-view-modal">
                                <span id="reporting_name">
                                    <label for="message-text" class="col-form-label text font-weight-bold "><h5 class='mb-2'>Approved by Reporting Officer</h5>
                                    <span class="rep_offi"></span></label><br>
                                </span>

                                <span class="reportingOfficer">
                                    <label class="col-form-label text font-weight-bold">Remarks:</label>
                                    <textarea class="form-control officer" id="message-text" disabled=""></textarea><br>
                                </span>  
                                <span id="Admin_name">
                                    <label for="message-text" class="col-form-label text font-weight-bold "><h5 class='mb-2'>Approved  By State Admin</h5>
                                    <span class="state_admin"></span></label><br>
                                </span>
                                <span class="stateAdmin">
                                    <label class="col-form-label text font-weight-bold">Remarks:</label>
                                    <textarea class="form-control state" id="message-text" disabled=""></textarea>
                                </span>   
                                <span id="hq_name">
                                    <label for="message-text" class="col-form-label text font-weight-bold "><h5 class='mb-2 
                                        '>Reject by HQ admin:</h5><span class="hq_admin"></span></label><br>
                                </span> 
                                <span class="hqAdmin" id="hqAdmin">
                                    <label class="col-form-label text font-weight-bold">Remarks:</label>
                                    <textarea class="form-control hq" id="message-text" disabled></textarea>
                                </span>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-danger text-white" data-dismiss="modal">Close</button>
                                        </div>
                                    </div>
                                </div>
                            </div>




                            <!-- for edit submit suggestion  -->
                            <!-- Modal -->
                            <div class="modal fade " id="editSuggestion" tabindex="-1" role="dialog" aria-labelledby="editSuggestionLabel" aria-hidden="true">
                              <div class="modal-dialog modal-lg p-5" role="document">
                                <div class="modal-content">
                                  <div class="modal-header" style="background: #da2d29; color: white;">
                                    <h5 class="modal-title" id="editSuggestionLabel">SUGGESTION FOR REFERRING EXTERNAL RESOURCES</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                      <span aria-hidden="true">&times;</span>
                                  </button>
                              </div>
                              <div class="modal-body">
                                {{ html()->form('POST', route('admin.resources.update'))->acceptsFiles()->class('form-horizontal')->open() }}
                                @csrf
                                <input type="hidden" name="id" class="resid" value=""> 


                                <div class="card-body">
                                    <div class="row">
                                     <div class="col-12">

                                        <div class="form-group row">


                                            <div class="col-10 col-lg-6 form-group">
                                                {!! Form::label('resourcetrack', trans('labels.backend.resourcelist.fields.resourcetrack'), ['class' => 'control-label require']) !!}

                                                <select name="resourcetrack" class="form-control select2 js-example-placeholder-single selecttrack require" required>
                                                    @foreach ($resourcetrack as $key => $value)
                                                    <option value="{{ base64_encode($key) }}">{{ $value }}</option>
                                                    @endforeach
                                                </select>
                                            </div>


                                            <div class="col-10 col-lg-6 form-group">
                                                {!! Form::label('resourcecat',trans('labels.backend.resourcelist.fields.resourcecat'), ['class' => 'control-label require']) !!}
                                                {!! Form::select('resourcecat', $resourcecat, old('resourcecat'), ['class' => 'form-control select2 js-example-placeholder-single require selectcat', 'multiple' => false, 'required']) !!}
                                            </div>
                                            <div class="col-10 col-lg-6 form-group">
                                            <label class="control-label require">Sub Category</label>
                                                <select class="form-control selectsubcat" id="selectsubcat"  name="subresourcetype">
                                                    <option value="">Please select</option>
                                                </select>
                                        </div>
                                            <div class="col-10 col-lg-6 form-group">
                                                <label class="control-label require">Resource Type</label>
                                                <select class="form-control" id="resourcetype" name="resourcetype">
                                                    <option value="">Please select</option>
                                                    <option value="1">Video</option>
                                                    <option value="2">Document</option>
                                                </select>
                                            </div>
                                            <div class="col-10 col-lg-6 form-group year_1">
                                                {{ html()->label(__('labels.backend.resourcelist.fields.resourcetitle'))->class('form-control-label require')->for('resourcetitle') }}
                                                {{ html()->text('resourcetitle')
                                                ->class('form-control resourcetitle restrict')
                                                ->placeholder(__('labels.backend.resourcelist.fields.resourcetitle'))
                                                ->attribute('maxlength', 500)
                                                ->required()
                                                ->autofocus() }} 

                                            </div>
                                            <div class="col-10 col-lg-6 form-group year_1">
                                                {{ html()->label(__('labels.backend.resourcelist.fields.resourcesuggested_link'))->class('form-control-label require')->for('resourcesuggested_link') }}

                                                <input type="url" name="resourcesuggested_link" class="form-control suglink" maxlength="1000" required placeholder="{{__('labels.backend.resourcelist.fields.resourcesuggested_place')}}"> 

                                            </div>
                                        </div><!--form-group--> 
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="submit" class="btn btn-secondary">Save changes</button>
                                <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                            </div>
                            {{ html()->form()->close() }}
                        </div>
                    </div>
                </div>
            </div>
        </body>

        <script type="text/javascript">
            $(document).ready(function() {
                $('select[name="resourcetrack"]').on('change', function() {

                    var trackID = $(this).val();
                    var res_cat = '<option value="">Please select</option>';
                    $('select[name="resourcetype"]').empty();
                    var res_type = '<option value="">Please select</option>';
                    var data_res_type =  {1:'Video', 2:'Document'};
                    $.each(data_res_type, function(keytype, valuetype) {
                        res_type += '<option value="'+ keytype +'">'+ valuetype +'</option>';
                //$('select[name="resourcecat"]').append('<option value="'+ key +'">'+ value +'</option>');
            });
                    $('select[name="resourcetype"]').html(res_type);
                    if(trackID) {
                        $.ajax({
                            url: 'category-ajax/'+trackID,
                            type: "GET",
                            dataType: "json",
                            success:function(data) {

                                $('select[name="resourcecat"]').empty();
                                $.each(data, function(key, value) {
                                    res_cat += '<option value="'+ key +'">'+ value +'</option>';
                                });

                                $('select[name="resourcecat"]').html(res_cat);
                            }
                        });
                    }else{
                        $('select[name="resourcecat"]').html(res_cat);
                    }
                }); 


// 05 aug

$('select[name="resourcecat"]').on('change', function() {
            
            var resourcecat = $(this).val();

            var sub_res_cat = '<option value="">Please select</option>';
            $('select[name="subresourcetype"]').empty();
            var subresourcetype = '<option value="">Please select</option>';
            // var data_res_type = {1:'Video', 2:'Document'};
            // $.each(data_res_type, function(keytype, valuetype) {
            //     res_type += '<option value="'+ keytype +'">'+ valuetype +'</option>';
            //     //$('select[name="resourcecat"]').append('<option value="'+ key +'">'+ value +'</option>');
            // });
            // $('select[name="resourcetype"]').html(res_type);
            if(resourcecat) {
                $.ajax({
                    url: 'subcategory-ajax/'+resourcecat,
                    type: "GET",
                    dataType: "json",
                    success:function(data) {
                        // console.log(data);
                        $('select[name="subresourcetype"]').empty();
                        $.each(data, function(key, value) {
                            sub_res_cat += '<option value="'+ key +'">'+ value +'</option>';
                        });
                        
                        $('select[name="subresourcetype"]').html(sub_res_cat);
                    }
                });
            }else{
                $('select[name="subresourcetype"]').html(sub_res_cat);
            }
        }); 


// 05 aug end


                $('select[name="resourcecat"]').on('change', function() {
                    $('select[name="resourcetype"]').empty();
                    var res_type = '<option value="">Please select</option>';
                    var data_res_type = {1:'Video', 2:'Document'};
                    $.each(data_res_type, function(keytype, valuetype) {
                    res_type += '<option value="'+ keytype +'">'+ valuetype +'</option>';
            });
                    $('select[name="resourcetype"]').html(res_type);
                });
            });
        </script>

        <script>
           function viewdetailsedit(id){
            $.ajax({
                url: 'res-details-ajax-edit/'+id,
                type: "GET",
                dataType: "json",
                success:function(data){
                    //console.log(data);
                    $(".selecttrack option[value='"+btoa(data.track_id)+"']").attr('selected', 'selected');
                    $(".selectcat").html('<option value="'+btoa(data.category_id)+'">'+data.category+'</option>');
                    $(".selectsubcat").html('<option value="'+btoa(data.subcategory_id)+'">'+data.subcategory_name+'</option>');
                    $(".selectcat option[value='"+btoa(data.category_id)+"']").attr('selected', 'selected');
                    $(".selectsubcat option[value='"+btoa(data.subcategory_id)+"']").attr('selected', 'selected');

                    $(".selecttrack").select2();
                    $(".selectcat").select2();
                    $(".selectsubcat").select2();
                    $('#resourcetype').val(data.rstype);
                    $('.resourcetitle').val(data.resource_title);
                    $('.suglink').val(data.suggested_link);
                    $('.resid').val(data.id);
                }
            });



            $('#pendingTable').DataTable({
                processing: true,
                serverSide: false,
                iDisplayLength: 10,
                retrieve: true,


                columnDefs: [
                {"width": "10%", "targets": 0},

                ],
                language:{
                    url : "//cdn.datatables.net/plug-ins/9dcbecd42ad/i18n/{{$locale_full_name}}.json",
                    buttons :{
                        colvis : '{{trans("datatable.colvis")}}',
                        pdf : '{{trans("datatable.pdf")}}',
                        csv : '{{trans("datatable.csv")}}',
                    }
                }

            });

        }
    </script>
    <script>
        function approvedstatus(id){
            $.ajax({
                url: 'res-details-ajax-approved/'+id,
                type: "GET",
                dataType: "json",
                success:function(data) {
                   $(".rep_offi").html('<h5>Reporting Officer Name:('+data['reporting_officer_name'].first_name+' '+data['reporting_officer_name'].last_name+')<h5>');
                   if(data['reporting_officer_name'].first_name == "" && data['reporting_officer_name'].last_name == ""){
                        $('#reporting_name').hide();
                   }else{
                        $('#reporting_name').show();
                   }
                   $(".officer").val(data['res_apr_re'].remarksbyrepofficer);
                   if(data['res_apr_re'].remarksbyrepofficer == null){
                        $('.reportingOfficer').hide();
                   }else{
                        $('.reportingOfficer').show();
                   }
                   $(".state_admin").html('<h5> State Admin Name:('+data['state_admin_name'].first_name+' '+data['state_admin_name'].last_name+')<h5>');
                   if(!data['state_admin_name'].first_name && !data['state_admin_name'].last_name){
                        $('#AdminName').hide();
                   }else{
                        $('#AdminName').show();
                   }
                   $(".state").val(data['res_apr_re'].remarksbyadmin);
                   if(data['res_apr_re'].remarksbyadmin == null){
                        $('.stateAdmin').hide();
                   }else{
                        $('.stateAdmin').show();
                   }
                   $(".hq_admin").html('<h5> HQ Admin Name:('+data['hq_admin_name'].first_name+' '+data['hq_admin_name'].last_name+')<h5>');
                   if(data['hq_admin_name'].first_name == "" && data['hq_admin_name'].last_name == ""){
                        $('#hq_name').hide();
                   }else{
                        $('#hq_name').show();
                   }
                   $(".hq").val(data['res_apr_re'].remarksbyhq);
                   if(data['res_apr_re'].remarksbyhq == null){
                        $('.hqAdmin').hide();
                   }else{
                        $('.hqAdmin').show();
                   }
                   $("#approvedModal").modal('show');
               }
           });
        }

    </script>
<script>
function pendingstatus_reporting_offi(id){
    $.ajax({
        url: 'res-details-ajax-pending-status-repo-offi/'+id,
        type: "GET",
        dataType: "json",
        success:function(data) {
       // console.log(data);
       $(".rep_offi").html('<h5>Reporting officer name:('+data['reporting_officer_name'].reporting_off_title+' '+data['reporting_officer_name'].reporting_off_name+')<h5>')
       if(data['reporting_officer_name'].reporting_off_title == "" && data['reporting_officer_name'].reporting_off_name ==""){
            $('#reporting_name').hide();
       }else{
            $('#reporting_name').show();
       }
        $("#panding_reporting_statusModal").modal('show');
       }
   });
}

</script>
    <script>
        function pendingstatus(id){
            $.ajax({
                url: 'res-details-ajax-panding-status/'+id,
                type: "GET",
                dataType: "json",
                success:function(data) {
              $(".rep_offi").html('<h5>Reporting officer name:('+data['reporting_officer_name'].first_name+' '+data['reporting_officer_name'].last_name+')<h5>')
              if(data['reporting_officer_name'].first_name == "" && data['reporting_officer_name'].last_name ==""){
                    $('#reporting_name').hide();
                }else{
                    $('#reporting_name').show();
                }
              $(".officer").val(data['res_apr'].remarksbyrepofficer);
              if(data['res_apr'].remarksbyrepofficer == null){
                $('.reportingOfficer').hide();
              }else{
                $('.reportingOfficer').show();
              }
              $("#pandingstatusModal").modal('show');
          }
      });
        } 
function pending_status_hq(id){
    $.ajax({
        url: 'res-details-ajax-panding-status-hq/'+id,
        type: "GET",
        dataType: "json",
        success:function(data) {
      // console.log(data);
    $(".rep_name").html('<h5>Reporting Officer Name:('+data['reporting_officer_name'].first_name+' '+data['reporting_officer_name'].last_name+')<h5>');
    if(data['reporting_officer_name'].first_name == '' && data['reporting_officer_name'].last_name  == ''){
        $('#reporting_name').hide();
    }else{
        $('#reporting_name').show();
    }
    $(".officer").val(data['res_apr'].remarksbyrepofficer);
    if(data['res_apr'].remarksbyrepofficer == null){
        $('.reportingOfficer').hide();
    }else{
        $('.reportingOfficer').show();
    }
    $(".state_admin").html('<h5> State Admin Name:('+data['state_admin_name'].first_name+' '+data['state_admin_name'].last_name+')<h5>');
    if(!data['state_admin_name'].first_name  && !data['state_admin_name'].last_name){
        $('#Adminname').hide();
    }else{
        $('#Adminname').show();
    }
    $(".state").val(data['res_apr'].remarksbyadmin);
    if(data['res_apr'].remarksbyadmin == null){
        $('.stateAdmin').hide();
    }else{
        $('.stateAdmin').show();
    }
    $("#panding_status_Modal").modal('show');
}
});
}
        function reject(id){
            $.ajax({
                url: 'res-details-ajax-panding-status-reject/'+id,
                type: "GET",
                dataType: "json",
                success:function(data) {
              // console.log(data);
              $(".rep_name").html('<h5>Reporting officer name:('+data['reporting_officer_name'].first_name+' '+data['reporting_officer_name'].last_name+')<h5>')
              if(data['reporting_officer_name'].first_name == "" && data['reporting_officer_name'].last_name == ""){
                $('#reporting_name').hide();
              }else{
                $('#reporting_name').show();
              }
              $(".officer").val(data['res_apr'].remarksbyrepofficer);
              if(data['res_apr'].remarksbyrepofficer == null){
                $('.reportingOfficer').hide();
              }else{
                $('.reportingOfficer').show();
              }
              $("#panding_status_Modal_reject").modal('show');
          }
        });
        }    
        function reject_state_admin(id){
            $.ajax({
                url: 'res-details-ajax-panding-status-reject-by-state/'+id,
                type: "GET",
                dataType: "json",
                success:function(data) {
            // console.log(data);
            $(".rep_offi").html('<h5>Reporting Officer Name:('+data['reporting_officer_name'].first_name+' '+data['reporting_officer_name'].last_name+')<h5>');
            if(data['reporting_officer_name'].first_name == '' && data['reporting_officer_name'].last_name == ''){
                $('#reporting_name').hide();
            }else{
                $('#reporting_name').show();        
            }

            $(".officer").val(data['res_apr'].remarksbyrepofficer);
            if(data['res_apr'].remarksbyrepofficer == null){
                $('.reportingOfficer').hide();
            }else{
                $('.reportingOfficer').show();
            }

            $(".state_admin").html('<h5> State Admin Name:('+data['state_admin_name'].first_name+' '+data['state_admin_name'].last_name+')<h5>');
            if(data['state_admin_name'].first_name =='' && data['state_admin_name'].last_name == ''){
                $('#admin_Name').hide();
            }else{
                $('#admin_Name').show();
            }

            $(".state").val(data['res_apr'].remarksbyadmin);
            if(data['res_apr'].remarksbyadmin == null){
                $('.stateAdmin').hide();
            }else{
                $('.stateAdmin').show();
            }

            $("#panding_status_Modal_reject_state_admin").modal('show');
        }
    });
        }    
        function reject_hq_admin(id){
            debugger;
            $.ajax({
                url: 'res-details-ajax-panding-status-reject-by-hq/'+id,
                type: "GET",
                dataType: "json",
                success:function(data) {
                    // console.log(data);
                    $(".rep_offi").html('<h5>Reporting Officer Name:('+data['reporting_officer_name'].first_name+' '+data['reporting_officer_name'].last_name+')<h5>');
                    if(data['reporting_officer_name'].first_name == '' && data['reporting_officer_name'].last_name == ''){
                        $('#reporting_name').hide();
                    }else{
                        $('#reporting_name').show();

                    }
                    $(".officer").val(data['res_apr_re'].remarksbyrepofficer);
                    if(data['res_apr_re'].remarksbyrepofficer == '' || data['res_apr_re'].remarksbyrepofficer == null){
                        $('.reportingOfficer').hide();
                    }else{
                        $('.reportingOfficer').show();
                    }
                    $(".state_admin").html('<h5> State Admin Name:('+data['state_admin_name'].first_name+' '+data['state_admin_name'].last_name+')<h5>');
                    if(!data['state_admin_name'].first_name  && !data['state_admin_name'].last_name ){
                        $('#Admin_name').hide();
                    }else{
                        $('#Admin_name').show();
                    }
                    $(".state").val(data['res_apr_re'].remarksbyadmin);
                    if(data['res_apr_re'].remarksbyadmin == null){
                        $('.stateAdmin').hide();
                    }else{
                        $('.stateAdmin').show();
                    }

                    $(".hq_admin").html('<h5> HQ Admin Name:('+data['hq_admin_name'].first_name+' '+data['hq_admin_name'].last_name+')<h5>');
                    if(data['hq_admin_name'].first_name == '' && data['hq_admin_name'].last_name == ''){
                        $('#hq_name').hide();
                    }else{
                        $('#hq_name').show();
                    }
                    $(".hq").val(data['res_apr_re'].remarksbyhq);
                    if(data['res_apr_re'].remarksbyhq ==null || data['res_apr_re'].remarksbyhq ==''){
                        $('#hqAdmin').hide();
                    }else{
                        $('#hqAdmin').show();
                    }
                    $("#panding_status_Modal_reject_hq_admin").modal('show');
                }
            });
        }    
    // res-details-ajax-delete
    function viewdetaildelete(id){
        // alert(id);
        if(confirm('Do You Want to delete Your Suggestion ?')){
            $.ajax({
                url: 'res-details-ajax-delete/'+id,
                type: "GET",
                dataType: "json",
                success:function(data) {
                    window.location.href="";
                    
                }
            }); 
        }
    }
</script>

@endsection

<script src="{{asset('assets/js/jquery-1.12.4.js')}}"></script>
<script>
    $( function() {
        $( ".tracks" ).tabs();
    });

    $(document).ready(function () {
        $('.pending').click(function(){
       
    });
        var route = '{{route('admin.resources.getres_datas_submit_suggest')}}';

        $('#pendingTable').DataTable({
            processing: true,
            serverSide: true,
            iDisplayLength: 10,
            retrieve: true,
            dom: 'lfBrtip<"actions">',
            buttons: [
            {
                extend: 'csv',
                exportOptions: {
                    columns: [ 1, 2, 3, 4, 5,6 ]

                }
            },
            {
                extend: 'pdf',
                exportOptions: {
                    columns: [ 1, 2, 3, 4, 5,6 ]
                }
            },
            'colvis'
            ], 
            ajax: route,
            columns: [
            {data: "sno", name: 'sno'},
            {data: "track", name: 'track'},
            {data: "category", name: 'category'}, 
            {data: "resource_title", name: 'resource_title'}, 
            {data: "first_name", name: 'first_name'},     
            {data: "resourcetype", name: 'resourcetype'},
            {data: "actions", name: 'actions'}
            ],
            @if(request('show_deleted') != 1)
            columnDefs: [
            {"width": "5%", "targets": 0},
            {"className": "text-center", "targets": [0]}
            ],
            @endif

            createdRow: function (row, data, dataIndex) {
                $(row).attr('data-entry-id', data.id);
            },
            language:{
                url : "//cdn.datatables.net/plug-ins/9dcbecd42ad/i18n/{{$locale_full_name}}.json",
                buttons :{
                    colvis : '{{trans("datatable.colvis")}}',
                    pdf : '{{trans("datatable.pdf")}}',
                    csv : '{{trans("datatable.csv")}}',
                }
            }
        });        

        // @if(auth()->user()->isAdmin() || auth()->user()->is_admin == 1)
        // $('.actions').html('<a href="' + '{{ route('admin.teachers.mass_destroy') }}' + '" class="btn btn-xs btn-danger js-delete-selected" style="margin-top:0.755em;margin-left: 20px;">Delete selected</a>');
        // @endif
        
    });

</script>