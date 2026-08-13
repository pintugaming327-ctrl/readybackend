@extends('backend.layouts.app')
@section('title','Feedback Form| '.app_name())

@push('after-styles')
<link rel="stylesheet" type="text/css" href="{{asset('plugins/bootstrap-tagsinput/bootstrap-tagsinput.css')}}">

<style>
      .NewCustomModal .modal-header {
            background: #da2d29;
            color: #fff;
            padding: 10px 15px;
        }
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

<?php

use Barryvdh\Debugbar\Twig\Extension\Dump;

$crt = 0;

if (isset($_GET['crt_id'])) {
    $crt = htmlentities($_GET['crt_id']);
}


?>
{{ html()->form('post', route('admin.feedbacks.store'))->class('form-horizontal')->open() }}
<input type="hidden" name="crt_id" value="<?php echo htmlentities($_GET['crt_id']); ?>" id="crtId">


<div class="card">
    <div class="card-header">
        <h3 class="page-title d-inline"> Create Feedback Form</h3>
        <div class="float-right">

        <button class="btn btn-info  addMore" type="button">+ Add More</button>&nbsp;&nbsp;
            <a onclick="return submitFeedback()"class="btn btn-success  ">View</a>&nbsp;&nbsp;
            <a href="{{ route('admin.crt.index',['crt'=>$_GET['crt_id']])}}" class="btn btn-danger  pull-right ">Back</a>

        </div>
    </div>
    <div class="card-body">
        @if ($message = Session::get('emperror'))
        <div class="alert alert-danger alert-block">
            <button type="button" class="close" data-dismiss="alert"> </button>
            <strong>{{ $message }}</strong>
        </div>
        @endif
        <div class="row">
            <div class="col-12">

                <div class="table-responsive">
                    <div class="d-block">
                        <ul class="list-inline">
                            <li class="list-inline-item">
                                <a href="{{ route('admin.trainings.index') }}" style="{{ request('show_deleted') == 1 ? '' : 'font-weight: 700' }}">{{trans('labels.general.all')}}</a>
                            </li>
                            |
                            <li class="list-inline-item">
                                <a href="{{ route('admin.trainings.index') }}?show_deleted=1" style="{{ request('show_deleted') == 1 ? 'font-weight: 700' : '' }}">{{trans('labels.general.trash')}}</a>
                            </li>
                        </ul>
                    </div>

                    <table id="myTable" class="table table-bordered table-striped  dt-select newmytable">
                        <thead>
                            <tr class="start">
                                <th>@lang('labels.general.sr_no')</th>
                                <th>Field Name</th>
                                <th>Ratings</th>
                                <th>Review</th>
                                <th>Review Format</th>
                                <th>Option</th>
                                <th style="width:12%!important">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr class="rowstart" <?php if (isset($feedbackinput)) {
                                                        echo 'style="display:none"';
                                                    } ?>>
                                <td>
                                    <input type="hidden" class="sId" name="sId" value="">
                                </td>
                                <td>
                                    <div class="form-group">
                                        <input class="form-control title restrictInput" placeholder="Enter Session Title" required="" name="title" type="text">
                                    </div>
                                </td>
                                <td>
                                    <div class="form-group">
                                        <div class="form-check form-switch">
                                            <input class="form-check-input allowrating" type="checkbox" id="allowrating" name="allowrating" checked="">
                                            <label class="form-check-label" for="allowrating">Allow Ratings</label>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="form-group">
                                        <div class="form-check form-switch">
                                            <input class="form-check-input allowreview" type="checkbox" id="allowreview" name="allowreview" checked="">
                                            <label class="form-check-label" for="allowreview">Allow Review</label>
                                        </div>
                                    </div>
                                </td>

                                <td>
                                    <div class="form-group">
                                        <select class="form-control reviewformat" name="reviewformat">
                                            <option value="none">Please Select</option>
                                            <option value="textarea">Textarea</option>
                                            <option value="text">Text</option>
                                            <option value="number">Number</option>
                                            <option value="checkbox">Checkbox</option>
                                            <!-- <option value="select">Select</option> -->
                                        </select>
                                    </div>
                                </td>
                                <td>
                                    <div class="reviewoption" style="display:none">
                                    <div>
                                        <input name="option" type="text" value="" class="form-control addopt">
                                    </div>
                                    <div class="float-right">
                                        <h5><span class="badge badge-primary "  onclick="addOption();">Add</span></h5>
                                    </div>
                                    <ul class="moreoption">
                                    </ul>
                                    </div>
                                </td>
                                <td>
                                    <button class="btn btn-success update" type="submit">Add/Update</button>
                                    <button class="btn btn-danger text-white cancel" type="button"><i class="fa fa-trash"></i></button>
                                </td>
                            </tr>
                            @foreach ($feedbackinput as $k=>$agd)
                            <tr class="row_{{$agd->id}}">
                                <td class="s_id"><?php echo ($k + 1); ?></td>
                                <td class="a_title"><?php echo $agd->title; ?></td>
                                <td class="a_rating"><?php echo $agd->rating ? "Allowed" : "Not Allowed"; ?></td>
                                <td class="a_review"><?php echo $agd->review ? "Allowed" : "Not Allowed"; ?></td>
                                <td class="a_reviewformat"><?php if ($agd->review) if ($agd->reviewformat) echo $agd->reviewformat; ?></td>
                                <td class="a_option">
                                    <ul class="a_ui">
                                        <?php
                                        if ($agd->reviewformat=="checkbox" ||$agd->reviewformat=="select" )
                                         if (isset($agd->options)){
                                            if (is_array(json_decode($agd->options))) {
                                                $options=json_decode($agd->options);
                                                foreach ($options as $opt) {
                                        ?>
                                                <li class="a_li">{{$opt}}</li>
                                        <?php }
                                            }} ?>
                                    </ul>
                                </td>
                                <td class="edit_{{$agd->id}}">

                                    <button class="btn btn-info edit" type="button" title="Edit Field"><i class="icon-pencil"></i></button>
                                    <button class="btn  btn-danger text-white removesession" type="button" agid="{{$agd->id}}" title="Delete Field"><i class="fa fa-trash"></i></button>
                                </td>
                            </tr>
                            @endforeach

                        </tbody>
                    </table>

                </div>
            </div>
        </div>
    </div>
    <!--form-group-->

