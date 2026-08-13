@extends('backend.layouts.app')
@section('title', __('labels.backend.elearningstatus.title').' | '.app_name())
@section('content')

<div class="card">
    <div class="card-header">
        <h3 class="page-title d-inline">@lang('labels.backend.elearningstatus.fields.addtitle')
		</h3>
        
    </div>
    <div class="card-body">
        @if(session()->has('message'))
        <div class="alert alert-success">
            {{ session()->get('message') }}
        </div>
        @endif
		 
        <div class="row"> 
            <div class="col-12">
			   <div class="form-group row">
				   <div class="col-12 col-lg-6 form-group">
						{!! Form::label('ministry_id', trans('labels.backend.ministry.fields.ministry_name'), ['class' => 'control-label']) !!}
						
                        <select name="ministry_id" class="form-control select2 ministry_id" required>
                        @foreach ($ministry as $key => $value)
                            <option value="{{ base64_encode($key) }}"
                            @if ($key == (request('ministry_id')) ? request('ministry_id') : old('ministry_id'))
                                selected="selected"
                            @endif
                            >{{ $value }}</option>
                        @endforeach
                        </select>
					</div>
					<div class="col-12 col-lg-6 form-group">
						<label class="control-label">@lang('labels.backend.departments.fields.department_name')</label>
						<select class="form-control select2 department_id"  name="department_id" required>
								
						</select>
					</div>
				   <div class="col-12 col-lg-6 form-group">
                        <label class="control-label">@lang('labels.backend.tracks.fields.name')</label>
                        <select class="form-control select2 track_id"  name="track_id" id="track_id" required>
                             
                        </select>
                    </div>

                    <div class="col-12 col-lg-6 form-group">
                        <label class="control-label">@lang('labels.backend.courses.fields.category')</label>
                        <select class="form-control select2"  name="category_id" id="category_id" required>
                            <option value="">Please Select</option>  
                        </select>
                    </div>
				   	<div class="col-12 col-lg-6 form-group">
                        <label class="control-label">@lang('labels.backend.courses.fields.subcategory')</label>
                        <select class="form-control select2 sub_cat_id"  name="sub_cat_id" required>
                            <option value="">Please Select</option>

                        </select>
                    </div>
					

                    <div class="col-12 col-lg-6 form-group">
                        <label class="control-label">Course Difficulty</label>
                        <select class="form-control select2"  name="difficulty_id" required>
                            <option value="">Please Select</option>
                            @foreach($difficulty as $difficulty => $value)
                            <option value=<?= $value->id; ?>><?= ucwords($value->name); ?></option>
                            @endforeach
                        </select>
                    </div>
				   
				   <div class="col-12 col-lg-6 form-group">
                        <label class="control-label">Courses</label>
                        <select class="form-control select2"  name="course_id" id="course_id" required>
                            <option value="">Please Select</option>  
                        </select>
                    </div>

                    <div class="col-12 col-lg-6 form-group">
                        <label class="control-label">Users</label>
                        <select class="form-control select2 user_id"  name="user_id" id="user_id" required>
                            <option value="">Please Select</option>  
                        </select>
                    </div>
				   
				   <div class="col-12 col-lg-6 form-group">
                        <label class="control-label">Action type</label>
                        <select class="form-control"  name="action_type" id="action_type" required>
                            <option value="">Please Select</option>  
							<option value="1">Test Attempt Reset</option>  
							<option value="2">Course Date Extend</option>  
                        </select>
                    </div>
				   
				     <div class="col-12 col-lg-6 form-group" id="lesson">
                        <label class="control-label">Lesson / Test</label>
                        <select class="form-control select2"  name="lesson_id" id="lesson_id" required>
                            <option value="">Please Select</option>  
                        </select>
                    </div>
				   <div class="col-12 col-lg-6 form-group" id="extend">
                        <label class="control-label">Course Date Extend</label>
                        <select class="form-control select2"  name="date_extend" id="date_extend" required>
                            <option value="">Please Select</option>  
                        </select>
                    </div>
				   <div class="col-12 col-lg-12 form-group">
					   <div class="lesson"></div>
                    </div>
				</div>
			</div>		
		</div>
		
