
<!-- Footer -->
	<footer id="footer" class="footer">
		<div class="footer-widget-area">
			<div class="container pt-5">
				<div class="row">
					<div class="col-md-6 col-lg-6 col-xl-3">
						<div id="tm_widget_contact_info-1" class="split-nav-menu clearfix widget widget-contact-info clearfix mb-20">
							<div class="tm-widget tm-widget-contact-info contact-info contact-info-style1  contact-icon-theme-colored1">
								<div class="thumb mb-20">
									<img alt="Logo" src="{{asset('assets/newimg/images/logo-wide-white.png')}}">
								</div>
								<div class="brief">011-24305939</div>
								<div class="brief">vidya[dot]kosh[at]nic[dot]in</div>
								
								<div class="description">A-Block, CGO Complex, Lodhi Road, New Delhi - 110 003,</div>
							</div>
						</div>
						<div id="tm_widget_social_list_custom-1" class="split-nav-menu clearfix widget widget-social-list-custom clearfix">
							<ul class="tm-widget tm-widget-social-list tm-widget-social-list-custom styled-icons  icon-dark  icon-rounded icon-theme-colored1 ">
								<li><a class="social-link" href="#" ><i class="fa fa-facebook"></i></a></li>
								<li><a class="social-link" href="#" ><i class="fa fa-twitter"></i></a></li>
								<li><a class="social-link" href="#" ><i class="fa fa-youtube"></i></a></li>
								<li><a class="social-link" href="#" ><i class="fa fa-instagram"></i></a></li>
							</ul>
						</div>
					</div>
						<div class="col-md-6 col-lg-6 col-xl-3">
						<div id="nav_menu-1" class="widget widget_nav_menu">
							<h4 class="widget-title widget-title-line-bottom line-bottom-footer-widget line-bottom-theme-colored1">Quick Links</h4>
							<div class="menu-service-nav-menu-container">
								<ul id="menu-service-nav-menu" class="menu">
									<li class="menu-item menu-item-type-post_type menu-item-object-services menu-item-20545"><a href="{{url('/')}}">Home</a></li>
									<li class="menu-item menu-item-type-post_type menu-item-object-services menu-item-20546"><a href="{{url('aboutus')}}">About us</a></li>
									<li class="menu-item menu-item-type-post_type menu-item-object-services menu-item-20547"><a href="{{url('courses')}}">Courses</a></li>
									<li class="menu-item menu-item-type-post_type menu-item-object-services menu-item-20548"><a href="{{url('contactus')}}">Contact Us</a></li>
									
								</ul>
							</div>
						</div>
					</div>
					<div class="col-md-6 col-lg-6 col-xl-3">
						<div id="nav_menu-1" class="widget widget_nav_menu">
							<h4 class="widget-title widget-title-line-bottom line-bottom-footer-widget line-bottom-theme-colored1">Important Links</h4>
							<div class="menu-service-nav-menu-container">
								<ul id="menu-service-nav-menu" class="menu">
									
                     
									<li class="menu-item menu-item-type-post_type menu-item-object-services menu-item-20545"><a href="{{url('privacy')}}">Website Policy</a></li>
									<li class="menu-item menu-item-type-post_type menu-item-object-services menu-item-20546"><a href="{{url('terms')}}">Terms of Use</a></li>
									<li class="menu-item menu-item-type-post_type menu-item-object-services menu-item-20548"><a href="{{url('sitemap')}}">Site Map</a></li>
									
								</ul>
							</div>
						</div>
					</div>
					<div class="col-md-6 col-lg-6 col-xl-3">
						<div id="tm_widget_opening_hours_compressed-1" class="split-nav-menu clearfix widget widget-opening-hours-compressed clearfix">
							<h4 class="widget-title widget-title-line-bottom line-bottom-footer-widget line-bottom-theme-colored1">Last Updated on</h4>
							<ul class="tm-widget tm-widget-opening-hours tm-widget-opening-hours-compressed opening-hours border-dark">
								<li class="clearfix"> <span><i class="fa fa-calendar" style="color: #da2d29;"></i> <strong>Last Updated </strong> </span>
									@if(isset($lastupdateddate))
									<div class="value">31-10-2022</div>
									@endif
								</li>
							
								<li class="clearfix"> <span><i class="fa fa-eye" style="color: #da2d29;"></i><strong> Visitor Count </strong> </span>
										@if(isset($visitor))
								 <div class="value">{{$visitor}}</div>
									@endif
								</li>
								
							</ul>
						</div>
					</div>
				</div>
			</div>
			<div class="footer-bottom" data-tm-bg-color="#2A2A2A">
				<div class="container">
					<div class="row pt-10 pb-10">
						<div class="col-sm-12">
							<div class="footer-paragraph">
								© 2020 Vidyakosh. All Rights Reserved. National Informatics Centre, Ministry of Electronics & IT (MeitY).
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</footer>
	<a class="scrollToTop" href="#"><i class="fa fa-angle-up"></i></a>