</div>


</div>

<!--col-->
</div>
</div>

</div>
{{ html()->form()->close() }}
 
  <!--  Submit New Feedback -->    
  <div class="modal NewCustomModal" id="givefeedback">
    <div class="modal-dialog modal-lg" style="width:60%">
    <div class="modal-header">
          <h4 class="modal-title newCustomTitle" ></h4>
          <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div> 
      <div class="modal-content">
               
        <div class="modal-body">
        
          <p class="text-danger">(Click against the digits, 5 indicates the highest grade)*<br/>(All fields are mandatory)*</p>                   

                <div class="form-group  ">                  
                <input type="hidden" name="crt" id="crt" value="">
                <table class="table table-bordered table-striped ">
                  <tbody class="feedbackfield"></tbody>
                </table>
                </div>
                
          </div>      
      </div>
    </div>
  </div> 
  <script>
    function submitFeedback(){
        var APP_URL = '{{url("/")}}';
        var id='{{$crt}}';
        
        var url_route = APP_URL+"/user/feedbacks/seefeedback/"+id;
        
        $.ajax({
        url: url_route,
        type: "GET",
        dataType: "json",
        success:function(data) {
          var field=data.feedbackinput;
          var users=data.userdetail;
          $('.username').text(users.fullname);
          $('.email').text(users.email);
          $('.empcode').text(users.empcode);
          $('.placeofposting').text(users.place_of_posting+', '+users.state);
          $('#crt').val(id);

		console.log(field.length);
            if(field.length>0){
                $('.addedcol').remove();
                $.each(field, function(key, value) {
                var addCol='';
                    addCol += '<tr class="addedcol">'+                  
                    '<td style="width:50%"><label for="z" class="control-label fieldName" style="font-size: initial;"><strong>'+value.title+'</strong><span class="text-danger">*</span></label></td>';
                    if(value.rating){

                      addCol +='<td class="rating form-group">';
                    for(var i=1;i <= 5;i++){
                    addCol +='<div class="form-check form-check-inline" style="padding: 10px">'+
                        '<input class="form-check-input " type="radio" value="'+i+'" name="field['+value.id+']" id="flexRadioDefault1" required>'+
                        '<label class="form-check-label" for="flexRadioDefault1">'+i+'</label>'+
                    '</div>';
                    }
                    addCol += '</td>';
                  }
                  
                    if(value.review){
                      addCol +='<td class="form-group review">';
                    if(value.reviewformat=='textarea'){
                        addCol +='<textarea class="form-control restrict " rows="4" cols="54" placeholder="Please Input Your Response Here" name="field['+value.id+']" required></textarea>';
                    }else if(value.reviewformat=='text'){
                    addCol +=' <input name="field['+value.id+']" type="text" value="" class="form-control " required>';
                    }else if(value.reviewformat=='number'){
                    addCol += '<input name="field['+value.id+']" type="number"  value="" class="form-control  " required>';
                    }else if(value.reviewformat=='checkbox'){
                      if(value.options){
                        var optionfor=JSON.parse(value.options);
                        optionfor.forEach(function(k,v){
                          addCol +=   '<div class="form-check form-check-inline" style="padding: 10px">'+
                        '<input class="form-check-input " type="checkbox" value="'+k+'" name="field['+value.id+'][]" id="inlineCheckbox'+v+'" >'+
                        '<label class="form-check-label" for="inlineCheckbox'+v+'">'+k+'</label>'+
                    '</div>';

                        });
			addCol +=   '<input  name="field['+value.id+'][]" placeholder="others" type="text" value="" class="form-control" style="width:auto" >';
                        
                      }

                    }
                    addCol +='</td>';
                  }
                    addCol += '</tr>';
                $('.feedbackfield').append(addCol);
            });
        $('.newCustomTitle').html("Feedback Form");
        $("#givefeedback").modal('show');   

            }else{

                id=btoa(id);
                $("#training_id").val(id);
                $("#submitfeedback").modal('show');
            }    
        }
        });
    }