</div>
<!-- Modal -->
<div id="lessonmyModal" class="modal fade" role="dialog">
  <div class="modal-dialog">

    <!-- Modal content-->
    <div class="modal-content">
      
      <div class="modal-body">
        <div aria-labelledby="swal2-title" aria-describedby="swal2-content" class="swal2-popup swal2-modal swal2-show" tabindex="-1" role="dialog" aria-live="assertive" aria-modal="true" style="display: flex;"><div class="swal2-header"><ul class="swal2-progresssteps" style="display: none;"></ul><div class="swal2-icon swal2-error" style="display: none;"><span class="swal2-x-mark"><span class="swal2-x-mark-line-left"></span><span class="swal2-x-mark-line-right"></span></span></div><div class="swal2-icon swal2-question" style="display: none;"><span class="swal2-icon-text">?</span></div><div class="swal2-icon swal2-warning swal2-animate-warning-icon" style="display: flex;"><span class="swal2-icon-text">!</span></div><div class="swal2-icon swal2-info" style="display: none;"><span class="swal2-icon-text">i</span></div><div class="swal2-icon swal2-success" style="display: none;"><div class="swal2-success-circular-line-left" style="background-color: rgb(255, 255, 255);"></div><span class="swal2-success-line-tip"></span> <span class="swal2-success-line-long"></span><div class="swal2-success-ring"></div> <div class="swal2-success-fix" style="background-color: rgb(255, 255, 255);"></div><div class="swal2-success-circular-line-right" style="background-color: rgb(255, 255, 255);"></div></div><img class="swal2-image" style="display: none;"><h2 class="swal2-title" id="swal2-title">Are you sure?</h2><button type="button" class="swal2-close" style="display: none;">×</button></div><div class="swal2-content"><div id="swal2-content" style="display: none;"></div><input class="swal2-input" style="display: none;"><input type="file" class="swal2-file" style="display: none;"><div class="swal2-range" style="display: none;"><input type="range"><output></output></div><select class="swal2-select" style="display: none;"></select><div class="swal2-radio" style="display: none;"></div><label for="swal2-checkbox" class="swal2-checkbox" style="display: none;"><input type="checkbox"></label><textarea class="swal2-textarea" style="display: none;"></textarea><div class="swal2-validationerror" id="swal2-validationerror" style="display: none;"></div></div><div class="swal2-actions" style="display: flex;"><div class="lessonid"></div><button type="button" class="swal2-cancel swal2-styled" aria-label="" style="display: inline-block;" data-dismiss="modal">Cancel</button></div><div class="swal2-footer" style="display: none;"></div></div>
      </div>
      
    </div>

  </div>
</div>
	
	<!-- Modal -->
<div id="extenddateModal" class="modal fade" role="dialog">
  <div class="modal-dialog">

    <!-- Modal content-->
    <div class="modal-content">
      
      <div class="modal-body">
        <div aria-labelledby="swal2-title" aria-describedby="swal2-content" class="swal2-popup swal2-modal swal2-show" tabindex="-1" role="dialog" aria-live="assertive" aria-modal="true" style="display: flex;"><div class="swal2-header"><ul class="swal2-progresssteps" style="display: none;"></ul><div class="swal2-icon swal2-error" style="display: none;"><span class="swal2-x-mark"><span class="swal2-x-mark-line-left"></span><span class="swal2-x-mark-line-right"></span></span></div><div class="swal2-icon swal2-question" style="display: none;"><span class="swal2-icon-text">?</span></div><div class="swal2-icon swal2-warning swal2-animate-warning-icon" style="display: flex;"><span class="swal2-icon-text">!</span></div><div class="swal2-icon swal2-info" style="display: none;"><span class="swal2-icon-text">i</span></div><div class="swal2-icon swal2-success" style="display: none;"><div class="swal2-success-circular-line-left" style="background-color: rgb(255, 255, 255);"></div><span class="swal2-success-line-tip"></span> <span class="swal2-success-line-long"></span><div class="swal2-success-ring"></div> <div class="swal2-success-fix" style="background-color: rgb(255, 255, 255);"></div><div class="swal2-success-circular-line-right" style="background-color: rgb(255, 255, 255);"></div></div><img class="swal2-image" style="display: none;"><h2 class="swal2-title" id="swal2-title">Are you sure?</h2><button type="button" class="swal2-close" style="display: none;">×</button></div><div class="swal2-content"><div id="swal2-content" style="display: none;"></div><input class="swal2-input" style="display: none;"><input type="file" class="swal2-file" style="display: none;"><div class="swal2-range" style="display: none;"><input type="range"><output></output></div><select class="swal2-select" style="display: none;"></select><div class="swal2-radio" style="display: none;"></div><label for="swal2-checkbox" class="swal2-checkbox" style="display: none;"><input type="checkbox"></label><textarea class="swal2-textarea" style="display: none;"></textarea><div class="swal2-validationerror" id="swal2-validationerror" style="display: none;"></div></div><div class="swal2-actions" style="display: flex;"><div class="extendid"></div><button type="button" class="swal2-cancel swal2-styled" aria-label="" style="display: inline-block;" data-dismiss="modal">Cancel</button></div><div class="swal2-footer" style="display: none;"></div></div>
      </div>
      
    </div>

  </div>