</div>
<!-- end wrapper -->

<!-- Footer Scripts -->
<!-- JS | Custom script for all pages -->

 
    <!-- Scripts -->
    <script src="{{asset('assets/js/jquery.min.js')}}"></script> 
    <script src="{{asset('assets/js/popper.min.js')}}"></script> 
    <script src="{{asset('assets/js/bootstrap.min.js')}}"></script> 
	<!--<script src="{{asset('assets/js/carousel/owl.carousel.js')}}"></script>--> 
    <script src="{{asset('assets/js/tabs/tabs.js')}}"></script> 
    <script src="{{asset('assets/js/theme.js')}}"></script> 
    <script src="{{asset('assets/js/Chart.min.js')}}"></script>
    <script src="{{asset('assets/js/jquery.flexslider.js')}}"></script>
     <script src="{{asset('assets/js/jquery.counterup.min.js')}}"></script>
   <!-- <script src="{{asset('assets/js/particles.min.js')}}"></script>
	<script src="{{asset('assets/js/particlesRun.js')}}"></script> -->
	<script src="{{asset('assets/js/fancybox.js')}}"></script>
	<script src="{{asset('assets/js/wow.js')}}"></script>
	<script src="{{asset('assets/js/cokie.js')}}"></script>
    <script type="text/javascript" src="{{asset('assets/js/jquery.easing.min.js')}}"></script>
	<script type="text/javascript" src="{{asset('assets/js/jquery.easy-ticker.js')}}"></script>
	
    
    <script src="{{asset('assets/js/tooltipster.bundle.min.js')}}"></script>
		
		
		
<script src="{{asset('assets/dist/js/javascript-plugins-bundle.js')}}"></script>
 <script src="{{asset('assets/dist/js/menuzord.js')}}"></script>   
		
<script src="{{asset('assets/dist/js/custom.js')}}"></script>
  

			<!-- REVOLUTION JS FILES -->
