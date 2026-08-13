@extends('backend.internship.internship-dashboard')
@section('content')
@if (count($errors) > 0){

<div id="controlererror" style="margin-top:200px">  
@foreach($errors->all() as $error)
{{$error}}<br/>
@endforeach 
</div>


@endif
<div class="container-fluid" id="grad1" style="margin-top:5%">
    <div class="row justify-content-center mt-0">
        <div class="col-11 col-sm-6 col-md-12 col-lg-12 text-center p-0 mt-3 mb-2 maindiv">
            <div class="card px-0 pt-4 pb-0 mt-3 mb-3">
                <h2 style="text-align:center"><strong>Welcome In Digital India Internship Summer (2022)</strong></h2>
               
                <div class="row">
                    <div class="col-md-12 mx-0">
                    
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('custom-scripts')
<script>
$(document).ready(function() {
    debugger;
        $("#step1").click(function(e) {
         
            if ($("#fathername").val() == "") {
                swal("Enter Father Name", "", "warning");
             
                return false;
            }

            if ($("#dob").val() == "") {
                swal("Select Date Of Birth", "", "warning");

                return false;
            }

            if ($("#state").val() == "") {
                swal("Select State", "", "warning");
               
                return false;
            }

            if ($("#district").val() == "") {
                swal("select District", "", "warning");
              
                return false;
            }

            if ($("#adress1").val() == "") {
                swal("Enter Adress", "", "warning");
               
                return false;
            }

         
            if ($("#address2").val() == "") {
                swal("Enter Adress", "", "warning");
              
                return false;
            }
            if ($("#pincode").val() == "") {
                swal("Enter Pincode", "", "warning");
              
                return false;
            }
            if ($("#photograph").val() == "") {
                swal("Please Choose Photo", "", "warning");
               
                return false;
            }
            if ($("#sign").val() == "") {
                swal("Please Choose Signature", "", "warning");
             
                return false;
            }
          
          

        });
    });
</script>
<script type="text/javascript">
$(document).ready(function() {
	 $('#state').on('change', function() {
         debugger;
	  		stateID = $(this).val();
           
                $.ajax({
                   
                     url: 'districtwrtstate/'+stateID,
                    type: "GET",
                    dataType: "json",
                    success:function(data) {
                  
						 $.each(data, function(stdkey, stdValue) {
                           $.each(stdValue, function(key, val) {
						 		if(stdkey=="district"){
									$('select[name="district"]').append('<option value="'+ val.districtid +'">'+ val.district_title +'</option>');
							
								}
                            	
                         	});
                         });

                    }
                });
           
				
            
        });
});
</script>

@endpush