</div>
@endsection


@push('after-scripts')
<script>
	$(document).on('click', '.form-control.date', function(e){
	 $('#end_date').datepicker({
            autoclose: true,
            dateFormat: "{{ config('app.date_format_js') }}"
       
});	
});	
</script>
<script>

    $(document).ready(function() {

        var ministryID = $(".ministry_id").val();
        
            if(ministryID) {
                $.ajax({
                    url: 'department-ajax/'+ministryID,
                    type: "GET",
                    dataType: "json",
                    success:function(data) {
                       
                        $.each(data, function(key, value) {
                            $('select[name="department_id"]').append('<option value="'+ key +'">'+ value +'</option>');
                        });
                
                        var departmentid = $(".department_id").val();
            
            if(departmentid) {
                $.ajax({
                    url: 'designation-ajax/'+departmentid,
                    type: "GET",
                    dataType: "json",
                    success:function(data) {                      
                        
                        $.each(data, function(stdkey, stdValue) {
                            $.each(stdValue, function(key, val) {
                                
                                if(stdkey == "designation"){                                   
                                    $('#crt_designation_id').append('<option value="'+ val.ids +'">'+ val.desi +'</option>');
                                    
                                }
                                if(stdkey == "track"){
                                    $('#track_id').append('<option value="'+ val.tids +'">'+ val.name +'</option>');
                                }
                                var trackid = $(".track_id").val();
                                
                                if(trackid) {
                                    $.ajax({
                                        url: 'track-ajax/'+trackid,
                                        type: "GET",
                                        dataType: "json",
                                        success:function(data) {
                                            
                                            $('#category_id').empty().append('<option value="">Select Category</option>');
                                           
                                            $.each(data, function(stdkey, stdValue) {
                                                $.each(stdValue, function(key, val) {
                                                    
                                                    if(stdkey == "category"){
                                                        $('#category_id').append('<option value="'+ val.ids +'">'+ val.name +'</option>');
                                                    }
                                                    
                                                });
                                            });

                                            $('#category_id').select2();
                                            
                                        }
                                    });
                                }else{
                                    $('#category_id').empty().append('<option value="">Please select</option>');
                                }

                            });
                        });

                        $('#crt_designation_id').select2();
                        $('#track_id').select2();

                    }
                });
            }else{
                $('select[name="track_id"]').empty().append('<option value="">Please select</option>');
                $('#track_id').empty().append('<option value="">Please select</option>');
            }
                    }
                });
            }else{
                $('select[name="department_id"]').empty().append('<option value="">Please select</option>');
                $('#track_id').empty().append('<option value="">Please select</option>');
            }

        $('select[name="ministry_id"]').on('change', function() {
            var ministryID = $(this).val();

            if(ministryID) {
                $.ajax({
                    url: 'department-ajax/'+ministryID,
                    type: "GET",
                    dataType: "json",
                    success:function(data) {
                        $('select[name="department_id"]').empty();
                         $("<option value='-1'>Please select</option>").appendTo('select[name="department_id"]');
                        $.each(data, function(key, value) {
                            $('select[name="department_id"]').append('<option value="'+ key +'">'+ value +'</option>');
                        });


                    }
                });
            }else{
                $('select[name="department_id"]').empty().append('<option value="">Please select</option>');
            }
        });
		});	
	