</script>

<script type="text/javascript">
    function addOption() {
        var id = $('.sId').val();            
        var addopt = $('.addopt').val();
        var text =
            $('.moreoption li input').map(function() {
                if ($(this).val() == addopt) return $(this).val();
            }).get().join();
        if (text == "" && addopt!="") {
            $('.moreoption').append('<li>'+addopt+'<input type="hidden" name="optionfor[]"   value="'+addopt+'"> <span class="remove" title="remove" style="cursor:pointer">x</span></li>');
        }
        $('.addopt').val('');

        $('.remove').click(function(){
            console.log('fff');
            $(this).parent().remove();
        });

    }

    $(document).ready(function() {
        /*****
         * Edit session
         */
        
        $('.allowreview').on('change', function() {
            if ($(this).is(":checked")) {
                $('.reviewformat').show();
            } else {
                $('.reviewformat').hide();
            }
        });
        $('.reviewformat').on('change', function() {
            console.log($(this).val() );
            if ($(this).val() == "select" || $(this).val() == "checkbox") {
                
               $('.reviewoption').show();
            }else{
                $('.reviewoption').hide();
   
            }
        });
       

        $('.edit').on('click', function() {
            console.log('edir');
            var agen = $('.sId').val();
            if (agen > 0) {
                $('.row_' + agen).show();
            }
            var tr = $(this).parent().closest('tr');
            $('.title').val(tr.find('td:eq(1)').text());
            if(tr.find('td:eq(2)').text()=="Allowed"){
                $('.allowrating').attr('checked','true');
                $('.allowrating').prop('checked',true);
                
            }else{
                $('.allowrating').removeAttr('checked');
                $('.allowrating').prop('checked',false);

            }if(tr.find('td:eq(3)').text()=="Allowed"){
                $('.allowreview').attr('checked','true');
                $('.allowreview').prop('checked',true);
                $('.reviewformat').show();


            }else{
                $('.allowreview').removeAttr('checked');
                $('.allowreview').prop('checked',false);
                $('.reviewformat').hide();

            }
            $('.reviewformat').val(tr.find('td:eq(4)').text()).change();
            
            if (tr.find('td:eq(4)').text() == "select" || tr.find('td:eq(4)').text() == "checkbox") {                
                $('.reviewoption').show();
                $('.moreoption').html('');

                tr.find('td:eq(5) ul li').each(function(){
                    console.log($(this).text());
                    $('.moreoption').append('<li>'+$(this).text()+'<input type="hidden" name="optionfor[]"   value="'+$(this).text()+'" > <span class="remove" title="remove" style="cursor:pointer">x</span></li>');
                });
                
             }else{
                 $('reviewoption').hide();
    
             }

            var session = tr.attr('class').split("row_")[1];
            $('.sId').val(session);
            var crtId = '{{$crt}}';
            var APP_URL = '{{url("/")}}';

            $('.update').text('Update');
            $('.rowstart').show();
            tr.hide();
        });
        /****
         * Add session
         * 
         */
        $('.cancel').click(function() {
            var agen = $('.sId').val();
            if (agen > 0) {
                $('.row_' + agen).show();
            }
            $('.sId').val('');
            $('.title').val('');
            $('.rating').val('');
            $('.review').val('');
            $('.reviewformat').val('');
            $('.update').text('Add');
            $('.rowstart').hide();

        });

        $('.addMore').on('click', function() {
            var agen = $('.sId').val();
            if (agen > 0) {
                $('.row_' + agen).show();
            }
            $('.sId').val('');
            $('.title').val('');
            $('.rating').val('');
            $('.review').val('');
            $('.reviewformat').val('none');
            $('.update').text('Add');
            $('.rowstart').show();

        });

        if ($('.a_title').length == 0) {
            $('.sId').val('');
            $('.title').val('');
            $('.rating').val('');
            $('.review').val('');
            $('.reviewformat').val('none');
            $('.update').text('Add');
            $('.rowstart').show();

        }



        $('tr').on('click', '.removesession', function() {
            var choice = confirm('Do you really want to delete this session ?');
            if (choice === true) {
                var id = $(this).attr('agid');

                var APP_URL = '{{url("/")}}';

                $(this).parent().parent().remove();

                $.ajax({
                    url: APP_URL + '/user/feedbacks/removesession/' + id,
                    type: "GET",
                    dataType: "json",
                    success: function(data) {
                        if (data == 1) {
                            setTimeout(function() {
                                window.location.href = "";
                            }, 0);
                        }

                    }
                });
                return true;
            }
            return false;

        });

    });

    $(function() { //<-- wrapped here
        $('.restrict').on('input', function() {
            this.value = this.value.replace(/[^a-zA-Z\s]/g, ''); //<-- replace all other than given set of values
        });

    });
</script>
@endsection