<script type="text/javascript" src="{{asset('assets/dist/js/revolution.tools.min.js')}}"></script>
<script type="text/javascript" src="{{asset('assets/dist/js/rs6.min.js')}}"></script>


 
						<!-- REVOLUTION SLIDER -->
							<script type="text/javascript">
								if(typeof revslider_showDoubleJqueryError === "undefined") {
									function revslider_showDoubleJqueryError(sliderID) {
										var err = "<div class='rs_error_message_box'>";
										err += "<div class='rs_error_message_oops'>Oops...</div>";
										err += "<div class='rs_error_message_content'>";
										err += "You have some jquery.js library include that comes after the Slider Revolution files js inclusion.<br>";
										err += "To fix this, you can:<br>&nbsp;&nbsp;&nbsp; 1. Set 'Module General Options' ->  'jQuery & OutPut Filters' -> 'Put JS to Body' to on";
										err += "<br>&nbsp;&nbsp;&nbsp; 2. Find the double jQuery.js inclusion and remove it";
										err += "</div>";
									err += "</div>";
										jQuery(sliderID).show().html(err);
									}
								}
							</script>

						<script type="text/javascript">
							var	revapi2,
								tpj;
							jQuery(function() {
								tpj = jQuery;
								if(tpj("#rev_slider_2_1").revolution == undefined){
									revslider_showDoubleJqueryError("#rev_slider_2_1");
								}else{
									revapi2 = tpj("#rev_slider_2_1").show().revolution({
										jsFileLocation:"js/",
										sliderLayout:"fullwidth",
										visibilityLevels:"1240,1024,778,480",
										gridwidth:"1240,1024,778,480",
										gridheight:"500,400,400,400,450",
										minHeight:"",
										spinner:"spinner0",
										editorheight:"300,700,600,450",
										responsiveLevels:"1500,1200,992,768,576",
										disableProgressBar:"on",
										navigation: {
											onHoverStop:false,
											bullets: {
												enable:true,
												tmp:"<span class=\"tp-bullet-image\"></span>",
												style:"hebe"
											},
											arrows: {
												enable: true,
												style: 'gyges',
												left: {
														h_align: "left",
														v_align: "center",
														h_offset: 0,
														v_offset: 0
												},
												right: {
														h_align: "right",
														v_align: "center",
														h_offset: 0,
														v_offset: 0
												}
											},
										},
										fallbacks: {
											allowHTML5AutoPlayOnAndroid:true
										},
									});
								}
								
							});
						</script>
	 <script>
  $(document).ready(function(){
    $('.selectedValue a').on('click', function() {
      var getValue = $(this).text();
      $('.oneministry span').text(getValue);
      $('#departmentbuttontext').text('Select Department');
    });   
  });
</script>

	 <script>
  $(document).ready(function(){
    $('.selectedValue1 a').on('click', function() {
      var getValue = $(this).text();
      $('.oneDipartment span').text(getValue);
     
    });   
  });
</script>



	 <script type="text/javascript">
$(document).ready(function(){
    $(".ministry").click(function(){
      var baseUrl = "{{URL::to('/')}}";
     $("#min").empty();
     var baseUrl = "{{URL::to('/')}}";
      var allministry  = $(this).text();
      $.ajax({
            type: 'get',
            url: baseUrl+'/getdepartment',
            data: {allministry: allministry},
            success: function(result) {
                html = '';
                // $.each(JSON.parse(result), function () {
                   $.each(JSON.parse(result), function () {
                      var id = (this.id);  
                      var ministryid = (this.ministry_id);
                      var departmentname = (this.department_name);
                    html+= '<a href="" class="">'+departmentname+'</a>';
                });
                 $("#min").append(html);
            }
        });
    });
    });
    </script>
	  <script>
        @if((session()->has('show_login')) && (session('show_login') == true))
        $('#myModal').modal('show');
                @endif
	</script>
	<script>
	$(document).ready(function(){	
        var font_color = "{{config('font_color')}}";
        //setActiveStyleSheet(font_color);
	});	
    </script>
	<script>
	//----------------------------------forgot password start------------------------------//
	 $(document).ready(function() {
			$('#thispwd').click(function(){
            $("#forgotpwd").show();
		    $("#loginForm").hide();
		    var email = $("#currentemail").val();
				$("#forgotpwdemail").val(email);
				 });
				$('#againlogin').click(function(){
			$("#forgotpwd").hide();
		    $("#loginForm").show();
					 });
				 });
   //----------------------------------forgot password end------------------------------//	
	</script>
 <script>
    $(document).ready(function(){
        $("div#min" ).on( "click", "a", function() {
          var baseUrl = "{{URL::to('/')}}";
        var department = $(this).text();
         $.ajax({
             type: 'get',
             url: baseUrl+'/getdptname',
             data: {department: department},
             success: function(result) {
              //location.reload(baseUrl); 
             window.location.href = baseUrl;
             }
          });
        });
    });  
    </script>
	
	
	
						<!-- END REVOLUTION SLIDER -->
</body>
</html>