</script>
<script>
<!---------------------------------------------------filter for designation-------------------------------->
		$(document).ready(function() {
        $('select[name="department_id"]').on('change', function() {
            var departmentid = $(this).val();			
            if(departmentid) {
                $.ajax({
                    url: 'designation-ajax/'+departmentid,
                    type: "GET",
                    dataType: "json",
                    success:function(data) {
                        
                        $('#crt_designation_id').empty().append('<option value="">Select Designation</option>');
                        $('#track_id').empty().append('<option value="">Select Track</option>');
                        $.each(data, function(stdkey, stdValue) {
                            $.each(stdValue, function(key, val) {
                                
                                if(stdkey == "designation"){                                    
                                    $('#crt_designation_id').append('<option value="'+ val.ids +'">'+ val.desi +'</option>');
                                    
                                }
                                if(stdkey == "track"){
                                    $('#track_id').append('<option value="'+ val.tids +'">'+ val.name +'</option>');
                                }
                            });
                        });

						$('#crt_designation_id').select2();
                        $('#track_id').select2();

                    }
                });
            }else{
                $('select[name="track_id"]').empty().append('<option value="">Please select</option>');
                $('#track_id').empty().append('<option value="">Please select</option>');
            }
        });
    });	
</script>	
<script>
<!---------------------------------------------------a/c to trackid category list 19/02/2020 sudhir-------------------------------->
        $(document).ready(function() {
        $('select[name="track_id"]').on('change', function() {
            var trackid = $(this).val();
            
            if(trackid) {
                $.ajax({
                    url: 'track-ajax/'+trackid,
                    type: "GET",
                    dataType: "json",
                    success:function(data) {
                        
                        $('#category_id').empty().append('<option value="">Select Category</option>');
                       
                        $.each(data, function(stdkey, stdValue) {
                            $.each(stdValue, function(key, val) {
                                
                                if(stdkey == "category"){
                                    $('#category_id').append('<option value="'+ val.ids +'">'+ val.name +'</option>');
                                }
                                
                            });
                        });

                        $('#category_id').select2();
                        
                    }
                });
            }else{
                $('#category_id').empty().append('<option value="">Please select</option>');
            }
        });
    });	
</script>	
<script>
$(document).ready(function() {
        $('select[name="category_id"]').on('change', function() {
            var categoryID = $(this).val();            
            if(categoryID) {
                $.ajax({
                    url: 'subcat-ajax/'+categoryID,
                    type: "GET",
                    dataType: "json",
                    success:function(data) {                       
                        
                        $('select[name="sub_cat_id"]').empty();
                        $("<option value='-1'>Please select</option>").appendTo('select[name="sub_cat_id"]');
                        $.each(data, function(key, value) {
                            $('select[name="sub_cat_id"]').append('<option value="'+ key +'">'+ value +'</option>');
                        });


                    }
                });
            }else{
                $('select[name="sub_cat_id"]').empty().append('<option value="">Please select</option>');
            }
        });
    });
</script>
<script>
$(document).ready(function() {
        $('select[name="difficulty_id"]').on('change', function() {
            var difficultyID = $(this).val();
			var subcatID = $(".sub_cat_id").val();
            
            if(difficultyID) {
                $.ajax({
                    url: 'course-ajax-list/'+difficultyID+"/"+subcatID,
                    type: "GET",
                    dataType: "json",
                    success:function(data) {                       
                        
                        $('select[name="course_id"]').empty();
                        $("<option value='-1'>Please select</option>").appendTo('select[name="course_id"]');
                        $.each(data, function(key, value) {
                            $('select[name="course_id"]').append('<option value="'+ key +'">'+ value +'</option>');
                        });


                    }
                });
            }else{
                $('select[name="course_id"]').empty().append('<option value="">Please select</option>');
            }
        });
    });
</script>
<script>
$(document).ready(function() {
        $('select[name="course_id"]').on('change', function() {
            var courseID = $(this).val();
			$('#action_type').prop('selectedIndex',0);
			$('.lesson').empty();
			$("#lesson").hide();
            
            if(courseID) {
                $.ajax({
                    url: 'training-user-ajax/'+courseID,
                    type: "GET",
                    dataType: "json",
                    success:function(data) {                       
                        
                        $('select[name="user_id"]').empty();
                        $("<option value='-1'>Please select</option>").appendTo('select[name="user_id"]');
                        $.each(data, function(key, value) {
                            $('select[name="user_id"]').append('<option value="'+ key +'">'+ value +'</option>');
                        });


                    }
                });
            }else{
                $('select[name="user_id"]').empty().append('<option value="">Please select</option>');
            }
        });
    });
</script>
<script>
$(document).ready(function() {
		$("#lesson").hide();
		$("#extend").hide();
		
        $('select[name="user_id"]').on('change', function() {
			$('.lesson').empty();
			$("#lesson").hide();
			$('#action_type').prop('selectedIndex',0);
			$('select[name="action_type"]').on('change', function() {
				
				var actionType = $(this).val();
				var userIDs = $(".user_id").val();
			$(".user_id option[value='userIDs']").remove();
			$('.lesson').empty();
				
			if(actionType=="1"){
				$('.lesson').empty();			
           
            if(userIDs) {
                $.ajax({
                    url: 'lesson-user-ajax/'+userIDs,
                    type: "GET",
                    dataType: "json",
                    success:function(data) {
                                                
                        $('select[name="lesson_id"]').empty();
                        $("<option value='-1'>Please select</option>").appendTo('select[name="lesson_id"]');
                       	
						$.each(data, function(stdkey, stdValue) {
                            $.each(stdValue, function(key, val) {
                                if(stdkey == "lesson" || stdkey == "test"){
                                    $('select[name="lesson_id"]').append('<option value="'+ key +'">'+ val +'</option>');
                                }
                                
                            });
                        });

                    }
                });
            }else{
                $('select[name="lesson_id"]').empty();
            }
			$("#lesson").show();
			$("#extend").hide();
			}else if(actionType=="2"){
				$('.lesson').empty();
				var datecoursID = $("#course_id").val();
				var userIDss = $(".user_id").val();
				
            if(datecoursID) {
                $.ajax({
                    url: 'get-course-extend-list/'+datecoursID+"/"+userIDss,
                    type: "GET",
                    dataType: "json",
                    complete: function (response) {
                        var data = JSON.parse(response.responseText);
						
							var thead = '',  tbody = '';
							thead += '<tr><th>S.No.</th><th> Course Name</th><th> Previous Date</th><th>Action</th><tr>';
							
							if(data.data.length>0){
							$.each(data.data, function (i, d) {
								tbody += '<tr><td>' + d.sno + '</td><td>' + d.title + '</td><td>' + d.previousdate + '</td><td><input class="form-control date" placeholder="Date (eg.01-01-2020)" autocomplete="off" type="text" id="end_date">' + d.action + '</td></tr>';
								$('.extendid').empty();
								$(".extendid").append($('<form method="post" action="extend-attempt" ><input type="hidden" name="extendid" value="'+d.id+'"/><input type="hidden" name="end_date" id="extenddate"/><input type="submit" value="Update" class="swal2-confirm swal2-styled"><input type="hidden" name="_token" value="'+d.session+'"/></form>'));
							});
							}else{
								tbody += '<tr><td colspan="4" style="text-align:center;">No data available in table</td></tr>';
							}
		$(".lesson").html('');				
        $(".lesson").append($('<table class="table table-hover nowrap table-bordered table-striped no-footer">' + thead + tbody + '</table>'));	
						
						
                    }
                });
            }else{
                $('.lesson').empty();
            }
				 $('#end_date').datepicker({
            autoclose: true,
            dateFormat: "{{ config('app.date_format_js') }}"
        });
				$("#lesson").hide();
				$("#extend").hide();
			}else{
			$("#lesson").hide();
			$("#extend").hide();
			}
        });
		});
    });
	
	
       


</script>
<script>
$(document).ready(function() {
        $('select[name="lesson_id"]').on('change', function() {
            var lessonID = $(this).val();
			var userID = $(".user_id").val();
			$('.lesson').empty();            
            if(lessonID) {
                $.ajax({
                    url: 'get-lesson-test-list/'+lessonID+"/"+userID,
                    type: "GET",
                    dataType: "json",
                    complete: function (response) {
                        var data = JSON.parse(response.responseText);
						var type="";
						$.each(data.data, function (p, q) {
							type=q.type;
						});	
						if(type=="lesson"){
							var thead = '',  tbody = '';
							thead += '<tr><th>S.No.</th><th> Title</th><th> Passing Score</th><th>Attempt</th><th> User Score</th><th> User Attempt</th><tr>';
							
							if(data.data.length>0){
							$.each(data.data, function (i, d) {
								tbody += '<tr><td>' + d.sno + '</td><td>' + d.title + '</td><td>' + d.passingscore + '</td><td>' + d.allowedattempt + '</td><td>' + d.userscore + '</td><td>' + d.userattempt + '</td></tr>';
								$(".lessonid").html('');
								$(".lessonid").append($('<form method="post" action="lesson-attempt" ><input type="hidden" name="lessonid" value="'+d.lessonid+'"/><input type="submit" value="Reset" class="swal2-confirm swal2-styled"><input type="hidden" name="_token" value="'+d.lessonsession+'"/></form>'));
							});
							}else{
								tbody += '<tr><td colspan="6" style="text-align:center;">No data available in table</td></tr>';
							}
						$(".lesson").html('');
        $(".lesson").append($('<table class="table table-hover nowrap table-bordered table-striped no-footer">' + thead + tbody + '</table>'));	
						}else{
						var thead = '',  tbody = '';
							
								thead += '<tr><th>S.No.</th><th>Test Title</th><th>Test Passing Score</th><th>Test Attempt</th><th>Test User Score</th><th>Test User Attempt</th><tr>';
							
							if(data.data.length>0){
							$.each(data.data, function (i, b) {
								tbody += '<tr><td>' + b.testsno + '</td><td>' + b.testtitle + '</td><td>' + b.testscore + '</td><td>' + b.testallowedattempt + '</td><td>' + b.testuserscore + '</td><td>' + b.testuserattempt + '</td></tr>';
								$('.lessonid').empty();
								$(".lessonid").append($('<form method="post" action="test-attempt" ><input type="hidden" name="testid" value="'+b.testid+'"/><input type="hidden" name="userid" value="'+b.userid+'"/><input type="submit" value="Reset" class="swal2-confirm swal2-styled"><input type="hidden" name="_token" value="'+b.session+'"/></form>'));	
								
							});
							}else{
								tbody += '<tr><td colspan="6" style="text-align:center;">No data available in table</td></tr>';
							}
				$(".lesson").html('');
        $(".lesson").append($('<table class="table table-hover nowrap table-bordered table-striped no-footer">' + thead + tbody + '</table>'));	
						}	  
						


                    }
                });
            }else{
                $(".lesson").html('');
            }
        });
    });
</script>

<script>
$(document).ready(function() {
        $('select[name="date_extend"]').on('change', function() {
            var datecoursID = $(this).val();
			var userID = $(".user_id").val();
			$('.lesson').empty();            
            if(datecoursID) {
                $.ajax({
                    url: 'get-course-extend-list/'+datecoursID+"/"+userID,
                    type: "GET",
                    dataType: "json",
                    complete: function (response) {
                        var data = JSON.parse(response.responseText);
						
							var thead = '',  tbody = '';
							thead += '<tr><th>S.No.</th><th> Course Name</th><th> Previous Date</th><th>Action</th><tr>';
							
							if(data.data.length>0){
							$.each(data.data, function (i, d) {
								tbody += '<tr><td>' + d.sno + '</td><td>' + d.title + '</td><td>' + d.previousdate + '</td>' + d.action + '</td></tr>';
								$('.extendid').html('');
								$(".extendid").append($('<form method="post" action="extend-attempt" ><input type="hidden" name="extendid" value="'+d.id+'"/><input type="hidden" name="end_date" id="extenddate"/><input type="submit" value="Update" class="swal2-confirm swal2-styled"><input type="hidden" name="_token" value="'+d.session+'"/></form>'));
							});
							}else{
								tbody += '<tr><td colspan="4" style="text-align:center;">No data available in table</td></tr>';
							}
						$(".lesson").html('');
        $(".lesson").append($('<table class="table table-hover nowrap table-bordered table-striped no-footer">' + thead + tbody + '</table>'));	
						
						
                    }
                });
            }else{
                $(".lesson").html('');
            }
        });
    });
</script>
<script>

	
    // Get value on button click and show alert
    function extendupdate(element){
		
        var str = $("#end_date").val();
		if(str==""){
			alert("Please select date");
		}else{
			$("#extenddate").val(str)
			$("#extenddateModal").modal('show');
		}
        
    }

</script>

@endpush